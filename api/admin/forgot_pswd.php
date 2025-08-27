<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Add this line at the top (after error_reporting and before date() call)
date_default_timezone_set('Asia/Kolkata');

header('Content-Type: application/json');

if (!file_exists('../../config/db.php')) {
    die(json_encode(["success" => false, "message" => "DB file missing"]));
}
require_once '../../config/db.php';

if (!file_exists('../../includes/send_email.php')) {
    die(json_encode(["success" => false, "message" => "Email file missing"]));
}
require_once '../../includes/send_email.php';

if (!$conn) {
    die(json_encode(["success" => false, "message" => "DB connection failed"]));
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');

    if (empty($username)) {
        echo json_encode(['success' => false, 'message' => 'Username or email is required.']);
        exit;
    }

    $username_escaped = mysqli_real_escape_string($conn, $username);
    $query = "SELECT * FROM users WHERE username = '$username_escaped' OR email = '$username_escaped' LIMIT 1";
    $result = mysqli_query($conn, $query);

    if ($result && mysqli_num_rows($result) === 1) {
        $user = mysqli_fetch_assoc($result);
        $token = bin2hex(random_bytes(16));
       // $expiry = date('Y-m-d H:i:s', strtotime('+15 minutes'));

        $expiry = date('Y-m-d H:i:s', strtotime('+30 minutes'));
        // store $expiry in `token_expiry`

        $update = "UPDATE users SET reset_token = '$token', token_expiry = '$expiry' WHERE id = {$user['id']}";
        mysqli_query($conn, $update);

        $to = $user['email'];
        $subject = "Reset Your Password";
        $reset_link = "http://localhost/Metro_style/admin/reset_pswd.php?token=$token";
        $body = "
            <h4>Hello {$user['username']},</h4>
            <p>You requested a password reset. Click the link below:</p>
            <a href='$reset_link'>$reset_link</a>
            <p>This link will expire in 30 minutes.</p>
        ";

        if (!function_exists('sendPasswordResetEmail')) {
            die(json_encode(['success' => false, 'message' => 'Email function not found']));
        }

        if (sendPasswordResetEmail($to, $subject, $body)) {
            echo json_encode([
                'success' => true,
                'message' => "Reset link sent to: {$user['email']}",
                'reset_link' => $reset_link
            ]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Failed to send email. Try again.']);
        }
    } else {
        echo json_encode(['success' => false, 'message' => 'No user found with that username/email.']);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request']);
}