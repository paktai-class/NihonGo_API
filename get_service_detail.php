<?php
include "db_connect.php";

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

$query = $conn->query("
SELECT 
    s.service_id,
    s.service_name,
    s.service_description,
    s.service_address,
    s.service_image,
    s.service_status AS status,
    s.company_name,
    s.price_range,
    s.availability,
    s.phone,
    s.email,
    s.whatsapp,
    s.certification_body,
    s.certificate_valid_until,
    s.declared_by,
    s.latitude,
    s.longitude,
    sc.category_name
FROM services s
LEFT JOIN service_categories sc
ON s.category_id = sc.category_id
WHERE s.service_id = $service_id
");

$service = $query ? $query->fetch_assoc() : null;

if (!$service) {
    echo json_encode([
        "status" => "error",
        "message" => "service_not_found"
    ]);
    exit;
}

// ================= FIX SERVICE IMAGE =================
if (!empty($service['service_image'])) {

    // avoid duplicate full URL
    if (
        strpos($service['service_image'], 'http://') !== 0 &&
        strpos($service['service_image'], 'https://') !== 0
    ) {
        $service['service_image'] =
            $base_url . ltrim($service['service_image'], '/');
    }
}

$images = [];
$certificates = [];
$debug_documents = [];

// ================= GET DOCUMENTS =================
$result = $conn->query("
SELECT 
    document_id,
    document_type,
    document_path
FROM service_documents
WHERE service_id = $service_id
");

if ($result) {

    while ($row = $result->fetch_assoc()) {

        // DEBUG OUTPUT
        $debug_documents[] = $row;

        $document_type = strtolower(trim($row['document_type']));
        $document_path = $row['document_path'];

        // FIX URL
        if (
            strpos($document_path, 'http://') !== 0 &&
            strpos($document_path, 'https://') !== 0
        ) {
            $document_path =
                $base_url . ltrim($document_path, '/');
        }

        // ================= FLEXIBLE IMAGE TYPES =================
        if (
            $document_type == 'service_image' ||
            $document_type == 'image' ||
            $document_type == 'photo' ||
            $document_type == 'service photo' ||
            $document_type == 'service-photo'
        ) {
            $images[] = $document_path;
        }

        // ================= CERTIFICATE TYPES =================
        if (
            $document_type == 'halal_certificate' ||
            $document_type == 'certificate'
        ) {
            $certificates[] = $document_path;
        }
    }
}

// ================= FALLBACK TO MAIN SERVICE IMAGE =================
if (empty($images) && !empty($service['service_image'])) {
    $images[] = $service['service_image'];
}

echo json_encode([
    "status" => "success",
    "service" => $service,
    "images" => $images,
    "certificates" => $certificates,

    // TEMP DEBUG
    "debug_documents" => $debug_documents
]);
?>