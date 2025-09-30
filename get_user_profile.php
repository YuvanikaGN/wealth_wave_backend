<?php
header('Content-Type: application/json');
// connect as above...
$base_url = "http://192.168.29.60/app_database/";

if(isset($_POST['user_id'])) {
    $user_id = intval($_POST['user_id']);
    // assuming you have a `users` table
    $sql = "SELECT u.id, u.email, u.full_name, u.mobile, p.image_path
            FROM users u
            LEFT JOIN profile_images p ON u.id = p.user_id
            WHERE u.id = $user_id";
    $res = $conn->query($sql);
    if($res && $res->num_rows>0){
        $row = $res->fetch_assoc();
        $image_url = $row['image_path'] ? $base_url . $row['image_path'] : '';
        echo json_encode(['status'=>true,'user'=>$row,'image_url'=>$image_url]);
    } else {
        echo json_encode(['status'=>false,'message'=>'User not found']);
    }
}
$conn->close();
?>
