<?php
header('Content-Type: application/json');

$host = "sql200.infinityfree.com";
$username = "if0_40490056";
$password = "iwKuaAmnFc9R2m";
$dbname = "if0_40490056_premium";

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    echo json_encode(['success' => false, 'message' => 'Database connection failed']);
    exit;
}

$name = $_POST['name'] ?? '';
$surname = $_POST['surname'] ?? '';
$phone = $_POST['phone'] ?? '';

if (empty($name) || empty($surname) || empty($phone)) {
    echo json_encode(['success' => false, 'message' => 'All fields are required']);
    exit;
}

// Telefon raqam bo'yicha foydalanuvchini tekshirish
$stmt = $pdo->prepare("SELECT id, name, surname, phone_number FROM users WHERE phone_number = :phone");
$stmt->execute([':phone' => $phone]);
$existingUser = $stmt->fetch(PDO::FETCH_ASSOC);

if ($existingUser) {
    // Foydalanuvchi mavjud
    echo json_encode([
        'success' => true, 
        'user_id' => $existingUser['id'],
        'message' => 'Welcome back!'
    ]);
} else {
    // Yangi foydalanuvchi qo'shish
    $stmt = $pdo->prepare("INSERT INTO users (name, surname, phone_number) VALUES (:name, :surname, :phone)");
    $stmt->execute([
        ':name' => $name,
        ':surname' => $surname,
        ':phone' => $phone
    ]);
    
    $userId = $pdo->lastInsertId();
    
    echo json_encode([
        'success' => true,
        'user_id' => $userId,
        'message' => 'Registration successful!'
    ]);
}
?>