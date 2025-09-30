<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "app_database";

$conn = new mysqli($servername, $username, $password, $dbname,3307);

if ($conn->connect_error) {
    die(json_encode(["success" => false, "message" => "Connection failed"]));
}

$sql = "SELECT amount FROM save_monthly_target LIMIT 1";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();
    echo json_encode(["success" => true, "amount" => $row['amount']]);
} else {
    echo json_encode(["success" => false, "message" => "No target found"]);
}

$conn->close();
?>
