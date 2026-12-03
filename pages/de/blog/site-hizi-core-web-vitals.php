<!DOCTYPE html>
<html lang="de">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Core Web Vitals und Ladezeit: Leitfaden zu LCP, INP und CLS (2026)</title>
<meta name="description" content="Was sind Core Web Vitals? Schwellenwerte für LCP, INP und CLS, Messung mit PageSpeed Insights und Search Console sowie konkrete Schritte für eine schnellere Website.">
<meta name="theme-color" content="#040814">
<meta property="og:title" content="Core Web Vitals und Ladezeit: Leitfaden zu LCP, INP und CLS (2026)">
<meta property="og:description" content="Was sind Core Web Vitals? Schwellenwerte für LCP, INP und CLS, Messung mit PageSpeed Insights und Search Console sowie konkrete Schritte für eine schnellere Website.">
<meta property="og:type" content="article">
<meta property="og:url" content="https://cyftech.com.tr/de/site-hizi-core-web-vitals">
<meta property="og:site_name" content="CYF Tech">
<meta property="og:locale" content="de_DE">
<meta property="og:image" content="https://cyftech.com.tr/assets/img/og/site-hizi-core-web-vitals.jpg">
<meta property="og:image:width" content="1200">
<meta property="og:image:height" content="630">
<meta name="twitter:card" content="summary_large_image">
<link rel="canonical" href="https://cyftech.com.tr/de/site-hizi-core-web-vitals">
<script type="application/ld+json">{"@context": "https://schema.org", "@type": "BlogPosting", "headline": "Core Web Vitals und Ladezeit: Leitfaden zu LCP, INP und CLS (2026)", "description": "Was sind Core Web Vitals? Schwellenwerte für LCP, INP und CLS, Messung mit PageSpeed Insights und Search Console sowie konkrete Schritte für eine schnellere Website.", "image": "https://cyftech.com.tr/assets/img/og/site-hizi-core-web-vitals.jpg", "datePublished": "2026-10-16", "dateModified": "2026-10-16", "inLanguage": "de", "mainEntityOfPage": "https://cyftech.com.tr/de/site-hizi-core-web-vitals", "url": "https://cyftech.com.tr/de/site-hizi-core-web-vitals", "author": {"@type": "Organization", "name": "CYF Tech", "url": "https://cyftech.com.tr/", "logo": {"@type": "ImageObject", "url": "https://cyftech.com.tr/assets/img/logo/ico.png"}}, "publisher": {"@type": "Organization", "name": "CYF Tech", "url": "https://cyftech.com.tr/", "logo": {"@type": "ImageObject", "url": "https://cyftech.com.tr/assets/img/logo/ico.png"}}}</script>
<script type="application/ld+json">{"@context": "https://schema.org", "@type": "BreadcrumbList", "itemListElement": [{"@type": "ListItem", "position": 1, "name": "CYF Tech", "item": "https://cyftech.com.tr/de/"}, {"@type": "ListItem", "position": 2, "name": "Blog", "item": "https://cyftech.com.tr/de/blog"}, {"@type": "ListItem", "position": 3, "name": "Core Web Vitals und Ladezeit: Leitfaden zu LCP, INP und CLS (2026)", "item": "https://cyftech.com.tr/de/site-hizi-core-web-vitals"}]}</script>
<script type="application/ld+json">{"@context": "https://schema.org", "@type": "FAQPage", "inLanguage": "de", "mainEntity": [{"@type": "Question", "name": "Was sind Core Web Vitals?", "acceptedAnswer": {"@type": "Answer", "text": "Core Web Vitals sind drei von Google festgelegte Metriken zur Messung der echten Nutzererfahrung: LCP für die Ladegeschwindigkeit, INP für die Reaktion auf Interaktionen und CLS für die visuelle Stabilität. Sie fließen in Googles Bewertung der Nutzerfreundlichkeit von Seiten ein."}}, {"@type": "Question", "name": "Wie viele Sekunden sind ein guter LCP-Wert?", "acceptedAnswer": {"@type": "Answer", "text": "Laut Google gilt ein LCP von 2,5 Sekunden oder weniger als gut, über 4 Sekunden als schlecht. Bewertet wird anhand des 75. Perzentils echter Nutzerbesuche."}}, {"@type": "Question", "name": "Warum hat INP FID abgelöst?", "acceptedAnswer": {"@type": "Answer", "text": "FID maß nur die Verzögerung der ersten Interaktion auf der Seite, und die meisten Websites bestanden diesen Test mühelos. INP verfolgt alle Interaktionen auf der Seite und meldet eine der langsamsten; daher spiegelt es die tatsächliche Nutzererfahrung besser wider. Die Änderung trat im März 2024 in Kraft."}}, {"@type": "Question", "name": "Ist mein SEO schlecht, wenn der PageSpeed-Wert nicht 100 ist?", "acceptedAnswer": {"@type": "Answer", "text": "Nein. Der Lighthouse-Wert ist ein Labortest und kein direktes Ranking-Signal. Entscheidend ist, dass LCP, INP und CLS in den echten Nutzerdaten innerhalb der guten Schwellenwerte liegen. Eine Seite mit 85 Punkten, aber guten Felddaten ist aussagekräftiger als ein Testergebnis mit 100 Punkten."}}, {"@type": "Question", "name": "Wann wirken sich Core-Web-Vitals-Korrekturen aus?", "acceptedAnswer": {"@type": "Answer", "text": "Da die Felddaten auf den Nutzererfahrungen der letzten 28 Tage beruhen, dauert es etwa vier Wochen, bis Korrekturen vollständig in den Berichten erscheinen. In Labortests sehen Sie die Verbesserung dagegen sofort."}}]}</script>
<link rel="icon" type="image/png" href="../assets/img/logo/ico.png">
<script>try{var t=localStorage.getItem('cyf-theme')||(matchMedia('(prefers-color-scheme: light)').matches?'light':'dark');document.documentElement.setAttribute('data-theme',t);if(!sessionStorage.getItem('cyf-intro')&&!matchMedia('(prefers-reduced-motion: reduce)').matches)document.documentElement.classList.add('intro')}catch(e){}</script>
<link rel="preload" href="/assets/fonts/SpaceGrotesk-latin.woff2" as="font" type="font/woff2" crossorigin>
<link rel="preload" href="/assets/fonts/JetBrainsMono-latin.woff2" as="font" type="font/woff2" crossorigin>
<style>@font-face{font-family:'JetBrains Mono';font-style:normal;font-weight:400 700;font-display:swap;src:url(/assets/fonts/JetBrainsMono-cyrillic-ext.woff2) format('woff2');unicode-range:U+0460-052F, U+1C80-1C8A, U+20B4, U+2DE0-2DFF, U+A640-A69F, U+FE2E-FE2F}@font-face{font-family:'JetBrains Mono';font-style:normal;font-weight:400 700;font-display:swap;src:url(/assets/fonts/JetBrainsMono-cyrillic.woff2) format('woff2');unicode-range:U+0301, U+0400-045F, U+0490-0491, U+04B0-04B1, U+2116}@font-face{font-family:'JetBrains Mono';font-style:normal;font-weight:400 700;font-display:swap;src:url(/assets/fonts/JetBrainsMono-latin-ext.woff2) format('woff2');unicode-range:U+0100-02BA, U+02BD-02C5, U+02C7-02CC, U+02CE-02D7, U+02DD-02FF, U+0304, U+0308, U+0329, U+1D00-1DBF, U+1E00-1E9F, U+1EF2-1EFF, U+2020, U+20A0-20AB, U+20AD-20C4, U+2113, U+2C60-2C7F, U+A720-A7FF}@font-face{font-family:'JetBrains Mono';font-style:normal;font-weight:400 700;font-display:swap;src:url(/assets/fonts/JetBrainsMono-latin.woff2) format('woff2');unicode-range:U+0000-00FF, U+0131, U+0152-0153, U+02BB-02BC, U+02C6, U+02DA, U+02DC, U+0304, U+0308, U+0329, U+2000-206F, U+20AC, U+2122, U+2191, U+2193, U+2212, U+2215, U+FEFF, U+FFFD}@font-face{font-family:'Space Grotesk';font-style:normal;font-weight:400 700;font-display:swap;src:url(/assets/fonts/SpaceGrotesk-latin-ext.woff2) format('woff2');unicode-range:U+0100-02BA, U+02BD-02C5, U+02C7-02CC, U+02CE-02D7, U+02DD-02FF, U+0304, U+0308, U+0329, U+1D00-1DBF, U+1E00-1E9F, U+1EF2-1EFF, U+2020, U+20A0-20AB, U+20AD-20C4, U+2113, U+2C60-2C7F, U+A720-A7FF}@font-face{font-family:'Space Grotesk';font-style:normal;font-weight:400 700;font-display:swap;src:url(/assets/fonts/SpaceGrotesk-latin.woff2) format('woff2');unicode-range:U+0000-00FF, U+0131, U+0152-0153, U+02BB-02BC, U+02C6, U+02DA, U+02DC, U+0304, U+0308, U+0329, U+2000-206F, U+20AC, U+2122, U+2191, U+2193, U+2212, U+2215, U+FEFF, U+FFFD}</style>
<link rel="stylesheet" href="../assets/css/site.css?v=20261203g">
<link rel="stylesheet" href="../assets/css/blog.css?v=20261203g">
<link rel="stylesheet" href="../assets/css/theme-light.css?v=20261203g">
<script src="../assets/js/site.js?v=20261203g" defer></script>
<script src="../assets/js/ambient.js?v=20261203g" defer></script>
<link rel="alternate" hreflang="tr" href="https://cyftech.com.tr/site-hizi-core-web-vitals">
<link rel="alternate" hreflang="en" href="https://cyftech.com.tr/en/site-hizi-core-web-vitals">
<link rel="alternate" hreflang="de" href="https://cyftech.com.tr/de/site-hizi-core-web-vitals">
<link rel="alternate" hreflang="ar" href="https://cyftech.com.tr/ar/site-hizi-core-web-vitals">
<link rel="alternate" hreflang="zh" href="https://cyftech.com.tr/zh/site-hizi-core-web-vitals">
<link rel="alternate" hreflang="ru" href="https://cyftech.com.tr/ru/site-hizi-core-web-vitals">
<link rel="alternate" hreflang="x-default" href="https://cyftech.com.tr/site-hizi-core-web-vitals">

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
<a class="sr-only" href="#icerik">Zum Inhalt springen</a>
<header class="site-head">
  <a class="logo" href="./" aria-label="CYFTECH ana sayfa" translate="no"><span class="logo-word">CYF<span>TECH</span></span></a>
  <nav class="nav" aria-label="Hauptmenü">
    <div class="nav-dd">
      <button type="button" aria-haspopup="true">Leistungen <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M6 9l6 6 6-6"/></svg></button>
      <div class="dd-menu"><a href="web-cozumleri"><svg class="ic dd-ic" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="4" width="18" height="16" rx="2"/><path d="M3 9h18M8 14l-2 2 2 2M16 14l2 2-2 2"/></svg><span class="num">01</span><span><b>Weblösungen</b><small>Webdesign, Software, E-Commerce und SEO – alles aus einer Hand.</small></span></a><a href="masaustu-uygulamalar"><svg class="ic dd-ic" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="2" y="4" width="20" height="13" rx="2"/><path d="M8 21h8M12 17v4"/></svg><span class="num">02</span><span><b>Desktop-Apps</b><small>Maßgeschneiderte Desktop-Software, die auch offline funktioniert.</small></span></a><a href="mobil-uygulamalar"><svg class="ic dd-ic" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="6" y="2" width="12" height="20" rx="3"/><path d="M11 18h2"/></svg><span class="num">03</span><span><b>Mobile Apps</b><small>Schnelle, benutzerfreundliche Apps für iOS und Android.</small></span></a></div>
    </div>
    <a href="projelerimiz">Projekte</a>
    <a href="referanslar">Referenzen</a>
    <a href="blog" aria-current="page">Blog</a>
    <a href="hakkimizda">Über uns</a>
    <a href="iletisim">Kontakt</a>
  </nav>
  <div class="head-actions">
    <div class="lang-dd" translate="no">
      <button type="button" class="icon-btn lang-btn" aria-haspopup="true" aria-expanded="false" aria-label="Sprache wählen"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M3 12h18M12 3a14 14 0 0 1 0 18M12 3a14 14 0 0 0 0 18"/></svg><span data-lang-cur>DE</span></button>
      <div class="lang-menu"><a href="../site-hizi-core-web-vitals" hreflang="tr" lang="tr" data-lang="tr"><b>TR</b><span>Türkçe</span></a><a href="../en/site-hizi-core-web-vitals" hreflang="en" lang="en" data-lang="en"><b>EN</b><span>English</span></a><a href="site-hizi-core-web-vitals" hreflang="de" lang="de" data-lang="de" aria-current="true"><b>DE</b><span>Deutsch</span></a><a href="../ar/site-hizi-core-web-vitals" hreflang="ar" lang="ar" data-lang="ar"><b>AR</b><span>العربية</span></a><a href="../zh/site-hizi-core-web-vitals" hreflang="zh" lang="zh" data-lang="zh"><b>ZH</b><span>中文</span></a><a href="../ru/site-hizi-core-web-vitals" hreflang="ru" lang="ru" data-lang="ru"><b>RU</b><span>Русский</span></a></div>
    </div>
    <button type="button" class="icon-btn theme-btn" aria-label="Hell-/Dunkelmodus" title="Hell-/Dunkelmodus"><svg class="i-sun" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" aria-hidden="true"><circle cx="12" cy="12" r="4"/><path d="M12 2v2M12 20v2M4.9 4.9l1.4 1.4M17.7 17.7l1.4 1.4M2 12h2M20 12h2M4.9 19.1l1.4-1.4M17.7 6.3l1.4-1.4"/></svg><svg class="i-moon" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 14.5A8 8 0 0 1 9.5 4a8 8 0 1 0 10.5 10.5z"/></svg></button>
    <a class="btn btn-primary btn-sm" href="iletisim">Angebot anfragen<svg class="ic ic-dir" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg></a>
    <button class="menu-btn" type="button" aria-label="Menü öffnen" data-label-open="Menü öffnen" data-label-close="Menü schließen" aria-expanded="false" aria-controls="mnav"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" aria-hidden="true"><path d="M4 7h16M4 12h16M4 17h16"/></svg></button>
  </div>
  
</header>
<nav class="mnav" id="mnav" aria-label="Mobiles Menü">
  <a href="./">Startseite</a>
  <div class="mnav-label">LEISTUNGEN</div>
  <a href="web-cozumleri"><svg class="ic" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="4" width="18" height="16" rx="2"/><path d="M3 9h18M8 14l-2 2 2 2M16 14l2 2-2 2"/></svg>Weblösungen</a><a href="masaustu-uygulamalar"><svg class="ic" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="2" y="4" width="20" height="13" rx="2"/><path d="M8 21h8M12 17v4"/></svg>Desktop-Apps</a><a href="mobil-uygulamalar"><svg class="ic" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="6" y="2" width="12" height="20" rx="3"/><path d="M11 18h2"/></svg>Mobile Apps</a>
  <div class="mnav-label">UNTERNEHMEN</div>
  <a href="projelerimiz">Projekte</a>
  <a href="referanslar">Referenzen</a>
  <a href="blog" aria-current="page">Blog</a>
  <a href="hakkimizda">Über uns</a>
  <a href="iletisim">Kontakt</a>
  <a class="btn btn-primary" href="iletisim">Angebot anfragen<svg class="ic ic-dir" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg></a>
</nav>
<main id="icerik">
<section class="page-hero" style="padding-bottom:48px">
  <div class="floor" aria-hidden="true"><div><div></div></div></div>
  <div class="wrap">
    <div class="crumbs"><a href="./">CYF TECH</a><span>/</span><a href="blog">BLOG</a><span>/</span><span>SEO</span></div>
    <h1 class="h1" style="max-width:900px">Core Web Vitals und Ladezeit: Leitfaden zu LCP, INP und CLS.</h1>
    <div class="bi-meta"><div class="bi-tag"><svg class="ic" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 12V4a1 1 0 0 1 1-1h8l9 9-9 9-9-9z"/><circle cx="8" cy="8" r="1.5"/></svg>SEO</div><div><svg class="ic" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="5" width="18" height="16" rx="2"/><path d="M3 10h18M8 3v4M16 3v4"/></svg><time datetime="2026-10-16">16 Ekim 2026</time></div><div><svg class="ic" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg>10 Min. Lesezeit</div></div>
  </div>
</section>

<section class="section-tight" style="padding-top:0">
  <div class="wrap bi-grid">
    <article class="article">
      <div class="article-img"><img src="../assets/img/blog/site-hizi-core-web-vitals.webp" alt=""></div>
      <p class="bi-lead">Ein Besucher kommt auf Ihre Website, aber die Seite lädt nicht; er tippt auf einen Button, aber nichts passiert; er beginnt zu lesen, und der Text rutscht nach unten. Jede dieser drei kleinen Enttäuschungen hat bei Google einen Namen: <b>Core Web Vitals</b>. Der klarste Weg, die Ladezeit zu messen und zu verbessern, führt über diese drei Metriken.</p>
      <p>In diesem Beitrag erklären wir, was Core Web Vitals sind, welche aktuellen „guten“ Schwellenwerte für LCP, INP und CLS gelten, mit welchen Tools und wie Sie diese Werte richtig messen und welche Verbesserungen bei jeder Metrik am meisten bewirken.</p>
      <p>Auch ohne eigenes Technikteam können Sie am Ende des Beitrags den Zustand Ihrer Website selbst prüfen und Ihrer Agentur oder Ihrem Entwickler die richtigen Fragen stellen.</p>
      <h2 id="neden" class="bi-h2" data-n="01">Warum ist Ladezeit ein Thema für Kunden und für SEO?</h2>
      <p>Eine langsame Website kostet zuerst Nutzer. Wer bei mobiler Verbindung ein paar Sekunden auf einen leeren Bildschirm starrt, kehrt zur Suche zurück und klickt auf das nächste Ergebnis. Bei Traffic, den Sie über Anzeigen einkaufen, ist das direkter Geldverlust.</p>
      <p>Auf Googles Seite gehören Core Web Vitals im Rahmen der „Nutzerfreundlichkeit von Seiten“ zu den Signalen, die die Ranking-Systeme berücksichtigen. Google Search Central sagt das ausdrücklich; im selben Dokument wird aber betont, dass die Relevanz der Inhalte weiterhin weit wichtiger ist. Eine schnelle Seite mit schwachem Inhalt steigt also nicht nach oben; zwischen zwei Seiten ähnlicher Qualität kann die Nutzererfahrung jedoch den Unterschied machen.</p>
      <blockquote><div class="bi-q"><svg class="ic" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M9 7H5a1 1 0 0 0-1 1v4a1 1 0 0 0 1 1h3v1a3 3 0 0 1-3 3M19 7h-4a1 1 0 0 0-1 1v4a1 1 0 0 0 1 1h3v1a3 3 0 0 1-3 3"/></svg></div>Geschwindigkeit allein macht Sie nicht zur Nummer eins – aber Langsamkeit wirft Sie leicht zurück.</blockquote>
      <h2 id="metrikler" class="bi-h2" data-n="02">Core-Web-Vitals-Metriken und Schwellenwerte 2026</h2>
      <p>Core Web Vitals bestehen aus drei Metriken. Jede misst einen anderen Aspekt der Nutzererfahrung: Laden, Interaktion und visuelle Stabilität.</p>
      <table>
        <thead><tr><th>Metrik</th><th>Was wird gemessen?</th><th>Gut</th><th>Verbesserungswürdig</th><th>Schlecht</th></tr></thead>
        <tbody>
          <tr><td><b>LCP</b> (Largest Contentful Paint)</td><td>Zeit, bis das größte Bild oder der größte Textblock der Seite auf dem Bildschirm erscheint</td><td>≤ 2,5 s</td><td>2,5–4 s</td><td>&gt; 4 s</td></tr>
          <tr><td><b>INP</b> (Interaction to Next Paint)</td><td>Zeit, bis die Seite auf Klicks, Tippen und Tastenanschläge sichtbar reagiert</td><td>≤ 200 ms</td><td>200–500 ms</td><td>&gt; 500 ms</td></tr>
          <tr><td><b>CLS</b> (Cumulative Layout Shift)</td><td>Unerwartetes Verrutschen von Elementen beim Laden und während der Nutzung</td><td>≤ 0,1</td><td>0,1–0,25</td><td>&gt; 0,25</td></tr>
        </tbody>
      </table>
      <p>Ein wichtiges Detail: Google bewertet diese Werte anhand des <b>75. Perzentils echter Nutzer</b>. Mindestens 75 Prozent der Besuche müssen also innerhalb des „guten“ Schwellenwerts liegen. Damit eine Seite die Core Web Vitals besteht, müssen alle drei Metriken gut sein; ist eine schlecht, wird kein Durchschnitt gebildet.</p>
      <div class="bi-note"><svg class="ic" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M13 2L4 14h7l-1 8 9-12h-7l1-8z"/></svg><div><b>Falls Sie noch FID sehen:</b> INP hat im März 2024 FID (First Input Delay) als Interaktionsmetrik abgelöst. FID betrachtete nur die Verzögerung der ersten Interaktion, INP berücksichtigt alle Interaktionen auf der Seite und ist daher anspruchsvoller. Websites, die in alten Berichten bei FID „gut“ aussahen, können bei INP scheitern.</div></div>
      <h2 id="olcum" class="bi-h2" data-n="03">Wie misst man Core Web Vitals: Felddaten und Labordaten</h2>
      <p>Der häufigste Fehler beim Messen ist, eine Entscheidung anhand eines einzigen PageSpeed-Werts zu treffen. Es gibt zwei Arten von Daten, und sie sagen Unterschiedliches aus:</p>
      <ul class="bi-list">
        <li><svg class="ic" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12l5 5 9-10"/></svg><span><b>Felddaten (Field Data):</b> Daten des Chrome UX Report (CrUX), gesammelt aus echten Erfahrungen von Chrome-Nutzern. Diese Daten berücksichtigt Google im Ranking; sie spiegeln die letzten 28 Tage wider.</span></li>
        <li><svg class="ic" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12l5 5 9-10"/></svg><span><b>Labordaten (Lab Data):</b> Ein Lighthouse-Test auf einem einzelnen simulierten Gerät mit simulierter Verbindung. Ideal zur Diagnose, zeigt aber nicht exakt die echte Nutzererfahrung. INP kann er nicht direkt messen; stattdessen betrachtet man die Total Blocking Time (TBT).</span></li>
      </ul>
      <h3>Welches Tool wofür?</h3>
      <ul class="bi-list">
        <li><svg class="ic" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12l5 5 9-10"/></svg><span><b>PageSpeed Insights:</b> Zeigt für eine einzelne URL Feld- und Labordaten zusammen. Maßgeblich ist der obere Bereich zur „Erfahrung echter Nutzer“.</span></li>
        <li><svg class="ic" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12l5 5 9-10"/></svg><span><b>Search Console — Core-Web-Vitals-Bericht:</b> Teilt Ihre gesamte Website in Gruppen ähnlicher Seiten und zeigt, welche URLs auf Mobilgeräten und Desktop schlecht abschneiden.</span></li>
        <li><svg class="ic" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12l5 5 9-10"/></svg><span><b>Chrome DevTools (Performance-Panel):</b> Das Entwicklerwerkzeug, um die Ursache langsamer Interaktionen und Verschiebungen Zeile für Zeile zu finden.</span></li>
        <li><svg class="ic" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12l5 5 9-10"/></svg><span><b>web-vitals-Bibliothek:</b> Googles kleine JavaScript-Bibliothek, um echte Nutzermessungen an Ihr eigenes Analysetool zu senden.</span></li>
      </ul>
      <div class="bi-note"><svg class="ic" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 3l8 3v6c0 4.5-3.4 8.3-8 9-4.6-.7-8-4.5-8-9V6l8-3z"/><path d="M9 12l2 2 4-4"/></svg><div><b>Achtung:</b> Bei neuen Websites mit wenig Traffic gibt es womöglich keine CrUX-Daten. Arbeiten Sie dann mit Labordaten, testen Sie aber unbedingt auch manuell auf einem Android-Smartphone der Mittelklasse mit mobiler Verbindung.</div></div>
      <h2 id="lcp" class="bi-h2" data-n="04">LCP verbessern: den Hauptinhalt schneller zeigen</h2>
      <p>Auf den meisten Unternehmenswebsites ist das LCP-Element das große Bild im oberen Bereich (Hero) oder die Hauptüberschrift. Die LCP-Zeit setzt sich aus vier Teilen zusammen: erste Serverantwort (TTFB), Entdecken der Ressource, Herunterladen der Ressource und Rendern. In dieser Reihenfolge wird auch optimiert.</p>
      <ul class="bi-list">
        <li><svg class="ic" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12l5 5 9-10"/></svg><span><b>Serverantwort beschleunigen:</b> web.dev wertet eine TTFB von 0,8 Sekunden oder weniger als gut. Seiten-Caching, gutes Hosting und ein CDN senken diese Zeit deutlich.</span></li>
        <li><svg class="ic" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12l5 5 9-10"/></svg><span><b>LCP-Bild früh auffindbar machen:</b> Binden Sie das Bild direkt im HTML ein, nicht als CSS-Hintergrund oder per JavaScript, und priorisieren Sie es mit fetchpriority="high".</span></li>
        <li><svg class="ic" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12l5 5 9-10"/></svg><span><b>Kein Lazy Loading für das obere Bild:</b> Lazy Loading ist für Bilder unterhalb des sichtbaren Bereichs gedacht; beim Hauptbild verzögert es den LCP.</span></li>
        <li><svg class="ic" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12l5 5 9-10"/></svg><span><b>Bild verkleinern:</b> Mit WebP- oder AVIF-Format, passender Größe und srcset vermeiden Sie unnötig große Downloads auf Mobilgeräten.</span></li>
        <li><svg class="ic" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12l5 5 9-10"/></svg><span><b>Render-blockierende Ressourcen reduzieren:</b> Kritisches CSS vorziehen, ungenutztes CSS und synchron geladene Skripte entfernen, bei Schriften font-display: swap verwenden.</span></li>
      </ul>
      <p>Den Einfluss von Hosting-Entscheidungen auf die Ladezeit haben wir unter <a href="alan-adi-ve-hosting-secimi">Domain- und Hostingwahl</a> in einem eigenen Beitrag behandelt.</p>
      <h2 id="inp" class="bi-h2" data-n="05">INP verbessern: sofort auf Klicks reagieren</h2>
      <p>INP-Probleme entstehen meist, weil der Hauptthread (Main Thread) des Browsers mit JavaScript beschäftigt ist. Der Nutzer tippt auf das Menü, doch die Reaktion verzögert sich, weil der Browser gerade ein Analyseskript oder umfangreichen Slider-Code ausführt.</p>
      <ul class="bi-list">
        <li><svg class="ic" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12l5 5 9-10"/></svg><span><b>Lange Tasks aufteilen:</b> Zerlegen Sie JavaScript-Tasks über 50 ms; geben Sie dem Nutzer zuerst visuelles Feedback und erledigen Sie die schwere Arbeit danach.</span></li>
        <li><svg class="ic" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12l5 5 9-10"/></svg><span><b>Drittanbieter-Skripte prüfen:</b> Chat-Bubbles, Heatmap-Tools sowie mehrere Werbe- und Analyse-Tags sind die häufigsten INP-Übeltäter. Behalten Sie nur, was Sie wirklich nutzen, und laden Sie den Rest verzögert.</span></li>
        <li><svg class="ic" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12l5 5 9-10"/></svg><span><b>DOM klein halten:</b> Auf Seiten mit Tausenden Elementen wird das Neuzeichnen nach jeder Interaktion teuer.</span></li>
        <li><svg class="ic" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12l5 5 9-10"/></svg><span><b>Plugin- und Theme-Last reduzieren:</b> Ungenutzter Code, den fertige Themes auf jeder Seite laden, verlangsamt Interaktionen vor allem auf schwächeren Smartphones.</span></li>
      </ul>
      <p>Hier wird die Wahl der Plattform entscheidend. Den Unterschied zwischen einer Website, die mit Plugins wächst, und einer schlanken, bedarfsgerecht programmierten Website haben wir im Beitrag <a href="wordpress-mi-ozel-yazilim-mi">WordPress oder individuelle Software</a> ausführlich.</p>
      <h2 id="cls" class="bi-h2" data-n="06">CLS verbessern: Verrutschen der Seite verhindern</h2>
      <p>Wenn die Zeile, die Sie gerade lesen, plötzlich nach unten rutscht oder der Button genau beim Klicken seine Position ändert – genau das misst CLS. Zum Glück sind die Lösungen meist einfach:</p>
      <ul class="bi-list">
        <li><svg class="ic" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12l5 5 9-10"/></svg><span><b>Bildern und Videos Abmessungen geben:</b> Mit den Attributen width und height oder CSS aspect-ratio reserviert der Browser den Platz im Voraus.</span></li>
        <li><svg class="ic" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12l5 5 9-10"/></svg><span><b>Feste Flächen für Anzeigen, Banner und eingebettete Inhalte reservieren:</b> Nachträglich geladene Cookie-Hinweise oder Aktionsleisten sollten den Inhalt nicht verschieben, sondern als Overlay darüber erscheinen.</span></li>
        <li><svg class="ic" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12l5 5 9-10"/></svg><span><b>Schriftwechsel abfedern:</b> Laden Sie die Webschrift vorab und halten Sie die Maße der Fallback-Schrift möglichst ähnlich.</span></li>
        <li><svg class="ic" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12l5 5 9-10"/></svg><span><b>Für Animationen transform nutzen:</b> Animieren Sie mit transform und opacity statt mit layoutwirksamen Eigenschaften wie top, left oder height.</span></li>
      </ul>
      <div class="bi-note"><svg class="ic" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M13 2L4 14h7l-1 8 9-12h-7l1-8z"/></svg><div><b>Schnelltest:</b> Öffnen Sie Ihre Website auf dem Smartphone mit langsamer Verbindung und beobachten Sie die ersten drei Sekunden genau. Jedes Springen, das Sie mit bloßem Auge sehen, schlägt sich in Ihrem CLS-Wert nieder.</div></div>
      <h2 id="platform" class="bi-h2" data-n="07">Die häufigsten Geschwindigkeitsprobleme nach Website-Typ</h2>
      <p>Nicht jede Website ist aus demselben Grund langsam. Zusammengefasst nach Website-Typ sieht das Bild aus unseren Projekten so aus:</p>
      <table>
        <thead><tr><th>Website-Typ</th><th>Häufigstes Problem</th><th>Wo zuerst nachsehen</th></tr></thead>
        <tbody>
          <tr><td>Unternehmenswebsite mit Fertig-Theme</td><td>Schweres Theme, viele Plugins, große Slider-Bilder</td><td>Ungenutzte Plugins, Größe des Hauptbilds, Seiten-Caching</td></tr>
          <tr><td>E-Commerce-Website</td><td>Produktbilder, Filter, viele Tracking- und Marketing-Tags</td><td>LCP der Kategorieseite, Drittanbieter-Skripte, INP der Warenkorb-Interaktionen</td></tr>
          <tr><td>Single-Page-Application (React, Vue usw.)</td><td>Große JavaScript-Bundles, Inhalte entstehen spät im Browser</td><td>Serverseitiges Rendering oder Pre-Rendering, Code-Splitting</td></tr>
          <tr><td>News- und Blog-Website</td><td>Nachträglich geladene Werbeflächen verschieben den Inhalt</td><td>Reservierte feste Flächen für Werbeplätze, CLS</td></tr>
        </tbody>
      </table>
      <p>Diese Tabelle ist ein Ausgangspunkt; eine sichere Diagnose erfolgt immer durch Messung. Dennoch spart es Zeit im Gespräch mit dem Entwickler, zu wissen, wo das Problem wahrscheinlich liegt. Ist zum Beispiel in einem Onlineshop die Produktdetailseite schnell, die Kategorieseite aber langsam, liegt es meist daran, dass Dutzende gelistete Bilder gleichzeitig und in voller Größe geladen werden.</p>
      <p>Wenn Sie ein schnelles, leichtes Erlebnis anstreben, das sich wie eine mobile App anfühlt, sollte das bereits in der Designphase besprochen werden. Jede nachträglich hinzugefügte „kleine“ Funktion zehrt am Performance-Budget.</p>
      <h2 id="plan" class="bi-h2" data-n="08">Schritt-für-Schritt-Plan für eine schnellere Website</h2>
      <p>Statt alles gleichzeitig zu beheben, beginnen Sie mit dem, was am meisten bewirkt:</p>
      <ul class="bi-list">
        <li><svg class="ic" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12l5 5 9-10"/></svg><span><b>Schritt 1 —</b> Öffnen Sie in der Search Console den Core-Web-Vitals-Bericht und listen Sie die Seitengruppen auf, die mobil als „schlecht“ eingestuft sind.</span></li>
        <li><svg class="ic" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12l5 5 9-10"/></svg><span><b>Schritt 2 —</b> Testen Sie aus jeder Gruppe eine Beispiel-URL in PageSpeed Insights und notieren Sie, welche Metrik hakt.</span></li>
        <li><svg class="ic" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12l5 5 9-10"/></svg><span><b>Schritt 3 —</b> Lösen Sie zuerst Probleme auf Template-Ebene: Hunderte Seiten mit demselben Template werden mit einer einzigen Korrektur besser.</span></li>
        <li><svg class="ic" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12l5 5 9-10"/></svg><span><b>Schritt 4 —</b> Setzen Sie schnelle Erfolge wie Bilder, Caching und CDN um; gehen Sie danach JavaScript und Drittanbieter-Skripte an.</span></li>
        <li><svg class="ic" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12l5 5 9-10"/></svg><span><b>Schritt 5 —</b> Klicken Sie in der Search Console auf „Fehlerbehebung überprüfen“ und warten Sie, bis sich die Felddaten innerhalb von 28 Tagen aktualisieren.</span></li>
      </ul>
      <p>Geschwindigkeit ist kein einmaliges Projekt, sondern ein Budget, das ständig verteidigt werden muss. Ein neues Plugin, ein großes Bild oder ein zusätzlicher Tracking-Code können die Erfolge in wenigen Wochen zunichtemachen. Fragen Sie daher vor jeder neuen Funktion: „Wie stark verlangsamt das die Seite?“ Wenn Sie die Rolle der Geschwindigkeit für die Sichtbarkeit in der Suche im größeren Zusammenhang sehen möchten, werfen Sie auch einen Blick auf <a href="teknik-seo-kontrol-listesi">unsere Checkliste für technisches SEO</a> – es lohnt sich.</p>
      <div class="bi-check">
        <div class="eyebrow">// CHECKLISTE LADEZEIT</div>
        <ul class="bi-list"><li><svg class="ic" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12l5 5 9-10"/></svg><span>Liegt der LCP auf Mobilgeräten unter 2,5 Sekunden?</span></li><li><svg class="ic" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12l5 5 9-10"/></svg><span>Liegt der INP unter 200 ms, und wurden unnötige Drittanbieter-Skripte entfernt?</span></li><li><svg class="ic" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12l5 5 9-10"/></svg><span>Liegt der CLS unter 0,1, und haben alle Bilder definierte Abmessungen?</span></li><li><svg class="ic" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12l5 5 9-10"/></svg><span>Wird das Hauptbild ohne Lazy Loading und priorisiert geladen?</span></li><li><svg class="ic" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12l5 5 9-10"/></svg><span>Sind die Bilder im WebP-/AVIF-Format und in passender Größe?</span></li><li><svg class="ic" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12l5 5 9-10"/></svg><span>Sind Seiten-Caching, Komprimierung und CDN aktiv?</span></li><li><svg class="ic" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12l5 5 9-10"/></svg><span>Wird der Core-Web-Vitals-Bericht in der Search Console regelmäßig überwacht?</span></li></ul>
      </div>
      <h2 id="sss" class="bi-h2" data-n="09">Häufig gestellte Fragen</h2>
      <div class="bi-faq"><details class="bi-faq-i"><summary>Was sind Core Web Vitals?</summary><p>Core Web Vitals sind drei von Google festgelegte Metriken zur Messung der echten Nutzererfahrung: LCP für die Ladegeschwindigkeit, INP für die Reaktion auf Interaktionen und CLS für die visuelle Stabilität. Sie fließen in Googles Bewertung der Nutzerfreundlichkeit von Seiten ein.</p></details><details class="bi-faq-i"><summary>Wie viele Sekunden sind ein guter LCP-Wert?</summary><p>Laut Google gilt ein LCP von 2,5 Sekunden oder weniger als gut, über 4 Sekunden als schlecht. Bewertet wird anhand des 75. Perzentils echter Nutzerbesuche.</p></details><details class="bi-faq-i"><summary>Warum hat INP FID abgelöst?</summary><p>FID maß nur die Verzögerung der ersten Interaktion auf der Seite, und die meisten Websites bestanden diesen Test mühelos. INP verfolgt alle Interaktionen auf der Seite und meldet eine der langsamsten; daher spiegelt es die tatsächliche Nutzererfahrung besser wider. Die Änderung trat im März 2024 in Kraft.</p></details><details class="bi-faq-i"><summary>Ist mein SEO schlecht, wenn der PageSpeed-Wert nicht 100 ist?</summary><p>Nein. Der Lighthouse-Wert ist ein Labortest und kein direktes Ranking-Signal. Entscheidend ist, dass LCP, INP und CLS in den echten Nutzerdaten innerhalb der guten Schwellenwerte liegen. Eine Seite mit 85 Punkten, aber guten Felddaten ist aussagekräftiger als ein Testergebnis mit 100 Punkten.</p></details><details class="bi-faq-i"><summary>Wann wirken sich Core-Web-Vitals-Korrekturen aus?</summary><p>Da die Felddaten auf den Nutzererfahrungen der letzten 28 Tage beruhen, dauert es etwa vier Wochen, bis Korrekturen vollständig in den Berichten erscheinen. In Labortests sehen Sie die Verbesserung dagegen sofort.</p></details></div>
      <h2 id="sonuc">Fazit</h2>
      <p>Core Web Vitals reduzieren das Gefühl, das Ihre Website beim Besucher hinterlässt, auf drei Zahlen: Der Hauptinhalt soll in 2,5 Sekunden sichtbar sein, jeder Klick in 200 Millisekunden eine Reaktion finden und die Seite um weniger als 0,1 verrutschen. Diese Ziele erfordern meist keinen teuren Neubau, sondern eine richtige Diagnose und disziplinierte kleine Korrekturen.</p>
      <p>Die von CYF Tech entwickelten <a href="web-cozumleri">Websites und Webanwendungen</a> konzipieren wir von Anfang an mit einem Performance-Budget; bei bestehenden Websites übernehmen wir Core-Web-Vitals-Analysen und -Optimierungen. Wenn Sie gemeinsam herausfinden möchten, warum Ihre Website langsam ist, <a href="iletisim">kontaktieren Sie uns</a>.</p>
      <div class="bi-src"><div class="eyebrow">// QUELLEN</div><ol><li><a href="https://web.dev/articles/vitals" target="_blank" rel="noopener nofollow">web.dev — Web Vitals</a></li><li><a href="https://web.dev/articles/defining-core-web-vitals-thresholds" target="_blank" rel="noopener nofollow">web.dev — How the Core Web Vitals metrics thresholds were defined</a></li><li><a href="https://web.dev/articles/lcp" target="_blank" rel="noopener nofollow">web.dev — Largest Contentful Paint (LCP)</a></li><li><a href="https://web.dev/articles/inp" target="_blank" rel="noopener nofollow">web.dev — Interaction to Next Paint (INP)</a></li><li><a href="https://web.dev/articles/cls" target="_blank" rel="noopener nofollow">web.dev — Cumulative Layout Shift (CLS)</a></li><li><a href="https://web.dev/articles/ttfb" target="_blank" rel="noopener nofollow">web.dev — Time to First Byte (TTFB)</a></li><li><a href="https://developers.google.com/search/docs/appearance/core-web-vitals" target="_blank" rel="noopener nofollow">Google Search Central — Understanding Core Web Vitals and Google search results</a></li><li><a href="https://developers.google.com/search/docs/appearance/page-experience" target="_blank" rel="noopener nofollow">Google Search Central — Understanding page experience</a></li></ol></div>
      <div class="bi-foot">
        <a class="bi-back" href="blog"><svg class="ic" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M19 12H5M11 6l-6 6 6 6"/></svg>Alle Beiträge</a>
        <div class="bi-share"><div class="bi-share-l"><svg class="ic" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="18" cy="5" r="3"/><circle cx="6" cy="12" r="3"/><circle cx="18" cy="19" r="3"/><path d="M8.6 13.5l6.8 4M15.4 6.5l-6.8 4"/></svg>Teilen</div><a class="bi-share-btn" data-share="wa" href="#" target="_blank" rel="noopener" aria-label="Per WhatsApp teilen" title="Per WhatsApp teilen"><svg width="18" height="18" viewBox="0 0 640 640" fill="currentColor" aria-hidden="true"><path d="M476.9 161.1C435 119.1 379.2 96 319.9 96C197.5 96 97.9 195.6 97.9 318C97.9 357.1 108.1 395.3 127.5 429L96 544L213.7 513.1C246.1 530.8 282.6 540.1 319.8 540.1L319.9 540.1C442.2 540.1 544 440.5 544 318.1C544 258.8 518.8 203.1 476.9 161.1zM319.9 502.7C286.7 502.7 254.2 493.8 225.9 477L219.2 473L149.4 491.3L168 423.2L163.6 416.2C145.1 386.8 135.4 352.9 135.4 318C135.4 216.3 218.2 133.5 320 133.5C369.3 133.5 415.6 152.7 450.4 187.6C485.2 222.5 506.6 268.8 506.5 318.1C506.5 419.9 421.6 502.7 319.9 502.7zM421.1 364.5C415.6 361.7 388.3 348.3 383.2 346.5C378.1 344.6 374.4 343.7 370.7 349.3C367 354.9 356.4 367.3 353.1 371.1C349.9 374.8 346.6 375.3 341.1 372.5C308.5 356.2 287.1 343.4 265.6 306.5C259.9 296.7 271.3 297.4 281.9 276.2C283.7 272.5 282.8 269.3 281.4 266.5C280 263.7 268.9 236.4 264.3 225.3C259.8 214.5 255.2 216 251.8 215.8C248.6 215.6 244.9 215.6 241.2 215.6C237.5 215.6 231.5 217 226.4 222.5C221.3 228.1 207 241.5 207 268.8C207 296.1 226.9 322.5 229.6 326.2C232.4 329.9 268.7 385.9 324.4 410C359.6 425.2 373.4 426.5 391 423.9C401.7 422.3 423.8 410.5 428.4 397.5C433 384.5 433 373.4 431.6 371.1C430.3 368.6 426.6 367.2 421.1 364.5z"/></svg></a><a class="bi-share-btn" data-share="li" href="#" target="_blank" rel="noopener" aria-label="Auf LinkedIn teilen" title="Auf LinkedIn teilen"><svg class="ic" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="3" width="18" height="18" rx="3"/><path d="M8 10v7M8 7v.01M12 17v-4a2 2 0 0 1 4 0v4M12 10v7"/></svg></a><a class="bi-share-btn" data-share="x" href="#" target="_blank" rel="noopener" aria-label="Auf X teilen" title="Auf X teilen"><svg class="ic" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 4l16 16M20 4L4 20"/></svg></a><a class="bi-share-btn" data-share="mail" href="#" target="_blank" rel="noopener" aria-label="Per E-Mail senden" title="Per E-Mail senden"><svg class="ic" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="M3 7l9 6 9-6"/></svg></a></div>
      </div>
    </article>
    <aside class="bi-aside">
      <nav class="bi-box" aria-label="Inhalt">
        <div class="eyebrow">// IN DIESEM BEITRAG</div>
        <ol class="bi-toc"><li><a href="#neden" data-n="01">Warum ist das wichtig?</a></li><li><a href="#metrikler" data-n="02">LCP, INP und CLS</a></li><li><a href="#olcum" data-n="03">Wie misst man?</a></li><li><a href="#lcp" data-n="04">LCP verbessern</a></li><li><a href="#inp" data-n="05">INP verbessern</a></li><li><a href="#cls" data-n="06">CLS verbessern</a></li><li><a href="#platform" data-n="07">Probleme nach Website-Typ</a></li><li><a href="#plan" data-n="08">Optimierungsplan</a></li><li><a href="#sss" data-n="09">Häufig gestellte Fragen</a></li></ol>
      </nav>
      <div class="bi-box">
        <div class="eyebrow">// WEITERE BEITRÄGE</div>
        <ul class="bi-others"><li><a href="seo-nedir"><span class="bi-oic"><svg class="ic" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="M20 20l-4-4"/></svg></span><div><span class="d">22 Kasım 2026</span><b>SEO Nedir? 2026 İçin Sade ve Uygulanabilir Başlangıç Rehberi</b><span class="bi-read">8 dk okuma</span></div></a></li><li><a href="yerel-seo-google-isletme-profili"><span class="bi-oic"><svg class="ic" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="M20 20l-4-4"/></svg></span><div><span class="d">29 Ekim 2026</span><b>Yerel SEO ve Google İşletme Profili: Haritalarda Öne Çıkma Rehberi</b><span class="bi-read">8 dk okuma</span></div></a></li><li><a href="teknik-seo-kontrol-listesi"><span class="bi-oic"><svg class="ic" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="M20 20l-4-4"/></svg></span><div><span class="d">4 Eylül 2026</span><b>Teknik SEO Kontrol Listesi 2026: Sitenizi Denetlemek İçin 30 Madde</b><span class="bi-read">8 dk okuma</span></div></a></li><li><a href="kurumsal-web-sitesi-rehberi"><span class="bi-oic"><svg class="ic" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 20h4L19 9l-4-4L4 16v4z"/><path d="M13 7l4 4"/></svg></span><div><span class="d">2 Aralık 2026</span><b>Kurumsal Web Sitesi Yaptırmadan Önce Bilmeniz Gereken 7 Şey</b><span class="bi-read">6 dk okuma</span></div></a></li><li><a href="web-sitesi-fiyatlari"><span class="bi-oic"><svg class="ic" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 20h4L19 9l-4-4L4 16v4z"/><path d="M13 7l4 4"/></svg></span><div><span class="d">28 Kasım 2026</span><b>Web Sitesi Fiyatları 2026: Maliyeti Belirleyen 9 Faktör</b><span class="bi-read">10 dk okuma</span></div></a></li></ul>
      </div>
      <a class="bi-box bi-cta" href="iletisim"><b>Lassen Sie uns über Ihr Projekt sprechen.</b><span>Erzählen Sie uns von Ihrer Idee – wir erstellen Ihnen ein individuelles Angebot.</span><div class="bi-go">Angebot anfragen<svg class="ic" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg></div></a>
    </aside>
  </div>
</section>

<section class="section cta-dark">
  <div class="bg-layer" aria-hidden="true"></div>
  <div class="wrap">
    <div class="cta reveal">
      <div style="position:relative">
        <div class="eyebrow">// LEGEN WIR LOS</div>
        <h2 class="h2">Lassen Sie uns Ihr Projekt gemeinsam umsetzen.</h2>
        <p class="lead" style="margin-top:20px">Erzählen Sie uns von Ihrem Projekt – wir erstellen Ihnen ein individuelles Angebot.</p>
        <div class="btn-row"><a class="btn btn-primary" href="iletisim">Angebot anfragen<svg class="ic ic-dir" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg></a><a class="btn" href="https://wa.me/905437911061" target="_blank" rel="noopener"><svg class="ic" width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 20l1.3-4A8 8 0 1 1 8 18.7L4 20z"/><path d="M9 8.5c0 3.5 3 6.5 6.5 6.5l1-1.6-2-1-1 1c-1-.5-2-1.5-2.5-2.5l1-1-1-2L9 8.5z"/></svg>Per WhatsApp schreiben</a></div>
      </div>
      <div class="contact-lines" style="position:relative">
        <a href="tel:+905437911061"><svg class="ic" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 3h4l2 5-2.5 1.5a11 11 0 0 0 6 6L16 13l5 2v4a2 2 0 0 1-2 2A16 16 0 0 1 3 5a2 2 0 0 1 2-2"/></svg><span class="k">tel</span>0543 791 10 61</a>
        <a href="mailto:info@cyftech.com.tr"><svg class="ic" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="M3 7l9 6 9-6"/></svg><span class="k">mail</span>info@cyftech.com.tr</a>
        <a href="https://maps.app.goo.gl/161gqpBeCkMonnv89" target="_blank" rel="noopener"><svg class="ic" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 21s-7-6.2-7-12a7 7 0 0 1 14 0c0 5.8-7 12-7 12z"/><circle cx="12" cy="9" r="2.5"/></svg><span class="k">adresse</span>Şehzadeler / Manisa</a>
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
        <p>Ihr verlässlicher digitaler Partner. Webdesign, Softwareentwicklung und digitale Lösungen.</p>
      </div>
      <div>
        <h2>SCHNELLMENÜ</h2>
        <ul><li><a href="./">Startseite</a></li><li><a href="projelerimiz">Projekte</a></li><li><a href="referanslar">Referenzen</a></li><li><a href="blog">Blog</a></li><li><a href="hakkimizda">Über uns</a></li><li><a href="iletisim">Kontakt</a></li></ul>
      </div>
      <div>
        <h2>LEISTUNGEN</h2>
        <ul><li><a href="web-cozumleri"><svg class="ic" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="4" width="18" height="16" rx="2"/><path d="M3 9h18M8 14l-2 2 2 2M16 14l2 2-2 2"/></svg>Weblösungen</a></li><li><a href="masaustu-uygulamalar"><svg class="ic" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="2" y="4" width="20" height="13" rx="2"/><path d="M8 21h8M12 17v4"/></svg>Desktop-Apps</a></li><li><a href="mobil-uygulamalar"><svg class="ic" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="6" y="2" width="12" height="20" rx="3"/><path d="M11 18h2"/></svg>Mobile Apps</a></li></ul>
      </div>
      <div>
        <h2>KONTAKT</h2>
        <ul><li><a href="tel:+905437911061"><svg class="ic" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 3h4l2 5-2.5 1.5a11 11 0 0 0 6 6L16 13l5 2v4a2 2 0 0 1-2 2A16 16 0 0 1 3 5a2 2 0 0 1 2-2"/></svg>0543 791 10 61</a></li><li><a href="mailto:info@cyftech.com.tr"><svg class="ic" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="M3 7l9 6 9-6"/></svg>info@cyftech.com.tr</a></li><li><a href="https://wa.me/905437911061" target="_blank" rel="noopener"><svg class="ic" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 20l1.3-4A8 8 0 1 1 8 18.7L4 20z"/><path d="M9 8.5c0 3.5 3 6.5 6.5 6.5l1-1.6-2-1-1 1c-1-.5-2-1.5-2.5-2.5l1-1-1-2L9 8.5z"/></svg>WhatsApp</a></li><li><a href="https://www.google.com/maps/search/?api=1&query=H%C3%BCrriyet+Mahallesi+Sevda+Sokak+No:23+Kat:4+Daire:8,+Kartal,+%C4%B0stanbul" target="_blank" rel="noopener"><svg class="ic" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 21s-7-6.2-7-12a7 7 0 0 1 14 0c0 5.8-7 12-7 12z"/><circle cx="12" cy="9" r="2.5"/></svg>Kartal / İstanbul</a></li></ul>
      </div>
    </div>
    <div class="foot-bottom">
      <span>© 2026 CYF Tech — Ihr verlässlicher digitaler Partner.</span> <span>Alle Rechte vorbehalten.</span>
    </div>
  </div>
</footer>
<a class="wa-fab" href="https://wa.me/905437911061" target="_blank" rel="noopener" aria-label="Per WhatsApp schreiben"><svg width="24" height="24" viewBox="0 0 640 640" fill="currentColor" aria-hidden="true"><path d="M476.9 161.1C435 119.1 379.2 96 319.9 96C197.5 96 97.9 195.6 97.9 318C97.9 357.1 108.1 395.3 127.5 429L96 544L213.7 513.1C246.1 530.8 282.6 540.1 319.8 540.1L319.9 540.1C442.2 540.1 544 440.5 544 318.1C544 258.8 518.8 203.1 476.9 161.1zM319.9 502.7C286.7 502.7 254.2 493.8 225.9 477L219.2 473L149.4 491.3L168 423.2L163.6 416.2C145.1 386.8 135.4 352.9 135.4 318C135.4 216.3 218.2 133.5 320 133.5C369.3 133.5 415.6 152.7 450.4 187.6C485.2 222.5 506.6 268.8 506.5 318.1C506.5 419.9 421.6 502.7 319.9 502.7zM421.1 364.5C415.6 361.7 388.3 348.3 383.2 346.5C378.1 344.6 374.4 343.7 370.7 349.3C367 354.9 356.4 367.3 353.1 371.1C349.9 374.8 346.6 375.3 341.1 372.5C308.5 356.2 287.1 343.4 265.6 306.5C259.9 296.7 271.3 297.4 281.9 276.2C283.7 272.5 282.8 269.3 281.4 266.5C280 263.7 268.9 236.4 264.3 225.3C259.8 214.5 255.2 216 251.8 215.8C248.6 215.6 244.9 215.6 241.2 215.6C237.5 215.6 231.5 217 226.4 222.5C221.3 228.1 207 241.5 207 268.8C207 296.1 226.9 322.5 229.6 326.2C232.4 329.9 268.7 385.9 324.4 410C359.6 425.2 373.4 426.5 391 423.9C401.7 422.3 423.8 410.5 428.4 397.5C433 384.5 433 373.4 431.6 371.1C430.3 368.6 426.6 367.2 421.1 364.5z"/></svg></a>
</body>
</html>
