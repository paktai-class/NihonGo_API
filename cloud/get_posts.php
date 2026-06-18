<?php
include "../db_connect.php";

$result = $conn->query("
SELECT p.*, u.user_name
FROM cloud_posts p
JOIN users u ON p.user_id = u.user_id
ORDER BY p.post_created_at DESC
");

$data = [];

while ($row = $result->fetch_assoc()) {
    $data[] = $row;
}

echo json_encode([
    "status" => "success",
    "data" => $data
]);
?>