<?php session_start(); ?>


<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <title>Admin Login</title>

  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

  <!-- Custom Login CSS -->
  <link href="assets/css/login.css" rel="stylesheet">


  <!-- SweetAlert2 -->
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

  <!-- jQuery -->
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

</head>

<body>

  <div class="login-container" id="loginBox">
    <div class="login-left">
      <h2>Welcome to Metro Style</h2>
      <p>Simplify your admin panel management<br>with modern UI/UX</p>
      <img src="https://cdn-icons-png.flaticon.com/512/3135/3135715.png" alt="Admin" style="width: 200px; margin-top: 30px;">
    </div>

    <div class="login-right">
      <h3 class="mb-4 text-center">Admin Login</h3>
      <form id="loginForm" class="needs-validation" novalidate method="POST" action="">

        <div class="mb-3 mt-4">
          <label>Username</label>
          <input type="text" name="username" class="form-control" placeholder="Enter Username" required>
          <div class="invalid-feedback">
            Username is required.
          </div>
        </div>

        <div class="mb-3 mt-4">
          <label>Password</label>
          <!-- <input type="password" name="password" class="form-control" required> -->
          <div class="position-relative">
            <input type="password" name="password" class="form-control" id="passwordInput" placeholder="Enter Password" required>
            <i class="fas fa-eye toggle-password" id="togglePassword"
              style="position: absolute; top: 50%; right: 15px; transform: translateY(-50%); cursor: pointer;"></i>
          </div>
          <div class="invalid-feedback">
            Password is required.
          </div>
        </div>

        <div class="form-check mt-3">
          <input class="form-check-input" type="checkbox" id="rememberMe">
          <label class="form-check-label" for="rememberMe">Remember Me</label>
        </div>

        <div class="d-grid mt-4">
          <button type="submit" name="login" class="btn btn-primary">Login</button>
        </div>

        <div class="mt-3 text-end">
          <a href="forgot_pswd.php" class="text-muted">Forgot Password?</a>
        </div>
      </form>
    </div>
  </div>

  <!-- Custom Login JS -->
  <script src="assets/js/login.js"></script>
</body>

</html>