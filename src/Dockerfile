
# Imagem base com PHP 8.2 e Apache
FROM php:8.2-apache

# Instala a extensão pdo_mysql para conectar ao banco de dados
RUN docker-php-ext-install pdo_mysql

# Habilita o módulo rewrite do Apache (boa prática)
RUN a2enmod rewrite