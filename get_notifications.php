<?php
include "db_connect.php";

header("Content-Type: application/json");

$user_id = $_POST['user_id'] ?? null;

if (!$user_id) {
    echo json_encode([
        "status" => "error",
        "message" => "missing_user_id"
    ]);
    exit;
}

$stmt = $conn->prepare("
SELECT 
notification_id,
notification_title,
notification_message,
notification_type,
notification_status,
created_at
FROM notifications
WHERE user_id = ?
ORDER BY created_at DESC
");

$stmt->bind_param("i", $user_id);
$stmt->execute();

$result = $stmt->get_result();

$data = [];

while ($row = $result->fetch_assoc()) {
    $data[] = $row;
}

echo json_encode([
    "status" => "success",
    "data" => $data
]);

$stmt->close();
$conn->close();
?>