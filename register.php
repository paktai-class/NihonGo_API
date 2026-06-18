<?php
include "db_connect.php";
include "functions/add_notification.php";

header("Content-Type: application/json");

// ================= SAFE INPUT (FORM DATA) =================
$user_name = $_POST['user_name'] ?? null;
$user_email = $_POST['user_email'] ?? null;
$user_password_raw = $_POST['user_password'] ?? null;
$user_role = $_POST['user_role'] ?? null;
$user_phone = $_POST['user_phone'] ?? null;

// validation
if (!$user_name || !$user_email || !$user_password_raw || !$user_role) {
    echo json_encode([
        "status" => "error",
        "message" => "missing_fields"
    ]);
    exit;
}

// hash password
$user_password = password_hash($user_password_raw, PASSWORD_DEFAULT);

// ================= INSERT =================
$stmt = $conn->prepare("
INSERT INTO users (user_name, user_email, user_password, user_role, user_phone)
VALUES (?, ?, ?, ?, ?)
");

$stmt->bind_param(
    "sssss",
    $user_name,
    $user_email,
    $user_password,
    $user_role,
    $user_phone
);

if ($stmt->execute()) {

    $user_id = $conn->insert_id;

    add_notification(
        $conn,
        $user_id,
        "Welcome to Nihongo Halal Guide 🎉",
        "Welcome! Explore halal services, knowledge and updates.",
        "welcome"
    );

    echo json_encode([
        "status" => "success",
        "message" => "user_registered"
    ]);

} else {
    echo json_encode([
        "status" => "error",
        "message" => "registration_failed"
    ]);
}

$stmt->close();
$conn->close();
?>