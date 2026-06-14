<?php


require_once __DIR__ . '/db.php';
startSession();

$action = $_GET['action'] ?? '';

switch ($action) {

    case 'login':
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            jsonResponse(['success' => false, 'error' => 'POST required'], 405);
        }

        $body  = json_decode(file_get_contents('php://input'), true) ?? [];
        $email = trim($body['email'] ?? '');
        $pass  = $body['password'] ?? '';

        if (!$email || !$pass) {
            jsonResponse(['success' => false, 'error' => 'Email and password are required.'], 400);
        }

        $db   = getDB();
        $stmt = $db->prepare("SELECT * FROM users WHERE email = ? LIMIT 1");
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if (!$user || $user['password'] !== $pass) {
            jsonResponse(['success' => false, 'error' => 'Invalid email or password.'], 401);
        }

        $safe = [
            'id'     => $user['id'],
            'name'   => $user['name'],
            'email'  => $user['email'],
            'role'   => $user['role'],
            'joined' => $user['joined'],
        ];
        $_SESSION['user'] = $safe;
        session_regenerate_id(true);

        jsonResponse(['success' => true, 'user' => $safe]);
        break;

    case 'register':
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            jsonResponse(['success' => false, 'error' => 'POST required'], 405);
        }

        $body    = json_decode(file_get_contents('php://input'), true) ?? [];
        $name    = trim($body['name'] ?? '');
        $email   = trim($body['email'] ?? '');
        $pass    = $body['password'] ?? '';
        $confirm = $body['confirm'] ?? '';

        if (!$name || !$email || !$pass) {
            jsonResponse(['success' => false, 'error' => 'All fields are required.'], 400);
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            jsonResponse(['success' => false, 'error' => 'Invalid email address.'], 400);
        }
        if (strlen($pass) < 6) {
            jsonResponse(['success' => false, 'error' => 'Password must be at least 6 characters.'], 400);
        }
        if ($pass !== $confirm) {
            jsonResponse(['success' => false, 'error' => 'Passwords do not match.'], 400);
        }

        $db = getDB();

        $check = $db->prepare("SELECT id FROM users WHERE email = ? LIMIT 1");
        $check->execute([$email]);
        if ($check->fetch()) {
            jsonResponse(['success' => false, 'error' => 'Email already registered. Please login instead.'], 409);
        }

        $ins = $db->prepare("INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, 'user')");
        $ins->execute([$name, $email, $pass]);
        $newId = $db->lastInsertId();

        $safe = [
            'id'     => (int)$newId,
            'name'   => $name,
            'email'  => $email,
            'role'   => 'user',
            'joined' => date('Y-m-d H:i:s'),
        ];
        $_SESSION['user'] = $safe;
        session_regenerate_id(true);

        jsonResponse(['success' => true, 'user' => $safe], 201);
        break;

    case 'logout':
        $_SESSION = [];
        session_destroy();
        jsonResponse(['success' => true, 'message' => 'Logged out.']);
        break;

    case 'me':
        $user = getCurrentUser();
        if ($user) {
            jsonResponse(['success' => true, 'user' => $user]);
        } else {
            jsonResponse(['success' => false, 'error' => 'Not logged in.'], 401);
        }
        break;

    default:
        jsonResponse(['success' => false, 'error' => 'Unknown action.'], 400);
}
