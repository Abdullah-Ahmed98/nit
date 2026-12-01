/* app.js — Athos template interactions
 *
 * Implements the Framer runtime behaviors that the server-rendered
 * markup needs to feel identical to the live template:
 *   1. Scroll/load reveal animations (appear + motion reveals)
 *   2. FAQ accordion (home)
 *   3. Live UTC clock (home)
 *   4. Gradient-blur particle canvas (home hero)
 *   5. Mobile phone-header navigation toggle (all pages)
 *   6. Case-study image carousels
 *   7. No-JS / fail-safe fallbacks: the `fx-js` marker plus the guarded init
 *      list in boot() mean content is never left invisible by a script error.
 */
(function () {
  'use strict';

  // The `fx-js` marker disables the no-JS CSS fallback in
  // layouts/app.blade.php as soon as this runtime actually executes, so the
  // JS reveal animations take over. If this file never runs (blocked, missing
  // or disabled in the browser), the fallback keeps all SSR content visible
  // instead of leaving it trapped at opacity:0.
  try { document.documentElement.classList.add('fx-js'); } catch (e) {}

  var EASE_OUT = 'cubic-bezier(0.16, 1, 0.3, 1)';

  /* ---------------- helpers ---------------- */

  function matchesHiddenState(el) {
    var style = (el.getAttribute && el.getAttribute('style')) || '';
    return /(?:^|;)opacity:0(?:\.001)?(?:;|$)/.test(style);
  }

  // Does any loaded stylesheet have a :hover rule that drives opacity
  // for this class name? (hover-only overlays must stay hidden until hover)
  function hasHoverOpacityRule(className) {
    if (!className) return false;
    var sheets;
    try {
      sheets = document.styleSheets;
    } catch (e) {
      return false;
    }
    for (var i = 0; i < sheets.length; i++) {
      var sheet = sheets[i];
      var rules;
      try {
        rules = sheet.cssRules;
      } catch (e) {
        continue;
      }
      if (!rules) continue;
      if (scanRules(rules, className)) return true;
    }
    return false;
  }

  function scanRules(rules, className) {
    for (var j = 0; j < rules.length; j++) {
      var r = rules[j];
      if (!r) continue;
      if (r.cssRules && r.cssRules.length) {
        if (scanRules(r.cssRules, className)) return true;
        continue;
      }
      if (typeof r.selectorText !== 'string') continue;
      if (r.selectorText.indexOf(':hover') === -1) continue;
      if (r.selectorText.indexOf('.' + className) === -1) continue;
      var css = '';
      try {
        css = (r.style && (r.style.cssText || r.cssText || '')) || r.cssText || '';
      } catch (e) {
        css = r.cssText || '';
      }
      if (/opacity/.test(css)) return true;
    }
    return false;
  }

  // Overlay elements driven by Framer hover *variants* (runtime JS in the
  // reference) rather than CSS :hover rules. They must never be revealed by
  // the scroll observer; initHoverOverlays() fades them in on card hover.
  var HOVER_OVERLAY_CLASSES = [
    'framer-19cc8hg',
    'framer-1ejkmpm',
    'framer-1436ptu',
    'framer-1uidppa',
    'framer-o6zk51',
    'framer-AhL2C',
  ];

  function isHoverOverlay(el) {
    var cls = typeof el.className === 'string' ? el.className : '';
    var parts = cls.split(/\s+/);
    for (var i = 0; i < parts.length; i++) {
      if (!parts[i]) continue;
      if (HOVER_OVERLAY_CLASSES.indexOf(parts[i]) !== -1) return true;
      if (hasHoverOpacityRule(parts[i])) return true;
    }
    return false;
  }

  function reveal(el, delay) {
    if (el.getAttribute('data-reveal-applied') === '1') return;
    el.setAttribute('data-reveal-applied', '1');

    var t = (el.style.transform || '')
      .replace(/perspective\(-?[\d.]+px\)/g, '')
      .replace(/translateY\(-?[\d.]+px\)/g, '')
      .trim();

    // Character-split blur reveals (e.g. "Goran Babarogić"/"Appears" headings)
    // use a snappier 0.45s fade than the section-level 0.9s reveals.
    var isBlur = (el.style.filter || '').indexOf('blur(') !== -1;
    var dur = isBlur ? 0.45 : 0.9;

    el.style.transition =
      'opacity ' + dur + 's ' + EASE_OUT +
      ', transform ' + dur + 's ' + EASE_OUT +
      ', filter ' + dur + 's ' + EASE_OUT;
    if (delay) el.style.transitionDelay = delay + 'ms';

    if (isBlur) el.style.filter = '';
    el.style.opacity = '1';
    el.style.transform = t || 'none';

    el.addEventListener('transitionend', function handler() {
      el.removeEventListener('transitionend', handler);
      el.style.transition = '';
      el.style.transitionDelay = '';
    });
  }

  /* ---------------- 1. reveal animations ---------------- */

  // The floating bottom-right contact-dock popover is authored as a pure
  // hover widget in the template (no CSS :hover rule to detect). It is
  // excluded here so the scroll observer never force-reveals it.
  function isFloatWidget(el) {
    var cls = typeof el.className === 'string' ? el.className : '';
    return cls.indexOf('framer-xbiyj5-container') !== -1;
  }

  function initReveals() {
    // Scan the whole document, not just [data-framer-root]: on the home
    // page the featured sections (case studies, logos, FAQ, ...) are rendered
    // OUTSIDE the root element, so an observer scoped to that root never saw
    // them and whole sections stayed invisible whenever JavaScript ran.
    var els = document.querySelectorAll('body *');
    var candidates = [];
    for (var i = 0; i < els.length; i++) {
      var el = els[i];
      if (matchesHiddenState(el) && !isHoverOverlay(el) && !isFloatWidget(el)) {
        candidates.push(el);
      }
    }
    if (!candidates.length) return;

    // Synchronous visibility sweep driven by scroll/resize. This is the
    // primary reveal trigger: it cannot be delayed by observer scheduling
    // or blocked by intersection-ratio thresholds (a ratio-based threshold
    // never fires for wrappers that are taller than the viewport).
    function checkVisible() {
      var vh = window.innerHeight || document.documentElement.clientHeight || 0;
      for (var c = 0; c < candidates.length; c++) {
        var el = candidates[c];
        if (el.getAttribute('data-reveal-applied') === '1') continue;
        try {
          var r = el.getBoundingClientRect();
          // Reveal anything whose top has reached (or passed) the viewport,
          // so fast jump-scrolls cannot skip a section and leave it hidden.
          if (r.top < vh * 0.96) {
            var inFirstView = r.top < vh * 0.85;
            var delay = inFirstView ? Math.min(c * 60, 650) : 0;
            reveal(el, delay);
          }
        } catch (e) { /* a failed measure must not hide the page */ }
      }
    }

    // Secondary trigger: a near-zero-threshold observer also covers nested
    // scroll containers whose scroll events never reach window.
    if (typeof IntersectionObserver !== 'undefined') {
      try {
        var io = new IntersectionObserver(function (entries) {
          for (var e = 0; e < entries.length; e++) {
            var entry = entries[e];
            if (!entry.isIntersecting) continue;
            var target = entry.target;
            io.unobserve(target);
            var top = 0;
            try { top = target.getBoundingClientRect().top; } catch (err) {}
            var inFirstView = top < window.innerHeight * 0.85;
            var idx = candidates.indexOf(target);
            var delay = inFirstView ? Math.min(idx * 60, 650) : 0;
            reveal(target, delay);
          }
        }, { threshold: 0.01, rootMargin: '0px 0px -2% 0px' });
        for (var c = 0; c < candidates.length; c++) io.observe(candidates[c]);
      } catch (e) { /* the synchronous sweep above stays active */ }
    }

    var scheduled = false;
    function onScroll() {
      if (scheduled) return;
      scheduled = true;
      try {
        requestAnimationFrame(function () {
          scheduled = false;
          checkVisible();
        });
      } catch (e) {
        scheduled = false;
        checkVisible();
      }
    }

    window.addEventListener('scroll', onScroll, { passive: true });
    window.addEventListener('resize', onScroll);

    // First pass: reveal everything already inside the first viewport so a
    // page that loads mid-way down is never blank on the visible screen.
    checkVisible();

    // Late sweeps in case the layout settles late (images, custom fonts).
    setTimeout(checkVisible, 800);
    setTimeout(checkVisible, 2500);

    // Absolute fail-safe: no matter what, nothing may stay invisible. After
    // a grace period, reveal every remaining candidate as a staggered
    // cascade so the whole page is guaranteed visible even if scroll events
    // or the observer never fire in some environment.
    setTimeout(function () {
      for (var c = 0; c < candidates.length; c++) {
        if (candidates[c].getAttribute('data-reveal-applied') === '1') continue;
        reveal(candidates[c], Math.min(c * 20, 400));
      }
    }, 8000);
  }

  /* ---------------- 1b. hover-variant overlays ---------------- */

  function initHoverOverlays() {
    var selector = [];
    for (var i = 0; i < HOVER_OVERLAY_CLASSES.length; i++) {
      selector.push('.' + HOVER_OVERLAY_CLASSES[i]);
    }
    var overlays = document.querySelectorAll(selector.join(','));
    if (!overlays.length) return [];

    // Group overlays by hover trigger (nearest link, else the parent element)
    var groups = [];
    var index = {};

    function findTrigger(el) {
      var a = el.closest ? el.closest('a') : null;
      if (a) return a;
      return el.parentElement;
    }

    for (var e = 0; e < overlays.length; e++) {
      var trigger = findTrigger(overlays[e]);
      if (!trigger) continue;
      var key = groups.length;
      var found = -1;
      for (var g = 0; g < groups.length; g++) {
        if (groups[g].trigger === trigger) {
          found = g;
          break;
        }
      }
      if (found === -1) {
        found = key;
        groups.push({ trigger: trigger, overlays: [] });
      }
      groups[found].overlays.push(overlays[e]);
    }

    var GROUP_HOVER_EASE = 'cubic-bezier(0.44, 0, 0.56, 1)';

    function setGroupOpacity(group, on) {
      for (var i = 0; i < group.overlays.length; i++) {
        group.overlays[i].style.transition = 'opacity 0.4s ' + GROUP_HOVER_EASE;
        group.overlays[i].style.opacity = on ? '1' : '0';
      }
    }

    for (var g2 = 0; g2 < groups.length; g2++) {
      (function (group) {
        var shown = false;
        group.trigger.addEventListener('mouseenter', function () {
          if (!shown) {
            shown = true;
            setGroupOpacity(group, true);
          }
        });
        group.trigger.addEventListener('mouseleave', function () {
          if (shown) {
            shown = false;
            setGroupOpacity(group, false);
          }
        });
        // touch fallback: tap the trigger toggles the overlay
        group.trigger.addEventListener('click', function () {
          shown = !shown;
          setGroupOpacity(group, shown);
        });
      })(groups[g2]);
    }
  }

  /* ---------------- 1c. logo marquee (home + case pages) ---------------- */

  function initMarquees() {
    var sections = document.querySelectorAll('.framer-ehph2y-container');
    for (var s = 0; s < sections.length; s++) {
      (function (sec) {
        var ul = sec.querySelector('ul');
        if (!ul) return;
        var lis = ul.children;
        if (lis.length < 4) return;

        // Only animate rows that are duplicated for a seamless loop
        // (second half mirrors the first half exactly).
        var half = Math.floor(lis.length / 2);
        var dup = half > 0;
        for (var k = 0; k < half; k++) {
          var a = lis[k].querySelector('img');
          var b = lis[k + half].querySelector('img');
          if (!a || !b || a.getAttribute('src') !== b.getAttribute('src')) {
            dup = false;
            break;
          }
        }
        if (!dup) return;

        var cycleW = 0;
        var offset = 0;
        var paused = false;
        var last = 0;
        var SPEED = 30; // px / second

        function measure() {
          var n = lis.length;
          if (n < half) {
            cycleW = 0;
            return;
          }
          var w = 0;
          for (var k = 0; k < half; k++) {
            w += lis[k].getBoundingClientRect().width || 0;
          }
          // Read the effective gap between items (CSS gap: 40px) so the wrap
          // point always matches one full set regardless of viewport size.
          var gap = 40;
          var r0 = lis[0].getBoundingClientRect();
          var r1 = lis[1].getBoundingClientRect();
          if (r0.width && r1.left) {
            var g = r1.left - r0.right;
            if (g >= 0 && g < 1000) gap = g;
          }
          cycleW = w + gap * (half - 1);
        }

        // Clone whole sets until the track is wider than the viewport plus one
        // full set. The wrap point stays cycleW (one set), so the loop is
        // seamless and there is always a logo under every pixel of the visible
        // window — no blank gap on desktop, tablet or mobile.
        function ensureCoverage() {
          if (cycleW <= 0) return;
          var viewW = (sec.getBoundingClientRect() || {}).width || 0;
          while (viewW > 0 && cycleW * (ul.children.length / half) < viewW + cycleW) {
            var frag = document.createDocumentFragment();
            for (var k = 0; k < half; k++) {
              frag.appendChild(lis[k].cloneNode(true));
            }
            ul.appendChild(frag);
          }
        }

        function frame(now) {
          if (!paused && cycleW > 0) {
            if (!last) last = now;
            var dt = Math.min(0.1, (now - last) / 1000);
            last = now;
            offset = (offset + SPEED * dt) % cycleW;
            ul.style.transform = 'translateX(' + -offset.toFixed(2) + 'px)';
          } else {
            last = 0;
          }
          requestAnimationFrame(frame);
        }

        function relayout() {
          measure();
          ensureCoverage();
        }

        sec.addEventListener('mouseenter', function () {
          paused = true;
        });
        sec.addEventListener('mouseleave', function () {
          paused = false;
          last = 0;
        });
        window.addEventListener('resize', relayout);
        window.addEventListener('load', relayout);

        relayout();
        requestAnimationFrame(frame);
      })(sections[s]);
    }
  }

  /* ---------------- 2. FAQ accordion (home) ---------------- */

  function chevronSvgHtml() {
    return (
      '<svg viewBox="0 0 16 16" fill="none" style="width:100%;height:100%;display:block;' +
      'transition:transform 0.3s ' + EASE_OUT + '">' +
      '<path d="M 9 3.333 L 13.667 8 L 9 12.667 M 2.333 8 L 13.333 8" fill="transparent" ' +
      'stroke="rgba(25, 32, 67, 0.5)" stroke-width="1.33" stroke-miterlimit="10" stroke-linecap="round"></path></svg>'
    );
  }

  function answerInnerHtml(answer) {
    return (
      '<div class="framer-j9mnqm" style="opacity:0.6">' +
      '<p class="framer-text framer-styles-preset-2v2yhv" data-styles-preset="b9zJsM3Rr" dir="auto">' +
      answer +
      '</p></div>'
    );
  }

  function initFaq() {
    var dataEl = document.getElementById('faq-data');
    var faqs = [];
    if (dataEl) {
      try {
        faqs = JSON.parse(dataEl.textContent);
      } catch (e) {
        faqs = [];
      }
    }

    var items = document.querySelectorAll('.framer-f786x8 .framer-cJDMS');
    if (!items.length) return;

    for (var i = 0; i < items.length; i++) {
      (function (item, idx) {
        var question = item.querySelector('.framer-k3nt6z');
        var slot = item.querySelector('.framer-13d9lva-container');
        if (!question) return;

        if (slot) slot.innerHTML = chevronSvgHtml();

        function getChevron() {
          return slot ? slot.querySelector('svg') : null;
        }

        function setOpen(open) {
          if (open) {
            if (item.getAttribute('data-faq-open') === '1') return;
            item.setAttribute('data-faq-open', '1');
            item.classList.remove('framer-v-1co5qsk');
            item.classList.add('framer-v-rlukym');
            item.setAttribute('data-framer-name', 'Open');

            var ch = getChevron();
            if (ch) ch.style.transform = 'rotate(90deg)';

            var ans = item.querySelector('.framer-1jlryyb');
            if (!ans) {
              if (!faqs[idx]) return;
              ans = document.createElement('div');
              ans.className = 'framer-1jlryyb';
              ans.setAttribute('data-framer-name', 'Answer');
              ans.style.cssText =
                'overflow:hidden;max-height:0;opacity:0;' +
                'transition:max-height 0.45s ' + EASE_OUT + ', opacity 0.35s ease;width:100%';
              ans.innerHTML = answerInnerHtml(faqs[idx].answer || '');
              item.appendChild(ans);
              requestAnimationFrame(function () {
                ans.style.maxHeight = ans.scrollHeight + 'px';
                ans.style.opacity = '1';
              });
            } else {
              ans.style.maxHeight = ans.scrollHeight + 'px';
              ans.style.opacity = '1';
            }
          } else {
            if (item.getAttribute('data-faq-open') !== '1') return;
            item.setAttribute('data-faq-open', '0');
            item.classList.add('framer-v-1co5qsk');
            item.classList.remove('framer-v-rlukym');
            item.setAttribute('data-framer-name', 'Closed');

            var ch2 = getChevron();
            if (ch2) ch2.style.transform = '';

            var ans2 = item.querySelector('.framer-1jlryyb');
            if (ans2) {
              ans2.style.maxHeight = '0px';
              ans2.style.opacity = '0';
            }
          }
        }

        function toggle() {
          var isOpen = item.getAttribute('data-faq-open') === '1';
          setOpen(!isOpen);
        }

        question.addEventListener('click', toggle);
        question.addEventListener('keydown', function (e) {
          if (e.key === 'Enter' || e.key === ' ') {
            e.preventDefault();
            toggle();
          }
        });
      })(items[i], i);
    }
  }

  /* ---------------- 4. UTC clock (home) ---------------- */

  function initClock() {
    var containers = document.querySelectorAll('.framer-33j90u-container');
    if (!containers.length) return;

    function pad(n) {
      return n < 10 ? '0' + n : String(n);
    }

    containers.forEach(function (c) {
      var spans = c.querySelectorAll('span');
      if (spans.length < 2) return;
      var timeEl = spans[1];

      function tick() {
        var now = new Date();
        timeEl.textContent = pad(now.getUTCHours()) + ':' + pad(now.getUTCMinutes());
      }

      tick();
      setInterval(tick, 30000);
    });
  }

  /* ---------------- 5. gradient-blur particle canvas (home) ---------------- */

  function initCanvas() {
    var canvases = document.querySelectorAll('canvas');
    if (!canvases.length) return;

    for (var ci = 0; ci < canvases.length; ci++) {
      var cv = canvases[ci];
      var wrap = cv.parentElement;
      if (!wrap) continue;

      var ctx = cv.getContext('2d');
      if (!ctx) continue;

      var W = 0;
      var H = 0;
      var dpr = 1;
      var running = true;
      var raf = null;
      var colors = ['255, 209, 61', '30, 21, 21'];
      var particles = [];

      function resize() {
        var rect = wrap.getBoundingClientRect();
        W = Math.max(1, Math.round(rect.width));
        H = Math.max(1, Math.round(rect.height));
        dpr = Math.min(2, window.devicePixelRatio || 1);
        cv.width = Math.round(W * dpr);
        cv.height = Math.round(H * dpr);
        ctx.setTransform(dpr, 0, 0, dpr, 0, 0);
      }

      function makeParticle() {
        return {
          x: Math.random() * W,
          y: Math.random() * H,
          vx: (Math.random() - 0.5) * 0.5,
          vy: (Math.random() - 0.5) * 0.5,
          r: 100 + Math.random() * 250,
          rot: Math.random() * Math.PI * 2,
          rotSpeed: (Math.random() - 0.5) * 0.09,
          alpha: 0.05 + Math.random() * 0.05,
          color: colors[Math.random() < 0.5 ? 0 : 1],
        };
      }

      function reset() {
        resize();
        particles.length = 0;
        var count = 6;
        for (var i = 0; i < count; i++) particles.push(makeParticle());
      }

      reset();

      var last = performance.now();

      function frame(now) {
        if (!running) return;
        var dt = Math.min(0.05, (now - last) / 1000);
        last = now;

        ctx.fillStyle = 'rgba(249, 248, 245, 0.045)';
        ctx.fillRect(0, 0, W, H);

        for (var i = 0; i < particles.length; i++) {
          var p = particles[i];
          p.x += p.vx * dt * 60 * 0.4;
          p.y += p.vy * dt * 60 * 0.4;
          p.rot += p.rotSpeed * dt * 60;

          if (p.x < -p.r) p.x = W + p.r;
          else if (p.x > W + p.r) p.x = -p.r;
          if (p.y < -p.r) p.y = H + p.r;
          else if (p.y > H + p.r) p.y = -p.r;

          var g = ctx.createRadialGradient(p.x, p.y, 0, p.x, p.y, p.r);
          g.addColorStop(0, 'rgba(' + p.color + ',' + p.alpha + ')');
          g.addColorStop(1, 'rgba(' + p.color + ',0)');
          ctx.fillStyle = g;
          ctx.beginPath();
          ctx.arc(p.x, p.y, p.r, 0, Math.PI * 2);
          ctx.fill();
        }
        raf = requestAnimationFrame(frame);
      }

      raf = requestAnimationFrame(frame);

      var resizeTimer = null;
      window.addEventListener('resize', function () {
        if (resizeTimer) clearTimeout(resizeTimer);
        resizeTimer = setTimeout(function () {
          resize();
          for (var i = 0; i < particles.length; i++) {
            particles[i].x = Math.min(particles[i].x, W);
            particles[i].y = Math.min(particles[i].y, H);
          }
        }, 150);
      });
    }
  }

  /* ---------------- 6. mobile phone-header navigation ---------------- */

  function initMobileNav() {
    var hamburgers = document.querySelectorAll('.framer-610gcq');
    if (!hamburgers.length) return;

    for (var i = 0; i < hamburgers.length; i++) {
      (function (hamburger) {
        var root = null;
        var el = hamburger;
        while (el && !root) {
          if (el.classList && el.classList.contains('framer-1taloum')) root = el;
          el = el.parentElement;
        }
        if (!root) return;

        hamburger.addEventListener('click', function () {
          var open = root.classList.contains('framer-v-4b0fym');
          root.style.transition = 'max-height 0.5s ' + EASE_OUT;
          if (open) {
            root.classList.add('framer-v-y5ewwl');
            root.classList.remove('framer-v-4b0fym');
          } else {
            root.classList.add('framer-v-4b0fym');
            root.classList.remove('framer-v-y5ewwl');
          }
        });
      })(hamburgers[i]);
    }
  }

  /* ---------------- 7. case-study image carousel ---------------- */

  function initCaseCarousels() {
    var carousels = document.querySelectorAll('[data-case-carousel]');
    if (!carousels.length) return;

    for (var i = 0; i < carousels.length; i++) {
      (function (carousel) {
        var slides = [].slice.call(carousel.querySelectorAll('[data-case-carousel-slide]'));
        var dots = [].slice.call(carousel.querySelectorAll('[data-case-carousel-dot]'));
        var prev = carousel.querySelector('[data-case-carousel-prev]');
        var next = carousel.querySelector('[data-case-carousel-next]');
        var total = slides.length;

        if (total < 2) {
          carousel.classList.add('case-carousel--single');
          return;
        }

        var current = 0;

        function show(index) {
          current = ((index % total) + total) % total;
          for (var s = 0; s < slides.length; s++) {
            var active = s === current;
            slides[s].classList.toggle('is-active', active);
            slides[s].setAttribute('aria-hidden', active ? 'false' : 'true');
            slides[s].setAttribute('data-case-carousel-active', active ? 'true' : 'false');
          }
          for (var d = 0; d < dots.length; d++) {
            var dotActive = d === current;
            dots[d].classList.toggle('is-active', dotActive);
            dots[d].setAttribute('aria-current', dotActive ? 'true' : 'false');
          }
          carousel.setAttribute('data-case-carousel-current', String(current));
        }

        if (prev) {
          prev.addEventListener('click', function () { show(current - 1); });
        }
        if (next) {
          next.addEventListener('click', function () { show(current + 1); });
        }

        for (var d = 0; d < dots.length; d++) {
          (function (dot, index) {
            dot.addEventListener('click', function () { show(index); });
          })(dots[d], d);
        }

        carousel.addEventListener('keydown', function (e) {
          if (e.key === 'ArrowLeft') {
            e.preventDefault();
            show(current - 1);
          } else if (e.key === 'ArrowRight') {
            e.preventDefault();
            show(current + 1);
          }
        });

        var startX = 0;
        var hasSwiped = false;

        carousel.addEventListener('touchstart', function (e) {
          startX = e.touches[0].clientX;
          hasSwiped = false;
        }, { passive: true });

        carousel.addEventListener('touchend', function (e) {
          var deltaX = e.changedTouches[0].clientX - startX;
          if (!hasSwiped && Math.abs(deltaX) > 40) {
            hasSwiped = true;
            show(current + (deltaX < 0 ? 1 : -1));
          }
        }, { passive: true });

        show(0);
      })(carousels[i]);
    }
  }

  /* ---------------- boot ---------------- */

  function boot() {
    var inits = [
      initCaseCarousels,
      initReveals,
      initHoverOverlays,
      initMarquees,
      initFaq,
      initClock,
      initCanvas,
      initMobileNav,
    ];
    for (var i = 0; i < inits.length; i++) {
      try {
        inits[i]();
      } catch (e) {
        // A failure in one interaction must never hide the rest of the page.
      }
    }
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', boot);
  } else {
    boot();
  }
})();