<?php
require_once __DIR__ . '/functions.php';

// Ensure user is logged in
if (!isset($_SESSION['user']) && !isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$page_title = "Grafana Analytics - Server Health Monitoring";
// Session is checked in header.php, but ensure it's here
if (!isset($_SESSION['user']) && !isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$page_title = "Grafana Analytics - Server Health Monitoring";
require_once __DIR__ . '/header.php';
?>

<style>
.grafana-container { max-width: 1320px; margin: 2rem auto; padding: 0 1.5rem; }
.grafana-toolbar { display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem; flex-wrap: wrap; gap: 1rem; background: #1e293b; padding: 1.2rem 1.8rem; border-radius: 16px; border: 1px solid rgba(255, 255, 255, 0.1); }
.grafana-brand { display: flex; align-items: center; gap: 1.2rem; }
.grafana-brand h1 { font-size: 1.6rem; color: #ffffff; font-weight: 700; }
.grafana-brand p { color: #94a3b8; font-size: 0.9rem; }
.toolbar-controls { display: flex; align-items: center; gap: 1rem; }
.range-selector { background: #0f172a; border: 1px solid #334155; border-radius: 8px; padding: 0.5rem 1rem; display: flex; align-items: center; gap: 0.5rem; color: #94a3b8; }
.range-selector select { background: #0f172a; border: none; color: #ffffff; outline: none; font-size: 0.9rem; cursor: pointer; border-radius: 4px; }
.range-selector select option { background-color: #0f172a; color: #ffffff; padding: 8px 12px; }
.range-selector select option:hover,
.range-selector select option:focus,
.range-selector select option:checked { background-color: #2563eb; color: #ffffff; }
.refresh-btn { background: #2563eb; color: #ffffff; border: none; padding: 0.6rem 1.2rem; border-radius: 8px; font-weight: 600; cursor: pointer; display: flex; align-items: center; gap: 0.5rem; }
.gauge-row { display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 1.5rem; margin-bottom: 2rem; }
.gauge-card { background: #1e293b; border: 1px solid rgba(255, 255, 255, 0.1); border-radius: 14px; padding: 1.5rem; text-align: center; }
.gauge-title { font-size: 0.9rem; color: #94a3b8; font-weight: 500; }
.gauge-value { font-size: 2.2rem; font-weight: 700; margin: 0.5rem 0 0.2rem 0; }
.gauge-sub { font-size: 0.8rem; color: #64748b; }
.grafana-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(550px, 1fr)); gap: 2rem; }
@media (max-width: 650px) { .grafana-grid { grid-template-columns: 1fr; } }
.grafana-panel { background: #1e293b; border: 1px solid rgba(255, 255, 255, 0.1); border-radius: 16px; padding: 1.5rem; }
.panel-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem; }
.panel-header h3 { color: #ffffff; font-size: 1.05rem; font-weight: 600; display: flex; align-items: center; gap: 0.6rem; }
.panel-tag { background: rgba(16, 185, 129, 0.15); color: #34d399; border: 1px solid rgba(16, 185, 129, 0.3); padding: 0.25rem 0.6rem; border-radius: 20px; font-size: 0.75rem; font-weight: 600; }
.chart-canvas-wrap { height: 250px; position: relative; }
</style>


<div class="grafana-container">
    <div class="grafana-toolbar">
        <div class="grafana-brand">
            <i class="fa-solid fa-chart-line" style="color: #ff9900; font-size: 1.8rem;"></i>
            <div>
                <h1>Grafana Analytics Console</h1>
                <p>Real-time metric telemetry & system load visualization</p>
            </div>
        </div>

        <div class="toolbar-controls">
            <div class="range-selector">
                <i class="fa-solid fa-clock"></i>
                <select class="time-filter" id="timeRange" onchange="updateGrafanaRange()">
                <option value="live" selected>Live Feed</option>
                <option value="15m">Last 15 minutes</option>
                <option value="1h">Last 1 hour</option>
                <option value="6h">Last 6 hours</option>
                <option value="24h">Last 24 hours</option>
                <option value="7d">Last 7 days</option>
            </select>
            </div>

            <button class="refresh-btn" onclick="refreshGrafanaPanels()"><i class="fa-solid fa-rotate-right"></i> Refresh</button>
        </div>
    </div>

    <!-- Gauge Overview Row -->
    <div class="gauge-row">
        <div class="gauge-card">
            <div class="gauge-title">CPU Core Utilization</div>
            <div class="gauge-value" id="gauge-cpu" style="color: #38bdf8;">--%</div>
            <div class="gauge-sub">Live Load Average</div>
        </div>

        <div class="gauge-card">
            <div class="gauge-title">RAM Pressure</div>
            <div class="gauge-value" id="gauge-ram" style="color: #34d399;">--%</div>
            <div class="gauge-sub">Total Allocated Memory</div>
        </div>

        <div class="gauge-card">
            <div class="gauge-title">Disk Storage Usage</div>
            <div class="gauge-value" id="gauge-disk" style="color: #c084fc;">--%</div>
            <div class="gauge-sub">System Volume Space</div>
        </div>
        
        <div class="gauge-card">
            <div class="gauge-title">Active Processes</div>
            <div class="gauge-value" id="gauge-processes" style="color: #fbbf24;">--</div>
            <div class="gauge-sub">Running Host Tasks</div>
        </div>
    </div>

    <!-- Grafana Time-Series Charts Grid -->
    <div class="grafana-grid">
        <div class="grafana-panel">
            <div class="panel-header">
                <h3><i class="fa-solid fa-microchip" style="color:#38bdf8;"></i> CPU Utilization Time-Series (%)</h3>
                <span class="panel-tag">Live Feed</span>
            </div>
            <div class="chart-canvas-wrap">
                <canvas id="cpuChart"></canvas>
            </div>
        </div>

        <div class="grafana-panel">
            <div class="panel-header">
                <h3><i class="fa-solid fa-memory" style="color:#34d399;"></i> RAM Memory Allocation Trend</h3>
                <span class="panel-tag">Live Feed</span>
            </div>
            <div class="chart-canvas-wrap">
                <canvas id="ramChart"></canvas>
            </div>
        </div>

        <div class="grafana-panel" style="grid-column: 1 / -1; display: none;">
            <!-- Removed network chart -->
        </div>

        <div class="grafana-panel">
            <div class="panel-header">
                <h3><i class="fa-solid fa-hard-drive" style="color:#c084fc;"></i> Disk Storage Trend</h3>
                <span class="panel-tag" id="diskTag">Live Feed</span>
            </div>
            <div class="chart-canvas-wrap">
                <canvas id="diskChart"></canvas>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
// Base arrays for chart data (start empty for true real-time polling)
const maxDataPoints = 12; // roughly 36 seconds of history at 3s intervals

// Initialize Chart configurations
const chartOptions = {
    responsive: true,
    maintainAspectRatio: false,
    plugins: { legend: { display: false } },
    scales: {
        x: { grid: { color: 'rgba(255,255,255,0.05)' }, ticks: { color: '#94a3b8' } },
        y: { grid: { color: 'rgba(255,255,255,0.05)' }, ticks: { color: '#94a3b8' }, min: 0, max: 100 }
    },
    animation: { duration: 400 }
};

const ctxCpu = document.getElementById('cpuChart').getContext('2d');
const cpuChart = new Chart(ctxCpu, {
    type: 'line',
    data: {
        labels: [],
        datasets: [{
            label: 'CPU %',
            data: [],
            borderColor: '#38bdf8',
            backgroundColor: 'rgba(56, 189, 248, 0.15)',
            fill: true,
            tension: 0.4
        }]
    },
    options: chartOptions
});

const ctxRam = document.getElementById('ramChart').getContext('2d');
const ramChart = new Chart(ctxRam, {
    type: 'line',
    data: {
        labels: [],
        datasets: [{
            label: 'RAM %',
            data: [],
            borderColor: '#34d399',
            backgroundColor: 'rgba(52, 211, 153, 0.15)',
            fill: true,
            tension: 0.4
        }]
    },
    options: chartOptions
});

const ctxDisk = document.getElementById('diskChart').getContext('2d');
const diskChart = new Chart(ctxDisk, {
    type: 'line',
    data: {
        labels: [],
        datasets: [{
            label: 'Disk %',
            data: [],
            borderColor: '#c084fc',
            backgroundColor: 'rgba(192, 132, 252, 0.15)',
            fill: true,
            tension: 0.4
        }]
    },
    options: chartOptions
});

// Real-Time Polling Engine
let activeInterval = null;
let currentMode = 'live';

function loadHistoricalData() {
    const range = document.getElementById('timeRange').value;
    currentMode = range;
    
    // Update tags
    document.querySelectorAll('.panel-tag').forEach(tag => {
        tag.textContent = range === 'live' ? 'Live Feed' : 'Historical';
        tag.style.background = range === 'live' ? 'rgba(52, 211, 153, 0.15)' : 'rgba(56, 189, 248, 0.15)';
        tag.style.color = range === 'live' ? '#34d399' : '#38bdf8';
    });

    if (range === 'live') {
        // Clear charts and start live mode
        cpuChart.data.labels = []; cpuChart.data.datasets[0].data = [];
        ramChart.data.labels = []; ramChart.data.datasets[0].data = [];
        diskChart.data.labels = []; diskChart.data.datasets[0].data = [];
        
        if(activeInterval) clearInterval(activeInterval);
        fetchLiveMetrics();
        activeInterval = setInterval(fetchLiveMetrics, 5000); // 5 seconds
        return;
    }
    
    fetch(`api_historical.php?range=${range}`)
        .then(response => response.json())
        .then(data => {
            if(data.error) return;
            
            // Set historical data for all charts
            cpuChart.data.labels = data.labels;
            cpuChart.data.datasets[0].data = data.cpu;
            cpuChart.update('none');
            
            ramChart.data.labels = [...data.labels];
            ramChart.data.datasets[0].data = data.ram;
            ramChart.update('none');
            
            diskChart.data.labels = [...data.labels];
            diskChart.data.datasets[0].data = data.disk;
            diskChart.update('none');
            
            // Background refresh for historical mode (every 60s)
            if(activeInterval) clearInterval(activeInterval);
            activeInterval = setInterval(loadHistoricalData, 60000);
        })
        .catch(err => console.error('Error fetching history:', err));
}

function fetchLiveMetrics() {
    fetch('api_metrics.php')
        .then(response => response.json())
        .then(data => {
            if(data.error) return;

            // 1. Update Gauge DOM Elements
            document.getElementById('gauge-cpu').textContent = data.cpu + '%';
            document.getElementById('gauge-ram').textContent = data.ram + '%';
            document.getElementById('gauge-disk').textContent = data.disk + '%';
            document.getElementById('gauge-processes').textContent = data.processes;

            // 2. Update Charts (Only push if in live mode)
            if (currentMode === 'live') {
                const timeLabel = data.timestamp;
                const maxPoints = 20; // 60 seconds of history at 3s intervals

                // CPU Update
                cpuChart.data.labels.push(timeLabel);
                cpuChart.data.datasets[0].data.push(data.cpu);
                if (cpuChart.data.labels.length > maxPoints) {
                    cpuChart.data.labels.shift();
                    cpuChart.data.datasets[0].data.shift();
                }
                cpuChart.update('none'); // silent update

                // RAM Update
                ramChart.data.labels.push(timeLabel);
                ramChart.data.datasets[0].data.push(data.ram);
                if (ramChart.data.labels.length > maxPoints) {
                    ramChart.data.labels.shift();
                    ramChart.data.datasets[0].data.shift();
                }
                ramChart.update('none');

                // Disk Update
                diskChart.data.labels.push(timeLabel);
                diskChart.data.datasets[0].data.push(data.disk);
                if (diskChart.data.labels.length > maxPoints) {
                    diskChart.data.labels.shift();
                    diskChart.data.datasets[0].data.shift();
                }
                diskChart.update('none');
            }
        })
        .catch(err => console.error('Error fetching metrics:', err));
}

// Initial boot up
loadHistoricalData();

function refreshGrafanaPanels() { loadHistoricalData(); }
function updateGrafanaRange() { loadHistoricalData(); }
</script>

<?php require_once __DIR__ . '/footer.php'; ?>
