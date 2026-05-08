#!/bin/bash

echo "Iniciando configuración de red para el firewall-dmz-1"

# Detectar interfaces automáticamente
IF_EXTERNA=$(ip -o -4 addr show | grep '10.0.0.1' | awk '{print $2}')
IF_DMZ=$(ip -o -4 addr show | grep '172.16.0.1' | awk '{print $2}')

# Limpieza de reglas anteriores
iptables -F
iptables -t nat -F PREROUTING
iptables -t nat -F POSTROUTING

# ============ Políticas por defecto ================== #
# Política por defecto de bloqueo y rechazo de tráfico, no debemos confiar en nadie
iptables -P INPUT DROP
iptables -P FORWARD DROP

# Salida por defecto permitida, el firewall puede salir a internet (actualizaciones de equipos)
iptables -P OUTPUT ACCEPT

# Permitido el tráfico local entre servicios
iptables -A INPUT -i lo -j ACCEPT
# Permitir que haya tráfico de respuesta desde los servicios aceptados
iptables -A INPUT -m conntrack --ctstate ESTABLISHED,RELATED -j ACCEPT
iptables -A FORWARD -m conntrack --ctstate ESTABLISHED,RELATED -j ACCEPT

# ============== Protocolo ICMP =================== #
# Permitimos que las máquinas realicen ping entre ellas
iptables -A INPUT -p icmp -j ACCEPT
iptables -A FORWARD -p icmp -j ACCEPT

# =============== Comunicación del Firewall con DMZ =========== #
# Permitimos que los equipos de la DMZ puedan hablar con el Firewall
iptables -A INPUT -s 172.16.0.0/24 -j ACCEPT

# =============== Enrutamiento NAT ================== #
# Ruta para que los equipos de DMZ puedan llegar a LAN
ip route add 172.16.1.0/24 via 172.16.0.5

# Enmascarar tráfico que sale a Internet (interfaz eth0)
iptables -t nat -A POSTROUTING -o $IF_EXTERNA -j MASQUERADE

# =============== Protección al pivotaje o al spoofing =========== #
# Si hay tráfico fingiendo ser nosotros, se va fuera
iptables -A INPUT -i $IF_EXTERNA -s 172.16.0.0/16 -j DROP
iptables -A FORWARD -i $IF_EXTERNA -s 172.16.0.0/16 -j DROP

# DMZ no puede iniciar conexiones hacia LAN a través del Firewall
iptables -A FORWARD -s 172.16.0.0/24 -d 172.16.1.0/24 -j DROP

# =============== Salida a Internet =============== #
# Permitir que LAN salga a Internet
iptables -A FORWARD -s 172.16.1.0/24 -j ACCEPT

# Permitir que los servidores de la DMZ salgan a Internet para actualizaciones
iptables -A FORWARD -s 172.16.0.0/24 -j ACCEPT

# ============== Acceso a la DMZ desde fuera =============== #
# Servicio DNS
iptables -t nat -A PREROUTING -i $IF_EXTERNA -p udp --dport 53 -j DNAT --to-destination 172.16.0.3:53
iptables -t nat -A PREROUTING -i $IF_EXTERNA -p tcp --dport 53 -j DNAT --to-destination 172.16.0.3:53
iptables -A FORWARD -p udp -d 172.16.0.3 --dport 53 -j ACCEPT
iptables -A FORWARD -p tcp -d 172.16.0.3 --dport 53 -j ACCEPT

# Clúster web
iptables -t nat -A PREROUTING -i $IF_EXTERNA -p tcp --dport 80 -j DNAT --to-destination 172.16.0.10:80
iptables -t nat -A PREROUTING -i $IF_EXTERNA -p tcp --dport 443 -j DNAT --to-destination 172.16.0.10:443
iptables -A FORWARD -p tcp -d 172.16.0.10 -m multiport --dports 80,443 -j ACCEPT

# Postfix
iptables -t nat -A PREROUTING -i $IF_EXTERNA -p tcp --dport 25 -j DNAT --to-destination 172.16.0.4:25
iptables -A FORWARD -p tcp -d 172.16.0.4 --dport 25 -j ACCEPT

# API Rest para Honeypots (Recibe JSON en puerto 10502 y lo pasa a la API en el 80)
iptables -t nat -A PREROUTING -i $IF_EXTERNA -p tcp --dport 10502 -j DNAT --to-destination 172.16.0.6:80
iptables -A FORWARD -p tcp -d 172.16.0.6 --dport 80 -j ACCEPT
iptables -t nat -A POSTROUTING -o $IF_DMZ -d 172.16.0.6 -p tcp --dport 80 -j MASQUERADE
# === ARREGLO DE PERMISOS SSH === #
# Nos aseguramos de que el dueño sea administrador y nadie más pueda leerlo
chown administrador:administrador /home/administrador/.ssh/authorized_keys
chmod 600 /home/administrador/.ssh/authorized_keys
chown administrador:administrador /home/administrador/llave_compartida
chmod 600 /home/administrador/llave_compartida

# === ARREGLO DINÁMICO PARA KNOCKD === #
# Modificamos el archivo de configuración al vuelo para que use la interfaz externa actual
sed -i "s/^KNOCKD_OPTS=.*/KNOCKD_OPTS=\"-i $IF_EXTERNA\"/" /etc/default/knockd

# Arranque de servicios
service ssh start
service knockd start

# Contenedor vivo para que no se cierre solo
tail -f /dev/null