<?php
// DB connection
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "app_database";

$conn = new mysqli($servername, $username, $password, $dbname, 3307);

// Check connection
if ($conn->connect_error) {
    die(json_encode(["status" => false, "message" => "DB connection failed"]));
}

// Get user_id from POST
$user_id = isset($_POST['user_id']) ? intval($_POST['user_id']) : 0;

if ($user_id <= 0) {
    echo json_encode(["status" => false, "message" => "Invalid user ID"]);
    exit;
}

$sql = "SELECT goal, target_amount, income, duration 
        FROM user_details WHERE user_id = ? LIMIT 1";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

if ($row = $result->fetch_assoc()) {
    echo json_encode([
        "status" => true,
        "data" => $row
    ]);
} else {
    echo json_encode([
        "status" => false,
        "message" => "No savings plan found"
    ]);
}

$conn->close();
?>
