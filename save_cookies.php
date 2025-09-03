<?php
// Database configuration
$host = "sql101.byethost14.com";
$db   = "b14_38991357_user_cookies";
$user = "b14_38991357";
$pass = "sobb1243V!";
$charset = 'utf8mb4';

// PDO connection
$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
    $pdo = new PDO($dsn, $user, $pass, $options);
} catch (\PDOException $e) {
    http_response_code(500);
    echo json_encode(["success" => false, "error" => "Database connection failed"]);
    exit;
}

// Get raw input
$input = file_get_contents("php://input");
$data = json_decode($input, true);

// Validate JSON
if ($data === null) {
    http_response_code(400);
    echo json_encode(["success" => false, "error" => "Invalid JSON input"]);
    exit;
}

// Extract values
$name     = isset($data['name']) ? $data['name'] : 'unknown';
$value    = isset($data['value']) ? $data['value'] : '';
$user_ip  = $_SERVER['REMOTE_ADDR'];
$consent  = isset($data['consent']) ? $data['consent'] : null;
$timestamp = date('Y-m-d H:i:s');

// Insert into DB
try {
    $stmt = $pdo->prepare("INSERT INTO user_cookies (name, value, user_ip, consent, timestamp) VALUES (:name, :value, :user_ip, :consent, :timestamp)");
    $stmt->execute([
        ':name' => $name,
        ':value' => $value,
        ':user_ip' => $user_ip,
        ':consent' => $consent,
        ':timestamp' => $timestamp
    ]);

    echo json_encode(["success" => true]);
} catch (\PDOException $e) {
    http_response_code(500);
    echo json_encode(["success" => false, "error" => "DB insert error: " . $e->getMessage()]);
}
