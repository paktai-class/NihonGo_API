<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: Content-Type");
header("Access-Control-Allow-Methods: POST, GET, OPTIONS");
header("Content-Type: application/json");

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    exit(0);
}

include "db_connect.php";

$raw = file_get_contents("php://input");
$data = json_decode($raw, true);

if (!$data) {
    echo json_encode([
        "status" => "error",
        "message" => "invalid_json"
    ]);
    exit;
}

$user_email = $data['user_email'] ?? '';
$user_password = $data['user_password'] ?? '';

if ($user_email == '' || $user_password == '') {
    echo json_encode([
        "status" => "error",
        "message" => "missing_fields"
    ]);
    exit;
}

$stmt = $conn->prepare("SELECT * FROM users WHERE user_email=?");
$stmt->bind_param("s", $user_email);
$stmt->execute();

$result = $stmt->get_result();

if ($result->num_rows > 0) {

    $user = $result->fetch_assoc();

    if (password_verify($user_password, $user['user_password'])) {

        echo json_encode([
            "status" => "success",
            "user" => [
                "user_id" => $user['user_id'],
                "user_name" => $user['user_name'],
                "user_email" => $user['user_email'],
                "user_role" => $user['user_role'],
                "user_phone" => $user['user_phone'],
                "profile_image" => $user['profile_image']
            ]
        ]);

    } else {
        echo json_encode([
            "status" => "error",
            "message" => "wrong_password"
        ]);
    }

} else {
    echo json_encode([
        "status" => "error",
        "message" => "user_not_found"
    ]);
}
?>