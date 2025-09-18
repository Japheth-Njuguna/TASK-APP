<?php
// mail.php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'vendor/autoload.php'; // Adjust path if needed

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name  = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');

    // 1️⃣ Validate email
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        die("Invalid email address");
    }

    $mail = new PHPMailer(true);

    try {
        // SMTP settings for Gmail
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = 'japheth.njuguna@strathmore.edu'; // Your Gmail address
        $mail->Password   = 'cwzc yzvv ovza gfyy';   // Gmail App Password (not your regular password)
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = 587;

        $mail->setFrom('japheth.njuguna@strathmore.edu', 'ICS 2.2');
        $mail->addAddress($email, $name);

        $mail->isHTML(true);
        $mail->Subject = 'Welcome to ICS 2.2! Account Verification';
        $mail->Body    = "
            <html>
            <body>
                <p>Hello {$name},</p>
                <p>You requested an account on ICS 2.2.</p>
                <p>To complete registration, <a href='http://localhost/task-app/verify.php?email=" . urlencode($email) . "'>Click Here</a>.</p>
                <p>Regards,<br>Systems Admin<br>ICS 2.2</p>
            </body>
            </html>";

        $mail->send();
        echo "Verification email sent to $email";
    } catch (Exception $e) {
        echo "Message could not be sent. Mailer Error: {$mail->ErrorInfo}";
    }
}
?>
