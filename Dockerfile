FROM php:8.2-apache

# Instala extensões comuns para banco de dados (PDO e MySQL)
RUN docker-php-ext-install pdo pdo_mysql mysqli

# Habilita o mod_rewrite do Apache caso use rotas amigáveis
RUN a2enmod rewrite

# Copia os arquivos do projeto para a pasta do servidor web
COPY . /var/www/html/

# Ajusta permissões da pasta
RUN chown -R www-data:www-data /var/www/html