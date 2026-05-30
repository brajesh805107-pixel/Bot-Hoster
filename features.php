<?php
require_once 'includes/config.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Features - <?php echo SITE_NAME; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary-color: #6a11cb;
            --secondary-color: #2575fc;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f8f9fa;
            color: #333;
        }
        
        .navbar-brand {
            font-weight: 700;
            font-size: 1.8rem;
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        
        .hero-section {
            background: linear-gradient(135deg, #6a11cb 0%, #2575fc 100%);
            color: white;
            padding: 100px 0;
            text-align: center;
        }
        
        .hero-title {
            font-size: 3rem;
            font-weight: 800;
            margin-bottom: 20px;
        }
        
        .hero-subtitle {
            font-size: 1.2rem;
            opacity: 0.9;
            max-width: 700px;
            margin: 0 auto 40px;
        }
        
        .feature-section {
            padding: 80px 0;
        }
        
        .section-title {
            text-align: center;
            font-weight: 800;
            font-size: 2.5rem;
            margin-bottom: 50px;
            color: #2d3748;
        }
        
        .feature-card {
            background: white;
            border-radius: 15px;
            padding: 30px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            height: 100%;
            transition: all 0.3s ease;
            border: 1px solid #e2e8f0;
        }
        
        .feature-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15);
            border-color: var(--primary-color);
        }
        
        .feature-icon {
            font-size: 2.5rem;
            margin-bottom: 20px;
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        
        .feature-title {
            font-weight: 700;
            margin-bottom: 15px;
            color: #2d3748;
            font-size: 1.3rem;
        }
        
        .feature-text {
            color: #4a5568;
            line-height: 1.6;
        }
        
        .highlight-badge {
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            color: white;
            padding: 5px 15px;
            border-radius: 20px;
            font-size: 0.9rem;
            font-weight: 600;
            display: inline-block;
            margin-bottom: 10px;
        }
        
        .unlimited-feature {
            background: linear-gradient(135deg, #ff6b6b, #ffa726);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            font-weight: 800;
            font-size: 2.5rem;
        }
        
        .comparison-table {
            background: white;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        }
        
        .table-header {
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            color: white;
            padding: 20px;
            text-align: center;
        }
        
        .table-body {
            padding: 0;
        }
        
        .table-row {
            display: flex;
            border-bottom: 1px solid #e2e8f0;
            padding: 15px 20px;
            align-items: center;
        }
        
        .table-row:last-child {
            border-bottom: none;
        }
        
        .feature-name {
            flex: 1;
            font-weight: 600;
            color: #2d3748;
        }
        
        .feature-status {
            color: #4CAF50;
            font-weight: 600;
        }
        
        .feature-status i {
            margin-right: 5px;
        }
        
        .cta-section {
            background: linear-gradient(135deg, #6a11cb 0%, #2575fc 100%);
            color: white;
            padding: 80px 0;
            text-align: center;
            border-radius: 20px;
            margin: 50px 0;
        }
        
        .cta-title {
            font-size: 2.5rem;
            font-weight: 800;
            margin-bottom: 20px;
        }
        
        .cta-button {
            background: white;
            color: var(--primary-color);
            border: none;
            padding: 15px 40px;
            font-size: 1.2rem;
            border-radius: 50px;
            text-decoration: none;
            display: inline-block;
            font-weight: 600;
            transition: all 0.3s ease;
            margin-top: 20px;
        }
        
        .cta-button:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(255, 255, 255, 0.2);
            color: var(--primary-color);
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
        
        .footer {
            background: #2d3748;
            color: white;
            padding: 40px 0;
            margin-top: 80px;
        }
        
        @media (max-width: 768px) {
            .hero-title {
                font-size: 2.2rem;
            }
            
            .section-title {
                font-size: 2rem;
            }
            
            .feature-card {
                margin-bottom: 20px;
            }
        }
    </style>
</head>
<body>
    <!-- WhatsApp Float Button -->
    <a href="https://wa.me/<?php echo SUPPORT_WHATSAPP; ?>?text=Hello%20I%20have%20question%20about%20features" 
       class="whatsapp-float" 
       target="_blank">
        <i class="fab fa-whatsapp"></i>
    </a>

    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm">
        <div class="container">
            <a class="navbar-brand" href="index.php">
                <i class="fas fa-robot me-2"></i><?php echo SITE_NAME; ?>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="index.php">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="features.php">Features</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="pricing.php">Pricing</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="login.php">Login</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link btn btn-primary text-white ms-2" href="register.php">Sign Up Free</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero-section">
        <div class="container">
            <h1 class="hero-title">Unlimited Telegram Bot Hosting - 100% FREE</h1>
            <p class="hero-subtitle">Host unlimited Telegram bots with no restrictions, no limits, and no hidden costs. Everything you need for professional bot hosting.</p>
            <div class="mt-4">
                <span class="badge bg-light text-dark fs-5 me-2">No Credit Card Required</span>
                <span class="badge bg-light text-dark fs-5">100% Free Forever</span>
            </div>
        </div>
    </section>

    <!-- Unlimited Features Highlight -->
    <section class="container feature-section">
        <div class="row justify-content-center mb-5">
            <div class="col-md-8 text-center">
                <h2 class="unlimited-feature mb-3">UNLIMITED TELEGRAM BOT HOSTING</h2>
                <p class="fs-5 text-muted">Create, deploy, and manage as many Telegram bots as you want. No limits on bots, no limits on features.</p>
            </div>
        </div>

        <!-- Key Features Grid -->
        <h2 class="section-title">Everything You Get for FREE</h2>
        <div class="row g-4">
            <div class="col-md-4">
                <div class="feature-card">
                    <div class="highlight-badge">UNLIMITED</div>
                    <div class="feature-icon">
                        <i class="fas fa-infinity"></i>
                    </div>
                    <h3 class="feature-title">Unlimited Bots</h3>
                    <p class="feature-text">Host as many Telegram bots as you need. No restrictions on the number of bots you can create and deploy.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="feature-card">
                    <div class="highlight-badge">UNLIMITED</div>
                    <div class="feature-icon">
                        <i class="fas fa-file-upload"></i>
                    </div>
                    <h3 class="feature-title">No File Size Limits</h3>
                    <p class="feature-text">Upload bot files of any size. Whether it's 1MB or 1GB, we handle it without any restrictions.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="feature-card">
                    <div class="highlight-badge">UNLIMITED</div>
                    <div class="feature-icon">
                        <i class="fas fa-database"></i>
                    </div>
                    <h3 class="feature-title">Unlimited Storage</h3>
                    <p class="feature-text">Store all your bot files without worrying about storage limits. Your bots stay safe and accessible.</p>
                </div>
            </div>
        </div>

        <!-- More Features -->
        <div class="row g-4 mt-3">
            <div class="col-md-4">
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-bolt"></i>
                    </div>
                    <h3 class="feature-title">Automatic Webhook Setup</h3>
                    <p class="feature-text">Just upload your bot and add token. Webhook sets automatically. No manual configuration needed.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-code"></i>
                    </div>
                    <h3 class="feature-title">Built-in Code Editor</h3>
                    <p class="feature-text">Edit your bot files directly in browser with syntax highlighting. No need to download and re-upload.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-shield-alt"></i>
                    </div>
                    <h3 class="feature-title">Secure Hosting</h3>
                    <p class="feature-text">Enterprise-grade security with SSL encryption. Your bots and data are protected 24/7.</p>
                </div>
            </div>
        </div>

        <!-- Even More Features -->
        <div class="row g-4 mt-3">
            <div class="col-md-4">
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-server"></i>
                    </div>
                    <h3 class="feature-title">99.9% Uptime</h3>
                    <p class="feature-text">Your bots stay online 24/7. Reliable hosting with maximum uptime guarantee.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-sync-alt"></i>
                    </div>
                    <h3 class="feature-title">Instant Deployment</h3>
                    <p class="feature-text">Your bot goes live in seconds. Upload, set token, and it's ready to use immediately.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-headset"></i>
                    </div>
                    <h3 class="feature-title">24/7 Support</h3>
                    <p class="feature-text">Get help anytime via WhatsApp. Our support team is always ready to assist you.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Comparison Table -->
    <section class="container feature-section">
        <h2 class="section-title">Why We're Better Than Others</h2>
        <div class="comparison-table">
            <div class="table-header">
                <h3 class="mb-0">Feature Comparison</h3>
            </div>
            <div class="table-body">
                <div class="table-row">
                    <div class="feature-name">Number of Bots</div>
                    <div class="feature-status"><i class="fas fa-check-circle"></i> UNLIMITED (Our Platform)</div>
                </div>
                <div class="table-row">
                    <div class="feature-name">File Size Limit</div>
                    <div class="feature-status"><i class="fas fa-check-circle"></i> NO LIMIT (Our Platform)</div>
                </div>
                <div class="table-row">
                    <div class="feature-name">Storage Space</div>
                    <div class="feature-status"><i class="fas fa-check-circle"></i> UNLIMITED (Our Platform)</div>
                </div>
                <div class="table-row">
                    <div class="feature-name">Webhook Auto-Setup</div>
                    <div class="feature-status"><i class="fas fa-check-circle"></i> INCLUDED (Our Platform)</div>
                </div>
                <div class="table-row">
                    <div class="feature-name">Code Editor</div>
                    <div class="feature-status"><i class="fas fa-check-circle"></i> BUILT-IN (Our Platform)</div>
                </div>
                <div class="table-row">
                    <div class="feature-name">Cost</div>
                    <div class="feature-status"><i class="fas fa-check-circle"></i> 100% FREE (Our Platform)</div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="container">
        <div class="cta-section">
            <h2 class="cta-title">Start Hosting Your Bots for FREE</h2>
            <p class="fs-5 mb-4">Join thousands of developers who trust us for their Telegram bot hosting needs.</p>
            <div class="mb-4">
                <div class="row justify-content-center">
                    <div class="col-auto">
                        <div class="text-white">
                            <i class="fas fa-check-circle fs-4 me-2"></i>
                            <span>No credit card required</span>
                        </div>
                    </div>
                    <div class="col-auto">
                        <div class="text-white">
                            <i class="fas fa-check-circle fs-4 me-2"></i>
                            <span>No hidden fees</span>
                        </div>
                    </div>
                    <div class="col-auto">
                        <div class="text-white">
                            <i class="fas fa-check-circle fs-4 me-2"></i>
                            <span>Start in 30 seconds</span>
                        </div>
                    </div>
                </div>
            </div>
            <a href="register.php" class="cta-button">
                <i class="fas fa-rocket me-2"></i>Get Started - It's FREE
            </a>
            <p class="mt-3 text-white-50">Already have an account? <a href="login.php" class="text-white">Login here</a></p>
        </div>
    </section>

    <!-- How It Works -->
    <section class="container feature-section">
        <h2 class="section-title">How It Works - Simple & Easy</h2>
        <div class="row text-center">
            <div class="col-md-4 mb-4">
                <div class="p-4">
                    <div class="feature-icon mb-3">
                        <i class="fas fa-user-plus"></i>
                    </div>
                    <h4>1. Sign Up Free</h4>
                    <p>Create your free account in 30 seconds. No payment required.</p>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="p-4">
                    <div class="feature-icon mb-3">
                        <i class="fas fa-upload"></i>
                    </div>
                    <h4>2. Upload Bot</h4>
                    <p>Upload your PHP bot file and add your Telegram bot token.</p>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="p-4">
                    <div class="feature-icon mb-3">
                        <i class="fas fa-check-circle"></i>
                    </div>
                    <h4>3. Bot is Live!</h4>
                    <p>Webhook sets automatically. Your bot is ready to use!</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="row">
                <div class="col-md-4 mb-4">
                    <h4 class="mb-3"><?php echo SITE_NAME; ?></h4>
                    <p>Professional Telegram Bot Hosting Platform</p>
                    <p>Unlimited bots, unlimited features, 100% free.</p>
                </div>
                <div class="col-md-4 mb-4">
                    <h4 class="mb-3">Quick Links</h4>
                    <ul class="list-unstyled">
                        <li class="mb-2"><a href="index.php" class="text-white-50 text-decoration-none">Home</a></li>
                        <li class="mb-2"><a href="features.php" class="text-white-50 text-decoration-none">Features</a></li>
                        <li class="mb-2"><a href="pricing.php" class="text-white-50 text-decoration-none">Pricing</a></li>
                        <li class="mb-2"><a href="login.php" class="text-white-50 text-decoration-none">Login</a></li>
                    </ul>
                </div>
                <div class="col-md-4 mb-4">
                    <h4 class="mb-3">Support</h4>
                    <a href="https://wa.me/<?php echo SUPPORT_WHATSAPP; ?>" class="btn btn-success mb-3" target="_blank">
                        <i class="fab fa-whatsapp me-2"></i>WhatsApp Support
                    </a>
                    <p class="text-white-50 small">We're here to help 24/7</p>
                </div>
            </div>
            <hr class="bg-white-50">
            <div class="text-center pt-3">
                <p class="mb-0">&copy; <?php echo date('Y'); ?> <?php echo SITE_NAME; ?>. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>