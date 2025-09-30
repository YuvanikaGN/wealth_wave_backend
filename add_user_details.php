<?php
header("Content-Type: application/json");

$host = "localhost";
$username = "root";
$password = "";
$dbname = "app_database";
$conn = new mysqli($host, $username, $password, $dbname, 3307);

if ($conn->connect_error) {
    echo json_encode(["status" => false, "message" => "Database connection failed."]);
    exit();
}

$input = json_decode(file_get_contents("php://input"), true);

$user_id = isset($input['user_id']) ? (int)$input['user_id'] : 0;
$goal = isset($input['goal']) ? trim($input['goal']) : '';
$target_amount = isset($input['target_amount']) ? (float)$input['target_amount'] : 0;
$income = isset($input['income']) ? (float)$input['income'] : 0;
$duration = isset($input['duration']) ? trim($input['duration']) : '';

if (!$user_id || $goal === '' || $duration === '') {
    echo json_encode(["status" => false, "message" => "Missing required fields (user_id, goal, duration)."]);
    exit();
}

// If duration is dd/MM/yyyy convert to yyyy-mm-dd
if (strpos($duration, "/") !== false) {
    $parts = explode("/", $duration);
    if (count($parts) === 3) {
        // expect dd/mm/yyyy
        $duration = $parts[2] . '-' . $parts[1] . '-' . $parts[0];
    }
}

$stmt = $conn->prepare("INSERT INTO user_details (goal, target_amount, income, duration, created_at, user_id) VALUES (?, ?, ?, ?, NOW(), ?)");
if (!$stmt) {
    echo json_encode(["status" => false, "message" => "Prepare failed: " . $conn->error]);
    exit();
}
$stmt->bind_param("sddsi", $goal, $target_amount, $income, $duration, $user_id);

if ($stmt->execute()) {
    $insertId = $conn->insert_id;
    echo json_encode(["status" => true, "message" => "Plan added successfully.", "id" => $insertId]);
} else {
    echo json_encode(["status" => false, "message" => "Insert failed: " . $stmt->error]);
}

$stmt->close();
$conn->close();
?>
