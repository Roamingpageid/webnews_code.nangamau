<?php
// File: admin/send_whatsapp_alert.php

function send_whatsapp_alert($message) {
    // Ganti dengan nomor telepon Anda (gunakan kode negara, tanpa + atau 00)
    $phoneNumber = '6285391931891'; // Contoh: 62812xxxxxx
    
    // Ganti dengan API Key yang Anda dapatkan dari Bot
    $apiKey = '1234567'; // Ganti dengan API Key Anda

    // Jangan kirim notifikasi berulang-ulang dalam waktu singkat
    // Cek kapan notifikasi terakhir dikirim
    if (isset($_SESSION['last_alert_time']) && (time() - $_SESSION['last_alert_time']) < 300) { // Cooldown 5 menit
        return; // Jika belum 5 menit, jangan kirim lagi
    }

    // Bangun URL untuk API CallMeBot
    $url = 'https://api.callmebot.com/whatsapp.php?' . http_build_query([
        'phone' => $phoneNumber,
        'text'  => $message,
        'apikey'=> $apiKey
    ]);

    // Kirim request ke API
    // @ untuk menekan error jika API gagal, karena kita tidak ingin menghentikan skrip utama
    @file_get_contents($url);

    // Tandai waktu notifikasi terakhir dikirim
    $_SESSION['last_alert_time'] = time();
}
?>