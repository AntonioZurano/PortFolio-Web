# Portfolio profesional de Antonio Zurano

Portfolio publicado en [dev.antoniozurano.com](https://dev.antoniozurano.com).

El sitio es una web estática. La versión publicada es **v1.1.0**, integrada en `main` `32c9869317757d89e9b4bb2b65dbd39fa1061981` y servida en https://dev.antoniozurano.com. Presenta el perfil profesional de desarrollador Full Stack Python, orientado a backend, datos, APIs REST, automatización e inteligencia artificial, junto con la experiencia previa en sistemas y telecomunicaciones.

Una corrección temporal de Contacto está preparada y todavía no publicada. Sustituye el formulario, que falló en la web publicada, por un aviso y el correo directo.

## Estado del proyecto

- Versión objetivo: v1.1.0
- Stack actual: HTML5, CSS3 y JavaScript
- Sitio estático sin bundler. Node y Playwright se usan solo para las pruebas de F08
- Rama de producción: `main`
- Rama de trabajo de la corrección temporal: `cursor/contacto-correo-temporal-8fde`
- Documentación de continuidad: [STATUS.md](STATUS.md)

v2.0.0, prevista más adelante, contempla Astro y TypeScript. Esa migración no forma parte de v1.1.0.

## Tecnologías utilizadas ahora

- HTML5
- CSS3, con variables CSS y metodología BEM
- JavaScript para el menú responsive
- Poppins e iconos Font Awesome servidos desde el repositorio
- Contacto temporal mediante correo directo a `azurano@outlook.es`. El formulario propio en el VPS queda para más adelante

## Estructura principal

```plaintext
.
├── index.html
├── sobre-mi.html
├── curriculum.html
├── portafolio.html
├── contacto.html
├── gracias.html
├── blog.html
├── sitemap.xml
├── robots.txt
├── manifest.json
├── assets/
│   ├── css/
│   ├── js/
│   ├── img/
│   └── fonts/
├── CV/
├── docs/
│   └── DEPLOYMENT.md
├── AGENTS.md
├── WORKFLOW.md
├── PROJECT_PLAN.md
├── STATUS.md
├── CHANGELOG.md
└── README.md
```

`blog.html` existe y permanece fuera del menú. Los mockups de la primera versión ya no forman parte del repositorio.

## Páginas

| Página | Archivo | Función actual |
|---|---|---|
| Inicio | `index.html` | Presentación breve |
| Sobre mí | `sobre-mi.html` | Perfil y servicios |
| Currículum | `curriculum.html` | Formación, experiencia y certificaciones |
| Portfolio | `portafolio.html` | Proyectos publicados |
| Contacto | `contacto.html` | Datos de contacto, aviso temporal y correo directo |
| Agradecimiento | `gracias.html` | Página conservada; Contacto ya no redirige aquí |
| Blog | `blog.html` | Contenido antiguo, fuera de la navegación |

## Desarrollo

Clonar el repositorio y servir los archivos en local:

```bash
git clone https://github.com/AntonioZurano/PortFolio-Web.git
cd PortFolio-Web
python3 -m http.server 8080 --bind 127.0.0.1
```

Abrir `http://127.0.0.1:8080`.

El servidor de desarrollo debe permanecer en local. No exponerlo públicamente sin autorización.

## Pruebas

Hace falta Node 22 o posterior. En GitHub Actions se usa Node 22. Cursor Cloud puede usar Node 24.

```bash
npm ci
npx playwright install --with-deps chromium
npm test
```

`npm test` ejecuta `tests/static/check-site.mjs` y después la suite `@playwright/test` en Chromium. Playwright levanta un servidor estático local en `http://127.0.0.1:4173`. Las pruebas no envían correos, no visitan producción y no dependen de GitHub, Gmail, Outlook ni otros sitios externos. Un resultado correcto de CI no publica el sitio.

## Metodología

El trabajo de v1.1.0 se hace en Cursor Cloud. GitHub es la fuente de persistencia.

El flujo está descrito en [WORKFLOW.md](WORKFLOW.md). El plan de fases está en [PROJECT_PLAN.md](PROJECT_PLAN.md). Las instrucciones para agentes están en [AGENTS.md](AGENTS.md). El despliegue se describe, de forma anonimizada, en [docs/DEPLOYMENT.md](docs/DEPLOYMENT.md).

Los cambios se preparan por fases, se revisan y solo se confirman con autorización expresa. La integración continua y el despliegue en producción son responsabilidades distintas. El despliegue usa Plesk y la rama `main`. El propietario confirma que Plesk tiene desplegado `32c9869317757d89e9b4bb2b65dbd39fa1061981`. Este repositorio no sustituye esa confirmación por un acceso al panel. La corrección temporal de Contacto no está desplegada.

## Desarrollo asistido por inteligencia artificial

Esta versión se desarrolla en Cursor Cloud con agentes de IA. El propietario define los requisitos, dirige el trabajo y toma las decisiones de arquitectura. Los agentes preparan cambios dentro de la fase autorizada.

La supervisión y la revisión de esos cambios corresponden al propietario. El código y la documentación generados se validan antes de aceptarlos. La revisión del sitio publicado cubrió las páginas, el CV y los recursos examinados. La entrega de mensajes no está verificada.

La atribución de los commits conserva, cuando Cursor Cloud la genera, el trabajo del agente y la participación del propietario. La publicación del sitio sigue siendo responsabilidad del propietario.

Las prácticas actuales son el trabajo por fases, la revisión humana y la persistencia en GitHub. F08 añade pruebas automatizadas y GitHub Actions. El despliegue en producción permanece separado de esa integración continua.

## Documentación relacionada

- [AGENTS.md](AGENTS.md)
- [STATUS.md](STATUS.md)
- [PROJECT_PLAN.md](PROJECT_PLAN.md)
- [WORKFLOW.md](WORKFLOW.md)
- [CHANGELOG.md](CHANGELOG.md)
- [docs/DEPLOYMENT.md](docs/DEPLOYMENT.md)

## Contacto

- Sitio: [https://dev.antoniozurano.com](https://dev.antoniozurano.com)
- GitHub: [https://github.com/AntonioZurano](https://github.com/AntonioZurano)

## Licencia

Este proyecto usa la licencia MIT. Ver [LICENSE](LICENSE).
