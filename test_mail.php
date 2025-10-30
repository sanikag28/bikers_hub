<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

$contact_email = 'gaurav.s@mobilestyx.co.in';
$to = 'gaurav199872@gmail.com';
$subject = 'Subscriber Email Confirmation';
$message = 'test mail';

$headers = 'From: ' . $contact_email . "\r\n" .
           'Reply-To: ' . $contact_email . "\r\n" .
           'X-Mailer: PHP/' . phpversion() . "\r\n" . 
           "MIME-Version: 1.0\r\n" . 
           "Content-Type: text/html; charset=ISO-8859-1\r\n";

// Sending the email
if(mail($to, $subject, $message, $headers)) {
    echo "Email sent successfully.";
} else {
    echo "Failed to send email. Error: " . error_get_last()['message'];
}
?>

