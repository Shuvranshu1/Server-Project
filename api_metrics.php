<?php
// Ensure it returns JSON
header('Content-Type: application/json');

// Ensure user is logged in for security
session_start();
if (!isset($_SESSION['user']) && !isset($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode(['error' => 'Unauthorized']);
    exit;
}

require_once __DIR__ . '/functions.php';

$live = get_live_server_metrics();
$cpu_load = $live['cpu'];
$ram_pressure = $live['ram'];
$disk_usage = $live['disk'];

// Active Processes
$active_processes = 0;
if (stristr(PHP_OS, 'win')) {
    $task_list = shell_exec('tasklist | find /c /v ""');
    $active_processes = max(0, (int)trim($task_list) - 3);
} else {
    $active_processes = (int)shell_exec('ps aux | wc -l');
}

echo json_encode([
    'cpu' => $cpu_load,
    'ram' => $ram_pressure,
    'disk' => $disk_usage,
    'processes' => $active_processes,
    'timestamp' => date('H:i:s')
]);
