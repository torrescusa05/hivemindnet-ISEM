#!/bin/bash
# Script para iniciar el servidor ISC DHCP y servicio SSH
service named start
service ssh start

# Eliminamos ruta por defecto de Docker e indicamos la ruta por defecto nueva que tiene que salir
ip route del default
ip route add default via 172.16.0.1

# Indicamos como debe llegar a responder las peticiones de LAN
ip route add 172.16.1.0/24 via 172.16.0.5

# Mantenemos el contenedor vivo
tail -f /dev/null