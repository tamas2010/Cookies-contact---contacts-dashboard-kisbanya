<?php
// Database connection
$host = "sql101.byethost14.com";
$dbname = "b14_38991357_user_cookies";
$username = "b14_38991357";
$password = "sobb1243V!";

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // ✅ Corrected query using 'timestamp' instead of 'created_at'
    $query = $pdo->query("SELECT id, name, value, user_ip, timestamp, consent FROM user_cookies ORDER BY timestamp DESC");
    $cookies = $query->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Database connection failed: " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Cookies Dashboard</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;500;700&display=swap" rel="stylesheet">
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      font-family: 'Poppins', sans-serif;
    }
    body {
      background: #0f172a;
      color: #f8fafc;
      padding: 2rem;
    }
    h1 {
      text-align: center;
      color: #38bdf8;
      margin-bottom: 2rem;
    }
    table {
      width: 100%;
      border-collapse: collapse;
      background: #1e293b;
      border-radius: 1rem;
      overflow: hidden;
      box-shadow: 0 4px 12px rgba(0,0,0,0.4);
    }
    th, td {
      padding: 1rem;
      text-align: left;
    }
    th {
      background: #0f172a;
      color: #38bdf8;
      font-weight: 600;
    }
    tr:nth-child(even) {
      background: #273449;
    }
    tr:hover {
      background: #334155;
    }
    .back-home {
      display: block;
      text-align: center;
      margin-top: 2rem;
      padding: 0.75rem 1.5rem;
      background: #38bdf8;
      color: #0f172a;
      font-weight: bold;
      border-radius: 0.5rem;
      text-decoration: none;
      transition: background 0.3s;
    }
    .back-home:hover {
      background: #0ea5e9;
    }
  </style>
</head>
<body>
  <h1>Cookies Dashboard</h1>

  <?php if (!empty($cookies)): ?>
    <table>
      <thead>
        <tr>
          <th>ID</th>
          <th>Name</th>
          <th>Value</th>
          <th>User IP</th>
          <th>Timestamp</th>
          <th>Consent</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($cookies as $cookie): ?>
          <tr>
            <td><?= htmlspecialchars($cookie['id']) ?></td>
            <td><?= htmlspecialchars($cookie['name']) ?></td>
            <td><?= htmlspecialchars($cookie['value']) ?></td>
            <td><?= htmlspecialchars($cookie['user_ip']) ?></td>
            <td><?= htmlspecialchars($cookie['timestamp']) ?></td>
            <td><?= htmlspecialchars($cookie['consent']) ?></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  <?php else: ?>
    <p style="text-align:center; margin-top:2rem;">No cookies stored yet.</p>
  <?php endif; ?>

  <a href="index.html" class="back-home">⬅ Back to Home</a>
</body>
</html>
