# Estado del proyecto

## Identificación

- Versión objetivo: v1.1.0
- Entorno de desarrollo: Cursor Cloud
- Persistencia: GitHub, repositorio público `AntonioZurano/PortFolio-Web`
- Rama de trabajo: `feature/portfolio-v1.1.0`
- Commit base: `d6c19c77f5fd4189f266e470c7eccf930dd18e36`
- SHA de persistencia de F01, aprobado: `eee0eca4cd61fab6a9d3f8bce5d3e862b16ef06b`
- Sitio público: https://dev.antoniozurano.com

El SHA aprobado expresamente por el propietario tiene prioridad cuando es posterior al SHA histórico de este archivo. El SHA del commit de F02.1 se verifica después del push y no se registra dentro de ese mismo commit.

## Fases

| Fase | Nombre | Estado |
|---|---|---|
| F00 | Auditoría inicial | Completada |
| F01 | Documentación y metodología | Completada y persistida |
| F01.1 | Persistencia documental | Completada y verificada |
| F02.1 | Sistema visual, navegación y temas | Implementada |
| F02.1.1 | Revisión visual previa a persistencia | Realizada |
| F02.1.2 | Ajustes visuales y persistencia | Ajustes realizados; persistencia autorizada |
| F02.2 | Diseño y contenido de la portada | Pendiente de autorización |
| F02.3 | Validación visual y responsive | Pendiente |
| F03 | Renovación de Sobre mí | Pendiente |
| F04 | Currículum y formación | Pendiente |
| F05 | Portfolio de proyectos | Pendiente |
| F06 | Contacto y agradecimiento | Pendiente |
| F07 | SEO, accesibilidad y responsive | Pendiente |
| F08 | Pruebas automatizadas y CI | Pendiente |
| F09 | Revisión final y Pull Request | Pendiente |
| F10 | Publicación y validación | Pendiente |

F01 y F01.1 están persistidas. F02.1 queda implementada con los ajustes de F02.1.2. F02.2 no debe iniciarse sin autorización expresa.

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
- El CV enlazado sigue siendo `CV/CV_Antonio_Zurano.pdf` hasta F04.

## Limitaciones reales de F02.1

- La portada sigue siendo provisional. El titular profesional, los botones y el contenido definitivo corresponden a F02.2.
- En móvil y tablet la fotografía sigue apareciendo antes del texto. El orden definitivo corresponde a F02.2.
- Las páginas interiores conservan textos y estructuras anteriores.
- Proyectos mantiene los sitios WordPress existentes. El rediseño definitivo corresponde a F05.
- El currículum conserva las barras de habilidades hasta F04.
- Contacto conserva el formulario FormSubmit y el mapa hasta F06.
- El blog permanece fuera del menú y solo recibe la compatibilidad mínima con los tokens visuales.
- La validación de esta fase se ha hecho en Chrome headless del entorno Cloud, sin lector de pantalla y sin pruebas contra producción.
- No se ha publicado ni desplegado esta rama.

## Bloqueos y dependencias externas

- Autorización para iniciar F02.2: pendiente.
- Verificación del mecanismo real de sincronización entre GitHub y Plesk: pendiente.
- Documentación y validación del rollback: pendiente.
- CV actualizado: pendiente de incorporar.
- Información y estado de los proyectos candidatos de F05: pendiente de verificar.
- Textos profesionales definitivos de las páginas interiores: pendientes de las fases correspondientes.
- Cifras, testimonios y clientes sin acreditar: no deben reutilizarse.

## Hallazgos de F00 todavía abiertos

El sitio publicado en `main` sigue mostrando el contenido anterior a v1.1.0. En la rama de trabajo, F02.1 sustituye la navegación lateral, aplica la base visual y los temas, y corrige el desbordamiento de las etiquetas de tecnologías. Siguen pendientes el posicionamiento de la portada, los textos interiores, el CV de julio de 2025, el portfolio, las imágenes pesadas, el formulario, el mapa, el SEO y la imagen Open Graph.

## Próximos pasos

1. Esperar autorización expresa para iniciar F02.2.
2. No fusionar en `main` ni desplegar sin una fase posterior autorizada.
3. Mantener F02.3 pendiente hasta completar F02.2.

## Continuidad para un agente nuevo

No usar el historial de una conversación anterior como fuente principal.

1. Leer `AGENTS.md`, este archivo, `PROJECT_PLAN.md`, `WORKFLOW.md` y `README.md`.
2. Verificar que el remoto es `AntonioZurano/PortFolio-Web`.
3. Verificar la rama y el SHA aprobado. Si el propietario ha aprobado un SHA posterior, ese SHA prevalece.
4. No iniciar F02.2 sin autorización expresa.
