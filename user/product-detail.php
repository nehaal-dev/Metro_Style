<?php
include('../config/db.php');
include('../includes/header.php');
include('../includes/navbar.php');
?>

<div class="container py-5" id="product-details">
    <div class="row">
        <!-- Left Side -->
        <div class="col-md-6 text-center">
            <img id="product-image"
                src="../uploads/products/default.jpg"
                class="img-fluid rounded shadow-sm"
                alt="Product"
                style="max-height: 450px; object-fit: contain;">

            <div class="d-flex justify-content-center mt-3 gap-2" id="thumbnails"></div>
        </div>

        <!-- Right Side -->
        <div class="col-md-6">
            <h5 id="brand-name" class="text-uppercase text-muted mb-2"></h5>
            <h2 id="product-name" class="fw-bold mb-3"></h2>
            <p id="description" class="text-secondary"></p>

            <div class="d-flex align-items-center mb-2">
                <h3 class="text-danger fw-bold me-3">₹<span id="price"></span></h3>
                <span id="discount" class="badge bg-success"></span>
            </div>
            <p class="text-muted"><s id="old-price"></s></p>

            <div class="mt-3">
                <label class="form-label fw-bold">Select Size:</label>
                <select id="size" class="form-select w-50"></select>
            </div>

            <div class="mt-3">
                <label class="form-label fw-bold">Select Color:</label>
                <select id="color" class="form-select w-50"></select>
            </div>

            <div class="mt-3">
                <p class="fw-bold">Material:
                    <span id="material" class="text-muted"></span>
                </p>
            </div>

            <div class="mt-3">
                <label class="form-label fw-bold">Quantity:</label>
                <input type="number" id="qty" value="1" min="1" class="form-control w-25">
            </div>

            <div class="mt-4 d-flex gap-3">

                <!-- IMPORTANT: No hardcoded product id -->
                <button class="btn btn-danger btn-lg flex-fill"
                    id="add-to-cart"
                    data-product-id="">
                    <i class="fa fa-shopping-cart me-2"></i> Add to Cart
                </button>

                <button class="btn btn-outline-danger btn-lg flex-fill">
                    <i class="fa fa-heart me-2"></i> Wishlist
                </button>
            </div>
        </div>
    </div>
</div>

<link rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script>
$(document).ready(function() {

    const urlParams = new URLSearchParams(window.location.search);
    const productId = urlParams.get("id");
    if (!productId) return;

    // 🔹 Load Product Details
    $.ajax({
        url: "../api/product/product-details.php",
        type: "GET",
        data: { id: productId },
        dataType: "json",
        success: function(response) {

            if (response.status === "success") {

                const product = response.product;

                // ✅ Set dynamic product id
                $("#add-to-cart").attr("data-product-id", product.id);

                // ✅ Safe image load
                if (product.images && product.images.length > 0) {
                    $("#product-image").attr("src", "../" + product.images[0]);

                    let thumbHtml = "";
                    product.images.forEach(img => {
                        thumbHtml += `
                            <img src="../${img}" 
                                 class="img-thumbnail"
                                 style="width:80px;height:80px;cursor:pointer;object-fit:cover;">
                        `;
                    });

                    $("#thumbnails").html(thumbHtml);

                    $("#thumbnails img").click(function() {
                        $("#product-image").attr("src", $(this).attr("src"));
                    });
                }

                $("#brand-name").text(product.brand_name || "");
                $("#product-name").text(product.product_name || "");
                $("#description").text(product.product_description || "");
                $("#price").text(product.price || "");
                $("#material").text(product.material || "-");

                // Discount
                if (product.discount && product.discount > 0) {
                    $("#discount").text(product.discount + "% OFF");
                    let oldPrice = (parseFloat(product.price) /
                        (1 - (product.discount / 100))).toFixed(2);
                    $("#old-price").text("₹" + oldPrice);
                }

                // Sizes
                if (product.size && product.size.length > 0) {
                    $("#size").html(
                        product.size.map(s =>
                            `<option value="${s}">${s}</option>`
                        ).join('')
                    );
                }

                // Colors
                if (product.color && product.color.length > 0) {
                    $("#color").html(
                        product.color.map(c =>
                            `<option value="${c}">${c}</option>`
                        ).join('')
                    );
                }

            } else {
                $("#product-details").html(
                    `<p class="text-center text-danger">${response.message}</p>`
                );
            }
        }
    });

    // 🔹 Add To Cart
    $("#add-to-cart").click(function() {

        let product_id = $(this).data("product-id");
        let size = $("#size").val();
        let color = $("#color").val();
        let quantity = $("#qty").val();

        if (!product_id) {
            alert("Product not loaded properly");
            return;
        }

        $.ajax({
            url: "../api/cart/add-to-cart.php",
            type: "POST",
            data: {
                product_id: product_id,
                size: size,
                color: color,
                quantity: quantity
            },
            dataType: "json",
            success: function(res) {

                if (res.status === "success") {
                    alert("Product Added to Cart");
                    $("#cart-count").text(res.cart_count);
                } else {
                    alert(res.message);
                }

            }
        });

    });

});
</script>

<?php include('../includes/footer.php'); ?>