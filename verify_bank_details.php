<?php
header("Content-Type: application/json");
error_reporting(E_ALL);
ini_set('display_errors', 1);

// 1. Connect to DB
$host = 'localhost';
$db = 'app_database'; // <-- replace with your DB name
$user = 'root';
$pass = '';

$conn = new mysqli($host, $user, $pass, $db,3307);

// 2. Check DB Connection
if ($conn->connect_error) {
    http_response_code(500);
    echo json_encode(["status" => "error", "message" => "Database connection failed"]);
    exit();
}

// 3. Read POST input (JSON)
$input = json_decode(file_get_contents("php://input"), true);

$acc_number = $input['acc_number'] ?? '';
$ifsc_code = $input['ifsc_code'] ?? '';

// 4. Validate
if (empty($acc_number) || empty($ifsc_code)) {
    http_response_code(400);
    echo json_encode(["status" => "error", "message" => "Missing account number or IFSC code"]);
    exit();
}

// 5. Query DB
$stmt = $conn->prepare("SELECT * FROM bank_details WHERE acc_number = ? AND ifsc_code = ?");
$stmt->bind_param("ss", $acc_number, $ifsc_code);
$stmt->execute();
$result = $stmt->get_result();

// 6. Return response
if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();
    echo json_encode(["status" => "success", "message" => "Bank details verified", "data" => $row]);
} else {
    echo json_encode(["status" => "fail", "message" => "No matching bank details found"]);
}

$stmt->close();
$conn->close();
?>
