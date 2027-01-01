# Instrucciones para agentes

## Objetivo

Este repositorio contiene el portfolio profesional de Antonio Zurano Blázquez, publicado en https://dev.antoniozurano.com.

La versión en curso es **v1.1.0**. El objetivo es actualizar el contenido, la calidad técnica y la mantenibilidad del sitio estático actual, sin cambiar todavía de stack.

## Arquitectura actual

- Sitio estático en HTML5, CSS3 y JavaScript.
- El sitio publicado sigue siendo HTML, CSS y JavaScript, sin bundler ni framework de aplicación. F08 añade `package.json` solo para las pruebas con Playwright.
- Páginas independientes. F02.1 sustituye la barra lateral por una cabecera superior compartida y añade temas claro y oscuro.
- Publicación prevista desde la rama `main` mediante la integración Git de Plesk.
- Cloudflare está delante del dominio público. Su configuración no se modifica desde este repositorio.

## Tecnologías permitidas en v1.1.0

- HTML5, CSS3 y JavaScript.
- Recursos estáticos: imágenes, fuentes, PDF, sitemap y robots.
- Documentación Markdown.
- Playwright y GitHub Actions, incorporados en F08 solo para validación. No forman parte del sitio publicado ni del despliegue.

Astro, TypeScript, backend, base de datos y un formulario propio quedan fuera de v1.1.0.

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

El entorno principal de v1.1.0 es Cursor Cloud. GitHub es la fuente de persistencia entre sesiones.

No depender del sistema de archivos del agente, de terminales locales ni de archivos temporales como única fuente de continuidad.

Los cambios pendientes de revisión permanecen en el entorno actual hasta recibir instrucciones. Si esos cambios todavía no están en GitHub, informar de que no están persistidos.

## Preflight obligatorio

Antes de editar:

1. Confirmar que el remoto es `AntonioZurano/PortFolio-Web`.
2. Confirmar la rama activa. Durante v1.1.0 debe ser `feature/portfolio-v1.1.0`, salvo instrucción expresa.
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
3. Si `feature/portfolio-v1.1.0` existe en GitHub, comprobar que su historial corresponde al último estado aprobado antes de usarla.
4. Si la rama no existe en local ni en remoto, recrearla desde `origin/main` solo cuando el repositorio sea el esperado, el SHA de `origin/main` coincida con el commit base aprobado, el árbol esté limpio y no haya trabajo pendiente que pueda perderse.
5. Si hay cambios locales sin persistir en GitHub, no descartarlos. Informar y esperar instrucciones.
6. Continuar solo la fase indicada en `STATUS.md`.
