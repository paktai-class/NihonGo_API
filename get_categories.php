<?php
include "db_connect.php";

header("Content-Type: application/json");

$sql = "
SELECT 
    category_id,
    category_name
FROM category
ORDER BY category_name ASC
";

$result = mysqli_query($conn, $sql);

$data = [];

if ($result) {
    while ($row = mysqli_fetch_assoc($result)) {
        $data[] = $row;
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