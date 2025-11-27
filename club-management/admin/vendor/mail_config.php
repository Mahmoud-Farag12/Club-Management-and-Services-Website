<?php
require __DIR__ . '/../vendor/autoload.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
use PHPMailer\PHPMailer\SMTP;

function sendMail($to, $subject, $message, $from_name = 'Club Management System', $from_email = 'ahmedhesh392002@gmail.com') {
    $mail = new PHPMailer(true);
    
    try {
        // Enable debug output but don't echo it
        $mail->SMTPDebug = SMTP::DEBUG_SERVER;
        $mail->Debugoutput = function($str, $level) {
            // Log to error log instead of echoing
            error_log("SMTP Debug: $str");
        };
        
        // Server settings
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = 'ahmedhesh392002@gmail.com';
        $mail->Password   = 'pzudsaabyrxdiolq';
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = 587;
        
        // Additional settings for Gmail
        $mail->SMTPOptions = array(
            'ssl' => array(
                'verify_peer' => false,
                'verify_peer_name' => false,
                'allow_self_signed' => true
            )
        );
    
        // Recipients
        $mail->setFrom($from_email, $from_name);
        $mail->addAddress($to);
    
        // Content
        $mail->isHTML(true);
        $mail->CharSet = 'UTF-8'; // Set character set to UTF-8
        $mail->Subject = $subject;
        $mail->Body    = $message;
        $mail->AltBody = strip_tags($message); // Plain text version
    
        $mail->send();
        return true;
    } catch (Exception $e) {
        error_log("Mail Error: {$mail->ErrorInfo}");
        return false;
    }
} 