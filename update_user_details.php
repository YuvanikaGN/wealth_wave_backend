<?php
// Enable error reporting (disable in production)
ini_set('display_errors', 1);
error_reporting(E_ALL);

// Set JSON header
header("Content-Type: application/json");

// DB connection
$host = "localhost";
$username = "root";
$password = "";
$dbname = "app_database";

$conn = new mysqli($host, $username, $password, $dbname, 3307);
if ($conn->connect_error) {
    http_response_code(500);
    echo json_encode(["status" => false, "message" => "Database connection failed."]);
    exit();
}

// Read JSON input
$data = json_decode(file_get_contents("php://input"), true);

// Validate fields including user id
if (!isset($data['id'], $data['goal'], $data['target_amount'], $data['income'], $data['duration'])) {
    http_response_code(400);
    echo json_encode(["status" => false, "message" => "Missing required fields."]);
    exit();
}

$id = (int)$data['id'];
$goal = $conn->real_escape_string($data['goal']);
$target_amount = (float)$data['target_amount'];
$income = (float)$data['income'];
$duration_raw = $conn->real_escape_string($data['duration']); // dd/mm/yyyy

// Convert duration dd/mm/yyyy to yyyy-mm-dd
$date_parts = explode('/', $duration_raw);
if (count($date_parts) === 3) {
    $duration = $date_parts[2] . '-' . $date_parts[1] . '-' . $date_parts[0];
} else {
    http_response_code(400);
    echo json_encode(["status" => false, "message" => "Invalid date format. Use dd/mm/yyyy."]);
    exit();
}

// Update query
$sql = "UPDATE user_details SET goal=?, target_amount=?, income=?, duration=? WHERE id=?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("sddsi", $goal, $target_amount, $income, $duration, $id);

if ($stmt->execute()) {
    echo json_encode(["status" => true, "message" => "Savings plan updated successfully."]);
} else {
    http_response_code(500);
    echo json_encode(["status" => false, "message" => "Failed to update data."]);
}

$stmt->close();
$conn->close();
?>
