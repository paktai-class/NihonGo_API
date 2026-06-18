<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: Content-Type");
header("Access-Control-Allow-Methods: POST, OPTIONS");

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    exit(0);
}

include "db_connect.php";
header("Content-Type: application/json");

$service_id = $_POST['service_id'] ?? null;
$user_id = $_POST['user_id'] ?? null;
$category_id = $_POST['category_id'] ?? null;
$service_name = $_POST['service_name'] ?? null;
$service_description = $_POST['service_description'] ?? null;
$service_address = $_POST['service_address'] ?? null;

if (!$service_id || !$user_id || !$category_id || !$service_name || !$service_description || !$service_address) {
    echo json_encode([
        "status" => "error",
        "message" => "missing_required_fields"
    ]);
    exit;
}

$stmt = $conn->prepare("UPDATE services SET category_id = ?, service_name = ?, service_description = ?, service_address = ? WHERE service_id = ? AND user_id = ?");
$stmt->bind_param("isssii", $category_id, $service_name, $service_description, $service_address, $service_id, $user_id);

if ($stmt->execute()) {
    if ($stmt->affected_rows > 0) {
        echo json_encode([
            "status" => "success",
            "message" => "service_updated"
        ]);
    } else {
        echo json_encode([
            "status" => "error",
            "message" => "service_not_found_or_not_owned"
        ]);
    }
} else {
    echo json_encode([
        "status" => "error",
        "message" => "update_failed",
        "error" => $stmt->error
    ]);
}

$stmt->close();
$conn->close();
?>