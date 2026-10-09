FROM php:8.2-apache

# 1. Solucionamos el conflicto de MPM (Apache)
RUN a2dismod mpm_event mpm_worker || true
RUN a2enmod mpm_prefork

# 2. Copiamos el código
COPY . /var/www/html/

# 3. Exponemos el puerto (informativo)
EXPOSE 80

# 4. El comando de inicio ajusta el puerto y arranca Apache
CMD ["sh", "-c", "sed -i \"s/Listen 80/Listen ${PORT}/g\" /etc/apache2/ports.conf && sed -i \"s/:80/:${PORT}/g\" /etc/apache2/sites-available/000-default.conf && apache2-foreground"]
