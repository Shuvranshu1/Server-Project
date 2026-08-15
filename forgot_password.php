<?php
require_once __DIR__ . '/functions.php';

if (isset($_SESSION['user']) || isset($_SESSION['user_id'])) {
    header('Location: dashboard.php');
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $identifier = trim($_POST['identifier'] ?? '');

    if (empty($identifier)) {
        $error = "Input field marked with an asterisk (*) is mandatory.";
    } else {
        // Find user by Username or Email using positional parameters
        $stmt = $pdo->prepare("SELECT id, email FROM users WHERE username = ? OR email = ? LIMIT 1");
        $stmt->execute([$identifier, $identifier]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user && !empty($user['email'])) {
            $email = $user['email'];
            $found_user_id = (int)$user['id'];
            $_SESSION['pending_reset_email'] = $email;

            // Generate and send 6-digit OTP (expires in 90s)
            generate_and_send_otp($email, 'forgot_password');

            log_security_event('Forgot Password OTP Sent', 'OTP sent to ' . $email, $found_user_id);
            header('Location: verify_otp.php?purpose=forgot_password');
            exit;
        } else {
            $error = "No user account was found associated with that username or email.";
        }
    }
}

$page_title = "Forgot Password - Server Health Monitoring";
require_once __DIR__ . '/header.php';
?>

<div class="auth-container">
    <div class="auth-card">
        <div class="auth-header">
            <h2>Reset Password</h2>
            <p>Enter your registered email address or username to receive an OTP</p>
        </div>

        <?php if (!empty($error)): ?>
            <div class="alert alert-danger">
                <i class="fa-solid fa-triangle-exclamation"></i>
                <span><?php echo htmlspecialchars($error); ?></span>
            </div>
        <?php endif; ?>

        <form action="forgot_password.php" method="POST">
            <div class="form-group">
                <label for="identifier">Registered Email or Username<span class="req-star">*</span></label>
                <div class="input-wrapper">
                    <i class="fa-solid fa-envelope icon"></i>
                    <input type="text" id="identifier" name="identifier" class="form-input" placeholder="name@example.com or username" required>
                </div>
            </div>

            <button type="submit" class="submit-btn">
                <i class="fa-solid fa-paper-plane"></i> Send OTP to Email
            </button>

            <div class="auth-footer">
                Remember your password? <a href="login.php">Back to Login</a>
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
    font-size: 0.93rem;
    margin-top: 0.3rem;
    line-height: 1.5;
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

.form-group {
    margin-bottom: 1.4rem;
}

.form-group label {
    display: block;
    font-size: 0.9rem;
    color: #cbd5e1;
    font-weight: 500;
    margin-bottom: 0.5rem;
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

.form-input {
    width: 100%;
    background: #0f172a;
    border: 1px solid #334155;
    border-radius: 10px;
    padding: 0.85rem 1rem 0.85rem 2.8rem;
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
</style>

<?php require_once __DIR__ . '/footer.php'; ?>
