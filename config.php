<?php
$host = "localhost";
$db_name = "app_database";
$username = "root";
$password = "";
$port = 3307;

try {
    $conn = new PDO(
        "mysql:host=$host;port=$port;dbname=$db_name;charset=utf8",
        $username,
        $password,
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
    );
} catch(PDOException $e) {
    echo json_encode(["status" => "error", "message" => $e->getMessage()]);
    exit();
}
?>
