<?php

$host = "localhost";
$user = "root";
$password = "";
$db = "nihongo_db2";

$conn = new mysqli($host, $user, $password, $db);

// FORCE UTF8 FIRST (important for stability)
$conn->set_charset("utf8mb4");

// STRICT ERROR HANDLING (DO NOT USE DIE IN API SYSTEM)
if ($conn->connect_error) {
    http_response_code(500);
    echo json_encode([
        "status" => "error",
        "message" => "db_connection_failed",
        "error" => $conn->connect_error
    ]);
    exit;
}

?>