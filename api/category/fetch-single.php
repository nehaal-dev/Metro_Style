<?php

// error_reporting(E_ALL);
// ini_set('display_errors', 1);

include_once('../../config/db.php');
header("Content-Type: application/json; charset=UTF-8");


if (isset($_GET['id'])) {

    $id = mysqli_real_escape_string($conn,$_GET['id']) ; // SQL injection se bachne ke liye

    $sql = "SELECT * FROM category WHERE category_id='$id'  ";

    $result = mysqli_query($conn, $sql);

    if (!$result) {
        echo json_encode([
            'status' => 'false',
            'message' => 'Connection failed' . mysqli_error($conn)
        ]);
        exit;
    }

    if (mysqli_num_rows($result) > 0) {

        $data = mysqli_fetch_assoc($result);
        echo json_encode([
            'status'=>'true', 'data' => $data //sirf actual record return hoga. hum json_encode($data) likhte hain to iska matlab hai ki hum pure $data array ko JSON me convert karke return kar rahe hain.
        ]);
    } else {
        echo json_encode([
            'status' => false, 'message' => 'No record found'

        ]);
    }


}  