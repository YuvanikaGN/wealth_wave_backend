<?php
include 'includes/dbconnection.php';


header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: *");
header("Content-Type: application/json");
$conn = new mysqli("localhost", "root", "", "app_database",3307);

$data = json_decode(file_get_contents("php://input"));

$email = $data->email;
$otp = $data->otp;

$query = "SELECT otp, created_at FROM otp_verification WHERE email = '$email'";
$result = $conn->query($query);

if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();
    $storedOtp = $row['otp'];
    $createdAt = strtotime($row['created_at']);

    if ((time() - $createdAt) > 300) { // 5 mins
        echo json_encode(["status" => "error", "message" => "OTP expired"]);
    } else if ($otp === $storedOtp) {
        echo json_encode(["status" => "success", "message" => "OTP verified"]);
    } else {
        echo json_encode(["status" => "error", "message" => "Incorrect OTP"]);
    }
} else {
    echo json_encode(["status" => "error", "message" => "No OTP found"]);
}





// Save or update OTP
$checkQuery = "SELECT * FROM otp_verification WHERE email = '$email'";
$result = $conn->query($checkQuery);

if ($result->num_rows > 0) {
    $update = "UPDATE otp_verification SET otp='$otp', created_at=NOW() WHERE email='$email'";
    $conn->query($update);
} else {
    $insert = "INSERT INTO otp_verification (email, otp) VALUES ('$email', '$otp')";
    $conn->query($insert);
}
?>
