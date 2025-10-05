<?php 
require_once 'includes/header.php'; 
require_once '../includes/db_connect.php';

// Ambil semua kategori dari database untuk ditampilkan
$stmt = $pdo->query("SELECT * FROM categories ORDER BY name ASC");
$categories = $stmt->fetchAll();
?>

<h1>Kelola Kategori</h1>

<?php if (isset($_GET['status'])): ?>
    <?php if ($_GET['status'] == 'added'): ?>
        <div class="notice success">Kategori berhasil ditambahkan!</div>
    <?php elseif ($_GET['status'] == 'deleted'): ?>
        <div class="notice success">Kategori berhasil dihapus!</div>
    <?php elseif ($_GET['status'] == 'error'): ?>
        <div class="notice error">Terjadi kesalahan. Silakan coba lagi.</div>
    <?php endif; ?>
<?php endif; ?>


<div style="display: flex; gap: 2rem;">
    <div style="flex: 1;">
        <h3>Tambah Kategori Baru</h3>
        <form action="process_add_category.php" method="POST">
            <div style="margin-bottom: 1rem;">
                <label for="name">Nama Kategori:</label><br>
                <input type="text" id="name" name="name" required style="width: 100%; padding: 8px;">
            </div>
            <button type="submit" style="padding: 10px 20px;">Simpan Kategori</button>
        </form>
    </div>

    <div style="flex: 2;">
        <h3>Daftar Kategori yang Ada</h3>
        <table border="1" cellpadding="10" cellspacing="0" width="100%">
            <thead>
                <tr>
                    <th>Nama Kategori</th>
                    <th width="100px">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (count($categories) > 0): ?>
                    <?php foreach($categories as $category): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($category['name']); ?></td>
                        <td>
                            <a href="process_delete_category.php?id=<?php echo $category['id']; ?>" 
                               onclick="return confirm('PERINGATAN: Menghapus kategori ini akan MENGHAPUS SEMUA berita di dalamnya. Anda yakin?');"
                               style="color: red;">
                                Hapus
                            </a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="2">Belum ada kategori.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>