<?php
require_once __DIR__ . '/functions.php';

// Ensure user is logged in
if (!isset($_SESSION['user']) && !isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$page_title = "Active Processes - Server Health Monitoring";
require_once __DIR__ . '/header.php';

// Fetch running processes
$processes = [];
if (stristr(PHP_OS, 'win')) {
    $output = shell_exec('tasklist /FO CSV /NH');
    if ($output) {
        $lines = explode("\n", trim($output));
        foreach ($lines as $line) {
            if (empty(trim($line))) continue;
            // Parse CSV line
            $cols = str_getcsv($line);
            if (count($cols) >= 5) {
                $processes[] = [
                    'name' => $cols[0],
                    'pid' => $cols[1],
                    'session' => $cols[2],
                    'mem' => $cols[4]
                ];
            }
        }
    }
} else {
    $output = shell_exec('ps -eo comm,pid,user,%mem --sort=-%mem');
    if ($output) {
        $lines = explode("\n", trim($output));
        array_shift($lines); // remove header
        foreach ($lines as $line) {
            if (empty(trim($line))) continue;
            $cols = preg_split('/\s+/', trim($line));
            if (count($cols) >= 4) {
                $processes[] = [
                    'name' => $cols[0],
                    'pid' => $cols[1],
                    'session' => $cols[2],
                    'mem' => $cols[3] . ' %'
                ];
            }
        }
    }
}

// Pagination logic
$limit = isset($_GET['limit']) ? (int)$_GET['limit'] : 10;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
if ($page < 1) $page = 1;
$offset = ($page - 1) * $limit;

$total_processes = count($processes);
$total_pages = $total_processes > 0 ? ceil($total_processes / $limit) : 1;

$processes_slice = array_slice($processes, $offset, $limit);
?>

<style>
    .page-container { padding: 2rem; max-width: 1400px; margin: 0 auto; }
    
    .page-header {
        display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;
    }
    .page-header h1 { font-size: 1.8rem; font-weight: 700; color: #f1f5f9; }
    .page-header p { color: #94a3b8; margin-top: 0.3rem; font-size: 0.95rem; }

    .btn-back {
        background: #1e293b; border: 1px solid #334155; color: #cbd5e1; padding: 0.7rem 1.2rem;
        border-radius: 8px; font-weight: 600; cursor: pointer; display: inline-flex; align-items: center; gap: 0.5rem; text-decoration: none;
        transition: all 0.2s;
    }
    .btn-back:hover { background: #334155; color: #ffffff; }

    .glass-card {
        background: rgba(30, 41, 59, 0.7); backdrop-filter: blur(12px); -webkit-backdrop-filter: blur(12px);
        border: 1px solid rgba(255, 255, 255, 0.08); border-radius: 16px; overflow: hidden; padding: 1.8rem;
    }

    .custom-table { width: 100%; border-collapse: collapse; }
    .custom-table th {
        background: rgba(15, 23, 42, 0.6); padding: 1.2rem 1.5rem; text-align: left;
        font-size: 0.85rem; text-transform: uppercase; letter-spacing: 1px; color: #94a3b8; border-bottom: 1px solid rgba(255,255,255,0.05);
    }
    .custom-table td { padding: 1.2rem 1.5rem; border-bottom: 1px solid rgba(255,255,255,0.05); color: #e2e8f0; font-size: 0.95rem; }
    .custom-table tbody tr:hover { background: rgba(255,255,255,0.02); }

    .primary-col { font-weight: 500; color: #f8fafc; }
</style>

<div class="page-container">
    <div class="page-header">
        <div>
            <h1><i class="fa-solid fa-bars-progress" style="color: #fbbf24; margin-right: 0.5rem;"></i> Active Processes</h1>
            <p>Live snapshot of background and system tasks currently running on the host.</p>
        </div>
        <a href="dashboard.php" class="btn-back">
            <i class="fa-solid fa-arrow-left"></i> Back to Dashboard
        </a>
    </div>

    <div class="glass-card">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem;">
            <h3 style="color: #f1f5f9; font-size: 1.2rem; margin: 0;">Process List (<?php echo $total_processes; ?>)</h3>
        </div>
        
        <div class="table-responsive">
            <table class="custom-table">
                <thead>
                    <tr>
                        <th>Image Name (Task)</th>
                        <th>PID</th>
                        <th>Session Name / User</th>
                        <th>Memory Usage</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($processes_slice)): ?>
                    <tr>
                        <td colspan="4" style="text-align: center; color: #64748b; padding: 3rem;">No processes found or unable to fetch process list.</td>
                    </tr>
                    <?php else: ?>
                        <?php foreach ($processes_slice as $proc): ?>
                        <tr>
                            <td class="primary-col"><i class="fa-solid fa-microchip" style="color: #64748b; margin-right: 8px;"></i> <?php echo htmlspecialchars($proc['name']); ?></td>
                            <td><span style="font-family: monospace; color: #fbbf24;"><?php echo htmlspecialchars($proc['pid']); ?></span></td>
                            <td><?php echo htmlspecialchars($proc['session']); ?></td>
                            <td style="font-weight: bold; color: #34d399;"><?php echo htmlspecialchars($proc['mem']); ?></td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
        
        <!-- Pagination Component -->
        <?php include __DIR__ . '/components/pagination.php'; ?>
    </div>
</div>

<?php require_once __DIR__ . '/footer.php'; ?>
