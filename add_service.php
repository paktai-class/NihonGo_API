<?php
include "db_connect.php";

header("Content-Type: application/json");

// ================= SAFE INPUT =================
$user_id = $_POST['user_id'] ?? null;
$category_id = $_POST['category_id'] ?? null;

$service_name = $_POST['service_name'] ?? null;
$service_description = $_POST['service_description'] ?? null;
$service_address = $_POST['service_address'] ?? null;

$company_name = $_POST['company_name'] ?? null;
$registration_number = $_POST['registration_number'] ?? null;
$price_range = $_POST['price_range'] ?? null;
$availability = $_POST['availability'] ?? null;

$latitude = $_POST['latitude'] ?? null;
$longitude = $_POST['longitude'] ?? null;

$phone = $_POST['phone'] ?? null;
$email = $_POST['email'] ?? null;
$whatsapp = $_POST['whatsapp'] ?? null;

$certification_body = $_POST['certification_body'] ?? null;
$certificate_valid_until = $_POST['certificate_valid_until'] ?? null;
$declared_by = $_POST['declared_by'] ?? null;

// ================= VALIDATION =================
if (!$user_id || !$category_id || !$service_name) {
    echo json_encode([
        "status" => "error",
        "message" => "missing_required_fields"
    ]);
    exit;
}

// ================= IMAGE UPLOAD =================
$service_image_path = null;

if (isset($_FILES['service_image']) && $_FILES['service_image']['error'] == 0) {

    $upload_base = __DIR__ . "/uploads/images/";

    if (!file_exists($upload_base)) {
        @mkdir($upload_base, 0777, true);
    }

    $file_name = time() . "_" . basename($_FILES["service_image"]["name"]);
    $target_file = $upload_base . $file_name;

    if (move_uploaded_file($_FILES["service_image"]["tmp_name"], $target_file)) {
        $service_image_path = "uploads/images/" . $file_name;
    }
}

// ================= INSERT QUERY =================
$stmt = $conn->prepare("
INSERT INTO services (
    user_id,
    category_id,
    service_name,
    service_description,
    service_address,
    service_status,
    service_created_at,
    service_image,
    company_name,
    registration_number,
    price_range,
    availability,
    latitude,
    longitude,
    phone,
    email,
    whatsapp,
    certification_body,
    certificate_valid_until,
    declared_by
) VALUES (
    ?, ?, ?, ?, ?, 
    'pending',
    NOW(),
    ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?
)
");

// Ensure category_id is integer
$category_id = (int)$category_id;

$stmt->bind_param(
    "iissssssssssssssss",
    $user_id,
    $category_id,
    $service_name,
    $service_description,
    $service_address,
    $service_image_path,
    $company_name,
    $registration_number,
    $price_range,
    $availability,
    $latitude,
    $longitude,
    $phone,
    $email,
    $whatsapp,
    $certification_body,
    $certificate_valid_until,
    $declared_by
);

// ================= EXECUTE =================
if ($stmt->execute()) {

    $service_id = $stmt->insert_id;

    // Insert service_image into service_documents
    if ($service_image_path) {
        $stmt2 = $conn->prepare("INSERT INTO service_documents (service_id, document_path, document_type) VALUES (?, ?, 'service_image')");
        $stmt2->bind_param("is", $service_id, $service_image_path);
        $stmt2->execute();
        $stmt2->close();
    }

    // Handle certificate upload
    if (isset($_FILES['certificate']) && $_FILES['certificate']['error'] == 0) {
        $upload_base = __DIR__ . "/uploads/documents/";
        if (!file_exists($upload_base)) {
            @mkdir($upload_base, 0777, true);
        }
        $file_name = time() . "_" . basename($_FILES["certificate"]["name"]);
        $target_file = $upload_base . $file_name;
        $relative_path = "uploads/documents/" . $file_name;
        if (move_uploaded_file($_FILES["certificate"]["tmp_name"], $target_file)) {
            $stmt3 = $conn->prepare("INSERT INTO service_documents (service_id, document_path, document_type) VALUES (?, ?, 'halal_certificate')");
            $stmt3->bind_param("is", $service_id, $relative_path);
            $stmt3->execute();
            $stmt3->close();
        }
    }

    echo json_encode([
        "status" => "success",
        "message" => "service_created",
        "service_id" => $service_id
    ]);

} else {

    echo json_encode([
        "status" => "error",
        "message" => "insert_failed",
        "error" => $stmt->error
    ]);
}

$stmt->close();
$conn->close();
?>