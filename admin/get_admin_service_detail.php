<?php
include "../db_connect.php";

header('Content-Type: application/json');

$base_url = "http://10.167.163.168/nihongo_api/";

$service_id = $_GET['service_id'] ?? null;

if (!$service_id) {
    echo json_encode([
        "status" => "error",
        "message" => "missing_service_id"
    ]);
    exit;
}

$service_id = intval($service_id);

// ===============================
// GET SERVICE
// ===============================
$service = $conn->query("
SELECT s.*, sc.category_name
FROM services s
LEFT JOIN service_categories sc
ON s.category_id = sc.category_id
WHERE s.service_id = $service_id
")->fetch_assoc();

if (!$service) {
    echo json_encode([
        "status" => "error",
        "message" => "service_not_found"
    ]);
    exit;
}

function resolve_path_url($path, $base_url) {
    $clean = trim($path, "`");
    $clean = ltrim($clean, '/');

    if (preg_match('/^https?:\/\//i', $clean)) {
        return $clean;
    }

    return $base_url . $clean;
}

// FIX MAIN IMAGE (SAFE)
if (!empty($service['service_image'])) {
    $service['service_image'] = resolve_path_url($service['service_image'], $base_url);
}

// ===============================
// GET DOCUMENTS (IMAGES + CERTIFICATES)
// ===============================
$images = [];
$certificates = [];

$result = $conn->query("
SELECT document_path, document_type
FROM service_documents
WHERE service_id = $service_id
");

if ($result) {
    while ($row = $result->fetch_assoc()) {

        $path = resolve_path_url($row['document_path'], $base_url);

        if ($row['document_type'] == 'service_image') {
            $images[] = $path;
        }

        if ($row['document_type'] == 'halal_certificate') {
            $certificates[] = $path;
        }
    }
}

// ===============================
// FALLBACK IMAGE (IMPORTANT)
// ===============================
if (empty($images) && !empty($service['service_image'])) {
    $images[] = resolve_path_url($service['service_image'], $base_url);
}

// ===============================
// RESPONSE
// ===============================
echo json_encode([
    "status" => "success",
    "service" => $service,
    "images" => $images,
    "certificates" => $certificates
]);

$conn->close();
?>