# PHP-FPM Alpine
FROM php:8.2-fpm-alpine

# Diretório de trabalho
WORKDIR /var/www/html

# Instala dependências do sistema e PHP
RUN apk add --no-cache postgresql-dev bash git unzip \
    && docker-php-ext-install pdo pdo_pgsql pgsql

# Copia apenas a aplicação
COPY painel-controle/ /var/www/html/

# Instala Composer
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

# Ajusta permissões
RUN chown -R www-data:www-data /var/www/html \
    && chmod -R 755 /var/www/html

# Porta FastCGI do PHP-FPM
EXPOSE 9000

# Inicia PHP-FPM
CMD ["php-fpm"]
