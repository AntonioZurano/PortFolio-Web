# Changelog

El formato sigue Keep a Changelog. Este archivo registra solo cambios realizados en el repositorio.

## [Unreleased]

Cambios preparados para v1.1.0. Permanecen en Unreleased. No hay tag ni release de esta versión.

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

### Changed

- `README.md` describe el estado real del sitio estático, el objetivo de v1.1.0, la documentación del repositorio y el desarrollo asistido por inteligencia artificial.
- La navegación lateral de las páginas principales pasa a una cabecera superior.
- La fotografía personal se integra de forma provisional en la página de inicio.
- `STATUS.md`, `AGENTS.md` y `PROJECT_PLAN.md` registran la aprobación de F01 y el avance de F02.1.
- `blog.html` carga los tokens nuevos para que el CSS compartido no deje esa página sin estilos legibles. El contenido y el menú del blog no se han rediseñado.
- En móvil y tablet el selector de tema queda visible en la cabecera, junto al botón de menú.
- El botón de menú muestra el icono de hamburguesa cuando está cerrado y un cierre cuando está abierto.

### Fixed

- Las tecnologías de cada proyecto vuelven a quedar dentro de su tarjeta, con separación respecto a la tarjeta siguiente y sin recortar descripciones.
