<?php
require_once __DIR__ . '/functions.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['error' => 'Invalid request method']);
    exit;
}

$raw = file_get_contents('php://input');
$input = json_decode($raw, true);
$query = trim($input['query'] ?? $_POST['query'] ?? '');

if (empty($query)) {
    echo json_encode(['error' => 'Empty query']);
    exit;
}

$is_logged_in = isset($_SESSION['user']) || isset($_SESSION['user_id']);
$user_role = $_SESSION['role'] ?? 'guest';

// Intelligent Intent Classification & Custom Response Generation
$ai_response = process_intelligent_query($query, $is_logged_in, $user_role);

echo json_encode([
    'success' => true,
    'query' => $query,
    'is_logged_in' => $is_logged_in,
    'response' => $ai_response
]);
exit;

/**
 * Advanced Priority Intent & Business Knowledge Engine
 */
function process_intelligent_query($query, $is_logged_in, $user_role) {
    $q = strtolower(trim($query));

    // 1. Specific Action Intent: Registration Workflow (Checked FIRST before generic words like 'system')
    if (strpos($q, 'register') !== false || strpos($q, 'registration') !== false || strpos($q, 'sign up') !== false || strpos($q, 'signup') !== false || strpos($q, 'create account') !== false) {
        return "
        <p><strong>&#128221; How to Register on the Server Health Monitoring System:</strong></p>
        <ol style='margin-left: 1.2rem; padding-left: 0; line-height: 1.7; color: #cbd5e1; margin-top: 0.4rem;'>
          <li><strong>Step 1 (Visit Registration):</strong> Click <strong>Register</strong> in the top navigation bar or navigate directly to <code>register.php</code>.</li>
          <li><strong>Step 2 (Enter Account Details):</strong> Fill in your <strong>Full Name</strong>, <strong>Email Address</strong>, and a secure <strong>Password</strong> conforming to system policy rules:
            <ul style='margin-top:0.2rem; margin-bottom:0.2rem; font-size:0.85rem; color:#94a3b8;'>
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
        <div style='margin-top: 0.8rem;'>
          <a href='register.php' class='nav-link-btn'><i class='fa-solid fa-user-plus'></i> Go to Registration Page</a>
        </div>";
    }

    // 2. Specific Action Intent: Database Backup & Recovery
    if (strpos($q, 'backup') !== false || strpos($q, 'back up') !== false || strpos($q, 'restore') !== false || strpos($q, 'recovery') !== false || strpos($q, 'snapshot') !== false) {
        return "
        <p><strong>&#128190; Database Backup & Disaster Recovery in the Application:</strong></p>
        <p style='color: #cbd5e1; line-height: 1.6; margin-top: 0.3rem;'>
          Our platform features a complete database backup and disaster recovery module located on <code>backup_management.php</code>:
        </p>
        <ol style='margin-left: 1.2rem; padding-left: 0; line-height: 1.7; color: #cbd5e1; margin-top: 0.4rem;'>
          <li><strong>Step 1 (Manual Snapshot Backups):</strong> Click <strong>Create Backup Now</strong> on <code>backup_management.php</code> to instantly dump and save a complete timestamped SQL database snapshot file.</li>
          <li><strong>Step 2 (Automated Scheduled Backups):</strong> The system supports background cron job schedules to automatically create daily database snapshots, ensuring zero loss of user records, threshold alerts, or audit logs.</li>
          <li><strong>Step 3 (Backup History & Download):</strong> Inspect stored backup snapshot files with details on file size, creation timestamp, and click <strong>Download</strong> to save local <code>.sql</code> backup files to your storage.</li>
          <li><strong>Step 4 (1-Click Disaster Recovery / Restore):</strong> Select any stored database snapshot file from the recovery list and click <strong>Restore</strong>. The system executes the SQL recovery script, restores all database tables (users, alerts, logs, metric thresholds), and recovers your database state with 100% data integrity!</li>
        </ol>
        " . ($is_logged_in ? "<div style='margin-top: 0.8rem;'><a href='backup_management.php' class='nav-link-btn'><i class='fa-solid fa-database'></i> Open Backup Management</a></div>" : "");
    }

    // 3. Specific Action Intent: Password Reset / Recovery
    if (strpos($q, 'reset') !== false || strpos($q, 'forgot') !== false || strpos($q, 'recover password') !== false || strpos($q, 'change password') !== false || strpos($q, 'lost password') !== false) {
        return "
        <p><strong>&#128273; How to Reset Your Password in the Application:</strong></p>
        <ol style='margin-left: 1.2rem; padding-left: 0; line-height: 1.7; color: #cbd5e1; margin-top: 0.4rem;'>
          <li><strong>Step 1 (Request Reset):</strong> Click on <strong>Forgot Password?</strong> on the login page or visit <code>forgot_password.php</code>.</li>
          <li><strong>Step 2 (Enter Email):</strong> Enter your registered <strong>Email Address</strong> and click <strong>Send OTP</strong>.</li>
          <li><strong>Step 3 (Receive Security OTP):</strong> The system generates a 6-digit One-Time Password (OTP) valid for <strong>90 seconds</strong> and dispatches it to your email inbox.</li>
          <li><strong>Step 4 (Verify OTP):</strong> Enter the 6-digit OTP on <code>forgot_password.php</code> to verify your identity.</li>
          <li><strong>Step 5 (Set New Password):</strong> Once verified, you are taken to <code>reset_password.php</code> to enter your <strong>New Password</strong> (enforcing 9-20 chars, A-Z, a-z, 0-9, '@' policy).</li>
          <li><strong>Step 6 (Complete & Log In):</strong> Submit your new password. A security audit log is recorded, and you can log in immediately with your updated password!</li>
        </ol>
        <div style='margin-top: 0.8rem;'>
          <a href='forgot_password.php' class='nav-link-btn'><i class='fa-solid fa-key'></i> Go to Forgot Password Page</a>
        </div>";
    }

    // 4. Navigation & Module Switching Commands (After Login)
    if ($is_logged_in && (strpos($q, 'switch') !== false || strpos($q, 'navigate') !== false || strpos($q, 'module') !== false || strpos($q, 'open') !== false || strpos($q, 'go to') !== false || strpos($q, 'launch') !== false || strpos($q, 'show') !== false)) {
        return "
        <p><strong>&#128640; Module Switch Navigation Console:</strong></p>
        <p style='color: #cbd5e1; line-height: 1.6;'>Select any active module below to navigate directly to it:</p>
        <div style='display:flex; flex-wrap:wrap; gap:0.5rem; margin-top:0.6rem;'>
          <a href='dashboard.php' class='nav-link-btn'><i class='fa-solid fa-gauge-high'></i> Dashboard</a>
          <a href='real_time_alerts.php' class='nav-link-btn'><i class='fa-solid fa-bell'></i> Real-Time Alerts</a>
          <a href='grafana.php' class='nav-link-btn'><i class='fa-solid fa-chart-line'></i> Grafana Console</a>
          <a href='backup_management.php' class='nav-link-btn'><i class='fa-solid fa-database'></i> Backup & Recovery</a>
          <a href='security_logs.php' class='nav-link-btn'><i class='fa-solid fa-shield-halved'></i> Security Logs</a>
          <a href='reports.php' class='nav-link-btn'><i class='fa-solid fa-file-invoice'></i> System Reports</a>
          " . ($user_role === 'admin' ? "<a href='users.php' class='nav-link-btn'><i class='fa-solid fa-users-gear'></i> User Management</a>" : "") . "
        </div>";
    }

    // 5. Specific Action Intent: Password Policy Rules
    if (strpos($q, 'policy') !== false || strpos($q, 'rule') !== false || strpos($q, 'requirement') !== false || strpos($q, 'format') !== false) {
        return "
        <p><strong>&#128274; Application Password Policy Rules:</strong></p>
        <p style='color: #cbd5e1; line-height: 1.6; margin-top: 0.3rem;'>All user passwords across registration, admin creation, and password resets must strictly conform to these validation criteria:</p>
        <div style='background: #0f172a; padding: 14px 18px; border-radius: 10px; border: 1px solid #334155; margin-top: 8px; font-size: 0.9rem; color: #cbd5e1;'>
          &bull; <strong>Length:</strong> Must be <strong>9 to 20 characters</strong> long.<br>
          &bull; <strong>Uppercase:</strong> At least <strong>1 uppercase letter (A-Z)</strong>.<br>
          &bull; <strong>Lowercase:</strong> At least <strong>1 lowercase letter (a-z)</strong>.<br>
          &bull; <strong>Numeric Digit:</strong> At least <strong>1 digit (0-9)</strong>.<br>
          &bull; <strong>Special Character:</strong> Only the <strong><code>@</code></strong> symbol is permitted (no other special characters).
        </div>";
    }

    // 6. Specific Action Intent: 2-Step OTP Login
    if (strpos($q, 'login') !== false || strpos($q, 'log in') !== false || strpos($q, 'signin') !== false || strpos($q, 'sign in') !== false || strpos($q, 'otp') !== false || strpos($q, '2-step') !== false) {
        return "
        <p><strong>&#128274; 2-Step OTP Authentication & Login:</strong></p>
        <ol style='margin-left: 1.2rem; padding-left: 0; line-height: 1.7; color: #cbd5e1; margin-top: 0.4rem;'>
          <li>Visit <code>login.php</code> and enter your Username, Full Name, or Email Address and Password.</li>
          <li>Upon valid password verification, the system generates a 6-digit OTP (valid for 90 seconds) and dispatches it to your email address.</li>
          <li>Enter the OTP on <code>verify_otp.php</code> to log in securely.</li>
        </ol>
        <a href='login.php' class='nav-link-btn'><i class='fa-solid fa-right-to-bracket'></i> Go to Login Page</a>";
    }

    // 7. Specific Action Intent: Threshold Alerts
    if (strpos($q, 'alert') !== false || strpos($q, 'threshold') !== false || strpos($q, 'downtime') !== false || strpos($q, 'notification') !== false) {
        return "
        <p><strong>&#128274; Real-Time Metric Thresholds & Alerts:</strong></p>
        <p style='color: #cbd5e1; line-height: 1.6;'>
          Configure custom warning/critical threshold limits for CPU %, Memory %, Disk %, or Network throughput on <code>real_time_alerts.php</code>.
        </p>
        <p style='color: #cbd5e1; line-height: 1.6; margin-top: 0.4rem;'>
          When live server metrics breach a rule, real-time SSE notifications update the header bell, and automated SMTP downtime emails are dispatched from <code>admin.servermonitoring@gmail.com</code>.
        </p>
        " . ($is_logged_in ? "<a href='real_time_alerts.php' class='nav-link-btn'><i class='fa-solid fa-bell'></i> Real-Time Alerts</a>" : "");
    }

    // 8. Specific Action Intent: Grafana Analytics
    if (strpos($q, 'grafana') !== false || strpos($q, 'chart') !== false || strpos($q, 'graph') !== false || strpos($q, 'analytics') !== false) {
        return "
        <p><strong>&#128200; Grafana Analytics Console:</strong></p>
        <p style='color: #cbd5e1; line-height: 1.6;'>
          Visualize live and historical server performance metrics through interactive Grafana charts on <code>grafana.php</code>. Monitor CPU utilization, RAM allocation, Disk I/O, and Network rate trends.
        </p>
        " . ($is_logged_in ? "<a href='grafana.php' class='nav-link-btn'><i class='fa-solid fa-chart-line'></i> Launch Grafana Console</a>" : "");
    }

    // 9. Specific Action Intent: Security Audit Logs
    if (strpos($q, 'security') !== false || strpos($q, 'audit') !== false || strpos($q, 'event log') !== false) {
        return "
        <p><strong>&#128737;&#65039; Security Audit Event Logs:</strong></p>
        <p style='color: #cbd5e1; line-height: 1.6;'>
          Inspect security event records on <code>security_logs.php</code>. Users can view their own audit trail (logins, OTP dispatches, password changes), while Admins can filter by specific user accounts or view system-wide events.
        </p>
        " . ($is_logged_in ? "<a href='security_logs.php' class='nav-link-btn'><i class='fa-solid fa-shield-halved'></i> Security Logs</a>" : "");
    }

    // 10. Specific Action Intent: Reports
    if (strpos($q, 'report') !== false || strpos($q, 'export') !== false || strpos($q, 'pdf') !== false) {
        return "
        <p><strong>&#128196; Infrastructure Performance Reports:</strong></p>
        <p style='color: #cbd5e1; line-height: 1.6;'>
          Generate comprehensive performance summaries across custom date ranges on <code>reports.php</code> and export downloadable text/PDF reports.
        </p>
        " . ($is_logged_in ? "<a href='reports.php' class='nav-link-btn'><i class='fa-solid fa-file-invoice'></i> System Reports</a>" : "");
    }

    // 11. Specific Action Intent: Vlogs & Support
    if (strpos($q, 'vlog') !== false || strpos($q, 'article') !== false || strpos($q, 'contact') !== false || strpos($q, 'support') !== false || strpos($q, 'help') !== false) {
        return "
        <p><strong>&#128240; Technical Vlogs & Support Inquiry:</strong></p>
        <p style='color: #cbd5e1; line-height: 1.6;'>
          Read technical articles on <code>vlog.php</code> or send support inquiries directly to administrators via <code>contact.php</code>.
        </p>
        <div style='display:flex; gap:0.5rem; flex-wrap:wrap; margin-top:0.5rem;'>
          <a href='vlog.php' class='nav-link-btn'><i class='fa-solid fa-newspaper'></i> Read Vlogs</a>
          <a href='contact.php' class='nav-link-btn'><i class='fa-solid fa-envelope'></i> Contact Support</a>
        </div>";
    }

    // 12. Generic Project Overview (Matched ONLY if no specific action intent matched above)
    if (strpos($q, 'project') !== false || strpos($q, 'about') !== false || strpos($q, 'overview') !== false || strpos($q, 'what is this') !== false) {
        return "
        <p><strong>&#128187; About the Server Health Monitoring System:</strong></p>
        <p style='color: #cbd5e1; line-height: 1.6; margin-top: 0.3rem;'>
          This platform is an enterprise-grade infrastructure monitoring & security management web application. It provides real-time server telemetry tracking, automated 2-step OTP security, customizable alert threshold rules, and disaster recovery tools.
        </p>
        <div style='background: #0f172a; padding: 12px 15px; border-radius: 10px; border: 1px solid #334155; margin-top: 10px; font-size: 0.88rem; color: #cbd5e1; line-height: 1.8;'>
          <strong>Core Modules & Business Functions:</strong><br>
          &bull; <strong>Real-Time Live Telemetry:</strong> CPU %, RAM %, Disk Space, & Network Throughput.<br>
          &bull; <strong>2-Step OTP Authentication:</strong> 6-digit email verification for login and registration.<br>
          &bull; <strong>Dynamic Threshold Alerts:</strong> Custom warning/critical rules with automated SMTP downtime email alerts.<br>
          &bull; <strong>Grafana Analytics:</strong> Interactive live charts and historical trend visualizations.<br>
          &bull; <strong>Backup Management:</strong> Automated database snapshots and 1-click disaster recovery.<br>
          &bull; <strong>Security Audit Logs:</strong> System-wide audit event tracking.<br>
          &bull; <strong>Reports & Vlogs:</strong> Exportable performance summaries and technical guides.
        </div>";
    }

    // Default Fallback
    if ($is_logged_in) {
        return "
        <p>I am your <strong>Server Health AI Assistant</strong>. Regarding your query <strong>\"" . htmlspecialchars($query) . "\"</strong>, select a module to jump directly to it or ask any question:</p>
        <div style='display:flex; flex-wrap:wrap; gap:0.5rem; margin-top:0.6rem;'>
          <a href='dashboard.php' class='nav-link-btn'><i class='fa-solid fa-gauge-high'></i> Dashboard</a>
          <a href='real_time_alerts.php' class='nav-link-btn'><i class='fa-solid fa-bell'></i> Real-Time Alerts</a>
          <a href='grafana.php' class='nav-link-btn'><i class='fa-solid fa-chart-line'></i> Grafana Console</a>
          <a href='backup_management.php' class='nav-link-btn'><i class='fa-solid fa-database'></i> Backup & Recovery</a>
          <a href='security_logs.php' class='nav-link-btn'><i class='fa-solid fa-shield-halved'></i> Security Logs</a>
          <a href='reports.php' class='nav-link-btn'><i class='fa-solid fa-file-invoice'></i> System Reports</a>
          " . ($user_role === 'admin' ? "<a href='users.php' class='nav-link-btn'><i class='fa-solid fa-users-gear'></i> User Management</a>" : "") . "
        </div>";
    }

    return "
    <p>I am your <strong>Server Health AI Assistant</strong>. Regarding your query <strong>\"" . htmlspecialchars($query) . "\"</strong>, here are top topics I can help you with before logging in:</p>
    <div style='margin-top:0.6rem; display:flex; flex-direction:column; gap:0.4rem; font-size:0.88rem; color:#cbd5e1;'>
      <div>&bull; <strong>Registration:</strong> Ask <em>\"How to register in the system?\"</em></div>
      <div>&bull; <strong>Password Reset:</strong> Ask <em>\"How do I reset my password?\"</em></div>
      <div>&bull; <strong>Password Policy:</strong> Ask <em>\"What is the password policy?\"</em></div>
      <div>&bull; <strong>Project Overview:</strong> Ask <em>\"What is this project about?\"</em></div>
    </div>";
}
