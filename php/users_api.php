<?php


require_once __DIR__ . '/db.php';
startSession();

$user = getCurrentUser();
if (!$user || $user['role'] !== 'admin') {
    jsonResponse(['success' => false, 'error' => 'Admin access required.'], 403);
}

$db   = getDB();
$rows = $db->query("SELECT id, name, email, role, joined FROM users ORDER BY joined DESC")->fetchAll();

jsonResponse([
    'success' => true,
    'users'   => array_map(fn($r) => [
        'id'     => (int)$r['id'],
        'name'   => $r['name'],
        'email'  => $r['email'],
        'role'   => $r['role'],
        'joined' => $r['joined'],
    ], $rows),
]);
