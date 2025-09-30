<?php
$servername = "localhost";
$username = "root";
$password = ""; // your XAMPP MySQL password
$dbname = "app_database";
$port = 3307;

// Connect to DB
$conn = new mysqli($servername, $username, $password, $dbname, $port);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get user_id from GET param
$user_id = isset($_GET['user_id']) ? intval($_GET['user_id']) : 0;

if ($user_id <= 0) {
    echo json_encode(array(
        "status" => false,
        "message" => "Invalid user_id",
        "data" => array()
    ));
    exit;
}

// Fetch all plans for this user
$stmt = $conn->prepare("SELECT id, goal, target_amount, income, duration, approx_money, created_at 
                        FROM user_details WHERE user_id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

$plans = array();
while ($row = $result->fetch_assoc()) {
    $plans[] = $row;
}

// Build response
$response = array(
    "status" => true,
    "message" => "Plans fetched successfully",
    "data" => $plans
);

// Return JSON
header('Content-Type: application/json');
echo json_encode($response);
?>
