<?php
error_reporting(E_ALL);
ini_set('display_errors', '1');

include('../../config/db.php');

header("Content-Type: application/json");

$subcategory_id = isset($_GET['subcategory_id']) ? intval($_GET['subcategory_id']) : 0;

if ($subcategory_id > 0) {
    $sql = "SELECT product_id, brand_name, product_name, price, discount, product_image 
            FROM products 
            WHERE subcategory_id = $subcategory_id AND status='active'";
    $result = mysqli_query($conn, $sql);

    $products = [];
    if (mysqli_num_rows($result) > 0) {
        while ($row = mysqli_fetch_assoc($result)) {
            $products[] = [
                "id" => $row['product_id'],
                "brand_name" => $row['brand_name'],
                "product_name" => $row['product_name'],
                "price" => $row['price'],
                "discount" => $row['discount'],
                "image" => $row['product_image'] ?: "default.jpg"
            ];
        }

        echo json_encode([
            "status" => "success",
            "products" => $products
        ]);
    } else {
        echo json_encode(["status" => "success", "products" => []]);
    }
} else {
    echo json_encode(["status" => "error", "message" => "Invalid subcategory id"]);
}