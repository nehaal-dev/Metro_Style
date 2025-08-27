<?php
// error_reporting(E_ALL);
// ini_set('display_errors', 1);
header("Content-Type: application/json");

include_once("../../config/db.php");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Debugging
    // if (!isset($_POST['id']) || empty($_POST['id'])) {
    //     echo json_encode(["status" => "error", "message" => "Category ID required"]);
    //     exit;
    // }

    $id = mysqli_real_escape_string($conn, $_POST['id']);
    $category_name = mysqli_real_escape_string($conn, $_POST['category_name']);
    $slug = mysqli_real_escape_string($conn, $_POST['slug']);
    $meta_title = mysqli_real_escape_string($conn, $_POST['meta_title']);
    $meta_description = mysqli_real_escape_string($conn, $_POST['meta_description']);
    $status = mysqli_real_escape_string($conn, $_POST['status']);

    // ✅ Without image update
    $sql = "UPDATE category 
            SET category_name='$category_name',
                slug='$slug',
                meta_title='$meta_title',
                meta_description='$meta_description',
                status='$status'
            WHERE category_id='$id'";

    if (mysqli_query($conn, $sql)) {
        echo json_encode(["status" => "success", "message" => "Category updated successfully"]);
    } else {
        echo json_encode(["status" => "error", "message" => "DB Error: " . mysqli_error($conn)]);
    }
} else {
    echo json_encode(["status" => "error", "message" => "Invalid Request"]);
}