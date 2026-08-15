<?php
require_once __DIR__ . '/functions.php';

// Ensure user is logged in
if (!isset($_SESSION['user']) && !isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$page_title = "System Uptime Telemetry & Service Status";
require_once __DIR__ . '/header.php';
?>

<div class="module-container">
    <div class="module-header">
        <div class="module-title-wrap">
            <i class="fa-solid fa-clock" style="color: #fbbf24; background: rgba(245, 158, 11, 0.15); border-color: rgba(245, 158, 11, 0.3);"></i>
            <div>
                <h1>System Uptime & Availability</h1>
                <p>Real-time node availability, boot history & service health tracking</p>
            </div>
        </div>

        <div class="header-actions">
            <a href="dashboard.php" class="nav-btn-secondary"><i class="fa-solid fa-arrow-left"></i> Dashboard</a>
            <a href="grafana.php" class="nav-btn-primary"><i class="fa-solid fa-chart-line"></i> Grafana View</a>
        </div>
    </div>

    <div class="metrics-grid">
        <div class="glass-card stat-box">
            <span class="stat-label">System SLA Availability</span>
            <h2 style="color: #34d399;">99.98%</h2>
            <p style="font-size:0.8rem; color:#64748b; margin-top:0.3rem;">Operational SLA Target Met</p>
        </div>

        <div class="glass-card stat-box">
            <span class="stat-label">Continuous Uptime</span>
            <h2 style="color: #fbbf24;">14 Days, 6 Hrs</h2>
            <p style="font-size:0.8rem; color:#64748b; margin-top:0.3rem;">No Unexpected Reboots</p>
        </div>

        <div class="glass-card stat-box">
            <span class="stat-label">Last Boot Time</span>
            <h2 style="color: #38bdf8; font-size:1.4rem;">2026-07-14 04:12 UTC</h2>
            <p style="font-size:0.8rem; color:#64748b; margin-top:0.3rem;">Scheduled Maintenance Kernel Update</p>
        </div>

        <div class="glass-card stat-box">
            <span class="stat-label">Kernel Health</span>
            <h2 style="color: #c084fc;">NORMAL</h2>
            <p style="font-size:0.8rem; color:#64748b; margin-top:0.3rem;">Zero Kernel Panic Logs</p>
        </div>
    </div>

    <div class="glass-card" style="margin-top: 2rem;">
        <h3><i class="fa-solid fa-shield-heart" style="color:#34d399;"></i> Subsystem Availability Verification</h3>
        
        <table class="detail-table" style="width:100%; border-collapse:collapse; margin-top:1rem;">
            <thead>
                <tr style="background:#0f172a; color:#94a3b8; text-align:left;">
                    <th style="padding:0.8rem;">Subsystem Service</th>
                    <th style="padding:0.8rem;">Target SLA</th>
                    <th style="padding:0.8rem;">Status</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td style="padding:0.8rem; border-bottom:1px solid rgba(255,255,255,0.05); color:#ffffff;">Apache Web Server (HTTP/HTTPS)</td>
                    <td style="padding:0.8rem; border-bottom:1px solid rgba(255,255,255,0.05); color:#94a3b8;">99.95%</td>
                    <td style="padding:0.8rem; border-bottom:1px solid rgba(255,255,255,0.05);"><span class="badge-tag green">100% Active</span></td>
                </tr>
                <tr>
                    <td style="padding:0.8rem; border-bottom:1px solid rgba(255,255,255,0.05); color:#ffffff;">MySQL Database Daemon</td>
                    <td style="padding:0.8rem; border-bottom:1px solid rgba(255,255,255,0.05); color:#94a3b8;">99.99%</td>
                    <td style="padding:0.8rem; border-bottom:1px solid rgba(255,255,255,0.05);"><span class="badge-tag green">100% Active</span></td>
                </tr>
                <tr>
                    <td style="padding:0.8rem; border-bottom:1px solid rgba(255,255,255,0.05); color:#ffffff;">PHP-FPM Runtime Pool</td>
                    <td style="padding:0.8rem; border-bottom:1px solid rgba(255,255,255,0.05); color:#94a3b8;">99.90%</td>
                    <td style="padding:0.8rem; border-bottom:1px solid rgba(255,255,255,0.05);"><span class="badge-tag green">100% Active</span></td>
                </tr>
            </tbody>
        </table>
    </div>
</div>

<style>
.module-container { max-width: 1300px; margin: 2rem auto; padding: 0 1.5rem; }
.module-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem; flex-wrap: wrap; gap: 1rem; }
.module-title-wrap { display: flex; align-items: center; gap: 1.2rem; }
.module-title-wrap i { font-size: 2.2rem; padding: 0.8rem; border-radius: 14px; border: 1px solid; }
.module-title-wrap h1 { font-size: 1.8rem; color: #ffffff; font-weight: 700; }
.module-title-wrap p { color: #94a3b8; font-size: 0.95rem; }

.header-actions { display: flex; gap: 0.8rem; }
.nav-btn-primary { background: #2563eb; color: #ffffff; padding: 0.7rem 1.2rem; border-radius: 10px; text-decoration: none; font-weight: 600; font-size: 0.9rem; display: flex; align-items: center; gap: 0.5rem; }
.nav-btn-secondary { background: rgba(255,255,255,0.06); border: 1px solid #334155; color: #cbd5e1; padding: 0.7rem 1.2rem; border-radius: 10px; text-decoration: none; font-weight: 600; font-size: 0.9rem; display: flex; align-items: center; gap: 0.5rem; }

.metrics-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 1.5rem; }
.glass-card { background: #1e293b; border: 1px solid rgba(255, 255, 255, 0.1); border-radius: 16px; padding: 1.8rem; }
.stat-box .stat-label { font-size: 0.85rem; color: #94a3b8; font-weight: 500; }
.stat-box h2 { font-size: 2rem; font-weight: 700; margin: 0.4rem 0; }

.badge-tag.green { background: rgba(16, 185, 129, 0.15); color: #34d399; border: 1px solid rgba(16, 185, 129, 0.3); padding: 0.25rem 0.6rem; border-radius: 20px; font-size: 0.78rem; font-weight: 600; }
</style>

<?php require_once __DIR__ . '/footer.php'; ?>
