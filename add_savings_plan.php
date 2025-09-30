<?php
header('Content-Type: application/json');
error_reporting(0);

// ------------------- DB CONFIG -------------------
$host = "localhost";
$username = "root";
$password = "";
$dbname = "app_database";
$port = 3307;

$conn = new mysqli($host, $username, $password, $dbname, $port);
if ($conn->connect_error) {
    echo json_encode(["success" => false, "message" => "DB connection failed"]);
    exit;
}

// ------------------- GET JSON INPUT -------------------
$data = json_decode(file_get_contents("php://input"), true);

$user_id = $data['user_id'] ?? 0;
$goal = $data['goal'] ?? "";
$target_amount = $data['target_amount'] ?? 0;
$income = $data['income'] ?? 0;
$end_date_str = $data['duration'] ?? ""; // end date as yyyy-mm-dd

// Validate input
if (!$user_id || !$goal || !$target_amount || !$income || !$end_date_str) {
    echo json_encode(["success" => false, "message" => "All fields are required"]);
    exit;
}

// ------------------- PARSE END DATE -------------------
try {
    $end_date = new DateTime($end_date_str);
} catch (Exception $e) {
    echo json_encode(["success" => false, "message" => "Invalid end date format"]);
    exit;
}

// ------------------- CALCULATE DURATION & APPROX MONEY -------------------
$start_date = new DateTime(); // today
$interval = $start_date->diff($end_date);
$duration_months = $interval->y * 12 + $interval->m;

// Ensure minimum 1 month
if ($duration_months < 1) $duration_months = 1;

// Calculate approx_money
$approx_money = $target_amount / $duration_months;

// Format end date for MySQL DATE column
$duration_date = $end_date->format("Y-m-d");

// Current timestamp
$created_at = $start_date->format("Y-m-d H:i:s");

// ------------------- INSERT INTO DB -------------------
$stmt = $conn->prepare("INSERT INTO user_details (goal, target_amount, income, duration, created_at, user_id, approx_money) VALUES (?, ?, ?, ?, ?, ?, ?)");
$stmt->bind_param("sddssid", $goal, $target_amount, $income, $duration_date, $created_at, $user_id, $approx_money);

if ($stmt->execute()) {
    echo json_encode([
        "success" => true,
        "message" => "Plan added successfully",
        "approx_money" => $approx_money,
        "duration_months" => $duration_months,
        "duration_date" => $duration_date
    ]);
} else {
    echo json_encode([
        "success" => false,
        "message" => "Insert failed: " . $stmt->error
    ]);
}

// ------------------- CLOSE CONNECTION -------------------
$stmt->close();
$conn->close();
?>
