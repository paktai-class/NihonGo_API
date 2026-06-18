<?php

header("Content-Type: application/json");
include "db_connect.php";

$base_url = "http://10.167.163.168/nihongo_api/";

$sql = "
    SELECT 
        s.service_id,
        s.service_name,
        s.service_description,
        s.service_address,
        s.service_image,
        s.service_status AS status,
        s.service_created_at AS created_at,
        u.user_name,
        c.category_name
    FROM services s
    LEFT JOIN users u ON s.user_id = u.user_id
    LEFT JOIN service_categories c ON s.category_id = c.category_id
    WHERE s.service_status IN ('pending', 'rejected')
    ORDER BY s.service_created_at DESC
";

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
?>