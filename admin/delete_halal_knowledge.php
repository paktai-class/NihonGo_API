<?php
include "../db_connect.php";

header('Content-Type: application/json');

$knowledge_id = $_POST['knowledge_id'] ?? null;

if (!$knowledge_id) {
    echo json_encode([
        "status" => "error",
        "message" => "missing_knowledge_id"
    ]);
    exit;
}

$knowledge_id = intval($knowledge_id);

$stmt = $conn->prepare("
DELETE FROM halal_knowledge
WHERE knowledge_id = ?
");

$stmt->bind_param("i", $knowledge_id);
$stmt->execute();

echo json_encode([
    "status" => "success",
    "message" => "knowledge_deleted"
]);
?>