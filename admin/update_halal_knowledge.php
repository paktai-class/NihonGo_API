<?php
include "../db_connect.php";

header('Content-Type: application/json');

$knowledge_id = $_POST['knowledge_id'] ?? null;
$knowledge_title = $_POST['knowledge_title'] ?? null;
$knowledge_content = $_POST['knowledge_content'] ?? null;

if (!$knowledge_id || !$knowledge_title || !$knowledge_content) {
    echo json_encode([
        "status" => "error",
        "message" => "missing_parameters"
    ]);
    exit;
}

$knowledge_id = intval($knowledge_id);

$stmt = $conn->prepare("
UPDATE halal_knowledge
SET knowledge_title = ?, knowledge_content = ?
WHERE knowledge_id = ?
");

$stmt->bind_param("ssi", $knowledge_title, $knowledge_content, $knowledge_id);
$stmt->execute();

echo json_encode([
    "status" => "success",
    "message" => "knowledge_updated"
]);
?>