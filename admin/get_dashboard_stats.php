<?php
include "../db_connect.php";

$pending = $conn->query("SELECT COUNT(*) as total FROM services WHERE service_status='pending'")->fetch_assoc()['total'];
$approved = $conn->query("SELECT COUNT(*) as total FROM services WHERE service_status='approved'")->fetch_assoc()['total'];
$rejected = $conn->query("SELECT COUNT(*) as total FROM services WHERE service_status='rejected'")->fetch_assoc()['total'];
$total_services = $conn->query("SELECT COUNT(*) as total FROM services")->fetch_assoc()['total'];
$total_users = $conn->query("SELECT COUNT(*) as total FROM users")->fetch_assoc()['total'];

echo json_encode([
    "status" => "success",
    "data" => [
        "pending" => $pending,
        "approved" => $approved,
        "rejected" => $rejected,
        "total_services" => $total_services,
        "total_users" => $total_users,
    ]
]);
?>