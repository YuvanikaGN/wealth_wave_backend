<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *'); // for local testing
header('Access-Control-Allow-Headers: Content-Type');
header('Access-Control-Allow-Methods: POST, OPTIONS');

// Handle preflight OPTIONS request
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

$host = "localhost";
$user = "root";
$pass = "";
$dbname = "app_database";
$port = 3307;

$conn = new mysqli($host, $user, $pass, $dbname, $port);
if ($conn->connect_error) {
    http_response_code(500);
    echo json_encode(["ok" => false, "message" => "DB connection failed: " . $conn->connect_error]);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(["ok" => false, "message" => "Only POST allowed"]);
    exit;
}

// Read raw input JSON
$raw = file_get_contents('php://input');
$data = json_decode($raw, true);

if (!is_array($data)) {
    http_response_code(400);
    echo json_encode(["ok" => false, "message" => "Invalid JSON"]);
    exit;
}

$user_id = intval($data['user_id'] ?? 0);
$id = intval($data['id'] ?? 0);

if ($user_id <= 0 || $id <= 0) {
    http_response_code(400);
    echo json_encode(["ok" => false, "message" => "user_id and id are required"]);
    exit;
}

// 1) Check record existence
$chk = $conn->prepare("SELECT id FROM transactions WHERE id = ? AND user_id = ?");
$chk->bind_param("ii", $id, $user_id);
$chk->execute();
$chk->store_result();

if ($chk->num_rows === 0) {
    http_response_code(404);
    echo json_encode(["ok" => false, "message" => "Transaction not found for this user"]);
    $chk->close();
    $conn->close();
    exit;
}
$chk->close();

// 2) Perform delete
$stmt = $conn->prepare("DELETE FROM transactions WHERE id = ? AND user_id = ?");
$stmt->bind_param("ii", $id, $user_id);

if ($stmt->execute()) {
    if ($stmt->affected_rows > 0) {
        echo json_encode(["ok" => true, "deleted_id" => $id]);
    } else {
        http_response_code(500);
        echo json_encode(["ok" => false, "message" => "Delete failed: no rows affected"]);
    }
} else {
    http_response_code(500);
    echo json_encode(["ok" => false, "message" => "Delete failed", "error" => $stmt->error]);
}

$stmt->close();
$conn->close();
