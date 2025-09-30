<?php
$servername = "localhost";
$username = "root"; // default XAMPP user
$password = "";     // default is empty
$dbname = "app_database";

$conn = new mysqli($servername, $username, $password, $dbname,3307);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
