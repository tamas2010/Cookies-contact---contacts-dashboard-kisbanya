<?php
$host = "sql101.byethost14.com";
$db = "b14_38991357_user_cookies";
$user = "b14_38991357";
$pass = "sobb1243V!";

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
} 
echo "Connected successfully";
?>
