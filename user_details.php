<?php
// Enable error reporting (disable in production)
ini_set('display_errors', 1);
error_reporting(E_ALL);

// Set content type to JSON
header("Content-Type: application/json");

// Connect to database
$host = "localhost";
$username = "root";
$password = "";
$dbname = "app_database";

$conn = new mysqli($host, $username, $password, $dbname, 3307);

// Check DB connection
if ($conn->connect_error) {
    http_response_code(500);
    echo json_encode(["status" => false, "message" => "Database connection failed."]);
    exit();
}

// Read raw JSON input
$data = json_decode(file_get_contents("php://input"), true);

// Validate required fields
if (!isset($data['goal']) || !isset($data['target_amount']) || !isset($data['income']) || !isset($data['duration']) || !isset($data['user_id'])) {
    http_response_code(400);
    echo json_encode(["status" => false, "message" => "Missing required fields."]);
    exit();
}

// Extract values
$goal = $conn->real_escape_string($data['goal']);
$target_amount = (float)$data['target_amount'];
$income = (float)$data['income'];
$duration_raw = $conn->real_escape_string($data['duration']); // expected in dd/mm/yyyy format
$user_id = (int)$data['user_id']; // store the logged-in user's ID

// Convert duration to MySQL DATE format (yyyy-mm-dd)
$date_parts = explode('/', $duration_raw);
if (count($date_parts) === 3) {
    $duration = $date_parts[2] . '-' . $date_parts[1] . '-' . $date_parts[0]; // yyyy-mm-dd
} else {
    http_response_code(400);
    echo json_encode(["status" => false, "message" => "Invalid date format. Use dd/mm/yyyy."]);
    exit();
}

// Calculate approx_money
$duration_date = DateTime::createFromFormat('Y-m-d', $duration);
$today = new DateTime();
$interval = $today->diff($duration_date);
$months = ($interval->y * 12) + $interval->m;

// Avoid division by zero
$approx_money = $months > 0 ? round($target_amount / $months, 2) : $target_amount;

// Insert into database including user_id and approx_money
$sql = "INSERT INTO user_details (goal, target_amount, income, duration, approx_money, user_id) VALUES (?, ?, ?, ?, ?, ?)";
$stmt = $conn->prepare($sql);
$stmt->bind_param("sddsdi", $goal, $target_amount, $income, $duration, $approx_money, $user_id);

if ($stmt->execute()) {
    $new_id = $stmt->insert_id; // auto-increment id
    echo json_encode([
        "status" => true,
        "message" => "Savings plan created successfully.",
        "id" => $new_id,
        "user_id" => $user_id,
        "approx_money" => $approx_money
    ]);
} else {
    http_response_code(500);
    echo json_encode(["status" => false, "message" => "Failed to insert data."]);
}

// Close connections
$stmt->close();
$conn->close();
?>
