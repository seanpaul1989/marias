/* Maria's Kitchen: site interactions */
(function () {
  'use strict';

  var root = document.documentElement;
  var body = document.body;

  /* ------------------------------------------------ sticky header state */
  var header = document.getElementById('site-header');
  var toTop = document.querySelector('.to-top');
  var ticking = false;

  function onScroll() {
    var y = window.scrollY;
    if (header) header.classList.toggle('scrolled', y > 50);
    if (toTop) toTop.classList.toggle('visible', y > 600);
    ticking = false;
  }
  window.addEventListener('scroll', function () {
    if (!ticking) { ticking = true; requestAnimationFrame(onScroll); }
  }, { passive: true });
  onScroll();

  if (toTop) {
    toTop.addEventListener('click', function () {
      window.scrollTo({ top: 0, behavior: 'smooth' });
      var target = document.querySelector('.logo');
      if (target) target.focus({ preventScroll: true });
    });
  }

  /* ------------------------------------------------ mobile menu */
  var menu = document.getElementById('mobile-menu');
  var overlay = document.getElementById('mobile-overlay');
  var toggle = document.querySelector('.menu-toggle');
  var closeBtn = document.querySelector('.menu-close');
  var savedScrollY = 0;
  var isOpen = false;

  function openMenu() {
    if (isOpen) return;
    isOpen = true;
    savedScrollY = window.scrollY;
    body.style.position = 'fixed';
    body.style.top = '-' + savedScrollY + 'px';
    body.style.left = '0';
    body.style.right = '0';
    body.style.width = '100%';
    body.classList.add('menu-open');
    menu.removeAttribute('inert');
    toggle.setAttribute('aria-expanded', 'true');
    toggle.setAttribute('aria-label', 'Close menu');
    setTimeout(function () { closeBtn.focus({ preventScroll: true }); }, 50);
  }

  function closeMenu(restoreFocus) {
    if (!isOpen) return;
    isOpen = false;
    body.classList.remove('menu-open');
    menu.setAttribute('inert', '');
    toggle.setAttribute('aria-expanded', 'false');
    toggle.setAttribute('aria-label', 'Open menu');
    body.style.position = '';
    body.style.top = '';
    body.style.left = '';
    body.style.right = '';
    body.style.width = '';
    var prev = root.style.scrollBehavior;
    root.style.scrollBehavior = 'auto';
    window.scrollTo(0, savedScrollY);
    root.style.scrollBehavior = prev;
    if (restoreFocus !== false) toggle.focus({ preventScroll: true });
  }

  if (menu && toggle) {
    toggle.addEventListener('click', function () { isOpen ? closeMenu() : openMenu(); });
    closeBtn.addEventListener('click', function () { closeMenu(); });
    overlay.addEventListener('click', function () { closeMenu(); });
    menu.querySelectorAll('a').forEach(function (a) {
      a.addEventListener('click', function () { closeMenu(false); });
    });
    document.addEventListener('keydown', function (e) {
      if (!isOpen) return;
      if (e.key === 'Escape') closeMenu();
      if (e.key === 'Tab') {
        // keep focus inside the drawer
        var f = menu.querySelectorAll('a, button');
        var first = f[0], last = f[f.length - 1];
        if (e.shiftKey && document.activeElement === first) { e.preventDefault(); last.focus(); }
        else if (!e.shiftKey && document.activeElement === last) { e.preventDefault(); first.focus(); }
      }
    });
    window.addEventListener('resize', function () {
      if (isOpen && window.innerWidth > 900) closeMenu(false);
    });
  }

  /* ------------------------------------------------ form validation helpers */
  var EMAIL_RE = /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/;

  function setError(input, msg) {
    var field = input.closest('.field');
    var err = field && field.querySelector('.field-error');
    if (field) field.classList.toggle('invalid', !!msg);
    if (err) err.textContent = msg || '';
    input.setAttribute('aria-invalid', msg ? 'true' : 'false');
    if (err) {
      if (!err.id) err.id = input.id + '-error';
      if (msg) input.setAttribute('aria-describedby', err.id);
      else input.removeAttribute('aria-describedby');
    }
  }

  function validate(input) {
    var v = input.value.trim();
    var label = (input.closest('.field').querySelector('label') || {}).textContent || 'This field';
    label = label.replace('*', '').trim();
    if (input.required && !v) {
      return setError(input, input.tagName === 'SELECT' ? 'Please choose a topic.' : label + ' is required.'), false;
    }
    if (input.type === 'email' && v && !EMAIL_RE.test(v)) {
      return setError(input, 'Please enter a valid email address, like name@example.com.'), false;
    }
    var min = parseInt(input.getAttribute('minlength'), 10);
    if (min && v.length < min) {
      return setError(input, label + ' must be at least ' + min + ' characters.'), false;
    }
    setError(input, '');
    return true;
  }

  // Forms post to the server (api/contact, api/subscribe). Success is only shown
  // when the server confirms the submission was saved.
  function wireForm(form) {
    var inputs = form.querySelectorAll('.field input, .field select, .field textarea');
    var ok = form.querySelector('.form-success');
    var fail = form.querySelector('.form-fail');
    var btn = form.querySelector('button[type="submit"]');

    inputs.forEach(function (input) {
      input.addEventListener('blur', function () { if (input.value.trim()) validate(input); });
      input.addEventListener('input', function () {
        if (input.closest('.field').classList.contains('invalid')) validate(input);
      });
    });

    form.addEventListener('submit', function (e) {
      e.preventDefault();
      if (ok) ok.hidden = true;
      if (fail) fail.hidden = true;
      var firstBad = null;
      inputs.forEach(function (input) { if (!validate(input) && !firstBad) firstBad = input; });
      if (firstBad) { firstBad.focus(); return; }

      btn.disabled = true;
      btn.setAttribute('aria-busy', 'true');
      fetch(form.action, { method: 'POST', body: new FormData(form), headers: { Accept: 'application/json' } })
        .then(function (res) {
          return res.json().catch(function () { return { ok: false }; }).then(function (data) { return { status: res.status, data: data }; });
        })
        .then(function (r) {
          if (r.data && r.data.ok) {
            form.reset();
            ok.hidden = false;
            ok.scrollIntoView({ block: 'nearest' });
            return;
          }
          if (r.data && r.data.errors) {
            // server side validation messages
            var first = null;
            Object.keys(r.data.errors).forEach(function (name) {
              var input = form.querySelector('[name="' + name + '"]');
              if (input) { setError(input, r.data.errors[name]); first = first || input; }
            });
            if (first) { first.focus(); return; }
          }
          throw new Error((r.data && r.data.error) || 'failed');
        })
        .catch(function () {
          if (fail) { fail.hidden = false; fail.scrollIntoView({ block: 'nearest' }); }
        })
        .then(function () {
          btn.disabled = false;
          btn.removeAttribute('aria-busy');
        });
    });
  }

  document.querySelectorAll('.js-ajax-form').forEach(wireForm);

  /* ------------------------------------------------ recipes listing: search, filter, sort */
  var grid = document.getElementById('recipe-grid');
  if (grid) {
    var cards = Array.prototype.slice.call(grid.querySelectorAll('.recipe-card'));
    var originalOrder = cards.slice();
    var search = document.getElementById('recipe-search');
    var sort = document.getElementById('recipe-sort');
    var chips = document.querySelectorAll('.chip');
    var count = document.getElementById('result-count');
    var empty = document.getElementById('empty-state');
    var reset = document.getElementById('reset-filters');
    var params = new URLSearchParams(location.search);
    var state = {
      category: params.get('category') || 'all',
      q: params.get('q') || '',
      sort: params.get('sort') || 'featured',
    };
    if (!document.querySelector('.chip[data-filter="' + state.category + '"]')) state.category = 'all';
    search.value = state.q;
    sort.value = ['featured', 'quick', 'az'].indexOf(state.sort) > -1 ? state.sort : 'featured';

    function apply(pushUrl) {
      var words = state.q.toLowerCase().trim().split(/\s+/).filter(Boolean);
      var shown = 0;
      cards.forEach(function (c) {
        var okCat = state.category === 'all' || c.dataset.category === state.category;
        var hay = c.dataset.search;
        var okQ = words.every(function (w) { return hay.indexOf(w) > -1; });
        c.hidden = !(okCat && okQ);
        if (!c.hidden) shown++;
      });

      var sorted = originalOrder.slice();
      if (sort.value === 'quick') sorted.sort(function (a, b) { return a.dataset.time - b.dataset.time; });
      else if (sort.value === 'az') sorted.sort(function (a, b) { return a.dataset.title.localeCompare(b.dataset.title); });
      else sorted.sort(function (a, b) { return b.dataset.featured - a.dataset.featured; });
      sorted.forEach(function (c) { grid.appendChild(c); });

      chips.forEach(function (ch) {
        ch.setAttribute('aria-pressed', ch.dataset.filter === state.category ? 'true' : 'false');
      });

      var catLabel = '';
      if (state.category !== 'all') {
        var active = document.querySelector('.chip[data-filter="' + state.category + '"]');
        catLabel = ' in ' + active.firstChild.textContent.trim();
      }
      count.textContent = 'Showing ' + shown + ' ' + (shown === 1 ? 'recipe' : 'recipes') + catLabel +
        (state.q ? ' for “' + state.q + '”' : '');
      empty.hidden = shown !== 0;
      grid.hidden = shown === 0;

      if (pushUrl) {
        var p = new URLSearchParams();
        if (state.category !== 'all') p.set('category', state.category);
        if (state.q) p.set('q', state.q);
        if (sort.value !== 'featured') p.set('sort', sort.value);
        var qs = p.toString();
        history.replaceState(null, '', location.pathname + (qs ? '?' + qs : ''));
      }
    }

    chips.forEach(function (ch) {
      ch.addEventListener('click', function () { state.category = ch.dataset.filter; apply(true); });
    });
    var debounce;
    search.addEventListener('input', function () {
      clearTimeout(debounce);
      debounce = setTimeout(function () { state.q = search.value.trim(); apply(true); }, 150);
    });
    sort.addEventListener('change', function () { apply(true); });
    reset.addEventListener('click', function () {
      state.category = 'all'; state.q = ''; search.value = ''; sort.value = 'featured';
      apply(true);
      search.focus();
    });
    apply(false);
  }

  /* ------------------------------------------------ recipe page: servings scaler */
  // Must match formatQty() in build.js
  function formatQty(n) {
    if (n >= 10) return String(Math.round(n));
    var whole = Math.floor(n);
    var frac = n - whole;
    var options = [[0, ''], [0.25, '¼'], [1 / 3, '⅓'], [0.5, '½'], [2 / 3, '⅔'], [0.75, '¾'], [1, '']];
    var best = options[0];
    options.forEach(function (o) { if (Math.abs(frac - o[0]) < Math.abs(frac - best[0])) best = o; });
    var w = best[0] === 1 ? whole + 1 : whole;
    if (!w && !best[1]) return '¼';
    return (w || '') + best[1];
  }

  var servings = document.querySelector('.servings');
  if (servings) {
    var base = parseInt(servings.dataset.base, 10);
    var current = base;
    var out = servings.querySelector('.servings-value');
    var amounts = document.querySelectorAll('.ing-amt');
    var btns = servings.querySelectorAll('.servings-btn');

    function render() {
      var factor = current / base;
      amounts.forEach(function (el) {
        var q = parseFloat(el.dataset.q) * factor;
        var unit = q > 1 ? el.dataset.many : el.dataset.one;
        el.textContent = formatQty(q) + (unit ? ' ' + unit : '');
      });
      out.innerHTML = '<strong>' + current + '</strong> <span>' + (current === 1 ? 'serving' : 'servings') + '</span>';
      btns[0].disabled = current <= 1;
      btns[1].disabled = current >= base * 4;
    }
    btns.forEach(function (b) {
      b.addEventListener('click', function () {
        current = Math.max(1, Math.min(base * 4, current + parseInt(b.dataset.step, 10)));
        render();
      });
    });
    render();
  }

  /* ------------------------------------------------ recipe page: step tracking */
  document.querySelectorAll('.step-num').forEach(function (btn, i) {
    btn.addEventListener('click', function () {
      var step = btn.closest('.step');
      var done = step.classList.toggle('done');
      btn.setAttribute('aria-pressed', done ? 'true' : 'false');
      btn.setAttribute('aria-label', (done ? 'Step ' + (i + 1) + ' done, mark as not done' : 'Mark step ' + (i + 1) + ' as done'));
    });
  });

  /* ------------------------------------------------ recipe page: print + copy link */
  document.querySelectorAll('.js-print').forEach(function (b) {
    b.addEventListener('click', function () { window.print(); });
  });

  document.querySelectorAll('.js-share').forEach(function (b) {
    var label = b.querySelector('span');
    b.addEventListener('click', function () {
      var url = location.href.split('#')[0];
      function done() {
        b.classList.add('copied');
        label.textContent = 'Link copied';
        setTimeout(function () { b.classList.remove('copied'); label.textContent = 'Copy link'; }, 2200);
      }
      if (navigator.clipboard && window.isSecureContext) {
        navigator.clipboard.writeText(url).then(done, fallback);
      } else {
        fallback();
      }
      function fallback() {
        var t = document.createElement('textarea');
        t.value = url;
        t.setAttribute('readonly', '');
        t.style.position = 'absolute';
        t.style.left = '-9999px';
        document.body.appendChild(t);
        t.select();
        try { document.execCommand('copy'); } catch (err) { /* ignore */ }
        document.body.removeChild(t);
        done();
      }
    });
  });

  /* ------------------------------------------------ broken image fallback */
  document.querySelectorAll('img').forEach(function (im) {
    im.addEventListener('error', function () { im.style.visibility = 'hidden'; }, { once: true });
  });
})();
