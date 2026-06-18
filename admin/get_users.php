<?php
include "../db_connect.php";

header('Content-Type: application/json');

$result = $conn->query("
SELECT user_id, user_name, user_email, user_role, user_created_at, user_phone
FROM users
ORDER BY user_created_at DESC
");

if (!$result) {
    echo json_encode([
        "status" => "error",
        "message" => "database_error"
    ]);
    exit;
}

$data = [];

while ($row = $result->fetch_assoc()) {
    $data[] = $row;
}

echo json_encode([
    "status" => "success",
    "data" => $data
]);
?>
