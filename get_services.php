<?php
include "db_connect.php";

$search = $_GET['search'] ?? '';
$category_id = $_GET['category_id'] ?? '';

$query = "
SELECT s.*, sc.category_name
FROM services s
JOIN service_categories sc
ON s.category_id = sc.category_id
WHERE s.service_status = 'approved'
";

$params = [];
$types = '';

if (!empty($search)) {
    $query .= " AND s.service_name LIKE ?";
    $params[] = '%' . $search . '%';
    $types .= 's';
}

if (!empty($category_id)) {
    $query .= " AND s.category_id = ?";
    $params[] = $category_id;
    $types .= 'i';
}

$stmt = $conn->prepare($query);

if (!empty($params)) {
    $stmt->bind_param($types, ...$params);
}

$stmt->execute();
$result = $stmt->get_result();

$data = [];

while ($row = $result->fetch_assoc()) {
    $data[] = $row;
}

echo json_encode([
    "status" => "success",
    "data" => $data
]);
?>