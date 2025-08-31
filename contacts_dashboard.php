<?php
$host = "sql101.byethost14.com";
$dbname = "b14_38991357_presentation";
$username = "b14_38991357";
$password = "sobb1243V!";

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $stmt = $pdo->query("SELECT id, name, email, message, created_at FROM messages ORDER BY created_at DESC");
    $messages = $stmt->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    die("Database connection failed: " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Contacts Dashboard</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;500;700&display=swap" rel="stylesheet">
  <style>
    body {font-family:'Poppins',sans-serif;background:#0f172a;color:#f8fafc;margin:0;padding:2rem;}
    h1 {color:#38bdf8;text-align:center;margin-bottom:1rem;}
    .countdown-container {max-width:600px;margin:1rem auto;text-align:center;}
    .progress-bar {height:20px;background:#38bdf8;border-radius:10px;transition:width 1s linear,background 0.5s;}
    .progress-wrapper {width:100%;background:#334155;border-radius:10px;overflow:hidden;margin-bottom:.5rem;}
    table {width:100%;border-collapse:collapse;background:#1e293b;border-radius:1rem;overflow:hidden;box-shadow:0 4px 8px rgba(0,0,0,.5);margin-top:1rem;}
    th,td {padding:1rem;text-align:left;vertical-align:top;}
    th {background:#0f172a;color:#38bdf8;}
    tr:nth-child(even){background:#334155;}
    tr:hover{background:#475569;}
    .controls {display:flex;justify-content:center;flex-wrap:wrap;gap:1rem;margin:2rem auto;}
    .btn {background:#38bdf8;color:#0f172a;padding:.75rem 1.5rem;border-radius:.5rem;text-decoration:none;font-weight:bold;transition:background .3s;cursor:pointer;border:none;}
    .btn:hover{background:#0ea5e9;}
    select {padding:.6rem 1rem;border-radius:.5rem;border:none;background:#334155;color:#f8fafc;font-weight:bold;cursor:pointer;}
    select:focus{outline:none;}
  </style>
</head>
<body>
  <h1>Contacts Dashboard</h1>

  <div class="countdown-container">
    <div class="progress-wrapper">
      <div id="progressBar" class="progress-bar"></div>
    </div>
    <p id="countdownText">Refreshing in 7200s</p>
  </div>

  <table>
    <thead>
      <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Email</th>
        <th>Message</th>
        <th>Created At</th>
      </tr>
    </thead>
    <tbody>
      <?php if (count($messages) > 0): ?>
        <?php foreach ($messages as $row): ?>
          <tr>
            <td><?= htmlspecialchars($row['id']) ?></td>
            <td><?= htmlspecialchars($row['name']) ?></td>
            <td><?= htmlspecialchars($row['email']) ?></td>
            <td><?= nl2br(htmlspecialchars($row['message'])) ?></td>
            <td><?= htmlspecialchars($row['created_at']) ?></td>
          </tr>
        <?php endforeach; ?>
      <?php else: ?>
        <tr><td colspan="5" style="text-align:center;">No messages yet</td></tr>
      <?php endif; ?>
    </tbody>
  </table>

  <div class="controls">
    <a href="index.html" class="btn">← Back to Home</a>
    <button class="btn" onclick="exportTableToCSV('messages.csv')">Export CSV</button>
    <button class="btn" onclick="location.reload()">🔄 Manual Refresh</button>
    <select id="refreshInterval" onchange="changeInterval()">
      <option value="300">⏱ 5 min</option>
      <option value="1800">⏱ 30 min</option>
      <option value="3600">⏱ 1 hour</option>
      <option value="7200" selected>⏱ 2 hours</option>
    </select>
  </div>

  <script>
    let totalTime = 7200; // default 2 hours
    let timeLeft = totalTime;
    let progressBar = document.getElementById("progressBar");
    let countdownText = document.getElementById("countdownText");
    let timer;

    function updateCountdown() {
      timeLeft--;
      let percent = (timeLeft / totalTime) * 100;
      progressBar.style.width = percent + "%";

      if (timeLeft <= 60) {
        progressBar.style.background = "#ef4444";
      } else {
        progressBar.style.background = "#38bdf8";
      }

      countdownText.textContent = "Refreshing in " + timeLeft + "s";

      if (timeLeft <= 0) {
        location.reload();
      }
    }

    function startTimer() {
      clearInterval(timer);
      timeLeft = totalTime;
      updateCountdown();
      timer = setInterval(updateCountdown, 1000);
    }

    function changeInterval() {
      let newInterval = document.getElementById("refreshInterval").value;
      totalTime = parseInt(newInterval);
      startTimer();
    }

    // Start default countdown
    startTimer();

    // CSV Export
    function downloadCSV(csv, filename) {
      let csvFile = new Blob([csv], { type: "text/csv" });
      let downloadLink = document.createElement("a");
      downloadLink.download = filename;
      downloadLink.href = window.URL.createObjectURL(csvFile);
      downloadLink.style.display = "none";
      document.body.appendChild(downloadLink);
      downloadLink.click();
    }

    function exportTableToCSV(filename) {
      let csv = [];
      let rows = document.querySelectorAll("table tr");
      for (let i = 0; i < rows.length; i++) {
        let row = [], cols = rows[i].querySelectorAll("td, th");
        for (let j = 0; j < cols.length; j++) {
          row.push('"' + cols[j].innerText.replace(/"/g, '""') + '"');
        }
        csv.push(row.join(","));
      }
      downloadCSV(csv.join("\n"), filename);
    }
  </script>
</body>
</html>
