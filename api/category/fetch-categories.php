<?php
// header('Content-Type: text/html');  // ❌ remove JSON header, because we are returning HTML
include_once('../../config/db.php');

$sql = "SELECT * FROM category";
$result = mysqli_query($conn, $sql);

$output = '';

if (mysqli_num_rows($result) > 0) {

    $output .= '
    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>ID</th>
                <th>CATEGORY NAME</th>
                <th>SLUG</th>                            
                <th>META TITLE</th>
                <th>STATUS</th>
                <th>CATEGORY IMAGE</th>
                <th>EDIT</th>
                <th>DELETE</th>
            </tr>
        </thead>
        <tbody>';

    while ($row = mysqli_fetch_assoc($result)) {
        $output .= '<tr>
            <td>' . $row['category_id'] . '</td>
            <td>' . $row['category_name'] . '</td>
            <td>' . $row['slug'] . '</td>
            <td>' . $row['meta_title'] . '</td>
            <td>' . $row['status'] . '</td>
           <td><img src="' . $img_url . $row['category_image'] . '" alt="img" width="90" height="50"></td>
            <td>
            <a href="'.$base_url.'/admin/edit_category.php?id=' . $row['category_id'] . '" class="btn btn-warning btn-sm">EDIT</a>
            </td>
           
             <td><button class="btn btn-danger btn-sm delBtn" data-id="' . $row['category_id'] . '">DELETE</button></td>
             
        </tr>';
    }

    $output .= '</tbody></table>';
    echo $output;
} else {
    echo "<div class='alert alert-warning text-center'>No record found</div>";
}
