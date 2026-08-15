<?php
require_once __DIR__ . '/functions.php';

// Ensure user is logged in
if (!isset($_SESSION['user']) && !isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

// Resolve active user context
$current_user_id = isset($_SESSION['user_id']) ? (int)$_SESSION['user_id'] : (isset($_SESSION['user']) ? (int)$_SESSION['user'] : 0);
$is_admin = isset($_SESSION['role']) && $_SESSION['role'] === 'admin';

if (!$is_admin && $current_user_id <= 0) {
    header('Location: login.php');
    exit;
}

// Backfill existing unlinked logs where description contains user email
try {
    $pdo->exec("UPDATE security_logs s 
                JOIN users u ON s.description LIKE CONCAT('%', u.email, '%') 
                SET s.user_id = u.id 
                WHERE s.user_id IS NULL");
} catch (\PDOException $e) {
    // Ignore if backfill fails
}

// Handle Filters
$event_type_filter = isset($_GET['event_type']) ? trim($_GET['event_type']) : '';
$user_id_filter = ($is_admin && isset($_GET['user_id']) && $_GET['user_id'] !== '') ? (int)$_GET['user_id'] : 0;

// Pagination logic
$limit = isset($_GET['limit']) ? (int)$_GET['limit'] : 15;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
if ($page < 1) $page = 1;
$offset = ($page - 1) * $limit;

// Base query conditions
$where_clause = "";
$params = [];
$conditions = [];

// Access rule: Regular user sees ONLY their own logs (where user_id matches their ID). Admin sees all or filtered user.
if (!$is_admin) {
    $conditions[] = "s.user_id = :current_user_id";
    $params[':current_user_id'] = $current_user_id;
} else if ($user_id_filter > 0) {
    $conditions[] = "s.user_id = :filter_user_id";
    $params[':filter_user_id'] = $user_id_filter;
}

if (!empty($event_type_filter)) {
    $conditions[] = "s.event_type = :event_type";
    $params[':event_type'] = $event_type_filter;
}

if (count($conditions) > 0) {
    $where_clause = "WHERE " . implode(" AND ", $conditions);
}

// Count total matching logs
$count_sql = "SELECT COUNT(*) FROM security_logs s $where_clause";
$total_stmt = $pdo->prepare($count_sql);
foreach ($params as $key => $val) {
    $total_stmt->bindValue($key, $val);
}
$total_stmt->execute();
$total_logs = (int)$total_stmt->fetchColumn();
$total_pages = $total_logs > 0 ? ceil($total_logs / $limit) : 1;

// Fetch Security Logs from DB with User Email
$sql = "SELECT s.*, u.email as user_email, u.fullName as user_fullname 
        FROM security_logs s 
        LEFT JOIN users u ON s.user_id = u.id 
        $where_clause 
        ORDER BY s.id DESC 
        LIMIT :limit OFFSET :offset";

$stmt = $pdo->prepare($sql);
foreach ($params as $key => $val) {
    $stmt->bindValue($key, $val);
}
$stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();
$logs = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Fetch distinct event types for the filter dropdown
$types_sql = "SELECT DISTINCT event_type FROM security_logs ";
if (!$is_admin) {
    $types_sql .= "WHERE user_id = :current_user_id ";
} elseif ($user_id_filter > 0) {
    $types_sql .= "WHERE user_id = :filter_user_id ";
}
$types_sql .= "ORDER BY event_type ASC";

$types_stmt = $pdo->prepare($types_sql);
if (!$is_admin) {
    $types_stmt->bindValue(':current_user_id', $current_user_id, PDO::PARAM_INT);
} elseif ($user_id_filter > 0) {
    $types_stmt->bindValue(':filter_user_id', $user_id_filter, PDO::PARAM_INT);
}
$types_stmt->execute();
$event_types = $types_stmt->fetchAll(PDO::FETCH_COLUMN);

// If admin, fetch all users for the user filter dropdown
$all_users = [];
if ($is_admin) {
    $u_stmt = $pdo->query("SELECT id, email, fullName FROM users ORDER BY fullName ASC");
    $all_users = $u_stmt->fetchAll(PDO::FETCH_ASSOC);
}

// Badge color helper
function get_badge_class($event_type) {
    $type = strtolower($event_type);
    if (strpos($type, 'failed') !== false || strpos($type, 'error') !== false) {
        return 'red';
    } elseif (strpos($type, 'login complete') !== false || strpos($type, 'verified') !== false || strpos($type, 'complete') !== false) {
        return 'green';
    } elseif (strpos($type, 'password') !== false || strpos($type, 'reset') !== false) {
        return 'yellow';
    } elseif (strpos($type, 'otp') !== false || strpos($type, 'email') !== false) {
        return 'purple';
    }
    return 'blue';
}

$page_title = $is_admin ? "Security & Audit Logs - Server Health Monitoring" : "My Security Logs - Server Health Monitoring";
require_once __DIR__ . '/header.php';
?>

<div class="module-container">
    <div class="module-header">
        <div class="module-title-wrap">
            <i class="fa-solid fa-shield-halved" style="color: #34d399; background: rgba(16, 185, 129, 0.15); border-color: rgba(16, 185, 129, 0.3);"></i>
            <div>
                <h1><?php echo $is_admin ? "Security & Audit Event Logs" : "My Security & Audit Logs"; ?></h1>
                <p><?php echo $is_admin ? "Centralized security audit history, authentication events, and IP logs" : "Your personal security audit history, authentication events, and activity logs (User ID: #" . $current_user_id . ")"; ?></p>
            </div>
        </div>
    </div>

    <div class="glass-card">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem; flex-wrap: wrap; gap: 1rem;">
            <h3 style="color: #f1f5f9; font-size: 1.2rem; margin: 0;">
                <i class="fa-solid fa-list-check" style="color: #38bdf8; margin-right: 0.5rem;"></i> 
                <?php echo $is_admin ? "System Audit Trajectory" : "Personal Audit Trajectory"; ?> (<?php echo $total_logs; ?>)
            </h3>

            <!-- Filters -->
            <form method="GET" action="security_logs.php" style="display: flex; gap: 0.5rem; align-items: center; flex-wrap: wrap;">
                <?php if ($is_admin): ?>
                    <select name="user_id" class="form-input" style="width: auto; padding: 0.5rem; font-size: 0.85rem;" onchange="this.form.submit()">
                        <option value="">All Users</option>
                        <?php foreach ($all_users as $u): ?>
                            <option value="<?php echo $u['id']; ?>" <?php if ($user_id_filter === (int)$u['id']) echo 'selected'; ?>>
                                <?php echo htmlspecialchars($u['fullName'] . ' (' . $u['email'] . ')'); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                <?php endif; ?>

                <select name="event_type" class="form-input" style="width: auto; padding: 0.5rem; font-size: 0.85rem;" onchange="this.form.submit()">
                    <option value="">All Event Types</option>
                    <?php foreach ($event_types as $type): ?>
                        <option value="<?php echo htmlspecialchars($type); ?>" <?php if ($event_type_filter === $type) echo 'selected'; ?>>
                            <?php echo htmlspecialchars($type); ?>
                        </option>
                    <?php endforeach; ?>
                </select>

                <?php if (!empty($event_type_filter) || $user_id_filter > 0): ?>
                    <a href="security_logs.php" class="clear-filter-btn" title="Clear Filters"><i class="fa-solid fa-xmark"></i></a>
                <?php endif; ?>
            </form>
        </div>
        
        <div class="table-responsive" style="margin-top: 1.2rem;">
            <table class="custom-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Event Type</th>
                        <th>Description</th>
                        <th>User</th>
                        <th>IP Address</th>
                        <th>Timestamp</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($logs) > 0): ?>
                        <?php foreach ($logs as $log): ?>
                            <?php $badge_cls = get_badge_class($log['event_type']); ?>
                            <tr>
                                <td>#<?php echo $log['id']; ?></td>
                                <td>
                                    <span class="badge-tag <?php echo $badge_cls; ?>" title="<?php echo htmlspecialchars($log['event_type']); ?>">
                                        <?php echo htmlspecialchars($log['event_type']); ?>
                                    </span>
                                </td>
                                <td><?php echo htmlspecialchars($log['description']); ?></td>
                                <td>
                                    <?php if ($log['user_email']): ?>
                                        <span title="User ID: #<?php echo $log['user_id']; ?>">
                                            <?php echo htmlspecialchars($log['user_fullname'] ?: $log['user_email']); ?>
                                        </span>
                                    <?php else: ?>
                                        <span style="color:#94a3b8;">System</span>
                                    <?php endif; ?>
                                </td>
                                <td><code><?php echo htmlspecialchars($log['ip_address'] ?? '127.0.0.1'); ?></code></td>
                                <td><small style="color:#94a3b8;"><?php echo date('Y-m-d h:i:s A', strtotime($log['created_at'])); ?></small></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr><td colspan="6" style="text-align: center; color: #64748b; padding: 2rem;">No security logs recorded for this view.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
        
        <!-- Pagination Component -->
        <?php include __DIR__ . '/components/pagination.php'; ?>
    </div>
</div>

<style>
.module-container { max-width: 1280px; margin: 2rem auto; padding: 0 1.5rem; }
.module-header { margin-bottom: 2rem; }
.module-title-wrap { display: flex; align-items: center; gap: 1.2rem; }
.module-title-wrap i { font-size: 2.2rem; padding: 0.8rem; border-radius: 14px; border: 1px solid; }
.module-title-wrap h1 { font-size: 1.8rem; color: #ffffff; font-weight: 700; }
.module-title-wrap p { color: #94a3b8; font-size: 0.95rem; }

.glass-card { background: #1e293b; border: 1px solid rgba(255, 255, 255, 0.1); border-radius: 16px; padding: 1.8rem; }
.glass-card h3 { color: #ffffff; font-size: 1.2rem; display: flex; align-items: center; gap: 0.6rem; }

.custom-table { width: 100%; border-collapse: collapse; font-size: 0.9rem; white-space: nowrap; }
.custom-table th { background: #0f172a; color: #94a3b8; text-align: left; padding: 0.85rem; font-weight: 600; border-bottom: 1px solid #334155; }
.custom-table td { padding: 0.85rem; border-bottom: 1px solid rgba(255, 255, 255, 0.05); color: #f1f5f9; }

.table-responsive { overflow-x: auto; width: 100%; -webkit-overflow-scrolling: touch; margin-bottom: 0.5rem; padding-bottom: 0.5rem; }
.table-responsive::-webkit-scrollbar { height: 6px; }
.table-responsive::-webkit-scrollbar-track { background: #0f172a; border-radius: 4px; }
.table-responsive::-webkit-scrollbar-thumb { background: #475569; border-radius: 4px; }
.table-responsive::-webkit-scrollbar-thumb:hover { background: #64748b; }

.badge-tag { padding: 0.3rem 0.6rem; border-radius: 20px; font-size: 0.75rem; font-weight: 600; white-space: nowrap; display: inline-block; vertical-align: middle; text-align: center; }
.badge-tag.blue { background: rgba(59, 130, 246, 0.15); color: #60a5fa; border: 1px solid rgba(59, 130, 246, 0.3); }
.badge-tag.green { background: rgba(16, 185, 129, 0.15); color: #34d399; border: 1px solid rgba(16, 185, 129, 0.3); }
.badge-tag.red { background: rgba(239, 68, 68, 0.15); color: #f87171; border: 1px solid rgba(239, 68, 68, 0.3); }
.badge-tag.yellow { background: rgba(245, 158, 11, 0.15); color: #fbbf24; border: 1px solid rgba(245, 158, 11, 0.3); }
.badge-tag.purple { background: rgba(168, 85, 247, 0.15); color: #c084fc; border: 1px solid rgba(168, 85, 247, 0.3); }

.form-input { background: #0f172a; border: 1px solid #334155; border-radius: 8px; color: #ffffff; outline: none; }
.clear-filter-btn { background: rgba(239, 68, 68, 0.15); color: #ef4444; border: 1px solid rgba(239, 68, 68, 0.3); padding: 0; border-radius: 8px; text-decoration: none; display: inline-flex; align-items: center; justify-content: center; width: 34px; height: 34px; transition: all 0.2s ease; }
.clear-filter-btn:hover { background: rgba(239, 68, 68, 0.25); border-color: rgba(239, 68, 68, 0.5); }

</style>

<?php require_once __DIR__ . '/footer.php'; ?>
