<?php
session_start();
$error_message = $_GET['error'] ?? '';
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width,initial-scale=1" />
    <title>CliniCare — Login</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"/>
    <style>
        :root {
            --primary: #1c3d5a; 
            --accent: #0078FF; 
            --light-bg: #f0f4f9; 
            --card-bg: #ffffff;
            --border-color: #d1d9e6; 
            --shadow-color: rgba(0, 0, 0, 0.1);
            --danger: #dc2626; 
            --danger-light: #fee2e2;
            --muted: #6b7280; 
        }
        * { box-sizing: border-box; margin: 0; padding: 0; }
        html, body { height: 100%; }
        body {
            font-family: 'Poppins', sans-serif;
            background-color: var(--light-bg);
            background-image: linear-gradient(rgba(28, 61, 90, 0.7), rgba(28, 61, 90, 0.7)), url('https://placehold.co/1920x1080/e0e0e0/ffffff?text=Clinic+Care');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px; 
        }
        .login-container {
            width: 100%;
            max-width: 450px; 
            padding: 40px; 
            background: var(--card-bg);
            border-radius: 12px; 
            box-shadow: 0 8px 25px var(--shadow-color);
            text-align: center;
            animation: fadeIn 0.5s ease-out;
            border: 1px solid var(--border-color); 
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-15px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .login-header {
            margin-bottom: 25px;
        }
        .login-header .brand {
            display: flex;
            align-items: center;
            justify-content: center; 
            gap: 8px; 
            font-size: 26px;
            font-weight: 700;
            color: var(--primary);
            margin-bottom: 15px;
        }
         .login-header .brand-mark {
             width: 30px; height: 30px; background: var(--primary); color: #fff; border-radius: 6px; display: flex; align-items: center; justify-content: center; font-size: 18px;
         }
        .login-header h2 {
            font-size: 1.4rem;
            color: var(--primary);
            margin-bottom: 8px;
            font-weight: 600;
        }
         .login-header p {
            color: var(--muted);
            font-size: 0.9rem; 
         }

        .form-group {
            margin-bottom: 18px; 
            text-align: left;
            position: relative; 
        }
        .form-group label {
            display: block;
            font-weight: 500; 
            margin-bottom: 6px;
            color: var(--primary);
            font-size: 0.85rem; 
        }
        .form-group .input-icon {
            position: absolute;
            left: 14px;
            top: 50%; 
            transform: translateY(-50%);
            margin-top: 15px;
            color: #9ca3af; 
            font-size: 0.9rem; 
            pointer-events: none;
            z-index: 1; 
        }
        .form-group input {
            width: 100%;
            padding: 12px 12px 12px 40px; 
            border: 1px solid var(--border-color);
            border-radius: 8px;
            font-size: 0.95rem; 
            transition: border-color 0.2s, box-shadow 0.2s;
            background: #f9fafb; 
            position: relative; 
        }
        .form-group input[type="password"] {
            padding-right: 40px; 
        }
        
        .form-group input::placeholder {
            color: #9ca3af;
        }
        .form-group input:focus {
            border-color: var(--accent);
            box-shadow: 0 0 0 3px rgba(0, 120, 255, 0.1);
            outline: none;
            background: #fff;
        }
        .password-wrapper {
            position: relative;
        }
        .toggle-password {
            position: absolute;
            right: 14px;
            top: 50%;
            transform: translateY(-50%);
            margin-top: 3px; 
            color: #9ca3af;
            cursor: pointer;
            z-index: 2;
        }
        .password-wrapper + .input-icon {
             margin-top: -19px; 
        }
        
        .login-btn {
            background: var(--primary);
            color: #fff;
            padding: 12px 20px; 
            border: none;
            border-radius: 8px;
            cursor: pointer;
            transition: background-color 0.2s, transform 0.2s;
            font-weight: 600;
            width: 100%;
            font-size: 0.95rem;
            margin-top: 10px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }
        .login-btn:hover {
            background: var(--accent);
            transform: translateY(-2px);
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1); 
        }
        .login-btn:active {
             transform: translateY(0); 
        }
        .error-message {
            background-color: var(--danger-light);
            color: var(--danger);
            border: 1px solid var(--danger); 
            border-radius: 8px;
            padding: 10px;
            margin-bottom: 15px; 
            font-weight: 500;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            font-size: 0.85rem;
        }
        .error-message i { font-size: 1rem; }

        @media (max-width: 480px) {
            .login-container {
                padding: 25px;
            }
            .login-header h2 { font-size: 1.3rem; }
            .login-header .brand { font-size: 24px; }
        }
    </style>
</head>
<body>
    <div class="login-container">
        <div class="login-header">
             <div class="brand">
                <span class="brand-mark">+</span>CliniCare
            </div>
            <h2>System Login</h2>
            <p>Admin & Doctor Access Portal.</p>
        </div>

        <?php if (!empty($error_message)): ?>
            <div class="error-message">
                <i class="fa-solid fa-triangle-exclamation"></i> <?= htmlspecialchars(urldecode($error_message)); ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="admin_process_login.php">
            <div class="form-group">
                <label for="username">Username or Email</label>
                <i class="fa-solid fa-user input-icon"></i>
                <input type="text" id="username" name="username" required placeholder="Enter username or email">
            </div>
            
            <div class="form-group">
                <label for="password">Password</label>
                <i class="fa-solid fa-lock input-icon"></i>
                <div class="password-wrapper">
                    <input type="password" id="password" name="password" required placeholder="Enter password">
                    <i class="fa-solid fa-eye toggle-password" id="togglePassword"></i>
                </div>
            </div>
            <button type="submit" class="login-btn">
                <i class="fa-solid fa-right-to-bracket"></i> Secure Login
            </button>
        </form>
    </div>

    <script>
        if (window.history.replaceState) {
            const url = new URL(window.location.href);
            if (url.searchParams.get('error')) {
                window.history.replaceState({ path: url.pathname }, '', url.pathname);
            }
        }
        
        const togglePassword = document.getElementById('togglePassword');
        const password = document.getElementById('password');
        
        if (togglePassword) {
            togglePassword.addEventListener('click', function () {
                const type = password.getAttribute('type') === 'password' ? 'text' : 'password';
                password.setAttribute('type', type);
                this.classList.toggle('fa-eye-slash');
                this.classList.toggle('fa-eye');
            });
        }
    </script>
</body>
</html>