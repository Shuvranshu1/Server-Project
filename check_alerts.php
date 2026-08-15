<?php
// Enable error reporting
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require_once __DIR__ . '/functions.php';

if (!isset($_SESSION['user']) && !isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$user_id = $_SESSION['user'] ?? $_SESSION['user_id'];

// Database connection
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "server_monitoring";
$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

function get_windows_cpu_load() {
    $cpuLoad = shell_exec('wmic cpu get loadpercentage');
    if ($cpuLoad) {
        $cpuLoad = explode("\n", trim($cpuLoad));
        foreach ($cpuLoad as $line) {
            if (is_numeric(trim($line))) {
                return (int)trim($line);
            }
        }
    }
    return 30;
}

function get_server_memory_usage() {
    $free = shell_exec('wmic OS get FreePhysicalMemory /Value');
    $total = shell_exec('wmic ComputerSystem get TotalPhysicalMemory /Value');
    if (preg_match('/FreePhysicalMemory=(\d+)/i', $free, $m1) && preg_match('/TotalPhysicalMemory=(\d+)/i', $total, $m2)) {
        $free_kb = floatval($m1[1]);
        $total_bytes = floatval($m2[1]);
        if ($total_bytes > 0) {
            $used_bytes = $total_bytes - ($free_kb * 1024);
            return round(($used_bytes / $total_bytes) * 100);
        }
    }
    return 45;
}

function get_disk_usage() {
    $disk_free = disk_free_space("C:");
    $disk_total = disk_total_space("C:");
    if (!$disk_free || !$disk_total) {
        $disk_free = disk_free_space("/");
        $disk_total = disk_total_space("/");
    }
    if ($disk_total > 0) {
        $disk_used = $disk_total - $disk_free;
        return round(($disk_used / $disk_total) * 100);
    }
    return 40;
}

// Fetch alert thresholds from database
$sql = "SELECT * FROM alert_thresholds";
$result = $conn->query($sql);
$thresholds = [
    'cpu_usage' => 90.0,
    'memory_usage' => 90.0,
    'disk_usage' => 93.0
];

if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $name = strtolower($row['metric_name']);
        if (strpos($name, 'cpu') !== false) {
            $thresholds['cpu_usage'] = floatval($row['threshold_value']);
        } elseif (strpos($name, 'memory') !== false || strpos($name, 'ram') !== false) {
            $thresholds['memory_usage'] = floatval($row['threshold_value']);
        } elseif (strpos($name, 'disk') !== false || strpos($name, 'storage') !== false) {
            $thresholds['disk_usage'] = floatval($row['threshold_value']);
        }
    }
}

// Get current metrics
$cpu_usage = get_windows_cpu_load();
$memory_usage = get_server_memory_usage();
$disk_usage = get_disk_usage();

// Function to trigger alerts based on metric thresholds
function checkThresholdAlerts($conn, $cpu_usage, $memory_usage, $disk_usage, $thresholds) {
    $alerts_triggered = [];

    if ($cpu_usage > $thresholds['cpu_usage']) {
        $alert_message = "CPU usage exceeded threshold: $cpu_usage% (Threshold: " . $thresholds['cpu_usage'] . "%)";
        $alerts_triggered[] = [
            'metric' => 'CPU Usage',
            'value' => $cpu_usage . '%',
            'threshold' => $thresholds['cpu_usage'] . '%',
            'severity' => 'Critical',
            'message' => $alert_message
        ];
        insert_alert($conn, 'CPU Usage', $cpu_usage, $alert_message, 'critical');
    }

    if ($memory_usage > $thresholds['memory_usage']) {
        $alert_message = "Memory usage exceeded threshold: $memory_usage% (Threshold: " . $thresholds['memory_usage'] . "%)";
        $alerts_triggered[] = [
            'metric' => 'Memory Usage',
            'value' => $memory_usage . '%',
            'threshold' => $thresholds['memory_usage'] . '%',
            'severity' => 'Critical',
            'message' => $alert_message
        ];
        insert_alert($conn, 'Memory Usage', $memory_usage, $alert_message, 'critical');
    }

    if ($disk_usage > $thresholds['disk_usage']) {
        $alert_message = "Disk usage exceeded threshold: $disk_usage% (Threshold: " . $thresholds['disk_usage'] . "%)";
        $alerts_triggered[] = [
            'metric' => 'Disk Usage',
            'value' => $disk_usage . '%',
            'threshold' => $thresholds['disk_usage'] . '%',
            'severity' => 'Critical',
            'message' => $alert_message
        ];
        insert_alert($conn, 'Disk Usage', $disk_usage, $alert_message, 'critical');
    }

    return $alerts_triggered;
}

// Function to insert triggered alert into database
function insert_alert($conn, $metric_name, $metric_value, $alert_message, $alert_type) {
    $stmt = $conn->prepare("INSERT INTO triggered_alerts (metric_name, metric_value, alert_message, alert_type) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("sdss", $metric_name, $metric_value, $alert_message, $alert_type);
    $stmt->execute();
    $stmt->close();
}

// Check for alerts based on thresholds
$alerts = checkThresholdAlerts($conn, $cpu_usage, $memory_usage, $disk_usage, $thresholds);

if (count($alerts) > 0) {
    // Fetch registered email of logged in user
    $target_email = $_SESSION['user_email'] ?? '';
    if (empty($target_email)) {
        $stmt_u = $conn->prepare("SELECT email FROM users WHERE id = ?");
        $stmt_u->bind_param("i", $user_id);
        $stmt_u->execute();
        $res_u = $stmt_u->get_result();
        if ($row_u = $res_u->fetch_assoc()) {
            $target_email = $row_u['email'];
            $_SESSION['user_email'] = $target_email;
        }
        $stmt_u->close();
    }

    if (!empty($target_email)) {
        send_downtime_alert_email($target_email, $alerts);
    }

    foreach ($alerts as $alert) {
        echo htmlspecialchars($alert['message']) . "<br>";
    }
} else {
    echo "No alerts triggered.";
}

$conn->close();
?>
