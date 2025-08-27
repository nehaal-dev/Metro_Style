<?php

include_once("../../config/db.php");
header("Content-Type: application/json");

//Load category from table in select option in  add_subCateg.php form .
$sql = "SELECT category_id, category_name FROM category WHERE status='active' ORDER BY category_name ASC";
$result = mysqli_query($conn, $sql);

$categories = [];
if(mysqli_num_rows($result) > 0){
    while($row = mysqli_fetch_assoc($result)){
        $categories[] = $row;
    }
}

// Return JSON
echo json_encode($categories);


