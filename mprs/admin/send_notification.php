<?php 
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

session_start();
include '../includes/db.php';
require '../includes/phpmailer/PHPMailer.php';
require '../includes/phpmailer/SMTP.php';
require '../includes/phpmailer/Exception.php';

if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: ../admin_login.php");
    exit();
}

if (isset($_GET['match_id'])) {
    $match_id = intval($_GET['match_id']);

    // Fetch emails and names of both reporters
    $stmt = $conn->prepare("
        SELECT u1.user_email AS missing_email, u2.user_email AS found_email,
               u1.full_name AS missing_name, u2.full_name AS found_name
        FROM matches m
        JOIN reports r1 ON m.missing_p_id = r1.report_id
        JOIN users u1 ON r1.user_id = u1.user_id
        JOIN reports r2 ON m.found_p_id = r2.report_id
        JOIN users u2 ON r2.user_id = u2.user_id
        WHERE m.match_id = ?
    ");
    $stmt->bind_param("i", $match_id);
    $stmt->execute();
    $stmt->bind_result($missing_email, $found_email, $missing_name, $found_name);
    $stmt->fetch();
    $stmt->close();

    $subject = "Possible Match Found in Missing Persons Portal";
    $message = "Dear User,\n\nA possible match related to your report has been found. Please log in to the portal to review the details.\n\nThank you,\nMissing Persons Portal Team";

    $mail = new PHPMailer(true);

    try {
        // Mailtrap SMTP setup
        $mail->isSMTP();
        $mail->Host = 'sandbox.smtp.mailtrap.io';
        $mail->SMTPAuth = true;
        $mail->Username = '373ffd2aa3079a'; // Your Mailtrap username
        $mail->Password = '9f8bc905157fa5'; // Your Mailtrap password
        $mail->Port = 2525;

        $mail->setFrom('noreply@missingpersons.com', 'Missing Persons System');
        $mail->addAddress($missing_email, $missing_name);
        $mail->addAddress($found_email, $found_name);

        $mail->isHTML(false);
        $mail->Subject = $subject;
        $mail->Body    = $message;

        $mail->send();
        $_SESSION['notification_status'] = "✅ Notification sent successfully to both users.";
    } catch (Exception $e) {
        $_SESSION['notification_status'] = "❌ Notification failed: " . $mail->ErrorInfo;
    }
}

header("Location: admin_possible_matches.php");
exit();
