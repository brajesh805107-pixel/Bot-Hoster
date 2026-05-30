<?php
require_once 'includes/config.php';
require_once 'includes/auth.php';

// Check if user is logged in
if (!isLoggedIn()) {
    header('Location: login.php');
    exit;
}

$message = '';
$message_type = '';

// Handle settings update
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // You can add settings update logic here
    $message = 'Settings updated successfully!';
    $message_type = 'success';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Settings - <?php echo SITE_NAME; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            background: #f8f9fa;
        }
        
        .settings-container {
            max-width: 800px;
            margin: 50px auto;
            padding: 20px;
        }
        
        .settings-card {
            background: white;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            overflow: hidden;
        }
        
        .settings-header {
            background: linear-gradient(135deg, #6a11cb, #2575fc);
            color: white;
            padding: 30px;
        }
        
        .settings-title {
            font-weight: 700;
            font-size: 1.8rem;
            margin: 0;
        }
        
        .settings-body {
            padding: 30px;
        }
        
        .settings-section {
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 1px solid #f0f0f0;
        }
        
        .section-title {
            font-weight: 600;
            color: #2d3748;
            margin-bottom: 20px;
        }
        
        .form-check-input:checked {
            background-color: #6a11cb;
            border-color: #6a11cb;
        }
        
        .btn-settings {
            background: linear-gradient(135deg, #6a11cb, #2575fc);
            color: white;
            border: none;
            padding: 10px 25px;
            border-radius: 10px;
            font-weight: 600;
        }
        
        .btn-settings:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(106, 17, 203, 0.4);
        }
        
        .back-link {
            text-align: center;
            margin-top: 20px;
        }
        
        .back-link a {
            color: #6a11cb;
            text-decoration: none;
            font-weight: 500;
        }
        
        .back-link a:hover {
            text-decoration: underline;
        }
        
        .alert {
            border-radius: 10px;
            border: none;
        }
        
        .setting-item {
            margin-bottom: 15px;
        }
        
        .setting-label {
            font-weight: 500;
            margin-bottom: 5px;
        }
        
        .setting-description {
            font-size: 0.9rem;
            color: #718096;
            margin-bottom: 10px;
        }
    </style>
</head>
<body>
    <div class="settings-container">
        <div class="settings-card">
            <div class="settings-header">
                <h1 class="settings-title">Settings</h1>
                <p class="mb-0">Configure your bot hosting preferences</p>
            </div>
            
            <div class="settings-body">
                <?php if ($message): ?>
                <div class="alert alert-<?php echo $message_type; ?> alert-dismissible fade show" role="alert">
                    <?php echo $message; ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
                <?php endif; ?>
                
                <form method="POST" action="">
                    <!-- Notification Settings -->
                    <div class="settings-section">
                        <h5 class="section-title">Notification Settings</h5>
                        
                        <div class="setting-item">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" name="email_notifications" checked>
                                <label class="form-check-label setting-label">Email Notifications</label>
                                <div class="setting-description">Receive email notifications about your bots</div>
                            </div>
                        </div>
                        
                        <div class="setting-item">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" name="webhook_errors" checked>
                                <label class="form-check-label setting-label">Webhook Error Alerts</label>
                                <div class="setting-description">Get notified when webhook setup fails</div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Bot Settings -->
                    <div class="settings-section">
                        <h5 class="section-title">Bot Settings</h5>
                        
                        <div class="setting-item">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" name="auto_restart" checked>
                                <label class="form-check-label setting-label">Auto-restart Failed Bots</label>
                                <div class="setting-description">Automatically restart bots that stop working</div>
                            </div>
                        </div>
                        
                        <div class="setting-item">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" name="auto_update" checked>
                                <label class="form-check-label setting-label">Auto-update Webhook</label>
                                <div class="setting-description">Automatically update webhook when bot file changes</div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Security Settings -->
                    <div class="settings-section">
                        <h5 class="section-title">Security Settings</h5>
                        
                        <div class="setting-item">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" name="two_factor" id="twoFactor">
                                <label class="form-check-label setting-label" for="twoFactor">Two-Factor Authentication</label>
                                <div class="setting-description">Add an extra layer of security to your account</div>
                            </div>
                        </div>
                        
                        <div class="setting-item">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" name="session_timeout" checked>
                                <label class="form-check-label setting-label">Auto-logout after 30 minutes</label>
                                <div class="setting-description">Automatically logout after period of inactivity</div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="d-flex justify-content-between">
                        <a href="dashboard.php" class="btn btn-outline-secondary">
                            <i class="fas fa-arrow-left me-2"></i>Back
                        </a>
                        <button type="submit" class="btn btn-settings">
                            <i class="fas fa-save me-2"></i>Save Settings
                        </button>
                    </div>
                </form>
                
                <div class="settings-section mt-4">
                    <h5 class="section-title">Support</h5>
                    <div class="setting-item">
                        <p>Need help? Contact our support team:</p>
                        <a href="https://wa.me/<?php echo SUPPORT_WHATSAPP; ?>" class="btn btn-success" target="_blank">
                            <i class="fab fa-whatsapp me-2"></i>WhatsApp Support
                        </a>
                        <a href="mailto:support@ashupanel.online" class="btn btn-outline-primary ms-2">
                            <i class="fas fa-envelope me-2"></i>Email Support
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>