<?php
include 'dbconnection.php';

$data = json_decode(file_get_contents("php://input"), true);

$user_id = $data['user_id'];
$total_amount = $data['total_amount'];
$monthly_value = $data['monthly_value'];
$months_completed = $data['months_completed'];

$sql = "INSERT INTO emi (user_id, total_amount, monthly_value, months_completed) VALUES (?, ?, ?, ?)";
$stmt = $conn->prepare($sql);
$stmt->bind_param("iddd", $user_id, $total_amount, $monthly_value, $months_completed);

if ($stmt->execute()) {
    echo json_encode(["status" => "success", "message" => "EMI data saved"]);
} else {
    echo json_encode(["status" => "error", "message" => "Failed to save"]);
}
?>
