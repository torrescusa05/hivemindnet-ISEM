#!/bin/bash

echo "Iniciando configuración de red para el firewall-dmz-2"

# Limpieza de reglas anteriores
iptables -F
iptables -t nat -F PREROUTING
iptables -t nat -F POSTROUTING

# ============ Políticas por defecto ================== #
# Política por defecto de bloqueo y rechazo de tráfico, no debemos confiar en nadie
iptables -P INPUT DROP
iptables -P FORWARD DROP
iptables -P OUTPUT ACCEPT

# Tráfico local
iptables -A INPUT -i lo -j ACCEPT
# ================== Tráfico de respuesta desde los servicios aceptados ================== #
iptables -A INPUT -m conntrack --ctstate ESTABLISHED,RELATED -j ACCEPT
iptables -A FORWARD -m conntrack --ctstate ESTABLISHED,RELATED -j ACCEPT

# ============== Protocolo ICMP =================== #
# Permitimos que las máquinas realicen ping entre ellas, solo si vienen desde LAN.
# No queremos revelar información de que los sistemas responden a los pings.
iptables -A INPUT -p icmp -j ACCEPT
iptables -A FORWARD -p icmp -s 172.16.1.0/24 -j ACCEPT

# =============== Permitir respuestas del DHCP =============== #
# Permitimos que el servidor DHCP envíe las ofertas y configuraciones a la LAN
iptables -A FORWARD -s 172.16.0.2 -d 172.16.1.0/24 -p udp --sport 67 --dport 68 -j ACCEPT

# =============== Enrutamiento NAT ================== #
# Ruta para que los equipos de LAN puedan llegar a DMZ
ip route del default
ip route add default via 172.16.0.1

# LAN puede salir a DMZ e Internet
iptables -A FORWARD -s 172.16.1.0/24 -j ACCEPT

# ================== Acceso a la base de datos ========= #
iptables -A FORWARD -s 172.16.0.2 -d 172.16.1.4 -p tcp --dport 3306 -j ACCEPT
iptables -A FORWARD -s 172.16.0.20 -d 172.16.1.4 -p tcp --dport 3306 -j ACCEPT

# Permitir que la API Rest guarde los ataques en MariaDB
iptables -A FORWARD -s 172.16.0.6 -d 172.16.1.4 -p tcp --dport 3306 -j ACCEPT

# ================== ACCESO SSH (Bastion Host) ================== #
# Solo permitimos conexiones SSH si provienen EXCLUSIVAMENTE del Firewall 1
iptables -A INPUT -s 172.16.0.1 -p tcp --dport 41020 -j ACCEPT

# ================== ARREGLO DE PERMISOS SSH ================== #
# Nos aseguramos de que el dueño sea administrador y nadie más pueda leerlo
# Llave pública para permitir el acceso desde el bastion.
chown administrador:administrador /home/administrador/.ssh/authorized_keys
chmod 600 /home/administrador/.ssh/authorized_keys

# Llave privada para acceder a los servicios de DHCP y servidor de BD.
chown administrador:administrador /home/administrador/llave_compartida
chmod 600 /home/administrador/llave_compartida

# ================== Arranque de servicios ================== #
# Iniciamos el servicio knockd
service ssh start
# service knockd start

# Contenedor vivo para que no se cierre solo
tail -f /dev/null