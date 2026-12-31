const CACHE_NAME = 'dewa-motekar-pwa-v1';
const OFFLINE_URL = '/offline';

const PRECACHE_URLS = [
    OFFLINE_URL,
    '/manifest.webmanifest',
    '/icons/icon-192.png',
    '/icons/icon-512.png',
];

self.addEventListener('install', (event) => {
    event.waitUntil(
        caches
            .open(CACHE_NAME)
            .then((cache) => cache.addAll(PRECACHE_URLS))
            .then(() => self.skipWaiting()),
    );
});

self.addEventListener('activate', (event) => {
    event.waitUntil(
        caches
            .keys()
            .then((keys) =>
                Promise.all(
                    keys
                        .filter((key) => key !== CACHE_NAME)
                        .map((key) => caches.delete(key)),
                ),
            )
            .then(() => self.clients.claim()),
    );
});

function shouldBypass(url) {
    return (
        url.pathname.startsWith('/admin') ||
        url.pathname.startsWith('/livewire') ||
        url.pathname.startsWith('/filament') ||
        url.pathname.startsWith('/mcp') ||
        url.pathname.startsWith('/lang/') ||
        url.pathname === '/daftar'
    );
}

self.addEventListener('fetch', (event) => {
    const { request } = event;

    if (request.method !== 'GET') {
        return;
    }

    const url = new URL(request.url);

    if (url.origin !== self.location.origin || shouldBypass(url)) {
        return;
    }

    // Navigation requests: network-first with cached fallback -> offline page
    if (request.mode === 'navigate') {
        event.respondWith(
            fetch(request)
                .then((response) => {
                    if (response && response.ok && response.type === 'basic') {
                        const copy = response.clone();
                        caches.open(CACHE_NAME).then((cache) => cache.put(request, copy));
                    }

                    return response;
                })
                .catch(async () => {
                    const cached = await caches.match(request);

                    return cached || caches.match(OFFLINE_URL);
                }),
        );

        return;
    }

    // Static assets & public storage images: stale-while-revalidate
    const isStaticAsset =
        url.pathname.startsWith('/build/') ||
        url.pathname.startsWith('/icons/') ||
        url.pathname.startsWith('/pwa/icon/') ||
        url.pathname.startsWith('/storage/') ||
        url.pathname.startsWith('/css/') ||
        url.pathname.startsWith('/js/');

    if (isStaticAsset) {
        event.respondWith(
            caches.match(request).then((cached) => {
                const networkFetch = fetch(request)
                    .then((response) => {
                        if (response && response.ok) {
                            const copy = response.clone();
                            caches.open(CACHE_NAME).then((cache) => cache.put(request, copy));
                        }

                        return response;
                    })
                    .catch(() => cached);

                return cached || networkFetch;
            }),
        );
    }
});
