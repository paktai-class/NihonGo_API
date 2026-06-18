<?php

header("Content-Type: application/json");
include("db_connect.php");

$base_url = "http://10.167.163.168/nihongo_api/";

$search = $_GET['search'] ?? '';
$category_id = $_GET['category_id'] ?? '';

$sql = "
    SELECT 
        s.service_id,
        s.user_id,
        s.category_id,
        s.service_name,
        s.service_description,
        s.service_address,
        s.service_image,
        s.service_created_at,
        u.user_name
    FROM services s
    JOIN users u ON s.user_id = u.user_id
    WHERE s.service_status = 'approved'
";

if (!empty($search)) {
    $search = mysqli_real_escape_string($conn, $search);
    $sql .= " AND s.service_name LIKE '%$search%'";
}

if (!empty($category_id)) {
    $category_id = mysqli_real_escape_string($conn, $category_id);
    $sql .= " AND s.category_id = '$category_id'";
}

$sql .= " ORDER BY s.service_created_at DESC";

$result = mysqli_query($conn, $sql);

$data = [];

if ($result) {
    while ($row = mysqli_fetch_assoc($result)) {

        if (!empty($row['service_image'])) {
            $row['service_image'] = $base_url . $row['service_image'];
        }

        $data[] = $row;
    }

    echo json_encode([
        "success" => true,
        "data" => $data
    ]);
} else {
    echo json_encode([
        "success" => false,
        "error" => mysqli_error($conn)
    ]);
}
?>