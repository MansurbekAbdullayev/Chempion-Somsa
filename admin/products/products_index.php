<?php
session_start();

// Login tekshirish
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: ../login.php');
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

// Mahsulotlarni kategoriya bilan birga olish
$stmt = $pdo->query("
    SELECT p.*, c.name as category_name 
    FROM products p 
    LEFT JOIN categories c ON p.category_id = c.id 
    ORDER BY p.created_at DESC
");
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes">
    <title>Djigar Admin | Товары</title>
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
            --border: #e8e8e8;
            --white: #ffffff;
            --shadow: 0 2px 12px rgba(0, 0, 0, 0.06);
            --shadow-hover: 0 12px 24px rgba(0, 0, 0, 0.12);
        }

        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background: #f8f8f8;
            color: #111;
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
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .logout-btn:hover {
            background: #555;
        }

        .container {
            max-width: 1400px;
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

        .products-table {
            background: var(--white);
            border-radius: 20px;
            border: 1px solid var(--border);
            overflow-x: auto;
        }

        .products-table table {
            width: 100%;
            border-collapse: collapse;
            min-width: 800px;
        }

        .products-table th {
            background: #f5f5f5;
            padding: 14px 16px;
            text-align: left;
            font-size: 13px;
            font-weight: 600;
            border-bottom: 1px solid var(--border);
        }

        .products-table td {
            padding: 14px 16px;
            border-bottom: 1px solid var(--border);
            font-size: 14px;
            vertical-align: middle;
        }

        .products-table tr:hover {
            background: #fafafa;
        }

        .product-image {
            width: 60px;
            height: 60px;
            object-fit: cover;
            border-radius: 12px;
            background: #f0f0f0;
        }

        .no-image {
            width: 60px;
            height: 60px;
            background: #f0f0f0;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #999;
            font-size: 20px;
        }

        .category-badge {
            background: #f0f0f0;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 12px;
            display: inline-block;
        }

        .price {
            font-weight: 700;
            color: #000;
        }

        .actions {
            display: flex;
            gap: 8px;
        }

        .btn-edit {
            background: #f0f0f0;
            color: #000;
            padding: 6px 14px;
            border-radius: 30px;
            text-decoration: none;
            font-size: 12px;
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
            padding: 6px 14px;
            border-radius: 30px;
            text-decoration: none;
            font-size: 12px;
            display: inline-flex;
            align-items: center;
            gap: 5px;
            transition: 0.2s;
        }

        .btn-delete:hover {
            background: #fdd;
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
        }
    </style>
</head>
<body>
    <div class="admin-header">
        <h1><i class="fas fa-fire"></i> DJIGAR Admin Panel</h1>
        <div class="admin-nav">
            <a href="../index.php" class="nav-link"><i class="fas fa-shopping-bag"></i> Заказы</a>
            <a href="../categories/categories_index.php" class="nav-link"><i class="fas fa-tags"></i> Категории</a>
            <a href="products_index.php" class="nav-link active"><i class="fas fa-box"></i> Товары</a>
            <a href="../logout.php" class="logout-btn"><i class="fas fa-sign-out-alt"></i> Выход</a>
        </div>
    </div>

    <div class="container">
        <div class="section-header">
            <div class="section-title">
                <i class="fas fa-box"></i> Управление товарами
            </div>
            <a href="products_create.php" class="btn-add">
                <i class="fas fa-plus-circle"></i> Добавить товар
            </a>
        </div>

        <?php if (empty($products)): ?>
            <div class="empty-state">
                <i class="fas fa-box-open"></i>
                <p>Товары не найдены</p>
                <p style="font-size: 13px; margin-top: 8px;">Нажмите "Добавить товар" чтобы создать первый товар</p>
            </div>
        <?php else: ?>
            <div class="products-table">
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Изображение</th>
                            <th>Название</th>
                            <th>Категория</th>
                            <th>Цена</th>
                            <th>Дата</th>
                            <th>Действия</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($products as $product): ?>
                            <tr>
                                <td><?php echo $product['id']; ?></td>
                                <td>
                                    <?php if ($product['image'] && file_exists('../uploads/products/' . $product['image'])): ?>
                                        <img src="../uploads/products/<?php echo htmlspecialchars($product['image']); ?>" class="product-image" alt="<?php echo htmlspecialchars($product['name']); ?>">
                                    <?php else: ?>
                                        <div class="no-image"><i class="fas fa-image"></i></div>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <strong><?php echo htmlspecialchars($product['name']); ?></strong><br>
                                    <small style="color: #888;"><?php echo htmlspecialchars(substr($product['description'], 0, 50)) . (strlen($product['description']) > 50 ? '...' : ''); ?></small>
                                </td>
                                <td>
                                    <span class="category-badge">
                                        <i class="fas fa-tag"></i> <?php echo htmlspecialchars($product['category_name'] ?? 'Без категории'); ?>
                                    </span>
                                </td>
                                <td class="price"><?php echo number_format($product['price'], 0, '', ' '); ?> сум</td>
                                <td><small><?php echo date('d.m.Y', strtotime($product['created_at'])); ?></small></td>
                                <td class="actions">
                                    <a href="products_edit.php?id=<?php echo $product['id']; ?>" class="btn-edit">
                                        <i class="fas fa-edit"></i> Изменить
                                    </a>
                                    <a href="products_delete.php?id=<?php echo $product['id']; ?>" class="btn-delete" 
                                       onclick="return confirm('Вы уверены, что хотите удалить товар «<?php echo htmlspecialchars($product['name']); ?>»?')">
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

    <script>
        <?php if (isset($_GET['success'])): ?>
            alert('✓ Операция выполнена успешно!');
        <?php elseif (isset($_GET['deleted'])): ?>
            alert('✓ Товар удален');
        <?php endif; ?>
    </script>
</body>
</html>