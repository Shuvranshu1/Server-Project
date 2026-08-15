<?php
require_once __DIR__ . '/functions.php';

// Ensure user is logged in
if (!isset($_SESSION['user']) && !isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$page_title = "AI System Assistant - Server Health Monitoring";
require_once __DIR__ . '/header.php';
?>

<div class="ai-page-container">
    <div class="ai-header">
        <div class="ai-badge"><i class="fa-solid fa-robot"></i> System AI Assistant</div>
        <h1>Server Health Intelligent Guide</h1>
        <p>Ask questions about server metrics, navigation, backup configuration, alerts, security logs, or platform features.</p>
    </div>

    <div class="chat-card">
        <div class="chat-messages" id="chatMessages">
            <div class="message bot">
                <div class="bot-avatar"><i class="fa-solid fa-robot"></i></div>
                <div class="msg-bubble">
                    <p>Hello! I am your <strong>Server Health AI Assistant</strong>. &#128075;</p>
                    <p style="margin-top: 0.5rem;">How can I assist you with your infrastructure today?</p>
                    
                    <div class="quick-chips">
                        <button onclick="sendQuickQuery('How do I configure Real-Time Alerts?')"><i class="fa-solid fa-bell"></i> Real-Time Alerts</button>
                        <button onclick="sendQuickQuery('Where can I manage Server Backups?')"><i class="fa-solid fa-database"></i> Backup & Recovery</button>
                        <button onclick="sendQuickQuery('Show me Grafana Analytics')"><i class="fa-solid fa-chart-line"></i> Grafana Analytics</button>
                        <button onclick="sendQuickQuery('How do I download System Health Reports?')"><i class="fa-solid fa-file-invoice"></i> System Reports</button>
                        <button onclick="sendQuickQuery('Explain CPU and Memory metric thresholds')"><i class="fa-solid fa-microchip"></i> Metric Thresholds</button>
                    </div>
                </div>
            </div>
        </div>

        <div class="chat-input-bar">
            <input type="text" id="userInput" placeholder="Ask AI Assistant (e.g. 'How to reset password?', 'Open Grafana')..." onkeypress="if(event.key==='Enter') sendMessage()">
            <button onclick="sendMessage()"><i class="fa-solid fa-paper-plane"></i> Send</button>
        </div>
    </div>
</div>

<style>
.ai-page-container { max-width: 900px; margin: 2.5rem auto; padding: 0 1.5rem; }
.ai-header { text-align: center; margin-bottom: 2rem; }
.ai-badge { background: rgba(168, 85, 247, 0.15); color: #c084fc; border: 1px solid rgba(168, 85, 247, 0.3); padding: 0.4rem 1rem; border-radius: 20px; font-size: 0.85rem; font-weight: 600; display: inline-block; margin-bottom: 0.8rem; }
.ai-header h1 { font-size: 2.2rem; color: #ffffff; font-weight: 700; }
.ai-header p { color: #94a3b8; margin-top: 0.5rem; }
.chat-card { background: #1e293b; border: 1px solid rgba(255, 255, 255, 0.1); border-radius: 18px; overflow: hidden; display: flex; flex-direction: column; height: 580px; box-shadow: 0 25px 50px rgba(0, 0, 0, 0.4); }
.chat-messages { flex: 1; padding: 1.5rem; overflow-y: auto; display: flex; flex-direction: column; gap: 1.2rem; }
.message { display: flex; gap: 1rem; max-width: 85%; }
.message.bot { align-self: flex-start; }
.message.user { align-self: flex-end; flex-direction: row-reverse; }
.bot-avatar { width: 40px; height: 40px; background: linear-gradient(135deg, #a855f7, #6366f1); color: #ffffff; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 1.2rem; flex-shrink: 0; }
.msg-bubble { background: #0f172a; border: 1px solid #334155; color: #f1f5f9; padding: 1rem 1.2rem; border-radius: 14px; font-size: 0.95rem; line-height: 1.6; }
.message.user .msg-bubble { background: #2563eb; border-color: #3b82f6; color: #ffffff; }
.quick-chips { display: flex; flex-wrap: wrap; gap: 0.5rem; margin-top: 1rem; }
.quick-chips button { background: rgba(255, 255, 255, 0.06); border: 1px solid #334155; color: #60a5fa; padding: 0.4rem 0.8rem; border-radius: 20px; font-size: 0.82rem; cursor: pointer; transition: all 0.2s ease; display: flex; align-items: center; gap: 0.4rem; }
.quick-chips button:hover { background: rgba(37, 99, 235, 0.2); border-color: #3b82f6; color: #ffffff; }
.chat-input-bar { padding: 1rem 1.5rem; background: #0f172a; border-top: 1px solid #334155; display: flex; gap: 0.8rem; }
.chat-input-bar input { flex: 1; background: #1e293b; border: 1px solid #334155; border-radius: 10px; padding: 0.8rem 1.2rem; color: #ffffff; font-size: 0.95rem; outline: none; }
.chat-input-bar input:focus { border-color: #a855f7; }
.chat-input-bar button { background: linear-gradient(135deg, #a855f7, #6366f1); color: #ffffff; border: none; border-radius: 10px; padding: 0.8rem 1.5rem; font-weight: 600; cursor: pointer; display: flex; align-items: center; gap: 0.5rem; }
.chat-input-bar button:hover { opacity: 0.9; }
.nav-link-btn { background: #2563eb; color: #ffffff; padding: 0.4rem 0.9rem; border-radius: 6px; text-decoration: none; font-weight: 600; font-size: 0.85rem; display: inline-flex; align-items: center; gap: 0.4rem; margin-top: 0.6rem; }
</style>

<script>
function sendQuickQuery(text) { document.getElementById('userInput').value = text; sendMessage(); }
function sendMessage() { const input = document.getElementById('userInput'); const text = input.value.trim(); if (!text) return; appendUserMessage(text); input.value = ''; setTimeout(() => { const response = generateAIResponse(text); appendBotMessage(response); }, 400); }
function appendUserMessage(text) { const container = document.getElementById('chatMessages'); const msgDiv = document.createElement('div'); msgDiv.className = 'message user'; msgDiv.innerHTML = `<div class="msg-bubble">${escapeHtml(text)}</div>`; container.appendChild(msgDiv); container.scrollTop = container.scrollHeight; }
function appendBotMessage(htmlContent) { const container = document.getElementById('chatMessages'); const msgDiv = document.createElement('div'); msgDiv.className = 'message bot'; msgDiv.innerHTML = `<div class="bot-avatar"><i class="fa-solid fa-robot"></i></div><div class="msg-bubble">${htmlContent}</div>`; container.appendChild(msgDiv); container.scrollTop = container.scrollHeight; }

function generateAIResponse(query) {
    const q = query.toLowerCase();
    if (q.includes('alert') || q.includes('threshold') || q.includes('downtime')) {
        return `<p><strong>Real-Time Alerts & Thresholds:</strong></p><p>Set custom metric limits and view active warnings. Alerts trigger email notifications from <code>admin.servermonitoring@gmail.com</code>.</p><a href="real_time_alerts.php" class="nav-link-btn"><i class="fa-solid fa-bell"></i> Go to Real-Time Alerts</a>`;
    }
    if (q.includes('backup') || q.includes('restore')) {
        return `<p><strong>Backup & Recovery:</strong></p><p>Automated database snapshots and restore points with zero data loss.</p><a href="backup_management.php" class="nav-link-btn"><i class="fa-solid fa-database"></i> Open Backup Management</a>`;
    }
    if (q.includes('grafana') || q.includes('chart')) {
        return `<p><strong>Grafana Analytics Console:</strong></p><p>Visualize CPU, Memory, Disk I/O, and Network rate metrics in real-time.</p><a href="grafana.php" class="nav-link-btn"><i class="fa-solid fa-chart-line"></i> Launch Grafana Console</a>`;
    }
    if (q.includes('report') || q.includes('download')) {
        return `<p><strong>System Health Reports:</strong></p><p>Generate and export infrastructure performance text/PDF summaries.</p><a href="reports.php" class="nav-link-btn"><i class="fa-solid fa-file-invoice"></i> View System Reports</a>`;
    }
    return `<p>I understand you are asking about <strong>"${escapeHtml(query)}"</strong>.</p><div style="display:flex; gap:0.5rem; flex-wrap:wrap; margin-top:0.5rem;"><a href="dashboard.php" class="nav-link-btn"><i class="fa-solid fa-gauge-high"></i> Dashboard</a><a href="grafana.php" class="nav-link-btn"><i class="fa-solid fa-chart-line"></i> Grafana</a></div>`;
}

function escapeHtml(text) { return text.replace(/&/g, "&amp;").replace(/</g, "&lt;").replace(/>/g, "&gt;"); }
</script>

<?php require_once __DIR__ . '/footer.php'; ?>
