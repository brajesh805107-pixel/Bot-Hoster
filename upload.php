<?php
require_once 'includes/config.php';
require_once 'includes/auth.php';

// Check if user is logged in
if (!isLoggedIn()) {
    header('Location: login.php');
    exit;
}

$user_id = $_SESSION['user_id'];
$message = '';
$message_type = '';

// Handle file upload
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['botfile'])) {
    $bot_name = trim($_POST['bot_name']);
    $bot_token = trim($_POST['bot_token']);
    
    // Validate inputs
    if (empty($bot_name) || empty($bot_token)) {
        $message = 'Bot name and token are required!';
        $message_type = 'error';
    } elseif (!preg_match('/^\d+:[A-Za-z0-9_-]{35}$/', $bot_token)) {
        $message = 'Invalid bot token format!';
        $message_type = 'error';
    } else {
        $file = $_FILES['botfile'];
        
        // Check for upload errors
        if ($file['error'] !== UPLOAD_ERR_OK) {
            $error_messages = [
                UPLOAD_ERR_INI_SIZE => 'The uploaded file exceeds the upload_max_filesize directive.',
                UPLOAD_ERR_FORM_SIZE => 'The uploaded file exceeds the MAX_FILE_SIZE directive.',
                UPLOAD_ERR_PARTIAL => 'The uploaded file was only partially uploaded.',
                UPLOAD_ERR_NO_FILE => 'No file was uploaded.',
                UPLOAD_ERR_NO_TMP_DIR => 'Missing a temporary folder.',
                UPLOAD_ERR_CANT_WRITE => 'Failed to write file to disk.',
                UPLOAD_ERR_EXTENSION => 'A PHP extension stopped the file upload.'
            ];
            $message = $error_messages[$file['error']] ?? 'Unknown upload error';
            $message_type = 'error';
        } else {
            // Get file extension
            $file_ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
            
            // Check if extension is allowed
            if (!in_array($file_ext, ALLOWED_EXTENSIONS)) {
                $message = 'Only .php files are allowed!';
                $message_type = 'error';
            } else {
                // Create user directory if it doesn't exist
                $user_dir = UPLOAD_DIR . 'user_' . $user_id . '/';
                if (!file_exists($user_dir)) {
                    mkdir($user_dir, 0777, true);
                }
                
                // Generate unique filename
                $unique_id = uniqid('bot_', true);
                $filename = $unique_id . '.' . $file_ext;
                $file_path = $user_dir . $filename;
                
                // Move uploaded file
                if (move_uploaded_file($file['tmp_name'], $file_path)) {
                    // Get file size
                    $file_size = filesize($file_path);
                    
                    // Generate webhook URL
                    $webhook_url = SITE_URL . '/' . $file_path;
                    
                    // Try to set webhook automatically
                    $webhook_result = setTelegramWebhook($bot_token, $webhook_url);
                    
                    // Save bot to database
                    $stmt = $pdo->prepare("INSERT INTO bots (user_id, bot_name, bot_token, webhook_url, file_path, file_size, status, webhook_status) 
                                           VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
                    
                    $status = $webhook_result['success'] ? 'active' : 'inactive';
                    $webhook_status = $webhook_result['success'] ? 1 : 0;
                    
                    if ($stmt->execute([$user_id, $bot_name, $bot_token, $webhook_url, $file_path, $file_size, $status, $webhook_status])) {
                        $bot_id = $pdo->lastInsertId();
                        
                        if ($webhook_result['success']) {
                            $message = 'Bot uploaded successfully! Webhook automatically set.';
                            $message_type = 'success';
                        } else {
                            $message = 'Bot uploaded but webhook setup failed: ' . $webhook_result['description'];
                            $message_type = 'warning';
                        }
                        
                        // Redirect to edit page
                        header("Location: edit.php?id=$bot_id&message=" . urlencode($message) . "&type=$message_type");
                        exit;
                    } else {
                        $message = 'Failed to save bot to database.';
                        $message_type = 'error';
                        unlink($file_path); // Remove uploaded file
                    }
                } else {
                    $message = 'Failed to move uploaded file.';
                    $message_type = 'error';
                }
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Upload Bot - <?php echo SITE_NAME; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            background: linear-gradient(135deg, #6a11cb 0%, #2575fc 100%);
            min-height: 100vh;
            padding: 20px;
        }
        
        .upload-container {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 20px;
            padding: 40px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.2);
            max-width: 700px;
            margin: 50px auto;
        }
        
        .upload-header {
            text-align: center;
            margin-bottom: 30px;
        }
        
        .upload-icon {
            font-size: 3.5rem;
            background: linear-gradient(135deg, #6a11cb, #2575fc);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            margin-bottom: 20px;
        }
        
        .upload-title {
            font-weight: 700;
            color: #2d3748;
            margin-bottom: 10px;
        }
        
        .upload-subtitle {
            color: #718096;
            font-size: 0.95rem;
        }
        
        .form-control, .form-select {
            padding: 12px 15px;
            border-radius: 10px;
            border: 2px solid #e2e8f0;
            transition: all 0.3s ease;
        }
        
        .form-control:focus, .form-select:focus {
            border-color: #6a11cb;
            box-shadow: 0 0 0 3px rgba(106, 17, 203, 0.1);
        }
        
        .file-upload-area {
            border: 2px dashed #cbd5e0;
            border-radius: 15px;
            padding: 40px 20px;
            text-align: center;
            background: rgba(106, 17, 203, 0.03);
            cursor: pointer;
            transition: all 0.3s ease;
            margin-bottom: 20px;
        }
        
        .file-upload-area:hover {
            background: rgba(106, 17, 203, 0.07);
            border-color: #6a11cb;
        }
        
        .file-upload-area.dragover {
            background: rgba(106, 17, 203, 0.1);
            border-color: #6a11cb;
            transform: scale(1.02);
        }
        
        .file-upload-icon {
            font-size: 3rem;
            color: #6a11cb;
            margin-bottom: 15px;
        }
        
        .file-upload-text h5 {
            margin-bottom: 10px;
            color: #2d3748;
        }
        
        .file-upload-text p {
            color: #718096;
            font-size: 0.9rem;
            margin-bottom: 5px;
        }
        
        .file-info {
            display: none;
            background: #f8f9fa;
            border-radius: 10px;
            padding: 15px;
            margin-top: 15px;
            text-align: left;
        }
        
        .file-info.show {
            display: block;
            animation: fadeIn 0.3s ease;
        }
        
        .btn-upload {
            background: linear-gradient(135deg, #6a11cb, #2575fc);
            color: white;
            border: none;
            padding: 12px 30px;
            border-radius: 10px;
            font-weight: 600;
            width: 100%;
            transition: all 0.3s ease;
            font-size: 1.1rem;
        }
        
        .btn-upload:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 20px rgba(106, 17, 203, 0.4);
        }
        
        .btn-upload:disabled {
            opacity: 0.6;
            cursor: not-allowed;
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
        
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        .alert {
            border-radius: 10px;
            border: none;
        }
        
        .token-help {
            font-size: 0.85rem;
            color: #718096;
            margin-top: 5px;
        }
    </style>
</head>
<body>
    <div class="upload-container">
        <div class="upload-header">
            <div class="upload-icon">
                <i class="fas fa-cloud-upload-alt"></i>
            </div>
            <h2 class="upload-title">Upload Your Telegram Bot</h2>
            <p class="upload-subtitle">Upload your PHP bot file, add token, and webhook will be set automatically</p>
        </div>
        
        <?php if ($message): ?>
        <div class="alert alert-<?php echo $message_type; ?> alert-dismissible fade show" role="alert">
            <?php echo $message; ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        <?php endif; ?>
        
        <form method="POST" action="" enctype="multipart/form-data" id="uploadForm">
            <!-- Bot Name -->
            <div class="mb-4">
                <label class="form-label">Bot Name *</label>
                <input type="text" name="bot_name" class="form-control" required 
                       placeholder="My Awesome Bot" maxlength="100">
            </div>
            
            <!-- Bot Token -->
            <div class="mb-4">
                <label class="form-label">Bot Token *</label>
                <input type="text" name="bot_token" class="form-control" required 
                       placeholder="123456789:AAHdqTcvCH1vGWJxfSeofSAs0K5PALDsaw">
                <div class="token-help">
                    <i class="fas fa-info-circle"></i> Get token from @BotFather on Telegram
                </div>
            </div>
            
            <!-- File Upload -->
            <div class="mb-4">
                <label class="form-label">Bot File *</label>
                <div class="file-upload-area" id="fileUploadArea">
                    <div class="file-upload-icon">
                        <i class="fas fa-file-code"></i>
                    </div>
                    <div class="file-upload-text">
                        <h5>Drag & drop your PHP file here</h5>
                        <p>or click to browse</p>
                        <p class="text-success"><i class="fas fa-infinity"></i> No file size limits</p>
                    </div>
                    <input type="file" name="botfile" id="fileInput" class="d-none" accept=".php" required>
                </div>
                
                <!-- File Info -->
                <div class="file-info" id="fileInfo">
                    <div class="row">
                        <div class="col-6">
                            <small class="text-muted">File Name:</small>
                            <div class="fw-bold" id="fileName">-</div>
                        </div>
                        <div class="col-6">
                            <small class="text-muted">File Size:</small>
                            <div class="fw-bold" id="fileSize">-</div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Submit Button -->
            <button type="submit" class="btn btn-upload" id="submitBtn">
                <i class="fas fa-upload me-2"></i>Upload & Set Webhook Automatically
            </button>
            
            <div class="back-link">
                <a href="dashboard.php"><i class="fas fa-arrow-left me-1"></i>Back to Dashboard</a>
            </div>
        </form>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const fileInput = document.getElementById('fileInput');
            const fileUploadArea = document.getElementById('fileUploadArea');
            const fileInfo = document.getElementById('fileInfo');
            const fileName = document.getElementById('fileName');
            const fileSize = document.getElementById('fileSize');
            const submitBtn = document.getElementById('submitBtn');
            const form = document.getElementById('uploadForm');
            
            // Click on area to trigger file input
            fileUploadArea.addEventListener('click', function() {
                fileInput.click();
            });
            
            // Drag and drop events
            ['dragenter', 'dragover', 'dragleave', 'drop'].forEach(eventName => {
                fileUploadArea.addEventListener(eventName, preventDefaults, false);
            });
            
            function preventDefaults(e) {
                e.preventDefault();
                e.stopPropagation();
            }
            
            ['dragenter', 'dragover'].forEach(eventName => {
                fileUploadArea.addEventListener(eventName, highlight, false);
            });
            
            ['dragleave', 'drop'].forEach(eventName => {
                fileUploadArea.addEventListener(eventName, unhighlight, false);
            });
            
            function highlight() {
                fileUploadArea.classList.add('dragover');
            }
            
            function unhighlight() {
                fileUploadArea.classList.remove('dragover');
            }
            
            // Handle dropped files
            fileUploadArea.addEventListener('drop', handleDrop, false);
            
            function handleDrop(e) {
                const dt = e.dataTransfer;
                const files = dt.files;
                
                if (files.length > 0) {
                    fileInput.files = files;
                    updateFileInfo(files[0]);
                }
            }
            
            // Handle file input change
            fileInput.addEventListener('change', function() {
                if (this.files.length > 0) {
                    updateFileInfo(this.files[0]);
                }
            });
            
            // Update file info display
            function updateFileInfo(file) {
                fileName.textContent = file.name;
                fileSize.textContent = formatFileSize(file.size);
                fileInfo.classList.add('show');
                
                // Check file extension
                const ext = file.name.split('.').pop().toLowerCase();
                if (ext !== 'php') {
                    alert('Only .php files are allowed!');
                    fileInput.value = '';
                    fileInfo.classList.remove('show');
                }
            }
            
            // Format file size
            function formatFileSize(bytes) {
                if (bytes === 0) return '0 Bytes';
                
                const k = 1024;
                const sizes = ['Bytes', 'KB', 'MB', 'GB', 'TB'];
                const i = Math.floor(Math.log(bytes) / Math.log(k));
                
                return parseFloat((bytes / Math.pow(k, i)).toFixed(2)) + ' ' + sizes[i];
            }
            
            // Form submission
            form.addEventListener('submit', function() {
                submitBtn.disabled = true;
                submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Uploading & Setting Webhook...';
            });
        });
    </script>
</body>
</html>