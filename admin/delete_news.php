<?php
// Memastikan hanya admin yang login yang bisa mengakses
require_once 'includes/auth_check.php';
require_once '../includes/db_connect.php';

// 1. Cek apakah ID berita ada di URL
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    // Jika tidak ada ID, redirect kembali ke dashboard
    header("Location: index.php");
    exit();
}

$article_id = $_GET['id'];

try {
    // 2. Sebelum menghapus data dari database, dapatkan nama file gambarnya
    $stmt_select = $pdo->prepare("SELECT image_url FROM articles WHERE id = ?");
    $stmt_select->execute([$article_id]);
    $article = $stmt_select->fetch();

    if ($article) {
        $image_filename = $article['image_url'];

        // 3. Hapus data artikel dari database
        $stmt_delete = $pdo->prepare("DELETE FROM articles WHERE id = ?");
        $stmt_delete->execute([$article_id]);

        // 4. Jika data di database berhasil dihapus, hapus juga file gambarnya dari server
        if ($stmt_delete->rowCount() > 0 && !empty($image_filename)) {
            $image_path = '../images/' . $image_filename;
            if (file_exists($image_path)) {
                unlink($image_path); // Fungsi untuk menghapus file
            }
        }
    }
    
    // 5. Redirect kembali ke dashboard dengan pesan sukses
    header("Location: index.php?status=deleted");
    exit();

} catch (PDOException $e) {
    // Jika terjadi error, tampilkan pesan
    die("Error: Gagal menghapus berita. " . $e->getMessage());
}
?>