<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header('Location: /branches/login.php');
    exit;
}
?>
