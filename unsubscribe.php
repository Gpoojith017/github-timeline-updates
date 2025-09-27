<?php
session_start();
require_once 'functions.php';

// TODO: Implement the form and logic for email unsubscription
$message = ''; //To store feedback for the user

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['email'])) {
    $email = trim($_POST['email']);
    if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $verification_code = generateVerificationCode();

        // **THE FIX IS HERE:**
        // We set the session mode to 'unsubscribe' so verify.php knows what to do.
        $_SESSION['email_to_verify'] = $email;
        $_SESSION['verification_code'] = $verification_code;
        $_SESSION['verification_mode'] = 'unsubscribe'; 

        // And we call the email function with the 'unsubscribe' mode.
        sendVerificationEmail($email, $verification_code, 'unsubscribe');

        header('Location: verify.php');
        exit();
    } else {
        $message = '<div class="message error">Please enter a valid email address.</div>';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Unsubscribe - GitHub Timeline Updates</title>
    <!-- We use the same beautiful stylesheet -->
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h1>Unsubscribe</h1>
        <p>We're sorry to see you go. Please enter your email to receive an unsubscription verification code.</p>

        <?php echo $message; // Display any error messages ?>

        <form action="unsubscribe.php" method="post">
            <input type="email" name="email" placeholder="Enter your email address" required>
            <button type="submit">Send Unsubscribe Code</button>
        </form>
        <a href="index.php" class="unsubscribe-link">Want to subscribe instead?</a>
    </div>
</body>
</html>