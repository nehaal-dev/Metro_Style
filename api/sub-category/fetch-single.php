<?php
include_once('../../config/db.php');
header("Content-Type: application/json; charset=UTF-8");

if (isset($_GET['id'])) {   // 👈 match JS side (id)
    $id = mysqli_real_escape_string($conn, $_GET['id']); 

    $sql = "SELECT * FROM subcategory WHERE subcategory_id='$id'";
    $result = mysqli_query($conn, $sql);

    if (!$result) {
        echo json_encode([
            'status' => "false",
            'message' => 'Query failed: ' . mysqli_error($conn)
        ]);
        exit;
    }

    if (mysqli_num_rows($result) > 0) {
        $data = mysqli_fetch_assoc($result);
        echo json_encode([
            'status' => "true",
            'data' => $data
        ]);
    } else {
        echo json_encode([
            'status' => "false",
            'message' => 'No record found'
        ]);
    }
} else {
    echo json_encode([
        'status' => "false",
        'message' => 'Subcategory ID is required'
    ]);
}