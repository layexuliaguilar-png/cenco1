FROM php:8.2-apache

# 1. Solucionamos el conflicto de MPM durante la construcción (por si acaso)
RUN a2dismod mpm_event mpm_worker || true
RUN a2enmod mpm_prefork

# 2. Copiamos el código del proyecto
COPY . /var/www/html/

# 3. Exponemos el puerto (informativo)
EXPOSE 80

# 4. ¡LA SOLUCIÓN! El ENTRYPOINT se ejecuta en cada arranque del contenedor.
#    Fuerza la desactivación de los módulos MPM conflictivos y arranca Apache.
ENTRYPOINT ["sh", "-c", "a2dismod mpm_event mpm_worker || true && a2enmod mpm_prefork && apache2-foreground"]
