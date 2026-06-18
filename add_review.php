<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: Content-Type");
header("Access-Control-Allow-Methods: POST, OPTIONS");

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    exit(0);
}

include "db_connect.php";
include "functions/add_notification.php";
header("Content-Type: application/json");

$service_id = $_POST['service_id'] ?? null;
$user_id = $_POST['user_id'] ?? null;
$rating = $_POST['rating'] ?? null;
$comment = $_POST['comment'] ?? null;

if (!$service_id || !$user_id || !$rating || !$comment) {
    echo json_encode([
        "status" => "error",
        "message" => "missing_required_fields"
    ]);
    exit;
}

$stmt = $conn->prepare("INSERT INTO service_reviews (service_id, user_id, rating, comment, created_at) VALUES (?, ?, ?, ?, NOW())");
$stmt->bind_param("iiis", $service_id, $user_id, $rating, $comment);

if ($stmt->execute()) {
    // notify service owner about new review
    $service_q = $conn->prepare("SELECT user_id FROM services WHERE service_id = ? LIMIT 1");
    if ($service_q) {
        $service_q->bind_param("i", $service_id);
        if ($service_q->execute()) {
            $svc_res = $service_q->get_result();
            if ($svc_res && $svc_res->num_rows > 0) {
                $svc_row = $svc_res->fetch_assoc();
                $owner_id = $svc_row['user_id'];

                // try fetching reviewer name for a nicer message
                $reviewer_name = "A user";
                $uq = $conn->prepare("SELECT user_name FROM users WHERE user_id = ? LIMIT 1");
                if ($uq) {
                    $uq->bind_param("i", $user_id);
                    if ($uq->execute()) {
                        $urow = $uq->get_result();
                        if ($urow && $urow->num_rows > 0) {
                            $reviewer_name = $urow->fetch_assoc()['user_name'];
                        }
                    }
                    $uq->close();
                }

                $title = "New review received";
                $message = "$reviewer_name left a review: " . substr($comment, 0, 120);
                add_notification($conn, $owner_id, $title, $message, 'review');
            }
        }
        $service_q->close();
    }
    echo json_encode([
        "status" => "success",
        "message" => "review_added",
        "review_id" => $stmt->insert_id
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