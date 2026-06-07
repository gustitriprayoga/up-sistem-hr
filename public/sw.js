"use strict";

const CACHE_NAME = "offline-cache-v2";
const OFFLINE_URL = '/offline.html';

const filesToCache = [
    OFFLINE_URL
];

self.addEventListener("install", (event) => {
    // Aktifkan SW baru segera tanpa menunggu tab lama ditutup
    self.skipWaiting();
    event.waitUntil(
        caches.open(CACHE_NAME)
            .then((cache) => cache.addAll(filesToCache))
    );
});

self.addEventListener("fetch", (event) => {
    const req = event.request;

    // Hanya tangani request GET. Biarkan POST/PUT/DELETE (Livewire, API) lewat normal.
    if (req.method !== 'GET') {
        return;
    }

    const url = new URL(req.url);

    // JANGAN intercept request dinamis / cross-origin.
    // Ini penting agar foto enrollment (/storage/), Livewire, dan API
    // tidak diblokir oleh service worker.
    if (
        url.origin !== self.location.origin ||
        url.pathname.startsWith('/storage/') ||
        url.pathname.startsWith('/livewire/') ||
        url.pathname.startsWith('/api/')
    ) {
        return; // browser menangani langsung
    }

    if (req.mode === 'navigate') {
        event.respondWith(
            fetch(req).catch(() => caches.match(OFFLINE_URL))
        );
    } else {
        event.respondWith(
            caches.match(req).then((response) => {
                // Selalu sediakan .catch() agar tidak ada promise rejection tak tertangani
                return response || fetch(req).catch(() => Response.error());
            })
        );
    }
});

self.addEventListener('activate', (event) => {
    event.waitUntil(
        Promise.all([
            // Ambil kontrol semua tab segera
            self.clients.claim(),
            // Hapus cache versi lama
            caches.keys().then((cacheNames) => {
                return Promise.all(
                    cacheNames.map((cacheName) => {
                        if (cacheName !== CACHE_NAME) {
                            return caches.delete(cacheName);
                        }
                    })
                );
            })
        ])
    );
});
