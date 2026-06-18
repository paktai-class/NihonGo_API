<?php

header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");

include "db_connect.php";

// ===============================
// GET PARAMETER
// ===============================
$category_id = isset($_GET['category_id']) ? $_GET['category_id'] : "";

// ===============================
// QUERY
// ===============================
if ($category_id == "") {

    // if no category selected, return all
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
        ORDER BY hk.knowledge_created_at DESC
    ";

} else {

    // filter by category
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
        WHERE hk.category_id = '$category_id'
        ORDER BY hk.knowledge_created_at DESC
    ";
}

$result = mysqli_query($conn, $sql);

$data = [];

if ($result) {
    while ($row = mysqli_fetch_assoc($result)) {
        $data[] = $row;
    }

    echo json_encode([
        "status" => "success",
        "data" => $data
    ]);
} else {
    echo json_encode([
        "status" => "error",
        "message" => mysqli_error($conn),
        "data" => []
    ]);
}

$conn->close();
?>