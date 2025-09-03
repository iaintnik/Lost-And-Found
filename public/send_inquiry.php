<?php
require_once '../includes/config.php';
require_once '../includes/db_connect.php';
require_once '../includes/functions.php';

// Get system information
$system_info = get_system_info($conn);

$message = '';
$error = '';

// Process form submission
if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $fullname = clean_input($_POST['fullname']);
    $email = clean_input($_POST['email']);
    $contact = clean_input($_POST['contact']);
    $inquiry = $_POST['message'];
    
    // Validate input
    if(empty($fullname) || empty($email) || empty($contact) || empty($inquiry)) {
        $error = "All fields are required";
    } else if(!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Invalid email format";
    } else {
        // Insert inquiry into database
        $insert_query = "INSERT INTO inquiry_list (fullname, contact, email, message) 
                         VALUES ('$fullname', '$contact', '$email', '$inquiry')";
        if(mysqli_query($conn, $insert_query)) {
            $message = "Thank you for your inquiry. We will get back to you soon.";
            // Clear form fields
            $fullname = '';
            $email = '';
            $contact = '';
            $inquiry = '';
        } else {
            $error = "Error submitting your inquiry: " . mysqli_error($conn);
        }
    }
}

// Redirect back to homepage with success message
if(!empty($message)) {
    header("Location: ../index.php?message=" . urlencode($message));
    exit;
} else if(!empty($error)) {
    header("Location: ../index.php?error=" . urlencode($error));
    exit;
} else {
    header("Location: ../index.php");
    exit;
}
