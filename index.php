<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (isset($_SESSION['user']) || isset($_SESSION['user_id'])) {
    header('Location: dashboard.php');
    exit;
}
$page_title = "Home - Proactive Server Monitoring & Alerts";
require_once __DIR__ . '/header.php';
?>

<!-- Hero Section -->
<section class="hero-section">
    <div class="hero-container">
        <div class="hero-content">
            <span class="hero-badge">
                <i class="fa-solid fa-shield-halved"></i> Real-Time Infrastructure Monitoring
            </span>
            <h1>Proactive Server Monitoring & Alerts</h1>
            <p>
                Monitor CPU load, memory utilization, disk I/O, and real-time security alerts with automated OTP-secured authentication and instant status notifications.
            </p>
            <div class="hero-actions">
                <a href="register.php" class="btn btn-primary">
                    <i class="fa-solid fa-user-plus"></i> Get Started Free
                </a>
                <a href="login.php" class="btn btn-secondary">
                    <i class="fa-solid fa-right-to-bracket"></i> Login to Console
                </a>
            </div>
        </div>

        <!-- Live Server Status Preview Card -->
        <div class="hero-card">
            <div class="card-header-bar">
                <div class="card-title">
                    <i class="fa-solid fa-server" style="color: #60a5fa;"></i> Node-01 Alpha Server
                </div>
                <span class="status-pill online"><i class="fa-solid fa-circle"></i> Online</span>
            </div>

            <div class="metric-list">
                <div class="metric-item">
                    <div class="metric-info">
                        <span><i class="fa-solid fa-microchip"></i> CPU Usage</span>
                        <strong>38%</strong>
                    </div>
                    <div class="progress-bar-bg">
                        <div class="progress-bar-fill" style="width: 38%; background: #10b981;"></div>
                    </div>
                </div>

                <div class="metric-item">
                    <div class="metric-info">
                        <span><i class="fa-solid fa-memory"></i> RAM Pressure</span>
                        <strong>64%</strong>
                    </div>
                    <div class="progress-bar-bg">
                        <div class="progress-bar-fill" style="width: 64%; background: #3b82f6;"></div>
                    </div>
                </div>

                <div class="metric-item">
                    <div class="metric-info">
                        <span><i class="fa-solid fa-hard-drive"></i> Disk Space</span>
                        <strong>42%</strong>
                    </div>
                    <div class="progress-bar-bg">
                        <div class="progress-bar-fill" style="width: 42%; background: #8b5cf6;"></div>
                    </div>
                </div>
            </div>

            <div class="card-footer-info">
                <span><i class="fa-solid fa-clock"></i> Uptime: 99.98% (42 days)</span>
                <span><i class="fa-solid fa-lock"></i> OTP Secured</span>
            </div>
        </div>
    </div>
</section>

<!-- Features Grid Section -->
<section class="features-section">
    <div class="section-header">
        <h2>Built for High Reliability Systems</h2>
        <p>Comprehensive monitoring tooling engineered for enterprise scalability</p>
    </div>

    <div class="features-grid">
        <div class="feature-card">
            <div class="feature-icon"><i class="fa-solid fa-key"></i></div>
            <h3>90s OTP Authentication</h3>
            <p>Secure login, registration, and password recovery protected by time-restricted 90-second 6-digit OTP email verification.</p>
        </div>

        <div class="feature-card">
            <div class="feature-icon"><i class="fa-solid fa-chart-line"></i></div>
            <h3>Real-Time Metrics</h3>
            <p>Track CPU spikes, memory utilization trends, disk performance, and active processes with millisecond precision.</p>
        </div>

        <div class="feature-card">
            <div class="feature-icon"><i class="fa-solid fa-bell"></i></div>
            <h3>Custom Alert Thresholds</h3>
            <p>Set custom metric boundaries for warnings and critical alerts, ensuring rapid incident response before outages occur.</p>
        </div>

        <div class="feature-card">
            <div class="feature-icon"><i class="fa-solid fa-newspaper"></i></div>
            <h3>Technical Vlogs & Guides</h3>
            <p>Access in-depth engineering articles and system admin tutorials on server optimization, security logs, and recovery.</p>
        </div>
    </div>
</section>

<style>
.hero-section {
    padding: 5rem 1.5rem 4rem 1.5rem;
    background: radial-gradient(circle at 50% 20%, rgba(37, 99, 235, 0.15), transparent 60%);
}

.hero-container {
    max-width: 1240px;
    margin: 0 auto;
    display: grid;
    grid-template-columns: 1.2fr 1fr;
    gap: 4rem;
    align-items: center;
}

@media (max-width: 960px) {
    .hero-container {
        grid-template-columns: 1fr;
        gap: 3rem;
        text-align: center;
    }
    .hero-actions {
        justify-content: center;
    }
}

.hero-badge {
    background: rgba(37, 99, 235, 0.15);
    color: #60a5fa;
    border: 1px solid rgba(37, 99, 235, 0.3);
    padding: 0.4rem 1rem;
    border-radius: 20px;
    font-size: 0.85rem;
    font-weight: 600;
    display: inline-block;
    margin-bottom: 1.2rem;
}

.hero-content h1 {
    font-size: 2.8rem;
    color: #ffffff;
    font-weight: 700;
    line-height: 1.2;
    margin-bottom: 1rem;
}

.hero-content p {
    color: #94a3b8;
    font-size: 1.1rem;
    line-height: 1.6;
    margin-bottom: 2rem;
}

.hero-actions {
    display: flex;
    gap: 1rem;
    flex-wrap: wrap;
}

.btn {
    padding: 0.85rem 1.8rem;
    border-radius: 10px;
    font-weight: 600;
    font-size: 1rem;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 0.6rem;
    transition: all 0.25s ease;
}

.btn-primary {
    background: linear-gradient(135deg, #2563eb, #1d4ed8);
    color: #ffffff;
    box-shadow: 0 4px 15px rgba(37, 99, 235, 0.35);
}

.btn-primary:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(37, 99, 235, 0.5);
}

.btn-secondary {
    background: rgba(255, 255, 255, 0.05);
    border: 1px solid #334155;
    color: #ffffff;
}

.btn-secondary:hover {
    background: rgba(255, 255, 255, 0.1);
    border-color: #64748b;
}

/* Hero Card */
.hero-card {
    background: #1e293b;
    border: 1px solid rgba(255, 255, 255, 0.1);
    border-radius: 18px;
    padding: 2rem;
    box-shadow: 0 25px 50px rgba(0, 0, 0, 0.5);
}

.card-header-bar {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 1.5rem;
    padding-bottom: 1rem;
    border-bottom: 1px solid rgba(255, 255, 255, 0.08);
}

.card-title {
    font-weight: 600;
    color: #ffffff;
    display: flex;
    align-items: center;
    gap: 0.6rem;
}

.status-pill.online {
    background: rgba(16, 185, 129, 0.15);
    color: #34d399;
    border: 1px solid rgba(16, 185, 129, 0.3);
    padding: 0.25rem 0.75rem;
    border-radius: 20px;
    font-size: 0.8rem;
    font-weight: 600;
    display: flex;
    align-items: center;
    gap: 0.4rem;
}

.metric-list {
    display: flex;
    flex-direction: column;
    gap: 1.2rem;
}

.metric-info {
    display: flex;
    justify-content: space-between;
    color: #cbd5e1;
    font-size: 0.9rem;
    margin-bottom: 0.4rem;
}

.progress-bar-bg {
    background: #0f172a;
    height: 8px;
    border-radius: 4px;
    overflow: hidden;
}

.progress-bar-fill {
    height: 100%;
    border-radius: 4px;
    transition: width 0.5s ease;
}

.card-footer-info {
    display: flex;
    justify-content: space-between;
    margin-top: 1.5rem;
    padding-top: 1rem;
    border-top: 1px solid rgba(255, 255, 255, 0.08);
    font-size: 0.82rem;
    color: #64748b;
}

/* Features Section */
.features-section {
    max-width: 1240px;
    margin: 4rem auto;
    padding: 0 1.5rem;
}

.section-header {
    text-align: center;
    max-width: 600px;
    margin: 0 auto 3rem auto;
}

.section-header h2 {
    font-size: 2.2rem;
    color: #ffffff;
    font-weight: 700;
}

.section-header p {
    color: #94a3b8;
    margin-top: 0.5rem;
    font-size: 1rem;
}

.features-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
    gap: 2rem;
}

.feature-card {
    background: #1e293b;
    border: 1px solid rgba(255, 255, 255, 0.08);
    border-radius: 14px;
    padding: 2rem;
    transition: transform 0.3s ease, border-color 0.3s ease;
}

.feature-card:hover {
    transform: translateY(-5px);
    border-color: rgba(37, 99, 235, 0.4);
}

.feature-icon {
    width: 50px;
    height: 50px;
    background: rgba(37, 99, 235, 0.15);
    border: 1px solid rgba(37, 99, 235, 0.3);
    color: #60a5fa;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.4rem;
    margin-bottom: 1.2rem;
}

.feature-card h3 {
    color: #ffffff;
    font-size: 1.2rem;
    margin-bottom: 0.6rem;
}

.feature-card p {
    color: #94a3b8;
    font-size: 0.92rem;
    line-height: 1.6;
}
</style>

<?php require_once __DIR__ . '/footer.php'; ?>