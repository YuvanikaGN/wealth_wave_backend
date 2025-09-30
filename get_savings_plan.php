<?php
header("Content-Type: application/json");

$host = "localhost";
$username = "root";
$password = "";
$dbname = "app_database";

// Connect to database (port 3307)
$conn = new mysqli($host, $username, $password, $dbname, 3307);

if ($conn->connect_error) {
    http_response_code(500);
    echo json_encode(["status" => false, "message" => "Database connection failed."]);
    exit();
}

// Get user_id from POST (JSON body or form-data)
$input = json_decode(file_get_contents("php://input"), true);
$user_id = $input['user_id'] ?? ($_POST['user_id'] ?? null);

if (!$user_id) {
    echo json_encode(["status" => false, "message" => "User ID is required."]);
    exit();
}

// ✅ Fetch only the required fields
$stmt = $conn->prepare("SELECT goal, target_amount, income, duration 
                        FROM user_details 
                        WHERE user_id = ? 
                        ORDER BY created_at DESC 
                        LIMIT 1");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

if ($row = $result->fetch_assoc()) {
    echo json_encode([
        "status" => true,
        "data" => [
            "goal" => $row['goal'],
            "target_amount" => (float)$row['target_amount'],
            "income" => (float)$row['income'],
            "duration" => $row['duration']
        ]
    ]);
} else {
    echo json_encode(["status" => false, "message" => "No savings plan found"]);
}

$conn->close();
?>
