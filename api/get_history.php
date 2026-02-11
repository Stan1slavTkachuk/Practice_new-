<?php
require 'db.php';
header('Content-Type: application/json');

try {
    // Ми беремо все з історії (h), ім'я юзера (u) і ОПИС ЗАЯВКИ (t.description)
    $sql = "SELECT h.*, u.username, t.description as ticket_desc 
            FROM history h
            LEFT JOIN users u ON h.user_id = u.id
            LEFT JOIN tickets t ON h.ticket_id = t.id
            ORDER BY h.created_at DESC";

    $stmt = $pdo->query($sql);
    $history = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode($history);
} catch (PDOException $e) {
    echo json_encode(['error' => $e->getMessage()]);
}
?>