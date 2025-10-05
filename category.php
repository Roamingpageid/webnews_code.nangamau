<?php include 'includes/header.php'; ?>

<div class="container">
    <?php
    // 1. Validasi ID Kategori dari URL
    if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
        echo "<h1>Kategori tidak valid.</h1>";
        // Hentikan eksekusi jika ID tidak valid
        include 'includes/footer.php';
        exit();
    }

    $category_id = $_GET['id'];

    // 2. Ambil informasi nama kategori dari database
    $stmt_cat = $pdo->prepare("SELECT name FROM categories WHERE id = ?");
    $stmt_cat->execute([$category_id]);
    $category = $stmt_cat->fetch();

    // Jika kategori dengan ID tersebut tidak ditemukan
    if (!$category) {
        echo "<h1>Kategori tidak ditemukan.</h1>";
        include 'includes/footer.php';
        exit();
    }

    // 3. Ambil semua artikel yang termasuk dalam kategori ini
    $stmt_articles = $pdo->prepare("SELECT * FROM articles WHERE category_id = ? ORDER BY created_at DESC");
    $stmt_articles->execute([$category_id]);
    $articles = $stmt_articles->fetchAll();
    ?>

    <h1 class="page-title">
        Kategori: <?php echo htmlspecialchars(strtoupper($category['name'])); ?>
    </h1>

    <?php if (count($articles) > 0): ?>
        <section class="news-grid">
            <?php foreach ($articles as $article): ?>
            <div class="news-card">
                <img src="images/<?php echo htmlspecialchars($article['image_url']); ?>" alt="">
                <div class="news-card-content">
                    <h2>
                        <a href="article.php?id=<?php echo $article['id']; ?>">
                            <?php echo htmlspecialchars($article['title']); ?>
                        </a>
                    </h2>
                </div>
            </div>
            <?php endforeach; ?>
        </section>
    <?php else: ?>
        <p style="text-align: center; font-size: 1.2rem; margin-top: 3rem;">
            Belum ada berita dalam kategori ini.
        </p>
    <?php endif; ?>

</div>

<style>
    .page-title {
        font-family: 'Cinzel', serif;
        text-align: center;
        font-size: 2.5rem;
        margin: 2rem 0;
        padding-bottom: 1rem;
        border-bottom: 2px solid #ddd;
        color: #333;
    }
</style>

<?php include 'includes/footer.php'; ?>