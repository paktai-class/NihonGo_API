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

if (!$service_id || !$user_id) {
    echo json_encode([
        "status" => "error",
        "message" => "missing_required_fields"
    ]);
    exit;
}

$stmt = $conn->prepare("SELECT service_image FROM services WHERE service_id = ? AND user_id = ?");
$stmt->bind_param("ii", $service_id, $user_id);
$stmt->execute();
$result = $stmt->get_result();
$service = $result->fetch_assoc();

if (!$service) {
    echo json_encode([
        "status" => "error",
        "message" => "service_not_found_or_not_owned"
    ]);
    $stmt->close();
    $conn->close();
    exit;
}

$service_image = $service['service_image'];
$stmt->close();

$full_image_path = __DIR__ . "/" . $service_image;
if (!empty($service_image) && file_exists($full_image_path)) {
    @unlink($full_image_path);
}

$doc_result = $conn->query("SELECT document_path FROM service_documents WHERE service_id = $service_id");
if ($doc_result) {
    while ($row = $doc_result->fetch_assoc()) {
        $full_doc_path = __DIR__ . "/" . $row['document_path'];
        if (!empty($row['document_path']) && file_exists($full_doc_path)) {
            @unlink($full_doc_path);
        }
    }
    $conn->query("DELETE FROM service_documents WHERE service_id = $service_id");
}

$delete_stmt = $conn->prepare("DELETE FROM services WHERE service_id = ? AND user_id = ?");
$delete_stmt->bind_param("ii", $service_id, $user_id);

if ($delete_stmt->execute()) {
    if ($delete_stmt->affected_rows > 0) {
        echo json_encode([
            "status" => "success",
            "message" => "service_deleted"
        ]);
    } else {
        echo json_encode([
            "status" => "error",
            "message" => "service_not_deleted"
        ]);
    }
} else {
    echo json_encode([
        "status" => "error",
        "message" => "delete_failed",
        "error" => $delete_stmt->error
    ]);
}

$delete_stmt->close();
$conn->close();
?>