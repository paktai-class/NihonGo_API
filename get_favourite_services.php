    <?php
    include "db_connect.php";

    header('Content-Type: application/json');

    $user_id = $_POST['user_id'] ?? '';

    if (empty($user_id)) {
        echo json_encode([
            "status" => "error",
            "message" => "user_id required"
        ]);
        exit;
    }

    $query = "SELECT 
                s.service_id,
                s.service_name,
                s.service_description,
                s.service_image
            FROM user_favourites uf
            JOIN services s ON uf.item_id = s.service_id
            WHERE uf.user_id = '$user_id'
            AND uf.item_type = 'service'
            ORDER BY uf.created_at DESC";

    $result = mysqli_query($conn, $query);

    $data = [];

    while ($row = mysqli_fetch_assoc($result)) {
        $data[] = $row;
    }

    echo json_encode([
        "status" => "success",
        "data" => $data
    ]);

    $conn->close();
    ?>