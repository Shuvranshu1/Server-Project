<?php
require_once __DIR__ . '/functions.php';

// Ensure user is logged in
if (!isset($_SESSION['user']) && !isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$success_msg = $_SESSION['success_msg'] ?? '';
$error_msg = $_SESSION['error_msg'] ?? '';
unset($_SESSION['success_msg'], $_SESSION['error_msg']);

// Handle Add Alert
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_alert'])) {
    $metric_name = trim($_POST['metric_name'] ?? '');
    $threshold_value = floatval($_POST['threshold_value'] ?? 0);
    $alert_type = 'critical';
    $alert_message = "Alert: $metric_name exceeded threshold of $threshold_value";

    if (!empty($metric_name) && $threshold_value >= 1 && $threshold_value <= 100) {
        // Check for duplicate metric target
        $check_stmt = $pdo->prepare("SELECT COUNT(*) FROM alert_thresholds WHERE metric_name = ?");
        $check_stmt->execute([$metric_name]);
        if ($check_stmt->fetchColumn() > 0) {
            $_SESSION['error_msg'] = "An alert threshold for '$metric_name' already exists.";
        } else {
            $stmt = $pdo->prepare("INSERT INTO alert_thresholds (metric_name, threshold_value, alert_type, alert_message) VALUES (?, ?, ?, ?)");
            $stmt->execute([$metric_name, $threshold_value, $alert_type, $alert_message]);
            $_SESSION['success_msg'] = "Threshold alert added successfully.";
            unset($_SESSION['sent_alert_ids']);
            unset($_SESSION['notifications_cleared']);
            header('Location: real_time_alerts.php');
            exit;
        }
    } else {
        $_SESSION['error_msg'] = "Please provide a valid metric name and a threshold value between 1 and 100.";
    }
    header('Location: real_time_alerts.php');
    exit;
}

// Handle Single Delete Alert
if (isset($_GET['delete_id'])) {
    $delete_id = intval($_GET['delete_id']);
    $stmt = $pdo->prepare("DELETE FROM alert_thresholds WHERE id = ?");
    $stmt->execute([$delete_id]);
    $_SESSION['success_msg'] = "Alert threshold deleted successfully.";
    unset($_SESSION['sent_alert_ids']);
    header('Location: real_time_alerts.php');
    exit;
}

// Handle Bulk Delete Selected
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_selected'])) {
    $selected_ids = $_POST['selected_ids'] ?? [];
    if (!empty($selected_ids) && is_array($selected_ids)) {
        $ids = array_map('intval', $selected_ids);
        $placeholders = implode(',', array_fill(0, count($ids), '?'));
        $stmt = $pdo->prepare("DELETE FROM alert_thresholds WHERE id IN ($placeholders)");
        $stmt->execute($ids);
        $count = count($ids);
        $_SESSION['success_msg'] = "$count selected alert threshold(s) deleted successfully.";
        unset($_SESSION['sent_alert_ids']);
    } else {
        $_SESSION['error_msg'] = "Please select at least one alert threshold to delete.";
    }
    header('Location: real_time_alerts.php');
    exit;
}

// Handle Delete All
if (($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_all'])) || isset($_GET['delete_all'])) {
    $pdo->exec("DELETE FROM alert_thresholds");
    $_SESSION['success_msg'] = "All alert thresholds deleted successfully.";
    unset($_SESSION['sent_alert_ids']);
    header('Location: real_time_alerts.php');
    exit;
}

// Fetch Alerts List
$stmt = $pdo->query("SELECT * FROM alert_thresholds ORDER BY id DESC");
$alerts_list = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Simulated / Real-Time Metrics Comparison
$current_cpu = rand(25, 82);
$current_ram = rand(45, 88);
$current_disk = rand(30, 65);

$page_title = "Real-Time Alerts - Server Health Monitoring";
require_once __DIR__ . '/header.php';
?>

<div class="module-container">
    <div class="module-header">
        <div class="module-title-wrap">
            <i class="fa-solid fa-bell"
                style="color: #f59e0b; background: rgba(245, 158, 11, 0.15); border-color: rgba(245, 158, 11, 0.3);"></i>
            <div>
                <h1>Real-Time Alerts & Thresholds</h1>
                <p>Configure metric triggers and monitor active downtime warnings</p>
            </div>
        </div>
    </div>

    <!-- Top-Right Floating Toast Notification (Auto-dismisses in 3 seconds) -->
    <div id="toastContainer" class="toast-container">
        <?php if (!empty($success_msg)): ?>
            <div class="toast-popup toast-success" id="toastMsg">
                <div class="toast-content">
                    <i class="fa-solid fa-circle-check toast-icon"></i>
                    <span><?php echo htmlspecialchars($success_msg); ?></span>
                </div>
                <button class="toast-close" onclick="closeToast()">&times;</button>
            </div>
        <?php endif; ?>

        <?php if (!empty($error_msg)): ?>
            <div class="toast-popup toast-danger" id="toastMsg">
                <div class="toast-content">
                    <i class="fa-solid fa-triangle-exclamation toast-icon"></i>
                    <span><?php echo htmlspecialchars($error_msg); ?></span>
                </div>
                <button class="toast-close" onclick="closeToast()">&times;</button>
            </div>
        <?php endif; ?>
    </div>

    <div class="alerts-grid">
        <!-- Add Alert Card -->
        <div class="glass-card">
            <h3><i class="fa-solid fa-plus-circle" style="color:#60a5fa;"></i> Add Metric Alert Threshold</h3>

            <form method="POST" action="real_time_alerts.php" style="margin-top: 1.2rem;" onsubmit="if(window.sseSource) window.sseSource.close(); this.querySelector('.submit-btn').disabled = true; this.querySelector('.submit-btn').innerHTML = '<i class=\'fa-solid fa-spinner fa-spin\'></i> Processing...';">
                <div class="form-group">
                    <label for="metric_name">Metric Target<span class="req-star">*</span></label>
                    <select name="metric_name" id="metric_name" class="form-input" required>
                        <option value="CPU Load">CPU Load (%)</option>
                        <option value="Memory Usage">Memory Usage (%)</option>
                        <option value="Disk Usage">Disk Usage (%)</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="threshold_value">Threshold Cutoff Limit<span class="req-star">*</span></label>
                    <input type="number" step="0.1" name="threshold_value" id="threshold_value" class="form-input"
                        placeholder="e.g. 75" required min="1" max="100" value="1">
                </div>


                <input type="hidden" name="add_alert" value="1">
                <button type="submit" class="submit-btn" style="margin-top: 1rem;">
                    <i class="fa-solid fa-bell"></i> Save Alert Threshold
                </button>
            </form>
        </div>

        <!-- Configured Alerts List -->
        <div class="glass-card">
            <div class="card-header-flex">
                <h3><i class="fa-solid fa-list-check" style="color:#34d399;"></i> Configured Threshold Rules</h3>

                <?php if (count($alerts_list) > 0): ?>
                    <div class="bulk-actions-wrap">
                        <button type="submit" form="bulkDeleteForm" name="delete_selected" class="btn-bulk-delete"
                            onclick="return confirmBulkDelete()">
                            <i class="fa-solid fa-trash-can"></i> Delete Selected (<span id="selectedCount">0</span>)
                        </button>
                        <a href="real_time_alerts.php?delete_all=1" class="btn-delete-all"
                            onclick="return confirm('Are you sure you want to delete ALL alert thresholds?')">
                            <i class="fa-solid fa-dumpster"></i> Delete All
                        </a>
                    </div>
                <?php endif; ?>
            </div>

            <form id="bulkDeleteForm" method="POST" action="real_time_alerts.php" onsubmit="if(window.sseSource) window.sseSource.close();">
                <div class="table-responsive" style="margin-top: 1.2rem;">
                    <table class="custom-table">
                        <thead>
                            <tr>
                                <th style="width: 40px; text-align: center;">
                                    <input type="checkbox" id="selectAll" class="custom-checkbox"
                                        onclick="toggleSelectAll(this)" title="Select / Deselect All">
                                </th>
                                <th>Metric Target</th>
                                <th>Threshold</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (count($alerts_list) > 0): ?>
                                <?php foreach ($alerts_list as $alert): ?>
                                    <tr>
                                        <td style="text-align: center;">
                                            <input type="checkbox" name="selected_ids[]" value="<?php echo $alert['id']; ?>"
                                                class="alert-chk custom-checkbox" onclick="updateSelectedCount()">
                                        </td>
                                        <td><strong><?php echo htmlspecialchars($alert['metric_name']); ?></strong></td>
                                        <td><?php echo htmlspecialchars($alert['threshold_value']); ?>%</td>
                                        <td>
                                            <a href="real_time_alerts.php?delete_id=<?php echo $alert['id']; ?>"
                                                class="delete-btn" onclick="return confirm('Delete this alert threshold?')">
                                                <i class="fa-solid fa-trash"></i> Delete
                                            </a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="4" style="text-align: center; color: #64748b;">No configured alerts found.
                                        Add one on the left.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </form>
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
        margin-bottom: 2rem;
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

    .alert {
        padding: 0.9rem 1.2rem;
        border-radius: 10px;
        margin-bottom: 1.5rem;
        font-size: 0.9rem;
        display: flex;
        align-items: center;
        gap: 0.8rem;
    }

    .alert-danger {
        background: rgba(239, 68, 68, 0.15);
        border: 1px solid rgba(239, 68, 68, 0.4);
        color: #f87171;
    }

    .alert-success {
        background: rgba(16, 185, 129, 0.15);
        border: 1px solid rgba(16, 185, 129, 0.4);
        color: #34d399;
    }

    .alerts-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(450px, 1fr));
        gap: 2rem;
    }

    @media (max-width: 550px) {
        .alerts-grid {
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

    .card-header-flex {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 0.8rem;
    }

    .bulk-actions-wrap {
        display: flex;
        align-items: center;
        gap: 0.6rem;
    }

    .btn-bulk-delete {
        background: rgba(239, 68, 68, 0.15);
        color: #f87171;
        border: 1px solid rgba(239, 68, 68, 0.35);
        padding: 0.45rem 0.85rem;
        border-radius: 8px;
        font-size: 0.82rem;
        font-weight: 600;
        cursor: pointer;
        display: flex;
        align-items: center;
        gap: 0.4rem;
        transition: all 0.2s ease;
    }

    .btn-bulk-delete:hover {
        background: rgba(239, 68, 68, 0.25);
        border-color: #ef4444;
    }

    .btn-delete-all {
        background: rgba(220, 38, 38, 0.25);
        color: #fca5a5;
        border: 1px solid rgba(239, 68, 68, 0.5);
        padding: 0.45rem 0.85rem;
        border-radius: 8px;
        font-size: 0.82rem;
        font-weight: 600;
        text-decoration: none;
        display: flex;
        align-items: center;
        gap: 0.4rem;
        transition: all 0.2s ease;
    }

    .btn-delete-all:hover {
        background: #dc2626;
        color: #ffffff;
    }

    .custom-checkbox {
        width: 17px;
        height: 17px;
        accent-color: #3b82f6;
        cursor: pointer;
        vertical-align: middle;
    }

    .form-group {
        margin-bottom: 1.2rem;
    }

    .form-group label {
        display: block;
        font-size: 0.88rem;
        color: #cbd5e1;
        margin-bottom: 0.4rem;
    }

    .form-input {
        width: 100%;
        background: #0f172a;
        border: 1px solid #334155;
        border-radius: 10px;
        padding: 0.75rem 1rem;
        color: #ffffff;
        font-size: 0.95rem;
        outline: none;
    }

    .submit-btn {
        width: 100%;
        background: linear-gradient(135deg, #2563eb, #1d4ed8);
        color: #ffffff;
        border: none;
        border-radius: 10px;
        padding: 0.85rem;
        font-weight: 600;
        cursor: pointer;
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

    .badge-tag {
        padding: 0.25rem 0.6rem;
        border-radius: 20px;
        font-size: 0.75rem;
        font-weight: 600;
    }

    .badge-tag.amber {
        background: rgba(245, 158, 11, 0.15);
        color: #fbbf24;
        border: 1px solid rgba(245, 158, 11, 0.3);
    }

    .badge-tag.red {
        background: rgba(239, 68, 68, 0.15);
        color: #f87171;
        border: 1px solid rgba(239, 68, 68, 0.3);
    }

    .badge-tag.green {
        background: rgba(16, 185, 129, 0.15);
        color: #34d399;
        border: 1px solid rgba(16, 185, 129, 0.3);
    }

    .delete-btn {
        color: #f87171;
        text-decoration: none;
        font-size: 0.85rem;
    }

    .delete-btn:hover {
        text-decoration: underline;
    }

    /* Top-Right Toast Popup Notification Styles */
    .toast-container {
        position: fixed;
        top: 80px;
        right: 25px;
        z-index: 99999;
        display: flex;
        flex-direction: column;
        gap: 0.75rem;
        pointer-events: none;
    }

    .toast-popup {
        pointer-events: auto;
        min-width: 320px;
        max-width: 450px;
        background: #1e293b;
        border-radius: 12px;
        padding: 1rem 1.25rem;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.5);
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 1rem;
        color: #ffffff;
        font-size: 0.92rem;
        font-weight: 500;
        border: 1px solid rgba(255, 255, 255, 0.1);
        transform: translateX(120%);
        opacity: 0;
        transition: transform 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275), opacity 0.4s ease;
    }

    .toast-popup.show {
        transform: translateX(0);
        opacity: 1;
    }

    .toast-popup.toast-success {
        border-left: 4px solid #10b981;
        background: linear-gradient(135deg, #1e293b, #0f172a);
    }

    .toast-popup.toast-success .toast-icon {
        color: #34d399;
        font-size: 1.3rem;
    }

    .toast-popup.toast-danger {
        border-left: 4px solid #ef4444;
        background: linear-gradient(135deg, #1e293b, #0f172a);
    }

    .toast-popup.toast-danger .toast-icon {
        color: #f87171;
        font-size: 1.3rem;
    }

    .toast-content {
        display: flex;
        align-items: center;
        gap: 0.75rem;
    }

    .toast-close {
        background: transparent;
        border: none;
        color: #94a3b8;
        font-size: 1.3rem;
        cursor: pointer;
        line-height: 1;
        padding: 0 0.2rem;
        transition: color 0.2s;
    }

    .toast-close:hover {
        color: #ffffff;
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const toast = document.getElementById('toastMsg');
        if (toast) {
            setTimeout(() => toast.classList.add('show'), 100);
            setTimeout(() => {
                closeToast();
            }, 3100);
        }
    });

    function closeToast() {
        const toast = document.getElementById('toastMsg');
        if (toast) {
            toast.classList.remove('show');
            setTimeout(() => toast.remove(), 400);
        }
    }

    function toggleSelectAll(master) {
        const checkboxes = document.querySelectorAll('.alert-chk');
        checkboxes.forEach(chk => chk.checked = master.checked);
        updateSelectedCount();
    }

    function updateSelectedCount() {
        const selected = document.querySelectorAll('.alert-chk:checked');
        const countSpan = document.getElementById('selectedCount');
        if (countSpan) {
            countSpan.textContent = selected.length;
        }

        const master = document.getElementById('selectAll');
        const allCheckboxes = document.querySelectorAll('.alert-chk');
        if (master && allCheckboxes.length > 0) {
            master.checked = (selected.length === allCheckboxes.length);
        }
    }

    function confirmBulkDelete() {
        const selected = document.querySelectorAll('.alert-chk:checked');
        if (selected.length === 0) {
            alert('Please select at least one alert threshold to delete.');
            return false;
        }
        return confirm(`Are you sure you want to delete ${selected.length} selected alert threshold(s)?`);
    }
</script>

<?php require_once __DIR__ . '/footer.php'; ?>