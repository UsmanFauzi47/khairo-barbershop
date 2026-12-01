self.addEventListener('install', (event) => {
  self.skipWaiting();
});

self.addEventListener('activate', (event) => {
  event.waitUntil(self.clients.claim());
});

self.addEventListener('fetch', (event) => {
  // Network-first pass-through so API and pages stay always fresh
  event.respondWith(fetch(event.request).catch(() => caches.match(event.request)));
});
