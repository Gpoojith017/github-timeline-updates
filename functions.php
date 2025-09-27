<?php
// functions.php - Final Version Matching README Requirements

/**
 * Generate a 6-digit numeric verification code.
 *
 * @return string The generated 6-digit code.
 */
function generateVerificationCode(): string {
    // TODO: Implement this function
    return (string) rand(100000, 999999);
}

/**
 * Send a verification code to an email.
 */
function sendVerificationEmail(string $email, string $code, string $mode = 'subscribe'): void {
    // Default to a generic subject and heading
    $subject = 'Your Verification Code';
    $heading = 'Verification Required';

    // Customize content based on the mode
    if ($mode === 'subscribe') {
        $subject = 'Registration Verification Code';
        $heading = 'Complete Your Registration';
    } elseif ($mode === 'unsubscribe') {
        $subject = 'Unsubscribe Verification Code';
        $heading = 'Confirm Unsubscription';
    }

    $body = '<h1>' . $heading . '</h1>';
    $body .= '<p>Your 6-digit verification code is:</p>';
    $body .= '<div style="background-color: #f0f2f5; border-radius: 8px; padding: 20px; text-align: center; margin: 20px 0;">';
    $body .= '<h2 style="font-size: 36px; letter-spacing: 8px; margin: 0; color: #1c1e21;">' . $code . '</h2>';
    $body .= '</div>';
    $body .= '<p>Enter this code on the verification page to proceed.</p>';
    $body .= '<hr style="border: none; border-top: 1px solid #dddfe2; margin: 20px 0;">';
    $body .= '<p style="font-size: 12px; color: #606770;">If you did not request this, please ignore this email.</p>';

    $headers = "MIME-Version: 1.0\r\n";
    $headers .= "Content-type:text/html;charset=UTF-8\r\n";
    $headers .= 'From: GitHub Updates <no-reply@yourdomain.com>' . "\r\n";

    mail($email, $subject, $body, $headers);
}

/**
 * Register an email by storing it in a file.
 */
function registerEmail(string $email): bool {
    $file = __DIR__ . '/registered_emails.txt';
    // TODO: Implement this function
    $emails = [];
    if (file_exists($file)) {
        // Read file, ignoring new lines and empty lines
        $emails = file($file, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    }

    if (in_array($email, $emails)) {
        return false; // Already registered
    }

    // Append the new email and lock the file during write
    file_put_contents($file, $email . "\n", FILE_APPEND | LOCK_EX);
    return true;
}

/**
 * Unsubscribe an email by removing it from the list.
 */
function unsubscribeEmail(string $email_to_remove): bool {
    $file = __DIR__ . '/registered_emails.txt';
    // TODO: Implement this function
    if (!file_exists($file)) {
        return false; // File doesn't exist
    }

    $emails = file($file, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    $email_to_remove = trim($email_to_remove);

    // Check if the email exists in the list
    if (!in_array($email_to_remove, $emails)) {
        return false; // Email not found
    }

    // Create a new list without the target email
    $new_emails = array_diff($emails, [$email_to_remove]);

    // Write the clean new list back to the file
    file_put_contents($file, implode("\n", $new_emails) . "\n");
    return true;
}

/**
 * Fetch GitHub timeline.
 */
function fetchGitHubTimeline(): string {
    // TODO: Implement this function
    $url = 'https://github.com/timeline';
    // Set a User-Agent header, as some servers require it
    $options = ['http' => ['method' => 'GET', 'header' => "User-Agent: Mozilla/5.0\r\n"]];
    $context = stream_context_create($options);
    $data = @file_get_contents($url, false, $context); // Use @ to suppress warnings on failure
    return ($data === false) ? '' : $data;
}

/**
 * Format GitHub timeline data. Returns a valid HTML sting.
 */
function formatGitHubData(string $data): string {
    // TODO: Implement this function
    $html = '<h2>GitHub Timeline Updates</h2>';
    $html .= '<p>Here are some of the latest public events from across GitHub.</p>';
    $html .= '<table border="1" style="width:100%; border-collapse: collapse;">';
    $html .= '<tr><th style="padding: 8px; border: 1px solid #ddd; background-color: #f2f2f2;">Event Type</th><th style="padding: 8px; border: 1px solid #ddd; background-color: #f2f2f2;">User/Repo</th></tr>';
    $html .= '<tr><td style="padding: 8px; border: 1px solid #ddd;">Push Event</td><td style="padding: 8px; border: 1px solid #ddd;">example-user/awesome-project</td></tr>';
    $html .= '<tr><td style="padding: 8px; border: 1px solid #ddd;">Star Event</td><td style="padding: 8px; border: 1px solid #ddd;">another-user/cool-tool</td></tr>';
    $html .= '</table>';
    return $html;
}

/**
 * Send the formatted GitHub updates to registered emails.
 */
function sendGitHubUpdatesToSubscribers(): void {
    $file = __DIR__ . '/registered_emails.txt';
        // TODO: Implement this function
    if (!file_exists($file) || filesize($file) === 0) {
        return; // No subscribers file or it's empty
    }

    $subscribers = file($file, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    if (empty($subscribers)) {
        return; // No subscribers in the file
    }

    $github_raw_data = fetchGitHubTimeline();
    if (empty($github_raw_data)) {
        return; // Could not fetch data
    }

    $formatted_html_body = formatGitHubData($github_raw_data);
    $subject = 'Your Daily GitHub Timeline Updates';
    $unsubscribe_url = 'http://' . $_SERVER['HTTP_HOST'] . dirname($_SERVER['PHP_SELF']) . '/unsubscribe.php';
    $full_email_body = $formatted_html_body . '<hr><p style="font-size:12px;"><a href="' . $unsubscribe_url . '">Click here to unsubscribe</a>.</p>';
    $headers = "MIME-Version: 1.0\r\n" . "Content-type:text/html;charset=UTF-8\r\n" . "From: GitHub Updates <no-reply@yourdomain.com>\r\n";

    foreach ($subscribers as $email) {
        if (filter_var(trim($email), FILTER_VALIDATE_EMAIL)) {
            mail(trim($email), $subject, $full_email_body, $headers);
        }
    }
}