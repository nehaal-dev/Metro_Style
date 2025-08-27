<?php $token = $_GET['token'] ?? ''; ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Reset Password</title>

  <!-- Bootstrap -->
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

    .btn-success {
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
          <h4 class="text-center mb-4 text-success fw-bold">Reset Password</h4>

          <form id="resetForm">
            <!-- Hidden Token -->
            <input type="hidden" name="token" value="<?php echo htmlspecialchars($token); ?>">

            <div class="mb-3">
              <label for="new_password">New Password</label>
              <input type="password" name="new_password" id="new_password" class="form-control" required>
            </div>

            <button type="submit" class="btn btn-success w-100">Update Password</button>
          </form>

          <div class="mt-3 text-center">
            <a href="login.php" class="text-decoration-none">Back to Login</a>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- External JS File -->
  <script src="assets/js/reset_pwd.js"></script>
</body>
</html>