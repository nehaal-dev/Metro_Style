<?php
include('../../config/db.php');
$res = mysqli_query($conn, "SELECT * FROM orders ORDER BY created_at DESC");

$orders = [];
while($row = mysqli_fetch_assoc($res)) {
  $orders[] = $row;
}
echo json_encode($orders);
?>