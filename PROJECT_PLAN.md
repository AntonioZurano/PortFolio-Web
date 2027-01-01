# Plan de trabajo v1.1.0

## Objetivo

Actualizar el portfolio publicado en https://dev.antoniozurano.com para presentar a Antonio Zurano Blázquez como desarrollador Full Stack Python, con experiencia en backend, datos, APIs REST, automatización e inteligencia artificial, y con trayectoria previa en sistemas y telecomunicaciones. v1.1.0 quedó publicada el 1 de enero de 2027 en `main` `32c9869317757d89e9b4bb2b65dbd39fa1061981`. No hay tag ni GitHub Release. La corrección temporal de Contacto fue posterior a esa publicación y el propietario la comprobó entonces en la web publicada. El formulario propio es una fase posterior. Se implementó en `feature/formulario-propio`, el propietario lo probó en staging, y la Pull Request #5 se fusionó en `main` mediante merge normal. `main` contiene ahora `25202f073ada1771c08c54708976480c9dd65b33`. Esa rama permanece y ya no es la ubicación exclusiva del formulario. El propietario hizo pull en Plesk y comprobó que https://dev.antoniozurano.com muestra el formulario y el enlace `mailto:azurano@outlook.es`. Un envío real en producción mostró «Mensaje enviado», entregó el acuse y el mensaje principal llegó a `azurano@outlook.es`. Outlook lo clasificó inicialmente como spam. La prueba funcional queda verificada. No se promete la bandeja de entrada en envíos futuros. El SHA exacto desplegado en Plesk no está verificado: solo consta esa observación y la prueba real. El log del 1 de enero de 2027 a las 15:50 muestra la aceptación «250 OK» del relay. El aspecto incorrecto inicial de los campos se resolvió purgando `assets/css/contact.css` en Cloudflare. Las rutas sensibles probadas en producción respondieron 403, aparte de staging. El certificado vence el 1 de abril de 2027 y la renovación automática no está verificada. El workflow validó la cabeza de la Pull Request #5. El push del merge a `main` no disparó CI.

El sitio debe servir a reclutadores y a clientes profesionales. No se inventan experiencia, certificaciones, clientes, métricas ni estados de proyecto.

## Decisiones de arquitectura

| Id | Decisión |
|---|---|
| D01 | Mantener HTML5, CSS3 y JavaScript. |
| D02 | Reservar Astro y TypeScript para v2.0.0. |
| D03 | Mantener el alojamiento actual mediante Plesk. |
| D04 | Mantener `main` como rama de producción. |
| D05 | El trabajo de v1.1.0 se hizo en `feature/portfolio-v1.1.0`. Una corrección posterior autorizada parte del `main` publicado, en la rama indicada para ese trabajo. |
| D06 | No integrar la rama histórica `dev`. |
| D07 | FormSubmit falló en la web publicada. La corrección temporal quedó después en `main` y el propietario comprobó entonces el aviso y el correo directo. El formulario propio se desarrolló en `feature/formulario-propio`, se probó en staging y quedó en `main` con el merge normal de la Pull Request #5. Esa rama permanece. El propietario comprobó el formulario en producción y un envío real. Outlook clasificó el mensaje principal como spam. No se promete la bandeja de entrada en envíos futuros. El enlace `mailto:azurano@outlook.es` permanece visible. |
| D08 | Retirar el mapa de Google Maps en F06. |
| D09 | Optimizar imágenes y utilizar WebP. |
| D10 | Incorporar Playwright y GitHub Actions en F08. |
| D11 | Mantener el blog fuera del menú hasta v2. |
| D12 | Retirar cifras y testimonios sin acreditar. |
| D13 | Mantener WordPress como categoría secundaria. |
| D14 | No introducir backend ni base de datos en v1.1.0. |
| D15 | Utilizar Cursor Cloud como entorno principal de desarrollo para esta versión. |
| D16 | Utilizar GitHub como fuente de persistencia y continuidad entre sesiones Cloud. |
| D17 | Realizar commits y push por fases previamente revisadas y autorizadas. |
| D18 | Mantener separadas las responsabilidades de integración continua y despliegue en producción. |
| D19 | Aceptar la atribución automática legítima de Cursor Cloud. Cursor Agent puede figurar como autor cuando el trabajo corresponde al agente Cloud, y Antonio Zurano Blázquez puede figurar como coautor cuando corresponde a su participación en la definición, dirección y desarrollo del proyecto. No ocultar ni reescribir esas atribuciones. El propietario conserva la supervisión, la revisión y la responsabilidad de la publicación. |
| D20 | Aplicar un rediseño visual tecnológico moderno. |
| D21 | Mantener la fotografía personal existente. |
| D22 | Implementar modo claro y modo oscuro. |
| D23 | Incorporar un selector manual de tema. |
| D24 | Detectar inicialmente la preferencia del sistema operativo mediante `prefers-color-scheme`. |
| D25 | Persistir la elección manual mediante `localStorage`. |
| D26 | Sustituir la navegación lateral por una navegación superior responsive. |
| D27 | Mantener el turquesa como identidad visual, combinado con azul marino. |
| D28 | Utilizar HTML5, CSS3 y JavaScript nativo durante toda v1.1.0. |

No se crea un directorio de ADR en esta versión.

## Objetivos iniciales de calidad

- Navegación funcional por teclado.
- Diseño responsive.
- Ausencia de errores JavaScript.
- Enlaces internos válidos.
- Acceso al CV actualizado, cuando ese archivo exista y esté aprobado.
- Imágenes optimizadas.
- Objetivo de 300 KB por miniatura de proyecto.
- Metadatos individuales por página.
- Revisión de accesibilidad y rendimiento.
- Pruebas sin enviar mensajes reales.
- Compatibilidad con navegadores modernos.

Resoluciones de referencia:

- 360 x 800
- 390 x 844
- 768 x 1024
- 1024 x 768
- 1440 x 900
- 1920 x 1080

## Hallazgos de F00 que condicionan el plan

- Contenido profesional desactualizado y home con poca información.
- Sidebar y menú duplicados entre páginas.
- CV enlazado fechado en julio de 2025.
- Portfolio centrado en sitios WordPress.
- Imágenes de proyecto muy pesadas y recursos sin uso.
- Contraste insuficiente, menú móvil en un `div` y falta de enlace para saltar al contenido.
- Formulario con etiquetas mal asociadas y `type="name"`.
- Mapa de contacto sin cargar. En la auditoría, `map.js`, `alert.js` y `loader.css` no estaban enlazados. F09 retira después `map.js`.
- Errores de marcado y detalles CSS.
- SEO genérico fuera de la home e imagen Open Graph inexistente.
- `robots.txt` restringe CSS y JavaScript.
- Enlaces con destino `#`.
- Copyright, README y blog desactualizados.
- Mockups antiguos rastreados por Git. F09 retira después `Maquetacion-Web/` y los PNG de la primera versión que ya no se usan.
- `main` sin protección y sin GitHub Actions.
- El commit exclusivo de `dev` no se recupera.

## Fases

### F00 — Auditoría inicial

- Objetivo: conocer el estado del repositorio, del sitio y del despliegue.
- Alcance: preflight, revisión estática, comprobación local en navegador y consulta de solo lectura.
- Archivos previstos: ninguno.
- Criterios de aceptación: informe F00 entregado; rama local creada desde el SHA aprobado; sin cambios de aplicación.
- Dependencias: ninguna.
- Validaciones: preflight, fetch, inventario y revisión de páginas.
- Estado: completada y aceptada.

### F01 — Documentación y metodología

- Objetivo: dejar documentado el trabajo de v1.1.0 y la continuidad en Cursor Cloud.
- Alcance: solo documentación autorizada.
- Archivos previstos: `AGENTS.md`, `README.md`, `WORKFLOW.md`, `PROJECT_PLAN.md`, `STATUS.md`, `CHANGELOG.md`, `docs/DEPLOYMENT.md`.
- Criterios de aceptación: documentos coherentes; decisiones D01-D19 registradas; sin cambios en HTML, CSS, JS, imágenes ni PDF; sin commit ni push hasta autorización.
- Dependencias: F00 aceptada.
- Validaciones: estado de Git, inventario documental, enlaces relativos y ausencia de datos sensibles.
- Estado: completada y aprobada.

### F02.1 — Sistema visual, navegación y temas

- Objetivo: crear la base visual compartida del portfolio.
- Alcance: tokens, temas claro y oscuro, cabecera superior, menú responsive, pie de página y estructura común de las páginas principales.
- Archivos previstos: HTML principal, CSS, JavaScript de navegación y tema, y documentación de continuidad.
- Criterios de aceptación: navegación superior coherente; temas persistentes; fotografía personal conservada; contenido interior no reescrito.
- Dependencias: F01 y F01.1 aprobadas.
- Validaciones: navegación, teclado, temas, resoluciones de referencia y ausencia de regresiones graves.
- Estado: completada y persistida en `7326986aff50840e318d850b4765f3fdcb1fb313`.

#### F02.1.1 — Revisión visual previa a persistencia

- Objetivo: revisar en navegador el resultado local de F02.1 antes de persistirlo.
- Alcance: preflight, capturas reales, comprobaciones funcionales y registro de notas para F02.2, sin modificar código.
- Estado: realizada.

#### F02.1.2 — Ajustes visuales y persistencia

- Objetivo: corregir defectos puntuales detectados en la revisión y persistir F02.1 en `feature/portfolio-v1.1.0`.
- Correcciones realizadas: las tecnologías de cada proyecto quedan dentro de su tarjeta; el selector de tema permanece visible junto al botón de menú en móvil y tablet; el menú muestra hamburguesa o cierre según su estado.
- Conservado: identidad, paleta, temas, tipografía, navegación superior, pie, fotografía original y arquitectura HTML, CSS y JavaScript.
- Fuera de alcance: nuevo contenido de portada, reescritura de páginas interiores y rediseño definitivo de proyectos.
- Estado: completada y persistida. El commit de F02.1 es `7326986aff50840e318d850b4765f3fdcb1fb313`.

### F02.2 — Diseño y contenido de la portada

- Objetivo: presentar en la home el perfil profesional objetivo.
- Alcance: contenido, estructura y metadatos de `index.html`, con estilos propios de portada en `assets/css/home.css`.
- Archivos previstos: `index.html` y los estilos que la portada necesite.
- Criterios de aceptación: la home identifica el perfil Full Stack Python; incluye acceso a proyectos, currículum y contacto; no afirma experiencia no confirmada; tiene título y descripción propios.
- Dependencias: F02.1 revisada y persistida.
- Validaciones: revisión de contenido, navegación y vista local en ambos temas y en las resoluciones de referencia.
- Realizado: presentación profesional, tecnologías breves, tres proyectos con estado visible, especialidades, trayectoria y cierre de contacto. En escritorio el texto queda junto a la fotografía. En móvil y tablet el texto y las acciones van primero y la foto queda centrada. Por debajo de 768 px las tres acciones de la presentación forman una columna de botones del mismo ancho. Las tarjetas de RentFlow Control y RetailFlow Backend describen su utilidad verificada y conservan la etiqueta de desarrollo y código privado. CashFlow Control mantiene el enlace al caso de estudio, la versión 3.3.1 y el despliegue documentado en Ubuntu. F07 sustituye la imagen Open Graph temporal por `assets/img/og-image.jpg`. El PDF enlazado es el aprobado desde F04.
- Estado: completada y persistida. El SHA se verifica después del push y no se registra en este mismo cambio.

### F02.3 — Validación visual y responsive

- Objetivo: comprobar el sistema visual y la portada en las resoluciones de referencia y en ambos temas.
- Alcance: revisión visual, responsive y de accesibilidad de lo entregado en F02.1 y F02.2.
- Archivos previstos: ajustes derivados de esa revisión.
- Criterios de aceptación: las resoluciones de referencia no rompen el layout; ambos temas son legibles; la navegación es usable por teclado.
- Dependencias: F02.2.
- Validaciones: revisión local en navegador.
- Realizado: revisión local en Chrome, en tema claro y oscuro, a 360, 390, 768, 1024, 1440 y 1920 px, sobre Inicio, Sobre mí, Currículum, Proyectos, Contacto y Agradecimiento. El blog se revisó porque carga los tokens visuales. No hubo desbordamiento horizontal ni imágenes locales rotas. La portada mantiene el texto antes de la fotografía en pantallas estrechas, la fotografía junto al texto desde escritorio y las tres acciones de la presentación con el mismo ancho por debajo de 768 px. El enlace de salto, la navegación, el menú móvil, Escape, el retorno del foco y el selector de tema se recorrieron con teclado. El tema elegido persiste entre páginas y, sin elección guardada, se aplica la preferencia del sistema. No hizo falta un ajuste de código. Quedan documentados, fuera de esta fase, el formulario y el mapa de Contacto, la página de agradecimiento, el blog fuera del sistema compartido y el foco que sale del menú móvil abierto al seguir tabulando.
- Estado: completada y persistida. El SHA se verifica después del push y no se registra en este mismo cambio. Al cerrar la fase quedó pendiente la revisión del propietario. La integración posterior quedó en el Pull Request #3.

### F03 — Renovación de Sobre mí

- Objetivo: explicar trayectoria, servicios y forma de trabajo con datos confirmados.
- Alcance: `sobre-mi.html`.
- Archivos previstos: `sobre-mi.html` y el CSS acotado que esa página necesite.
- Criterios de aceptación: el texto distingue experiencia consolidada y formación; se retiran cifras y testimonios sin acreditar; no quedan enlaces `#` de clientes sin destino real.
- Dependencias: F02.
- Validaciones: revisión de contenido y enlaces.
- Realizado: presentación, trayectoria, trabajo actual, especialidades, forma de trabajo y cierre con datos confirmados. La trayectoria distingue más de 20 años en sistemas y telecomunicaciones, el trabajo freelance en desarrollo web desde 2022 según el CV disponible, y la formación reciente sin centros, títulos ni fechas. Email y teléfono quedan en Contacto. Se retiran reseñas, logos de clientes, contadores y el bloque comentado de precios. La página tiene título y descripción propios. F07 añade canonical, Open Graph y Twitter. JSON-LD permanece solo en Inicio. Los estilos nuevos están en `assets/css/about.css`.
- Estado: completada y persistida. El SHA se verifica después del push y no se registra en este mismo cambio. Al cerrar la fase quedó pendiente la revisión del propietario. La integración posterior quedó en el Pull Request #3.

### F04 — Currículum y formación

- Objetivo: alinear la página de currículum y el PDF descargable con la información aprobada.
- Alcance: `curriculum.html` y el CV, cuando el propietario entregue el archivo actualizado.
- Archivos previstos: `curriculum.html`, `CV/CV_Antonio_Zurano.pdf` u otro PDF aprobado.
- Criterios de aceptación: formación y experiencia están separadas; el HTML cierra su estructura; el botón de descarga apunta al PDF aprobado; no se publican certificaciones no confirmadas.
- Dependencias: F03 y CV actualizado.
- Validaciones: descarga local del PDF y revisión de contenido.
- Realizado: `curriculum.html` resume el CV aprobado, con perfil, experiencia, competencias, formación, certificación, proyectos, idiomas y disponibilidad. Formación y experiencia quedan separadas. Las barras y los identificadores de certificado se retiran. El correo profesional visible es `azurano@outlook.es`. `contacto.html` no se modifica. RentFlow Control figura con Django 5.2 y PostgreSQL. RetailFlow Backend y RentFlow Control se identifican como proyectos en desarrollo y de código privado. El proyecto de extractos financieros se describe según el CV, sin presentar publicación ni despliegue. CashFlow Control enlaza su caso de estudio público. La ruta pública de descarga sigue siendo `CV/CV_Antonio_Zurano.pdf`, con los bytes del PDF aprobado. Se conserva también `CV/CV_Antonio_Zurano_Desarrollador_Python_FullStack.pdf`. Los estilos nuevos están en `assets/css/curriculum.css`. El título y la descripción son propios. F07 añade canonical, Open Graph y Twitter. JSON-LD permanece solo en Inicio.
- Estado: completada y persistida. El SHA se verifica después del push y no se registra en este mismo cambio. Al cerrar la fase quedó pendiente la revisión del propietario. La integración posterior quedó en el Pull Request #3.

### F05 — Portfolio de proyectos

- Objetivo: mostrar proyectos verificados, con WordPress como categoría secundaria.
- Alcance: `portafolio.html` y las imágenes necesarias.
- Archivos previstos: `portafolio.html`, miniaturas optimizadas.
- Criterios de aceptación: cada proyecto publicado tiene contenido y estado verificados; las miniaturas tienden al objetivo de 300 KB; no se enlazan repositorios privados como si fueran públicos.
- Dependencias: F04 e información confirmada de cada proyecto.
- Validaciones: enlaces, peso de imágenes y revisión visual.
- Realizado: `portafolio.html` presenta primero CashFlow Control, RentFlow Control, RetailFlow Backend y Separador de Nóminas, y después Trofeos Zurano, Garbi Contraincendios, Correduría Tomás Periago, Carri Aluminios y Zurano y Blazquez. Cada ficha dice qué es el proyecto, el trabajo realizado, las tecnologías, el estado actual y el enlace público cuando existe. CashFlow, RentFlow y RetailFlow usan tarjetas tipográficas. Las miniaturas nuevas están en WebP y por debajo de 300 KB. Los estilos nuevos están en `assets/css/portfolio.css`. El título y la descripción son propios. Inicio y Currículum enlazan las fichas de los tres proyectos que ya mostraban. El botón «Ver proyectos» sigue apuntando a `#proyectos`. Quedan fuera Esther Moreno Psicología, el procesamiento de extractos financieros, E.S. Aguaderas y las automatizaciones sin caso público comprobado. F07 añade canonical, Open Graph y Twitter. JSON-LD permanece solo en Inicio.
- Estado: completada y persistida. El SHA se verifica después del push y no se registra en este mismo cambio. Al cerrar la fase quedó pendiente la revisión del propietario. La integración posterior quedó en el Pull Request #3.

La portada de F02.2 ya presenta tres proyectos con el estado comprobado en esa fase. F05 renueva `portafolio.html` y enlaza esas fichas.

Candidatos para F05:

- CashFlow Control: caso de estudio público `AntonioZurano/cashflow-control-case-study`; código privado; versión documentada 3.3.1.
- RetailFlow Backend: API de inventario con movimientos de stock, validación y bloqueo ante salidas simultáneas; repositorio privado; sin despliegue afirmado.
- RentFlow Control: gestión de alquileres en desarrollo con Django y PostgreSQL, con contratos, cargos de renta, cobros y generación de rentas a demanda, y sin interfaz de negocio; repositorio privado; sin despliegue.
- Separador de Nóminas
- E.S. Aguaderas
- Automatizaciones con inteligencia artificial
- Proyectos corporativos WordPress

En proyectos privados se usarán casos de estudio públicos, capturas anonimizadas y documentación autorizada por el propietario. La portada no reutiliza capturas privadas ni el SVG del caso de estudio.

### F06 — Contacto y agradecimiento

- Objetivo: dejar un contacto usable, accesible y sin mapa de Google.
- Alcance: `contacto.html` y `gracias.html`. En F06, FormSubmit se mantuvo de forma provisional.
- Archivos previstos: `contacto.html`, `gracias.html`, y JavaScript o CSS asociados si hacen falta.
- Criterios de aceptación: el mapa de Google Maps queda retirado; las etiquetas quedan asociadas a los campos; el tipo del campo nombre es válido; `gracias.html` es coherente con el resto del sitio; las pruebas no envían mensajes reales.
- Dependencias: F05.
- Validaciones: revisión del formulario sin envío real y navegación hasta la página de agradecimiento mediante acceso directo.
- Realizado: `contacto.html` muestra Lorca, Murcia, el interés en oportunidades remotas, el teléfono `+34 617 414 350` como enlace `tel:`, el correo `azurano@outlook.es` como enlace `mailto:` y el perfil Desarrollador Full Stack Python. El mapa, el loader y el hueco vacío quedan retirados. El formulario usa etiquetas visibles asociadas a los campos, `type="text"` en nombre y asunto, `type="email"` en el correo y los cuatro campos obligatorios. En F06 la acción era `https://formsubmit.co/azubla75@gmail.com`. `_cc` pasó a `azurano@outlook.es`. Esa acción estaba en la web publicada observada el 1 de enero de 2027. En F06 se mantuvieron `_captcha`, `_autoresponse` y `_next`. `gracias.html` tiene un único `h1` «Mensaje enviado», el texto aprobado y el enlace «Volver al inicio», y se abre de forma directa. Los estilos nuevos están en `assets/css/contact.css`. En F06, `map.js`, `alert.js` y `loader.css` seguían en el repositorio y no se enlazaban. F09 retira `map.js`. `alert.js` y `loader.css` siguen sin enlazarse. F07 añade canonical, Open Graph y Twitter a Contacto. Agradecimiento queda en `noindex, follow` y fuera del sitemap. JSON-LD permanece solo en Inicio.
- Estado: completada y persistida. El SHA se verifica después del push y no se registra en este mismo cambio. Al cerrar la fase quedó pendiente la revisión del propietario. La integración posterior quedó en el Pull Request #3. La entrega real del formulario no se ha verificado. El intento posterior del propietario sobre la web publicada falló con `ERR_NAME_NOT_RESOLVED`.

### F07 — SEO, accesibilidad y responsive

- Objetivo: corregir los problemas transversales que no pertenecen a una sola página.
- Alcance: metadatos, contraste, teclado, menú móvil, `robots.txt`, `sitemap.xml` e imagen Open Graph.
- Archivos previstos: páginas HTML, CSS, `robots.txt`, `sitemap.xml` y recursos SEO necesarios.
- Criterios de aceptación: cada página pública tiene metadatos propios; existe imagen Open Graph; la navegación es usable por teclado; hay enlace para saltar al contenido; el menú móvil es un control accesible; las resoluciones de referencia no rompen el layout.
- Dependencias: F02 a F06.
- Validaciones: revisión de teclado, contraste, responsive y metadatos.
- Realizado: Inicio, Sobre mí, Currículum, Proyectos y Contacto conservan su título y descripción y reciben canonical, Open Graph y Twitter con URL absolutas de `https://dev.antoniozurano.com` y la imagen `assets/img/og-image.jpg` (1200 × 630, 48 700 bytes). El JSON-LD `Person` de Inicio usa esa imagen y no se duplica en las demás páginas. `gracias.html` y `blog.html` quedan en `noindex, follow` y fuera del sitemap. El blog sigue fuera del menú principal. Se corrigen su título, su descripción, el enlace de salto, el destino `main`, el botón de menú, los nombres accesibles, los enlaces `href="#"` y la jerarquía de encabezados. La corrección posterior `d4452416fb695387c95ef5cbfe837cfd5f148115` conserva la fecha visible `01/06/2024` del cuarto artículo y cambia su `datetime` a `2024-06-01`. `robots.txt` permite el rastreo y declara el sitemap. El sitemap contiene solo las cinco páginas indexables, con `lastmod` `2027-01-01` porque F07 modifica los metadatos de esas páginas. `manifest.json` describe el perfil Full Stack Python. Se retiran `CV/CV Antonio Zurano_1.pdf` y `CV/CV_Antonio_Zurano_2.pdf` porque ninguna página ni recurso publicado los enlazaba. Se conservan `CV/CV_Antonio_Zurano.pdf` y `CV/CV_Antonio_Zurano_Desarrollador_Python_FullStack.pdf`. En móvil, si el foco sale del menú abierto, el menú se cierra y el foco permanece en el destino. No hay ciclo de Tab ni diálogo modal. Los enlaces del pie y varios controles de acción aumentan su área interactiva.
- Estado: completada y persistida. El SHA se verifica después del push y no se registra en este mismo cambio. Al cerrar la fase quedó pendiente la revisión del propietario. La integración posterior quedó en el Pull Request #3. En F07 no se comprobó la respuesta del servidor de producción. F10 la comprobó después para v1.1.0.

### F08 — Pruebas automatizadas y CI

- Objetivo: incorporar Playwright y GitHub Actions para validar el sitio estático.
- Alcance: pruebas y workflow de calidad. Esto no despliega producción.
- Archivos previstos: configuración de pruebas y workflow, solo en esta fase y con autorización.
- Criterios de aceptación: las pruebas cubren navegación, páginas principales y errores relevantes; GitHub Actions ejecuta esas comprobaciones; no se envían formularios reales.
- Dependencias: F07 y autorización para instalar dependencias y crear el workflow.
- Validaciones: ejecución local de las pruebas y lectura del resultado de CI cuando exista.
- Realizado: la suite usa `@playwright/test` 1.66.1, Chromium y un servidor estático local en el puerto 4173. `npm test` ejecuta la comprobación estática y las pruebas E2E. El workflow `Validate static site` corre en push a `feature/portfolio-v1.1.0` y en pull request hacia `main`, con Node 22 y permisos `contents: read`. No despliega ni llama a Plesk.
- Estado: completada. El CI del run `53059741159` terminó correctamente sobre `2416440ff04b3987753e7571d2841a5e7ec3c6bd`. Al cerrar F08, F10 seguía pendiente. F10 quedó cerrada después con la publicación de v1.1.0.

### F09 — Revisión final y Pull Request

- Objetivo: revisar el conjunto de v1.1.0 y preparar el Pull Request hacia `main`.
- Alcance: diff completo, documentación y evidencias.
- Archivos previstos: ajustes menores derivados de la revisión y actualización de `STATUS.md` y `CHANGELOG.md`.
- Criterios de aceptación: el Pull Request describe alcance, validaciones y limitaciones; no se fusiona sin autorización.
- Dependencias: F08 y autorización para abrir el Pull Request.
- Validaciones: revisión del diff, comprobación estática, 23 pruebas E2E y lectura del CI del SHA publicado.
- Realizado: revisión del diff frente a `main`, subida de las acciones de CI, registro del CI correcto de F08, retirada de `assets/js/map.js`, de los PNG de la primera versión sin uso y de `Maquetacion-Web/`. El workflow sigue sin desplegar. En F09 el Pull Request #3 se abrió en borrador hacia `main` después del CI del SHA de entonces. Ese Pull Request se fusionó después.
- Estado: el Pull Request #3 se fusionó en `main`. El SHA resultante es `32c9869317757d89e9b4bb2b65dbd39fa1061981`.

### F10 — Publicación y validación

- Objetivo: publicar de forma controlada y comprobar el resultado.
- Alcance: merge autorizado, verificación del commit y comprobación del sitio publicado.
- Archivos previstos: ninguno, salvo documentación de estado posterior.
- Criterios de aceptación: el SHA de `main` está verificado; el propietario confirma el despliegue en Plesk; el contenido publicado corresponde a ese commit; el rollback sigue sin presentarse como probado si no se ha ensayado.
- Dependencias: F09, decisión de despliegue documentada y autorización de merge.
- Validaciones: comprobación posterior en producción, incluida la caché de Cloudflare.
- Realizado: el Pull Request #3 quedó fusionado. El commit publicado de v1.1.0 es `32c9869317757d89e9b4bb2b65dbd39fa1061981`. El propietario confirma que https://dev.antoniozurano.com corresponde a ese commit y que el SHA desplegado en Plesk coincide. Este entorno no tiene acceso al panel, así que esa coincidencia se registra como confirmación del propietario. La publicación se observó el 1 de enero de 2027. La revisión del sitio publicado comprobó las siete páginas HTML, el CV aprobado con SHA-256 `8d263637350524d04e258e131bc9d4adf1e60cd0e44b926a7767ffaaa071dcad`, los recursos examinados, la navegación, los temas, el diseño responsive, `robots.txt` y `sitemap.xml`. El propietario hizo y descargó una copia completa de Plesk ese día a las 01:45, de 357 MB. La restauración no se ha probado. Los archivos auxiliares revisados responden 200 y coinciden con `main`; la muestra no mostró secretos y no se presenta como garantía absoluta. Las URL retiradas comprobadas responden 404. Los JPEG antiguos que siguen en el repositorio no forman parte de esta limpieza.
- Estado: v1.1.0 está publicada. No hay tag ni GitHub Release. Después de esa publicación, FormSubmit falló en el sitio observado. La corrección temporal quedó en `main` `ee66c9dae1c975a9a6bb0827b43411967a33cd8a`. El propietario hizo pull en Plesk y comprobó entonces el aviso y el enlace `mailto:azurano@outlook.es`. Esos hechos de F10 y de la corrección temporal son históricos. El formulario propio se probó después en staging. Luego la Pull Request #5 se fusionó y el propietario comprobó el formulario y un envío real en producción. El estado actual está al inicio de este archivo. Siguen pendientes el rollback, no ensayado, y la restauración de la copia descargada, no probada. El SHA exacto desplegado en Plesk para el formulario no está verificado.

## Trabajo diferido a v2.0.0

- Astro
- TypeScript
- Componentes reutilizables
- Colecciones de contenido
- Blog técnico
- Páginas individuales de proyectos
- Posible backend de contacto
- Integraciones de automatización
- Mejoras de arquitectura

Estas líneas no forman parte de la implementación de v1.1.0.
