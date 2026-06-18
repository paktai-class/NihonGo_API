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

$review_id = $_POST['review_id'] ?? null;
$user_id = $_POST['user_id'] ?? null;
$reply_message = $_POST['reply_message'] ?? null;

if (!$review_id || !$user_id || !$reply_message) {
    echo json_encode([
        "status" => "error",
        "message" => "missing_required_fields"
    ]);
    exit;
}

$table_check = $conn->query("SHOW TABLES LIKE 'service_review_replies'");
if (!$table_check || $table_check->num_rows === 0) {
    echo json_encode([
        "status" => "error",
        "message" => "service_review_replies_table_missing"
    ]);
    $conn->close();
    exit;
}

$stmt = $conn->prepare("INSERT INTO service_review_replies (review_id, user_id, reply_message, created_at) VALUES (?, ?, ?, NOW())");
$stmt->bind_param("iis", $review_id, $user_id, $reply_message);

if ($stmt->execute()) {
    // notify original reviewer about the reply
    $r_q = $conn->prepare("SELECT user_id, comment FROM service_reviews WHERE review_id = ? LIMIT 1");
    if ($r_q) {
        $r_q->bind_param("i", $review_id);
        if ($r_q->execute()) {
            $r_res = $r_q->get_result();
            if ($r_res && $r_res->num_rows > 0) {
                $r_row = $r_res->fetch_assoc();
                $orig_user_id = $r_row['user_id'];

                // avoid notifying the same user who replied
                if (intval($orig_user_id) !== intval($user_id)) {
                    // try to get replier name (provider)
                    $replier_name = 'Service provider';
                    $uq = $conn->prepare("SELECT user_name FROM users WHERE user_id = ? LIMIT 1");
                    if ($uq) {
                        $uq->bind_param("i", $user_id);
                        if ($uq->execute()) {
                            $urow = $uq->get_result();
                            if ($urow && $urow->num_rows > 0) {
                                $replier_name = $urow->fetch_assoc()['user_name'];
                            }
                        }
                        $uq->close();
                    }

                    $title = "Reply to your review";
                    $message = "$replier_name replied: " . substr($reply_message, 0, 120);
                    add_notification($conn, $orig_user_id, $title, $message, 'reply');
                }
            }
        }
        $r_q->close();
    }
    echo json_encode([
        "status" => "success",
        "message" => "reply_added",
        "reply_id" => $stmt->insert_id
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