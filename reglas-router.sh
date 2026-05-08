#!/bin/bash

echo "Iniciando configuración de red para el router"

# Detectar interfaces automáticamente
IF_EXTERNA=$(ip -o -4 addr show | grep '10.0.0.2' | awk '{print $2}')
IF_INTERNA=$(ip -o -4 addr show | grep '192.168.10.1' | awk '{print $2}')

# Limpieza de reglas anteriores (Por si se reinicia el script)
iptables -F
iptables -t nat -F PREROUTING
iptables -t nat -F POSTROUTING

# Políticas por defecto
iptables -P INPUT DROP
iptables -P FORWARD DROP
iptables -P OUTPUT ACCEPT

# Permitir tráfico local del propio router
iptables -A INPUT -i lo -j ACCEPT

# Permitir tráfico de respuesta (Conexiones ya establecidas)
iptables -A INPUT -m conntrack --ctstate ESTABLISHED,RELATED -j ACCEPT
iptables -A FORWARD -m conntrack --ctstate ESTABLISHED,RELATED -j ACCEPT

# Enrutamiento y salida a Internet (NAT / Masquerade)
# Todo el tráfico de la red 192.168.10.0/24 saldrá enmascarado con la IP del router
iptables -t nat -A POSTROUTING -s 192.168.10.0/24 -o $IF_EXTERNA -j MASQUERADE

# Permitir que los equipos de la LAN salgan a Internet
iptables -A FORWARD -s 192.168.10.0/24 -j ACCEPT

# Todo el tráfico que llegue al router pidiendo el puerto 22 (SSH estándar)
# lo redirigimos mágicamente a la IP interna de Cowrie al puerto 2222
iptables -t nat -A PREROUTING -i $IF_EXTERNA -p tcp --dport 22 -j DNAT --to-destination 192.168.10.4:2222

# Si piden HTTP por el puerto 80 desde fuera, lo enviamos al servidor web interno
iptables -t nat -A PREROUTING -i $IF_EXTERNA -p tcp --dport 80 -j DNAT --to-destination 192.168.10.3:80

# Puerto real SSH
iptables -t nat -A PREROUTING -i $IF_EXTERNA -p tcp --dport 41020 -j DNAT --to-destination 192.168.10.3:41020

# Permitir explícitamente que el tráfico cruce el firewall hacia el honeypot
iptables -A FORWARD -d 192.168.10.4 -p tcp --dport 2222 -j ACCEPT
iptables -A FORWARD -d 192.168.10.3 -p tcp --dport 80 -j ACCEPT
iptables -A FORWARD -d 192.168.10.3 -p tcp --dport 41020 -j ACCEPT
iptables -A FORWARD -s 192.168.10.4 -j ACCEPT

tail -f /dev/null