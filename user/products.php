<?php
include('../config/db.php');
include('../includes/header.php');
include('../includes/navbar.php');

// URL se category_id pakdo
$category_id = isset($_GET['category_id']) ? intval($_GET['category_id']) : 0;


$subcategory_id = 0;

// Check URL param
if (isset($_GET['sub'])) {
  $subcategory_id = intval($_GET['sub']);
}

// Ab DB se products fetch kar sakte ho
$sql = "SELECT brand_name,product_name,price,discount FROM products WHERE subcategory_id = $subcategory_id AND status='active'";
$result = mysqli_query($conn, $sql);
?>

<!-- Hero Banner / Slider -->
<section class="mb-5">
  <div id="heroCarousel" class="carousel slide" data-bs-ride="carousel">
    <!-- Indicators -->
    <div class="carousel-indicators" id="carousel-indicators"></div>

    <!-- Slides -->
    <div class="carousel-inner" id="carousel-inner"></div>

    <!-- Controls -->
    <button class="carousel-control-prev" type="button" data-bs-target="#heroCarousel" data-bs-slide="prev">
      <span class="carousel-control-prev-icon  "></span>
    </button>
    <button class="carousel-control-next" type="button" data-bs-target="#heroCarousel" data-bs-slide="next">
      <span class="carousel-control-next-icon "></span>
    </button>
  </div>
</section>


<!-- Shop By Category -->
<section class="mb-5">
  <div class="card border-0 shadow-sm">
    <div class="card-header bg-white border-0 text-center">
      <h2 class="fw-bold text-dark">Biggest Deals On Top Drips</h2>
      <p class="text-muted">Shop your favourite categories with exclusive offers</p>
    </div>
    <div class="card-body">
      <div class="row g-4" id="subcategory-container">
        <!-- Subcategories will be injected here -->
      </div>
    </div>
  </div>
</section>


<!-- Products Section -->
<section class="mb-5">
  <div class="container">
    <div class="row g-4" id="products-container">
      <!-- Products will load here dynamically -->
    </div>
  </div>




  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

  <!-- Bootstrap JS + Popper -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <script>
    $(document).ready(function() {
      // ✅ Get category_id from URL
      const urlParams = new URLSearchParams(window.location.search);
      const categoryId = urlParams.get("category_id");

      if (categoryId) {
        // ✅ Banner fetch
        $.ajax({
          url: "../api/banner/get-banners.php",
          type: "GET",
          data: {
            category_id: categoryId
          },
          dataType: "json",
          success: function(response) {
            if (response.status === "success" && response.banners.length > 0) {
              let indicators = "";
              let slides = "";

              response.banners.forEach((banner, index) => {
                indicators += `
                          <button type="button" data-bs-target="#heroCarousel" 
                            data-bs-slide-to="${index}" 
                            class="${index === 0 ? "active" : ""}">
                          </button>`;

                slides += `
                          <div class="carousel-item ${index === 0 ? "active" : ""}">
                            <img src="${banner.url}" class="d-block w-100 object-fit-cover" alt="Banner ${index+1}" height="620px">
                          </div>`;
              });

              $("#carousel-indicators").html(indicators);
              $("#carousel-inner").html(slides);
            } else {
              $("#carousel-inner").html(`
                      <div class="carousel-item active">
                        <img src="../assets/banners/genz.png" class="d-block w-100" alt="Default Banner">
                      </div>`);
            }
          },
          error: function() {
            console.error("Error fetching banners.");
          }
        });

        // ✅ Subcategory Fetch
        $.ajax({
          url: "../api/sub-category/get-subcategories.php",
          type: "GET",
          data: {
            category_id: categoryId
          },
          dataType: "json",
          success: function(response) {
            if (response.status === "success" && response.subcategories.length > 0) {
              let cards = "";
              response.subcategories.forEach(subcat => {
                cards += `
                          <div class="col-md-4 mb-4">
                            <div class="card shadow-lg h-100">
                              <img src="../uploads/subcategory/${subcat.image}" class="card-img-top" alt="${subcat.meta_title}" height="390px">
                              <div class="card-body text-center">
                                <h5 class="card-title">${subcat.title}</h5>
                                <p class="text-muted">${subcat.offer_text}</p>
                             
                                <a href="products.php?sub=${subcat.id}" class="btn btn-info">Shop Now</a>
                              </div>
                            </div>
                          </div>`;
              });
              $("#subcategory-container").html(cards);
            } else {
              $("#subcategory-container").html(`<p class="text-center text-muted">No subcategories found.</p>`);
            }
          },
          error: function() {
            $("#subcategory-container").html(`<p class="text-center text-danger">Error loading subcategories.</p>`);
          }
        });
      }


      // ✅ URL se subcategory_id nikal lo
      //const urlParams = new URLSearchParams(window.location.search);
      const subcategoryId = urlParams.get("sub");

      if (subcategoryId) {
        $.ajax({
          url: "../api/product/get-products.php",
          type: "GET",
          data: {
            subcategory_id: subcategoryId
          },
          dataType: "json",
          success: function(response) {
            if (response.status === "success" && response.products.length > 0) {
              let cards = "";
              response.products.forEach(product => {
                cards += `
                          <div class="col-md-3">
                            <div class="card h-100 shadow-sm">
                     <img src="../${product.image}" class="card-img-top"  alt="${product.product_name}" height="250px">

                              <div class="card-body text-center">
                                <h5 class="text-muted mb-1">${product.brand_name}</h5>
                                <h6 class="fw-bold">${product.product_name}</h6>

                                <p class="mb-2">
                                  <span class="fw-bold text-dark">₹${product.price}</span>
                                  ${product.discount > 0 
                                    ? `<span class="badge bg-danger ms-2">${product.discount}% OFF</span>` 
                                    : ""}
                                </p>

                                <a href="product-detail.php?id=${product.id}" class="btn btn-sm btn-primary">Add to Cart</a>
                                <a href="product-detail.php?id=${product.id}" class="btn btn-sm btn-outline-danger">
                                <i class="fa fa-heart"></i> Wishlist
                               </a>

                              </div>
                            </div>
                          </div>`;
              });
              $("#products-container").html(cards);
            } else {
              $("#products-container").html(`<p class="text-center text-muted">No products found in this subcategory.</p>`);
            }
          },
          error: function() {
            $("#products-container").html(`<p class="text-center text-danger">Error loading products.</p>`);
          }
        });
      }
    });
  </script>


  <?php include('../includes/footer.php'); ?>