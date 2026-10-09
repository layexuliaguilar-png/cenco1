FROM php:8.2-apache

# Arreglar el error "More than one MPM loaded"
RUN a2dismod mpm_event mpm_worker || true
RUN a2enmod mpm_prefork

# Copiar todos los archivos del proyecto al servidor web
COPY . /var/www/html/

# Exponer el puerto 80 (Railway lo mapea automáticamente)
EXPOSE 80
