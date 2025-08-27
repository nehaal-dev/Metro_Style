<?php  
error_reporting(E_ALL);
ini_set('display_errors', '1');

include_once("../../config/db.php");

if(isset($_POST['category_id'])){
    $categoryId = $_POST['category_id'];

    $sql = "SELECT * FROM subcategory WHERE category_id='$categoryId'";
    $result = mysqli_query($conn, $sql);

    if(!$result){
        die("Query Failed: " . mysqli_error($conn));
    }

    echo '<option value="">Select Sub Category</option>';
    while($row = mysqli_fetch_assoc($result)){
        echo "<option value='".$row['subcategory_id']."'>".$row['subcategory_name']."</option>";
    }
}
?>