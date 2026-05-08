#!/bin/bash

echo "1. Aplicando enrutamiento personalizado (Gateway: 192.168.10.1)..."
ip route del default
ip route add default via 192.168.10.1

echo "2. Iniciando Honeypot Cowrie..."
# La clave: activar el entorno virtual antes de arrancar para que encuentre 'twistd'
su - cowrie -c "cd /home/cowrie/cowrie && source cowrie-env/bin/activate && cowrie start"

echo "3. Preparando la tubería de datos (Pipeline)..."
sleep 7

# Aseguramos que la carpeta y el archivo de log existan para que tail no falle
mkdir -p /home/cowrie/cowrie/var/log/cowrie
touch /home/cowrie/cowrie/var/log/cowrie/cowrie.json

echo "4. Escuchando ataques en tiempo real y enviando a la API..."
tail -F /home/cowrie/cowrie/var/log/cowrie/cowrie.json | while read -r line; do
    if [ -n "$line" ]; then
        curl -s -X POST -H "Content-Type: application/json" -d "$line" "http://10.0.0.1:10502/api_receptor.php?api_key=a0d774ace9a116b7b676512e343c2d355fbeefaa7ecaebd2b07fedc3df6801e1" > /dev/null
    fi
done