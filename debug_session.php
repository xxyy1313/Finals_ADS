<?php
session_start();
echo "<h2>Session Debug Information</h2>";
echo "<pre>";
echo "Session ID: " . session_id() . "\n";
echo "Session Status: " . session_status() . "\n\n";
echo "Session Data:\n";
print_r($_SESSION);
echo "\n\nCookies:\n";
print_r($_COOKIE);
echo "</pre>";

// Test if session is working
if (isset($_SESSION['username']) || isset($_SESSION['role'])) {
    echo "<p style='color: green;'>✓ Session is working!</p>";
} else {
    echo "<p style='color: red;'>✗ Session is NOT working!</p>";
}

echo '<br><a href="index.php">Go to Login</a>';
?>