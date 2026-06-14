<?php
// DATABASE CONFIGURATION 

define('DB_HOST', 'localhost');
define('DB_NAME', 'athlex_db');
define('DB_USER', 'root');       
define('DB_PASS', '');          
define('DB_CHARSET', 'utf8mb4');

// --PDO CONNECTION 
function getDB(): PDO {
    static $pdo = null;
    if ($pdo === null) {
        $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET;
        $options = [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ];
        try {
            $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
        } catch (PDOException $e) {
            http_response_code(500);
            
            header('Content-Type: application/json');
            die(json_encode(['success' => false, 'error' => 'Database connection failed.']));
        }
    }
    return $pdo;
}

// --SESSION HELPER 
function startSession(): void {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
}

// JSON RESPONSE HELPER
function jsonResponse(array $data, int $code = 200): void {
    http_response_code($code);
    header('Content-Type: application/json');
    header('X-Content-Type-Options: nosniff');
    echo json_encode($data);
    exit;
}


function getCurrentUser(): ?array {
    startSession();
    return $_SESSION['user'] ?? null;
}
