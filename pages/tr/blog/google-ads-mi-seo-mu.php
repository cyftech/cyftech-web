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
<title>Google Ads mi SEO mu? Bütçenizi Nereye Yatırmalısınız (2026)</title>
<meta name="description" content="Google Ads mi SEO mu? Maliyet, hız, kalıcılık ve yapay zekâ aramalarının etkisi açısından iki kanalı karşılaştırıyor, işletmenize uygun bütçe dağılımını anlatıyoruz.">
<meta name="theme-color" content="#040814">
<meta property="og:title" content="Google Ads mi SEO mu? Bütçenizi Nereye Yatırmalısınız (2026)">
<meta property="og:description" content="Google Ads mi SEO mu? Maliyet, hız, kalıcılık ve yapay zekâ aramalarının etkisi açısından iki kanalı karşılaştırıyor, işletmenize uygun bütçe dağılımını anlatıyoruz.">
<meta property="og:type" content="article">
<meta property="og:url" content="https://cyftech.com.tr/google-ads-mi-seo-mu">
<meta property="og:site_name" content="CYF Tech">
<meta property="og:locale" content="tr_TR">
<meta property="og:image" content="https://cyftech.com.tr/assets/img/og/google-ads-mi-seo-mu.jpg">
<meta property="og:image:width" content="1200">
<meta property="og:image:height" content="630">
<meta name="twitter:card" content="summary_large_image">
<link rel="canonical" href="https://cyftech.com.tr/google-ads-mi-seo-mu">
<script type="application/ld+json">{"@context": "https://schema.org", "@type": "BlogPosting", "headline": "Google Ads mi SEO mu? Bütçenizi Nereye Yatırmalısınız (2026)", "description": "Google Ads mi SEO mu? Maliyet, hız, kalıcılık ve yapay zekâ aramalarının etkisi açısından iki kanalı karşılaştırıyor, işletmenize uygun bütçe dağılımını anlatıyoruz.", "image": "https://cyftech.com.tr/assets/img/og/google-ads-mi-seo-mu.jpg", "datePublished": "2026-09-18", "dateModified": "2026-09-18", "inLanguage": "tr", "mainEntityOfPage": "https://cyftech.com.tr/google-ads-mi-seo-mu", "url": "https://cyftech.com.tr/google-ads-mi-seo-mu", "author": {"@type": "Organization", "name": "CYF Tech", "url": "https://cyftech.com.tr/", "logo": {"@type": "ImageObject", "url": "https://cyftech.com.tr/assets/img/logo/ico.png"}}, "publisher": {"@type": "Organization", "name": "CYF Tech", "url": "https://cyftech.com.tr/", "logo": {"@type": "ImageObject", "url": "https://cyftech.com.tr/assets/img/logo/ico.png"}}}</script>
<script type="application/ld+json">{"@context": "https://schema.org", "@type": "BreadcrumbList", "itemListElement": [{"@type": "ListItem", "position": 1, "name": "CYF Tech", "item": "https://cyftech.com.tr/"}, {"@type": "ListItem", "position": 2, "name": "Blog", "item": "https://cyftech.com.tr/blog"}, {"@type": "ListItem", "position": 3, "name": "Google Ads mi SEO mu? Bütçenizi Nereye Yatırmalısınız (2026)", "item": "https://cyftech.com.tr/google-ads-mi-seo-mu"}]}</script>
<script type="application/ld+json">{"@context": "https://schema.org", "@type": "FAQPage", "inLanguage": "tr", "mainEntity": [{"@type": "Question", "name": "Google Ads mi SEO mu daha iyi?", "acceptedAnswer": {"@type": "Answer", "text": "Hangisinin daha iyi olduğu işletmenin durumuna bağlıdır. Google Ads hızlı sonuç verir ve test için idealdir ama bütçe bitince trafik durur. SEO daha yavaş başlar ama kazanılan görünürlük birikir ve uzun vadede birim maliyeti düşürür. Çoğu işletme için ikisinin birlikte ve aşamalı kullanımı en verimli yoldur."}}, {"@type": "Question", "name": "Google Ads’e reklam vermek SEO sıralamamı etkiler mi?", "acceptedAnswer": {"@type": "Answer", "text": "Hayır. Google, reklam ile organik sonuçları birbirinden ayırır; reklam vermek organik sıralamayı yükseltmez, reklamı durdurmak da düşürmez. Ancak reklam verilerinden hangi kelimelerin satış getirdiğini öğrenmek, SEO stratejinizi dolaylı olarak güçlendirebilir."}}, {"@type": "Question", "name": "Google Ads için ne kadar bütçe gerekir?", "acceptedAnswer": {"@type": "Answer", "text": "Kesin bir rakam yoktur; bütçe sektördeki tıklama maliyetine, hedef bölgeye ve beklenen müşteri sayısına göre belirlenir. Google Ads’in ücretsiz Anahtar Kelime Planlayıcı aracı tahmini maliyetleri gösterir. Küçük bir test bütçesiyle başlayıp dönüşüm verisine göre artırmak genellikle en güvenli yoldur."}}, {"@type": "Question", "name": "SEO’ya başlarken reklamı kesmeli miyim?", "acceptedAnswer": {"@type": "Answer", "text": "Genellikle hayır. SEO sonuçları zaman aldığı için bu dönemde reklamı sürdürmek müşteri akışını korur. Organikte üst sıralara yerleştiğiniz kelimelerde reklam bütçesini kademeli olarak azaltıp organikte zayıf kaldığınız alanlara kaydırmak daha sağlıklı bir geçiş sağlar."}}, {"@type": "Question", "name": "Yapay zekâ aramaları reklam ve SEO’yu nasıl etkiliyor?", "acceptedAnswer": {"@type": "Answer", "text": "AI Overviews ve AI Modu basit bilgi sorularında organik tıklamaları azaltabilir; Google ise reklamları yapay zekâ yanıtlarının içinde ve altında göstermeyi kademeli olarak genişletiyor. Satın alma niyeti yüksek aramalarda hem organik hem reklamda görünür olmak ve özgün içerik üretmek her zamankinden önemli."}}]}</script>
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
<link rel="alternate" hreflang="tr" href="https://cyftech.com.tr/google-ads-mi-seo-mu">
<link rel="alternate" hreflang="en" href="https://cyftech.com.tr/en/google-ads-mi-seo-mu">
<link rel="alternate" hreflang="de" href="https://cyftech.com.tr/de/google-ads-mi-seo-mu">
<link rel="alternate" hreflang="ar" href="https://cyftech.com.tr/ar/google-ads-mi-seo-mu">
<link rel="alternate" hreflang="zh" href="https://cyftech.com.tr/zh/google-ads-mi-seo-mu">
<link rel="alternate" hreflang="ru" href="https://cyftech.com.tr/ru/google-ads-mi-seo-mu">
<link rel="alternate" hreflang="x-default" href="https://cyftech.com.tr/google-ads-mi-seo-mu">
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
      <div class="lang-menu"><a href="google-ads-mi-seo-mu" hreflang="tr" lang="tr" data-lang="tr" aria-current="true"><b>TR</b><span>Türkçe</span></a><a href="en/google-ads-mi-seo-mu" hreflang="en" lang="en" data-lang="en"><b>EN</b><span>English</span></a><a href="de/google-ads-mi-seo-mu" hreflang="de" lang="de" data-lang="de"><b>DE</b><span>Deutsch</span></a><a href="ar/google-ads-mi-seo-mu" hreflang="ar" lang="ar" data-lang="ar"><b>AR</b><span>العربية</span></a><a href="zh/google-ads-mi-seo-mu" hreflang="zh" lang="zh" data-lang="zh"><b>ZH</b><span>中文</span></a><a href="ru/google-ads-mi-seo-mu" hreflang="ru" lang="ru" data-lang="ru"><b>RU</b><span>Русский</span></a></div>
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
    <div class="crumbs"><a href="./">CYF TECH</a><span>/</span><a href="blog">BLOG</a><span>/</span><span>DİJİTAL PAZARLAMA</span></div>
    <h1 class="h1" style="max-width:900px">Google Ads mi SEO mu? Bütçenizi nereye yatırmalısınız.</h1>
    <div class="bi-meta"><div class="bi-tag"><svg class="ic" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 12V4a1 1 0 0 1 1-1h8l9 9-9 9-9-9z"/><circle cx="8" cy="8" r="1.5"/></svg>Dijital Pazarlama</div><div><svg class="ic" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="5" width="18" height="16" rx="2"/><path d="M3 10h18M8 3v4M16 3v4"/></svg><time datetime="2026-09-18">18 Eylül 2026</time></div><div><svg class="ic" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg>8 dk okuma</div></div>
  </div>
</section>

<section class="section-tight" style="padding-top:0">
  <div class="wrap bi-grid">
    <article class="article">
      <div class="article-img"><img src="assets/img/blog/google-ads-mi-seo-mu.webp" alt=""></div>
      <p class="bi-lead">“Reklama mı para verelim, SEO’ya mı?” Bu, işletme sahiplerinden en sık duyduğumuz soru. Kısa cevap: ikisi aynı işi yapmaz. <b>Google Ads mi SEO mu</b> sorusunun doğru yanıtı, sitenizin yaşına, bütçenize ve ne kadar hızlı müşteri ihtiyacınız olduğuna bağlı.</p>
      <p>Bu yazıda iki kanalı yan yana koyuyoruz: nasıl çalıştıklarını, maliyetin nereden doğduğunu, hangi durumda hangisinin öne çıktığını ve 2025–2026’da yapay zekâ özetlerinin her ikisini nasıl etkilediğini. Sonunda üç farklı işletme senaryosu için örnek bir bütçe yaklaşımı bulacaksınız.</p>
      <p>SEO kavramına yeniyseniz önce <a href="seo-nedir">SEO nedir</a> yazımızı okumanızı öneririz; burada karşılaştırmaya ve karar vermeye odaklanıyoruz.</p>
      <h2 id="farki" class="bi-h2" data-n="01">Google Ads ile SEO arasındaki temel fark</h2>
      <p>Google’da bir arama yaptığınızda sonuç sayfasında iki tür liste görürsünüz. “Sponsorlu” etiketi taşıyan sonuçlar <b>Google Ads</b> reklamlarıdır; reklamveren her tıklama için ödeme yapar. Altındaki ya da arasındaki etiketsiz sonuçlar ise <b>organik</b> sonuçlardır; buraya ödeme yaparak girilemez, SEO çalışmasıyla kazanılır.</p>
      <p>Google bu iki alanı birbirinden kesin biçimde ayırır: reklam vermek organik sıralamanızı yükseltmez, reklamı kesmek de düşürmez. İki kanal aynı sayfada yarışır ama kuralları tamamen farklıdır.</p>
      <table>
        <thead><tr><th>Kriter</th><th>Google Ads</th><th>SEO</th></tr></thead>
        <tbody>
          <tr><td><b>Sonuç hızı</b></td><td>Kampanya onaylanınca, genellikle aynı gün</td><td>Haftalar ile aylar arası; rekabete bağlı</td></tr>
          <tr><td><b>Maliyet modeli</b></td><td>Tıklama başına ödeme + yönetim emeği</td><td>İçerik, teknik çalışma ve zaman; tıklama ücretsiz</td></tr>
          <tr><td><b>Kalıcılık</b></td><td>Bütçe bitince görünürlük durur</td><td>Kazanılan görünürlük birikir, bir süre devam eder</td></tr>
          <tr><td><b>Kontrol</b></td><td>Kelime, bölge, saat, cihaz, metin tamamen sizde</td><td>Sıralamaya Google karar verir; dolaylı kontrol</td></tr>
          <tr><td><b>Ölçüm</b></td><td>Tıklama ve dönüşüm başına maliyet net görülür</td><td>Etki daha geniş zamana yayılır, ölçümü daha zordur</td></tr>
          <tr><td><b>En uygun olduğu iş</b></td><td>Hızlı talep, kampanya, test, sezonluk satış</td><td>Uzun vadeli, sürdürülebilir ve düşük birim maliyetli trafik</td></tr>
        </tbody>
      </table>
      <h2 id="ads-nasil" class="bi-h2" data-n="02">Google Ads nasıl çalışır, maliyeti ne belirler?</h2>
      <p>Google Ads bir açık artırma sistemidir; ama en çok parayı veren her zaman kazanmaz. Google Ads yardım sayfasına göre reklamın gösterilip gösterilmeyeceği ve hangi sırada çıkacağı <b>Reklam Sıralaması</b> ile belirlenir. Reklam Sıralaması’nı oluşturan başlıca etkenler:</p>
      <ul class="bi-list">
        <li><svg class="ic" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12l5 5 9-10"/></svg><span><b>Teklifiniz:</b> Bir tıklama için ödemeye razı olduğunuz en yüksek tutar. Gerçekte ödediğiniz tutar genellikle bunun altındadır.</span></li>
        <li><svg class="ic" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12l5 5 9-10"/></svg><span><b>Reklam ve açılış sayfası kalitesi:</b> Reklamın aramayla ne kadar ilgili olduğu, beklenen tıklama oranı ve açılış sayfasının ne kadar yararlı ve kullanışlı olduğu. Bunun özeti Kalite Puanı’dır.</span></li>
        <li><svg class="ic" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12l5 5 9-10"/></svg><span><b>Arama bağlamı:</b> Aranan kelime, kullanıcının konumu, cihazı, arama zamanı ve sayfadaki diğer sonuçlar.</span></li>
        <li><svg class="ic" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12l5 5 9-10"/></svg><span><b>Öğeler ve eşikler:</b> Telefon numarası, site bağlantıları gibi reklam öğelerinin beklenen etkisi ve her konum için gereken asgari kalite eşikleri.</span></li>
      </ul>
      <p>Bu sistemin önemli bir sonucu var: Google’ın kendi ifadesiyle yüksek kaliteli reklamlar daha düşük tıklama başı maliyet sağlar. Yani kötü bir açılış sayfasına reklam veren işletme, aynı tıklama için rakibinden daha fazla öder. Reklam bütçesinin verimi büyük ölçüde web sitenizin kalitesine bağlıdır.</p>
      <p>Tıklama başı maliyet sektöre, şehre, rekabete ve döneme göre çok değişir; avukatlık, sigorta, estetik gibi alanlarda tek tıklama oldukça pahalı olabilirken niş yerel aramalarda çok daha uygun kalabilir. Kendi sektörünüz için güncel tahmini Google Ads’in ücretsiz Anahtar Kelime Planlayıcı aracından görebilirsiniz.</p>
      <div class="bi-note"><svg class="ic" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M13 2L4 14h7l-1 8 9-12h-7l1-8z"/></svg><div><b>Sık yapılan hata:</b> Tüm reklam trafiğini ana sayfaya göndermek. Her kampanya grubunu, aranan hizmeti doğrudan anlatan ve tek bir eyleme yönlendiren ayrı bir açılış sayfasına bağlamak hem dönüşümü hem Kalite Puanı’nı artırır. Bunun nasıl yapılacağını <a href="landing-page-rehberi">landing page rehberimizde</a> anlatıyoruz.</div></div>
      <h2 id="seo-maliyet" class="bi-h2" data-n="03">SEO’nun maliyeti nereden doğar?</h2>
      <p>“SEO ücretsizdir” cümlesi yarı doğrudur. Organik tıklamalar için Google’a ödeme yapmazsınız; ama görünürlüğü kazanmak emek ister ve bu emeğin bir bedeli vardır:</p>
      <ul class="bi-list">
        <li><svg class="ic" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12l5 5 9-10"/></svg><span><b>Teknik altyapı:</b> Hızlı, mobil uyumlu, taranabilir bir site. Detayları <a href="teknik-seo-kontrol-listesi">teknik SEO kontrol listemizde</a> bulabilirsiniz.</span></li>
        <li><svg class="ic" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12l5 5 9-10"/></svg><span><b>İçerik:</b> Her hizmet için dolu sayfalar ve müşterilerin sorularını yanıtlayan rehber yazılar. En çok zaman alan kalem genellikle budur.</span></li>
        <li><svg class="ic" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12l5 5 9-10"/></svg><span><b>Otorite:</b> Doğal bağlantılar, sektör rehberleri, basın bahisleri ve yerel işletmeler için yorumlar.</span></li>
        <li><svg class="ic" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12l5 5 9-10"/></svg><span><b>Zaman:</b> Sonuçların gelmesini beklediğiniz süre de bir maliyettir; bu sürede başka kanallardan müşteri bulmanız gerekir.</span></li>
      </ul>
      <p>SEO’nun ekonomik avantajı zamanla ortaya çıkar. Bir kez iyi sıralanan bir hizmet sayfası, her ay ek tıklama ücreti ödemeden ziyaretçi getirmeye devam eder. Reklamda ise yüzüncü müşteri de birinci müşteri kadar, hatta rekabet arttıkça daha pahalıya gelir.</p>
      <blockquote><div class="bi-q"><svg class="ic" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M9 7H5a1 1 0 0 0-1 1v4a1 1 0 0 0 1 1h3v1a3 3 0 0 1-3 3M19 7h-4a1 1 0 0 0-1 1v4a1 1 0 0 0 1 1h3v1a3 3 0 0 1-3 3"/></svg></div>Reklam kiralık bir vitrindir, SEO ise kendi mülkünüz. İkisinin de yeri vardır, ama kirayı sonsuza dek ödemek istemezsiniz.</blockquote>
      <h2 id="ne-zaman-ads" class="bi-h2" data-n="04">Google Ads ne zaman daha mantıklı?</h2>
      <ul class="bi-list">
        <li><svg class="ic" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12l5 5 9-10"/></svg><span><b>Siteniz yeniyse:</b> Organik görünürlük henüz yokken ilk müşterileri reklamla getirmek, işletmenin nefes almasını sağlar.</span></li>
        <li><svg class="ic" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12l5 5 9-10"/></svg><span><b>Hızlı sonuç gerekiyorsa:</b> Yeni şube açılışı, sezonluk ürün, kampanya dönemi ya da ay sonu hedefi gibi durumlarda bekleyecek zaman yoktur.</span></li>
        <li><svg class="ic" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12l5 5 9-10"/></svg><span><b>Bir şeyi test etmek istiyorsanız:</b> Yeni bir hizmete talep olup olmadığını, hangi mesajın daha çok tıklandığını birkaç hafta içinde görürsünüz. Bu veriler daha sonra SEO içeriğinizi de yönlendirir.</span></li>
        <li><svg class="ic" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12l5 5 9-10"/></svg><span><b>Organikte çok güçlü rakipler varsa:</b> Büyük markaların ve pazar yerlerinin kapladığı aramalarda reklam, kısa vadede tek görünür olma yolu olabilir.</span></li>
        <li><svg class="ic" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12l5 5 9-10"/></svg><span><b>Acil hizmetlerde:</b> Çilingir, tesisatçı, çekici gibi “hemen” aranan işlerde, aramaya yönlendiren reklamlar doğrudan telefon getirir.</span></li>
      </ul>
      <h2 id="ne-zaman-seo" class="bi-h2" data-n="05">SEO ne zaman daha mantıklı?</h2>
      <ul class="bi-list">
        <li><svg class="ic" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12l5 5 9-10"/></svg><span><b>Uzun vadeli düşünüyorsanız:</b> İşiniz yıllarca aynı hizmetleri sunacaksa, organik görünürlük zamanla en düşük birim maliyetli kanal hâline gelir.</span></li>
        <li><svg class="ic" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12l5 5 9-10"/></svg><span><b>Müşterileriniz araştırarak karar veriyorsa:</b> Yazılım, kurumsal hizmet, eğitim, sağlık turizmi gibi alanlarda müşteri satın almadan önce okur ve karşılaştırır. Bu yolculukta rehber içerikle karşısına çıkmak güven kazandırır.</span></li>
        <li><svg class="ic" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12l5 5 9-10"/></svg><span><b>Tıklama maliyetleri sektörünüzde çok yüksekse:</b> Her tıklamanın pahalı olduğu alanlarda organik trafiğin değeri de o oranda yüksektir.</span></li>
        <li><svg class="ic" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12l5 5 9-10"/></svg><span><b>Yerel bir işletmeyseniz:</b> Google İşletme Profili ve haritalardaki görünürlük, reklamsız ve sürekli telefon ile ziyaret getirebilir. Bu konuyu <a href="yerel-seo-google-isletme-profili">yerel SEO rehberimizde</a> ayrıntılı ele aldık.</span></li>
        <li><svg class="ic" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12l5 5 9-10"/></svg><span><b>Bütçeniz düzenli reklama yetmiyorsa:</b> Küçük ve kesintili reklam bütçeleri, açık artırmada rekabet edemeyip boşa harcanabilir. Bu durumda emeği kalıcı varlıklara, yani sitenize ve içeriğinize yatırmak daha verimli olabilir.</span></li>
      </ul>
      <h2 id="yapay-zeka-etkisi" class="bi-h2" data-n="06">Yapay zekâ özetleri her iki kanalı nasıl etkiliyor?</h2>
      <p>Google’ın AI Overviews (AI Bakışı) ve AI Modu özellikleri Şubat 2026’dan itibaren Türkiye’de kademeli olarak kullanıma açıldı. Bu değişiklik iki kanalı farklı biçimde etkiliyor.</p>
      <h3>Organik tarafta</h3>
      <p>Basit bilgi sorularında yanıtın bir kısmı sonuç sayfasında özetlendiği için tıklamalar azalabiliyor. Pew Research Center’ın 2025’te ABD’de yaptığı araştırmada, yapay zekâ özeti gösterilen aramalarda kullanıcılar klasik sonuçlara ziyaretlerin yüzde 8’inde tıklarken, özet olmayanlarda bu oran yüzde 15’ti. Öte yandan Google, AI Overviews içindeki bağlantılardan gelen tıklamaların daha nitelikli olma eğiliminde olduğunu, kullanıcıların sitede daha fazla zaman geçirdiğini belirtiyor. Bu özetlerde kaynak olarak gösterilmek için özel bir teknik gereklilik yok; dizine eklenmiş, yararlı ve özgün içerik yeterli.</p>
      <h3>Reklam tarafında</h3>
      <p>Google, reklamları yapay zekâ yanıtlarının altında ve içinde, uygun olduğu yerlerde göstermeyi test ediyor ve kademeli olarak genişletiyor. Ayrıca sonuç sayfasında özetin kapladığı alan büyüdükçe, ilk ekranda görünen klasik sonuç ve reklam sayısı azalabiliyor. Bu da “ilk sayfada olmak” yerine, en yüksek niyetli ticari aramalarda görünür olmayı daha önemli kılıyor.</p>
      <p>Pratik çıkarım: Bilgi amaçlı aramalarda trafik kaybını kabul edin ama marka bilinirliği için içerik üretmeye devam edin; satın alma niyeti yüksek aramalarda ise hem organik hem reklamda güçlü olun. Satın almaya karar vermiş kişi, özetle yetinmeyip teklif almak için tıklayacaktır.</p>
      <h2 id="birlikte" class="bi-h2" data-n="07">En iyi sonuç: Google Ads ve SEO’yu birlikte kullanmak</h2>
      <p>Çoğu işletme için doğru cevap “ya o ya bu” değil, “hangi aşamada ne kadar” sorusudur. İki kanal birbirini besler:</p>
      <ul class="bi-list">
        <li><svg class="ic" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12l5 5 9-10"/></svg><span>Reklam verilerinden hangi kelimelerin gerçekten satış getirdiğini öğrenir, SEO içeriğinizi bu kelimelere göre planlarsınız.</span></li>
        <li><svg class="ic" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12l5 5 9-10"/></svg><span>Organikte zaten üst sıralarda olduğunuz kelimelerde reklam bütçesini azaltıp, organikte zayıf kaldığınız kelimelere kaydırırsınız.</span></li>
        <li><svg class="ic" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12l5 5 9-10"/></svg><span>Hem reklamda hem organikte görünmek, aynı sonuç sayfasında iki kez yer alarak güveni artırır.</span></li>
        <li><svg class="ic" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12l5 5 9-10"/></svg><span>Hızlı, iyi tasarlanmış bir site her ikisinin de verimini artırır: reklamda Kalite Puanı’nı, organikte sıralamayı ve dönüşümü.</span></li>
      </ul>
      <h3>Üç senaryo, üç yaklaşım</h3>
      <table>
        <thead><tr><th>Durum</th><th>Önerilen ağırlık</th><th>Neden?</th></tr></thead>
        <tbody>
          <tr><td><b>Yeni kurulan işletme, yeni site</b></td><td>Başta reklam ağırlıklı, paralelde SEO temeli</td><td>İlk müşteriler reklamdan gelir; site ve içerik bu sürede olgunlaşır</td></tr>
          <tr><td><b>Birkaç yıllık yerel işletme</b></td><td>Yerel SEO ve İşletme Profili ağırlıklı, sezonda reklam</td><td>Haritalar ve yorumlar sürekli talep getirir; reklam yoğun dönemleri destekler</td></tr>
          <tr><td><b>Rekabetçi sektörde büyüyen firma</b></td><td>İkisi dengeli, veriye göre ayarlanan</td><td>Reklam pazar payını korur, SEO zamanla birim maliyeti düşürür</td></tr>
        </tbody>
      </table>
      <p>Bu oranlar katı kurallar değil; başlangıç noktalarıdır. Hangi kanalın gerçekte ne kadar müşteri getirdiğini görmek için dönüşüm takibini (form, telefon, WhatsApp, satış) baştan kurmak şarttır. Ölçmediğiniz bütçeyi optimize edemezsiniz.</p>
      <div class="bi-check">
        <div class="eyebrow">// BÜTÇE KARARINDAN ÖNCE KONTROL LİSTESİ</div>
        <ul class="bi-list"><li><svg class="ic" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12l5 5 9-10"/></svg><span>Ne kadar hızlı müşteri ihtiyacınız olduğu belli mi?</span></li><li><svg class="ic" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12l5 5 9-10"/></svg><span>Sektörünüzün tahmini tıklama maliyetine baktınız mı?</span></li><li><svg class="ic" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12l5 5 9-10"/></svg><span>Reklam trafiği ana sayfaya değil, ilgili açılış sayfasına mı gidiyor?</span></li><li><svg class="ic" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12l5 5 9-10"/></svg><span>Form, telefon ve WhatsApp dönüşümleri ölçülüyor mu?</span></li><li><svg class="ic" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12l5 5 9-10"/></svg><span>Organikte zaten görünür olduğunuz kelimeleri biliyor musunuz?</span></li><li><svg class="ic" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12l5 5 9-10"/></svg><span>Site hızlı ve mobilde kullanışlı mı?</span></li></ul>
      </div>
      <h2 id="sss" class="bi-h2" data-n="08">Sık sorulan sorular</h2>
      <div class="bi-faq"><details class="bi-faq-i"><summary>Google Ads mi SEO mu daha iyi?</summary><p>Hangisinin daha iyi olduğu işletmenin durumuna bağlıdır. Google Ads hızlı sonuç verir ve test için idealdir ama bütçe bitince trafik durur. SEO daha yavaş başlar ama kazanılan görünürlük birikir ve uzun vadede birim maliyeti düşürür. Çoğu işletme için ikisinin birlikte ve aşamalı kullanımı en verimli yoldur.</p></details><details class="bi-faq-i"><summary>Google Ads’e reklam vermek SEO sıralamamı etkiler mi?</summary><p>Hayır. Google, reklam ile organik sonuçları birbirinden ayırır; reklam vermek organik sıralamayı yükseltmez, reklamı durdurmak da düşürmez. Ancak reklam verilerinden hangi kelimelerin satış getirdiğini öğrenmek, SEO stratejinizi dolaylı olarak güçlendirebilir.</p></details><details class="bi-faq-i"><summary>Google Ads için ne kadar bütçe gerekir?</summary><p>Kesin bir rakam yoktur; bütçe sektördeki tıklama maliyetine, hedef bölgeye ve beklenen müşteri sayısına göre belirlenir. Google Ads’in ücretsiz Anahtar Kelime Planlayıcı aracı tahmini maliyetleri gösterir. Küçük bir test bütçesiyle başlayıp dönüşüm verisine göre artırmak genellikle en güvenli yoldur.</p></details><details class="bi-faq-i"><summary>SEO’ya başlarken reklamı kesmeli miyim?</summary><p>Genellikle hayır. SEO sonuçları zaman aldığı için bu dönemde reklamı sürdürmek müşteri akışını korur. Organikte üst sıralara yerleştiğiniz kelimelerde reklam bütçesini kademeli olarak azaltıp organikte zayıf kaldığınız alanlara kaydırmak daha sağlıklı bir geçiş sağlar.</p></details><details class="bi-faq-i"><summary>Yapay zekâ aramaları reklam ve SEO’yu nasıl etkiliyor?</summary><p>AI Overviews ve AI Modu basit bilgi sorularında organik tıklamaları azaltabilir; Google ise reklamları yapay zekâ yanıtlarının içinde ve altında göstermeyi kademeli olarak genişletiyor. Satın alma niyeti yüksek aramalarda hem organik hem reklamda görünür olmak ve özgün içerik üretmek her zamankinden önemli.</p></details></div>
      <h2 id="sonuc">Son söz</h2>
      <p>Google Ads ve SEO rakip değil, farklı zaman dilimlerinde çalışan iki araçtır: reklam bugünü, SEO yarını taşır. Doğru karar, işletmenizin bugün nerede durduğuna ve önümüzdeki aylarda nereye varmak istediğine göre verilir; ikisinin de verimini belirleyen ortak payda ise hızlı, anlaşılır ve dönüşüm odaklı bir web sitesidir.</p>
      <p>CYF Tech olarak reklam ve organik trafiğin en verimli çalıştığı <a href="web-cozumleri">web siteleri ve açılış sayfaları</a> geliştiriyoruz. Sitenizin hangi kanala ne kadar hazır olduğunu birlikte değerlendirmek isterseniz <a href="iletisim">bize yazın</a>.</p>
      <div class="bi-src"><div class="eyebrow">// KAYNAKLAR</div><ol><li><a href="https://support.google.com/google-ads/answer/1722122?hl=tr" target="_blank" rel="noopener nofollow">Google Ads Yardım — Reklam Sıralaması</a></li><li><a href="https://support.google.com/google-ads/answer/6167118?hl=tr" target="_blank" rel="noopener nofollow">Google Ads Yardım — Kalite Puanı hakkında</a></li><li><a href="https://ads.google.com/home/tools/keyword-planner/" target="_blank" rel="noopener nofollow">Google Ads — Anahtar Kelime Planlayıcı</a></li><li><a href="https://developers.google.com/search/docs/appearance/ai-features" target="_blank" rel="noopener nofollow">Google Search Central — AI features and your website</a></li><li><a href="https://developers.google.com/search/docs/fundamentals/how-search-works?hl=tr" target="_blank" rel="noopener nofollow">Google Search Central — Google Arama’nın işleyiş şekli</a></li><li><a href="https://www.pewresearch.org/short-reads/2025/07/22/google-users-are-less-likely-to-click-on-links-when-an-ai-summary-appears-in-the-results/" target="_blank" rel="noopener nofollow">Pew Research Center — Google users are less likely to click on links when an AI summary appears (2025)</a></li><li><a href="https://webrazzi.com/2026/02/18/google-ai-modu-ve-ai-bakisi-ozelliklerini-turkiye-de-de-kullanima-sunmaya-basladi/" target="_blank" rel="noopener nofollow">Webrazzi — Google AI Modu ve AI Bakışı Türkiye’de (Şubat 2026)</a></li></ol></div>
      <div class="bi-foot">
        <a class="bi-back" href="blog"><svg class="ic" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M19 12H5M11 6l-6 6 6 6"/></svg>Tüm yazılar</a>
        <div class="bi-share"><div class="bi-share-l"><svg class="ic" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="18" cy="5" r="3"/><circle cx="6" cy="12" r="3"/><circle cx="18" cy="19" r="3"/><path d="M8.6 13.5l6.8 4M15.4 6.5l-6.8 4"/></svg>Paylaş</div><a class="bi-share-btn" data-share="wa" href="#" target="_blank" rel="noopener" aria-label="WhatsApp ile paylaş" title="WhatsApp ile paylaş"><svg width="18" height="18" viewBox="0 0 640 640" fill="currentColor" aria-hidden="true"><path d="M476.9 161.1C435 119.1 379.2 96 319.9 96C197.5 96 97.9 195.6 97.9 318C97.9 357.1 108.1 395.3 127.5 429L96 544L213.7 513.1C246.1 530.8 282.6 540.1 319.8 540.1L319.9 540.1C442.2 540.1 544 440.5 544 318.1C544 258.8 518.8 203.1 476.9 161.1zM319.9 502.7C286.7 502.7 254.2 493.8 225.9 477L219.2 473L149.4 491.3L168 423.2L163.6 416.2C145.1 386.8 135.4 352.9 135.4 318C135.4 216.3 218.2 133.5 320 133.5C369.3 133.5 415.6 152.7 450.4 187.6C485.2 222.5 506.6 268.8 506.5 318.1C506.5 419.9 421.6 502.7 319.9 502.7zM421.1 364.5C415.6 361.7 388.3 348.3 383.2 346.5C378.1 344.6 374.4 343.7 370.7 349.3C367 354.9 356.4 367.3 353.1 371.1C349.9 374.8 346.6 375.3 341.1 372.5C308.5 356.2 287.1 343.4 265.6 306.5C259.9 296.7 271.3 297.4 281.9 276.2C283.7 272.5 282.8 269.3 281.4 266.5C280 263.7 268.9 236.4 264.3 225.3C259.8 214.5 255.2 216 251.8 215.8C248.6 215.6 244.9 215.6 241.2 215.6C237.5 215.6 231.5 217 226.4 222.5C221.3 228.1 207 241.5 207 268.8C207 296.1 226.9 322.5 229.6 326.2C232.4 329.9 268.7 385.9 324.4 410C359.6 425.2 373.4 426.5 391 423.9C401.7 422.3 423.8 410.5 428.4 397.5C433 384.5 433 373.4 431.6 371.1C430.3 368.6 426.6 367.2 421.1 364.5z"/></svg></a><a class="bi-share-btn" data-share="li" href="#" target="_blank" rel="noopener" aria-label="LinkedIn’de paylaş" title="LinkedIn’de paylaş"><svg class="ic" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="3" width="18" height="18" rx="3"/><path d="M8 10v7M8 7v.01M12 17v-4a2 2 0 0 1 4 0v4M12 10v7"/></svg></a><a class="bi-share-btn" data-share="x" href="#" target="_blank" rel="noopener" aria-label="X’te paylaş" title="X’te paylaş"><svg class="ic" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 4l16 16M20 4L4 20"/></svg></a><a class="bi-share-btn" data-share="mail" href="#" target="_blank" rel="noopener" aria-label="E-posta ile gönder" title="E-posta ile gönder"><svg class="ic" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="M3 7l9 6 9-6"/></svg></a></div>
      </div>
    </article>
    <aside class="bi-aside">
      <nav class="bi-box" aria-label="İçindekiler">
        <div class="eyebrow">// BU YAZIDA</div>
        <ol class="bi-toc"><li><a href="#farki" data-n="01">Temel fark</a></li><li><a href="#ads-nasil" data-n="02">Google Ads nasıl çalışır?</a></li><li><a href="#seo-maliyet" data-n="03">SEO’nun maliyeti</a></li><li><a href="#ne-zaman-ads" data-n="04">Ne zaman reklam?</a></li><li><a href="#ne-zaman-seo" data-n="05">Ne zaman SEO?</a></li><li><a href="#yapay-zeka-etkisi" data-n="06">Yapay zekâ etkisi</a></li><li><a href="#birlikte" data-n="07">Birlikte kullanmak</a></li><li><a href="#sss" data-n="08">Sık sorulan sorular</a></li></ol>
      </nav>
      <div class="bi-box">
        <div class="eyebrow">// DİĞER YAZILAR</div>
        <ul class="bi-others"><li><a href="landing-page-rehberi"><span class="bi-oic"><svg class="ic" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 20V10M10 20V4M16 20v-7M22 20H2"/></svg></span><div><span class="d">12 Ağustos 2026</span><b>Landing Page Nedir, Nasıl Hazırlanır? Adım Adım Rehber</b><span class="bi-read">10 dk okuma</span></div></a></li><li><a href="kurumsal-web-sitesi-rehberi"><span class="bi-oic"><svg class="ic" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 20h4L19 9l-4-4L4 16v4z"/><path d="M13 7l4 4"/></svg></span><div><span class="d">2 Aralık 2026</span><b>Kurumsal Web Sitesi Yaptırmadan Önce Bilmeniz Gereken 7 Şey</b><span class="bi-read">6 dk okuma</span></div></a></li><li><a href="web-sitesi-fiyatlari"><span class="bi-oic"><svg class="ic" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 20h4L19 9l-4-4L4 16v4z"/><path d="M13 7l4 4"/></svg></span><div><span class="d">28 Kasım 2026</span><b>Web Sitesi Fiyatları 2026: Maliyeti Belirleyen 9 Faktör</b><span class="bi-read">10 dk okuma</span></div></a></li><li><a href="seo-nedir"><span class="bi-oic"><svg class="ic" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="M20 20l-4-4"/></svg></span><div><span class="d">22 Kasım 2026</span><b>SEO Nedir? 2026 İçin Sade ve Uygulanabilir Başlangıç Rehberi</b><span class="bi-read">8 dk okuma</span></div></a></li><li><a href="e-ticaret-sitesi-kurma-rehberi"><span class="bi-oic"><svg class="ic" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 9l2-5h14l2 5M3 9h18v2a3 3 0 0 1-6 0 3 3 0 0 1-6 0 3 3 0 0 1-6 0V9zM5 13v8h14v-8M10 21v-5h4v5"/></svg></span><div><span class="d">17 Kasım 2026</span><b>E-Ticaret Sitesi Kurma Rehberi 2026: Adım Adım Yol Haritası</b><span class="bi-read">10 dk okuma</span></div></a></li></ul>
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
