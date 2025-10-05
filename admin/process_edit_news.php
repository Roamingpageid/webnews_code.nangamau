<?php
require_once 'includes/auth_check.php';
require_once '../includes/db_connect.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = $_POST['id'];
    $title = $_POST['title'];
    $category_id = $_POST['category_id'];
    $content = $_POST['content'];
    $old_image = $_POST['old_image'];
    $image_name = $old_image; // Defaultnya pakai gambar lama

    // --- Cek apakah ada gambar baru yang di-upload ---
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0 && !empty($_FILES['image']['name'])) {
        // Hapus gambar lama jika ada
        if (!empty($old_image) && file_exists("../images/" . $old_image)) {
            unlink("../images/" . $old_image);
        }

        // Proses upload gambar baru (sama seperti di process_add_news.php)
        $target_dir = "../images/";
        $image_name = time() . '_' . basename($_FILES["image"]["name"]);
        $target_file = $target_dir . $image_name;
        $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

        // Validasi dan pindahkan file
        $check = getimagesize($_FILES["image"]["tmp_name"]);
        if ($check !== false) {
            if (move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {
                // Upload berhasil, nama gambar baru sudah di set
            } else {
                die("Error: Gagal mengupload gambar baru.");
            }
        } else {
            die("Error: File baru bukan gambar.");
        }
    }

    // --- Update data ke database ---
    try {
        $stmt = $pdo->prepare("UPDATE articles SET title = ?, content = ?, image_url = ?, category_id = ? WHERE id = ?");
        $stmt->execute([$title, $content, $image_name, $category_id, $id]);
        
        // Redirect kembali ke dashboard admin setelah berhasil
        header("Location: index.php?status=updated");
        exit();

    } catch(PDOException $e) {
        die("Error: Tidak bisa mengupdate data. " . $e->getMessage());
    }

} else {
    header("Location: index.php");
    exit();
}
?>