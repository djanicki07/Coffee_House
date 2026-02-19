<?php
require_once 'includes/functions.php';

// Destroy session and logout
session_start();
session_unset();
session_destroy();

// Redirect to login page
header('Location: login.php');
exit();
?>
