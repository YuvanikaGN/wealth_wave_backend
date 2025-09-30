<?php
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

require_once "db.php"; // your db connection

$input = json_decode(file_get_contents("php://input"), true);

// Require id and plan_id
if (!$input || !isset($input['id']) || !isset($input['plan_id'])) {
    http_response_code(422);
    echo json_encode([
        "ok" => false,
        "message" => "Missing required fields (id, plan_id)"
    ]);
    exit;
}

$id = (int)$input['id'];
$plan_id = (int)$input['plan_id'];

try {
    // Delete saving only if it matches id and plan_id
    $stmt = $pdo->prepare("DELETE FROM savings WHERE id = ? AND plan_id = ?");
    $stmt->execute([$id, $plan_id]);

    echo json_encode([
        "ok" => true,
        "message" => "Saving deleted",
        "deleted_id" => $id,
        "plan_id" => $plan_id
    ]);
} catch (Throwable $e) {
    http_response_code(500);
    echo json_encode([
        "ok" => false,
        "message" => "Delete failed",
        "error" => $e->getMessage()
    ]);
}
