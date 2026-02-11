<?php
require 'db.php';
header('Content-Type: application/json');

$data = json_decode(file_get_contents('php://input'), true);
$login = $data['login'] ?? '';
$password = $data['password'] ?? '';

if (!$login || !$password) {
    echo json_encode(['success' => false, 'message' => 'Введіть логін та пароль']);
    exit;
}

try {
    // 1. Шукаємо користувача за логіном
    $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
    $stmt->execute([$login]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    // 2. Перевіряємо, чи існує користувач
    if (!$user) {
        echo json_encode(['success' => false, 'message' => 'Користувача не знайдено']);
        exit;
    }

    // 3. Перевірка пароля (ХЕШОВАНА)
    // Якщо ти в staff.php використовуєш password_hash, то тут МАЄ БУТИ password_verify
    if (password_verify($password, $user['password'])) {

        // Формуємо дані для сесії (фронтенду)
        $userData = [
            'id' => $user['id'],
            'username' => $user['username'],
            'name' => $user['name'] ?? $user['username'], // Беремо ім'я або логін
            'role' => $user['role']
        ];

        echo json_encode([
            'success' => true,
            'user' => $userData
        ]);
    } else {
        // Якщо password_verify не спрацював, можливо пароль у базі - звичайний текст?
        // Для тесту можна спробувати пряме порівняння, якщо ти ще не перевів усіх на хеші:
        if ($password === $user['password']) {
            echo json_encode([
                'success' => true,
                'user' => [
                    'id' => $user['id'],
                    'username' => $user['username'],
                    'role' => $user['role']
                ]
            ]);
            exit;
        }

        echo json_encode(['success' => false, 'message' => 'Невірний пароль']);
    }

} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
?>