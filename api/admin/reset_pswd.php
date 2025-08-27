<?php

// ✅ Enable error reporting
ini_set('display_errors', 1);
error_reporting(E_ALL);

// Add this line at the top (after error_reporting)
date_default_timezone_set('Asia/Kolkata');

// ✅ Send JSON response
header('Content-Type: application/json');

// ✅ Include DB and mail files
require_once '../../config/db.php';
require_once '../../includes/send_email.php';

// ✅ Set MySQL timezone to India (important)
mysqli_query($conn, "SET time_zone = '+05:30'");

// ✅ Get POST data
$token = $_POST['token'] ?? '';
$newPass = trim($_POST['new_password'] ?? '');

// ✅ Validate inputs
if (empty($token) || empty($newPass)) {
  echo json_encode(['success' => false, 'message' => 'All fields are required.']);
  exit;
}

if (strlen($newPass) < 6) {
  echo json_encode(['success' => false, 'message' => 'Password must be at least 6 characters.']);
  exit;
}

// ✅ Prepare token check query
$stmt = mysqli_prepare($conn, "SELECT * FROM users WHERE reset_token = ?");
mysqli_stmt_bind_param($stmt, 's', $token);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

// ✅ If user found
if ($result && mysqli_num_rows($result) === 1) {
  $user = mysqli_fetch_assoc($result);

  // ✅ Debug: check current time vs token expiry
  $current_time = date('Y-m-d H:i:s');
  $expiry_time = $user['token_expiry'];

  if (strtotime($expiry_time) < strtotime($current_time)) {
    echo json_encode([
      'success' => false,
      'message' => 'Token expired.',
      'debug' => [
        'current_time' => $current_time,
        'token_expiry' => $expiry_time
      ]
    ]);
    exit;
  }

  // ✅ Update password
  $hashed = password_hash($newPass, PASSWORD_DEFAULT);

  $update = mysqli_prepare($conn, "UPDATE users SET password = ?, reset_token = NULL, token_expiry = NULL WHERE reset_token = ?");
  mysqli_stmt_bind_param($update, 'ss', $hashed, $token);
  mysqli_stmt_execute($update);

  // ✅ Send confirmation email
  sendResetConfirmationEmail($user['email'], $user['username']);

  echo json_encode(['success' => true, 'message' => 'Password updated successfully.']);
} else {
  echo json_encode(['success' => false, 'message' => 'Invalid or expired token!']);
}