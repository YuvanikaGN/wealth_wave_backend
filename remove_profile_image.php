<?php
header('Content-Type: application/json');
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "app_database";

$conn = new mysqli($servername, $username, $password, $dbname, 3307);
if ($conn->connect_error) {
    die(json_encode(['status' => false, 'message' => 'DB connection failed']));
}

if (isset($_POST['user_id'])) {
    $user_id = intval($_POST['user_id']);
    $sql = "UPDATE profile_images SET image_path = '' WHERE user_id = $user_id";
    if ($conn->query($sql)) {
        echo json_encode(['status' => true, 'message' => 'Profile image removed']);
    } else {
        echo json_encode(['status' => false, 'message' => 'Failed to update']);
    }
} else {
    echo json_encode(['status' => false, 'message' => 'Invalid params']);
}

$conn->close();
?>
