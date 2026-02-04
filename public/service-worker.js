/* ECO-ROTA PWA SW - cache básico + offline */
const CACHE_VERSION = "eco-rota-v1";
const OFFLINE_URL = "/offline";

const CORE_ASSETS = [
  "/",
  OFFLINE_URL,
  "/manifest.webmanifest",
  "/pwa/icon-192.png",
  "/pwa/icon-512.png"
];

// Install: cache básico
self.addEventListener("install", (event) => {
  event.waitUntil(
    caches.open(CACHE_VERSION).then((cache) => cache.addAll(CORE_ASSETS))
  );
  self.skipWaiting();
});

// Activate: limpa caches antigos
self.addEventListener("activate", (event) => {
  event.waitUntil(
    caches.keys().then(keys =>
      Promise.all(keys.map(k => (k !== CACHE_VERSION ? caches.delete(k) : null)))
    )
  );
  self.clients.claim();
});

// Fetch: network-first (bom para sistemas), fallback cache/offline
self.addEventListener("fetch", (event) => {
  const req = event.request;

  // só GET
  if (req.method !== "GET") return;

  event.respondWith(
    fetch(req)
      .then((res) => {
        // guarda no cache páginas/assets básicos
        const copy = res.clone();
        caches.open(CACHE_VERSION).then((cache) => cache.put(req, copy));
        return res;
      })
      .catch(async () => {
        const cached = await caches.match(req);
        if (cached) return cached;

        // fallback offline para navegação
        if (req.mode === "navigate") {
          const offline = await caches.match(OFFLINE_URL);
          return offline || new Response("Offline", { status: 200 });
        }
        return new Response("", { status: 504 });
      })
  );
});
