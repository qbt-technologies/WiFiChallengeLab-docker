# WiFiChallengeLab

Entorno de laboratorio para practicar ataques WiFi contra redes OPN, WEP, WPA2, WPA3 y Enterprise (MGT).

Fork personalizado de [WiFiChallengeLab-docker](https://github.com/r4ulcl/WiFiChallengeLab-docker) por [@r4ulcl](https://github.com/r4ulcl), con escenarios y nombres realistas.

## Requisitos

- Linux con kernel `mac80211_hwsim` (la mayoría de distros lo traen)
- Docker y Docker Compose
- 4 GB de RAM libres mínimo
- aircrack-ng, tshark, macchanger, mdk4, hashcat (para los ataques)

> **Aviso:** el lab usa `network_mode: host` y `privileged: true`. Ejecútalo dentro de una VM, nunca en tu host físico.

## Despliegue

```bash
git clone https://github.com/qbt-technologies/WiFiChallengeLab-docker
cd WiFiChallengeLab-docker
./deploy.sh
```

El script carga los módulos del kernel, levanta los contenedores, aplica la personalización y configura el tráfico de los clientes automáticamente.

## Uso

- Interfaces de ataque disponibles: `wlan0` a `wlan5`
- Poner en modo monitor: `sudo airmon-ng start wlan0`
- Escanear redes: `sudo airodump-ng wlan0mon`

## Apagar el laboratorio

```bash
./destroy.sh
```

## Redes disponibles

| Red | Tipo | Ataque |
|-----|------|--------|
| Hotel_Marbell_Free | OPN | Portal cautivo, MAC spoofing |
| Airport_WiFi | OPN oculta | Descubrimiento SSID |
| Farmacia_Lopez | WEP | Cracking WEP |
| CafeDelSol_5G | WPA2 PSK | Cracking PSK |
| Universidad_AD | WPA2 PSK | PMKID |
| Bufete_Roca | WPA2 PSK | Sin AP (cliente aislado) |
| Congreso_Tech2025 | WPS | PIN WPS |
| MERIDIAN-Corp | Enterprise | MSCHAPv2 / GTC |
| MERIDIAN-Regional | Enterprise | Relay |
| MERIDIAN-Global | Enterprise | EAP-TLS |
| MERIDIAN-IT | WPA3 SAE | Downgrade |
| CentroComercial_Free | OWE | Phishing OWE |
| SysAdmin_Net | WPA2 PSK | Fuerza bruta |
| MERIDIAN-Legacy | Enterprise | EAP-MD5 |
| Laboratorio_I+D | WPA2 | 6 GHz |

## Créditos

Proyecto original: [WiFiChallengeLab-docker](https://github.com/r4ulcl/WiFiChallengeLab-docker) por [r4ulcl](https://github.com/r4ulcl)

## Licencia

[GNU General Public License v3.0](LICENSE)
