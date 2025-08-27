<?php
session_start();
header('Content-Type: application/json');
include('../../config/db.php'); // corrected relative path

// Only accept POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
  echo json_encode(['success' => false, 'message' => 'Invalid request method']);
  exit;
}

$username = trim($_POST['username'] ?? '');
$password = $_POST['password'] ?? '';

// Validation at server
if (empty($username) || empty($password)) {
  echo json_encode(['success' => false, 'message' => 'Both fields are required.']);
  exit;
}

// SQL injection prevention (safe query)
$stmt = $conn->prepare("SELECT * FROM users WHERE username = ? LIMIT 1");
$stmt->bind_param("s", $username);
$stmt->execute();
$result = $stmt->get_result();

if ($result && $result->num_rows === 1) {
  $user = $result->fetch_assoc();

  if (password_verify($password, $user['password'])) {
    $_SESSION['admin_logged_in'] = true;
    $_SESSION['admin_id'] = $user['id'];
    $_SESSION['admin_username'] = $user['username'];

    // Set remember me cookie
    if (!empty($_POST['remember'])) {
      setcookie('admin_username', $username, time() + (7 * 24 * 60 * 60), '/');
    } else {
      setcookie('admin_username', '', time() - 3600, '/');
    }

    echo json_encode([
      'success' => true,
      'message' => "Welcome, {$user['username']}!"
    ]);
    exit;
  } else {
    echo json_encode(['success' => false, 'message' => 'Invalid password.']);
    exit;
  }
} else {
  echo json_encode(['success' => false, 'message' => 'User not found.']);
  exit;
}