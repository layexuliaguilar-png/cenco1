FROM php:8.2-apache

# Arreglar el error "More than one MPM loaded" desactivando los conflictivos
RUN a2dismod mpm_event mpm_worker || true
RUN a2enmod mpm_prefork

# Configurar Apache para que escuche en el puerto que exige Railway ($PORT)
RUN sed -i 's/80/${PORT}/g' /etc/apache2/sites-available/000-default.conf /etc/apache2/ports.conf

# Copiar todos los archivos del proyecto al servidor web
COPY . /var/www/html/
