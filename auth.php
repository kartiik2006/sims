<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: /sims/login.php");
    exit();
}
?>