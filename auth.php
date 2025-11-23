<?php
// admin_auth.php
session_start();
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    // simple redirect to login page (create your own admin/login.php)
    header('Location: login.php');
    exit;
}
