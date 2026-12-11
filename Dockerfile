FROM php:8.3-apache

# Instalar y habilitar la extension mysqli
RUN docker-php-ext-install mysqli && docker-php-ext-enable mysqli

# Copiar archivos del proyecto
COPY . /var/www/html/

# Configurar el puerto dinamico de Render
RUN printf '%s\n' '#!/bin/sh' 'set -e' 'PORT="${PORT:-10000}"' 'sed -i "s/Listen 80/Listen ${PORT}/" /etc/apache2/ports.conf' 'sed -i "s/:80>/:${PORT}>/" /etc/apache2/sites-available/000-default.conf' 'exec apache2-foreground' > /usr/local/bin/start-apache.sh && chmod +x /usr/local/bin/start-apache.sh

CMD ["/usr/local/bin/start-apache.sh"]
