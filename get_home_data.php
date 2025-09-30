<?php
header('Content-Type: application/json');
require_once 'dbconnection.php';

$input = json_decode(file_get_contents("php://input"), true);
$email = $input['email'] ?? null;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $email) {
    // Step 1: Get user ID + full name
    $stmt1 = $conn->prepare("SELECT id, fullName FROM sign_up WHERE email = ?");
    $stmt1->bind_param("s", $email);
    $stmt1->execute();
    $stmt1->store_result();

    if ($stmt1->num_rows > 0) {
        $stmt1->bind_result($userId, $fullName);
        $stmt1->fetch();

        // Step 2: Get user details
        $stmt2 = $conn->prepare("SELECT income, target_amount, goal, duration FROM user_details WHERE id = ?");
        $stmt2->bind_param("i", $userId);
        $stmt2->execute();
        $stmt2->store_result();

        if ($stmt2->num_rows > 0) {
            $stmt2->bind_result($income, $targetAmount, $goal, $duration);
            $stmt2->fetch();

            // ✅ Step 3: Fetch total saved from savings table
            $stmt3 = $conn->prepare("SELECT IFNULL(SUM(amount),0) AS total_saved FROM savings WHERE user_id = ?");
            $stmt3->bind_param("i", $userId);
            $stmt3->execute();
            $result3 = $stmt3->get_result();
            $row3 = $result3->fetch_assoc();
            $savedAmount = floatval($row3['total_saved']);
            $stmt3->close();

            // Progress %
            $progress = ($targetAmount > 0) ? round(($savedAmount / $targetAmount) * 100) : 0;

            // Months remaining
            $currentDate = new DateTime();
            $targetDate = new DateTime($duration);
            $interval = $currentDate->diff($targetDate);
            $monthsRemaining = ($interval->invert == 0) ? ($interval->y * 12 + $interval->m) : 0;

            // Monthly required saving
            $approxMoney = ($monthsRemaining > 0) ? ceil(($targetAmount - $savedAmount) / $monthsRemaining) : 0;

            echo json_encode([
                'success' => true,
                'fullName' => $fullName,
                'income' => $income,
                'targetAmount' => $targetAmount,
                'goal' => $goal,
                'duration' => $duration,
                'savedAmount' => $savedAmount,   // ✅ now real value
                'progress' => $progress,
                'monthsRemaining' => $monthsRemaining,
                'approxMoney' => $approxMoney
            ]);
        } else {
            echo json_encode(['success' => false, 'message' => 'User details not found for this user']);
        }

        $stmt2->close();
    } else {
        echo json_encode(['success' => false, 'message' => 'Email not found in sign_up table']);
    }

    $stmt1->close();
    $conn->close();
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid Request or Missing Email']);
}
?>
