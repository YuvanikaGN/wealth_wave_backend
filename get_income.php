<?php
header("Content-Type: application/json");

// Database connection
$host = "localhost";
$username = "root";
$password = "";
$dbname = "app_database";
$port = 3307;

$conn = new mysqli($host, $username, $password, $dbname, $port);

if ($conn->connect_error) {
    echo json_encode(["status" => false, "message" => "Database connection failed"]);
    exit;
}

// Get user_id from GET request
if (!isset($_GET['user_id'])) {
    echo json_encode(["status" => false, "message" => "User ID missing"]);
    exit;
}

$user_id = intval($_GET['user_id']);

// Query to get income and target_amount 
$sql = "SELECT income, target_amount FROM user_details WHERE user_id = $user_id LIMIT 1";
$result = $conn->query($sql);

if ($result && $result->num_rows > 0) {
    $row = $result->fetch_assoc();
    echo json_encode([
    "status" => true,
    "income" => $row['income'],
    "approx_money" => $row['target_amount']  // ✅ match Android model
]);

} else {
    echo json_encode([
        "status" => false,
        "message" => "Income not found"
    ]);
}

$conn->close();
?>
