# APs — Puntos de Acceso

Contenedor Docker que levanta los 21 puntos de acceso del laboratorio usando `hostapd` dentro de un network namespace (`ns-ap`).

## Estructura

```
APs/
├── Dockerfile                 # Imagen del contenedor
├── config/
│   ├── startAPs.sh            # Script principal — arranca todos los APs
│   ├── cronAPs.sh             # Tareas periódicas del contenedor
│   ├── decode_passwords.sh    # Decodifica contraseñas de wlan_config
│   ├── dnsmasq.conf.tmp       # Plantilla DHCP para las redes
│   ├── opennds.conf.tmp       # Portal cautivo (openNDS)
│   ├── ns-inet.sh             # Configuración del namespace de red
│   ├── open/                  # Configs hostapd — redes abiertas (OPN)
│   ├── psk/                   # Configs hostapd — redes WPA2 PSK
│   ├── wep/                   # Configs hostapd — redes WEP
│   ├── wpa3/                  # Configs hostapd — redes WPA3 SAE
│   ├── owe/                   # Configs hostapd — redes OWE
│   ├── mgt/                   # Configs hostapd — redes Enterprise
│   ├── freeradius/            # Servidor RADIUS (Enterprise)
│   └── html/                  # Plantillas web (.tmp) del panel
└── mac80211_hwsim/            # Módulo hwsim personalizado (WPS)
```

## Notas

- Todas las configuraciones usan variables del archivo `wlan_config` en la raíz del proyecto.
- Los archivos `.tmp` se procesan con `envsubst` al arrancar — no se pueden montar como volúmenes read-only.
- Las redes Enterprise (5 GHz, canal 44) requieren `cfg80211 ieee80211_regdom=US`. El script `deploy.sh` lo configura automáticamente.
