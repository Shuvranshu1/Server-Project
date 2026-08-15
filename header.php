<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/functions.php';

$current_page = basename($_SERVER['PHP_SELF']);
$page_title = $page_title ?? 'Proactive Server Monitoring & Alerts';
$is_logged_in = isset($_SESSION['user']) || isset($_SESSION['user_id']);

$notif_res = get_active_notifications_and_check();
$notifications = $notif_res['items'] ?? [];
$unread_count = $notif_res['unread_count'] ?? 0;
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($page_title); ?></title>

    <!-- Google Fonts: Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap"
        rel="stylesheet">

    <!-- FontAwesome 6 Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Inter', system-ui, -apple-system, sans-serif;
        }

        body {
            background-color: #0b0f19;
            color: #f8fafc;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            overflow-x: hidden;
        }

        /* Global High-Contrast Dropdown Option Styling */
        select option {
            background-color: #0f172a !important;
            color: #ffffff !important;
            padding: 8px 12px;
        }

        select option:hover,
        select option:focus,
        select option:checked {
            background-color: #2563eb !important;
            color: #ffffff !important;
        }

        .site-header {
            background: rgba(15, 23, 42, 0.95);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
            position: sticky;
            top: 0;
            z-index: 1000;
        }

        .header-container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 0.85rem 1.5rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .brand-logo-wrap {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .sidebar-toggle-btn {
            background: rgba(255, 255, 255, 0.08);
            border: 1px solid rgba(255, 255, 255, 0.12);
            color: #ffffff;
            width: 40px;
            height: 40px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            font-size: 1.1rem;
            transition: background 0.2s;
        }

        .sidebar-toggle-btn:hover {
            background: rgba(37, 99, 235, 0.3);
            border-color: #3b82f6;
        }

        .brand-logo {
            display: flex;
            align-items: center;
            gap: 0.8rem;
            text-decoration: none;
            color: #ffffff;
            font-weight: 700;
            font-size: 1.25rem;
        }

        .brand-logo i {
            color: #2563eb;
            font-size: 1.6rem;
            background: rgba(37, 99, 235, 0.15);
            padding: 0.5rem;
            border-radius: 10px;
            border: 1px solid rgba(37, 99, 235, 0.3);
        }

        .nav-menu {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            list-style: none;
        }

        .nav-link {
            color: #94a3b8;
            text-decoration: none;
            padding: 0.55rem 0.9rem;
            border-radius: 8px;
            font-size: 0.88rem;
            font-weight: 500;
            transition: all 0.2s ease;
            display: flex;
            align-items: center;
            gap: 0.4rem;
        }

        .nav-link:hover,
        .nav-link.active {
            color: #ffffff;
            background: rgba(255, 255, 255, 0.08);
        }

        .nav-link.active {
            color: #60a5fa;
            font-weight: 600;
            background: rgba(37, 99, 235, 0.15);
            border: 1px solid rgba(37, 99, 235, 0.3);
        }

        .header-right-actions {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        /* Left Collapsible Sidebar Drawer */
        .left-sidebar-drawer {
            position: fixed;
            top: 65px;
            left: -280px;
            width: 260px;
            height: calc(100vh - 65px);
            background: #0f172a;
            border-right: 1px solid rgba(255, 255, 255, 0.1);
            box-shadow: 10px 0 30px rgba(0, 0, 0, 0.5);
            transition: left 0.3s ease;
            z-index: 999;
            padding: 1.5rem 1rem;
            display: flex;
            flex-direction: column;
            gap: 0.5rem;
            overflow-y: auto;
        }

        .left-sidebar-drawer.open {
            left: 0;
        }

        .sidebar-heading {
            font-size: 0.75rem;
            color: #64748b;
            text-transform: uppercase;
            letter-spacing: 1px;
            font-weight: 700;
            margin: 0.5rem 0.8rem;
        }

        .sidebar-item-link {
            color: #cbd5e1;
            text-decoration: none;
            padding: 0.75rem 1rem;
            border-radius: 10px;
            font-size: 0.92rem;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 0.8rem;
            transition: all 0.2s ease;
        }

        .sidebar-item-link:hover,
        .sidebar-item-link.active {
            background: rgba(37, 99, 235, 0.15);
            color: #60a5fa;
            border: 1px solid rgba(37, 99, 235, 0.3);
        }

        .sidebar-item-link i {
            font-size: 1.1rem;
            width: 24px;
            text-align: center;
        }

        /* Table Scrolling and Responsiveness */
        .table-responsive {
            width: 100%;
            max-height: calc(100vh - 320px);
            min-height: 250px;
            margin-bottom: 1.5rem;
            overflow-y: auto;
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
        }

        .table-responsive::-webkit-scrollbar {
            width: 8px;
            height: 8px;
        }

        .table-responsive::-webkit-scrollbar-thumb {
            background: rgba(255, 255, 255, 0.2);
            border-radius: 4px;
        }

        .custom-table th {
            position: sticky;
            top: 0;
            z-index: 10;
            background: #1e293b;
            /* Solid fallback for sticky */
        }

        @supports (backdrop-filter: blur(12px)) {
            .custom-table th {
                background: rgba(15, 23, 42, 0.85);
                backdrop-filter: blur(12px);
                -webkit-backdrop-filter: blur(12px);
            }
        }

        .custom-table th:first-child,
        .custom-table td:first-child {
            padding-left: 1.5rem;
        }

        .custom-table th:last-child,
        .custom-table td:last-child {
            padding-right: 1.5rem;
        }

        /* Mobile First Responsiveness */
        .mobile-menu-btn {
            display: none;
            background: none;
            border: none;
            color: #f1f5f9;
            font-size: 1.5rem;
            cursor: pointer;
        }

        body {
            overflow-x: hidden;
        }

        @media (max-width: 992px) {
            .sidebar {
                transform: translateX(-100%);
                position: fixed;
                z-index: 1000;
                width: 260px;
                height: 100vh;
                transition: transform 0.3s ease;
            }

            .sidebar.open {
                transform: translateX(0);
            }

            .main-content {
                margin-left: 0 !important;
                width: 100%;
                max-width: 100vw;
                padding: 1rem;
            }

            .mobile-menu-btn {
                display: block;
                margin-right: 1rem;
            }

            .page-header {
                flex-direction: column;
                align-items: flex-start;
                gap: 1rem;
            }

            .auth-card {
                width: 100%;
                margin: 1rem auto;
                padding: 1.5rem;
                box-sizing: border-box;
            }

            .glass-card {
                padding: 1rem;
                box-sizing: border-box;
            }

            .page-container {
                padding: 0.5rem;
            }

            .navbar {
                padding: 0.5rem 1rem;
                flex-wrap: wrap;
            }

            .nav-menu {
                display: none;
            }

            /* Hide top links on mobile, use sidebar */
        }

        @media (max-width: 600px) {

            .stat-grid,
            .charts-grid {
                grid-template-columns: 1fr;
            }

            .custom-table th,
            .custom-table td {
                padding: 0.6rem;
                font-size: 0.8rem;
            }
        }

        /* Notification Dropdown Style */
        .notif-wrapper {
            position: relative;
        }

        .notif-btn {
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.1);
            color: #f1f5f9;
            width: 42px;
            height: 42px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            position: relative;
            transition: background 0.2s;
        }

        .notif-btn:hover {
            background: rgba(255, 255, 255, 0.12);
        }

        .notif-badge {
            position: absolute;
            top: -4px;
            right: -4px;
            background: #ef4444;
            color: #ffffff;
            font-size: 0.72rem;
            font-weight: 700;
            width: 18px;
            height: 18px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            border: 2px solid #0f172a;
            animation: pulse-red 2s infinite;
        }

        @keyframes pulse-red {
            0% {
                box-shadow: 0 0 0 0 rgba(239, 68, 68, 0.7);
            }

            70% {
                box-shadow: 0 0 0 8px rgba(239, 68, 68, 0);
            }

            100% {
                box-shadow: 0 0 0 0 rgba(239, 68, 68, 0);
            }
        }

        .notif-dropdown {
            position: absolute;
            right: 0;
            top: 50px;
            width: 370px;
            background: #1e293b;
            border: 1px solid rgba(255, 255, 255, 0.12);
            border-radius: 14px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.5);
            display: none;
            z-index: 1050;
            overflow: hidden;
        }

        .notif-dropdown.show {
            display: block;
        }

        .notif-header {
            padding: 1rem 1.2rem;
            background: #0f172a;
            border-bottom: 1px solid #334155;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .notif-header h4 {
            font-size: 0.95rem;
            color: #ffffff;
            font-weight: 600;
        }

        .clear-notif-btn {
            background: transparent;
            border: 1px solid #334155;
            color: #f87171;
            font-size: 0.78rem;
            padding: 0.25rem 0.6rem;
            border-radius: 6px;
            cursor: pointer;
            transition: all 0.2s;
        }

        .clear-notif-btn:hover {
            background: rgba(239, 68, 68, 0.15);
            border-color: #ef4444;
        }

        .notif-body {
            max-height: 340px;
            overflow-y: auto;
        }

        .notif-item {
            padding: 0.9rem 1.2rem;
            border-bottom: 1px solid rgba(255, 255, 255, 0.05);
            display: flex;
            gap: 0.8rem;
            align-items: flex-start;
        }

        .notif-icon.red {
            color: #f87171;
            font-size: 1.1rem;
            margin-top: 2px;
        }

        .notif-icon.amber {
            color: #fbbf24;
            font-size: 1.1rem;
            margin-top: 2px;
        }

        .notif-icon.green {
            color: #34d399;
            font-size: 1.1rem;
            margin-top: 2px;
        }

        .sev-badge {
            display: inline-block;
            padding: 0.15rem 0.5rem;
            border-radius: 12px;
            font-size: 0.7rem;
            font-weight: 700;
            margin-left: 0.4rem;
        }

        .sev-badge.red {
            background: rgba(239, 68, 68, 0.15);
            color: #f87171;
            border: 1px solid rgba(239, 68, 68, 0.3);
        }

        .sev-badge.amber {
            background: rgba(245, 158, 11, 0.15);
            color: #fbbf24;
            border: 1px solid rgba(245, 158, 11, 0.3);
        }

        .sev-badge.green {
            background: rgba(16, 185, 129, 0.15);
            color: #34d399;
            border: 1px solid rgba(16, 185, 129, 0.3);
        }

        .notif-text {
            font-size: 0.85rem;
            color: #cbd5e1;
            line-height: 1.4;
        }

        .notif-time {
            font-size: 0.75rem;
            color: #64748b;
            margin-top: 3px;
        }

        .empty-notif {
            padding: 2rem;
            text-align: center;
            color: #64748b;
            font-size: 0.9rem;
        }

        .req-star {
            color: #ef4444;
            margin-left: 2px;
            font-weight: bold;
        }

        /* Floating AI Assistant Chatbot Launcher Widget */
        .ai-floating-widget {
            position: fixed;
            bottom: 25px;
            right: 25px;
            z-index: 9999;
        }

        .ai-launcher-btn {
            width: 58px;
            height: 58px;
            border-radius: 50%;
            background: linear-gradient(135deg, #a855f7, #6366f1);
            color: #ffffff;
            border: none;
            box-shadow: 0 8px 25px rgba(168, 85, 247, 0.4);
            font-size: 1.5rem;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        }

        .ai-launcher-btn:hover {
            transform: scale(1.1) rotate(5deg);
        }

        /* Profile Dropdown Style */
        .profile-wrapper {
            position: relative;
            display: inline-block;
        }

        .profile-btn {
            background: rgba(15, 23, 42, 0.5);
            border: 1px solid rgba(255, 255, 255, 0.1);
            color: #f1f5f9;
            padding: 0.5rem;
            border-radius: 50%;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s ease;
        }

        .profile-btn:hover {
            background: rgba(255, 255, 255, 0.1);
        }

        .profile-dropdown {
            position: absolute;
            right: 0;
            top: 110%;
            width: 200px;
            background: rgba(15, 23, 42, 0.95);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 12px;
            padding: 0.5rem;
            display: none;
            flex-direction: column;
            gap: 0.2rem;
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.5);
            z-index: 1000;
        }

        .profile-wrapper:hover .profile-dropdown {
            display: flex;
        }

        .profile-dropdown a {
            color: #cbd5e1;
            text-decoration: none;
            padding: 0.7rem 1rem;
            border-radius: 8px;
            font-size: 0.9rem;
            transition: all 0.2s;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .profile-dropdown a:hover {
            background: rgba(255, 255, 255, 0.1);
            color: #fff;
        }

        .profile-dropdown .danger-link {
            color: #f43f5e;
        }

        .profile-dropdown .danger-link:hover {
            background: rgba(244, 63, 94, 0.1);
        }

        /* Toast Notification Styles */
        .toast-container {
            position: fixed;
            top: 80px;
            right: 25px;
            z-index: 99999;
            display: flex;
            flex-direction: column;
            gap: 0.75rem;
            pointer-events: none;
        }

        .toast-popup {
            pointer-events: auto;
            min-width: 320px;
            max-width: 450px;
            background: #1e293b;
            border-radius: 12px;
            padding: 1rem 1.25rem;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.5);
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
            color: #ffffff;
            font-size: 0.92rem;
            font-weight: 500;
            border: 1px solid rgba(255, 255, 255, 0.1);
            transform: translateX(120%);
            opacity: 0;
            transition: transform 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275), opacity 0.4s ease;
        }

        .toast-popup.show {
            transform: translateX(0);
            opacity: 1;
        }

        .toast-popup.toast-success {
            border-left: 4px solid #10b981;
            background: linear-gradient(135deg, #1e293b, #0f172a);
        }

        .toast-popup.toast-success .toast-icon {
            color: #34d399;
            font-size: 1.3rem;
        }

        .toast-popup.toast-danger {
            border-left: 4px solid #ef4444;
            background: linear-gradient(135deg, #1e293b, #0f172a);
        }

        .toast-popup.toast-danger .toast-icon {
            color: #f87171;
            font-size: 1.3rem;
        }

        .toast-content {
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .toast-close {
            background: transparent;
            border: none;
            color: #94a3b8;
            font-size: 1.3rem;
            cursor: pointer;
            line-height: 1;
            padding: 0 0.2rem;
            transition: color 0.2s;
        }

        .toast-close:hover {
            color: #ffffff;
        }
    </style>
</head>

<body>

    <?php
    // Global Toast Handling
    $global_success = $success_msg ?? $_SESSION['success_msg'] ?? $success_message ?? '';
    $global_error = $error_msg ?? $_SESSION['error_msg'] ?? $error_message ?? '';
    if (!empty($suppress_global_toast)) {
        $global_error = '';
        $global_success = '';
    }
    unset($_SESSION['success_msg'], $_SESSION['error_msg']);
    ?>

    <div id="globalToastContainer" class="toast-container">
        <?php if (!empty($global_success)): ?>
            <div class="toast-popup toast-success" id="globalToastSuccess">
                <div class="toast-content">
                    <i class="fa-solid fa-circle-check toast-icon"></i>
                    <span><?php echo htmlspecialchars($global_success); ?></span>
                </div>
                <button class="toast-close" onclick="closeGlobalToast('globalToastSuccess')">&times;</button>
            </div>
        <?php endif; ?>

        <?php if (!empty($global_error)): ?>
            <div class="toast-popup toast-danger" id="globalToastError">
                <div class="toast-content">
                    <i class="fa-solid fa-triangle-exclamation toast-icon"></i>
                    <span><?php echo htmlspecialchars($global_error); ?></span>
                </div>
                <button class="toast-close" onclick="closeGlobalToast('globalToastError')">&times;</button>
            </div>
        <?php endif; ?>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const successToast = document.getElementById('globalToastSuccess');
            if (successToast) {
                setTimeout(() => successToast.classList.add('show'), 100);
                setTimeout(() => closeGlobalToast('globalToastSuccess'), 3500);
            }

            const errorToast = document.getElementById('globalToastError');
            if (errorToast) {
                setTimeout(() => errorToast.classList.add('show'), 100);
                setTimeout(() => closeGlobalToast('globalToastError'), 4500);
            }
        });

        function closeGlobalToast(id) {
            const toast = document.getElementById(id);
            if (toast) {
                toast.classList.remove('show');
                setTimeout(() => toast.remove(), 400);
            }
        }
    </script>

    <header class="site-header">
        <div class="header-container">
            <div class="brand-logo-wrap">
                <?php if ($is_logged_in): ?>
                    <!-- Left Sidebar Toggle Button (Only Logged-In Users) -->
                    <button class="sidebar-toggle-btn" id="sidebarToggleBtn" title="Toggle Navigation Sidebar">
                        <i class="fa-solid fa-bars"></i>
                    </button>
                <?php endif; ?>

                <a href="<?php echo $is_logged_in ? 'dashboard.php' : 'index.php'; ?>" class="brand-logo">
                    <i class="fa-solid fa-server"></i>
                    <span>Proactive Server</span>
                </a>
            </div>

            <ul class="nav-menu">
                <?php if (!$is_logged_in): ?>
                    <li><a href="index.php" class="nav-link <?php echo $current_page === 'index.php' ? 'active' : ''; ?>"><i
                                class="fa-solid fa-house"></i> Home</a></li>
                <?php endif; ?>

                <?php if ($is_logged_in): ?>
                    <!-- Protected Management Links (Header View) -->
                    <li><a href="dashboard.php"
                            class="nav-link <?php echo $current_page === 'dashboard.php' ? 'active' : ''; ?>"><i
                                class="fa-solid fa-gauge-high"></i> Dashboard</a></li>
                    <li><a href="real_time_alerts.php"
                            class="nav-link <?php echo $current_page === 'real_time_alerts.php' ? 'active' : ''; ?>"><i
                                class="fa-solid fa-bell"></i> Alerts</a></li>
                    <li><a href="grafana.php"
                            class="nav-link <?php echo $current_page === 'grafana.php' ? 'active' : ''; ?>"><i
                                class="fa-solid fa-chart-line"></i> Grafana</a></li>
                    <li><a href="backup_management.php"
                            class="nav-link <?php echo $current_page === 'backup_management.php' ? 'active' : ''; ?>"><i
                                class="fa-solid fa-database"></i> Backup</a></li>
                    <li><a href="security_logs.php"
                            class="nav-link <?php echo $current_page === 'security_logs.php' ? 'active' : ''; ?>"><i
                                class="fa-solid fa-shield-halved"></i> Security</a></li>
                    <li><a href="reports.php"
                            class="nav-link <?php echo $current_page === 'reports.php' ? 'active' : ''; ?>"><i
                                class="fa-solid fa-file-invoice"></i> Reports</a></li>
                <?php else: ?>
                    <!-- Public Links ONLY when Logged Out (Vlog & Contact) -->
                    <li><a href="vlog.php" class="nav-link <?php echo $current_page === 'vlog.php' ? 'active' : ''; ?>"><i
                                class="fa-solid fa-newspaper"></i> Vlog</a></li>
                    <li><a href="contact.php"
                            class="nav-link <?php echo $current_page === 'contact.php' ? 'active' : ''; ?>"><i
                                class="fa-solid fa-envelope"></i> Contact</a></li>
                <?php endif; ?>

                <?php if (!$is_logged_in): ?>
                    <li><a href="login.php" class="nav-link <?php echo $current_page === 'login.php' ? 'active' : ''; ?>"><i
                                class="fa-solid fa-right-to-bracket"></i> Login</a></li>
                    <li><a href="register.php"
                            class="nav-link <?php echo $current_page === 'register.php' ? 'active' : ''; ?>"><i
                                class="fa-solid fa-user-plus"></i> Register</a></li>
                <?php endif; ?>
            </ul>

            <div class="header-right-actions">
                <?php if ($is_logged_in): ?>
                    <!-- Notification Bell with Dynamic Unread Badge Reset -->
                    <div class="notif-wrapper">
                        <button class="notif-btn" id="notifBtn" onclick="toggleNotifications()">
                            <i class="fa-solid fa-bell"></i>
                            <?php if ($unread_count > 0): ?>
                                <span class="notif-badge" id="notifBadge"><?php echo $unread_count; ?></span>
                                <script>
                                    (function() {
                                        try {
                                            var localRead = parseInt(localStorage.getItem('notifications_read_at') || '0', 10);
                                            var localCleared = parseInt(localStorage.getItem('notifications_cleared_at') || '0', 10);
                                            var lastRead = Math.max(localRead, localCleared);
                                            var latestAlertTime = <?php 
                                                $max_ts = 0;
                                                foreach ($notifications as $n) {
                                                    if (isset($n['severity']) && ($n['severity'] === 'Critical' || $n['severity'] === 'Warning' || $n['severity'] === 'Medium')) {
                                                        $ts = isset($n['unix_time']) ? $n['unix_time'] * 1000 : (isset($n['timestamp']) ? strtotime($n['timestamp']) * 1000 : 0);
                                                        if ($ts > $max_ts) $max_ts = $ts;
                                                    }
                                                }
                                                echo $max_ts;
                                            ?>;
                                            if (lastRead > 0 && latestAlertTime > 0 && lastRead >= latestAlertTime) {
                                                var badge = document.getElementById('notifBadge');
                                                if (badge) {
                                                    badge.style.display = 'none';
                                                    badge.remove();
                                                }
                                            }
                                        } catch(e){}
                                    })();
                                </script>
                            <?php endif; ?>
                        </button>

                        <div class="notif-dropdown" id="notifDropdown">
                            <div class="notif-header">
                                <h4>System Notifications</h4>
                                <?php if (count($notifications) > 0): ?>
                                    <button class="clear-notif-btn" onclick="clearAllNotifications()"><i
                                            class="fa-solid fa-check-double"></i> Clear All</button>
                                <?php endif; ?>
                            </div>
                            <div class="notif-body" id="notifBody">
                                <?php if (count($notifications) > 0): ?>
                                    <?php foreach ($notifications as $n): ?>
                                        <div class="notif-item">
                                            <i
                                                class="fa-solid <?php echo htmlspecialchars($n['icon']); ?> notif-icon <?php echo htmlspecialchars($n['badge_color']); ?>"></i>
                                            <div>
                                                <div class="notif-text">
                                                    <strong><?php echo htmlspecialchars($n['metric']); ?></strong>:
                                                    <?php echo htmlspecialchars($n['value']); ?>
                                                    <span
                                                        class="sev-badge <?php echo htmlspecialchars($n['badge_color']); ?>"><?php echo htmlspecialchars($n['severity']); ?></span>
                                                </div>
                                                <div style="font-size:0.8rem; color:#94a3b8; margin-top:2px;">
                                                    <?php echo htmlspecialchars($n['message']); ?></div>
                                                <div class="notif-time"><?php echo htmlspecialchars($n['time']); ?> &bull; Limit:
                                                    <?php echo htmlspecialchars($n['threshold']); ?></div>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <div class="empty-notif"><i class="fa-solid fa-bell-slash"
                                            style="font-size:1.5rem; margin-bottom:0.5rem; color:#475569;"></i><br>No active
                                        notifications</div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>

                    <div class="profile-wrapper" style="margin-left: 0.5rem;">
                        <button class="profile-btn">
                            <i class="fa-solid fa-circle-user" style="font-size: 1.4rem; color: #38bdf8;"></i>
                        </button>
                        <div class="profile-dropdown">
                            <div style="padding: 0.5rem 1rem; border-bottom: 1px solid rgba(255,255,255,0.1); margin-bottom: 0.5rem;">
                                
                            </div>
                            <a href="profile.php"><i class="fa-solid fa-id-badge"></i> My Profile</a>
                            <a href="logout.php" class="danger-link"><i class="fa-solid fa-arrow-right-from-bracket"></i>
                                Logout</a>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </header>

    <?php if ($is_logged_in): ?>
        <!-- Left Collapsible Sidebar Drawer -->
        <div class="left-sidebar-drawer" id="leftSidebar">
            <div class="sidebar-heading">Platform Navigation</div>
            <a href="dashboard.php"
                class="sidebar-item-link <?php echo $current_page === 'dashboard.php' ? 'active' : ''; ?>"><i
                    class="fa-solid fa-gauge-high" style="color:#60a5fa;"></i> Dashboard</a>
            <a href="real_time_alerts.php"
                class="sidebar-item-link <?php echo $current_page === 'real_time_alerts.php' ? 'active' : ''; ?>"><i
                    class="fa-solid fa-bell" style="color:#fbbf24;"></i> Real-Time Alerts</a>
            <a href="grafana.php"
                class="sidebar-item-link <?php echo $current_page === 'grafana.php' ? 'active' : ''; ?>"><i
                    class="fa-solid fa-chart-line" style="color:#34d399;"></i> Grafana Analytics</a>
            <a href="backup_management.php"
                class="sidebar-item-link <?php echo $current_page === 'backup_management.php' ? 'active' : ''; ?>"><i
                    class="fa-solid fa-database" style="color:#f43f5e;"></i> Backup & Recovery</a>
            <a href="security_logs.php"
                class="sidebar-item-link <?php echo $current_page === 'security_logs.php' ? 'active' : ''; ?>"><i
                    class="fa-solid fa-shield-halved" style="color:#eab308;"></i> Security Logs</a>
            <a href="reports.php"
                class="sidebar-item-link <?php echo $current_page === 'reports.php' ? 'active' : ''; ?>"><i
                    class="fa-solid fa-file-invoice" style="color:#38bdf8;"></i> System Reports</a>
            <?php if (($_SESSION['role'] ?? '') === 'admin'): ?>
                <a href="users.php"
                    class="sidebar-item-link <?php echo $current_page === 'users.php' ? 'active' : ''; ?>"><i
                        class="fa-solid fa-users-gear" style="color:#fb7185;"></i> User Management</a>
                <a href="manage_vlogs.php"
                    class="sidebar-item-link <?php echo $current_page === 'manage_vlogs.php' ? 'active' : ''; ?>"><i
                        class="fa-solid fa-newspaper" style="color:#a855f7;"></i> Manage Vlogs</a>
                <a href="contact_messages.php"
                    class="sidebar-item-link <?php echo $current_page === 'contact_messages.php' ? 'active' : ''; ?>"><i
                        class="fa-solid fa-envelope" style="color:#34d399;"></i> Contact Messages</a>
            <?php endif; ?>

            <div class="sidebar-heading" style="margin-top: auto;">Account</div>
            <a href="profile.php"
                class="sidebar-item-link <?php echo $current_page === 'profile.php' ? 'active' : ''; ?>"><i
                    class="fa-solid fa-id-badge" style="color:#60a5fa;"></i> My Profile</a>
            <a href="logout.php" class="sidebar-item-link" style="color:#f87171;"><i
                    class="fa-solid fa-right-from-bracket"></i> Logout Session</a>
        </div>
    <?php endif; ?>

    <!-- Floating AI Chatbot Launcher Widget Button (Available Public & Authenticated) -->
    <div class="ai-floating-widget">
        <a href="ai_assistant.php" class="ai-launcher-btn" title="Ask AI Assistant">
            <i class="fa-solid fa-robot"></i>
        </a>
    </div>

    <script>
        // Left Sidebar Toggle Functionality
        const sidebarToggleBtn = document.getElementById('sidebarToggleBtn');
        const leftSidebar = document.getElementById('leftSidebar');

        if (sidebarToggleBtn && leftSidebar) {
            sidebarToggleBtn.addEventListener('click', function (e) {
                e.stopPropagation();
                leftSidebar.classList.toggle('open');
            });

            document.addEventListener('click', function (e) {
                if (!e.target.closest('#leftSidebar') && !e.target.closest('#sidebarToggleBtn')) {
                    leftSidebar.classList.remove('open');
                }
            });
        }

        // Initialize read & cleared timestamps from browser localStorage and PHP session
        const localReadTime = parseInt(localStorage.getItem('notifications_read_at') || '0', 10);
        const serverReadTime = <?php echo isset($_SESSION['notifications_read_at']) ? $_SESSION['notifications_read_at'] * 1000 : 0; ?>;
        window.lastReadTime = Math.max(localReadTime, serverReadTime);

        const localClearedTime = parseInt(localStorage.getItem('notifications_cleared_at') || '0', 10);
        const serverClearedTime = <?php echo isset($_SESSION['notifications_cleared']) ? $_SESSION['notifications_cleared'] * 1000 : 0; ?>;
        window.notificationsClearedAt = Math.max(localClearedTime, serverClearedTime);

        function toggleNotifications() {
            const el = document.getElementById('notifDropdown');
            if (el) {
                const isOpening = !el.classList.contains('show');
                el.classList.toggle('show');

                if (isOpening) {
                    const now = Date.now();
                    window.lastReadTime = now;
                    localStorage.setItem('notifications_read_at', now.toString());

                    const badge = document.getElementById('notifBadge');
                    if (badge) badge.remove();

                    const formData = new FormData();
                    formData.append('action', 'mark_notifications_read');
                    fetch('functions.php', { method: 'POST', body: formData });
                }
            }
        }

        function clearAllNotifications() {
            const now = Date.now();
            window.lastReadTime = now;
            window.notificationsClearedAt = now;
            localStorage.setItem('notifications_read_at', now.toString());
            localStorage.setItem('notifications_cleared_at', now.toString());

            const formData = new FormData();
            formData.append('action', 'clear_notifications');

            fetch('functions.php', { method: 'POST', body: formData })
                .then(res => res.json())
                .then(data => {
                    const badge = document.getElementById('notifBadge');
                    if (badge) badge.remove();

                    const body = document.getElementById('notifBody');
                    if (body) {
                        body.innerHTML = '<div class="empty-notif"><i class="fa-solid fa-bell-slash" style="font-size:1.5rem; margin-bottom:0.5rem; color:#475569;"></i><br>No active notifications</div>';
                    }

                    const clearBtn = document.querySelector('.clear-notif-btn');
                    if (clearBtn) clearBtn.remove();
                });
        }

        window.addEventListener('click', function (e) {
            if (!e.target.closest('.notif-wrapper')) {
                const el = document.getElementById('notifDropdown');
                if (el) el.classList.remove('show');
            }
        });

        // SSE Real-Time Notification Logic
        if (typeof EventSource !== "undefined") {
            window.sseSource = new EventSource("alerts_sse.php");
            
            // Close SSE connection when navigating away to prevent race conditions with notifications
            window.addEventListener('beforeunload', function() {
                if(window.sseSource) {
                    window.sseSource.close();
                }
            });

            window.sseSource.onmessage = function (event) {
                try {
                    const data = JSON.parse(event.data);
                    if (data.error) return; // connection failed

                    // Filter for only active alerts
                    let activeAlerts = data.filter(item => {
                        if (item.alert_type !== 'Critical' && item.alert_type !== 'Warning') return false;
                        if (window.notificationsClearedAt && (item.unix_time * 1000) <= window.notificationsClearedAt) return false;
                        return true;
                    });

                    // Count truly new alerts that arrived AFTER the user last opened the bell
                    let unreadCount = activeAlerts.filter(item => (item.unix_time * 1000) > window.lastReadTime).length;

                    // Update Bell Badge
                    let badge = document.getElementById('notifBadge');
                    if (unreadCount > 0) {
                        if (!badge) {
                            badge = document.createElement('span');
                            badge.className = 'notif-badge';
                            badge.id = 'notifBadge';
                            document.getElementById('notifBtn').appendChild(badge);
                        }
                        badge.innerText = unreadCount;
                    } else {
                        if (badge) badge.remove();
                    }

                    // Update Dropdown Content
                    const body = document.getElementById('notifBody');
                    if (body) {
                        if (activeAlerts.length > 0) {
                            let html = '';
                            activeAlerts.forEach(alert => {
                                let color = alert.alert_type === 'Critical' ? 'red' : 'amber';
                                let icon = alert.alert_type === 'Critical' ? 'fa-triangle-exclamation' : 'fa-circle-exclamation';
                                html += `
                        <div class="notif-item">
                            <i class="fa-solid ${icon} notif-icon ${color}"></i>
                            <div>
                                <div class="notif-text">
                                    <strong>${alert.metric_name}</strong>: ${alert.metric_value}% 
                                    <span class="sev-badge ${color}">${alert.alert_type}</span>
                                </div>
                                <div style="font-size:0.8rem; color:#94a3b8; margin-top:2px;">${alert.alert_message}</div>
                                <div class="notif-time">${alert.timestamp} &bull; Limit: ${alert.threshold_value}%</div>
                            </div>
                        </div>`;
                            });
                            body.innerHTML = html;
                        } else {
                            body.innerHTML = '<div class="empty-notif"><i class="fa-solid fa-bell-slash" style="font-size:1.5rem; margin-bottom:0.5rem; color:#475569;"></i><br>No active notifications</div>';
                        }
                    }
                } catch (e) {
                    console.error("Error parsing SSE data", e);
                }
            };
        }
    </script>
    <main style="flex: 1;">