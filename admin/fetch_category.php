<?php include('auth-check.php');   ?>

<?php include('includes/header.php'); ?>

<!doctype html>
<html lang="en">

<head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">

    <title>Hello, world!</title>
</head>

<body>
   
    <div class="container mt-5">
  <div class="row justify-content-center">
    <div class="col-lg-12 col-md-12">
      <div class="card shadow-lg border-0 rounded-4">
        <!-- Card Header -->
        <div class="card-header bg-gradient text-white text-center rounded-top-4" 
             style="background: linear-gradient(90deg, #ff6a00, #ee0979);">
          <h1 class="mb-0 fw-bold text-danger">🛍️ PRODUCTS CATEGORY</h1>
        </div>

        <!-- Card Body -->
        <div class="card-body p-5 bg-light">
          <div id="categBtn" class="d-flex flex-wrap justify-content-center gap-3">
            <!-- Dynamic Category Buttons will load here -->
          </div>
        </div>

        <!-- Card Footer -->
        <div class="card-footer text-center bg-white border-0">
          <small class="text-muted">Choose your category to explore products</small>
        </div>
      </div>
    </div>
  </div>
</div>




    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js" integrity="sha384-IQsoLXl5PILFhosVNubq5LC7Qb9DXgDA9i+tQ8Zj3iwWAwPtgFTxbJ8NT4GN1R8p" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.min.js" integrity="sha384-cVKIPhGWiC2Al4u+LWgxfKTRIcfu0JTxR+EQDz/bgldoEyl4H0zUF0QKbrJ0EcQF" crossorigin="anonymous"></script>
    <!-- Scripts -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" />

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="assets/js/category.js"></script>
</body>

</html>




<?php include('includes/footer.php'); ?>