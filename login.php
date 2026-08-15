<?php
require_once __DIR__ . '/functions.php';

if (isset($_SESSION['user']) || isset($_SESSION['user_id'])) {
    header('Location: dashboard.php');
    exit;
}

$error = '';
$flash_success = '';

if (isset($_SESSION['flash_success'])) {
    $flash_success = $_SESSION['flash_success'];
    unset($_SESSION['flash_success']);
} elseif (isset($_SESSION['success_msg'])) {
    $flash_success = $_SESSION['success_msg'];
    unset($_SESSION['success_msg']);
}

if (!empty($flash_success)) {
    $suppress_global_toast = true;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    // 1. Mandatory field validation
    if (empty($username) || empty($password)) {
        $error = "All input fields marked with an asterisk (*) are mandatory.";
    } else {
        // 2. Fetch user by username, fullName OR Email (case-insensitive)
        $stmt = $pdo->prepare("SELECT * FROM users WHERE LOWER(username) = LOWER(?) OR LOWER(fullName) = LOWER(?) OR LOWER(email) = LOWER(?) LIMIT 1");
        $stmt->execute([$username, $username, $username]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        // 3. Check credentials
        if ($user && password_verify($password, $user['password'])) {
            $user_email = !empty($user['email']) ? strtolower(trim($user['email'])) : (strtolower(trim($username)) . '@example.com');
            $display_name = !empty($user['fullName']) ? $user['fullName'] : (!empty($user['username']) ? $user['username'] : $user_email);

            // Save pending login details in session
            $_SESSION['pending_login_user_id'] = (int)$user['id'];
            $_SESSION['pending_login_email'] = $user_email;
            $_SESSION['pending_login_username'] = $display_name;
            $_SESSION['pending_login_role'] = $user['role'] ?? 'user';

            // Generate and Send 6-digit OTP (valid for 90s) with username in email
            generate_and_send_otp($user_email, 'login', $display_name);

            log_security_event('Login Password Verified', 'Credentials valid, sending OTP to ' . $user_email, (int)$user['id']);

            // Redirect to OTP Verification page
            header('Location: verify_otp.php?purpose=login');
            exit;
        } else {
            $error = "Invalid credentials";
            log_security_event('Failed Login', 'Invalid login attempt for username: ' . $username);
        }
    }
}

$page_title = "Login - Server Health Monitoring";
require_once __DIR__ . '/header.php';
?>

<div class="auth-container">
    <div class="auth-card">
        <div class="auth-header">
            <h2>Welcome Back</h2>
            <p>Log in to access Server Health Metrics</p>
        </div>

        <?php if (!empty($flash_success)): ?>
            <div class="alert alert-success alert-auto-dismiss">
                <i class="fa-solid fa-circle-check"></i>
                <span><?php echo htmlspecialchars($flash_success); ?></span>
            </div>
        <?php endif; ?>

        <?php if (!empty($error)): ?>
            <div class="alert alert-danger">
                <i class="fa-solid fa-triangle-exclamation"></i>
                <span><?php echo htmlspecialchars($error); ?></span>
            </div>
        <?php endif; ?>

        <form action="login.php" method="POST" id="loginForm">
            <div class="form-group">
                <label for="username">Username or Email<span class="req-star">*</span></label>
                <div class="input-wrapper">
                    <i class="fa-solid fa-user icon"></i>
                    <input type="text" id="username" name="username" class="form-input" placeholder="Enter username or email" readonly onfocus="this.removeAttribute('readonly');" required>
                </div>
            </div>

            <div class="form-group">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 0.5rem;">
                    <label for="password" style="margin-bottom: 0;">Password<span class="req-star">*</span></label>
                    <a href="forgot_password.php" class="forgot-link">Forgot Password?</a>
                </div>
                <div class="input-wrapper">
                    <i class="fa-solid fa-lock icon"></i>
                    <input type="password" id="password" name="password" class="form-input" placeholder="Enter your password" readonly onfocus="this.removeAttribute('readonly');" required>
                    <i class="fa-solid fa-eye toggle-pass" onclick="togglePasswordVisibility('password', this)"></i>
                </div>
            </div>

            <button type="submit" class="submit-btn">
                <i class="fa-solid fa-right-to-bracket"></i> Login & Continue
            </button>

            <div class="auth-footer">
                Don't have an account? <a href="register.php">Register here</a>
            </div>
        </form>
    </div>
</div>

<style>
.auth-container {
    max-width: 460px;
    margin: 3.5rem auto;
    padding: 0 1rem;
}

.auth-card {
    background: #1e293b;
    border: 1px solid rgba(255, 255, 255, 0.1);
    border-radius: 16px;
    padding: 2.5rem;
    box-shadow: 0 20px 40px rgba(0, 0, 0, 0.4);
}

.auth-header {
    text-align: center;
    margin-bottom: 2rem;
}

.auth-header h2 {
    font-size: 1.8rem;
    color: #ffffff;
    font-weight: 700;
}

.auth-header p {
    color: #94a3b8;
    font-size: 0.95rem;
    margin-top: 0.3rem;
}

.alert {
    padding: 0.9rem 1.2rem;
    border-radius: 8px;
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

.form-group {
    margin-bottom: 1.4rem;
}

.form-group label {
    display: block;
    font-size: 0.9rem;
    color: #cbd5e1;
    font-weight: 500;
}

.forgot-link {
    font-size: 0.85rem;
    color: #60a5fa;
    text-decoration: none;
}

.forgot-link:hover {
    text-decoration: underline;
}

.input-wrapper {
    position: relative;
    display: flex;
    align-items: center;
}

.input-wrapper .icon {
    position: absolute;
    left: 1rem;
    color: #64748b;
    font-size: 1.1rem;
    pointer-events: none;
}

.toggle-pass {
    position: absolute;
    right: 1rem;
    color: #64748b;
    cursor: pointer;
    transition: color 0.2s;
}

.toggle-pass:hover {
    color: #ffffff;
}

.form-input {
    width: 100%;
    background: #0f172a;
    border: 1px solid #334155;
    border-radius: 10px;
    padding: 0.85rem 2.8rem;
    color: #ffffff;
    font-size: 0.95rem;
    outline: none;
    transition: all 0.25s ease;
}

.form-input:focus {
    border-color: #2563eb;
    box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.25);
}

.submit-btn {
    width: 100%;
    background: linear-gradient(135deg, #2563eb, #1d4ed8);
    color: #ffffff;
    border: none;
    border-radius: 10px;
    padding: 0.95rem;
    font-size: 1.05rem;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.25s ease;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 0.6rem;
    margin-top: 1rem;
    box-shadow: 0 4px 15px rgba(37, 99, 235, 0.35);
}

.submit-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(37, 99, 235, 0.5);
}

.auth-footer {
    text-align: center;
    margin-top: 1.5rem;
    font-size: 0.9rem;
    color: #94a3b8;
}

.auth-footer a {
    color: #60a5fa;
    text-decoration: none;
    font-weight: 500;
}

.auth-footer a:hover {
    text-decoration: underline;
}

.alert-auto-dismiss {
    transition: opacity 0.6s ease, transform 0.6s ease, max-height 0.6s ease, margin 0.6s ease, padding 0.6s ease;
    overflow: hidden;
    max-height: 120px;
}
</style>

<script>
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

document.addEventListener('DOMContentLoaded', function() {
    const autoDismissAlerts = document.querySelectorAll('.alert-auto-dismiss');
    autoDismissAlerts.forEach(function(alert) {
        setTimeout(function() {
            alert.style.opacity = '0';
            alert.style.transform = 'translateY(-10px)';
            alert.style.maxHeight = '0px';
            alert.style.paddingTop = '0px';
            alert.style.paddingBottom = '0px';
            alert.style.marginTop = '0px';
            alert.style.marginBottom = '0px';
            alert.style.border = 'none';
            setTimeout(function() {
                alert.style.display = 'none';
            }, 600);
        }, 3500); // 3.5 seconds
    });
});
</script>

<?php require_once __DIR__ . '/footer.php'; ?>