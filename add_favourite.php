<?php

include "db_connect.php";
header('Content-Type: application/json');

// ===============================
// READ INPUT SAFELY (POST OR JSON)
// ===============================

$data = $_POST;

// fallback for JSON body (Flutter sometimes sends this)
if (empty($data)) {
    $json = file_get_contents("php://input");
    $data = json_decode($json, true);
}

$user_id = $data['user_id'] ?? null;
$item_id = $data['item_id'] ?? null;
$item_type = $data['item_type'] ?? null;

// ===============================
// VALIDATION
// ===============================
if (!$user_id || !$item_id || !$item_type) {
    echo json_encode([
        "status" => "error",
        "message" => "missing_parameters",
        "debug" => $data
    ]);
    exit;
}

// ===============================
// CHECK EXISTING
// ===============================
$check = mysqli_query($conn,
"SELECT * FROM user_favourites 
WHERE user_id='$user_id' 
AND item_id='$item_id' 
AND item_type='$item_type'");

if (mysqli_num_rows($check) > 0) {
    echo json_encode([
        "status" => "exists",
        "message" => "already_favourited"
    ]);
    exit;
}

// ===============================
// INSERT
// ===============================
$sql = "INSERT INTO user_favourites (user_id, item_id, item_type)
VALUES ('$user_id', '$item_id', '$item_type')";

if (mysqli_query($conn, $sql)) {
    echo json_encode([
        "status" => "success",
        "message" => "added_to_favourites"
    ]);
} else {
    echo json_encode([
        "status" => "error",
        "message" => mysqli_error($conn)
    ]);
}

$conn->close();
?>