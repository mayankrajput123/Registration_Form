<?php
// Include database connection
require_once __DIR__ . '/../config/conn_db.php';

// Get form data securely
$useremail     = trim($_POST['user_email'] ?? '');
$userpass      = trim($_POST['user_pass'] ?? '');
$confirm_pass  = trim($_POST['confirm_pass'] ?? '');

// Basic validation
if (empty($useremail) || empty($userpass) || empty($confirm_pass)) {
    die("All fields are required.");
}

// Sanitize email
$useremail = filter_var($useremail, FILTER_SANITIZE_EMAIL);

// Check if user exists
require_once __DIR__ . '/../includes/find_user.php';

if ($found) {
    echo "User already exists.";
} else {
    if ($userpass !== $confirm_pass) {
        echo "Passwords do not match.";
    } else {
        // Add new user
        require_once __DIR__ . '/../includes/add_user.php';
        echo "Signup successful. You can now login.";
    }
}

// Close DB connection
$conn->close();
?>
