<?php
/**
 * process_form.php
 *
 * This script handles form submissions from the contact form on index.htm.
 * It validates the input, constructs an email, and sends it to the configured
 * recipient.
 */

// Configure the recipient email address here
$to_email = "cyb3rnova38@gmail.com"; // 🚨 RECIPIENT EMAIL UPDATED

// Check if the form was submitted using the POST method
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Sanitize and validate form inputs (name, email, message are present in HTML)
    $name = isset($_POST['name']) ? htmlspecialchars(trim($_POST['name'])) : '';
    $email = isset($_POST['email']) ? htmlspecialchars(trim($_POST['email'])) : '';
    // The 'phone' field has been removed as it does not exist in the HTML form
    $message = isset($_POST['message']) ? htmlspecialchars(trim($_POST['message'])) : '';

    // Simple validation
    if (empty($name) || empty($email) || empty($message) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        // If validation fails, redirect back with an error status.
        header("Location: index.htm?status=error");
        exit;
    }

    // Construct the email subject
    $subject = "New Project Brief from CGX Website"; 

    // Construct the email body
    $email_body = "You have received a new Project Brief from your website's contact form.\n\n";
    $email_body .= "Name: $name\n";
    $email_body .= "Email: $email\n";
    $email_body .= "Project Brief/Message:\n$message\n"; 

    // Set the email headers
    // The 'From' header is set to the recipient's email for better server deliverability
    $headers = "From: CGX Website <$to_email>\r\n"; 
    $headers .= "Reply-To: $email\r\n";
    $headers .= "Content-Type: text/plain; charset=UTF-8\r\n";

    // Send the email
    if (mail($to_email, $subject, $email_body, $headers)) {
        // Redirect with a success status, handled by the JavaScript in index.htm
        header("Location: index.htm?status=success");
    } else {
        // Redirect with an error status
        header("Location: index.htm?status=error");
    }
    exit;

} else {
    // If someone tries to access this script directly without a POST request
    header("Location: index.htm");
    exit;
}
?>