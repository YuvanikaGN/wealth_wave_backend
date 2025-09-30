<?php
header('Content-Type: application/json');
include 'config.php';

// Read POST JSON
$data = json_decode(file_get_contents("php://input"), true);

if(isset($data['id'])){
    $stmt = $conn->prepare("DELETE FROM expenses WHERE id = ?");
    if($stmt->execute([$data['id']])){
        echo json_encode(["status" => "success", "message" => "Expense deleted"]);
    } else {
        echo json_encode(["status" => "error", "message" => "Failed to delete expense"]);
    }
} else {
    echo json_encode(["status" => "error", "message" => "Missing expense id"]);
}
?>
