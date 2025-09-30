<?php
header('Content-Type: application/json');
include 'config.php'; // your DB connection

$type = isset($_GET['type']) ? $_GET['type'] : '';

if ($type == 'income' || $type == 'expense') {
    $stmt = $conn->prepare("SELECT id, user_id, amount, category, mode, note, is_income, created_at 
                            FROM transactions 
                            WHERE is_income = ?");
    $is_income = ($type == 'income') ? 1 : 0;
    $stmt->bind_param("i", $is_income);
    $stmt->execute();
    $result = $stmt->get_result();

    $transactions = [];
    while ($row = $result->fetch_assoc()) {
        $transactions[] = $row;
    }

    echo json_encode($transactions);
} else {
    echo json_encode(["error" => "Invalid type"]);
}
?>
