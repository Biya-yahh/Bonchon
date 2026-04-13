<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=no">
    <title>Bonchon KIOSK - Welcome</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        * {
            user-select: none;
            -webkit-tap-highlight-color: transparent;
        }
        
        body {
            margin: 0;
            padding: 0;
            overflow: hidden;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        .splash-screen {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, #dc2626 0%, #991b1b 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            z-index: 1000;
            animation: fadeIn 0.5s ease;
        }
        
        @keyframes fadeIn {
            from {
                opacity: 0;
            }
            to {
                opacity: 1;
            }
        }
        
        .splash-content {
            text-align: center;
            color: white;
            animation: pulse 2s infinite;
        }
        
        @keyframes pulse {
            0%, 100% {
                transform: scale(1);
            }
            50% {
                transform: scale(1.05);
            }
        }
        
        .splash-logo {
            width: 200px;
            height: 200px;
            margin: 0 auto 30px;
            background: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 20px 40px rgba(0,0,0,0.3);
            overflow: hidden;
        }
        
        .splash-logo img {
            width: 80%;
            height: 80%;
            object-fit: contain;
        }
        
        .splash-content h1 {
            font-size: 52px;
            font-weight: 800;
            margin-bottom: 15px;
            letter-spacing: 3px;
        }
        
        .splash-content p {
            font-size: 20px;
            opacity: 0.95;
            margin-bottom: 40px;
        }
        
        .touch-text {
            font-size: 18px;
            background: rgba(255,255,255,0.2);
            display: inline-block;
            padding: 12px 30px;
            border-radius: 50px;
            backdrop-filter: blur(10px);
            animation: bounce 1s infinite;
        }
        
        @keyframes bounce {
            0%, 100% {
                transform: translateY(0);
            }
            50% {
                transform: translateY(-10px);
            }
        }
        
        @media (max-width: 768px) {
            .splash-logo {
                width: 150px;
                height: 150px;
            }
            .splash-content h1 {
                font-size: 36px;
            }
            .splash-content p {
                font-size: 16px;
            }
            .touch-text {
                font-size: 14px;
            }
        }
    </style>
</head>
<body>
    <div class="splash-screen" onclick="goToLogin()">
        <div class="splash-content">
            <div class="splash-logo">
                <img src="{{ asset('src/images/logo.png') }}" alt="Bonchon Logo">
            </div>
            <h1>BONCHON</h1>
            <p>Korean Fried Chicken • Crispy • Flavorful</p>
            <div class="touch-text">
                <i class="fas fa-hand-pointer"></i> TOUCH TO CONTINUE
            </div>
        </div>
    </div>
    
    <script>
        function goToLogin() {
            window.location.href = "/login";
        }
        
        // Auto redirect after 3 seconds
        setTimeout(function() {
            goToLogin();
        }, 10000);
    </script>
</body>
</html>