const CACHE_NAME = 'eventhub-v2'; // Indique au navigateur de mettre à jour le cache
const urlsToCache = [
  '/' // Cache de l'accueil en secours uniquement
];

self.addEventListener('install', function(event) {
  // L'installation force l'activation immédiate pour remplacer l'ancien Service Worker
  self.skipWaiting();
  event.waitUntil(
    caches.open(CACHE_NAME)
      .then(function(cache) {
        return cache.addAll(urlsToCache);
      })
  );
});

// À l'activation, PWA supprime l'ancien cache 'eventhub-v1'
self.addEventListener('activate', function(event) {
  event.waitUntil(
    caches.keys().then(function(cacheNames) {
      return Promise.all(
        cacheNames.filter(function(cacheName) {
          // Si le cache ne correspond pas à l'actuel, on le supprime (efface l'ancien cache buggé)
          return cacheName !== CACHE_NAME;
        }).map(function(cacheName) {
          return caches.delete(cacheName);
        })
      );
    }).then(() => self.clients.claim())
  );
});

// Stratégie "Network First" : on essaie toujours de charger la vraie page en ligne d'abord
self.addEventListener('fetch', function(event) {
  event.respondWith(
    fetch(event.request).catch(function() {
      // Si on n'a plus d'Internet, seulement là on renvoie le cache
      return caches.match(event.request);
    })
  );
});
