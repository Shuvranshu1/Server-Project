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

// Handle Add Vlog POST
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'add_vlog') {
    $title = trim($_POST['title']);
    $slug = trim($_POST['slug']);
    $category = trim($_POST['category']);
    $excerpt = trim($_POST['excerpt']);
    $content = trim($_POST['content']);
    $author = $_SESSION['user_id'] ?? $_SESSION['user'];

    if (empty($title) || empty($slug) || empty($content)) {
        $_SESSION['error_msg'] = "Title, slug, and content are required.";
        header('Location: manage_vlogs.php');
        exit;
    } else {
        $stmt = $pdo->prepare("INSERT INTO vlogs (title, slug, category, excerpt, content, author) VALUES (?, ?, ?, ?, ?, ?)");
        if ($stmt->execute([$title, $slug, $category, $excerpt, $content, $author])) {
            $_SESSION['success_msg'] = "Vlog created successfully.";
            header('Location: manage_vlogs.php');
            exit;
        } else {
            $_SESSION['error_msg'] = "Failed to create vlog.";
            header('Location: manage_vlogs.php');
            exit;
        }
    }
}

// Pagination logic
$limit = isset($_GET['limit']) ? (int)$_GET['limit'] : 10;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
if ($page < 1) $page = 1;
$offset = ($page - 1) * $limit;

// Count total
$count_stmt = $pdo->prepare("SELECT COUNT(*) FROM vlogs");
$count_stmt->execute();
$total_vlogs = $count_stmt->fetchColumn();
$total_pages = $total_vlogs > 0 ? ceil($total_vlogs / $limit) : 1;

// Fetch vlogs with pagination
$stmt = $pdo->prepare("SELECT id, title, slug, category, author, created_at FROM vlogs ORDER BY id DESC LIMIT ? OFFSET ?");
$stmt->bindValue(1, $limit, PDO::PARAM_INT);
$stmt->bindValue(2, $offset, PDO::PARAM_INT);
$stmt->execute();
$vlogs = $stmt->fetchAll(PDO::FETCH_ASSOC);

$page_title = "Manage Vlogs - Server Health";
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

    .badge-tag {
        background: rgba(56, 189, 248, 0.15); color: #38bdf8; border: 1px solid rgba(56,189,248,0.3);
        padding: 0.3rem 0.8rem; border-radius: 20px; font-size: 0.8rem; font-weight: 600;
    }

    .btn-add {
        background: #38bdf8; color: #0f172a; padding: 0.6rem 1.2rem; border-radius: 8px; font-weight: 600;
        text-decoration: none; display: inline-flex; align-items: center; gap: 0.5rem; cursor: pointer; border: none;
        transition: background 0.3s;
    }
    .btn-add:hover { background: #0284c7; color: #fff; }

    /* Modal Styles */
    .modal-overlay {
        position: fixed; top: 0; left: 0; width: 100%; height: 100%;
        background: rgba(0, 0, 0, 0.6); backdrop-filter: blur(5px);
        display: none; justify-content: center; align-items: center; z-index: 2000;
    }
    .modal-overlay.active { display: flex; }
    .modal-content {
        background: #1e293b; border: 1px solid rgba(255,255,255,0.1); border-radius: 12px;
        width: 90%; max-width: 600px; padding: 2rem;
    }
    .modal-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem; }
    .modal-header h2 { font-size: 1.5rem; color: #f1f5f9; margin: 0; }
    .btn-close { background: none; border: none; color: #94a3b8; font-size: 1.5rem; cursor: pointer; }
    .btn-close:hover { color: #f1f5f9; }
    
    .form-group { margin-bottom: 1.2rem; }
    .form-group label { display: block; margin-bottom: 0.5rem; color: #e2e8f0; font-weight: 500; font-size: 0.9rem; }
    .form-control {
        width: 100%; padding: 0.8rem 1rem; border-radius: 8px;
        background: rgba(15, 23, 42, 0.6); border: 1px solid rgba(255, 255, 255, 0.1);
        color: #f1f5f9; font-size: 0.95rem; transition: border-color 0.3s;
    }
    .form-control:focus { outline: none; border-color: #38bdf8; }
    
    .modal-actions { display: flex; justify-content: flex-end; gap: 1rem; margin-top: 2rem; }
    .btn-cancel { background: rgba(255,255,255,0.1); color: #e2e8f0; padding: 0.6rem 1.2rem; border-radius: 8px; border: none; cursor: pointer; }
    .btn-save { background: #3b82f6; color: white; padding: 0.6rem 1.2rem; border-radius: 8px; border: none; cursor: pointer; }
    
    .alert { padding: 1rem; border-radius: 8px; margin-bottom: 1.5rem; }
    .alert-success { background: rgba(16, 185, 129, 0.1); color: #10b981; border: 1px solid rgba(16, 185, 129, 0.2); }
    .alert-danger { background: rgba(244, 63, 94, 0.1); color: #f43f5e; border: 1px solid rgba(244, 63, 94, 0.2); }
</style>

<div class="page-container">
    <div class="page-header">
        <div>
            <h1>Manage Vlogs</h1>
            <p>View all published vlogs and articles.</p>
        </div>
        <button class="btn-add" onclick="openModal('addModal')"><i class="fa-solid fa-plus"></i> Add New Vlog</button>
    </div>

    <div class="glass-card">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem;">
            <h3 style="color: #f1f5f9; font-size: 1.2rem; margin: 0;"><i class="fa-solid fa-blog" style="color: #fbbf24; margin-right: 0.5rem;"></i> Published Vlogs (<?php echo $total_vlogs; ?>)</h3>
        </div>
        <div class="table-responsive">
            <table class="custom-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Vlog Details</th>
                    <th>Category</th>
                    <th>Published At</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($vlogs as $vlog): ?>
                    <tr>
                        <td style="color:#94a3b8;">#<?php echo $vlog['id']; ?></td>
                        <td>
                            <div style="font-weight: 600;"><?php echo htmlspecialchars($vlog['title']); ?></div>
                            <div style="font-size: 0.8rem; color: #94a3b8;">/vlog/<?php echo htmlspecialchars($vlog['slug']); ?></div>
                        </td>
                        <td>
                            <span class="badge-tag"><?php echo htmlspecialchars($vlog['category']); ?></span>
                        </td>
                        <td style="color:#94a3b8; font-size: 0.85rem;"><?php echo date('M j, Y h:i A', strtotime($vlog['created_at'])); ?></td>
                    </tr>
                <?php endforeach; ?>
                <?php if (empty($vlogs)): ?>
                    <tr><td colspan="4" style="text-align:center; padding: 3rem; color: #64748b;">No vlogs found.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
        </div>

    <!-- Pagination Component -->
    <?php include __DIR__ . '/components/pagination.php'; ?>

</div>

<!-- Add Modal -->
<div id="addModal" class="modal-overlay">
    <div class="modal-content">
        <div class="modal-header">
            <h2>Add New Vlog</h2>
            <button class="btn-close" onclick="closeModal('addModal')"><i class="fa-solid fa-xmark"></i></button>
        </div>
        <form action="manage_vlogs.php" method="POST">
            <input type="hidden" name="action" value="add_vlog">
            <div class="form-group">
                <label>Title</label>
                <input type="text" name="title" class="form-control" required placeholder="Vlog Title">
            </div>
            <div class="form-group">
                <label>Slug</label>
                <input type="text" name="slug" class="form-control" required placeholder="url-friendly-slug">
            </div>
            <div class="form-group">
                <label>Category</label>
                <input type="text" name="category" class="form-control" value="Server Monitoring">
            </div>
            <div class="form-group">
                <label>Excerpt</label>
                <textarea name="excerpt" class="form-control" rows="2" placeholder="Short description"></textarea>
            </div>
            <div class="form-group">
                <label>Content</label>
                <textarea name="content" class="form-control" rows="5" required placeholder="Vlog full content"></textarea>
            </div>
            <div class="modal-actions">
                <button type="button" class="btn-cancel" onclick="closeModal('addModal')">Cancel</button>
                <button type="submit" class="btn-save">Publish Vlog</button>
            </div>
        </form>
    </div>
</div>

<script>
    function openModal(id) {
        document.getElementById(id).classList.add('active');
    }
    function closeModal(id) {
        document.getElementById(id).classList.remove('active');
    }
</script>

<?php require_once __DIR__ . '/footer.php'; ?>
