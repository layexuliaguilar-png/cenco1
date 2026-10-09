#!/bin/bash
# Desactiva módulos MPM conflictivos y activa el correcto
a2dismod mpm_event mpm_worker || true
a2enmod mpm_prefork

# Escucha en el puerto dinámico que asigna Railway
sed -i "s/Listen 80/Listen ${PORT}/g" /etc/apache2/ports.conf
sed -i "s/:80/:${PORT}/g" /etc/apache2/sites-available/000-default.conf

# Inicia Apache en primer plano
apache2-foreground
