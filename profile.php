<?php
require_once __DIR__ . '/functions.php';

// Ensure user is logged in
if (!isset($_SESSION['user']) && !isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$current_user_id = $_SESSION['user_id'] ?? $_SESSION['user'];

// Fetch current user details
$stmt = $pdo->prepare("SELECT email, fullName, role, password FROM users WHERE id = ?");
$stmt->execute([$current_user_id]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$user) {
    header('Location: login.php');
    exit;
}

// Handle Profile Update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_profile'])) {
    $fullName = trim($_POST['fullName']);
    if (empty($fullName)) {
        $_SESSION['error_msg'] = "Full name cannot be empty.";
        header('Location: profile.php');
        exit;
    } else {
        $stmt = $pdo->prepare("UPDATE users SET fullName = ? WHERE id = ?");
        if ($stmt->execute([$fullName, $current_user_id])) {
            $_SESSION['success_msg'] = "Profile updated successfully.";
            header('Location: profile.php');
            exit;
        } else {
            $_SESSION['error_msg'] = "Failed to update profile.";
            header('Location: profile.php');
            exit;
        }
    }
}

// Handle Password Change
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['change_password'])) {
    $old_password = $_POST['old_password'];
    $new_password = $_POST['new_password'];
    $confirm_password = $_POST['confirm_password'];

    if (empty($old_password) || empty($new_password) || empty($confirm_password)) {
        $_SESSION['error_msg'] = "All password fields are required.";
        header('Location: profile.php');
        exit;
    } elseif ($new_password !== $confirm_password) {
        $_SESSION['error_msg'] = "New passwords do not match.";
        header('Location: profile.php');
        exit;
    } else {
        if (password_verify($old_password, $user['password'])) {
            $pass_check = validate_password_policy($new_password);
            if (!$pass_check['valid']) {
                $_SESSION['error_msg'] = $pass_check['message'];
            } else {
                $new_hash = password_hash($new_password, PASSWORD_DEFAULT);
                $update_pass_stmt = $pdo->prepare("UPDATE users SET password = ? WHERE id = ?");
                if ($update_pass_stmt->execute([$new_hash, $current_user_id])) {
                    $_SESSION['success_msg'] = "Password changed successfully.";
                    log_security_event('Password Changed', 'User ' . $user['email'] . ' changed their password successfully.', $current_user_id);
                } else {
                    $_SESSION['error_msg'] = "Failed to update password.";
                }
            }
            header('Location: profile.php');
            exit;
        } else {
            $_SESSION['error_msg'] = "Incorrect old password.";
            log_security_event('Password Change Failed', 'User ' . $user['email'] . ' entered incorrect old password.', $current_user_id);
            header('Location: profile.php');
            exit;
        }
    }
}

$page_title = "My Profile - Server Health";
require_once __DIR__ . '/header.php';
?>

<style>
    .page-container { padding: 2rem; max-width: 800px; margin: 0 auto; }
    
    .page-header { margin-bottom: 2rem; }
    .page-header h1 { font-size: 1.8rem; font-weight: 700; color: #f1f5f9; }
    .page-header p { color: #94a3b8; margin-top: 0.3rem; font-size: 0.95rem; }

    .glass-card {
        background: rgba(30, 41, 59, 0.7); backdrop-filter: blur(12px); -webkit-backdrop-filter: blur(12px);
        border: 1px solid rgba(255, 255, 255, 0.08); border-radius: 16px; padding: 2rem; margin-bottom: 2rem;
    }

    .form-group { margin-bottom: 1.5rem; }
    .form-group label { display: block; margin-bottom: 0.5rem; color: #e2e8f0; font-weight: 500; font-size: 0.9rem; }
    .form-control {
        width: 100%; padding: 0.8rem 1rem; border-radius: 8px;
        background: rgba(15, 23, 42, 0.6); border: 1px solid rgba(255, 255, 255, 0.1);
        color: #f1f5f9; font-size: 0.95rem; transition: border-color 0.3s;
    }
    .form-control:focus { outline: none; border-color: #38bdf8; }
    .form-control:disabled { opacity: 0.6; cursor: not-allowed; background: rgba(0, 0, 0, 0.2); }
    
    .btn-save {
        background: #3b82f6; color: white; border: none; padding: 0.8rem 1.5rem;
        border-radius: 8px; font-weight: 600; cursor: pointer; transition: background 0.3s;
    }
    .btn-save:hover { background: #2563eb; }
</style>

<div class="page-container">
    <div class="page-header">
        <h1>My Profile</h1>
        <p>Manage your account settings and change your password.</p>
    </div>

    <div class="glass-card">
        <h3 style="color: #f1f5f9; margin-bottom: 1.5rem; font-size: 1.2rem;"><i class="fa-solid fa-id-card" style="color: #3b82f6; margin-right: 0.5rem;"></i> Account Details</h3>
        <form method="POST" action="profile.php">
            <div class="form-group">
                <label for="email">Email Address <small style="color:#64748b;">(Cannot be changed)</small></label>
                <input type="email" id="email" class="form-control" value="<?php echo htmlspecialchars($user['email']); ?>" disabled>
            </div>
            <div class="form-group">
                <label for="fullName">Full Name</label>
                <input type="text" id="fullName" name="fullName" class="form-control" value="<?php echo htmlspecialchars($user['fullName']); ?>" required>
            </div>
            <div class="form-group">
                <label for="role">Account Role</label>
                <input type="text" id="role" class="form-control" value="<?php echo strtoupper(htmlspecialchars($user['role'])); ?>" disabled>
            </div>
            <div style="display: flex; gap: 1rem; align-items: center;">
                <button type="submit" name="update_profile" class="btn-save"><i class="fa-solid fa-save"></i> Save Profile Details</button>
                <button type="button" class="btn-save" style="background: #8b5cf6;" onclick="document.getElementById('passwordModal').classList.add('active')"><i class="fa-solid fa-key"></i> Change Password</button>
            </div>
        </form>
    </div>
</div>

<!-- Password Modal -->
<div id="passwordModal" class="modal-overlay" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.6); backdrop-filter: blur(5px); justify-content: center; align-items: center; z-index: 2000;">
    <div class="glass-card" style="width: 90%; max-width: 500px; padding: 2rem;">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem;">
            <h3 style="color: #f1f5f9; margin: 0; font-size: 1.2rem;"><i class="fa-solid fa-lock" style="color: #8b5cf6;"></i> Change Password</h3>
            <button type="button" onclick="document.getElementById('passwordModal').classList.remove('active')" style="background: none; border: none; color: #94a3b8; font-size: 1.5rem; cursor: pointer;">&times;</button>
        </div>
        <form method="POST" action="profile.php">
            <div class="form-group">
                <label for="old_password">Current Password</label>
                <input type="password" id="old_password" name="old_password" class="form-control" required>
            </div>
            <div class="form-group">
                <label for="new_password">New Password</label>
                <input type="password" id="new_password" name="new_password" class="form-control" required>
            </div>
            <div class="form-group">
                <label for="confirm_password">Confirm New Password</label>
                <input type="password" id="confirm_password" name="confirm_password" class="form-control" required>
            </div>
            <div style="display: flex; justify-content: flex-end; gap: 1rem;">
                <button type="button" class="btn-save" style="background: rgba(255,255,255,0.1); color: #e2e8f0;" onclick="document.getElementById('passwordModal').classList.remove('active')">Cancel</button>
                <button type="submit" name="change_password" class="btn-save" style="background: #8b5cf6;">Update Password</button>
            </div>
        </form>
    </div>
</div>

<style>
    .modal-overlay.active { display: flex !important; }
</style>

<?php require_once __DIR__ . '/footer.php'; ?>
