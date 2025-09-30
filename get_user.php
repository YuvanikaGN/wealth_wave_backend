<?php
header("Content-Type: application/json");

// DB connection params
$host = "localhost";
$username = "root";
$password = "";
$dbname = "app_database";
$port = 3307;

// Connect to DB
$conn = new mysqli($host, $username, $password, $dbname, $port);

if ($conn->connect_error) {
    http_response_code(500);
    echo json_encode(["status" => false, "message" => "Database connection failed"]);
    exit();
}

// Get user identifier from POST (can be email or id)
$input = json_decode(file_get_contents("php://input"), true);

// Make sure email is provided
if (!isset($input['email'])) {
    http_response_code(400);
    echo json_encode(["status" => false, "message" => "Email is required"]);
    exit();
}

$email = $conn->real_escape_string($input['email']);

// Query for user details
$sql = "SELECT fullName, email FROM sign_up WHERE email = '$email' LIMIT 1";

$result = $conn->query($sql);

if ($result && $result->num_rows > 0) {
    $user = $result->fetch_assoc();
    echo json_encode([
        "status" => true,
        "data" => [
            "fullName" => $user['fullName'],
            "email" => $user['email']
        ]
    ]);
} else {
    http_response_code(404);
    echo json_encode(["status" => false, "message" => "User not found"]);
}

$conn->close();
?>
