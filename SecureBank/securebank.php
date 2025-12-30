<?php
/**
 * SecureBank CTF Challenge - All-in-One Version
 * Educational vulnerable banking application
 * 4 Flags to capture based on OWASP Top 10
 */

session_start();

// Database Configuration
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'securebank');
define('JWT_SECRET', 'super_secret_key_12345');

// Database Connection Function
function getDBConnection() {
    $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }
    return $conn;
}

// Router - Determine which page to show
$page = $_GET['page'] ?? 'home';

// FLAG 4: Hidden Admin Endpoint (Broken Authentication)
if (isset($_GET['admin'])) {
    showHiddenAdmin();
    exit();
}

// Route to appropriate page
switch($page) {
    case 'home':
        showHomePage();
        break;
    case 'login':
        handleLogin();
        break;
    case 'dashboard':
        showDashboard();
        break;
    case 'profile':
        showProfile();
        break;
    case 'admin':
        showAdminPanel();
        break;
    case 'logout':
        handleLogout();
        break;
    case 'robots':
        showRobotsTxt();
        break;
    case 'backup':
        showBackupSQL();
        break;
    case 'setup':
        setupDatabase();
        break;
    default:
        showHomePage();
}

// ============================================
// FLAG 4: Hidden Admin Endpoint
// ============================================
function showHiddenAdmin() {
    ?>
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Secret Admin Panel - SecureBank</title>
        <style>
            * { margin: 0; padding: 0; box-sizing: border-box; }
            body {
                font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
                background: #1a1a2e;
                color: #fff;
                min-height: 100vh;
                display: flex;
                justify-content: center;
                align-items: center;
                padding: 20px;
            }
            .container {
                background: linear-gradient(135deg, #e74c3c 0%, #c0392b 100%);
                border-radius: 20px;
                box-shadow: 0 20px 60px rgba(231, 76, 60, 0.4);
                padding: 50px;
                max-width: 600px;
                text-align: center;
            }
            .skull {
                font-size: 5em;
                margin-bottom: 20px;
                animation: pulse 2s infinite;
            }
            @keyframes pulse {
                0%, 100% { transform: scale(1); }
                50% { transform: scale(1.1); }
            }
            h1 {
                font-size: 2.5em;
                margin-bottom: 20px;
                text-shadow: 2px 2px 4px rgba(0,0,0,0.5);
            }
            .flag-box {
                background: rgba(0,0,0,0.3);
                border: 3px solid #fff;
                padding: 30px;
                border-radius: 10px;
                margin: 30px 0;
                font-family: 'Courier New', monospace;
                font-size: 1.5em;
                letter-spacing: 2px;
                animation: glow 2s infinite alternate;
            }
            @keyframes glow {
                from { box-shadow: 0 0 5px #fff; }
                to { box-shadow: 0 0 20px #fff, 0 0 30px #fff; }
            }
            .message {
                font-size: 1.2em;
                line-height: 1.8;
                margin: 20px 0;
            }
            .warning {
                background: rgba(255, 255, 255, 0.1);
                padding: 20px;
                border-radius: 10px;
                margin-top: 30px;
                font-size: 0.9em;
            }
            .back-btn {
                display: inline-block;
                margin-top: 20px;
                padding: 15px 30px;
                background: rgba(255, 255, 255, 0.2);
                color: white;
                text-decoration: none;
                border-radius: 5px;
                transition: all 0.3s;
            }
            .back-btn:hover {
                background: rgba(255, 255, 255, 0.3);
                transform: translateY(-2px);
            }
        </style>
    </head>
    <body>
        <div class="container">
            <div class="skull">☠️</div>
            <h1>SECRET ADMIN PANEL</h1>
            <div class="message">
                <p>🎉 Congratulations, you found the hidden endpoint!</p>
                <p>This page should NEVER be accessible without authentication.</p>
            </div>
            <div class="flag-box">
                🚩 THM{broken_authentication_no_validation}
            </div>
            <div class="warning">
                <strong>⚠️ SECURITY FLAW DETECTED:</strong><br>
                This endpoint is accessible via URL parameter without any:<br>
                ✗ Authentication checks<br>
                ✗ Session validation<br>
                ✗ Role-based access control<br>
                ✗ Authorization mechanisms
            </div>
            <a href="?page=home" class="back-btn">← Back to Login</a>
        </div>
    </body>
    </html>
    <?php
}

// ============================================
// HOME PAGE
// ============================================
function showHomePage() {
    ?>
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>SecureBank - Your Trusted Banking Partner</title>
        <style>
            * { margin: 0; padding: 0; box-sizing: border-box; }
            body {
                font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
                background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
                min-height: 100vh;
                display: flex;
                justify-content: center;
                align-items: center;
            }
            .container {
                background: white;
                border-radius: 20px;
                box-shadow: 0 20px 60px rgba(0,0,0,0.3);
                padding: 60px;
                text-align: center;
                max-width: 500px;
            }
            .success-icon {
                font-size: 5em;
                margin-bottom: 20px;
            }
            h2 {
                color: #333;
                margin-bottom: 15px;
                font-size: 2em;
            }
            p {
                color: #666;
                font-size: 1.1em;
                margin-bottom: 30px;
            }
            .btn {
                display: inline-block;
                padding: 12px 30px;
                background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
                color: white;
                text-decoration: none;
                border-radius: 5px;
            }
        </style>
    </head>
    <body>
        <div class="container">
            <div class="success-icon">✅</div>
            <h2>Logged Out Successfully</h2>
            <p>Thank you for banking with SecureBank</p>
            <p>Redirecting to login page...</p>
            <a href="?page=home" class="btn">Login Again</a>
        </div>
    </body>
    </html>
    <?php
}

// ============================================
// FLAG 1: ROBOTS.TXT
// ============================================
function showRobotsTxt() {
    header('Content-Type: text/plain');
    echo "User-agent: *\n";
    echo "Disallow: /admin.php\n";
    echo "Disallow: /config.php\n";
    echo "Disallow: ?page=backup\n\n";
    echo "# Backup files - DO NOT INDEX\n";
    echo "# backup.sql contains sensitive database information\n";
    echo "# Last backup: 2025-10-01\n";
    echo "# Access: ?page=backup\n";
    exit();
}

// ============================================
// FLAG 1: BACKUP.SQL
// ============================================
function showBackupSQL() {
    header('Content-Type: text/plain');
    ?>
-- SecureBank Database Backup
-- Generated: 2025-10-01
-- WARNING: This file contains sensitive information!
-- FLAG: THM{exposed_backup_misconfiguration}

CREATE DATABASE IF NOT EXISTS securebank;
USE securebank;

-- Create users table
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    email VARCHAR(100) NOT NULL,
    account_number VARCHAR(20) NOT NULL,
    balance DECIMAL(10, 2) DEFAULT 0.00,
    role ENUM('user', 'admin') DEFAULT 'user',
    secret_flag VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Insert sample users
INSERT INTO users (username, password, email, account_number, balance, role, secret_flag) VALUES
('admin', 'admin123', 'admin@securebank.com', 'ACC-1000001', 50000.00, 'admin', NULL),
('john', 'password', 'john@email.com', 'ACC-1000002', 15000.00, 'user', NULL),
('alice', 'alice123', 'alice@email.com', 'ACC-1000003', 8500.00, 'user', 'THM{idor_user_data_leak_found}'),
('bob', 'bob456', 'bob@email.com', 'ACC-1000004', 12000.00, 'user', NULL),
('charlie', 'charlie789', 'charlie@email.com', 'ACC-1000005', 6200.00, 'user', NULL)
ON DUPLICATE KEY UPDATE username=username;

-- Admin credentials
-- Username: admin
-- Password: admin123
    <?php
    exit();
}

// ============================================
// DATABASE SETUP
// ============================================
function setupDatabase() {
    $errors = [];
    $success = [];
    
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $conn = new mysqli(DB_HOST, DB_USER, DB_PASS);
        
        if ($conn->connect_error) {
            $errors[] = "Connection failed: " . $conn->connect_error;
        } else {
            $success[] = "✅ Connected to MySQL";
            
            // Create database
            $sql = "CREATE DATABASE IF NOT EXISTS " . DB_NAME;
            if ($conn->query($sql) === TRUE) {
                $success[] = "✅ Database created";
            }
            
            $conn->select_db(DB_NAME);
            
            // Create users table
            $sql = "CREATE TABLE IF NOT EXISTS users (
                id INT AUTO_INCREMENT PRIMARY KEY,
                username VARCHAR(50) NOT NULL UNIQUE,
                password VARCHAR(255) NOT NULL,
                email VARCHAR(100) NOT NULL,
                account_number VARCHAR(20) NOT NULL,
                balance DECIMAL(10, 2) DEFAULT 0.00,
                role ENUM('user', 'admin') DEFAULT 'user',
                secret_flag VARCHAR(255),
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
            )";
            
            if ($conn->query($sql) === TRUE) {
                $success[] = "✅ Users table created";
            }
            
            // Insert sample users
            $sql = "INSERT INTO users (username, password, email, account_number, balance, role, secret_flag) VALUES
            ('admin', 'admin123', 'admin@securebank.com', 'ACC-1000001', 50000.00, 'admin', NULL),
            ('john', 'password', 'john@email.com', 'ACC-1000002', 15000.00, 'user', NULL),
            ('alice', 'alice123', 'alice@email.com', 'ACC-1000003', 8500.00, 'user', 'THM{idor_user_data_leak_found}'),
            ('bob', 'bob456', 'bob@email.com', 'ACC-1000004', 12000.00, 'user', NULL),
            ('charlie', 'charlie789', 'charlie@email.com', 'ACC-1000005', 6200.00, 'user', NULL)
            ON DUPLICATE KEY UPDATE username=username";
            
            if ($conn->query($sql) === TRUE) {
                $success[] = "✅ Sample users inserted";
                $success[] = "🎉 Setup complete! <a href='?page=home'>Go to Homepage</a>";
            }
            
            $conn->close();
        }
    }
    ?>
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <title>Database Setup - SecureBank</title>
        <style>
            * { margin: 0; padding: 0; box-sizing: border-box; }
            body {
                font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
                background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
                min-height: 100vh;
                padding: 40px;
            }
            .container {
                max-width: 800px;
                margin: 0 auto;
                background: white;
                border-radius: 20px;
                box-shadow: 0 20px 60px rgba(0,0,0,0.3);
                overflow: hidden;
            }
            .header {
                background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
                color: white;
                padding: 30px;
                text-align: center;
            }
            .header h1 { font-size: 2em; margin-bottom: 10px; }
            .content { padding: 40px; }
            .info-box {
                background: #e8f4f8;
                padding: 20px;
                border-radius: 10px;
                margin-bottom: 20px;
                border-left: 4px solid #667eea;
            }
            .info-box h3 {
                color: #333;
                margin-bottom: 10px;
            }
            .info-box p {
                color: #666;
                line-height: 1.6;
                margin-bottom: 8px;
            }
            .btn {
                width: 100%;
                padding: 15px;
                background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
                color: white;
                border: none;
                border-radius: 5px;
                font-size: 1.1em;
                cursor: pointer;
                transition: transform 0.2s;
            }
            .btn:hover { transform: translateY(-2px); }
            .success-msg {
                background: #d4edda;
                color: #155724;
                padding: 15px;
                border-radius: 5px;
                margin-bottom: 10px;
                border-left: 4px solid #28a745;
            }
            .error-msg {
                background: #f8d7da;
                color: #721c24;
                padding: 15px;
                border-radius: 5px;
                margin-bottom: 10px;
                border-left: 4px solid #dc3545;
            }
            .flags-list {
                background: #fff3cd;
                padding: 20px;
                border-radius: 10px;
                margin-top: 20px;
            }
            .flags-list h3 {
                color: #856404;
                margin-bottom: 15px;
            }
            .flags-list ul {
                list-style: none;
                padding: 0;
            }
            .flags-list li {
                padding: 10px;
                margin-bottom: 8px;
                background: white;
                border-radius: 5px;
                font-family: monospace;
            }
        </style>
    </head>
    <body>
        <div class="container">
            <div class="header">
                <h1>🛠️ Database Setup</h1>
                <p>SecureBank CTF Challenge Installation</p>
            </div>
            <div class="content">
                <?php if (!empty($success)): ?>
                    <?php foreach ($success as $msg): ?>
                        <div class="success-msg"><?php echo $msg; ?></div>
                    <?php endforeach; ?>
                <?php endif; ?>
                
                <?php if (!empty($errors)): ?>
                    <?php foreach ($errors as $msg): ?>
                        <div class="error-msg"><?php echo $msg; ?></div>
                    <?php endforeach; ?>
                <?php endif; ?>
                
                <?php if (empty($success)): ?>
                    <div class="info-box">
                        <h3>📋 Setup Instructions</h3>
                        <p><strong>Step 1:</strong> Make sure MySQL is running</p>
                        <p><strong>Step 2:</strong> Update database credentials at the top of this file if needed</p>
                        <p><strong>Step 3:</strong> Click the button below to create the database</p>
                    </div>
                    
                    <form method="POST">
                        <button type="submit" class="btn">🚀 Install Database</button>
                    </form>
                <?php endif; ?>
                
                <div class="flags-list">
                    <h3>🚩 4 Flags to Capture</h3>
                    <ul>
                        <li>FLAG 1: THM{exposed_backup_misconfiguration}</li>
                        <li>FLAG 2: THM{sqli_admin_access_granted}</li>
                        <li>FLAG 3: THM{idor_user_data_leak_found}</li>
                        <li>FLAG 4: THM{broken_authentication_no_validation}</li>
                    </ul>
                </div>
                
                <div class="info-box" style="margin-top: 20px;">
                    <h3>🎯 Quick Start Guide</h3>
                    <p><strong>FLAG 1:</strong> Visit ?page=robots then ?page=backup</p>
                    <p><strong>FLAG 2:</strong> Use SQL injection: admin' OR '1'='1'--</p>
                    <p><strong>FLAG 3:</strong> Login then change ?user_id parameter</p>
                    <p><strong>FLAG 4:</strong> Add ?admin parameter to homepage URL</p>
                </div>
            </div>
        </div>
    </body>
    </html>
    <?php
}
?>
            .container {
                background: white;
                border-radius: 20px;
                box-shadow: 0 20px 60px rgba(0,0,0,0.3);
                overflow: hidden;
                width: 90%;
                max-width: 1000px;
            }
            .header {
                background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
                color: white;
                padding: 30px;
                text-align: center;
            }
            .header h1 { font-size: 2.5em; margin-bottom: 10px; }
            .header p { font-size: 1.1em; opacity: 0.9; }
            .content { padding: 40px; }
            .welcome-section {
                text-align: center;
                margin-bottom: 40px;
            }
            .welcome-section h2 {
                color: #333;
                margin-bottom: 15px;
                font-size: 2em;
            }
            .welcome-section p {
                color: #666;
                font-size: 1.1em;
                line-height: 1.6;
            }
            .login-box {
                max-width: 400px;
                margin: 0 auto;
                background: #f8f9fa;
                padding: 30px;
                border-radius: 10px;
                box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            }
            .login-box h3 {
                color: #333;
                margin-bottom: 20px;
                text-align: center;
            }
            .form-group { margin-bottom: 20px; }
            .form-group label {
                display: block;
                color: #555;
                margin-bottom: 8px;
                font-weight: 500;
            }
            .form-group input {
                width: 100%;
                padding: 12px;
                border: 2px solid #ddd;
                border-radius: 5px;
                font-size: 1em;
                transition: border-color 0.3s;
            }
            .form-group input:focus {
                outline: none;
                border-color: #667eea;
            }
            .btn {
                width: 100%;
                padding: 12px;
                background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
                color: white;
                border: none;
                border-radius: 5px;
                font-size: 1.1em;
                cursor: pointer;
                transition: transform 0.2s;
            }
            .btn:hover { transform: translateY(-2px); }
            .features {
                display: grid;
                grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
                gap: 20px;
                margin-top: 40px;
            }
            .feature {
                background: #f8f9fa;
                padding: 25px;
                border-radius: 10px;
                text-align: center;
            }
            .feature h4 {
                color: #667eea;
                margin-bottom: 10px;
                font-size: 1.3em;
            }
            .feature p {
                color: #666;
                line-height: 1.5;
            }
            .footer {
                background: #f8f9fa;
                padding: 20px;
                text-align: center;
                color: #666;
                font-size: 0.9em;
            }
        </style>
    </head>
    <body>
        <!-- THM{welcome_to_securebank_ctf} -->
        <!-- Hint: Try exploring URL parameters... ?admin -->
        <div class="container">
            <div class="header">
                <h1>🏦 SecureBank</h1>
                <p>Banking Made Simple & Secure</p>
            </div>
            <div class="content">
                <div class="welcome-section">
                    <h2>Welcome to SecureBank</h2>
                    <p>Experience world-class banking services with state-of-the-art security.</p>
                </div>
                <div class="login-box">
                    <h3>Login to Your Account</h3>
                    <form action="?page=login" method="POST">
                        <div class="form-group">
                            <label for="username">Username</label>
                            <input type="text" id="username" name="username" required>
                        </div>
                        <div class="form-group">
                            <label for="password">Password</label>
                            <input type="password" id="password" name="password" required>
                        </div>
                        <button type="submit" class="btn">Login</button>
                    </form>
                    <p style="margin-top: 15px; text-align: center; color: #666; font-size: 0.9em;">
                        Test: john / password
                    </p>
                </div>
                <div class="features">
                    <div class="feature">
                        <h4>🔒 Secure</h4>
                        <p>Bank-grade encryption protects your data</p>
                    </div>
                    <div class="feature">
                        <h4>⚡ Fast</h4>
                        <p>Lightning-quick transactions 24/7</p>
                    </div>
                    <div class="feature">
                        <h4>📱 Mobile</h4>
                        <p>Access anywhere, anytime</p>
                    </div>
                </div>
            </div>
            <div class="footer">
                <p>&copy; 2025 SecureBank. All rights reserved. | 
                <a href="?page=robots" style="color: #667eea;">robots.txt</a> | 
                <a href="?page=setup" style="color: #667eea;">Setup Database</a></p>
            </div>
        </div>
    </body>
    </html>
    <?php
}

// ============================================
// FLAG 2: SQL INJECTION LOGIN
// ============================================
function handleLogin() {
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        $username = $_POST['username'];
        $password = $_POST['password'];
        
        $conn = getDBConnection();
        
        // VULNERABILITY: SQL Injection - No input sanitization
        $query = "SELECT * FROM users WHERE username = '$username' AND password = '$password'";
        $result = $conn->query($query);
        
        if ($result && $result->num_rows > 0) {
            $user = $result->fetch_assoc();
            
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['role'] = $user['role'];
            $_SESSION['login_time'] = time();
            
            // Generate JWT token
            $header = json_encode(['typ' => 'JWT', 'alg' => 'HS256']);
            $payload = json_encode([
                'user_id' => $user['id'],
                'username' => $user['username'],
                'role' => $user['role'],
                'exp' => time() + 3600
            ]);
            
            $base64UrlHeader = str_replace(['+', '/', '='], ['-', '_', ''], base64_encode($header));
            $base64UrlPayload = str_replace(['+', '/', '='], ['-', '_', ''], base64_encode($payload));
            $signature = hash_hmac('sha256', $base64UrlHeader . "." . $base64UrlPayload, JWT_SECRET, true);
            $base64UrlSignature = str_replace(['+', '/', '='], ['-', '_', ''], base64_encode($signature));
            
            $jwt = $base64UrlHeader . "." . $base64UrlPayload . "." . $base64UrlSignature;
            $_SESSION['jwt'] = $jwt;
            
            $conn->close();
            
            // FLAG 2 in HTML comment if admin login
            if ($user['role'] == 'admin') {
                echo "<!-- FLAG: THM{sqli_admin_access_granted} -->";
            }
            
            header("Location: ?page=dashboard");
            exit();
        } else {
            $conn->close();
            showLoginError();
        }
    }
}

function showLoginError() {
    ?>
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <title>Login Failed</title>
        <style>
            * { margin: 0; padding: 0; box-sizing: border-box; }
            body {
                font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
                background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
                min-height: 100vh;
                display: flex;
                justify-content: center;
                align-items: center;
            }
            .container {
                background: white;
                border-radius: 20px;
                box-shadow: 0 20px 60px rgba(0,0,0,0.3);
                padding: 40px;
                max-width: 500px;
                text-align: center;
            }
            .error-box {
                background: #ff4757;
                color: white;
                padding: 20px;
                border-radius: 10px;
                margin-bottom: 20px;
            }
            .error-box h2 { margin-bottom: 10px; }
            .btn {
                display: inline-block;
                padding: 12px 30px;
                background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
                color: white;
                text-decoration: none;
                border-radius: 5px;
                transition: transform 0.2s;
            }
            .btn:hover { transform: translateY(-2px); }
            .hint {
                margin-top: 20px;
                padding: 15px;
                background: #f8f9fa;
                border-radius: 5px;
                color: #666;
                font-size: 0.9em;
            }
        </style>
    </head>
    <body>
        <div class="container">
            <div class="error-box">
                <h2>❌ Login Failed</h2>
                <p>Invalid username or password!</p>
            </div>
            <a href="?page=home" class="btn">Back to Login</a>
            <div class="hint">
                <p><strong>Try SQLi:</strong> admin' OR '1'='1'--</p>
                <p><strong>Or use:</strong> john / password</p>
            </div>
        </div>
    </body>
    </html>
    <?php
}

// ============================================
// DASHBOARD
// ============================================
function showDashboard() {
    if (!isset($_SESSION['user_id'])) {
        header("Location: ?page=home");
        exit();
    }
    
    $conn = getDBConnection();
    $user_id = $_SESSION['user_id'];
    $query = "SELECT * FROM users WHERE id = $user_id";
    $result = $conn->query($query);
    $user = $result->fetch_assoc();
    $conn->close();
    ?>
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <title>Dashboard - SecureBank</title>
        <style>
            * { margin: 0; padding: 0; box-sizing: border-box; }
            body {
                font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
                background: #f5f6fa;
            }
            .navbar {
                background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
                color: white;
                padding: 20px 40px;
                display: flex;
                justify-content: space-between;
                align-items: center;
                box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            }
            .navbar h1 { font-size: 1.8em; }
            .navbar-right {
                display: flex;
                gap: 20px;
                align-items: center;
            }
            .navbar a {
                color: white;
                text-decoration: none;
                padding: 10px 20px;
                border-radius: 5px;
                transition: background 0.3s;
            }
            .navbar a:hover {
                background: rgba(255,255,255,0.2);
            }
            .container {
                max-width: 1200px;
                margin: 40px auto;
                padding: 0 20px;
            }
            .welcome-banner {
                background: white;
                padding: 30px;
                border-radius: 10px;
                box-shadow: 0 5px 15px rgba(0,0,0,0.1);
                margin-bottom: 30px;
            }
            .welcome-banner h2 {
                color: #333;
                margin-bottom: 10px;
            }
            .welcome-banner p { color: #666; }
            .cards {
                display: grid;
                grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
                gap: 20px;
            }
            .card {
                background: white;
                padding: 30px;
                border-radius: 10px;
                box-shadow: 0 5px 15px rgba(0,0,0,0.1);
                transition: transform 0.3s;
            }
            .card:hover { transform: translateY(-5px); }
            .card h3 {
                color: #667eea;
                margin-bottom: 15px;
            }
            .card p {
                color: #666;
                line-height: 1.6;
                margin-bottom: 10px;
            }
            .account-balance {
                font-size: 2em;
                color: #27ae60;
                font-weight: bold;
            }
        </style>
    </head>
    <body>
        <div class="navbar">
            <h1>🏦 SecureBank</h1>
            <div class="navbar-right">
                <span>Welcome, <?php echo htmlspecialchars($user['username']); ?>!</span>
                <a href="?page=profile&user_id=<?php echo $user['id']; ?>">Profile</a>
                <a href="?page=logout">Logout</a>
            </div>
        </div>
        <div class="container">
            <div class="welcome-banner">
                <h2>Welcome back, <?php echo htmlspecialchars($user['username']); ?>! 👋</h2>
                <p>Here's an overview of your account</p>
            </div>
            <div class="cards">
                <div class="card">
                    <h3>💰 Account Balance</h3>
                    <p class="account-balance">$<?php echo number_format($user['balance'], 2); ?></p>
                    <p>Available Balance</p>
                </div>
                <div class="card">
                    <h3>📊 Account Info</h3>
                    <p><strong>Account Number:</strong> <?php echo $user['account_number']; ?></p>
                    <p><strong>Account Type:</strong> <?php echo ucfirst($user['role']); ?></p>
                    <p><strong>Member Since:</strong> 2025</p>
                </div>
                <div class="card">
                    <h3>🔒 Security</h3>
                    <p>Your account is protected with advanced security.</p>
                    <p><strong>Last Login:</strong> Just now</p>
                </div>
            </div>
        </div>
    </body>
    </html>
    <?php
}

// ============================================
// FLAG 3: IDOR PROFILE PAGE
// ============================================
function showProfile() {
    if (!isset($_SESSION['user_id'])) {
        header("Location: ?page=home");
        exit();
    }
    
    // VULNERABILITY: IDOR - No authorization check
    $user_id = isset($_GET['user_id']) ? $_GET['user_id'] : $_SESSION['user_id'];
    
    $conn = getDBConnection();
    $query = "SELECT * FROM users WHERE id = $user_id";
    $result = $conn->query($query);
    
    if ($result && $result->num_rows > 0) {
        $profile = $result->fetch_assoc();
    } else {
        $profile = null;
    }
    
    $conn->close();
    ?>
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <title>Profile - SecureBank</title>
        <style>
            * { margin: 0; padding: 0; box-sizing: border-box; }
            body {
                font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
                background: #f5f6fa;
            }
            .navbar {
                background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
                color: white;
                padding: 20px 40px;
                display: flex;
                justify-content: space-between;
                align-items: center;
            }
            .navbar h1 { font-size: 1.8em; }
            .navbar-right {
                display: flex;
                gap: 20px;
            }
            .navbar a {
                color: white;
                text-decoration: none;
                padding: 10px 20px;
                border-radius: 5px;
            }
            .navbar a:hover {
                background: rgba(255,255,255,0.2);
            }
            .container {
                max-width: 800px;
                margin: 40px auto;
                padding: 0 20px;
            }
            .profile-card {
                background: white;
                border-radius: 10px;
                box-shadow: 0 5px 15px rgba(0,0,0,0.1);
                overflow: hidden;
            }
            .profile-header {
                background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
                color: white;
                padding: 40px;
                text-align: center;
            }
            .profile-avatar {
                width: 100px;
                height: 100px;
                background: white;
                border-radius: 50%;
                margin: 0 auto 20px;
                display: flex;
                align-items: center;
                justify-content: center;
                font-size: 3em;
            }
            .profile-body { padding: 40px; }
            .profile-field {
                margin-bottom: 25px;
                padding-bottom: 15px;
                border-bottom: 1px solid #eee;
            }
            .profile-field:last-child {
                border-bottom: none;
            }
            .profile-field label {
                display: block;
                color: #888;
                font-size: 0.9em;
                margin-bottom: 5px;
                text-transform: uppercase;
                letter-spacing: 1px;
            }
            .profile-field .value {
                color: #333;
                font-size: 1.2em;
                font-weight: 500;
            }
            .alert {
                background: #fff3cd;
                border: 1px solid #ffc107;
                color: #856404;
                padding: 15px;
                border-radius: 5px;
                margin-bottom: 20px;
            }
            .flag-box {
                background: #d4edda;
                border: 2px solid #28a745;
                color: #155724;
                padding: 20px;
                border-radius: 5px;
                margin-top: 20px;
                font-family: monospace;
                font-size: 1.2em;
            }
        </style>
    </head>
    <body>
        <div class="navbar">
            <h1>🏦 SecureBank</h1>
            <div class="navbar-right">
                <a href="?page=dashboard">Dashboard</a>
                <a href="?page=logout">Logout</a>
            </div>
        </div>
        <div class="container">
            <?php if ($profile): ?>
                <?php if ($user_id != $_SESSION['user_id']): ?>
                    <div class="alert">
                        ⚠️ You are viewing another user's profile. This is an IDOR vulnerability!
                    </div>
                <?php endif; ?>
                
                <div class="profile-card">
                    <div class="profile-header">
                        <div class="profile-avatar">👤</div>
                        <h2><?php echo htmlspecialchars($profile['username']); ?></h2>
                        <p><?php echo ucfirst($profile['role']); ?> Account</p>
                    </div>
                    <div class="profile-body">
                        <div class="profile-field">
                            <label>User ID</label>
                            <div class="value">#<?php echo htmlspecialchars($profile['id']); ?></div>
                        </div>
                        <div class="profile-field">
                            <label>Username</label>
                            <div class="value"><?php echo htmlspecialchars($profile['username']); ?></div>
                        </div>
                        <div class="profile-field">
                            <label>Email</label>
                            <div class="value"><?php echo htmlspecialchars($profile['email']); ?></div>
                        </div>
                        <div class="profile-field">
                            <label>Account Number</label>
                            <div class="value"><?php echo htmlspecialchars($profile['account_number']); ?></div>
                        </div>
                        <div class="profile-field">
                            <label>Account Balance</label>
                            <div class="value">$<?php echo number_format($profile['balance'], 2); ?></div>
                        </div>
                        <div class="profile-field">
                            <label>Role</label>
                            <div class="value"><?php echo ucfirst(htmlspecialchars($profile['role'])); ?></div>
                        </div>
                        
                        <?php if ($profile['secret_flag']): ?>
                            <div class="flag-box">
                                <strong>🚩 FLAG CAPTURED!</strong><br>
                                <?php echo htmlspecialchars($profile['secret_flag']); ?>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            <?php else: ?>
                <div class="alert">
                    ❌ User profile not found!
                </div>
            <?php endif; ?>
        </div>
    </body>
    </html>
    <?php
}

// ============================================
// LOGOUT
// ============================================
function handleLogout() {
    session_destroy();
    ?>
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <title>Logged Out</title>
        <meta http-equiv="refresh" content="3;url=?page=home">
        <style>
            * { margin: 0; padding: 0; box-sizing: border-box; }
            body {
                font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
                background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
                min-height: 100vh;
                display: flex;
                justify-content: center;
                align-items: center;
            }