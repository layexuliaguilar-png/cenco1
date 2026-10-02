FROM php:8.2-apache

# Configurar Apache para que escuche en el puerto que exige Render ($PORT)
RUN sed -i 's/80/${PORT}/g' /etc/apache2/sites-available/000-default.conf /etc/apache2/ports.conf

# Copiar todos los archivos del proyecto al servidor web
COPY . /var/www/html/
