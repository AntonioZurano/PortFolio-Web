<?php

declare(strict_types=1);

if (!defined('CONTACT_ENTRY')) {
    http_response_code(404);
    exit;
}

use PHPMailer\PHPMailer\PHPMailer;

function contact_ack_body(): string
{
    return "Gracias por contactar conmigo. He recibido tu mensaje y te responderé en cuanto pueda.\nAntonio Zurano Blázquez";
}

function contact_primary_body(array $values): string
{
    return "Nombre: {$values['name']}\n"
        . "Correo: {$values['email']}\n"
        . "Asunto: {$values['subject']}\n\n"
        . $values['message'];
}

function contact_store_simulated(array $config, array $message): void
{
    $path = $config['mailbox_dir'] . DIRECTORY_SEPARATOR . bin2hex(random_bytes(8)) . '.json';
    $encoded = json_encode($message, JSON_UNESCAPED_UNICODE);
    if ($encoded === false || file_put_contents($path, $encoded, LOCK_EX) === false) {
        throw new RuntimeException('simulated_write_failed');
    }
}

function contact_send_smtp(array $config, array $message): void
{
    $mail = new PHPMailer(true);
    $mail->CharSet = 'UTF-8';
    $mail->isSMTP();
    $mail->isHTML(false);
    $mail->SMTPDebug = 0;
    $mail->Timeout = 20;
    $mail->Host = (string) $config['smtp_host'];
    $mail->Port = (int) $config['smtp_port'];
    $mail->SMTPAuth = true;
    $mail->Username = (string) $config['smtp_username'];
    $mail->Password = (string) $config['smtp_password'];
    $mail->SMTPSecure = $config['smtp_encryption'] === 'ssl' ? PHPMailer::ENCRYPTION_SMTPS : PHPMailer::ENCRYPTION_STARTTLS;
    $mail->SMTPAutoTLS = true;
    $mail->setFrom((string) $config['from_email'], (string) $config['from_name']);
    $mail->addAddress($message['to']);
    if (!empty($message['reply_to'])) {
        $mail->addReplyTo($message['reply_to'], $message['reply_name'] ?? '');
    }
    $mail->Subject = $message['subject'];
    $mail->Body = $message['body'];
    $mail->send();
}

function contact_deliver(array $config, array $message): void
{
    if ($config['transport'] === 'simulated') {
        $fail = $config['simulate_fail'] ?? '';
        if ($fail === 'primary' && ($message['kind'] ?? '') === 'primary') {
            throw new RuntimeException('primary_failed');
        }
        if ($fail === 'ack' && ($message['kind'] ?? '') === 'ack') {
            throw new RuntimeException('ack_failed');
        }
        contact_store_simulated($config, $message);
        return;
    }

    contact_send_smtp($config, $message);
}
