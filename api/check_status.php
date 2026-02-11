<?php
require 'db.php';
header('Content-Type: application/json');

$id = $_GET['id'] ?? '';

// Перевірка, чи введено число
if (!is_numeric($id)) {
    echo json_encode(['found' => false]);
    exit;
}

try {
    $stmt = $pdo->prepare("SELECT * FROM tickets WHERE id = ?");
    $stmt->execute([$id]);
    $ticket = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($ticket) {
        // Якщо знайшли — віддаємо дані
        echo json_encode(['found' => true, 'data' => $ticket]);
    } else {
        // Якщо не знайшли
        echo json_encode(['found' => false]);
    }
} catch (Exception $e) {
    echo json_encode(['found' => false, 'error' => $e->getMessage()]);
}
?>