<?php
session_start();
require_once 'functions.php';

// If user hasn't started the process, or the mode is missing, send them home.
if (!isset($_SESSION['email_to_verify']) || !isset($_SESSION['verification_mode'])) {
    header('Location: index.php');
    exit();
}

$message = '';
$message_type = '';
$mode = $_SESSION['verification_mode']; // Get the current mode

// Check if the user has submitted the code from the form
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['code'])) {
    $submitted_code = trim($_POST['code']);

    if ($submitted_code == $_SESSION['verification_code']) {
        // SUCCESS! The code is correct. Now, decide what action to take.
        $email = $_SESSION['email_to_verify'];
        
        if ($mode === 'subscribe') {
            registerEmail($email);
            $message = "Success! You are now subscribed.";
        } else { // 'unsubscribe' mode
            unsubscribeEmail($email);
            $message = "Success! You have been unsubscribed.";
        }
        $message_type = 'success';
        
        // Clean up the session variables so this process can't be repeated
        unset($_SESSION['email_to_verify']);
        unset($_SESSION['verification_code']);
        unset($_SESSION['verification_mode']);

    } else {
        // FAILURE! The code was wrong.
        $message = "Invalid code. Please try again.";
        $message_type = 'error';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verification</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <!-- The heading changes based on the mode -->
        <h1><?php echo ($mode === 'subscribe') ? 'Complete Your Subscription' : 'Confirm Unsubscription'; ?></h1>
        
        <?php if (isset($_SESSION['email_to_verify'])): ?>
            <p>We sent a 6-digit code to <strong><?php echo htmlspecialchars($_SESSION['email_to_verify']); ?></strong>. Please enter it below.</p>

            <?php if ($message): ?>
                <div class="message <?php echo $message_type; ?>"><?php echo htmlspecialchars($message); ?></div>
            <?php endif; ?>

            <form action="verify.php" method="post">
                <input type="text" name="code" placeholder="123456" maxlength="6" required style="text-align:center; font-size: 20px;">
                <!-- The button text changes based on the mode -->
                <button type="submit"><?php echo ($mode === 'subscribe') ? 'Verify Subscription' : 'Verify Unsubscription'; ?></button>
            </form>

        <?php else: ?>
            <!-- This part shows after a successful operation -->
            <div class="message <?php echo $message_type; ?>"><?php echo htmlspecialchars($message); ?></div>
            <a href="index.php" class="unsubscribe-link">Back to Home</a>
        <?php endif; ?>

    </div>
</body>
</html>
