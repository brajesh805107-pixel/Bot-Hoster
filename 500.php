<?php
http_response_code(500);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>500 - Server Error</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #6a11cb 0%, #2575fc 100%);
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
        }
        
        .error-container {
            text-align: center;
            max-width: 600px;
            padding: 20px;
        }
        
        .error-code {
            font-size: 8rem;
            font-weight: 900;
            line-height: 1;
        }
        
        .error-message {
            font-size: 2rem;
            margin-bottom: 20px;
        }
        
        .btn-home {
            background: white;
            color: #6a11cb;
            padding: 12px 30px;
            border-radius: 50px;
            text-decoration: none;
            font-weight: 600;
            display: inline-block;
            margin-top: 20px;
        }
    </style>
</head>
<body>
    <div class="error-container">
        <div class="error-code">500</div>
        <div class="error-message">Internal Server Error</div>
        <p>Something went wrong on our servers. Please try again later or contact support.</p>
        <a href="/" class="btn-home">Go Back Home</a>
        <br>
        <a href="https://wa.me/<?php echo SUPPORT_WHATSAPP; ?>" class="btn btn-success mt-3" target="_blank">
            <i class="fab fa-whatsapp me-2"></i>Contact Support
        </a>
    </div>
</body>
</html>