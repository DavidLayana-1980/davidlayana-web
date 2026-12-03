# DavidLayana Web — Arquitectura Multi-Marca

Ecosistema web centralizado bajo una arquitectura de monorepo que integra un portal de distribución minimalista en la raíz y dos plataformas independientes desarrolladas a medida sobre WordPress.

## Arquitectura del Sistema

```text
davidlayana-web/ (public_html)
├── index.html                  # Hub de distribución (Split-screen minimalista)
├── studio/                    # Subdominio: studio.davidlayana.com
│   └── wp-content/themes/
│       └── custom-studio/      # Tema personalizado para desarrollo web y SEO
└── shala/                      # Subdominio: shala.davidlayana.com
    └── wp-content/themes/
        └── tattva-shala/       # Tema personalizado para yoga y movimientos
```
