<?php
include "db_connect.php";

header("Content-Type: application/json");

// ================= SAFE INPUT =================
$user_id = $_POST['user_id'] ?? null;
$user_name = $_POST['user_name'] ?? null;
$user_email = $_POST['user_email'] ?? null;
$user_phone = $_POST['user_phone'] ?? null;

if (!$user_id || !$user_name || !$user_email) {
    echo json_encode([
        "status" => "error",
        "message" => "missing_required_fields"
    ]);
    exit;
}

// ================= PROFILE IMAGE UPLOAD =================
$profile_image_path = null;

if (isset($_FILES['profile_image']) && $_FILES['profile_image']['error'] == 0) {

    $upload_dir = __DIR__ . "/uploads/profile/";

    // create folder if not exists
    if (!file_exists($upload_dir)) {
        @mkdir($upload_dir, 0777, true);
    }

    $file_name = time() . "_" . basename($_FILES["profile_image"]["name"]);
    $target_file = $upload_dir . $file_name;

    if (move_uploaded_file($_FILES["profile_image"]["tmp_name"], $target_file)) {
        $profile_image_path = "uploads/profile/" . $file_name;
    }
}

// ================= UPDATE QUERY =================
$sql = "
UPDATE users 
SET 
    user_name = ?,
    user_email = ?,
    user_phone = ?
";

$params = [$user_name, $user_email, $user_phone];
$types = "sss";

// add image only if uploaded
if ($profile_image_path != null) {
    $sql .= ", profile_image = ?";
    $params[] = $profile_image_path;
    $types .= "s";
}

$sql .= " WHERE user_id = ?";
$params[] = $user_id;
$types .= "i";

$stmt = $conn->prepare($sql);
$stmt->bind_param($types, ...$params);

// ================= EXECUTE =================
if ($stmt->execute()) {
    $stmt->close();

    $select = $conn->prepare("SELECT user_id, user_name, user_email, user_phone, user_role, profile_image FROM users WHERE user_id = ?");
    $select->bind_param("i", $user_id);
    $select->execute();
    $result = $select->get_result();
    $user = $result->fetch_assoc();
    $select->close();

    echo json_encode([
        "status" => "success",
        "message" => "profile_updated",
        "user" => $user
    ]);

} else {

    echo json_encode([
        "status" => "error",
        "message" => "update_failed"
    ]);
}

$stmt->close();
$conn->close();
?>