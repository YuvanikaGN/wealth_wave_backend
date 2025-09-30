<?php
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

require_once "db.php";

// Get JSON input
$input = json_decode(file_get_contents("php://input"), true);

if (!$input || !isset($input['amount']) || !isset($input['user_id']) || !isset($input['plan_id'])) {
    http_response_code(422);
    echo json_encode([
        "ok" => false,
        "message" => "Missing required fields (amount, user_id, plan_id)"
    ]);
    exit;
}

$amount  = $input['amount'];
$user_id = $input['user_id'];
$plan_id = $input['plan_id'];   // fetched automatically from app shared prefs
$datetime = date("Y-m-d H:i:s");

try {
    $stmt = $pdo->prepare("
        INSERT INTO savings (user_id, plan_id, amount, date_time, created_at) 
        VALUES (?, ?, ?, ?, NOW())
    ");
    $stmt->execute([$user_id, $plan_id, $amount, $datetime]);

    $insertedId = $pdo->lastInsertId();  

    echo json_encode([
        "ok" => true,
        "message" => "Saving added",
        "data" => [
            "id" => (int)$insertedId,
            "user_id" => $user_id,
            "plan_id" => $plan_id,
            "amount" => $amount,
            "inserted_at" => $datetime
        ]
    ]);
} catch (Throwable $e) {
    http_response_code(500);
    echo json_encode([
        "ok" => false,
        "message" => "Insert failed",
        "error" => $e->getMessage()
    ]);
}
