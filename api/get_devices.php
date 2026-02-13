<?php
require 'db.php';
header('Content-Type: application/json');

try {
    // Отримуємо всі пристрої з нової таблиці devices
    $stmt = $pdo->query("SELECT * FROM devices ORDER BY id DESC");
    $devices = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode($devices);
} catch (PDOException $e) {
    echo json_encode(['error' => $e->getMessage()]);
}
?>