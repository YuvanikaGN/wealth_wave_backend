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
        "message" => "Connection failed: " . $conn->connect_error,
        "data" => []
    ]);
    exit;
}

// Get user_id from GET param
$user_id = isset($_GET['user_id']) ? intval($_GET['user_id']) : 0;

if ($user_id <= 0) {
    echo json_encode([
        "status" => false,
        "message" => "Invalid user_id",
        "data" => []
    ]);
    exit;
}

// Fetch all plans for this user
$stmt = $conn->prepare("SELECT id, goal, target_amount, income, duration FROM user_details WHERE user_id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

$plans = [];
while ($row = $result->fetch_assoc()) {
    $plans[] = $row;
}

// Build response
if (count($plans) > 0) {
    $response = [
        "status" => true,
        "message" => "Plans fetched successfully",
        "data" => $plans
    ];
} else {
    $response = [
        "status" => false,
        "message" => "No plans found",
        "data" => []
    ];
}

// Return JSON
echo json_encode($response);

$stmt->close();
$conn->close();
?>
