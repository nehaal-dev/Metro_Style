<?php
include_once("../../config/db.php");
header("Content-Type: application/json");

 
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $category_id = mysqli_real_escape_string($conn, $_POST['category_id']);
    $subcategory_name = mysqli_real_escape_string($conn, $_POST['subcategory_name']);
    $slug = mysqli_real_escape_string($conn, $_POST['slug']);
    $meta_title = mysqli_real_escape_string($conn, $_POST['meta_title']);
    $meta_description = mysqli_real_escape_string($conn, $_POST['meta_description']);
    $status = mysqli_real_escape_string($conn, $_POST['status']);

    $sql = "INSERT INTO subcategory 
            (category_id, subcategory_name, slug, meta_title, meta_description, status) 
            VALUES ('$category_id', '$subcategory_name', '$slug', '$meta_title', '$meta_description', '$status')";

    if (mysqli_query($conn, $sql)) {
        echo json_encode(["status" => "success", "message" => "Subcategory added successfully"]);
    } else {
        echo json_encode(["status" => "error", "message" => mysqli_error($conn)]);
    }
}
?>