<?php
require_once 'includes/auth_check.php';
require_once '../includes/db_connect.php';

if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $id = $_GET['id'];
    try {
        $stmt = $pdo->prepare("DELETE FROM categories WHERE id = ?");
        $stmt->execute([$id]);
        header("Location: manage_categories.php?status=deleted");
        exit();
    } catch (PDOException $e) {
        header("Location: manage_categories.php?status=error");
        exit();
    }
}
header("Location: manage_categories.php");
exit();
?>