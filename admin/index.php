<?php
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
  header("Location: login.php");
  exit;
}
?>


<?php include('includes/header.php') ?>


<div class="container-fluid py-4">
  <div class="row">
    <div class="col-lg-6 col-12">
      <div class="row">
        <!--1  🛒 Orders -->
        <div class="col-lg-6 col-md-6 col-12">
          <div class="card">
            <span class="mask bg-gradient-warning opacity-10 border-radius-lg"></span>
            <div class="card-body p-3 position-relative">
              <div class="row">
                <!-- Left side -->
                <div class="col-8 text-start">

                  <div class="icon icon-shape bg-white shadow text-center border-radius-2xl">
                    <i class="fas fa-shopping-cart text-info text-gradient text-lg opacity-10" aria-hidden="true"></i>
                  </div>

                  <h5 class="text-white font-weight-bolder mb-0 mt-3">
                    2300 <!-- Ye dynamic aayega DB se -->
                  </h5>
                  <span class="text-white text-sm">Orders</span>
                </div>
                <!-- Right side -->
                <div class="col-4">
                  <div class="dropdown text-end mb-6">
                    <a href="javascript:;" class="cursor-pointer" id="dropdownOrders" data-bs-toggle="dropdown" aria-expanded="false">
                      <i class="fa fa-ellipsis-h text-white"></i>
                    </a>
                    <ul class="dropdown-menu px-2 py-3" aria-labelledby="dropdownOrders">
                      <li><a class="dropdown-item border-radius-md" href="#">View Details</a></li>
                      <li><a class="dropdown-item border-radius-md" href="#">Manage Orders</a></li>
                    </ul>
                  </div>
                  <p class="text-white text-sm text-end font-weight-bolder mt-auto mb-0">+15%</p>
                </div>
              </div>
            </div>
          </div>
        </div>
        <!-- 2.	💰 Revenue → Total Revenue (₹) -->
        <div class="col-lg-6 col-md-6 col-12 mt-4 mt-md-0">
          <div class="card">
            <span class="mask bg-success opacity-10 border-radius-lg"></span>
            <div class="card-body p-3 position-relative">
              <div class="row">
                <div class="col-8 text-start">
                  <div class="icon icon-shape bg-white shadow text-center border-radius-2xl">
                    <i class="fa-solid fa-coins text-success text-lg"></i>
                  </div>

                  <h5 class="text-white font-weight-bolder mb-0 mt-3">
                    ₹ 1,20,000
                  </h5>
                  <span class="text-white text-sm">Total Revenue</span>
                </div>
                <div class="col-4">
                  <div class="dropstart text-end mb-6">
                    <a href="javascript:;" class="cursor-pointer" id="dropdownRevenue" data-bs-toggle="dropdown" aria-expanded="false">
                      <i class="fa fa-ellipsis-h text-white"></i>
                    </a>
                    <ul class="dropdown-menu px-2 py-3" aria-labelledby="dropdownRevenue">
                      <li><a class="dropdown-item border-radius-md" href="javascript:;">View Details</a></li>
                      <li><a class="dropdown-item border-radius-md" href="javascript:;">Export Report</a></li>
                      <li><a class="dropdown-item border-radius-md" href="javascript:;">Something else</a></li>
                    </ul>
                  </div>
                  <p class="text-white text-sm text-end font-weight-bolder mt-auto mb-0">+18%</p>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>

      <div class="row mt-4">
        <!-- 	3.	📦 Products → Total Products in Inventory-->
        <div class="col-lg-6 col-md-6 col-12">
          <div class="card">
            <span class="mask bg-primary opacity-10 border-radius-lg"></span>
            <div class="card-body p-3 position-relative">
              <div class="row">
                <!-- Left Side -->
                <div class="col-8 text-start">
                  <div class="icon icon-shape bg-white shadow text-center border-radius-2xl">
                    <i class="fas fa-box text-primary text-lg"></i>
                  </div>
                  <h5 class="text-white font-weight-bolder mb-0 mt-3">
                    2300
                  </h5>
                  <span class="text-white text-sm">Total Products</span>
                </div>

                <!-- Right Side -->
                <div class="col-4">
                  <div class="dropdown text-end mb-6">
                    <a href="javascript:;" class="cursor-pointer" id="dropdownProducts" data-bs-toggle="dropdown" aria-expanded="false">
                      <i class="fa fa-ellipsis-h text-white"></i>
                    </a>
                    <ul class="dropdown-menu px-2 py-3" aria-labelledby="dropdownProducts">
                      <li><a class="dropdown-item border-radius-md" href="javascript:;">View All</a></li>
                      <li><a class="dropdown-item border-radius-md" href="javascript:;">Add New Product</a></li>
                      <li><a class="dropdown-item border-radius-md" href="javascript:;">Low Stock</a></li>
                    </ul>
                  </div>
                  <p class="text-white text-sm text-end font-weight-bolder mt-auto mb-0">+15%</p>
                </div>
              </div>
            </div>
          </div>
        </div>
        <!-- 4.	👤 Customers → Total Registered Customers -->
        <div class="col-lg-6 col-md-6 col-12 mt-4 mt-md-0">
          <div class="card">
            <span class="mask bg-info opacity-10 border-radius-lg"></span>
            <div class="card-body p-3 position-relative">
              <div class="row">
                <!-- Left Side -->
                <div class="col-8 text-start">
                  <div class="icon icon-shape bg-white shadow text-center border-radius-2xl">
                    <i class="fa-solid fa-users text-info text-lg"></i>
                  </div>
                  <h5 class="text-white font-weight-bolder mb-0 mt-3">
                    940
                  </h5>
                  <span class="text-white text-sm">Total Customers</span>
                </div>

                <!-- Right Side -->
                <div class="col-4">
                  <div class="dropstart text-end mb-6">
                    <a href="javascript:;" class="cursor-pointer" id="dropdownCustomers" data-bs-toggle="dropdown" aria-expanded="false">
                      <i class="fa fa-ellipsis-h text-white"></i>
                    </a>
                    <ul class="dropdown-menu px-2 py-3" aria-labelledby="dropdownCustomers">
                      <li><a class="dropdown-item border-radius-md" href="javascript:;">View All Customers</a></li>
                      <li><a class="dropdown-item border-radius-md" href="javascript:;">Add New Customer</a></li>
                      <li><a class="dropdown-item border-radius-md" href="javascript:;">Top Customers</a></li>
                    </ul>
                  </div>
                  <p class="text-white text-sm text-end font-weight-bolder mt-auto mb-0">+90%</p>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Reviews -->
    <div class="col-lg-6 col-12 mt-4 mt-lg-0">
      <div class="card shadow h-100">
        <div class="card-header pb-0 p-3">
          <h6 class="mb-0">Reviews</h6>
        </div>
        <div class="card-body pb-0 p-3">
          <ul class="list-group">
            <li class="list-group-item border-0 d-flex align-items-center px-0 mb-0">
              <div class="w-100">
                <div class="d-flex mb-2">
                  <span class="me-2 text-sm font-weight-bold text-dark">Positive Reviews</span>
                  <span class="ms-auto text-sm font-weight-bold">80%</span>
                </div>
                <div>
                  <div class="progress progress-md">
                    <div class="progress-bar bg-primary w-80" role="progressbar" aria-valuenow="60" aria-valuemin="0" aria-valuemax="100"></div>
                  </div>
                </div>
              </div>
            </li>
            <li class="list-group-item border-0 d-flex align-items-center px-0 mb-2">
              <div class="w-100">
                <div class="d-flex mb-2">
                  <span class="me-2 text-sm font-weight-bold text-dark">Neutral Reviews</span>
                  <span class="ms-auto text-sm font-weight-bold">17%</span>
                </div>
                <div>
                  <div class="progress progress-md">
                    <div class="progress-bar bg-primary w-10" role="progressbar" aria-valuenow="10" aria-valuemin="0" aria-valuemax="100"></div>
                  </div>
                </div>
              </div>
            </li>
            <li class="list-group-item border-0 d-flex align-items-center px-0 mb-2">
              <div class="w-100">
                <div class="d-flex mb-2">
                  <span class="me-2 text-sm font-weight-bold text-dark">Negative Reviews</span>
                  <span class="ms-auto text-sm font-weight-bold">3%</span>
                </div>
                <div>
                  <div class="progress progress-md">
                    <div class="progress-bar bg-primary w-5" role="progressbar" aria-valuenow="5" aria-valuemin="0" aria-valuemax="100"></div>
                  </div>
                </div>
              </div>
            </li>
          </ul>
        </div>
        <div class="card-footer pt-0 p-3 d-flex align-items-center">
          <div class="w-60">
            <p class="text-sm">
              More than <b>1,500,000</b> developers used Creative Tim's products and over <b>700,000</b> projects were created.
            </p>
          </div>
          <div class="w-40 text-end">
            <a class="btn btn-dark mb-0 text-end" href="javascript:;">View all reviews</a>
          </div>
        </div>
      </div>
    </div>
  </div>

 

  <div class="row my-4">
  <!-- 🛍 Top Selling Products -->
  <div class="col-lg-7 col-md-6 mb-md-0 mb-4">
    <div class="card">
      <div class="card-header pb-0">
        <div class="row">
          <div class="col-lg-6 col-7">
            <h6><i class="fa-solid fa-cart-shopping text-info"></i> Top Selling Products</h6>
            <p class="text-sm mb-0">
              <i class="fa fa-check text-success" aria-hidden="true"></i>
              <span class="font-weight-bold ms-1">5 Best Sellers</span> this week
            </p>
          </div>
          <div class="col-lg-6 col-5 my-auto text-end">
            <!-- Dropdown for Actions -->
            <div class="dropdown float-lg-end pe-4">
              <a class="cursor-pointer" id="dropdownTable" data-bs-toggle="dropdown" aria-expanded="false">
                <i class="fa fa-ellipsis-v text-secondary"></i>
              </a>
              <ul class="dropdown-menu px-2 py-3 ms-sm-n4 ms-n5" aria-labelledby="dropdownTable">
                <li><a class="dropdown-item border-radius-md" href="javascript:;">View All</a></li>
                <li><a class="dropdown-item border-radius-md" href="javascript:;">Download Report</a></li>
                <li><a class="dropdown-item border-radius-md" href="javascript:;">Something else here</a></li>
              </ul>
            </div>
          </div>
        </div>
      </div>

      <!-- Product Table -->
      <div class="card-body px-0 pb-2">
        <div class="table-responsive">
          <table class="table align-items-center mb-0">
            <thead>
              <tr>
                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Product</th>
                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Category</th>
                <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Price</th>
                <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Sales</th>
              </tr>
            </thead>
            <tbody>
              <!-- TODO: Backend se loop -->
              <tr>
                <td>
                  <div class="d-flex px-2 py-1">
                    <div>
                      <img src="../assets/img/products/shirt.jpg" class="avatar avatar-sm me-3" alt="shirt">
                    </div>
                    <div class="d-flex flex-column justify-content-center">
                      <h6 class="mb-0 text-sm">Men's Cotton Shirt</h6>
                    </div>
                  </div>
                </td>
                <td><span class="text-xs font-weight-bold">Fashion</span></td>
                <td class="align-middle text-center text-sm"><span class="text-xs font-weight-bold">₹799</span></td>
                <td class="align-middle text-center"><span class="badge bg-gradient-success">120 Sold</span></td>
              </tr>
              <tr>
                <td>
                  <div class="d-flex px-2 py-1">
                    <div>
                      <img src="../assets/img/products/shoes.jpg" class="avatar avatar-sm me-3" alt="shoes">
                    </div>
                    <div class="d-flex flex-column justify-content-center">
                      <h6 class="mb-0 text-sm">Running Shoes</h6>
                    </div>
                  </div>
                </td>
                <td><span class="text-xs font-weight-bold">Footwear</span></td>
                <td class="align-middle text-center text-sm"><span class="text-xs font-weight-bold">₹2,499</span></td>
                <td class="align-middle text-center"><span class="badge bg-gradient-info">98 Sold</span></td>
              </tr>
              <tr>
                <td>
                  <div class="d-flex px-2 py-1">
                    <div>
                      <img src="../assets/img/products/watch.jpg" class="avatar avatar-sm me-3" alt="watch">
                    </div>
                    <div class="d-flex flex-column justify-content-center">
                      <h6 class="mb-0 text-sm">Smart Watch</h6>
                    </div>
                  </div>
                </td>
                <td><span class="text-xs font-weight-bold">Electronics</span></td>
                <td class="align-middle text-center text-sm"><span class="text-xs font-weight-bold">₹1,999</span></td>
                <td class="align-middle text-center"><span class="badge bg-gradient-warning">85 Sold</span></td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>

  <!-- 🔥 Live Orders -->
  <div class="col-lg-5 col-md-6">
    <div class="card h-100">
      <div class="card-header pb-0">
        <h6><i class="fa-solid fa-truck text-warning"></i> Live Orders</h6>
        <p class="text-sm">
          <i class="fa fa-arrow-up text-success" aria-hidden="true"></i>
          <span class="font-weight-bold">24%</span> this month
        </p>
      </div>
      <div class="card-body p-3">
        <!-- TODO: Backend se live orders inject -->
        <p class="text-secondary text-sm">🚧 Coming soon (API Data)</p>
      </div>
    </div>
  </div>
</div>

<!-- 📊 Revenue Overview -->
<div class="row mt-4">
  <div class="col-lg-12">
    <div class="card z-index-2">
      <div class="card-body p-3">
        <h6 class="ms-2 mt-4 mb-2">💰 Revenue Overview</h6>

        <!-- Dropdown -->
        <select id="revenueFilter" class="form-select mb-3" style="width:200px;">
          <option value="daily">Daily</option>
          <option value="monthly">Monthly</option>
          <option value="yearly">Yearly</option>
        </select>

        <canvas id="revenueChart" height="120"></canvas>
      </div>
    </div>
  </div>
</div>

<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
  let ctx = document.getElementById("revenueChart").getContext("2d");
  let revenueChart;

  function loadRevenue(period = "daily") {
    fetch("get_revenue.php?period=" + period)
      .then(res => res.json())
      .then(data => {
        if (revenueChart) {
          revenueChart.destroy();
        }
        revenueChart = new Chart(ctx, {
          type: "bar",
          data: {
            labels: data.labels.reverse(),
            datasets: [{
              label: "Revenue (₹)",
              data: data.values.reverse(),
              backgroundColor: "rgba(75, 192, 192, 0.6)"
            }]
          },
          options: {
            responsive: true,
            plugins: {
              legend: { display: false }
            },
            scales: {
              y: { beginAtZero: true }
            }
          }
        });
      });
  }

  // Load default chart
  loadRevenue();

  // Dropdown change
  document.getElementById("revenueFilter").addEventListener("change", function () {
    loadRevenue(this.value);
  });
</script>
  
</div>

 






  <?php include('includes/footer.php') ?>