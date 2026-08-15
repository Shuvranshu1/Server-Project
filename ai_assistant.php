<?php
require_once __DIR__ . '/functions.php';

$is_logged_in = isset($_SESSION['user']) || isset($_SESSION['user_id']);
$user_role = $_SESSION['role'] ?? 'guest';

$page_title = "AI System Assistant - Server Health Monitoring";
require_once __DIR__ . '/header.php';
?>

<div class="ai-page-container">
    <div class="ai-header">
        <div class="ai-badge"><i class="fa-solid fa-robot"></i> Real-Time AI System Assistant</div>
        <h1>Server Health Intelligent Guide</h1>
        <p>Ask real-time questions about how to reset password, register, project features, metrics, backup configuration, alerts, security logs, or system workflows.</p>
    </div>

    <div class="chat-card">
        <div class="chat-messages" id="chatMessages">
            <div class="message bot">
                <div class="bot-avatar"><i class="fa-solid fa-robot"></i></div>
                <div class="msg-bubble">
                    <p>Hello! I am your <strong>Real-Time AI Assistant</strong>. &#128075;</p>
                    <?php if (!$is_logged_in): ?>
                        <p style="margin-top: 0.5rem;">Welcome to the Server Health Monitoring platform! I can help you to troubleshoot errors and provide information about the system.</p>
                        <div class="quick-chips">
                            <button onclick="sendQuickQuery('What is this project about?')"><i class="fa-solid fa-circle-info"></i> What is this project about?</button>
                            <button onclick="sendQuickQuery('How to register in the system?')"><i class="fa-solid fa-user-plus"></i> How to Register?</button>
                            <button onclick="sendQuickQuery('How do I reset my password?')"><i class="fa-solid fa-key"></i> How to Reset Password?</button>
                            <button onclick="sendQuickQuery('What is the password policy?')"><i class="fa-solid fa-lock"></i> Password Policy</button>
                            <button onclick="sendQuickQuery('How does 2-step OTP login work?')"><i class="fa-solid fa-shield-halved"></i> 2-Step OTP Authentication</button>
                            <button onclick="sendQuickQuery('How to contact support?')"><i class="fa-solid fa-envelope"></i> Contact Support</button>
                        </div>
                    <?php else: ?>
                        <p style="margin-top: 0.5rem;">Welcome back! Use the quick action buttons below or ask any command to switch modules and manage your infrastructure.</p>
                        <div class="quick-chips">
                            <button onclick="sendQuickQuery('Show me Real-Time Alerts')"><i class="fa-solid fa-bell"></i> Real-Time Alerts</button>
                            <button onclick="sendQuickQuery('Launch Grafana Analytics')"><i class="fa-solid fa-chart-line"></i> Grafana Analytics</button>
                            <button onclick="sendQuickQuery('Open Backup & Recovery')"><i class="fa-solid fa-database"></i> Backup & Recovery</button>
                            <button onclick="sendQuickQuery('View Security Audit Logs')"><i class="fa-solid fa-shield-halved"></i> Security Logs</button>
                            <button onclick="sendQuickQuery('Generate System Health Reports')"><i class="fa-solid fa-file-invoice"></i> System Reports</button>
                            <?php if ($user_role === 'admin'): ?>
                                <button onclick="sendQuickQuery('Open User Management')"><i class="fa-solid fa-users-gear"></i> User Management</button>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <div class="chat-input-bar">
            <input type="text" id="userInput" placeholder="<?php echo $is_logged_in ? "Ask AI Assistant or type command (e.g. 'Switch to Grafana', 'Show backups', 'View security logs')..." : "Ask AI Assistant (e.g. 'How to register?', 'How to reset password?', 'What is this project about?')..."; ?>" onkeypress="if(event.key==='Enter') sendMessage()">
            <button onclick="sendMessage()"><i class="fa-solid fa-paper-plane"></i> Send</button>
        </div>
    </div>
</div>

<style>
.ai-page-container { max-width: 920px; margin: 2.5rem auto; padding: 0 1.5rem; }
.ai-header { text-align: center; margin-bottom: 2rem; }
.ai-badge { background: rgba(168, 85, 247, 0.15); color: #c084fc; border: 1px solid rgba(168, 85, 247, 0.3); padding: 0.4rem 1rem; border-radius: 20px; font-size: 0.85rem; font-weight: 600; display: inline-block; margin-bottom: 0.8rem; }
.ai-header h1 { font-size: 2.2rem; color: #ffffff; font-weight: 700; }
.ai-header p { color: #94a3b8; margin-top: 0.5rem; }
.chat-card { background: #1e293b; border: 1px solid rgba(255, 255, 255, 0.1); border-radius: 18px; overflow: hidden; display: flex; flex-direction: column; height: 600px; box-shadow: 0 25px 50px rgba(0, 0, 0, 0.4); }
.chat-messages { flex: 1; padding: 1.5rem; overflow-y: auto; display: flex; flex-direction: column; gap: 1.2rem; }
.message { display: flex; gap: 1rem; max-width: 88%; }
.message.bot { align-self: flex-start; }
.message.user { align-self: flex-end; flex-direction: row-reverse; }
.bot-avatar { width: 40px; height: 40px; background: linear-gradient(135deg, #a855f7, #6366f1); color: #ffffff; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 1.2rem; flex-shrink: 0; }
.msg-bubble { background: #0f172a; border: 1px solid #334155; color: #f1f5f9; padding: 1rem 1.2rem; border-radius: 14px; font-size: 0.95rem; line-height: 1.6; }
.message.user .msg-bubble { background: #2563eb; border-color: #3b82f6; color: #ffffff; }
.quick-chips { display: flex; flex-wrap: wrap; gap: 0.5rem; margin-top: 1rem; }
.quick-chips button { background: rgba(255, 255, 255, 0.06); border: 1px solid #334155; color: #60a5fa; padding: 0.45rem 0.85rem; border-radius: 20px; font-size: 0.82rem; cursor: pointer; transition: all 0.2s ease; display: flex; align-items: center; gap: 0.4rem; }
.quick-chips button:hover { background: rgba(37, 99, 235, 0.25); border-color: #3b82f6; color: #ffffff; }
.chat-input-bar { padding: 1rem 1.5rem; background: #0f172a; border-top: 1px solid #334155; display: flex; gap: 0.8rem; }
.chat-input-bar input { flex: 1; background: #1e293b; border: 1px solid #334155; border-radius: 10px; padding: 0.8rem 1.2rem; color: #ffffff; font-size: 0.95rem; outline: none; }
.chat-input-bar input:focus { border-color: #a855f7; }
.chat-input-bar button { background: linear-gradient(135deg, #a855f7, #6366f1); color: #ffffff; border: none; border-radius: 10px; padding: 0.8rem 1.5rem; font-weight: 600; cursor: pointer; display: flex; align-items: center; gap: 0.5rem; }
.chat-input-bar button:hover { opacity: 0.9; }
.nav-link-btn { background: #2563eb; color: #ffffff !important; padding: 0.4rem 0.9rem; border-radius: 6px; text-decoration: none; font-weight: 600; font-size: 0.85rem; display: inline-flex; align-items: center; gap: 0.4rem; margin-top: 0.6rem; }
.nav-link-btn:hover { background: #1d4ed8; }
.typing-dots { display: flex; gap: 4px; align-items: center; padding: 4px 0; }
.typing-dots span { width: 6px; height: 6px; background: #a855f7; border-radius: 50%; animation: typing 1.4s infinite ease-in-out both; }
.typing-dots span:nth-child(1) { animation-delay: -0.32s; }
.typing-dots span:nth-child(2) { animation-delay: -0.16s; }
@keyframes typing { 0%, 80%, 100% { transform: scale(0); } 40% { transform: scale(1); } }
</style>

<script>
const IS_LOGGED_IN = <?php echo $is_logged_in ? 'true' : 'false'; ?>;
const USER_ROLE = <?php echo json_encode($user_role); ?>;

function sendQuickQuery(text) { document.getElementById('userInput').value = text; sendMessage(); }

function sendMessage() {
    const input = document.getElementById('userInput');
    const text = input.value.trim();
    if (!text) return;

    appendUserMessage(text);
    input.value = '';

    const typingId = appendTypingIndicator();

    fetch('ai_api.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ query: text })
    })
    .then(res => res.json())
    .then(data => {
        removeTypingIndicator(typingId);
        if (data && data.response) {
            appendBotMessage(data.response);
        } else {
            appendBotMessage(generateAIResponse(text));
        }
    })
    .catch(err => {
        removeTypingIndicator(typingId);
        appendBotMessage(generateAIResponse(text));
    });
}

function appendUserMessage(text) {
    const container = document.getElementById('chatMessages');
    const msgDiv = document.createElement('div');
    msgDiv.className = 'message user';
    msgDiv.innerHTML = `<div class="msg-bubble">${escapeHtml(text)}</div>`;
    container.appendChild(msgDiv);
    container.scrollTop = container.scrollHeight;
}

function appendTypingIndicator() {
    const container = document.getElementById('chatMessages');
    const id = 'typing_' + Date.now();
    const msgDiv = document.createElement('div');
    msgDiv.className = 'message bot';
    msgDiv.id = id;
    msgDiv.innerHTML = `<div class="bot-avatar"><i class="fa-solid fa-robot"></i></div><div class="msg-bubble"><div class="typing-dots"><span></span><span></span><span></span></div></div>`;
    container.appendChild(msgDiv);
    container.scrollTop = container.scrollHeight;
    return id;
}

function removeTypingIndicator(id) {
    const el = document.getElementById(id);
    if (el) el.remove();
}

function appendBotMessage(htmlContent) {
    const container = document.getElementById('chatMessages');
    const msgDiv = document.createElement('div');
    msgDiv.className = 'message bot';
    msgDiv.innerHTML = `<div class="bot-avatar"><i class="fa-solid fa-robot"></i></div><div class="msg-bubble">${htmlContent}</div>`;
    container.appendChild(msgDiv);
    container.scrollTop = container.scrollHeight;
}

function generateAIResponse(query) {
    const q = query.toLowerCase().trim();

    // 1. Specific Action Intent: Registration Workflow
    if (q.includes('register') || q.includes('registration') || q.includes('sign up') || q.includes('signup') || q.includes('create account')) {
        return `
        <p><strong>&#128221; How to Register on the Server Health Monitoring System:</strong></p>
        <ol style="margin-left: 1.2rem; padding-left: 0; line-height: 1.7; color: #cbd5e1; margin-top: 0.4rem;">
          <li><strong>Step 1 (Visit Registration):</strong> Click <strong>Register</strong> in the top navigation bar or navigate directly to <code>register.php</code>.</li>
          <li><strong>Step 2 (Enter Account Details):</strong> Fill in your <strong>Full Name</strong>, <strong>Email Address</strong>, and a secure <strong>Password</strong> conforming to system policy rules:
            <ul style="margin-top:0.2rem; margin-bottom:0.2rem; font-size:0.85rem; color:#94a3b8;">
              <li>9 to 20 characters in length</li>
              <li>At least 1 uppercase letter (A-Z) & 1 lowercase letter (a-z)</li>
              <li>At least 1 numeric digit (0-9)</li>
              <li>Allowed special character: <code>@</code> only</li>
            </ul>
          </li>
          <li><strong>Step 3 (Submit & Receive OTP):</strong> Click <strong>Register</strong>. The system creates an unverified account record and dispatches a 6-digit One-Time Password (OTP) valid for <strong>90 seconds</strong> to your email inbox.</li>
          <li><strong>Step 4 (Verify OTP):</strong> You are automatically taken to <code>verify_otp.php</code>. Enter the 6-digit OTP code received in your email and click <strong>Verify OTP</strong>.</li>
          <li><strong>Step 5 (Welcome Email & Login):</strong> Upon successful verification, the system sends an automated <strong>Registration Successful Welcome Email</strong> to your inbox, sets your account status to verified, and redirects you to <code>login.php</code> with a 3.5-second auto-dismissing success popup!</li>
        </ol>
        <div style="margin-top: 0.8rem;">
          <a href="register.php" class="nav-link-btn"><i class="fa-solid fa-user-plus"></i> Go to Registration Page</a>
        </div>`;
    }

    // 2. Specific Action Intent: Database Backup & Recovery
    if (q.includes('backup') || q.includes('back up') || q.includes('restore') || q.includes('recovery') || q.includes('snapshot')) {
        return `
        <p><strong>&#128190; Database Backup & Disaster Recovery in the Application:</strong></p>
        <p style="color: #cbd5e1; line-height: 1.6; margin-top: 0.3rem;">
          Our platform features a complete database backup and disaster recovery module located on <code>backup_management.php</code>:
        </p>
        <ol style="margin-left: 1.2rem; padding-left: 0; line-height: 1.7; color: #cbd5e1; margin-top: 0.4rem;">
          <li><strong>Step 1 (Manual Snapshot Backups):</strong> Click <strong>Create Backup Now</strong> on <code>backup_management.php</code> to instantly dump and save a complete timestamped SQL database snapshot file.</li>
          <li><strong>Step 2 (Automated Scheduled Backups):</strong> The system supports background cron job schedules to automatically create daily database snapshots, ensuring zero loss of user records, threshold alerts, or audit logs.</li>
          <li><strong>Step 3 (Backup History & Download):</strong> Inspect stored backup snapshot files with details on file size, creation timestamp, and click <strong>Download</strong> to save local <code>.sql</code> backup files to your storage.</li>
          <li><strong>Step 4 (1-Click Disaster Recovery / Restore):</strong> Select any stored database snapshot file from the recovery list and click <strong>Restore</strong>. The system executes the SQL recovery script, restores all database tables (users, alerts, logs, metric thresholds), and recovers your database state with 100% data integrity!</li>
        </ol>
        ${IS_LOGGED_IN ? '<div style="margin-top: 0.8rem;"><a href="backup_management.php" class="nav-link-btn"><i class="fa-solid fa-database"></i> Open Backup Management</a></div>' : ''}`;
    }

    // 3. Specific Action Intent: Password Reset / Recovery
    if (q.includes('reset') || q.includes('forgot') || q.includes('recover password') || q.includes('change password') || q.includes('lost password')) {
        return `
        <p><strong>&#128273; How to Reset Your Password in the Application:</strong></p>
        <ol style="margin-left: 1.2rem; padding-left: 0; line-height: 1.7; color: #cbd5e1; margin-top: 0.4rem;">
          <li><strong>Step 1 (Request Reset):</strong> Click on <strong>Forgot Password?</strong> on the login page or visit <code>forgot_password.php</code>.</li>
          <li><strong>Step 2 (Enter Email):</strong> Enter your registered <strong>Email Address</strong> and click <strong>Send OTP</strong>.</li>
          <li><strong>Step 3 (Receive Security OTP):</strong> The system generates a 6-digit One-Time Password (OTP) valid for <strong>90 seconds</strong> and dispatches it to your email inbox.</li>
          <li><strong>Step 4 (Verify OTP):</strong> Enter the 6-digit OTP on <code>forgot_password.php</code> to verify your identity.</li>
          <li><strong>Step 5 (Set New Password):</strong> Once verified, you are taken to <code>reset_password.php</code> to enter your <strong>New Password</strong> (enforcing 9-20 chars, A-Z, a-z, 0-9, '@' policy).</li>
          <li><strong>Step 6 (Complete & Log In):</strong> Submit your new password. A security audit log is recorded, and you can log in immediately with your updated password!</li>
        </ol>
        <div style="margin-top: 0.8rem;">
          <a href="forgot_password.php" class="nav-link-btn"><i class="fa-solid fa-key"></i> Go to Forgot Password Page</a>
        </div>`;
    }

    // 4. Navigation & Module Switching Commands (After Login)
    if (IS_LOGGED_IN && (q.includes('switch') || q.includes('navigate') || q.includes('module') || q.includes('open') || q.includes('go to') || q.includes('launch') || q.includes('show'))) {
        return `
        <p><strong>&#128640; Module Switch Navigation Console:</strong></p>
        <p style="color: #cbd5e1; line-height: 1.6;">Select any active module below to navigate directly to it:</p>
        <div style="display:flex; flex-wrap:wrap; gap:0.5rem; margin-top:0.6rem;">
          <a href="dashboard.php" class="nav-link-btn"><i class="fa-solid fa-gauge-high"></i> Dashboard</a>
          <a href="real_time_alerts.php" class="nav-link-btn"><i class="fa-solid fa-bell"></i> Real-Time Alerts</a>
          <a href="grafana.php" class="nav-link-btn"><i class="fa-solid fa-chart-line"></i> Grafana Console</a>
          <a href="backup_management.php" class="nav-link-btn"><i class="fa-solid fa-database"></i> Backup & Recovery</a>
          <a href="security_logs.php" class="nav-link-btn"><i class="fa-solid fa-shield-halved"></i> Security Logs</a>
          <a href="reports.php" class="nav-link-btn"><i class="fa-solid fa-file-invoice"></i> System Reports</a>
          ${USER_ROLE === 'admin' ? '<a href="users.php" class="nav-link-btn"><i class="fa-solid fa-users-gear"></i> User Management</a>' : ''}
        </div>`;
    }

    // 5. Specific Action Intent: Password Policy Rules
    if (q.includes('policy') || q.includes('rule') || q.includes('requirement') || q.includes('format')) {
        return `
        <p><strong>&#128274; Application Password Policy Rules:</strong></p>
        <p style="color: #cbd5e1; line-height: 1.6; margin-top: 0.3rem;">All user passwords across registration, admin creation, and password resets must strictly conform to these validation criteria:</p>
        <div style="background: #0f172a; padding: 14px 18px; border-radius: 10px; border: 1px solid #334155; margin-top: 8px; font-size: 0.9rem; color: #cbd5e1;">
          &bull; <strong>Length:</strong> Must be <strong>9 to 20 characters</strong> long.<br>
          &bull; <strong>Uppercase:</strong> At least <strong>1 uppercase letter (A-Z)</strong>.<br>
          &bull; <strong>Lowercase:</strong> At least <strong>1 lowercase letter (a-z)</strong>.<br>
          &bull; <strong>Numeric Digit:</strong> At least <strong>1 digit (0-9)</strong>.<br>
          &bull; <strong>Special Character:</strong> Only the <strong><code>@</code></strong> symbol is permitted (no other special characters).
        </div>`;
    }

    // 6. Generic Project Overview (Matched ONLY if no specific action intent matched above)
    if (q.includes('project') || q.includes('about') || q.includes('overview') || q.includes('what is this')) {
        return `
        <p><strong>&#128187; About the Server Health Monitoring System:</strong></p>
        <p style="color: #cbd5e1; line-height: 1.6; margin-top: 0.3rem;">
          This platform is an enterprise-grade infrastructure monitoring & security management web application. It provides real-time server telemetry tracking (CPU %, RAM %, Disk Space, Network Mbps), automated 2-step OTP security, customizable alert threshold rules, Grafana charts, database backups, and disaster recovery.
        </p>
        <div style="background: #0f172a; padding: 12px 15px; border-radius: 10px; border: 1px solid #334155; margin-top: 10px; font-size: 0.88rem; color: #cbd5e1; line-height: 1.8;">
          <strong>Core Modules & Business Functions:</strong><br>
          &bull; <strong>Real-Time Live Telemetry:</strong> CPU %, RAM %, Disk Space, & Network Throughput.<br>
          &bull; <strong>2-Step OTP Authentication:</strong> 6-digit email verification for login and registration.<br>
          &bull; <strong>Dynamic Threshold Alerts:</strong> Custom warning/critical rules with automated SMTP downtime email alerts.<br>
          &bull; <strong>Grafana Analytics:</strong> Interactive live charts and historical trend visualizations.<br>
          &bull; <strong>Backup Management:</strong> Automated database snapshots and 1-click disaster recovery.<br>
          &bull; <strong>Security Audit Logs:</strong> System-wide audit event tracking.<br>
          &bull; <strong>Reports & Vlogs:</strong> Exportable performance summaries and technical guides.
        </div>`;
    }

    // Default Fallback
    if (IS_LOGGED_IN) {
        return `
        <p>I am your <strong>Server Health AI Assistant</strong>. Select any module below to jump directly to it or ask any question:</p>
        <div style="display:flex; flex-wrap:wrap; gap:0.5rem; margin-top:0.6rem;">
          <a href="dashboard.php" class="nav-link-btn"><i class="fa-solid fa-gauge-high"></i> Dashboard</a>
          <a href="real_time_alerts.php" class="nav-link-btn"><i class="fa-solid fa-bell"></i> Real-Time Alerts</a>
          <a href="grafana.php" class="nav-link-btn"><i class="fa-solid fa-chart-line"></i> Grafana Console</a>
          <a href="backup_management.php" class="nav-link-btn"><i class="fa-solid fa-database"></i> Backup & Recovery</a>
          <a href="security_logs.php" class="nav-link-btn"><i class="fa-solid fa-shield-halved"></i> Security Logs</a>
          <a href="reports.php" class="nav-link-btn"><i class="fa-solid fa-file-invoice"></i> System Reports</a>
          ${USER_ROLE === 'admin' ? '<a href="users.php" class="nav-link-btn"><i class="fa-solid fa-users-gear"></i> User Management</a>' : ''}
        </div>`;
    }

    return `
    <p>I am your <strong>Server Health AI Assistant</strong>. Regarding your query <strong>"${escapeHtml(query)}"</strong>, here are top topics I can help you with before logging in:</p>
    <div style="margin-top:0.6rem; display:flex; flex-direction:column; gap:0.4rem; font-size:0.88rem; color:#cbd5e1;">
      <div>&bull; <strong>Registration:</strong> Ask <em>"How to register in the system?"</em></div>
      <div>&bull; <strong>Password Reset:</strong> Ask <em>"How do I reset my password?"</em></div>
      <div>&bull; <strong>Password Policy:</strong> Ask <em>"What is the password policy?"</em></div>
      <div>&bull; <strong>Project Overview:</strong> Ask <em>"What is this project about?"</em></div>
    </div>`;
}

function escapeHtml(text) { return text.replace(/&/g, "&amp;").replace(/</g, "&lt;").replace(/>/g, "&gt;"); }
</script>

<?php require_once __DIR__ . '/footer.php'; ?>
