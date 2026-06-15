<?php
session_start();

// Login ma'lumotlari
$valid_username = 'djigarshashlik';
$valid_password = 'jigar000';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';
    
    if ($username === $valid_username && $password === $valid_password) {
        $_SESSION['admin_logged_in'] = true;
        $_SESSION['admin_username'] = $username;
        header('Location: index.php');
        exit;
    } else {
        $error = '❌ Неверный логин или пароль!';
    }
}

// Agar allaqachon login qilgan bo'lsa, admin.php ga o'tkaz
if (isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true) {
    header('Location: index.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes, viewport-fit=cover">
    <title>Djigar Admin | Вход</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        :root {
            --primary: #000000;
            --secondary: #f5f5f5;
            --accent: #333333;
            --text: #111111;
            --text-light: #4a4a4a;
            --border: #e8e8e8;
            --white: #ffffff;
            --shadow: 0 2px 12px rgba(0, 0, 0, 0.06);
            --shadow-hover: 0 12px 24px rgba(0, 0, 0, 0.12);
        }

        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
            background: #fafafa;
            color: var(--text);
            line-height: 1.5;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .login-container {
            max-width: 420px;
            width: 100%;
            padding: 20px;
        }

        .login-card {
            background: var(--white);
            border-radius: 28px;
            padding: 32px;
            box-shadow: var(--shadow-hover);
            border: 1px solid var(--border);
        }

        .logo {
            text-align: center;
            margin-bottom: 28px;
        }

        .logo-image {
            height: 70px;
            width: auto;
            object-fit: contain;
            filter: grayscale(100%) contrast(1.1);
            margin-bottom: 12px;
        }

        .logo-text {
            font-size: 24px;
            font-weight: 800;
            letter-spacing: 1px;
            color: #000;
        }

        .logo-sub {
            font-size: 10px;
            color: #555;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            margin-top: 4px;
        }

        .login-title {
            font-size: 22px;
            font-weight: 700;
            text-align: center;
            margin-bottom: 8px;
        }

        .login-desc {
            font-size: 13px;
            color: var(--text-light);
            text-align: center;
            margin-bottom: 28px;
        }

        .input-group {
            margin-bottom: 20px;
        }

        .input-group label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            margin-bottom: 8px;
            color: var(--text);
        }

        .input-wrapper {
            position: relative;
        }

        .input-wrapper i {
            position: absolute;
            left: 16px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--text-light);
            font-size: 16px;
        }

        .input-field {
            width: 100%;
            padding: 14px 16px 14px 48px;
            border: 1.5px solid var(--border);
            border-radius: 60px;
            font-size: 14px;
            transition: all 0.3s ease;
            background: #fefefe;
        }

        .input-field:focus {
            outline: none;
            border-color: #000;
            box-shadow: 0 0 0 3px rgba(0, 0, 0, 0.08);
        }

        .btn-login {
            width: 100%;
            padding: 14px;
            background: #000;
            color: white;
            border: none;
            border-radius: 60px;
            font-size: 15px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.25s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }

        .btn-login:hover {
            background: #333;
            transform: translateY(-1px);
        }

        .error-message {
            background: #fee;
            border-left: 3px solid #e74c3c;
            padding: 12px 16px;
            border-radius: 12px;
            margin-bottom: 20px;
            font-size: 13px;
            color: #c0392b;
        }

        .footer-note {
            text-align: center;
            margin-top: 24px;
            font-size: 11px;
            color: var(--text-light);
        }

        .back-link {
            display: inline-block;
            margin-top: 16px;
            text-align: center;
            width: 100%;
            color: #555;
            text-decoration: none;
            font-size: 13px;
        }

        .back-link:hover {
            color: #000;
        }

        @media (max-width: 480px) {
            .login-card {
                padding: 24px;
            }
            .logo-image {
                height: 55px;
            }
        }
    </style>
</head>
<body>
    <div class="login-container">
        <div class="login-card">
            <div class="logo">
                <img src="../images/djigar-removebg-preview.png" alt="Djigar Logo" class="logo-image" 
                    onerror="this.src='https://placehold.co/200x80?text=DJIGAR'">
                <div class="logo-text">DJIGAR</div>
                <div class="logo-sub">SHISH FACTORY • ADMIN PANEL</div>
            </div>

            <div class="login-title">
                <i class="fas fa-shield-alt"></i> Вход в систему
            </div>
            <div class="login-desc">
                Введите логин и пароль для доступа к панели управления
            </div>

            <?php if ($error): ?>
                <div class="error-message">
                    <i class="fas fa-exclamation-triangle"></i> <?php echo htmlspecialchars($error); ?>
                </div>
            <?php endif; ?>

            <form method="POST" action="">
                <div class="input-group">
                    <label><i class="fas fa-user"></i> Логин</label>
                    <div class="input-wrapper">
                        <i class="fas fa-user-circle"></i>
                        <input type="text" name="username" class="input-field" placeholder="username" required autofocus>
                    </div>
                </div>

                <div class="input-group">
                    <label><i class="fas fa-lock"></i> Пароль</label>
                    <div class="input-wrapper">
                        <i class="fas fa-key"></i>
                        <input type="password" name="password" class="input-field" placeholder="••••••••" required>
                    </div>
                </div>

                <button type="submit" class="btn-login">
                    <i class="fas fa-sign-in-alt"></i> Войти
                </button>
            </form>

            <a href="../index.php" class="back-link">
                <i class="fas fa-arrow-left"></i> Вернуться на главную
            </a>

            <div class="footer-note">
                <i class="fas fa-lock"></i> Защищенная зона • Только для администратора
            </div>
        </div>
    </div>
</body>
</html>