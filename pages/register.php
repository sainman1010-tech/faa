<?php
require_once __DIR__ . '/../includes/config.php';

// Zaten giriş yapmışsa ana sayfaya yönlendir
if (isLoggedIn()) {
    header("Location: " . SITE_URL . "/index.php");
    exit;
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = isset($_POST['username']) ? trim($_POST['username']) : '';
    $email = isset($_POST['email']) ? trim($_POST['email']) : '';
    $password = isset($_POST['password']) ? $_POST['password'] : '';
    $confirmPassword = isset($_POST['confirm_password']) ? $_POST['confirm_password'] : '';
    
    // Validasyon
    if (empty($username) || empty($email) || empty($password)) {
        $error = 'Lütfen tüm alanları doldurun';
    } elseif (strlen($username) < 3) {
        $error = 'Kullanıcı adı en az 3 karakter olmalı';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Geçersiz e-posta adresi';
    } elseif (strlen($password) < 6) {
        $error = 'Şifre en az 6 karakter olmalı';
    } elseif ($password !== $confirmPassword) {
        $error = 'Şifreler eşleşmiyor';
    } else {
        // Kullanıcı adı veya e-posta var mı kontrol et
        $stmt = $pdo->prepare("SELECT id FROM users WHERE username = ? OR email = ?");
        $stmt->execute([$username, $email]);
        
        if ($stmt->fetch()) {
            $error = 'Bu kullanıcı adı veya e-posta zaten kullanımda';
        } else {
            // Yeni kullanıcı oluştur
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO users (username, email, password, channel_name) VALUES (?, ?, ?, ?)");
            
            if ($stmt->execute([$username, $email, $hashedPassword, $username])) {
                $success = 'Hesabınız başarıyla oluşturuldu! Giriş yapabilirsiniz.';
            } else {
                $error = 'Bir hata oluştu, lütfen tekrar deneyin';
            }
        }
    }
}

$pageTitle = 'Hesap Oluştur';
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hesap Oluşturun - YouTube Clone</title>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --bg-primary: #0f0f0f;
            --bg-secondary: #1a1a1a;
            --text-primary: #f1f1f1;
            --text-secondary: #aaaaaa;
            --accent-color: #ff0000;
            --border-color: #303030;
            --input-bg: #121212;
            --link-color: #3ea6ff;
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Roboto', sans-serif;
            background-color: var(--bg-primary);
            color: var(--text-primary);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }
        
        .header {
            display: flex;
            align-items: center;
            padding: 16px 24px;
        }
        
        .logo {
            display: flex;
            align-items: center;
            gap: 2px;
            text-decoration: none;
            color: var(--text-primary);
            font-weight: 700;
            font-size: 20px;
        }
        
        .logo-icon {
            color: var(--accent-color);
            font-size: 24px;
        }
        
        .auth-container {
            flex: 1;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 24px;
        }
        
        .auth-box {
            background-color: var(--bg-secondary);
            border-radius: 8px;
            padding: 48px 40px;
            width: 100%;
            max-width: 450px;
            text-align: center;
        }
        
        .auth-logo {
            color: var(--accent-color);
            font-size: 48px;
            margin-bottom: 16px;
        }
        
        .auth-title {
            font-size: 24px;
            font-weight: 400;
            margin-bottom: 8px;
        }
        
        .auth-subtitle {
            font-size: 16px;
            color: var(--text-secondary);
            margin-bottom: 32px;
        }
        
        .auth-form {
            text-align: left;
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        .form-input {
            width: 100%;
            background-color: transparent;
            border: 1px solid var(--border-color);
            border-radius: 4px;
            padding: 13px 15px;
            color: var(--text-primary);
            font-size: 16px;
            outline: none;
            transition: border-color 0.2s;
        }
        
        .form-input:focus {
            border-color: var(--link-color);
            border-width: 2px;
            padding: 12px 14px;
        }
        
        .form-input::placeholder {
            color: var(--text-secondary);
        }
        
        .auth-btn {
            width: 100%;
            background-color: var(--link-color);
            border: none;
            color: white;
            padding: 12px;
            border-radius: 4px;
            font-size: 14px;
            font-weight: 500;
            cursor: pointer;
            transition: background-color 0.2s;
            margin-top: 16px;
        }
        
        .auth-btn:hover {
            background-color: #2b8fd9;
        }
        
        .auth-links {
            margin-top: 32px;
            font-size: 14px;
            color: var(--text-secondary);
        }
        
        .auth-links a {
            color: var(--link-color);
            text-decoration: none;
            font-weight: 500;
        }
        
        .auth-links a:hover {
            text-decoration: underline;
        }
        
        .error-message {
            background-color: rgba(255, 0, 0, 0.1);
            border: 1px solid rgba(255, 0, 0, 0.3);
            color: #ff6b6b;
            padding: 12px;
            border-radius: 4px;
            margin-bottom: 16px;
            font-size: 14px;
        }
        
        .success-message {
            background-color: rgba(0, 255, 0, 0.1);
            border: 1px solid rgba(0, 255, 0, 0.3);
            color: #51cf66;
            padding: 12px;
            border-radius: 4px;
            margin-bottom: 16px;
            font-size: 14px;
        }
        
        .footer {
            padding: 24px;
            text-align: center;
            font-size: 12px;
            color: var(--text-secondary);
        }
        
        .footer-links {
            display: flex;
            justify-content: center;
            gap: 24px;
            margin-bottom: 16px;
        }
        
        .footer-links a {
            color: var(--text-secondary);
            text-decoration: none;
        }
        
        .footer-links a:hover {
            color: var(--text-primary);
        }
    </style>
</head>
<body>
    <header class="header">
        <a href="<?php echo SITE_URL; ?>/index.php" class="logo">
            <i class="fab fa-youtube logo-icon"></i>
            <span>YouTube</span>
        </a>
    </header>
    
    <div class="auth-container">
        <div class="auth-box">
            <i class="fab fa-youtube auth-logo"></i>
            <h1 class="auth-title">Hesap Oluşturun</h1>
            <p class="auth-subtitle">YouTube'a katılın</p>
            
            <?php if ($error): ?>
                <div class="error-message"><?php echo $error; ?></div>
            <?php endif; ?>
            
            <?php if ($success): ?>
                <div class="success-message"><?php echo $success; ?></div>
            <?php endif; ?>
            
            <form class="auth-form" method="POST" action="">
                <div class="form-group">
                    <input type="text" name="username" class="form-input" placeholder="Kullanıcı adı" required>
                </div>
                <div class="form-group">
                    <input type="email" name="email" class="form-input" placeholder="E-posta adresi" required>
                </div>
                <div class="form-group">
                    <input type="password" name="password" class="form-input" placeholder="Şifre" required>
                </div>
                <div class="form-group">
                    <input type="password" name="confirm_password" class="form-input" placeholder="Şifreyi onaylayın" required>
                </div>
                
                <button type="submit" class="auth-btn">Hesap Oluştur</button>
            </form>
            
            <div class="auth-links">
                <p>Zaten hesabınız var mı? <a href="<?php echo SITE_URL; ?>/pages/login.php">Oturum açın</a></p>
            </div>
        </div>
    </div>
    
    <footer class="footer">
        <div class="footer-links">
            <a href="#">Türkçe</a>
            <a href="#">Yardım</a>
            <a href="#">Gizlilik</a>
            <a href="#">Şartlar</a>
        </div>
        <p>© 2025 YouTube Clone</p>
    </footer>
</body>
</html>