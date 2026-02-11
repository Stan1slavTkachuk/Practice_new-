<?php
header('Content-Type: application/json');
require 'db.php';

// Тут можна додати перевірку сесії, чи користувач залогінений

try {
    // Обираємо всі заявки, сортуємо від нових до старих
    // Також підтягуємо ім'я виконавця (LEFT JOIN)
    $sql = "
        SELECT t.*, u.username as worker_name 
        FROM tickets t 
        LEFT JOIN users u ON t.assigned_to = u.id 
        ORDER BY t.created_at DESC
    ";

    $stmt = $pdo->query($sql);
    $tickets = $stmt->fetchAll();

    echo json_encode($tickets);
} catch (Exception $e) {
    echo json_encode(['error' => $e->getMessage()]);
}
?>