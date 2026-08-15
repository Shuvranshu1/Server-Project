<?php
require_once __DIR__ . '/db.php';
try {
    $pdo->exec("DROP TABLE IF EXISTS metrics_history");
    echo "Table dropped successfully.";
} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
}
