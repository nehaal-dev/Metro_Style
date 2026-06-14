<?php
include __DIR__ . '/../config/db.php';
?>

<nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm sticky-top">
    <div class="container">
        <!-- Logo -->
        <a class="navbar-brand fw-bold text-info" href="<?php echo $base_url; ?>/index.php">
            <img src="<?php echo $base_url; ?>/assets/images/logo.png" alt="Logo" height="50" width="68" style="background-color:none; border-radius:15px; padding:0px;">
        </a>

        <!-- Toggler -->

        <!-- Nav Items -->
        <div class="collapse navbar-collapse" id="navbarNavDropdown">

            <ul class="navbar-nav mx-auto">
                <?php
                // category
                $sql = "SELECT * FROM category WHERE status = 1 ORDER BY category_name ASC";
                $result = mysqli_query($conn, $sql);

                if (mysqli_num_rows($result) > 0) {
                    while ($cat = mysqli_fetch_assoc($result)) {
                ?>
                        <li class="nav-item dropdown position-static">
                            <!-- Category Name Clickable -->
                            <a class="nav-link text-dark fw-semibold text-decoration-none"
                                href="<?php echo $base_url; ?>user/products.php?category_id=<?php echo $cat['category_id']; ?>">
                                <?php echo $cat['category_name']; ?>
                            </a>
                            <div class="dropdown-menu mega-menu p-4 mt-0 border-0 shadow">
                                <div class="row">
                                    <?php
                                    // Subcategories
                                    $sub_sql = "SELECT * FROM subcategory WHERE category_id = " . $cat['category_id'] . " AND status = 1 ORDER BY subcategory_name ASC";
                                    $sub_res = mysqli_query($conn, $sub_sql);

                                    if (mysqli_num_rows($sub_res) > 0) {
                                        while ($sub = mysqli_fetch_assoc($sub_res)) {
                                    ?>
                                            <div class="col-md-3 mb-3">
                                                <!-- Subcategory name clickable -->
                                                <a href="products.php?sub=<?php echo $sub['subcategory_id']; ?>"
                                                    class="d-block mb-1 fw-bold text-secondary text-decoration-none">
                                                    <?php echo $sub['subcategory_name']; ?>
                                                </a>

                                            </div>
                                    <?php
                                        }
                                    } else {
                                        echo '<div class="col-md-12"><p class="text-muted">No Subcategories</p></div>';
                                    }
                                    ?>
                                </div>
                            </div>
                        </li>
                <?php
                    }
                }
                ?>
            </ul>
            <!-- Icons -->
            <ul class="navbar-nav ms-auto align-items-center">
                <!-- Search -->
                <li class="nav-item me-3">
                    <form action="<?php echo $base_url; ?>/search.php" method="GET" class="d-flex align-items-center">
                        <i class="bi bi-search me-2" style="color:rgb(157, 8, 8); font-size:1.2rem;"></i>
                        <input type="text" name="q" id="search" placeholder="Search">
                    </form>
                </li>
                <!-- Wishlist -->
                <li class="nav-item me-3">
                    <a href="<?php echo $base_url; ?>/user/wishlist.php" class="nav-link"><i class="bi bi-heart fs-5"></i></a>
                </li>
                <!-- Cart -->
                <!-- <li class="nav-item me-3">
                    <a href="<?php echo $base_url; ?>/user/cart.php" class="nav-link"><i class="bi bi-bag fs-5"></i></a>
                </li> -->
                <li class="nav-item me-3 position-relative">
                    <a href="<?php echo $base_url; ?>/user/cart.php" class="nav-link">
                        <i class="bi bi-bag fs-5"></i>
                        <span id="cart-count"
                            class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                            0
                        </span>
                    </a>
                </li>

                
                <!-- Profile -->
                <li class="nav-item">
                    <a href="<?php echo $base_url; ?>/user/login.php" class="nav-link"><i class="bi bi-person fs-5"></i></a>
                </li>
            </ul>
        </div>
    </div>
</nav>