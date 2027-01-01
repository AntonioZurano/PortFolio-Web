# Portfolio profesional de Antonio Zurano

Portfolio publicado en [dev.antoniozurano.com](https://dev.antoniozurano.com).

El sitio publicado es una web estática. `main` contiene el merge `ee66c9dae1c975a9a6bb0827b43411967a33cd8a` de la corrección temporal de Contacto. El propietario hizo pull en Plesk y comprobó que Contacto publicado muestra el aviso temporal y el enlace `mailto:azurano@outlook.es`. Esta rama añade un formulario propio. La Pull Request #5 sigue en borrador y no está fusionada. Presenta el perfil profesional de desarrollador Full Stack Python, orientado a backend, datos, APIs REST, automatización e inteligencia artificial, junto con la experiencia previa en sistemas y telecomunicaciones.

No hay tag ni GitHub Release. La publicación se identifica por el commit desplegado y por el contenido servido.

El formulario propio está implementado en esta rama y el propietario lo ha probado en staging. No está publicado: producción conserva el enlace temporal por correo. El diseño y los límites están en [docs/CONTACT_FORM.md](docs/CONTACT_FORM.md). La entrega en staging quedó comprobada por el propietario. Esa prueba no publica el formulario.

## Estado del proyecto

- Publicado: corrección temporal de Contacto, comprobada por el propietario
- En esta rama: formulario propio, sin publicar
- Staging: conectado a esta rama y probado por el propietario. No es producción
- Stack publicado: HTML5, CSS3 y JavaScript. El formulario de esta rama añade un endpoint PHP
- Rama de producción: `main`
- Plan de fases: [PROJECT_PLAN.md](PROJECT_PLAN.md)
- Estado de continuidad: [STATUS.md](STATUS.md)
- Despliegue: [docs/DEPLOYMENT.md](docs/DEPLOYMENT.md)
- Formulario: [docs/CONTACT_FORM.md](docs/CONTACT_FORM.md)

v2.0.0, prevista más adelante, contempla Astro y TypeScript. Esa migración no forma parte de v1.1.0.

## Tecnologías

- HTML5
- CSS3, con variables CSS y metodología BEM
- JavaScript para el menú responsive y el tema
- Poppins e iconos Font Awesome servidos desde el repositorio
- Contacto publicado: aviso temporal y correo directo. El formulario propio está probado en staging y todavía no está publicado.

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
├── contact/
├── docs/
│   ├── CONTACT_FORM.md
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
| Contacto | `contacto.html` | En esta rama: formulario propio y enlace de correo. En la web publicada, el propietario comprobó el aviso temporal y el correo directo |
| Agradecimiento | `gracias.html` | En staging, destino tras un envío aceptado. Producción no usa todavía ese flujo |
| Blog | `blog.html` | Contenido antiguo, fuera de la navegación |

## Desarrollo

Clonar el repositorio y servir los archivos en local:

```bash
git clone https://github.com/AntonioZurano/PortFolio-Web.git
cd PortFolio-Web
python3 -m http.server 8080 --bind 127.0.0.1
```

Abrir `http://127.0.0.1:8080`.

Ese servidor estático no ejecuta `contact/send.php`. Para probar el formulario en local hace falta PHP y el transporte simulado de las pruebas. El servidor de desarrollo debe permanecer en local. No exponerlo públicamente sin autorización.

## Pruebas

Hace falta Node 22 o posterior y PHP 8.3 o posterior. En GitHub Actions se usan Node 22 y PHP 8.4.

```bash
npm ci
npx playwright install --with-deps chromium
npm test
```

`npm test` ejecuta la comprobación estática, las pruebas del endpoint y la suite `@playwright/test` en Chromium. Las pruebas del formulario usan un transporte de correo simulado. No envían correos reales, no visitan producción y no usan credenciales SMTP. Un resultado correcto de CI no publica el sitio.

## Metodología

El flujo de trabajo está en [WORKFLOW.md](WORKFLOW.md). El plan de fases está en [PROJECT_PLAN.md](PROJECT_PLAN.md). El despliegue se describe, de forma anonimizada, en [docs/DEPLOYMENT.md](docs/DEPLOYMENT.md).

Los cambios se revisan y solo se publican con autorización expresa. La integración continua y el despliegue en producción son responsabilidades distintas. Un resultado correcto de CI no publica el sitio. El formulario de esta rama no está en `main` ni en la web publicada.

## Desarrollo asistido por inteligencia artificial

v1.1.0 se desarrolló con agentes de IA bajo dirección del propietario. El propietario define los requisitos, dirige el trabajo y toma las decisiones de arquitectura.

La supervisión y la revisión corresponden al propietario. La revisión del sitio publicado cubrió las páginas, el CV y los recursos examinados. El propietario comprobó la entrega del formulario en staging. Producción sigue con el enlace temporal por correo.

La publicación del sitio sigue siendo responsabilidad del propietario.

Las prácticas son el trabajo por fases, la revisión humana y la persistencia en GitHub. Las pruebas automatizadas y GitHub Actions validan el sitio. El despliegue en producción permanece separado de esa integración continua.

## Documentación relacionada

- [AGENTS.md](AGENTS.md)
- [STATUS.md](STATUS.md)
- [PROJECT_PLAN.md](PROJECT_PLAN.md)
- [WORKFLOW.md](WORKFLOW.md)
- [CHANGELOG.md](CHANGELOG.md)
- [docs/DEPLOYMENT.md](docs/DEPLOYMENT.md)
- [docs/CONTACT_FORM.md](docs/CONTACT_FORM.md)

## Contacto

- Sitio: [https://dev.antoniozurano.com](https://dev.antoniozurano.com)
- GitHub: [https://github.com/AntonioZurano](https://github.com/AntonioZurano)

## Licencia

Este proyecto usa la licencia MIT. Ver [LICENSE](LICENSE).
