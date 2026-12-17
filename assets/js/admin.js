/* BAZAR360 admin — simple visual editor, image previews, confirmations */
(function () {
  'use strict';
  var $$ = function (s, r) { return Array.prototype.slice.call((r || document).querySelectorAll(s)); };

  // confirm before delete
  $$('[data-confirm]').forEach(function (f) { f.addEventListener('submit', function (e) { if (!confirm(f.getAttribute('data-confirm'))) e.preventDefault(); }); });

  // live preview of chosen pictures
  $$('input[type=file][data-preview]').forEach(function (inp) {
    inp.addEventListener('change', function () {
      var box = document.getElementById(inp.getAttribute('data-preview')); if (!box || !inp.files[0]) return;
      box.innerHTML = ''; var im = document.createElement('img'); im.className = 'a-thumb a-thumb-lg'; im.src = URL.createObjectURL(inp.files[0]); box.appendChild(im);
    });
  });

  // visual (WYSIWYG) editor for page bodies — no HTML knowledge needed
  $$('[data-rte]').forEach(function (wrap) {
    var ta = document.getElementById(wrap.getAttribute('data-rte'));
    var area = wrap.querySelector('.a-rte-area');
    var source = false;
    area.innerHTML = ta.value;
    function sync() { if (!source) ta.value = area.innerHTML; }
    area.addEventListener('input', sync);
    wrap.querySelectorAll('[data-cmd]').forEach(function (b) {
      b.addEventListener('click', function () {
        var cmd = b.getAttribute('data-cmd');
        if (cmd === 'source') {
          source = !source;
          if (source) { ta.value = area.innerHTML; ta.hidden = false; area.hidden = true; }
          else { area.innerHTML = ta.value; ta.hidden = true; area.hidden = false; }
          return;
        }
        area.focus();
        if (cmd === 'createLink') { var u = prompt('Link (e.g. orders, support or https://…)'); if (u) document.execCommand('createLink', false, u); }
        else if (cmd === 'card') { document.execCommand('insertHTML', false, '<section class="card"><h2>Heading</h2><p>Text…</p></section><p></p>'); }
        else document.execCommand(cmd, false, b.getAttribute('data-val') || null);
        sync();
      });
    });
    var form = wrap.closest('form'); if (form) form.addEventListener('submit', function () { if (!source) ta.value = area.innerHTML; });
  });
})();
