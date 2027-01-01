# Estado del proyecto

## Identificación

- Versión objetivo: v1.1.0
- Entorno de desarrollo: Cursor Cloud
- Persistencia: GitHub, repositorio público `AntonioZurano/PortFolio-Web`
- Rama de trabajo: `feature/portfolio-v1.1.0`
- Commit base: `d6c19c77f5fd4189f266e470c7eccf930dd18e36`
- SHA de persistencia de F01, aprobado: `eee0eca4cd61fab6a9d3f8bce5d3e862b16ef06b`
- SHA de persistencia de F02.1, aprobado: `7326986aff50840e318d850b4765f3fdcb1fb313`
- Sitio público: https://dev.antoniozurano.com

El SHA aprobado expresamente por el propietario tiene prioridad cuando es posterior al SHA histórico de este archivo. El SHA del commit de F02.2 se verifica después del push y no se registra dentro de ese mismo commit.

## Fases

| Fase | Nombre | Estado |
|---|---|---|
| F00 | Auditoría inicial | Completada |
| F01 | Documentación y metodología | Completada y persistida |
| F01.1 | Persistencia documental | Completada y verificada |
| F02.1 | Sistema visual, navegación y temas | Completada y persistida |
| F02.1.1 | Revisión visual previa a persistencia | Realizada |
| F02.1.2 | Ajustes visuales y persistencia | Completada y persistida |
| F02.2 | Diseño y contenido de la portada | Completada y persistida |
| F02.3 | Validación visual y responsive | Completada y persistida |
| F03 | Renovación de Sobre mí | Completada y persistida |
| F04 | Currículum y formación | Completada y persistida |
| F05 | Portfolio de proyectos | Completada y persistida |
| F06 | Contacto y agradecimiento | Completada y persistida |
| F07 | SEO, accesibilidad y responsive | Completada y persistida |
| F08 | Pruebas automatizadas y CI | Completada; CI correcto |
| F09 | Revisión final y Pull Request | Pull Request #3 abierto en borrador |
| F10 | Publicación y validación | Decisión de despliegue documentada; publicación pendiente |

F01, F01.1, F02.1, F02.2, F02.3, F03, F04, F05, F06, F07 y F08 están persistidas en `feature/portfolio-v1.1.0`. El CI de F08 terminó correctamente en el run `53059741159` sobre `2416440ff04b3987753e7571d2841a5e7ec3c6bd`. F02.3, F03, F04, F05, F06, F07 y F08 quedan pendientes de revisión del propietario. F09 dejó el Pull Request #3 en borrador hacia `main`. F10 documenta la decisión de despliegue. No hay merge de esta versión. El SHA de este cambio documental se verifica después del push y no se registra dentro de ese mismo commit.

El SHA del commit de F07 se verifica después del push y no se registra dentro de ese mismo commit. El commit `4bc5cdb26e443c1d999c1aeaa05ea31c98645c2f` añadió el PDF aprobado `CV/CV_Antonio_Zurano_Desarrollador_Python_FullStack.pdf` y forma parte de esta rama.

## Decisiones confirmadas

D01 a D28 están recogidas en `PROJECT_PLAN.md`.

Resumen operativo:

- v1.1.0 mantiene HTML, CSS y JavaScript.
- `main` sigue siendo la rama de producción.
- El trabajo de esta versión ocurre en `feature/portfolio-v1.1.0`.
- Cursor Cloud es el entorno de desarrollo.
- GitHub es la fuente de continuidad.
- Los commits y push requieren autorización por fase.
- CI y CD permanecen separados.
- Se acepta la atribución automática legítima de Cursor Cloud.
- El rediseño visual usa navegación superior, temas claro y oscuro, y la fotografía personal existente.

## Estado técnico conocido

- Aplicación estática. `package.json` existe solo para las pruebas de F08.
- F08 añade el workflow `Validate static site`. No despliega.
- `main` no está protegida.
- No hay tags publicados.
- GitHub Pages no está activo.
- Las capturas actuales de Plesk muestran la rama `main` seleccionada y el modo Automático.
- El directorio de despliegue y la raíz del documento coinciden en `/dev.antoniozurano.com`.
- No hay webhooks configurados en GitHub. Después de un merge autorizado hará falta «Pull ahora» en Plesk. Queda por verificar si ese pull desencadena el despliegue.
- El propietario acepta que, en v1.1.0, archivos auxiliares sin secretos puedan servirse desde el dominio. No se afirma que todas esas URL respondan ya.
- El rollback no está documentado como procedimiento probado.
- La fotografía personal sigue en `assets/img/default-user.jpg`.
- El CV enlazado sigue en la ruta pública `CV/CV_Antonio_Zurano.pdf`. Desde F04 ese archivo contiene el PDF aprobado, idéntico a `CV/CV_Antonio_Zurano_Desarrollador_Python_FullStack.pdf`.
- La imagen social es `assets/img/og-image.jpg`, de 1200 × 630 y 48 700 bytes. Open Graph, Twitter y el JSON-LD de Inicio usan `https://dev.antoniozurano.com/assets/img/og-image.jpg`.

## Limitaciones reales de F02.2

- La portada presenta el perfil profesional. Sobre mí ya recoge la trayectoria, el trabajo actual y las especialidades. El currículum se renovó en F04. Proyectos se renovó en F05. Contacto se renovó en F06.
- En móvil, por debajo de 768 px, las tres acciones de la presentación quedan en una columna, con el mismo ancho y la misma separación. Desde 768 px conservan la fila del diseño de escritorio.
- El PDF de julio de 2025 quedó sustituido en F04. La ruta pública de descarga no cambia.
- RentFlow Control se presenta en la portada como gestión de alquileres en desarrollo con Django y PostgreSQL: contratos, cargos de renta y cobros. En F05, `development` está en `1cc9997adc7f456f3e46984a20dcb3ba485ad47d` e incluye también generación de rentas a demanda. Sigue sin interfaz de negocio y sin despliegue. La portada no enlaza el repositorio privado ni presenta el producto como terminado.
- CashFlow Control enlaza únicamente el caso de estudio público. La versión 3.3.1 y el despliegue en Ubuntu proceden de esa documentación, con evidencia del operador, y no de una inspección independiente del servidor. La inteligencia artificial prevista para v4.0 no se presenta como función implementada.
- RetailFlow Backend se presenta como API de inventario con Python, FastAPI, SQLAlchemy y PostgreSQL, con movimientos de stock, validación de cantidades y fechas, y bloqueo del artículo ante salidas simultáneas. Esas reglas están documentadas en el README de `main` `8926ff78d89de07e3fa14ddfdf314bd77dd9e5f9`. El repositorio privado es más amplio que esa tarjeta y no se enlaza. No se afirma despliegue.
- Proyectos presenta primero los proyectos de software y, como categoría secundaria, los trabajos web confirmados.
- El currículum ya no usa barras ni porcentajes de habilidades.
- Contacto mantiene FormSubmit de forma provisional. F06 retira el mapa y renueva el formulario.
- El blog permanece fuera del menú principal. F07 le aplica la corrección mínima de accesibilidad y navegación, sin rediseñar su contenido editorial.
- La validación de esta fase se ha hecho en Chrome headless del entorno Cloud, sin lector de pantalla y sin pruebas contra producción. No se ha enviado el formulario.
- LinkedIn ha respondido con un bloqueo habitual a peticiones automatizadas. El enlace se conserva porque ya figura en el sitio; no se ha comprobado la página en un navegador con sesión.
- No se ha publicado ni desplegado esta rama.

## Limitaciones reales de F03

- Sobre mí distingue la experiencia consolidada en sistemas y telecomunicaciones, el trabajo freelance en desarrollo web desde 2022 y la formación reciente. No nombra centros, títulos, fechas ni certificaciones; ese detalle está en Currículum desde F04.
- La fecha de inicio freelance procede del CV disponible `CV/CV_Antonio_Zurano.pdf`, que indica diseñador web freelance desde 2022. Esa fecha no se presenta como años de experiencia con Python.
- La página no nombra clientes, no publica resultados y no describe funciones de proyectos en desarrollo.
- Email y teléfono permanecen en `contacto.html`.
- F07 añade canonical, Open Graph y Twitter a Sobre mí. JSON-LD permanece solo en Inicio.
- La validación de esta fase se ha hecho en local, en ambos temas y en las resoluciones pedidas, sin lector de pantalla y sin pruebas contra producción.
- Esta fase no incluía la validación visual de F02.3. Esa revisión queda registrada más abajo.

## Bloqueos y dependencias externas

- Comprobar si «Pull ahora» desencadena el despliegue: pendiente.
- Copia de seguridad verificable antes del merge: pendiente.
- Comprobar si permanecen archivos antiguos en `/dev.antoniozurano.com`: pendiente.
- Documentación y validación del rollback: pendiente.
- Prueba controlada de entrega del formulario desde la web publicada: pendiente.
- Cifras, testimonios y clientes sin acreditar: no deben reutilizarse.

## Hallazgos de F00 todavía abiertos

El sitio publicado en `main` sigue mostrando el contenido anterior a v1.1.0. En la rama de trabajo, F02.1 sustituye la navegación lateral, aplica la base visual y los temas, F02.2 sustituye la portada provisional por la presentación profesional, F02.3 revisa ese sistema visual, F03 renueva Sobre mí, F04 renueva Currículum y el PDF descargable, F05 renueva Proyectos y F06 renueva Contacto y Agradecimiento. F07 añade el SEO transversal y la imagen Open Graph definitiva. Las miniaturas nuevas de Proyectos están en WebP. F09 retira los PNG de la primera versión que ya no se usan ni se enlazan, y también los mockups de `Maquetacion-Web/`.

## Próximos pasos

1. Mantener el Pull Request #3 en borrador. No fusionar en `main` y no desplegar.
2. Antes del merge, preparar una copia de seguridad verificable y no pulsar «Pull ahora» ni «Desplegar ahora».
3. No declarar publicado el sitio ni verificada la entrega del formulario. Después del despliegue habrá que comprobar las URL auxiliares y los archivos antiguos que pudieran permanecer.

## Continuidad para un agente nuevo

No usar el historial de una conversación anterior como fuente principal.

1. Leer `AGENTS.md`, este archivo, `PROJECT_PLAN.md`, `WORKFLOW.md` y `README.md`.
2. Verificar que el remoto es `AntonioZurano/PortFolio-Web`.
3. Verificar la rama y el SHA aprobado. Si el propietario ha aprobado un SHA posterior, ese SHA prevalece.
4. Tratar F02.2, F02.3, F03, F04, F05, F06, F07 y F08 como persistidas. La corrección de la fecha del blog está en `d4452416fb695387c95ef5cbfe837cfd5f148115`. El CI de F08 terminó correctamente en el run `53059741159` sobre `2416440ff04b3987753e7571d2841a5e7ec3c6bd`. El Pull Request #3 permanece en borrador. F10 tiene documentada la decisión de despliegue y sigue sin publicar. El SHA de un commit documental se verifica después del push y no se registra dentro de ese mismo commit.

## Limitaciones reales de F04

- Currículum resume el CV aprobado y ofrece el PDF completo para descargar. No reproduce las dos páginas del PDF.
- El correo profesional `azurano@outlook.es` aparece en Currículum. Desde F06 también es el correo visible de Contacto.
- RentFlow Control y RetailFlow Backend se identifican como proyectos en desarrollo y de código privado. No se enlazan sus repositorios. RetailFlow no presenta NiceGUI.
- El proyecto de extractos financieros se describe según el CV aprobado. Currículum no le atribuye publicación ni un despliegue verificado aparte.
- CashFlow Control enlaza únicamente el caso de estudio público.
- En F04, `portafolio.html` conservaba los proyectos anteriores y Currículum no enlazaba esa página desde las fichas de proyecto. F05 renueva Proyectos y añade esos enlaces.
- F07 añade canonical, Open Graph y Twitter a Currículum. JSON-LD permanece solo en Inicio.
- F07 retira los PDF históricos `CV Antonio Zurano_1.pdf` y `CV_Antonio_Zurano_2.pdf` porque ninguna página ni recurso publicado los enlazaba. Se conservan `CV/CV_Antonio_Zurano.pdf` y `CV/CV_Antonio_Zurano_Desarrollador_Python_FullStack.pdf`.
- La validación de esta fase se ha hecho en local, en ambos temas y en las resoluciones pedidas, sin lector de pantalla y sin pruebas contra producción.
- Esta fase no incluía la validación visual de F02.3. Esa revisión queda registrada más abajo.

## Limitaciones reales de F05

- Proyectos publica cuatro fichas de software y cinco trabajos web. Esther Moreno Psicología queda fuera porque el propietario confirma que esa web ya no está en funcionamiento. También quedan fuera el procesamiento de extractos financieros, E.S. Aguaderas y las automatizaciones sin caso público comprobado.
- CashFlow Control enlaza únicamente el caso de estudio público. La versión 3.3.1 y el despliegue en Ubuntu proceden de esa documentación, con evidencia del operador. La inteligencia artificial prevista para v4.0 no se presenta como función implementada.
- RentFlow Control se describe con Django 5.2 y PostgreSQL. En `development`, HEAD `1cc9997adc7f456f3e46984a20dcb3ba485ad47d`, existen contratos, cargos de renta, cobros y generación de rentas a demanda, sin interfaz de negocio y sin despliegue. `docs/STATUS.md` de esa rama sigue desfasado respecto a ese merge. La ficha no enlaza el repositorio privado.
- RetailFlow Backend describe la API y los movimientos de inventario verificados. No presenta NiceGUI como función terminada, no afirma despliegue y no enlaza el repositorio privado.
- Separador de Nóminas se describe según el repositorio público, versión 2.5.0, y enlaza ese repositorio. La miniatura reutiliza la captura pública de la pantalla principal, sin datos de nóminas.
- Los cuatro trabajos WordPress se describen con el alcance confirmado por el propietario: desarrollo desde el inicio hasta la puesta en producción en su VPS, y mantenimiento actual de PHP, WordPress y plugins. WooCommerce solo se menciona en Trofeos Zurano y Correduría Tomás Periago, donde el sitio público lo muestra. No se publican versiones de WordPress, PHP o plugins, ni se atribuye SEO o desarrollo PHP a medida.
- Zurano y Blazquez usa la forma pública de la marca, sin tilde. La ficha enlaza `https://zuranoyblazquez.com/` y el caso de estudio público. No enlaza el repositorio privado del código.
- Inicio y Currículum enlazan las fichas de RentFlow Control, CashFlow Control y RetailFlow Backend. CashFlow conserva el enlace al caso de estudio. El botón «Ver proyectos» de la portada sigue apuntando a `#proyectos`. Separador de Nóminas no aparece en esas páginas, así que no se añade una ficha nueva allí.
- F07 añade canonical, Open Graph y Twitter a Proyectos. JSON-LD permanece solo en Inicio.
- La validación de esta fase se ha hecho en local, en ambos temas y en las resoluciones pedidas, sin lector de pantalla y sin pruebas contra producción.
- LinkedIn ha respondido con el bloqueo habitual a peticiones automatizadas. El enlace del pie se conserva.
- Esta fase no incluía F02.3 ni F06. Esas fases quedan registradas más abajo.

## Limitaciones reales de F02.3

- La revisión cubre el sistema visual compartido y la portada. F03, F04 y F05 ya estaban en la rama y no se han revertido ni reimplementado.
- Inicio, Sobre mí, Currículum, Proyectos, Contacto y Agradecimiento usan la cabecera compartida. En las seis resoluciones y en ambos temas no hubo desbordamiento horizontal, imágenes locales rotas ni solapes que impidieran leer el contenido.
- En móvil, el menú se abre con teclado, mueve el foco al primer enlace, se cierra con Escape y devuelve el foco al botón. Al tabular después del último enlace, el foco sale del menú abierto y sigue por la página. Escape sigue cerrando el menú. El confinamiento del foco queda para F07.
- Contacto conserva el mapa vacío, las etiquetas sin asociación, `type="name"` y los textos anteriores. Esos puntos pertenecen a F06 y no se han corregido aquí.
- `gracias.html` usa la cabecera y el pie compartidos, pero el título y el texto siguen siendo los anteriores. La renovación pertenece a F06.
- El blog permanece fuera del menú. Conserva la barra lateral antigua, no tiene enlace de salto y, en móvil, muestra a la vez el icono de menú y el de cierre. No se ha rediseñado.
- Los contrastes de los tokens principales superan 4,5:1 en los pares de texto comprobados. Esto no es una auditoría WCAG completa.
- No había axe, Lighthouse ni pa11y en el entorno. No se ha usado lector de pantalla.
- Los enlaces y recursos locales de las páginas revisadas responden. LinkedIn respondió HTTP 999 a la petición automatizada. No se ha comprobado producción ni se ha enviado el formulario.
- La revisión se ha hecho en local. No se ha publicado ni desplegado esta rama.

## Limitaciones reales de F06

- Contacto muestra Lorca, Murcia, sin la dirección de calle del antiguo script del mapa. El mapa, el loader y el hueco vacío quedan retirados de la página.
- El correo visible es `azurano@outlook.es`. El destino de FormSubmit sigue siendo `azubla75@gmail.com`. La copia `_cc` es `azurano@outlook.es`.
- Se mantienen `_captcha=true`, la autorespuesta «Gracias por contactar conmigo. En breve me pondré en contacto contigo.» y `_next` hacia `https://dev.antoniozurano.com/gracias.html`.
- `alert.js` y `loader.css` siguen en el repositorio y no se enlazan. F09 retira `assets/js/map.js` porque ninguna página ni script vigente lo usaba.
- La validación local no envió el formulario. No se ha comprobado la recepción en Gmail, la copia en Outlook, el captcha ni la redirección real. Esa prueba requiere un envío controlado desde la web publicada.
- F07 añade canonical, Open Graph y Twitter a Contacto. Agradecimiento queda en `noindex, follow` y fuera del sitemap. JSON-LD permanece solo en Inicio.
- La revisión se ha hecho en local, en ambos temas y en las resoluciones pedidas, sin lector de pantalla y sin pruebas contra producción.
- No se ha publicado ni desplegado esta rama.

## Limitaciones reales de F07

- La revisión local cubre Inicio, Sobre mí, Currículum, Proyectos, Contacto, Agradecimiento y Blog, en tema claro y oscuro, a 360, 390, 768, 1024, 1440 y 1920 px. No hubo desbordamiento horizontal, imágenes locales rotas ni errores de JavaScript en esas comprobaciones.
- El menú móvil se abre con Enter y Espacio, mueve el foco al primer enlace, se cierra con Escape y devuelve el foco al botón, y se cierra con clic exterior, al elegir un enlace y al pasar a escritorio. Si Tab o Shift+Tab sacan el foco del menú abierto, el menú se cierra y el foco permanece en el destino. Shift+Tab desde el primer enlace llega al botón y el menú sigue abierto. No hay ciclo de Tab ni diálogo modal.
- El blog sigue fuera del menú principal. Recibe solo la corrección mínima de accesibilidad y navegación. Tras F07, el cuarto artículo «Cómo maquetar una web» conserva la fecha visible `01/06/2024` y su `datetime` queda en `2024-06-01`. Las fechas de los otros tres artículos no cambian.
- Los contrastes comprobados de texto, enlaces, botón principal y pie superan 4,5:1 en ambos temas, y el foco visible se observa en el enlace del pie. Esto no es una auditoría WCAG completa. No se ha usado lector de pantalla.
- `robots.txt` permite CSS, JavaScript, imágenes y el CV. Esa regla no garantiza que un PDF deje de indexarse. La respuesta del servidor de producción corresponde a F10 y no se ha comprobado aquí.
- No se ha enviado el formulario. La prueba real de FormSubmit sigue pendiente para después de publicar.
- F07 no añade canonical ni tarjetas sociales a `gracias.html` ni a `blog.html`.
- F09 y F10 siguen pendientes. No se ha publicado ni desplegado esta rama.

## Limitaciones reales de F08

- La suite local usa Node 24 y Chromium. GitHub Actions usa Node 22 y Chromium.
- `npm test` comprueba rutas, metadatos, `robots.txt`, `sitemap.xml`, la imagen social y los flujos E2E acordados. No es una auditoría WCAG completa y no usa lector de pantalla.
- Las pruebas del formulario interceptan `formsubmit.co` y no envían un formulario válido. La entrega real sigue pendiente.
- Los enlaces externos se comprueban por `href`. No se visita producción ni servicios de terceros.
- Los archivos de prueba no contienen secretos. Si Plesk sirve la raíz del repositorio, F10 debe verificar qué archivos auxiliares quedan accesibles.
- El resultado de CI se confirma después del push y no se registra el SHA de ese mismo commit dentro del commit.
- El run `53059741159` terminó correctamente sobre `2416440ff04b3987753e7571d2841a5e7ec3c6bd`, con la comprobación estática y las 23 pruebas E2E.

## Limitaciones reales de F09

- F09 retira `assets/js/map.js`, los PNG de la primera versión sin uso actual y el directorio `Maquetacion-Web/`. Conserva la fotografía, el favicon y los iconos, la imagen Open Graph, las seis miniaturas WebP, el CV aprobado y los JPEG antiguos que no forman parte de esta limpieza.
- `assets/js/alert.js` y `assets/css/loader.css` siguen sin enlazarse. No se retiran porque no son PNG ni mockups y esa limpieza queda fuera del alcance autorizado.
- El workflow pasa a `actions/checkout@v7`, `actions/setup-node@v7` y `actions/upload-artifact@v6`. Las pruebas del proyecto siguen en Node 22. Esas acciones usan el runtime Node 24 y los runners hospedados por GitHub cumplen el requisito mínimo de runner 2.327.1. El workflow no despliega.
- La revisión local no es una auditoría WCAG completa y no usa lector de pantalla.
- El Pull Request se abre en borrador solo después del CI del SHA publicado. No se fusiona, no se marca listo y no se activa auto-merge.
- F10 sigue siendo la fase de publicación, comprobación de Plesk y prueba real del formulario. La decisión de directorio, rama, modo automático, ausencia de webhook y archivos auxiliares queda documentada. Siguen pendientes la copia de seguridad, el pull manual, la comprobación del despliegue y el rollback.

## Limitaciones reales de F10

- Esta actualización solo documenta la decisión del propietario. No fusiona, no pulsa «Pull ahora» ni «Desplegar ahora» y no modifica producción.
- El directorio de despliegue y la raíz del documento coinciden en `/dev.antoniozurano.com` según las capturas actuales de Plesk. `main` está seleccionada y el modo es Automático.
- No hay webhooks configurados en GitHub. Tras un merge autorizado hará falta «Pull ahora». Todavía no está verificado si ese pull desencadena el despliegue.
- El propietario acepta que archivos auxiliares sin secretos puedan servirse desde el dominio en v1.1.0. Eso no afirma que todas las URL respondan ya.
- Esos archivos no pueden contener secretos, credenciales ni URLs privadas de webhook.
- Siguen pendientes una copia de seguridad verificable antes del merge y la comprobación de archivos antiguos que pudieran permanecer en la carpeta pública.
- El rollback no está probado. La entrega real del formulario tampoco.
