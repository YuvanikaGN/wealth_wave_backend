<?php
$servername = "localhost";
$username = "root";
$password = ""; // your XAMPP MySQL password
$dbname = "app_database";

$conn = new mysqli($servername, $username, $password, $dbname,3307);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$data = json_decode(file_get_contents('php://input'), true);
$plan_id = $data['id'];
$user_id = $data['user_id'];

$stmt = $conn->prepare("DELETE FROM user_details WHERE id = ? AND user_id = ?");
$stmt->bind_param("ii", $plan_id, $user_id);

$response = array();

if($stmt->execute()){
    $response['success'] = true;
    $response['message'] = "Plan deleted successfully";
} else {
    $response['success'] = false;
    $response['message'] = "Failed to delete plan";
}

header('Content-Type: application/json');
echo json_encode($response);
?>
