#!/bin/bash
# This script should set up a CRON job to run cron.php every 5 minutes.
# You need to implement the CRON setup logic here.


# It will not run directly on Windows, but it is the required deliverable.

echo "Setting up the cron job..."

# Get the full path to the directory where this script is located.
# This makes the script runnable from anywhere.
SCRIPT_DIR="$( cd "$( dirname "${BASH_SOURCE[0]}" )" &> /dev/null && pwd )"

# Define the full path to the PHP script we want to run.
CRON_SCRIPT_PATH="$SCRIPT_DIR/src/cron.php"

# Find the path to the PHP executable. 'which php' finds the first 'php' in the system's PATH.
# We need the full path to PHP for the cron job to work reliably.
PHP_EXECUTABLE=$(which php)

# Check if PHP was found.
if [ -z "$PHP_EXECUTABLE" ]; then
    echo "Error: PHP executable not found in PATH. Please install PHP or add it to your PATH."
    exit 1
fi

echo "Found PHP at: $PHP_EXECUTABLE"
echo "PHP script to run: $CRON_SCRIPT_PATH"

# The cron command to be executed.
# It runs the PHP executable and passes our script's path as an argument.
# "*/5 * * * *" is the cron schedule for "every 5 minutes".
CRON_COMMAND="*/5 * * * * $PHP_EXECUTABLE $CRON_SCRIPT_PATH"

# Add the new cron job.
# We list the current crontab, append our new command, and then load that back.
# This is a safe way to add a job without overwriting existing ones.
# The 'grep' command prevents adding the same job multiple times.
(crontab -l 2>/dev/null | grep -Fv "$CRON_SCRIPT_PATH" ; echo "$CRON_COMMAND") | crontab -

echo "Cron job setup complete."
echo "The script at '$CRON_SCRIPT_PATH' will now run every 5 minutes."
echo "To check the crontab, run: crontab -l"
