/* CareHub UI helpers (واجهة فقط): القائمة، الجداول، البحث، تبديل الحقول.
   لا يوجد أي تخزين محلي للبيانات: كل البيانات تُقرأ من الخادم. */
(function () {
  'use strict';

  function closeMenu() {
    document.body.classList.remove('ch-nav-open');
    document.querySelectorAll('.nav-toggle').forEach(function (b) { b.setAttribute('aria-expanded', 'false'); });
  }

  function buildMenu() {
    var top = document.querySelector('.top');
    if (!top) return;
    var nav = top.querySelector('.nav');
    if (!nav) return;
    var links = Array.prototype.slice.call(nav.querySelectorAll('.links a'));
    var actions = Array.prototype.slice.call(nav.querySelectorAll('.nav-actions > *')).filter(function (n) { return n.tagName !== 'SPAN'; });
    var roleSpan = nav.querySelector('.nav-actions > span');
    var roleLabel = roleSpan ? ((roleSpan.querySelector('small') || {}).textContent || roleSpan.textContent || '') : '';
    if (!links.length) return;

    var sig = links.map(function (a) { return (a.getAttribute('href') || '') + ':' + a.textContent.trim() + ':' + a.className; }).join('~')
      + '|' + actions.map(function (a) { return a.textContent.trim(); }).join('~') + '|' + roleLabel;
    if (top.querySelector('.nav-toggle') && sig === nav.getAttribute('data-ch-sig')) return;
    nav.setAttribute('data-ch-sig', sig);

    top.querySelectorAll('.nav-toggle').forEach(function (b) { b.remove(); });
    top.querySelectorAll('.ch-mobile-menu').forEach(function (m) { m.remove(); });
    nav.classList.toggle('nav-many', links.length > 5);

    var btn = document.createElement('button');
    btn.type = 'button';
    btn.className = 'nav-toggle';
    btn.setAttribute('aria-label', 'فتح قائمة التنقل');
    btn.setAttribute('aria-controls', 'chMobileMenu');
    btn.setAttribute('aria-expanded', document.body.classList.contains('ch-nav-open') ? 'true' : 'false');
    btn.innerHTML = '<span></span><span></span><span></span>';

    var panel = document.createElement('div');
    panel.className = 'ch-mobile-menu';
    panel.id = 'chMobileMenu';
    var html = '';
    if (roleLabel.trim()) html += '<div class="ch-mobile-role">' + roleLabel.trim() + '</div>';
    html += '<div class="ch-mobile-links">' + links.map(function (a) {
      var cls = [a.classList.contains('active') ? 'active' : '', a.classList.contains('emergency-link') ? 'emergency-link' : ''].filter(Boolean).join(' ');
      return '<a href="' + (a.getAttribute('href') || '#') + '"' + (cls ? ' class="' + cls + '"' : '') + '>' + a.textContent.trim() + '</a>';
    }).join('') + '</div>';
    panel.innerHTML = html;

    if (actions.length) {
      var wrap = document.createElement('div');
      wrap.className = 'ch-mobile-actions';
      actions.forEach(function (a) {
        var c = a.cloneNode(true);
        c.removeAttribute('id');
        c.className = 'btn ' + (a.classList.contains('primary') ? 'primary' : 'outline');
        wrap.appendChild(c);
      });
      if (wrap.children.length) panel.appendChild(wrap);
    }

    nav.appendChild(btn);
    top.appendChild(panel);
    btn.addEventListener('click', function () {
      var open = document.body.classList.toggle('ch-nav-open');
      btn.setAttribute('aria-expanded', open ? 'true' : 'false');
    });
    panel.addEventListener('click', function (e) { if (e.target.closest('a')) closeMenu(); });
  }

  function wrapTables() {
    document.querySelectorAll('table.table').forEach(function (t) {
      if (t.closest('.ch-table-scroll')) return;
      var wrap = document.createElement('div');
      wrap.className = 'ch-table-scroll';
      t.parentNode.insertBefore(wrap, t);
      wrap.appendChild(t);
    });
  }

  function norm(v) {
    return String(v || '').trim().toLowerCase().replace(/[أإآ]/g, 'ا').replace(/ة/g, 'ه');
  }

  function filterProviders() {
    var q = norm((document.getElementById('providerQuery') || {}).value || '');
    var gender = (document.getElementById('genderFilter') || {}).value || '';
    var qual = (document.getElementById('qualificationFilter') || {}).value || '';
    var area = (document.getElementById('areaFilter') || {}).value || '';
    var avail = (document.getElementById('availabilityFilter') || {}).value || '';
    document.querySelectorAll('#providerCards .provider-card').forEach(function (card) {
      var ok = true;
      if (q && norm(card.getAttribute('data-search')).indexOf(q) === -1) ok = false;
      if (gender && card.getAttribute('data-gender') !== gender) ok = false;
      if (qual && card.getAttribute('data-qualification') !== qual) ok = false;
      if (area && card.getAttribute('data-area') !== area) ok = false;
      if (avail && card.getAttribute('data-available') !== avail) ok = false;
      card.hidden = !ok;
    });
  }

  function renderLabDirectory() {
    var box = document.getElementById('labSearch');
    var q = norm(box ? box.value : '');
    document.querySelectorAll('#labDirectory .card').forEach(function (card) {
      card.hidden = q ? norm(card.getAttribute('data-search')).indexOf(q) === -1 : false;
    });
  }

  function bindServiceSearch() {
    var s = document.getElementById('serviceSearch');
    if (!s) return;
    s.addEventListener('input', function () {
      document.querySelectorAll('.service-card').forEach(function (c) { c.hidden = !c.innerText.includes(s.value); });
    });
  }

  function bindCarousel() {
    var track = document.getElementById('compareCarousel');
    if (!track) return;
    var prev = document.querySelector('[data-carousel-prev]');
    var next = document.querySelector('[data-carousel-next]');
    if (prev) prev.addEventListener('click', function () { track.scrollBy({ left: track.clientWidth * 0.8, behavior: 'smooth' }); });
    if (next) next.addEventListener('click', function () { track.scrollBy({ left: -track.clientWidth * 0.8, behavior: 'smooth' }); });
  }

  function toggleProviderFields() {
    var role = document.getElementById('role');
    if (!role) return;
    var r = role.value;
    var certificateFields = document.getElementById('certificateFields');
    var certificate = document.getElementById('certificate');
    if (certificateFields && certificate) {
      var professional = ['provider', 'lab', 'pharmacy'].includes(r);
      certificateFields.hidden = !professional;
      certificate.disabled = !professional;
      certificate.required = professional;
      certificate.onchange = function () {
        document.getElementById('certificate-file-name').textContent = certificate.files.length
          ? 'الملف المختار: ' + certificate.files[0].name : '';
      };
    }
    var map = { provider: 'providerFields', lab: 'labFields', pharmacy: 'pharmacyFields' };
    Object.keys(map).forEach(function (key) {
      var box = document.getElementById(map[key]);
      if (!box) return;
      var on = r === key;
      box.hidden = !on;
      box.querySelectorAll('input, select, textarea').forEach(function (f) {
        if (f.dataset.wasRequired === undefined) f.dataset.wasRequired = f.required ? '1' : '0';
        f.required = on && f.dataset.wasRequired === '1';
        // حقول القسم المخفي لا تُرسل مع النموذج (تمنع تعارض الأسماء مثل organization_name)
        f.disabled = !on;
      });
    });
  }

  function bindReadonlyForms() {
    document.querySelectorAll('form[data-readonly]').forEach(function (form) {
      form.addEventListener('submit', function (e) {
        e.preventDefault();
        var note = form.querySelector('.ch-readonly-note');
        if (!note) {
          note = document.createElement('div');
          note.className = 'notice ch-readonly-note';
          note.style.margin = '12px 0';
          note.textContent = 'هذا النموذج غير مفعّل في هذه النسخة: الباك إند الحالي فيه تسجيل الدخول وإنشاء الحساب فقط، ولم يتم إرسال أي بيانات.';
          form.insertBefore(note, form.firstChild);
        }
      });
    });
  }

  window.chLogout = function () {
    var f = document.getElementById('ch-logout-form');
    if (f) f.submit();
  };
  window.chNotImplemented = function () {
    alert('هذا الإجراء غير مفعّل في هذه النسخة: الباك إند الحالي فيه تسجيل الدخول وإنشاء الحساب فقط.');
  };
  window.filterProviders = filterProviders;
  window.renderLabDirectory = renderLabDirectory;
  window.toggleProviderFields = toggleProviderFields;

  document.addEventListener('DOMContentLoaded', function () {
    buildMenu();
    wrapTables();
    bindServiceSearch();
    bindCarousel();
    bindReadonlyForms();
    var role = document.getElementById('role');
    if (role) { role.addEventListener('change', toggleProviderFields); toggleProviderFields(); }
    document.addEventListener('keydown', function (e) { if (e.key === 'Escape') closeMenu(); });
    document.addEventListener('click', function (e) {
      if (!document.body.classList.contains('ch-nav-open')) return;
      if (e.target.closest('.top')) return;
      closeMenu();
    });
    window.addEventListener('resize', function () { if (window.innerWidth > 900) closeMenu(); });
  });
})();
