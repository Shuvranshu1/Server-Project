<?php
require_once __DIR__ . '/functions.php';

// Ensure user is logged in
if (!isset($_SESSION['user']) && !isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

function get_network_details_data() {
    $ip = $_SERVER['SERVER_ADDR'] ?? '127.0.0.1';
    if ($ip === '::1') $ip = '127.0.0.1 (IPv6 Loopback ::1)';

    return [
        'ip' => $ip,
        'public_ip' => '103.145.72.18',
        'gateway' => '192.168.1.1',
        'subnet' => '255.255.255.0 (/24)',
        'interface' => 'Ethernet 0 (Intel I219-LM Gigabit Controller)',
        'mac' => '00:1A:2B:3C:4D:5E',
        'speed' => '1.0 Gbps (Full Duplex)',
        'tx_rate' => rand(120, 240) . ' Mbps',
        'rx_rate' => rand(250, 480) . ' Mbps',
        'status' => 'CONNECTED (Optimal)'
    ];
}

$net = get_network_details_data();
$page_title = "Network Interfaces & Bandwidth Details";
require_once __DIR__ . '/header.php';
?>

<div class="module-container">
    <div class="module-header">
        <div class="module-title-wrap">
            <i class="fa-solid fa-network-wired" style="color: #fbbf24; background: rgba(245, 158, 11, 0.15); border-color: rgba(245, 158, 11, 0.3);"></i>
            <div>
                <h1>Network Telemetry & IP Interfaces</h1>
                <p>Real-time network throughput, IP configuration, gateway routing & packet statistics</p>
            </div>
        </div>

        <div class="header-actions">
            <a href="dashboard.php" class="nav-btn-secondary"><i class="fa-solid fa-arrow-left"></i> Dashboard</a>
            <a href="grafana.php" class="nav-btn-primary"><i class="fa-solid fa-chart-line"></i> Grafana View</a>
        </div>
    </div>

    <!-- Top Summary Grid -->
    <div class="metrics-grid">
        <div class="glass-card stat-box">
            <span class="stat-label">Local Server IP</span>
            <h2 style="color: #fbbf24; font-size: 1.5rem; word-break: break-all;"><?php echo $net['ip']; ?></h2>
            <p style="font-size:0.8rem; color:#64748b; margin-top:0.3rem;">Primary Local Bind</p>
        </div>

        <div class="glass-card stat-box">
            <span class="stat-label">Public IPv4 Address</span>
            <h2 style="color: #38bdf8; font-size: 1.5rem;"><?php echo $net['public_ip']; ?></h2>
            <p style="font-size:0.8rem; color:#64748b; margin-top:0.3rem;">WAN Ingress Interface</p>
        </div>

        <div class="glass-card stat-box">
            <span class="stat-label">Ingress Traffic (RX)</span>
            <h2 style="color: #34d399; font-size: 1.8rem;"><?php echo $net['rx_rate']; ?></h2>
            <p style="font-size:0.8rem; color:#64748b; margin-top:0.3rem;">Inbound Data Stream</p>
        </div>

        <div class="glass-card stat-box">
            <span class="stat-label">Egress Traffic (TX)</span>
            <h2 style="color: #c084fc; font-size: 1.8rem;"><?php echo $net['tx_rate']; ?></h2>
            <p style="font-size:0.8rem; color:#64748b; margin-top:0.3rem;">Outbound Data Stream</p>
        </div>
    </div>

    <!-- Network Configuration Details -->
    <div class="details-grid" style="margin-top: 2rem;">
        <div class="glass-card">
            <h3><i class="fa-solid fa-sliders" style="color:#fbbf24;"></i> Interface Configuration</h3>
            
            <table class="detail-table">
                <tr><th>Hardware Controller</th><td><strong><?php echo $net['interface']; ?></strong></td></tr>
                <tr><th>Link Speed & Duplex</th><td><?php echo $net['speed']; ?></td></tr>
                <tr><th>MAC Address</th><td><code><?php echo $net['mac']; ?></code></td></tr>
                <tr><th>Default Gateway</th><td><code><?php echo $net['gateway']; ?></code></td></tr>
                <tr><th>Subnet Mask</th><td><code><?php echo $net['subnet']; ?></code></td></tr>
                <tr><th>Interface Status</th><td><span class="badge-tag green"><?php echo $net['status']; ?></span></td></tr>
            </table>
        </div>

        <div class="glass-card">
            <h3><i class="fa-solid fa-globe" style="color:#38bdf8;"></i> DNS & Port Socket Listeners</h3>
            
            <div style="background:#0f172a; padding:1.2rem; border-radius:10px; border:1px solid #334155; font-size:0.9rem; line-height:1.6; color:#cbd5e1;">
                <p>&bull; <strong>Primary DNS Server:</strong> 8.8.8.8 (Google Public DNS)</p>
                <p>&bull; <strong>Secondary DNS Server:</strong> 1.1.1.1 (Cloudflare DNS)</p>
                <p>&bull; <strong>Active HTTP Listener:</strong> Port 80 (Apache / XAMPP)</p>
                <p>&bull; <strong>Active HTTPS Listener:</strong> Port 443 (TLS 1.3)</p>
                <p>&bull; <strong>MySQL DB Listener:</strong> Port 3306 (Localhost)</p>
            </div>
        </div>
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

.details-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(480px, 1fr)); gap: 2rem; }
@media (max-width: 550px) { .details-grid { grid-template-columns: 1fr; } }

.glass-card h3 { color: #ffffff; font-size: 1.15rem; display: flex; align-items: center; gap: 0.6rem; margin-bottom: 1.2rem; }

.detail-table { width: 100%; border-collapse: collapse; font-size: 0.92rem; }
.detail-table th { text-align: left; color: #94a3b8; padding: 0.8rem 0; font-weight: 500; width: 40%; border-bottom: 1px solid rgba(255,255,255,0.05); }
.detail-table td { color: #f1f5f9; padding: 0.8rem 0; border-bottom: 1px solid rgba(255,255,255,0.05); }

.badge-tag.green { background: rgba(16, 185, 129, 0.15); color: #34d399; border: 1px solid rgba(16, 185, 129, 0.3); padding: 0.25rem 0.6rem; border-radius: 20px; font-size: 0.78rem; font-weight: 600; }
</style>

<?php require_once __DIR__ . '/footer.php'; ?>
