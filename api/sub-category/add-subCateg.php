<?php
include_once("../../config/db.php");
header("Content-Type: application/json");

 
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $category_id = mysqli_real_escape_string($conn, $_POST['category_id']);
    $subcategory_name = mysqli_real_escape_string($conn, $_POST['subcategory_name']);
    $slug = mysqli_real_escape_string($conn, $_POST['slug']);
    $meta_title = mysqli_real_escape_string($conn, $_POST['meta_title']);
    $meta_description = mysqli_real_escape_string($conn, $_POST['meta_description']);
 

    $imageName = 'default.jpg'; // fallback image if not uploaded

    // Step 3: Handle image upload
    if (isset($_FILES['subCateg_img']) && $_FILES['subCateg_img']['error'] == 0) {
        $targetDir = '../../uploads/subcategory/';
        
        // Ensure folder exists
        if (!is_dir($targetDir)) {
            mkdir($targetDir, 0777, true);
        }
    
        $imageName = time() . '_' . basename($_FILES['subCateg_img']['name']);
        $targetPath = $targetDir . $imageName;
    
        // Move the uploaded file
        if (!move_uploaded_file($_FILES['subCateg_img']['tmp_name'], $targetPath)) {
            echo json_encode(['status' => false, 'message' => 'Image upload failed']);
            exit;
        }
    }


    $offer = mysqli_real_escape_string($conn, $_POST['offer_text']);
    
    $status = mysqli_real_escape_string($conn, $_POST['status']);

    $sql = "INSERT INTO subcategory 
            (category_id, subcategory_name, slug, meta_title, meta_description,image,offer_text, status) 
            VALUES ('$category_id', '$subcategory_name', '$slug', '$meta_title', '$meta_description','$imageName','$offer','$status')";

    if (mysqli_query($conn, $sql)) {
        echo json_encode(["status" => "success", "message" => "Subcategory added successfully"]);
    } else {
        echo json_encode(["status" => "error", "message" => mysqli_error($conn)]);
    }
}
?>