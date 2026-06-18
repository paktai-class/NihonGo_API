<?php
include "db_connect.php";

header("Content-Type: application/json");

$base_url = "http://10.167.163.168/nihongo_api/";

// ================= GET OPTIONAL FILTER =================
$search = $_GET['search'] ?? '';
$category_id = $_GET['category_id'] ?? '';

// ================= BASE QUERY =================
$sql = "
SELECT 
    s.service_id,
    s.user_id,
    s.category_id,
    s.service_name,
    s.service_description,
    s.service_address,
    s.service_status,
    s.service_created_at,
    u.user_name,
    sc.category_name
FROM services s
LEFT JOIN users u ON s.user_id = u.user_id
LEFT JOIN service_categories sc ON s.category_id = sc.category_id
WHERE s.service_status = 'pending'
";

// ================= FILTER: SEARCH =================
if (!empty($search)) {
    $search = mysqli_real_escape_string($conn, $search);
    $sql .= " AND s.service_name LIKE '%$search%'";
}

// ================= FILTER: CATEGORY =================
if (!empty($category_id)) {
    $category_id = mysqli_real_escape_string($conn, $category_id);
    $sql .= " AND s.category_id = '$category_id'";
}

// ================= ORDER =================
$sql .= " ORDER BY s.service_created_at DESC";

$result = mysqli_query($conn, $sql);

$data = [];

if ($result) {
    while ($row = mysqli_fetch_assoc($result)) {

        // ================= GET MAIN IMAGE =================
        $service_id = $row['service_id'];

        $img_result = mysqli_query($conn, "
            SELECT document_path 
            FROM service_documents 
            WHERE service_id = $service_id 
            AND document_type = 'service_image'
            LIMIT 1
        ");

        if ($img_result && $img_row = mysqli_fetch_assoc($img_result)) {
            $row['service_image'] = $base_url . $img_row['document_path'];
        } else {
            $row['service_image'] = null;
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

$conn->close();
?>