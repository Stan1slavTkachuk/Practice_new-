<?php
header('Content-Type: application/json');
require 'db.php';

$data = json_decode(file_get_contents('php://input'), true);

if (!$data) {
    echo json_encode(['success' => false, 'message' => 'Дані не отримані']);
    exit;
}

try {
    // 1. Створюємо заявку
    $stmt = $pdo->prepare("INSERT INTO tickets (full_name, phone, building, room, description) VALUES (?, ?, ?, ?, ?)");
    $stmt->execute([
        $data['fullName'],
        $data['phone'],
        $data['building'],
        $data['room'],
        $data['description']
    ]);

    $newId = $pdo->lastInsertId();

    // 2. ЗАПИСУЄМО В ІСТОРІЮ (user_id = NULL, бо створює гість)
    $hist = $pdo->prepare("INSERT INTO history (ticket_id, action_type, comment) VALUES (?, 'create', ?)");
    $hist->execute([$newId, 'Клієнт створив заявку']);

    echo json_encode(['success' => true, 'id' => $newId]);
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => 'Помилка БД: ' . $e->getMessage()]);
}
?>