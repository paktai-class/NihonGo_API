<?php
include "db_connect.php";

header("Content-Type: application/json");

$notification_id = $_POST['notification_id'] ?? null;

if (!$notification_id) {
    echo json_encode([
        "status" => "error",
        "message" => "missing_notification_id"
    ]);
    exit;
}

$stmt = $conn->prepare("
UPDATE notifications
SET notification_status = 'read'
WHERE notification_id = ?
");

$stmt->bind_param("i", $notification_id);

if ($stmt->execute()) {
    echo json_encode([
        "status" => "success",
        "message" => "marked_as_read"
    ]);
} else {
    echo json_encode([
        "status" => "error",
        "message" => "update_failed"
    ]);
}

$stmt->close();
$conn->close();
?>