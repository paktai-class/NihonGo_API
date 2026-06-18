<?php
include "db_connect.php";

header('Content-Type: application/json');

$base_url = "http://10.167.163.168/nihongo_api/";

// ================= SAFE INPUT =================
$user_id = $_POST['user_id'] ?? null;

if (!$user_id) {
    echo json_encode([
        "status" => "error",
        "message" => "missing_user_id",
        "data" => []
    ]);
    exit;
}

// ================= MAIN QUERY =================
$sql = "
SELECT 
    s.service_id,
    s.service_name,
    s.service_description,
    s.service_address,
    s.service_status,
    s.category_id,
    s.service_image,
    sc.category_name
FROM services s
LEFT JOIN service_categories sc ON s.category_id = sc.category_id
WHERE s.user_id = ?
";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

$data = [];

while ($row = $result->fetch_assoc()) {
    $service_id = $row['service_id'];

    if (!empty($row['service_image'])) {
        $row['service_image'] = $base_url . $row['service_image'];
    } else {
        $img_result = $conn->query("SELECT document_path FROM service_documents WHERE service_id = $service_id AND document_type = 'service_image' LIMIT 1");
        if ($img_result && $img_row = $img_result->fetch_assoc()) {
            $row['service_image'] = $base_url . $img_row['document_path'];
        } else {
            $row['service_image'] = null;
        }
    }

    $data[] = $row;
}

// ================= RESPONSE =================
echo json_encode([
    "status" => "success",
    "data" => $data
]);

$conn->close();
?>