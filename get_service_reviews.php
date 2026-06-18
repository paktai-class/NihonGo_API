<?php

header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");

include "db_connect.php";

// ===============================
// GET PARAMETER
// ===============================
$service_id = isset($_GET['service_id']) ? $_GET['service_id'] : "";

// ===============================
// VALIDATION
// ===============================
if ($service_id == "") {
    echo json_encode([
        "status" => "error",
        "message" => "missing_service_id",
        "data" => []
    ]);
    exit;
}

// ===============================
// QUERY REVIEWS
// ===============================
$sql = "
    SELECT 
        r.review_id,
        r.service_id,
        r.user_id,
        r.rating,
        r.comment,
        r.created_at,
        u.user_name,
        u.profile_image
    FROM service_reviews r
    LEFT JOIN users u ON r.user_id = u.user_id
    WHERE r.service_id = '$service_id'
    ORDER BY r.created_at DESC
";

$result = mysqli_query($conn, $sql);

$data = [];

if ($result) {
    while ($row = mysqli_fetch_assoc($result)) {
        $row['replies'] = [];
        $data[] = $row;
    }

    $review_ids = array_column($data, 'review_id');

    if (!empty($review_ids)) {
        $in_list = implode(',', array_map('intval', $review_ids));
        $table_check = $conn->query("SHOW TABLES LIKE 'service_review_replies'");

        if ($table_check && $table_check->num_rows > 0) {
            $reply_result = $conn->query("SELECT review_id, reply_id, user_id, reply_message, created_at FROM service_review_replies WHERE review_id IN ($in_list) ORDER BY created_at ASC");
            if ($reply_result) {
                while ($reply = $reply_result->fetch_assoc()) {
                    foreach ($data as &$review) {
                        if ($review['review_id'] == $reply['review_id']) {
                            $review['replies'][] = $reply;
                            break;
                        }
                    }
                }
                unset($review);
            }
        }
    }

    echo json_encode([
        "status" => "success",
        "data" => $data
    ]);

} else {
    echo json_encode([
        "status" => "error",
        "message" => mysqli_error($conn),
        "data" => []
    ]);
}

$conn->close();
?>