<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: Content-Type");
header("Access-Control-Allow-Methods: POST, OPTIONS");

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    exit(0);
}

include "db_connect.php";
header("Content-Type: application/json");

$user_id = $_POST['user_id'] ?? null;

if (!$user_id) {
    echo json_encode([
        "status" => "error",
        "message" => "missing_user_id"
    ]);
    exit;
}

$stmt = $conn->prepare(
    "SELECT 
        SUM(CASE WHEN service_status = 'pending' THEN 1 ELSE 0 END) AS pending,
        SUM(CASE WHEN service_status = 'approved' THEN 1 ELSE 0 END) AS approved,
        SUM(CASE WHEN service_status = 'rejected' THEN 1 ELSE 0 END) AS rejected
    FROM services
    WHERE user_id = ?"
);

$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result()->fetch_assoc();

echo json_encode([
    "status" => "success",
    "data" => [
        "pending" => $result['pending'] ?? 0,
        "approved" => $result['approved'] ?? 0,
        "rejected" => $result['rejected'] ?? 0
    ]
]);

$stmt->close();
$conn->close();
?>