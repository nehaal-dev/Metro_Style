<?php
header('Content-Type: application/json');
include('../../config/db.php');

$sql = "SELECT p.*, c.category_name, s.subcategory_name 
        FROM products p
        LEFT JOIN category c ON p.category_id = c.category_id
        LEFT JOIN subcategory s ON p.subcategory_id = s.subcategory_id
        ORDER BY p.product_id DESC";

$result = mysqli_query($conn, $sql);

$products = [];
while ($row = mysqli_fetch_assoc($result)) {
    $products[] = $row;
}

echo json_encode($products);
?>