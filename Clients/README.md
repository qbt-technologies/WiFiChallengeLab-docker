# Clients — Clientes WiFi simulados

Contenedor Docker que simula los clientes conectados a las distintas redes. Se ejecutan dentro de un network namespace (`ns-client`) y generan tráfico realista.

## Estructura

```
Clients/
├── Dockerfile                 # Imagen del contenedor
├── config/
│   ├── startClients.sh        # Script principal — conecta los clientes
│   ├── cronClients.sh         # Bucle de tráfico (HTTP, DNS, SMB)
│   ├── decode_passwords.sh    # Decodifica contraseñas de wlan_config
│   ├── ns-inet.sh             # Configuración del namespace de red
│   ├── openClient/            # Clientes de redes abiertas (OPN)
│   ├── pskClient/             # Clientes WPA2 PSK
│   ├── wepClient/             # Clientes WEP
│   ├── wpa3Client/            # Clientes WPA3 SAE
│   ├── oweClient/             # Clientes OWE
│   ├── mgtClient/             # Clientes Enterprise (wpa_supplicant)
│   ├── randmacClient/         # Clientes con MAC aleatoria
│   └── html/                  # Apache local para tests de aislamiento
```

## Tráfico generado

Los clientes generan tráfico en bucle cada ~10 segundos:

- **HTTP** — Login al panel web de cada red con sus credenciales
- **DNS** — Consultas a weather.com, neverssl.com, booking.com, gmail.com (capturables por WiFi)
- **SMB** — Autenticación contra servidores para escenarios de Responder
- **WEP** — Ping flood para generar IVs suficientes para cracking
- **Phishing** — Clientes OWE y TLS que envían credenciales a portales falsos

## Notas

- El archivo `cronClients.sh` se monta desde el host — los cambios se aplican al reiniciar el contenedor.
- La ruta DNS (`8.8.8.8 via WiFi`) se configura automáticamente en `deploy.sh`.
