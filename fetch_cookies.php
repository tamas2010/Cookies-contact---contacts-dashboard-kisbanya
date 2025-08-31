<?php
// Database config
$host = 'sql101.byethost14.com';
$db   = 'b14_38991357_user_cookies';
$user = 'b14_38991357';
$pass = 'sobb1243V!';
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
    $pdo = new PDO($dsn, $user, $pass, $options);
} catch (\PDOException $e) {
    die(json_encode(['error' => $e->getMessage()]));
}

// Filters
$start_date = $_GET['start_date'] ?? '';
$end_date   = $_GET['end_date'] ?? '';
$filter     = $_GET['filter'] ?? '';

$sql = "SELECT * FROM user_cookies WHERE 1=1";
$params = [];

if ($start_date) {
    $sql .= " AND created_at >= :start_date";
    $params[':start_date'] = $start_date.' 00:00:00';
}
if ($end_date) {
    $sql .= " AND created_at <= :end_date";
    $params[':end_date'] = $end_date.' 23:59:59';
}
if ($filter) {
    $sql .= " AND name LIKE :filter";
    $params[':filter'] = "%$filter%";
}

$sql .= " ORDER BY created_at DESC";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$cookies = $stmt->fetchAll();

// Prepare chart data
$cookieCounts = $dailyCounts = $userCounts = [];
foreach ($cookies as $c) {
    $cookieCounts[$c['name']] = ($cookieCounts[$c['name']] ?? 0) + 1;
    $date = substr($c['created_at'],0,10);
    $dailyCounts[$date] = ($dailyCounts[$date] ?? 0) + 1;
    $userCounts[$c['user_ip']] = ($userCounts[$c['user_ip']] ?? 0) + 1;
}

echo json_encode([
    'cookies' => $cookies,
    'cookieCounts' => $cookieCounts,
    'dailyCounts'  => $dailyCounts,
    'userCounts'   => $userCounts
]);
