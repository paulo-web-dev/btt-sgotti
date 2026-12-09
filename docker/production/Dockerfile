# Site Betete e Sgotti Advogados: PHP 8.4 + Apache, atrás do Apache do servidor (proxy reverso).
# O código NÃO entra na imagem: é montado em /var/www/html pelo docker-compose.prod.yml.
FROM php:8.4.22-apache

# Extensões: pdo_mysql (MySQL do host), gd com jpeg/webp/freetype (Media Library),
# intl (Filament), zip (openspout), exif (spatie/image), bcmath, opcache e pcntl.
# As demais exigidas pelo composer.lock (mbstring, dom, fileinfo, ctype, tokenizer,
# xmlreader, iconv, openssl, zlib...) já vêm na imagem oficial.
RUN set -eux; \
    apt-get update; \
    apt-get install -y --no-install-recommends \
        libfreetype6-dev libjpeg62-turbo-dev libpng-dev libwebp-dev \
        libicu-dev libzip-dev unzip git; \
    docker-php-ext-configure gd --with-freetype --with-jpeg --with-webp; \
    docker-php-ext-install -j"$(nproc)" pdo_mysql gd intl zip bcmath exif opcache pcntl; \
    rm -rf /var/lib/apt/lists/*; \
    php -r 'foreach (["pdo_mysql","gd","intl","zip","bcmath","exif","Zend OPcache","pcntl"] as $e) { if (! extension_loaded($e)) { fwrite(STDERR, "faltando: $e\n"); exit(1); } }'; \
    php -r 'if (! (gd_info()["WebP Support"] ?? false)) { fwrite(STDERR, "GD sem WebP\n"); exit(1); }'

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer
ENV COMPOSER_HOME=/tmp/composer \
    COMPOSER_ALLOW_SUPERUSER=0

COPY php.ini "$PHP_INI_DIR/conf.d/zz-producao.ini"
COPY apache.conf /etc/apache2/sites-available/000-default.conf

# Apache só em 127.0.0.1:8081 (network_mode: host); o Apache do servidor faz SSL e proxy.
RUN set -eux; \
    mv "$PHP_INI_DIR/php.ini-production" "$PHP_INI_DIR/php.ini"; \
    a2enmod rewrite headers; \
    echo 'Listen 127.0.0.1:8081' > /etc/apache2/ports.conf; \
    echo 'ServerName localhost' > /etc/apache2/conf-available/servername.conf; \
    a2enconf servername; \
    printf 'ServerTokens Prod\nServerSignature Off\n' > /etc/apache2/conf-available/zz-seguranca.conf; \
    a2enconf zz-seguranca; \
    mkdir -p /var/run/apache2 /var/lock/apache2 /var/log/apache2; \
    chown -R www-data:www-data /var/run/apache2 /var/lock/apache2 /var/log/apache2

WORKDIR /var/www/html

# www-data (uid 33), o mesmo do Ubuntu do host: as permissões de storage/ batem.
USER www-data
