<?php
include "../db_connect.php";
include "../functions/add_notification.php";

header('Content-Type: application/json');

$service_id = $_POST['service_id'] ?? null;

if (!$service_id) {
    echo json_encode([
        "status" => "error",
        "message" => "missing_service_id"
    ]);
    exit;
}

$service_id = intval($service_id);

// ================= GET USER_ID FROM SERVICE =================
$result = $conn->query("
    SELECT user_id, service_name 
    FROM services 
    WHERE service_id = $service_id
");

if (!$result || $result->num_rows == 0) {
    echo json_encode([
        "status" => "error",
        "message" => "service_not_found"
    ]);
    exit;
}

$row = $result->fetch_assoc();
$user_id = intval($row['user_id']);
$service_name = $row['service_name'] ?? 'This service';

// prevent broken message / injection
$service_name = htmlspecialchars($service_name, ENT_QUOTES, 'UTF-8');

// ================= UPDATE STATUS =================
$conn->query("
    UPDATE services 
    SET service_status = 'rejected'
    WHERE service_id = $service_id
");

// ================= NOTIFICATION TO ALL USERS =================
$users_result = $conn->query("SELECT user_id FROM users");
if ($users_result) {
    while ($user_row = $users_result->fetch_assoc()) {
        $notify_user_id = intval($user_row['user_id']);
        add_notification(
            $conn,
            $notify_user_id,
            "Service Rejected",
            "$service_name has been rejected. Please avoid visiting this facility.",
            "service"
        );
    }
}

// ================= RESPONSE =================
echo json_encode([
    "status" => "success",
    "message" => "service_rejected"
]);
?>