<?php 
require_once 'includes/header.php'; 
require_once '../includes/db_connect.php';

// Ambil data kategori untuk dropdown
$categories = $pdo->query("SELECT * FROM categories")->fetchAll();
?>

<h2>Tambah Berita Baru</h2>
<form action="process_add_news.php" method="POST" enctype="multipart/form-data">
    <div style="margin-bottom: 1rem;">
        <label>Judul Berita:</label><br>
        <input type="text" name="title" required style="width: 100%; padding: 8px;">
    </div>
    <div style="margin-bottom: 1rem;">
        <label>Kategori:</label><br>
        <select name="category_id" required style="width: 100%; padding: 8px;">
            <?php foreach($categories as $category): ?>
            <option value="<?php echo $category['id']; ?>">
                <?php echo htmlspecialchars($category['name']); ?>
            </option>
            <?php endforeach; ?>
        </select>
    </div>
    <div style="margin-bottom: 1rem;">
        <label>Isi Berita:</label><br>
        <textarea name="content" rows="10" required style="width: 100%; padding: 8px;"></textarea>
    </div>
    <div style="margin-bottom: 1rem;">
        <label>Gambar Utama (Thumbnail):</label><br>
        <input type="file" name="image" required>
    </div>
    <div style="margin-bottom: 1rem;">
    <label>Galeri Foto (Bisa pilih lebih dari satu gambar):</label><br>
    <input type="file" name="gallery_images[]" multiple>
</div>
    <button type="submit" style="padding: 10px 20px;">Simpan Berita</button>
</form>

<?php require_once 'includes/footer.php'; ?>