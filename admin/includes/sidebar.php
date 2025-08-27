<aside class="sidenav navbar navbar-vertical navbar-expand-xs border-0 border-radius-xl my-3 fixed-start ms-3 mt-2" id="sidenav-main" style="height: 100vh; overflow: hidden;">
  <div class="sidenav-header">
    <i class="fas fa-times p-3 cursor-pointer text-secondary opacity-5 position-absolute end-0 top-0 d-xl-none" id="iconSidenav"></i>
    <a class="navbar-brand m-0" href="index.php">
      <img src="/Metro_Style/admin/assets/img/logo.png" alt="Metro Style Logo" style="width: 5rem;">
      <span class="font-weight-bold ms-2">Metro Style Admin</span>
    </a>
  </div>

  <hr class="horizontal dark mt-0">

  <div class="collapse navbar-collapse w-auto" id="sidenav-collapse-main" style="overflow-y: auto; max-height: calc(100vh - 80px);">
    <ul class="navbar-nav">

      <!-- Dashboard -->
      <li class="nav-item">
        <a class="nav-link active bg-gradient-primary" href="index.php">
          <div class="icon icon-shape icon-sm shadow border-radius-md bg-white text-center me-2 d-flex align-items-center justify-content-center">
            <i class="fas fa-home text-dark"></i>
          </div>
          <span class="nav-link-text ms-1">Dashboard</span>
        </a>
      </li>

      <!-- Products -->
      <!-- <li class="nav-item">
        <a class="nav-link" href="add-product.php">
          <div class="icon icon-shape icon-sm shadow border-radius-md bg-white text-center me-2 d-flex align-items-center justify-content-center">
            <i class="fas fa-tshirt text-dark"></i>
          </div>
          <span class="nav-link-text ms-1">Manage Products</span>
        </a>
      </li> -->
      <!-- Categories -->
      <li class="nav-item">
        <a class="nav-link" href="add_category.php">
          <div class="icon icon-shape icon-sm shadow border-radius-md bg-white text-center me-2 d-flex align-items-center justify-content-center">
            <i class="fas fa-list-alt text-dark"></i>
          </div>
          <span class="nav-link-text ms-1">Categories</span>
        </a>
      </li>

      <!-- Sub Categories -->
      <li class="nav-item">
        <a class="nav-link" href="add_subCateg.php">
          <div class="icon icon-shape icon-sm shadow border-radius-md bg-white text-center me-2 d-flex align-items-center justify-content-center">
            <i class="fas fa-layer-group text-dark"></i>
          </div>
          <span class="nav-link-text ms-1">Sub Categories</span>
        </a>
      </li>
      <!-- ADD Products -->
      <li class="nav-item">
        <a class="nav-link" href="add-product.php">
          <div class="icon icon-shape icon-sm shadow border-radius-md bg-white text-center me-2 d-flex align-items-center justify-content-center">
            <i class="fas fa-plus text-dark"></i>
          </div>
          <span class="nav-link-text ms-1">Add Product</span>
        </a>
      </li>
      <!-- ALL Products -->
      <li class="nav-item">
        <a class="nav-link" href="manage-products.php">
          <div class="icon icon-shape icon-sm shadow border-radius-md bg-white text-center me-2 d-flex align-items-center justify-content-center">
            <i class="fas fa-box-open text-dark"></i>
          </div>
          <span class="nav-link-text ms-1">All Products</span>
        </a>
      </li>


      <!-- Inventory -->
      <li class="nav-item">
        <a class="nav-link" href="inventory-list.php">
          <div class="icon icon-shape icon-sm shadow border-radius-md bg-white text-center me-2 d-flex align-items-center justify-content-center">
            <i class="fas fa-boxes text-primary"></i>
          </div>
          <span class="nav-link-text ms-1">Inventory</span>
        </a>
      </li>

      <!-- Inventory Movements -->
      <li class="nav-item">
        <a class="nav-link" href="inventory-movements.php">
          <div class="icon icon-shape icon-sm shadow border-radius-md bg-white text-center me-2 d-flex align-items-center justify-content-center">
            <i class="fas fa-exchange-alt text-success"></i>
          </div>
          <span class="nav-link-text ms-1">Inventory Movements</span>
        </a>
      </li>






      <!-- Orders -->
      <li class="nav-item">
        <a class="nav-link" href="orders.php">
          <div class="icon icon-shape icon-sm shadow border-radius-md bg-white text-center me-2 d-flex align-items-center justify-content-center">
            <i class="fas fa-shopping-cart text-dark"></i>
          </div>
          <span class="nav-link-text ms-1">Orders</span>
        </a>
      </li>

      <!-- Customers -->
      <li class="nav-item">
        <a class="nav-link" href="customers.php">
          <div class="icon icon-shape icon-sm shadow border-radius-md bg-white text-center me-2 d-flex align-items-center justify-content-center">
            <i class="fas fa-users text-dark"></i>
          </div>
          <span class="nav-link-text ms-1">Customers</span>
        </a>
      </li>

      <!-- Reports -->
      <li class="nav-item">
        <a class="nav-link" href="reports.php">
          <div class="icon icon-shape icon-sm shadow border-radius-md bg-white text-center me-2 d-flex align-items-center justify-content-center">
            <i class="fas fa-chart-line text-dark"></i>
          </div>
          <span class="nav-link-text ms-1">Reports</span>
        </a>
      </li>

      <!-- Coupons -->
      <li class="nav-item">
        <a class="nav-link" href="coupons.php">
          <div class="icon icon-shape icon-sm shadow border-radius-md bg-white text-center me-2 d-flex align-items-center justify-content-center">
            <i class="fas fa-gift text-dark"></i>
          </div>
          <span class="nav-link-text ms-1">Coupons</span>
        </a>
      </li>

      <!-- Inventory/Stock -->
      <!-- <li class="nav-item">
        <a class="nav-link" href="inventory.php">
          <div class="icon icon-shape icon-sm shadow border-radius-md bg-white text-center me-2 d-flex align-items-center justify-content-center">
            <i class="fas fa-cogs text-dark"></i>
          </div>
          <span class="nav-link-text ms-1">Inventory/Stock</span>
        </a>
      </li> -->

      <!-- Website Settings -->
      <!-- <li class="nav-item">
        <a class="nav-link" href="settings.php">
          <div class="icon icon-shape icon-sm shadow border-radius-md bg-white text-center me-2 d-flex align-items-center justify-content-center">
            <i class="fas fa-cogs text-dark"></i>
          </div>
          <span class="nav-link-text ms-1">Website Settings</span>
        </a>
      </li> -->

      <!-- Admin Users -->
      <!-- <li class="nav-item">
        <a class="nav-link" href="users.php">
          <div class="icon icon-shape icon-sm shadow border-radius-md bg-white text-center me-2 d-flex align-items-center justify-content-center">
            <i class="fas fa-user-shield text-dark"></i>
          </div>
          <span class="nav-link-text ms-1">Admin Users</span>
        </a>
      </li> -->

      <!-- Logout -->
      <!-- <li class="nav-item mt-3">
        <a class="nav-link text-danger" href="logout.php">
          <div class="icon icon-shape icon-sm shadow border-radius-md bg-white text-center me-2 d-flex align-items-center justify-content-center">
            <i class="fas fa-sign-out-alt text-danger"></i>
          </div>
          <span class="nav-link-text ms-1">Logout</span>
        </a>
      </li> -->

    </ul>
  </div>
</aside>