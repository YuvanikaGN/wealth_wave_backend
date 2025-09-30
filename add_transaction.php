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

// 3. Get raw JSON input
$raw = file_get_contents('php://input');
$data = json_decode($raw, true);

// 4. Validate JSON
if (!$data) {
    echo json_encode(["ok"=>false, "message"=>"Invalid JSON"]);
    exit;
}

// 5. Extract fields safely
$user_id   = intval($data['user_id'] ?? 0);
$amount    = floatval($data['amount'] ?? 0);
$category  = trim($data['category'] ?? '');
$mode      = trim($data['mode'] ?? '');
$note      = trim($data['note'] ?? '');
$is_income = intval($data['is_income'] ?? 1);

// 6. Validate required fields
if ($user_id <= 0 || $amount <= 0 || $category === '' || $mode === '') {
    echo json_encode(["ok"=>false, "message"=>"Missing required fields"]);
    exit;
}

// 7. Insert transaction
$stmt = $conn->prepare("INSERT INTO transactions (user_id, amount, category, mode, note, is_income) VALUES (?,?,?,?,?,?)");
$stmt->bind_param("idsssi", $user_id, $amount, $category, $mode, $note, $is_income);

if ($stmt->execute()) {
    $id = $stmt->insert_id;

    // Get created_at if you have a TIMESTAMP column
    $result = $conn->query("SELECT created_at FROM transactions WHERE id = $id");
    $row = $result->fetch_assoc();

    echo json_encode(["ok"=>true, "id"=>$id, "created_at"=>$row['created_at'] ?? null]);
} else {
    echo json_encode(["ok"=>false, "message"=>"Insert failed", "error"=>$stmt->error]);
}

$stmt->close();
$conn->close();
?>
