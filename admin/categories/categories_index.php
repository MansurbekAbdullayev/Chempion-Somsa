<?php
session_start();

// Login tekshirish
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: login.php');
    exit;
}

// Database ulanish
$host = 'sql200.infinityfree.com';
$dbname = 'if0_40490056_premium';
$username = 'if0_40490056';
$password = 'iwKuaAmnFc9R2m';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    die("Database connection failed: " . $e->getMessage());
}

// Kategoriyalarni olish
$stmt = $pdo->query("SELECT * FROM categories ORDER BY created_at DESC");
$categories = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes, viewport-fit=cover">
    <title>Djigar Admin | Категории</title>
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
            background: #f8f8f8;
            color: var(--text);
            line-height: 1.5;
        }

        .admin-header {
            background: #000;
            color: white;
            padding: 16px 24px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 16px;
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .admin-header h1 {
            font-size: 20px;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .admin-nav {
            display: flex;
            gap: 12px;
            align-items: center;
            flex-wrap: wrap;
        }

        .nav-link {
            background: #222;
            color: white;
            padding: 8px 18px;
            border-radius: 40px;
            text-decoration: none;
            font-size: 13px;
            transition: 0.2s;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .nav-link:hover {
            background: #444;
        }

        .nav-link.active {
            background: #555;
        }

        .logout-btn {
            background: #333;
            color: white;
            border: none;
            padding: 8px 20px;
            border-radius: 40px;
            cursor: pointer;
            font-size: 13px;
            font-weight: 500;
            transition: 0.2s;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .logout-btn:hover {
            background: #555;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 24px;
        }

        .section-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 24px;
            flex-wrap: wrap;
            gap: 16px;
        }

        .section-title {
            font-size: 24px;
            font-weight: 700;
            color: #000;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .btn-add {
            background: #000;
            color: white;
            border: none;
            padding: 12px 24px;
            border-radius: 40px;
            cursor: pointer;
            font-size: 14px;
            font-weight: 600;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: 0.2s;
        }

        .btn-add:hover {
            background: #333;
            transform: translateY(-1px);
        }

        .btn-edit {
            background: #f0f0f0;
            color: #000;
            border: none;
            padding: 6px 14px;
            border-radius: 30px;
            cursor: pointer;
            font-size: 12px;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 5px;
            transition: 0.2s;
        }

        .btn-edit:hover {
            background: #e0e0e0;
        }

        .btn-delete {
            background: #fee;
            color: #e74c3c;
            border: none;
            padding: 6px 14px;
            border-radius: 30px;
            cursor: pointer;
            font-size: 12px;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 5px;
            transition: 0.2s;
        }

        .btn-delete:hover {
            background: #fdd;
        }

        .categories-table {
            background: var(--white);
            border-radius: 20px;
            border: 1px solid var(--border);
            overflow: hidden;
            width: 100%;
        }

        .categories-table table {
            width: 100%;
            border-collapse: collapse;
        }

        .categories-table th {
            background: #f5f5f5;
            padding: 14px 20px;
            text-align: left;
            font-size: 13px;
            font-weight: 600;
            color: #000;
            border-bottom: 1px solid var(--border);
        }

        .categories-table td {
            padding: 14px 20px;
            border-bottom: 1px solid var(--border);
            font-size: 14px;
        }

        .categories-table tr:last-child td {
            border-bottom: none;
        }

        .categories-table tr:hover {
            background: #fafafa;
        }

        .actions {
            display: flex;
            gap: 8px;
        }

        .empty-state {
            text-align: center;
            padding: 60px 20px;
            background: var(--white);
            border-radius: 20px;
            border: 1px solid var(--border);
        }

        .empty-state i {
            font-size: 48px;
            color: #ccc;
            margin-bottom: 16px;
        }

        .toast-msg {
            position: fixed;
            bottom: 20px;
            right: 20px;
            background: #000;
            color: white;
            padding: 12px 20px;
            border-radius: 40px;
            font-size: 13px;
            z-index: 1000;
            display: none;
        }

        @media (max-width: 768px) {
            .container {
                padding: 16px;
            }
            .admin-header {
                flex-direction: column;
                text-align: center;
            }
            .section-header {
                flex-direction: column;
                align-items: flex-start;
            }
            .categories-table {
                overflow-x: auto;
            }
            .categories-table th, 
            .categories-table td {
                padding: 10px 12px;
            }
            .actions {
                flex-direction: column;
            }
        }
    </style>
</head>
<body>
    <div class="admin-header">
        <h1>
            <i class="fas fa-fire"></i> DJIGAR Admin Panel
        </h1>
        <div class="admin-nav">
            <a href="../index.php" class="nav-link">
                <i class="fas fa-shopping-bag"></i> Заказы
            </a>
            <a href="./categories_index.php" class="nav-link active">
                <i class="fas fa-tags"></i> Категории
            </a>
            <a href="../products/products_index.php" class="nav-link">
                <i class="fas fa-box"></i> Товары
            </a>
            <a href="../logout.php" class="logout-btn">
                <i class="fas fa-sign-out-alt"></i> Выход
            </a>
        </div>
    </div>

    <div class="container">
        <div class="section-header">
            <div class="section-title">
                <i class="fas fa-tags"></i> Управление категориями
            </div>
            <a href="categories_create.php" class="btn-add">
                <i class="fas fa-plus-circle"></i> Добавить категорию
            </a>
        </div>

        <?php if (empty($categories)): ?>
            <div class="empty-state">
                <i class="fas fa-folder-open"></i>
                <p>Категории не найдены</p>
                <p style="font-size: 13px; margin-top: 8px;">Нажмите "Добавить категорию" чтобы создать первую категорию</p>
            </div>
        <?php else: ?>
            <div class="categories-table">
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Название категории</th>
                            <th>Дата создания</th>
                            <th>Действия</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($categories as $category): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($category['id']); ?></td>
                                <td>
                                    <i class="fas fa-tag"></i> 
                                    <?php echo htmlspecialchars($category['name']); ?>
                                </td>
                                <td>
                                    <i class="far fa-calendar-alt"></i> 
                                    <?php echo date('d.m.Y H:i', strtotime($category['created_at'])); ?>
                                </td>
                                <td class="actions">
                                    <a href="categories_edit.php?id=<?php echo $category['id']; ?>" class="btn-edit">
                                        <i class="fas fa-edit"></i> Редактировать
                                    </a>
                                    <a href="categories_delete.php?id=<?php echo $category['id']; ?>" 
                                       class="btn-delete" 
                                       onclick="return confirm('Вы уверены, что хотите удалить категорию «<?php echo htmlspecialchars($category['name']); ?>»?')">
                                        <i class="fas fa-trash-alt"></i> Удалить
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>

    <div id="toastMsg" class="toast-msg"></div>

    <script>
        function showToast(message, isError = false) {
            const toast = document.getElementById('toastMsg');
            toast.textContent = message;
            toast.style.backgroundColor = isError ? '#e74c3c' : '#000';
            toast.style.display = 'block';
            setTimeout(() => {
                toast.style.display = 'none';
                toast.style.backgroundColor = '#000';
            }, 3000);
        }

        <?php if (isset($_GET['success']) && $_GET['success'] == 1): ?>
            showToast('✓ Операция выполнена успешно!');
        <?php elseif (isset($_GET['deleted']) && $_GET['deleted'] == 1): ?>
            showToast('✓ Категория удалена');
        <?php endif; ?>
    </script>
</body>
</html>