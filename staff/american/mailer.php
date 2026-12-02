<?php
/**
 * Minimal SMTP mailer (no external libraries) for sending through Gmail.
 *
 * Usage:
 *   require_once 'mailer.php';
 *   if (!smtp_send_mail($to, $subject, $body, $error)) { error_log($error); }
 *
 * Settings live in mail_config.php (copy mail_config.example.php).
 */

function smtp_read($fp, &$lastLine = '')
{
    $response = '';
    while (($line = fgets($fp, 515)) !== false) {
        $response .= $line;
        // A space after the 3-digit code marks the final line of a reply.
        if (strlen($line) < 4 || $line[3] === ' ') {
            break;
        }
    }
    $lastLine = trim($response);
    return $response;
}

function smtp_command($fp, $command, array $okCodes, &$error)
{
    if ($command !== null) {
        fwrite($fp, $command . "\r\n");
    }
    $response = smtp_read($fp);
    $code = (int) substr($response, 0, 3);
    if (!in_array($code, $okCodes, true)) {
        $error = 'SMTP error (' . ($command === null ? 'connect' : strtok($command, ' ')) . '): ' . trim($response);
        return false;
    }
    return true;
}

function smtp_send_mail($to, $subject, $body, &$error = null)
{
    $configFile = __DIR__ . '/mail_config.php';
    if (!is_file($configFile)) {
        $error = 'mail_config.php not found. Copy mail_config.example.php to mail_config.php and fill it in.';
        return false;
    }
    $cfg = require $configFile;

    $host      = $cfg['host'] ?? 'smtp.gmail.com';
    $port      = (int) ($cfg['port'] ?? 465);
    $secure    = $cfg['secure'] ?? 'ssl';          // 'ssl' (port 465), 'tls' (STARTTLS, port 587) or 'none'
    $username  = $cfg['username'] ?? '';
    $password  = $cfg['password'] ?? '';
    $fromEmail = $cfg['from_email'] ?? $username;
    $fromName  = $cfg['from_name'] ?? '';
    $verify    = $cfg['verify_peer'] ?? true;

    if ($username === '' || $password === '') {
        $error = 'SMTP username or password is empty in mail_config.php.';
        return false;
    }

    // Prevent header injection.
    $to       = str_replace(["\r", "\n"], '', $to);
    $subject  = str_replace(["\r", "\n"], '', $subject);
    $fromName = str_replace(["\r", "\n", '"'], '', $fromName);

    if (!filter_var($to, FILTER_VALIDATE_EMAIL)) {
        $error = 'Invalid recipient address.';
        return false;
    }

    $context = stream_context_create([
        'ssl' => [
            'verify_peer'      => (bool) $verify,
            'verify_peer_name' => (bool) $verify,
            'SNI_enabled'      => true,
            'peer_name'        => $host,
        ],
    ]);

    $remote = ($secure === 'ssl' ? 'ssl://' : 'tcp://') . $host . ':' . $port;
    $fp = @stream_socket_client($remote, $errno, $errstr, 15, STREAM_CLIENT_CONNECT, $context);
    if (!$fp) {
        $error = "Could not connect to $remote: $errstr ($errno)";
        return false;
    }
    stream_set_timeout($fp, 20);

    $helo = $_SERVER['SERVER_NAME'] ?? 'localhost';
    $ok = smtp_command($fp, null, [220], $error)
        && smtp_command($fp, "EHLO $helo", [250], $error);

    if ($ok && $secure === 'tls') {
        $ok = smtp_command($fp, 'STARTTLS', [220], $error);
        if ($ok && !stream_socket_enable_crypto($fp, true, STREAM_CRYPTO_METHOD_TLSv1_2_CLIENT | STREAM_CRYPTO_METHOD_TLSv1_3_CLIENT)) {
            $error = 'Could not start TLS encryption.';
            $ok = false;
        }
        $ok = $ok && smtp_command($fp, "EHLO $helo", [250], $error);
    }

    $ok = $ok
        && smtp_command($fp, 'AUTH LOGIN', [334], $error)
        && smtp_command($fp, base64_encode($username), [334], $error)
        && smtp_command($fp, base64_encode($password), [235], $error)
        && smtp_command($fp, "MAIL FROM:<$fromEmail>", [250], $error)
        && smtp_command($fp, "RCPT TO:<$to>", [250, 251], $error)
        && smtp_command($fp, 'DATA', [354], $error);

    if (!$ok) {
        fclose($fp);
        return false;
    }

    $encodedSubject = '=?UTF-8?B?' . base64_encode($subject) . '?=';
    $fromHeader = $fromName !== ''
        ? '=?UTF-8?B?' . base64_encode($fromName) . "?= <$fromEmail>"
        : $fromEmail;

    $headers = [
        'Date: ' . date('r'),
        "From: $fromHeader",
        "To: <$to>",
        "Subject: $encodedSubject",
        'MIME-Version: 1.0',
        'Content-Type: text/plain; charset=UTF-8',
        'Content-Transfer-Encoding: base64',
    ];

    $message = implode("\r\n", $headers) . "\r\n\r\n" . chunk_split(base64_encode($body), 76, "\r\n");

    // Dot-stuffing is unnecessary for base64 content, but end the message properly.
    fwrite($fp, $message . "\r\n.\r\n");

    $ok = smtp_command($fp, null, [250], $error);
    smtp_command($fp, 'QUIT', [221], $ignored);
    fclose($fp);

    return $ok;
}
