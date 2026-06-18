<?php
include "../db_connect.php";

header('Content-Type: application/json');

$sql = "
SELECT hk.*, c.category_name
FROM halal_knowledge hk
LEFT JOIN category c ON hk.category_id = c.category_id
ORDER BY hk.knowledge_created_at DESC
";

$result = $conn->query($sql);

// ================= SAFETY CHECK =================
if (!$result) {
    echo json_encode([
        "status" => "error",
        "message" => "query_failed",
        "error" => $conn->error,
        "data" => []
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