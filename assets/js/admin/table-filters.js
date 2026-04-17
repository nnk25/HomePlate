// Shared helper for server-side search/filtering on admin tables.
// Reads existing inputs/selects, syncs them to URL query params, and reloads.
(function () {
  function debounce(fn, waitMs) {
    var t = null;
    return function () {
      var ctx = this;
      var args = arguments;
      if (t) clearTimeout(t);
      t = setTimeout(function () {
        t = null;
        fn.apply(ctx, args);
      }, waitMs);
    };
  }

  function getEl(selector) {
    if (!selector) return null;
    return document.querySelector(selector);
  }

  function setControlValue(el, value) {
    if (!el) return;
    if (el.tagName === 'SELECT') {
      el.value = value;
      return;
    }
    if (el.type === 'checkbox') {
      el.checked = value === '1' || value === 'true';
      return;
    }
    el.value = value;
  }

  function getControlValue(el) {
    if (!el) return '';
    if (el.type === 'checkbox') return el.checked ? '1' : '';
    return (el.value || '').toString();
  }

  function buildUrlWithParams(params) {
    var url = new URL(window.location.href);
    // Replace (do not append duplicates)
    Object.keys(params).forEach(function (k) {
      var v = params[k];
      if (v === null || v === undefined || v === '') url.searchParams.delete(k);
      else url.searchParams.set(k, v);
    });
    return url.toString();
  }

  function initTableFilters(config) {
    config = config || {};
    var bindings = config.bindings || [];
    var pageParam = config.pageParam || 'page';
    var resetPageOnChange = config.resetPageOnChange !== false;
    var debounceMs = typeof config.debounceMs === 'number' ? config.debounceMs : 300;

    var url = new URL(window.location.href);

    // Hydrate controls from URL params.
    bindings.forEach(function (b) {
      var el = getEl(b.selector);
      if (!el) return;
      var raw = url.searchParams.get(b.param);
      if (raw === null) return;
      setControlValue(el, raw);
    });

    function applyChange() {
      var updates = {};
      bindings.forEach(function (b) {
        var el = getEl(b.selector);
        if (!el) return;
        var v = getControlValue(el);
        if (b.normalize) v = b.normalize(v);
        updates[b.param] = v;
      });
      if (resetPageOnChange) updates[pageParam] = '1';
      var nextUrl = buildUrlWithParams(updates);
      // Replace URL immediately for a predictable back button experience.
      window.history.replaceState({}, '', nextUrl);
      window.location.href = nextUrl;
    }

    var applyChangeDebounced = debounce(applyChange, debounceMs);

    // Attach listeners.
    bindings.forEach(function (b) {
      var el = getEl(b.selector);
      if (!el) return;
      var ev = b.event || (el.tagName === 'SELECT' ? 'change' : 'input');
      var handler = (ev === 'input' && (el.tagName === 'INPUT' || el.tagName === 'TEXTAREA'))
        ? applyChangeDebounced
        : applyChange;
      el.addEventListener(ev, handler);
    });
  }

  window.initTableFilters = initTableFilters;
})();

