const CACHE_NAME = 'psynm-cache-v1';
// Daftar file yang akan disimpan di cache untuk akses offline
const urlsToCache = [
  '/',
  '/index.php',
  '/css/style.css',
  '/offline.html',
  '/images/logo.png' // Ganti dengan path logo utama Anda jika ada
];

// Event saat Service Worker di-install
self.addEventListener('install', event => {
  event.waitUntil(
    caches.open(CACHE_NAME)
      .then(cache => {
        console.log('Cache dibuka');
        return cache.addAll(urlsToCache);
      })
  );
});

// Event saat ada request (misal: membuka halaman)
self.addEventListener('fetch', event => {
  event.respondWith(
    // Coba cari di cache dulu
    caches.match(event.request)
      .then(response => {
        // Jika ada di cache, kembalikan dari cache
        if (response) {
          return response;
        }
        // Jika tidak ada, coba ambil dari internet
        return fetch(event.request);
      })
      .catch(() => {
        // Jika gagal mengambil dari internet (offline), tampilkan halaman offline
        return caches.match('/offline.html');
      })
  );
});