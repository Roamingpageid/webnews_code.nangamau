<?php include 'includes/header.php'; ?>

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@700;900&display=swap" rel="stylesheet">

<style>
    #preloader {
        position: fixed; top: 0; left: 0; width: 100%; height: 100vh;
        background: radial-gradient(circle, #2a2a2a, #111); z-index: 9999;
        display: flex; justify-content: center; align-items: center; flex-direction: column;
        color: white; overflow: hidden; transition: opacity 1s ease;
    }
    .cross-symbol {
        position: absolute; font-size: 30rem; color: rgba(255, 255, 255, 0.15);
        animation: sparkle 5s ease-in-out infinite; z-index: -1;
        text-shadow: 0 0 10px rgba(255, 255, 255, 0.1);
    }
    .holy-family-container {
        position: absolute; top: 5%; width: 100%; display: flex;
        justify-content: center; align-items: flex-end; gap: 10rem;
    }
    .holy-figure {
        opacity: 0; height: 200px;
        filter: grayscale(80%) sepia(30%) brightness(0.8);
        animation: fadeInFigure 3s forwards;
    }
    #fig-mary { animation-delay: 0.5s; }
    #fig-jesus { height: 250px; animation-delay: 1.5s; }
    #fig-joseph { animation-delay: 2.5s; }

    /* CSS untuk #countdown dan @keyframes fade-in-out sudah dihapus */

    #welcome-message {
        font-family: 'Cinzel', serif; font-weight: 900; font-size: 3.5rem; text-transform: uppercase;
        letter-spacing: 8px; display: none; color: #FFD700;
        text-shadow: 0 0 5px #fff, 0 0 10px #fff, 0 0 20px #FFD700, 0 0 30px #FFD700;
    }
    #welcome-message span {
        display: inline-block; opacity: 0; transform: translateY(30px);
        animation: sacred-reveal 1s forwards;
    }
    .light-ray {
        position: absolute; bottom: 50%; left: 50%; width: 4px; height: 150%;
        background: linear-gradient(to top, rgba(255, 215, 0, 0), rgba(255, 215, 0, 0.4));
        transform-origin: bottom; animation: radiate 30s linear infinite; z-index: -1;
    }
    
    @keyframes sacred-reveal { to { opacity: 1; transform: translateY(0); } }
    @keyframes sparkle {
      0%, 55%, 100% {
        color: rgba(255, 255, 255, 0.15); text-shadow: 0 0 10px rgba(255, 255, 255, 0.1); transform: scale(1);
      }
      50% {
        color: rgba(255, 255, 255, 1); text-shadow: 0 0 20px #fff, 0 0 40px #fff, 0 0 80px #FFD700; transform: scale(1.05);
      }
    }
    @keyframes radiate { from { transform: rotate(0deg); } to { transform: rotate(360deg); } }
    @keyframes fadeInFigure {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 0.6; transform: translateY(0); }
    }
</style>

<div id="preloader">
    <div class="cross-symbol">✝</div>
    <div class="light-ray" style="transform: rotate(0deg);"></div>
    <div class="light-ray" style="transform: rotate(45deg);"></div>
    <div class="light-ray" style="transform: rotate(90deg);"></div>
    <div class="light-ray" style="transform: rotate(135deg);"></div>
    <div class="light-ray" style="transform: rotate(180deg);"></div>
    <div class="light-ray" style="transform: rotate(225deg);"></div>
    <div class="light-ray" style="transform: rotate(270deg);"></div>
    <div class="light-ray" style="transform: rotate(315deg);"></div>

    <div class="holy-family-container">
        <img src="images/bunda-maria.png" alt="Bunda Maria" class="holy-figure" id="fig-mary">
        <img src="images/yesus.png" alt="Yesus Kristus" class="holy-figure" id="fig-jesus">
        <img src="images/st-yosef.png" alt="Santo Yosef" class="holy-figure" id="fig-joseph">
    </div>
    
    <h1 id="welcome-message"></h1>
</div>

<div id="main-content" style="visibility: hidden; opacity: 0; transition: opacity 0.5s ease;">
    <div class="container">
        <?php
        $stmt_main = $pdo->query("SELECT * FROM articles ORDER BY created_at DESC LIMIT 1");
        $main_article = $stmt_main->fetch();
        $stmt_grid = $pdo->query("SELECT * FROM articles ORDER BY created_at DESC LIMIT 1, 6");
        $grid_articles = $stmt_grid->fetchAll();
        ?>
        <section class="main-story">
            <div class="main-story-image"><img src="images/<?php echo htmlspecialchars($main_article['image_url']); ?>" alt=""></div>
            <div class="main-story-content">
                <h1><a href="article.php?id=<?php echo $main_article['id']; ?>"><?php echo htmlspecialchars($main_article['title']); ?></a></h1>
                <p><?php echo htmlspecialchars(substr($main_article['content'], 0, 150)); ?>...</p>
            </div>
        </section>
        <section class="news-grid">
            <?php foreach ($grid_articles as $article): ?>
            <div class="news-card">
                <img src="images/<?php echo htmlspecialchars($article['image_url']); ?>" alt="">
                <div class="news-card-content"><h2><a href="article.php?id=<?php echo $article['id']; ?>"><?php echo htmlspecialchars($article['title']); ?></a></h2></div>
            </div>
            <?php endforeach; ?>
        </section>
    </div>
</div>

<?php include 'includes/footer.php'; ?>

<script>
    // --- JAVASCRIPT DISINI DIPERBARUI & LEBIH SEDERHANA ---
    window.addEventListener('load', () => {
        const preloader = document.getElementById('preloader');
        const welcomeMessageElement = document.getElementById('welcome-message');
        const mainContent = document.getElementById('main-content');
        const welcomeText = "WELCOME TO PSYNM SITE";

        // Fungsi untuk setup welcome message (tetap sama)
        function setupWelcomeMessage() {
            welcomeMessageElement.innerHTML = welcomeText.split('').map((char, index) => {
                const delay = index * 0.1;
                return `<span style="animation-delay: ${delay}s;">${char === ' ' ? '&nbsp;' : char}</span>`;
            }).join('');
        }
        setupWelcomeMessage();

        // Langsung tampilkan welcome message tanpa hitung mundur
        welcomeMessageElement.style.display = 'block';

        // Tentukan durasi untuk menunggu animasi welcome selesai
        const welcomeAnimationTime = (welcomeText.length * 100) + 1500;

        // Setelah animasi welcome selesai, hilangkan preloader
        setTimeout(() => {
            preloader.style.opacity = '0';
            mainContent.style.visibility = 'visible';
            mainContent.style.opacity = '1';

            // Hapus elemen preloader setelah transisi selesai
            setTimeout(() => {
                preloader.style.display = 'none';
            }, 1000); // Waktu ini harus cocok dengan transisi opacity di CSS #preloader
        }, welcomeAnimationTime);
    });
</script>