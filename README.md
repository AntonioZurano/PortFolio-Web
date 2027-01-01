# Portfolio profesional de Antonio Zurano

Portfolio publicado en [dev.antoniozurano.com](https://dev.antoniozurano.com).

Las páginas publicadas son una web estática. `main` contiene el merge normal `25202f073ada1771c08c54708976480c9dd65b33` de la Pull Request #5, procedente de `feature/formulario-propio`. Esa rama permanece y ya no es la ubicación exclusiva del formulario. El propietario hizo pull en Plesk y comprobó que Contacto publicado muestra el formulario y el enlace `mailto:azurano@outlook.es`. El sitio presenta el perfil profesional de desarrollador Full Stack Python, orientado a backend, datos, APIs REST, automatización e inteligencia artificial, junto con la experiencia previa en sistemas y telecomunicaciones.

No hay tag ni GitHub Release. El workflow validó la cabeza de la Pull Request #5. El push del merge a `main` no disparó CI. La publicación del formulario se identifica por la comprobación del propietario del contenido servido y por el envío real. Este entorno no ha verificado en Plesk el SHA exacto desplegado.

El diseño, la prueba de staging, el envío real de producción, la aceptación «250 OK» del relay, la purga de `assets/css/contact.css` y las rutas con 403 están en [docs/CONTACT_FORM.md](docs/CONTACT_FORM.md). El propietario probó el formulario en staging y después realizó un envío real en producción: apareció «Mensaje enviado», llegó el acuse y el mensaje principal llegó a `azurano@outlook.es`. Outlook lo clasificó inicialmente como spam. La prueba funcional queda verificada. No se promete que los mensajes futuros entren en la bandeja de entrada. El certificado de `antoniozurano.com` y `mail.antoniozurano.com` vence el 1 de abril de 2027. La renovación automática no está verificada.

## Estado del proyecto

- Publicado: formulario propio, comprobado por el propietario en https://dev.antoniozurano.com. El enlace `mailto:azurano@outlook.es` permanece visible
- Staging: conectado a `feature/formulario-propio` y probado por el propietario. No es producción
- Stack publicado: HTML5, CSS3 y JavaScript en las páginas, y un endpoint PHP para el formulario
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
- Contacto publicado: formulario propio y correo directo. El propietario comprobó un envío real en producción.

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
| Contacto | `contacto.html` | Formulario propio y enlace de correo. El propietario comprobó ambos en la web publicada |
| Agradecimiento | `gracias.html` | Destino tras un envío aceptado. El propietario vio «Mensaje enviado» en la prueba real de producción |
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

Los cambios se revisan y solo se publican con autorización expresa. La integración continua y el despliegue en producción son responsabilidades distintas. Un resultado correcto de CI no publica el sitio. El formulario está en `main` y el propietario lo comprobó en la web publicada.

## Desarrollo asistido por inteligencia artificial

v1.1.0 se desarrolló con agentes de IA bajo dirección del propietario. El propietario define los requisitos, dirige el trabajo y toma las decisiones de arquitectura.

La supervisión y la revisión corresponden al propietario. La revisión del sitio publicado cubrió las páginas, el CV y los recursos examinados. El propietario comprobó el formulario y un envío real en producción. El mensaje principal llegó a `azurano@outlook.es` y Outlook lo había clasificado como spam. Esa llegada no promete la bandeja de entrada en envíos futuros.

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
