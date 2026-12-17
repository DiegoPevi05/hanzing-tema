# Créditos y optimización multimedia

Todas las fotografías, muestras de lona y videos en `semilla/img/` provienen del material oficial del cliente (Grupo Hanzing / FIERAFLEX y `grupohanzing.com`).

Se sustituyeron todas las fotos de archivo anteriores (`almacen-rollos`, `nave-rollos`, `muestra-amarilla`, `hule-cristal`) por fotografías reales del almacén, muestras y aplicaciones proporcionadas por el cliente.

## Optimización aplicada para web
- **Fotografías y muestras:** convertidas a **WebP** (calidad 85, esfuerzo máximo) y redimensionadas a resoluciones web adecuadas (máximo 1920 px en héroes, 1400 px en aplicaciones/galerías y 1000–1200 px en muestras de color).
- **Open Graph (`og-fieraflex.jpg`) y fichas técnicas descargables (`ficha-*.jpg`):** mantenidas en **JPEG progresivo optimizado** por compatibilidad con WhatsApp, redes sociales y descarga directa.
- **Logos (`logo-*.png`):** conservados en **PNG** con transparencia.
- **Videos (`video-*.mp4`):** recomprimidos en **H.264 (`yuv420p`) con `+faststart`** para reproducción progresiva instantánea, acompañados de carátulas (`*-poster.webp`).
