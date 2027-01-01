# Portfolio profesional de Antonio Zurano

Portfolio publicado en [dev.antoniozurano.com](https://dev.antoniozurano.com).

El sitio es una web estática. La versión publicada es **v1.1.0**, correspondiente al commit `32c9869317757d89e9b4bb2b65dbd39fa1061981` de `main` y servida en https://dev.antoniozurano.com. El propietario confirma que el SHA desplegado en Plesk coincide con ese commit. Presenta el perfil profesional de desarrollador Full Stack Python, orientado a backend, datos, APIs REST, automatización e inteligencia artificial, junto con la experiencia previa en sistemas y telecomunicaciones.

No hay tag ni GitHub Release de v1.1.0. La publicación se identifica por ese commit de `main` y por el contenido servido.

En la revisión del 1 de enero de 2027, Contacto publicado seguía usando FormSubmit. El propietario intentó enviar el formulario: el navegador abrió `https://formsubmit.co/azubla75@gmail.com` y mostró `ERR_NAME_NOT_RESOLVED`. No se recibió el mensaje. La entrega no está verificada.

La corrección temporal propone que Contacto muestre un aviso y el correo directo `azurano@outlook.es`. Mientras no se observe el sitio después de publicarla, esa corrección no se da por desplegada. El formulario propio en el VPS queda para más adelante y todavía no está implementado.

## Estado del proyecto

- Versión publicada: v1.1.0, sin tag ni release de GitHub
- Stack: HTML5, CSS3 y JavaScript
- Sitio estático sin bundler. Node y Playwright se usan solo para las pruebas
- Rama de producción: `main`
- Plan de fases: [PROJECT_PLAN.md](PROJECT_PLAN.md)
- Estado de continuidad: [STATUS.md](STATUS.md)
- Despliegue: [docs/DEPLOYMENT.md](docs/DEPLOYMENT.md)

v2.0.0, prevista más adelante, contempla Astro y TypeScript. Esa migración no forma parte de v1.1.0.

## Tecnologías

- HTML5
- CSS3, con variables CSS y metodología BEM
- JavaScript para el menú responsive y el tema
- Poppins e iconos Font Awesome servidos desde el repositorio
- Contacto publicado, en la última observación, mediante FormSubmit. La corrección propuesta usa el correo directo. El formulario propio en el VPS no está implementado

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

| Página | Archivo | Contenido |
|---|---|---|
| Inicio | `index.html` | Presentación breve |
| Sobre mí | `sobre-mi.html` | Perfil y servicios |
| Currículum | `curriculum.html` | Formación, experiencia y certificaciones |
| Portfolio | `portafolio.html` | Proyectos publicados |
| Contacto | `contacto.html` | En esta revisión del repositorio: datos de contacto, aviso temporal y correo directo. En la web publicada observada el 1 de enero de 2027 seguía el formulario de FormSubmit |
| Agradecimiento | `gracias.html` | Página conservada. La corrección propuesta ya no redirige aquí desde Contacto |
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

Hace falta Node 22 o posterior. En GitHub Actions se usa Node 22.

```bash
npm ci
npx playwright install --with-deps chromium
npm test
```

`npm test` ejecuta `tests/static/check-site.mjs` y después la suite `@playwright/test` en Chromium. Playwright levanta un servidor estático local en `http://127.0.0.1:4173`. Las pruebas comprueban los archivos de esta revisión del repositorio. No envían correos, no visitan producción y no dependen de GitHub, Gmail, Outlook ni otros sitios externos. Un resultado correcto de CI no publica el sitio ni sustituye la comprobación de Contacto en la web publicada.

## Metodología

El flujo de trabajo está en [WORKFLOW.md](WORKFLOW.md). El plan de fases está en [PROJECT_PLAN.md](PROJECT_PLAN.md). El despliegue se describe, de forma anonimizada, en [docs/DEPLOYMENT.md](docs/DEPLOYMENT.md).

Los cambios se revisan y solo se publican con autorización expresa. La integración continua y el despliegue en producción son responsabilidades distintas. Un resultado correcto de CI no publica el sitio. La publicación de la corrección de Contacto queda pendiente de comprobar en https://dev.antoniozurano.com después de autorizarla.

## Desarrollo asistido por inteligencia artificial

v1.1.0 se desarrolló con agentes de IA bajo dirección del propietario. El propietario define los requisitos, dirige el trabajo y toma las decisiones de arquitectura.

La supervisión y la revisión corresponden al propietario. La revisión del sitio publicado cubrió las páginas, el CV y los recursos examinados. La entrega de mensajes no está verificada.

La publicación del sitio sigue siendo responsabilidad del propietario.

Las prácticas son el trabajo por fases, la revisión humana y la persistencia en GitHub. Las pruebas automatizadas y GitHub Actions validan el sitio. El despliegue en producción permanece separado de esa integración continua.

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
