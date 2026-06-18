<?php
include __DIR__ . "/db_connect.php";

header("Content-Type: application/json");

error_reporting(E_ALL);
ini_set('display_errors', 1);
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

// ================= INPUT =================
$user_id = $_POST['user_id'] ?? "";
$category_id = $_POST['category_id'] ?? "";

$service_name = $_POST['service_name'] ?? "";
$service_description = $_POST['service_description'] ?? "";
$service_address = $_POST['service_address'] ?? "";

$company_name = $_POST['company_name'] ?? "";
$registration_number = $_POST['registration_number'] ?? "";
$price_range = $_POST['price_range'] ?? "";
$availability = $_POST['availability'] ?? "";

$latitude = $_POST['latitude'] ?? "";
$longitude = $_POST['longitude'] ?? "";

$phone = $_POST['phone'] ?? "";
$email = $_POST['email'] ?? "";
$whatsapp = $_POST['whatsapp'] ?? "";

$certification_body = $_POST['certification_body'] ?? "";
$certificate_valid_until = $_POST['certificate_valid_until'] ?? NULL;
$declared_by = $_POST['declared_by'] ?? "";

// ================= VALIDATION =================
if ($user_id == "" || $category_id == "" || $service_name == "") {
    echo json_encode([
        "status" => "error",
        "message" => "missing_required_fields"
    ]);
    exit;
}

// ================= IMAGE UPLOAD =================
$service_image_path = "";

if (isset($_FILES['service_image']) && $_FILES['service_image']['error'] === UPLOAD_ERR_OK) {

    $upload_dir = __DIR__ . "/uploads/images/";

    if (!file_exists($upload_dir)) {
        mkdir($upload_dir, 0777, true);
    }

    $file_name = time() . "_" . basename($_FILES["service_image"]["name"]);
    $target_file = $upload_dir . $file_name;

    if (move_uploaded_file($_FILES["service_image"]["tmp_name"], $target_file)) {
        $service_image_path = "uploads/images/" . $file_name;
    }
}

// ================= CERTIFICATE UPLOAD =================
$certificate_path = "";

if (isset($_FILES['certificate']) && $_FILES['certificate']['error'] === UPLOAD_ERR_OK) {

    $upload_dir = __DIR__ . "/uploads/documents/";

    if (!file_exists($upload_dir)) {
        mkdir($upload_dir, 0777, true);
    }

    $file_name = time() . "_" . basename($_FILES["certificate"]["name"]);
    $target_file = $upload_dir . $file_name;

    if (move_uploaded_file($_FILES["certificate"]["tmp_name"], $target_file)) {
        $certificate_path = "uploads/documents/" . $file_name;
    }
}

// ================= INSERT SERVICE =================
$stmt = $conn->prepare("
INSERT INTO services (
    user_id, category_id, service_name, service_description, service_address,
    service_status, service_created_at, service_image,
    company_name, registration_number, price_range, availability,
    latitude, longitude, phone, email, whatsapp,
    certification_body, certificate_valid_until, declared_by
)
VALUES (
    ?, ?, ?, ?, ?,
    'pending', NOW(), ?,
    ?, ?, ?, ?,
    ?, ?, ?, ?, ?,
    ?, ?, ?
)
");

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

$stmt->execute();

$service_id = $conn->insert_id;

// ================= SAVE CERTIFICATE =================
if (!empty($certificate_path)) {

    $stmt2 = $conn->prepare("
        INSERT INTO service_documents (service_id, document_path, document_type)
        VALUES (?, ?, 'halal_certificate')
    ");

    $stmt2->bind_param("is", $service_id, $certificate_path);
    $stmt2->execute();

    $stmt2->close();
}

// ================= SAVE SERVICE IMAGE INTO DOCUMENT TABLE (ADDED) =================
if (!empty($service_image_path)) {

    $stmt3 = $conn->prepare("
        INSERT INTO service_documents (service_id, document_path, document_type)
        VALUES (?, ?, 'service_image')
    ");

    $stmt3->bind_param("is", $service_id, $service_image_path);
    $stmt3->execute();
    $stmt3->close();
}

// ================= RESPONSE =================
echo json_encode([
    "status" => "success",
    "message" => "service_created",
    "service_id" => $service_id
]);

$stmt->close();
$conn->close();
?>