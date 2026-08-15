<?php
require_once __DIR__ . '/functions.php';

if (!isset($_SESSION['user'])) {
    exit;
}

$cleared_at = $_SESSION['notifications_cleared'] ?? 0;

// Release the session lock immediately so other pages can load concurrently
session_write_close();

// Set SSE Headers
header('Content-Type: text/event-stream');
header('Cache-Control: no-cache');
header('Connection: keep-alive');

// Turn off output buffering
while (ob_get_level() > 0) {
    ob_end_clean();
}

// Database Connection Details
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "server_monitoring";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    echo "data: {\"error\": \"Connection failed\"}\n\n";
    flush();
    exit;
}

// Add last_email_sent column if not exists
$check_column = $conn->query("SHOW COLUMNS FROM alert_thresholds LIKE 'last_email_sent'");
if ($check_column && $check_column->num_rows == 0) {
    $conn->query("ALTER TABLE alert_thresholds ADD COLUMN last_email_sent timestamp NULL DEFAULT NULL");
}

// Send SMTP Email via Socket Connection
function send_smtp_email($to, $subject, $message_body)
{
    $host = "smtp.gmail.com";
    $port = 587;
    $username = "arabindajena79@gmail.com";
    $password = "bqadksfmxjxbudlb";
    $from = "arabindajena79@gmail.com";
    $from_name = "Task Management";

    $timeout = 30;
    $socket = fsockopen($host, $port, $errno, $errstr, $timeout);
    if (!$socket) {
        return false;
    }

    $response = fgets($socket, 512);

    // EHLO
    fwrite($socket, "EHLO localhost\r\n");
    $response = fgets($socket, 512);
    while (substr($response, 3, 1) === '-') {
        $response = fgets($socket, 512);
    }

    // STARTTLS
    fwrite($socket, "STARTTLS\r\n");
    $response = fgets($socket, 512);
    if (strpos($response, '220') === false) {
        fclose($socket);
        return false;
    }

    // Turn on encryption
    if (!stream_socket_enable_crypto($socket, true, STREAM_CRYPTO_METHOD_TLS_CLIENT)) {
        fclose($socket);
        return false;
    }

    // EHLO again after TLS
    fwrite($socket, "EHLO localhost\r\n");
    $response = fgets($socket, 512);
    while (substr($response, 3, 1) === '-') {
        $response = fgets($socket, 512);
    }

    // AUTH LOGIN
    fwrite($socket, "AUTH LOGIN\r\n");
    $response = fgets($socket, 512);

    // Username
    fwrite($socket, base64_encode($username) . "\r\n");
    $response = fgets($socket, 512);

    // Password
    fwrite($socket, base64_encode($password) . "\r\n");
    $response = fgets($socket, 512);
    if (strpos($response, '235') === false) {
        fclose($socket);
        return false;
    }

    // MAIL FROM
    fwrite($socket, "MAIL FROM:<$from>\r\n");
    $response = fgets($socket, 512);

    // RCPT TO
    fwrite($socket, "RCPT TO:<$to>\r\n");
    $response = fgets($socket, 512);

    // DATA
    fwrite($socket, "DATA\r\n");
    $response = fgets($socket, 512);

    // Headers & Message
    $headers = "From: \"$from_name\" <$from>\r\n";
    $headers .= "To: <$to>\r\n";
    $headers .= "Subject: $subject\r\n";
    $headers .= "MIME-Version: 1.0\r\n";
    $headers .= "Content-Type: text/html; charset=UTF-8\r\n";
    $headers .= "\r\n";

    fwrite($socket, $headers . $message_body . "\r\n.\r\n");
    $response = fgets($socket, 512);

    // QUIT
    fwrite($socket, "QUIT\r\n");
    fclose($socket);
    return true;
}

// Loop to stream updates
while (true) {
    if (connection_aborted()) {
        break;
    }
    
    // Background DB Snapshot (Runs silently exactly every 300s if threshold met)
    take_background_snapshot();
    
    // Automated Daily Backup (Checks once per day if a backup exists, creates if not)
    take_daily_backup();

    $alerts = evaluate_system_metric_thresholds();
    
    $sse_alerts = [];
    if (!empty($alerts)) {
        foreach ($alerts as $a) {
            if ($a['severity'] !== 'Normal' && strtotime($a['timestamp']) > $cleared_at) {
                $type = $a['severity'];
                if ($type === 'Medium') $type = 'Warning';
                
                $sse_alerts[] = [
                    'metric_name' => $a['metric'],
                    'metric_value' => floatval($a['value']),
                    'threshold_value' => floatval($a['threshold']),
                    'alert_message' => $a['message'],
                    'alert_type' => $type,
                    'timestamp' => $a['timestamp'],
                    'unix_time' => $a['unix_time']
                ];
            }
        }
    }

    echo "data: " . json_encode($sse_alerts) . "\n\n";
    flush();

    sleep(5);
}
?>