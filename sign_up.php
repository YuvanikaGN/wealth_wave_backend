<?php
header("Content-Type: application/json");
error_reporting(E_ALL);
ini_set('display_errors', 1);

// 1. Read the raw JSON input
$input = file_get_contents("php://input");
$data = json_decode($input, true);

// 2. Validate JSON input
if (
    isset($data['fullName']) &&
    isset($data['email']) &&
    isset($data['password']) &&
    isset($data['mobile'])
) {
    $fullName = $data['fullName'];
    $email = $data['email'];
    $password = $data['password'];
    $mobile = $data['mobile'];

    // 3. DB config
    $host = "localhost";        // or 127.0.0.1
    $user = "root";             // your XAMPP MySQL username
    $pass = "";                 // your XAMPP MySQL password (empty by default)
    $dbname = "app_database";   // your DB name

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

    // 6. Check if email already exists
    $checkQuery = "SELECT * FROM sign_up WHERE email = ?";
    $stmt = $conn->prepare($checkQuery);
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $checkResult = $stmt->get_result();

    if ($checkResult->num_rows > 0) {
        echo json_encode([
            "status" => "error",
            "message" => "Email already registered"
        ]);
        $stmt->close();
        $conn->close();
        exit;
    }
    $stmt->close();

    // 7. Insert into sign_up table
$insertQuery = "INSERT INTO sign_up (fullName, email, password, mobile, user_id) 
                VALUES (?, ?, ?, ?, NULL)";
$stmt = $conn->prepare($insertQuery);
$stmt->bind_param("ssss", $fullName, $email, $password, $mobile);

if ($stmt->execute()) {
    $insertedId = $conn->insert_id;

    // Update the same row to set user_id = id
    $updateQuery = "UPDATE sign_up SET user_id = id WHERE id = ?";
    $updateStmt = $conn->prepare($updateQuery);
    $updateStmt->bind_param("i", $insertedId);
    $updateStmt->execute();
    $updateStmt->close();

    echo json_encode([
        "status" => "success",
        "message" => "User registered successfully",
        "id" => $insertedId
    ]);
}
 

else {
    echo json_encode([
        "status" => "error",
        "message" => "Registration failed: " . $stmt->error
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
