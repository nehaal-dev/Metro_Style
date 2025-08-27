<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require_once __DIR__ . '/../vendor/autoload.php';

function sendPasswordResetEmail($to, $subject, $bodyHtml) {
    $mail = new PHPMailer(true);

    try {
        // Server settings
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';         
        $mail->SMTPAuth   = true;
        $mail->Username   = 'nehalkhan4639@gmail.com';    
        $mail->Password   = 'dyuc gdzu mkwg tutb';     
        $mail->SMTPSecure = 'tls';
        $mail->Port       = 587;

        // Recipients
        $mail->setFrom('nehalkhan4639@gmail.com', 'Metro Style Admin');
        $mail->addAddress($to);     

        // Content
        $mail->isHTML(true);
        $mail->Subject = $subject;
        $mail->Body    = $bodyHtml;

        $mail->send();
        return true;

    } catch (Exception $e) {
        error_log("Mail Error: {$mail->ErrorInfo}");
        return false;
    }
}


// ✅ Confirmation Email Function
function sendResetConfirmationEmail($to, $username) {
    $mail = new PHPMailer(true);

    try {
        // SMTP config (same as above)
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';         
        $mail->SMTPAuth   = true;
        $mail->Username   = 'nehalkhan4639@gmail.com';    
        $mail->Password   = 'dyuc gdzu mkwg tutb';     
        $mail->SMTPSecure = 'tls';
        $mail->Port       = 587;

        // Recipients
        $mail->setFrom('nehalkhan4639@gmail.com', 'Metro Style Admin');
        $mail->addAddress($to, $username);     

        // Content
        $mail->isHTML(true);
        $mail->Subject = 'Your Password Was Changed';
        $mail->Body    = "
            <h4>Hello $username,</h4>
            <p>Your password was <strong>successfully changed</strong>.</p>
            <p>If you did not request this, please contact our support team immediately.</p>
            <br>
            <p>Regards,<br>Metro Style Admin Panel</p>
        ";

        $mail->send();
        return true;

    } catch (Exception $e) {
        error_log("Mail Error: {$mail->ErrorInfo}");
        return false;
    }
}