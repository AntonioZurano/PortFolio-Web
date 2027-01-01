# Changelog

El formato sigue Keep a Changelog. Este archivo registra solo cambios realizados en el repositorio.

## [Unreleased]

Este apartado registra cambios del repositorio. v1.1.0 se publicó en https://dev.antoniozurano.com desde el commit `32c9869317757d89e9b4bb2b65dbd39fa1061981`. No hay tag ni GitHub Release.

La corrección temporal de Contacto quedó después en `main` `ee66c9dae1c975a9a6bb0827b43411967a33cd8a`. El propietario comprobó en el sitio publicado el aviso y el correo directo.

El formulario propio de esta rama todavía no está en `main` ni publicado. El propietario lo ha probado en staging: llegaron el mensaje principal y el acuse, y Responder apuntaba a la dirección introducida. La Pull Request #5 sigue en borrador.

### Added

- Documentación de trabajo para agentes en `AGENTS.md`.
- Flujo de ramas, commits y revisión en `WORKFLOW.md`.
- Plan de fases F00 a F10 y decisiones D01 a D19 en `PROJECT_PLAN.md`.
- Estado de continuidad entre sesiones Cloud en `STATUS.md`.
- Procedimiento de despliegue anonimizado en `docs/DEPLOYMENT.md`.
- Política de transparencia y atribución del desarrollo asistido mediante agentes de IA.
- Sistema visual con tokens CSS, tema claro y tema oscuro.
- Ajuste de contraste en bordes de controles y campos de formulario, documentado como desviación de la paleta inicial.
- Cabecera superior responsive y pie de página compartido en las páginas principales.
- Selector manual de tema con persistencia en `localStorage`.
- Menú responsive con apertura y cierre accesibles, incluido el cierre con Escape.
- Declaraciones `font-face` de Poppins para los pesos 600 y 700 usados por la tipografía de títulos.
- Portada profesional en `index.html`, con estilos propios en `assets/css/home.css`.
- Presentación de tecnologías principales, tres proyectos destacados, especialidades, trayectoria resumida y cierre de contacto.
- Página Sobre mí renovada, con estilos acotados en `assets/css/about.css`.
- Página Currículum renovada, con estilos acotados en `assets/css/curriculum.css`.
- PDF aprobado `CV/CV_Antonio_Zurano_Desarrollador_Python_FullStack.pdf`, incorporado en el commit `4bc5cdb`.
- Página Proyectos renovada, con estilos acotados en `assets/css/portfolio.css`.
- Miniaturas WebP de Separador de Nóminas, Trofeos Zurano, Garbi Contraincendios, Correduría Tomás Periago, Carri Aluminios y Zurano y Blazquez.
- Página de Contacto renovada, con estilos acotados en `assets/css/contact.css`.
- Página de Agradecimiento renovada, con el mismo sistema visual.
- Imagen social `assets/img/og-image.jpg` de 1200 × 630 con el nombre, el perfil Full Stack Python y la fotografía actual.
- Pruebas estáticas y E2E con Playwright, y workflow de GitHub Actions para validar `feature/portfolio-v1.1.0` y los pull request hacia `main`.
- Registro de que el CI de F08 terminó correctamente en el run `53059741159` sobre `2416440ff04b3987753e7571d2841a5e7ec3c6bd`.
- Documentación del despliegue real de v1.1.0: `main` publicado, confirmación del propietario sobre el SHA de Plesk, copia de seguridad descargada y revisión del sitio publicado.
- Aviso temporal en Contacto y acción «Escribir por correo» hacia `mailto:azurano@outlook.es`.
- Formulario propio en `feature/formulario-propio`: campos obligatorios, endpoint PHP, PHPMailer 7.5.3 y acuse breve al visitante. Este cambio no está publicado. Las pruebas automatizadas no usan credenciales reales.
- `docs/CONTACT_FORM.md`, con el diseño, los tres estados y los límites del formulario.
- Límite de frecuencia que no trata la IP del proxy como si fuera cada visitante, y comprobaciones para que los scripts de prueba no se ejecuten por HTTP.
- Documentación del estado real: staging probado por el propietario, producción todavía con el enlace temporal, y certificado de `antoniozurano.com` y `mail.antoniozurano.com` con vencimiento el 1 de abril de 2027. La renovación automática no está verificada.

### Changed

- `README.md` describe la versión publicada, cómo ejecutar las pruebas, el estado de Contacto y dónde consultar el plan.
- En esta rama, Contacto vuelve a mostrar el formulario y conserva el enlace directo a `azurano@outlook.es`. Las pruebas usan un transporte de correo simulado.
- La navegación lateral de las páginas principales pasa a una cabecera superior.
- La fotografía personal se integra de forma provisional en la página de inicio.
- `STATUS.md`, `AGENTS.md` y `PROJECT_PLAN.md` registran la aprobación de F01 y el avance de F02.1.
- `blog.html` carga los tokens nuevos para que el CSS compartido no deje esa página sin estilos legibles. El contenido y el menú del blog no se han rediseñado.
- En móvil y tablet el selector de tema queda visible en la cabecera, junto al botón de menú.
- El botón de menú muestra el icono de hamburguesa cuando está cerrado y un cierre cuando está abierto.
- La portada deja de ser provisional: presenta a Antonio Zurano Blázquez como desarrollador Full Stack Python, con ubicación en Lorca, Murcia, e interés en oportunidades remotas.
- En escritorio el texto de la portada queda junto a la fotografía. En móvil y tablet el texto y las acciones aparecen primero y la fotografía queda centrada.
- El título, la descripción, Open Graph, Twitter y JSON-LD de la portada describen el contenido visible.
- Open Graph, Twitter y el JSON-LD `Person` de Inicio usan `assets/img/og-image.jpg`.
- El botón de descarga de la portada sigue apuntando a `CV/CV_Antonio_Zurano.pdf`. Desde F04 ese archivo contiene el PDF aprobado.
- `assets/css/layout.css` retira las reglas de la portada provisional y conserva los estilos de encabezado que sigue usando `gracias.html`.
- En pantallas de menos de 768 px, las acciones «Ver proyectos», «Descargar CV» y «Contactar» quedan en una columna, con botones del mismo ancho y separación uniforme.
- Las tarjetas de RentFlow Control y RetailFlow Backend describen la utilidad verificada de cada proyecto y conservan la etiqueta «En desarrollo · código privado».
- La tarjeta de CashFlow Control explica la gestión de caja y tesorería y mantiene el enlace al caso de estudio, la versión 3.3.1 y el despliegue documentado en Ubuntu.
- `sobre-mi.html` presenta la trayectoria en sistemas y telecomunicaciones, el trabajo freelance en desarrollo web desde 2022, el trabajo actual Full Stack Python, las especialidades y la forma de trabajo.
- Sobre mí deja el email y el teléfono en Contacto y enlaza Currículum, Proyectos y Contacto.
- El título y la descripción de Sobre mí describen el contenido visible. F07 añade canonical, Open Graph y Twitter.
- `curriculum.html` resume el CV aprobado: perfil, experiencia, competencias descriptivas, formación, certificación AZ-900, proyectos, idiomas y disponibilidad. El correo profesional visible es `azurano@outlook.es`.
- `CV/CV_Antonio_Zurano.pdf` pasa a ser una copia exacta del PDF aprobado, y se conserva el archivo con nombre descriptivo.
- `portafolio.html` deja la galería anterior y presenta proyectos de software como categoría principal y trabajos web como categoría secundaria.
- El título y la descripción de Proyectos describen el contenido visible. F07 añade canonical, Open Graph y Twitter.
- Inicio y Currículum enlazan las fichas de RentFlow Control, CashFlow Control y RetailFlow Backend. CashFlow Control conserva el enlace al caso de estudio. El botón «Ver proyectos» de la portada sigue apuntando a `#proyectos`.
- `STATUS.md`, `PROJECT_PLAN.md` y este archivo registran la validación visual, responsive y de teclado de F02.3. La revisión no requirió cambios de HTML, CSS ni JavaScript.
- `contacto.html` muestra Lorca, Murcia, el teléfono como enlace `tel:` y `azurano@outlook.es` como enlace `mailto:`. El perfil visible es Desarrollador Full Stack Python.
- El formulario de contacto de F06 asociaba cada etiqueta con su campo y usaba tipos válidos. El destino de FormSubmit era `azubla75@gmail.com` y `_cc` pasó a `azurano@outlook.es`. Esa vía falló en la web publicada. La corrección temporal propone retirarla de Contacto.
- Las pruebas de Contacto de esta corrección comprueban el aviso temporal, el enlace de correo y la ausencia de envío a `formsubmit.co`. No envían correos ni comprueban la web publicada.
- `gracias.html` usa el título «Mensaje enviado» y el texto «Gracias por tu mensaje. Te responderé en cuanto pueda.»
- Inicio, Sobre mí, Currículum, Proyectos y Contacto publican canonical, Open Graph y Twitter con el dominio `https://dev.antoniozurano.com`.
- `gracias.html` y `blog.html` usan `noindex, follow` y quedan fuera del sitemap.
- El sitemap lista solo Inicio, Sobre mí, Currículum, Proyectos y Contacto, con `lastmod` `2027-01-01`.
- `robots.txt` permite el rastreo de las páginas y de sus recursos, y declara el sitemap.
- La descripción de `manifest.json` identifica el portfolio como el de un desarrollador Full Stack Python.
- El título y la descripción de `blog.html` describen el archivo del blog, que sigue fuera del menú principal.
- Si el foco sale del menú móvil abierto, el menú se cierra y el foco permanece en el elemento de destino.
- Los enlaces del pie y varios controles de acción tienen un área interactiva mayor, sin cambiar la composición general.

### Removed

- Los PDF históricos `CV/CV Antonio Zurano_1.pdf` y `CV/CV_Antonio_Zurano_2.pdf`, que no estaban enlazados desde ninguna página ni recurso publicado.
- `assets/js/map.js`, los PNG de la primera versión que ya no se usaban ni se enlazaban, y el directorio `Maquetacion-Web/` con sus mockups.

### Fixed

- Las tecnologías de cada proyecto vuelven a quedar dentro de su tarjeta, con separación respecto a la tarjeta siguiente y sin recortar descripciones.
- La fotografía de la portada deja de adelantarse al texto en pantallas estrechas.
- Las tarjetas privadas de la portada dejan de repetir la ausencia de despliegue y de repositorio público como descripción principal.
- Sobre mí deja de publicar reseñas, logos de clientes, contadores y el bloque comentado de precios sin acreditar.
- Currículum deja de mezclar formación con experiencia, de usar barras y porcentajes de habilidades y de publicar identificadores de certificado sin verificar. El HTML cierra su estructura.
- Proyectos deja de publicar Esther Moreno Psicología, de atribuir SEO o PHP a medida sin evidencia y de usar las capturas PNG de varios megabytes.
- Contacto deja de mostrar el hueco del mapa, las etiquetas sin asociar, `type="name"` y el correo `info@antoniozurano.com`.
- En esta corrección del repositorio, Contacto deja de mostrar campos y el botón «Enviar mensaje» mientras el formulario no está disponible. No redirige a `gracias.html` al usar el correo. La web publicada observada el 1 de enero de 2027 todavía mostraba el formulario.
- El blog recibe el enlace de salto, un botón de menú con un solo icono según el estado, cierre con Escape, nombres accesibles y una jerarquía de encabezados que empieza en el `h1`. Los enlaces `href="#"` sin destino real quedan retirados.
- El cuarto artículo del blog, «Cómo maquetar una web», conserva la fecha visible `01/06/2024` y su atributo `datetime` pasa a `2024-06-01`.
- El workflow de validación usa `actions/checkout@v7`, `actions/setup-node@v7` y `actions/upload-artifact@v6`. Las pruebas del proyecto siguen en Node 22 y el workflow sigue sin desplegar.
- `WORKFLOW.md` deja de afirmar que no existen GitHub Actions.
