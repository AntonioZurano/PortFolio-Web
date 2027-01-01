# Estado del proyecto

## Identificación

- Versión de origen: v1.1.0, sin tag ni GitHub Release
- Persistencia: GitHub, repositorio público `AntonioZurano/PortFolio-Web`
- Commit de v1.1.0: `32c9869317757d89e9b4bb2b65dbd39fa1061981`
- `main` actual: `25202f073ada1771c08c54708976480c9dd65b33`, merge normal de la Pull Request #5 desde `feature/formulario-propio`
- La rama `feature/formulario-propio` permanece. El formulario ya no vive solo en esa rama
- Publicación comprobada por el propietario: formulario propio en https://dev.antoniozurano.com y enlace `mailto:azurano@outlook.es` visible
- Envío real en producción, comunicado por el propietario: apareció «Mensaje enviado», llegó el acuse y el mensaje principal llegó a `azurano@outlook.es`. Outlook lo clasificó inicialmente como spam. La prueba funcional queda verificada. No se promete la bandeja de entrada en envíos futuros
- SHA exacto desplegado en Plesk para esta publicación: no verificado. Consta la observación del formulario y la prueba real. Este entorno no ha abierto Plesk
- CI: el workflow validó la cabeza `9f5ef3b3dc8d574ba2ca68eaebcd4c7dc89c4968` de la Pull Request #5. El push del merge a `main` no disparó CI
- No hay tag ni GitHub Release
- Commit base de v1.1.0: `d6c19c77f5fd4189f266e470c7eccf930dd18e36`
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
| F09 | Revisión final y Pull Request | Pull Request #3 fusionado en `main` |
| F10 | Publicación y validación | v1.1.0 publicada. Después quedaron la corrección temporal y, más tarde, el formulario propio comprobado por el propietario |

F01 a F09 quedaron integradas en `main` mediante el Pull Request #3, fusionado el 1 de enero de 2027. El commit resultante de esa publicación de v1.1.0 es `32c9869317757d89e9b4bb2b65dbd39fa1061981`. El propietario confirmó entonces que la web publicada y el SHA desplegado en Plesk correspondían a ese commit. Este entorno no tiene acceso al panel de Plesk, así que esa coincidencia queda registrada como confirmación del propietario para v1.1.0, no como una lectura directa del panel. Esa confirmación no se extiende al formulario propio. No hay tag ni GitHub Release de v1.1.0. El SHA de un commit posterior se verifica después del push y no se registra dentro de ese mismo commit.

El SHA del commit de F07 se verifica después del push y no se registra dentro de ese mismo commit. El commit `4bc5cdb26e443c1d999c1aeaa05ea31c98645c2f` añadió el PDF aprobado `CV/CV_Antonio_Zurano_Desarrollador_Python_FullStack.pdf` y forma parte de `main`.

## Decisiones confirmadas

D01 a D28 están recogidas en `PROJECT_PLAN.md`.

Resumen operativo:

- v1.1.0 mantiene HTML, CSS y JavaScript.
- `main` sigue siendo la rama de producción.
- El trabajo de v1.1.0 ocurrió en `feature/portfolio-v1.1.0`. La corrección temporal de Contacto partió del `main` publicado. El formulario propio partió del `main` que ya contenía esa corrección, se desarrolló en `feature/formulario-propio` y quedó en `main` con el merge de la Pull Request #5. Esa rama se conserva.
- GitHub es la fuente de continuidad.
- Los commits y push requieren autorización por fase.
- CI y CD permanecen separados.
- Se acepta la atribución automática legítima de Cursor Cloud.
- El rediseño visual usa navegación superior, temas claro y oscuro, y la fotografía personal existente.

## Estado técnico conocido

- Las páginas publicadas siguen siendo estáticas. `main` incluye `contact/send.php` y PHPMailer 7.5.3.
- `package.json` existe para las pruebas. El repositorio incluye pruebas del endpoint con un transporte simulado.
- F08 añade el workflow `Validate static site`. No despliega. El workflow de la Pull Request #5 ejecutó también PHP 8.4. Ese workflow no corre en un push a `main`.
- `main` no está protegida.
- No hay tags publicados ni GitHub Releases.
- GitHub Pages no está activo.
- Las capturas anteriores de Plesk mostraban la rama `main` seleccionada y el modo Automático. Este entorno no ha vuelto a leer el panel.
- El directorio de despliegue y la raíz del documento coinciden en `/dev.antoniozurano.com`.
- No hay webhooks configurados en GitHub. El propietario confirmó que Plesk tenía desplegado `32c9869317757d89e9b4bb2b65dbd39fa1061981` en la publicación de v1.1.0. El mecanismo exacto que llevó ese commit al servidor no se observó desde este entorno. Para el formulario propio no hay una verificación equivalente del SHA desplegado.
- La revisión de la web publicada de v1.1.0 confirmó las siete páginas HTML, el CV aprobado y los recursos examinados. El CV público tenía SHA-256 `8d263637350524d04e258e131bc9d4adf1e60cd0e44b926a7767ffaaa071dcad`.
- En esa revisión, los archivos auxiliares publicados respondían 200 y coincidían con el `main` de entonces. La muestra no mostró secretos. Esa muestra no es una garantía absoluta sobre todos los archivos servidos. La publicación posterior del formulario no repitió esa muestra desde este entorno.
- El rollback no está documentado como procedimiento probado.
- Tras el fallo de FormSubmit, la corrección temporal quedó en `main` `ee66c9dae1c975a9a6bb0827b43411967a33cd8a`. El propietario hizo pull en Plesk y comprobó entonces el aviso y `mailto:azurano@outlook.es`. Ese estado es histórico.
- El formulario propio se implementó en `feature/formulario-propio`. El propietario confirma que `staging.antoniozurano.com` está conectado a Git, despliega manualmente esa rama, usa PHP 8.4.29 y está protegido con contraseña. `open_basedir` es `none`. Este entorno no ha abierto staging.
- El propietario realizó un envío real en staging: llegó el mensaje principal a `azurano@outlook.es`, llegó el acuse «Ya he recibido tu mensaje» al remitente y Responder apuntaba a la dirección introducida. Las doce rutas sensibles de `docs/CONTACT_FORM.md` respondieron 403 con el acceso a staging iniciado.
- La Pull Request #5 se fusionó en `main` mediante merge normal. El propietario hizo pull en Plesk y comprobó que https://dev.antoniozurano.com muestra el formulario. El enlace `mailto:azurano@outlook.es` permanece visible. Este entorno no ha abierto producción.
- El propietario realizó un envío real en producción: apareció «Mensaje enviado», llegó el acuse al visitante y el mensaje principal llegó a `azurano@outlook.es`. Outlook lo clasificó inicialmente como spam y el propietario lo encontró allí. La prueba funcional de envío queda verificada. No se promete que los mensajes futuros entren en la bandeja de entrada.
- Log Browser de Plesk se instaló para investigar ese envío. El registro del 1 de enero de 2027 a las 15:50 muestra que el relay de Profesional Hosting aceptó el mensaje principal con «250 OK». Eso demuestra la aceptación por el relay. La llegada final quedó confirmada después, al encontrarlo en el spam de Outlook. Esta nota no incluye IP, hosts internos ni el contenido del mensaje.
- El primer aspecto incorrecto de los campos se resolvió purgando en Cloudflare la URL de `assets/css/contact.css` y recargando la página. Ese incidente no se atribuye a un cambio de código.
- Según las comprobaciones comunicadas por el propietario, las rutas sensibles probadas en producción devolvieron 403. Esa comprobación es distinta de las doce rutas de staging.
- La configuración SMTP y el directorio del límite de frecuencia siguen fuera del repositorio y de la raíz pública. Esta documentación no copia rutas privadas, usuarios SMTP, contraseñas ni el contenido de la configuración.
- La IP del visitante detrás de Cloudflare no está verificada.
- El certificado de `antoniozurano.com` y de `mail.antoniozurano.com` se renovó y vence el 1 de abril de 2027. La validación fue DNS-01, con dos TXT añadidos manualmente en Cloudflare. La renovación automática no está verificada y habrá que revisarla con antelación.
- La fotografía personal sigue en `assets/img/default-user.jpg`.
- El CV enlazado sigue en la ruta pública `CV/CV_Antonio_Zurano.pdf`. Desde F04 ese archivo contiene el PDF aprobado, idéntico a `CV/CV_Antonio_Zurano_Desarrollador_Python_FullStack.pdf`.
- La imagen social es `assets/img/og-image.jpg`, de 1200 × 630 y 48 700 bytes. Open Graph, Twitter y el JSON-LD de Inicio usan `https://dev.antoniozurano.com/assets/img/og-image.jpg`.

## Notas de fase

Las limitaciones de F02 a F10 describen el cierre de cada fase. No sustituyen el estado actual. El formulario propio se distingue en la identificación y en el estado técnico.

## Limitaciones reales de F02.2

- La portada presenta el perfil profesional. Sobre mí ya recoge la trayectoria, el trabajo actual y las especialidades. El currículum se renovó en F04. Proyectos se renovó en F05. Contacto se renovó en F06.
- En móvil, por debajo de 768 px, las tres acciones de la presentación quedan en una columna, con el mismo ancho y la misma separación. Desde 768 px conservan la fila del diseño de escritorio.
- El PDF de julio de 2025 quedó sustituido en F04. La ruta pública de descarga no cambia.
- RentFlow Control se presenta en la portada como gestión de alquileres en desarrollo con Django y PostgreSQL: contratos, cargos de renta y cobros. En F05, `development` está en `1cc9997adc7f456f3e46984a20dcb3ba485ad47d` e incluye también generación de rentas a demanda. Sigue sin interfaz de negocio y sin despliegue. La portada no enlaza el repositorio privado ni presenta el producto como terminado.
- CashFlow Control enlaza únicamente el caso de estudio público. La versión 3.3.1 y el despliegue en Ubuntu proceden de esa documentación, con evidencia del operador, y no de una inspección independiente del servidor. La inteligencia artificial prevista para v4.0 no se presenta como función implementada.
- RetailFlow Backend se presenta como API de inventario con Python, FastAPI, SQLAlchemy y PostgreSQL, con movimientos de stock, validación de cantidades y fechas, y bloqueo del artículo ante salidas simultáneas. Esas reglas están documentadas en el README de `main` `8926ff78d89de07e3fa14ddfdf314bd77dd9e5f9`. El repositorio privado es más amplio que esa tarjeta y no se enlaza. No se afirma despliegue.
- Proyectos presenta primero los proyectos de software y, como categoría secundaria, los trabajos web confirmados.
- El currículum ya no usa barras ni porcentajes de habilidades.
- En F02.2, Contacto todavía conservaba el formulario anterior. F06 retiró el mapa y renovó ese formulario con FormSubmit. Esa configuración estaba en la web publicada observada el 1 de enero de 2027. La corrección temporal posterior propone retirar ese formulario de la página.
- El blog permanece fuera del menú principal. F07 le aplica la corrección mínima de accesibilidad y navegación, sin rediseñar su contenido editorial.
- La validación de esta fase se ha hecho en Chrome headless del entorno Cloud, sin lector de pantalla y sin pruebas contra producción. No se ha enviado el formulario.
- LinkedIn ha respondido con un bloqueo habitual a peticiones automatizadas. El enlace se conserva porque ya figura en el sitio; no se ha comprobado la página en un navegador con sesión.
- Al cerrar F02.2, esa rama todavía no estaba publicada ni desplegada. La publicación posterior de v1.1.0 queda registrada en F10.

## Limitaciones reales de F03

- Sobre mí distingue la experiencia consolidada en sistemas y telecomunicaciones, el trabajo freelance en desarrollo web desde 2022 y la formación reciente. No nombra centros, títulos, fechas ni certificaciones; ese detalle está en Currículum desde F04.
- La fecha de inicio freelance procede del CV disponible `CV/CV_Antonio_Zurano.pdf`, que indica diseñador web freelance desde 2022. Esa fecha no se presenta como años de experiencia con Python.
- La página no nombra clientes, no publica resultados y no describe funciones de proyectos en desarrollo.
- Email y teléfono permanecen en `contacto.html`.
- F07 añade canonical, Open Graph y Twitter a Sobre mí. JSON-LD permanece solo en Inicio.
- La validación de esta fase se ha hecho en local, en ambos temas y en las resoluciones pedidas, sin lector de pantalla y sin pruebas contra producción.
- Esta fase no incluía la validación visual de F02.3. Esa revisión queda registrada más abajo.

## Bloqueos y dependencias externas

- Documentación y validación del rollback: pendiente. No se ha ensayado.
- Restauración de la copia de Plesk: no probada.
- Caché de Cloudflare: en la publicación del formulario, el primer aspecto incorrecto de los campos se resolvió purgando la URL de `assets/css/contact.css` y recargando. Esa observación corresponde a este cambio.
- Entrega de mensajes en producción: el formulario publicado con FormSubmit falló. La corrección temporal, con enlace por correo, fue comprobada después. El envío real del formulario propio también quedó comprobado: el mensaje principal llegó a `azurano@outlook.es` y Outlook lo había clasificado como spam. No se promete la bandeja de entrada en envíos futuros.
- Formulario propio: fusionado en `main` y comprobado por el propietario en producción. El SHA exacto desplegado en Plesk no está verificado en esta documentación.
- SHA desplegado del formulario en Plesk: pendiente. Solo consta la observación del formulario y la prueba real.
- Renovación automática del certificado de `antoniozurano.com` y `mail.antoniozurano.com`: no verificada. El certificado actual vence el 1 de abril de 2027.
- Cifras, testimonios y clientes sin acreditar: no deben reutilizarse.

## Hallazgos de F00 y su cierre posterior

Los hallazgos de F00 describen la auditoría inicial. El 1 de enero de 2027 la revisión de https://dev.antoniozurano.com mostró v1.1.0, correspondiente entonces a `main` `32c9869317757d89e9b4bb2b65dbd39fa1061981`. El estado actual del formulario está al inicio de este archivo. F02.1 sustituyó la navegación lateral, F02.2 la portada, F03 Sobre mí, F04 Currículum y el PDF, F05 Proyectos, F06 Contacto y Agradecimiento, y F07 el SEO transversal. F09 retiró los PNG sin uso y los mockups de `Maquetacion-Web/`. Los JPEG antiguos que permanecen en el repositorio no forman parte de esta corrección.

## Próximos pasos

1. Distinguir la prueba de staging, la comprobación del formulario en producción y la falta de verificación del SHA exacto desplegado en Plesk.
2. No presentar la llegada del mensaje de prueba como garantía de bandeja de entrada en envíos futuros.
3. Revisar con antelación la renovación del certificado, que vence el 1 de abril de 2027. La renovación automática no está verificada.
4. El rollback sigue sin ensayarse.
5. El SHA de un commit documental se verifica después del push y no se registra dentro de ese mismo commit.

## Continuidad para un agente nuevo

No usar el historial de una conversación anterior como fuente principal.

1. Leer `AGENTS.md`, este archivo, `PROJECT_PLAN.md`, `WORKFLOW.md` y `README.md`.
2. Verificar que el remoto es `AntonioZurano/PortFolio-Web`.
3. Verificar la rama y el SHA aprobado. Si el propietario ha aprobado un SHA posterior, ese SHA prevalece.
4. Tratar `main` como `25202f073ada1771c08c54708976480c9dd65b33`. El propietario comprobó en el sitio publicado el formulario propio y un envío real. Outlook clasificó el mensaje principal como spam. El SHA exacto desplegado en Plesk no está verificado para esa publicación. El SHA de un commit se verifica después del push y no se registra dentro de ese mismo commit.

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
- La revisión de F02.3 se hizo en local. Al cerrar la fase, esa rama todavía no estaba publicada ni desplegada. La publicación posterior de v1.1.0 queda registrada en F10.

## Limitaciones reales de F06

- Contacto muestra Lorca, Murcia, sin la dirección de calle del antiguo script del mapa. El mapa, el loader y el hueco vacío quedan retirados de la página.
- En F06, el correo visible pasó a `azurano@outlook.es`. El destino de FormSubmit era `azubla75@gmail.com` y la copia `_cc` era `azurano@outlook.es`.
- En F06 se mantuvieron `_captcha=true`, la autorespuesta y `_next` hacia `https://dev.antoniozurano.com/gracias.html`. Esa configuración seguía en la web publicada observada el 1 de enero de 2027. La corrección temporal propone retirarla.
- `alert.js` y `loader.css` siguen en el repositorio y no se enlazan. F09 retira `assets/js/map.js` porque ninguna página ni script vigente lo usaba.
- La validación local de F06 no envió el formulario. La entrega no quedó comprobada entonces. El intento posterior del propietario sobre la web publicada falló con `ERR_NAME_NOT_RESOLVED` y no verificó la entrega.
- F07 añade canonical, Open Graph y Twitter a Contacto. Agradecimiento queda en `noindex, follow` y fuera del sitemap. JSON-LD permanece solo en Inicio.
- La revisión de F06 se hizo en local, en ambos temas y en las resoluciones pedidas, sin lector de pantalla y sin pruebas contra producción.
- Al cerrar F06, esa rama todavía no estaba publicada ni desplegada. La publicación posterior de v1.1.0 queda registrada en F10.

## Limitaciones reales de F07

- La revisión local cubre Inicio, Sobre mí, Currículum, Proyectos, Contacto, Agradecimiento y Blog, en tema claro y oscuro, a 360, 390, 768, 1024, 1440 y 1920 px. No hubo desbordamiento horizontal, imágenes locales rotas ni errores de JavaScript en esas comprobaciones.
- El menú móvil se abre con Enter y Espacio, mueve el foco al primer enlace, se cierra con Escape y devuelve el foco al botón, y se cierra con clic exterior, al elegir un enlace y al pasar a escritorio. Si Tab o Shift+Tab sacan el foco del menú abierto, el menú se cierra y el foco permanece en el destino. Shift+Tab desde el primer enlace llega al botón y el menú sigue abierto. No hay ciclo de Tab ni diálogo modal.
- El blog sigue fuera del menú principal. Recibe solo la corrección mínima de accesibilidad y navegación. Tras F07, el cuarto artículo «Cómo maquetar una web» conserva la fecha visible `01/06/2024` y su `datetime` queda en `2024-06-01`. Las fechas de los otros tres artículos no cambian.
- Los contrastes comprobados de texto, enlaces, botón principal y pie superan 4,5:1 en ambos temas, y el foco visible se observa en el enlace del pie. Esto no es una auditoría WCAG completa. No se ha usado lector de pantalla.
- `robots.txt` permite CSS, JavaScript, imágenes y el CV. Esa regla no garantiza que un PDF deje de indexarse. En F07 no se comprobó la respuesta del servidor de producción. F10 la comprobó después para v1.1.0.
- F07 no envió el formulario. El intento posterior del propietario sobre la web publicada falló y no verificó la entrega.
- F07 no añade canonical ni tarjetas sociales a `gracias.html` ni a `blog.html`.
- Al cerrar F07, F09 y F10 seguían pendientes y esa rama todavía no estaba publicada ni desplegada. F09 y F10 quedaron cerradas después, con la publicación de v1.1.0.

## Limitaciones reales de F08

- La suite local usa Node 24 y Chromium. GitHub Actions usa Node 22 y Chromium.
- `npm test` comprueba rutas, metadatos, `robots.txt`, `sitemap.xml`, la imagen social y los flujos E2E acordados. No es una auditoría WCAG completa y no usa lector de pantalla.
- Las pruebas de F08 interceptaban `formsubmit.co` y no enviaban un formulario válido. La entrega real no quedó verificada.
- Los enlaces externos se comprueban por `href`. No se visita producción ni servicios de terceros.
- Los archivos de prueba no contienen secretos. En F08, la accesibilidad de archivos auxiliares en producción quedaba para F10. F10 revisó después una muestra; esa muestra no es una garantía absoluta.
- El resultado de CI se confirma después del push y no se registra el SHA de ese mismo commit dentro del commit.
- El run `53059741159` terminó correctamente sobre `2416440ff04b3987753e7571d2841a5e7ec3c6bd`, con la comprobación estática y las 23 pruebas E2E.

## Limitaciones reales de F09

- F09 retira `assets/js/map.js`, los PNG de la primera versión sin uso actual y el directorio `Maquetacion-Web/`. Conserva la fotografía, el favicon y los iconos, la imagen Open Graph, las seis miniaturas WebP, el CV aprobado y los JPEG antiguos que no forman parte de esta limpieza.
- `assets/js/alert.js` y `assets/css/loader.css` siguen sin enlazarse. No se retiran porque no son PNG ni mockups y esa limpieza queda fuera del alcance autorizado.
- El workflow pasa a `actions/checkout@v7`, `actions/setup-node@v7` y `actions/upload-artifact@v6`. Las pruebas del proyecto siguen en Node 22. Esas acciones usan el runtime Node 24 y los runners hospedados por GitHub cumplen el requisito mínimo de runner 2.327.1. El workflow no despliega.
- La revisión local no es una auditoría WCAG completa y no usa lector de pantalla.
- En F09, el Pull Request #3 se abrió en borrador después del CI del SHA de entonces. Esa nota describe F09. El Pull Request #3 se fusionó después en `main` `32c9869317757d89e9b4bb2b65dbd39fa1061981`.
- F10 publicó después v1.1.0. El estado actual de esa publicación, del formulario y del rollback queda en las limitaciones de F10.

## Limitaciones reales de F10

- El Pull Request #3 se fusionó en `main`. El SHA resultante, verificado en GitHub, es `32c9869317757d89e9b4bb2b65dbd39fa1061981`.
- El propietario confirma que https://dev.antoniozurano.com corresponde a ese `main` y que el SHA desplegado en Plesk coincide con él. Este entorno no accedió al panel de Plesk.
- La publicación se observó el 1 de enero de 2027. La revisión del sitio publicado comprobó las siete páginas HTML, el CV aprobado, los recursos examinados, la navegación, los temas, el diseño responsive, `robots.txt` y `sitemap.xml`.
- El propietario hizo y descargó una copia completa de Plesk el 1 de enero de 2027 a las 01:45, de 357 MB. No se ha probado su restauración.
- Las URL retiradas de `map.js`, los mockups, `fondo.png` y los PDF históricos respondieron 404. Permanecen JPEG antiguos que siguen en el repositorio; no se limpian en esta corrección.
- Los archivos auxiliares revisados responden 200 y coinciden con `main`. La muestra no mostró secretos. No se presenta como garantía absoluta.
- La revisión automatizada anterior no envió el formulario. Después, el propietario intentó enviarlo desde la web publicada: el navegador abrió `https://formsubmit.co/azubla75@gmail.com` y mostró `ERR_NAME_NOT_RESOLVED`. No apareció la página de agradecimiento ni se recibió el mensaje.
- El propietario comprobó después la corrección temporal en el sitio publicado. En el cierre de F10, la entrega del formulario propio todavía no estaba comprobada en producción. La prueba de staging y la publicación posterior quedan fuera de F10. El estado actual está al inicio de este archivo.
- El formulario propio no forma parte de F10. Su estado actual está al inicio de este archivo.
- El rollback no está probado. La caché de Cloudflare tras un cambio posterior tampoco se ha vuelto a observar.
