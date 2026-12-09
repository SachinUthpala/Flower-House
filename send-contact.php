<?php

header('Content-Type: application/json');

date_default_timezone_set("Asia/Colombo");

// Only accept POST requests
if ($_SERVER["REQUEST_METHOD"] !== "POST") {

    echo json_encode([
        "success" => false,
        "message" => "Invalid request."
    ]);

    exit;
}

// Get form data
$name = trim($_POST['name'] ?? '');
$email = trim($_POST['email'] ?? '');
$subject = trim($_POST['subject'] ?? '');
$message = trim($_POST['message'] ?? '');

// Validate fields
if (empty($name) || empty($email) || empty($subject) || empty($message)) {

    echo json_encode([
        "success" => false,
        "message" => "Please fill in all fields."
    ]);

    exit;
}

// Validate email
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

    echo json_encode([
        "success" => false,
        "message" => "Please enter a valid email address."
    ]);

    exit;
}

// Email configuration
$to = "sachingunasekare12345@gmail.com";

// Use an email address belonging to your own domain
$from = "noreply@yourdomain.com";

// Email subject
$mailSubject = "New Contact Form Message: " . $subject;

// Prevent header injection
$name = str_replace(["\r", "\n"], '', $name);
$subject = str_replace(["\r", "\n"], '', $subject);

// Email content
$emailBody = "
<html>
<head>
<style>
    body {
        font-family: Arial, sans-serif;
        color: #333;
    }

    .container {
        padding: 20px;
        background: #f8f9fa;
        border-radius: 10px;
    }

    h2 {
        color: #222;
    }

    .details {
        background: white;
        padding: 20px;
        border-radius: 8px;
    }

    p {
        line-height: 1.6;
    }
</style>
</head>

<body>

<div class='container'>

    <h2>New Contact Form Message</h2>

    <div class='details'>

        <p><strong>Name:</strong> " . htmlspecialchars($name, ENT_QUOTES, 'UTF-8') . "</p>

        <p><strong>Email:</strong> " . htmlspecialchars($email, ENT_QUOTES, 'UTF-8') . "</p>

        <p><strong>Subject:</strong> " . htmlspecialchars($subject, ENT_QUOTES, 'UTF-8') . "</p>

        <p><strong>Message:</strong></p>

        <p>" . nl2br(htmlspecialchars($message, ENT_QUOTES, 'UTF-8')) . "</p>

    </div>

    <br>

    <p>Sent from your website contact form.</p>

</div>

</body>
</html>
";

// Email headers
$headers = [];

$headers[] = "MIME-Version: 1.0";
$headers[] = "Content-Type: text/html; charset=UTF-8";
$headers[] = "From: Website Contact Form <" . $from . ">";
$headers[] = "Reply-To: " . $email;
$headers[] = "X-Mailer: PHP/" . phpversion();

// Send email
$mailSent = mail(
    $to,
    $mailSubject,
    $emailBody,
    implode("\r\n", $headers)
);

// Response
if ($mailSent) {

    echo json_encode([
        "success" => true,
        "message" => "Your message has been sent successfully. Thank you for contacting us!"
    ]);

} else {

    http_response_code(500);

    echo json_encode([
        "success" => false,
        "message" => "Email could not be sent. Please try again later."
    ]);

}

exit;

?>