<?php
include "../../config/db.php";

ini_set('display_errors', 1);
error_reporting(E_ALL);

header("Content-Type: application/json");

if($_SERVER['REQUEST_METHOD'] === 'POST'){

    $category_id = $_POST['category_id'];
    $status = $_POST['status'];

    if(isset($_FILES['banner_image'])){
        $target_dir = "../../uploads/banners/";
        if(!is_dir($target_dir)){
            mkdir($target_dir, 0777, true);
        }

        $file_name = time() . "_" . basename($_FILES["banner_image"]["name"]);
        $target_file = $target_dir . $file_name;

        if(move_uploaded_file($_FILES["banner_image"]["tmp_name"], $target_file)){
            $sql = "INSERT INTO category_banners (category_id, banner_image, status) 
                    VALUES ('$category_id', '$file_name', '$status')";
            if(mysqli_query($conn, $sql)){
                echo json_encode(["status"=>"success", "message"=>"✅ Banner added successfully"]);
            } else {
                echo json_encode(["status"=>"error", "message"=>"❌ Database error"]);
            }
        } else {
            echo json_encode(["status"=>"error", "message"=>"❌ File upload failed"]);
        }
    } else {
        echo json_encode(["status"=>"error", "message"=>"❌ No file uploaded"]);
    }
}
?>