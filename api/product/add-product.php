<?php
header('Content-Type: application/json');
error_reporting(E_ALL);
ini_set("display_errors",'1');

// DB Connection include
include('../../config/db.php');

try {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        
        // Required fields check
        if (
            empty($_POST['product_name']) || 
            empty($_POST['sku_code']) || 
            empty($_POST['category_id']) || 
            empty($_POST['subcategory_id']) || 
            empty($_POST['price']) || 
            empty($_POST['stock_quantity'])
        ) {
            echo json_encode(['status' => 'error', 'message' => 'Required fields are missing!']);
            exit;
        }

        // File upload handling
        $imagePath = null;
        if (!empty($_FILES['product_image']['name'])) {
            $targetDir = "../../uploads/products/";
            if (!file_exists($targetDir)) {
                mkdir($targetDir, 0777, true);
            }
            $fileName = time() . '_' . basename($_FILES['product_image']['name']);
            $targetFile = $targetDir . $fileName;

            if (move_uploaded_file($_FILES['product_image']['tmp_name'], $targetFile)) {
                $imagePath = "uploads/products/" . $fileName;
            }
        }

        // Normal Insert Query (NO bind_param)
        $product_name       = mysqli_real_escape_string($conn, $_POST['product_name']);
        $sku_code           = mysqli_real_escape_string($conn, $_POST['sku_code']);
        $category_id        = (int)$_POST['category_id'];
        $subcategory_id     = (int)$_POST['subcategory_id'];
        $brand_name         = mysqli_real_escape_string($conn, $_POST['brand_name']);
        $price              = (float)$_POST['price'];
        $discount           = (float)$_POST['discount'];
        $stock_quantity     = (int)$_POST['stock_quantity'];
        $size               = mysqli_real_escape_string($conn, $_POST['size']);
        $color              = mysqli_real_escape_string($conn, $_POST['color']);
        $material           = mysqli_real_escape_string($conn, $_POST['material']);
        $description        = mysqli_real_escape_string($conn, $_POST['product_description']);
        $image              = $imagePath;

        $sql = "INSERT INTO products 
            (product_name, sku_code, category_id, subcategory_id, brand_name, price, discount, stock_quantity, size, color, material, product_image, product_description, status, created_at) 
            VALUES (
                '$product_name',
                '$sku_code',
                '$category_id',
                '$subcategory_id',
                '$brand_name',
                '$price',
                '$discount',
                '$stock_quantity',
                '$size',
                '$color',
                '$material',
                '$image',
                '$description',
                'active',
                NOW()
            )";

        if (mysqli_query($conn, $sql)) {
            echo json_encode(['status' => 'success', 'message' => 'Product added successfully!']);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'DB Error: ' . mysqli_error($conn)]);
        }

        mysqli_close($conn);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Invalid request method']);
    }
} catch (Exception $e) {
    echo json_encode(['status' => 'error', 'message' => 'Exception: ' . $e->getMessage()]);
}
?>