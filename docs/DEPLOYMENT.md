# Despliegue

Este documento separa lo confirmado, lo pendiente, el procedimiento propuesto y lo realmente probado. No configura Plesk, Cloudflare ni GitHub.

## Estado actual confirmado

- Dominio público: https://dev.antoniozurano.com
- Repositorio: https://github.com/AntonioZurano/PortFolio-Web
- El repositorio es público.
- Rama de producción: `main`.
- Plesk tiene seleccionada la rama `main`.
- El modo de despliegue configurado en Plesk es automático.
- El directorio de publicación se referencia aquí como `<DEPLOY_PATH>`.
- Las acciones posteriores al despliegue están desactivadas.
- Plesk dispone de una URL de webhook generada, referenciada como `<WEBHOOK_URL>`.
- En la revisión de GitHub no aparecieron webhooks registrados.
- El origen responde como Plesk. Cloudflare está delante del dominio público.
- F08 añade un workflow de GitHub Actions solo para validar. F09 actualiza sus acciones a `actions/checkout@v7`, `actions/setup-node@v7` y `actions/upload-artifact@v6`. Las pruebas siguen en Node 22. Ese workflow no despliega.
- No hay GitHub Pages.

## Pendiente de verificación

- El disparador que debe hacer llegar a Plesk un cambio publicado en `main`.
- Si ese disparador es el webhook de Plesk, una consulta periódica u otro mecanismo.
- Si un merge en `main` actualiza producción sin una acción manual adicional.
- El procedimiento real de rollback en Plesk.
- La caché efectiva de Cloudflare tras una publicación.
- Qué archivos de la raíz del repositorio quedan accesibles en `<PRODUCTION_DOMAIN>`.

Mientras esto no esté verificado, no asumir que un merge en `main` publica el sitio.

## Diferencia entre pull y despliegue

Actualizar la copia Git del servidor y publicar el sitio pueden ser pasos distintos.

- Pull o fetch: el servidor obtiene commits nuevos.
- Despliegue: esos archivos quedan servidos en `<DEPLOY_PATH>` y visibles en `<PRODUCTION_DOMAIN>`.

El modo automático de Plesk indica la intención de desplegar al detectar cambios en la rama seleccionada. La ausencia de webhook en GitHub deja abierto cómo se entera Plesk de esos cambios.

## Integración continua y publicación

La integración continua de F08 solo comprueba calidad. El workflow `Validate static site` no publica archivos, no hace push a `main` y no llama al webhook de Plesk.

La publicación en producción depende de Plesk y de la rama `main`. Una validación correcta no despliega. Un despliegue no sustituye la revisión del contenido publicado.

## Procedimiento propuesto

Este procedimiento no se ha ejecutado en esta fase.

### Antes de publicar

1. Confirmar que el cambio entra por Pull Request hacia `main` y con autorización.
2. Revisar el diff y las validaciones de la fase.
3. Preparar una copia de seguridad del contenido servido en `<BACKUP_PATH>`, fuera de este repositorio.
4. Anotar el commit que está ahora en producción.
5. Revisar qué archivos no deberían quedar públicos si Plesk publica la raíz completa del repositorio.

### Publicación controlada

1. Fusionar en `main` solo con autorización.
2. Verificar en GitHub el SHA resultante de `main`.
3. Comprobar en Plesk, por parte del propietario, si el despliegue se ha producido y qué commit ha quedado publicado.
4. No usar desde este entorno el acceso al VPS ni a Plesk.

### Después de publicar

1. Comprobar https://dev.antoniozurano.com y las páginas modificadas.
2. Comprobar el CV, los estáticos principales y que no se hayan publicado archivos internos no deseados.
3. Si Cloudflare sirve una copia anterior, tener en cuenta la caché antes de dar la publicación por fallida o por correcta.
4. Registrar el resultado. No marcar el despliegue como verificado si solo se ha visto el merge en GitHub.

## Archivos publicables

Si Plesk publica la raíz completa del repositorio, pueden quedar accesibles archivos auxiliares: Markdown, `package.json`, `package-lock.json`, `tests/`, el workflow y otros recursos que no forman parte del sitio. Los mockups de la primera versión ya no están en el repositorio. Esos archivos de prueba no contienen secretos. `node_modules`, los informes y los resultados generados no se versionan.

Antes de F10 hay que revisar qué debe publicarse y qué debe quedar solo en el repositorio. Esa revisión del directorio servido no se ha hecho todavía. F09 no cambia la configuración de Plesk.

Usar `<PRODUCTION_DOMAIN>` cuando el procedimiento necesite referirse al dominio sin repetir comprobaciones. El dominio público actual es `dev.antoniozurano.com`.

## Recuperación propuesta

El rollback no está probado.

### Opción preferente

1. Revertir en Git el cambio publicado mediante `git revert`, sin reescribir el historial.
2. Publicar esa reversión por el mismo cauce autorizado hacia `main`.
3. Verificar el commit y el contenido servido.

### Alternativa

Restaurar la copia guardada en `<BACKUP_PATH>` sobre `<DEPLOY_PATH>`, por parte de quien administre el servidor.

No usar force push, `git reset --hard` sobre `main` ni un redespliegue no verificado como primer mecanismo de recuperación.

## Datos que no deben versionarse

No incluir en este repositorio:

- `<WEBHOOK_URL>` completa
- `<PLESK_HOST>`
- `<DEPLOY_USER>`
- credenciales
- direcciones privadas
- tokens

Esos valores permanecen fuera de la documentación versionada.
