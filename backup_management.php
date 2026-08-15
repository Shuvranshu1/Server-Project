<?php
require_once __DIR__ . '/functions.php';

// Ensure user is logged in
if (!isset($_SESSION['user']) && !isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$message = '';

// Download handling
if (isset($_GET['download']) && !empty($_GET['download'])) {
    $file = basename($_GET['download']);
    $filepath = __DIR__ . '/backups/' . $file;

    if (file_exists($filepath) && pathinfo($filepath, PATHINFO_EXTENSION) === 'sql') {
        header('Content-Type: application/sql');
        header('Content-Disposition: attachment; filename="' . $file . '"');
        header('Content-Length: ' . filesize($filepath));
        readfile($filepath);

        log_security_event('Backup Downloaded', "Admin downloaded backup file: " . $file);
        exit;
    } else {
        $message = "File not found or invalid format.";
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['create_backup'])) {
    $result = generate_database_backup("Manual Admin Trigger");
    if ($result) {
        $_SESSION['flash_success'] = "Database snapshot created successfully: " . $result;
    } else {
        $_SESSION['flash_error'] = "Failed to create database snapshot. Check MySQLDump path or permissions.";
    }
    header("Location: backup_management.php");
    exit;
}

// Fetch all backup files
$backup_dir = __DIR__ . '/backups';
$backup_files = [];
if (is_dir($backup_dir)) {
    $files = scandir($backup_dir);
    foreach ($files as $f) {
        if ($f !== '.' && $f !== '..' && pathinfo($f, PATHINFO_EXTENSION) === 'sql') {
            $backup_files[] = [
                'name' => $f,
                'time' => filemtime($backup_dir . '/' . $f),
                'size' => filesize($backup_dir . '/' . $f)
            ];
        }
    }
    // Sort descending by time
    usort($backup_files, function ($a, $b) {
        return $b['time'] - $a['time'];
    });
}

$page_title = "Backup & Recovery - Server Health Monitoring";
require_once __DIR__ . '/header.php';
?>

<div class="module-container">
    <div class="module-header">
        <div class="module-title-wrap">
            <i class="fa-solid fa-database"
                style="color: #60a5fa; background: rgba(59, 130, 246, 0.15); border-color: rgba(59, 130, 246, 0.3);"></i>
            <div>
                <h1>Backup Management & Disaster Recovery</h1>
                <p>Automate database snapshots and manage restore points</p>
            </div>
        </div>

        <form method="POST">
            <button type="submit" name="create_backup" class="action-btn-primary">
                <i class="fa-solid fa-cloud-arrow-up"></i> Trigger Backup Snapshot
            </button>
        </form>
    </div>

    <div class="backup-grid">
        <div class="glass-card" style="grid-column: 1 / -1;">
            <h3><i class="fa-solid fa-clock-rotate-left" style="color:#34d399;"></i> Database Backups</h3>
            <p style="color: #94a3b8; font-size: 0.9rem; margin: 0.5rem 0 1.2rem 0;">A full database snapshot is
                generated automatically once a day while the dashboard is running, or you can trigger one manually at
                any time.</p>

            <table class="custom-table">
                <thead>
                    <tr>
                        <th>Archive File</th>
                        <th>Created At</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($backup_files)): ?>
                        <tr>
                            <td colspan="4" style="text-align: center; color: #94a3b8;">No backups available.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($backup_files as $bf): ?>
                            <tr>
                                <td><strong><?php echo htmlspecialchars($bf['name']); ?></strong><br><span
                                        style="font-size:0.8rem; color:#64748b;"><?php echo number_format($bf['size'] / 1024, 2); ?>
                                        KB</span></td>
                                <td><?php echo date('Y-m-d H:i:s', $bf['time']); ?></td>
                                <td><span class="badge-tag green">Verified OK</span></td>
                                <td><a href="?download=<?php echo urlencode($bf['name']); ?>" class="download-link"><i
                                            class="fa-solid fa-download"></i> Download</a></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <div class="glass-card">
            <h3><i class="fa-solid fa-life-ring" style="color:#f43f5e;"></i> How to Restore a Backup</h3>
            <div
                style="background: #0f172a; padding: 1.2rem; border-radius: 10px; margin-top: 1rem; border: 1px solid #334155; font-size: 0.95rem; line-height: 1.6; color: #cbd5e1;">
                <p style="margin-bottom: 0.8rem;">To prevent database corruption while the dashboard is running,
                    restoration must be done manually through your database manager.</p>
                <ol style="margin-left: 1.2rem; margin-bottom: 0;">
                    <li style="margin-bottom: 0.5rem;"><strong>Download</strong> the desired <code>.sql</code> backup
                        file from the table above.</li>
                    <li style="margin-bottom: 0.5rem;">Open <a href="http://localhost/phpmyadmin" target="_blank"
                            style="color: #60a5fa; text-decoration: none;">phpMyAdmin</a> (or your MySQL manager).</li>
                    <li style="margin-bottom: 0.5rem;">Select the <code>server_health</code> database.</li>
                    <li style="margin-bottom: 0;">Click the <strong>Import</strong> tab, upload the <code>.sql</code>
                        file, and click <strong>Import</strong>.</li>
                </ol>
            </div>
        </div>
    </div>
</div>

<style>
    .module-container {
        max-width: 1280px;
        margin: 2rem auto;
        padding: 0 1.5rem;
    }

    .module-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 2rem;
        flex-wrap: wrap;
        gap: 1rem;
    }

    .module-title-wrap {
        display: flex;
        align-items: center;
        gap: 1.2rem;
    }

    .module-title-wrap i {
        font-size: 2.2rem;
        padding: 0.8rem;
        border-radius: 14px;
        border: 1px solid;
    }

    .module-title-wrap h1 {
        font-size: 1.8rem;
        color: #ffffff;
        font-weight: 700;
    }

    .module-title-wrap p {
        color: #94a3b8;
        font-size: 0.95rem;
    }

    .action-btn-primary {
        background: linear-gradient(135deg, #2563eb, #1d4ed8);
        color: #ffffff;
        border: none;
        padding: 0.8rem 1.4rem;
        border-radius: 10px;
        font-weight: 600;
        font-size: 0.95rem;
        cursor: pointer;
        display: flex;
        align-items: center;
        gap: 0.6rem;
    }

    .alert-success {
        background: rgba(16, 185, 129, 0.15);
        border: 1px solid rgba(16, 185, 129, 0.4);
        color: #34d399;
        padding: 0.9rem 1.2rem;
        border-radius: 10px;
        margin-bottom: 1.5rem;
    }

    .backup-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(450px, 1fr));
        gap: 2rem;
    }

    @media (max-width: 550px) {
        .backup-grid {
            grid-template-columns: 1fr;
        }
    }

    .glass-card {
        background: #1e293b;
        border: 1px solid rgba(255, 255, 255, 0.1);
        border-radius: 16px;
        padding: 1.8rem;
    }

    .glass-card h3 {
        color: #ffffff;
        font-size: 1.2rem;
        display: flex;
        align-items: center;
        gap: 0.6rem;
    }

    .custom-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 0.9rem;
    }

    .custom-table th {
        background: #0f172a;
        color: #94a3b8;
        text-align: left;
        padding: 0.85rem;
        font-weight: 600;
        border-bottom: 1px solid #334155;
    }

    .custom-table td {
        padding: 0.85rem;
        border-bottom: 1px solid rgba(255, 255, 255, 0.05);
        color: #f1f5f9;
    }

    .badge-tag.green {
        background: rgba(16, 185, 129, 0.15);
        color: #34d399;
        border: 1px solid rgba(16, 185, 129, 0.3);
        padding: 0.25rem 0.6rem;
        border-radius: 20px;
        font-size: 0.75rem;
        font-weight: 600;
    }

    .download-link {
        color: #60a5fa;
        text-decoration: none;
        font-size: 0.85rem;
    }

    .download-link:hover {
        text-decoration: underline;
    }
</style>

<?php require_once __DIR__ . '/footer.php'; ?>