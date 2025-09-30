<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');  // Allow requests from anywhere (adjust for production)
header('Access-Control-Allow-Methods: POST');
header('Access-Control-Allow-Headers: Content-Type');

$input = json_decode(file_get_contents('php://input'), true);

if (!$input || !isset($input['id']) || !isset($input['income'])) {
    http_response_code(400);
    echo json_encode(['error' => 'Invalid input']);
    exit;
}

$user_id = intval($input['id']);
$income = floatval($input['income']);

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "app_database";

$conn = new mysqli($servername, $username, $password, $dbname, 3307);

if ($conn->connect_error) {
    http_response_code(500);
    echo json_encode(['error' => 'Database connection failed']);
    exit;
}

// Update income in user_details table
$sql = "UPDATE user_details SET income = ? WHERE id = ?";

$stmt = $conn->prepare($sql);
$stmt->bind_param("di", $income, $user_id);

if ($stmt->execute()) {
    if ($stmt->affected_rows > 0) {
        http_response_code(200);
        echo json_encode(['message' => 'Income updated successfully']);
    } else {
        // user_id not found or income already the same
        http_response_code(404);
        echo json_encode(['error' => 'User not found or no change in income']);
    }
} else {
    http_response_code(500);
    echo json_encode(['error' => 'Failed to update income']);
}

$stmt->close();
$conn->close();
?>
