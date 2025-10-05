<?php
require_once 'includes/auth_check.php';
require_once '../includes/db_connect.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // ... (kode untuk mengambil title, category_id, content tetap sama) ...
    $title = $_POST['title'];
    $category_id = $_POST['category_id'];
    $content = $_POST['content'];

    // --- 1. Proses Gambar Utama (Thumbnail) - Tidak ada perubahan ---
    $featured_image_name = '';
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $target_dir = "../images/";
        $featured_image_name = time() . '_' . basename($_FILES["image"]["name"]);
        $target_file = $target_dir . $featured_image_name;
        if (!move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {
            die("Error: Gagal mengupload gambar utama.");
        }
    } else {
        die("Error: Gambar utama wajib diisi.");
    }
    
    try {
        // --- 2. Simpan data artikel utama ke database ---
        $stmt = $pdo->prepare("INSERT INTO articles (title, content, image_url, category_id) VALUES (?, ?, ?, ?)");
        $stmt->execute([$title, $content, $featured_image_name, $category_id]);
        
        // Ambil ID dari artikel yang baru saja disimpan
        $last_article_id = $pdo->lastInsertId();

        // --- 3. BLOK BARU: Proses Upload Gambar Galeri ---
        if (isset($_FILES['gallery_images'])) {
            $gallery_files = $_FILES['gallery_images'];
            $target_dir_gallery = "../images/gallery/";

            // Loop melalui setiap file yang di-upload
            for ($i = 0; $i < count($gallery_files['name']); $i++) {
                // Pastikan tidak ada error upload untuk file ini
                if ($gallery_files['error'][$i] === 0) {
                    $gallery_filename = time() . '_' . basename($gallery_files['name'][$i]);
                    $target_file_gallery = $target_dir_gallery . $gallery_filename;

                    // Pindahkan file ke folder /images/gallery/
                    if (move_uploaded_file($gallery_files['tmp_name'][$i], $target_file_gallery)) {
                        // Simpan referensi gambar ke tabel article_images
                        $stmt_gallery = $pdo->prepare("INSERT INTO article_images (article_id, image_filename) VALUES (?, ?)");
                        $stmt_gallery->execute([$last_article_id, $gallery_filename]);
                    }
                }
            }
        }
        // --- AKHIR BLOK BARU ---
        
        header("Location: index.php?success=1");
        exit();
    } catch(PDOException $e) {
        die("Error: Tidak bisa menyimpan data. " . $e->getMessage());
    }
}
?>