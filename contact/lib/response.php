<?php

declare(strict_types=1);

if (!defined('CONTACT_ENTRY')) {
    http_response_code(404);
    exit;
}

function contact_render_error(int $status, string $message, array $values, array $errors = []): void
{
    http_response_code($status);
    header('Content-Type: text/html; charset=UTF-8');
    header('X-Content-Type-Options: nosniff');
    $items = $errors !== [] ? $errors : [$message];
    echo '<!DOCTYPE html><html lang="es"><head><meta charset="UTF-8">';
    echo '<meta name="viewport" content="width=device-width, initial-scale=1">';
    echo '<meta name="robots" content="noindex, follow">';
    echo '<title>No se ha enviado el mensaje | Antonio Zurano Blázquez</title>';
    echo '<link rel="stylesheet" href="../assets/css/reset.css">';
    echo '<link rel="stylesheet" href="../assets/css/tokens.css">';
    echo '<link rel="stylesheet" href="../assets/css/base.css">';
    echo '<link rel="stylesheet" href="../assets/css/layout.css">';
    echo '<link rel="stylesheet" href="../assets/css/contact.css">';
    echo '</head><body><main class="site-main"><div class="page-panel"><section class="content__page content__contact">';
    echo '<h1 class="contact__title">No se ha enviado el mensaje</h1>';
    echo '<div class="contact__error" role="alert"><ul>';
    foreach ($items as $item) {
        echo '<li>' . contact_h($item) . '</li>';
    }
    echo '</ul></div>';
    echo '<p class="contact__lead">Puedes corregir los datos y volver a enviarlos. También puedes escribir a <a href="mailto:azurano@outlook.es">azurano@outlook.es</a>.</p>';
    echo '<form class="contact__form" method="post" action="send.php">';
    echo '<div class="contact__field"><label for="name">Nombre</label><input id="name" name="name" type="text" maxlength="100" required value="' . contact_h($values['name']) . '"></div>';
    echo '<div class="contact__field"><label for="email">Correo electrónico</label><input id="email" name="email" type="email" maxlength="254" required value="' . contact_h($values['email']) . '"></div>';
    echo '<div class="contact__field"><label for="subject">Asunto</label><input id="subject" name="subject" type="text" maxlength="150" required value="' . contact_h($values['subject']) . '"></div>';
    echo '<div class="contact__field"><label for="message">Mensaje</label><textarea id="message" name="message" maxlength="5000" required>' . contact_h($values['message']) . '</textarea></div>';
    echo '<div class="contact__hp" aria-hidden="true"><label for="website">No rellenar</label><input id="website" name="website" type="text" tabindex="-1" autocomplete="off"></div>';
    echo '<button class="contact__submit" type="submit">Enviar mensaje</button>';
    echo '</form>';
    echo '<p class="contact__alt"><a href="../contacto.html">Volver a Contacto</a></p>';
    echo '</section></div></main></body></html>';
    exit;
}

function contact_redirect_thanks(): void
{
    header('Location: ../gracias.html', true, 303);
    exit;
}
