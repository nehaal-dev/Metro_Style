<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
header("Content-Type: application/json");

include_once("../../config/db.php");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!isset($_POST['subcategory_id']) || empty($_POST['subcategory_id'])) {
        echo json_encode([
            "status" => "error",
            "message" => "sub Category ID required"
        ]);
        exit;
    }

    $id = mysqli_real_escape_string($conn, $_POST['subcategory_id']);

    $sql = "DELETE FROM subcategory WHERE subcategory_id = '$id'";

    if (mysqli_query($conn, $sql)) {
        echo json_encode([
            "status" => "success",
            "message" => "Sub Category deleted successfully"
        ]);
    } else {
        echo json_encode([
            "status" => "error",
            "message" => "DB Error: " . mysqli_error($conn)
        ]);
    }
} else {
    echo json_encode([
        "status" => "error",
        "message" => "Invalid Request Method"
    ]);
}
?>