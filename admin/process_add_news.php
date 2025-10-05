<?php
require_once 'includes/auth_check.php';
require_once '../includes/db_connect.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = $_POST['title'];
    $category_id = $_POST['category_id'];
    $content = $_POST['content'];
    $image_name = '';

    // --- Proses Upload Gambar ---
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $target_dir = "../images/"; // Folder penyimpanan gambar
        // Buat nama file yang unik untuk mencegah penimpaan
        $image_name = time() . '_' . basename($_FILES["image"]["name"]);
        $target_file = $target_dir . $image_name;
        $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

        // Cek apakah file adalah gambar asli
        $check = getimagesize($_FILES["image"]["tmp_name"]);
        if ($check === false) {
            die("Error: File bukan gambar.");
        }

        // Batasi tipe file
        if ($imageFileType != "jpg" && $imageFileType != "png" && $imageFileType != "jpeg" && $imageFileType != "gif") {
            die("Error: Hanya format JPG, JPEG, PNG & GIF yang diizinkan.");
        }

        // Pindahkan file yang di-upload ke folder tujuan
        if (!move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {
            die("Error: Terjadi kesalahan saat mengupload gambar.");
        }
    } else {
        die("Error: Gambar wajib diisi.");
    }
    
    // --- Simpan data ke database ---
    try {
        $stmt = $pdo->prepare("INSERT INTO articles (title, content, image_url, category_id) VALUES (?, ?, ?, ?)");
        $stmt->execute([$title, $content, $image_name, $category_id]);
        
        // Redirect kembali ke dashboard admin setelah berhasil
        header("Location: index.php?success=1");
        exit();

    } catch(PDOException $e) {
        die("Error: Tidak bisa menyimpan data ke database. " . $e->getMessage());
    }

} else {
    // Jika diakses langsung, redirect
    header("Location: add_news.php");
    exit();
}
?>