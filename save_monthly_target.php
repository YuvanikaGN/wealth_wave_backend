<?php
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST");

include "dbconnection.php"; // DB connection

// Read raw JSON input
$data = json_decode(file_get_contents("php://input"), true);

if (!isset($data['monthly_target'])) {
    echo json_encode(["success" => false, "message" => "Missing monthly_target"]);
    exit;
}

$monthly_target = $data['monthly_target'];

// Insert into table
$sql = "INSERT INTO save_monthly_target (monthly_target) VALUES ('$monthly_target')";

if (mysqli_query($conn, $sql)) {
    echo json_encode(["success" => true, "message" => "Target saved successfully"]);
} else {
    echo json_encode(["success" => false, "message" => "Error: " . mysqli_error($conn)]);
}

mysqli_close($conn);
?>
