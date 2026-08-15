<?php
$page_title = "Contact Us - Server Health Monitoring";
require_once __DIR__ . '/header.php';

$error = '';
$success = '';

$name_val = '';
$email_val = '';
$subject_val = '';
$message_val = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $subject = trim($_POST['subject'] ?? '');
    $message = trim($_POST['message'] ?? '');

    $name_val = htmlspecialchars($name);
    $email_val = htmlspecialchars($email);
    $subject_val = htmlspecialchars($subject);
    $message_val = htmlspecialchars($message);

    // 1. Mandatory field checks
    if (empty($name) || empty($email) || empty($subject) || empty($message)) {
        $error = "All input fields marked with an asterisk (*) are mandatory.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Please enter a valid email address.";
    } else {
        // 2. Insert into contact_messages table
        try {
            $stmt = $pdo->prepare("INSERT INTO contact_messages (name, email, subject, message) VALUES (:name, :email, :subject, :msg)");
            $stmt->execute([
                ':name' => $name,
                ':email' => $email,
                ':subject' => $subject,
                ':msg' => $message
            ]);

            // Dispatch notification email to Admin Email
            $admin_email = "admin.servermonitoring@gmail.com";
            $email_subject = "New Contact Submission: " . $subject;
            $ip_address = $_SERVER['REMOTE_ADDR'] ?? 'Unknown';
            $timestamp = date('Y-m-d H:i:s');

            $email_body = "
            <html>
            <head>
              <style>
                body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background-color: #0f172a; color: #f8fafc; margin: 0; padding: 20px; }
                .container { max-width: 600px; margin: 0 auto; background: #1e293b; padding: 30px; border-radius: 12px; border: 1px solid rgba(255,255,255,0.1); }
                .header { text-align: center; border-bottom: 1px solid #334155; padding-bottom: 15px; margin-bottom: 20px; }
                .header h2 { color: #3b82f6; margin: 0; }
                .field-box { background: #0f172a; padding: 15px; border-radius: 8px; border-left: 4px solid #3b82f6; margin-bottom: 15px; }
                .field-title { font-size: 12px; color: #94a3b8; text-transform: uppercase; letter-spacing: 1px; }
                .field-value { font-size: 15px; color: #f8fafc; font-weight: 600; margin-top: 4px; }
                .msg-content { background: #0f172a; padding: 18px; border-radius: 8px; border: 1px solid #334155; color: #cbd5e1; line-height: 1.6; white-space: pre-wrap; }
                .footer { font-size: 12px; color: #64748b; text-align: center; margin-top: 25px; border-top: 1px solid #334155; padding-top: 15px; }
              </style>
            </head>
            <body>
              <div class='container'>
                <div class='header'>
                  <h2>New Inquiry Received</h2>
                </div>
                
                <div class='field-box'>
                  <div class='field-title'>Sender Name</div>
                  <div class='field-value'>" . htmlspecialchars($name) . "</div>
                </div>

                <div class='field-box'>
                  <div class='field-title'>Sender Email Address</div>
                  <div class='field-value'>" . htmlspecialchars($email) . "</div>
                </div>

                <div class='field-box'>
                  <div class='field-title'>Subject</div>
                  <div class='field-value'>" . htmlspecialchars($subject) . "</div>
                </div>

                <div class='field-title' style='margin-bottom:6px;'>Message Body:</div>
                <div class='msg-content'>" . nl2br(htmlspecialchars($message)) . "</div>

                <div class='footer'>
                  Submitted at " . $timestamp . " from IP: " . $ip_address . " &bull; Server Health System
                </div>
              </div>
            </body>
            </html>
            ";

            send_email_via_smtp($admin_email, $email_subject, $email_body);

            log_security_event('Contact Form Submitted', 'Message from ' . $email . ' forwarded to ' . $admin_email);

            $success = "Thank you for reaching out! Your message has been sent to our system administrator (" . $admin_email . ") and recorded in our support database.";
            // Clear values
            $name_val = '';
            $email_val = '';
            $subject_val = '';
            $message_val = '';
        } catch (\Exception $e) {
            $error = "Failed to submit message due to a database/server error. Please try again.";
        }
    }
}
?>

<div class="contact-container">
    <div class="contact-header">
        <span class="contact-badge"><i class="fa-solid fa-headset"></i> 24/7 Technical Support</span>
        <h1>Get in Touch with Systems Team</h1>
        <p>Have questions about server metrics, custom alert setups, or enterprise integration? Send us a message!</p>
    </div>

    <div class="contact-wrapper">
        <!-- Contact Info Side Card -->
        <div class="contact-info-card">
            <h3><i class="fa-solid fa-server" style="color:#2563eb;"></i> Infrastructure Center</h3>
            <p style="color:#94a3b8; font-size:0.95rem; line-height:1.6; margin-bottom: 2rem;">
                Our system monitoring operations team monitors server health indicators 24 hours a day, 7 days a week.
            </p>

            <div class="info-item">
                <div class="info-icon"><i class="fa-solid fa-envelope"></i></div>
                <div>
                    <h4>Direct System Email</h4>
                    <p>admin.servermonitoring@gmail.com</p>
                </div>
            </div>

            <div class="info-item">
                <div class="info-icon"><i class="fa-solid fa-shield-halved"></i></div>
                <div>
                    <h4>Security & Operations</h4>
                    <p>security@serverhealth.local</p>
                </div>
            </div>

            <div class="info-item">
                <div class="info-icon"><i class="fa-solid fa-location-dot"></i></div>
                <div>
                    <h4>Data Center Hub</h4>
                    <p>Enterprise Server Node Alpha, Suite 400</p>
                </div>
            </div>
        </div>

        <!-- Contact Form -->
        <div class="contact-form-card">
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

            <form action="contact.php" method="POST" novalidate>
                <div class="form-row">
                    <div class="form-group">
                        <label for="name">Your Full Name<span class="req-star">*</span></label>
                        <div class="input-wrapper">
                            <i class="fa-solid fa-user icon"></i>
                            <input type="text" id="name" name="name" class="form-input" placeholder="John Doe" value="<?php echo $name_val; ?>" required>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="email">Email Address<span class="req-star">*</span></label>
                        <div class="input-wrapper">
                            <i class="fa-solid fa-envelope icon"></i>
                            <input type="email" id="email" name="email" class="form-input" placeholder="name@example.com" value="<?php echo $email_val; ?>" required>
                        </div>
                    </div>
                </div>

                <div class="form-group">
                    <label for="subject">Subject<span class="req-star">*</span></label>
                    <div class="input-wrapper">
                        <i class="fa-solid fa-tag icon"></i>
                        <input type="text" id="subject" name="subject" class="form-input" placeholder="How can we assist you?" value="<?php echo $subject_val; ?>" required>
                    </div>
                </div>

                <div class="form-group">
                    <label for="message">Message<span class="req-star">*</span></label>
                    <div class="input-wrapper">
                        <textarea id="message" name="message" class="form-input text-area" rows="5" placeholder="Describe your question or technical inquiry in detail..." required><?php echo $message_val; ?></textarea>
                    </div>
                </div>

                <button type="submit" class="submit-btn">
                    <i class="fa-solid fa-paper-plane"></i> Send Message
                </button>
            </form>
        </div>
    </div>
</div>

<style>
.contact-container {
    max-width: 1200px;
    margin: 3.5rem auto;
    padding: 0 1.5rem;
}

.contact-header {
    text-align: center;
    max-width: 700px;
    margin: 0 auto 3rem auto;
}

.contact-badge {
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

.contact-header h1 {
    font-size: 2.3rem;
    color: #ffffff;
    font-weight: 700;
}

.contact-header p {
    color: #94a3b8;
    font-size: 1.05rem;
    margin-top: 0.8rem;
}

.contact-wrapper {
    display: grid;
    grid-template-columns: 1fr 1.6fr;
    gap: 2.5rem;
}

@media (max-width: 900px) {
    .contact-wrapper {
        grid-template-columns: 1fr;
    }
}

.contact-info-card {
    background: #1e293b;
    border: 1px solid rgba(255, 255, 255, 0.1);
    border-radius: 16px;
    padding: 2.5rem;
}

.contact-info-card h3 {
    color: #ffffff;
    font-size: 1.3rem;
    margin-bottom: 1rem;
}

.info-item {
    display: flex;
    align-items: flex-start;
    gap: 1rem;
    margin-bottom: 1.8rem;
}

.info-icon {
    width: 44px;
    height: 44px;
    background: rgba(37, 99, 235, 0.15);
    border: 1px solid rgba(37, 99, 235, 0.3);
    color: #60a5fa;
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.2rem;
    flex-shrink: 0;
}

.info-item h4 {
    color: #ffffff;
    font-size: 0.95rem;
    font-weight: 600;
    margin-bottom: 0.2rem;
}

.info-item p {
    color: #94a3b8;
    font-size: 0.9rem;
}

.contact-form-card {
    background: #1e293b;
    border: 1px solid rgba(255, 255, 255, 0.1);
    border-radius: 16px;
    padding: 2.5rem;
    box-shadow: 0 20px 40px rgba(0, 0, 0, 0.4);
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

.form-row {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 1.2rem;
}

@media (max-width: 600px) {
    .form-row {
        grid-template-columns: 1fr;
    }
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

.form-input.text-area {
    padding-left: 1rem;
    resize: vertical;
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
</style>

<?php require_once __DIR__ . '/footer.php'; ?>
