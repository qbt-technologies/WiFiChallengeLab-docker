#!/bin/bash

cd "$(dirname "$0")"

echo "[*] Deteniendo contenedores..."
docker compose down 2>/dev/null

echo "[*] Descargando módulos del kernel..."
sudo modprobe -r mac80211_hwsim 2>/dev/null

echo "[+] Laboratorio eliminado."
