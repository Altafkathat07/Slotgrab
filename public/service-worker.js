const CACHE_NAME = "laravel-pwa-v1";
const OFFLINE_URL = "/offline.html";

// ✅ Assets to cache (local + CDN)
const urlsToCache = [
    "/",
    "/offline.html",
    "/assets/frontend/css/style.css",
    "/assets/frontend/css/auth.css",
    "/assets/frontend/css/responsive.css",
    "/assets/frontend/js/main.js",
    "/assets/frontend/js/auth.js",
    "https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css",
    "https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css",
    "https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"
];

// ✅ Install SW + cache assets
// ✅ Install SW + cache assets
self.addEventListener("install", event => {
    event.waitUntil(
        caches.open(CACHE_NAME).then(cache => {
            return Promise.all(
                urlsToCache.map(url =>
                    fetch(url, { mode: "no-cors" })
                        .then(response => {
                            if (response && (response.status === 200 || response.type === "opaque")) {
                                return cache.put(url, response.clone()); // 👈 clone use karo
                            } else {
                                console.warn("Skipping caching for:", url);
                            }
                        })
                        .catch(err => console.warn("Failed to cache:", url, err))
                )
            );
        })
    );
});


// ✅ Activate SW + clear old caches
self.addEventListener("activate", event => {
    event.waitUntil(
        caches.keys().then(keys =>
            Promise.all(
                keys.map(key => {
                    if (key !== CACHE_NAME) {
                        return caches.delete(key);
                    }
                })
            )
        )
    );
});

self.addEventListener("fetch", event => {
    const url = new URL(event.request.url);

    // 🚫 Google services bypass
    if (
        url.hostname.includes("google.com") || 
        url.hostname.includes("gstatic.com") ||
        url.hostname.includes("googleapis.com")
    ) {
        return;
    }

    event.respondWith(
        fetch(event.request)
            .then(response => {
                if (response && (response.ok || response.type === "opaqueredirect" || response.type === "opaque")) {
                    return response.clone(); // 👈 clone here also
                }
                return caches.match(event.request) || caches.match(OFFLINE_URL);
            })
            .catch(() => {
                return caches.match(event.request).then(cached =>
                    cached || caches.match(OFFLINE_URL)
                );
            })
    );
});



