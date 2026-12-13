(function () {
  'use strict';
  var reduce = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  // Spotlight follows the cursor
  if (!reduce) {
    document.addEventListener('pointermove', function (e) {
      document.body.style.setProperty('--mx', e.clientX + 'px');
      document.body.style.setProperty('--my', e.clientY + 'px');
    }, { passive: true });
  }

  // Count-up numbers
  document.querySelectorAll('[data-count]').forEach(function (el) {
    var to = parseInt(el.getAttribute('data-count'), 10) || 0;
    if (reduce || to === 0) { el.textContent = to; return; }
    var t0 = null, dur = 900;
    function step(ts) {
      if (!t0) t0 = ts;
      var p = Math.min((ts - t0) / dur, 1);
      el.textContent = Math.round(to * (1 - Math.pow(1 - p, 3)));
      if (p < 1) requestAnimationFrame(step);
    }
    requestAnimationFrame(step);
  });

  // Command palette (Ctrl/Cmd + K). Built with textContent only (no innerHTML).
  var pal = null, items = [], filtered = [], idx = 0;

  function build() {
    pal = document.createElement('div');
    pal.className = 'lf-pal';
    pal.setAttribute('role', 'dialog');
    pal.setAttribute('aria-label', 'Command palette');
    var box = document.createElement('div'); box.className = 'lf-pal-box';
    var inp = document.createElement('input');
    inp.type = 'text'; inp.placeholder = 'type a command...  (esc to close)';
    inp.setAttribute('autocomplete', 'off'); inp.setAttribute('aria-label', 'Command');
    var list = document.createElement('ul'); list.className = 'lf-pal-list';
    box.appendChild(inp); box.appendChild(list); pal.appendChild(box); document.body.appendChild(pal);
    pal._inp = inp; pal._list = list;
    pal.addEventListener('mousedown', function (e) { if (e.target === pal) close(); });
    inp.addEventListener('input', render);
    inp.addEventListener('keydown', function (e) {
      if (e.key === 'ArrowDown') { e.preventDefault(); idx = Math.min(idx + 1, filtered.length - 1); paint(); }
      else if (e.key === 'ArrowUp') { e.preventDefault(); idx = Math.max(idx - 1, 0); paint(); }
      else if (e.key === 'Enter') { e.preventDefault(); run(filtered[idx]); }
      else if (e.key === 'Escape') { e.preventDefault(); close(); }
    });
  }

  function collect() {
    items = []; var seen = {};
    document.querySelectorAll('[data-cmd]').forEach(function (el) {
      var label = el.getAttribute('data-cmd');
      if (seen[label]) return; seen[label] = true;
      items.push({ label: label, hint: el.getAttribute('data-hint') || '', el: el });
    });
  }

  function render() {
    var q = pal._inp.value.trim().toLowerCase();
    filtered = items.filter(function (i) {
      return !q || i.label.toLowerCase().indexOf(q) > -1 || i.hint.toLowerCase().indexOf(q) > -1;
    });
    idx = 0; paint();
  }

  function paint() {
    var ul = pal._list;
    while (ul.firstChild) ul.removeChild(ul.firstChild);
    if (!filtered.length) {
      var e = document.createElement('li'); e.className = 'empty'; e.textContent = 'command not found'; ul.appendChild(e); return;
    }
    filtered.forEach(function (it, i) {
      var li = document.createElement('li'); if (i === idx) li.className = 'on';
      var a = document.createElement('span'); a.textContent = it.label;
      var b = document.createElement('small'); b.textContent = it.hint;
      li.appendChild(a); li.appendChild(b);
      li.addEventListener('mousedown', function (ev) { ev.preventDefault(); run(it); });
      ul.appendChild(li);
    });
    var on = ul.querySelector('.on');
    if (on && on.scrollIntoView) on.scrollIntoView({ block: 'nearest' });
  }

  function run(it) { if (!it) return; close(); it.el.click(); }
  function open() { if (!pal) build(); collect(); pal.classList.add('open'); pal._inp.value = ''; render(); pal._inp.focus(); }
  function close() { if (pal) pal.classList.remove('open'); }
  function toggle() { if (pal && pal.classList.contains('open')) close(); else open(); }

  var btn = document.getElementById('lf-open-pal');
  if (btn) btn.addEventListener('click', open);

  document.addEventListener('keydown', function (e) {
    var tag = (e.target.tagName || '').toLowerCase();
    var typing = tag === 'input' || tag === 'textarea' || tag === 'select' || e.target.isContentEditable;
    if ((e.ctrlKey || e.metaKey) && (e.key === 'k' || e.key === 'K')) { e.preventDefault(); toggle(); return; }
    if (e.key === '/' && !typing) {
      var s = document.querySelector('.lf-grep input[name=q]');
      if (s) { e.preventDefault(); s.focus(); s.select(); }
    }
  });
})();
