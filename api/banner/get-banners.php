<?php
header("Content-Type: application/json");
include('../../config/db.php');

$category_id = isset($_GET['category_id']) ? intval($_GET['category_id']) : 0;

if ($category_id > 0) {
    $sql = "SELECT banner_id, banner_image FROM category_banners 
            WHERE category_id = $category_id AND status = 1";
    $result = mysqli_query($conn, $sql);

    $banners = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $banners[] = [
            "id" => $row['banner_id'],
            "image" => $row['banner_image'],
            // 👇 Absolute URL banaya
            "url" => "http://localhost/Metro_Style/uploads/banners/" . $row['banner_image']
        ];
    }

    echo json_encode(["status" => "success", "banners" => $banners]);
} else {
    echo json_encode(["status" => "error", "message" => "Invalid category_id"]);
}