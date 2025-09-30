<?php
header('Content-Type: application/json');
include 'config.php';

$data = json_decode(file_get_contents("php://input"), true);

if(isset($data['user_id'], $data['amount'], $data['category'], $data['mode'], $data['note'])){
    $stmt = $conn->prepare("INSERT INTO expenses (user_id, amount, category, mode, note, dateTime) VALUES (?, ?, ?, ?, ?, NOW())");
    $stmt->execute([$data['user_id'], $data['amount'], $data['category'], $data['mode'], $data['note']]);

    $expenseId = $conn->lastInsertId(); // ✅ return inserted id

    echo json_encode([
        "status" => "success",
        "message" => "Expense added",
        "expense_id" => $expenseId
    ]);
} else {
    echo json_encode(["status" => "error", "message" => "Missing fields"]);
}
?>
