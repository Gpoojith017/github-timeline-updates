<?php
// cron.php
// This script is meant to be run automatically by a CRON job.

// We need access to our functions.
require_once 'functions.php';
// This script should send GitHub updates to registered emails every 5 minutes.
// You need to implement this functionality.
sendGitHubUpdatesToSubscribers();
// It's good practice to log that the cron job ran.
$log_message = "Cron job ran successfully at " . date('Y-m-d H:i:s') . "\n";
file_put_contents(__DIR__ . '/cron.log', $log_message, FILE_APPEND);