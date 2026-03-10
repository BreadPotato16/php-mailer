<?php

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'PHPMailer/Exception.php';
require 'PHPMailer/PHPMailer.php';
require 'PHPMailer/SMTP.php';

$firstname = htmlspecialchars(trim($_POST['firstname']));
$lastname = htmlspecialchars(trim($_POST['lastname']));
$username = htmlspecialchars(trim($_POST['username']));
$email = htmlspecialchars(trim($_POST['email']));
$password = $_POST['password'];
$confirm_password = $_POST['confirm_password'];

if ($password !== $confirm_password) {
    echo "<script> alert('Error: Passwords do not match. Please try again.'); history.back(); </script>";
    exit();
}

$mail = new PHPMailer(true);

try {
    $mail->isSMTP();
    $mail->Host       = 'smtp.gmail.com';
    $mail->SMTPAuth   = true;
    $mail->Username   = 'francisrobert.ebarsabal@nmsc.edu.ph';
    $mail->Password   = 'kzjs orse qluy epvl ';
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    $mail->Port       = 587;

    $mail->setFrom('francisrobert.ebarsabal@nmsc.edu.ph', 'Registration Form');
    if (!str_contains($email, 'edu')){
        echo "<script> alert('Error: Invalid email address. Please use an instutional email.'); history.back(); </script>";
        exit();
    } else {
        $mail->addAddress($email);
    }
    

    $mail->isHTML(true);
    $mail->Subject = 'Email Received';
    $mail->Body    = "
        <h2>Email Received</h2>
        <p><strong>Firstname:</strong> {$firstname}</p>
        <p><strong>Lastname:</strong> {$lastname}</p>
        <p><strong>Password:</strong> {$password}</p>
        <p><strong>Username:</strong> {$username}</p>
        <p><strong>Link:</strong> <a href='http://FrancisRobert.com'>http://FrancisRobert.com</a></p>
    ";

    $mail->send();
    echo "Registration successful! Email has been sent. <a href='index.html'>Go back</a>";
} catch (Exception $e) {
    echo "Email could not be sent. Error: {$mail->ErrorInfo} <a href='index.html'>Go back</a>";
}
