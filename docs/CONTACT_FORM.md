# Formulario de contacto propio

Este documento describe el diseño del formulario y sus límites. No contiene credenciales, usuarios SMTP ni rutas privadas reales.

## Tres estados

- **Implementado en rama:** el código vive en `feature/formulario-propio`. No está en `main`.
- **Probado en staging:** todavía no. Staging no está conectado a Git. No se ha enviado ningún correo real.
- **Publicado:** no. El propietario comprobó que Contacto publicado muestra el aviso temporal y el enlace `mailto:azurano@outlook.es`.

Un resultado correcto de CI no publica el sitio y no demuestra que el correo llegue.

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

## Estructura de despliegue

El endpoint es `contact/send.php`. Solo acepta POST. La dependencia es PHPMailer 7.5.3, fijada en Composer. `vendor/` se versiona para que un pull de Git deje el código ejecutable sin instalar dependencias en el servidor. El código está pensado para PHP 8.4.

La configuración SMTP no vive en el repositorio ni en la raíz servida. El endpoint solo la lee desde la ruta absoluta indicada por la variable de entorno `PORTFOLIO_CONTACT_CONFIG`. Esa ruta, y el directorio del límite de frecuencia, deben quedar fuera de la raíz del documento. Si el archivo está dentro de esa raíz, o si la raíz del documento no se puede resolver, el endpoint se niega a usarlo.

El archivo privado debe devolver un array PHP. Incluye el transporte, la cuenta remitente, los orígenes permitidos y, cuando el transporte sea SMTP, el servidor, el puerto, el cifrado, el usuario y la contraseña. Esos valores no se fijan en el repositorio. La cuenta SMTP de `antoniozurano.com` todavía no está configurada.

La variable de entorno se define en la configuración PHP del dominio, fuera de Git. Staging y producción no deben definir `PORTFOLIO_CONTACT_ALLOW_SIMULATED`. Sin esa variable, un archivo con transporte simulado se rechaza.

El propietario comprobó en Plesk que staging usa PHP 8.4.29 y que `open_basedir` figura como `none`. No hay que cambiar `open_basedir` ni mover la configuración privada a la raíz pública. `none` permite a PHP leer un archivo situado fuera del directorio servido. La lectura real de ese archivo privado todavía no se ha comprobado en staging.

## Dirección del visitante

Staging y producción pasan por Cloudflare. En Plesk, nginx suele hacer de proxy delante de Apache. En ese montaje, `REMOTE_ADDR` puede ser la IP local del proxy o una IP de Cloudflare, no la del visitante.

`CF-Connecting-IP` solo se acepta cuando la conexión inmediata procede de un proxy incluido en `trusted_proxies`, dentro de la configuración privada. Esa lista queda vacía mientras no se verifique el proxy autorizado y la autenticación del origen. Una IP de Cloudflare, por sí sola, no autoriza la cabecera. Una petición directa ignora `CF-Connecting-IP` y `X-Forwarded-For`.

Mientras esa verificación no exista, el límite no se presenta como individual por visitante y no usa la IP compartida del proxy. La protección vigente es:

- un máximo por correo validado, para que un mismo remitente no dispare envíos seguidos;
- un techo global del sitio, para acotar el abuso sin bloquear a visitantes distintos que llegan detrás de la misma IP del proxy.

Si más adelante se verifica el proxy y se rellena `trusted_proxies`, el límite por IP del visitante solo se aplica cuando esa IP queda verificada.

## Exposición HTTP

Plesk puede servir la raíz del repositorio con nginx delante de Apache. `.htaccess` lo aplica Apache. Si nginx sirve un archivo estático directamente, `.htaccess` no interviene. Por eso la denegación del repositorio no basta para dar por cerrado `vendor/`, `contact/lib/` o `tests/`.

Los scripts de `tests/` solo se ejecutan en CLI. Una petición web a esos scripts responde 403 y no activa el transporte simulado. Los archivos de `contact/lib/` responden 404 si se piden por HTTP.

Después de conectar staging, y antes de dar el formulario por usable, hay que pedir estas URL en staging y anotar el código:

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

El resultado aceptable es 403 o 404. Un 200, o un cuerpo con código fuente, significa que el archivo sigue expuesto.

Si alguna de esas URL queda accesible, la solución compatible con Plesk es añadir, en las directivas nginx adicionales del dominio de staging, reglas que denieguen esos directorios. No hay que desactivar `open_basedir` ni copiar secretos a la raíz servida:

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

Después de aplicarlas, hay que repetir las mismas comprobaciones por URL. Producción no se cambia en este paso.

## Medidas contra abuso

- Campo trampa. Si llega relleno, la respuesta parece un envío aceptado y no se envía correo.
- Límite de tamaño del cuerpo y de cada campo.
- Límite por correo validado y techo global del sitio. El límite por IP del visitante solo entra si esa IP queda verificada.
- La petición debe traer un origen permitido.
- El destinatario principal es fijo. Un campo extra no puede cambiarlo.
- El acuse solo se envía a la dirección validada del visitante.

## Límites

- Las pruebas usan un transporte simulado. No hay credenciales reales ni envíos a terceros.
- El transporte simulado no debe estar disponible en staging ni en producción.
- La IP del visitante no está verificada en el montaje actual de Cloudflare y Plesk.
- No se ha comprobado la entrega real de los dos correos.
- Staging sigue sin Git. Faltan la configuración privada, la cuenta SMTP y las comprobaciones por URL.

## Conectar staging a Git, cuando se autorice

Esto no se ha hecho. Producción y su rama no se cambian en este paso.

1. Dejar la configuración privada y el directorio del límite de frecuencia fuera de la raíz de staging, y fuera del repositorio.
2. No cambiar `open_basedir`, que en staging figura como `none`.
3. Comprobar, con un archivo temporal sin secretos, que PHP puede leer un archivo de ese directorio privado. Borrar después el archivo temporal.
4. Comprobar que esa ruta privada no responde por URL.
5. Definir `PORTFOLIO_CONTACT_CONFIG` en la configuración PHP de staging, sin escribir la ruta ni la contraseña en Git. No definir `PORTFOLIO_CONTACT_ALLOW_SIMULATED`.
6. Solo entonces conectar el Git de staging a este repositorio, con la rama `feature/formulario-propio` y con la raíz propia de staging, separada de la raíz de producción.
7. Ejecutar las comprobaciones por URL de `vendor/`, `contact/lib/` y `tests/`. Si alguna responde 200, aplicar las directivas nginx y repetirlas.
8. No activar el envío real hasta autorizar una prueba en staging.

## Comprobaciones de la configuración privada

- El archivo no está en el repositorio.
- El archivo no está dentro de la raíz servida.
- La URL pública o de staging no devuelve ese archivo.
- `open_basedir` de staging es `none`, así que no impide leer un directorio privado fuera de la raíz servida.
- PHP puede leer el archivo y no puede servirlo como página.
- El directorio del límite de frecuencia está fuera de la raíz servida y solo lo escribe PHP.
- Los permisos no dejan el archivo escribible por todo el mundo.
- Staging no tiene activado el transporte simulado.
- Las URL de `vendor/`, `contact/lib/` y `tests/` responden 403 o 404.
- Las respuestas de error no muestran servidor, usuario ni contraseña.
