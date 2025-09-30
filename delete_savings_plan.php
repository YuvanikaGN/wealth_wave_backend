<?php
header('Content-Type: application/json');

// Database connection
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "app_database";
$port = 3307;

$conn = new mysqli($servername, $username, $password, $dbname, $port);
if ($conn->connect_error) {
    echo json_encode([
        "status" => false,
        "message" => "Connection failed: " . $conn->connect_error
    ]);
    exit;
}

// Get JSON input
$input = json_decode(file_get_contents('php://input'), true);
$plan_id = isset($input['plan_id']) ? intval($input['plan_id']) : 0;

if ($plan_id <= 0) {
    echo json_encode([
        "status" => false,
        "message" => "Invalid plan ID"
    ]);
    exit;
}

// Delete the plan
$stmt = $conn->prepare("DELETE FROM user_details WHERE id = ?");
$stmt->bind_param("i", $plan_id);
$stmt->execute();

if ($stmt->affected_rows > 0) {
    echo json_encode([
        "status" => true,
        "message" => "Plan deleted successfully"
    ]);
} else {
    echo json_encode([
        "status" => false,
        "message" => "No plan found with this ID"
    ]);
}

$stmt->close();
$conn->close();
?>
