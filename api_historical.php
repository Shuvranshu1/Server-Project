<?php
header('Content-Type: application/json');
require_once __DIR__ . '/functions.php';

$range = $_GET['range'] ?? '1h';

// Determine time limit
$time_limit = date('Y-m-d H:i:s', strtotime('-1 hour'));
if ($range === '15m') $time_limit = date('Y-m-d H:i:s', strtotime('-15 minutes'));
if ($range === '6h') $time_limit = date('Y-m-d H:i:s', strtotime('-6 hours'));
if ($range === '24h') $time_limit = date('Y-m-d H:i:s', strtotime('-24 hours'));
if ($range === '7d') $time_limit = date('Y-m-d H:i:s', strtotime('-7 days'));

try {
    // We select up to 100 points evenly or just the latest ones
    // For simplicity, just get all points in the range, order ascending.
    // If there are too many, Chart.js can handle it, but we can limit to 200.
    $stmt = $pdo->prepare("SELECT cpu_usage as cpu, memory_usage as ram, disk_usage as disk, recorded_at FROM server_metrics WHERE recorded_at >= ? ORDER BY id DESC LIMIT 200");
    $stmt->execute([$time_limit]);
    $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // We need them in chronological order for the chart (oldest first)
    $rows = array_reverse($rows);
    
    $data = [
        'labels' => [],
        'cpu' => [],
        'ram' => [],
        'disk' => []
    ];
    
    foreach ($rows as $row) {
        $data['labels'][] = date('H:i:s', strtotime($row['recorded_at']));
        $data['cpu'][] = (int)$row['cpu'];
        $data['ram'][] = (int)$row['ram'];
        $data['disk'][] = (int)$row['disk'];
    }
    
    echo json_encode($data);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['error' => $e->getMessage()]);
}
