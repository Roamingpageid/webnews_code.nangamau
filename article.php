<?php include 'includes/header.php'; ?>

<?php
// ... (Seluruh kode PHP Anda dari baris 2 sampai 42 tetap sama persis, tidak perlu diubah) ...
// 1. Validasi ID Artikel dari URL
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    echo "<div class='container'><h1 class='page-title'>Error: Artikel Tidak Valid</h1></div>";
    include 'includes/footer.php';
    exit();
}
$article_id = $_GET['id'];
// 2. Ambil data artikel lengkap
$stmt = $pdo->prepare(
    "SELECT articles.*, categories.name AS category_name, categories.slug AS category_slug 
     FROM articles 
     LEFT JOIN categories ON articles.category_id = categories.id 
     WHERE articles.id = ?"
);
$stmt->execute([$article_id]);
$article = $stmt->fetch();
// 3. Handle jika artikel tidak ditemukan
if (!$article) {
    header("HTTP/1.0 404 Not Found");
    echo "<div class='container'><h1 class='page-title'>404: Artikel Tidak Ditemukan</h1></div>";
    include 'includes/footer.php';
    exit();
}
// 4. Format tanggal
setlocale(LC_TIME, 'id_ID.utf8');
$formatted_date = strftime('%A, %d %B %Y', strtotime($article['created_at']));
// Ambil gambar galeri
$stmt_gallery = $pdo->prepare("SELECT * FROM article_images WHERE article_id = ?");
$stmt_gallery->execute([$article_id]);
$gallery_images = $stmt_gallery->fetchAll();
?>

<div class="article-container">
    <header class="article-header">
        <div class="article-meta-bar">
            <a href="category/<?php echo htmlspecialchars($article['category_slug']); ?>" class="article-category">
                <?php echo htmlspecialchars(strtoupper($article['category_name'])); ?>
            </a>
            <span class="article-date">
                <?php echo $formatted_date; ?>
            </span>
        </div>
        <h1 class="article-title"><?php echo htmlspecialchars($article['title']); ?></h1>
    </header>

    <figure class="featured-image-container">
        <img src="images/<?php echo htmlspecialchars($article['image_url']); ?>" alt="<?php echo htmlspecialchars($article['title']); ?>" class="featured-image">
    </figure>
    
    <article class="article-content">
        <?php echo nl2br(htmlspecialchars($article['content'])); ?>
    </article>

    <section class="share-section">
        <h4>Bagikan Artikel Ini</h4>
        <div class="share-buttons">
            <a href="https://api.whatsapp.com/send?text=<?php echo urlencode($article['title'] . ' - ' . 'http://' . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI']); ?>" target="_blank" class="share-whatsapp">WhatsApp</a>
            <a href="https://www.facebook.com/sharer/sharer.php?u=<?php echo urlencode('http://' . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI']); ?>" target="_blank" class="share-facebook">Facebook</a>
            <a href="https://twitter.com/intent/tweet?url=<?php echo urlencode('http://' . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI']); ?>&text=<?php echo urlencode($article['title']); ?>" target="_blank" class="share-twitter">Twitter</a>
        </div>
    </section>

    <?php if (count($gallery_images) > 0): ?>
    <div class="gallery-section">
        <h2 class="gallery-title">Galeri Foto</h2>
        <div class="photo-gallery">
            <?php foreach($gallery_images as $image): ?>
            <div class="gallery-item">
                <img src="images/gallery/<?php echo htmlspecialchars($image['image_filename']); ?>" alt="Galeri Foto" loading="lazy">
            </div>
            <?php endforeach; ?>
        </div>
    </div>
    <?php endif; ?>
</div>

<div id="lightbox" class="lightbox-overlay">
  <span class="lightbox-close">&times;</span>
  <img class="lightbox-content" id="lightbox-img">
</div>

<?php include 'includes/footer.php'; ?>

<script>
// Script Lightbox dari jawaban sebelumnya tetap sama
document.addEventListener('DOMContentLoaded', function() {
    // ... (kode JavaScript lightbox Anda) ...
});
</script>