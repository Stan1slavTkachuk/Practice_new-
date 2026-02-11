<?php
require 'db.php';
header('Content-Type: application/json');

$data = json_decode(file_get_contents('php://input'), true);

$action = $data['action'] ?? '';
$id = $data['id'] ?? 0;
$username = $data['username'] ?? '';

if (!$id || !$action) {
    echo json_encode(['success' => false, 'message' => 'Немає ID або дії']);
    exit;
}

try {
    // Знаходимо ID юзера
    $userId = null;
    if ($username) {
        $stmt = $pdo->prepare("SELECT id FROM users WHERE username = ?");
        $stmt->execute([$username]);
        $userRow = $stmt->fetch();
        $userId = $userRow ? $userRow['id'] : null;
    }

    // Виконуємо дію
    if ($action === 'take') {
        $sql = "UPDATE tickets SET status = 'work', assigned_to = ? WHERE id = ?";
        $pdo->prepare($sql)->execute([$userId, $id]);

        // Запис в історію
        $h = $pdo->prepare("INSERT INTO history (ticket_id, user_id, action_type) VALUES (?, ?, 'take')");
        $h->execute([$id, $userId]);
    }

    elseif ($action === 'release') {
        $sql = "UPDATE tickets SET status = 'new', assigned_to = NULL WHERE id = ?";
        $pdo->prepare($sql)->execute([$id]);

        // Запис в історію
        $h = $pdo->prepare("INSERT INTO history (ticket_id, user_id, action_type) VALUES (?, ?, 'release')");
        $h->execute([$id, $userId]);
    }

    elseif ($action === 'delete') {
        // Спочатку запишемо в історію, що заявку видалили (поки вона ще є, або просто збережемо ID)
        $h = $pdo->prepare("INSERT INTO history (ticket_id, user_id, action_type, comment) VALUES (?, ?, 'delete', 'Заявку видалено')");
        $h->execute([$id, $userId]);

        // Потім видаляємо саму заявку
        $sql = "DELETE FROM tickets WHERE id = ?";
        $pdo->prepare($sql)->execute([$id]);
    }

    echo json_encode(['success' => true]);

} catch (PDOException $e) {
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
?>