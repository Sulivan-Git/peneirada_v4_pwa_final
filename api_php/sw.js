self.addEventListener('install', (e) => {
  console.log('[Service Worker] Install');
});

self.addEventListener('fetch', (e) => {
  // Apenas passa as requisições adiante (necessário para ser PWA instalável)
  e.respondWith(fetch(e.request));
});
