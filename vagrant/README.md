# Vagrant — Construcción de la VM

Scripts para generar una máquina virtual preconfigurada con todo el laboratorio instalado. Útil para distribuir el lab como OVA/QCOW2.

## Estructura

```
vagrant/
├── vagrantfile                # Definición de la VM (VirtualBox, VMware, Hyper-V, QEMU)
├── install.sh                 # Instalación base (Docker, dependencias)
├── installTools.sh            # Herramientas de ataque (aircrack-ng, hashcat, etc.)
├── installRDP.sh              # Escritorio remoto (xRDP)
└── create.sh                  # Script auxiliar para crear la VM
```

## Providers soportados

```bash
vagrant up virtualbox_vm                      # VirtualBox
vagrant up vmware_vm                          # VMware
vagrant up hyper-v_vm --provider=hyperv       # Hyper-V
vagrant up qemu_vm --provider=qemu            # QEMU/KVM
```

## Notas

- Si no usas Vagrant, puedes ejecutar `install.sh` directamente en una Debian 12 para instalar todo.
- El método recomendado para el curso es clonar el repo y usar `deploy.sh` directamente.
