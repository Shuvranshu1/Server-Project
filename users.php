<?php
require_once __DIR__ . '/functions.php';

// Access Control: Only admins can manage users
if (!isset($_SESSION['user']) && !isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    // If not admin, redirect to dashboard
    header('Location: dashboard.php');
    exit;
}

$success_message = '';
$error_message = '';
$open_modal = $_SESSION['open_modal'] ?? '';
$form_fullName = $_SESSION['form_fullName'] ?? '';
$form_email = $_SESSION['form_email'] ?? '';

if (isset($_SESSION['success_msg'])) {
    $success_message = $_SESSION['success_msg'];
    unset($_SESSION['success_msg']);
}
if (isset($_SESSION['error_msg'])) {
    $error_message = $_SESSION['error_msg'];
    unset($_SESSION['error_msg']);
}
unset($_SESSION['open_modal'], $_SESSION['form_fullName'], $_SESSION['form_email']);

// Backfill missing username columns for login compatibility
try {
    $pdo->exec("UPDATE users SET username = SUBSTRING_INDEX(email, '@', 1) WHERE username IS NULL OR username = ''");
} catch (\PDOException $e) {
    // Ignore if backfill fails
}

// Handle CRUD Operations
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action'])) {
        $action = $_POST['action'];

        if ($action === 'create') {
            $fullName = trim($_POST['fullName'] ?? '');
            $email = strtolower(trim($_POST['email'] ?? ''));
            $password = $_POST['password'] ?? '';
            $role = 'user'; // Hardcoded to user

            if (empty($fullName) || empty($email) || empty($password)) {
                $_SESSION['error_msg'] = "Full Name, Email, and Password are required.";
                $_SESSION['open_modal'] = 'addModal';
                $_SESSION['form_fullName'] = $fullName;
                $_SESSION['form_email'] = $email;
            } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $_SESSION['error_msg'] = "Please enter a valid email address.";
                $_SESSION['open_modal'] = 'addModal';
                $_SESSION['form_fullName'] = $fullName;
                $_SESSION['form_email'] = $email;
            } else {
                // 1. Password Policy Validation
                $pass_check = validate_password_policy($password);
                if (!$pass_check['valid']) {
                    $_SESSION['error_msg'] = $pass_check['message'];
                    $_SESSION['open_modal'] = 'addModal';
                    $_SESSION['form_fullName'] = $fullName;
                    $_SESSION['form_email'] = $email;
                } else {
                    // 2. Email Uniqueness Check (checks users table AND active self-registration OTPs)
                    if (check_user_exists('', $email)) {
                        $_SESSION['error_msg'] = "A user with this email is already registered. Please log in or create a user with a different email address.";
                        $_SESSION['open_modal'] = 'addModal';
                        $_SESSION['form_fullName'] = $fullName;
                        $_SESSION['form_email'] = $email;
                    } else {
                        $username = explode('@', $email)[0];
                        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
                        $stmt = $pdo->prepare("INSERT INTO users (username, email, fullName, password, role, is_verified) VALUES (?, ?, ?, ?, ?, 1)");
                        if ($stmt->execute([$username, $email, $fullName, $hashed_password, $role])) {
                            $new_id = (int)$pdo->lastInsertId();
                            
                            // Send email notification with account details to newly created user
                            send_admin_user_created_email($email, $fullName, $password);

                            $_SESSION['success_msg'] = "User added successfully. Account details and credentials have been sent to " . htmlspecialchars($email) . ".";
                            log_security_event('User Created', "Admin created user: $fullName ($email)", $new_id);
                        } else {
                            $_SESSION['error_msg'] = "Error adding user.";
                            $_SESSION['open_modal'] = 'addModal';
                            $_SESSION['form_fullName'] = $fullName;
                            $_SESSION['form_email'] = $email;
                        }
                    }
                }
            }
            header('Location: users.php');
            exit;
        }

        if ($action === 'update') {
            $id = (int)$_POST['id'];
            $fullName = trim($_POST['fullName'] ?? '');
            $email = strtolower(trim($_POST['email'] ?? ''));
            $role = 'user'; // Hardcoded to user
            $password = $_POST['password'] ?? '';

            // Prevent editing the default master admin by other admins
            if ($id === 1 && ($_SESSION['user_id'] ?? $_SESSION['user']) !== 1) {
                $_SESSION['error_msg'] = "Master Admin cannot be edited by other admins.";
                header('Location: users.php');
                exit;
            }

            if (empty($fullName) || empty($email)) {
                $_SESSION['error_msg'] = "Full Name and Email are required.";
            } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $_SESSION['error_msg'] = "Please enter a valid email address.";
            } else {
                // Check if email is taken by another user
                $stmt = $pdo->prepare("SELECT id FROM users WHERE LOWER(email) = ? AND id != ?");
                $stmt->execute([$email, $id]);
                if ($stmt->fetch()) {
                    $_SESSION['error_msg'] = "Email is already taken by another user.";
                } else {
                    $username = explode('@', $email)[0];
                    if (!empty($password)) {
                        $pass_check = validate_password_policy($password);
                        if (!$pass_check['valid']) {
                            $_SESSION['error_msg'] = $pass_check['message'];
                            header('Location: users.php');
                            exit;
                        }
                        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
                        $stmt = $pdo->prepare("UPDATE users SET username = ?, email = ?, fullName = ?, password = ?, role = ? WHERE id = ?");
                        $params = [$username, $email, $fullName, $hashed_password, $role, $id];
                    } else {
                        $stmt = $pdo->prepare("UPDATE users SET username = ?, email = ?, fullName = ?, role = ? WHERE id = ?");
                        $params = [$username, $email, $fullName, $role, $id];
                    }

                    if ($stmt->execute($params)) {
                        $_SESSION['success_msg'] = "User updated successfully.";
                        log_security_event('User Updated', "Admin updated user ID: $id ($email)", $id);
                    } else {
                        $_SESSION['error_msg'] = "Error updating user.";
                    }
                }
            }
            header('Location: users.php');
            exit;
        }

        if ($action === 'delete') {
            $id = (int)$_POST['id'];
            $current_user_id = (int)($_SESSION['user_id'] ?? $_SESSION['user']);

            if ($id === $current_user_id) {
                $_SESSION['error_msg'] = "You cannot delete your own active account.";
            } elseif ($id === 1) {
                $_SESSION['error_msg'] = "Master Admin cannot be deleted.";
            } else {
                $stmt = $pdo->prepare("SELECT email FROM users WHERE id = ?");
                $stmt->execute([$id]);
                $user_to_delete = $stmt->fetch();

                if ($user_to_delete) {
                    $stmt = $pdo->prepare("DELETE FROM users WHERE id = ?");
                    if ($stmt->execute([$id])) {
                        $_SESSION['success_msg'] = "User deleted successfully.";
                        log_security_event('User Deleted', "Admin deleted user: " . $user_to_delete['email'], $current_user_id);
                    } else {
                        $_SESSION['error_msg'] = "Error deleting user.";
                    }
                } else {
                    $_SESSION['error_msg'] = "User not found.";
                }
            }
            header('Location: users.php');
            exit;
        }
    }
}

// Pagination logic
$limit = isset($_GET['limit']) ? (int)$_GET['limit'] : 10;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
if ($page < 1) $page = 1;
$offset = ($page - 1) * $limit;
// Count total (all system users including admins)
$count_stmt = $pdo->query("SELECT COUNT(*) FROM users");
$total_users = (int)$count_stmt->fetchColumn();
$total_pages = $total_users > 0 ? ceil($total_users / $limit) : 1;

// Fetch users with pagination: Admins first, then regular users ordered by creation date/time
$stmt = $pdo->prepare("SELECT id, email, fullName, role, created_at, is_verified FROM users ORDER BY CASE WHEN role = 'admin' THEN 0 ELSE 1 END, created_at ASC, id ASC LIMIT ? OFFSET ?");
$stmt->bindValue(1, $limit, PDO::PARAM_INT);
$stmt->bindValue(2, $offset, PDO::PARAM_INT);
$stmt->execute();
$users = $stmt->fetchAll(PDO::FETCH_ASSOC);

if ($open_modal === 'addModal') {
    $suppress_global_toast = true;
}

$page_title = "User Management - Server Health";
require_once __DIR__ . '/header.php';
?>

<style>
    .page-container { padding: 2rem; max-width: 1400px; margin: 0 auto; }
    
    .page-header {
        display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;
    }
    .page-header h1 { font-size: 1.8rem; font-weight: 700; color: #f1f5f9; }
    .page-header p { color: #94a3b8; margin-top: 0.3rem; font-size: 0.95rem; }

    .btn-add {
        background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
        color: white; border: none; padding: 0.7rem 1.2rem; border-radius: 8px;
        font-weight: 600; cursor: pointer; display: inline-flex; align-items: center; gap: 0.5rem;
        transition: all 0.2s;
    }
    .btn-add:hover { transform: translateY(-2px); box-shadow: 0 4px 12px rgba(37,99,235,0.3); }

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

    .role-badge {
        padding: 0.3rem 0.8rem; border-radius: 20px; font-size: 0.8rem; font-weight: 600; text-transform: capitalize;
    }
    .role-badge.admin { background: rgba(239, 68, 68, 0.15); color: #f87171; border: 1px solid rgba(239,68,68,0.3); }
    .role-badge.user { background: rgba(56, 189, 248, 0.15); color: #38bdf8; border: 1px solid rgba(56,189,248,0.3); }

    .action-btns { display: flex; gap: 0.5rem; }
    .btn-icon {
        background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.1); color: #cbd5e1;
        width: 32px; height: 32px; border-radius: 6px; display: flex; align-items: center; justify-content: center; cursor: pointer; transition: all 0.2s;
    }
    .btn-icon.edit:hover { background: rgba(245, 158, 11, 0.2); color: #fbbf24; border-color: rgba(245,158,11,0.4); }
    .btn-icon.delete:hover { background: rgba(239, 68, 68, 0.2); color: #f87171; border-color: rgba(239,68,68,0.4); }

    /* Modals */
    .modal-overlay {
        position: fixed; top: 0; left: 0; right: 0; bottom: 0; background: rgba(0,0,0,0.6);
        backdrop-filter: blur(5px); z-index: 9999; display: none; align-items: center; justify-content: center; opacity: 0; transition: opacity 0.3s ease;
    }
    .modal-overlay.show { display: flex; opacity: 1; }
    
    .modal-card {
        background: #1e293b; border: 1px solid rgba(255,255,255,0.1); border-radius: 16px;
        width: 100%; max-width: 500px; padding: 2rem; box-shadow: 0 25px 50px -12px rgba(0,0,0,0.5);
        transform: translateY(20px); transition: transform 0.3s ease;
    }
    .modal-overlay.show .modal-card { transform: translateY(0); }
    
    .modal-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem; }
    .modal-header h3 { font-size: 1.3rem; color: #f1f5f9; margin: 0; }
    .close-modal { background: none; border: none; color: #94a3b8; cursor: pointer; font-size: 1.2rem; }
    .close-modal:hover { color: #f1f5f9; }

    .form-group { margin-bottom: 1.2rem; }
    .form-group label { display: block; margin-bottom: 0.5rem; color: #cbd5e1; font-size: 0.9rem; font-weight: 500; }
    .form-control {
        width: 100%; background: rgba(15,23,42,0.5); border: 1px solid rgba(255,255,255,0.1);
        padding: 0.75rem 1rem; border-radius: 8px; color: #f8fafc; font-size: 0.95rem; transition: border-color 0.2s;
    }
    .form-control:focus { outline: none; border-color: #3b82f6; }
    
    .modal-actions { display: flex; justify-content: flex-end; gap: 1rem; margin-top: 2rem; }
    .btn-cancel { background: transparent; border: 1px solid rgba(255,255,255,0.2); color: #cbd5e1; padding: 0.6rem 1.2rem; border-radius: 8px; cursor: pointer; }
    .btn-cancel:hover { background: rgba(255,255,255,0.05); }
    .btn-save { background: #3b82f6; border: none; color: white; padding: 0.6rem 1.5rem; border-radius: 8px; cursor: pointer; font-weight: 500; }
    .btn-save:hover { background: #2563eb; }
    .btn-danger-action { background: #ef4444; border: none; color: white; padding: 0.6rem 1.5rem; border-radius: 8px; cursor: pointer; font-weight: 500; }
    .btn-danger-action:hover { background: #dc2626; }

    .input-wrapper { position: relative; display: flex; align-items: center; }
    .toggle-pass { position: absolute; right: 1rem; color: #64748b; cursor: pointer; transition: color 0.2s; }
    .toggle-pass:hover { color: #ffffff; }

    .pass-rules {
        background: #0f172a; border: 1px solid #334155; border-radius: 8px;
        padding: 0.8rem 1rem; margin-top: 0.6rem; display: flex; flex-direction: column; gap: 0.4rem;
    }
    .rule-item { font-size: 0.82rem; color: #94a3b8; display: flex; align-items: center; gap: 0.5rem; transition: color 0.2s; }
    .rule-item.valid { color: #10b981; }
    .rule-item.valid i { color: #10b981; }
    .rule-item.invalid { color: #f87171; }

    .modal-alert-danger {
        background: rgba(239, 68, 68, 0.15);
        border: 1px solid rgba(239, 68, 68, 0.35);
        color: #f87171;
        padding: 0.85rem 1rem;
        border-radius: 10px;
        margin-bottom: 1.2rem;
        display: flex;
        align-items: center;
        gap: 0.75rem;
        font-size: 0.9rem;
        line-height: 1.4;
    }
</style>

<div class="page-container">
    <div class="page-header">
        <div>
            <h1>User Management</h1>
            <p>Manage system access and administrator roles.</p>
        </div>
        <button class="btn-add" onclick="openModal('addModal')">
            <i class="fa-solid fa-user-plus"></i> Add New User
        </button>
    </div>

    <?php if (!empty($success_message)): ?>
        <div class="alert alert-success alert-auto-dismiss" style="background: rgba(16, 185, 129, 0.15); border: 1px solid rgba(16, 185, 129, 0.4); color: #34d399; padding: 0.8rem 1.2rem; border-radius: 8px; margin-bottom: 1.5rem;">
            <i class="fa-solid fa-circle-check"></i> <?php echo htmlspecialchars($success_message); ?>
        </div>
    <?php endif; ?>

    <?php if (!empty($error_message) && $open_modal !== 'addModal'): ?>
        <div class="alert alert-danger alert-auto-dismiss" style="background: rgba(239, 68, 68, 0.15); border: 1px solid rgba(239, 68, 68, 0.4); color: #f87171; padding: 0.8rem 1.2rem; border-radius: 8px; margin-bottom: 1.5rem;">
            <i class="fa-solid fa-triangle-exclamation"></i> <?php echo htmlspecialchars($error_message); ?>
        </div>
    <?php endif; ?>

    <div class="glass-card">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem;">
            <h3 style="color: #f1f5f9; font-size: 1.2rem; margin: 0;"><i class="fa-solid fa-users" style="color: #f43f5e; margin-right: 0.5rem;"></i> User List (<?php echo $total_users; ?>)</h3>
        </div>
        <div class="table-responsive">
            <table class="custom-table">
            <thead>
                <tr>
                    <th style="width: 70px;">#</th>
                    <th>User</th>
                    <th>Role</th>
                    <th>Status</th>
                    <th>Created At</th>
                    <th style="text-align: right;">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                $sno = $offset + 1;
                foreach ($users as $u): 
                ?>
                    <tr>
                        <td style="color:#94a3b8; font-weight: 600;">#<?php echo $sno++; ?></td>
                        <td>
                            <div style="font-weight: 600;"><?php echo htmlspecialchars($u['fullName'] ?? 'N/A'); ?></div>
                            <div style="font-size: 0.8rem; color: #94a3b8;"><?php echo htmlspecialchars($u['email']); ?></div>
                        </td>
                        <td>
                            <span class="role-badge <?php echo $u['role']; ?>">
                                <i class="fa-solid <?php echo $u['role'] === 'admin' ? 'fa-shield-halved' : 'fa-user'; ?>"></i> 
                                <?php echo htmlspecialchars($u['role']); ?>
                            </span>
                        </td>
                        <td>
                            <?php if ($u['is_verified']): ?>
                                <span style="color: #34d399; font-size: 0.85rem;"><i class="fa-solid fa-check"></i> Verified</span>
                            <?php else: ?>
                                <span style="color: #f59e0b; font-size: 0.85rem;"><i class="fa-solid fa-clock"></i> Pending</span>
                            <?php endif; ?>
                        </td>
                        <td style="color:#94a3b8; font-size: 0.85rem;"><?php echo date('M j, Y', strtotime($u['created_at'])); ?></td>
                        <td>
                            <div class="action-btns" style="justify-content: flex-end;">
                                <button class="btn-icon edit" onclick="openEditModal(<?php echo htmlspecialchars(json_encode($u)); ?>)" title="Edit User">
                                    <i class="fa-solid fa-pen"></i>
                                </button>
                                <?php if ($u['id'] == 1 || $u['id'] == ($_SESSION['user_id'] ?? $_SESSION['user'])): ?>
                                    <button class="btn-icon delete" style="opacity: 0.3; cursor: not-allowed;" title="Cannot delete this user">
                                        <i class="fa-solid fa-trash"></i>
                                    </button>
                                <?php else: ?>
                                    <button class="btn-icon delete" onclick="openDeleteModal(<?php echo $u['id']; ?>, '<?php echo addslashes(htmlspecialchars($u['email'])); ?>')" title="Delete User">
                                        <i class="fa-solid fa-trash"></i>
                                    </button>
                                <?php endif; ?>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
                <?php if (empty($users)): ?>
                    <tr><td colspan="6" style="text-align:center; padding: 3rem; color: #64748b;">No users found.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
        </div>

    <!-- Pagination Component -->
    <?php include __DIR__ . '/components/pagination.php'; ?>

</div>

<!-- Add Modal -->
<div class="modal-overlay" id="addModal">
    <div class="modal-card">
        <div class="modal-header">
            <h3>Add New User</h3>
            <button class="close-modal" onclick="closeModal('addModal')"><i class="fa-solid fa-xmark"></i></button>
        </div>

        <?php if (!empty($error_message) && $open_modal === 'addModal'): ?>
            <div class="modal-alert-danger">
                <i class="fa-solid fa-triangle-exclamation" style="font-size: 1.1rem; flex-shrink: 0;"></i>
                <span><?php echo htmlspecialchars($error_message); ?></span>
            </div>
        <?php endif; ?>

        <form method="POST" action="users.php">
            <input type="hidden" name="action" value="create">
            <div class="form-group">
                <label>Full Name<span style="color:#f87171;">*</span></label>
                <input type="text" name="fullName" class="form-control" required placeholder="John Doe" value="<?php echo htmlspecialchars($form_fullName); ?>">
            </div>
            <div class="form-group">
                <label>Email Address<span style="color:#f87171;">*</span></label>
                <input type="email" name="email" class="form-control" required placeholder="john@example.com" value="<?php echo htmlspecialchars($form_email); ?>">
            </div>
            <div class="form-group">
                <label>Password<span style="color:#f87171;">*</span></label>
                <div class="input-wrapper">
                    <input type="password" name="password" id="add_password" class="form-control" required placeholder="Enter secure password" oninput="validateLivePassword('add_password', 'add-rule-')">
                    <i class="fa-solid fa-eye toggle-pass" onclick="togglePasswordVisibility('add_password', this)"></i>
                </div>
                <!-- Dynamic Password Requirement Checklist -->
                <div class="pass-rules">
                    <div class="rule-item" id="add-rule-length"><i class="fa-solid fa-circle-xmark"></i> 9 to 20 characters</div>
                    <div class="rule-item" id="add-rule-upper"><i class="fa-solid fa-circle-xmark"></i> At least 1 uppercase letter (A-Z)</div>
                    <div class="rule-item" id="add-rule-lower"><i class="fa-solid fa-circle-xmark"></i> At least 1 lowercase letter (a-z)</div>
                    <div class="rule-item" id="add-rule-number"><i class="fa-solid fa-circle-xmark"></i> At least 1 numeric digit (0-9)</div>
                    <div class="rule-item" id="add-rule-special"><i class="fa-solid fa-circle-xmark"></i> Only allowed special character: @</div>
                </div>
            </div>
            <div class="modal-actions">
                <button type="button" class="btn-cancel" onclick="closeModal('addModal')">Cancel</button>
                <button type="submit" class="btn-save">Create User</button>
            </div>
        </form>
    </div>
</div>

<!-- Edit Modal -->
<div class="modal-overlay" id="editModal">
    <div class="modal-card">
        <div class="modal-header">
            <h3>Edit User</h3>
            <button class="close-modal" onclick="closeModal('editModal')"><i class="fa-solid fa-xmark"></i></button>
        </div>
        <form method="POST" action="users.php">
            <input type="hidden" name="action" value="update">
            <input type="hidden" name="id" id="edit_id">
            <div class="form-group">
                <label>Full Name<span style="color:#f87171;">*</span></label>
                <input type="text" name="fullName" id="edit_fullName" class="form-control" required>
            </div>
            <div class="form-group">
                <label>Email Address<span style="color:#f87171;">*</span></label>
                <input type="email" name="email" id="edit_email" class="form-control" required>
            </div>
            <div class="form-group">
                <label>New Password <small style="color:#64748b;">(Leave blank to keep current)</small></label>
                <div class="input-wrapper">
                    <input type="password" name="password" id="edit_password" class="form-control" placeholder="Enter new password" oninput="validateLivePassword('edit_password', 'edit-rule-')">
                    <i class="fa-solid fa-eye toggle-pass" onclick="togglePasswordVisibility('edit_password', this)"></i>
                </div>
                <!-- Dynamic Password Requirement Checklist for Edit -->
                <div class="pass-rules">
                    <div class="rule-item" id="edit-rule-length"><i class="fa-solid fa-circle-xmark"></i> 9 to 20 characters</div>
                    <div class="rule-item" id="edit-rule-upper"><i class="fa-solid fa-circle-xmark"></i> At least 1 uppercase letter (A-Z)</div>
                    <div class="rule-item" id="edit-rule-lower"><i class="fa-solid fa-circle-xmark"></i> At least 1 lowercase letter (a-z)</div>
                    <div class="rule-item" id="edit-rule-number"><i class="fa-solid fa-circle-xmark"></i> At least 1 numeric digit (0-9)</div>
                    <div class="rule-item" id="edit-rule-special"><i class="fa-solid fa-circle-xmark"></i> Only allowed special character: @</div>
                </div>
            </div>
            <div class="modal-actions">
                <button type="button" class="btn-cancel" onclick="closeModal('editModal')">Cancel</button>
                <button type="submit" class="btn-save">Save Changes</button>
            </div>
        </form>
    </div>
</div>

<!-- Delete Modal -->
<div class="modal-overlay" id="deleteModal">
    <div class="modal-card" style="max-width: 400px; text-align: center;">
        <i class="fa-solid fa-triangle-exclamation" style="font-size: 3rem; color: #ef4444; margin-bottom: 1rem;"></i>
        <h3 style="color: #f8fafc; margin-bottom: 0.5rem;">Delete User?</h3>
        <p style="color: #94a3b8; margin-bottom: 2rem; font-size: 0.95rem;">Are you sure you want to delete <strong id="delete_user_email" style="color:#f1f5f9;"></strong>? This action cannot be undone.</p>
        
        <form method="POST" action="users.php">
            <input type="hidden" name="action" value="delete">
            <input type="hidden" name="id" id="delete_id">
            <div style="display: flex; gap: 1rem; justify-content: center;">
                <button type="button" class="btn-cancel" onclick="closeModal('deleteModal')">Cancel</button>
                <button type="submit" class="btn-danger-action">Yes, Delete</button>
            </div>
        </form>
    </div>
</div>

<script>
    function openModal(id) {
        document.getElementById(id).classList.add('show');
    }
    
    function closeModal(id) {
        document.getElementById(id).classList.remove('show');
    }

    function openEditModal(user) {
        document.getElementById('edit_id').value = user.id;
        document.getElementById('edit_fullName').value = user.fullName || '';
        document.getElementById('edit_email').value = user.email;
        document.getElementById('edit_password').value = '';
        validateLivePassword('edit_password', 'edit-rule-');
        openModal('editModal');
    }

    function openDeleteModal(id, email) {
        document.getElementById('delete_id').value = id;
        document.getElementById('delete_user_email').innerText = email;
        openModal('deleteModal');
    }

    function togglePasswordVisibility(inputId, icon) {
        const input = document.getElementById(inputId);
        if (input.type === 'password') {
            input.type = 'text';
            icon.classList.replace('fa-eye', 'fa-eye-slash');
        } else {
            input.type = 'password';
            icon.classList.replace('fa-eye-slash', 'fa-eye');
        }
    }

    function validateLivePassword(inputId, prefix) {
        const input = document.getElementById(inputId);
        if (!input) return;
        const val = input.value;

        updateRule(prefix + 'length', val.length >= 9 && val.length <= 20);
        updateRule(prefix + 'upper', /[A-Z]/.test(val));
        updateRule(prefix + 'lower', /[a-z]/.test(val));
        updateRule(prefix + 'number', /[0-9]/.test(val));
        const hasAt = /@/.test(val);
        const noOtherSpecial = !/[^A-Za-z0-9@]/.test(val);
        updateRule(prefix + 'special', hasAt && noOtherSpecial);
    }

    function updateRule(elementId, isValid) {
        const el = document.getElementById(elementId);
        if (!el) return;
        const icon = el.querySelector('i');
        if (isValid) {
            el.className = 'rule-item valid';
            icon.className = 'fa-solid fa-circle-check';
        } else {
            el.className = 'rule-item invalid';
            icon.className = 'fa-solid fa-circle-xmark';
        }
    }

    // Close modals on outside click
    window.onclick = function(event) {
        if (event.target.classList.contains('modal-overlay')) {
            event.target.classList.remove('show');
        }
    }

    // Auto-dismiss alert popups after 2.5 seconds (2500ms) & handle modal reopening
    document.addEventListener('DOMContentLoaded', function() {
        const alerts = document.querySelectorAll('.alert-auto-dismiss');
        alerts.forEach(function(alert) {
            setTimeout(function() {
                alert.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
                alert.style.opacity = '0';
                alert.style.transform = 'translateY(-10px)';
                setTimeout(function() {
                    alert.style.display = 'none';
                }, 600);
            }, 2500);
        });

        <?php if ($open_modal === 'addModal'): ?>
            openModal('addModal');
        <?php endif; ?>
    });
</script>

<?php require_once __DIR__ . '/footer.php'; ?>
