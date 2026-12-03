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
<title>Web Sitesi Güvenliği ve SSL: KOBİ’ler İçin 2026 Rehberi</title>
<meta name="description" content="Web sitesi güvenliği rehberi: SSL sertifikası türleri ve 2026’da kısalan süreler, güncelleme, 2FA, yedekleme, WAF, OWASP Top 10 ve KVKK veri ihlali bildirimi.">
<meta name="theme-color" content="#040814">
<meta property="og:title" content="Web Sitesi Güvenliği ve SSL: KOBİ’ler İçin 2026 Rehberi">
<meta property="og:description" content="Web sitesi güvenliği rehberi: SSL sertifikası türleri ve 2026’da kısalan süreler, güncelleme, 2FA, yedekleme, WAF, OWASP Top 10 ve KVKK veri ihlali bildirimi.">
<meta property="og:type" content="article">
<meta property="og:url" content="https://cyftech.com.tr/web-sitesi-guvenligi">
<meta property="og:site_name" content="CYF Tech">
<meta property="og:locale" content="tr_TR">
<meta property="og:image" content="https://cyftech.com.tr/assets/img/og/web-sitesi-guvenligi.jpg">
<meta property="og:image:width" content="1200">
<meta property="og:image:height" content="630">
<meta name="twitter:card" content="summary_large_image">
<link rel="canonical" href="https://cyftech.com.tr/web-sitesi-guvenligi">
<script type="application/ld+json">{"@context": "https://schema.org", "@type": "BlogPosting", "headline": "Web Sitesi Güvenliği ve SSL: KOBİ’ler İçin 2026 Rehberi", "description": "Web sitesi güvenliği rehberi: SSL sertifikası türleri ve 2026’da kısalan süreler, güncelleme, 2FA, yedekleme, WAF, OWASP Top 10 ve KVKK veri ihlali bildirimi.", "image": "https://cyftech.com.tr/assets/img/og/web-sitesi-guvenligi.jpg", "datePublished": "2026-08-20", "dateModified": "2026-08-20", "inLanguage": "tr", "mainEntityOfPage": "https://cyftech.com.tr/web-sitesi-guvenligi", "url": "https://cyftech.com.tr/web-sitesi-guvenligi", "author": {"@type": "Organization", "name": "CYF Tech", "url": "https://cyftech.com.tr/", "logo": {"@type": "ImageObject", "url": "https://cyftech.com.tr/assets/img/logo/ico.png"}}, "publisher": {"@type": "Organization", "name": "CYF Tech", "url": "https://cyftech.com.tr/", "logo": {"@type": "ImageObject", "url": "https://cyftech.com.tr/assets/img/logo/ico.png"}}}</script>
<script type="application/ld+json">{"@context": "https://schema.org", "@type": "BreadcrumbList", "itemListElement": [{"@type": "ListItem", "position": 1, "name": "CYF Tech", "item": "https://cyftech.com.tr/"}, {"@type": "ListItem", "position": 2, "name": "Blog", "item": "https://cyftech.com.tr/blog"}, {"@type": "ListItem", "position": 3, "name": "Web Sitesi Güvenliği ve SSL: KOBİ’ler İçin 2026 Rehberi", "item": "https://cyftech.com.tr/web-sitesi-guvenligi"}]}</script>
<script type="application/ld+json">{"@context": "https://schema.org", "@type": "FAQPage", "inLanguage": "tr", "mainEntity": [{"@type": "Question", "name": "SSL sertifikası web sitesini tamamen güvenli yapar mı?", "acceptedAnswer": {"@type": "Answer", "text": "Hayır. SSL, ziyaretçi ile sunucu arasındaki veri trafiğini şifreler; ancak yazılım açıklarını, zayıf şifreleri veya güncellenmemiş eklentileri kapatmaz. Güvenlik için SSL’in yanında düzenli güncelleme, güçlü erişim kontrolü ve yedekleme gerekir."}}, {"@type": "Question", "name": "Ücretsiz SSL sertifikası yeterli mi?", "acceptedAnswer": {"@type": "Answer", "text": "Çoğu kurumsal site ve e-ticaret sitesi için evet. Let’s Encrypt gibi ücretsiz DV sertifikalar, ücretli sertifikalarla aynı şifreleme gücünü sunar. Ücretli OV ve EV sertifikalar ek kurum doğrulaması sağlar, ancak bağlantıyı daha güvenli yapmaz."}}, {"@type": "Question", "name": "SSL sertifikası ne kadar süre geçerli?", "acceptedAnswer": {"@type": "Answer", "text": "CA/Browser Forum kararına göre 15 Mart 2026’dan itibaren yeni sertifikaların azami geçerlilik süresi 200 gündür. Bu süre 15 Mart 2027’de 100 güne, 15 Mart 2029’da 47 güne inecek. Bu nedenle otomatik yenileme artık zorunlu hale geliyor."}}, {"@type": "Question", "name": "Web sitemin hacklendiğini nasıl anlarım?", "acceptedAnswer": {"@type": "Answer", "text": "Sitede tanımadığınız sayfalar veya bağlantılar görmek, Google arama sonuçlarında yabancı dilde başlıklar çıkması, ziyaretçilerin başka sitelere yönlendirilmesi, Search Console’da güvenlik uyarısı ve hosting firmasından gelen spam bildirimleri en yaygın belirtilerdir."}}, {"@type": "Question", "name": "Web sitesi güvenliği için ne kadar sıklıkla güncelleme yapılmalı?", "acceptedAnswer": {"@type": "Answer", "text": "Güvenlik güncellemeleri yayımlandığında en kısa sürede uygulanmalıdır. Genel bir kural olarak sitenizi en az ayda bir kontrol edin, kritik güvenlik yamalarını ise beklemeden yükleyin. Güncellemeden önce yedek almayı unutmayın."}}]}</script>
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
<link rel="alternate" hreflang="tr" href="https://cyftech.com.tr/web-sitesi-guvenligi">
<link rel="alternate" hreflang="en" href="https://cyftech.com.tr/en/web-sitesi-guvenligi">
<link rel="alternate" hreflang="de" href="https://cyftech.com.tr/de/web-sitesi-guvenligi">
<link rel="alternate" hreflang="ar" href="https://cyftech.com.tr/ar/web-sitesi-guvenligi">
<link rel="alternate" hreflang="zh" href="https://cyftech.com.tr/zh/web-sitesi-guvenligi">
<link rel="alternate" hreflang="ru" href="https://cyftech.com.tr/ru/web-sitesi-guvenligi">
<link rel="alternate" hreflang="x-default" href="https://cyftech.com.tr/web-sitesi-guvenligi">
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
      <div class="lang-menu"><a href="web-sitesi-guvenligi" hreflang="tr" lang="tr" data-lang="tr" aria-current="true"><b>TR</b><span>Türkçe</span></a><a href="en/web-sitesi-guvenligi" hreflang="en" lang="en" data-lang="en"><b>EN</b><span>English</span></a><a href="de/web-sitesi-guvenligi" hreflang="de" lang="de" data-lang="de"><b>DE</b><span>Deutsch</span></a><a href="ar/web-sitesi-guvenligi" hreflang="ar" lang="ar" data-lang="ar"><b>AR</b><span>العربية</span></a><a href="zh/web-sitesi-guvenligi" hreflang="zh" lang="zh" data-lang="zh"><b>ZH</b><span>中文</span></a><a href="ru/web-sitesi-guvenligi" hreflang="ru" lang="ru" data-lang="ru"><b>RU</b><span>Русский</span></a></div>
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
    <div class="crumbs"><a href="./">CYF TECH</a><span>/</span><a href="blog">BLOG</a><span>/</span><span>GÜVENLİK</span></div>
    <h1 class="h1" style="max-width:900px">Web sitesi güvenliği ve SSL: KOBİ’ler için 2026 rehberi.</h1>
    <div class="bi-meta"><div class="bi-tag"><svg class="ic" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 12V4a1 1 0 0 1 1-1h8l9 9-9 9-9-9z"/><circle cx="8" cy="8" r="1.5"/></svg>Güvenlik</div><div><svg class="ic" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="5" width="18" height="16" rx="2"/><path d="M3 10h18M8 3v4M16 3v4"/></svg><time datetime="2026-08-20">20 Ağustos 2026</time></div><div><svg class="ic" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg>10 dk okuma</div></div>
  </div>
</section>

<section class="section-tight" style="padding-top:0">
  <div class="wrap bi-grid">
    <article class="article">
      <div class="article-img"><img src="assets/img/blog/web-sitesi-guvenligi.webp" alt=""></div>
      <p class="bi-lead">“Bizim küçük bir şirketiz, kim bizim siteyle uğraşacak?” Bu cümleyi çok duyuyoruz. Oysa saldırıların büyük kısmı belirli bir firmayı değil, açığı olan herhangi bir siteyi hedefleyen otomatik araçlarla yapılıyor. <b>Web sitesi güvenliği</b>, büyüklüğünüzden bağımsız olarak hepinizin meselesi.</p>
      <p>Bu rehberde bir web sitesinin neden hedef olduğunu, SSL sertifikasının ne işe yaradığını ve 2026 itibarıyla kısalan sertifika sürelerinin sizi nasıl etkilediğini, güncelleme, erişim, yedekleme ve güvenlik duvarı gibi temel önlemleri, yazılım geliştirirken dikkate alınması gereken OWASP Top 10 risklerini ve bir saldırı yaşandığında ne yapmanız gerektiğini anlatıyoruz.</p>
      <p>Amaç sizi bir güvenlik uzmanına dönüştürmek değil; ajansınıza, hosting firmanıza ya da yazılım ekibinize doğru soruları sorabilmeniz ve en sık yapılan hataları önlemeniz.</p>
      <h2 id="tehdit" class="bi-h2" data-n="01">Küçük bir site neden saldırıya uğrar?</h2>
      <p>Saldırganlar için sitenizin kendisi kadar, kullandığı kaynaklar da değerlidir. Ele geçirilen bir site şunlar için kullanılabilir:</p>
      <ul class="bi-list">
        <li><svg class="ic" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12l5 5 9-10"/></svg><span><b>Spam ve oltalama:</b> Sunucunuz üzerinden binlerce sahte e-posta gönderilir, alan adınız kara listelere girer.</span></li>
        <li><svg class="ic" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12l5 5 9-10"/></svg><span><b>SEO spam’i:</b> Sitenize gizli sayfalar ve bağlantılar eklenir; Google sitenizi “ele geçirilmiş” olarak işaretleyebilir.</span></li>
        <li><svg class="ic" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12l5 5 9-10"/></svg><span><b>Veri hırsızlığı:</b> İletişim formları, üye bilgileri ve sipariş kayıtları çalınır; bu da KVKK kapsamında bir veri ihlali demektir.</span></li>
        <li><svg class="ic" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12l5 5 9-10"/></svg><span><b>Fidye ve kötü amaçlı yazılım:</b> Dosyalar şifrelenir ya da ziyaretçilere zararlı yazılım dağıtılır.</span></li>
      </ul>
      <p>İşin bir de görünmeyen maliyeti var: ele geçirilen bir siteyi temizlemek, yeniden güven kazanmak, arama sıralamalarını geri almak ve müşterilere açıklama yapmak çoğu zaman önlem almanın maliyetinden çok daha yüksektir. Üstelik e-posta alan adınız kara listeye girdiğinde, normal teklif ve fatura e-postalarınız bile müşterilerinize ulaşmamaya başlar.</p>
      <p>Bu saldırıların çoğu bilinen ve yaması çoktan yayımlanmış açıkları tarar. Yani güvenliğin büyük kısmı, karmaşık teknolojilerden çok düzenli bakım ve disiplinle sağlanır.</p>
      <blockquote><div class="bi-q"><svg class="ic" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M9 7H5a1 1 0 0 0-1 1v4a1 1 0 0 0 1 1h3v1a3 3 0 0 1-3 3M19 7h-4a1 1 0 0 0-1 1v4a1 1 0 0 0 1 1h3v1a3 3 0 0 1-3 3"/></svg></div>Saldırgan sizi seçmez; kapısı açık bırakılmış siteyi bulur.</blockquote>
      <h2 id="ssl" class="bi-h2" data-n="02">SSL sertifikası nedir, hangi türü seçmelisiniz?</h2>
      <p>SSL (bugünkü teknik adıyla TLS) sertifikası, ziyaretçinin tarayıcısı ile sunucunuz arasındaki trafiği şifreler ve adres çubuğundaki <b>https</b> ile kilit simgesini sağlar. Form ile gönderilen bir telefon numarası ya da şifre, SSL olmadan ağdaki biri tarafından okunabilir. Tarayıcılar SSL olmayan sayfaları “güvenli değil” diye işaretliyor; Google da HTTPS’yi sayfa deneyimi değerlendirmesinin bir parçası olarak görüyor.</p>
      <table>
        <thead><tr><th>Tür</th><th>Neyi doğrular?</th><th>Kimler için?</th></tr></thead>
        <tbody>
          <tr><td>DV (Alan adı doğrulamalı)</td><td>Yalnızca alan adının kontrolünün sizde olduğunu</td><td>Kurumsal siteler, bloglar; Let’s Encrypt gibi ücretsiz seçenekler bu türdendir</td></tr>
          <tr><td>OV (Kurum doğrulamalı)</td><td>Alan adına ek olarak şirketin varlığını</td><td>Kurumsal kimliğini sertifikada göstermek isteyen işletmeler</td></tr>
          <tr><td>EV (Genişletilmiş doğrulama)</td><td>Kapsamlı şirket doğrulaması</td><td>Bazı finans ve kurumsal yapılar; tarayıcılar artık ayrı bir yeşil çubuk göstermiyor</td></tr>
        </tbody>
      </table>
      <p>Şifreleme gücü açısından üç tür arasında fark yoktur. Fark, sertifikanın arkasındaki kimlik doğrulamasındadır. Çoğu KOBİ sitesi ve e-ticaret sitesi için doğru yapılandırılmış ve otomatik yenilenen bir DV sertifikası yeterlidir.</p>
      <div class="bi-note"><svg class="ic" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 3l8 3v6c0 4.5-3.4 8.3-8 9-4.6-.7-8-4.5-8-9V6l8-3z"/><path d="M9 12l2 2 4-4"/></svg><div><b>Kilit simgesi “güvenli site” demek değildir:</b> SSL yalnızca bağlantıyı şifreler. Sitenin yazılımındaki açıkları, zayıf şifreleri ya da güncellenmemiş eklentileri kapatmaz. Oltalama sitelerinin çoğunda da geçerli bir SSL sertifikası bulunur.</div></div>
      <h2 id="sure" class="bi-h2" data-n="03">2026’da SSL sertifika süreleri kısalıyor: ne yapmalısınız?</h2>
      <p>Tarayıcı üreticileri ve sertifika otoritelerinin oluşturduğu CA/Browser Forum, Nisan 2025’te kabul ettiği SC-081 kararıyla genel SSL/TLS sertifikalarının azami geçerlilik süresini aşamalı olarak kısaltma kararı aldı:</p>
      <table>
        <thead><tr><th>Tarih</th><th>Azami sertifika süresi</th></tr></thead>
        <tbody>
          <tr><td>15 Mart 2026’dan itibaren</td><td>200 gün</td></tr>
          <tr><td>15 Mart 2027’den itibaren</td><td>100 gün</td></tr>
          <tr><td>15 Mart 2029’dan itibaren</td><td>47 gün</td></tr>
        </tbody>
      </table>
      <p>Pratikte bu, “yılda bir kez sertifika satın alıp elle yükleme” döneminin bittiği anlamına geliyor. 200 günlük dönem zaten yürürlükte; 2029’a gelindiğinde sertifikaların yılda yedi-sekiz kez yenilenmesi gerekecek.</p>
      <ul class="bi-list">
        <li><svg class="ic" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12l5 5 9-10"/></svg><span><b>Otomatik yenilemeye geçin:</b> ACME protokolünü destekleyen bir sağlayıcı (ör. Let’s Encrypt) veya hosting panelindeki otomatik SSL özelliğini kullanın.</span></li>
        <li><svg class="ic" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12l5 5 9-10"/></svg><span><b>Sertifika takibi yapın:</b> Süresi dolmak üzere olan sertifikalar için uyarı veren bir izleme aracı kurun.</span></li>
        <li><svg class="ic" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12l5 5 9-10"/></svg><span><b>Elle yüklenen sertifikaları listeleyin:</b> Ücretli OV/EV sertifika kullanıyorsanız sağlayıcınızın otomasyon seçeneklerini şimdiden sorun.</span></li>
        <li><svg class="ic" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12l5 5 9-10"/></svg><span><b>HSTS’yi açın:</b> Tarayıcıya sitenize her zaman HTTPS ile bağlanmasını söyleyen HSTS başlığı, şifresiz bağlantıya düşürme saldırılarını engeller.</span></li>
      </ul>
      <h2 id="temel" class="bi-h2" data-n="04">Web sitesi güvenliğinin 5 temel önlemi</h2>
      <p>Teknik olarak en basit görünen önlemler, en çok saldırıyı durduranlardır:</p>
      <ul class="bi-list">
        <li><svg class="ic" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12l5 5 9-10"/></svg><span><b>1. Güncel yazılım —</b> İçerik yönetim sistemi, tema, eklentiler, sunucu yazılımı ve kullanılan kütüphaneler düzenli güncellenmeli. Kullanılmayan eklentileri devre dışı bırakmak yetmez, tamamen kaldırın.</span></li>
        <li><svg class="ic" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12l5 5 9-10"/></svg><span><b>2. Güçlü erişim —</b> Yönetim paneli, hosting paneli, FTP ve veritabanı için benzersiz ve uzun şifreler, bir şifre yöneticisi ve mümkün olan her yerde iki adımlı doğrulama (2FA) kullanın.</span></li>
        <li><svg class="ic" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12l5 5 9-10"/></svg><span><b>3. En az yetki —</b> Her kullanıcıya yalnızca ihtiyaç duyduğu yetkiyi verin. İşten ayrılan personelin ve projesi biten ajansların hesaplarını hemen kapatın.</span></li>
        <li><svg class="ic" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12l5 5 9-10"/></svg><span><b>4. Düzenli yedek —</b> 3-2-1 kuralını uygulayın: en az üç kopya, iki farklı ortam, bir kopya sunucudan bağımsız bir yerde. Yedeğin geri yüklenebildiğini yılda birkaç kez test edin.</span></li>
        <li><svg class="ic" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12l5 5 9-10"/></svg><span><b>5. İzleme —</b> Site erişilebilirliği, dosya değişiklikleri ve başarısız giriş denemeleri için uyarı alın. Google Search Console’un “Güvenlik sorunları” raporunu düzenli kontrol edin.</span></li>
      </ul>
      <div class="bi-note"><svg class="ic" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M13 2L4 14h7l-1 8 9-12h-7l1-8z"/></svg><div><b>En hızlı kazanım:</b> Bugün yönetim panelinize iki adımlı doğrulama ekleyin ve son altı ayda giriş yapmamış tüm kullanıcı hesaplarını kapatın. Bu iki adım, en yaygın saldırı yolu olan çalınmış veya tahmin edilmiş şifreleri büyük ölçüde etkisiz hale getirir.</div></div>
      <h2 id="waf" class="bi-h2" data-n="05">Güvenlik duvarı (WAF), DDoS koruması ve güvenlik başlıkları</h2>
      <p>Temel önlemlerin üzerine eklenecek ikinci katman, kötü niyetli trafiği sitenize ulaşmadan durdurmaktır.</p>
      <ul class="bi-list">
        <li><svg class="ic" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12l5 5 9-10"/></svg><span><b>Web uygulama güvenlik duvarı (WAF):</b> SQL enjeksiyonu, kaba kuvvet giriş denemeleri ve bilinen saldırı kalıplarını filtreler. CDN hizmetlerinin çoğu bunu temel paketlerinde sunar.</span></li>
        <li><svg class="ic" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12l5 5 9-10"/></svg><span><b>DDoS koruması:</b> Siteyi aşırı istekle çökertme girişimlerine karşı CDN veya hosting düzeyinde koruma, özellikle kampanya dönemlerinde önem kazanır.</span></li>
        <li><svg class="ic" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12l5 5 9-10"/></svg><span><b>Giriş sınırlama ve CAPTCHA:</b> Yönetim paneli ve formlarda deneme sayısını sınırlamak, botların işini zorlaştırır.</span></li>
        <li><svg class="ic" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12l5 5 9-10"/></svg><span><b>Güvenlik başlıkları:</b> Content-Security-Policy, X-Frame-Options (veya CSP frame-ancestors), X-Content-Type-Options ve Referrer-Policy gibi HTTP başlıkları; tarayıcıya hangi kaynaklara güvenmesi gerektiğini söyler ve birçok saldırı türünü baştan engeller.</span></li>
      </ul>
      <p>CDN ve önbellekleme aynı zamanda sitenizi hızlandırır; güvenlik ve performans burada aynı yatırımla iyileşir. Hız tarafını <a href="site-hizi-core-web-vitals">site hızı ve Core Web Vitals</a> yazımızda ele aldık.</p>
      <h2 id="owasp" class="bi-h2" data-n="06">Özel yazılımda güvenlik: OWASP Top 10:2025</h2>
      <p>Sitenizde üyelik, ödeme, rezervasyon ya da müşteri paneli gibi özel geliştirilmiş bölümler varsa, güvenlik büyük ölçüde kodun nasıl yazıldığına bağlıdır. Bu alanda dünya genelinde referans alınan liste, OWASP’ın web uygulamalarındaki en kritik riskleri sıraladığı <b>OWASP Top 10</b>’dur. 2021’den bu yana ilk kez güncellenen 2025 sürümünde öne çıkan başlıklar şunlar:</p>
      <ul class="bi-list">
        <li><svg class="ic" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12l5 5 9-10"/></svg><span><b>Bozuk erişim kontrolü:</b> Bir kullanıcının adres çubuğunda numara değiştirerek başkasının faturasını görebilmesi gibi hatalar. Listenin hâlâ birinci sırasında.</span></li>
        <li><svg class="ic" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12l5 5 9-10"/></svg><span><b>Güvenlik yanlış yapılandırması:</b> Açık bırakılan yönetim ekranları, varsayılan şifreler, ayrıntılı hata mesajları. 2025 listesinde ikinci sıraya yükseldi.</span></li>
        <li><svg class="ic" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12l5 5 9-10"/></svg><span><b>Yazılım tedarik zinciri hataları:</b> Yeni eklenen bu kategori; projede kullanılan üçüncü taraf paketlerin, eklentilerin ve derleme araçlarının güvenliğini kapsıyor.</span></li>
        <li><svg class="ic" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12l5 5 9-10"/></svg><span><b>Kriptografik hatalar ve enjeksiyon:</b> Şifrelerin düz metin saklanması ya da kullanıcı girdisinin doğrulanmadan veritabanı sorgusuna eklenmesi.</span></li>
        <li><svg class="ic" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12l5 5 9-10"/></svg><span><b>İstisnai durumların yanlış ele alınması:</b> Yine yeni bir kategori; hata anında sistemin güvensiz bir duruma düşmesini anlatıyor.</span></li>
      </ul>
      <p>Yazılım ekibinizle çalışırken bu listeyi bir kontrol aracı olarak kullanın: hangi riske karşı hangi önlemin alındığını sorun. Kritik projelerde yayından önce bağımsız bir sızma testi (penetrasyon testi) yaptırmak da iyi bir pratiktir. Kendi ürünlerimiz KATSİS ve RestaurantBill gibi ödeme ve kişisel veri işleyen sistemlerde rol bazlı yetkilendirme, şifrelenmiş bağlantılar ve kayıt (log) tutma bu yüzden tasarımın ilk gününden itibaren yer alıyor. Bu ürünler hakkında daha fazlası için <a href="projelerimiz">projelerimiz</a> sayfasına bakabilirsiniz.</p>
      <h2 id="ihlal" class="bi-h2" data-n="07">Siteniz hacklendiğinde ne yapmalısınız?</h2>
      <p>En iyi önlemlere rağmen bir olayla karşılaşabilirsiniz. Panikle yapılan müdahaleler çoğu zaman izleri siler ve sorunu büyütür. Sakin bir sıra izleyin:</p>
      <ul class="bi-list">
        <li><svg class="ic" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12l5 5 9-10"/></svg><span><b>1. Adım —</b> Siteyi bakım moduna alın veya geçici olarak erişime kapatın; ziyaretçilerin zarar görmesini önleyin.</span></li>
        <li><svg class="ic" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12l5 5 9-10"/></svg><span><b>2. Adım —</b> Tüm şifreleri (panel, hosting, FTP, veritabanı, e-posta) değiştirin ve oturumları sonlandırın.</span></li>
        <li><svg class="ic" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12l5 5 9-10"/></svg><span><b>3. Adım —</b> Sunucu kayıtlarını ve değişen dosyaları inceleyerek saldırının nereden geldiğini bulun; açığı kapatmadan yedekten dönmek, saldırının tekrarlanmasına yol açar.</span></li>
        <li><svg class="ic" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12l5 5 9-10"/></svg><span><b>4. Adım —</b> Temiz bir yedekten geri dönün, tüm yazılımları güncelleyin ve Search Console’dan inceleme isteyin.</span></li>
        <li><svg class="ic" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12l5 5 9-10"/></svg><span><b>5. Adım —</b> Kişisel veriler etkilendiyse durumu hukuki açıdan değerlendirin. KVKK, veri sorumlularının ihlali öğrendikten sonra en kısa sürede ve Kurul kararına göre en geç 72 saat içinde Kişisel Verileri Koruma Kurulu’na bildirmesini; ilgili kişilere de makul süre içinde bilgi vermesini öngörüyor.</span></li>
      </ul>
      <div class="bi-note"><svg class="ic" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 3l8 3v6c0 4.5-3.4 8.3-8 9-4.6-.7-8-4.5-8-9V6l8-3z"/><path d="M9 12l2 2 4-4"/></svg><div><b>Önemli:</b> KVKK ile ilgili bu bilgiler genel bilgilendirme amaçlıdır, hukuki danışmanlık değildir. Veri ihlali yaşadığınızda bir hukukçuyla birlikte hareket edin. Web sitenizdeki aydınlatma metni ve çerez süreçleri için <a href="kvkk-uyumlu-web-sitesi">KVKK uyumlu web sitesi</a> yazımızı okuyabilirsiniz.</div></div>
      <p>Ulusal Siber Olaylara Müdahale Merkezi (USOM), Türkiye’de siber tehditlerle ilgili uyarılar yayımlar ve olay bildirimlerini kabul eder. Kurumunuzu ilgilendiren duyuruları takip etmek iyi bir alışkanlıktır.</p>
      <div class="bi-check">
        <div class="eyebrow">// GÜVENLİK KONTROL LİSTESİ</div>
        <ul class="bi-list"><li><svg class="ic" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12l5 5 9-10"/></svg><span>Tüm sayfalar HTTPS ile açılıyor, SSL otomatik yenileniyor mu?</span></li><li><svg class="ic" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12l5 5 9-10"/></svg><span>İçerik yönetim sistemi, tema ve eklentiler güncel mi?</span></li><li><svg class="ic" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12l5 5 9-10"/></svg><span>Yönetim panelinde iki adımlı doğrulama açık mı?</span></li><li><svg class="ic" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12l5 5 9-10"/></svg><span>Eski kullanıcı ve ajans hesapları kapatıldı mı?</span></li><li><svg class="ic" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12l5 5 9-10"/></svg><span>Yedekler sunucu dışında tutuluyor ve geri yükleme test edildi mi?</span></li><li><svg class="ic" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12l5 5 9-10"/></svg><span>WAF/CDN ve güvenlik başlıkları etkin mi?</span></li><li><svg class="ic" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12l5 5 9-10"/></svg><span>Bir ihlal anında kimin ne yapacağı yazılı mı?</span></li></ul>
      </div>
      <h2 id="sss" class="bi-h2" data-n="08">Sık sorulan sorular</h2>
      <div class="bi-faq"><details class="bi-faq-i"><summary>SSL sertifikası web sitesini tamamen güvenli yapar mı?</summary><p>Hayır. SSL, ziyaretçi ile sunucu arasındaki veri trafiğini şifreler; ancak yazılım açıklarını, zayıf şifreleri veya güncellenmemiş eklentileri kapatmaz. Güvenlik için SSL’in yanında düzenli güncelleme, güçlü erişim kontrolü ve yedekleme gerekir.</p></details><details class="bi-faq-i"><summary>Ücretsiz SSL sertifikası yeterli mi?</summary><p>Çoğu kurumsal site ve e-ticaret sitesi için evet. Let’s Encrypt gibi ücretsiz DV sertifikalar, ücretli sertifikalarla aynı şifreleme gücünü sunar. Ücretli OV ve EV sertifikalar ek kurum doğrulaması sağlar, ancak bağlantıyı daha güvenli yapmaz.</p></details><details class="bi-faq-i"><summary>SSL sertifikası ne kadar süre geçerli?</summary><p>CA/Browser Forum kararına göre 15 Mart 2026’dan itibaren yeni sertifikaların azami geçerlilik süresi 200 gündür. Bu süre 15 Mart 2027’de 100 güne, 15 Mart 2029’da 47 güne inecek. Bu nedenle otomatik yenileme artık zorunlu hale geliyor.</p></details><details class="bi-faq-i"><summary>Web sitemin hacklendiğini nasıl anlarım?</summary><p>Sitede tanımadığınız sayfalar veya bağlantılar görmek, Google arama sonuçlarında yabancı dilde başlıklar çıkması, ziyaretçilerin başka sitelere yönlendirilmesi, Search Console’da güvenlik uyarısı ve hosting firmasından gelen spam bildirimleri en yaygın belirtilerdir.</p></details><details class="bi-faq-i"><summary>Web sitesi güvenliği için ne kadar sıklıkla güncelleme yapılmalı?</summary><p>Güvenlik güncellemeleri yayımlandığında en kısa sürede uygulanmalıdır. Genel bir kural olarak sitenizi en az ayda bir kontrol edin, kritik güvenlik yamalarını ise beklemeden yükleyin. Güncellemeden önce yedek almayı unutmayın.</p></details></div>
      <h2 id="sonuc">Son söz</h2>
      <p>Web sitesi güvenliği tek seferlik bir kurulum değil, sürekli bir alışkanlıktır: otomatik yenilenen SSL, güncel yazılım, iki adımlı doğrulama, sunucu dışında tutulan yedekler ve güvenlik duvarı. Bu temel katmanlar, otomatik saldırıların büyük bölümünü daha kapıda durdurur.</p>
      <p>CYF Tech olarak <a href="web-cozumleri">web sitelerini ve özel web yazılımlarını</a> güvenliği baştan düşünerek geliştiriyor, yayın sonrasında da bakım ve güncelleme desteği veriyoruz. Mevcut sitenizin güvenlik durumunu birlikte gözden geçirmek isterseniz <a href="iletisim">bize yazın</a>.</p>
      <div class="bi-src"><div class="eyebrow">// KAYNAKLAR</div><ol><li><a href="https://owasp.org/Top10/2025/0x00_2025-Introduction/" target="_blank" rel="noopener nofollow">OWASP Top 10:2025</a></li><li><a href="https://www.digicert.com/faq/tls-ssl-certificate-validity" target="_blank" rel="noopener nofollow">DigiCert — TLS/SSL certificate validity changes</a></li><li><a href="https://cabforum.org/2025/04/11/ballot-sc081v3-introduce-schedule-of-reducing-validity-and-data-reuse-periods/" target="_blank" rel="noopener nofollow">CA/Browser Forum — Ballot SC-081v3</a></li><li><a href="https://letsencrypt.org/how-it-works/" target="_blank" rel="noopener nofollow">Let’s Encrypt — How it works</a></li><li><a href="https://developers.google.com/search/docs/crawling-indexing/https" target="_blank" rel="noopener nofollow">Google Search Central — Secure your site with HTTPS</a></li><li><a href="https://developers.google.com/search/docs/monitor-debug/security/hacked" target="_blank" rel="noopener nofollow">Google Search Central — Hacked sites</a></li><li><a href="https://www.kvkk.gov.tr/" target="_blank" rel="noopener nofollow">KVKK — Kişisel veri ihlallerinin bildirimi</a></li><li><a href="https://www.usom.gov.tr/" target="_blank" rel="noopener nofollow">USOM — Ulusal Siber Olaylara Müdahale Merkezi</a></li></ol></div>
      <div class="bi-foot">
        <a class="bi-back" href="blog"><svg class="ic" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M19 12H5M11 6l-6 6 6 6"/></svg>Tüm yazılar</a>
        <div class="bi-share"><div class="bi-share-l"><svg class="ic" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="18" cy="5" r="3"/><circle cx="6" cy="12" r="3"/><circle cx="18" cy="19" r="3"/><path d="M8.6 13.5l6.8 4M15.4 6.5l-6.8 4"/></svg>Paylaş</div><a class="bi-share-btn" data-share="wa" href="#" target="_blank" rel="noopener" aria-label="WhatsApp ile paylaş" title="WhatsApp ile paylaş"><svg width="18" height="18" viewBox="0 0 640 640" fill="currentColor" aria-hidden="true"><path d="M476.9 161.1C435 119.1 379.2 96 319.9 96C197.5 96 97.9 195.6 97.9 318C97.9 357.1 108.1 395.3 127.5 429L96 544L213.7 513.1C246.1 530.8 282.6 540.1 319.8 540.1L319.9 540.1C442.2 540.1 544 440.5 544 318.1C544 258.8 518.8 203.1 476.9 161.1zM319.9 502.7C286.7 502.7 254.2 493.8 225.9 477L219.2 473L149.4 491.3L168 423.2L163.6 416.2C145.1 386.8 135.4 352.9 135.4 318C135.4 216.3 218.2 133.5 320 133.5C369.3 133.5 415.6 152.7 450.4 187.6C485.2 222.5 506.6 268.8 506.5 318.1C506.5 419.9 421.6 502.7 319.9 502.7zM421.1 364.5C415.6 361.7 388.3 348.3 383.2 346.5C378.1 344.6 374.4 343.7 370.7 349.3C367 354.9 356.4 367.3 353.1 371.1C349.9 374.8 346.6 375.3 341.1 372.5C308.5 356.2 287.1 343.4 265.6 306.5C259.9 296.7 271.3 297.4 281.9 276.2C283.7 272.5 282.8 269.3 281.4 266.5C280 263.7 268.9 236.4 264.3 225.3C259.8 214.5 255.2 216 251.8 215.8C248.6 215.6 244.9 215.6 241.2 215.6C237.5 215.6 231.5 217 226.4 222.5C221.3 228.1 207 241.5 207 268.8C207 296.1 226.9 322.5 229.6 326.2C232.4 329.9 268.7 385.9 324.4 410C359.6 425.2 373.4 426.5 391 423.9C401.7 422.3 423.8 410.5 428.4 397.5C433 384.5 433 373.4 431.6 371.1C430.3 368.6 426.6 367.2 421.1 364.5z"/></svg></a><a class="bi-share-btn" data-share="li" href="#" target="_blank" rel="noopener" aria-label="LinkedIn’de paylaş" title="LinkedIn’de paylaş"><svg class="ic" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="3" width="18" height="18" rx="3"/><path d="M8 10v7M8 7v.01M12 17v-4a2 2 0 0 1 4 0v4M12 10v7"/></svg></a><a class="bi-share-btn" data-share="x" href="#" target="_blank" rel="noopener" aria-label="X’te paylaş" title="X’te paylaş"><svg class="ic" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 4l16 16M20 4L4 20"/></svg></a><a class="bi-share-btn" data-share="mail" href="#" target="_blank" rel="noopener" aria-label="E-posta ile gönder" title="E-posta ile gönder"><svg class="ic" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="M3 7l9 6 9-6"/></svg></a></div>
      </div>
    </article>
    <aside class="bi-aside">
      <nav class="bi-box" aria-label="İçindekiler">
        <div class="eyebrow">// BU YAZIDA</div>
        <ol class="bi-toc"><li><a href="#tehdit" data-n="01">Neden hedef olursunuz?</a></li><li><a href="#ssl" data-n="02">SSL ve HTTPS</a></li><li><a href="#sure" data-n="03">Kısalan SSL süreleri</a></li><li><a href="#temel" data-n="04">Temel önlemler</a></li><li><a href="#waf" data-n="05">WAF ve başlıklar</a></li><li><a href="#owasp" data-n="06">OWASP Top 10</a></li><li><a href="#ihlal" data-n="07">Saldırı olursa</a></li><li><a href="#sss" data-n="08">Sık sorulan sorular</a></li></ol>
      </nav>
      <div class="bi-box">
        <div class="eyebrow">// DİĞER YAZILAR</div>
        <ul class="bi-others"><li><a href="kvkk-uyumlu-web-sitesi"><span class="bi-oic"><svg class="ic" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 3l8 3v6c0 4.5-3.4 8.3-8 9-4.6-.7-8-4.5-8-9V6l8-3z"/><path d="M9 12l2 2 4-4"/></svg></span><div><span class="d">9 Ekim 2026</span><b>KVKK Uyumlu Web Sitesi: Aydınlatma Metni, Çerez ve Açık Rıza</b><span class="bi-read">9 dk okuma</span></div></a></li><li><a href="kurumsal-web-sitesi-rehberi"><span class="bi-oic"><svg class="ic" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 20h4L19 9l-4-4L4 16v4z"/><path d="M13 7l4 4"/></svg></span><div><span class="d">2 Aralık 2026</span><b>Kurumsal Web Sitesi Yaptırmadan Önce Bilmeniz Gereken 7 Şey</b><span class="bi-read">6 dk okuma</span></div></a></li><li><a href="web-sitesi-fiyatlari"><span class="bi-oic"><svg class="ic" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 20h4L19 9l-4-4L4 16v4z"/><path d="M13 7l4 4"/></svg></span><div><span class="d">28 Kasım 2026</span><b>Web Sitesi Fiyatları 2026: Maliyeti Belirleyen 9 Faktör</b><span class="bi-read">10 dk okuma</span></div></a></li><li><a href="seo-nedir"><span class="bi-oic"><svg class="ic" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="M20 20l-4-4"/></svg></span><div><span class="d">22 Kasım 2026</span><b>SEO Nedir? 2026 İçin Sade ve Uygulanabilir Başlangıç Rehberi</b><span class="bi-read">8 dk okuma</span></div></a></li><li><a href="e-ticaret-sitesi-kurma-rehberi"><span class="bi-oic"><svg class="ic" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 9l2-5h14l2 5M3 9h18v2a3 3 0 0 1-6 0 3 3 0 0 1-6 0 3 3 0 0 1-6 0V9zM5 13v8h14v-8M10 21v-5h4v5"/></svg></span><div><span class="d">17 Kasım 2026</span><b>E-Ticaret Sitesi Kurma Rehberi 2026: Adım Adım Yol Haritası</b><span class="bi-read">10 dk okuma</span></div></a></li></ul>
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
