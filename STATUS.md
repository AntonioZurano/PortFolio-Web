# Estado del proyecto

## Identificación

- Versión objetivo: v1.1.0
- Entorno de desarrollo: Cursor Cloud
- Persistencia: GitHub, repositorio público `AntonioZurano/PortFolio-Web`
- Rama de trabajo: `feature/portfolio-v1.1.0`
- Commit base: `d6c19c77f5fd4189f266e470c7eccf930dd18e36`
- Último commit remoto verificado antes de esta persistencia: `d6c19c77f5fd4189f266e470c7eccf930dd18e36` en `origin/main`
- Sitio público: https://dev.antoniozurano.com

El SHA de un commit de fase se anota aquí solo después de crearlo, publicarlo y verificarlo. Este documento no registra el SHA del commit de persistencia de F01, porque ese commit todavía no forma parte del contenido versionado en el momento de redactar este estado.

## Fases

| Fase | Nombre | Estado |
|---|---|---|
| F00 | Auditoría inicial | Completada y revisada |
| F01 | Documentación y metodología | Implementada documentalmente; persistencia autorizada; revisión definitiva en GitHub pendiente |
| F02 | Renovación de Inicio | Pendiente de autorización |
| F03 | Renovación de Sobre mí | Pendiente |
| F04 | Currículum y formación | Pendiente |
| F05 | Portfolio de proyectos | Pendiente |
| F06 | Contacto y agradecimiento | Pendiente |
| F07 | SEO, accesibilidad y responsive | Pendiente |
| F08 | Pruebas automatizadas y CI | Pendiente |
| F09 | Revisión final y Pull Request | Pendiente |
| F10 | Publicación y validación | Pendiente |

F01 no tiene aprobación definitiva. El propietario revisará los documentos después de su publicación en GitHub. F02 no debe iniciarse sin autorización.

## Decisiones confirmadas

D01 a D19 están recogidas en `PROJECT_PLAN.md`. D19 está aprobada.

Resumen operativo:

- v1.1.0 mantiene HTML, CSS y JavaScript.
- `main` sigue siendo la rama de producción.
- El trabajo de esta versión ocurre en `feature/portfolio-v1.1.0`.
- Cursor Cloud es el entorno de desarrollo.
- GitHub es la fuente de continuidad.
- Los commits y push requieren autorización por fase.
- CI y CD permanecen separados.
- Se acepta la atribución automática legítima de Cursor Cloud.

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

## Bloqueos y dependencias externas

- Revisión definitiva de la documentación F01 publicada en GitHub: pendiente del propietario.
- Autorización para iniciar F02: pendiente.
- Verificación del mecanismo real de sincronización entre GitHub y Plesk: pendiente.
- Documentación y validación del rollback: pendiente.
- CV actualizado: pendiente de incorporar.
- Información y estado de los proyectos candidatos de F05: pendiente de verificar.
- Textos profesionales definitivos de las páginas: pendientes de las fases correspondientes.
- Cifras, testimonios y clientes sin acreditar: no deben reutilizarse.

El bloqueo anterior sobre la atribución automática de Cursor Cloud quedó resuelto con la aprobación de D19. La asociación efectiva de esa coautoría con la cuenta de GitHub se comprueba después del push.

## Hallazgos de F00 todavía abiertos

El sitio publicado sigue mostrando el contenido anterior a v1.1.0. Entre los problemas aceptados están el posicionamiento desactualizado, la home insuficiente, la duplicación del sidebar, el CV de julio de 2025, el portfolio centrado en WordPress, imágenes pesadas, contraste insuficiente, formulario y mapa incompletos, SEO genérico, imagen Open Graph ausente y README anterior a esta documentación.

Esos problemas están planificados. No están corregidos.

## Próximos pasos

1. Publicar la documentación F01 en `feature/portfolio-v1.1.0`, con la autorización ya concedida para esa persistencia.
2. Verificar en GitHub el commit y la rama, sin registrar aquí un SHA todavía no comprobado.
3. Revisión directa del propietario sobre los archivos publicados.
4. Inicio de F02 solo con autorización.

## Continuidad para un agente nuevo

No usar el historial de una conversación anterior como fuente principal.

1. Leer `AGENTS.md`, este archivo, `PROJECT_PLAN.md`, `WORKFLOW.md` y `README.md`.
2. Verificar que el remoto es `AntonioZurano/PortFolio-Web`.
3. Verificar la rama y el SHA base.
4. Si la rama feature ya existe en GitHub, usarla solo si corresponde al último estado aprobado.
5. No iniciar F02 mientras la revisión definitiva de F01 y su autorización sigan pendientes.
