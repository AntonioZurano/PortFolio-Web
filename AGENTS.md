# Instrucciones para agentes

## Objetivo

Este repositorio contiene el portfolio profesional de Antonio Zurano Blázquez, publicado en https://dev.antoniozurano.com.

`main` contiene el merge `ee66c9dae1c975a9a6bb0827b43411967a33cd8a` de la corrección temporal de Contacto. El propietario hizo pull en Plesk y comprobó que Contacto publicado muestra el aviso temporal y el enlace `mailto:azurano@outlook.es`. No hay tag ni GitHub Release. El sitio publicado sigue siendo HTML, CSS y JavaScript. El formulario propio está implementado en `feature/formulario-propio` y el propietario lo ha probado en staging. La Pull Request #5 sigue en borrador. Producción conserva el enlace temporal por correo.

## Arquitectura actual

- Sitio estático en HTML5, CSS3 y JavaScript.
- El sitio publicado sigue siendo HTML, CSS y JavaScript, sin bundler ni framework de aplicación. F08 añade `package.json` solo para las pruebas con Playwright.
- Páginas independientes. F02.1 sustituye la barra lateral por una cabecera superior compartida y añade temas claro y oscuro.
- La publicación sale de la rama `main` mediante la integración Git de Plesk. Un merge no se da por publicado hasta comprobar el contenido servido.
- Cloudflare está delante del dominio público. Su configuración no se modifica desde este repositorio.

## Tecnologías permitidas en el sitio actual

- HTML5, CSS3 y JavaScript.
- En esta rama, un endpoint PHP de contacto y PHPMailer 7.5.3. Esa pieza no está publicada.
- Recursos estáticos: imágenes, fuentes, PDF, sitemap y robots.
- Documentación Markdown.
- Playwright, PHP y GitHub Actions solo para validación. No despliegan.

Astro, TypeScript y una base de datos quedan fuera de este trabajo. El formulario de esta rama no usa base de datos ni panel de administración. La configuración SMTP permanece fuera del repositorio y de la raíz servida.

## Alcance

Trabajar únicamente en la fase autorizada. No adelantar fases posteriores.

Leer, al comenzar una sesión:

1. `AGENTS.md`
2. `STATUS.md`
3. `PROJECT_PLAN.md`
4. `WORKFLOW.md`
5. `README.md`
6. La documentación específica de la fase

## Entorno

GitHub es la fuente de persistencia entre sesiones. El trabajo asistido de v1.1.0 se hizo en Cursor Cloud.

No depender del sistema de archivos del agente, de terminales locales ni de archivos temporales como única fuente de continuidad.

Los cambios pendientes de revisión permanecen en el entorno actual hasta recibir instrucciones. Si esos cambios todavía no están en GitHub, informar de que no están persistidos.

## Preflight obligatorio

Antes de editar:

1. Confirmar que el remoto es `AntonioZurano/PortFolio-Web`.
2. Confirmar la rama activa. Debe ser la rama autorizada para el trabajo en curso. `feature/portfolio-v1.1.0` fue la rama de v1.1.0. Una corrección posterior parte del `main` publicado.
3. Ejecutar `git fetch origin` y revisar el estado remoto.
4. Comparar HEAD con el último SHA aprobado. Si el propietario ha aprobado expresamente un SHA posterior al registrado en `STATUS.md`, ese SHA tiene prioridad.
5. Comprobar que el árbol de trabajo no contiene cambios inesperados.
6. Leer la documentación de continuidad.
7. Detectar diferencias entre el entorno Cloud y GitHub.

Si el repositorio, la rama o el SHA no coinciden, o hay cambios inesperados, detenerse e informar.

## Protección del trabajo existente

- No usar `git reset --hard`, `git clean`, `git stash` automático ni force push.
- No sobrescribir ramas existentes.
- No borrar ramas, incluidas las históricas `dev`, `add_2024`, `captcha` y `recaptcha`.
- No modificar `main` directamente.
- No modificar otros repositorios ni otros proyectos.
- No descartar cambios locales sin autorización.

## Producción

- No acceder al VPS ni a Plesk.
- No modificar Cloudflare.
- No configurar webhooks, secrets ni variables remotas.
- No ejecutar despliegues.
- No enviar formularios reales durante las pruebas.
- Un merge en `main` no debe asumirse como publicación correcta hasta verificar el disparador de Plesk.

## Autorizaciones

No realizar commit, push, Pull Request ni merge sin autorización expresa para esa operación.

No instalar dependencias sin autorización.

Este repositorio acepta las atribuciones legítimas generadas por Cursor Cloud. Cuando el commit corresponde al trabajo del agente Cloud, el autor puede ser Cursor Agent. Cuando corresponde a la participación del propietario en la definición, dirección y desarrollo del proyecto, Antonio Zurano Blázquez puede figurar como coautor.

No ocultar ni eliminar atribuciones legítimas. No modificar artificialmente la autoría. No modificar los hooks, `core.hooksPath` ni la configuración de Git para alterar esa atribución.

La supervisión, la revisión de cambios y la autorización de publicación siguen correspondiendo al propietario.

No introducir secretos, credenciales, URLs privadas de webhook, rutas internas reales ni datos de acceso. En documentación versionada usar placeholders como `<DEPLOY_PATH>`, `<PLESK_HOST>`, `<WEBHOOK_URL>`, `<DEPLOY_USER>`, `<BACKUP_PATH>` y `<PRODUCTION_DOMAIN>`.

## Continuidad

Al terminar una fase autorizada:

- Actualizar `STATUS.md` con el estado real.
- Informar de validaciones ejecutadas y de limitaciones.
- No presentar una fase como aprobada antes de la revisión del propietario.
- No registrar dentro de un commit el SHA de ese mismo commit. El SHA se verifica después del push.

## Recuperación en un agente Cloud nuevo

1. Leer esta documentación en el orden indicado.
2. Repetir el preflight.
3. Usar la rama autorizada. Si el trabajo es la continuidad de v1.1.0 y `feature/portfolio-v1.1.0` existe en GitHub, comprobar que su historial corresponde al estado aprobado antes de usarla.
4. Si la rama autorizada no existe en local ni en remoto, recrearla desde `origin/main` solo cuando el repositorio sea el esperado, el SHA de `origin/main` coincida con el commit base aprobado, el árbol esté limpio y no haya trabajo pendiente que pueda perderse.
5. Si hay cambios locales sin persistir en GitHub, no descartarlos. Informar y esperar instrucciones.
6. Continuar solo la fase indicada en `STATUS.md`.
