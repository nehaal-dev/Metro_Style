<?php
header('Content-Type: application/json');
include('../../config/db.php');

$id = (int) $_POST['id'];
$status = $_POST['status'];

$query = "UPDATE orders SET status = '$status' WHERE id = $id";
$res = mysqli_query($conn, $query);

if ($res) {
  echo json_encode(['status' => true, 'message' => 'Status updated!']);
} else {
  echo json_encode(['status' => false, 'message' => 'Failed to update']);
}