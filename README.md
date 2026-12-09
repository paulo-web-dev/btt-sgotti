# Betete e Sgotti Advogados — site institucional e painel

Site do escritório **Betete e Sgotti Advogados** (Monções/SP), com as áreas de Direito Previdenciário (INSS) e Direito dos Servidores Públicos, e um painel para editar o conteúdo em `/painel`.

Os textos institucionais ficam no banco de dados e são editados pelo painel. Os seeders carregam o conteúdo aprovado no briefing. Nenhum texto institucional fica fixo nos templates, só os rótulos de interface.

## Stack

| Camada | Tecnologia |
|---|---|
| Linguagem | PHP 8.4 (mínimo 8.3) |
| Framework | Laravel 13 |
| Painel | Filament 5 (`/painel`), com 2FA por aplicativo autenticador |
| Front | Blade, Tailwind CSS 4 e Alpine.js, com build pelo Vite. Fontes locais via `@fontsource` |
| Banco | MySQL 8 / MariaDB 10.6+ em produção; SQLite no desenvolvimento |
| Imagens | `spatie/laravel-medialibrary` (conversões WebP: thumb, card, hero) |
| Configurações | `spatie/laravel-settings` (dados do escritório e textos da home) |
| Outros | `symfony/html-sanitizer`, `spatie/laravel-sitemap`, `spatie/laravel-activitylog` |
| Qualidade | Pest, Larastan (nível 6), Pint e GitHub Actions |

## Instalação local

Requisitos:
- PHP 8.4 com as extensões `intl`, `pdo_sqlite` (ou `pdo_mysql`), `exif`, `gd`, `zip`, `fileinfo` e `mbstring`.
- Composer 2.
- Node 22+.

```bash
composer install
cp .env.example .env
php artisan key:generate
# preencha ADMIN_EMAIL e ADMIN_PASSWORD no .env
touch database/database.sqlite
php artisan migrate --seed
php artisan storage:link
npm install
npm run build        # ou: npm run dev
php artisan serve
```

Endereços:
- Site: http://localhost:8000
- Painel: http://localhost:8000/painel, com o usuário definido em `ADMIN_EMAIL` e `ADMIN_PASSWORD`.

Para recriar tudo do zero com o conteúdo do briefing, use `php artisan migrate:fresh --seed`. Esse comando **apaga o banco**.

### Fotos

As fotos ficam em `database/seeders/fotos/` (WebP, Unsplash+, sem exigência de crédito). O `FotosSeeder` as anexa aos slides, às páginas (topo, ao lado de blocos e fundo da faixa final) e ao "Quem somos" da home. O mapeamento e os textos alternativos ficam no topo do arquivo.

```bash
php artisan db:seed --class=FotosSeeder                 # só preenche o que estiver sem foto
FOTOS_FORCE=1 php artisan db:seed --class=FotosSeeder   # substitui também as trocadas no painel
```

A foto do "Quem somos" da página inicial é a **foto do topo da página O Escritório**. Para trocá-la, edite essa página no painel.

## Testes e qualidade

```bash
vendor/bin/pest                 # testes (banco SQLite em memória, com os seeders)
vendor/bin/phpstan analyse      # Larastan nível 6
vendor/bin/pint                 # formatação
```

O workflow `.github/workflows/ci.yml` roda os três a cada push e pull request.

Os testes cobrem:
- Todas as rotas públicas e seus `h1`.
- A ausência de "Saúde", "Trabalhista", "&" no nome, "grátis" e "garant" nas páginas públicas.
- As mensagens de WhatsApp de cada slide e página.
- O formulário de contato: validação, honeypot, limite de envios e fila de e-mail.
- A sanitização de HTML dos posts.
- Os redirecionamentos 301.
- O acesso ao painel e as permissões por perfil.
- Upload aceitando somente imagens.

## Variáveis de ambiente

| Variável | Uso |
|---|---|
| `APP_ENV`, `APP_DEBUG`, `APP_URL` | Em produção: `production`, `false` e a URL com `https://` |
| `APP_LOCALE`, `APP_TIMEZONE` | `pt_BR` e `America/Sao_Paulo` |
| `SITE_NOINDEX` | `true` em homologação: envia `noindex` em todas as páginas e faz o `robots.txt` bloquear tudo |
| `FORCE_HTTPS` | `true` com SSL: força HTTPS e envia HSTS |
| `SESSION_SECURE_COOKIE` | `true` em produção |
| `DB_*` | Conexão MySQL/MariaDB em produção |
| `QUEUE_CONNECTION` | `database`. O e-mail do formulário é enviado pela fila |
| `MAIL_*` | SMTP. O remetente deve ser um endereço do domínio do escritório |
| `ADMIN_NAME`, `ADMIN_EMAIL`, `ADMIN_PASSWORD` | Primeiro administrador, criado pelo `db:seed` se não existir (opcional: prefira `php artisan app:criar-admin`) |
| `TURNSTILE_SITE_KEY`, `TURNSTILE_SECRET_KEY` | Cloudflare Turnstile no formulário. Vazias = desligado |

O WhatsApp, os telefones, o e-mail que recebe o formulário, o endereço, o mapa, o GA4 e o widget de avaliações **não** ficam no `.env`. Eles são definidos no painel, em *Configurações → Dados do escritório*.

## Painel (`/painel`)

| Menu | O que faz | Quem acessa |
|---|---|---|
| Site → Página inicial | Textos de todas as seções da home | Admin e editor |
| Site → Carrossel | Slides: textos, botões, mensagem do WhatsApp, ilustração ou foto. Para reordenar, arraste | Admin e editor |
| Site → Páginas | Páginas internas montadas com blocos (lista, tabela, cards, documentos, perguntas frequentes, destaque, texto livre), SEO e menu | Admin e editor |
| Site → Equipe | Advogados, com foto recortada em 1:1 | Admin e editor |
| Conteúdos | Blog: texto, capa 16:9, situação, agendamento e categorias | Admin e editor |
| Configurações | Dados do escritório, redirecionamentos 301, usuários e log de atividades | Somente admin |

Regras do painel:
- Não existe cadastro público.
- Em produção, o 2FA (aplicativo autenticador) é obrigatório no primeiro acesso.
- Páginas com texto que o escritório ainda precisa revisar mostram um aviso e aparecem no painel inicial.

### Usuários e administradores

| Perfil | Pode |
|---|---|
| Administrador | Tudo: conteúdo, configurações, redirecionamentos, log de atividades e usuários (inclusive outros administradores) |
| Editor | Só conteúdo: páginas, carrossel, equipe, conteúdos e categorias |

**Criar um usuário pelo painel** (só administradores): Configurações → Usuários → "Novo usuário". Informe nome, e-mail, perfil e uma senha temporária, e passe a senha à pessoa por um canal seguro. No primeiro acesso, o painel obriga a pessoa a trocá-la.

- Para redefinir a senha de alguém, edite o usuário e preencha "Nova senha temporária". A troca volta a ser obrigatória.
- Ninguém é excluído: use "Desativar". A pessoa perde o acesso na hora, e os conteúdos e o histórico dela são mantidos.
- Ninguém altera o próprio perfil nem se desativa.
- O último administrador ativo não pode ser rebaixado nem desativado.
- Criação, mudança de perfil e desativação ficam no log de atividades.

**Criar o primeiro administrador**, sem gravar senha em nenhum arquivo:

```bash
php artisan app:criar-admin
```

O comando pede nome, e-mail e senha (a senha não aparece ao digitar). Se o e-mail já existir, ele promove o usuário a administrador e o reativa. Como alternativa, o `db:seed` cria o administrador definido em `ADMIN_NAME`, `ADMIN_EMAIL` e `ADMIN_PASSWORD` no `.env`, só se ele ainda não existir.

## Deploy

### Homologação

1. Use um subdomínio, por exemplo `novo.dominio`, com `SITE_NOINDEX=true`.
2. O servidor precisa de PHP 8.3 ou superior com as extensões acima. O *document root* deve apontar para `public/`.
3. Instale e prepare a aplicação:
   ```bash
   composer install --no-dev --optimize-autoloader
   npm ci && npm run build        # ou envie public/build já compilado
   php artisan migrate --force --seed
   php artisan storage:link
   php artisan optimize
   ```
4. Configure o cron do servidor, a cada minuto:
   ```
   * * * * * cd /caminho/do/site && php artisan schedule:run >> /dev/null 2>&1
   ```
   Para processar a fila sem um processo permanente (hospedagem compartilhada), agende também:
   ```
   * * * * * cd /caminho/do/site && php artisan queue:work --stop-when-empty --max-time=50 >> /dev/null 2>&1
   ```
5. Faça backup diário do banco e da pasta `storage/app/public` (imagens).

### Importação das notícias do site antigo (Fase 2)

1. Importe o dump do banco antigo num MySQL separado e preencha `LEGACY_DB_*` no `.env`.
2. Copie a pasta `public/fotos-noticias` do site antigo para o servidor.
3. Simule antes:
   ```bash
   php artisan legacy:import-noticias /caminho/fotos-noticias --dry-run
   ```
4. Revise o relatório em `storage/app/import-noticias.csv`. Ele abre no Excel e mostra situação, categoria, motivo do arquivamento, autor e foto de cada notícia.
5. Rode sem `--dry-run`.

O comando é idempotente: pode ser rodado de novo e preserva o endereço, a capa e os ajustes de categoria ou situação feitos no painel. Ele faz o seguinte:
- Arquiva as notícias de saúde e trabalhistas.
- Classifica as demais em Servidores Públicos ou Direito Previdenciário, por palavra-chave.
- Remove as crases acumuladas pelo editor antigo e sanitiza o HTML.
- Converte as datas de UTC para o horário de São Paulo.
- Cria os redirecionamentos 301:
  - `/noticia/{id}` → `/conteudos/{slug}`, ou `/` para as arquivadas;
  - `/noticias` → `/conteudos`;
  - `/home` → `/`.

Também é possível carregar o dump direto na conexão `legacy` com `--dump=arquivo.sql`.

### Produção

Use `APP_DEBUG=false`, `FORCE_HTTPS=true`, `SESSION_SECURE_COOKIE=true` e `SITE_NOINDEX=false`. Depois:
- Envie o `/sitemap.xml` ao Google Search Console.
- Cadastre os redirecionamentos dos endereços antigos no painel. A Fase 2 terá um comando para importar as notícias antigas.

## Estrutura principal

```
app/
  Filament/            painel: recursos, páginas de configuração, widgets, blocos do Builder
  Http/Middleware/     HandleRedirects (301 do painel) e SecurityHeaders (CSP, HSTS, noindex)
  Models/              Page, Slide, TeamMember, Post, Category, Redirect, User
  Settings/            GeneralSettings (escritório) e HomeSettings (textos da home)
  Support/             HtmlSanitizer, JsonLd, Navigation, Icons, Turnstile
  helpers.php          wa() gera o link do WhatsApp com a mensagem pronta
database/
  seeders/             conteúdo completo do briefing (Anexo A) e fotos iniciais da equipe
  settings/            valores iniciais das configurações
resources/
  css/app.css          tokens da identidade visual (Tailwind 4 @theme)
  js/                  carrossel e consentimento de cookies (Alpine)
  views/
    components/site/   header, rodapé, carrossel, cards, banner de cookies
    components/illustration/  as 5 ilustrações SVG do carrossel
    blocks/            renderização dos 7 tipos de bloco das páginas internas
```

## Regras de conteúdo (OAB, Provimento 205/2021)

O nome do escritório se escreve sempre "Betete e Sgotti Advogados", com "e".

O site não pode ter:
- Promessa de resultado.
- Preço ou gratuidade.
- Superlativos.
- Comparação com outros escritórios.
- Depoimentos escritos pelo escritório.
- Imagens de dinheiro ou de cartão do INSS.

As avaliações aparecem só pelo widget do Google, como os clientes publicaram.
