<?php require_once 'db_connect.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gereja ST.Yosef - Nanga Mau</title>
    <link rel="stylesheet" href="css/style.css">
     <link rel="manifest" href="/manifest.json">
</head>
<body>
    <header>
        <nav class="main-nav">
            <div class="logo">
                <a href="index.php">PSYNM - NANGA MAU</a>
            </div>

            <?php
            // 1. Ambil semua data kategori dari database
            try {
                $stmt = $pdo->query("SELECT * FROM categories ORDER BY name ASC");
                $categories = $stmt->fetchAll();
            } catch (PDOException $e) {
                // Jika terjadi error, tampilkan array kosong agar tidak error di halaman
                $categories = []; 
                error_log("Gagal mengambil kategori: " . $e->getMessage());
            }
            ?>

            <ul class="nav-links">
                <?php foreach ($categories as $category): ?>
                    <li>
                        <a href="category.php?id=<?php echo $category['id']; ?>">
                            <?php echo htmlspecialchars(strtoupper($category['name'])); ?>
                        </a>
                    </li>
                <?php endforeach; ?>
            </ul>
            
            <div class="nav-extra">
                <a href="admin/login.php" style="text-decoration:none;"><span>Sign In</span></a>
            </div>
        </nav>
    </header>
    <main>