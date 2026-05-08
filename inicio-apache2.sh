# Inicio contenedor con el servidor Apache
service apache2 start
service ssh start

# Eliminamos ruta por defecto de Docker e indicamos la ruta por defecto nueva que tiene que salir
ip route del default
ip route add default via 192.168.10.1

# Mantenemos el contenedor vivo
tail -f /dev/null