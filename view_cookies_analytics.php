 <?php
// Database configuration
$host = "sql101.byethost14.com";
$db   = "b14_38991357_user_cookies";
$user = "b14_38991357";
$pass = "sobb1243V!";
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
    die("Database connection failed: " . $e->getMessage());
}

// Optional filter by cookie name
$filter = isset($_GET['filter']) ? $_GET['filter'] : '';
$sql = "SELECT * FROM user_cookies";
if ($filter) {
    $sql .= " WHERE name LIKE :filter";
}
$sql .= " ORDER BY timestamp DESC";
$stmt = $pdo->prepare($sql);

if ($filter) {
    $stmt->execute([':filter' => "%$filter%"]);
} else {
    $stmt->execute();
}

$cookies = $stmt->fetchAll();

// Prepare data for chart: count cookies by name
$chartData = [];
foreach($cookies as $cookie) {
    $chartData[$cookie['name']] = ($chartData[$cookie['name']] ?? 0) + 1;
}

$chartLabels = json_encode(array_keys($chartData));
$chartValues = json_encode(array_values($chartData));

// CSV export
if(isset($_GET['export']) && $_GET['export'] === 'csv'){
    header('Content-Type: text/csv');
    header('Content-Disposition: attachment; filename="cookies.csv"');
    $output = fopen('php://output', 'w');
    fputcsv($output, ['ID','Name','Value','User IP','Timestamp']);
    foreach($cookies as $cookie){
        fputcsv($output, [$cookie['id'],$cookie['name'],$cookie['value'],$cookie['user_ip'],$cookie['timestamp']]);
    }
    fclose($output);
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Cookie Analytics</title>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        body { font-family: Arial, sans-serif; padding: 20px; }
        table { border-collapse: collapse; width: 100%; margin-top: 20px; }
        th, td { border: 1px solid #ccc; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
        input, button { padding: 5px; margin-right: 10px; }
        #chartContainer { width: 100%; max-width: 800px; margin-top: 40px; }
    </style>
</head>
<body>
    <h1>Cookie Analytics</h1>
    <form method="get">
        <input type="text" name="filter" placeholder="Filter by cookie name" value="<?= htmlspecialchars($filter) ?>">
        <button type="submit">Filter</button>
        <a href="view_cookies_analytics.php"><button type="button">Reset</button></a>
        <a href="view_cookies_analytics.php?export=csv"><button type="button">Export CSV</button></a>
    </form>

    <!-- Chart -->
    <div id="chartContainer">
        <canvas id="cookieChart"></canvas>
    </div>

    <!-- Cookies table -->
    <table>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Value</th>
            <th>User IP</th>
            <th>Timestamp</th>
        </tr>
        <?php foreach($cookies as $cookie): ?>
        <tr>
            <td><?= $cookie['id'] ?></td>
            <td><?= htmlspecialchars($cookie['name']) ?></td>
            <td><?= htmlspecialchars($cookie['value']) ?></td>
            <td><?= htmlspecialchars($cookie['user_ip']) ?></td>
            <td><?= $cookie['timestamp'] ?></td>
        </tr>
        <?php endforeach; ?>
    </table>

    <script>
        const ctx = document.getElementById('cookieChart').getContext('2d');
        const cookieChart = new Chart(ctx, {
            type: 'bar',
            data: {
                labels: <?= $chartLabels ?>,
                datasets: [{
                    label: 'Number of Occurrences',
                    data: <?= $chartValues ?>,
                    backgroundColor: 'rgba(54, 162, 235, 0.6)',
                    borderColor: 'rgba(54, 162, 235, 1)',
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                scales: {
                    y: { beginAtZero: true, precision: 0 }
                }
            }
        });
    </script>
</body>
</html>
