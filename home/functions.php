<?php
function log_security_event($event_type, $description, $user_id = null) {
    global $pdo;
    try {
        if ($user_id === null) {
            if (isset($_SESSION['user_id']) && is_numeric($_SESSION['user_id'])) {
                $user_id = (int)$_SESSION['user_id'];
            } elseif (isset($_SESSION['user']) && is_numeric($_SESSION['user'])) {
                $user_id = (int)$_SESSION['user'];
            }
        }
        if ($user_id === null && !empty($description) && isset($pdo)) {
            if (preg_match('/[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}/', $description, $matches)) {
                $found_email = $matches[0];
                $u_stmt = $pdo->prepare("SELECT id FROM users WHERE email = ? LIMIT 1");
                $u_stmt->execute([$found_email]);
                $uid = $u_stmt->fetchColumn();
                if ($uid) {
                    $user_id = (int)$uid;
                }
            }
        }
        $ip_address = $_SERVER['REMOTE_ADDR'] ?? '127.0.0.1';
        $stmt = $pdo->prepare("INSERT INTO security_logs (event_type, description, user_id, ip_address) 
                               VALUES (:event_type, :description, :user_id, :ip_address)");
        $stmt->execute([
            ':event_type' => $event_type,
            ':description' => $description,
            ':user_id' => $user_id,
            ':ip_address' => $ip_address
        ]);
    } catch (\PDOException $e) {
        error_log("Failed to log security event: " . $e->getMessage());
    }
}
?>