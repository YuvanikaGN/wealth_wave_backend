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

// ✅ Fetch all goals with income and approx_money
$stmt = $conn->prepare("SELECT goal, target_amount, duration, income, approx_money, created_at 
                        FROM user_details 
                        WHERE user_id = ? 
                        ORDER BY created_at DESC");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

$goals = [];
$activeGoals = 0;

while ($row = $result->fetch_assoc()) {
    $endDate = new DateTime($row['duration']);
    $today = new DateTime();

    // ✅ count only active goals (future date)
    if ($endDate >= $today) {
        $activeGoals++;
    }

    $goals[] = [
        "goal" => $row['goal'],
        "target_amount" => (float)$row['target_amount'],
        "duration" => $row['duration'],
        "income" => (float)$row['income'],
        "approx_money" => (float)$row['approx_money'],
        "created_at" => $row['created_at']
    ];
}

// Prepare latest plan details for monthly calculation
if ($activeGoals > 0 && count($goals) > 0) {
    $latestPlan = $goals[0];
    $targetAmount = (float) $latestPlan['target_amount']; 
    $endDate = new DateTime($latestPlan['duration']);
    $startDate = new DateTime(); // today

    $diff = $startDate->diff($endDate);
    $months = $diff->y * 12 + $diff->m;

    $monthlyTarget = ($months > 0) ? round($targetAmount / $months) : $targetAmount;
} else {
    $targetAmount = 0;
    $months = 0;
    $monthlyTarget = 0;
}

// Return response
$response = [
    "status" => true,
    "active_goals" => $activeGoals,
    "target_amount" => $targetAmount,
    "timeline_months" => $months,
    "monthly_target" => $monthlyTarget,
    "goals" => $goals
];

echo json_encode($response);

$conn->close();
?>
