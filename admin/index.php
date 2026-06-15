<?php
session_start();

// Login tekshirish
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: login.php');
    exit;
}

// Buyurtmalarni o'qish
$orders_file = 'orders.json';
$orders = [];

if (file_exists($orders_file)) {
    $json_content = file_get_contents($orders_file);
    $orders = json_decode($json_content, true);
    if (!is_array($orders)) {
        $orders = [];
    }
}

// Yangidan eskiroqqa tartiblash
$orders = array_reverse($orders);

// ✅ DATABASE ULANISH (TO‘G‘RILANGAN)
$host = 'sql200.infinityfree.com';
$dbname = 'if0_40490056_premium';
$username = 'if0_40490056';
$password = 'iwKuaAmnFc9R2m'; // ❗ space olib tashlandi

$products_count = 0;
$categories_count = 0;

try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8",
        $username,
        $password
    );
    
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Products soni
    $stmt = $pdo->query("SELECT COUNT(*) as count FROM products");
    $products_count = $stmt->fetch(PDO::FETCH_ASSOC)['count'];

    // Categories soni
    $stmt = $pdo->query("SELECT COUNT(*) as count FROM categories");
    $categories_count = $stmt->fetch(PDO::FETCH_ASSOC)['count'];

} catch(PDOException $e) {
    // Xatolikni ko‘rish uchun (testda yoqib qo‘y)
    // echo $e->getMessage();

    $products_count = 0;
    $categories_count = 0;
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes, viewport-fit=cover">
    <title>Djigar Admin | Панель управления</title>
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

        .admin-stats {
            display: flex;
            gap: 16px;
            align-items: center;
            flex-wrap: wrap;
        }

        .stat-badge {
            background: #222;
            padding: 6px 14px;
            border-radius: 40px;
            font-size: 13px;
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
            max-width: 1400px;
            margin: 0 auto;
            padding: 24px;
        }

        /* Dashboard Cards */
        .dashboard-cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 32px;
        }

        .dashboard-card {
            background: var(--white);
            border-radius: 20px;
            padding: 20px;
            border: 1px solid var(--border);
            transition: 0.2s;
            display: flex;
            align-items: center;
            gap: 16px;
        }

        .dashboard-card:hover {
            transform: translateY(-3px);
            box-shadow: var(--shadow-hover);
        }

        .card-icon {
            width: 55px;
            height: 55px;
            background: #f0f0f0;
            border-radius: 18px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            color: #000;
        }

        .card-info h3 {
            font-size: 13px;
            font-weight: 500;
            color: #666;
            margin-bottom: 5px;
        }

        .card-info .number {
            font-size: 28px;
            font-weight: 700;
            color: #000;
        }

        .card-info .link {
            font-size: 12px;
            color: #888;
            margin-top: 5px;
        }

        .card-info .link a {
            color: #000;
            text-decoration: none;
        }

        .card-info .link a:hover {
            text-decoration: underline;
        }

        .section-title {
            font-size: 22px;
            font-weight: 700;
            margin-bottom: 20px;
            color: #000;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .orders-grid {
            display: flex;
            flex-direction: column;
            gap: 20px;
        }

        .order-card {
            background: var(--white);
            border-radius: 20px;
            border: 1px solid var(--border);
            overflow: hidden;
            transition: 0.2s;
        }

        .order-card:hover {
            box-shadow: var(--shadow-hover);
        }

        .order-header {
            background: #f5f5f5;
            padding: 16px 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
            border-bottom: 1px solid var(--border);
        }

        .order-id {
            font-weight: 700;
            font-size: 14px;
            color: #000;
        }

        .order-date {
            font-size: 12px;
            color: var(--text-light);
        }

        .order-status {
            background: #2ecc71;
            color: white;
            padding: 4px 12px;
            border-radius: 30px;
            font-size: 11px;
            font-weight: 600;
        }

        .order-body {
            padding: 20px;
        }

        .customer-info {
            background: #fafafa;
            padding: 14px;
            border-radius: 14px;
            margin-bottom: 16px;
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
        }

        .customer-info-item {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 13px;
        }

        .customer-info-item i {
            width: 20px;
            color: #000;
        }

        .location-link {
            color: #000;
            text-decoration: none;
            border-bottom: 1px dashed #999;
        }

        .location-link:hover {
            color: #333;
        }

        .items-list {
            margin-top: 12px;
        }

        .items-title {
            font-size: 13px;
            font-weight: 600;
            margin-bottom: 10px;
        }

        .item-row {
            display: flex;
            justify-content: space-between;
            padding: 8px 0;
            border-bottom: 1px solid #f0f0f0;
            font-size: 13px;
        }

        .item-name {
            font-weight: 500;
        }

        .item-total {
            font-weight: 600;
        }

        .order-total {
            margin-top: 14px;
            padding-top: 12px;
            border-top: 1px solid var(--border);
            text-align: right;
            font-size: 16px;
            font-weight: 700;
        }

        .empty-orders {
            text-align: center;
            padding: 60px 20px;
            background: var(--white);
            border-radius: 20px;
            border: 1px solid var(--border);
        }

        .empty-orders i {
            font-size: 48px;
            color: #ccc;
            margin-bottom: 16px;
        }

        .refresh-btn {
            background: #000;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 40px;
            cursor: pointer;
            font-size: 13px;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        @media (max-width: 768px) {
            .container {
                padding: 16px;
            }
            .admin-header {
                flex-direction: column;
                text-align: center;
            }
            .customer-info {
                flex-direction: column;
                gap: 8px;
            }
            .order-header {
                flex-direction: column;
                align-items: flex-start;
            }
            .dashboard-cards {
                grid-template-columns: 1fr;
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
            <a href="./index.php" class="nav-link active">
                <i class="fas fa-chart-line"></i> Главная
            </a>
            <a href="./categories/categories_index.php" class="nav-link">
                <i class="fas fa-tags"></i> Категории
            </a>
            <a href="./products/products_index.php" class="nav-link">
                <i class="fas fa-box"></i> Товары
            </a>
            <a href="./logout.php" class="logout-btn">
                <i class="fas fa-sign-out-alt"></i> Выход
            </a>
        </div>
    </div>

    <div class="container">
        <!-- Dashboard Cards -->
        <div class="dashboard-cards">
            <div class="dashboard-card">
                <div class="card-icon">
                    <i class="fas fa-shopping-bag"></i>
                </div>
                <div class="card-info">
                    <h3>Всего заказов</h3>
                    <div class="number"><?php echo count($orders); ?></div>
                    <div class="link"><a href="admin_orders.php">Подробнее →</a></div>
                </div>
            </div>

            <div class="dashboard-card">
                <div class="card-icon">
                    <i class="fas fa-box"></i>
                </div>
                <div class="card-info">
                    <h3>Товары</h3>
                    <div class="number"><?php echo $products_count; ?></div>
                    <div class="link"><a href="products/products_index.php">Управлять →</a></div>
                </div>
            </div>

            <div class="dashboard-card">
                <div class="card-icon">
                    <i class="fas fa-tags"></i>
                </div>
                <div class="card-info">
                    <h3>Категории</h3>
                    <div class="number"><?php echo $categories_count; ?></div>
                    <div class="link"><a href="categories/categories_index.php">Управлять →</a></div>
                </div>
            </div>

            <div class="dashboard-card">
                <div class="card-icon">
                    <i class="fas fa-users"></i>
                </div>
                <div class="card-info">
                    <h3>Администратор</h3>
                    <div class="number" style="font-size: 16px;">djigarshashlik</div>
                    <div class="link"><a href="logout.php">Выйти →</a></div>
                </div>
            </div>
        </div>

        <div class="section-title">
            <i class="fas fa-list-ul"></i> Последние заказы
        </div>

        <?php if (empty($orders)): ?>
            <div class="empty-orders">
                <i class="fas fa-inbox"></i>
                <p>Пока нет заказов</p>
                <p style="font-size: 13px; margin-top: 8px;">Заказы будут появляться здесь после отправки из Telegram</p>
            </div>
        <?php else: ?>
            <div class="orders-grid">
                <?php 
                // Faqat oxirgi 5 ta zakazni ko'rsatish
                $recent_orders = array_slice($orders, 0, 5);
                foreach ($recent_orders as $order): 
                ?>
                    <div class="order-card">
                        <div class="order-header">
                            <div>
                                <span class="order-id">
                                    <i class="fas fa-hashtag"></i> <?php echo htmlspecialchars($order['order_id'] ?? 'N/A'); ?>
                                </span>
                                <span class="order-date" style="margin-left: 12px;">
                                    <i class="far fa-calendar-alt"></i> <?php echo htmlspecialchars($order['date'] ?? '—'); ?>
                                </span>
                            </div>
                            <div class="order-status">
                                <i class="fas fa-check-circle"></i> Новый
                            </div>
                        </div>
                        <div class="order-body">
                            <div class="customer-info">
                                <div class="customer-info-item">
                                    <i class="fas fa-user"></i>
                                    <span><?php echo htmlspecialchars($order['customer']['name'] ?? '—'); ?></span>
                                </div>
                                <div class="customer-info-item">
                                    <i class="fas fa-phone"></i>
                                    <span><?php echo htmlspecialchars($order['customer']['phone'] ?? '—'); ?></span>
                                </div>
                                <div class="customer-info-item">
                                    <i class="fas fa-map-marker-alt"></i>
                                    <?php if (!empty($order['location']['link'])): ?>
                                        <a href="<?php echo htmlspecialchars($order['location']['link']); ?>" target="_blank" class="location-link">
                                            <i class="fas fa-external-link-alt"></i> Посмотреть на карте
                                        </a>
                                    <?php else: ?>
                                        <span><?php echo htmlspecialchars($order['location']['address'] ?? 'Не указан'); ?></span>
                                    <?php endif; ?>
                                </div>
                            </div>

                            <div class="items-list">
                                <div class="items-title">
                                    <i class="fas fa-shopping-basket"></i> Состав заказа:
                                </div>
                                <?php if (!empty($order['items'])): ?>
                                    <?php foreach ($order['items'] as $item): ?>
                                        <div class="item-row">
                                            <span class="item-name">• <?php echo htmlspecialchars($item['name']); ?> x<?php echo $item['quantity']; ?></span>
                                            <span class="item-total"><?php echo number_format($item['total'], 0, '', ' '); ?> сум</span>
                                        </div>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <div style="font-size: 13px; color: #888;">—</div>
                                <?php endif; ?>
                            </div>

                            <div class="order-total">
                                Итого: <span style="color: #000;"><?php echo number_format($order['total'] ?? 0, 0, '', ' '); ?> сум</span>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
                
                <?php if (count($orders) > 5): ?>
                    <div style="text-align: center; margin-top: 10px;">
                        <a href="admin_orders.php" style="color: #000; text-decoration: none; font-size: 14px;">
                            <i class="fas fa-arrow-right"></i> Показать все заказы (<?php echo count($orders); ?>)
                        </a>
                    </div>
                <?php endif; ?>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>