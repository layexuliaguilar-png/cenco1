FROM php:8.2-apache

# Copiar todos los archivos del proyecto al servidor web
COPY . /var/www/html/

# Exponer el puerto (informativo)
EXPOSE 80

# ENTRYPOINT definitivo: Elimina los MPM conflictivos a la fuerza y arranca Apache
ENTRYPOINT ["sh", "-c", "rm -f /etc/apache2/mods-enabled/mpm_event.* /etc/apache2/mods-enabled/mpm_worker.* && a2enmod mpm_prefork && sed -i \"s/Listen 80/Listen ${PORT}/g\" /etc/apache2/ports.conf && sed -i \"s/:80/:${PORT}/g\" /etc/apache2/sites-available/000-default.conf && apache2-foreground"]
