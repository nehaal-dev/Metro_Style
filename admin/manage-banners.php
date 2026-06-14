<?php
include('includes/header.php');
include "../config/db.php";

// Fetch categories for dropdown
$cat_sql = "SELECT category_id, category_name FROM category WHERE status = 1 ORDER BY category_name ASC";
$cat_res = mysqli_query($conn, $cat_sql);
?>
 
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Manage Banners</title>
  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-5">
  <div class="row">
    <div class="col-lg-8 col-md-10 mx-auto">

      <!-- Banner Form Card -->
      <div class="card shadow-sm border-0">
        <div class="card-header bg-primary text-white">
          <h5 class="mb-0">➕ Add New Banner</h5>
        </div>
        <div class="card-body">
          <!-- ✅ Form with correct ID -->
          <form id="bannerForm" enctype="multipart/form-data">
            
            <!-- Category Dropdown -->
            <div class="mb-3">
              <label for="category_id" class="form-label">Select Category</label>
              <select class="form-select" id="category_id" name="category_id" required>
                <option value="">-- Select Category --</option>
                <?php while($row = mysqli_fetch_assoc($cat_res)){ ?>
                  <option value="<?php echo $row['category_id']; ?>">
                    <?php echo $row['category_name']; ?>
                  </option>
                <?php } ?>
              </select>
            </div>

            <!-- Banner Image -->
            <div class="mb-3">
              <label for="banner_image" class="form-label">Upload Banner Image</label>
              <input class="form-control" type="file" id="banner_image" name="banner_image" accept="image/*" required>
              <div class="form-text">Recommended size: 1200x400 px</div>
            </div>

            <!-- Status -->
            <div class="mb-3">
              <label for="status" class="form-label">Status</label>
              <select class="form-select" id="status" name="status">
                <option value="1" selected>Active</option>
                <option value="0">Inactive</option>
              </select>
            </div>

            <!-- Submit Button -->
            <button type="submit" class="btn btn-success">
              <i class="fa fa-save"></i> Save Banner
            </button>
          </form>
        </div>
      </div>

    </div>
  </div>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<!-- FontAwesome -->
<script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>
<!-- jQuery -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script>
$(document).ready(function(){

  // ✅ AJAX Form Submit
  $("#bannerForm").on("submit", function(e){
    e.preventDefault();

    let formData = new FormData(this);

    $.ajax({
      url: "../api/banner/add-banner.php", // ✅ API endpoint
      type: "POST",
      data: formData,
      contentType: false,
      processData: false,
      dataType: "json",
      success: function(response){
        alert(response.message);
        if(response.status === "success"){
          $("#bannerForm")[0].reset();
        }
      },
      error: function(xhr){
        alert("❌ Something went wrong. Please try again.");
      }
    });
  });

});
</script>

</body>
</html>

<?php include('includes/footer.php'); ?>