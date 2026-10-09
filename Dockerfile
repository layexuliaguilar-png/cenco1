FROM php:8.2-apache

# Copiar todos los archivos del proyecto al servidor web
COPY . /var/www/html/

# Dar permisos de ejecución al script de inicio
RUN chmod +x /var/www/html/start.sh

# Exponer el puerto por defecto (informativo)
EXPOSE 80

# El comando de inicio ahora usa el script
CMD ["/var/www/html/start.sh"]
