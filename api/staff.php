<?php
require 'db.php';
header('Content-Type: application/json');

$method = $_SERVER['REQUEST_METHOD'];

// GET: Отримати список всіх користувачів
if ($method === 'GET') {
    try {
        // Ми додаємо перевірку, чи існують колонки, або просто беремо ті, що точно є
        $stmt = $pdo->query("SELECT id, username, role FROM users ORDER BY id ASC");
        echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
    } catch (Exception $e) {
        echo json_encode(['error' => $e->getMessage()]);
    }
    exit;
}

// POST: Додати, Редагувати або Видалити
$data = json_decode(file_get_contents('php://input'), true);
$action = $data['action'] ?? '';

try {
    if ($action === 'add') {
        $username = $data['username'] ?? '';
        $password = $data['password'] ?? '';
        $role = $data['role'] ?? 2;

        if (!$username || !$password) {
            echo json_encode(['success' => false, 'message' => 'Логін та пароль обовʼязкові']);
            exit;
        }

        // Перевірка чи існує такий логін
        $check = $pdo->prepare("SELECT id FROM users WHERE username = ?");
        $check->execute([$username]);
        if ($check->fetch()) {
            echo json_encode(['success' => false, 'message' => 'Такий логін вже існує']);
            exit;
        }

        // ВАЖЛИВО: ми прибрали 'name', якщо ти його ще не додав у БД
        $sql = "INSERT INTO users (username, password, role) VALUES (?, ?, ?)";
        $pdo->prepare($sql)->execute([$username, $password, $role]);
        // Примітка: я прибрав password_hash, якщо ти використовуєш прості паролі для тестів,
        // але для захисту краще повернути його назад.

        echo json_encode(['success' => true]);
    }

    elseif ($action === 'update') {
        $id = $data['id'];
        $role = $data['role'];

        if (!empty($data['password'])) {
            $sql = "UPDATE users SET role = ?, password = ? WHERE id = ?";
            $pdo->prepare($sql)->execute([$role, $data['password'], $id]);
        } else {
            $sql = "UPDATE users SET role = ? WHERE id = ?";
            $pdo->prepare($sql)->execute([$role, $id]);
        }
        echo json_encode(['success' => true]);
    }

    elseif ($action === 'delete') {
        $id = $data['id'];
        $sql = "DELETE FROM users WHERE id = ?";
        $pdo->prepare($sql)->execute([$id]);
        echo json_encode(['success' => true]);
    }

} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
?>