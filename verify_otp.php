<?php
require_once __DIR__ . '/functions.php';

$purpose = $_GET['purpose'] ?? ($_POST['purpose'] ?? 'registration');
$error = '';
$success = '';

// Determine recipient email and username based on purpose
$email = '';
$fullName = 'User';
if ($purpose === 'registration') {
    $email = $_SESSION['pending_registration']['email'] ?? '';
    $fullName = $_SESSION['pending_registration']['fullName'] ?? 'User';
} elseif ($purpose === 'login') {
    $email = $_SESSION['pending_login_email'] ?? '';
    $fullName = $_SESSION['pending_login_username'] ?? 'User'; // Keep username for login session if it uses it, but assign to $fullName variable
} elseif ($purpose === 'forgot_password') {
    $email = $_SESSION['pending_reset_email'] ?? '';
}

if (empty($email)) {
    // Session expired or illegal direct access
    header('Location: login.php');
    exit;
}

// Handle Resend OTP Request
if (isset($_POST['resend_otp'])) {
    generate_and_send_otp($email, $purpose, $fullName);
    $success = "A new 6-digit OTP code has been sent to " . htmlspecialchars($email) . ".";
}

// Handle OTP Form Verification
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['verify_btn'])) {
    $otp_code = trim($_POST['otp_code'] ?? '');

    if (empty($otp_code)) {
        $error = "OTP Code field marked with an asterisk (*) is mandatory.";
    } else {
        $result = verify_otp_code($email, $otp_code, $purpose);
        if (!$result['success']) {
            $error = $result['message'];
        } else {
            // OTP Verification Success!
            if ($purpose === 'registration') {
                $reg = $_SESSION['pending_registration'];
                
                // Final database check to prevent double OTP submission or race conditions
                if (check_user_exists('', $reg['email'])) {
                    $error = "A user with this email has already been registered.";
                    unset($_SESSION['pending_registration']);
                } else {
                    // Insert user into DB
                    $stmt = $pdo->prepare("INSERT INTO users (email, fullName, password, role, is_verified) VALUES (?, ?, ?, ?, 1)");
                    $stmt->execute([$reg['email'], $reg['fullName'], $reg['password_hash'], $reg['role']]);
                    $new_user_id = (int)$pdo->lastInsertId();
                    
                    log_security_event('Registration Complete', 'User registered and verified: ' . $reg['fullName'] . ' (' . $reg['email'] . ')', $new_user_id);
                    
                    // Send Welcome & Success Email to the newly registered user
                    send_welcome_email($reg['email'], $reg['fullName']);

                    unset($_SESSION['pending_registration']);

                    // Set session flash success message and redirect to login page
                    $_SESSION['flash_success'] = "Registration Successful. A welcome email has been sent to your inbox.";
                    header('Location: login.php');
                    exit;
                }

            } elseif ($purpose === 'login') {
                $user_id = $_SESSION['pending_login_user_id'];
                
                // Set session keys to maintain compatibility across dashboard & system pages
                $_SESSION['user'] = $user_id;
                $_SESSION['user_id'] = $user_id;
                if (!empty($_SESSION['pending_login_email'])) {
                    $_SESSION['user_email'] = $_SESSION['pending_login_email'];
                }
                if (!empty($_SESSION['pending_login_username'])) {
                    $_SESSION['username'] = $_SESSION['pending_login_username'];
                }
                if (!empty($_SESSION['pending_login_role'])) {
                    $_SESSION['role'] = $_SESSION['pending_login_role'];
                }

                unset($_SESSION['pending_login_user_id']);
                unset($_SESSION['pending_login_email']);
                unset($_SESSION['pending_login_username']);
                unset($_SESSION['pending_login_role']);

                log_security_event('Login Complete', 'OTP verified and user logged in', $user_id);
                header('Location: dashboard.php');
                exit;

            } elseif ($purpose === 'forgot_password') {
                $_SESSION['verified_reset_email'] = $email;
                unset($_SESSION['pending_reset_email']);

                header('Location: reset_password.php');
                exit;
            }
        }
    }
}

// Calculate remaining countdown seconds from DB (prevents timer from resetting to 90s on invalid submission)
$remaining_seconds = 90;
$stmt_timer = $pdo->prepare("SELECT expires_at FROM otps WHERE email = ? AND purpose = ? ORDER BY id DESC LIMIT 1");
$stmt_timer->execute([$email, $purpose]);
$otp_timer_row = $stmt_timer->fetch(PDO::FETCH_ASSOC);

if ($otp_timer_row) {
    $expires_timestamp = strtotime($otp_timer_row['expires_at']);
    $remaining_seconds = max(0, $expires_timestamp - time());
}

$page_title = "OTP Verification - Server Health Monitoring";
require_once __DIR__ . '/header.php';
?>

<div class="auth-container">
    <div class="auth-card">
        <div class="auth-header">
            <div class="otp-icon-wrap">
                <i class="fa-solid fa-envelope-circle-check"></i>
            </div>
            <h2>OTP Verification</h2>
            <p>An OTP of 6 digits has been sent to <strong><?php echo htmlspecialchars($email); ?></strong></p>
        </div>

        <?php if (!empty($error)): ?>
            <div class="alert alert-danger">
                <i class="fa-solid fa-triangle-exclamation"></i>
                <span><?php echo htmlspecialchars($error); ?></span>
            </div>
        <?php endif; ?>

        <?php if (!empty($success)): ?>
            <div class="alert alert-success">
                <i class="fa-solid fa-circle-check"></i>
                <span><?php echo htmlspecialchars($success); ?></span>
            </div>
        <?php endif; ?>

        <!-- 90-Second Live Countdown Widget (Persists across invalid attempts) -->
        <div class="timer-box">
            <i class="fa-solid fa-clock timer-icon"></i>
            <span class="timer-text">OTP expires in: <strong id="countdown"><?php echo $remaining_seconds; ?></strong>s</span>
        </div>

        <form action="verify_otp.php?purpose=<?php echo htmlspecialchars($purpose); ?>" method="POST" id="otpForm">
            <input type="hidden" name="purpose" value="<?php echo htmlspecialchars($purpose); ?>">

            <div class="form-group">
                <label for="otp_code">Enter 6-Digit OTP<span class="req-star">*</span></label>
                <div class="input-wrapper">
                    <i class="fa-solid fa-key icon"></i>
                    <input type="text" id="otp_code" name="otp_code" class="form-input otp-input" maxlength="6" placeholder="123456" autocomplete="off" required>
                </div>
            </div>

            <button type="submit" name="verify_btn" id="verifyBtn" class="submit-btn">
                <i class="fa-solid fa-circle-check"></i> Verify OTP
            </button>
        </form>

        <form action="verify_otp.php?purpose=<?php echo htmlspecialchars($purpose); ?>" method="POST" style="margin-top: 1rem;">
            <input type="hidden" name="purpose" value="<?php echo htmlspecialchars($purpose); ?>">
            <button type="submit" name="resend_otp" id="resendBtn" class="resend-btn">
                <i class="fa-solid fa-rotate-right"></i> Resend OTP
            </button>
        </form>
    </div>
</div>

<style>
.auth-container {
    max-width: 480px;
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

.otp-icon-wrap {
    width: 70px;
    height: 70px;
    background: rgba(37, 99, 235, 0.15);
    border: 1px solid rgba(37, 99, 235, 0.3);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 1.2rem auto;
    color: #60a5fa;
    font-size: 2rem;
}

.auth-header {
    text-align: center;
    margin-bottom: 1.5rem;
}

.auth-header h2 {
    font-size: 1.7rem;
    color: #ffffff;
    font-weight: 700;
}

.auth-header p {
    color: #94a3b8;
    font-size: 0.92rem;
}

.timer-box {
    background: rgba(15, 23, 42, 0.8);
    border: 1px solid #334155;
    padding: 0.75rem;
    border-radius: 10px;
    text-align: center;
    margin-bottom: 1.5rem;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 0.6rem;
    color: #fbbf24;
    font-size: 0.95rem;
}

.timer-icon {
    font-size: 1.1rem;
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

.form-input.otp-input {
    width: 100%;
    background: #0f172a;
    border: 1px solid #334155;
    border-radius: 10px;
    padding: 0.85rem 1rem 0.85rem 2.8rem;
    color: #ffffff;
    font-size: 1.3rem;
    letter-spacing: 6px;
    text-align: center;
    font-weight: bold;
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
    box-shadow: 0 4px 15px rgba(37, 99, 235, 0.35);
}

.submit-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(37, 99, 235, 0.5);
}

.submit-btn:disabled {
    opacity: 0.5;
    cursor: not-allowed;
    transform: none;
}

.resend-btn {
    width: 100%;
    background: transparent;
    border: 1px solid #334155;
    color: #94a3b8;
    border-radius: 10px;
    padding: 0.75rem;
    font-size: 0.95rem;
    font-weight: 500;
    cursor: pointer;
    transition: all 0.2s ease;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 0.5rem;
}

.resend-btn:hover {
    color: #ffffff;
    border-color: #64748b;
    background: rgba(255, 255, 255, 0.05);
}
</style>

<script>
let timeLeft = <?php echo $remaining_seconds; ?>;
const countdownEl = document.getElementById('countdown');

if (timeLeft <= 0) {
    countdownEl.textContent = '0';
    document.querySelector('.timer-text').innerHTML = '<span style="color:#ef4444;"><i class="fa-solid fa-circle-xmark"></i> OTP Expired! Click Resend OTP.</span>';
} else {
    const timer = setInterval(() => {
        timeLeft--;
        if (timeLeft >= 0) {
            countdownEl.textContent = timeLeft;
        } else {
            clearInterval(timer);
            countdownEl.textContent = '0';
            document.querySelector('.timer-text').innerHTML = '<span style="color:#ef4444;"><i class="fa-solid fa-circle-xmark"></i> OTP Expired! Click Resend OTP.</span>';
        }
    }, 1000);
}
</script>

<?php require_once __DIR__ . '/footer.php'; ?>
