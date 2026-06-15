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

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id > 0) {
    // Rasm nomini olish
    $stmt = $pdo->prepare("SELECT image FROM products WHERE id = :id");
    $stmt->execute([':id' => $id]);
    $product = $stmt->fetch(PDO::FETCH_ASSOC);
    
    // Rasmni o'chirish
    if ($product && $product['image']) {
        $image_path = '../uploads/products/' . $product['image'];
        if (file_exists($image_path)) {
            unlink($image_path);
        }
    }
    
    // Mahsulotni o'chirish
    try {
        $stmt = $pdo->prepare("DELETE FROM products WHERE id = :id");
        $stmt->execute([':id' => $id]);
        header('Location: products_index.php?deleted=1');
        exit;
    } catch(PDOException $e) {
        header('Location: products_index.php?error=1');
        exit;
    }
}

header('Location: products_index.php');
exit;
?>