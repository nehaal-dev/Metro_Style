<?php
header('Content-Type: application/json'); 
require('../../config/db.php');

// ✅ Fix: correct way to check POST request
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    
    $category_name = mysqli_real_escape_string($conn, $_POST['category_name']);
    $slug = mysqli_real_escape_string($conn, $_POST['slug']);
    $meta_title = mysqli_real_escape_string($conn, $_POST['meta_title']);
    $meta_description = mysqli_real_escape_string($conn, $_POST['meta_description']);
    $status = mysqli_real_escape_string($conn, $_POST['status']);

    $imageName = 'default.jpg'; // fallback image if not uploaded

    // Step 3: Handle image upload
    if (isset($_FILES['category_image']) && $_FILES['category_image']['error'] == 0) {
        $targetDir = '../../uploads/';
        
        // Ensure folder exists
        if (!is_dir($targetDir)) {
            mkdir($targetDir, 0777, true);
        }
    
        $imageName = time() . '_' . basename($_FILES['category_image']['name']);
        $targetPath = $targetDir . $imageName;
    
        // Move the uploaded file
        if (!move_uploaded_file($_FILES['category_image']['tmp_name'], $targetPath)) {
            echo json_encode(['status' => false, 'message' => 'Image upload failed']);
            exit;
        }
    }

    if(empty( $category_name || $slug || $imageName || $meta_title || $meta_title ||  $meta_description || $status  )){
        echo json_encode(['success' => 'fail' , 'message' => 'All field must be filled']);
        exit;
    }


    // ✅ Insert query (no category_id because it's auto increment)
    $sql = "INSERT INTO category (category_name, slug, category_image, meta_title, meta_description, status)
            VALUES ('$category_name', '$slug', '$imageName', '$meta_title', '$meta_description', '$status')";

    if (mysqli_query($conn, $sql)) {
        echo json_encode(['success' => true, 'message' => 'Category added successfully']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Database insert failed: ' . mysqli_error($conn)]);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
}