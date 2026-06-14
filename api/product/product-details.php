<?php
// error_reporting(E_ALL);
// ini_set('display_errors', '1');

// include('../../config/db.php');

// header('Content-Type: application/json');

// if (!isset($_GET['id'])) {
//     echo json_encode(["status" => "error", "message" => "Product ID missing"]);
//     exit;
// }

// $product_id = intval($_GET['id']);

// $sql = "SELECT product_id, brand_name, product_name, description, price, discount, product_image, sizes, colors 
//         FROM products 
//         WHERE id = $product_id AND status = 'active' LIMIT 1";

// $sql = "SELECT  *
//         FROM products 
//         WHERE product_id = $product_id AND status = 'active' LIMIT 1";

// $result = mysqli_query($conn, $sql);

// if ($result && mysqli_num_rows($result) > 0) {
//     $row = mysqli_fetch_assoc($result);

//     // Image fallback
//     $product['product_image'] = $row['product_image'] ? $row['product_image']  : 'uploads/products/default.jpg';

//     // Sizes/colors ko array me convert
//     $row['size'] = !empty($row['size']) ? explode(",", $row['size']) : [];
//     $row['color'] = !empty($row['color']) ? explode(",", $row['color']) : [];

//     echo json_encode(["status" => "success", "product" => $row]);
// } else {
//     echo json_encode(["status" => "error", "message" => "Product not found"]);
// }



error_reporting(E_ALL);
ini_set('display_errors', '1');

include('../../config/db.php');

header('Content-Type: application/json');

if (!isset($_GET['id'])) {
    echo json_encode(["status" => "error", "message" => "Product ID missing"]);
    exit;
}

$product_id = intval($_GET['id']);

// 1️⃣ Fetch product details
$sql = "SELECT * FROM products 
        WHERE product_id = $product_id AND status = 'active' LIMIT 1";
$result = mysqli_query($conn, $sql);

if ($result && mysqli_num_rows($result) > 0) {
    $row = mysqli_fetch_assoc($result);

    // Sizes/colors ko array me convert
    $row['size'] = !empty($row['size']) ? explode(",", $row['size']) : [];
    $row['color'] = !empty($row['color']) ? explode(",", $row['color']) : [];

    // 2️⃣ Fetch multiple images
    // $img_sql = "SELECT image FROM product_images WHERE product_id = $product_id";
    // $img_res = mysqli_query($conn, $img_sql);

    // $images = [];
    // if ($img_res && mysqli_num_rows($img_res) > 0) {
    //     while ($img_row = mysqli_fetch_assoc($img_res)) {
    //         $images[] = $img_row['image'];
    //     }
    // }

    // // Agar koi image nahi mili to default
    // if (empty($images)) {
    //     $images[] = 'uploads/products/default.jpg';
    // }

    // $row['images'] = $images; // ✅ add images array in response

    // 2️⃣ Fetch multiple images
    $img_sql = "SELECT image FROM product_images WHERE product_id = $product_id";
    $img_res = mysqli_query($conn, $img_sql);

    $images = [];
    if ($img_res && mysqli_num_rows($img_res) > 0) {
        while ($img_row = mysqli_fetch_assoc($img_res)) {
            // ✅ Add folder path before filename
            $images[] = 'uploads/products/' . $img_row['image'];
        }
    }

    // Agar koi image nahi mili to default
    if (empty($images)) {
        $images[] = 'uploads/products/genz.jpeg';
    }

    $row['images'] = $images;

    echo json_encode(["status" => "success", "product" => $row]);
} else {
    echo json_encode(["status" => "error", "message" => "Product not found"]);
}
