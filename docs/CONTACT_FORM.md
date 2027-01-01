# Formulario de contacto propio

Este documento describe el diseño del formulario y sus límites. No contiene credenciales, usuarios SMTP, contenido del archivo privado ni rutas privadas reales.

## Tres estados

- **Implementado en rama:** el código vive en `feature/formulario-propio`. La Pull Request #5 sigue en borrador y no está fusionada en `main`.
- **Probado en staging:** sí, según la comprobación del propietario. `staging.antoniozurano.com` está conectado a Git, despliega manualmente esta rama, usa PHP 8.4.29 y está protegido con contraseña. Este entorno no ha abierto staging.
- **Publicado:** no. Producción conserva el aviso temporal y el enlace `mailto:azurano@outlook.es`.

Un resultado correcto de CI no publica el sitio. La prueba de staging no equivale a una publicación en producción.

## Comportamiento

El formulario pide Nombre, Correo electrónico, Asunto y Mensaje. Los cuatro son obligatorios. El servidor valida tipo, longitud y contenido.

Si el servidor de correo acepta el mensaje principal, la respuesta es una redirección 303 a `gracias.html`. El destinatario principal es fijo: `azurano@outlook.es`. El correo del visitante se usa como Reply-To, no como From.

Si el mensaje principal falla, la respuesta muestra un error claro y el formulario se puede reenviar. Esa respuesta no declara el envío correcto y no incluye detalles SMTP.

Si el mensaje principal se acepta y falla el acuse al visitante, la respuesta sigue siendo la redirección a `gracias.html`. No se pide reenviar el mensaje principal.

El acuse es un correo aparte, solo a la dirección validada del visitante, con asunto «Ya he recibido tu mensaje» y este texto:

```text
Gracias por contactar conmigo. He recibido tu mensaje y te responderé en cuanto pueda.
Antonio Zurano Blázquez
```

El enlace `mailto:azurano@outlook.es` permanece visible. No se usan Gmail, FormSubmit, adjuntos, base de datos ni panel de administración.

## Prueba real en staging

El propietario realizó un envío real en staging y comunicó este resultado:

- Llegó el mensaje principal a `azurano@outlook.es`.
- Llegó al remitente el acuse con asunto «Ya he recibido tu mensaje».
- «Responder» apuntaba a la dirección introducida en el formulario.

Esa prueba corresponde a staging. No demuestra que el formulario esté publicado en producción.

## Estructura de despliegue

El endpoint es `contact/send.php`. Solo acepta POST. La dependencia es PHPMailer 7.5.3, fijada en Composer. `vendor/` se versiona para que un pull de Git deje el código ejecutable sin instalar dependencias en el servidor. Staging usa PHP 8.4.29.

La configuración SMTP no vive en el repositorio ni en la raíz servida. El endpoint solo la lee desde la ruta absoluta indicada por la variable de entorno `PORTFOLIO_CONTACT_CONFIG`. Esa ruta, y el directorio del límite de frecuencia, están fuera de la raíz pública de staging. El propietario comprobó que PHP-FPM puede leer la configuración privada. Si el archivo estuviera dentro de la raíz del documento, o si esa raíz no se pudiera resolver, el endpoint se negaría a usarlo.

El archivo privado devuelve un array PHP. Incluye el transporte, la cuenta remitente, los orígenes permitidos y, cuando el transporte es SMTP, el servidor, el puerto, el cifrado, el usuario y la contraseña. Esos valores no se fijan en el repositorio. La cuenta SMTP de staging ya está configurada fuera de Git. Este documento no reproduce su contenido.

La variable de entorno se define en la configuración PHP del dominio, fuera de Git. Staging y producción no deben definir `PORTFOLIO_CONTACT_ALLOW_SIMULATED`. Sin esa variable, un archivo con transporte simulado se rechaza.

El propietario comprobó en Plesk que staging usa PHP 8.4.29 y que `open_basedir` figura como `none`. No hay que cambiar `open_basedir` ni mover la configuración privada a la raíz pública.

## Dirección del visitante

Staging y producción pasan por Cloudflare. En Plesk, nginx suele hacer de proxy delante de Apache. En ese montaje, `REMOTE_ADDR` puede ser la IP local del proxy o una IP de Cloudflare, no la del visitante.

`CF-Connecting-IP` solo se acepta cuando la conexión inmediata procede de un proxy incluido en `trusted_proxies`, dentro de la configuración privada. Esa lista queda vacía mientras no se verifique el proxy autorizado y la autenticación del origen. Una IP de Cloudflare, por sí sola, no autoriza la cabecera. Una petición directa ignora `CF-Connecting-IP` y `X-Forwarded-For`.

Mientras esa verificación no exista, el límite no se presenta como individual por visitante y no usa la IP compartida del proxy. La protección vigente es:

- un máximo por correo validado, para que un mismo remitente no dispare envíos seguidos;
- un techo global del sitio, para acotar el abuso sin bloquear a visitantes distintos que llegan detrás de la misma IP del proxy.

Si más adelante se verifica el proxy y se rellena `trusted_proxies`, el límite por IP del visitante solo se aplica cuando esa IP queda verificada.

## Exposición HTTP

Plesk puede servir la raíz del repositorio con nginx delante de Apache. `.htaccess` lo aplica Apache. Si nginx sirve un archivo estático directamente, `.htaccess` no interviene.

Los scripts de `tests/` solo se ejecutan en CLI. Una petición web a esos scripts responde 403 y no activa el transporte simulado. Los archivos de `contact/lib/` responden 404 si se piden por HTTP.

El propietario pidió en staging, con el acceso iniciado, estas doce rutas:

- `/vendor/composer/installed.json`
- `/vendor/phpmailer/phpmailer/README.md`
- `/vendor/phpmailer/phpmailer/src/PHPMailer.php`
- `/vendor/autoload.php`
- `/contact/lib/config.php`
- `/contact/lib/bootstrap.php`
- `/contact/lib/rate_limit.php`
- `/tests/contact/write-config.php`
- `/tests/contact/run.php`
- `/tests/contact/serve.sh`
- `/tests/static/check-site.mjs`
- `/tests/e2e/contact.spec.js`

Las doce respondieron 403. Este entorno no ha repetido esas peticiones.

Si un despliegue posterior deja alguna accesible, la solución compatible con Plesk es añadir, en las directivas nginx adicionales del dominio, reglas que denieguen esos directorios. No hay que desactivar `open_basedir` ni copiar secretos a la raíz servida:

```nginx
location ^~ /vendor/ {
    deny all;
}

location ^~ /tests/ {
    deny all;
}

location ^~ /contact/lib/ {
    deny all;
}
```

## Medidas contra abuso

- Campo trampa. Si llega relleno, la respuesta parece un envío aceptado y no se envía correo.
- Límite de tamaño del cuerpo y de cada campo.
- Límite por correo validado y techo global del sitio. El límite por IP del visitante solo entra si esa IP queda verificada.
- La petición debe traer un origen permitido.
- El destinatario principal es fijo. Un campo extra no puede cambiarlo.
- El acuse solo se envía a la dirección validada del visitante.

## Límites

- Las pruebas automatizadas usan un transporte simulado. El envío real comprobado es el de staging, comunicado por el propietario.
- El transporte simulado no debe estar disponible en staging ni en producción.
- La IP del visitante no está verificada en el montaje actual de Cloudflare y Plesk.
- La Pull Request #5 sigue en borrador. Producción no sirve este formulario.
- El certificado de `antoniozurano.com` y de `mail.antoniozurano.com` vence el 1 de abril de 2027. La renovación automática no está verificada.

## Estado de staging

Staging ya está conectado a Git y despliega manualmente `feature/formulario-propio`, con una raíz propia y separada de producción. La configuración privada y el directorio del límite de frecuencia están fuera de esa raíz. Producción y su rama no forman parte de esa prueba.

Si más adelante hay que repetir la configuración, sin escribir rutas ni secretos en Git:

1. Mantener la configuración privada y el directorio del límite de frecuencia fuera de la raíz servida.
2. No cambiar `open_basedir`, que en staging figura como `none`.
3. Comprobar que PHP-FPM puede leer la configuración privada y que esa ruta no responde por URL.
4. Definir `PORTFOLIO_CONTACT_CONFIG` en la configuración PHP, sin escribir la ruta ni la contraseña en Git. No definir `PORTFOLIO_CONTACT_ALLOW_SIMULATED`.
5. Repetir las doce comprobaciones por URL. El resultado aceptable es 403 o 404.

## Comprobaciones de la configuración privada

- El archivo no está en el repositorio.
- El archivo no está dentro de la raíz servida.
- La URL de staging no devuelve ese archivo.
- `open_basedir` de staging es `none`.
- PHP-FPM puede leer el archivo privado.
- El directorio del límite de frecuencia está fuera de la raíz servida.
- Staging no tiene activado el transporte simulado para el envío real comprobado.
- Las doce rutas sensibles respondieron 403 en staging.
- Las respuestas de error no muestran servidor, usuario ni contraseña.
