#!/bin/bash
# Creación buzón de correo para el usuario de la empresa B
# Si la búsqueda del usuario falla, se crea uno nuevo con el buzón de correo.
if [ -z "$(id -u "empresa-b" 2>/dev/null)" ]
then
    adduser --disabled-password --gecos "" empresa-b
fi

# Script para iniciar el servidor Postfix y servicio SSH
service postfix start
service ssh start

# Eliminamos ruta por defecto de Docker e indicamos la ruta por defecto nueva que tiene que salir
ip route del default
ip route add default via 172.16.0.1

# Indicamos como debe llegar a responder las peticiones de LAN
ip route add 172.16.1.0/24 via 172.16.0.5

# Creamos la estructura BASE
mkdir -p /home/empresa-b/Maildir/{new,cur,tmp}

# 2. Le damos la propiedad a la mula de carga
chown -R empresa-b:empresa-b /home/empresa-b/Maildir/

# 3. Permisos 755 a las carpetas para que Apache (www-data) pueda "cruzar la puerta"
chmod 755 /home/empresa-b/
chmod 755 /home/empresa-b/Maildir/
chmod 755 /home/empresa-b/Maildir/new/
chmod 755 /home/empresa-b/Maildir/cur/
chmod 755 /home/empresa-b/Maildir/tmp/

rm -f /home/empresa-b/Maildir/new/* 2>/dev/null

# Mantenemos el contenedor vivo y renovamos el correo todo el rato
echo "Iniciando Watchdog de permisos SMTP..."
while true
do
    find /home/empresa-b/Maildir/new -type f -exec chmod 644 {} + 2>/dev/null
    sleep 1
done