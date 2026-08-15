<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "server_monitoring";
$conn = new mysqli($servername, $username, $password, $dbname);

// Add or Update Configuration
if (isset($_POST['save_config'])) {
    $config_name = $_POST['config_name'];
    $config_value = $_POST['config_value'];

    // Check if config already exists
    $sql_check = "SELECT * FROM configurations WHERE config_name='$config_name'";
    $result_check = $conn->query($sql_check);

    if ($result_check->num_rows > 0) {
        // Update existing config
        $sql = "UPDATE configurations SET config_value='$config_value' WHERE config_name='$config_name'";
    } else {
        // Add new config
        $sql = "INSERT INTO configurations (config_name, config_value) VALUES ('$config_name', '$config_value')";
    }

    if ($conn->query($sql) === TRUE) {
        echo "Configuration saved successfully";
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
}

// Fetch Configurations
$sql = "SELECT * FROM configurations";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Admin | Dashboard</title>
  <link rel="stylesheet" href="AdminLTE-3.1.0/plugins/fontawesome-free/css/all.min.css">
  <link rel="stylesheet" href="AdminLTE-3.1.0/dist/css/adminlte.min.css">

  <!-- Google Font: Source Sans Pro -->
  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="plugins/fontawesome-free/css/all.min.css">
  <!-- Ionicons -->
  <link rel="stylesheet" href="https://code.ionicframework.com/ionicons/2.0.1/css/ionicons.min.css">
  <!-- Tempusdominus Bootstrap 4 -->
  <link rel="stylesheet" href="plugins/tempusdominus-bootstrap-4/css/tempusdominus-bootstrap-4.min.css">
  <!-- iCheck -->
  <link rel="stylesheet" href="plugins/icheck-bootstrap/icheck-bootstrap.min.css">
  <!-- JQVMap -->
  <link rel="stylesheet" href="plugins/jqvmap/jqvmap.min.css">
  <!-- Theme style -->
  <link rel="stylesheet" href="dist/css/adminlte.min.css">
  <!-- overlayScrollbars -->
  <link rel="stylesheet" href="plugins/overlayScrollbars/css/OverlayScrollbars.min.css">
  <!-- Daterange picker -->
  <link rel="stylesheet" href="plugins/daterangepicker/daterangepicker.css">
  <!-- summernote -->
  <link rel="stylesheet" href="plugins/summernote/summernote-bs4.min.css">
</head>
<body class="hold-transition sidebar-mini layout-fixed">
<div class="wrapper">

  <!-- Preloader -->
    <div class="preloader flex-column justify-content-center align-items-center">
     <img class="animation__shake" src="dist/img/AdminLTELogo.png" alt="AdminLTELogo" height="60" width="60">
    </div>

  <!-- Navbar -->
  <nav class="main-header navbar navbar-expand navbar-white navbar-light">
        <ul class="navbar-nav">
            <li class="nav-item">
                <a class="nav-link" data-widget="pushmenu" href="#" role="button"><i class="fas fa-bars"></i></a>
            </li>
        </ul>
        <ul class="navbar-nav ml-auto">
            <li class="nav-item">
                <a class="nav-link" href="logout.php" role="button">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </a>
            </li>
        </ul>
    </nav>
  <!-- /.navbar -->

  <!-- Main Sidebar Container -->
    <aside class="main-sidebar sidebar-dark-primary elevation-4">
        <!-- Brand Logo -->
        <a href="dashboard.php" class="brand-link">
            <span class="brand-text font-weight-light">Server Monitor</span>
        </a>
        <div class="sidebar">
            <nav class="mt-2">
                <ul class="nav nav-pills nav-sidebar flex-column" role="menu">
                    <li class="nav-item">
                        <a href="server_management.php" class="nav-link">
                            <i class="nav-icon fas fa-bell"></i>
                            <p>Server Management</p>
                        </a>
                    </li>
                    <li class="nav-item">
                    <a href="real_time_alerts.php" class="nav-link">
                        <i class="nav-icon fas fa-bell"></i>
                        <p>Real-Time Alerts</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="historical_data.php" class="nav-link">
                        <i class="nav-icon fas fa-chart-line"></i>
                        <p>Historical Data & Trends</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="system_config.php" class="nav-link">
                        <i class="nav-icon fas fa-cogs"></i>
                        <p>System Configuration</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="backup_management.php" class="nav-link">
                        <i class="nav-icon fas fa-database"></i>
                        <p>Backup & Recovery</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="security_logs.php" class="nav-link">
                        <i class="nav-icon fas fa-shield-alt"></i>
                        <p>Security & Logs</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="reports.php" class="nav-link">
                        <i class="nav-icon fas fa-file-alt"></i>
                        <p>System Health Reports</p>
                    </a>
                </li>
                </ul>
            </nav>
        </div>
        <!-- /.sidebar -->
    </aside>

    <!-- Content Wrapper. Contains page content -->
    <div class="content-wrapper">
    <section class="content-header">
        <h1>System Configuration</h1>
    </section>

    <!-- Configuration Form -->
    <section class="content">
        <div class="container">
            <form method="POST" action="">
                <div class="form-group">
                    <label for="config_name">Configuration Name:</label>
                    <input type="text" class="form-control" id="config_name" name="config_name" required>
                </div>
                <div class="form-group">
                    <label for="config_value">Configuration Value:</label>
                    <input type="text" class="form-control" id="config_value" name="config_value" required>
                </div>
                <button type="submit" name="save_config" class="btn btn-primary">Save Configuration</button>
            </form>
        </div>
    </section>

    <!-- Configurations List -->
    <section class="content">
        <div class="container">
            <h2>Existing Configurations</h2>
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Configuration Name</th>
                        <th>Configuration Value</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    if ($result->num_rows > 0) {
                        while($row = $result->fetch_assoc()) {
                            echo "<tr>";
                            echo "<td>" . $row['id'] . "</td>";
                            echo "<td>" . $row['config_name'] . "</td>";
                            echo "<td>" . $row['config_value'] . "</td>";
                            echo "</tr>";
                        }
                    } else {
                        echo "<tr><td colspan='3'>No configurations found</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </section>
</div>
  <!-- /.content-wrapper -->
  <footer class="main-footer">
  <p><i class="fa fa-copyright"></i> Copyright All Rights Reserved By <a href="https://letspro.in">LET'S PRO</a></p>
  </footer>

  <!-- Control Sidebar -->
  <aside class="control-sidebar control-sidebar-dark">
    <!-- Control sidebar content goes here -->
  </aside>
  <!-- /.control-sidebar -->
</div>
<!-- ./wrapper -->

<!-- jQuery -->
<script src="plugins/jquery/jquery.min.js"></script>
<!-- jQuery UI 1.11.4 -->
<script src="plugins/jquery-ui/jquery-ui.min.js"></script>
<!-- Resolve conflict in jQuery UI tooltip with Bootstrap tooltip -->
<script>
  $.widget.bridge('uibutton', $.ui.button)
</script>
<!-- Bootstrap 4 -->
<script src="plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
<!-- ChartJS -->
<script src="plugins/chart.js/Chart.min.js"></script>
<!-- Sparkline -->
<script src="plugins/sparklines/sparkline.js"></script>
<!-- JQVMap -->
<script src="plugins/jqvmap/jquery.vmap.min.js"></script>
<script src="plugins/jqvmap/maps/jquery.vmap.usa.js"></script>
<!-- jQuery Knob Chart -->
<script src="plugins/jquery-knob/jquery.knob.min.js"></script>
<!-- daterangepicker -->
<script src="plugins/moment/moment.min.js"></script>
<script src="plugins/daterangepicker/daterangepicker.js"></script>
<!-- Tempusdominus Bootstrap 4 -->
<script src="plugins/tempusdominus-bootstrap-4/js/tempusdominus-bootstrap-4.min.js"></script>
<!-- Summernote -->
<script src="plugins/summernote/summernote-bs4.min.js"></script>
<!-- overlayScrollbars -->
<script src="plugins/overlayScrollbars/js/jquery.overlayScrollbars.min.js"></script>
<!-- AdminLTE App -->
<script src="dist/js/adminlte.js"></script>
<!-- AdminLTE for demo purposes -->
<script src="dist/js/demo.js"></script>
<!-- AdminLTE dashboard demo (This is only for demo purposes) -->
<script src="dist/js/pages/dashboard.js"></script>
</body>
</html>
