<?php
session_start();
include '../includes/db.php';
require '../includes/phpmailer/PHPMailer.php';
require '../includes/phpmailer/SMTP.php';
require '../includes/phpmailer/Exception.php';


use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

$message = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);

    // Check if the email exists in the users table
    $stmt = $conn->prepare("SELECT user_id, full_name FROM users WHERE user_email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows === 1) {
        $stmt->bind_result($user_id, $full_name);
        $stmt->fetch();

        // Generate a token and store it (for simplicity, store in session)
        $token = bin2hex(random_bytes(16));
        $_SESSION['reset_token'] = $token;
        $_SESSION['reset_email'] = $email;

        // Prepare reset link
        $reset_link = "http://localhost/missing_persons_system/users/reset_password.php?token=$token";

        // Send email via Mailtrap using PHPMailer
        $mail = new PHPMailer(true);

        try {
            // SMTP setup
           // Looking to send emails in production? Check out our Email API/SMTP product!
                   // SMTP setup (corrected)
                $mail->isSMTP();
                $mail->Host = 'sandbox.smtp.mailtrap.io';
                $mail->SMTPAuth = true;
                $mail->Username = '373ffd2aa3079a';
                $mail->Password = '9f8bc905157fa5';
                $mail->Port = 2525;


            // Email content
            $mail->setFrom('noreply@missingpersons.com', 'Missing Persons System');
            $mail->addAddress($email, $full_name);

            $mail->isHTML(true);
            $mail->Subject = 'Password Reset Request';
            $mail->Body    = "Hello $full_name,<br><br>Click the link below to reset your password:<br><a href='$reset_link'>$reset_link</a><br><br>If you didn’t request this, ignore this email.";

            $mail->send();
            $message = "<div class='alert alert-success'>Reset link sent to your email!</div>";
        } catch (Exception $e) {
            $message = "<div class='alert alert-danger'>Mailer Error: {$mail->ErrorInfo}</div>";
        }
    } else {
        $message = "<div class='alert alert-danger'>Email not found!</div>";
    }

    $stmt->close();
}

include '../includes/header.php';
?>

<div class="container mt-5">
    <h2>Forgot Password</h2>
    <?= $message ?>
    <form method="POST">
        <div class="mb-3">
            <label for="email" class="form-label">Enter your registered email address</label>
            <input type="email" name="email" id="email" class="form-control" required>
        </div>
        <button type="submit" class="btn btn-primary">Send Reset Link</button>
        <a href="login.php" class="btn btn-light">Back to Login</a>
    </form>
</div>

<?php include '../includes/footer.php'; ?>
