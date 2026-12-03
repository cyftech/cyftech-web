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
<title>Referanslar — CYF Tech</title>
<meta name="description" content="CYF Tech referansları: KA Mühendislik, Zumer Gayrimenkul, MÜSİAD Gebze, Softrue, Sistem KYS, Eurolab ve daha fazlası. Sektörlere göre tüm projelerimiz.">
<meta name="theme-color" content="#040814">
<meta property="og:title" content="Referanslar — CYF Tech">
<meta property="og:description" content="CYF Tech referansları: KA Mühendislik, Zumer Gayrimenkul, MÜSİAD Gebze, Softrue, Sistem KYS, Eurolab ve daha fazlası. Sektörlere göre tüm projelerimiz.">
<meta property="og:type" content="website">
<meta property="og:url" content="https://cyftech.com.tr/referanslar">
<meta property="og:site_name" content="CYF Tech">
<meta property="og:locale" content="tr_TR">
<meta property="og:image" content="https://cyftech.com.tr/assets/img/og/cyftech.jpg">
<meta property="og:image:width" content="1200">
<meta property="og:image:height" content="630">
<meta name="twitter:card" content="summary_large_image">
<link rel="canonical" href="https://cyftech.com.tr/referanslar">
<link rel="icon" type="image/png" href="assets/img/logo/ico.png">
<script>try{var t=localStorage.getItem('cyf-theme')||(matchMedia('(prefers-color-scheme: light)').matches?'light':'dark');document.documentElement.setAttribute('data-theme',t);if(!sessionStorage.getItem('cyf-intro')&&!matchMedia('(prefers-reduced-motion: reduce)').matches)document.documentElement.classList.add('intro')}catch(e){}</script>
<link rel="preload" href="/assets/fonts/SpaceGrotesk-latin.woff2" as="font" type="font/woff2" crossorigin>
<link rel="preload" href="/assets/fonts/JetBrainsMono-latin.woff2" as="font" type="font/woff2" crossorigin>
<style>@font-face{font-family:'JetBrains Mono';font-style:normal;font-weight:400 700;font-display:swap;src:url(/assets/fonts/JetBrainsMono-cyrillic-ext.woff2) format('woff2');unicode-range:U+0460-052F, U+1C80-1C8A, U+20B4, U+2DE0-2DFF, U+A640-A69F, U+FE2E-FE2F}@font-face{font-family:'JetBrains Mono';font-style:normal;font-weight:400 700;font-display:swap;src:url(/assets/fonts/JetBrainsMono-cyrillic.woff2) format('woff2');unicode-range:U+0301, U+0400-045F, U+0490-0491, U+04B0-04B1, U+2116}@font-face{font-family:'JetBrains Mono';font-style:normal;font-weight:400 700;font-display:swap;src:url(/assets/fonts/JetBrainsMono-latin-ext.woff2) format('woff2');unicode-range:U+0100-02BA, U+02BD-02C5, U+02C7-02CC, U+02CE-02D7, U+02DD-02FF, U+0304, U+0308, U+0329, U+1D00-1DBF, U+1E00-1E9F, U+1EF2-1EFF, U+2020, U+20A0-20AB, U+20AD-20C4, U+2113, U+2C60-2C7F, U+A720-A7FF}@font-face{font-family:'JetBrains Mono';font-style:normal;font-weight:400 700;font-display:swap;src:url(/assets/fonts/JetBrainsMono-latin.woff2) format('woff2');unicode-range:U+0000-00FF, U+0131, U+0152-0153, U+02BB-02BC, U+02C6, U+02DA, U+02DC, U+0304, U+0308, U+0329, U+2000-206F, U+20AC, U+2122, U+2191, U+2193, U+2212, U+2215, U+FEFF, U+FFFD}@font-face{font-family:'Space Grotesk';font-style:normal;font-weight:400 700;font-display:swap;src:url(/assets/fonts/SpaceGrotesk-latin-ext.woff2) format('woff2');unicode-range:U+0100-02BA, U+02BD-02C5, U+02C7-02CC, U+02CE-02D7, U+02DD-02FF, U+0304, U+0308, U+0329, U+1D00-1DBF, U+1E00-1E9F, U+1EF2-1EFF, U+2020, U+20A0-20AB, U+20AD-20C4, U+2113, U+2C60-2C7F, U+A720-A7FF}@font-face{font-family:'Space Grotesk';font-style:normal;font-weight:400 700;font-display:swap;src:url(/assets/fonts/SpaceGrotesk-latin.woff2) format('woff2');unicode-range:U+0000-00FF, U+0131, U+0152-0153, U+02BB-02BC, U+02C6, U+02DA, U+02DC, U+0304, U+0308, U+0329, U+2000-206F, U+20AC, U+2122, U+2191, U+2193, U+2212, U+2215, U+FEFF, U+FFFD}</style>
<link rel="stylesheet" href="assets/css/site.css?v=20261203g">
<link rel="stylesheet" href="assets/css/referans-listesi.css?v=20261203g">
<link rel="stylesheet" href="assets/css/theme-light.css?v=20261203g">
<script src="assets/js/site.js?v=20261203g" defer></script>
<script src="assets/js/ambient.js?v=20261203g" defer></script>
<link rel="alternate" hreflang="tr" href="https://cyftech.com.tr/referanslar">
<link rel="alternate" hreflang="en" href="https://cyftech.com.tr/en/referanslar">
<link rel="alternate" hreflang="de" href="https://cyftech.com.tr/de/referanslar">
<link rel="alternate" hreflang="ar" href="https://cyftech.com.tr/ar/referanslar">
<link rel="alternate" hreflang="zh" href="https://cyftech.com.tr/zh/referanslar">
<link rel="alternate" hreflang="ru" href="https://cyftech.com.tr/ru/referanslar">
<link rel="alternate" hreflang="x-default" href="https://cyftech.com.tr/referanslar">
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
    <a href="referanslar" aria-current="page">Referanslar</a>
    <a href="blog">Blog</a>
    <a href="hakkimizda">Hakkımızda</a>
    <a href="iletisim">İletişim</a>
  </nav>
  <div class="head-actions">
    <div class="lang-dd" translate="no">
      <button type="button" class="icon-btn lang-btn" aria-haspopup="true" aria-expanded="false" aria-label="Dil seçin"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M3 12h18M12 3a14 14 0 0 1 0 18M12 3a14 14 0 0 0 0 18"/></svg><span data-lang-cur>TR</span></button>
      <div class="lang-menu"><a href="referanslar" hreflang="tr" lang="tr" data-lang="tr" aria-current="true"><b>TR</b><span>Türkçe</span></a><a href="en/referanslar" hreflang="en" lang="en" data-lang="en"><b>EN</b><span>English</span></a><a href="de/referanslar" hreflang="de" lang="de" data-lang="de"><b>DE</b><span>Deutsch</span></a><a href="ar/referanslar" hreflang="ar" lang="ar" data-lang="ar"><b>AR</b><span>العربية</span></a><a href="zh/referanslar" hreflang="zh" lang="zh" data-lang="zh"><b>ZH</b><span>中文</span></a><a href="ru/referanslar" hreflang="ru" lang="ru" data-lang="ru"><b>RU</b><span>Русский</span></a></div>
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
  <a href="referanslar" aria-current="page">Referanslar</a>
  <a href="blog">Blog</a>
  <a href="hakkimizda">Hakkımızda</a>
  <a href="iletisim">İletişim</a>
  <a class="btn btn-primary" href="iletisim">Teklif Al<svg class="ic ic-dir" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg></a>
</nav>
<main id="icerik">
<section class="page-hero">
  <div class="floor" aria-hidden="true"><div><div></div></div></div>
  <div class="wrap">
      <div class="hero-grid"><div><div class="crumbs"><a href="./">CYF TECH</a><span>/</span><span>REFERANSLAR</span></div>
      <div class="eyebrow">// CYF TECH · REFERANSLAR</div>
      <h1 class="h1">Bize güvenen <span class="accent">markalar.</span></h1>
      <p class="lead" style="margin-top:24px">Mühendislikten test laboratuvarlarına, yazılım ürünlerinden yerel işletmelere; farklı sektörlerden markaların dijital yüzünü birlikte kurduk. Her referans canlı, her biri ziyaret edilebilir.</p><div class="btn-row"><a class="btn btn-primary" href="iletisim">Teklif Al<svg class="ic ic-dir" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg></a></div></div><div><div class="chip-stack rf-chips"><div class="chip float" style="animation-delay:-0.0s"><span class="tag">02</span><div><b>Yazılım ve SaaS</b><small>Sistem KYS, Softrue Solutions</small></div></div><div class="chip float" style="animation-delay:-1.1s"><span class="tag">02</span><div><b>Kurumsal ve Mühendislik</b><small>KA Mühendislik, MÜSİAD Gebze</small></div></div><div class="chip float" style="animation-delay:-2.2s"><span class="tag">08</span><div><b>Test, Muayene ve Belgelendirme</b><small>Eurolab, Testing Laboratory ve diğerleri</small></div></div><div class="chip float" style="animation-delay:-3.3s"><span class="tag">03</span><div><b>Gayrimenkul ve Yerel İşletmeler</b><small>Zumer Gayrimenkul, Nurella Spa & Masaj ve diğerleri</small></div></div></div></div></div>
  </div>
</section>

<section class="section-tight" style="padding-top:0">
  <div class="wrap"><div class="stats reveal"><div class="stat"><svg class="ic" width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M3 12h18M12 3a14 14 0 0 1 0 18M12 3a14 14 0 0 0 0 18"/></svg><b>15</b><span>Yayındaki referans</span></div><div class="stat"><svg class="ic" width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 3l9 5-9 5-9-5 9-5z"/><path d="M3 13l9 5 9-5"/></svg><b>4</b><span>Farklı sektör grubu</span></div><div class="stat"><svg class="ic" width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/></svg><b>3</b><span>Hizmet türü</span></div><div class="stat"><svg class="ic" width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 14v-2a8 8 0 0 1 16 0v2"/><rect x="3" y="14" width="4" height="6" rx="1.5"/><rect x="17" y="14" width="4" height="6" rx="1.5"/></svg><b>7/24</b><span>Yayından sonra destek</span></div></div></div>
</section>

<section class="section-tight rf-list">
  <div class="bg-layer bg-rows bg-fade" aria-hidden="true"></div>
  <div class="wrap">
    <div class="sec-head" data-num="01"><div><div class="eyebrow">// TÜM REFERANSLAR</div><h2 class="h2">Sektör sektör işlerimiz.</h2></div><p class="muted">Bir sektör seçin ya da hepsine göz atın. Görsele ya da adrese tıklayarak siteyi canlı olarak açabilirsiniz.</p></div>
    <div class="rf-filter" role="group" aria-label="Sektöre göre süz"><button type="button" class="rf-chip on" data-rf="all">Tümü <b>15</b></button><button type="button" class="rf-chip" data-rf="yazilim">Yazılım ve SaaS <b>2</b></button><button type="button" class="rf-chip" data-rf="kurumsal">Kurumsal ve Mühendislik <b>2</b></button><button type="button" class="rf-chip" data-rf="test">Test, Muayene ve Belgelendirme <b>8</b></button><button type="button" class="rf-chip" data-rf="yerel">Gayrimenkul ve Yerel İşletmeler <b>3</b></button></div>

    <div class="rf-group" data-rf-group="yazilim">
      <div class="rf-ghead"><h2 class="h3"><svg class="ic" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M8 8l-4 4 4 4M16 8l4 4-4 4M14 5l-4 14"/></svg>Yazılım ve SaaS</h2><p>Kendi ürünlerini dijitale taşıyan yazılım firmaları ve platformlar.</p><span class="badge">02 PROJE</span></div>
      <article class="rf-row reveal" id="sistemkys" style="--c:#1F9D6B">
        <span class="rf-num">01</span>
        <a class="rf-img" href="https://sistemkys.com" target="_blank" rel="noopener" tabindex="-1" aria-hidden="true"><img src="assets/img/proje/sistemkys.webp" alt="" loading="lazy"></a>
        <div class="rf-body">
          <div class="rf-meta"><i></i>KOBİ Yönetim Platformu</div>
          <h3 class="h3">Sistem KYS</h3>
          <p>Proje, CRM, sipariş ve İK modülleriyle KOBİ’lere hitap eden Sistem KYS için platformu, modüllerini ve web / mobil sürümlerini tanıtan Türkçe ve İngilizce web sitesini geliştirdik.</p>
          <div class="tags"><span>Web Geliştirme</span></div>
        </div>
        <div class="rf-links">
          <a class="rf-visit" href="https://sistemkys.com" target="_blank" rel="noopener">sistemkys.com <svg class="ic ic-dir" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M14 4h6v6M20 4l-9 9M18 14v5a1 1 0 0 1-1 1H5a1 1 0 0 1-1-1V7a1 1 0 0 1 1-1h5"/></svg></a>
          
        </div>
      </article>
      <article class="rf-row reveal" id="softrue" style="--c:#E0503A">
        <span class="rf-num">02</span>
        <a class="rf-img" href="https://softrue.com.tr" target="_blank" rel="noopener" tabindex="-1" aria-hidden="true"><img src="assets/img/proje/softrue.webp" alt="" loading="lazy"></a>
        <div class="rf-body">
          <div class="rf-meta"><i></i>Yazılım</div>
          <h3 class="h3">Softrue Solutions</h3>
          <p>Gebze Bilişim Vadisi’ndeki Softrue için Sistem KYS, Odak ve İSG yazılımları gibi ürünlerini, bilgi güvenliği politikalarını ve kurumsal kimliğini anlatan web sitesini geliştirdik.</p>
          <div class="tags"><span>Web Tasarım</span><span>Web Geliştirme</span></div>
        </div>
        <div class="rf-links">
          <a class="rf-visit" href="https://softrue.com.tr" target="_blank" rel="noopener">softrue.com.tr <svg class="ic ic-dir" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M14 4h6v6M20 4l-9 9M18 14v5a1 1 0 0 1-1 1H5a1 1 0 0 1-1-1V7a1 1 0 0 1 1-1h5"/></svg></a>
          
        </div>
      </article>
    </div>
    <div class="rf-group" data-rf-group="kurumsal">
      <div class="rf-ghead"><h2 class="h3"><svg class="ic" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 21V5a1 1 0 0 1 1-1h9a1 1 0 0 1 1 1v16M15 9h4a1 1 0 0 1 1 1v11M3 21h18M8 8h3M8 12h3M8 16h3"/></svg>Kurumsal ve Mühendislik</h2><p>Köklü firmalar ve iş dünyası kuruluşları için kurumsal siteler ve portallar.</p><span class="badge">02 PROJE</span></div>
      <article class="rf-row reveal" id="ka-muhendislik" style="--c:#B8923E">
        <span class="rf-num">03</span>
        <a class="rf-img" href="https://kamuhendislik.com.tr" target="_blank" rel="noopener" tabindex="-1" aria-hidden="true"><img src="assets/img/proje/ka-muhendislik.webp" alt="" loading="lazy"></a>
        <div class="rf-body">
          <div class="rf-meta"><i></i>Elektrik-Mekanik Mühendislik</div>
          <h3 class="h3">KA Mühendislik</h3>
          <p>1971’den bu yana MEP taahhüt, tasarım, işletme-bakım ve dış ticaret alanında çalışan KA Mühendislik için hizmetlerini ve Dalaman Havalimanı, Mercedes Türkiye Genel Müdürlüğü gibi projelerini öne çıkaran, Türkçe ve İngilizce kurumsal web sitesini hayata geçirdik.</p>
          <div class="tags"><span>Web Tasarım</span><span>Web Geliştirme</span></div>
        </div>
        <div class="rf-links">
          <a class="rf-visit" href="https://kamuhendislik.com.tr" target="_blank" rel="noopener">kamuhendislik.com.tr <svg class="ic ic-dir" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M14 4h6v6M20 4l-9 9M18 14v5a1 1 0 0 1-1 1H5a1 1 0 0 1-1-1V7a1 1 0 0 1 1-1h5"/></svg></a>
          
        </div>
      </article>
      <article class="rf-row reveal" id="musiad-gebze" style="--c:#C8A13A">
        <span class="rf-num">04</span>
        <a class="rf-img" href="https://musiadgebze.org.tr" target="_blank" rel="noopener" tabindex="-1" aria-hidden="true"><img src="assets/img/proje/musiad-gebze.webp" alt="" loading="lazy"></a>
        <div class="rf-body">
          <div class="rf-meta"><i></i>İş Dünyası Derneği</div>
          <h3 class="h3">MÜSİAD Gebze</h3>
          <p>MÜSİAD Gebze Şubesi için üye firmaları ve ürünlerini, 15 sektörü, faaliyetleri, duyuruları ve kurumsal anlaşmaları bir araya getiren; üyelik ön başvurusu alan bir kurumsal portal geliştirdik.</p>
          <div class="tags"><span>Web Tasarım</span><span>Web Geliştirme</span></div>
        </div>
        <div class="rf-links">
          <a class="rf-visit" href="https://musiadgebze.org.tr" target="_blank" rel="noopener">musiadgebze.org.tr <svg class="ic ic-dir" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M14 4h6v6M20 4l-9 9M18 14v5a1 1 0 0 1-1 1H5a1 1 0 0 1-1-1V7a1 1 0 0 1 1-1h5"/></svg></a>
          
        </div>
      </article>
    </div>
    <div class="rf-group" data-rf-group="test">
      <div class="rf-ghead"><h2 class="h3"><svg class="ic" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M9 3h6M10 3v6L4 19a1 1 0 0 0 .9 1.5h14.2A1 1 0 0 0 20 19l-6-10V3"/><path d="M7 15h10"/></svg>Test, Muayene ve Belgelendirme</h2><p>Eurolab ve Globac için çok sayfalı, sektör sektör ayrışan hizmet siteleri.</p><span class="badge">08 PROJE</span></div>
      <article class="rf-row reveal" id="eurolab-tr" style="--c:#F2B33D">
        <span class="rf-num">05</span>
        <a class="rf-img" href="https://eurolab.tr" target="_blank" rel="noopener" tabindex="-1" aria-hidden="true"><img src="assets/img/proje/eurolab-tr.webp" alt="" loading="lazy"></a>
        <div class="rf-body">
          <div class="rf-meta"><i></i>Test ve Sertifikasyon</div>
          <h3 class="h3">Eurolab</h3>
          <p>EUROLAB için test, muayene, sertifikasyon ve güvence hizmetlerini; sektör sayfalarını, teknik kaynaklarını ve sertifikalı ürün dizinlerini sunan kurumsal web sitesini hayata geçirdik.</p>
          <div class="tags"><span>Web Tasarım</span><span>SEO</span></div>
        </div>
        <div class="rf-links">
          <a class="rf-visit" href="https://eurolab.tr" target="_blank" rel="noopener">eurolab.tr <svg class="ic ic-dir" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M14 4h6v6M20 4l-9 9M18 14v5a1 1 0 0 1-1 1H5a1 1 0 0 1-1-1V7a1 1 0 0 1 1-1h5"/></svg></a>
          
        </div>
      </article>
      <article class="rf-row reveal" id="testinglaboratory" style="--c:#16A34A">
        <span class="rf-num">06</span>
        <a class="rf-img" href="https://testinglaboratory.org" target="_blank" rel="noopener" tabindex="-1" aria-hidden="true"><img src="assets/img/proje/testinglaboratory.webp" alt="" loading="lazy"></a>
        <div class="rf-body">
          <div class="rf-meta"><i></i>Test Laboratuvarı</div>
          <h3 class="h3">Testing Laboratory</h3>
          <p>Eurolab’ın 31 sektördeki ürün kalitesi, güvenlik ve uygunluk testlerini anlatan; sertifika sorgulama, haberler ve kariyer sayfaları bulunan İngilizce web sitesini geliştirdik.</p>
          <div class="tags"><span>Web Tasarım</span><span>SEO</span></div>
        </div>
        <div class="rf-links">
          <a class="rf-visit" href="https://testinglaboratory.org" target="_blank" rel="noopener">testinglaboratory.org <svg class="ic ic-dir" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M14 4h6v6M20 4l-9 9M18 14v5a1 1 0 0 1-1 1H5a1 1 0 0 1-1-1V7a1 1 0 0 1 1-1h5"/></svg></a>
          
        </div>
      </article>
      <article class="rf-row reveal" id="testinglab-com" style="--c:#0D9488">
        <span class="rf-num">07</span>
        <a class="rf-img" href="https://testinglab.com" target="_blank" rel="noopener" tabindex="-1" aria-hidden="true"><img src="assets/img/proje/testinglab-com.webp" alt="" loading="lazy"></a>
        <div class="rf-body">
          <div class="rf-meta"><i></i>Test ve Denetim</div>
          <h3 class="h3">TestingLab</h3>
          <p>Otomotivden gıda güvenliğine test, sertifikasyon ve denetim hizmetlerini sunan; sertifika başvurusu ve akreditasyon sayfaları bulunan TestingLab web sitesini geliştirdik.</p>
          <div class="tags"><span>Web Tasarım</span><span>SEO</span></div>
        </div>
        <div class="rf-links">
          <a class="rf-visit" href="https://testinglab.com" target="_blank" rel="noopener">testinglab.com <svg class="ic ic-dir" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M14 4h6v6M20 4l-9 9M18 14v5a1 1 0 0 1-1 1H5a1 1 0 0 1-1-1V7a1 1 0 0 1 1-1h5"/></svg></a>
          
        </div>
      </article>
      <article class="rf-row reveal" id="testinglab-net" style="--c:#4F46E5">
        <span class="rf-num">08</span>
        <a class="rf-img" href="https://testinglab.net" target="_blank" rel="noopener" tabindex="-1" aria-hidden="true"><img src="assets/img/proje/testinglab-net.webp" alt="" loading="lazy"></a>
        <div class="rf-body">
          <div class="rf-meta"><i></i>Test, Denetim ve Kalibrasyon</div>
          <h3 class="h3">TestingLab.net</h3>
          <p>Test, sertifikasyon, denetim ve kalibrasyon hizmetlerini onlarca alt sayfada anlatan; sertifika doğrulama, haberler ve kariyer bölümleri olan web sitesini hayata geçirdik.</p>
          <div class="tags"><span>Web Tasarım</span><span>SEO</span></div>
        </div>
        <div class="rf-links">
          <a class="rf-visit" href="https://testinglab.net" target="_blank" rel="noopener">testinglab.net <svg class="ic ic-dir" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M14 4h6v6M20 4l-9 9M18 14v5a1 1 0 0 1-1 1H5a1 1 0 0 1-1-1V7a1 1 0 0 1 1-1h5"/></svg></a>
          
        </div>
      </article>
      <article class="rf-row reveal" id="eutestlab" style="--c:#0F766E">
        <span class="rf-num">09</span>
        <a class="rf-img" href="https://eutestlab.com" target="_blank" rel="noopener" tabindex="-1" aria-hidden="true"><img src="assets/img/proje/eutestlab.webp" alt="" loading="lazy"></a>
        <div class="rf-body">
          <div class="rf-meta"><i></i>Test ve Sürdürülebilirlik</div>
          <h3 class="h3">EU Test Lab</h3>
          <p>Sürdürülebilirlik uzmanlığını öne çıkaran; kimyadan havacılığa, batarya testlerinden yangın güvenliğine 30’u aşkın alanı ayrı sayfalarda sunan web sitesini geliştirdik.</p>
          <div class="tags"><span>Web Tasarım</span><span>SEO</span></div>
        </div>
        <div class="rf-links">
          <a class="rf-visit" href="https://eutestlab.com" target="_blank" rel="noopener">eutestlab.com <svg class="ic ic-dir" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M14 4h6v6M20 4l-9 9M18 14v5a1 1 0 0 1-1 1H5a1 1 0 0 1-1-1V7a1 1 0 0 1 1-1h5"/></svg></a>
          
        </div>
      </article>
      <article class="rf-row reveal" id="eulabtest" style="--c:#7C3AED">
        <span class="rf-num">10</span>
        <a class="rf-img" href="https://eulabtest.com" target="_blank" rel="noopener" tabindex="-1" aria-hidden="true"><img src="assets/img/proje/eulabtest.webp" alt="" loading="lazy"></a>
        <div class="rf-body">
          <div class="rf-meta"><i></i>Laboratuvar Testleri</div>
          <h3 class="h3">EU Lab Test</h3>
          <p>Gıdadan tıbbi cihazlara, çevreden kalibrasyona laboratuvar test ve belgelendirme hizmetlerini anlatan; sertifika sorgulama ve başvuru adımları olan web sitesini geliştirdik.</p>
          <div class="tags"><span>Web Tasarım</span><span>SEO</span></div>
        </div>
        <div class="rf-links">
          <a class="rf-visit" href="https://eulabtest.com" target="_blank" rel="noopener">eulabtest.com <svg class="ic ic-dir" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M14 4h6v6M20 4l-9 9M18 14v5a1 1 0 0 1-1 1H5a1 1 0 0 1-1-1V7a1 1 0 0 1 1-1h5"/></svg></a>
          
        </div>
      </article>
      <article class="rf-row reveal" id="kalite" style="--c:#65A30D">
        <span class="rf-num">11</span>
        <a class="rf-img" href="https://kalite.com" target="_blank" rel="noopener" tabindex="-1" aria-hidden="true"><img src="assets/img/proje/kalite.webp" alt="" loading="lazy"></a>
        <div class="rf-body">
          <div class="rf-meta"><i></i>Uygunluk Değerlendirme</div>
          <h3 class="h3">Kalite.com</h3>
          <p>Belgelendirme, gözetim, muayene ve laboratuvar testlerini Türkçe olarak sunan; askeri, elektronik ve tekstil testlerine ayrı bölümler ayıran uygunluk değerlendirme sitesini geliştirdik.</p>
          <div class="tags"><span>Web Tasarım</span><span>SEO</span></div>
        </div>
        <div class="rf-links">
          <a class="rf-visit" href="https://kalite.com" target="_blank" rel="noopener">kalite.com <svg class="ic ic-dir" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M14 4h6v6M20 4l-9 9M18 14v5a1 1 0 0 1-1 1H5a1 1 0 0 1-1-1V7a1 1 0 0 1 1-1h5"/></svg></a>
          
        </div>
      </article>
      <article class="rf-row reveal" id="globac" style="--c:#0EA5E9">
        <span class="rf-num">12</span>
        <a class="rf-img" href="https://globac.net" target="_blank" rel="noopener" tabindex="-1" aria-hidden="true"><img src="assets/img/proje/globac.webp" alt="" loading="lazy"></a>
        <div class="rf-body">
          <div class="rf-meta"><i></i>Belgelendirme ve Muayene</div>
          <h3 class="h3">Globac</h3>
          <p>Globac için ISO sistem belgelendirmesi, laboratuvar testleri ve periyodik muayene hizmetlerini sektör sektör anlatan; akreditasyonlarını ve haberlerini sunan kurumsal web sitesini geliştirdik.</p>
          <div class="tags"><span>Web Tasarım</span><span>Web Geliştirme</span></div>
        </div>
        <div class="rf-links">
          <a class="rf-visit" href="https://globac.net" target="_blank" rel="noopener">globac.net <svg class="ic ic-dir" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M14 4h6v6M20 4l-9 9M18 14v5a1 1 0 0 1-1 1H5a1 1 0 0 1-1-1V7a1 1 0 0 1 1-1h5"/></svg></a>
          
        </div>
      </article>
    </div>
    <div class="rf-group" data-rf-group="yerel">
      <div class="rf-ghead"><h2 class="h3"><svg class="ic" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 9l2-5h14l2 5M3 9h18v2a3 3 0 0 1-6 0 3 3 0 0 1-6 0 3 3 0 0 1-6 0V9zM5 13v8h14v-8M10 21v-5h4v5"/></svg>Gayrimenkul ve Yerel İşletmeler</h2><p>Müşterisine telefon ve WhatsApp kadar yakın olması gereken işletmeler.</p><span class="badge">03 PROJE</span></div>
      <article class="rf-row reveal" id="zumer" style="--c:#8C6A3F">
        <span class="rf-num">13</span>
        <a class="rf-img" href="https://zumerkonut.com" target="_blank" rel="noopener" tabindex="-1" aria-hidden="true"><img src="assets/img/proje/zumer.webp" alt="" loading="lazy"></a>
        <div class="rf-body">
          <div class="rf-meta"><i></i>Gayrimenkul</div>
          <h3 class="h3">Zumer Gayrimenkul</h3>
          <p>İstanbul’da alım-satım, kiralama ve yatırım danışmanlığı yapan Zumer Gayrimenkul için satılık ve kiralık ilanlarını, ekibini, galerisini ve blog yazılarını sunan kurumsal web sitesini geliştirdik.</p>
          <div class="tags"><span>Web Tasarım</span><span>Web Geliştirme</span></div>
        </div>
        <div class="rf-links">
          <a class="rf-visit" href="https://zumerkonut.com" target="_blank" rel="noopener">zumerkonut.com <svg class="ic ic-dir" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M14 4h6v6M20 4l-9 9M18 14v5a1 1 0 0 1-1 1H5a1 1 0 0 1-1-1V7a1 1 0 0 1 1-1h5"/></svg></a>
          
        </div>
      </article>
      <article class="rf-row reveal" id="nurella" style="--c:#9333EA">
        <span class="rf-num">14</span>
        <a class="rf-img" href="https://manisamasaj.com" target="_blank" rel="noopener" tabindex="-1" aria-hidden="true"><img src="assets/img/proje/nurella.webp" alt="" loading="lazy"></a>
        <div class="rf-body">
          <div class="rf-meta"><i></i>Spa ve Masaj</div>
          <h3 class="h3">Nurella Spa & Masaj</h3>
          <p>Manisa’daki Nurella Spa & Massage için 18 masaj çeşidini ayrı sayfalarda anlatan; spa paketlerini, çalışma saatlerini ve telefon / WhatsApp ile hızlı randevuyu öne çıkaran web sitesini tasarladık.</p>
          <div class="tags"><span>Web Tasarım</span></div>
        </div>
        <div class="rf-links">
          <a class="rf-visit" href="https://manisamasaj.com" target="_blank" rel="noopener">manisamasaj.com <svg class="ic ic-dir" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M14 4h6v6M20 4l-9 9M18 14v5a1 1 0 0 1-1 1H5a1 1 0 0 1-1-1V7a1 1 0 0 1 1-1h5"/></svg></a>
          
        </div>
      </article>
      <article class="rf-row reveal" id="teknikdost" style="--c:#DC2626">
        <span class="rf-num">15</span>
        <a class="rf-img" href="https://teknikdost.com" target="_blank" rel="noopener" tabindex="-1" aria-hidden="true"><img src="assets/img/proje/teknikdost.webp" alt="" loading="lazy"></a>
        <div class="rf-body">
          <div class="rf-meta"><i></i>Oyun ve İnternet Kafe</div>
          <h3 class="h3">Dost Oyun Merkezi</h3>
          <p>2003’ten bu yana hizmet veren Dost Oyun Merkezi için hizmetlerini, çalışma saatlerini ve WhatsApp üzerinden rezervasyonu öne çıkaran web sitesini hazırladık.</p>
          <div class="tags"><span>Web Tasarım</span></div>
        </div>
        <div class="rf-links">
          <a class="rf-visit" href="https://teknikdost.com" target="_blank" rel="noopener">teknikdost.com <svg class="ic ic-dir" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M14 4h6v6M20 4l-9 9M18 14v5a1 1 0 0 1-1 1H5a1 1 0 0 1-1-1V7a1 1 0 0 1 1-1h5"/></svg></a>
          
        </div>
      </article>
    </div>
  </div>
</section>
<script>
(function () {
  var chips = document.querySelectorAll('.rf-chip'), groups = document.querySelectorAll('[data-rf-group]');
  function pick(k) {
    chips.forEach(function (c) { var on = c.getAttribute('data-rf') === k; c.classList.toggle('on', on); c.setAttribute('aria-pressed', on); });
    groups.forEach(function (g) { g.hidden = k !== 'all' && g.getAttribute('data-rf-group') !== k; });
  }
  chips.forEach(function (c) { c.addEventListener('click', function () { pick(c.getAttribute('data-rf')); }); });
  // arriving from a project card (#slug): make sure its group is visible
  if (location.hash && document.getElementById(location.hash.slice(1))) pick('all');
})();
</script>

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
