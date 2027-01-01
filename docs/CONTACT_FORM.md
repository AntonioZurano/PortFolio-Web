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

La variable de entorno se define en la configuración PHP del dominio, fuera de Git. En staging no debe activarse el transporte simulado.

El valor por defecto documentado por Plesk para `open_basedir` es `{WEBSPACEROOT}{/}{:}{TMP}{/}`. Eso suele permitir leer un directorio de la suscripción situado fuera de la raíz del documento. Este entorno no ha leído el `open_basedir` real de staging ni de producción. Hasta que esa comprobación se haga en el panel, el despliegue de staging queda bloqueado.

Si `open_basedir` solo permite la raíz del documento, no hay que mover la configuración privada dentro de esa raíz para sortear el límite. El formulario no debe ponerse en servicio hasta que PHP pueda leer un archivo situado fuera del directorio servido.

## Medidas contra abuso

- Campo trampa. Si llega relleno, la respuesta parece un envío aceptado y no se envía correo.
- Límite de tamaño del cuerpo y de cada campo.
- Límite de frecuencia en el servidor, asociado a la dirección de conexión.
- La petición debe traer un origen permitido.
- El destinatario principal es fijo. Un campo extra no puede cambiarlo.
- El acuse solo se envía a la dirección validada del visitante.

## Límites

- Las pruebas usan un transporte simulado. No hay credenciales reales ni envíos a terceros.
- El límite de frecuencia usa la dirección de conexión. Detrás de un proxy, esa dirección puede no identificar a cada visitante.
- No se ha comprobado la entrega real de los dos correos.
- El despliegue de staging sigue bloqueado mientras no se verifiquen `open_basedir`, la configuración privada y la cuenta SMTP.

## Conectar staging a Git, cuando se autorice

Esto no se ha hecho. Producción y su rama no se cambian en este paso.

1. Dejar la configuración privada y el directorio del límite de frecuencia fuera de la raíz de staging, y fuera del repositorio.
2. Leer en Plesk el `open_basedir` de PHP del dominio de staging.
3. Comprobar, con un archivo temporal sin secretos, que PHP puede leer un archivo de ese directorio privado. Borrar después el archivo temporal.
4. Comprobar que esa ruta privada no responde por URL.
5. Definir `PORTFOLIO_CONTACT_CONFIG` en la configuración PHP de staging, sin escribir la ruta ni la contraseña en Git.
6. Solo entonces conectar el Git de staging a este repositorio, con la rama `feature/formulario-propio` y con la raíz propia de staging, separada de la raíz de producción.
7. No activar el envío real hasta autorizar una prueba en staging.

## Comprobaciones de la configuración privada

- El archivo no está en el repositorio.
- El archivo no está dentro de la raíz servida.
- La URL pública o de staging no devuelve ese archivo.
- `open_basedir` incluye el directorio privado.
- PHP puede leer el archivo y no puede servirlo como página.
- El directorio del límite de frecuencia está fuera de la raíz servida y solo lo escribe PHP.
- Los permisos no dejan el archivo escribible por todo el mundo.
- Staging no tiene activado el transporte simulado.
- Las respuestas de error no muestran servidor, usuario ni contraseña.
