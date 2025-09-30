<?php
header('Content-Type: application/json');

// DB connection
$servername = "localhost";
$username = "root";
$password = ""; // your DB password
$dbname = "app_database";

$conn = new mysqli($servername, $username, $password, $dbname,3307);
if ($conn->connect_error) {
    die(json_encode(['status' => false, 'message' => 'Database connection failed']));
}

// Check for POST data
if (isset($_POST['user_id']) && isset($_FILES['profile_image'])) {
    $user_id = intval($_POST['user_id']);
    $file = $_FILES['profile_image'];

    $target_dir = "uploads/profile_images/";
    if (!file_exists($target_dir)) {
        mkdir($target_dir, 0777, true); // create directory if not exists
    }

    $filename = $user_id . "_" . time() . "_" . basename($file['name']);
    $target_file = $target_dir . $filename;

    if (move_uploaded_file($file['tmp_name'], $target_file)) {

        // Check if a profile image already exists
        $checkSql = "SELECT * FROM profile_images WHERE user_id = $user_id";
        $result = $conn->query($checkSql);

        if ($result->num_rows > 0) {
            // Update existing image
            $updateSql = "UPDATE profile_images SET image_path='$target_file', created_at=NOW() WHERE user_id=$user_id";
            $conn->query($updateSql);
        } else {
            // Insert new image
            $insertSql = "INSERT INTO profile_images (user_id, image_path) VALUES ($user_id, '$target_file')";
            $conn->query($insertSql);
        }

        echo json_encode([
            'status' => true,
            'message' => 'Profile image uploaded successfully',
            'image_path' => $target_file
        ]);

    } else {
        echo json_encode(['status' => false, 'message' => 'Failed to upload image']);
    }

} else {
    echo json_encode(['status' => false, 'message' => 'Invalid parameters']);
}

$conn->close();
?>
