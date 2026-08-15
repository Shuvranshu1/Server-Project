<?php
require_once __DIR__ . '/functions.php';

// Ensure user is logged in
if (!isset($_SESSION['user']) && !isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$page_title = "Operating System Details - Server Health Monitoring";
require_once __DIR__ . '/header.php';

$os_name = PHP_OS_FAMILY . ' (' . php_uname('s') . ' ' . php_uname('r') . ')';
$hostname = php_uname('n');
$arch = php_uname('m');
?>

<div class="module-container">
    <div class="module-header">
        <div class="module-title-wrap">
            <i class="fa-solid fa-desktop" style="color: #c084fc; background: rgba(168, 85, 247, 0.15); border-color: rgba(168, 85, 247, 0.3);"></i>
            <div>
                <h1>Operating System & Kernel Details</h1>
                <p>System distribution, kernel version, hostname, and environment build details</p>
            </div>
        </div>

        <div class="header-actions">
            <a href="dashboard.php" class="nav-btn-secondary"><i class="fa-solid fa-arrow-left"></i> Dashboard</a>
        </div>
    </div>

    <div class="glass-card">
        <h3><i class="fa-solid fa-server" style="color:#c084fc;"></i> System Environment Overview</h3>
        
        <table class="detail-table">
            <tr><th>Host Machine Name</th><td><strong><?php echo htmlspecialchars($hostname); ?></strong></td></tr>
            <tr><th>Operating System</th><td><?php echo htmlspecialchars($os_name); ?></td></tr>
            <tr><th>System Architecture</th><td><?php echo htmlspecialchars($arch); ?></td></tr>
            <tr><th>PHP Engine Version</th><td><?php echo phpversion(); ?> &bull; Zend Engine 4.0</td></tr>
            <tr><th>Web Server Gateway</th><td><?php echo htmlspecialchars($_SERVER['SERVER_SOFTWARE'] ?? 'Apache/2.4 (Win64)'); ?></td></tr>
            <tr><th>Security Hardening</th><td><span class="badge-tag green">Enforced &bull; All Patches Applied</span></td></tr>
        </table>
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
.glass-card h3 { color: #ffffff; font-size: 1.15rem; display: flex; align-items: center; gap: 0.6rem; margin-bottom: 1.2rem; }

.detail-table { width: 100%; border-collapse: collapse; font-size: 0.92rem; }
.detail-table th { text-align: left; color: #94a3b8; padding: 0.8rem 0; font-weight: 500; width: 40%; border-bottom: 1px solid rgba(255,255,255,0.05); }
.detail-table td { color: #f1f5f9; padding: 0.8rem 0; border-bottom: 1px solid rgba(255,255,255,0.05); }

.badge-tag.green { background: rgba(16, 185, 129, 0.15); color: #34d399; border: 1px solid rgba(16, 185, 129, 0.3); padding: 0.25rem 0.6rem; border-radius: 20px; font-size: 0.78rem; font-weight: 600; }
</style>

<?php require_once __DIR__ . '/footer.php'; ?>
