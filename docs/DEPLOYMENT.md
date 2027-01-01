# Despliegue

Este documento separa lo confirmado, lo pendiente, el procedimiento y lo realmente probado. No configura Plesk, Cloudflare ni GitHub.

## Estado actual confirmado

- Dominio público: https://dev.antoniozurano.com
- Repositorio: https://github.com/AntonioZurano/PortFolio-Web
- El repositorio es público.
- Rama de producción: `main`.
- El commit publicado de v1.1.0 es `32c9869317757d89e9b4bb2b65dbd39fa1061981`, resultado del merge del Pull Request #3 en `main` el 1 de enero de 2027.
- Después de v1.1.0, `main` recibió el merge `ee66c9dae1c975a9a6bb0827b43411967a33cd8a` de la corrección temporal de Contacto. El propietario hizo pull en Plesk y comprobó entonces el aviso temporal y el enlace `mailto:azurano@outlook.es`. Ese estado es histórico.
- `main` contiene ahora el merge normal `25202f073ada1771c08c54708976480c9dd65b33` de la Pull Request #5, procedente de `feature/formulario-propio`. Esa rama permanece y ya no es la ubicación exclusiva del formulario.
- El propietario hizo pull en Plesk y comprobó que https://dev.antoniozurano.com muestra el formulario. El enlace `mailto:azurano@outlook.es` permanece visible. Este entorno no ha abierto producción ni el panel de Plesk. Esa observación y la prueba real no verifican el SHA exacto desplegado en Plesk.
- El propietario confirma que `staging.antoniozurano.com` está conectado a Git, despliega manualmente `feature/formulario-propio`, usa PHP 8.4.29 y está protegido con contraseña. Este entorno no ha abierto staging.
- Este entorno no tiene acceso al panel de Plesk. La coincidencia del SHA de Plesk con v1.1.0 `32c9869317757d89e9b4bb2b65dbd39fa1061981` queda como confirmación del propietario para esa publicación. No se extiende al formulario.
- El workflow validó la cabeza de la Pull Request #5. El push del merge a `main` no disparó CI. No hay tag ni GitHub Release.
- Las capturas anteriores de Plesk mostraban la rama `main` seleccionada y el modo Automático.
- El directorio de despliegue y la raíz del documento coinciden en `/dev.antoniozurano.com`, según esas capturas.
- No hay webhooks configurados en GitHub.
- El origen responde como Plesk. Cloudflare está delante del dominio público.
- F08 añade un workflow de GitHub Actions solo para validar. F09 actualiza sus acciones a `actions/checkout@v7`, `actions/setup-node@v7` y `actions/upload-artifact@v6`. Las pruebas del formulario usan Node 22 y PHP 8.4. Ese workflow no despliega. El push del merge a `main` no lo disparó.
- No hay GitHub Pages.
- La publicación de v1.1.0 se observó el 1 de enero de 2027.
- El propietario hizo y descargó una copia completa de Plesk ese día a las 01:45, de 357 MB. La restauración de esa copia no se ha probado.
- El propietario acepta que, en v1.1.0, archivos auxiliares sin secretos puedan quedar accesibles por URL.

## Comprobado en la web publicada de v1.1.0

La revisión del 1 de enero de 2027 comprobó https://dev.antoniozurano.com después de la publicación de v1.1.0. Esa revisión no describe el formulario propio, que se comprobó después:

- Las siete páginas HTML responden y corresponden al contenido del commit publicado `32c9869317757d89e9b4bb2b65dbd39fa1061981`, una vez descontada la reescritura que Cloudflare añade al HTML.
- El CV público `CV/CV_Antonio_Zurano.pdf` tiene SHA-256 `8d263637350524d04e258e131bc9d4adf1e60cd0e44b926a7767ffaaa071dcad`.
- Los recursos examinados coinciden con ese commit.
- La navegación, los temas claro y oscuro, y el diseño responsive se recorrieron en el sitio publicado.
- `robots.txt` y `sitemap.xml` respondían y coincidían con el `main` de esa publicación.
- Las URL retiradas de `map.js`, los mockups, `fondo.png` y los PDF históricos responden 404.
- Los archivos auxiliares revisados respondían 200 y coincidían con el `main` de esa publicación. La muestra no mostró secretos, credenciales ni URL privadas de webhook. Esa muestra no es una garantía absoluta sobre todos los archivos que el dominio pueda servir.
- Permanecen JPEG antiguos que siguen en el repositorio. No forman parte de la limpieza de esta corrección.

## Formulario publicado

La revisión automatizada del sitio publicado no envió el formulario.

Después, el propietario intentó enviar el formulario publicado. El navegador abrió `https://formsubmit.co/azubla75@gmail.com` y mostró `ERR_NAME_NOT_RESOLVED`. No apareció la página de agradecimiento y no se recibió el mensaje.

Ese fallo corresponde al formulario que entonces estaba en producción.

En la revisión anterior del 1 de enero de 2027, Contacto publicado todavía mostraba ese formulario. Después, la corrección temporal quedó en `main` y el propietario comprobó entonces el aviso y `mailto:azurano@outlook.es`. Esos hechos son históricos. El formulario propio se desarrolló en `feature/formulario-propio` y se probó en staging. Luego la Pull Request #5 se fusionó y el propietario comprobó el formulario en producción. El diseño, la prueba de staging y la prueba de producción están en `docs/CONTACT_FORM.md`.

## Publicación del formulario propio

El propietario hizo pull en Plesk y comprobó que https://dev.antoniozurano.com muestra el formulario. El enlace `mailto:azurano@outlook.es` permanece visible.

En el envío real de producción apareció «Mensaje enviado», llegó el acuse al visitante y el mensaje principal llegó a `azurano@outlook.es`. Outlook lo clasificó inicialmente como spam y el propietario lo encontró allí. La prueba funcional queda verificada. No se promete que los mensajes futuros entren en la bandeja de entrada.

Log Browser de Plesk se instaló para investigar ese envío. El registro del 1 de enero de 2027 a las 15:50 muestra que el relay de Profesional Hosting aceptó el mensaje principal con «250 OK». Eso demuestra la aceptación por el relay. La llegada final quedó confirmada después, al encontrarlo en el spam de Outlook. Esta nota no incluye IP, hosts internos ni el contenido del mensaje.

El primer aspecto incorrecto de los campos se resolvió purgando en Cloudflare la URL de `assets/css/contact.css` y recargando la página. Ese incidente no se atribuye a un cambio de código.

Según las comprobaciones comunicadas por el propietario, las rutas sensibles probadas en producción devolvieron 403. Las doce rutas de staging se registran aparte, en `docs/CONTACT_FORM.md`.

La configuración SMTP y el directorio del límite de frecuencia siguen fuera del repositorio y de la raíz pública. Este documento no copia rutas privadas, usuarios SMTP, contraseñas ni el contenido de la configuración.

Este entorno no ha verificado en Plesk el SHA exacto desplegado. Solo consta la observación del formulario y la prueba real.

## Pendiente de verificación

- El procedimiento real de rollback en Plesk. No se ha ensayado.
- La restauración de la copia descargada. No se ha probado.
- La renovación automática del certificado de `antoniozurano.com` y `mail.antoniozurano.com`. El certificado actual vence el 1 de abril de 2027.
- El SHA exacto desplegado en Plesk para el formulario propio. Solo consta la observación del formulario y la prueba real.

La confirmación del SHA desplegado en Plesk para v1.1.0 ya no está pendiente: el propietario la proporcionó para `32c9869317757d89e9b4bb2b65dbd39fa1061981`. Esa confirmación no se aplica al formulario.

La caché de Cloudflare sí se observó al publicar el formulario: el primer aspecto incorrecto de los campos se resolvió purgando la URL de `assets/css/contact.css` y recargando. Esa observación corresponde a este cambio.

## Diferencia entre pull y despliegue

Actualizar la copia Git del servidor y publicar el sitio pueden ser pasos distintos.

- Pull o fetch: el servidor obtiene commits nuevos.
- Despliegue: esos archivos quedan servidos en `/dev.antoniozurano.com` y visibles en https://dev.antoniozurano.com.

Para v1.1.0, el propietario confirma que el SHA desplegado coincide con el commit `32c9869317757d89e9b4bb2b65dbd39fa1061981`. Este documento no afirma qué botón de Plesk se pulsó, porque este entorno no observó el panel.

## Integración continua y publicación

La integración continua de F08 solo comprueba calidad. El workflow `Validate static site` no publica archivos, no hace push a `main` y no llama a Plesk.

La publicación en producción depende de Plesk y de la rama `main`. Una validación correcta no despliega. Un despliegue no sustituye la revisión del contenido publicado.

El propietario comprobó después la corrección temporal en el sitio publicado. Más tarde comprobó el formulario propio y un envío real en producción. Un resultado correcto de CI no despliega. El workflow validó la cabeza de la Pull Request #5. El push del merge a `main` no disparó CI.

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

Plesk despliega el repositorio en la raíz servida de producción. En v1.1.0 pueden quedar accesibles por URL archivos auxiliares sin secretos: `README.md`, la documentación Markdown, `package.json`, `package-lock.json`, `composer.json`, `composer.lock`, `vendor/`, `tests/`, el workflow y otros recursos que no forman parte del sitio. Los mockups de la primera versión ya no están en el repositorio. `node_modules`, los informes y los resultados generados no se versionan.

La configuración SMTP, la contraseña y el directorio del límite de frecuencia no pueden entrar en el repositorio ni en esa raíz servida. El detalle está en `docs/CONTACT_FORM.md`.

En la revisión de v1.1.0 del 1 de enero de 2027, los archivos auxiliares examinados respondieron 200 y coincidieron con el `main` de entonces. Esa comprobación es una muestra. No se ha repetido desde este entorno tras la publicación del formulario.

Esos archivos no pueden incluir secretos, credenciales ni URLs privadas de webhook.

El dominio público es `dev.antoniozurano.com`.

## Staging

El propietario confirma que `staging.antoniozurano.com` está conectado a Git y despliega manualmente `feature/formulario-propio`. Usa PHP 8.4.29, `open_basedir` `none` y protección con contraseña. La configuración SMTP y el directorio del límite de frecuencia están fuera de la raíz pública. PHP-FPM puede leer la configuración privada.

En la prueba real de staging comunicada por el propietario llegaron el mensaje principal y el acuse, y Responder apuntaba a la dirección introducida. Las doce rutas sensibles enumeradas en `docs/CONTACT_FORM.md` respondieron 403 con el acceso a staging iniciado. Este entorno no ha repetido esas comprobaciones.

Staging no es producción. Un despliegue manual de la rama en staging no publica el formulario. La publicación posterior en https://dev.antoniozurano.com se registra en el apartado del formulario propio. Las rutas sensibles probadas en producción, con 403 según el propietario, no se confunden con las doce de staging.

## Certificado

El propietario renovó el certificado de `antoniozurano.com` y del correo `mail.antoniozurano.com`. Vence el 1 de abril de 2027. La validación fue DNS-01, con dos TXT añadidos manualmente en Cloudflare. Este documento no reproduce esos registros.

La renovación automática no está verificada. Habrá que revisarla con antelación al vencimiento.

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
