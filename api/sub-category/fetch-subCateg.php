<?php

include_once("../../config/db.php");

$sql = "SELECT * FROM subcategory";
$result = mysqli_query($conn, $sql);

$output = '';

if (mysqli_num_rows($result) > 0) {

    $output .= '
    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>SUB CATEG ID</th>
                <th>CATEG ID</th>
                <th>SUB CATEGORY NAME</th>
                <th>SLUG</th>                            
                <th>META TITLE</th>
                <th>STATUS</th>
                <th>EDIT</th>
                <th>DELETE</th>
            </tr>
        </thead>
        <tbody>';

    while ($row = mysqli_fetch_assoc($result)) {
        $output .= '<tr>
            <td>' . $row['subcategory_id'] . '</td>
            <td>' . $row['category_id'] . '</td>
            <td>' . $row['subcategory_name'] . '</td>
            <td>' . $row['slug'] . '</td>
            <td>' . $row['meta_title'] . '</td>
            <td>' . $row['status'] . '</td>
            <td>
              <a href="edit_subCateg.php?id=' . $row['subcategory_id'] . '" class="btn btn-warning btn-sm">EDIT</a>
            </td>
            <td>
              <button class="btn btn-danger btn-sm delBtn" data-id="' . $row['subcategory_id'] . '">DELETE</button>
            </td>
        </tr>';
    }

    $output .= '</tbody></table>';
    echo $output;
} else {
    echo "<div class='alert alert-warning text-center'>No record found</div>";
}