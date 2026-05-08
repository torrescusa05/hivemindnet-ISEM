#!/bin/bash
# Inicio contenedor con el servidor de mariadb
service mariadb start

# Eliminamos ruta por defecto de Docker e indicamos la ruta por defecto nueva que tiene que salir
ip route del default
ip route add default via 172.16.1.1

# Mantenemos el contenedor vivo
tail -f /dev/null
