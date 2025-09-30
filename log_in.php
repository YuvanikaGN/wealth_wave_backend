<?php
header("Content-Type: application/json");
error_reporting(E_ALL);
ini_set('display_errors', 1);

// 1. Read the raw JSON input
$input = file_get_contents("php://input");
$data = json_decode($input, true);

// 2. Validate JSON input
if (
    isset($data['email']) &&
    isset($data['password'])
) {
    $email = $data['email'];
    $password = $data['password'];

    // 3. DB config
    $host = "localhost";
    $user = "root";
    $pass = "";
    $dbname = "app_database";

    // 4. Create DB connection
    $conn = new mysqli($host, $user, $pass, $dbname, 3307);

    // 5. Check connection
    if ($conn->connect_error) {
        echo json_encode([
            "status" => "error",
            "message" => "Connection failed: " . $conn->connect_error
        ]);
        exit;
    }

    // 6. Check if email exists
    $checkQuery = "SELECT * FROM sign_up WHERE email = ?";
    $stmt = $conn->prepare($checkQuery);
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    // 7. If email not found
    if ($result->num_rows === 0) {
        echo json_encode([
            "status" => "error",
            "message" => "Email not found. Please sign up first."
        ]);
        $stmt->close();
        $conn->close();
        exit;
    }

    // 8. Email found, now verify password
    $user = $result->fetch_assoc();
    if ($user['password'] === $password) {
        echo json_encode([
            "status" => "success",
            "message" => "Login successful",
            "userId" => (int)$user['id'],           // <--- Added userId here
            "fullName" => $user['fullName'],
            "email" => $user['email'],
            "mobile" => $user['mobile']
        ]);
    } else {
        echo json_encode([
            "status" => "error",
            "message" => "Incorrect password"
        ]);
    }

    $stmt->close();
    $conn->close();
} else {
    echo json_encode([
        "status" => "error",
        "message" => "Invalid or missing input fields"
    ]);
}
?>
