<?php

function add_notification($conn, $user_id, $title, $message, $type) {

    $user_id = intval($user_id);

    $stmt = $conn->prepare("
        INSERT INTO notifications
        (user_id, notification_title, notification_message, notification_type, notification_status)
        VALUES (?, ?, ?, ?, 'unread')
    ");

    if (!$stmt) {
        error_log("Prepare failed: " . $conn->error);
        return false;
    }

    $stmt->bind_param("isss", $user_id, $title, $message, $type);

    if (!$stmt->execute()) {
        error_log("Execute failed: " . $stmt->error);
        return false;
    }

    $stmt->close();

    return true;
}
?>