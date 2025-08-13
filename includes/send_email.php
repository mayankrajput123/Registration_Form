<?php
use PHPMailer\PHPMailer\PHPMailer;
require '../vendor/autoload.php';

$mail = new PHPMailer(true);
$mail->isSMTP();
$mail->Host = 'smtp.gmail.com';
$mail->SMTPAuth = true;
$mail->Username = 'mayankrajput9576@gmail.com';
$mail->Password   = 'rbgk onuk lrsg goqe'; // The 16-character App Password (no spaces in PHP)

$mail->SMTPSecure = 'tls';
$mail->Port = 587;

// Set From to a no-reply address
$mail->setFrom('no-reply@yourdomain.com', 'No-Reply');
// Optionally, set Reply-To to the same no-reply address
$mail->addReplyTo('no-reply@yourdomain.com', 'No Reply');
$mail->addAddress($useremail);
$mail->Subject = 'Your Subject Here';
$mail->Body = 'This is the email body.';

if ($mail->send()) {
    echo "Email sent successfully!<br>";    
} else {
    echo "Mailer Error: " . $mail->ErrorInfo;
}
?>
