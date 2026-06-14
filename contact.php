<?php
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Allow-Headers: Content-Type");

require_once __DIR__ . '/db.php';


if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    jsonResponse(['success' => false, 'message' => 'Method not allowed.'], 405);
}


$input = json_decode(file_get_contents("php://input"), true);

if (!$input) {
    jsonResponse(['success' => false, 'message' => 'Invalid request body.'], 400);
}


$name           = trim($input['name']           ?? '');
$favorite_sport = trim($input['favorite_sport'] ?? '');
$email          = trim($input['email']          ?? '');
$phone          = trim($input['phone']          ?? '');
$subject        = trim($input['subject']        ?? '');
$message        = trim($input['message']        ?? '');


if (!$name || !$email || !$message) {
    jsonResponse(['success' => false, 'message' => 'Name, email, and message are required.'], 422);
}


if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    jsonResponse(['success' => false, 'message' => 'Invalid email address.'], 422);
}


try {
    $pdo = getDB();

    $stmt = $pdo->prepare("
        INSERT INTO contacts (name, favorite_sport, email, phone, subject, message)
        VALUES (:name, :favorite_sport, :email, :phone, :subject, :message)
    ");

    $stmt->execute([
        ':name'           => $name,
        ':favorite_sport' => $favorite_sport,
        ':email'          => $email,
        ':phone'          => $phone,
        ':subject'        => $subject,
        ':message'        => $message,
    ]);

    jsonResponse(['success' => true, 'message' => 'Contact message saved successfully.']);

} catch (PDOException $e) {
    jsonResponse(['success' => false, 'message' => 'Database error. Please try again.'], 500);
}
