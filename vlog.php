<?php
$page_title = "Vlog & Technical Articles - Server Health Monitoring";
require_once __DIR__ . '/header.php';

$error = '';
$success = '';

// Backend POST handler for adding a new vlog post
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'add_vlog') {
    $title = trim($_POST['title'] ?? '');
    $category = trim($_POST['category'] ?? 'Performance & CPU');
    $author = trim($_POST['author'] ?? 'System Engineer');
    $excerpt = trim($_POST['excerpt'] ?? '');
    $content = trim($_POST['content'] ?? '');
    $image_url = trim($_POST['image_url'] ?? '');

    if (empty($title) || empty($excerpt) || empty($content)) {
        $error = "Title, Excerpt, and Article Content are mandatory fields.";
    } else {
        try {
            $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $title)));
            if (empty($image_url)) {
                $image_url = 'https://images.unsplash.com/photo-1558494949-ef010cbdcc31?w=600&auto=format&fit=crop&q=80';
            }

            $stmt = $pdo->prepare("INSERT INTO vlogs (title, slug, excerpt, content, category, author, image_url) VALUES (?, ?, ?, ?, ?, ?, ?)");
            $stmt->execute([$title, $slug, $excerpt, $content, $category, $author, $image_url]);

            log_security_event('New Vlog Article Published', 'Published article: ' . $title . ' by ' . $author);

            // Send notification to admin email
            $admin_email = "admin.servermonitoring@gmail.com";
            $mail_subj = "New Technical Vlog Published: " . $title;
            $mail_body = "
            <html>
            <head><style>body { font-family: sans-serif; background: #0f172a; color: #f8fafc; padding: 20px; }</style></head>
            <body>
              <h2 style='color:#60a5fa;'>New Vlog Article Added</h2>
              <p><strong>Title:</strong> " . htmlspecialchars($title) . "</p>
              <p><strong>Category:</strong> " . htmlspecialchars($category) . "</p>
              <p><strong>Author:</strong> " . htmlspecialchars($author) . "</p>
              <p><strong>Excerpt:</strong> " . htmlspecialchars($excerpt) . "</p>
              <div style='margin-top:20px; font-size:12px; color:#64748b;'>Server Health System &bull; admin.servermonitoring@gmail.com</div>
            </body>
            </html>";
            send_email_via_smtp($admin_email, $mail_subj, $mail_body);

            $success = "Technical Vlog article published successfully!";
        } catch (\Exception $e) {
            $error = "Failed to save vlog article: " . $e->getMessage();
        }
    }
}

// Backend DB query to fetch vlogs
$search = trim($_GET['search'] ?? '');
$category = trim($_GET['category'] ?? '');

$sql = "SELECT * FROM vlogs WHERE 1=1";
$params = [];

if (!empty($search)) {
    $sql .= " AND (title LIKE :search OR excerpt LIKE :search OR content LIKE :search OR category LIKE :search)";
    $params[':search'] = '%' . $search . '%';
}

if (!empty($category)) {
    $sql .= " AND category = :cat";
    $params[':cat'] = $category;
}

$sql .= " ORDER BY created_at DESC";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$vlogs = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Fetch categories for filter dropdown
$categories_stmt = $pdo->query("SELECT DISTINCT category FROM vlogs WHERE category IS NOT NULL AND category != ''");
$categories = $categories_stmt->fetchAll(PDO::FETCH_COLUMN);
?>

<div class="vlog-container">
    <div class="vlog-header">
        <span class="vlog-badge"><i class="fa-solid fa-video"></i> Engineering Blog & Vlogs</span>
        <h1>Server Health Insights & Real-World Problem Solving</h1>
        <p>Expert articles, infrastructure failure post-mortems, and proactive automated resolutions from our systems team.</p>
        
        <?php if (isset($_SESSION['user']) || isset($_SESSION['user_id'])): ?>
            <div style="margin-top: 1.5rem;">
                <button class="filter-btn" onclick="openAddVlogModal()"><i class="fa-solid fa-plus"></i> Create Technical Vlog</button>
            </div>
        <?php endif; ?>
    </div>

    <?php if (!empty($error)): ?>
        <div class="alert alert-danger" style="margin-bottom: 2rem;">
            <i class="fa-solid fa-triangle-exclamation"></i>
            <span><?php echo htmlspecialchars($error); ?></span>
        </div>
    <?php endif; ?>

    <?php if (!empty($success)): ?>
        <div class="alert alert-success" style="margin-bottom: 2rem;">
            <i class="fa-solid fa-circle-check"></i>
            <span><?php echo htmlspecialchars($success); ?></span>
        </div>
    <?php endif; ?>

    <!-- Search & Filter Bar -->
    <form action="vlog.php" method="GET" class="vlog-filter-bar">
        <div class="search-input-wrap">
            <i class="fa-solid fa-magnifying-glass"></i>
            <input type="text" name="search" placeholder="Search real-world issues, CPU, RAM, OOM..." value="<?php echo htmlspecialchars($search); ?>">
        </div>
        
        <select name="category" onchange="this.form.submit()">
            <option value="">All Technical Domains</option>
            <?php foreach ($categories as $cat): ?>
                <option value="<?php echo htmlspecialchars($cat); ?>" <?php echo ($category === $cat) ? 'selected' : ''; ?>>
                    <?php echo htmlspecialchars($cat); ?>
                </option>
            <?php endforeach; ?>
        </select>

        <button type="submit" class="filter-btn"><i class="fa-solid fa-filter"></i> Filter</button>
        <?php if (!empty($search) || !empty($category)): ?>
            <a href="vlog.php" class="clear-btn"><i class="fa-solid fa-xmark"></i> Clear</a>
        <?php endif; ?>
    </form>

    <!-- Vlog Grid -->
    <div class="vlog-grid">
        <?php if (empty($vlogs)): ?>
            <div class="no-results">
                <i class="fa-solid fa-newspaper" style="font-size: 3rem; color: #475569; margin-bottom: 1rem;"></i>
                <h3>No Technical Vlogs Found</h3>
                <p>Try adjusting your search criteria or domain filter.</p>
            </div>
        <?php else: ?>
            <?php foreach ($vlogs as $vlog): ?>
                <div class="vlog-card">
                    <div class="vlog-img-wrap">
                        <?php if (!empty($vlog['image_url'])): ?>
                            <img src="<?php echo htmlspecialchars($vlog['image_url']); ?>" alt="<?php echo htmlspecialchars($vlog['title']); ?>" loading="lazy">
                        <?php else: ?>
                            <div class="vlog-img-placeholder">
                                <i class="fa-solid fa-server"></i>
                            </div>
                        <?php endif; ?>
                        <span class="vlog-cat-tag"><?php echo htmlspecialchars($vlog['category']); ?></span>
                    </div>

                    <div class="vlog-body">
                        <div class="vlog-meta">
                            <span><i class="fa-regular fa-user"></i> <?php echo htmlspecialchars($vlog['author']); ?></span>
                            <span><i class="fa-regular fa-calendar"></i> <?php echo date('M d, Y', strtotime($vlog['created_at'])); ?></span>
                        </div>
                        <h3 class="vlog-title"><?php echo htmlspecialchars($vlog['title']); ?></h3>
                        <p class="vlog-excerpt"><?php echo htmlspecialchars($vlog['excerpt']); ?></p>

                        <button class="read-more-btn" onclick="openVlogModal(<?php echo htmlspecialchars(json_encode($vlog)); ?>)">
                            Read Solution Guide <i class="fa-solid fa-arrow-right"></i>
                        </button>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</div>

<!-- Vlog Detail Modal -->
<div class="vlog-modal" id="vlogModal">
    <div class="vlog-modal-content">
        <button class="modal-close" onclick="closeVlogModal()"><i class="fa-solid fa-xmark"></i></button>
        <span class="vlog-cat-tag" id="modalCat" style="position: static; display: inline-block; margin-bottom: 1rem;"></span>
        <h2 id="modalTitle" style="color: #ffffff; margin-bottom: 0.8rem; font-size: 1.6rem; line-height: 1.3;"></h2>
        <div class="vlog-meta" style="margin-bottom: 1.5rem;" id="modalMeta"></div>
        <div id="modalImgWrap" style="margin-bottom: 1.5rem; border-radius: 12px; overflow: hidden; max-height: 300px;"></div>
        <div id="modalContent" class="article-formatted-body" style="color: #cbd5e1; line-height: 1.7; font-size: 0.98rem;"></div>
    </div>
</div>

<!-- Add Vlog Modal -->
<div class="vlog-modal" id="addVlogModal">
    <div class="vlog-modal-content" style="max-width: 650px;">
        <button class="modal-close" onclick="closeAddVlogModal()"><i class="fa-solid fa-xmark"></i></button>
        <h2 style="color: #ffffff; margin-bottom: 1.2rem;"><i class="fa-solid fa-pen-to-square" style="color:#2563eb;"></i> Publish Technical Vlog</h2>
        
        <form action="vlog.php" method="POST">
            <input type="hidden" name="action" value="add_vlog">
            
            <div class="form-group" style="margin-bottom: 1rem;">
                <label style="color:#cbd5e1; font-size:0.9rem;">Article Title*</label>
                <input type="text" name="title" class="form-input-vlog" placeholder="e.g., Redis Connection Pool Exhaustion & Recovery" required>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; margin-bottom: 1rem;">
                <div class="form-group">
                    <label style="color:#cbd5e1; font-size:0.9rem;">Domain Category*</label>
                    <select name="category" class="form-input-vlog">
                        <option value="Performance & CPU">Performance & CPU</option>
                        <option value="RAM & Memory">RAM & Memory</option>
                        <option value="Storage & I/O">Storage & I/O</option>
                        <option value="Network & Security">Network & Security</option>
                        <option value="Security & TLS">Security & TLS</option>
                        <option value="Database Management">Database Management</option>
                    </select>
                </div>
                <div class="form-group">
                    <label style="color:#cbd5e1; font-size:0.9rem;">Author Name*</label>
                    <input type="text" name="author" class="form-input-vlog" value="Systems Engineer" required>
                </div>
            </div>

            <div class="form-group" style="margin-bottom: 1rem;">
                <label style="color:#cbd5e1; font-size:0.9rem;">Short Summary / Excerpt*</label>
                <input type="text" name="excerpt" class="form-input-vlog" placeholder="Brief summary of issue and solution..." required>
            </div>

            <div class="form-group" style="margin-bottom: 1rem;">
                <label style="color:#cbd5e1; font-size:0.9rem;">Cover Image URL (Optional)</label>
                <input type="url" name="image_url" class="form-input-vlog" placeholder="https://images.unsplash.com/...">
            </div>

            <div class="form-group" style="margin-bottom: 1.5rem;">
                <label style="color:#cbd5e1; font-size:0.9rem;">Detailed Article Content (HTML / Text)*</label>
                <textarea name="content" class="form-input-vlog" rows="7" placeholder="Include Problem Scenario, Root Cause Analysis, and System Solution..." required></textarea>
            </div>

            <button type="submit" class="filter-btn" style="width: 100%;"><i class="fa-solid fa-paper-plane"></i> Publish Article</button>
        </form>
    </div>
</div>

<style>
.vlog-container {
    max-width: 1240px;
    margin: 3rem auto;
    padding: 0 1.5rem;
}

.vlog-header {
    text-align: center;
    max-width: 750px;
    margin: 0 auto 3rem auto;
}

.vlog-badge {
    background: rgba(37, 99, 235, 0.15);
    color: #60a5fa;
    border: 1px solid rgba(37, 99, 235, 0.3);
    padding: 0.4rem 1rem;
    border-radius: 20px;
    font-size: 0.85rem;
    font-weight: 600;
    display: inline-block;
    margin-bottom: 1rem;
}

.vlog-header h1 {
    font-size: 2.3rem;
    color: #ffffff;
    font-weight: 700;
    line-height: 1.25;
}

.vlog-header p {
    color: #94a3b8;
    font-size: 1.05rem;
    margin-top: 0.8rem;
}

.vlog-filter-bar {
    display: flex;
    gap: 1rem;
    margin-bottom: 2.5rem;
    flex-wrap: wrap;
    background: #1e293b;
    padding: 1rem;
    border-radius: 12px;
    border: 1px solid rgba(255, 255, 255, 0.1);
}

.search-input-wrap {
    flex: 1;
    min-width: 250px;
    position: relative;
    display: flex;
    align-items: center;
}

.search-input-wrap i {
    position: absolute;
    left: 1rem;
    color: #64748b;
}

.search-input-wrap input {
    width: 100%;
    background: #0f172a;
    border: 1px solid #334155;
    border-radius: 8px;
    padding: 0.75rem 1rem 0.75rem 2.8rem;
    color: #ffffff;
    outline: none;
    font-size: 0.95rem;
}

.vlog-filter-bar select {
    background: #0f172a;
    border: 1px solid #334155;
    color: #ffffff;
    padding: 0.75rem 1.2rem;
    border-radius: 8px;
    outline: none;
    font-size: 0.95rem;
    cursor: pointer;
}

.filter-btn {
    background: #2563eb;
    color: #ffffff;
    border: none;
    padding: 0.75rem 1.5rem;
    border-radius: 8px;
    font-weight: 600;
    cursor: pointer;
    transition: background 0.2s;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 0.5rem;
}

.filter-btn:hover {
    background: #1d4ed8;
}

.clear-btn {
    background: rgba(239, 68, 68, 0.2);
    color: #f87171;
    border: 1px solid rgba(239, 68, 68, 0.3);
    padding: 0.75rem 1.2rem;
    border-radius: 8px;
    text-decoration: none;
    font-size: 0.9rem;
    display: flex;
    align-items: center;
    gap: 0.4rem;
}

.vlog-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(340px, 1fr));
    gap: 2rem;
}

.no-results {
    grid-column: 1 / -1;
    text-align: center;
    padding: 4rem 1rem;
    color: #94a3b8;
}

.vlog-card {
    background: #1e293b;
    border: 1px solid rgba(255, 255, 255, 0.08);
    border-radius: 14px;
    overflow: hidden;
    display: flex;
    flex-direction: column;
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.vlog-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 15px 30px rgba(0, 0, 0, 0.4);
    border-color: rgba(37, 99, 235, 0.4);
}

.vlog-img-wrap {
    height: 190px;
    position: relative;
    background: #0f172a;
    overflow: hidden;
}

.vlog-img-wrap img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.4s ease;
}

.vlog-card:hover .vlog-img-wrap img {
    transform: scale(1.06);
}

.vlog-img-placeholder {
    width: 100%;
    height: 100%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 3rem;
    color: #334155;
    background: linear-gradient(135deg, #0f172a, #1e293b);
}

.vlog-cat-tag {
    position: absolute;
    top: 1rem;
    left: 1rem;
    background: rgba(15, 23, 42, 0.85);
    backdrop-filter: blur(4px);
    color: #60a5fa;
    border: 1px solid rgba(96, 165, 250, 0.3);
    padding: 0.3rem 0.8rem;
    border-radius: 20px;
    font-size: 0.75rem;
    font-weight: 600;
}

.vlog-body {
    padding: 1.5rem;
    display: flex;
    flex-direction: column;
    flex: 1;
}

.vlog-meta {
    display: flex;
    gap: 1rem;
    color: #64748b;
    font-size: 0.82rem;
    margin-bottom: 0.8rem;
}

.vlog-title {
    color: #ffffff;
    font-size: 1.15rem;
    font-weight: 600;
    line-height: 1.4;
    margin-bottom: 0.6rem;
}

.vlog-excerpt {
    color: #94a3b8;
    font-size: 0.9rem;
    line-height: 1.6;
    margin-bottom: 1.5rem;
    flex: 1;
}

.read-more-btn {
    background: transparent;
    border: none;
    color: #60a5fa;
    font-weight: 600;
    font-size: 0.9rem;
    cursor: pointer;
    display: flex;
    align-items: center;
    gap: 0.5rem;
    align-self: flex-start;
    transition: gap 0.2s ease;
}

.read-more-btn:hover {
    gap: 0.8rem;
    color: #93c5fd;
}

/* Form inputs for vlog modal */
.form-input-vlog {
    width: 100%;
    background: #0f172a;
    border: 1px solid #334155;
    border-radius: 8px;
    padding: 0.7rem 0.9rem;
    color: #ffffff;
    outline: none;
    font-size: 0.9rem;
}

.form-input-vlog:focus {
    border-color: #2563eb;
}

.alert {
    padding: 0.9rem 1.2rem;
    border-radius: 8px;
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

/* Modal */
.vlog-modal {
    position: fixed;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: rgba(0, 0, 0, 0.82);
    backdrop-filter: blur(8px);
    display: none;
    align-items: center;
    justify-content: center;
    z-index: 2000;
    padding: 1rem;
}

.vlog-modal-content {
    background: #1e293b;
    border: 1px solid rgba(255, 255, 255, 0.12);
    width: 100%;
    max-width: 750px;
    max-height: 90vh;
    overflow-y: auto;
    border-radius: 16px;
    padding: 2.5rem;
    position: relative;
    box-shadow: 0 25px 50px rgba(0, 0, 0, 0.6);
}

.modal-close {
    position: absolute;
    top: 1.2rem;
    right: 1.2rem;
    background: #0f172a;
    border: 1px solid #334155;
    color: #ffffff;
    width: 36px;
    height: 36px;
    border-radius: 50%;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.1rem;
}

.article-formatted-body h3 {
    color: #60a5fa;
    font-size: 1.15rem;
    margin-top: 1.4rem;
    margin-bottom: 0.5rem;
    border-bottom: 1px solid rgba(255,255,255,0.08);
    padding-bottom: 0.3rem;
}

.article-formatted-body p {
    margin-bottom: 1rem;
    line-height: 1.65;
}

.article-formatted-body ul {
    margin: 0.8rem 0 1.2rem 1.4rem;
    color: #cbd5e1;
}

.article-formatted-body li {
    margin-bottom: 0.4rem;
}
</style>

<script>
function openVlogModal(vlog) {
    document.getElementById('modalCat').textContent = vlog.category;
    document.getElementById('modalTitle').textContent = vlog.title;
    document.getElementById('modalMeta').innerHTML = `<span><i class="fa-regular fa-user"></i> ${vlog.author}</span> &bull; <span><i class="fa-regular fa-calendar"></i> ${vlog.created_at}</span>`;
    
    const imgWrap = document.getElementById('modalImgWrap');
    if (vlog.image_url) {
        imgWrap.innerHTML = `<img src="${vlog.image_url}" style="width:100%; max-height:280px; object-fit:cover;">`;
    } else {
        imgWrap.innerHTML = '';
    }

    // Render formatted HTML content cleanly
    let formattedContent = vlog.content;
    if (!formattedContent.includes('<h3') && !formattedContent.includes('<p>')) {
        formattedContent = formattedContent.replace(/\n\n/g, '</p><p>').replace(/\n/g, '<br>');
        formattedContent = `<p>${formattedContent}</p>`;
    }

    document.getElementById('modalContent').innerHTML = formattedContent;
    document.getElementById('vlogModal').style.display = 'flex';
}

function closeVlogModal() {
    document.getElementById('vlogModal').style.display = 'none';
}

function openAddVlogModal() {
    document.getElementById('addVlogModal').style.display = 'flex';
}

function closeAddVlogModal() {
    document.getElementById('addVlogModal').style.display = 'none';
}

window.onclick = function(e) {
    const modal1 = document.getElementById('vlogModal');
    const modal2 = document.getElementById('addVlogModal');
    if (e.target === modal1) modal1.style.display = 'none';
    if (e.target === modal2) modal2.style.display = 'none';
}
</script>

<?php require_once __DIR__ . '/footer.php'; ?>
