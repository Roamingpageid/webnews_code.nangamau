<?php
require_once 'includes/auth_check.php';
require_once '../includes/db_connect.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (!empty($_POST['name'])) {
        $name = $_POST['name'];

        try {
            $stmt = $pdo->prepare("INSERT INTO categories (name) VALUES (?)");
            $stmt->execute([$name]);
            header("Location: manage_categories.php?status=added");
            exit();
        } catch (PDOException $e) {
            header("Location: manage_categories.php?status=error");
            exit();
        }
    }
}
header("Location: manage_categories.php");
exit();
?>