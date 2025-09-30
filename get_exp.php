<?php
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "app_database";
$port = 3307;

// 1. Create DB connection (MySQLi)
$conn = new mysqli($host, $user, $pass, $dbname, $port);

// 2. Check connection
if ($conn->connect_error) {
    die(json_encode(["ok"=>false, "message"=>"Connection failed: " . $conn->connect_error]));
}

$user_id = intval($_GET['user_id'] ?? 0);
if ($user_id <= 0) {
  echo json_encode(["ok"=>false, "message"=>"user_id required"]);
  exit;
}

try {
  $stmt = $pdo->prepare("SELECT id, user_id, amount, category, mode, note, is_income, created_at
                         FROM exp
                         WHERE user_id = ?
                         ORDER BY id DESC");
  $stmt->execute([$user_id]);
  $rows = $stmt->fetchAll();
  echo json_encode($rows);
} catch (Throwable $e) {
  http_response_code(500);
  echo json_encode(["ok"=>false, "message"=>"Fetch failed","error"=>$e->getMessage()]);
}
