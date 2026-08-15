<?php
require_once __DIR__ . '/functions.php';

// Ensure user is logged in
if (!isset($_SESSION['user']) && !isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$page_title = "Active System Processes - Server Health Monitoring";
require_once __DIR__ . '/header.php';

$sample_processes = [
    ['pid' => 1042, 'name' => 'httpd.exe', 'user' => 'SYSTEM', 'cpu' => '4.2%', 'mem' => '142.8 MB', 'status' => 'Running'],
    ['pid' => 1894, 'name' => 'mysqld.exe', 'user' => 'SYSTEM', 'cpu' => '6.8%', 'mem' => '420.5 MB', 'status' => 'Running'],
    ['pid' => 2408, 'name' => 'php-cgi.exe', 'user' => 'SYSTEM', 'cpu' => '1.5%', 'mem' => '68.2 MB', 'status' => 'Running'],
    ['pid' => 3120, 'name' => 'svchost.exe', 'user' => 'NETWORK SERVICE', 'cpu' => '0.8%', 'mem' => '34.1 MB', 'status' => 'Running'],
    ['pid' => 4512, 'name' => 'explorer.exe', 'user' => 'Administrator', 'cpu' => '2.1%', 'mem' => '112.4 MB', 'status' => 'Running']
];
?>

<div class="module-container">
    <div class="module-header">
        <div class="module-title-wrap">
            <i class="fa-solid fa-list-check" style="color: #38bdf8; background: rgba(56, 189, 248, 0.15); border-color: rgba(56, 189, 248, 0.3);"></i>
            <div>
                <h1>Active System Processes</h1>
                <p>Monitor running application threads, PID allocation & process resource usage</p>
            </div>
        </div>

        <div class="header-actions">
            <a href="dashboard.php" class="nav-btn-secondary"><i class="fa-solid fa-arrow-left"></i> Dashboard</a>
        </div>
    </div>

    <div class="glass-card">
        <h3><i class="fa-solid fa-microchip" style="color:#60a5fa;"></i> Process Task Monitor</h3>
        
        <div class="table-responsive" style="margin-top: 1.2rem;">
            <table class="custom-table">
                <thead>
                    <tr>
                        <th>PID</th>
                        <th>Process Name</th>
                        <th>User Account</th>
                        <th>CPU %</th>
                        <th>Memory Working Set</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($sample_processes as $proc): ?>
                        <tr>
                            <td><code>#<?php echo $proc['pid']; ?></code></td>
                            <td><strong><?php echo htmlspecialchars($proc['name']); ?></strong></td>
                            <td><?php echo htmlspecialchars($proc['user']); ?></td>
                            <td><span style="color:#38bdf8; font-weight:bold;"><?php echo $proc['cpu']; ?></span></td>
                            <td><?php echo $proc['mem']; ?></td>
                            <td><span class="badge-tag green"><?php echo $proc['status']; ?></span></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<style>
.module-container { max-width: 1300px; margin: 2rem auto; padding: 0 1.5rem; }
.module-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem; flex-wrap: wrap; gap: 1rem; }
.module-title-wrap { display: flex; align-items: center; gap: 1.2rem; }
.module-title-wrap i { font-size: 2.2rem; padding: 0.8rem; border-radius: 14px; border: 1px solid; }
.module-title-wrap h1 { font-size: 1.8rem; color: #ffffff; font-weight: 700; }
.module-title-wrap p { color: #94a3b8; font-size: 0.95rem; }

.header-actions { display: flex; gap: 0.8rem; }
.nav-btn-secondary { background: rgba(255,255,255,0.06); border: 1px solid #334155; color: #cbd5e1; padding: 0.7rem 1.2rem; border-radius: 10px; text-decoration: none; font-weight: 600; font-size: 0.9rem; display: flex; align-items: center; gap: 0.5rem; }

.glass-card { background: #1e293b; border: 1px solid rgba(255, 255, 255, 0.1); border-radius: 16px; padding: 1.8rem; }
.glass-card h3 { color: #ffffff; font-size: 1.15rem; display: flex; align-items: center; gap: 0.6rem; }

.custom-table { width: 100%; border-collapse: collapse; font-size: 0.9rem; }
.custom-table th { background: #0f172a; color: #94a3b8; text-align: left; padding: 0.85rem; font-weight: 600; border-bottom: 1px solid #334155; }
.custom-table td { padding: 0.85rem; border-bottom: 1px solid rgba(255, 255, 255, 0.05); color: #f1f5f9; }

.badge-tag.green { background: rgba(16, 185, 129, 0.15); color: #34d399; border: 1px solid rgba(16, 185, 129, 0.3); padding: 0.25rem 0.6rem; border-radius: 20px; font-size: 0.78rem; font-weight: 600; }
</style>

<?php require_once __DIR__ . '/footer.php'; ?>
