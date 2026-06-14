<?php include('auth-check.php'); ?>
<?php include('includes/header.php');
   include "../config/db.php";
?>

<div class="container mt-4">
  <h3>Add Product</h3>
  <form id="productForm" enctype="multipart/form-data">
    
    <!-- Product Name -->
    <div class="mb-3">
      <label>Product Name</label>
      <input type="text" name="product_name" class="form-control" required>
    </div>

    <!-- SKU Code -->
    <div class="mb-3">
      <label>SKU Code</label>
      <input type="text" name="sku_code" class="form-control" placeholder="Unique Product Code" required>
    </div>

    <!-- Category -->
    <div class="mb-3">
      <label>Category</label>
      <select name="category_id" class="form-control" required id="categorySelect">
        <option value="">Select Category</option>
        <?php
        $cat = mysqli_query($conn, "SELECT * FROM category");
        while($row = mysqli_fetch_assoc($cat)){
            echo "<option value='".$row['category_id']."'>".$row['category_name']."</option>" ;
        }
        ?>
      </select>
    </div>

    <!-- Sub Category -->
    <div class="mb-3">
      <label>Sub Category</label>
      <select name="subcategory_id" class="form-control" required id="subCategorySelect">
        <option value="">Select Sub Category</option>
      </select>
    </div>

    <!-- Brand -->
    <div class="mb-3">
      <label>Brand</label>
      <input type="text" name="brand_name" class="form-control" placeholder="Nike, Levi's, Puma">
    </div>

    <!-- Price & Discount -->
    <div class="row">
      <div class="col-md-6 mb-3">
        <label>Price</label>
        <input type="number" step="0.01" name="price" class="form-control" required>
      </div>
      <div class="col-md-6 mb-3">
        <label>Discount (%)</label>
        <input type="number" step="0.01" name="discount" class="form-control" value="0.00">
      </div>
    </div>

    <!-- Stock -->
    <div class="mb-3">
      <label>Stock Quantity</label>
      <input type="number" name="stock_quantity" class="form-control" required>
    </div>

    <!-- Size & Color -->
    <div class="row">
      <div class="col-md-6 mb-3">
        <label>Size</label>
        <input type="text" name="size" class="form-control" placeholder="S, M, L, XL or 32,34,36">
      </div>
      <div class="col-md-6 mb-3">
        <label>Color</label>
        <input type="text" name="color" class="form-control" placeholder="Red, Blue, Black">
      </div>
    </div>

    <!-- Material -->
    <div class="mb-3">
      <label>Material</label>
      <input type="text" name="material" class="form-control" placeholder="Cotton, Denim">
    </div>

    <!-- Multiple Images -->
    <div class="mb-3">
      <label>Product Images</label>
      <input type="file" name="product_images[]" class="form-control" accept="image/*" multiple required>
      <div id="preview-container" class="d-flex mt-2 gap-2"></div>
    </div>

    <!-- Description -->
    <div class="mb-3">
      <label>Description</label>
      <textarea name="product_description" class="form-control" rows="3"></textarea>
    </div>

    <button type="submit" class="btn btn-success">Add Product</button>
  </form>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(document).ready(function () {

  // Load Subcategories
  $('#categorySelect').change(function () {
    let catId = $(this).val();
    if (catId) {
       $.ajax({
        url:'../api/product/get-subCategory.php',
        type:"POST",
        data:{category_id:catId},
        success:function(response){
          $('#subCategorySelect').html(response);
        } 
       });
    } else {
      $('#subCategorySelect').html('<option value="">Select Sub Category</option>');
    }
  });

  // Preview Multiple Images
  $('input[name="product_images[]"]').change(function () {
    $('#preview-container').empty(); // clear old previews
    const files = this.files;
    for (let i = 0; i < files.length; i++) {
        const reader = new FileReader();
        reader.onload = e => {
            const img = $('<img>').attr('src', e.target.result)
                                   .css({'width':'50px','height':'50px'})
                                   .addClass('img-thumbnail');
            $('#preview-container').append(img);
        }
        reader.readAsDataURL(files[i]);
    }
  });

  // Submit Form
  $('#productForm').submit(function (e) {
    e.preventDefault();
    const formData = new FormData(this);
    $.ajax({
      url: '../api/product/add-product.php',
      type: 'POST',
      data: formData,
      contentType: false,
      processData: false,
      success: res => {
        alert(res.message);
        $('#productForm')[0].reset();
        $('#preview-container').empty();
      }
    });
  });

});
</script>
<?php include('includes/footer.php'); ?>