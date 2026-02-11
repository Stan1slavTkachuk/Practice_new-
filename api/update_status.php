<?php
require 'db.php';
header('Content-Type: application/json');

$data = json_decode(file_get_contents('php://input'), true);

$id = $data['id'] ?? 0;
$status = $data['status'] ?? '';
$comment = $data['comment'] ?? '';
$username = $data['username'] ?? '';

if (!$id || !$status) {
    echo json_encode(['success' => false, 'message' => 'Missing ID or Status']);
    exit;
}

try {
    // 1. Оновлюємо статус у таблиці заявок
    $sql = "UPDATE tickets SET status = ? WHERE id = ?";
    $pdo->prepare($sql)->execute([$status, $id]);

    // 2. Отримуємо ID користувача
    $stmt = $pdo->prepare("SELECT id FROM users WHERE username = ?");
    $stmt->execute([$username]);
    $u = $stmt->fetch();
    $uid = $u['id'] ?? null;

    // 3. ЗАПИС В ІСТОРІЮ
    // Формуємо action_type як "status:назва_статусу" (наприклад status:done)
    // Це потрібно для твоєї функції translateAction в JS
    $actionCode = 'status:' . $status;

    // Записуємо в історію ЗАВЖДИ, навіть якщо коментар порожній
    $sqlHist = "INSERT INTO history (ticket_id, user_id, action_type, comment) VALUES (?, ?, ?, ?)";
    $pdo->prepare($sqlHist)->execute([$id, $uid, $actionCode, $comment]);

    echo json_encode(['success' => true]);
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
?>