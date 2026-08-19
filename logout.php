<?php

require_once "config.php";

// Admin session khatam karo
unset($_SESSION['admin_id']);
unset($_SESSION['admin_username']);

// Session destroy karo
session_destroy();

// Login page par wapas bhejo
header("Location: login.php");
exit;

?>
