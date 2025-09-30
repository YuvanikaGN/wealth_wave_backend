<?php
header("Content-Type: application/json");

// Allow only POST requests
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    echo json_encode(["status" => "error", "message" => "Only POST method is allowed"]);
    exit();
}

// Database connection
$host = "localhost";
$user = "root"; // your DB username
$password = ""; // your DB password
$dbname = "app_database"; // your DB name
$port = 3307; // custom port

$conn = new mysqli($host, $user, $password, $dbname, $port);

if ($conn->connect_error) {
    echo json_encode(["status" => "error", "message" => "Database connection failed"]);
    exit();
}

// Get JSON input
$data = json_decode(file_get_contents("php://input"), true);

$email = trim($data["email"] ?? "");
$newPassword = trim($data["new_password"] ?? "");

// Input validation
if (empty($email) || empty($newPassword)) {
    echo json_encode(["status" => "error", "message" => "Email and password are required"]);
    exit();
}

// NOTE: Directly using plain text password (insecure in real-world apps)
$stmt = $conn->prepare("UPDATE sign_up SET password = ? WHERE email = ?");
$stmt->bind_param("ss", $newPassword, $email);
$stmt->execute();

if ($stmt->affected_rows > 0) {
    echo json_encode(["status" => "success", "message" => "Password updated successfully"]);
} else {
    echo json_encode(["status" => "error", "message" => "Email not found or password unchanged"]);
}

$stmt->close();
$conn->close();
?>
