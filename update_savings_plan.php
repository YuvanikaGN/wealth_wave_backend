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
    http_response_code(500);
    echo json_encode(["status" => false, "message" => "Database connection failed."]);
    exit();
}

// Read JSON input
$input = json_decode(file_get_contents("php://input"), true);

$plan_id = $input['plan_id'] ?? null; // primary key in user_details
$goal = $input['goal'] ?? null;
$target_amount = $input['target_amount'] ?? null;
$income = $input['income'] ?? null;
$duration_date = $input['duration'] ?? null; // expected as yyyy-mm-dd

if (!$plan_id || !$goal || !$target_amount || !$income || !$duration_date) {
    echo json_encode(["status" => false, "message" => "All fields are required."]);
    exit();
}

// Validate date format (yyyy-mm-dd)
if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $duration_date)) {
    echo json_encode(["status" => false, "message" => "Invalid date format. Use yyyy-mm-dd."]);
    exit();
}

// Sanitize and cast values
$goal = $conn->real_escape_string($goal);
$target_amount = (float)$target_amount;
$income = (float)$income;

// Calculate approximate monthly saving
$today = new DateTime();
$endDate = DateTime::createFromFormat('Y-m-d', $duration_date);
if (!$endDate) {
    echo json_encode(["status" => false, "message" => "Invalid duration date."]);
    exit();
}
$interval = $today->diff($endDate);
$months = max(1, ($interval->y * 12) + $interval->m); // minimum 1 month
$approx_money = round($target_amount / $months, 2);

// Update query
$stmt = $conn->prepare("UPDATE user_details 
                        SET goal = ?, target_amount = ?, income = ?, duration = ?, approx_money = ?
                        WHERE id = ?");
if (!$stmt) {
    http_response_code(500);
    echo json_encode(["status" => false, "message" => "Prepare statement failed: " . $conn->error]);
    exit();
}

// Bind parameters: s = string, d = double, i = int
$stmt->bind_param("sddsid", $goal, $target_amount, $income, $duration_date, $approx_money, $plan_id);

// Execute and check affected rows
if ($stmt->execute()) {
    if ($stmt->affected_rows > 0) {
        echo json_encode([
            "status" => true,
            "message" => "Plan updated successfully",
            "approx_money" => $approx_money,
            "duration" => $duration_date
        ]);
    } else {
        echo json_encode([
            "status" => false,
            "message" => "No rows updated. Please check if plan_id exists."
        ]);
    }
} else {
    http_response_code(500);
    echo json_encode(["status" => false, "message" => "Update failed: " . $stmt->error]);
}

$stmt->close();
$conn->close();
?>
