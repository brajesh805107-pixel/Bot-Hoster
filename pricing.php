<?php
require_once 'includes/config.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pricing - <?php echo SITE_NAME; ?></title>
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
            margin: 0 auto;
        }
        
        .free-badge {
            background: linear-gradient(135deg, #ff6b6b, #ffa726);
            color: white;
            padding: 5px 20px;
            border-radius: 20px;
            font-weight: 700;
            font-size: 1.1rem;
            display: inline-block;
            margin-bottom: 20px;
        }
        
        .pricing-card {
            background: white;
            border-radius: 15px;
            padding: 40px 30px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
            text-align: center;
            border: 3px solid var(--primary-color);
            position: relative;
            overflow: hidden;
            transition: all 0.3s ease;
        }
        
        .pricing-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 25px 50px rgba(0, 0, 0, 0.15);
        }
        
        .pricing-card.featured {
            border-color: #ff6b6b;
            transform: scale(1.05);
        }
        
        .pricing-card.featured:hover {
            transform: scale(1.05) translateY(-10px);
        }
        
        .popular-badge {
            position: absolute;
            top: 20px;
            right: -30px;
            background: #ff6b6b;
            color: white;
            padding: 5px 40px;
            transform: rotate(45deg);
            font-weight: 600;
            font-size: 0.9rem;
        }
        
        .plan-name {
            font-size: 1.8rem;
            font-weight: 800;
            margin-bottom: 10px;
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        
        .plan-price {
            font-size: 3.5rem;
            font-weight: 900;
            margin: 20px 0;
            color: #2d3748;
        }
        
        .plan-price span {
            font-size: 1.5rem;
            color: #718096;
        }
        
        .free-price {
            background: linear-gradient(135deg, #ff6b6b, #ffa726);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        
        .feature-list {
            list-style: none;
            padding: 0;
            margin: 30px 0;
            text-align: left;
        }
        
        .feature-list li {
            padding: 10px 0;
            border-bottom: 1px solid #f0f0f0;
            display: flex;
            align-items: center;
        }
        
        .feature-list li:last-child {
            border-bottom: none;
        }
        
        .feature-list i {
            color: #4CAF50;
            margin-right: 10px;
            font-size: 1.1rem;
        }
        
        .btn-pricing {
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            color: white;
            border: none;
            padding: 12px 40px;
            border-radius: 50px;
            font-weight: 600;
            font-size: 1.1rem;
            width: 100%;
            transition: all 0.3s ease;
        }
        
        .btn-pricing:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(106, 17, 203, 0.4);
        }
        
        .btn-pricing.featured {
            background: linear-gradient(135deg, #ff6b6b, #ffa726);
        }
        
        .comparison-section {
            padding: 80px 0;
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
        
        .table-row {
            display: flex;
            border-bottom: 1px solid #e2e8f0;
            padding: 15px 20px;
            align-items: center;
        }
        
        .table-row:last-child {
            border-bottom: none;
        }
        
        .feature-col {
            flex: 1;
            font-weight: 600;
            color: #2d3748;
        }
        
        .plan-col {
            width: 200px;
            text-align: center;
            font-weight: 600;
        }
        
        .yes {
            color: #4CAF50;
        }
        
        .no {
            color: #F44336;
        }
        
        .unlimited {
            background: linear-gradient(135deg, #ff6b6b, #ffa726);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            font-weight: 800;
        }
        
        .faq-section {
            padding: 80px 0;
            background: #f8f9fa;
            border-radius: 20px;
            margin: 50px 0;
        }
        
        .faq-item {
            background: white;
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 15px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
        }
        
        .faq-question {
            font-weight: 600;
            color: #2d3748;
            margin-bottom: 10px;
        }
        
        .faq-answer {
            color: #4a5568;
        }
        
        @media (max-width: 768px) {
            .pricing-card.featured {
                transform: none;
                margin: 20px 0;
            }
            
            .plan-col {
                width: 150px;
            }
        }
    </style>
</head>
<body>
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
                        <a class="nav-link" href="features.php">Features</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="pricing.php">Pricing</a>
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
            <div class="free-badge">100% FREE FOREVER</div>
            <h1 class="hero-title">Unlimited Telegram Bot Hosting - Always Free</h1>
            <p class="hero-subtitle">No payments, no subscriptions, no hidden fees. Everything you need to host unlimited Telegram bots is completely free.</p>
            <div class="mt-4">
                <span class="badge bg-light text-dark fs-5 me-2">No Credit Card Required</span>
                <span class="badge bg-light text-dark fs-5">No Time Limits</span>
                <span class="badge bg-light text-dark fs-5 ms-2">No Hidden Costs</span>
            </div>
        </div>
    </section>

    <!-- Pricing Card -->
    <section class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="pricing-card featured">
                    <div class="popular-badge">MOST POPULAR</div>
                    <div class="plan-name">UNLIMITED PLAN</div>
                    <div class="plan-price free-price">$0<span>/month</span></div>
                    <p class="text-muted mb-4">Everything included, forever free</p>
                    
                    <ul class="feature-list">
                        <li><i class="fas fa-check-circle"></i> Unlimited Telegram Bots</li>
                        <li><i class="fas fa-check-circle"></i> No File Size Limits</li>
                        <li><i class="fas fa-check-circle"></i> Unlimited Storage Space</li>
                        <li><i class="fas fa-check-circle"></i> Automatic Webhook Setup</li>
                        <li><i class="fas fa-check-circle"></i> Built-in Code Editor</li>
                        <li><i class="fas fa-check-circle"></i> 99.9% Uptime Guarantee</li>
                        <li><i class="fas fa-check-circle"></i> 24/7 WhatsApp Support</li>
                        <li><i class="fas fa-check-circle"></i> Instant Bot Deployment</li>
                        <li><i class="fas fa-check-circle"></i> Secure SSL Encryption</li>
                        <li><i class="fas fa-check-circle"></i> No Ads, No Restrictions</li>
                    </ul>
                    
                    <a href="register.php" class="btn btn-pricing featured">
                        <i class="fas fa-rocket me-2"></i>Get Started - It's FREE
                    </a>
                    <p class="text-muted mt-3 mb-0">No credit card required • Start in 30 seconds</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Comparison Table -->
    <section class="container comparison-section">
        <h2 class="text-center mb-5" style="font-size: 2.5rem; font-weight: 800; color: #2d3748;">Why Pay Elsewhere When Ours is FREE?</h2>
        
        <div class="comparison-table">
            <div class="table-header">
                <h3 class="mb-0">Feature Comparison</h3>
                <p class="mb-0">See why our free plan beats paid plans</p>
            </div>
            
            <div class="table-body">
                <div class="table-row">
                    <div class="feature-col">Number of Bots</div>
                    <div class="plan-col">
                        <span class="unlimited">UNLIMITED</span> (Our Free Plan)
                    </div>
                </div>
                
                <div class="table-row">
                    <div class="feature-col">File Size Limit</div>
                    <div class="plan-col">
                        <span class="unlimited">NO LIMIT</span> (Our Free Plan)
                    </div>
                </div>
                
                <div class="table-row">
                    <div class="feature-col">Storage Space</div>
                    <div class="plan-col">
                        <span class="unlimited">UNLIMITED</span> (Our Free Plan)
                    </div>
                </div>
                
                <div class="table-row">
                    <div class="feature-col">Webhook Auto-Setup</div>
                    <div class="plan-col">
                        <span class="yes">INCLUDED</span> (Our Free Plan)
                    </div>
                </div>
                
                <div class="table-row">
                    <div class="feature-col">Built-in Code Editor</div>
                    <div class="plan-col">
                        <span class="yes">INCLUDED</span> (Our Free Plan)
                    </div>
                </div>
                
                <div class="table-row">
                    <div class="feature-col">24/7 Support</div>
                    <div class="plan-col">
                        <span class="yes">INCLUDED</span> (Our Free Plan)
                    </div>
                </div>
                
                <div class="table-row">
                    <div class="feature-col">Monthly Cost</div>
                    <div class="plan-col">
                        <span class="unlimited">$0</span> (Our Free Plan)
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- FAQ Section -->
    <section class="container faq-section">
        <h2 class="text-center mb-5" style="font-size: 2.5rem; font-weight: 800; color: #2d3748;">Frequently Asked Questions</h2>
        
        <div class="row">
            <div class="col-lg-8 mx-auto">
                <div class="faq-item">
                    <div class="faq-question">Is it really 100% free forever?</div>
                    <div class="faq-answer">Yes! Our Telegram bot hosting is completely free forever. No hidden charges, no subscription fees, no payments ever.</div>
                </div>
                
                <div class="faq-item">
                    <div class="faq-question">Are there any limits on bots or file size?</div>
                    <div class="faq-answer">No limits at all! You can host unlimited Telegram bots and upload files of any size. Everything is truly unlimited.</div>
                </div>
                
                <div class="faq-item">
                    <div class="faq-question">How do you offer this for free?</div>
                    <div class="faq-answer">We believe in supporting the developer community. We cover costs through sponsorships and our other services.</div>
                </div>
                
                <div class="faq-item">
                    <div class="faq-question">Is there a catch or trial period?</div>
                    <div class="faq-answer">No catch! No trial period either. The service is free from day one and stays free forever.</div>
                </div>
                
                <div class="faq-item">
                    <div class="faq-question">How do I get started?</div>
                    <div class="faq-answer">Just sign up for free, upload your bot file, add your Telegram token, and your bot will be live instantly!</div>
                </div>
                
                <div class="faq-item">
                    <div class="faq-question">What if I need help?</div>
                    <div class="faq-answer">We provide 24/7 WhatsApp support. Click the WhatsApp button on any page to get immediate help.</div>
                </div>
            </div>
        </div>
        
        <div class="text-center mt-5">
            <a href="register.php" class="btn btn-primary btn-lg">
                <i class="fas fa-user-plus me-2"></i>Start Free Now
            </a>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-dark text-white py-5 mt-5">
        <div class="container">
            <div class="row">
                <div class="col-md-4 mb-4">
                    <h4 class="mb-3"><?php echo SITE_NAME; ?></h4>
                    <p>Unlimited Telegram Bot Hosting Platform</p>
                    <p>Free forever, unlimited everything.</p>
                </div>
                <div class="col-md-4 mb-4">
                    <h4 class="mb-3">Contact Support</h4>
                    <a href="https://wa.me/<?php echo SUPPORT_WHATSAPP; ?>" class="btn btn-success" target="_blank">
                        <i class="fab fa-whatsapp me-2"></i>WhatsApp Support
                    </a>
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
            </div>
            <hr class="bg-white-50">
            <div class="text-center pt-3">
                <p class="mb-0">&copy; <?php echo date('Y'); ?> <?php echo SITE_NAME; ?>. 100% Free Forever.</p>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>