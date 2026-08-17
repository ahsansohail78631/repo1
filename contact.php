<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // === YAHAN CLIENT KI EMAIL CHANGE KAR SAKTE HAIN ===
    $to = "info@apexis.pk"; 
    // =================================================

    $name = strip_tags(trim($_POST["name"]));
    $phone = strip_tags(trim($_POST["phone"]));
    $email = filter_var(trim($_POST["email"]), FILTER_SANITIZE_EMAIL);
    $message = trim($_POST["message"]);

    // Email Subject
    $subject = "New Quote Request from " . $name;

    // Email Body
    $email_content = "Name: $name\n";
    $email_content .= "Phone: $phone\n";
    $email_content .= "Email: $email\n\n";
    $email_content .= "Message:\n$message\n";

    // Email Headers
    $email_headers = "From: $name <$email>";

    // Send Email
    if (mail($to, $subject, $email_content, $email_headers)) {
        // Success hone par wapas home page ya thank you page par bhej dega
        echo "<script>alert('Thank you! Your message has been sent.'); window.location.href='index.html';</script>";
    } else {
        echo "<script>alert('Oops! Something went wrong, please try again.'); window.location.href='index.html';</script>";
    }
} else {
    header("HTTP/1.1 403 Forbidden");
    echo "Access denied.";
}
?>