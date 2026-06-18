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

if (!$service_id) {
    echo json_encode([
        "status" => "error",
        "message" => "missing_service_id"
    ]);
    exit;
}

if (!isset($_FILES['image']) || $_FILES['image']['error'] !== UPLOAD_ERR_OK) {
    echo json_encode([
        "status" => "error",
        "message" => "missing_image_file"
    ]);
    exit;
}

$upload_dir = __DIR__ . "/uploads/images/";
if (!file_exists($upload_dir)) {
    @mkdir($upload_dir, 0777, true);
}

$file_name = time() . "_" . basename($_FILES["image"]["name"]);
$target_file = $upload_dir . $file_name;
$relative_path = "uploads/images/" . $file_name;

if (!move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {
    echo json_encode([
        "status" => "error",
        "message" => "upload_failed"
    ]);
    exit;
}

$stmt = $conn->prepare("UPDATE services SET service_image = ? WHERE service_id = ?");
$stmt->bind_param("si", $relative_path, $service_id);

if ($stmt->execute()) {
    $response = [
        "status" => "success",
        "message" => "service_image_updated",
        "service_image" => $relative_path
    ];

    $table_check = $conn->query("SHOW TABLES LIKE 'service_documents'");
    if ($table_check && $table_check->num_rows > 0) {
        $escaped_path = $conn->real_escape_string($relative_path);
        $conn->query("INSERT INTO service_documents (service_id, document_type, document_path, created_at) VALUES ($service_id, 'service_image', '$escaped_path', NOW())");
    }

    echo json_encode($response);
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