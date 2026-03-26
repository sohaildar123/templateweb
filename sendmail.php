<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'PHPMailer/src/Exception.php';
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = $_POST['nameInput'];
    $email = $_POST['emailInput'];
    $contact = $_POST['contactInput'];
    $place = $_POST['placeInput'];
    $message = $_POST['messageInput'];

    $mail = new PHPMailer(true);

    try {
        // SMTP Settings (Gmail example)
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = 'sohaildar350@gmail.com'; // your gmail
        $mail->Password   = 'Dar51214';    // app password
        $mail->SMTPSecure = 'tls';
        $mail->Port       = 587;

        // Sender & Receiver
        $mail->setFrom('your_email@gmail.com', 'Travel Website');
        $mail->addAddress('your_email@gmail.com');

        // Content
        $mail->isHTML(true);
        $mail->Subject = 'New Travel Plan Request';

        $mail->Body = "
            <h3>New Travel Plan</h3>
            <b>Name:</b> $name <br>
            <b>Email:</b> $email <br>
            <b>Contact:</b> $contact <br>
            <b>Place:</b> $place <br>
            <b>Message:</b> $message
        ";

        $mail->send();
        echo "Message Sent Successfully!";
    } catch (Exception $e) {
        echo "Error: {$mail->ErrorInfo}";
    }
}
?>