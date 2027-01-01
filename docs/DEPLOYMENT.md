# Despliegue

Este documento separa lo confirmado, lo pendiente, el procedimiento propuesto y lo realmente probado. No configura Plesk, Cloudflare ni GitHub.

## Estado actual confirmado

- Dominio público: https://dev.antoniozurano.com
- Repositorio: https://github.com/AntonioZurano/PortFolio-Web
- El repositorio es público.
- Rama de producción: `main`.
- Las capturas actuales de Plesk muestran la rama `main` seleccionada y el modo Automático.
- El directorio de despliegue y la raíz del documento coinciden en `/dev.antoniozurano.com`, según esas capturas.
- No hay webhooks configurados en GitHub.
- El origen responde como Plesk. Cloudflare está delante del dominio público.
- F08 añade un workflow de GitHub Actions solo para validar. F09 actualiza sus acciones a `actions/checkout@v7`, `actions/setup-node@v7` y `actions/upload-artifact@v6`. Las pruebas siguen en Node 22. Ese workflow no despliega.
- No hay GitHub Pages.
- El propietario acepta que, en v1.1.0, Plesk despliegue el repositorio en esa raíz pública y que archivos auxiliares sin secretos puedan quedar accesibles por URL. Ejemplos: `README.md`, la documentación, `package.json` y `tests/`.
- Esa aceptación no afirma que todas esas URL respondan ya. Se comprobarán después del despliegue.
- Esos archivos no pueden contener secretos, credenciales ni URLs privadas de webhook.

## Pendiente de verificación

- Después de un merge autorizado hará falta «Pull ahora» en Plesk. Queda por verificar si ese pull desencadena el despliegue.
- Una copia de seguridad verificable del contenido servido, antes del merge.
- Si en `/dev.antoniozurano.com` permanecen archivos antiguos que el despliegue no retire.
- El procedimiento real de rollback en Plesk.
- La caché efectiva de Cloudflare tras una publicación.
- Qué URL auxiliares responden realmente después del despliegue.

Mientras el pull y el despliegue no estén comprobados, no asumir que un merge en `main` publica el sitio.

## Diferencia entre pull y despliegue

Actualizar la copia Git del servidor y publicar el sitio pueden ser pasos distintos.

- Pull o fetch: el servidor obtiene commits nuevos. En este procedimiento, después de un merge autorizado, ese paso es «Pull ahora» en Plesk.
- Despliegue: esos archivos quedan servidos en `/dev.antoniozurano.com` y visibles en https://dev.antoniozurano.com.

El modo Automático no sustituye el pull manual mientras GitHub no tenga un webhook. Después de «Pull ahora» hay que comprobar si Plesk despliega solo o si el sitio sigue sin cambiar.

## Integración continua y publicación

La integración continua de F08 solo comprueba calidad. El workflow `Validate static site` no publica archivos, no hace push a `main` y no llama al webhook de Plesk.

La publicación en producción depende de Plesk y de la rama `main`. Una validación correcta no despliega. Un despliegue no sustituye la revisión del contenido publicado.

## Procedimiento propuesto

Este procedimiento no se ha ejecutado en esta fase.

### Antes de publicar

1. Confirmar que el cambio entra por Pull Request hacia `main` y con autorización.
2. Revisar el diff y las validaciones de la fase.
3. Preparar una copia de seguridad verificable del contenido servido en `<BACKUP_PATH>`, fuera de este repositorio. Esa copia sigue pendiente.
4. Anotar el commit que está ahora en producción.
5. El propietario acepta que los archivos auxiliares sin secretos puedan servirse desde `/dev.antoniozurano.com` en v1.1.0. Después del despliegue se comprobará qué URL responden y si permanecen archivos antiguos.

### Publicación controlada

1. Fusionar en `main` solo con autorización.
2. Verificar en GitHub el SHA resultante de `main`.
3. El propietario pulsa «Pull ahora» en Plesk. Este entorno no pulsa ese botón.
4. Comprobar si ese pull desencadena el despliegue y qué commit queda publicado.
5. No usar desde este entorno el acceso al VPS ni a Plesk.

### Después de publicar

1. Comprobar https://dev.antoniozurano.com y las páginas modificadas.
2. Comprobar el CV, los estáticos principales, las URL auxiliares aceptadas y si permanecen archivos antiguos en la carpeta pública.
3. Si Cloudflare sirve una copia anterior, tener en cuenta la caché antes de dar la publicación por fallida o por correcta.
4. Registrar el resultado. No marcar el despliegue como verificado si solo se ha visto el merge en GitHub.

## Archivos publicables

Plesk despliega el repositorio en `/dev.antoniozurano.com`. El propietario acepta que, en v1.1.0, puedan quedar accesibles por URL archivos auxiliares sin secretos: `README.md`, la documentación Markdown, `package.json`, `package-lock.json`, `tests/`, el workflow y otros recursos que no forman parte del sitio. Los mockups de la primera versión ya no están en el repositorio. `node_modules`, los informes y los resultados generados no se versionan.

No se afirma que todas esas URL respondan ya. La comprobación corresponde a después del despliegue. Tampoco se ha comprobado todavía si la carpeta pública conserva archivos antiguos.

Esos archivos no pueden incluir secretos, credenciales ni URLs privadas de webhook. F09 no cambia la configuración de Plesk. Esta decisión documenta la configuración vista en las capturas actuales y no ejecuta el despliegue.

El dominio público es `dev.antoniozurano.com`.

## Recuperación propuesta

El rollback no está probado.

### Opción preferente

1. Revertir en Git el cambio publicado mediante `git revert`, sin reescribir el historial.
2. Publicar esa reversión por el mismo cauce autorizado hacia `main`.
3. Verificar el commit y el contenido servido.

### Alternativa

Restaurar la copia guardada en `<BACKUP_PATH>` sobre `/dev.antoniozurano.com`, por parte de quien administre el servidor. Esa copia todavía no está hecha.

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
