<?php
header('Content-Type: application/json');

$phone = $_POST['phone'] ?? '';

if (empty($phone)) {
    echo json_encode(['exists' => false]);
    exit;
}

// Telefon raqam tekshiruvi olib tashlandi — har doim mavjud deb hisoblanadi
echo json_encode(['exists' => true]);
?>