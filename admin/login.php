<?php
session_start();
// Jika sudah login, redirect ke dashboard
if (isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Admin Login</title>
    <link rel="stylesheet" href="../css/style.css"> 
    <style>
        .login-container { max-width: 400px; margin: 5rem auto; padding: 2rem; border: 1px solid #ddd; border-radius: 5px; }
    </style>
</head>
<body>
    <div class="login-container">
        <h2>Admin Login</h2>
        <?php if (isset($_GET['error'])): ?>
            <p style="color: red;">Username atau password salah!</p>
        <?php endif; ?>
        <form action="process_login.php" method="POST">
            <div>
                <label>Username:</label>
                <input type="text" name="username" required style="width:100%; padding: 8px; margin-bottom: 1rem;">
            </div>
            <div>
                <label>Password:</label>
                <input type="password" name="password" required style="width:100%; padding: 8px; margin-bottom: 1rem;">
            </div>
            <button type="submit" style="width:100%; padding: 10px; background-color: #CC0000; color:white; border:none;">Login</button>
        </form>
    </div>
</body>
</html>