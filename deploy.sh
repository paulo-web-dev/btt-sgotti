#!/usr/bin/env bash
# Atualiza o site no servidor. Rode como root em /var/www/btt-sgotti:  ./deploy.sh
# Idempotente: pode ser executado de novo se algo falhar no meio.
set -Eeuo pipefail

# Tudo dentro de main(): o bash lê o script inteiro antes de executar,
# então o "git pull" pode atualizar este arquivo sem quebrar a execução em andamento.
main() {
    cd "$(dirname "$0")"

    APP=btt-sgotti
    COMPOSE="docker compose -f docker-compose.prod.yml"
    artisan() { docker exec -u www-data "$APP" php artisan "$@"; }

    # Se algo falhar depois de entrar em manutenção, o site volta ao ar.
    trap 'echo "Deploy falhou; tirando o site da manutenção."; artisan up || true' ERR

    echo "==> Código"
    git pull --ff-only

    echo "==> Container"
    $COMPOSE up -d --build
    for _ in $(seq 1 30); do docker exec "$APP" true 2>/dev/null && break; sleep 1; done

    # Pastas que o container (www-data) precisa escrever, antes de qualquer comando dele.
    mkdir -p vendor storage/app/public storage/framework/{cache/data,sessions,views} storage/logs bootstrap/cache
    chown -R www-data:www-data vendor storage bootstrap/cache

    if [ -f vendor/autoload.php ]; then
        artisan down --retry=30 || true
    fi

    echo "==> Dependências PHP"
    docker exec -u www-data "$APP" composer install --no-dev --optimize-autoloader --no-interaction --no-progress

    echo "==> Front-end (Node do host)"
    npm ci --no-audit --no-fund
    npm run build

    echo "==> Banco e caches"
    artisan migrate --force
    artisan optimize
    artisan filament:optimize || true
    artisan queue:restart

    chown -R www-data:www-data storage bootstrap/cache

    # OPcache não revalida arquivos (validate_timestamps=0): reiniciar limpa o cache do código novo.
    echo "==> Reiniciando o container"
    docker restart "$APP" >/dev/null
    for _ in $(seq 1 30); do docker exec "$APP" true 2>/dev/null && break; sleep 1; done

    artisan up
    trap - ERR
    echo "==> Pronto: $(git log -1 --format='%h %s')"
}

main "$@"
