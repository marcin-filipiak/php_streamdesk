(function () {
  'use strict';

  function showOffline(card) {
    if (!card) return;
    var overlay = card.querySelector('.card-img-overlay');
    if (overlay) overlay.classList.remove('d-none');
  }

  function addCacheBuster(rawUrl) {
    try {
      var url = new URL(rawUrl, window.location.href);
      url.searchParams.set('_', String(Date.now()));
      return url.toString();
    } catch (e) {
      return rawUrl + (rawUrl.indexOf('?') === -1 ? '?' : '&') + '_=' + Date.now();
    }
  }

  // Offline detection
  document.querySelectorAll('.ratio').forEach(function (ratio) {
    var card = ratio.closest('.card');
    if (!card) return;

    ratio.addEventListener('error', function (event) {
      var target = event.target;
      if (!target || !target.matches) return;
      if (target.matches('img.card-img, video.card-img, video.card-img source')) {
        showOffline(card);
      }
    }, true);

    ratio.querySelectorAll('img.card-img').forEach(function (img) {
      if (img.complete && img.naturalWidth === 0) {
        showOffline(card);
      }
    });
  });

  // Auto-refresh
  document.querySelectorAll('[data-refresh]').forEach(function (card) {
    var interval = parseInt(card.getAttribute('data-refresh'), 10);
    if (!interval || interval < 5) return;

    window.setInterval(function () {
      var img = card.querySelector('img.card-img');
      if (img && img.getAttribute('src')) {
        img.src = addCacheBuster(img.getAttribute('src'));
      }

      var iframe = card.querySelector('iframe.js-refresh-iframe');
      if (iframe && iframe.getAttribute('src')) {
        iframe.src = addCacheBuster(iframe.getAttribute('src'));
      }

      var metarEl = card.querySelector('[data-metar-code]');
      if (metarEl) {
        var code = metarEl.getAttribute('data-metar-code') || '';
        if (!code) return;

        fetch('index.php?op=metar&code=' + encodeURIComponent(code), { cache: 'no-store' })
          .then(function (response) {
            if (!response.ok) throw new Error('METAR request failed');
            return response.text();
          })
          .then(function (text) {
            text = text.trim();

            var raw = metarEl.querySelector('.metar-raw');
            if (raw) {
              raw.textContent = text;
              raw.classList.toggle('d-none', text === '');
            }

            var empty = metarEl.querySelector('.metar-empty');
            if (empty) {
              empty.classList.toggle('d-none', text !== '');
            }

            var time = metarEl.querySelector('.metar-time');
            if (time) time.textContent = new Date().toLocaleTimeString();
          })
          .catch(function () {});
      }
    }, interval * 1000);
  });
})();
