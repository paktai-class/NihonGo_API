<?php

header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");

include "db_connect.php";

// ===============================
// GET PARAMETER
// ===============================
$knowledge_id = isset($_GET['knowledge_id']) ? $_GET['knowledge_id'] : "";

// ===============================
// VALIDATION
// ===============================
if ($knowledge_id == "") {
    echo json_encode([
        "status" => "error",
        "message" => "missing_knowledge_id"
    ]);
    exit;
}

// ===============================
// QUERY DETAIL
// ===============================
$sql = "
    SELECT 
        hk.knowledge_id,
        hk.knowledge_title,
        hk.knowledge_content,
        hk.knowledge_image,
        hk.knowledge_created_at,
        c.category_name
    FROM halal_knowledge hk
    LEFT JOIN category c ON hk.category_id = c.category_id
    WHERE hk.knowledge_id = '$knowledge_id'
    LIMIT 1
";

$result = mysqli_query($conn, $sql);

// ===============================
// RESPONSE
// ===============================
if ($result && mysqli_num_rows($result) > 0) {

    $row = mysqli_fetch_assoc($result);

    echo json_encode([
        "status" => "success",
        "data" => $row
    ]);

} else {

    echo json_encode([
        "status" => "error",
        "message" => "knowledge_not_found"
    ]);
}

$conn->close();
?>