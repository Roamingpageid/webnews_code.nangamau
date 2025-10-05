<?php 
require_once 'includes/header.php'; 
require_once '../includes/db_connect.php';

// 1. Cek apakah ada ID yang dikirim
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die("Error: ID Berita tidak valid.");
}

$article_id = $_GET['id'];

// 2. Ambil data artikel dari database berdasarkan ID
$stmt = $pdo->prepare("SELECT * FROM articles WHERE id = ?");
$stmt->execute([$article_id]);
$article = $stmt->fetch();

// Jika artikel tidak ditemukan
if (!$article) {
    die("Error: Artikel tidak ditemukan.");
}

// Ambil semua kategori untuk dropdown
$categories = $pdo->query("SELECT * FROM categories")->fetchAll();
?>

<h2>Edit Berita</h2>
<form action="process_edit_news.php" method="POST" enctype="multipart/form-data">
    <input type="hidden" name="id" value="<?php echo $article['id']; ?>">
    <input type="hidden" name="old_image" value="<?php echo $article['image_url']; ?>">

    <div style="margin-bottom: 1rem;">
        <label>Judul Berita:</label><br>
        <input type="text" name="title" required style="width: 100%; padding: 8px;" value="<?php echo htmlspecialchars($article['title']); ?>">
    </div>
    
    <div style="margin-bottom: 1rem;">
        <label>Kategori:</label><br>
        <select name="category_id" required style="width: 100%; padding: 8px;">
            <?php foreach($categories as $category): ?>
            <option value="<?php echo $category['id']; ?>" <?php echo ($category['id'] == $article['category_id']) ? 'selected' : ''; ?>>
                <?php echo htmlspecialchars($category['name']); ?>
            </option>
            <?php endforeach; ?>
        </select>
    </div>

    <div style="margin-bottom: 1rem;">
        <label>Isi Berita:</label><br>
        <textarea name="content" rows="10" required style="width: 100%; padding: 8px;"><?php echo htmlspecialchars($article['content']); ?></textarea>
    </div>

    <div style="margin-bottom: 1rem;">
        <label>Gambar Utama (Thumbnail):</label><br>
        <p>Gambar Saat Ini:</p>
        <img src="../images/<?php echo htmlspecialchars($article['image_url']); ?>" alt="" width="150">
        <br><br>
        <label>Ganti Gambar (Kosongkan jika tidak ingin ganti):</label><br>
        <input type="file" name="image">
    </div>

    <button type="submit" style="padding: 10px 20px;">Update Berita</button>
</form>

<?php require_once 'includes/footer.php'; ?>