<?php 
// File: admin/includes/header.php
require_once 'auth_check.php'; // Panggil auth check di sini!
?>
<!DOCTYPE html>
<html>
<head>
    <title>Admin Panel</title>
    <link rel="stylesheet" href="../css/style.css">
    <style> /* CSS tambahan khusus admin */
        .admin-wrapper { display: flex; }
        .sidebar { width: 200px; background: #222; color: white; min-height: 100vh; padding: 1rem; }
        .sidebar a { display: block; color: white; padding: 0.5rem 0; text-decoration: none; transition: background-color 0.2s; }
        .sidebar a:hover { background-color: #444; }
        .content { flex-grow: 1; padding: 2rem; }
        /* Style untuk notifikasi */
        .notice { padding: 15px; border-radius: 5px; margin-bottom: 1rem; }
        .success { background-color: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
        .error { background-color: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }
    </style>
</head>
<body>
<div class="admin-wrapper">
    <aside class="sidebar">
        <h3>Admin Menu</h3>
        <a href="index.php">Dashboard Berita</a>
        <a href="manage_categories.php">Kelola Kategori</a> <hr>
        <a href="logout.php">Logout</a>
    </aside>
    <main class="content">