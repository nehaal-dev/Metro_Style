<?php include('auth-check.php'); ?>
<?php include('includes/header.php'); ?>

<div class="container mt-4">
  <h3>Manage Products</h3>
  <table class="table table-bordered mt-3">
    <thead>
      <tr>
        <th>ID</th>
        <th>Image</th>
        <th>Name</th>
        <th>Brand</th>
        <th>Category</th>
        <th>Subcategory</th>
        <th>Price</th>
        <th>Discount</th>
        <th>Stock</th>
        <th>Size</th>
        <th>Color</th>
        <th>Material</th>
        <th>Description</th>
        <th>Actions</th>
      </tr>
    </thead>
    <tbody id="productTable"></tbody>
  </table>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<!-- <script>
  $(document).ready(function() {
    fetchProducts();

    function fetchProducts() {
      $.get('../api/product/fetch-products.php', function(res) {
        let html = '';
        res.forEach(p => {
          html += `<tr>
          <td>${p.product_id}</td>
          <td><img src="../${p.product_image}" style="height:50px; width:50px; object-fit:cover;"></td>
          <td>${p.product_name}</td>
          <td>${p.brand_name}</td>
          <td>${p.category_name}</td>
          <td>${p.subcategory_name}</td>
          <td>${p.price}</td>
          <td>${p.discount}</td>
          <td>${p.stock_quantity}</td>
          <td>${p.size}</td>
          <td>${p.color}</td>
          <td>${p.material}</td>
          <td>${p.product_description}</td>
          <td>
            <a href="edit-product.php?id=${p.product_id}" class="btn btn-info btn-sm">Edit</a>
            <button data-id="${p.product_id}" class="btn btn-danger btn-sm deleteBtn">Delete</button>
          </td>
        </tr>`;
        });
        $('#productTable').html(html);
      }, 'json');
    }
    $(document).on("click", ".deleteBtn", function() {
      let productId = $(this).data("id"); // button me data-id hona chahiye

      if (confirm("Are you sure you want to delete this product?")) {
        $.ajax({
          url: "../api/product/delete-product.php",
          type: "POST",
          data: {
            product_id: productId
          },
          success: function(response) {
            let res = JSON.parse(response);
            alert(res.message);

            if (res.status === "success") {
              fetchProducts(); // ✅ sahi function call karo
            }


          }
        });
      }
    });
  });
</script> -->

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
  $(document).ready(function() {
    fetchProducts();

    // ✅ Products fetch karne ka function
    function fetchProducts() {
      $.get('../api/product/fetch-products.php', function(res) {
        let html = '';
        res.forEach(p => {
          html += `<tr>
            <td>${p.product_id}</td>
            <td><img src="../${p.product_image}" style="height:50px; width:50px; object-fit:cover;"></td>
            <td>${p.product_name}</td>
            <td>${p.brand_name}</td>
            <td>${p.category_name}</td>
            <td>${p.subcategory_name}</td>
            <td>${p.price}</td>
            <td>${p.discount}</td>
            <td>${p.stock_quantity}</td>
            <td>${p.size}</td>
            <td>${p.color}</td>
            <td>${p.material}</td>
            <td>${p.product_description}</td>
            <td>
              <a href="edit-product.php?id=${p.product_id}" class="btn btn-info btn-sm">Edit</a>
              <button data-id="${p.product_id}" class="btn btn-danger btn-sm deleteBtn">Delete</button>
            </td>
          </tr>`;
        });
        $('#productTable').html(html);
      }, 'json');
    }

    // ✅ Delete function
    $(document).on("click", ".deleteBtn", function() {
      let productId = $(this).data("id");

      if (confirm("Are you sure you want to delete this product?")) {
        $.ajax({
          url: "../api/product/delete-product.php",
          type: "POST",
          data: { product_id: productId },
          dataType: "json", // ✅ ye add karna zaroori hai
          success: function(res) {
            alert(res.message);

            if (res.status === "success") {
              fetchProducts(); // ✅ ab table refresh hoga
            }
          },
          error: function(err) {
            alert("Something went wrong!");
            console.log(err);
          }
        });
      }
    });
  });
</script>

<?php include('includes/footer.php'); ?>