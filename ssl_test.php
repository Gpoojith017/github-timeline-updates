<?php
// ssl_test.php
ini_set('display_errors', 1);
error_reporting(E_ALL);

echo "<h3>PHP SSL Connection Test</h3>";

// We check which php.ini file is being used
$ini_path = php_ini_loaded_file();
echo "PHP is using this configuration file: <b>" . $ini_path . "</b><br><br>";

// We check the value of the openssl.cafile setting
$cafile_setting = ini_get('openssl.cafile');
if (empty($cafile_setting)) {
    echo "<b>Warning:</b> 'openssl.cafile' is not set in your php.ini file.<br><br>";
} else {
    echo "Your 'openssl.cafile' is set to: <b>" . $cafile_setting . "</b><br>";
    if (file_exists($cafile_setting)) {
        echo "<span style='color:green;'>This file exists. (Good!)</span><br><br>";
    } else {
        echo "<span style='color:red;'><b>ERROR: This file does NOT exist at that path! Please double-check the path.</b></span><br><br>";
    }
}

echo "Attempting to fetch data from https://www.google.com...<br>";

$data = file_get_contents('https://www.google.com');

if ($data === false) {
    echo "<h3 style='color:red;'>RESULT: FAILED</h3>";
    $error = error_get_last();
    echo "The specific error was: <pre>";
    print_r($error);
    echo "</pre>";
} else {
    echo "<h3 style='color:green;'>RESULT: SUCCESS!</h3>";
    echo "Received " . strlen($data) . " bytes from Google. Your SSL configuration is now working correctly.";
}