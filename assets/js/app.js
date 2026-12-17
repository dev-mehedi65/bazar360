/* BAZAR360 — small vanilla JS for the PHP version (drawer, theme, sliders, voice search…) */
(function () {
  'use strict';
  var $ = function (s, r) { return (r || document).querySelector(s); };
  var $$ = function (s, r) { return Array.prototype.slice.call((r || document).querySelectorAll(s)); };
  var body = document.body;
  var BASE = body.getAttribute('data-base') || '';
  var CSRF = body.getAttribute('data-csrf') || '';
  var LANG = body.getAttribute('data-lang') || 'en';
  function store(k, v) { try { if (v === undefined) return localStorage.getItem(k); localStorage.setItem(k, v); } catch (e) { return null; } }

  /* splash */
  var splash = $('#splash');
  if (splash) {
    document.cookie = 'splash_seen=1; path=/; max-age=21600';
    setTimeout(function () { splash.style.transition = 'opacity .4s'; splash.style.opacity = '0'; setTimeout(function () { splash.remove(); }, 400); }, 2900);
  }

  /* drawer */
  var drawer = $('.drawer'), overlay = $('.drawer-overlay');
  function drawerSet(open) {
    if (!drawer) return;
    drawer.classList.toggle('open', open); overlay.classList.toggle('open', open);
    drawer.setAttribute('aria-hidden', open ? 'false' : 'true');
    drawer.style.pointerEvents = open ? 'auto' : 'none'; overlay.style.pointerEvents = open ? 'auto' : 'none';
    var h = $('[data-drawer-open]'); if (h) h.setAttribute('aria-expanded', open ? 'true' : 'false');
  }
  $$('[data-drawer-open]').forEach(function (b) { b.addEventListener('click', function () { drawerSet(true); }); });
  $$('[data-drawer-close]').forEach(function (b) { b.addEventListener('click', function () { drawerSet(false); }); });
  document.addEventListener('keydown', function (e) { if (e.key === 'Escape') { drawerSet(false); $$('.sheet-overlay').forEach(function (s) { s.hidden = true; }); } });
  $$('[data-cat-toggle]').forEach(function (b) {
    b.addEventListener('click', function () {
      var p = $('[data-cat-panel]'); if (!p) return;
      p.hidden = !p.hidden;
      $$('.drawer-group').forEach(function (g) { g.hidden = !p.hidden; });
      var btn = $('.drawer-nav > [data-cat-toggle]'); if (btn) btn.hidden = !p.hidden;
    });
  });

  /* theme */
  function themeApply(t) {
    if (t === 'dark') document.documentElement.dataset.theme = 'dark'; else delete document.documentElement.dataset.theme;
    $$('[data-theme-icon]').forEach(function (i) { i.textContent = t === 'dark' ? '☀️' : '🌙'; });
    $$('[data-theme-label]').forEach(function (l) { l.textContent = t === 'dark' ? l.getAttribute('data-light') : l.getAttribute('data-dark'); });
    $$('[data-theme-toggle]').forEach(function (b) { b.setAttribute('aria-pressed', t === 'dark' ? 'true' : 'false'); });
  }
  themeApply(store('bazar360_theme') === 'dark' ? 'dark' : 'light');
  $$('[data-theme-toggle]').forEach(function (b) {
    b.addEventListener('click', function () { var t = store('bazar360_theme') === 'dark' ? 'light' : 'dark'; store('bazar360_theme', t); themeApply(t); });
  });

  /* sheets: area picker + welcome */
  $$('[data-area-open]').forEach(function (b) { b.addEventListener('click', function () { var s = $('[data-area-sheet]'); if (s) s.hidden = false; }); });
  $$('[data-sheet-close]').forEach(function (b) { b.addEventListener('click', function () { var s = b.closest('.sheet-overlay'); if (s) s.hidden = true; if (s && s.hasAttribute('data-welcome')) store('bazar360_welcome_seen', '1'); }); });
  $$('.sheet-overlay').forEach(function (s) { s.addEventListener('click', function (e) { if (e.target === s) { s.hidden = true; if (s.hasAttribute('data-welcome')) store('bazar360_welcome_seen', '1'); } }); });
  var welcome = $('[data-welcome]');
  if (welcome && !store('bazar360_welcome_seen')) setTimeout(function () { welcome.hidden = false; }, splash ? 3200 : 600);

  /* rotating trust bar / ads */
  $$('[data-rotate]').forEach(function (box) {
    var items = $$(':scope > .trust-item, :scope > a', box); if (items.length < 2) return;
    var i = 0;
    setInterval(function () { items[i].hidden = true; i = (i + 1) % items.length; items[i].hidden = false; }, 3200);
  });

  /* banner sliders */
  $$('[data-slider]').forEach(function (sl) {
    var track = $('.b-track', sl), dots = $$('.b-dots button', sl), n = $$('.b-slide', sl).length, i = 0, timer;
    function go(k) { i = (k + n) % n; track.scrollTo({ left: track.clientWidth * i, behavior: 'smooth' }); dots.forEach(function (d, j) { d.classList.toggle('active', j === i); }); }
    dots.forEach(function (d, j) { d.addEventListener('click', function () { go(j); restart(); }); });
    track.addEventListener('scroll', function () { var k = Math.round(track.scrollLeft / Math.max(1, track.clientWidth)); dots.forEach(function (d, j) { d.classList.toggle('active', j === k); }); i = k; }, { passive: true });
    function restart() { clearInterval(timer); if (n > 1) timer = setInterval(function () { go(i + 1); }, 4000); }
    restart();
  });

  /* market strip arrows */
  $$('[data-strip]').forEach(function (b) {
    b.addEventListener('click', function () { var s = b.parentNode.querySelector('.market-chips'); if (s) s.scrollBy({ left: parseInt(b.getAttribute('data-strip'), 10) * s.clientWidth * 0.8, behavior: 'smooth' }); });
  });

  /* clickable cards */
  $$('[data-href]').forEach(function (c) {
    c.addEventListener('click', function (e) { if (e.target.closest('a,button,input,form,select,textarea,label')) return; location.href = c.getAttribute('data-href'); });
  });

  /* add to wishlist */
  $$('[data-wish]').forEach(function (b) {
    b.addEventListener('click', function () {
      post('api', { act: 'wish', id: b.getAttribute('data-wish') }).then(function (r) {
        if (r && r.login) { location.href = r.login; return; }
        b.textContent = '✓'; b.disabled = true; toast(r && r.msg ? r.msg : '✓');
      });
    });
  });

  function post(route, data) {
    var fd = new FormData(); fd.append('_csrf', CSRF); Object.keys(data).forEach(function (k) { fd.append(k, data[k]); });
    var u = body.getAttribute('data-api') || (BASE + '/index.php?r=' + route);
    return fetch(u, { method: 'POST', body: fd, credentials: 'same-origin', headers: { 'X-Requested-With': 'fetch' } }).then(function (r) { return r.json(); }).catch(function () { return null; });
  }
  window.b360post = post;

  function toast(msg) {
    var t = document.createElement('div'); t.className = 'b360-toast'; t.textContent = msg; document.body.appendChild(t);
    setTimeout(function () { t.classList.add('show'); }, 10); setTimeout(function () { t.classList.remove('show'); setTimeout(function () { t.remove(); }, 300); }, 2200);
  }
  window.b360toast = toast;

  /* voice search (Web Speech API) */
  $$('[data-voice]').forEach(function (b) {
    b.addEventListener('click', function () {
      var SR = window.SpeechRecognition || window.webkitSpeechRecognition;
      var input = b.closest('form, .search-box').querySelector('input[type=text], input[name=q]');
      if (!SR || !input) { toast(LANG === 'bn' ? 'এই ব্রাউজারে ভয়েস সার্চ নেই' : 'Voice search is not available in this browser'); return; }
      var r = new SR(); r.lang = LANG === 'bn' ? 'bn-BD' : 'en-US';
      r.onresult = function (e) { input.value = e.results[0][0].transcript; var f = input.closest('form'); if (f) f.submit(); else input.dispatchEvent(new Event('input')); };
      r.start(); toast(LANG === 'bn' ? '🎙️ বলুন…' : '🎙️ Speak…');
    });
  });

  /* live filter (marketplace / help search / directory) */
  $$('[data-filter-input]').forEach(function (inp) {
    var target = inp.getAttribute('data-filter-input');
    inp.addEventListener('input', function () {
      var q = inp.value.trim().toLowerCase();
      $$(target).forEach(function (el) { el.hidden = q && el.textContent.toLowerCase().indexOf(q) === -1; });
    });
  });

  /* FAQ accordion */
  $$('.faq-q').forEach(function (q) {
    q.addEventListener('click', function () { var a = q.nextElementSibling; if (!a) return; a.hidden = !a.hidden; var ic = q.querySelector('span:last-child'); if (ic) ic.textContent = a.hidden ? '▸' : '▾'; });
  });
  $$('[data-toggle-next]').forEach(function (b) { b.addEventListener('click', function () { var n = b.nextElementSibling; if (n) n.hidden = !n.hidden; }); });

  /* festival checklists (kept only on this phone, like the original) */
  $$('[data-checklist]').forEach(function (box) {
    var key = 'bazar360_fest_' + box.getAttribute('data-checklist');
    var saved = {}; try { saved = JSON.parse(store(key) || '{}'); } catch (e) {}
    var boxes = $$('input[type=checkbox]', box), counter = $('[data-count]', box);
    function upd() { var c = boxes.filter(function (x) { return x.checked; }).length; if (counter) counter.textContent = counter.getAttribute('data-tpl').replace('{n}', toDigits(c)).replace('{t}', toDigits(boxes.length)); }
    boxes.forEach(function (x, i) { x.checked = !!saved[i]; x.addEventListener('change', function () { saved[i] = x.checked; store(key, JSON.stringify(saved)); upd(); }); });
    upd();
  });
  function toDigits(n) { n = String(n); return LANG === 'bn' ? n.replace(/[0-9]/g, function (d) { return '০১২৩৪৫৬৭৮৯'[d]; }) : n; }

  /* photo inputs with preview */
  $$('[data-photo-btn]').forEach(function (b) {
    b.addEventListener('click', function () { var i = document.getElementById(b.getAttribute('data-photo-btn')); if (i) i.click(); });
  });
  $$('input[type=file][data-preview]').forEach(function (inp) {
    inp.addEventListener('change', function () {
      var box = document.getElementById(inp.getAttribute('data-preview')); if (!box) return; box.innerHTML = '';
      Array.prototype.slice.call(inp.files || []).slice(0, 6).forEach(function (f) {
        if (!/^image\//.test(f.type)) return; var im = document.createElement('img'); im.src = URL.createObjectURL(f); im.className = 'up-preview'; box.appendChild(im);
      });
      var form = inp.closest('form'); if (form) { var s = form.querySelector('[data-needs-photo]'); if (s) s.disabled = !inp.files.length; }
    });
  });

  /* GPS: nearest market */
  $$('[data-gps]').forEach(function (b) {
    b.addEventListener('click', function () {
      if (!navigator.geolocation) { toast('GPS ✕'); return; }
      navigator.geolocation.getCurrentPosition(function (p) {
        var u = new URL(location.href); u.searchParams.set('lat', p.coords.latitude.toFixed(5)); u.searchParams.set('lng', p.coords.longitude.toFixed(5)); location.href = u.toString();
      }, function () { toast(LANG === 'bn' ? 'লোকেশন পাওয়া যায়নি' : 'Location not available'); });
    });
  });

  /* coupon countdown */
  $$('[data-countdown]').forEach(function (el) {
    var end = new Date(el.getAttribute('data-countdown')).getTime(), tpl = el.getAttribute('data-tpl');
    function tick() { var s = Math.max(0, Math.floor((end - Date.now()) / 1000)); var h = Math.floor(s / 3600), m = Math.floor(s % 3600 / 60), x = s % 60;
      el.textContent = tpl.replace('{t}', toDigits(h + ':' + String(m).padStart(2, '0') + ':' + String(x).padStart(2, '0'))); }
    tick(); setInterval(tick, 1000);
  });

  /* buy-for-me: quick add chips + parse list */
  var bfm = $('[data-bfm]');
  if (bfm) {
    var lines = $('[data-bfm-lines]', bfm), totalEl = $('[data-bfm-total]'), hidden = $('[data-bfm-json]');
    var catalog = {}; try { catalog = JSON.parse(bfm.getAttribute('data-catalog') || '{}'); } catch (e) {}
    var items = [];
    function render() {
      lines.innerHTML = '';
      if (!items.length) { lines.innerHTML = '<p class="muted">' + bfm.getAttribute('data-empty') + '</p>'; }
      var total = 0;
      items.forEach(function (it, i) {
        var c = catalog[it.name], est = c && c.p ? c.p * it.qty : 0; total += est;
        var d = document.createElement('div'); d.className = 'bfm-line';
        d.innerHTML = '<span><strong></strong> <span class="muted"></span></span><span class="bfm-est"></span><button type="button" aria-label="remove">✕</button>';
        d.querySelector('strong').textContent = it.label || it.name;
        d.querySelector('.muted').textContent = toDigits(it.qty) + ' ' + it.unit;
        d.querySelector('.bfm-est').textContent = est ? '≈ ৳' + toDigits(Math.round(est)) : '';
        d.querySelector('button').addEventListener('click', function () { items.splice(i, 1); render(); });
        lines.appendChild(d);
      });
      if (totalEl) totalEl.textContent = total ? '≈ ৳' + toDigits(Math.round(total)) : '—';
      var bar = $('[data-bfm-total-bar]'); if (bar && items.length) bar.textContent = toDigits(items.length) + ' × ' + (total ? '≈ ৳' + toDigits(Math.round(total)) : '');
      if (hidden) hidden.value = JSON.stringify(items);
      $$('[data-bfm-submit]').forEach(function (b) { b.disabled = !items.length; });
    }
    function add(name, qty, unit) {
      name = (name || '').trim(); if (!name) return;
      var c = catalog[name] || null; qty = parseFloat(String(qty).replace(/[০-৯]/g, function (d) { return '০১২৩৪৫৬৭৮৯'.indexOf(d); })) || 1;
      items.push({ name: name, label: c ? c.l : name, qty: qty, unit: unit || (c ? c.u : '') }); render();
    }
    $$('[data-bfm-quick]').forEach(function (b) { b.addEventListener('click', function () { add(b.getAttribute('data-bfm-quick'), 1); }); });
    var addBtn = $('[data-bfm-add]');
    if (addBtn) addBtn.addEventListener('click', function () { add($('[data-bfm-name]').value, $('[data-bfm-qty]').value, $('[data-bfm-unit]').value); $('[data-bfm-name]').value = ''; });
    var nameInp = $('[data-bfm-name]'); if (nameInp && addBtn) nameInp.addEventListener('input', function () { addBtn.disabled = !nameInp.value.trim(); });
    var parseBtn = $('[data-bfm-parse]'), ta = $('[data-bfm-text]');
    if (ta && parseBtn) {
      ta.addEventListener('input', function () { parseBtn.disabled = !ta.value.trim(); });
      parseBtn.addEventListener('click', function () {
        ta.value.split(/\n+/).forEach(function (ln) {
          ln = ln.trim(); if (!ln) return;
          var m = ln.match(/^(.*?)[\s,]*([0-9০-৯.]+)\s*(\S*)\s*$/);
          if (m) add(m[1], m[2], m[3]); else add(ln, 1, '');
        });
        ta.value = ''; parseBtn.disabled = true;
      });
    }
    render();
  }

  /* parcel: live fee from rate table */
  var pf = $('[data-parcel]');
  if (pf) {
    var rates = {}; try { rates = JSON.parse(pf.getAttribute('data-rates') || '{}'); } catch (e) {}
    var out = $('[data-parcel-fee]', pf), to = $('[name=to_place]', pf);
    function calc() {
      var type = (pf.querySelector('[name=dtype]:checked') || {}).value || 'Instant';
      var dest = (to.value || '').trim().toLowerCase(), hit = null;
      Object.keys(rates).forEach(function (k) { if (!hit && dest && (dest.indexOf(k.toLowerCase()) !== -1 || k.toLowerCase().indexOf(dest) !== -1)) hit = rates[k]; });
      $$('[data-times]', pf).forEach(function (s) { s.hidden = s.getAttribute('data-times') !== type; s.disabled = s.hidden; });
      if (out) out.textContent = hit && hit[type] ? out.getAttribute('data-tpl').replace('{fee}', '৳' + toDigits(hit[type])).replace('{type}', type).replace('{dest}', hit.name) : out.getAttribute('data-none');
    }
    pf.addEventListener('input', calc); pf.addEventListener('change', calc); calc();
  }

  /* chat auto-refresh */
  var chat = $('[data-chat-thread]');
  if (chat) {
    var list = $('[data-chat-list]'); if (list) list.scrollTop = list.scrollHeight;
    setInterval(function () {
      fetch(location.href, { credentials: 'same-origin' }).then(function (r) { return r.text(); }).then(function (h) {
        var d = new DOMParser().parseFromString(h, 'text/html'), n = d.querySelector('[data-chat-list]');
        if (n && list && n.innerHTML !== list.innerHTML) { list.innerHTML = n.innerHTML; list.scrollTop = list.scrollHeight; }
      });
    }, 8000);
  }

  /* confirm dangerous admin actions */
  $$('[data-confirm]').forEach(function (f) { f.addEventListener('submit', function (e) { if (!confirm(f.getAttribute('data-confirm'))) e.preventDefault(); }); });
})();
