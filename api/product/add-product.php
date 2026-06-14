 
<?php
header('Content-Type: application/json');
error_reporting(E_ALL);
ini_set("display_errors",'1');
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
            echo json_encode(['status'=>'error','message'=>'Required fields missing!']);
            exit;
        }

        $product_name   = mysqli_real_escape_string($conn, $_POST['product_name']);
        $sku_code       = mysqli_real_escape_string($conn, $_POST['sku_code']);
        $category_id    = (int)$_POST['category_id'];
        $subcategory_id = (int)$_POST['subcategory_id'];
        $brand_name     = mysqli_real_escape_string($conn, $_POST['brand_name']);
        $price          = (float)$_POST['price'];
        $discount       = (float)$_POST['discount'];
        $stock_quantity = (int)$_POST['stock_quantity'];
        $size           = mysqli_real_escape_string($conn, $_POST['size']);
        $color          = mysqli_real_escape_string($conn, $_POST['color']);
        $material       = mysqli_real_escape_string($conn, $_POST['material']);
        $description    = mysqli_real_escape_string($conn, $_POST['product_description']);

        // 1️⃣ Insert Product (without image first)
        $sql = "INSERT INTO products (
                    product_name, sku_code, category_id, subcategory_id,
                    brand_name, price, discount, stock_quantity,
                    size, color, material, product_description,
                    status, created_at
                ) VALUES (
                    '$product_name', '$sku_code', $category_id, $subcategory_id,
                    '$brand_name', $price, $discount, $stock_quantity,
                    '$size', '$color', '$material', '$description',
                    'active', NOW()
                )";

        if (mysqli_query($conn, $sql)) {
            $product_id = mysqli_insert_id($conn);
        } else {
            echo json_encode(['status'=>'error','message'=>'DB Error: '.mysqli_error($conn)]);
            exit;
        }

        // 2️⃣ Upload Multiple Images
        $main_image = "";

        if (!empty($_FILES['product_images']['name'][0])) {

            $targetDir = "../../uploads/products/";
            if (!file_exists($targetDir)) mkdir($targetDir, 0777, true);

            for ($i = 0; $i < count($_FILES['product_images']['name']); $i++) {

                $fileName = time().'_'.$i.'_'.basename($_FILES['product_images']['name'][$i]);
                $targetFile = $targetDir.$fileName;

                if (move_uploaded_file($_FILES['product_images']['tmp_name'][$i], $targetFile)) {

                    // ✅ First image = Main Image
                    if ($i == 0) {
                        $main_image = "uploads/products/".$fileName;
                    }

                    // Insert into gallery table
                    $sqlImg = "INSERT INTO product_images (product_id, image)
                               VALUES ($product_id, '$fileName')";
                    mysqli_query($conn, $sqlImg);
                }
            }

            // ✅ Update main image in products table
            if ($main_image != "") {
                mysqli_query($conn, "
                    UPDATE products 
                    SET product_image='$main_image' 
                    WHERE product_id=$product_id
                ");
            }
        }

        echo json_encode(['status'=>'success','message'=>'Product added successfully!']);
        mysqli_close($conn);

    } else {
        echo json_encode(['status'=>'error','message'=>'Invalid request method']);
    }

} catch (Exception $e) {
    echo json_encode(['status'=>'error','message'=>'Exception: '.$e->getMessage()]);
}
?>