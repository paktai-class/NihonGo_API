<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: Content-Type");
header("Access-Control-Allow-Methods: POST, OPTIONS");

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    exit(0);
}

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

$stmt = $conn->prepare("DELETE FROM notifications WHERE notification_id = ?");
$stmt->bind_param("i", $notification_id);

if ($stmt->execute()) {
    if ($stmt->affected_rows > 0) {
        echo json_encode([
            "status" => "success",
            "message" => "notification_deleted"
        ]);
    } else {
        echo json_encode([
            "status" => "error",
            "message" => "notification_not_found"
        ]);
    }
} else {
    echo json_encode([
        "status" => "error",
        "message" => "delete_failed",
        "error" => $stmt->error
    ]);
}

$stmt->close();
$conn->close();
?>