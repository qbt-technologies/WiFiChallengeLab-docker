# Nzyme — Sistema de detección de intrusiones WiFi (WIDS)

Contenedor Docker con [nzyme](https://www.nzyme.org/), un WIDS que monitoriza el tráfico WiFi y detecta ataques como deauth, evil twin, etc.

## Estructura

```
nzyme/
├── Dockerfile                 # Imagen del contenedor
├── docker-entrypoint.sh       # Script de arranque
├── nzyme.conf.tmp             # Configuración (procesada con envsubst)
├── setRandomPass.sh           # Generador de contraseñas aleatorias
└── nzyme-logs/                # Datos de PostgreSQL (generados en runtime)
```

## Acceso

- **URL:** http://localhost:22900
- **Credenciales:** admin / admin

## Notas

- Nzyme se despliega automáticamente con `deploy.sh` junto al resto del lab.
- Usa una base de datos PostgreSQL en un contenedor separado (`nzyme-db`).
- La carpeta `nzyme-logs/data/` contiene archivos de PostgreSQL con permisos de root — es normal que aparezcan como "permiso denegado" en git.
