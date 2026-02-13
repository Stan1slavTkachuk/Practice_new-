<?php
require 'db.php';
header('Content-Type: application/json');

try {
    // JOIN tickets -> щоб взяти опис проблеми (t.description)
    // JOIN users -> щоб взяти ім'я (u.username)
    $sql = "
        SELECT 
            h.id, 
            h.ticket_id, 
            h.action_type, 
            h.comment, 
            h.created_at,
            u.username,
            t.description as ticket_desc
        FROM history h
        LEFT JOIN users u ON h.user_id = u.id
        LEFT JOIN tickets t ON h.ticket_id = t.id
        ORDER BY h.created_at DESC
    ";

    $stmt = $pdo->query($sql);
    $history = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode($history);
} catch (PDOException $e) {
    echo json_encode(['error' => $e->getMessage()]);
}
?>