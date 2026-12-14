# Web — Panel de gestión de los APs

Archivos PHP y CSS del panel web al que acceden los clientes tras autenticarse en cada red WiFi. Contiene las flags (access keys) de cada reto.

## Estructura

```
web/
├── login.php      # Formulario de login — valida credenciales y muestra flags
├── index.php      # Página principal — muestra la flag según la red conectada
├── lab.php        # Panel de estado del laboratorio
├── logout.php     # Cierre de sesión
├── style.css      # Estilos del panel
└── script.js      # JavaScript del panel
```

## Notas

- Estos archivos se copian al contenedor de APs con `docker cp` durante el despliegue (`deploy.sh`).
- No se montan como volúmenes porque `startAPs.sh` usa `envsubst` sobre `/var/www/html/` y necesita permisos de escritura.
- Los nombres de usuario y dominio (MERIDIAN, r.torres, etc.) están personalizados respecto al proyecto original.
