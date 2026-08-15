<?php
require_once __DIR__ . '/mail_config.php';

/**
 * Custom Lightweight SMTP Email Sender with TLS Support & Diagnostic Logging
 */
function send_email_via_smtp($to_email, $subject, $html_body) {
    if (defined('SMTP_ENABLED') && SMTP_ENABLED && !empty(SMTP_USER) && !empty(SMTP_PASS)) {
        try {
            $host = SMTP_HOST;
            $port = SMTP_PORT;
            $user = SMTP_USER;
            $pass = SMTP_PASS;
            $secure = SMTP_SECURE;

            $socket_host = ($secure === 'ssl') ? "ssl://$host" : $host;
            $context = stream_context_create([
                'ssl' => [
                    'verify_peer' => false,
                    'verify_peer_name' => false,
                    'allow_self_signed' => true
                ]
            ]);

            $socket = @stream_socket_client("$socket_host:$port", $errno, $errstr, 15, STREAM_CLIENT_CONNECT, $context);

            if (!$socket) {
                error_log("SMTP Socket Connection failed to $host:$port - Error: $errstr ($errno)");
                return false;
            }

            $response = fgets($socket, 515);

            // EHLO Command
            fputs($socket, "EHLO " . gethostname() . "\r\n");
            while ($str = fgets($socket, 515)) {
                if (substr($str, 3, 1) == " ") break;
            }

            // STARTTLS if TLS
            if ($secure === 'tls') {
                fputs($socket, "STARTTLS\r\n");
                $response = fgets($socket, 515);
                
                $crypto_res = @stream_socket_enable_crypto($socket, true, STREAM_CRYPTO_METHOD_TLSv1_2_CLIENT | STREAM_CRYPTO_METHOD_TLSv1_3_CLIENT);
                if (!$crypto_res) {
                    fclose($socket);
                    error_log("SMTP TLS Handshake failed for $host");
                    return false;
                }
                
                fputs($socket, "EHLO " . gethostname() . "\r\n");
                while ($str = fgets($socket, 515)) {
                    if (substr($str, 3, 1) == " ") break;
                }
            }

            // AUTH LOGIN
            fputs($socket, "AUTH LOGIN\r\n");
            $response = fgets($socket, 515);

            fputs($socket, base64_encode($user) . "\r\n");
            $response = fgets($socket, 515);

            fputs($socket, base64_encode($pass) . "\r\n");
            $response = fgets($socket, 515);

            if (substr($response, 0, 3) != '235') {
                error_log("SMTP Authentication Failed ($response) for user: $user. Check Gmail App Password in mail_config.php.");
                fclose($socket);
                return false;
            }

            // MAIL FROM
            fputs($socket, "MAIL FROM: <$user>\r\n");
            $response = fgets($socket, 515);

            // RCPT TO
            fputs($socket, "RCPT TO: <$to_email>\r\n");
            $response = fgets($socket, 515);

            // DATA
            fputs($socket, "DATA\r\n");
            $response = fgets($socket, 515);

            $headers  = "MIME-Version: 1.0\r\n";
            $headers .= "Content-Type: text/html; charset=UTF-8\r\n";
            $headers .= "From: " . FROM_NAME . " <" . FROM_EMAIL . ">\r\n";
            $headers .= "Reply-To: " . FROM_EMAIL . "\r\n";
            $headers .= "To: <$to_email>\r\n";
            $headers .= "Subject: $subject\r\n";
            $headers .= "X-Mailer: ServerHealthMailer/1.0\r\n";

            fputs($socket, "$headers\r\n$html_body\r\n.\r\n");
            $response = fgets($socket, 515);

            fputs($socket, "QUIT\r\n");
            fclose($socket);

            return true;
        } catch (\Exception $e) {
            error_log("SMTP Exception: " . $e->getMessage());
        }
    }

    // Fallback to PHP native mail()
    $headers  = "MIME-Version: 1.0" . "\r\n";
    $headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
    $headers .= "From: " . FROM_EMAIL . "\r\n";
    $headers .= "Reply-To: " . FROM_EMAIL . "\r\n";
    $headers .= "X-Mailer: PHP/" . phpversion();

    return @mail($to_email, $subject, $html_body, $headers);
}
?>
