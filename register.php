<?php
require_once __DIR__ . '/functions.php';

if (isset($_SESSION['user']) || isset($_SESSION['user_id'])) {
    header('Location: dashboard.php');
    exit;
}

$error = '';
$email_val = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = strtolower(trim($_POST['email'] ?? ''));
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';

    $email_val = htmlspecialchars($email);

    // 1. Mandatory field checks
    if (empty($email) || empty($password) || empty($confirm_password)) {
        $error = "All input fields marked with an asterisk (*) are mandatory.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Please enter a valid email address.";
    } elseif ($password !== $confirm_password) {
        $error = "Password and Confirm Password do not match.";
    } else {
        // 2. Validate Password Policy
        $pass_check = validate_password_policy($password);
        if (!$pass_check['valid']) {
            $error = $pass_check['message'];
        } else {
            // 3. Verify Email Uniqueness
            if (check_user_exists('', $email)) { 
                $error = "User with this email already exists.";
            } else {
                $fullName = explode('@', $email)[0]; // Generate dummy fullName
                // 4. Save pending registration details into session
                $_SESSION['pending_registration'] = [
                    'email' => $email,
                    'fullName' => $fullName,
                    'password_hash' => password_hash($password, PASSWORD_DEFAULT),
                    'role' => 'user'
                ];

                // 5. Generate and Send 6-Digit OTP (Expires in 90 seconds)
                generate_and_send_otp($email, 'registration', $fullName);

                // 6. Log security event & redirect to OTP verification
                log_security_event('Registration OTP Sent', 'OTP sent for registration to ' . $email);
                header('Location: verify_otp.php?purpose=registration');
                exit;
            }
        }
    }
}

$page_title = "Register - Server Health Monitoring";
require_once __DIR__ . '/header.php';
?>

<div class="auth-container">
    <div class="auth-card">
        <div class="auth-header">
            <h2>Create Account</h2>
            <p>Join the Server Health Monitoring Platform</p>
        </div>

        <?php if (!empty($error)): ?>
            <div class="alert alert-danger">
                <i class="fa-solid fa-triangle-exclamation"></i>
                <span><?php echo htmlspecialchars($error); ?></span>
            </div>
        <?php endif; ?>

        <form action="register.php" method="POST" id="registerForm" novalidate>
            <div class="form-group">
                <label for="email">Email Address<span class="req-star">*</span></label>
                <div class="input-wrapper">
                    <i class="fa-solid fa-envelope icon"></i>
                    <input type="email" id="email" name="email" class="form-input" placeholder="name@example.com" value="<?php echo $email_val; ?>" readonly onfocus="this.removeAttribute('readonly');" required>
                </div>
            </div>

            <div class="form-group">
                <label for="password">Password<span class="req-star">*</span></label>
                <div class="input-wrapper">
                    <i class="fa-solid fa-lock icon"></i>
                    <input type="password" id="password" name="password" class="form-input" placeholder="Enter secure password" readonly onfocus="this.removeAttribute('readonly');" required>
                    <i class="fa-solid fa-eye toggle-pass" onclick="togglePasswordVisibility('password', this)"></i>
                </div>
                
                <!-- Dynamic Password Requirement Checklist -->
                <div class="pass-rules">
                    <div class="rule-item" id="rule-length"><i class="fa-solid fa-circle-xmark"></i> 9 to 20 characters</div>
                    <div class="rule-item" id="rule-upper"><i class="fa-solid fa-circle-xmark"></i> At least 1 uppercase letter (A-Z)</div>
                    <div class="rule-item" id="rule-lower"><i class="fa-solid fa-circle-xmark"></i> At least 1 lowercase letter (a-z)</div>
                    <div class="rule-item" id="rule-number"><i class="fa-solid fa-circle-xmark"></i> At least 1 numeric digit (0-9)</div>
                    <div class="rule-item" id="rule-special"><i class="fa-solid fa-circle-xmark"></i> Only allowed special character: @</div>
                </div>
            </div>

            <div class="form-group">
                <label for="confirm_password">Confirm Password<span class="req-star">*</span></label>
                <div class="input-wrapper">
                    <i class="fa-solid fa-shield-halved icon"></i>
                    <input type="password" id="confirm_password" name="confirm_password" class="form-input" placeholder="Re-enter password" readonly onfocus="this.removeAttribute('readonly');" required>
                    <i class="fa-solid fa-eye toggle-pass" onclick="togglePasswordVisibility('confirm_password', this)"></i>
                </div>
                <div id="match-msg" class="rule-item" style="margin-top: 5px;"></div>
            </div>

            <button type="submit" class="submit-btn">
                <i class="fa-solid fa-paper-plane"></i> Register & Send OTP
            </button>

            <div class="auth-footer">
                Already have an account? <a href="login.php">Login here</a>
            </div>
        </form>
    </div>
</div>

<style>
.auth-container {
    max-width: 520px;
    margin: 3rem auto;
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

.pass-rules {
    background: #0f172a;
    border: 1px solid #334155;
    border-radius: 8px;
    padding: 0.8rem 1rem;
    margin-top: 0.6rem;
    display: flex;
    flex-direction: column;
    gap: 0.4rem;
}

.rule-item {
    font-size: 0.82rem;
    color: #94a3b8;
    display: flex;
    align-items: center;
    gap: 0.5rem;
    transition: color 0.2s;
}

.rule-item.valid {
    color: #10b981;
}

.rule-item.valid i {
    color: #10b981;
}

.rule-item.invalid {
    color: #f87171;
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

const passInput = document.getElementById('password');
const confirmInput = document.getElementById('confirm_password');

function validateLivePassword() {
    const val = passInput.value;
    
    // Check length (9 - 20)
    updateRule('rule-length', val.length >= 9 && val.length <= 20);
    // Check uppercase
    updateRule('rule-upper', /[A-Z]/.test(val));
    // Check lowercase
    updateRule('rule-lower', /[a-z]/.test(val));
    // Check number
    updateRule('rule-number', /[0-9]/.test(val));
    // Check @ special character and no other special char
    const hasAt = /@/.test(val);
    const noOtherSpecial = !/[^A-Za-z0-9@]/.test(val);
    updateRule('rule-special', hasAt && noOtherSpecial);

    validateMatch();
}

function updateRule(elementId, isValid) {
    const el = document.getElementById(elementId);
    const icon = el.querySelector('i');
    if (isValid) {
        el.className = 'rule-item valid';
        icon.className = 'fa-solid fa-circle-check';
    } else {
        el.className = 'rule-item invalid';
        icon.className = 'fa-solid fa-circle-xmark';
    }
}

function validateMatch() {
    const matchMsg = document.getElementById('match-msg');
    if (confirmInput.value === '') {
        matchMsg.innerHTML = '';
        return;
    }
    if (passInput.value === confirmInput.value) {
        matchMsg.innerHTML = '<i class="fa-solid fa-circle-check" style="color:#10b981;"></i> Passwords match';
        matchMsg.style.color = '#10b981';
    } else {
        matchMsg.innerHTML = '<i class="fa-solid fa-circle-xmark" style="color:#f87171;"></i> Passwords do not match';
        matchMsg.style.color = '#f87171';
    }
}

passInput.addEventListener('input', validateLivePassword);
confirmInput.addEventListener('input', validateMatch);
</script>

<?php require_once __DIR__ . '/footer.php'; ?>
