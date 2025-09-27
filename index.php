<?php
session_start();
// This line makes all functions from functions.php available here.
require_once 'functions.php';

// TODO: Implement the form and logic for email registration and verification
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['email'])) {
    $email = trim($_POST['email']);
    if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
        // CORRECTED: The function is called generateVerificationCode, not sendVerificationCode.
        $verification_code = generateVerificationCode();

        $_SESSION['email_to_verify'] = $email;
        $_SESSION['verification_code'] = $verification_code;
        $_SESSION['verification_mode'] = 'subscribe'; 

        // This function sends the email with the code we just generated.
        sendVerificationEmail($email, $verification_code);

        header('Location: verify.php');
        exit();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GitHub Timeline Updates</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h1>GitHub Timeline Updates</h1>
        <p>Enter your email to receive daily updates from the public GitHub timeline.</p>

        <form action="index.php" method="post">
            <input type="email" name="email" placeholder="Enter your email address" required>
            <button type="submit">Subscribe</button>
        </form>
        <a href="unsubscribe.php" class="unsubscribe-link">Want to unsubscribe?</a>
    </div>
</body>
</html>