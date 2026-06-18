<?php

header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");

include "db_connect.php";

// ===============================
// GET SERVICE CATEGORIES
// ===============================
$sql = "SELECT category_id, category_name FROM service_categories ORDER BY category_name ASC";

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