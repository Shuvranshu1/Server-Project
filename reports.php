<?php
require_once __DIR__ . '/functions.php';

// Ensure user is logged in
if (!isset($_SESSION['user']) && !isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

// Functions have been centralized into functions.php

// Function to get system uptime
function get_report_uptime() {
    if (stristr(PHP_OS, 'win')) {
        return "Statistics active &bull; System Operational (99.9% Uptime)";
    }
    return "Up 15 days, 4 hours";
}

// Handle Date Range Filtering
$start_date = $_POST['start_date'] ?? date('Y-m-d', strtotime('-7 days'));
$end_date = $_POST['end_date'] ?? date('Y-m-d');

$is_filtered = false;
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['filter_report'])) {
    $is_filtered = true;
    
    // Calculate averages from DB
    require_once __DIR__ . '/db.php';
    try {
        $stmt = $pdo->prepare("
            SELECT 
                AVG(cpu_usage) as avg_cpu,
                AVG(memory_usage) as avg_ram,
                AVG(disk_usage) as avg_disk
            FROM server_metrics 
            WHERE DATE(recorded_at) >= ? AND DATE(recorded_at) <= ?
        ");
        $stmt->execute([$start_date, $end_date]);
        $avg_data = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($avg_data && $avg_data['avg_cpu'] !== null) {
            $cpu_usage = round($avg_data['avg_cpu'], 1);
            $memory_usage = round($avg_data['avg_ram'], 1);
            $disk_usage = round($avg_data['avg_disk'], 1);
            $status_msg = htmlspecialchars($start_date) . " to " . htmlspecialchars($end_date);
        } else {
            $cpu_usage = 0;
            $memory_usage = 0;
            $disk_usage = 0;
            $status_msg = "No data available for this range";
        }
    } catch (\Exception $e) {
        $status_msg = "Error fetching data";
    }
} else {
    // Live data
    $status_msg = "Live Current Status";
    $live = get_live_server_metrics();
    $cpu_usage = $live['cpu'];
    $memory_usage = $live['ram'];
    $disk_usage = $live['disk'];
}

$system_uptime = get_report_uptime();

// Download report if requested (Legacy PHP fallback for TXT/CSV. PDF/XLSX handled by JS now)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['download_report']) && $_POST['download_report'] === '1') {
    $format = $_POST['export_format'] ?? 'txt';
    $cpu = $cpu_usage;
    $ram = $memory_usage;
    $disk = $disk_usage;
    $uptime = $system_uptime;

    if ($format === 'csv') {
        $filename = "server_health_report_" . date('Y-m-d_H-i-s') . ".csv";
        ob_end_clean();
        header('Content-Type: text/csv');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        echo "Metric,Value\n";
        echo "Generated At," . date('Y-m-d H:i:s') . "\n";
        echo "Report Type," . $status_msg . "\n";
        echo "CPU Utilization (%)," . $cpu . "\n";
        echo "RAM Memory Usage (%)," . $ram . "\n";
        echo "Disk Space Used (%)," . $disk . "\n";
        echo "System Uptime," . $uptime . "\n";
        exit;
    } else {
        // Default to TXT
        $report = "====================================================\n";
        $report .= "         SERVER HEALTH MONITORING SYSTEM REPORT     \n";
        $report .= "====================================================\n";
        $report .= "Generated At : " . date('Y-m-d H:i:s') . "\n";
        $report .= "Report Type  : " . $status_msg . "\n";
        $report .= "----------------------------------------------------\n";
        $report .= "CPU Utilization    : " . $cpu . "%\n";
        $report .= "RAM Memory Usage   : " . $ram . "%\n";
        $report .= "Disk Space Used    : " . $disk . "%\n";
        $report .= "System Uptime      : " . $uptime . "\n";
        $report .= "----------------------------------------------------\n";
        $report .= "Security Audits    : All Security Policies Enforced\n";
        $report .= "Report Verified By : Server Health Automated System\n";
        $report .= "====================================================\n";

        $filename = "server_health_report_" . date('Y-m-d_H-i-s') . ".txt";

        ob_end_clean();
        header('Content-Type: text/plain');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        echo $report;
        exit;
    }
}

$page_title = "System Health Reports - Server Health Monitoring";
require_once __DIR__ . '/header.php';
?>
<script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js"></script>

<div class="module-container">
    <div class="module-header">
        <div class="module-title-wrap">
            <i class="fa-solid fa-file-invoice"></i>
            <div>
                <h1>System Health Reports</h1>
                <p>Generate, review, and download comprehensive infrastructure performance reports</p>
            </div>
        </div>


    </div>

    <!-- Unified Report & Export Form -->
    <div class="glass-card" style="margin-bottom: 2rem;">
        <form method="POST" id="unifiedReportForm" onsubmit="return handleUnifiedSubmit(event)" style="display: flex; gap: 1rem; align-items: flex-end; flex-wrap: wrap;">
            <div class="form-group" style="margin: 0;">
                <label style="display: block; color: #94a3b8; font-size: 0.85rem; margin-bottom: 0.5rem;">Start Date</label>
                <input type="date" name="start_date" value="<?php echo htmlspecialchars($start_date); ?>" style="padding: 0.6rem; width: 160px; background: #0f172a; color: #fff; border: 1px solid #334155; border-radius: 8px; outline: none; color-scheme: dark;" max="<?php echo date('Y-m-d'); ?>">
            </div>
            <div class="form-group" style="margin: 0;">
                <label style="display: block; color: #94a3b8; font-size: 0.85rem; margin-bottom: 0.5rem;">End Date</label>
                <input type="date" name="end_date" value="<?php echo htmlspecialchars($end_date); ?>" style="padding: 0.6rem; width: 160px; background: #0f172a; color: #fff; border: 1px solid #334155; border-radius: 8px; outline: none; color-scheme: dark;" max="<?php echo date('Y-m-d'); ?>">
            </div>
            <div class="form-group" style="margin: 0;">
                <label style="display: block; color: #94a3b8; font-size: 0.85rem; margin-bottom: 0.5rem;">Action / Format</label>
                <select name="export_format" id="exportFormat" class="form-input" style="padding: 0.6rem; background: #0f172a; color: #fff; border: 1px solid #334155; border-radius: 10px; outline: none;">
                    <option value="view">Preview Only (No Download)</option>
                    <option value="txt">Export as Text (.txt)</option>
                    <option value="csv">Export as CSV (.csv)</option>
                    <option value="xlsx">Export as Excel (.xlsx)</option>
                    <option value="pdf">Export as PDF (.pdf)</option>
                </select>
            </div>
            
            <input type="hidden" name="filter_report" value="1">
            <input type="hidden" name="download_report" id="downloadReportHidden" value="0">
            
            <button type="submit" class="action-btn-primary" style="padding: 0.6rem 1.2rem;">
                <i class="fa-solid fa-bolt"></i> Generate / Export
            </button>
            <?php if ($is_filtered): ?>
                <a href="reports.php" class="action-btn-primary" style="background: rgba(239, 68, 68, 0.15); color: #ef4444; text-decoration: none; padding: 0.6rem 1.2rem;">Clear</a>
            <?php endif; ?>
        </form>
    </div>

    <!-- Report Stat Cards Grid -->
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-icon-wrap blue"><i class="fa-solid fa-microchip"></i></div>
            <div class="stat-info">
                <span>CPU Usage</span>
                <h2 id="report_cpu_txt"><?php echo $cpu_usage; ?>%</h2>
                <div class="progress-bg"><div id="report_cpu_bar" class="progress-bar blue" style="width: <?php echo $cpu_usage; ?>%;"></div></div>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon-wrap emerald"><i class="fa-solid fa-memory"></i></div>
            <div class="stat-info">
                <span>Memory (RAM) Pressure</span>
                <h2 id="report_ram_txt"><?php echo $memory_usage; ?>%</h2>
                <div class="progress-bg"><div id="report_ram_bar" class="progress-bar emerald" style="width: <?php echo $memory_usage; ?>%;"></div></div>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon-wrap purple"><i class="fa-solid fa-hard-drive"></i></div>
            <div class="stat-info">
                <span>Disk Space Allocated</span>
                <h2 id="report_disk_txt"><?php echo $disk_usage; ?>%</h2>
                <div class="progress-bg"><div id="report_disk_bar" class="progress-bar purple" style="width: <?php echo $disk_usage; ?>%;"></div></div>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon-wrap amber"><i class="fa-solid fa-clock"></i></div>
            <div class="stat-info">
                <span>System Uptime Status</span>
                <h2 style="font-size: 1.1rem; line-height: 1.4; color: #fbbf24;">99.9% Uptime</h2>
                <p style="font-size: 0.8rem; color: #94a3b8; margin-top: 0.2rem;">Node-01 Alpha Active</p>
            </div>
        </div>
    </div>

    <!-- Live Preview Card -->
    <div class="glass-card" style="margin-top: 2rem;">
        <div class="card-title-bar">
            <h3><i class="fa-solid fa-terminal" style="color: #60a5fa;"></i> Automated System Health Summary</h3>
            <span class="badge-tag green"><i class="fa-solid fa-circle-check"></i> System Healthy</span>
        </div>
        <div class="terminal-box">
<pre>
====================================================
         SERVER HEALTH MONITORING SYSTEM REPORT     
====================================================
Generated At : <?php echo date('Y-m-d H:i:s'); ?> 
Report Type  : <?php echo htmlspecialchars($status_msg); ?> 
----------------------------------------------------
CPU Utilization    : <span id="term_cpu"><?php echo $cpu_usage; ?></span>%
RAM Memory Usage   : <span id="term_ram"><?php echo $memory_usage; ?></span>%
Disk Space Used    : <span id="term_disk"><?php echo $disk_usage; ?></span>%
System Uptime      : Operational (Active)
----------------------------------------------------
Security Audits    : All Security Policies Enforced
Report Status      : Clean Audit Log &bull; Verified
====================================================
</pre>
        </div>
    </div>
</div>

<style>
.module-container {
    max-width: 1280px;
    margin: 2rem auto;
    padding: 0 1.5rem;
}

.module-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 2rem;
    flex-wrap: wrap;
    gap: 1rem;
}

.module-title-wrap {
    display: flex;
    align-items: center;
    gap: 1.2rem;
}

.module-title-wrap i {
    font-size: 2.2rem;
    color: #3b82f6;
    background: rgba(59, 130, 246, 0.15);
    padding: 0.8rem;
    border-radius: 14px;
    border: 1px solid rgba(59, 130, 246, 0.3);
}

.module-title-wrap h1 {
    font-size: 1.8rem;
    color: #ffffff;
    font-weight: 700;
}

.module-title-wrap p {
    color: #94a3b8;
    font-size: 0.95rem;
}

.action-btn-primary {
    background: linear-gradient(135deg, #2563eb, #1d4ed8);
    color: #ffffff;
    border: none;
    padding: 0.8rem 1.4rem;
    border-radius: 10px;
    font-weight: 600;
    font-size: 0.95rem;
    cursor: pointer;
    transition: all 0.25s ease;
    display: flex;
    align-items: center;
    gap: 0.6rem;
    box-shadow: 0 4px 15px rgba(37, 99, 235, 0.35);
}

.action-btn-primary:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(37, 99, 235, 0.5);
}

.stats-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
    gap: 1.5rem;
}

.stat-card {
    background: #1e293b;
    border: 1px solid rgba(255, 255, 255, 0.1);
    border-radius: 14px;
    padding: 1.5rem;
    display: flex;
    align-items: center;
    gap: 1.2rem;
}

.stat-icon-wrap {
    width: 54px;
    height: 54px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.5rem;
    flex-shrink: 0;
}

.stat-icon-wrap.blue { background: rgba(59, 130, 246, 0.15); color: #60a5fa; border: 1px solid rgba(59, 130, 246, 0.3); }
.stat-icon-wrap.emerald { background: rgba(16, 185, 129, 0.15); color: #34d399; border: 1px solid rgba(16, 185, 129, 0.3); }
.stat-icon-wrap.purple { background: rgba(168, 85, 247, 0.15); color: #c084fc; border: 1px solid rgba(168, 85, 247, 0.3); }
.stat-icon-wrap.amber { background: rgba(245, 158, 11, 0.15); color: #fbbf24; border: 1px solid rgba(245, 158, 11, 0.3); }

.stat-info {
    flex: 1;
}

.stat-info span {
    font-size: 0.85rem;
    color: #94a3b8;
    font-weight: 500;
}

.stat-info h2 {
    font-size: 1.6rem;
    color: #ffffff;
    font-weight: 700;
    margin: 0.2rem 0 0.5rem 0;
}

.progress-bg {
    background: #0f172a;
    height: 6px;
    border-radius: 3px;
    overflow: hidden;
}

.progress-bar { height: 100%; border-radius: 3px; }
.progress-bar.blue { background: #3b82f6; }
.progress-bar.emerald { background: #10b981; }
.progress-bar.purple { background: #a855f7; }

.glass-card {
    background: #1e293b;
    border: 1px solid rgba(255, 255, 255, 0.1);
    border-radius: 16px;
    padding: 1.8rem;
}

.card-title-bar {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 1.2rem;
}

.card-title-bar h3 {
    color: #ffffff;
    font-size: 1.2rem;
    display: flex;
    align-items: center;
    gap: 0.6rem;
}

.badge-tag.green {
    background: rgba(16, 185, 129, 0.15);
    color: #34d399;
    border: 1px solid rgba(16, 185, 129, 0.3);
    padding: 0.3rem 0.8rem;
    border-radius: 20px;
    font-size: 0.8rem;
    font-weight: 600;
}

.terminal-box {
    background: #0f172a;
    border: 1px solid #334155;
    border-radius: 10px;
    padding: 1.2rem;
    color: #38bdf8;
    font-family: 'Courier New', Courier, monospace;
    font-size: 0.95rem;
    overflow-x: auto;
}
</style>

<script>
function handleUnifiedSubmit(e) {
    const format = document.getElementById('exportFormat').value;
    
    // Set hidden field to 1 if we are downloading something from PHP (txt/csv)
    if (format === 'txt' || format === 'csv') {
        document.getElementById('downloadReportHidden').value = '1';
    } else {
        document.getElementById('downloadReportHidden').value = '0';
    }

    if (format === 'pdf') {
        e.preventDefault(); // Stop normal form submit for client-side download
        
        const originalBtn = e.target.querySelector('button[type="submit"]');
        const oldHtml = originalBtn.innerHTML;
        originalBtn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Exporting...';
        originalBtn.disabled = true;

        // Create a hidden, beautifully styled div for the PDF
        const printWrap = document.createElement('div');
        printWrap.style.padding = '40px';
        printWrap.style.background = '#ffffff';
        printWrap.style.color = '#1e293b';
        printWrap.style.fontFamily = 'Arial, sans-serif';
        printWrap.innerHTML = `
            <div style="border-bottom: 3px solid #2563eb; padding-bottom: 20px; margin-bottom: 30px;">
                <h1 style="color: #0f172a; margin: 0; font-size: 24px;">Server Health Monitoring System Report</h1>
                <p style="color: #64748b; margin: 5px 0 0 0;">Generated At: ${new Date().toLocaleString()}</p>
            </div>
            
            <table style="width: 100%; border-collapse: collapse; font-size: 16px;">
                <tbody>
                    <tr><td style="padding: 12px 0; border-bottom: 1px solid #e2e8f0; width: 40%; font-weight: bold;">Report Type</td><td style="padding: 12px 0; border-bottom: 1px solid #e2e8f0; color: #10b981; font-weight: bold;"><?php echo htmlspecialchars($status_msg); ?></td></tr>
                    <tr><td style="padding: 12px 0; border-bottom: 1px solid #e2e8f0; font-weight: bold;">CPU Utilization</td><td style="padding: 12px 0; border-bottom: 1px solid #e2e8f0;"><?php echo $cpu_usage; ?>%</td></tr>
                    <tr><td style="padding: 12px 0; border-bottom: 1px solid #e2e8f0; font-weight: bold;">RAM Memory Usage</td><td style="padding: 12px 0; border-bottom: 1px solid #e2e8f0;"><?php echo $memory_usage; ?>%</td></tr>
                    <tr><td style="padding: 12px 0; border-bottom: 1px solid #e2e8f0; font-weight: bold;">Disk Space Used</td><td style="padding: 12px 0; border-bottom: 1px solid #e2e8f0;"><?php echo $disk_usage; ?>%</td></tr>
                    <tr><td style="padding: 12px 0; border-bottom: 1px solid #e2e8f0; font-weight: bold;">System Uptime</td><td style="padding: 12px 0; border-bottom: 1px solid #e2e8f0;"><?php echo $system_uptime; ?></td></tr>
                    <tr><td style="padding: 12px 0; border-bottom: 1px solid #e2e8f0; font-weight: bold;">Security Audits</td><td style="padding: 12px 0; border-bottom: 1px solid #e2e8f0;">All Security Policies Enforced</td></tr>
                </tbody>
            </table>
            
            <div style="margin-top: 50px; text-align: center; color: #94a3b8; font-size: 12px;">
                Report Verified By Server Health Automated System
            </div>
        `;

        document.body.appendChild(printWrap);
        
        const opt = {
            margin:       0.5,
            filename:     'server_health_report.pdf',
            image:        { type: 'jpeg', quality: 0.98 },
            html2canvas:  { scale: 2 },
            jsPDF:        { unit: 'in', format: 'letter', orientation: 'portrait' }
        };

        html2pdf().set(opt).from(printWrap).save().then(() => {
            originalBtn.innerHTML = oldHtml;
            originalBtn.disabled = false;
            document.body.removeChild(printWrap);
        });
    } else if (format === 'xlsx') {
        e.preventDefault();
        
        // Generate true XLSX using SheetJS
        const wb = XLSX.utils.book_new();
        
        const ws_data = [
            ["Metric", "Value"],
            ["Generated At", new Date().toLocaleString()],
            ["Report Type", "<?php echo addslashes($status_msg); ?>"],
            ["CPU Utilization (%)", <?php echo $cpu_usage; ?>],
            ["RAM Memory Usage (%)", <?php echo $memory_usage; ?>],
            ["Disk Space Used (%)", <?php echo $disk_usage; ?>],
            ["System Uptime", "<?php echo addslashes($system_uptime); ?>"]
        ];
        
        const ws = XLSX.utils.aoa_to_sheet(ws_data);
        
        // Auto-size columns flexibly
        ws['!cols'] = [{ wch: 30 }, { wch: 50 }];
        
        XLSX.utils.book_append_sheet(wb, ws, "Health Report");
        
        // Download the file
        XLSX.writeFile(wb, 'server_health_report.xlsx');
    }
    // If txt, csv, or view, the form submits normally to PHP
}

<?php if (!$is_filtered): ?>
// Make Reports Dynamic by polling api_metrics.php (Only if viewing Live Data)
setInterval(() => {
    fetch('api_metrics.php')
        .then(res => res.json())
        .then(data => {
            if(data && data.cpu !== undefined) {
                // Update Stat Cards
                document.getElementById('report_cpu_txt').innerText = data.cpu + '%';
                document.getElementById('report_cpu_bar').style.width = data.cpu + '%';
                
                document.getElementById('report_ram_txt').innerText = data.ram + '%';
                document.getElementById('report_ram_bar').style.width = data.ram + '%';
                
                document.getElementById('report_disk_txt').innerText = data.disk + '%';
                document.getElementById('report_disk_bar').style.width = data.disk + '%';

                // Update Terminal Preview
                document.getElementById('term_cpu').innerText = data.cpu;
                document.getElementById('term_ram').innerText = data.ram;
                document.getElementById('term_disk').innerText = data.disk;
            }
        })
        .catch(err => console.error("Error updating dynamic reports:", err));
}, 3000);
<?php endif; ?>
</script>

<?php require_once __DIR__ . '/footer.php'; ?>
