// service-worker.js v7
const CACHE_NAME = 'cryptowatch-v8';
const STATIC = ['./offline.html','./css/style.css','./icons/icon-192.png','./icons/icon-512.png','./manifest.json'];

self.addEventListener('install', e => {
  e.waitUntil(caches.open(CACHE_NAME).then(c => Promise.allSettled(STATIC.map(u => c.add(u).catch(()=>{})))) );
  self.skipWaiting();
});
self.addEventListener('activate', e => {
  e.waitUntil(caches.keys().then(ks => Promise.all(ks.filter(k=>k!==CACHE_NAME).map(k=>caches.delete(k)))).then(()=>self.clients.claim()));
});
self.addEventListener('fetch', e => {
  const req = e.request;
  const url = new URL(req.url);
  if (req.method !== 'GET') return;
  // JS & PHP — selalu network, jangan cache
  if (url.pathname.endsWith('.js') || url.pathname.endsWith('.php') || url.pathname.includes('/api/') || url.hostname.includes('coingecko.com')) {
    e.respondWith(fetch(req).catch(() => {
      if (url.pathname.endsWith('.php')) return caches.match('./offline.html');
      if (url.pathname.includes('/api/')) return new Response(JSON.stringify({success:true,data:[],summary:{total_koin:0,total_investasi:0}}),{headers:{'Content-Type':'application/json'}});
    }));
    return;
  }
  // Fonts — network first
  if (url.hostname.includes('fonts.')) {
    e.respondWith(fetch(req).then(r=>{caches.open(CACHE_NAME).then(c=>c.put(req,r.clone()));return r;}).catch(()=>caches.match(req)));
    return;
  }
  // CSS, gambar — cache first
  e.respondWith(caches.match(req).then(cached => cached || fetch(req).then(r=>{
    if(r.status===200) caches.open(CACHE_NAME).then(c=>c.put(req,r.clone()));
    return r;
  }).catch(()=>caches.match('./offline.html'))));
});
