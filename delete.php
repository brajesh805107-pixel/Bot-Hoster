<?php
require_once 'includes/config.php';
require_once 'includes/auth.php';

// Check if user is logged in
if (!isLoggedIn()) {
    header('Location: login.php');
    exit;
}

$user_id = $_SESSION['user_id'];

// Check if bot ID is provided
if (!isset($_GET['id'])) {
    header('Location: dashboard.php');
    exit;
}

$bot_id = (int)$_GET['id'];

// Get bot details
$stmt = $pdo->prepare("SELECT * FROM bots WHERE id = ? AND user_id = ?");
$stmt->execute([$bot_id, $user_id]);
$bot = $stmt->fetch();

if (!$bot) {
    header('Location: dashboard.php');
    exit;
}

// Delete webhook first
deleteWebhook($bot['bot_token']);

// Delete file
if (file_exists($bot['file_path'])) {
    unlink($bot['file_path']);
}

// Delete from database
$stmt = $pdo->prepare("DELETE FROM bots WHERE id = ? AND user_id = ?");
$stmt->execute([$bot_id, $user_id]);

// Redirect with success message
$_SESSION['flash_message'] = 'Bot deleted successfully!';
$_SESSION['flash_type'] = 'success';
header('Location: dashboard.php');
exit;
?>