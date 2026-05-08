#!/bin/bash
# Script para iniciar el servidor ISC DHCP y servicio SSH
service isc-dhcp-server start
service ssh start

# Eliminamos ruta por defecto de Docker e indicamos la ruta por defecto nueva que tiene que salir
ip route del default
ip route add default via 172.16.1.1

# Mantenemos el contenedor vivo
tail -f /dev/null



