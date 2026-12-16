#!/bin/bash
set -e

cd "$(dirname "$0")"

RED='\033[0;31m'
GREEN='\033[0;32m'
YELLOW='\033[1;33m'
NC='\033[0m'

fail() { echo -e "${RED}[!] $1${NC}"; exit 1; }
ok()   { echo -e "${GREEN}[+] $1${NC}"; }
info() { echo -e "${YELLOW}[*] $1${NC}"; }

# --- Prerequisitos ---
info "Comprobando requisitos..."

command -v docker >/dev/null 2>&1 || fail "Docker no está instalado"
docker info >/dev/null 2>&1 || fail "El servicio de Docker no está corriendo (sudo systemctl start docker)"
command -v airmon-ng >/dev/null 2>&1 || echo -e "${YELLOW}[!] aircrack-ng no encontrado — instálalo para poder hacer los ataques${NC}"

if ! find /lib/firmware -name 'regulatory.db' 2>/dev/null | grep -q .; then
    fail "wireless-regdb no está instalado — las redes 5GHz no funcionarán sin él.
    Instálalo con:
      Arch/Manjaro:  sudo pacman -S wireless-regdb
      Debian/Ubuntu: sudo apt install wireless-regdb
      Fedora:        sudo dnf install wireless-regdb"
fi

FREE_RAM=$(awk '/MemAvailable/{print int($2/1024)}' /proc/meminfo)
[ "$FREE_RAM" -lt 3000 ] && echo -e "${YELLOW}[!] Solo ${FREE_RAM}MB de RAM disponible — se recomiendan al menos 4GB libres${NC}"

# --- Kernel modules ---
info "Cargando módulos del kernel..."
sudo modprobe cfg80211 ieee80211_regdom=US 2>/dev/null || fail "No se pudo cargar cfg80211 — tu kernel no soporta mac80211_hwsim"
sudo modprobe mac80211_hwsim radios=71 2>/dev/null || fail "No se pudo cargar mac80211_hwsim con 71 radios"
ok "71 radios virtuales cargadas"

info "Reiniciando wpa_supplicant y NetworkManager para detectar las interfaces..."
sudo systemctl restart wpa_supplicant 2>/dev/null || true
sleep 1
sudo systemctl restart NetworkManager 2>/dev/null || true
sleep 3

# --- Nzyme PostgreSQL fix ---
info "Asegurando directorios de PostgreSQL para Nzyme..."
sudo mkdir -p nzyme/nzyme-logs/data/{pg_notify,pg_tblspc,pg_replslot,pg_snapshots,pg_commit_ts,pg_dynshmem,pg_serial,pg_twophase,pg_stat_tmp,pg_xact} 2>/dev/null || true
ok "Directorios de PostgreSQL verificados"

# --- Docker ---
info "Levantando contenedores (primera vez descarga ~1GB)..."
docker compose up -d

info "Esperando a que los APs estén listos (puede tardar ~1 min)..."
TRIES=0
until docker inspect WiFiChallengeLab-APs --format='{{.State.Health.Status}}' 2>/dev/null | grep -q healthy; do
    sleep 3
    TRIES=$((TRIES+1))
    [ "$TRIES" -gt 60 ] && fail "Los APs no arrancaron después de 3 minutos"
done
ok "APs operativos ($(docker exec WiFiChallengeLab-APs ip netns exec ns-ap pgrep -xc host_aps_apd 2>/dev/null) puntos de acceso)"

info "Habilitando NAT en el AP para tráfico WiFi de clientes..."
docker exec WiFiChallengeLab-APs ip netns exec ns-ap iptables -t nat -A POSTROUTING -o vpeer1 -j MASQUERADE 2>/dev/null || true

info "Aplicando personalización web..."
docker cp web/login.php WiFiChallengeLab-APs:/var/www/html/login.php
docker cp web/index.php WiFiChallengeLab-APs:/var/www/html/index.php

info "Esperando a que los clientes estén listos..."
TRIES=0
until docker inspect WiFiChallengeLab-Clients --format='{{.State.Health.Status}}' 2>/dev/null | grep -q healthy; do
    sleep 3
    TRIES=$((TRIES+1))
    [ "$TRIES" -gt 60 ] && fail "Los clientes no arrancaron después de 3 minutos"
done
ok "Clientes operativos"

info "Esperando a que los clientes WiFi obtengan IP (puede tardar ~2 min)..."
TRIES=0
until docker exec WiFiChallengeLab-Clients ip netns exec ns-client ip addr show wlan47 2>/dev/null | grep -q 'inet '; do
    sleep 5
    TRIES=$((TRIES+1))
    [ "$TRIES" -gt 40 ] && { echo -e "${YELLOW}[!] wlan47 no obtuvo IP — ejecuta manualmente: docker exec WiFiChallengeLab-Clients ip netns exec ns-client ip route add 8.8.8.8/32 via 192.168.10.1 dev wlan47${NC}"; break; }
done
if docker exec WiFiChallengeLab-Clients ip netns exec ns-client ip addr show wlan47 2>/dev/null | grep -q 'inet '; then
    docker exec WiFiChallengeLab-Clients ip netns exec ns-client ip route add 8.8.8.8/32 via 192.168.10.1 dev wlan47 2>/dev/null || true
    ok "Ruta DNS por WiFi configurada"
fi

info "Iniciando limpieza periódica de cookies para forzar re-autenticaciones..."
docker exec WiFiChallengeLab-Clients bash -c 'while true; do rm -f /tmp/userTest1 /tmp/userTest2 /tmp/userFree1 /tmp/userFree2 /tmp/userFree3 /tmp/userAnon1 /tmp/userAnon11 /tmp/userPhishing; sleep 60; done &' 2>/dev/null
ok "Clientes se re-autenticarán cada ~60 segundos"

echo ""
ok "Laboratorio desplegado correctamente"
echo ""
echo "  Interfaces de ataque:  wlan0 - wlan5"
echo "  Modo monitor:          sudo airmon-ng start wlan0"
echo "  Escanear redes:        sudo airodump-ng wlan0mon"
echo "  Apagar lab:            ./destroy.sh"
echo ""
