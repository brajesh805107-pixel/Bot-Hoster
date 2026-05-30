<?php
session_start();
ob_start();

// Database Configuration
define('DB_HOST', 'localhost');
define('DB_NAME', 'your database name');
define('DB_USER', 'your username');
define('DB_PASS', 'your password');

// Site Configuration
define('SITE_URL', 'https://ashupanel.online');
define('SITE_NAME', 'ASHU BOT HOSTING');
define('SUPPORT_WHATSAPP', '+628980136418');

// File Upload Configuration - NO LIMITS
define('UPLOAD_DIR', 'uploads/');
define('ALLOWED_EXTENSIONS', ['php', 'zip', 'txt']);

// Telegram API
define('TELEGRAM_API', 'https://api.telegram.org/bot');

// Error Reporting
error_reporting(E_ALL & ~E_NOTICE);
ini_set('display_errors', 1);

// Timezone
date_default_timezone_set('Asia/Jakarta');

// Create database connection
try {
    $pdo = new PDO(
        "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4",
        DB_USER,
        DB_PASS,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false
        ]
    );
} catch (PDOException $e) {
    die("Database connection failed: " . $e->getMessage());
}

// Include other required files
require_once 'functions.php';
require_once 'auth.php';
?>