// Services page: goal tabs on wide screens, accordions on small screens, and a search box.
// Without this script every goal and service is still on the page, so nothing is hidden.
(function () {
  var goals = [].slice.call(document.querySelectorAll('[data-goal]'));
  if (!goals.length) return;
  var tabs = [].slice.call(document.querySelectorAll('[data-tab]'));
  var searchBox = document.getElementById('svc-search');
  var input = document.getElementById('svc-q');
  var status = document.getElementById('svc-status');
  var wide = window.matchMedia('(min-width: 768px)');
  var current = goals[0].id; // goal shown on wide screens
  var opened = {};           // goals opened on small screens
  var query = '';
  var chevron = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg>';

  goals.forEach(function (g) {
    var h = g.querySelector('h2');
    h.setAttribute('data-label', h.textContent.trim());
  });

  // Small screens: each goal heading holds a button. Wide screens: plain heading.
  function setToggles(on) {
    goals.forEach(function (g) {
      var h = g.querySelector('h2');
      var has = !!h.firstElementChild;
      if (on && !has) {
        var b = document.createElement('button');
        b.type = 'button';
        b.className = 'goal-toggle';
        b.setAttribute('aria-controls', g.id + '-body');
        b.innerHTML = '<span></span>' + chevron;
        b.firstChild.textContent = h.getAttribute('data-label');
        b.addEventListener('click', function () { opened[g.id] = !opened[g.id]; render(); });
        h.textContent = '';
        h.appendChild(b);
      } else if (!on && has) {
        h.textContent = h.getAttribute('data-label');
      }
    });
  }

  function render() {
    var q = query.trim().toLowerCase();
    var matches = 0;
    setToggles(!wide.matches);
    goals.forEach(function (g) {
      var hits = 0;
      [].forEach.call(g.querySelectorAll('[data-service]'), function (li) {
        var ok = !q || li.getAttribute('data-text').indexOf(q) !== -1;
        li.hidden = !ok;
        if (ok) hits++;
      });
      var show = wide.matches ? (q ? hits > 0 : g.id === current) : (!q || hits > 0);
      var open = wide.matches || !!q || !!opened[g.id];
      g.hidden = !show;
      g.querySelector('[data-body]').hidden = !open;
      var btn = g.querySelector('.goal-toggle');
      if (btn) btn.setAttribute('aria-expanded', String(open));
      if (show) matches += hits;
    });
    tabs.forEach(function (t) {
      if (!q && t.getAttribute('data-tab') === current) t.setAttribute('aria-current', 'true');
      else t.removeAttribute('aria-current');
    });
    status.textContent = q ? (matches ? matches + (matches === 1 ? ' service matches.' : ' services match.') : 'No service matches your search.') : '';
  }

  function fromHash() {
    var id = location.hash.slice(1);
    var g = goals.filter(function (x) { return x.id === id; })[0];
    if (!g) return false;
    current = id;
    opened[id] = true;
    query = '';
    input.value = '';
    render();
    g.scrollIntoView();
    return true;
  }

  tabs.forEach(function (t) {
    t.addEventListener('click', function (e) {
      if (!wide.matches) return;
      e.preventDefault();
      current = t.getAttribute('data-tab');
      query = '';
      input.value = '';
      history.replaceState(null, '', '#' + current);
      render();
    });
  });

  input.addEventListener('input', function () { query = input.value; render(); });
  wide.addEventListener('change', render);
  window.addEventListener('hashchange', fromHash);

  searchBox.hidden = false;
  if (!fromHash()) render();
})();
