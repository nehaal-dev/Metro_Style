<?php
include_once('../../config/db.php');
header("Content-Type: application/json; charset=UTF-8");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = mysqli_real_escape_string($conn, $_POST['subcategory_id'] ?? '');
    $category_id = mysqli_real_escape_string($conn, $_POST['category_id'] ?? '');
    $name = mysqli_real_escape_string($conn, $_POST['subcategory_name'] ?? '');
    $slug = mysqli_real_escape_string($conn, $_POST['slug'] ?? '');
    $meta_title = mysqli_real_escape_string($conn, $_POST['meta_title'] ?? '');
    $meta_description = mysqli_real_escape_string($conn, $_POST['meta_description'] ?? '');
    $status = mysqli_real_escape_string($conn, $_POST['status'] ?? '');

    if (empty($id)) {
        echo json_encode(["status" => "error", "message" => "Subcategory ID is required"]);
        exit;
    }

    $sql = "UPDATE subcategory 
            SET category_id='$category_id',
                subcategory_name='$name',
                slug='$slug',
                meta_title='$meta_title',
                meta_description='$meta_description',
                status='$status',
                updated_at=NOW()
            WHERE subcategory_id='$id'";

    if (mysqli_query($conn, $sql)) {
        if (mysqli_affected_rows($conn) > 0) {
            echo json_encode(["status" => "success", "message" => "Sub Category updated successfully"]);
        } else {
            echo json_encode(["status" => "error", "message" => "No changes made OR invalid Subcategory ID"]);
        }
    } else {
        echo json_encode(["status" => "error", "message" => "SQL Error: " . mysqli_error($conn)]);
    }
}
?>