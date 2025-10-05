<?php 
require_once 'includes/header.php'; 
require_once '../includes/db_connect.php';

// Ambil semua artikel
$stmt = $pdo->query("SELECT articles.*, categories.name AS category_name FROM articles LEFT JOIN categories ON articles.category_id = categories.id ORDER BY articles.created_at DESC");
$articles = $stmt->fetchAll();
?>

<h1>Selamat Datang, <?php echo htmlspecialchars($_SESSION['username']); ?>!</h1>
<h2>Manajemen Berita</h2>
<a href="add_news.php" style="display:inline-block; margin-bottom: 1rem; padding: 10px 15px; background: #CC0000; color: white;">+ Tambah Berita Baru</a>

<table border="1" cellpadding="10" cellspacing="0" width="100%">
    <thead>
        <tr>
            <th>Judul</th>
            <th>Kategori</th>
            <th>Tanggal</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach($articles as $article): ?>
        <tr>
            <td><?php echo htmlspecialchars($article['title']); ?></td>
            <td><?php echo htmlspecialchars($article['category_name']); ?></td>
            <td><?php echo date('d M Y', strtotime($article['created_at'])); ?></td>
            <td>
    <a href="edit_news.php?id=<?php echo $article['id']; ?>">Edit</a> | 
    <a href="delete_news.php?id=<?php echo $article['id']; ?>" onclick="return confirm('Anda yakin ingin menghapus berita ini?');">Hapus</a>
</td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<?php require_once 'includes/footer.php'; ?>