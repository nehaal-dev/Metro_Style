<?php
header('Content-Type: application/json');
include('../../config/db.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['product_id'];

    // Image handling
    $imagePath = $_POST['old_image'] ?? null;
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

    $sql = "UPDATE products SET 
        product_name='".$_POST['product_name']."',
        sku_code='".$_POST['sku_code']."',
        category_id='".$_POST['category_id']."',
        subcategory_id='".$_POST['subcategory_id']."',
        brand_name='".$_POST['brand_name']."',
        price='".$_POST['price']."',
        discount='".$_POST['discount']."',
        stock_quantity='".$_POST['stock_quantity']."',
        size='".$_POST['size']."',
        color='".$_POST['color']."',
        material='".$_POST['material']."',
        product_image='".$imagePath."',
        product_description='".$_POST['product_description']."'
        WHERE product_id='$id'";

    if(mysqli_query($conn, $sql)){
        echo json_encode(['status'=>'success','message'=>'Product updated successfully!']);
    } else {
        echo json_encode(['status'=>'error','message'=>'Update failed: '.mysqli_error($conn)]);
    }
}
?>