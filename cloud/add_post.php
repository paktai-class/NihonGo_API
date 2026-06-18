<?php
include "../db_connect.php";

header('Content-Type: application/json');

// ================= SAFE INPUT =================
$user_id = $_POST['user_id'] ?? null;
$post_content = $_POST['post_content'] ?? null;

// validate
if (!$user_id || !$post_content) {
    echo json_encode([
        "status" => "error",
        "message" => "missing_parameters"
    ]);
    exit;
}

// ================= INSERT =================
$stmt = $conn->prepare("
    INSERT INTO cloud_posts (user_id, post_content)
    VALUES (?, ?)
");

$stmt->bind_param("is", $user_id, $post_content);
$stmt->execute();

// ================= RESPONSE =================
echo json_encode([
    "status" => "success",
    "message" => "post_added"
]);
?>