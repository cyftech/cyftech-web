<?php
header('Vary: Accept-Language, Cookie');
$L = ['en', 'de', 'ar', 'zh', 'ru']; $c = $_COOKIE['cyf-lang'] ?? ''; $al = $_SERVER['HTTP_ACCEPT_LANGUAGE'] ?? ''; $to = '';
if (in_array($c, $L, true)) $to = $c;
elseif ($c === '' && $al !== '') {
  $to = 'en';
  foreach (explode(',', $al) as $x) { $x = strtolower(substr(trim($x), 0, 2)); if ($x === 'tr') { $to = ''; break; } if (in_array($x, $L, true)) { $to = $x; break; } }
}
if ($to !== '' && !preg_match('/bot|crawl|spider|slurp|lighthouse|preview|facebookexternalhit|whatsapp|telegram|slack|discord/i', $_SERVER['HTTP_USER_AGENT'] ?? '')
    && is_file(str_replace(DIRECTORY_SEPARATOR . 'pages' . DIRECTORY_SEPARATOR . 'tr' . DIRECTORY_SEPARATOR, DIRECTORY_SEPARATOR . 'pages' . DIRECTORY_SEPARATOR . $to . DIRECTORY_SEPARATOR, __FILE__))) {
  $n = basename(__FILE__, '.php'); $q = $_SERVER['QUERY_STRING'] ?? '';
  header('Location: /' . $to . '/' . ($n === 'index' ? '' : $n) . ($q !== '' ? '?' . $q : ''), true, 302);
  exit;
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Mobil Uygulama Geliştirme Maliyeti 2026: Fiyatı Belirleyen 8 Kalem</title>
<meta name="description" content="Mobil uygulama geliştirme maliyeti 2026’da neye bağlı? Platform, özellikler, backend, App Store ve Google Play ücretleri, bakım giderleri ve bütçe ipuçları.">
<meta name="theme-color" content="#040814">
<meta property="og:title" content="Mobil Uygulama Geliştirme Maliyeti 2026: Fiyatı Belirleyen 8 Kalem">
<meta property="og:description" content="Mobil uygulama geliştirme maliyeti 2026’da neye bağlı? Platform, özellikler, backend, App Store ve Google Play ücretleri, bakım giderleri ve bütçe ipuçları.">
<meta property="og:type" content="article">
<meta property="og:url" content="https://cyftech.com.tr/mobil-uygulama-gelistirme-maliyeti">
<meta property="og:site_name" content="CYF Tech">
<meta property="og:locale" content="tr_TR">
<meta property="og:image" content="https://cyftech.com.tr/assets/img/og/mobil-uygulama-gelistirme-maliyeti.jpg">
<meta property="og:image:width" content="1200">
<meta property="og:image:height" content="630">
<meta name="twitter:card" content="summary_large_image">
<link rel="canonical" href="https://cyftech.com.tr/mobil-uygulama-gelistirme-maliyeti">
<script type="application/ld+json">{"@context": "https://schema.org", "@type": "BlogPosting", "headline": "Mobil Uygulama Geliştirme Maliyeti 2026: Fiyatı Belirleyen 8 Kalem", "description": "Mobil uygulama geliştirme maliyeti 2026’da neye bağlı? Platform, özellikler, backend, App Store ve Google Play ücretleri, bakım giderleri ve bütçe ipuçları.", "image": "https://cyftech.com.tr/assets/img/og/mobil-uygulama-gelistirme-maliyeti.jpg", "datePublished": "2026-11-11", "dateModified": "2026-11-11", "inLanguage": "tr", "mainEntityOfPage": "https://cyftech.com.tr/mobil-uygulama-gelistirme-maliyeti", "url": "https://cyftech.com.tr/mobil-uygulama-gelistirme-maliyeti", "author": {"@type": "Organization", "name": "CYF Tech", "url": "https://cyftech.com.tr/", "logo": {"@type": "ImageObject", "url": "https://cyftech.com.tr/assets/img/logo/ico.png"}}, "publisher": {"@type": "Organization", "name": "CYF Tech", "url": "https://cyftech.com.tr/", "logo": {"@type": "ImageObject", "url": "https://cyftech.com.tr/assets/img/logo/ico.png"}}}</script>
<script type="application/ld+json">{"@context": "https://schema.org", "@type": "BreadcrumbList", "itemListElement": [{"@type": "ListItem", "position": 1, "name": "CYF Tech", "item": "https://cyftech.com.tr/"}, {"@type": "ListItem", "position": 2, "name": "Blog", "item": "https://cyftech.com.tr/blog"}, {"@type": "ListItem", "position": 3, "name": "Mobil Uygulama Geliştirme Maliyeti 2026: Fiyatı Belirleyen 8 Kalem", "item": "https://cyftech.com.tr/mobil-uygulama-gelistirme-maliyeti"}]}</script>
<script type="application/ld+json">{"@context": "https://schema.org", "@type": "FAQPage", "inLanguage": "tr", "mainEntity": [{"@type": "Question", "name": "Bir mobil uygulama yaptırmak ne kadar sürer?", "acceptedAnswer": {"@type": "Answer", "text": "Basit bir MVP genellikle 2–3 ayda, ödeme ve panel içeren orta ölçekli bir uygulama 3–6 ayda tamamlanır. Karmaşık entegrasyonlar ve çok rollü yapılar bu süreyi uzatır. İçeriklerin ve onay süreçlerinin zamanında ilerlemesi de takvimi doğrudan etkiler."}}, {"@type": "Question", "name": "App Store ve Google Play’de uygulama yayınlamak ücretli mi?", "acceptedAnswer": {"@type": "Answer", "text": "Evet. Apple Developer Program üyelik yılı başına 99 ABD dolarıdır. Google Play Console için ise tek seferlik 25 ABD doları kayıt ücreti ödenir. Uygulama içinde dijital içerik satışı varsa ayrıca komisyon uygulanır."}}, {"@type": "Question", "name": "Hem iOS hem Android uygulama yaptırmak iki kat mı pahalı?", "acceptedAnswer": {"@type": "Answer", "text": "Native geliştirmede iki ayrı kod tabanı yazıldığı için maliyet ikiye yaklaşabilir. Flutter veya React Native gibi cross-platform teknolojilerde tek kod tabanı kullanıldığından, iki platform genellikle tek platformun iki katından belirgin şekilde daha düşük maliyetle çıkar."}}, {"@type": "Question", "name": "Uygulamanın yıllık bakım maliyeti ne kadardır?", "acceptedAnswer": {"@type": "Answer", "text": "Sektörde yaygın pratik kural, ilk geliştirme bedelinin yaklaşık yüzde 15–20’sinin yıllık bakım ve küçük geliştirmeler için ayrılmasıdır. Buna sunucu, SMS ve bildirim gibi servislerin aylık ücretleri ile Apple’ın yıllık üyelik bedeli eklenir."}}, {"@type": "Question", "name": "Ücretsiz uygulama yapma araçları işe yarar mı?", "acceptedAnswer": {"@type": "Answer", "text": "Kodsuz araçlar fikir doğrulamak veya basit iç kullanım uygulamaları için işe yarayabilir. Ancak özel iş kuralları, entegrasyonlar, performans ve ölçeklenme gerektiğinde sınırlara hızla ulaşılır ve platforma bağımlılık oluşur."}}]}</script>
<link rel="icon" type="image/png" href="assets/img/logo/ico.png">
<script>try{var t=localStorage.getItem('cyf-theme')||(matchMedia('(prefers-color-scheme: light)').matches?'light':'dark');document.documentElement.setAttribute('data-theme',t);if(!sessionStorage.getItem('cyf-intro')&&!matchMedia('(prefers-reduced-motion: reduce)').matches)document.documentElement.classList.add('intro')}catch(e){}</script>
<link rel="preload" href="/assets/fonts/SpaceGrotesk-latin.woff2" as="font" type="font/woff2" crossorigin>
<link rel="preload" href="/assets/fonts/JetBrainsMono-latin.woff2" as="font" type="font/woff2" crossorigin>
<style>@font-face{font-family:'JetBrains Mono';font-style:normal;font-weight:400 700;font-display:swap;src:url(/assets/fonts/JetBrainsMono-cyrillic-ext.woff2) format('woff2');unicode-range:U+0460-052F, U+1C80-1C8A, U+20B4, U+2DE0-2DFF, U+A640-A69F, U+FE2E-FE2F}@font-face{font-family:'JetBrains Mono';font-style:normal;font-weight:400 700;font-display:swap;src:url(/assets/fonts/JetBrainsMono-cyrillic.woff2) format('woff2');unicode-range:U+0301, U+0400-045F, U+0490-0491, U+04B0-04B1, U+2116}@font-face{font-family:'JetBrains Mono';font-style:normal;font-weight:400 700;font-display:swap;src:url(/assets/fonts/JetBrainsMono-latin-ext.woff2) format('woff2');unicode-range:U+0100-02BA, U+02BD-02C5, U+02C7-02CC, U+02CE-02D7, U+02DD-02FF, U+0304, U+0308, U+0329, U+1D00-1DBF, U+1E00-1E9F, U+1EF2-1EFF, U+2020, U+20A0-20AB, U+20AD-20C4, U+2113, U+2C60-2C7F, U+A720-A7FF}@font-face{font-family:'JetBrains Mono';font-style:normal;font-weight:400 700;font-display:swap;src:url(/assets/fonts/JetBrainsMono-latin.woff2) format('woff2');unicode-range:U+0000-00FF, U+0131, U+0152-0153, U+02BB-02BC, U+02C6, U+02DA, U+02DC, U+0304, U+0308, U+0329, U+2000-206F, U+20AC, U+2122, U+2191, U+2193, U+2212, U+2215, U+FEFF, U+FFFD}@font-face{font-family:'Space Grotesk';font-style:normal;font-weight:400 700;font-display:swap;src:url(/assets/fonts/SpaceGrotesk-latin-ext.woff2) format('woff2');unicode-range:U+0100-02BA, U+02BD-02C5, U+02C7-02CC, U+02CE-02D7, U+02DD-02FF, U+0304, U+0308, U+0329, U+1D00-1DBF, U+1E00-1E9F, U+1EF2-1EFF, U+2020, U+20A0-20AB, U+20AD-20C4, U+2113, U+2C60-2C7F, U+A720-A7FF}@font-face{font-family:'Space Grotesk';font-style:normal;font-weight:400 700;font-display:swap;src:url(/assets/fonts/SpaceGrotesk-latin.woff2) format('woff2');unicode-range:U+0000-00FF, U+0131, U+0152-0153, U+02BB-02BC, U+02C6, U+02DA, U+02DC, U+0304, U+0308, U+0329, U+2000-206F, U+20AC, U+2122, U+2191, U+2193, U+2212, U+2215, U+FEFF, U+FFFD}</style>
<link rel="stylesheet" href="assets/css/site.css?v=20261203g">
<link rel="stylesheet" href="assets/css/blog.css?v=20261203g">
<link rel="stylesheet" href="assets/css/theme-light.css?v=20261203g">
<script src="assets/js/site.js?v=20261203g" defer></script>
<script src="assets/js/ambient.js?v=20261203g" defer></script>
<link rel="alternate" hreflang="tr" href="https://cyftech.com.tr/mobil-uygulama-gelistirme-maliyeti">
<link rel="alternate" hreflang="en" href="https://cyftech.com.tr/en/mobil-uygulama-gelistirme-maliyeti">
<link rel="alternate" hreflang="de" href="https://cyftech.com.tr/de/mobil-uygulama-gelistirme-maliyeti">
<link rel="alternate" hreflang="ar" href="https://cyftech.com.tr/ar/mobil-uygulama-gelistirme-maliyeti">
<link rel="alternate" hreflang="zh" href="https://cyftech.com.tr/zh/mobil-uygulama-gelistirme-maliyeti">
<link rel="alternate" hreflang="ru" href="https://cyftech.com.tr/ru/mobil-uygulama-gelistirme-maliyeti">
<link rel="alternate" hreflang="x-default" href="https://cyftech.com.tr/mobil-uygulama-gelistirme-maliyeti">
</head>
<body>
<div class="boot" aria-hidden="true" translate="no">
  <div class="boot-floor"><div><div></div></div></div>
  <canvas class="boot-cv"></canvas>
  <div class="boot-hud"><i></i><i></i><i></i><i></i><span class="bh-tl">CYF TECH // SYSTEM BOOT</span><span class="bh-tr">38.6144° N · 27.4265° E</span><span class="bh-bl">MANISA · TR</span><span class="bh-br">BUILD <b class="boot-fps">0000</b></span></div>
  <div class="boot-core">
    <div class="boot-word"><span class="boot-type"></span><i class="boot-caret"></i></div>
    <div class="boot-meter"><div class="boot-bar"><i></i></div><span class="boot-pct">000</span></div>
    <ul class="boot-log"><li><b>$</b> boot cyftech</li><li>modules<span>ok</span></li><li>assets<span>ok</span></li><li>ready<span>200</span></li></ul>
  </div>
</div>
<script>(function () {
  var R = document.documentElement, boot = document.querySelector('.boot');
  if (!R.classList.contains('intro') || !boot) return;
  var cv = boot.querySelector('.boot-cv'), ctx = cv.getContext('2d');
  var light = R.getAttribute('data-theme') === 'light';
  var AC = getComputedStyle(R).getPropertyValue('--accent').trim() || '#38BDF8';
  var dpr = Math.min(window.devicePixelRatio || 1, 2), W, H;
  function size() { W = innerWidth; H = innerHeight; cv.width = W * dpr; cv.height = H * dpr; cv.style.width = W + 'px'; cv.style.height = H + 'px'; ctx.setTransform(dpr, 0, 0, dpr, 0, 0); }
  size(); addEventListener('resize', size);

  // target shape: the </> glyph sampled from an offscreen canvas, plus a tilted ring around it
  var g = document.createElement('canvas'), gw = 420, gh = 190, gx = g.getContext('2d');
  g.width = gw; g.height = gh;
  gx.fillStyle = '#fff'; gx.textAlign = 'center'; gx.textBaseline = 'middle';
  gx.font = '700 170px "JetBrains Mono", ui-monospace, monospace';
  gx.fillText('</>', gw / 2, gh / 2 + 8);
  var px = gx.getImageData(0, 0, gw, gh).data, P = [];
  for (var y = 0; y < gh; y += 4) for (var x = 0; x < gw; x += 4)
    if (px[(y * gw + x) * 4 + 3] > 140) P.push({ tx: (x - gw / 2) / gw, ty: (y - gh / 2) / gw, tz: (Math.random() - .5) * .1, ring: 0 });
  for (var i = 0; i < 240; i++) P.push({ a: i / 240 * Math.PI * 2, ring: 1 });
  P.forEach(function (p) {
    var u = Math.random() * Math.PI * 2, v = Math.acos(2 * Math.random() - 1), r = 1.4 + Math.random() * 1.6;
    p.sx = r * Math.sin(v) * Math.cos(u); p.sy = r * Math.sin(v) * Math.sin(u); p.sz = r * Math.cos(v);
    p.d = Math.random(); p.s = .6 + Math.random() * .8;
  });

  var ease = function (k) { return k < 0 ? 0 : k > 1 ? 1 : 1 - Math.pow(1 - k, 3); };
  var word = boot.querySelector('.boot-type'), pct = boot.querySelector('.boot-pct'), fps = boot.querySelector('.boot-fps');
  var GLY = '<>/{}[]#$%&*+=?!01';
  var t0 = performance.now(), last = '';
  (function frame(now) {
    var t = (now - t0) / 1000;
    if (!boot.isConnected || t > 4.6) return;
    var S = Math.min(W * .95, H * 1.15, 860), cx = W / 2, cy = H * .4, F = 3.2;
    var sp = Math.max(0, Math.min(1, (t - 1.6) / 1.7)), spin = (sp < .5 ? 4 * sp * sp * sp : 1 - Math.pow(-2 * sp + 2, 3) / 2) * Math.PI * 2;
    var ry = (1 - ease((t - .2) / 1.3)) * 2.2 + Math.sin(t * 1.4) * .12 + spin, rx = -.18 + Math.sin(t * .9) * .05;
    var cY = Math.cos(ry), sY = Math.sin(ry), cX = Math.cos(rx), sX = Math.sin(rx);
    var burst = ease((t - 3.4) / .8);
    ctx.clearRect(0, 0, W, H);
    ctx.globalCompositeOperation = light ? 'source-over' : 'lighter';
    ctx.fillStyle = AC;
    for (var n = 0; n < P.length; n++) {
      var p = P[n], k = ease((t - .15 - p.d * .55) / .95), x, y, z;
      if (p.ring) {
        var a = p.a + t * .9, rr = Math.min(.66, W * .46 / S);
        x = Math.cos(a) * rr; y = Math.sin(a) * rr * .16; z = Math.sin(a) * rr;
        k = ease((t - .7 - p.d * .4) / .8);
      } else { x = p.tx; y = p.ty; z = p.tz; }
      x = p.sx + (x - p.sx) * k; y = p.sy + (y - p.sy) * k; z = p.sz + (z - p.sz) * k;
      var X = x * cY + z * sY, Z = -x * sY + z * cY, Y = y * cX - Z * sX; Z = y * sX + Z * cX;
      X *= 1 + burst * 2.4; Y *= 1 + burst * 2.4; Z -= burst * 2.2;
      var q = F / (F + Z + 1.2);
      if (q <= 0) continue;
      var sz = Math.max(1.2, 3.1 * q * p.s), al = Math.max(0, Math.min(1, (.4 + .6 * k) * q)) * (1 - burst * .9);
      var sx = cx + X * S * q, sy = cy + Y * S * q;
      ctx.globalAlpha = al * .13;
      ctx.fillRect(sx - sz * 2, sy - sz * 2, sz * 4, sz * 4);  // soft halo
      ctx.globalAlpha = al;
      ctx.fillRect(sx - sz / 2, sy - sz / 2, sz, sz);
    }
    ctx.globalAlpha = 1;
    // name decodes from random glyphs, counter climbs with the bar
    var dk = Math.max(0, Math.min(1, (t - .95) / .6)), name = 'cyftech', out = '';
    for (var c = 0; c < name.length; c++) out += c < Math.floor(dk * name.length + .001) ? name[c] : (t > .9 ? GLY[(Math.random() * GLY.length) | 0] : '');
    if (out !== last) { word.textContent = out; last = out; }
    if (dk >= 1 && !word.firstElementChild) word.innerHTML = 'cyf<b>tech</b>';
    pct.textContent = ('00' + Math.round(100 * ease((t - .4) / 1.3))).slice(-3);
    fps.textContent = ('000' + Math.round(t * 1173 % 10000)).slice(-4);
    requestAnimationFrame(frame);
  })(t0);
})();</script>
<a class="sr-only" href="#icerik">İçeriğe geç</a>
<header class="site-head">
  <a class="logo" href="./" aria-label="CYFTECH ana sayfa" translate="no"><span class="logo-word">CYF<span>TECH</span></span></a>
  <nav class="nav" aria-label="Ana menü">
    <div class="nav-dd">
      <button type="button" aria-haspopup="true">Hizmetler <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M6 9l6 6 6-6"/></svg></button>
      <div class="dd-menu"><a href="web-cozumleri"><svg class="ic dd-ic" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="4" width="18" height="16" rx="2"/><path d="M3 9h18M8 14l-2 2 2 2M16 14l2 2-2 2"/></svg><span class="num">01</span><span><b>Web Çözümleri</b><small>Web tasarım, yazılım, e-ticaret ve SEO — tek çatı altında.</small></span></a><a href="masaustu-uygulamalar"><svg class="ic dd-ic" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="2" y="4" width="20" height="13" rx="2"/><path d="M8 21h8M12 17v4"/></svg><span class="num">02</span><span><b>Masaüstü Uygulamalar</b><small>İşinize özel, çevrimdışı da çalışan masaüstü yazılımlar.</small></span></a><a href="mobil-uygulamalar"><svg class="ic dd-ic" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="6" y="2" width="12" height="20" rx="3"/><path d="M11 18h2"/></svg><span class="num">03</span><span><b>Mobil Uygulamalar</b><small>iOS ve Android için hızlı, kullanıcı dostu uygulamalar.</small></span></a></div>
    </div>
    <a href="projelerimiz">Projeler</a>
    <a href="referanslar">Referanslar</a>
    <a href="blog" aria-current="page">Blog</a>
    <a href="hakkimizda">Hakkımızda</a>
    <a href="iletisim">İletişim</a>
  </nav>
  <div class="head-actions">
    <div class="lang-dd" translate="no">
      <button type="button" class="icon-btn lang-btn" aria-haspopup="true" aria-expanded="false" aria-label="Dil seçin"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M3 12h18M12 3a14 14 0 0 1 0 18M12 3a14 14 0 0 0 0 18"/></svg><span data-lang-cur>TR</span></button>
      <div class="lang-menu"><a href="mobil-uygulama-gelistirme-maliyeti" hreflang="tr" lang="tr" data-lang="tr" aria-current="true"><b>TR</b><span>Türkçe</span></a><a href="en/mobil-uygulama-gelistirme-maliyeti" hreflang="en" lang="en" data-lang="en"><b>EN</b><span>English</span></a><a href="de/mobil-uygulama-gelistirme-maliyeti" hreflang="de" lang="de" data-lang="de"><b>DE</b><span>Deutsch</span></a><a href="ar/mobil-uygulama-gelistirme-maliyeti" hreflang="ar" lang="ar" data-lang="ar"><b>AR</b><span>العربية</span></a><a href="zh/mobil-uygulama-gelistirme-maliyeti" hreflang="zh" lang="zh" data-lang="zh"><b>ZH</b><span>中文</span></a><a href="ru/mobil-uygulama-gelistirme-maliyeti" hreflang="ru" lang="ru" data-lang="ru"><b>RU</b><span>Русский</span></a></div>
    </div>
    <button type="button" class="icon-btn theme-btn" aria-label="Gece / gündüz teması" title="Gece / gündüz teması"><svg class="i-sun" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" aria-hidden="true"><circle cx="12" cy="12" r="4"/><path d="M12 2v2M12 20v2M4.9 4.9l1.4 1.4M17.7 17.7l1.4 1.4M2 12h2M20 12h2M4.9 19.1l1.4-1.4M17.7 6.3l1.4-1.4"/></svg><svg class="i-moon" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 14.5A8 8 0 0 1 9.5 4a8 8 0 1 0 10.5 10.5z"/></svg></button>
    <a class="btn btn-primary btn-sm" href="iletisim">Teklif Al<svg class="ic ic-dir" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg></a>
    <button class="menu-btn" type="button" aria-label="Menüyü aç" data-label-open="Menüyü aç" data-label-close="Menüyü kapat" aria-expanded="false" aria-controls="mnav"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" aria-hidden="true"><path d="M4 7h16M4 12h16M4 17h16"/></svg></button>
  </div>
  
</header>
<nav class="mnav" id="mnav" aria-label="Mobil menü">
  <a href="./">Ana Sayfa</a>
  <div class="mnav-label">HİZMETLER</div>
  <a href="web-cozumleri"><svg class="ic" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="4" width="18" height="16" rx="2"/><path d="M3 9h18M8 14l-2 2 2 2M16 14l2 2-2 2"/></svg>Web Çözümleri</a><a href="masaustu-uygulamalar"><svg class="ic" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="2" y="4" width="20" height="13" rx="2"/><path d="M8 21h8M12 17v4"/></svg>Masaüstü Uygulamalar</a><a href="mobil-uygulamalar"><svg class="ic" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="6" y="2" width="12" height="20" rx="3"/><path d="M11 18h2"/></svg>Mobil Uygulamalar</a>
  <div class="mnav-label">KURUMSAL</div>
  <a href="projelerimiz">Projeler</a>
  <a href="referanslar">Referanslar</a>
  <a href="blog" aria-current="page">Blog</a>
  <a href="hakkimizda">Hakkımızda</a>
  <a href="iletisim">İletişim</a>
  <a class="btn btn-primary" href="iletisim">Teklif Al<svg class="ic ic-dir" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg></a>
</nav>
<main id="icerik">
<section class="page-hero" style="padding-bottom:48px">
  <div class="floor" aria-hidden="true"><div><div></div></div></div>
  <div class="wrap">
    <div class="crumbs"><a href="./">CYF TECH</a><span>/</span><a href="blog">BLOG</a><span>/</span><span>MOBİL UYGULAMA</span></div>
    <h1 class="h1" style="max-width:900px">Mobil uygulama geliştirme maliyeti 2026: fiyatı belirleyen 8 kalem.</h1>
    <div class="bi-meta"><div class="bi-tag"><svg class="ic" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 12V4a1 1 0 0 1 1-1h8l9 9-9 9-9-9z"/><circle cx="8" cy="8" r="1.5"/></svg>Mobil Uygulama</div><div><svg class="ic" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="5" width="18" height="16" rx="2"/><path d="M3 10h18M8 3v4M16 3v4"/></svg><time datetime="2026-11-11">11 Kasım 2026</time></div><div><svg class="ic" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg>8 dk okuma</div></div>
  </div>
</section>

<section class="section-tight" style="padding-top:0">
  <div class="wrap bi-grid">
    <article class="article">
      <div class="article-img"><img src="assets/img/blog/mobil-uygulama-gelistirme-maliyeti.webp" alt=""></div>
      <p class="bi-lead">“Bir uygulama yaptırmak ne kadar tutar?” sorusu, “bir ev yaptırmak ne kadar tutar?” sorusuna benzer: cevap metrekareye, malzemeye ve kaç kat olacağına bağlıdır. <b>Mobil uygulama geliştirme maliyeti</b> de birkaç temel karardan doğar ve bu kararları önceden bilmek bütçenizi korur.</p>
      <p>Bu yazıda bir mobil uygulamanın fiyatını oluşturan kalemleri tek tek açıyoruz: kapsam ve özellikler, iOS ve Android platform tercihi, arka uç (backend), tasarım, entegrasyonlar, test, mağaza ücretleri ve yayın sonrası bakım. Sonunda kabaca maliyet aralıklarını ve bütçeyi akıllıca kullanmak için önerilerimizi bulacaksınız.</p>
      <p>Bir not: Aşağıdaki TL tutarları, 2026 Türkiye koşullarında yaklaşık ve yol gösterici aralıklardır; kesin fiyat ancak özellik listesi netleştiğinde verilebilir.</p>
      <h2 id="kapsam" class="bi-h2" data-n="01">Maliyetin ana belirleyicisi: kapsam ve özellik listesi</h2>
      <p>Bir uygulamanın fiyatını en çok etkileyen şey, ekran sayısından çok <b>iş kurallarının karmaşıklığıdır</b>. Beş ekranlı bir uygulama, arkasında anlık senkronizasyon, ödeme ve rol bazlı yetkilendirme varsa, yirmi ekranlı basit bir katalog uygulamasından daha pahalı olabilir.</p>
      <p>Bütçeyi büyüten tipik özellikler şunlardır:</p>
      <ul class="bi-list">
        <li><svg class="ic" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12l5 5 9-10"/></svg><span><b>Kullanıcı hesabı ve roller:</b> giriş, şifre sıfırlama, sosyal giriş, farklı yetkilere sahip kullanıcı tipleri.</span></li>
        <li><svg class="ic" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12l5 5 9-10"/></svg><span><b>Ödeme:</b> uygulama içi satın alma, abonelik veya sanal POS entegrasyonu.</span></li>
        <li><svg class="ic" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12l5 5 9-10"/></svg><span><b>Anlık özellikler:</b> mesajlaşma, canlı konum, anlık bildirim, çok cihaz arasında eşzamanlı veri.</span></li>
        <li><svg class="ic" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12l5 5 9-10"/></svg><span><b>Donanım kullanımı:</b> kamera, QR/barkod okuma, Bluetooth, NFC, arka planda konum.</span></li>
        <li><svg class="ic" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12l5 5 9-10"/></svg><span><b>Çevrimdışı çalışma:</b> internet yokken veri girip bağlantı gelince eşitlemek.</span></li>
        <li><svg class="ic" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12l5 5 9-10"/></svg><span><b>Yönetim paneli:</b> içeriği, kullanıcıları ve raporları yönetmek için web tabanlı bir panel.</span></li>
      </ul>
      <div class="bi-note"><svg class="ic" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M13 2L4 14h7l-1 8 9-12h-7l1-8z"/></svg><div><b>Kısa ipucu:</b> Teklif istemeden önce özellikleri “olmazsa olmaz”, “olsa iyi olur” ve “sonra” diye üç sütuna ayırın. İlk sürümü yalnızca birinci sütunla çıkarmak (MVP), maliyeti ciddi ölçüde düşürür ve gerçek kullanıcı geri bildirimini erken getirir.</div></div>
      <h2 id="platform" class="bi-h2" data-n="02">Platform seçimi: iOS, Android veya ikisi birden</h2>
      <p>Türkiye’de mobil kullanıcıların yaklaşık dörtte üçü Android, dörtte biri iOS kullanıyor (Statcounter, 2026). Ancak kitlenize göre bu oran değişir; örneğin bazı premium hizmetlerde iOS kullanıcılarının payı ve harcama eğilimi daha yüksektir. Çoğu işletme için doğru cevap iki platformda birden yayında olmaktır.</p>
      <p>Burada maliyeti belirleyen asıl karar teknolojidir:</p>
      <table>
        <thead><tr><th>Yaklaşım</th><th>Maliyete etkisi</th><th>Ne zaman mantıklı?</th></tr></thead>
        <tbody>
          <tr><td>Native (Swift + Kotlin)</td><td>İki ayrı kod tabanı; en yüksek maliyet</td><td>Yoğun donanım kullanımı, en üst düzey performans</td></tr>
          <tr><td>Cross-platform (Flutter, React Native)</td><td>Tek kod tabanı; genellikle belirgin tasarruf</td><td>İş uygulamaları, e-ticaret, rezervasyon, çoğu KOBİ projesi</td></tr>
          <tr><td>PWA (web tabanlı uygulama)</td><td>En düşük maliyet; mağaza ve bazı cihaz özellikleri kısıtlı</td><td>Basit, içerik ağırlıklı ihtiyaçlar</td></tr>
        </tbody>
      </table>
      <p>Bu kararın ayrıntılarını <a href="native-mi-cross-platform-mu">native mi cross-platform mu yazımızda</a> karşılaştırdık.</p>
      <h2 id="backend" class="bi-h2" data-n="03">Görünmeyen maliyet: backend, API ve yönetim paneli</h2>
      <p>Uygulama müşterilerin gördüğü yüzdür; asıl iş çoğu zaman arka planda döner. Kullanıcı verilerini saklayan veritabanı, uygulamayla konuşan API, bildirim altyapısı ve işletmenin kullanacağı yönetim paneli, toplam bütçenin önemli bir kısmını oluşturabilir.</p>
      <p>Burada iki yol vardır:</p>
      <ul class="bi-list">
        <li><svg class="ic" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12l5 5 9-10"/></svg><span><b>Hazır servisler (BaaS):</b> Firebase gibi platformlar kimlik doğrulama, veritabanı ve bildirim gibi hazır yapı taşları sunar. Başlangıçta hızlı ve ucuzdur, ancak kullanıcı sayısı arttıkça aylık maliyet yükselebilir ve verilerin yurt dışında işlenmesi KVKK açısından ayrıca değerlendirilmelidir.</span></li>
        <li><svg class="ic" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12l5 5 9-10"/></svg><span><b>Özel backend:</b> İş kurallarınıza özel, kendi sunucunuzda çalışan bir altyapı. İlk yatırım daha yüksektir; ancak kontrol, ölçeklenme ve mevcut sistemlerinizle (ERP, muhasebe, CRM) entegrasyon kolaylaşır.</span></li>
      </ul>
      <p>Mevcut bir web siteniz veya yazılımınız varsa, aynı backend’i hem web hem mobil için kullanmak toplam maliyeti düşürür. Kendi ürünümüz KATSİS’te web paneli, iOS / Android ve Windows uygulamaları aynı altyapıyı paylaşır; bu sayede bir özellik bir kez yazılıp her yerde kullanılabilir. Ayrıntılar <a href="projelerimiz">projelerimiz sayfasında</a>.</p>
      <h2 id="tasarim" class="bi-h2" data-n="04">UI/UX tasarımı, test ve kalite güvencesi</h2>
      <p>İyi bir mobil uygulama tasarımı yalnızca güzel ekranlar değildir: kullanıcı akışları, boş durumlar, hata mesajları, farklı ekran boyutları ve erişilebilirlik de tasarımın parçasıdır. Hazır bir arayüz kiti kullanmak maliyeti düşürür; markaya özel animasyonlu bir tasarım ise artırır.</p>
      <p>Test kalemi çoğu teklifte göz ardı edilir, oysa uygulamanın mağazada düşük puan alıp almayacağını belirler. Farklı Android üreticileri, eski iOS sürümleri, zayıf internet bağlantısı ve yarıda kalan ödeme senaryoları test edilmelidir. Teklif alırken test sürecinin nasıl yürütüleceğini ve kaç cihazda deneneceğini mutlaka sorun.</p>
      <h3>Fiyatın içinde kimin emeği var?</h3>
      <p>Bir mobil uygulama projesinde genellikle bir proje yöneticisi, bir UI/UX tasarımcısı, bir veya iki mobil geliştirici, bir backend geliştirici ve test uzmanı çalışır. Teklifteki rakam, kabaca bu ekibin projeye ayıracağı toplam saatin karşılığıdır. Bu yüzden “şu uygulamanın aynısı” istemek tek başına fiyat vermeye yetmez; asıl soru, o uygulamanın hangi parçalarının sizin için gerçekten gerekli olduğudur. Freelancer ile çalışmak saat ücretini düşürebilir, ancak tasarım, backend ve test gibi uzmanlıkların tek kişide toplanması proje riskini artırır.</p>
      <blockquote><div class="bi-q"><svg class="ic" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M9 7H5a1 1 0 0 0-1 1v4a1 1 0 0 0 1 1h3v1a3 3 0 0 1-3 3M19 7h-4a1 1 0 0 0-1 1v4a1 1 0 0 0 1 1h3v1a3 3 0 0 1-3 3"/></svg></div>En pahalı uygulama, yayına çıktıktan sonra baştan yazılmak zorunda kalan uygulamadır.</blockquote>
      <h2 id="magaza" class="bi-h2" data-n="05">App Store ve Google Play ücretleri ve komisyonlar</h2>
      <p>Geliştirme maliyetinin dışında, uygulamayı mağazalarda yayınlamanın da resmi ücretleri vardır:</p>
      <ul class="bi-list">
        <li><svg class="ic" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12l5 5 9-10"/></svg><span><b>Apple Developer Program:</b> üyelik yılı başına 99 ABD doları (bölgeye göre yerel para biriminde gösterilir). Şirket adına hesap açmak için D-U-N-S numarası gerekir.</span></li>
        <li><svg class="ic" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12l5 5 9-10"/></svg><span><b>Google Play Console:</b> tek seferlik 25 ABD doları kayıt ücreti. 13 Kasım 2023’ten sonra açılan kişisel geliştirici hesaplarında, yayına almadan önce en az 12 test kullanıcısıyla 14 gün kesintisiz kapalı test yapma şartı vardır; kurumsal hesap açmak bu adımı ortadan kaldırır.</span></li>
        <li><svg class="ic" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12l5 5 9-10"/></svg><span><b>Komisyonlar:</b> Uygulama içinde dijital içerik veya abonelik satıyorsanız mağazalar komisyon alır. Apple’ın Small Business Program’ı ve Google Play, yıllık 1 milyon doların altındaki gelirlerde %15 oranı uygular; üzerindeki gelirde standart oran %30’dur. Fiziksel ürün ve hizmet satışlarında (örneğin e-ticaret, yemek siparişi) bu komisyon uygulanmaz.</span></li>
      </ul>
      <div class="bi-note"><svg class="ic" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 3l8 3v6c0 4.5-3.4 8.3-8 9-4.6-.7-8-4.5-8-9V6l8-3z"/><path d="M9 12l2 2 4-4"/></svg><div><b>Dikkat:</b> Geliştirici hesaplarını mutlaka kendi şirketiniz adına açtırın. Ajansın hesabında yayınlanan bir uygulamayı sonradan devralmak zaman alır ve bazen kullanıcı yorumlarınızı kaybetmenize neden olur.</div></div>
      <h2 id="bakim" class="bi-h2" data-n="06">Yayın sonrası: bakım, sunucu ve güncelleme maliyeti</h2>
      <p>Uygulama yayına çıktığında bütçe bitmez. Apple ve Google her yıl yeni işletim sistemi sürümleri çıkarır, mağaza kuralları ve minimum SDK gereksinimleri değişir. Güncellenmeyen bir uygulama birkaç yıl içinde çökmeye başlayabilir ya da mağazadan kaldırılabilir.</p>
      <p>Yıllık bütçede şu kalemleri planlayın:</p>
      <ul class="bi-list">
        <li><svg class="ic" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12l5 5 9-10"/></svg><span><b>Sunucu ve servisler:</b> hosting, veritabanı, bildirim, SMS ve e-posta servisleri, harita API’leri.</span></li>
        <li><svg class="ic" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12l5 5 9-10"/></svg><span><b>Teknik bakım:</b> işletim sistemi uyumluluğu, kütüphane güncellemeleri, güvenlik yamaları, hata düzeltmeleri.</span></li>
        <li><svg class="ic" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12l5 5 9-10"/></svg><span><b>Yeni özellikler:</b> kullanıcı geri bildirimine göre geliştirmeler.</span></li>
        <li><svg class="ic" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12l5 5 9-10"/></svg><span><b>Mağaza yenilemeleri:</b> Apple’ın yıllık üyelik ücreti.</span></li>
      </ul>
      <p>Sektörde yaygın bir pratik kural, yıllık bakım için ilk geliştirme bedelinin yaklaşık %15–20’si kadar bütçe ayırmaktır. Bu oran uygulamanın karmaşıklığına ve ne kadar hızlı yeni özellik eklemek istediğinize göre değişir.</p>
      <h2 id="fiyat" class="bi-h2" data-n="07">Mobil uygulama fiyatları: 2026 için yaklaşık aralıklar</h2>
      <p>Aşağıdaki aralıklar, iki platformda cross-platform geliştirme, temel bir yönetim paneli ve yayın desteği varsayımıyla verilmiştir. Yaklaşık, 2026 itibarıyla Türkiye koşullarına göredir ve ekibin deneyimi, tasarım düzeyi ve entegrasyonlara göre değişir.</p>
      <table>
        <thead><tr><th>Uygulama tipi</th><th>Örnek</th><th>Yaklaşık bütçe</th><th>Süre</th></tr></thead>
        <tbody>
          <tr><td>Basit / MVP</td><td>Katalog, randevu talebi, bilgi uygulaması</td><td>250 bin – 600 bin TL</td><td>2–3 ay</td></tr>
          <tr><td>Orta</td><td>Üyelik, ödeme, bildirim, panel ve raporlar</td><td>600 bin – 1,5 milyon TL</td><td>3–6 ay</td></tr>
          <tr><td>Karmaşık</td><td>Anlık senkron, çok rollü yapı, ERP entegrasyonu, pazaryeri</td><td>1,5 milyon TL ve üzeri</td><td>6 ay ve üzeri</td></tr>
        </tbody>
      </table>
      <p>Çok düşük teklifler genellikle hazır şablonların az değiştirilmiş hâlidir; backend, test ve kaynak kod teslimi gibi kalemler teklifte yer almıyor olabilir. Teklifleri karşılaştırırken toplam rakamdan çok kapsamın aynı olup olmadığına bakın. Web sitesi bütçesi için de benzer bir döküm arıyorsanız <a href="web-sitesi-fiyatlari">web sitesi fiyatları yazımıza</a> göz atabilirsiniz.</p>
      <h2 id="tasarruf" class="bi-h2" data-n="08">Mobil uygulama maliyetini düşürmenin 6 akıllı yolu</h2>
      <p>Maliyeti düşürmek, kaliteden ödün vermek anlamına gelmek zorunda değil. Bütçenin büyük kısmı belirsizlikten ve sonradan değişen kararlardan kaybolur. Projelerde gördüğümüz en etkili tasarruf yöntemleri şunlar:</p>
      <ul class="bi-list">
        <li><svg class="ic" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12l5 5 9-10"/></svg><span><b>1. MVP ile başlayın:</b> Uygulamanın tek bir ana işi en iyi şekilde yapmasını sağlayın. Gerçek kullanıcı verisi gelmeden yapılan özelliklerin önemli bir kısmı hiç kullanılmaz.</span></li>
        <li><svg class="ic" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12l5 5 9-10"/></svg><span><b>2. Tek kod tabanı tercih edin:</b> Ürününüz yoğun donanım kullanımı gerektirmiyorsa cross-platform geliştirme iki platformu tek ekiple çıkarmanızı sağlar.</span></li>
        <li><svg class="ic" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12l5 5 9-10"/></svg><span><b>3. Mevcut altyapıyı yeniden kullanın:</b> Web sitenizin veya iç yazılımınızın API’si varsa, mobil uygulamayı aynı altyapıya bağlamak sıfırdan backend yazmaktan çok daha ucuzdur.</span></li>
        <li><svg class="ic" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12l5 5 9-10"/></svg><span><b>4. Kapsamı yazılı hâle getirin:</b> Ekran listesi, kullanıcı rolleri ve örnek akışlar içeren birkaç sayfalık bir doküman, hem teklifleri karşılaştırılabilir kılar hem de proje ortasındaki “bu da olsun” taleplerini azaltır.</span></li>
        <li><svg class="ic" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12l5 5 9-10"/></svg><span><b>5. Hazır servisleri akıllıca seçin:</b> Harita, ödeme, SMS ve bildirim gibi işler için olgun servisler kullanmak geliştirme süresini kısaltır; ancak kullanıcı sayısı arttığında oluşacak aylık maliyeti de baştan hesaplayın.</span></li>
        <li><svg class="ic" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12l5 5 9-10"/></svg><span><b>6. Aşamalı ödeme ve teslim planı yapın:</b> Tasarım, ilk test sürümü, mağaza yayını gibi kilometre taşlarına bağlı ödemeler, ilerlemeyi görmenizi ve gerektiğinde yön değiştirmenizi kolaylaştırır.</span></li>
      </ul>
      <p>Son olarak, teklifte <b>kaynak kodun ve fikri hakların</b> kime ait olacağını mutlaka yazdırın. Kaynak kodu size teslim edilmeyen bir uygulama, ileride başka bir ekiple geliştirmek istediğinizde sıfırdan yazılmak zorunda kalabilir ve bu, bütçenin en büyük gizli riskidir.</p>
      <div class="bi-check">
        <div class="eyebrow">// TEKLİF ALMADAN ÖNCE KONTROL LİSTESİ</div>
        <ul class="bi-list"><li><svg class="ic" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12l5 5 9-10"/></svg><span>Özellikler “olmazsa olmaz / sonra” diye ayrıldı mı?</span></li><li><svg class="ic" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12l5 5 9-10"/></svg><span>Hedef platformlar ve teknoloji (native / cross-platform) belli mi?</span></li><li><svg class="ic" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12l5 5 9-10"/></svg><span>Backend ve yönetim paneli teklife dahil mi?</span></li><li><svg class="ic" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12l5 5 9-10"/></svg><span>Test süreci ve kapsamı yazılı mı?</span></li><li><svg class="ic" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12l5 5 9-10"/></svg><span>Geliştirici hesapları şirket adına mı açılacak?</span></li><li><svg class="ic" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12l5 5 9-10"/></svg><span>Kaynak kod ve fikri haklar kime ait olacak?</span></li><li><svg class="ic" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12l5 5 9-10"/></svg><span>Yayın sonrası bakım ve sunucu maliyetleri planlandı mı?</span></li></ul>
      </div>
      <h2 id="sss" class="bi-h2" data-n="09">Sık sorulan sorular</h2>
      <div class="bi-faq"><details class="bi-faq-i"><summary>Bir mobil uygulama yaptırmak ne kadar sürer?</summary><p>Basit bir MVP genellikle 2–3 ayda, ödeme ve panel içeren orta ölçekli bir uygulama 3–6 ayda tamamlanır. Karmaşık entegrasyonlar ve çok rollü yapılar bu süreyi uzatır. İçeriklerin ve onay süreçlerinin zamanında ilerlemesi de takvimi doğrudan etkiler.</p></details><details class="bi-faq-i"><summary>App Store ve Google Play’de uygulama yayınlamak ücretli mi?</summary><p>Evet. Apple Developer Program üyelik yılı başına 99 ABD dolarıdır. Google Play Console için ise tek seferlik 25 ABD doları kayıt ücreti ödenir. Uygulama içinde dijital içerik satışı varsa ayrıca komisyon uygulanır.</p></details><details class="bi-faq-i"><summary>Hem iOS hem Android uygulama yaptırmak iki kat mı pahalı?</summary><p>Native geliştirmede iki ayrı kod tabanı yazıldığı için maliyet ikiye yaklaşabilir. Flutter veya React Native gibi cross-platform teknolojilerde tek kod tabanı kullanıldığından, iki platform genellikle tek platformun iki katından belirgin şekilde daha düşük maliyetle çıkar.</p></details><details class="bi-faq-i"><summary>Uygulamanın yıllık bakım maliyeti ne kadardır?</summary><p>Sektörde yaygın pratik kural, ilk geliştirme bedelinin yaklaşık yüzde 15–20’sinin yıllık bakım ve küçük geliştirmeler için ayrılmasıdır. Buna sunucu, SMS ve bildirim gibi servislerin aylık ücretleri ile Apple’ın yıllık üyelik bedeli eklenir.</p></details><details class="bi-faq-i"><summary>Ücretsiz uygulama yapma araçları işe yarar mı?</summary><p>Kodsuz araçlar fikir doğrulamak veya basit iç kullanım uygulamaları için işe yarayabilir. Ancak özel iş kuralları, entegrasyonlar, performans ve ölçeklenme gerektiğinde sınırlara hızla ulaşılır ve platforma bağımlılık oluşur.</p></details></div>
      <h2 id="sonuc">Son söz</h2>
      <p>Mobil uygulama geliştirme maliyeti tek bir rakam değil, verdiğiniz kararların toplamıdır: neyi ilk sürüme alacağınız, hangi teknolojiyi seçeceğiniz, backend’i nasıl kuracağınız ve yayından sonra uygulamaya nasıl bakacağınız. Bu kararları baştan netleştirmek, hem bütçe sürprizlerini önler hem de uygulamanın gerçekten kullanılmasını sağlar. CYF Tech olarak iOS ve Android için <a href="mobil-uygulamalar">mobil uygulama geliştirme hizmetimizde</a> önce kapsamı sizinle birlikte netleştiriyor, ardından şeffaf bir teklif sunuyoruz. Fikrinizi konuşmak için <a href="iletisim">bize yazın</a>.</p>
      <div class="bi-src"><div class="eyebrow">// KAYNAKLAR</div><ol><li><a href="https://developer.apple.com/programs/enroll/" target="_blank" rel="noopener nofollow">Apple — Developer Program kayıt ve ücret</a></li><li><a href="https://developer.apple.com/app-store/small-business-program/" target="_blank" rel="noopener nofollow">Apple — App Store Small Business Program</a></li><li><a href="https://support.google.com/googleplay/android-developer/answer/6112435?hl=tr" target="_blank" rel="noopener nofollow">Google Play Console Yardım — Geliştirici hesabı kaydı</a></li><li><a href="https://support.google.com/googleplay/android-developer/answer/14151465?hl=tr" target="_blank" rel="noopener nofollow">Google Play Console Yardım — Kişisel hesaplar için test şartları</a></li><li><a href="https://support.google.com/googleplay/android-developer/answer/112622?hl=tr" target="_blank" rel="noopener nofollow">Google Play Console Yardım — Hizmet ücretleri</a></li><li><a href="https://gs.statcounter.com/os-market-share/mobile/turkey" target="_blank" rel="noopener nofollow">Statcounter — Türkiye mobil işletim sistemi payları</a></li></ol></div>
      <div class="bi-foot">
        <a class="bi-back" href="blog"><svg class="ic" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M19 12H5M11 6l-6 6 6 6"/></svg>Tüm yazılar</a>
        <div class="bi-share"><div class="bi-share-l"><svg class="ic" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="18" cy="5" r="3"/><circle cx="6" cy="12" r="3"/><circle cx="18" cy="19" r="3"/><path d="M8.6 13.5l6.8 4M15.4 6.5l-6.8 4"/></svg>Paylaş</div><a class="bi-share-btn" data-share="wa" href="#" target="_blank" rel="noopener" aria-label="WhatsApp ile paylaş" title="WhatsApp ile paylaş"><svg width="18" height="18" viewBox="0 0 640 640" fill="currentColor" aria-hidden="true"><path d="M476.9 161.1C435 119.1 379.2 96 319.9 96C197.5 96 97.9 195.6 97.9 318C97.9 357.1 108.1 395.3 127.5 429L96 544L213.7 513.1C246.1 530.8 282.6 540.1 319.8 540.1L319.9 540.1C442.2 540.1 544 440.5 544 318.1C544 258.8 518.8 203.1 476.9 161.1zM319.9 502.7C286.7 502.7 254.2 493.8 225.9 477L219.2 473L149.4 491.3L168 423.2L163.6 416.2C145.1 386.8 135.4 352.9 135.4 318C135.4 216.3 218.2 133.5 320 133.5C369.3 133.5 415.6 152.7 450.4 187.6C485.2 222.5 506.6 268.8 506.5 318.1C506.5 419.9 421.6 502.7 319.9 502.7zM421.1 364.5C415.6 361.7 388.3 348.3 383.2 346.5C378.1 344.6 374.4 343.7 370.7 349.3C367 354.9 356.4 367.3 353.1 371.1C349.9 374.8 346.6 375.3 341.1 372.5C308.5 356.2 287.1 343.4 265.6 306.5C259.9 296.7 271.3 297.4 281.9 276.2C283.7 272.5 282.8 269.3 281.4 266.5C280 263.7 268.9 236.4 264.3 225.3C259.8 214.5 255.2 216 251.8 215.8C248.6 215.6 244.9 215.6 241.2 215.6C237.5 215.6 231.5 217 226.4 222.5C221.3 228.1 207 241.5 207 268.8C207 296.1 226.9 322.5 229.6 326.2C232.4 329.9 268.7 385.9 324.4 410C359.6 425.2 373.4 426.5 391 423.9C401.7 422.3 423.8 410.5 428.4 397.5C433 384.5 433 373.4 431.6 371.1C430.3 368.6 426.6 367.2 421.1 364.5z"/></svg></a><a class="bi-share-btn" data-share="li" href="#" target="_blank" rel="noopener" aria-label="LinkedIn’de paylaş" title="LinkedIn’de paylaş"><svg class="ic" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="3" width="18" height="18" rx="3"/><path d="M8 10v7M8 7v.01M12 17v-4a2 2 0 0 1 4 0v4M12 10v7"/></svg></a><a class="bi-share-btn" data-share="x" href="#" target="_blank" rel="noopener" aria-label="X’te paylaş" title="X’te paylaş"><svg class="ic" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 4l16 16M20 4L4 20"/></svg></a><a class="bi-share-btn" data-share="mail" href="#" target="_blank" rel="noopener" aria-label="E-posta ile gönder" title="E-posta ile gönder"><svg class="ic" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="M3 7l9 6 9-6"/></svg></a></div>
      </div>
    </article>
    <aside class="bi-aside">
      <nav class="bi-box" aria-label="İçindekiler">
        <div class="eyebrow">// BU YAZIDA</div>
        <ol class="bi-toc"><li><a href="#kapsam" data-n="01">Kapsam ve özellikler</a></li><li><a href="#platform" data-n="02">iOS, Android ya da ikisi</a></li><li><a href="#backend" data-n="03">Backend ve panel</a></li><li><a href="#tasarim" data-n="04">Tasarım ve test</a></li><li><a href="#magaza" data-n="05">Mağaza ücretleri</a></li><li><a href="#bakim" data-n="06">Bakım giderleri</a></li><li><a href="#fiyat" data-n="07">Yaklaşık fiyat aralıkları</a></li><li><a href="#tasarruf" data-n="08">Bütçeyi doğru kullanmak</a></li><li><a href="#sss" data-n="09">Sık sorulan sorular</a></li></ol>
      </nav>
      <div class="bi-box">
        <div class="eyebrow">// DİĞER YAZILAR</div>
        <ul class="bi-others"><li><a href="native-mi-cross-platform-mu"><span class="bi-oic"><svg class="ic" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="6" y="2" width="12" height="20" rx="3"/><path d="M11 18h2"/></svg></span><div><span class="d">2 Ekim 2026</span><b>Native mi Cross-Platform mu? Flutter ve React Native Karşılaştırması</b><span class="bi-read">8 dk okuma</span></div></a></li><li><a href="kurumsal-web-sitesi-rehberi"><span class="bi-oic"><svg class="ic" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 20h4L19 9l-4-4L4 16v4z"/><path d="M13 7l4 4"/></svg></span><div><span class="d">2 Aralık 2026</span><b>Kurumsal Web Sitesi Yaptırmadan Önce Bilmeniz Gereken 7 Şey</b><span class="bi-read">6 dk okuma</span></div></a></li><li><a href="web-sitesi-fiyatlari"><span class="bi-oic"><svg class="ic" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 20h4L19 9l-4-4L4 16v4z"/><path d="M13 7l4 4"/></svg></span><div><span class="d">28 Kasım 2026</span><b>Web Sitesi Fiyatları 2026: Maliyeti Belirleyen 9 Faktör</b><span class="bi-read">10 dk okuma</span></div></a></li><li><a href="seo-nedir"><span class="bi-oic"><svg class="ic" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="M20 20l-4-4"/></svg></span><div><span class="d">22 Kasım 2026</span><b>SEO Nedir? 2026 İçin Sade ve Uygulanabilir Başlangıç Rehberi</b><span class="bi-read">8 dk okuma</span></div></a></li><li><a href="e-ticaret-sitesi-kurma-rehberi"><span class="bi-oic"><svg class="ic" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 9l2-5h14l2 5M3 9h18v2a3 3 0 0 1-6 0 3 3 0 0 1-6 0 3 3 0 0 1-6 0V9zM5 13v8h14v-8M10 21v-5h4v5"/></svg></span><div><span class="d">17 Kasım 2026</span><b>E-Ticaret Sitesi Kurma Rehberi 2026: Adım Adım Yol Haritası</b><span class="bi-read">10 dk okuma</span></div></a></li></ul>
      </div>
      <a class="bi-box bi-cta" href="iletisim"><b>Projenizi konuşalım.</b><span>Aklınızdaki fikri anlatın, size özel teklifimizi hazırlayalım.</span><div class="bi-go">Teklif Al<svg class="ic" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg></div></a>
    </aside>
  </div>
</section>

<section class="section cta-dark">
  <div class="bg-layer" aria-hidden="true"></div>
  <div class="wrap">
    <div class="cta reveal">
      <div style="position:relative">
        <div class="eyebrow">// HAYDİ BAŞLAYALIM</div>
        <h2 class="h2">Projenizi birlikte hayata geçirelim.</h2>
        <p class="lead" style="margin-top:20px">Aklınızdaki projeyi anlatın, size özel teklifimizi hazırlayalım.</p>
        <div class="btn-row"><a class="btn btn-primary" href="iletisim">Teklif Al<svg class="ic ic-dir" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg></a><a class="btn" href="https://wa.me/905437911061" target="_blank" rel="noopener"><svg class="ic" width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 20l1.3-4A8 8 0 1 1 8 18.7L4 20z"/><path d="M9 8.5c0 3.5 3 6.5 6.5 6.5l1-1.6-2-1-1 1c-1-.5-2-1.5-2.5-2.5l1-1-1-2L9 8.5z"/></svg>WhatsApp'tan yazın</a></div>
      </div>
      <div class="contact-lines" style="position:relative">
        <a href="tel:+905437911061"><svg class="ic" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 3h4l2 5-2.5 1.5a11 11 0 0 0 6 6L16 13l5 2v4a2 2 0 0 1-2 2A16 16 0 0 1 3 5a2 2 0 0 1 2-2"/></svg><span class="k">tel</span>0543 791 10 61</a>
        <a href="mailto:info@cyftech.com.tr"><svg class="ic" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="M3 7l9 6 9-6"/></svg><span class="k">mail</span>info@cyftech.com.tr</a>
        <a href="https://maps.app.goo.gl/161gqpBeCkMonnv89" target="_blank" rel="noopener"><svg class="ic" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 21s-7-6.2-7-12a7 7 0 0 1 14 0c0 5.8-7 12-7 12z"/><circle cx="12" cy="9" r="2.5"/></svg><span class="k">adres</span>Şehzadeler / Manisa</a>
      </div>
    </div>
  </div>
</section>
</main>
<footer class="site-foot">
  <div class="wrap">
    <div class="foot-grid">
      <div>
        <a class="logo" href="./" aria-label="CYFTECH ana sayfa" translate="no"><span class="logo-word">CYF<span>TECH</span></span></a>
        <p>Dijitalin güvenilir noktası. Web tasarım, yazılım geliştirme ve dijital çözümler.</p>
      </div>
      <div>
        <h2>HIZLI MENÜ</h2>
        <ul><li><a href="./">Ana Sayfa</a></li><li><a href="projelerimiz">Projeler</a></li><li><a href="referanslar">Referanslar</a></li><li><a href="blog">Blog</a></li><li><a href="hakkimizda">Hakkımızda</a></li><li><a href="iletisim">İletişim</a></li></ul>
      </div>
      <div>
        <h2>HİZMETLER</h2>
        <ul><li><a href="web-cozumleri"><svg class="ic" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="4" width="18" height="16" rx="2"/><path d="M3 9h18M8 14l-2 2 2 2M16 14l2 2-2 2"/></svg>Web Çözümleri</a></li><li><a href="masaustu-uygulamalar"><svg class="ic" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="2" y="4" width="20" height="13" rx="2"/><path d="M8 21h8M12 17v4"/></svg>Masaüstü Uygulamalar</a></li><li><a href="mobil-uygulamalar"><svg class="ic" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="6" y="2" width="12" height="20" rx="3"/><path d="M11 18h2"/></svg>Mobil Uygulamalar</a></li></ul>
      </div>
      <div>
        <h2>İLETİŞİM</h2>
        <ul><li><a href="tel:+905437911061"><svg class="ic" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 3h4l2 5-2.5 1.5a11 11 0 0 0 6 6L16 13l5 2v4a2 2 0 0 1-2 2A16 16 0 0 1 3 5a2 2 0 0 1 2-2"/></svg>0543 791 10 61</a></li><li><a href="mailto:info@cyftech.com.tr"><svg class="ic" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="M3 7l9 6 9-6"/></svg>info@cyftech.com.tr</a></li><li><a href="https://wa.me/905437911061" target="_blank" rel="noopener"><svg class="ic" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 20l1.3-4A8 8 0 1 1 8 18.7L4 20z"/><path d="M9 8.5c0 3.5 3 6.5 6.5 6.5l1-1.6-2-1-1 1c-1-.5-2-1.5-2.5-2.5l1-1-1-2L9 8.5z"/></svg>WhatsApp</a></li><li><a href="https://www.google.com/maps/search/?api=1&query=H%C3%BCrriyet+Mahallesi+Sevda+Sokak+No:23+Kat:4+Daire:8,+Kartal,+%C4%B0stanbul" target="_blank" rel="noopener"><svg class="ic" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 21s-7-6.2-7-12a7 7 0 0 1 14 0c0 5.8-7 12-7 12z"/><circle cx="12" cy="9" r="2.5"/></svg>Kartal / İstanbul</a></li></ul>
      </div>
    </div>
    <div class="foot-bottom">
      <span>© 2026 CYF Tech — Dijitalin güvenilir noktası.</span>
      <span>Tüm hakları saklıdır.</span>
    </div>
  </div>
</footer>
<a class="wa-fab" href="https://wa.me/905437911061" target="_blank" rel="noopener" aria-label="WhatsApp ile yazın"><svg width="24" height="24" viewBox="0 0 640 640" fill="currentColor" aria-hidden="true"><path d="M476.9 161.1C435 119.1 379.2 96 319.9 96C197.5 96 97.9 195.6 97.9 318C97.9 357.1 108.1 395.3 127.5 429L96 544L213.7 513.1C246.1 530.8 282.6 540.1 319.8 540.1L319.9 540.1C442.2 540.1 544 440.5 544 318.1C544 258.8 518.8 203.1 476.9 161.1zM319.9 502.7C286.7 502.7 254.2 493.8 225.9 477L219.2 473L149.4 491.3L168 423.2L163.6 416.2C145.1 386.8 135.4 352.9 135.4 318C135.4 216.3 218.2 133.5 320 133.5C369.3 133.5 415.6 152.7 450.4 187.6C485.2 222.5 506.6 268.8 506.5 318.1C506.5 419.9 421.6 502.7 319.9 502.7zM421.1 364.5C415.6 361.7 388.3 348.3 383.2 346.5C378.1 344.6 374.4 343.7 370.7 349.3C367 354.9 356.4 367.3 353.1 371.1C349.9 374.8 346.6 375.3 341.1 372.5C308.5 356.2 287.1 343.4 265.6 306.5C259.9 296.7 271.3 297.4 281.9 276.2C283.7 272.5 282.8 269.3 281.4 266.5C280 263.7 268.9 236.4 264.3 225.3C259.8 214.5 255.2 216 251.8 215.8C248.6 215.6 244.9 215.6 241.2 215.6C237.5 215.6 231.5 217 226.4 222.5C221.3 228.1 207 241.5 207 268.8C207 296.1 226.9 322.5 229.6 326.2C232.4 329.9 268.7 385.9 324.4 410C359.6 425.2 373.4 426.5 391 423.9C401.7 422.3 423.8 410.5 428.4 397.5C433 384.5 433 373.4 431.6 371.1C430.3 368.6 426.6 367.2 421.1 364.5z"/></svg></a>
</body>
</html>
