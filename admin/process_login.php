<?php
session_start();
require '../includes/db_connect.php'; 
require 'send_whatsapp_alert.php'; // Panggil file notifikasi kita

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];

    $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
    $stmt->execute([$username]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password'])) {
        // Jika login BERHASIL
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        header("Location: index.php"); 
        exit();
    } else {
        // --- BLOK BARU: JIKA LOGIN GAGAL ---

        $user_ip = $_SERVER['REMOTE_ADDR'];
        
        // 1. Catat percobaan gagal ke database
        $stmt_log = $pdo->prepare("INSERT INTO login_attempts (ip_address) VALUES (?)");
        $stmt_log->execute([$user_ip]);

        // 2. Cek berapa kali IP ini gagal dalam 15 menit terakhir
        $stmt_check = $pdo->prepare("SELECT COUNT(*) as failed_attempts FROM login_attempts WHERE ip_address = ? AND attempt_time > (NOW() - INTERVAL 15 MINUTE)");
        $stmt_check->execute([$user_ip]);
        $result = $stmt_check->fetch();
        $failed_attempts = $result['failed_attempts'];

        // 3. Jika gagal lebih dari 5 kali, kirim notifikasi!
        $limit = 5;
        if ($failed_attempts > $limit) {
            $message = "⚠️ *PERINGATAN KEAMANAN* ⚠️\n\nAda {$failed_attempts}x percobaan login gagal ke halaman admin Anda dari IP: `{$user_ip}` dalam 15 menit terakhir.";
            send_whatsapp_alert($message);
        }

        // --- AKHIR BLOK BARU ---

        header("Location: login.php?error=1");
        exit();
    }
}
?>