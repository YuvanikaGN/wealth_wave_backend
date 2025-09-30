<?php
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

require_once "db.php"; // include db connection

$user_id = $_GET['user_id'] ?? null;
$plan_id = $_GET['plan_id'] ?? null; // new param for selected plan

try {
    if ($user_id && $plan_id) {
        // Fetch all savings for this user and plan
        $stmt = $pdo->prepare("SELECT id, user_id, plan_id, amount, date_time, created_at FROM savings WHERE user_id = ? AND plan_id = ? ORDER BY id DESC");
        $stmt->execute([$user_id, $plan_id]);
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // Calculate total savings for this plan
        $totalSavings = 0;
        foreach ($rows as $row) {
            $totalSavings += floatval($row['amount']);
        }

        echo json_encode([
            "ok" => true,
            "total_savings" => $totalSavings,
            "data" => $rows
        ]);

    } else {
        echo json_encode([
            "ok" => false,
            "message" => "Missing user_id or plan_id"
        ]);
    }

} catch (Throwable $e) {
    http_response_code(500);
    echo json_encode([
        "ok" => false,
        "message" => "Fetch failed",
        "error" => $e->getMessage()
    ]);
}
