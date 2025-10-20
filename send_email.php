<?php


// This script processes the form data submitted by index.php

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // Get and sanitize form data
    $name    = htmlspecialchars(trim($_POST['name']));
    $email   = htmlspecialchars(trim($_POST['email']));
    $message = htmlspecialchars(trim($_POST['message']));

    // --- REAL EMAIL SENDING LOGIC (Needs Server Configuration) ---
    // In a live environment, you would use the PHP mail() function here:
    /*
    $to      = "your_business_email@example.com"; 
    $subject = "New Inquiry from Website - " . $name;
    $body    = "Name: $name\nEmail: $email\nMessage:\n$message";
    $headers = "From: $email\r\n";
    mail($to, $subject, $body, $headers); 
    */

    // Redirect to the contact page with a success flag
    header("Location: index.php?page=contact&status=success");
    exit;
} else {
    // If accessed directly, redirect to home
    header("Location: index.php?page=home");
    exit;
}
?>