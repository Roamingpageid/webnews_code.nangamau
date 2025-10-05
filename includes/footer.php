<?php
// File: includes/footer.php
?>
    </main> <footer class="site-footer">
        <div class="container">
            <div class="footer-grid">
                <div class="footer-column">
                    <h4>World</h4>
                    <ul>
                        <li><a href="#">Africa</a></li>
                        <li><a href="#">Americas</a></li>
                        <li><a href="#">Asia</a></li>
                        <li><a href="#">Europe</a></li>
                    </ul>
                </div>
                <div class="footer-column">
                    <h4>Business</h4>
                    <ul>
                        <li><a href="#">Markets</a></li>
                        <li><a href="#">Tech</a></li>
                        <li><a href="#">Media</a></li>
                        <li><a href="#">Success</a></li>
                    </ul>
                </div>
                <div class="footer-column">
                    <h4>Tech</h4>
                    <ul>
                        <li><a href="#">Innovate</a></li>
                        <li><a href="#">Gadget</a></li>
                        <li><a href="#">Foreseeable Future</a></li>
                        <li><a href="#">Mission: Ahead</a></li>
                    </ul>
                </div>
                <div class="footer-column">
                    <h4>Follow CNN</h4>
                    <div class="social-links">
                        <a href="#">Facebook</a>
                        <a href="#">Twitter</a>
                        <a href="#">Instagram</a>
                    </div>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; <?php echo date('Y'); ?> IKENE. All Rights Reserved.</p>
                <p><a href="#">Terms of Use</a> | <a href="#">Privacy Policy</a></p>
            </div>
        </div>
    </footer>

    <script src="js/main.js"></script> <script>
      if ('serviceWorker' in navigator) {
        window.addEventListener('load', () => {
          navigator.serviceWorker.register('/sw.js')
            .then(registration => {
              console.log('Service Worker berhasil didaftarkan: ', registration);
            })
            .catch(error => {
              console.log('Pendaftaran Service Worker gagal: ', error);
            });
        });
      }
    </script>
</body>
</html>