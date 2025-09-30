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

// Get user_id from POST request
$input = json_decode(file_get_contents("php://input"), true);
$user_id = $input['user_id'] ?? null;

if (!$user_id) {
    echo json_encode(["status" => false, "message" => "User ID is required."]);
    exit();
}

// Fetch the latest goal for the user
$stmt = $conn->prepare("SELECT goal, target_amount, duration, created_at, approx_money 
                        FROM user_details 
                        WHERE user_id = ? 
                        ORDER BY created_at DESC LIMIT 1");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    echo json_encode([
        "status" => false,
        "message" => "No active plan found for this user."
    ]);
    exit();
}

$row = $result->fetch_assoc();

// Convert duration to dd/mm/yyyy format
$durationDate = new DateTime($row['duration']);
$durationFormatted = $durationDate->format("d/m/Y");

// Calculate months difference for approx money
$today = new DateTime();
$diff = $today->diff($durationDate);
$months = ($diff->y * 12) + $diff->m;

// Approx money: fallback to DB value if available
$approxMoney = isset($row['approx_money']) ? (float)$row['approx_money'] :
                ($months > 0 ? round((float)$row['target_amount'] / $months, 2) : (float)$row['target_amount']);

// Prepare response
$response = [
    "status" => true,
    "target_amount" => (float)$row['target_amount'],
    "approx_money" => $approxMoney,
    "duration" => $durationFormatted,   // Now in dd/mm/yyyy format
    "message" => "Latest plan fetched successfully."
];

echo json_encode($response);

$conn->close();
?>
