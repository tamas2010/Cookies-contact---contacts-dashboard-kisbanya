<?php
// Enable error reporting for debugging (remove in production)
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Always return JSON
header("Content-Type: application/json; charset=UTF-8");

try {
    // Connect to MySQL database
    $conn = mysqli_connect(
        "sql101.byethost14.com",       // host
        "b14_38991357",                // username
        "sobb1243V!",                  // password
        "b14_38991357_presentation"   // database
    );

    if (!$conn) {
        throw new Exception("Database connection failed: " . mysqli_connect_error());
    }

    // Read raw POST input
    $raw = file_get_contents("php://input");
    $data = json_decode($raw, true);

    if (!$data || !isset($data["name"], $data["email"], $data["message"])) {
        throw new Exception("Invalid JSON input or missing fields.");
    }

    // Sanitize inputs
    $name = mysqli_real_escape_string($conn, trim($data["name"]));
    $email = mysqli_real_escape_string($conn, trim($data["email"]));
    $message = mysqli_real_escape_string($conn, trim($data["message"]));
    $time = date("Y-m-d H:i:s");

    // Insert message into database
    $sql = "INSERT INTO messages (name, email, message, created_at) 
            VALUES ('$name', '$email', '$message', '$time')";

    if (!mysqli_query($conn, $sql)) {
        throw new Exception("Database insert error: " . mysqli_error($conn));
    }

    // Success response
    echo json_encode([
        "success" => true,
        "id" => mysqli_insert_id($conn)
    ]);

    mysqli_close($conn);

} catch (Exception $e) {
    // Return error as JSON
    echo json_encode([
        "error" => $e->getMessage()
    ]);
}
?>
