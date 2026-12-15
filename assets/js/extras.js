/* Merged from the RansTech Growth Pack, Extras and Site Updates plugins. */
(function () {
  'use strict';

  var RGP = window.RGP || { ajax: '', ga: '' };
  var $ = function (s, c) { return (c || document).querySelector(s); };
  var $$ = function (s, c) { return Array.prototype.slice.call((c || document).querySelectorAll(s)); };

  function ready(fn) {
    if (document.readyState !== 'loading') { fn(); } else { document.addEventListener('DOMContentLoaded', fn); }
  }

  /* Analytics events (dataLayer + gtag when loaded) */
  function track(name, label) {
    try {
      window.dataLayer = window.dataLayer || [];
      window.dataLayer.push({ event: name, label: label });
      if (typeof window.gtag === 'function') { window.gtag('event', name, { event_label: label }); }
    } catch (e) {}
  }

  /* ---------------------------------------------------------------
   * "Ring ring" before the AI voice demo speaks
   * Wraps the browser speech engine the demo already uses.
   * ------------------------------------------------------------- */
  (function ringRing() {
    var synth = window.speechSynthesis;
    if (!synth || !synth.speak || synth.__rtPatched) { return; }
    synth.__rtPatched = true;

    var origSpeak = synth.speak.bind(synth);
    var origCancel = synth.cancel.bind(synth);
    var queue = [], ringing = false, last = 0, token = 0, ctx = null, nodes = [], toast = null;

    function showToast(on) {
      if (!toast) {
        toast = document.createElement('div');
        toast.className = 'rt-ring-toast';
        toast.setAttribute('role', 'status');
        toast.textContent = '\uD83D\uDCDE Ring ring\u2026 connecting you to Ava';
        document.body.appendChild(toast);
      }
      toast.classList.toggle('is-on', !!on);
    }

    function stopRing() {
      nodes.forEach(function (o) { try { o.stop(); } catch (e) {} });
      nodes = [];
      showToast(false);
    }

    function ring(my, done) {
      showToast(true);
      var AC = window.AudioContext || window.webkitAudioContext;
      if (AC) {
        try {
          ctx = ctx || new AC();
          if (ctx.state === 'suspended') { ctx.resume(); }
          var t0 = ctx.currentTime + 0.05;
          // ring-ring ... ring-ring
          [0, 0.65, 1.8, 2.45].forEach(function (s) {
            [440, 480].forEach(function (f) {
              var o = ctx.createOscillator(), g = ctx.createGain(), a = t0 + s;
              o.type = 'sine';
              o.frequency.value = f;
              g.gain.setValueAtTime(0, a);
              g.gain.linearRampToValueAtTime(0.16, a + 0.03);
              g.gain.setValueAtTime(0.16, a + 0.42);
              g.gain.linearRampToValueAtTime(0, a + 0.48);
              o.connect(g); g.connect(ctx.destination);
              o.start(a); o.stop(a + 0.5);
              nodes.push(o);
            });
          });
        } catch (e) { /* silent fallback: just wait */ }
      }
      setTimeout(function () {
        if (my !== token) { return; }
        showToast(false);
        done();
      }, 3000);
    }

    synth.speak = function (u) {
      var now = Date.now();
      try { u.addEventListener('end', function () { last = Date.now(); }); } catch (e) {}
      if (ringing) { queue.push(u); return; }
      if (!synth.speaking && !synth.pending && now - last > 6000) {
        ringing = true;
        queue.push(u);
        // Unlock speech on iOS while still inside the tap gesture.
        try { origSpeak(new SpeechSynthesisUtterance('')); } catch (e) {}
        var my = ++token;
        ring(my, function () {
          ringing = false;
          var q = queue.splice(0);
          last = Date.now();
          q.forEach(function (x) { origSpeak(x); });
        });
        return;
      }
      last = now;
      origSpeak(u);
    };

    synth.cancel = function () {
      token++;
      ringing = false;
      queue = [];
      stopRing();
      return origCancel();
    };
  })();

  ready(function () {

    /* ---------- Forms (contact, lead magnet, callback): submit without reload ---------- */
    $$('form.rgp-form').forEach(function (f) {
      f.addEventListener('submit', function (e) {
        e.preventDefault();
        var st = $('.rgp-status', f), btn = $('button[type=submit]', f);
        var setStatus = function (msg, ok) {
          if (!st) { return; }
          st.classList.remove('ok', 'err', 'is-ok', 'is-err');
          st.classList.add(ok ? 'ok' : 'err', ok ? 'is-ok' : 'is-err');
          st.textContent = msg;
        };
        if (st) { st.classList.remove('ok', 'err', 'is-ok', 'is-err'); st.textContent = ''; }
        if (f.checkValidity && !f.checkValidity()) { f.reportValidity(); return; }
        var data = new FormData(f);
        data.append('ajax', '1');
        /*
         * The honeypot field is off-screen but not `disabled`, and some
         * browsers autofill an extra text input named like an address. Clear
         * it so a real visitor is never silently swallowed as spam.
         */
        data.delete('website');
        var label = btn ? btn.textContent : '';
        if (btn) { btn.disabled = true; btn.textContent = 'Sending\u2026'; }
        fetch(RGP.ajax || f.action, { method: 'POST', body: data, credentials: 'same-origin' })
          .then(function (r) { return r.json(); })
          .then(function (j) {
            if (j.success) {
              var d = j.data || {};
              setStatus(d.msg || 'Thanks!', true);
              if (d.download && st) { var a = document.createElement('a'); a.href = d.download; a.textContent = ' Download the checklist'; a.target = '_blank'; a.rel = 'noopener'; st.appendChild(a); }
              f.reset();
            } else {
              setStatus(typeof j.data === 'string' ? j.data : 'Something went wrong.', false);
            }
          })
          .catch(function () { setStatus('Network error. Please try again or email us directly.', false); })
          .then(function () { if (btn) { btn.disabled = false; btn.textContent = label; } });
      });
    });

    /* Buttons that point to #contact pre-select what the visitor clicked */
    var contactForm = document.getElementById('rt-contact-form');
    if (contactForm) {
      document.addEventListener('click', function (e) {
        var a = e.target.closest ? e.target.closest('a[href="#contact"], a[href$="/#contact"]') : null;
        if (!a) { return; }
        var t = (a.textContent || '').toLowerCase();
        var sel = contactForm.querySelector('select[name=service]');
        if (sel && t.indexOf('plumbing') > -1) { sel.value = 'AI Receptionist for Plumbing'; }
        setTimeout(function () {
          var n = contactForm.querySelector('input[name=name]');
          if (n) { n.focus({ preventScroll: true }); }
        }, 600);
      });
    }

    /* ---------- Stat counters ---------- */
    var io = 'IntersectionObserver' in window ? new IntersectionObserver(function (es) {
      es.forEach(function (en) {
        if (!en.isIntersecting) return;
        io.unobserve(en.target);
        var el = en.target, raw = el.getAttribute('data-rgp-count'), m = /^(\d+)(\+?)$/.exec(raw);
        // Values the count-up cannot handle (24/7, 1,200, N/A) keep their label instead
        // of animating to a wrong or empty number.
        if (!m || +m[1] >= 1900) {
          var label = el.getAttribute('data-rgp-label');
          if (label) { el.textContent = label; }
          return;
        }
        var end = +m[1], t0 = null;
        (function step(t) { t0 = t0 || t; var p = Math.min((t - t0) / 1200, 1); el.textContent = Math.round(end * p) + m[2]; if (p < 1) requestAnimationFrame(step); })(performance.now());
      });
    }, { threshold: .4 }) : null;
    if (io) $$('[data-rgp-count]').forEach(function (el) { io.observe(el); });

    /* ---------- Savings calculator ---------- */
    $$('.rgp-calc').forEach(function (c) {
      var out = $('[data-calc-out]', c);
      /* A card without the output element used to throw on every keystroke. */
      if (!out) { return; }
      function calc() {
        var v = function (k) { return parseFloat($('[data-calc="' + k + '"]', c).value) || 0; };
        var total = v('calls') * 4.33 * v('value') * (v('rate') / 100);
        out.textContent = '$' + Math.round(total).toLocaleString();
      }
      c.addEventListener('input', calc); calc();
    });

    /* ---------- Sample call ([rgp_voice_demo] shortcode) ----------
     * Two players share one button: the recorded line clips that ship with the
     * theme (data-clips), and the device voice (data-script) as a last resort.
     */
    $$('.rgp-speak').forEach(function (b) {
      var lines = []; try { lines = JSON.parse(b.getAttribute('data-script') || '[]'); } catch (e) {}
      var clips = []; try { clips = JSON.parse(b.getAttribute('data-clips') || '[]'); } catch (e) {}
      var audio = null, playing = false;

      function setLabel(t, on) { b.textContent = t; b.classList.toggle('is-playing', !!on); }

      function stopClips() {
        playing = false;
        if (audio) { audio.onended = null; audio.onerror = null; try { audio.pause(); } catch (e) {} }
        setLabel('Play sample call', false);
      }

      function playClip(i) {
        if (!playing) { return; }
        if (i >= clips.length) { stopClips(); return; }
        audio = audio || new Audio();
        audio.src = clips[i];
        audio.onended = function () { playClip(i + 1); };
        /* One missing clip should not end the demo. */
        audio.onerror = function () { playClip(i + 1); };
        var p = audio.play();
        if (p && p.catch) { p.catch(stopClips); }
      }

      b.addEventListener('click', function () {
        if (clips.length) {
          if (playing) { stopClips(); return; }
          playing = true;
          setLabel('Stop', true);
          playClip(0);
          return;
        }
        if (!('speechSynthesis' in window)) { setLabel('Audio not supported here', false); return; }
        if (speechSynthesis.speaking) { speechSynthesis.cancel(); setLabel('Play sample call', false); return; }
        setLabel('Stop', true);
        lines.forEach(function (l, i) {
          var u = new SpeechSynthesisUtterance(l.slice(2));
          u.pitch = l.charAt(0) === 'A' ? 1.15 : 0.8; u.rate = 1;
          if (i === lines.length - 1) { u.onend = function () { setLabel('Play sample call', false); }; }
          speechSynthesis.speak(u);
        });
      });
    });

    /* ---------- Announcement bar ---------- */
    var ab = $('.rgp-announce');
    if (ab) {
      var gone = false; try { gone = sessionStorage.getItem('rgp_ab') === '1'; } catch (e) {}
      if (!gone) ab.hidden = false;
      $('button', ab).addEventListener('click', function () { ab.hidden = true; try { sessionStorage.setItem('rgp_ab', '1'); } catch (e) {} });
    }

    /* ---------- Back to top ---------- */
    var top = $('.rgp-top');
    if (top) {
      /* Set the state on load too: a reload that restores the scroll position
         left the button visible (or hidden) until the next scroll event. */
      var syncTop = function () { top.hidden = window.scrollY < 600; };
      syncTop();
      window.addEventListener('scroll', syncTop, { passive: true });
      top.addEventListener('click', function () { window.scrollTo({ top: 0, behavior: 'smooth' }); });
    }

    /* ---------- Cookie consent + GA4 ---------- */
    function loadGA() {
      if (!RGP.ga || window.__rgpGA) return; window.__rgpGA = 1;
      var s = document.createElement('script'); s.async = true; s.src = 'https://www.googletagmanager.com/gtag/js?id=' + encodeURIComponent(RGP.ga);
      document.head.appendChild(s);
      window.dataLayer = window.dataLayer || [];
      window.gtag = function () { window.dataLayer.push(arguments); };
      window.gtag('js', new Date()); window.gtag('config', RGP.ga, { anonymize_ip: true });
    }
    var ck = $('.rgp-cookie'), consent = null;
    try { consent = localStorage.getItem('rgp_consent'); } catch (e) {}
    if (consent === 'yes') loadGA();
    else if (ck && !consent) {
      ck.hidden = false;
      $$('button', ck).forEach(function (b) {
        b.addEventListener('click', function () {
          var v = b.getAttribute('data-c'); try { localStorage.setItem('rgp_consent', v); } catch (e) {}
          ck.hidden = true; if (v === 'yes') loadGA();
        });
      });
    }

    /* ---------- Click analytics ---------- */
    document.addEventListener('click', function (e) {
      var a = e.target.closest ? e.target.closest('a') : null;
      if (!a || !a.href) return;
      var h = a.href;
      /* Only a concrete page: confirmations (/thank-you/) often leak submission IDs. */
      var name = a.getAttribute('data-rx-event') ||
        (h.indexOf('wa.me') > -1 ? 'click_whatsapp' :
         h.indexOf('calendly.com') > -1 ? 'click_booking' :
         h.indexOf('mailto:') === 0 ? 'click_email' :
         h.indexOf('tel:') === 0 ? 'click_phone' : '');
      if (name) {
        var label = h;
        try {
          var u = new URL(h);
          // mailto:/tel: have no host; their pathname already holds the value.
          label = (u.origin && u.origin !== 'null') ? u.origin + u.pathname : (u.protocol + (u.pathname || ''));
        } catch (e) {}
        track(name, label);
      }
    });
  });
})();
