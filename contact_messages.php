<?php
require_once __DIR__ . '/functions.php';

// Ensure user is logged in and is admin
if (!isset($_SESSION['user']) && !isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header('Location: dashboard.php');
    exit;
}

// Pagination logic
$limit = isset($_GET['limit']) ? (int)$_GET['limit'] : 10;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
if ($page < 1) $page = 1;
$offset = ($page - 1) * $limit;

// Count total
$count_stmt = $pdo->prepare("SELECT COUNT(*) FROM contact_messages");
$count_stmt->execute();
$total_messages = $count_stmt->fetchColumn();
$total_pages = $total_messages > 0 ? ceil($total_messages / $limit) : 1;

// Fetch messages with pagination
$stmt = $pdo->prepare("SELECT id, name, email, subject, message, created_at FROM contact_messages ORDER BY id DESC LIMIT ? OFFSET ?");
$stmt->bindValue(1, $limit, PDO::PARAM_INT);
$stmt->bindValue(2, $offset, PDO::PARAM_INT);
$stmt->execute();
$messages = $stmt->fetchAll(PDO::FETCH_ASSOC);

$page_title = "Contact Messages - Server Health";
require_once __DIR__ . '/header.php';
?>

<style>
    .page-container { padding: 2rem; max-width: 1400px; margin: 0 auto; }
    
    .page-header {
        display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;
    }
    .page-header h1 { font-size: 1.8rem; font-weight: 700; color: #f1f5f9; }
    .page-header p { color: #94a3b8; margin-top: 0.3rem; font-size: 0.95rem; }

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

    .message-snippet {
        color: #94a3b8;
        font-size: 0.85rem;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
        margin-top: 0.2rem;
    }
</style>

<div class="page-container">
    <div class="page-header">
        <div>
            <h1>Contact Messages</h1>
            <p>View submissions from the public contact form.</p>
        </div>
    </div>

    <div class="glass-card">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem;">
            <h3 style="color: #f1f5f9; font-size: 1.2rem; margin: 0;"><i class="fa-solid fa-envelope" style="color: #34d399; margin-right: 0.5rem;"></i> Received Messages (<?php echo $total_messages; ?>)</h3>
        </div>
        <div class="table-responsive">
            <table class="custom-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Sender</th>
                    <th>Subject & Message</th>
                    <th>Received At</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($messages as $msg): ?>
                    <tr>
                        <td style="color:#94a3b8; width: 80px;">#<?php echo $msg['id']; ?></td>
                        <td style="width: 250px;">
                            <div style="font-weight: 600; color: #e2e8f0;"><i class="fa-solid fa-user mr-1" style="color: #64748b;"></i> <?php echo htmlspecialchars($msg['name']); ?></div>
                            <div style="font-size: 0.8rem; color: #38bdf8; margin-top: 0.2rem;"><i class="fa-solid fa-envelope mr-1" style="color: #64748b;"></i> <?php echo htmlspecialchars($msg['email']); ?></div>
                        </td>
                        <td>
                            <div style="font-weight: 600; color: #f1f5f9;"><?php echo htmlspecialchars($msg['subject']); ?></div>
                            <div class="message-snippet"><?php echo htmlspecialchars($msg['message']); ?></div>
                        </td>
                        <td style="color:#94a3b8; font-size: 0.85rem; width: 150px;"><?php echo date('M j, Y H:i', strtotime($msg['created_at'])); ?></td>
                    </tr>
                <?php endforeach; ?>
                <?php if (empty($messages)): ?>
                    <tr><td colspan="4" style="text-align:center; padding: 3rem; color: #64748b;">No contact messages received yet.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
        </div>

    <!-- Pagination Component -->
    <?php include __DIR__ . '/components/pagination.php'; ?>

</div>

<?php require_once __DIR__ . '/footer.php'; ?>
