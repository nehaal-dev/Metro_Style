<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

?>







<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <title>Forgot Password</title>

  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

  <!-- SweetAlert2 -->
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

  <!-- jQuery -->
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

  <style>
    body {
      background-color: #f8f9fa;
    }

    .card {
      border-radius: 12px;
    }

    .container {
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
    }

    .btn-primary {
      border-radius: 8px;
    }

    label {
      font-weight: 500;
    }
  </style>
</head>

<body>
  <div class="container">
    <div class="row justify-content-center w-100">
      <div class="col-md-6">
        <div class="card shadow p-4">
          <h4 class="text-center mb-4 text-primary fw-bold">Forgot Password</h4>

          <form id="forgotForm" novalidate>
            <div class="mb-3">
              <label for="username">Username or Email</label>
              <input type="text" name="username" id="username" class="form-control" required>
              <div class="invalid-feedback">
                Username is required.
              </div>
            </div>

            <button type="submit" class="btn btn-primary w-100">Send Reset Link</button>
          </form>

          <div class="mt-3 text-center">
            <a href="login.php" class="text-decoration-none">Back to Login</a>
          </div>

        </div>
      </div>
    </div>
  </div>

  <!-- Custom JS File -->
  <script src="assets/js/forgot_pswd.js"></script>
</body>

</html>