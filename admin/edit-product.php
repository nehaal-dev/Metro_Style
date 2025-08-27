<?php include('auth-check.php'); ?>
<?php include('includes/header.php');
   include "../config/db.php";

   // Product ID
   if(!isset($_GET['id'])){
     die("Product ID is missing!");
   }
   $productId = $_GET['id'];

   // Fetch product by ID
   $query = "SELECT * FROM products WHERE product_id='$productId' LIMIT 1";
   $result = mysqli_query($conn, $query);
   $product = mysqli_fetch_assoc($result);
   if(!$product){
     die("Product not found!");
   }
?>

<div class="container mt-4">
  <h3>Edit Product</h3>
  <form id="editProductForm" enctype="multipart/form-data">
    <input type="hidden" name="product_id" value="<?php echo $product['product_id']; ?>">

    <!-- Product Name -->
    <div class="mb-3">
      <label>Product Name</label>
      <input type="text" name="product_name" class="form-control" 
             value="<?php echo $product['product_name']; ?>" required>
    </div>

    <!-- SKU Code -->
    <div class="mb-3">
      <label>SKU Code</label>
      <input type="text" name="sku_code" class="form-control" 
             value="<?php echo $product['sku_code']; ?>" required>
    </div>

    <!-- Category -->
    <div class="mb-3">
      <label>Category</label>
      <select name="category_id" class="form-control" required id="categorySelect">
        <option value="">Select Category</option>
        <?php
        $cat = mysqli_query($conn, "SELECT * FROM category");
        while($row = mysqli_fetch_assoc($cat)){
          $selected = ($row['category_id'] == $product['category_id']) ? "selected" : "";
          echo "<option value='".$row['category_id']."' $selected>".$row['category_name']."</option>";
        }
        ?>
      </select>
    </div>

    <!-- Sub Category -->
    <div class="mb-3">
      <label>Sub Category</label>
      <select name="subcategory_id" class="form-control" required id="subCategorySelect">
        <option value="">Select Sub Category</option>
        <?php
        $sub = mysqli_query($conn, "SELECT * FROM subcategory WHERE category_id='".$product['category_id']."'");
        while($row = mysqli_fetch_assoc($sub)){
          $selected = ($row['subcategory_id'] == $product['subcategory_id']) ? "selected" : "";
          echo "<option value='".$row['subcategory_id']."' $selected>".$row['subcategory_name']."</option>";
        }
        ?>
      </select>
    </div>

    <!-- Brand -->
    <div class="mb-3">
      <label>Brand</label>
      <input type="text" name="brand_name" class="form-control" 
             value="<?php echo $product['brand_name']; ?>">
    </div>

    <!-- Price & Discount -->
    <div class="row">
      <div class="col-md-6 mb-3">
        <label>Price</label>
        <input type="number" step="0.01" name="price" class="form-control" 
               value="<?php echo $product['price']; ?>" required>
      </div>
      <div class="col-md-6 mb-3">
        <label>Discount (%)</label>
        <input type="number" step="0.01" name="discount" class="form-control" 
               value="<?php echo $product['discount']; ?>">
      </div>
    </div>

    <!-- Stock -->
    <div class="mb-3">
      <label>Stock Quantity</label>
      <input type="number" name="stock_quantity" class="form-control" 
             value="<?php echo $product['stock_quantity']; ?>" required>
    </div>

    <!-- Size & Color -->
    <div class="row">
      <div class="col-md-6 mb-3">
        <label>Size</label>
        <input type="text" name="size" class="form-control" 
               value="<?php echo $product['size']; ?>">
      </div>
      <div class="col-md-6 mb-3">
        <label>Color</label>
        <input type="text" name="color" class="form-control" 
               value="<?php echo $product['color']; ?>">
      </div>
    </div>

    <!-- Material -->
    <div class="mb-3">
      <label>Material</label>
      <input type="text" name="material" class="form-control" 
             value="<?php echo $product['material']; ?>">
    </div>

    <!-- Image -->
    <div class="mb-3">
      <label>Product Image</label>
      <input type="file" name="product_image" class="form-control" accept="image/*">
      <?php if(!empty($product['product_image'])): ?>
        <img src="../<?php echo $product['product_image']; ?>" 
             style="max-height:100px; margin-top:10px;">
      <?php endif; ?>
    </div>

    <!-- Description -->
    <div class="mb-3">
      <label>Description</label>
      <textarea name="product_description" class="form-control" rows="3"><?php echo $product['product_description']; ?></textarea>
    </div>

    <button type="submit" class="btn btn-primary">Update Product</button>
  </form>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(document).ready(function () {
  
  // Load Subcategories dynamically
  $('#categorySelect').change(function () {
    let catId = $(this).val();
    if (catId) {
       $.post('../api/product/get-subCategory.php', {category_id:catId}, function(res){
          $('#subCategorySelect').html(res);
       });
    } else {
      $('#subCategorySelect').html('<option value="">Select Sub Category</option>');
    }
  });

  // Submit Update Form
  $('#editProductForm').submit(function (e) {
    e.preventDefault();
    const formData = new FormData(this);
    $.ajax({
      url: '../api/product/update-product.php',
      type: 'POST',
      data: formData,
      contentType: false,
      processData: false,
      success: res => {
        alert(res.message);
        if(res.status == 'success'){
          window.location.href = "manage-products.php";
        }
      }
    });
  });

});
</script>

<?php include('includes/footer.php'); ?>