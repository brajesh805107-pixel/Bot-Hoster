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

$message = '';
$message_type = '';

// Handle file save
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['file_content'])) {
    $file_content = $_POST['file_content'];
    
    // Save to file
    if (file_put_contents($bot['file_path'], $file_content) !== false) {
        // Update file size in database
        $new_size = filesize($bot['file_path']);
        $stmt = $pdo->prepare("UPDATE bots SET file_size = ?, updated_at = NOW() WHERE id = ?");
        $stmt->execute([$new_size, $bot_id]);
        
        $message = 'File saved successfully!';
        $message_type = 'success';
    } else {
        $message = 'Failed to save file.';
        $message_type = 'error';
    }
}

// Handle webhook re-set
if (isset($_GET['action']) && $_GET['action'] === 'setwebhook') {
    $webhook_result = setTelegramWebhook($bot['bot_token'], $bot['webhook_url']);
    
    if ($webhook_result['success']) {
        $stmt = $pdo->prepare("UPDATE bots SET status = 'active', webhook_status = 1, updated_at = NOW() WHERE id = ?");
        $stmt->execute([$bot_id]);
        $message = 'Webhook set successfully!';
        $message_type = 'success';
    } else {
        $stmt = $pdo->prepare("UPDATE bots SET status = 'error', webhook_status = 0, updated_at = NOW() WHERE id = ?");
        $stmt->execute([$bot_id]);
        $message = 'Webhook setup failed: ' . $webhook_result['description'];
        $message_type = 'error';
    }
    
    // Refresh bot data
    $stmt = $pdo->prepare("SELECT * FROM bots WHERE id = ?");
    $stmt->execute([$bot_id]);
    $bot = $stmt->fetch();
}

// Get file content
$file_content = file_get_contents($bot['file_path']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Bot - <?php echo SITE_NAME; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.65.0/codemirror.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.65.0/theme/monokai.min.css">
    <style>
        body {
            background: #f8f9fa;
        }
        
        .editor-container {
            margin-top: 20px;
            background: white;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            overflow: hidden;
        }
        
        .editor-header {
            background: linear-gradient(135deg, #6a11cb, #2575fc);
            color: white;
            padding: 15px 20px;
        }
        
        .editor-title {
            font-weight: 600;
            margin: 0;
        }
        
        .CodeMirror {
            height: 500px;
            font-family: 'Courier New', monospace;
            font-size: 14px;
        }
        
        .btn-editor {
            background: linear-gradient(135deg, #6a11cb, #2575fc);
            color: white;
            border: none;
            padding: 8px 20px;
            border-radius: 5px;
            font-weight: 500;
        }
        
        .btn-editor:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(106, 17, 203, 0.4);
        }
        
        .bot-info-card {
            background: white;
            border-radius: 10px;
            padding: 20px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            margin-bottom: 20px;
        }
        
        .bot-info-item {
            margin-bottom: 10px;
            padding-bottom: 10px;
            border-bottom: 1px solid #f0f0f0;
        }
        
        .bot-info-label {
            font-weight: 600;
            color: #6a11cb;
            font-size: 0.9rem;
        }
        
        .bot-info-value {
            word-break: break-all;
            font-family: monospace;
            font-size: 0.9rem;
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
    </style>
</head>
<body>
    <!-- WhatsApp Float Button -->
    <a href="https://wa.me/<?php echo SUPPORT_WHATSAPP; ?>?text=Hello%20I%20need%20help%20with%20bot%20editing" 
       class="whatsapp-float" 
       target="_blank">
        <i class="fab fa-whatsapp"></i>
    </a>

    <!-- Navigation -->
    <nav class="navbar navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="dashboard.php">
                <i class="fas fa-robot me-2"></i><?php echo SITE_NAME; ?>
            </a>
            <div>
                <a href="dashboard.php" class="btn btn-outline-light btn-sm me-2">
                    <i class="fas fa-arrow-left"></i> Back
                </a>
                <a href="logout.php" class="btn btn-outline-danger btn-sm">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </a>
            </div>
        </div>
    </nav>
    
    <div class="container mt-4">
        <!-- Messages -->
        <?php if ($message): ?>
        <div class="alert alert-<?php echo $message_type; ?> alert-dismissible fade show" role="alert">
            <?php echo $message; ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        <?php endif; ?>
        
        <!-- Bot Info -->
        <div class="row">
            <div class="col-md-4">
                <div class="bot-info-card">
                    <h5 class="mb-4">Bot Information</h5>
                    
                    <div class="bot-info-item">
                        <div class="bot-info-label">Bot Name</div>
                        <div class="bot-info-value"><?php echo htmlspecialchars($bot['bot_name']); ?></div>
                    </div>
                    
                    <div class="bot-info-item">
                        <div class="bot-info-label">Status</div>
                        <div class="bot-info-value">
                            <span class="badge bg-<?php echo $bot['status'] === 'active' ? 'success' : ($bot['status'] === 'error' ? 'danger' : 'warning'); ?>">
                                <?php echo ucfirst($bot['status']); ?>
                            </span>
                        </div>
                    </div>
                    
                    <div class="bot-info-item">
                        <div class="bot-info-label">Webhook Status</div>
                        <div class="bot-info-value">
                            <span class="badge bg-<?php echo $bot['webhook_status'] ? 'success' : 'warning'; ?>">
                                <?php echo $bot['webhook_status'] ? 'Active' : 'Inactive'; ?>
                            </span>
                        </div>
                    </div>
                    
                    <div class="bot-info-item">
                        <div class="bot-info-label">File Size</div>
                        <div class="bot-info-value"><?php echo formatSize($bot['file_size']); ?></div>
                    </div>
                    
                    <div class="bot-info-item">
                        <div class="bot-info-label">Created</div>
                        <div class="bot-info-value"><?php echo date('M d, Y H:i', strtotime($bot['created_at'])); ?></div>
                    </div>
                    
                    <div class="bot-info-item">
                        <div class="bot-info-label">Last Updated</div>
                        <div class="bot-info-value"><?php echo date('M d, Y H:i', strtotime($bot['updated_at'])); ?></div>
                    </div>
                    
                    <div class="mt-4">
                        <a href="edit.php?id=<?php echo $bot_id; ?>&action=setwebhook" 
                           class="btn btn-success btn-sm w-100 mb-2"
                           onclick="return confirm('Set webhook again?')">
                            <i class="fas fa-sync-alt me-1"></i>Re-set Webhook
                        </a>
                        <a href="<?php echo $bot['file_path']; ?>" 
                           class="btn btn-primary btn-sm w-100 mb-2"
                           target="_blank">
                            <i class="fas fa-external-link-alt me-1"></i>Open in New Tab
                        </a>
                        <a href="delete.php?id=<?php echo $bot_id; ?>" 
                           class="btn btn-danger btn-sm w-100"
                           onclick="return confirm('Delete this bot? All data will be lost.')">
                            <i class="fas fa-trash me-1"></i>Delete Bot
                        </a>
                    </div>
                </div>
            </div>
            
            <div class="col-md-8">
                <div class="editor-container">
                    <div class="editor-header d-flex justify-content-between align-items-center">
                        <h6 class="editor-title"><?php echo htmlspecialchars(basename($bot['file_path'])); ?></h6>
                        <div>
                            <button type="button" class="btn btn-light btn-sm me-2" id="copyBtn">
                                <i class="fas fa-copy"></i> Copy
                            </button>
                            <button type="button" class="btn btn-light btn-sm" id="downloadBtn">
                                <i class="fas fa-download"></i> Download
                            </button>
                        </div>
                    </div>
                    
                    <form method="POST" action="" id="editorForm">
                        <textarea name="file_content" id="codeEditor" style="display: none;"><?php 
                            echo htmlspecialchars($file_content); 
                        ?></textarea>
                        
                        <div class="p-3 border-top">
                            <button type="submit" class="btn btn-editor">
                                <i class="fas fa-save me-2"></i>Save Changes
                            </button>
                            <button type="button" class="btn btn-outline-secondary ms-2" id="formatBtn">
                                <i class="fas fa-code me-2"></i>Format Code
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.65.0/codemirror.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.65.0/mode/php/php.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.65.0/addon/format/formatting.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Initialize CodeMirror
            const editor = CodeMirror.fromTextArea(document.getElementById('codeEditor'), {
                lineNumbers: true,
                mode: 'application/x-httpd-php',
                theme: 'monokai',
                indentUnit: 4,
                smartIndent: true,
                tabSize: 4,
                indentWithTabs: false,
                lineWrapping: true,
                autoCloseTags: true,
                matchBrackets: true,
                autoCloseBrackets: true
            });
            
            // Set editor height
            editor.setSize('100%', '500px');
            
            // Copy button
            document.getElementById('copyBtn').addEventListener('click', function() {
                const content = editor.getValue();
                navigator.clipboard.writeText(content).then(() => {
                    alert('Code copied to clipboard!');
                });
            });
            
            // Download button
            document.getElementById('downloadBtn').addEventListener('click', function() {
                const content = editor.getValue();
                const blob = new Blob([content], { type: 'text/x-php' });
                const url = URL.createObjectURL(blob);
                const a = document.createElement('a');
                a.href = url;
                a.download = '<?php echo basename($bot['file_path']); ?>';
                a.click();
                URL.revokeObjectURL(url);
            });
            
            // Format button
            document.getElementById('formatBtn').addEventListener('click', function() {
                const content = editor.getValue();
                // Simple indentation formatting
                const lines = content.split('\n');
                let indent = 0;
                const formatted = lines.map(line => {
                    const trimmed = line.trim();
                    if (trimmed.endsWith('}') || trimmed.endsWith('};')) {
                        indent = Math.max(0, indent - 4);
                    }
                    
                    const result = ' '.repeat(indent) + trimmed;
                    
                    if (trimmed.endsWith('{') || trimmed.endsWith('{') || 
                        trimmed.startsWith('case') || trimmed.endsWith(':')) {
                        indent += 4;
                    }
                    
                    return result;
                }).join('\n');
                
                editor.setValue(formatted);
            });
            
            // Auto-save warning
            let isChanged = false;
            editor.on('change', () => {
                isChanged = true;
            });
            
            window.addEventListener('beforeunload', (e) => {
                if (isChanged) {
                    e.preventDefault();
                    e.returnValue = 'You have unsaved changes. Are you sure you want to leave?';
                }
            });
            
            // Form submit
            document.getElementById('editorForm').addEventListener('submit', function() {
                isChanged = false;
            });
        });
    </script>
</body>
</html>