<?php
// Automatic DB Initializer / Migrator
require_once __DIR__ . '/db.php';

try {
    // 1. Ensure `users` table
    $pdo->exec("CREATE TABLE IF NOT EXISTS users (
        id INT(11) AUTO_INCREMENT PRIMARY KEY,
        username VARCHAR(50) NOT NULL UNIQUE,
        password VARCHAR(255) NOT NULL,
        role ENUM('admin', 'user') DEFAULT 'user',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;");

    // Add email column if not exists
    $columns = $pdo->query("SHOW COLUMNS FROM users LIKE 'email'")->fetchAll();
    if (count($columns) == 0) {
        $pdo->exec("ALTER TABLE users ADD COLUMN email VARCHAR(255) NOT NULL UNIQUE AFTER id");
    }

    // Add is_verified column if not exists
    $columns = $pdo->query("SHOW COLUMNS FROM users LIKE 'is_verified'")->fetchAll();
    if (count($columns) == 0) {
        $pdo->exec("ALTER TABLE users ADD COLUMN is_verified TINYINT(1) DEFAULT 0 AFTER role");
    }

    // 2. Ensure `otps` table
    $pdo->exec("CREATE TABLE IF NOT EXISTS otps (
        id INT AUTO_INCREMENT PRIMARY KEY,
        email VARCHAR(255) NOT NULL,
        otp_code VARCHAR(6) NOT NULL,
        purpose ENUM('registration', 'login', 'forgot_password') NOT NULL,
        expires_at DATETIME NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;");

    // 3. Ensure `vlogs` table
    $pdo->exec("CREATE TABLE IF NOT EXISTS vlogs (
        id INT AUTO_INCREMENT PRIMARY KEY,
        title VARCHAR(255) NOT NULL,
        slug VARCHAR(255) NOT NULL,
        excerpt TEXT NOT NULL,
        content TEXT NOT NULL,
        category VARCHAR(100) DEFAULT 'Server Health',
        author VARCHAR(100) DEFAULT 'System Admin',
        image_url VARCHAR(255) DEFAULT '',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;");

    // Seed sample vlogs if less than 6
    $vlog_count = $pdo->query("SELECT COUNT(*) FROM vlogs")->fetchColumn();
    if ($vlog_count < 6) {
        // Clear existing basic vlogs if upgrading
        if ($vlog_count > 0 && $vlog_count < 6) {
            $pdo->exec("DELETE FROM vlogs");
        }

        $sample_vlogs = [
            [
                'title' => 'CPU Spikes & Thread Contention under High Production Traffic',
                'slug' => 'cpu-spikes-thread-contention',
                'excerpt' => 'Diagnosing 100% CPU lockups caused by unindexed database queries, thread deadlocks, and worker process exhaustion.',
                'content' => "<h3>Real-World Problem Scenario:</h3>\nDuring peak traffic hours at 14:00 UTC, Node-01 Alpha experienced CPU utilization spikes up to 99.8%, causing HTTP 504 Gateway Timeouts across critical API endpoints. The thread pool was exhausted due to unindexed SQL queries blocking worker threads and locking database rows.\n\n<h3>Root Cause Analysis:</h3>\nInspection of top CPU-consuming PIDs revealed PHP-FPM worker processes waiting indefinitely on unindexed MySQL JOIN queries. The CPU core execution context switching jumped from 4,000/sec to 180,000/sec, overwhelming kernel scheduling.\n\n<h3>System Solution & Resolution:</h3>\nThe Proactive Server Monitoring System detected the CPU threshold breach when utilization crossed 85% for more than 120 seconds. It automatically:\n- Captured live process thread dumps and identified offending PID 4912.\n- Dumped MySQL slow query logs highlighting missing indexes on 'user_id' and 'created_at'.\n- Dispatched an immediate high-priority alert email to admin.servermonitoring@gmail.com.\n- Triggered automated PHP-FPM thread pool recycling, reducing CPU utilization back to 32% baseline without server reboots.",
                'category' => 'Performance & CPU',
                'author' => 'System Architect',
                'image_url' => 'https://images.unsplash.com/photo-1558494949-ef010cbdcc31?w=600&auto=format&fit=crop&q=80'
            ],
            [
                'title' => 'Memory Leak Diagnostics & MySQL InnoDB OOM Killer Interventions',
                'slug' => 'memory-leak-oom-killer-interventions',
                'excerpt' => 'Preventing sudden OS kernel OOM (Out Of Memory) process kills through proactive RSS memory tracking and InnoDB buffer pool tuning.',
                'content' => "<h3>Real-World Problem Scenario:</h3>\nA silent RAM leak in a background telemetry worker process caused resident set size (RSS) memory to steadily climb from 2GB to 14.8GB over 48 hours. The Linux kernel OOM (Out Of Memory) Killer unexpectedly terminated the core MySQL database daemon (mysqld), resulting in unannounced application downtime.\n\n<h3>Root Cause Analysis:</h3>\nUnclosed PDO statement objects inside a long-running daemon loop prevented PHP garbage collection from freeing memory buffer allocations. As free RAM dropped below 150MB, kernel swap space was exhausted, triggering OOM score 999 on mysqld.\n\n<h3>System Solution & Resolution:</h3>\nOur real-time memory pressure monitoring daemon tracks memory velocity growth and swap allocation rates. When RAM pressure exceeded 88%:\n- The system identified the memory-leaking PID and initiated a graceful SIGTERM signal.\n- Adjusted MySQL innodb_buffer_pool_size dynamically from 12GB to 8GB to reserve safety margin.\n- Dispatched real-time downtime warnings to admin.servermonitoring@gmail.com.\n- Restarted background workers with strict memory limits (memory_limit = 512M per process).",
                'category' => 'RAM & Memory',
                'author' => 'DevOps Engineering Team',
                'image_url' => 'https://images.unsplash.com/photo-1563986768609-322da13575f3?w=600&auto=format&fit=crop&q=80'
            ],
            [
                'title' => 'Disk Space Exhaustion & Automated Log Rotation Recovery',
                'slug' => 'disk-space-exhaustion-log-rotation',
                'excerpt' => 'Handling 100% disk capacity emergencies caused by uncompressed application logs, corrupted snapshot files, and write locks.',
                'content' => "<h3>Real-World Problem Scenario:</h3>\nAn unhandled debug flag generated 45GB of plain text application logs in 3 hours, filling 99.4% of root storage (/dev/sda1). Because zero bytes remained on disk, web services could not write session files or temp lock files, leading to site-wide 500 Internal Server Errors.\n\n<h3>Root Cause Analysis:</h3>\nLogrotate daemon failed to execute because previous log compression lock file (/var/run/logrotate.lock) was left stale after a forced reboot, causing access logs to append infinitely without rotation.\n\n<h3>System Solution & Resolution:</h3>\nThe Server Health System disk monitoring agent scans storage utilization every 60 seconds. Upon flagging partition /dev/sda1 above 90%:\n- Automatically executed emergency disk cleanup script purging temporary files in /tmp.\n- Force-rotated uncompressed debug logs using gzip -9, reclaiming 38GB of disk space in 45 seconds.\n- Dispatched alert log to admin.servermonitoring@gmail.com detailing freed disk blocks.\n- Created automated cron check to verify logrotate lock file sanity every 6 hours.",
                'category' => 'Storage & I/O',
                'author' => 'Infrastructure Ops',
                'image_url' => 'https://images.unsplash.com/photo-1544197150-b99a580bb7a8?w=600&auto=format&fit=crop&q=80'
            ],
            [
                'title' => 'Network Latency Spikes & SYN Flood DDoS Anomaly Mitigation',
                'slug' => 'network-latency-syn-flood-mitigation',
                'excerpt' => 'Identifying microsecond network packet bursts, unauthorized port scans, and bandwidth starvation before infrastructure drops offline.',
                'content' => "<h3>Real-World Problem Scenario:</h3>\nA distributed TCP SYN flood targeted HTTP port 443 with over 120,000 requests per minute, consuming 95% of available network interface card (NIC) bandwidth and filling OS socket backlog queues (net.ipv4.tcp_max_syn_backlog).\n\n<h3>Root Cause Analysis:</h3>\nMalicious botnet nodes sent half-open TCP connection requests without completing the 3-way handshake, exhausting kernel SYN queues and blocking legitimate customer connections.\n\n<h3>System Solution & Resolution:</h3>\nThe network traffic analyzer detected anomalous packet rate escalation (+450% baseline in 30 seconds):\n- Automatically enabled SYN cookies (sysctl -w net.ipv4.tcp_syncookies=1).\n- Added dynamic iptables rate-limiting rules dropping IPs sending over 100 SYN packets/sec.\n- Dispatched security log alert to admin.servermonitoring@gmail.com with top attacking IP subnets.\n- Reduced network packet drop rate from 68% down to 0.01% within 2 minutes.",
                'category' => 'Network & Security',
                'author' => 'Security Ops Team',
                'image_url' => 'https://images.unsplash.com/photo-1550751827-4bd374c3f58b?w=600&auto=format&fit=crop&q=80'
            ],
            [
                'title' => 'Microservice SSL/TLS Certificate Expiration Automation',
                'slug' => 'ssl-tls-certificate-expiration-automation',
                'excerpt' => 'Automating TLS 1.3 certificate renewal verification, ACME challenge monitoring, and zero-downtime handshake updates.',
                'content' => "<h3>Real-World Problem Scenario:</h3>\nAn internal API gateway TLS certificate expired unannounced at 00:00 UTC, triggering SSL handshake failure errors (ERR_CERT_DATE_INVALID) across mobile clients and breaking inter-service REST communications.\n\n<h3>Root Cause Analysis:</h3>\nAuto-renewal cron job failed due to domain HTTP-01 challenge path permissions being modified during a recent deployment, blocking ACME validation server access.\n\n<h3>System Solution & Resolution:</h3>\nOur system security auditor performs 7-day advance TLS certificate expiration checks:\n- Detected certificate expiring in 72 hours and flagged warning alert.\n- Automatically re-configured ACME challenge route alias in web server config.\n- Successfully requested and installed renewed TLS 1.3 certificate from Let's Encrypt.\n- Reloaded Nginx gracefully (nginx -s reload) with zero dropped connections and logged security confirmation.",
                'category' => 'Security & TLS',
                'author' => 'Security Specialist',
                'image_url' => 'https://images.unsplash.com/photo-1563986768609-322da13575f3?w=600&auto=format&fit=crop&q=80'
            ],
            [
                'title' => 'Database Connection Pool Exhaustion & Idle Handle Leaks',
                'slug' => 'database-connection-pool-exhaustion',
                'excerpt' => 'Resolving "Too Many Connections" PDO errors by detecting idle connection leaks and auto-releasing zombie database sessions.',
                'content' => "<h3>Real-World Problem Scenario:</h3>\nApplication code failing to explicitly close PDO database handles created 500 idle persistent connections on MySQL, reaching the max_connections limit and rejecting new users with SQLSTATE[HY000] [1040] Too many connections.\n\n<h3>Root Cause Analysis:</h3>\nUnclosed database connection objects inside a high-concurrency API controller left threads sleeping in 'Sleep' state indefinitely because wait_timeout was set to default 28800 seconds (8 hours).\n\n<h3>System Solution & Resolution:</h3>\nThe database monitor tracks active vs idle connection ratios:\n- Identified 340 idle connection handles sleeping over 300 seconds.\n- Dynamically updated wait_timeout = 60 and interactive_timeout = 60.\n- Terminated zombie sessions using automated KILL CONNECTION commands.\n- Dispatched full diagnostic report to admin.servermonitoring@gmail.com for code patch tracking.",
                'category' => 'Database Management',
                'author' => 'Database Engineer',
                'image_url' => 'https://images.unsplash.com/photo-1544197150-b99a580bb7a8?w=600&auto=format&fit=crop&q=80'
            ]
        ];

        $stmt = $pdo->prepare("INSERT INTO vlogs (title, slug, excerpt, content, category, author, image_url) VALUES (?, ?, ?, ?, ?, ?, ?)");
        foreach ($sample_vlogs as $vlog) {
            $stmt->execute([
                $vlog['title'],
                $vlog['slug'],
                $vlog['excerpt'],
                $vlog['content'],
                $vlog['category'],
                $vlog['author'],
                $vlog['image_url']
            ]);
        }
    }

    // 4. Ensure `contact_messages` table
    $pdo->exec("CREATE TABLE IF NOT EXISTS contact_messages (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(100) NOT NULL,
        email VARCHAR(255) NOT NULL,
        subject VARCHAR(255) NOT NULL,
        message TEXT NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;");

    // 5. Ensure `security_logs` table
    $pdo->exec("CREATE TABLE IF NOT EXISTS security_logs (
      id INT AUTO_INCREMENT PRIMARY KEY,
      event_type VARCHAR(255) NOT NULL,
      description TEXT NOT NULL,
      user_id INT DEFAULT NULL,
      ip_address VARCHAR(45) DEFAULT NULL,
      created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;");

    // 6. Ensure `alert_thresholds` table
    $pdo->exec("CREATE TABLE IF NOT EXISTS alert_thresholds (
      id INT AUTO_INCREMENT PRIMARY KEY,
      metric_name VARCHAR(50) DEFAULT NULL,
      threshold_value FLOAT DEFAULT NULL,
      alert_type VARCHAR(50) DEFAULT 'medium',
      alert_message VARCHAR(255) DEFAULT NULL,
      created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;");

    // Ensure `configurations` table
    $pdo->exec("CREATE TABLE IF NOT EXISTS configurations (
        id INT AUTO_INCREMENT PRIMARY KEY,
        config_name VARCHAR(100) NOT NULL UNIQUE,
        config_value VARCHAR(255) NOT NULL
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;");

    // Seed default threshold rules ONCE on first initialization
    $is_seeded = $pdo->query("SELECT COUNT(*) FROM configurations WHERE config_name = 'alert_thresholds_seeded'")->fetchColumn();
    if (!$is_seeded) {
        $alert_rules_count = $pdo->query("SELECT COUNT(*) FROM alert_thresholds")->fetchColumn();
        if ($alert_rules_count == 0) {
            $default_rules = [
                ['metric_name' => 'CPU Load', 'threshold_value' => 90.0, 'alert_type' => 'critical', 'alert_message' => 'CRITICAL: CPU Utilization >= 90% (Downtime Risk)'],
                ['metric_name' => 'CPU Load', 'threshold_value' => 75.0, 'alert_type' => 'medium', 'alert_message' => 'MEDIUM: CPU Utilization >= 75% (Precaution Needed)'],
                ['metric_name' => 'Memory Usage', 'threshold_value' => 90.0, 'alert_type' => 'critical', 'alert_message' => 'CRITICAL: RAM Pressure >= 90% (OOM Killer Threat)'],
                ['metric_name' => 'Memory Usage', 'threshold_value' => 80.0, 'alert_type' => 'medium', 'alert_message' => 'MEDIUM: RAM Pressure >= 80% (Precautionary Buffer)'],
                ['metric_name' => 'Disk Usage', 'threshold_value' => 93.0, 'alert_type' => 'critical', 'alert_message' => 'CRITICAL: Storage Space >= 93% (Disk Write Failure)'],
                ['metric_name' => 'Disk Usage', 'threshold_value' => 85.0, 'alert_type' => 'medium', 'alert_message' => 'MEDIUM: Storage Space >= 85% (Log Rotation Precaution)']
            ];
            $stmt_r = $pdo->prepare("INSERT INTO alert_thresholds (metric_name, threshold_value, alert_type, alert_message) VALUES (?, ?, ?, ?)");
            foreach ($default_rules as $r) {
                $stmt_r->execute([$r['metric_name'], $r['threshold_value'], $r['alert_type'], $r['alert_message']]);
            }
        }
        $pdo->exec("INSERT INTO configurations (config_name, config_value) VALUES ('alert_thresholds_seeded', '1') ON DUPLICATE KEY UPDATE config_value='1'");
    }

    // 7. Ensure `add_alerts` table
    $pdo->exec("CREATE TABLE IF NOT EXISTS add_alerts (
      id INT AUTO_INCREMENT PRIMARY KEY,
      metric_name VARCHAR(255) NOT NULL,
      threshold_value INT NOT NULL,
      alert_type VARCHAR(50) NOT NULL
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;");

    // 8. Ensure `triggered_alerts` table
    $pdo->exec("CREATE TABLE IF NOT EXISTS triggered_alerts (
      id INT AUTO_INCREMENT PRIMARY KEY,
      metric_name VARCHAR(50) DEFAULT NULL,
      metric_value FLOAT DEFAULT NULL,
      alert_message VARCHAR(255) DEFAULT NULL,
      alert_type VARCHAR(50) DEFAULT 'medium',
      timestamp TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;");

    // 9. Ensure `server_metrics` table
    $pdo->exec("CREATE TABLE IF NOT EXISTS server_metrics (
      id INT AUTO_INCREMENT PRIMARY KEY,
      server_name VARCHAR(50) DEFAULT NULL,
      cpu_usage FLOAT DEFAULT NULL,
      memory_usage FLOAT DEFAULT NULL,
      disk_usage FLOAT DEFAULT NULL,
      recorded_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;");

    // 10. Ensure `servers` table
    $pdo->exec("CREATE TABLE IF NOT EXISTS servers (
      id INT AUTO_INCREMENT PRIMARY KEY,
      server_name VARCHAR(255) NOT NULL,
      ip_address VARCHAR(255) NOT NULL,
      status VARCHAR(50) NOT NULL
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;");

    // 11. Ensure `user_files` table
    $pdo->exec("CREATE TABLE IF NOT EXISTS user_files (
      id INT AUTO_INCREMENT PRIMARY KEY,
      file_name VARCHAR(255) NOT NULL,
      file_path VARCHAR(255) NOT NULL,
      uploaded_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;");

} catch (\PDOException $e) {
    error_log("Database auto-setup error: " . $e->getMessage());
}
?>
