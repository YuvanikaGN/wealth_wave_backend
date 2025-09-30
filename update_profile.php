<?php
header('Content-Type: application/json');
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Database connection details
$host = "localhost";
$username = "root";
$password = "";
$dbname = "app_database";
$port = 3307;

$conn = new mysqli($host, $username, $password, $dbname, $port);
if ($conn->connect_error) {
    http_response_code(500);
    echo json_encode(["status" => false, "message" => "Database connection failed"]);
    exit();
}

// Read raw POST data
$input = file_get_contents('php://input');
$data = json_decode($input, true);

if (!$data) {
    http_response_code(400);
    echo json_encode(["status" => false, "message" => "Invalid JSON input"]);
    exit();
}

// Extract fields
$email = trim($data['email'] ?? '');
$fullName = trim($data['fullName'] ?? '');
$mobile = trim($data['mobile'] ?? '');

// Validate
if (empty($email) || empty($fullName) || empty($mobile)) {
    http_response_code(400);
    echo json_encode(["status" => false, "message" => "All fields are required"]);
    exit();
}

// Update user data
$sql = "UPDATE sign_up SET fullName = ?, mobile = ? WHERE LOWER(email) = LOWER(?)";
$stmt = $conn->prepare($sql);
$stmt->bind_param("sss", $fullName, $mobile, $email);
$stmt->execute();

if ($stmt->affected_rows > 0) {
    // Fetch updated data
    $selectSql = "SELECT fullName, email, mobile FROM sign_up WHERE LOWER(email) = LOWER(?)";
    $selectStmt = $conn->prepare($selectSql);
    $selectStmt->bind_param("s", $email);
    $selectStmt->execute();
    $result = $selectStmt->get_result();
    $updatedUser = $result->fetch_assoc();

    echo json_encode([
        "status" => true,
        "message" => "Profile updated successfully",
        "data" => $updatedUser
    ]);
} else {
    echo json_encode(["status" => false, "message" => "No changes made or user not found"]);
}

$stmt->close();
$conn->close();
?>
