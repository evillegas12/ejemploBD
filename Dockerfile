
FROM php:8.3-apache

# Instalar y habilitar la extensión mysqli
RUN docker-php-ext-install mysqli && docker-php-ext-enable mysqli

# Copiar los archivos del proyecto
COPY . /var/www/html/

# Adaptar Apache al puerto dinámico de Render
RUN sed -i 's/80/${PORT}/g' /etc/apache2/sites-available/000-default.conf /etc/apache2/ports.conf

