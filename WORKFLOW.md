# Flujo de trabajo

## Normas del proyecto

Estas normas describen cómo debe trabajarse. No describen protecciones ya activas en GitHub.

Estado real comprobado en F00, y vigente salvo donde se indica:

- `main` no está protegida.
- No hay rulesets.
- F00 no encontró GitHub Actions. Desde F08 existe el workflow `Validate static site`, solo para validar. No despliega.
- Un push directo a `main` sigue siendo técnicamente posible.

Por norma del proyecto, `main` no se modifica directamente.

## Flujo

```mermaid
flowchart TD
    mainBranch[main] --> workBranch[Rama de trabajo autorizada]
    workBranch --> phaseWork[Desarrollo por fases]
    phaseWork --> checks[Validaciones]
    checks --> ownerReview[Revisión del propietario]
    ownerReview --> authorizedCommit[Commit autorizado]
    authorizedCommit --> workPush[Push a la rama de trabajo]
    workPush --> remoteCheck[Verificación del SHA remoto]
    remoteCheck --> pullRequest[Pull Request hacia main]
    pullRequest --> prReview[Revisión]
    prReview --> authorizedMerge[Merge autorizado a main]
    authorizedMerge --> publishCheck[Comprobación de publicación]
```

1. Partir de `main`.
2. Trabajar en la rama autorizada. v1.1.0 se hizo en `feature/portfolio-v1.1.0`. Una corrección posterior parte del `main` publicado, en la rama indicada para ese trabajo. El formulario propio usa `feature/formulario-propio`.
3. Desarrollar una fase cada vez.
4. Validar.
5. Actualizar `STATUS.md` cuando la fase lo requiera.
6. Entregar el informe.
7. Esperar la revisión del propietario.
8. Hacer commit y push solo con autorización expresa.
9. Verificar el SHA en GitHub.
10. Abrir el Pull Request hacia `main`, revisarlo y fusionarlo solo con autorización.
11. Comprobar después si producción refleja el commit publicado. Esa comprobación de despliegue no forma parte de la integración continua.

## Rama de trabajo

v1.1.0 usó una sola rama: `feature/portfolio-v1.1.0`. Esa rama se conserva después del merge, salvo que el propietario pida otra cosa. Una corrección posterior usa la rama autorizada para ese cambio. Las ramas históricas no se eliminan.

## Desarrollo asistido mediante Cursor Cloud

v1.1.0 se desarrolló en Cursor Cloud con agentes de IA, bajo dirección del propietario. Las correcciones posteriores siguen la misma dirección y las mismas autorizaciones.

- El propietario define requisitos, prioridades y decisiones de arquitectura.
- El agente implementa únicamente la fase autorizada.
- El propietario supervisa y revisa los cambios.
- El código y la documentación generados se validan antes de darlos por aceptados.
- La publicación requiere autorización expresa del propietario, que responde de lo publicado.

Commit, push, Pull Request, merge y producción siguen sujetos a las autorizaciones de este flujo. Un commit del agente no publica el sitio y no sustituye la revisión del propietario.

## Atribución

Este proyecto acepta la atribución automática legítima de Cursor Cloud.

- El autor del commit puede ser Cursor Agent cuando el trabajo lo realiza el agente Cloud.
- Antonio Zurano Blázquez puede figurar como coautor cuando corresponde a su participación en la definición, dirección y desarrollo del proyecto.
- Los trailers automáticos legítimos se conservan.
- No se ocultan, no se eliminan y no se reescriben autores, correos ni hooks para alterar la atribución.

La atribución documenta el uso de agentes. No transfiere al agente la responsabilidad de la publicación.

## Commits

- Commits pequeños y coherentes por fase.
- Conventional Commits.
- Conservar la atribución automática legítima de Cursor Cloud.
- Validar antes de cada commit.
- Revisar el diff antes de cada push.
- No crear el commit ni el push hasta la autorización de esa fase.

Tipos:

- `docs:` documentación
- `feat:` funcionalidad o contenido nuevo del sitio
- `fix:` corrección
- `refactor:` cambio interno sin alterar el comportamiento previsto
- `style:` formato o estilo visual
- `test:` pruebas
- `ci:` integración continua
- `perf:` rendimiento
- `chore:` mantenimiento

Ejemplos orientativos:

```text
docs: establish portfolio documentation and AI-assisted development workflow
feat: update professional homepage
perf: optimize portfolio images
test: add responsive navigation checks
ci: validate static website on pull requests
```

## Pull Request

El Pull Request se reserva para el cierre de una versión o para un cambio posterior autorizado hacia `main`.

Debe incluir el alcance, las validaciones realizadas, las limitaciones y las evidencias disponibles. No debe afirmar que producción ya se actualizó.

## Integración continua y despliegue

- CI: el workflow `Validate static site` ejecuta las comprobaciones de calidad en push a `feature/portfolio-v1.1.0` y en pull request hacia `main`. En la rama del formulario esas comprobaciones incluyen PHP 8.4 y un transporte de correo simulado. No despliega. Un push a otra rama de trabajo no dispara ese workflow por sí solo; el pull request hacia `main` sí.
- CD: publicación del sitio. Las capturas anteriores de Plesk mostraban la rama `main` seleccionada y el modo automático. El propietario comprobó después la corrección temporal de Contacto en el sitio publicado. El formulario de `feature/formulario-propio` está probado en staging y no está publicado. Un merge en `main` no basta para dar una publicación por hecha.

Una comprobación de CI en verde no publica el sitio. Un merge en `main` no debe darse por publicado hasta verificar el resultado.

## Continuidad entre sesiones Cloud

GitHub es la fuente de persistencia. El disco del agente no lo es.

Antes de continuar:

1. Leer `AGENTS.md`, `STATUS.md`, `PROJECT_PLAN.md`, `WORKFLOW.md` y `README.md`.
2. Verificar repositorio, rama, SHA y árbol de trabajo.
3. Comparar el entorno con GitHub.
4. Si el último trabajo autorizado no está en GitHub, tratarlo como no persistido.

## Bloqueos

Detenerse e informar cuando:

- El repositorio o el SHA aprobado no coinciden.
- Hay cambios inesperados.
- Falta una autorización necesaria.
- Una validación de producción requeriría acceder a Plesk, al VPS o a Cloudflare.
- Falta información confirmada de un proyecto, del CV o del despliegue.

No resolver un bloqueo con reset destructivo, force push, borrado de ramas o publicación directa en `main`.

## Verificación de persistencia

Después de un push autorizado:

1. Comprobar el SHA remoto de la rama de trabajo autorizada.
2. Comprobar que coincide con el commit local autorizado.
3. Revisar el resultado del workflow `Validate static site` cuando el push o el pull request lo hayan disparado.
4. Actualizar `STATUS.md` en la siguiente fase autorizada con el SHA ya verificado.
