<?php
include('../../config/db.php');

$category_id = isset($_GET['category_id']) ? intval($_GET['category_id']) : 0;

$response = ["status" => "error", "message" => "No subcategories found", "subcategories" => []];

if ($category_id > 0) {
    $sql = "SELECT subcategory_id, subcategory_name, slug, meta_title, status, image, offer_text 
            FROM subcategory 
            WHERE category_id = $category_id AND status='active'";
    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) > 0) {
        $subcategories = [];
        while ($row = mysqli_fetch_assoc($result)) {
            $subcategories[] = [
                "id" => $row['subcategory_id'],
                "title" => $row['subcategory_name'],
                "slug" => $row['slug'],
                "meta_title" => $row['meta_title'],
                "status" => $row['status'],
                "image" => $row['image'] ?? "../assets/no-image.jpg",
                "offer_text" => $row['offer_text'] ?? ""
            ];
        }
        $response = ["status" => "success", "subcategories" => $subcategories];
    }
}

header("Content-Type: application/json");
echo json_encode($response);
?>