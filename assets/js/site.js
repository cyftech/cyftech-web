// CYF Tech — shared behaviour: mobile menu, language menu, day/night theme, bracket cursor, reveal on scroll
(function () {
  var root = document.documentElement;

  // boot screen (first page of the session): mark it seen, let a click or key skip it, drop it once it has lifted
  if (root.classList.contains('intro')) {
    try { sessionStorage.setItem('cyf-intro', '1'); } catch (e) {}
    var boot = document.querySelector('.boot');
    var done = function () { root.classList.remove('intro'); if (boot && boot.parentNode) boot.parentNode.removeChild(boot); };
    var skip = function () { if (boot) boot.classList.add('skip'); setTimeout(done, 450); };
    if (boot) {
      boot.addEventListener('click', skip);
      boot.addEventListener('animationend', function (e) { if (e.target === boot) done(); });
    }
    document.addEventListener('keydown', function onKey() { skip(); document.removeEventListener('keydown', onKey); });
    setTimeout(done, 5000);
  }

  var btn = document.querySelector('.menu-btn');
  var panel = document.getElementById('mnav');
  if (btn && panel) {
    var setOpen = function (open) {
      panel.classList.toggle('open', open);
      btn.setAttribute('aria-expanded', open ? 'true' : 'false');
      btn.setAttribute('aria-label', btn.getAttribute(open ? 'data-label-close' : 'data-label-open'));
      document.body.style.overflow = open ? 'hidden' : '';
    };
    btn.addEventListener('click', function () { setOpen(!panel.classList.contains('open')); });
    panel.addEventListener('click', function (e) { if (e.target.closest('a')) setOpen(false); });
    document.addEventListener('keydown', function (e) { if (e.key === 'Escape') setOpen(false); });
    window.addEventListener('resize', function () { if (window.innerWidth > 960) setOpen(false); });
  }

  // remembered language pick: the server reads the cookie (Turkish pages redirect by it, see tools/cleanurls.py)
  function setLangPick(l) {
    try { localStorage.setItem('cyf-lang', l); } catch (e) {}
    document.cookie = 'cyf-lang=' + l + ';path=/;max-age=31536000;samesite=lax' + (location.protocol === 'https:' ? ';secure' : '');
  }
  try { var lp = localStorage.getItem('cyf-lang'); if (lp && document.cookie.indexOf('cyf-lang=') < 0) setLangPick(lp); } catch (e) {}

  // language menu: opens on hover (CSS) and on click/tap
  var dd = document.querySelector('.lang-dd');
  if (dd) {
    var lbtn = dd.querySelector('.lang-btn');
    var setLang = function (open) { dd.classList.toggle('open', open); lbtn.setAttribute('aria-expanded', open ? 'true' : 'false'); };
    lbtn.addEventListener('click', function (e) { e.stopPropagation(); setLang(!dd.classList.contains('open')); });
    document.addEventListener('click', function (e) { if (!dd.contains(e.target)) setLang(false); });
    document.addEventListener('keydown', function (e) { if (e.key === 'Escape') setLang(false); });
    // remember an explicit pick, so the Turkish root pages stop redirecting by browser language
    dd.querySelectorAll('[data-lang]').forEach(function (a) {
      a.addEventListener('click', function () { setLangPick(a.getAttribute('data-lang')); });
    });
  }

  // day / night: data-theme on <html> (set before paint by the inline head script). Until the visitor picks one with
  // the button, it follows the system setting, live; after that their choice is remembered per browser.
  var setTheme = function (t) {
    root.setAttribute('data-theme', t);
    document.dispatchEvent(new CustomEvent('cyf:theme', { detail: t }));
  };
  var saved = function () { try { return localStorage.getItem('cyf-theme'); } catch (e) { return null; } };
  var sys = window.matchMedia('(prefers-color-scheme: light)');
  var onSys = function () { if (!saved()) setTheme(sys.matches ? 'light' : 'dark'); };
  if (sys.addEventListener) sys.addEventListener('change', onSys); else if (sys.addListener) sys.addListener(onSys);
  var tbtn = document.querySelector('.theme-btn');
  if (tbtn) {
    tbtn.addEventListener('click', function () {
      var next = root.getAttribute('data-theme') === 'light' ? 'dark' : 'light';
      setTheme(next);
      try { localStorage.setItem('cyf-theme', next); } catch (e) {}
    });
  }

  // cursor: a dot on the pointer plus four corner brackets that trail it and lock onto whatever is clickable
  var fine = window.matchMedia('(hover: hover) and (pointer: fine)').matches;
  var calm = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  if (fine) {
    var box = document.createElement('div');
    box.className = 'cur';
    box.setAttribute('aria-hidden', 'true');
    box.innerHTML = '<i></i><i></i><i></i><i></i>';
    var dot = document.createElement('div');
    dot.className = 'cur-dot';
    dot.setAttribute('aria-hidden', 'true');
    document.body.appendChild(box);
    document.body.appendChild(dot);
    root.classList.add('has-cur');

    var HOT = 'a, button, [role="button"], label, summary, select, .rf-chip, .member';
    var SIZE = 26, PAD = 6;
    var mx = -100, my = -100, x = mx, y = my, w = SIZE, h = SIZE, target = null, shown = false;

    // Chrome sends the page no event at all when the pointer enters a cross-origin iframe (the Google map), so the map
    // is covered by a .map-shield button: over it the square cursor hides and the normal pointer shows. A click lifts the
    // shield so the map can be used (the square stays hidden, the page sees nothing); the next move on the page itself
    // puts the shield back and brings the square cursor back.
    var hide = function () { root.classList.remove('cur-on'); shown = false; target = null; };
    var overMap = function (px, py) {
      var el = document.elementFromPoint(px, py);
      return !!el && (el.tagName === 'IFRAME' || !!el.closest('.map-shield'));
    };
    document.addEventListener('mousemove', function (e) {
      mx = e.clientX; my = e.clientY;
      if (overMap(mx, my)) { hide(); return; }
      document.querySelectorAll('.map-shield.off').forEach(function (s) { s.classList.remove('off'); });
      if (!shown) { shown = true; x = mx - SIZE / 2; y = my - SIZE / 2; root.classList.add('cur-on'); }
    });
    document.addEventListener('mouseover', function (e) {
      if (e.target.tagName === 'IFRAME' || e.target.closest('.map-shield')) { hide(); return; }
      target = e.target.closest(HOT);
      root.classList.toggle('cur-text', !target && !!e.target.closest('input, textarea, [contenteditable]'));
    });
    document.documentElement.addEventListener('mouseleave', hide);
    document.addEventListener('mousedown', function () { root.classList.add('cur-down'); });
    document.addEventListener('mouseup', function () { root.classList.remove('cur-down'); });

    var k = calm ? 1 : 0.22;
    (function tick() {
      var tx, ty, tw, th, locked = false;
      if (target && target.isConnected) {
        var r = target.getBoundingClientRect();
        tx = r.left - PAD; ty = r.top - PAD; tw = r.width + PAD * 2; th = r.height + PAD * 2;
        // clip bracket box to gallery viewport so overflowed shots don't draw outside
        var gal = target.closest('.pj-gallery');
        if (gal) {
          var g = gal.getBoundingClientRect();
          var left = Math.max(tx, g.left);
          var top = Math.max(ty, g.top);
          var right = Math.min(tx + tw, g.right);
          var bottom = Math.min(ty + th, g.bottom);
          if (right - left > 8 && bottom - top > 8) {
            tx = left; ty = top; tw = right - left; th = bottom - top;
            locked = true;
          } else {
            tx = mx - SIZE / 2; ty = my - SIZE / 2; tw = SIZE; th = SIZE;
          }
        } else {
          locked = true;
        }
      } else {
        tx = mx - SIZE / 2; ty = my - SIZE / 2; tw = SIZE; th = SIZE;
      }
      x += (tx - x) * k; y += (ty - y) * k; w += (tw - w) * k; h += (th - h) * k;
      box.style.transform = 'translate(' + x + 'px,' + y + 'px)';
      box.style.width = w + 'px';
      box.style.height = h + 'px';
      dot.style.transform = 'translate(' + mx + 'px,' + my + 'px)';
      root.classList.toggle('cur-lock', locked);
      requestAnimationFrame(tick);
    })();
  }

  // map shield: click (or tap) lifts it so the map underneath can be dragged and zoomed
  document.querySelectorAll('.map-shield').forEach(function (s) {
    s.addEventListener('click', function () { s.classList.add('off'); });
  });

  // share buttons on articles: point them at this page (whatever language it is in)
  document.querySelectorAll('[data-share]').forEach(function (a) {
    var url = encodeURIComponent(location.href.split('#')[0]), title = encodeURIComponent(document.title);
    a.href = {
      wa: 'https://wa.me/?text=' + title + '%20' + url,
      li: 'https://www.linkedin.com/sharing/share-offsite/?url=' + url,
      x: 'https://twitter.com/intent/tweet?url=' + url + '&text=' + title,
      mail: 'mailto:?subject=' + title + '&body=' + url
    }[a.getAttribute('data-share')] || a.href;
  });

  // projects page: highlight the product whose section is on screen in the sticky sub-nav
  var subLinks = document.querySelectorAll('.pj-subnav a');
  if (subLinks.length && 'IntersectionObserver' in window) {
    var spy = new IntersectionObserver(function (entries) {
      entries.forEach(function (en) {
        if (!en.isIntersecting) return;
        subLinks.forEach(function (a) { a.classList.toggle('on', a.getAttribute('href') === '#' + en.target.id); });
      });
    }, { rootMargin: '-45% 0px -50% 0px' });
    document.querySelectorAll('.pj[id]').forEach(function (s) { spy.observe(s); });
  }

  // projects screens: mouse-drag horizontal scroll + click-to-fullscreen lightbox
  (function () {
    var galleries = document.querySelectorAll('.pj-gallery');
    if (!galleries.length) return;

    var lb = document.createElement('div');
    lb.className = 'pj-lb';
    lb.setAttribute('role', 'dialog');
    lb.setAttribute('aria-modal', 'true');
    lb.setAttribute('aria-hidden', 'true');
    var chevron = function (dir) {
      var d = dir === 'prev' ? 'M15 6l-6 6 6 6' : 'M9 6l6 6-6 6';
      return '<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="' + d + '"/></svg>';
    };
    lb.innerHTML = '<div class="pj-lb-count" hidden></div>'
      + '<button type="button" class="pj-lb-close" aria-label="Kapat"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18"/></svg></button>'
      + '<button type="button" class="pj-lb-nav pj-lb-prev" aria-label="Önceki">' + chevron('prev') + '</button>'
      + '<button type="button" class="pj-lb-nav pj-lb-next" aria-label="Sonraki">' + chevron('next') + '</button>'
      + '<img class="pj-lb-img" alt="">'
      + '<div class="pj-lb-cap" hidden></div>';
    document.body.appendChild(lb);
    var lbImg = lb.querySelector('.pj-lb-img');
    var lbCap = lb.querySelector('.pj-lb-cap');
    var lbClose = lb.querySelector('.pj-lb-close');
    var lbPrev = lb.querySelector('.pj-lb-prev');
    var lbNext = lb.querySelector('.pj-lb-next');
    var lbCount = lb.querySelector('.pj-lb-count');
    var lastFocus = null;
    var slides = [];
    var slideIndex = 0;

    var showSlide = function (i) {
      if (!slides.length) return;
      slideIndex = (i + slides.length) % slides.length;
      var s = slides[slideIndex];
      lbImg.style.opacity = '0';
      var apply = function () {
        lbImg.src = s.src;
        lbImg.alt = s.caption || '';
        if (s.caption) {
          lbCap.textContent = s.caption;
          lbCap.hidden = false;
        } else {
          lbCap.hidden = true;
        }
        if (slides.length > 1) {
          lbCount.hidden = false;
          lbCount.textContent = (slideIndex + 1) + ' / ' + slides.length;
          lbPrev.hidden = false;
          lbNext.hidden = false;
        } else {
          lbCount.hidden = true;
          lbPrev.hidden = true;
          lbNext.hidden = true;
        }
        requestAnimationFrame(function () { lbImg.style.opacity = '1'; });
      };
      setTimeout(apply, 80);
    };

    var closeLb = function () {
      lb.classList.remove('is-open');
      lb.setAttribute('aria-hidden', 'true');
      document.body.style.overflow = '';
      lbImg.removeAttribute('src');
      slides = [];
      if (lastFocus && lastFocus.focus) try { lastFocus.focus(); } catch (err) {}
      lastFocus = null;
    };
    var openLb = function (btn) {
      if (!btn) return;
      var gal = btn.closest('.pj-gallery');
      if (!gal) return;
      slides = [].map.call(gal.querySelectorAll('.pj-shot-open'), function (b) {
        var img = b.querySelector('img');
        return {
          src: b.getAttribute('data-full') || (img && img.getAttribute('src')) || '',
          caption: b.getAttribute('data-caption') || '',
          el: b
        };
      }).filter(function (s) { return !!s.src; });
      if (!slides.length) return;
      slideIndex = Math.max(0, slides.findIndex(function (s) { return s.el === btn; }));
      lastFocus = btn;
      lb.classList.add('is-open');
      lb.setAttribute('aria-hidden', 'false');
      document.body.style.overflow = 'hidden';
      showSlide(slideIndex);
      if (!root.classList.contains('cur-on') && root.classList.contains('has-cur')) root.classList.add('cur-on');
      lbClose.focus();
    };
    var shotFromPoint = function (x, y) {
      var el = document.elementFromPoint(x, y);
      if (!el) return null;
      return el.closest('.pj-shot-open') || (el.closest('.pj-shot') && el.closest('.pj-shot').querySelector('.pj-shot-open'));
    };

    var skipClick = false;

    galleries.forEach(function (gal) {
      var active = false, moved = false, startX = 0, startScroll = 0, pointerId = null;

      gal.addEventListener('pointerdown', function (e) {
        if (e.pointerType === 'touch' || e.button !== 0) return;
        active = true;
        moved = false;
        startX = e.clientX;
        startScroll = gal.scrollLeft;
        pointerId = e.pointerId;
        gal.classList.add('is-dragging');
        try { gal.setPointerCapture(e.pointerId); } catch (err) {}
      });

      gal.addEventListener('pointermove', function (e) {
        if (!active || e.pointerId !== pointerId) return;
        var dx = e.clientX - startX;
        if (Math.abs(dx) > 6) moved = true;
        if (moved) {
          e.preventDefault();
          gal.scrollLeft = startScroll - dx;
        }
      });

      var finish = function (e) {
        if (!active || (e && pointerId != null && e.pointerId !== pointerId)) return;
        var wasMoved = moved;
        var x = e ? e.clientX : startX;
        var y = e ? e.clientY : 0;
        active = false;
        moved = false;
        pointerId = null;
        gal.classList.remove('is-dragging');
        skipClick = true;
        if (wasMoved) return;
        var btn = shotFromPoint(x, y);
        if (btn && gal.contains(btn)) openLb(btn);
      };

      gal.addEventListener('pointerup', finish);
      gal.addEventListener('pointercancel', function () {
        active = false;
        moved = false;
        pointerId = null;
        gal.classList.remove('is-dragging');
        skipClick = true;
      });
    });

    document.addEventListener('click', function (e) {
      var btn = e.target.closest('.pj-shot-open');
      if (!btn) return;
      if (skipClick) {
        skipClick = false;
        e.preventDefault();
        e.stopPropagation();
        return;
      }
      e.preventDefault();
      openLb(btn);
    }, true);
    lbClose.addEventListener('click', function (e) { e.stopPropagation(); closeLb(); });
    lbPrev.addEventListener('click', function (e) { e.stopPropagation(); showSlide(slideIndex - 1); });
    lbNext.addEventListener('click', function (e) { e.stopPropagation(); showSlide(slideIndex + 1); });
    lb.addEventListener('click', function (e) { if (e.target === lb) closeLb(); });

    // swipe on lightbox image
    var touchX = null;
    lbImg.addEventListener('touchstart', function (e) {
      if (e.changedTouches && e.changedTouches[0]) touchX = e.changedTouches[0].clientX;
    }, { passive: true });
    lbImg.addEventListener('touchend', function (e) {
      if (touchX == null || !e.changedTouches || !e.changedTouches[0]) return;
      var dx = e.changedTouches[0].clientX - touchX;
      touchX = null;
      if (Math.abs(dx) < 40) return;
      showSlide(slideIndex + (dx < 0 ? 1 : -1));
    }, { passive: true });

    document.addEventListener('keydown', function (e) {
      if (!lb.classList.contains('is-open')) return;
      if (e.key === 'Escape') closeLb();
      else if (e.key === 'ArrowLeft') { e.preventDefault(); showSlide(slideIndex - 1); }
      else if (e.key === 'ArrowRight') { e.preventDefault(); showSlide(slideIndex + 1); }
    });
  })();

  var items = document.querySelectorAll('.reveal');
  if (!('IntersectionObserver' in window)) {
    items.forEach(function (el) { el.classList.add('in'); });
    return;
  }
  var io = new IntersectionObserver(function (entries) {
    entries.forEach(function (en) {
      if (en.isIntersecting) { en.target.classList.add('in'); io.unobserve(en.target); }
    });
  }, { rootMargin: '0px 0px -8% 0px' });
  items.forEach(function (el) { io.observe(el); });
})();

/* blog post table of contents: highlight the section being read */
(function () {
  var links = [].slice.call(document.querySelectorAll('.bi-toc a[href^="#"]'));
  if (!links.length) return;
  var secs = links.map(function (a) { return document.getElementById(a.getAttribute('href').slice(1)); });
  function spy() {
    var cur = -1, edge = Math.min(innerHeight * 0.35, 220);
    secs.forEach(function (s, i) { if (s && s.getBoundingClientRect().top < edge) cur = i; });
    links.forEach(function (a, i) { a.classList.toggle('on', i === cur); });
  }
  addEventListener('scroll', spy, { passive: true });
  spy();
})();

// blog list: category filter chips
(function () {
  var box = document.querySelector('.bl-filter');
  if (!box) return;
  var chips = box.querySelectorAll('.bl-chip'), rows = document.querySelectorAll('.bl-row');
  box.addEventListener('click', function (e) {
    var b = e.target.closest('.bl-chip');
    if (!b) return;
    var k = b.getAttribute('data-kat');
    chips.forEach(function (c) { c.setAttribute('aria-pressed', c === b ? 'true' : 'false'); });
    rows.forEach(function (r) {
      var off = !!k && r.getAttribute('data-kat') !== k;
      r.classList.toggle('is-off', off);
      if (!off) r.classList.add('in');
    });
  });
})();
