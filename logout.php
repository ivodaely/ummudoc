<?php
session_start();

// Destroy all session data
$_SESSION = [];
session_unset();
session_destroy();

// Redirect to login page
header('Location: index.php'); // Change to your actual login page filename if needed
exit();