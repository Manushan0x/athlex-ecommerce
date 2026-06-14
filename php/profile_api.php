<?php


require_once __DIR__ . '/db.php';
startSession();

$user = getCurrentUser();
if (!$user) {
    jsonResponse(['success' => false, 'error' => 'Login required.'], 401);
}

$method = $_SERVER['REQUEST_METHOD'];
$action = $_GET['action'] ?? '';
$db     = getDB();

switch ($method) {
    case 'GET':
        $stmt = $db->prepare("SELECT id, name, email, role, joined FROM users WHERE id = ?");
        $stmt->execute([$user['id']]);
        $row = $stmt->fetch();
        if (!$row) jsonResponse(['success' => false, 'error' => 'User not found.'], 404);
        jsonResponse(['success' => true, 'user' => $row]);
        break;

    case 'PUT':
        $body = json_decode(file_get_contents('php://input'), true) ?? [];

        if ($action === 'password') {
            // Change password
            $current = $body['current'] ?? '';
            $newPass = $body['new']     ?? '';
            $confirm = $body['confirm'] ?? '';

            if (!$current || !$newPass) {
                jsonResponse(['success' => false, 'error' => 'All fields required.'], 400);
            }
            if (strlen($newPass) < 6) {
                jsonResponse(['success' => false, 'error' => 'New password must be at least 6 characters.'], 400);
            }
            if ($newPass !== $confirm) {
                jsonResponse(['success' => false, 'error' => 'Passwords do not match.'], 400);
            }

            $stmt = $db->prepare("SELECT password FROM users WHERE id = ?");
            $stmt->execute([$user['id']]);
            $row = $stmt->fetch();

            if ($row['password'] !== $current) {
                jsonResponse(['success' => false, 'error' => 'Current password is incorrect.'], 400);
            }

            $db->prepare("UPDATE users SET password = ? WHERE id = ?")->execute([$newPass, $user['id']]);
            jsonResponse(['success' => true, 'message' => 'Password updated.']);
        } else {
            // Update profile
            $name  = trim($body['name']  ?? '');
            $email = trim($body['email'] ?? '');

            if (!$name || !$email) {
                jsonResponse(['success' => false, 'error' => 'Name and email required.'], 400);
            }
            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                jsonResponse(['success' => false, 'error' => 'Invalid email.'], 400);
            }

            // Check email 
            $check = $db->prepare("SELECT id FROM users WHERE email = ? AND id != ?");
            $check->execute([$email, $user['id']]);
            if ($check->fetch()) {
                jsonResponse(['success' => false, 'error' => 'Email already in use.'], 409);
            }

            $db->prepare("UPDATE users SET name = ?, email = ? WHERE id = ?")->execute([$name, $email, $user['id']]);

            // Update session
            $_SESSION['user']['name']  = $name;
            $_SESSION['user']['email'] = $email;

            jsonResponse(['success' => true, 'user' => $_SESSION['user']]);
        }
        break;

    default:
        jsonResponse(['success' => false, 'error' => 'Method not allowed.'], 405);
}
