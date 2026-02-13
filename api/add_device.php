<?php
require 'db.php';
header('Content-Type: application/json');

$data = json_decode(file_get_contents('php://input'), true);

$type = $data['type'] ?? '';
$inv = $data['inv'] ?? '';
$location = $data['location'] ?? '';
$specs = $data['specs'] ?? '';

if (!$type || !$inv || !$location) {
    echo json_encode(['success' => false, 'message' => 'Заповніть обовʼязкові поля']);
    exit;
}

try {
    $sql = "INSERT INTO devices (type, inv_num, location, specs) VALUES (?, ?, ?, ?)";
    $pdo->prepare($sql)->execute([$type, $inv, $location, $specs]);

    echo json_encode(['success' => true]);
} catch (PDOException $e) {
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
?>