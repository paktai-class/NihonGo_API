<?php
include "../db_connect.php";

header('Content-Type: application/json');

$admin_id = $_POST['admin_id'] ?? null;
$category_id = $_POST['category_id'] ?? null;
$knowledge_title = $_POST['knowledge_title'] ?? null;
$knowledge_content = $_POST['knowledge_content'] ?? null;

if (!$admin_id || !$category_id || !$knowledge_title || !$knowledge_content) {
    echo json_encode([
        "status" => "error",
        "message" => "missing_required_fields"
    ]);
    exit;
}

$knowledge_image = null;

if (isset($_FILES['knowledge_image']) && $_FILES['knowledge_image']['error'] == 0) {

    $target_dir = "../uploads/knowledge/";

    if (!is_dir($target_dir)) {
        mkdir($target_dir, 0755, true);
    }

    $file_name = time() . "_" . basename($_FILES["knowledge_image"]["name"]);
    $target_file = $target_dir . $file_name;

    if (move_uploaded_file($_FILES["knowledge_image"]["tmp_name"], $target_file)) {
        $knowledge_image = "uploads/knowledge/" . $file_name;
    }
}

$stmt = $conn->prepare("
INSERT INTO halal_knowledge
(admin_id, category_id, knowledge_title, knowledge_content, knowledge_image)
VALUES (?, ?, ?, ?, ?)
");

$stmt->bind_param(
    "iisss",
    $admin_id,
    $category_id,
    $knowledge_title,
    $knowledge_content,
    $knowledge_image
);

if ($stmt->execute()) {
    echo json_encode([
        "status" => "success",
        "message" => "knowledge_added"
    ]);
} else {
    echo json_encode([
        "status" => "error",
        "message" => $stmt->error
    ]);
}
?>