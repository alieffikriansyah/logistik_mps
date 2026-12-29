const CACHE_NAME = 'logistik-om-v1';
const OFFLINE_URL = 'offline.html';

const PRECACHE_ASSETS = [
    OFFLINE_URL,
    'assets/img/pwa-192.png',
    'assets/img/pwa-512.png'
];

self.addEventListener('install', (event) => {
    event.waitUntil(
        caches.open(CACHE_NAME).then((cache) => cache.addAll(PRECACHE_ASSETS))
    );
    self.skipWaiting();
});

self.addEventListener('activate', (event) => {
    event.waitUntil(
        caches.keys().then((keys) =>
            Promise.all(
                keys.map((key) => (key !== CACHE_NAME ? caches.delete(key) : null))
            )
        )
    );
    self.clients.claim();
});

self.addEventListener('fetch', (event) => {
    const req = event.request;

    // Jangan intercept request selain GET (POST form simpan/login/delete harus langsung ke server)
    if (req.method !== 'GET') {
        return;
    }

    // Strategi network-first agar data stok & session login selalu terbaru
    if (req.mode === 'navigate') {
        event.respondWith(
            fetch(req).catch(() => caches.match(OFFLINE_URL))
        );
        return;
    }

    event.respondWith(
        fetch(req)
            .then((response) => {
                // Simpan hanya file statis dari origin yang sama
                const url = new URL(req.url);
                if (
                    response &&
                    response.status === 200 &&
                    url.origin === self.location.origin &&
                    /\.(css|js|png|jpg|jpeg|svg|woff2?|ttf)$/i.test(url.pathname)
                ) {
                    const clone = response.clone();
                    caches.open(CACHE_NAME).then((cache) => cache.put(req, clone));
                }
                return response;
            })
            .catch(() => caches.match(req))
    );
});
