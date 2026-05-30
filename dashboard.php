<?php
require_once 'includes/config.php';
require_once 'includes/auth.php';

// Check if user is logged in
if (!isLoggedIn()) {
    header('Location: login.php');
    exit;
}

$user_id = $_SESSION['user_id'];
$username = $_SESSION['username'];

// Get user info
$user = getCurrentUser();

// Get user's bots
$stmt = $pdo->prepare("SELECT * FROM bots WHERE user_id = ? ORDER BY created_at DESC");
$stmt->execute([$user_id]);
$bots = $stmt->fetchAll();

// Get bot count
$bot_count = count($bots);

// Get total storage used
$storage_used = getUserStorageUsed($user_id);
$storage_limit = $user['storage_limit'] ?: 100; // MB
$storage_percentage = $storage_limit > 0 ? min(100, ($storage_used / (1024 * 1024 * $storage_limit)) * 100) : 0;

// Get active bots count
$active_bots = array_filter($bots, function($bot) {
    return $bot['status'] === 'active' && $bot['webhook_status'] == 1;
});
$active_count = count($active_bots);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - <?php echo SITE_NAME; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary-color: #6a11cb;
            --secondary-color: #2575fc;
        }
        
        .sidebar {
            background: linear-gradient(180deg, var(--primary-color), var(--secondary-color));
            color: white;
            min-height: 100vh;
            padding-top: 20px;
            position: fixed;
            width: 250px;
        }
        
        .main-content {
            margin-left: 250px;
            padding: 20px;
            background: #f8f9fa;
            min-height: 100vh;
        }
        
        .sidebar-brand {
            text-align: center;
            padding: 20px;
            font-weight: 700;
            font-size: 1.5rem;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }
        
        .sidebar-menu {
            list-style: none;
            padding: 0;
            margin-top: 30px;
        }
        
        .sidebar-menu li {
            margin-bottom: 5px;
        }
        
        .sidebar-menu a {
            color: white;
            text-decoration: none;
            padding: 12px 20px;
            display: flex;
            align-items: center;
            transition: all 0.3s ease;
            border-radius: 10px;
            margin: 0 10px;
        }
        
        .sidebar-menu a:hover {
            background: rgba(255, 255, 255, 0.1);
        }
        
        .sidebar-menu a.active {
            background: rgba(255, 255, 255, 0.2);
        }
        
        .sidebar-menu i {
            width: 25px;
            margin-right: 10px;
        }
        
        .user-info {
            text-align: center;
            padding: 20px;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            margin-top: auto;
            position: absolute;
            bottom: 0;
            width: 100%;
        }
        
        .stats-card {
            background: white;
            border-radius: 15px;
            padding: 25px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
            height: 100%;
            border-left: 5px solid var(--primary-color);
        }
        
        .stats-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
        }
        
        .stats-icon {
            font-size: 2.5rem;
            margin-bottom: 15px;
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        
        .stats-number {
            font-size: 2.2rem;
            font-weight: 700;
            margin-bottom: 5px;
            color: #2d3748;
        }
        
        .stats-label {
            color: #718096;
            font-size: 0.95rem;
        }
        
        .bot-card {
            background: white;
            border-radius: 15px;
            padding: 20px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            margin-bottom: 20px;
            border-left: 4px solid;
            transition: all 0.3s ease;
        }
        
        .bot-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
        }
        
        .bot-card.active {
            border-left-color: #4CAF50;
        }
        
        .bot-card.inactive {
            border-left-color: #FF9800;
        }
        
        .bot-card.error {
            border-left-color: #F44336;
        }
        
        .bot-status {
            display: inline-block;
            padding: 3px 10px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
        }
        
        .status-active {
            background: #4CAF50;
            color: white;
        }
        
        .status-inactive {
            background: #FF9800;
            color: white;
        }
        
        .status-error {
            background: #F44336;
            color: white;
        }
        
        .progress {
            height: 10px;
            border-radius: 5px;
            margin: 10px 0;
        }
        
        .whatsapp-float {
            position: fixed;
            bottom: 30px;
            right: 30px;
            background: #25D366;
            color: white;
            width: 60px;
            height: 60px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2rem;
            box-shadow: 0 5px 15px rgba(37, 211, 102, 0.3);
            transition: all 0.3s ease;
            z-index: 1000;
            text-decoration: none;
        }
        
        .whatsapp-float:hover {
            transform: scale(1.1);
            color: white;
            box-shadow: 0 8px 20px rgba(37, 211, 102, 0.4);
        }
        
        @media (max-width: 768px) {
            .sidebar {
                width: 100%;
                position: relative;
                min-height: auto;
            }
            
            .main-content {
                margin-left: 0;
            }
            
            .user-info {
                position: relative;
            }
        }
    </style>
</head>
<body>
    <!-- WhatsApp Float Button -->
    <a href="https://wa.me/<?php echo SUPPORT_WHATSAPP; ?>?text=Hello%20I%20need%20help%20with%20bot%20hosting" 
       class="whatsapp-float" 
       target="_blank">
        <i class="fab fa-whatsapp"></i>
    </a>

    <!-- Sidebar -->
    <div class="sidebar">
        <div class="sidebar-brand">
            <i class="fas fa-robot me-2"></i><?php echo SITE_NAME; ?>
        </div>
        
        <ul class="sidebar-menu">
            <li><a href="dashboard.php" class="active"><i class="fas fa-home"></i> Dashboard</a></li>
            <li><a href="upload.php"><i class="fas fa-upload"></i> Upload Bot</a></li>
            <li><a href="profile.php"><i class="fas fa-user"></i> Profile</a></li>
            <li><a href="settings.php"><i class="fas fa-cog"></i> Settings</a></li>
            <li><a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
        </ul>
        
        <div class="user-info">
            <h6 class="mb-1">Welcome, <?php echo htmlspecialchars($username); ?></h6>
            <small class="text-light"><?php echo htmlspecialchars($user['email']); ?></small>
            <div class="mt-2">
                <span class="badge bg-light text-dark"><?php echo ucfirst($user['plan']); ?> Plan</span>
            </div>
        </div>
    </div>
    
    <!-- Main Content -->
    <div class="main-content">
        <!-- Stats Cards -->
        <div class="row mb-4">
            <div class="col-md-3 mb-3">
                <div class="stats-card">
                    <div class="stats-icon">
                        <i class="fas fa-robot"></i>
                    </div>
                    <div class="stats-number"><?php echo $bot_count; ?></div>
                    <div class="stats-label">Total Bots</div>
                </div>
            </div>
            <div class="col-md-3 mb-3">
                <div class="stats-card">
                    <div class="stats-icon">
                        <i class="fas fa-check-circle"></i>
                    </div>
                    <div class="stats-number"><?php echo $active_count; ?></div>
                    <div class="stats-label">Active Bots</div>
                </div>
            </div>
            <div class="col-md-3 mb-3">
                <div class="stats-card">
                    <div class="stats-icon">
                        <i class="fas fa-database"></i>
                    </div>
                    <div class="stats-number"><?php echo formatSize($storage_used); ?></div>
                    <div class="stats-label">Storage Used</div>
                    <div class="progress">
                        <div class="progress-bar bg-gradient" 
                             style="width: <?php echo $storage_percentage; ?>%; 
                                    background: linear-gradient(90deg, var(--primary-color), var(--secondary-color));">
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-3">
                <div class="stats-card">
                    <div class="stats-icon">
                        <i class="fas fa-infinity"></i>
                    </div>
                    <div class="stats-number">∞</div>
                    <div class="stats-label">File Size Limit</div>
                </div>
            </div>
        </div>
        
        <!-- Quick Actions -->
        <div class="card mb-4">
            <div class="card-body">
                <h5 class="card-title mb-4">Quick Actions</h5>
                <div class="row">
                    <div class="col-md-3 mb-3">
                        <a href="upload.php" class="btn btn-primary w-100">
                            <i class="fas fa-upload me-2"></i>Upload New Bot
                        </a>
                    </div>
                    <div class="col-md-3 mb-3">
                        <a href="profile.php" class="btn btn-outline-primary w-100">
                            <i class="fas fa-user me-2"></i>Profile Settings
                        </a>
                    </div>
                    <div class="col-md-3 mb-3">
                        <a href="https://wa.me/<?php echo SUPPORT_WHATSAPP; ?>" class="btn btn-success w-100" target="_blank">
                            <i class="fab fa-whatsapp me-2"></i>Support
                        </a>
                    </div>
                    <div class="col-md-3 mb-3">
                        <a href="logout.php" class="btn btn-outline-danger w-100">
                            <i class="fas fa-sign-out-alt me-2"></i>Logout
                        </a>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- My Bots -->
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">My Bots</h5>
                <span class="badge bg-primary"><?php echo $bot_count; ?> bots</span>
            </div>
            <div class="card-body">
                <?php if (empty($bots)): ?>
                <div class="text-center py-5">
                    <i class="fas fa-robot fa-4x mb-3 text-muted"></i>
                    <h5>No bots yet</h5>
                    <p class="text-muted mb-4">Upload your first bot to get started</p>
                    <a href="upload.php" class="btn btn-primary">
                        <i class="fas fa-upload me-2"></i>Upload First Bot
                    </a>
                </div>
                <?php else: ?>
                <div class="row">
                    <?php foreach ($bots as $bot): ?>
                    <div class="col-md-6 mb-3">
                        <div class="bot-card <?php echo $bot['status']; ?>">
                            <div class="d-flex justify-content-between align-items-start mb-3">
                                <h6 class="mb-0"><?php echo htmlspecialchars($bot['bot_name']); ?></h6>
                                <span class="bot-status status-<?php echo $bot['status']; ?>">
                                    <?php echo ucfirst($bot['status']); ?>
                                </span>
                            </div>
                            <div class="mb-2">
                                <small class="text-muted">Token:</small>
                                <code class="d-block text-truncate"><?php echo htmlspecialchars(substr($bot['bot_token'], 0, 15) . '...'); ?></code>
                            </div>
                            <div class="mb-3">
                                <small class="text-muted">Webhook:</small>
                                <div class="form-check form-switch">
                                    <input class="form-check-input" type="checkbox" 
                                           <?php echo $bot['webhook_status'] ? 'checked' : ''; ?> disabled>
                                    <label class="form-check-label small">
                                        <?php echo $bot['webhook_status'] ? 'Active' : 'Inactive'; ?>
                                    </label>
                                </div>
                            </div>
                            <div class="d-flex justify-content-between">
                                <small class="text-muted">
                                    <i class="fas fa-calendar me-1"></i>
                                    <?php echo date('M d, Y', strtotime($bot['created_at'])); ?>
                                </small>
                                <small class="text-muted">
                                    <i class="fas fa-hdd me-1"></i>
                                    <?php echo formatSize($bot['file_size']); ?>
                                </small>
                            </div>
                            <div class="mt-3">
                                <a href="edit.php?id=<?php echo $bot['id']; ?>" class="btn btn-sm btn-outline-primary">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <a href="delete.php?id=<?php echo $bot['id']; ?>" 
                                   class="btn btn-sm btn-outline-danger"
                                   onclick="return confirm('Delete this bot?')">
                                    <i class="fas fa-trash"></i>
                                </a>
                                <button class="btn btn-sm btn-outline-info" 
                                        onclick="copyToClipboard('<?php echo htmlspecialchars($bot['webhook_url']); ?>')">
                                    <i class="fas fa-copy"></i> Copy Webhook
                                </button>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function copyToClipboard(text) {
            navigator.clipboard.writeText(text).then(() => {
                alert('Webhook URL copied to clipboard!');
            }).catch(err => {
                console.error('Copy failed: ', err);
            });
        }
    </script>
</body>
</html>