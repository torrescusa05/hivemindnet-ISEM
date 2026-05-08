#!/bin/bash
echo "Preparando entorno API Rest (Desactivando HTTPS forzado)..."

# 1. Si la redirección está en un archivo .htaccess, nos lo cargamos
rm -f /var/www/html/.htaccess

# 2. Si la redirección está en el VirtualHost de Apache (000-default.conf), la comentamos
sed -i 's/Redirect.*https/#Redirect desactivado/' /etc/apache2/sites-available/000-default.conf
sed -i 's/RewriteEngine On/#RewriteEngine On/' /etc/apache2/sites-available/000-default.conf
sed -i 's/RewriteRule.*https/#RewriteRule desactivada/' /etc/apache2/sites-available/000-default.conf

# 3. Arrancamos los servicios
service apache2 start
service ssh start

# 4. Enrutamiento hacia la LAN (A través del Firewall 2)
ip route del default
ip route add default via 172.16.0.5

# 5. Mantenemos el contenedor vivo
tail -f /dev/null