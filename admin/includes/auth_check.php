<?php
session_start();
// Jika tidak ada session user_id, artinya belum login
if (!isset($_SESSION['user_id'])) {
    // Redirect ke halaman login
    header("Location: login.php");
    exit();
}
?>