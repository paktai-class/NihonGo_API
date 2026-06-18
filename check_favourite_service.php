<?php
include "db_connect.php";

header('Content-Type: application/json');

// ================= SAFE INPUT =================
$user_id = $_POST['user_id'] ?? null;
$service_id = $_POST['service_id'] ?? null;

if (!$user_id || !$service_id) {
    echo json_encode([
        "status" => "error",
        "message" => "missing_parameters"
    ]);
    exit;
}

// ================= QUERY =================
$result = mysqli_query($conn, "
SELECT * FROM user_favourites
WHERE user_id='$user_id'
AND item_type='service'
AND item_id='$service_id'
");

$is_favourite = mysqli_num_rows($result) > 0;

// ================= RESPONSE =================
echo json_encode([
    "status" => "success",
    "is_favourite" => $is_favourite
]);
?>