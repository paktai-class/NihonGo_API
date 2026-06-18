<?php
include "db_connect.php";

header('Content-Type: application/json');

// ================= SAFE INPUT =================
$user_id = $_POST['user_id'] ?? null;
$service_id = $_POST['service_id'] ?? null;

if (!$user_id || !$service_id) {
    echo json_encode([
        "status" => "error",
        "message" => "missing_parameters"
    ]);
    exit;
}

// ================= CHECK EXISTS =================
$check = mysqli_query($conn, "
SELECT * FROM user_favourites 
WHERE user_id='$user_id'
AND item_type='service'
AND item_id='$service_id'
");

// ================= TOGGLE =================
if (mysqli_num_rows($check) > 0) {

    mysqli_query($conn, "
    DELETE FROM user_favourites
    WHERE user_id='$user_id'
    AND item_type='service'
    AND item_id='$service_id'
    ");

    echo json_encode([
        "status" => "removed"
    ]);

} else {

    mysqli_query($conn, "
    INSERT INTO user_favourites (user_id, item_type, item_id)
    VALUES ('$user_id','service','$service_id')
    ");

    echo json_encode([
        "status" => "added"
    ]);
}
?>