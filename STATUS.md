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
| F07 | SEO, accesibilidad y responsive | Pendiente |
| F08 | Pruebas automatizadas y CI | Pendiente |
| F09 | Revisión final y Pull Request | Pendiente |
| F10 | Publicación y validación | Pendiente |

F01, F01.1, F02.1, F02.2, F02.3, F03, F04, F05 y F06 están persistidas en `feature/portfolio-v1.1.0`. F02.3, F03, F04, F05 y F06 quedan pendientes de revisión del propietario. No hay Pull Request ni merge de esta versión.

El SHA del commit de F06 se verifica después del push y no se registra dentro de ese mismo commit. El commit `4bc5cdb26e443c1d999c1aeaa05ea31c98645c2f` añadió el PDF aprobado `CV/CV_Antonio_Zurano_Desarrollador_Python_FullStack.pdf` y forma parte de esta rama.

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

- Aplicación estática, sin `package.json` y sin pruebas automatizadas.
- No hay GitHub Actions.
- `main` no está protegida.
- No hay tags publicados.
- GitHub Pages no está activo.
- Plesk tiene seleccionada la rama `main` y el modo de despliegue automático.
- El directorio de publicación confirmado se documenta en los procedimientos como `<DEPLOY_PATH>`.
- Las acciones posteriores al despliegue en Plesk están desactivadas.
- Plesk muestra una URL de webhook generada. La revisión de GitHub no mostró webhooks registrados. El disparador automático sigue pendiente de verificación.
- El rollback no está documentado como procedimiento probado.
- La fotografía personal sigue en `assets/img/default-user.jpg`.
- El CV enlazado sigue en la ruta pública `CV/CV_Antonio_Zurano.pdf`. Desde F04 ese archivo contiene el PDF aprobado, idéntico a `CV/CV_Antonio_Zurano_Desarrollador_Python_FullStack.pdf`.
- `assets/img/og-image.jpg` no existe. La portada usa de forma temporal `https://dev.antoniozurano.com/assets/img/default-user.jpg` en Open Graph, Twitter y JSON-LD. La sustitución corresponde a F07.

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
- El blog permanece fuera del menú y solo recibe la compatibilidad mínima con los tokens visuales.
- La validación de esta fase se ha hecho en Chrome headless del entorno Cloud, sin lector de pantalla y sin pruebas contra producción. No se ha enviado el formulario.
- LinkedIn ha respondido con un bloqueo habitual a peticiones automatizadas. El enlace se conserva porque ya figura en el sitio; no se ha comprobado la página en un navegador con sesión.
- No se ha publicado ni desplegado esta rama.

## Limitaciones reales de F03

- Sobre mí distingue la experiencia consolidada en sistemas y telecomunicaciones, el trabajo freelance en desarrollo web desde 2022 y la formación reciente. No nombra centros, títulos, fechas ni certificaciones; ese detalle está en Currículum desde F04.
- La fecha de inicio freelance procede del CV disponible `CV/CV_Antonio_Zurano.pdf`, que indica diseñador web freelance desde 2022. Esa fecha no se presenta como años de experiencia con Python.
- La página no nombra clientes, no publica resultados y no describe funciones de proyectos en desarrollo.
- Email y teléfono permanecen en `contacto.html`.
- Canonical, Open Graph y JSON-LD de esta página quedan para F07.
- La validación de esta fase se ha hecho en local, en ambos temas y en las resoluciones pedidas, sin lector de pantalla y sin pruebas contra producción.
- Esta fase no incluía la validación visual de F02.3. Esa revisión queda registrada más abajo.

## Bloqueos y dependencias externas

- Verificación del mecanismo real de sincronización entre GitHub y Plesk: pendiente.
- Documentación y validación del rollback: pendiente.
- Prueba controlada de entrega del formulario desde la web publicada: pendiente.
- Cifras, testimonios y clientes sin acreditar: no deben reutilizarse.

## Hallazgos de F00 todavía abiertos

El sitio publicado en `main` sigue mostrando el contenido anterior a v1.1.0. En la rama de trabajo, F02.1 sustituye la navegación lateral, aplica la base visual y los temas, F02.2 sustituye la portada provisional por la presentación profesional, F02.3 revisa ese sistema visual, F03 renueva Sobre mí, F04 renueva Currículum y el PDF descargable, F05 renueva Proyectos y F06 renueva Contacto y Agradecimiento. Siguen pendientes el SEO transversal y la imagen Open Graph definitiva. Las miniaturas nuevas de Proyectos están en WebP. Los PNG anteriores de varios megabytes se conservan y ya no se usan en `portafolio.html`.

## Próximos pasos

1. Esperar la revisión del propietario de F06.
2. No fusionar en `main` ni desplegar sin una fase posterior autorizada.
3. Mantener F07 pendiente. No declarar verificada la entrega del formulario hasta una prueba controlada desde la web publicada.

## Continuidad para un agente nuevo

No usar el historial de una conversación anterior como fuente principal.

1. Leer `AGENTS.md`, este archivo, `PROJECT_PLAN.md`, `WORKFLOW.md` y `README.md`.
2. Verificar que el remoto es `AntonioZurano/PortFolio-Web`.
3. Verificar la rama y el SHA aprobado. Si el propietario ha aprobado un SHA posterior, ese SHA prevalece.
4. Tratar F02.2, F02.3, F03, F04, F05 y F06 como persistidas. El SHA de F06 se comprueba en el remoto después del push. F02.3, F03, F04, F05 y F06 siguen pendientes de revisión del propietario. No iniciar F07 sin autorización expresa.

## Limitaciones reales de F04

- Currículum resume el CV aprobado y ofrece el PDF completo para descargar. No reproduce las dos páginas del PDF.
- El correo profesional `azurano@outlook.es` aparece en Currículum. Desde F06 también es el correo visible de Contacto.
- RentFlow Control y RetailFlow Backend se identifican como proyectos en desarrollo y de código privado. No se enlazan sus repositorios. RetailFlow no presenta NiceGUI.
- El proyecto de extractos financieros se describe según el CV aprobado. Currículum no le atribuye publicación ni un despliegue verificado aparte.
- CashFlow Control enlaza únicamente el caso de estudio público.
- En F04, `portafolio.html` conservaba los proyectos anteriores y Currículum no enlazaba esa página desde las fichas de proyecto. F05 renueva Proyectos y añade esos enlaces.
- Canonical, Open Graph y JSON-LD de Currículum quedan para F07.
- Los PDF históricos `CV Antonio Zurano_1.pdf` y `CV_Antonio_Zurano_2.pdf` se conservan y no están enlazados.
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
- Canonical, Open Graph y JSON-LD de Proyectos quedan para F07.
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
- `map.js`, `alert.js` y `loader.css` no se enlazan. `map.js` conserva el embed antiguo y queda para una limpieza posterior.
- La validación local no envió el formulario. No se ha comprobado la recepción en Gmail, la copia en Outlook, el captcha ni la redirección real. Esa prueba requiere un envío controlado desde la web publicada.
- Canonical, Open Graph y JSON-LD de Contacto y Agradecimiento quedan para F07.
- La revisión se ha hecho en local, en ambos temas y en las resoluciones pedidas, sin lector de pantalla y sin pruebas contra producción.
- No se ha publicado ni desplegado esta rama.
