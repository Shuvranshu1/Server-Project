-- User Table for authentication and role-based access
CREATE TABLE IF NOT EXISTS users (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(255) NOT NULL UNIQUE,
    fullName VARCHAR(50) DEFAULT NULL,
    profilePic VARCHAR(255) DEFAULT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin', 'user') DEFAULT 'user',
    is_verified TINYINT(1) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Default admin insertion
INSERT INTO users (email, fullName, password, role, is_verified) 
VALUES ('arabindajena79@gmail.com', 'admin', '$2y$10$CQz8cFKwGEgnPAo60qkA7eohWwXbERb6Q8qP4moWhd845.GyPa8KO', 'admin', 1)
ON DUPLICATE KEY UPDATE role='admin', fullName='admin';


-- Table for storing OTPs
CREATE TABLE IF NOT EXISTS otps (
    id INT AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(255) NOT NULL,
    otp_code VARCHAR(6) NOT NULL,
    purpose ENUM('registration', 'login', 'forgot_password') NOT NULL,
    expires_at DATETIME NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Table for storing Vlogs / Blog articles
CREATE TABLE IF NOT EXISTS vlogs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    slug VARCHAR(255) NOT NULL,
    excerpt TEXT NOT NULL,
    content TEXT NOT NULL,
    category VARCHAR(100) DEFAULT 'Server Monitoring',
    author VARCHAR(100) DEFAULT 'Admin',
    image_url VARCHAR(255) DEFAULT '',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Table for storing Contact form submissions
CREATE TABLE IF NOT EXISTS contact_messages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(255) NOT NULL,
    subject VARCHAR(255) NOT NULL,
    message TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Table to store server performance metrics
CREATE TABLE IF NOT EXISTS `server_metrics` (
  `id` int(11) AUTO_INCREMENT PRIMARY KEY,
  `server_name` varchar(50) DEFAULT NULL,
  `cpu_usage` float DEFAULT NULL,
  `memory_usage` float DEFAULT NULL,
  `disk_usage` float DEFAULT NULL,
  `recorded_at` timestamp NOT NULL DEFAULT current_timestamp()
);

CREATE TABLE IF NOT EXISTS `servers` (
  `id` int(11) AUTO_INCREMENT PRIMARY KEY,
  `server_name` varchar(255) NOT NULL,
  `ip_address` varchar(255) NOT NULL,
  `status` varchar(50) NOT NULL
);

CREATE TABLE IF NOT EXISTS `add_alerts` (
  `id` int(11) AUTO_INCREMENT PRIMARY KEY,
  `metric_name` varchar(255) NOT NULL,
  `threshold_value` int(11) NOT NULL,
  `alert_type` varchar(50) NOT NULL
);

CREATE TABLE IF NOT EXISTS `alert_thresholds` (
  `id` int(11) AUTO_INCREMENT PRIMARY KEY,
  `metric_name` varchar(50) DEFAULT NULL,
  `threshold_value` float DEFAULT NULL,
  `alert_type` enum('warning','critical') DEFAULT 'warning',
  `alert_message` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
);

CREATE TABLE IF NOT EXISTS `security_logs` (
  `id` int(11) AUTO_INCREMENT PRIMARY KEY,
  `event_type` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
);

CREATE TABLE IF NOT EXISTS `user_files` (
  `id` int(11) AUTO_INCREMENT PRIMARY KEY,
  `file_name` varchar(255) NOT NULL,
  `file_path` varchar(255) NOT NULL,
  `uploaded_at` timestamp NOT NULL DEFAULT current_timestamp()
);

CREATE TABLE IF NOT EXISTS `triggered_alerts` (
  `id` int(11) AUTO_INCREMENT PRIMARY KEY,
  `metric_name` varchar(50) DEFAULT NULL,
  `metric_value` float DEFAULT NULL,
  `alert_message` varchar(255) DEFAULT NULL,
  `alert_type` enum('warning','critical') DEFAULT NULL,
  `timestamp` timestamp NOT NULL DEFAULT current_timestamp()
);