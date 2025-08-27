<?php
include '../../config/db.php'; // DB connection

header('Content-Type: application/json');

if (isset($_POST['product_id'])) {
    $product_id = intval($_POST['product_id']);

    // Product image nikal lo
    $query = "SELECT product_image FROM products WHERE product_id = $product_id";
    $result = mysqli_query($conn, $query);

    if ($result && mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);
        $imageName = $row['product_image'];

        // Pehle DB se delete
        $deleteQuery = "DELETE FROM products WHERE product_id = $product_id";
        if (mysqli_query($conn, $deleteQuery)) {
            
            // Image ka local path banaye
            $filePath = __DIR__ . "/../../uploads/products/" . basename($imageName);

            // Agar image exist karti hai to delete karo
            if ($imageName && file_exists($filePath)) {
                unlink($filePath);
            }

            echo json_encode(["status" => "success", "message" => "Product deleted successfully!"]);
        } else {
            echo json_encode(["status" => "error", "message" => "Database error: " . mysqli_error($conn)]);
        }
    } else {
        echo json_encode(["status" => "error", "message" => "Product not found"]);
    }
} else {
    echo json_encode(["status" => "error", "message" => "Product ID required"]);
}
?>