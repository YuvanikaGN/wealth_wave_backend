<?php
header('Content-Type: application/json');
include 'config.php'; // Your PDO connection

// Optional: get user_id from query string
$user_id = isset($_GET['user_id']) ? intval($_GET['user_id']) : 0;

if ($user_id > 0) {
    $stmt = $conn->prepare("SELECT id, user_id, amount, category, mode, note, is_income, created_at FROM transactions WHERE user_id = ?");
    $stmt->execute([$user_id]);
} else {
    $stmt = $conn->prepare("SELECT id, user_id, amount, category, mode, note, is_income, created_at FROM transactions");
    $stmt->execute();
}

// Fetch all results as associative array
$transactions = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Output JSON
echo json_encode($transactions);
?>
