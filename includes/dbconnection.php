<?php
header('Content-Type: application/json');
require_once 'dbconnection.php';

// Read raw JSON input
$input = json_decode(file_get_contents("php://input"), true);

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($input['email'])) {
    $email = $input['email'];

    // Fetch user name from sign_up table
    $stmt1 = $conn->prepare("SELECT fullName FROM sign_up WHERE email = ?");
    $stmt1->bind_param("s", $email);
    $stmt1->execute();
    $stmt1->store_result();

    // Fetch goal details from user_details table
    $stmt2 = $conn->prepare("SELECT monthly_income, goal_amount, goal_plan, duration_months FROM user_details WHERE email = ?");
    $stmt2->bind_param("s", $email);
    $stmt2->execute();
    $stmt2->store_result();

    if ($stmt1->num_rows > 0 && $stmt2->num_rows > 0) {
        $stmt1->bind_result($fullName);
        $stmt1->fetch();

        $stmt2->bind_result($monthlyIncome, $goalAmount, $goalPlan, $duration);
        $stmt2->fetch();

        $savedAmount = 0; // Dummy placeholder
        $progress = ($goalAmount > 0) ? round(($savedAmount / $goalAmount) * 100) : 0;
        $approxMoney = ($duration > 0) ? ceil(($goalAmount - $savedAmount) / $duration) : 0;

        echo json_encode([
            'success' => true,
            'fullName' => $fullName,
            'monthlyIncome' => $monthlyIncome,
            'goalAmount' => $goalAmount,
            'goalPlan' => $goalPlan,
            'duration' => $duration,
            'savedAmount' => $savedAmount,
            'progress' => $progress,
            'approxMoney' => $approxMoney
        ]);
    } else {
        echo json_encode(['success' => false, 'message' => 'No data found']);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid or missing email']);
}
?>
