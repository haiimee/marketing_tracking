<?php
define('DB_HOST', 'sql100.infinityfree.com');
define('DB_NAME', 'if0_41606036_olshco_v2');
define('DB_USER', 'if0_41606036');
define('DB_PASS', 'zdk5aNkplzuU');

define('UPLOAD_DIR', __DIR__ . '/../uploads/');
define('UPLOAD_URL', 'uploads/');

function getDB() {
    static $pdo = null;

    if ($pdo === null) {
        try {
            $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4";

            $pdo = new PDO($dsn, DB_USER, DB_PASS, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
            ]);

        } catch (PDOException $e) {
            die(json_encode([
                'success' => false,
                'message' => 'DB Error: ' . $e->getMessage()
            ]));
        }
    }

    return $pdo;
}

function requireAuth() {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    if (empty($_SESSION['user_id'])) {
        http_response_code(401);
        die(json_encode([
            'success' => false,
            'message' => 'Unauthorized'
        ]));
    }
}

function requireAdmin() {
    requireAuth();

    if ($_SESSION['role'] !== 'admin') {
        http_response_code(403);
        die(json_encode([
            'success' => false,
            'message' => 'Admin access required'
        ]));
    }
}

function logActivity($userId, $userName, $action, $module = 'general') {
    try {
        $ip = $_SERVER['REMOTE_ADDR'] ?? '127.0.0.1';

        getDB()->prepare("
            INSERT INTO activity_logs (user_id, user_name, action, ip_address, module)
            VALUES (?, ?, ?, ?, ?)
        ")->execute([$userId, $userName, $action, $ip, $module]);

    } catch (Exception $e) {
        // silent error
    }
}

function addNotification($userId, $type, $title, $message) {
    try {
        getDB()->prepare("
            INSERT INTO notifications (user_id, type, title, message)
            VALUES (?, ?, ?, ?)
        ")->execute([$userId, $type, $title, $message]);

    } catch (Exception $e) {
        // silent error
    }
}

function jsonResponse($data, $code = 200) {
    http_response_code($code);
    header('Content-Type: application/json');
    echo json_encode($data);
    exit;
}

function getClientIP() {
    return $_SERVER['HTTP_X_FORWARDED_FOR'] 
        ?? $_SERVER['REMOTE_ADDR'] 
        ?? '127.0.0.1';
}
?>
