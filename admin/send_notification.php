<?php
include "../db_connect.php";
include "../functions/add_notification.php";

header('Content-Type: application/json');

$admin_id = $_POST['admin_id'] ?? null;
$user_id = $_POST['user_id'] ?? null;
$title = $_POST['title'] ?? null;
$message = $_POST['message'] ?? null;

if (!$admin_id || !$user_id || !$title || !$message) {
    echo json_encode([
        "status" => "error",
        "message" => "missing_required_fields"
    ]);
    exit;
}

// Verify admin exists
$admin = $conn->query("SELECT user_id FROM users WHERE user_id = $admin_id AND user_role = 'admin'")->fetch_assoc();

if (!$admin) {
    echo json_encode([
        "status" => "error",
        "message" => "admin_not_found"
    ]);
    exit;
}

// Verify user exists
$user = $conn->query("SELECT user_id FROM users WHERE user_id = $user_id")->fetch_assoc();

if (!$user) {
    echo json_encode([
        "status" => "error",
        "message" => "user_not_found"
    ]);
    exit;
}

// Add notification
add_notification($conn, $user_id, $title, $message, "admin");

echo json_encode([
    "status" => "success",
    "message" => "notification_sent"
]);
?>
