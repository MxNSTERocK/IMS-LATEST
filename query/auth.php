<?php
session_start();

if (!isset($_SESSION['user_role'])) {
  header("Location: login.php");
  exit();
}

// Generate CSRF token if not set
if (empty($_SESSION['csrf_token'])) {
  $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

// Assuming 'user_role' is stored in the session after login
if (isset($_SESSION['user_role'])) {
  $user_role = $_SESSION['user_role'];
} 
?>