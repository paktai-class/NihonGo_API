<?php
include "db_connect.php";

header('Content-Type: application/json');

$user_id = $_POST['user_id'] ?? null;

if (!$user_id) {
    echo json_encode([
        "status" => "error",
        "message" => "missing_user_id",
        "data" => []
    ]);
    exit;
}

$data = [];

/* ================= SERVICES ================= */
$sql_services = "
SELECT 
    uf.item_id as service_id,
    s.service_name,
    s.service_address,
    s.service_status,
    'service' as item_type
FROM user_favourites uf
JOIN services s ON uf.item_id = s.service_id
WHERE uf.user_id = '$user_id'
AND uf.item_type = 'service'
";

$result1 = mysqli_query($conn, $sql_services);

if ($result1) {
    while ($row = mysqli_fetch_assoc($result1)) {
        $data[] = $row;
    }
}

/* ================= KNOWLEDGE ================= */
$sql_knowledge = "
SELECT 
    uf.item_id as knowledge_id,
    hk.knowledge_title,
    hk.knowledge_content,
    'knowledge' as item_type
FROM user_favourites uf
JOIN halal_knowledge hk ON uf.item_id = hk.knowledge_id
WHERE uf.user_id = '$user_id'
AND uf.item_type = 'knowledge'
";

$result2 = mysqli_query($conn, $sql_knowledge);

if ($result2) {
    while ($row = mysqli_fetch_assoc($result2)) {
        $data[] = $row;
    }
}

echo json_encode([
    "status" => "success",
    "data" => $data
]);
?>