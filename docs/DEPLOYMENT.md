# Despliegue

Este documento separa lo confirmado, lo pendiente, el procedimiento y lo realmente probado. No configura Plesk, Cloudflare ni GitHub.

## Estado actual confirmado

- Dominio público: https://dev.antoniozurano.com
- Repositorio: https://github.com/AntonioZurano/PortFolio-Web
- El repositorio es público.
- Rama de producción: `main`.
- El commit publicado de v1.1.0 es `32c9869317757d89e9b4bb2b65dbd39fa1061981`, resultado del merge del Pull Request #3 en `main` el 1 de enero de 2027. Un commit posterior en `main` no cambia esa identificación de lo ya publicado.
- El propietario confirma que la web publicada corresponde a ese commit y que el SHA desplegado en Plesk coincide con él.
- Este entorno no tiene acceso al panel de Plesk. La coincidencia del SHA de Plesk queda como confirmación del propietario, no como una comprobación directa de este agente.
- Las capturas anteriores de Plesk mostraban la rama `main` seleccionada y el modo Automático.
- El directorio de despliegue y la raíz del documento coinciden en `/dev.antoniozurano.com`, según esas capturas.
- No hay webhooks configurados en GitHub.
- El origen responde como Plesk. Cloudflare está delante del dominio público.
- F08 añade un workflow de GitHub Actions solo para validar. F09 actualiza sus acciones a `actions/checkout@v7`, `actions/setup-node@v7` y `actions/upload-artifact@v6`. Las pruebas siguen en Node 22. Ese workflow no despliega.
- No hay GitHub Pages.
- La publicación de v1.1.0 se observó el 1 de enero de 2027.
- El propietario hizo y descargó una copia completa de Plesk ese día a las 01:45, de 357 MB. La restauración de esa copia no se ha probado.
- El propietario acepta que, en v1.1.0, archivos auxiliares sin secretos puedan quedar accesibles por URL.

## Comprobado en la web publicada

La revisión del 1 de enero de 2027 comprobó https://dev.antoniozurano.com después de la publicación:

- Las siete páginas HTML responden y corresponden al contenido del commit publicado `32c9869317757d89e9b4bb2b65dbd39fa1061981`, una vez descontada la reescritura que Cloudflare añade al HTML.
- El CV público `CV/CV_Antonio_Zurano.pdf` tiene SHA-256 `8d263637350524d04e258e131bc9d4adf1e60cd0e44b926a7767ffaaa071dcad`.
- Los recursos examinados coinciden con ese commit.
- La navegación, los temas claro y oscuro, y el diseño responsive se recorrieron en el sitio publicado.
- `robots.txt` y `sitemap.xml` responden y coinciden con `main`.
- Las URL retiradas de `map.js`, los mockups, `fondo.png` y los PDF históricos responden 404.
- Los archivos auxiliares revisados responden 200 y coinciden con `main`. La muestra no mostró secretos, credenciales ni URL privadas de webhook. Esa muestra no es una garantía absoluta sobre todos los archivos que el dominio pueda servir.
- Permanecen JPEG antiguos que siguen en el repositorio. No forman parte de la limpieza de esta corrección.

## Formulario publicado

La revisión automatizada del sitio publicado no envió el formulario.

Después, el propietario intentó enviar el formulario publicado. El navegador abrió `https://formsubmit.co/azubla75@gmail.com` y mostró `ERR_NAME_NOT_RESOLVED`. No apareció la página de agradecimiento y no se recibió el mensaje.

La entrega de mensajes no está verificada.

En la revisión del 1 de enero de 2027, Contacto publicado seguía mostrando ese formulario. Una corrección temporal propone sustituirlo por un aviso visible y la acción `mailto:azurano@outlook.es`. Esa corrección no se da por publicada hasta observarla en https://dev.antoniozurano.com. El formulario propio alojado en el VPS se planificará e implementará más adelante, en otra rama. Esta corrección no lo implementa.

## Pendiente de verificación

- El procedimiento real de rollback en Plesk. No se ha ensayado.
- La restauración de la copia descargada. No se ha probado.
- La caché efectiva de Cloudflare tras un cambio de contenido posterior a esta publicación.
- La observación, en https://dev.antoniozurano.com, de si la corrección temporal de Contacto ha quedado publicada.
- El formulario propio en el VPS, todavía sin implementar.

La confirmación del SHA desplegado en Plesk ya no está pendiente: el propietario la ha proporcionado.

## Diferencia entre pull y despliegue

Actualizar la copia Git del servidor y publicar el sitio pueden ser pasos distintos.

- Pull o fetch: el servidor obtiene commits nuevos.
- Despliegue: esos archivos quedan servidos en `/dev.antoniozurano.com` y visibles en https://dev.antoniozurano.com.

Para v1.1.0, el propietario confirma que el SHA desplegado coincide con el commit `32c9869317757d89e9b4bb2b65dbd39fa1061981`. Este documento no afirma qué botón de Plesk se pulsó, porque este entorno no observó el panel.

## Integración continua y publicación

La integración continua de F08 solo comprueba calidad. El workflow `Validate static site` no publica archivos, no hace push a `main` y no llama a Plesk.

La publicación en producción depende de Plesk y de la rama `main`. Una validación correcta no despliega. Un despliegue no sustituye la revisión del contenido publicado.

La publicación de la corrección temporal de Contacto queda pendiente de observar en el sitio. Un merge en `main` o un resultado correcto de CI no bastan para darla por desplegada.

## Procedimiento para un cambio posterior

Este procedimiento describe cómo publicar un cambio. No sustituye la observación del sitio después de publicarlo.

### Antes de publicar

1. Confirmar que el cambio entra por Pull Request hacia `main` y con autorización.
2. Revisar el diff y las validaciones de la fase.
3. Conservar una copia de seguridad verificable del contenido servido, fuera de este repositorio. La copia del 1 de enero de 2027 está descargada; su restauración no está probada.
4. Anotar el commit que está ahora en producción.

### Publicación controlada

1. Fusionar en `main` solo con autorización.
2. Verificar en GitHub el SHA resultante de `main`.
3. El propietario realiza en Plesk la acción de publicación que corresponda. Este entorno no pulsa esos botones.
4. Comprobar qué commit queda publicado y si el contenido servido corresponde a ese commit.
5. No usar desde este entorno el acceso al VPS ni a Plesk.

### Después de publicar

1. Comprobar https://dev.antoniozurano.com y las páginas modificadas.
2. Comprobar el CV, los estáticos principales y las URL auxiliares aceptadas.
3. Si Cloudflare sirve una copia anterior, tener en cuenta la caché antes de dar la publicación por fallida o por correcta.
4. Registrar el resultado. No marcar el despliegue como verificado si solo se ha visto el merge en GitHub.

## Archivos publicables

Plesk despliega el repositorio en `/dev.antoniozurano.com`. En v1.1.0 pueden quedar accesibles por URL archivos auxiliares sin secretos: `README.md`, la documentación Markdown, `package.json`, `package-lock.json`, `tests/`, el workflow y otros recursos que no forman parte del sitio. Los mockups de la primera versión ya no están en el repositorio. `node_modules`, los informes y los resultados generados no se versionan.

En la revisión del 1 de enero de 2027, los archivos auxiliares examinados respondieron 200 y coincidieron con `main`. Esa comprobación es una muestra.

Esos archivos no pueden incluir secretos, credenciales ni URLs privadas de webhook.

El dominio público es `dev.antoniozurano.com`.

## Recuperación propuesta

El rollback no está probado.

### Opción preferente

1. Revertir en Git el cambio publicado mediante `git revert`, sin reescribir el historial.
2. Publicar esa reversión por el mismo cauce autorizado hacia `main`.
3. Verificar el commit y el contenido servido.

### Alternativa

Restaurar la copia guardada sobre `/dev.antoniozurano.com`, por parte de quien administre el servidor. El propietario descargó una copia completa de Plesk el 1 de enero de 2027 a las 01:45, de 357 MB. Esa restauración no se ha ensayado.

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
