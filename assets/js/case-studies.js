/* ==========================================================================
   Case studies: filter chips.
   Progressive enhancement — without JS every card stays visible, because the
   buttons are only rendered when there is more than one category.
   ========================================================================== */
(function () {
	'use strict';

	var list = document.querySelector('[data-cs-list]');
	var buttons = document.querySelectorAll('[data-cs-filter]');
	if (!list || !buttons.length) { return; }

	var cards = list.querySelectorAll('.cs-card');
	var status = document.querySelector('[data-cs-status]');

	function apply(cat) {
		var shown = 0;
		cards.forEach(function (card) {
			var match = cat === 'all' || card.getAttribute('data-cat') === cat;
			card.hidden = !match;
			if (match) {
				shown++;
				// Re-run the reveal so newly shown cards are not stuck mid-animation.
				card.classList.add('revealed');
			}
		});
		list.setAttribute('data-shown', String(shown));

		/*
		 * The chips only change visually, so the result is announced separately.
		 * Empty is not silent: the .cs-none panel says the same thing on screen.
		 */
		if (status) {
			if (!shown) {
				status.textContent = 'No case studies in this category yet.';
			} else {
				status.textContent = shown === 1 ? '1 case study shown.' : shown + ' case studies shown.';
			}
		}
	}

	buttons.forEach(function (btn) {
		btn.addEventListener('click', function () {
			buttons.forEach(function (other) {
				other.classList.remove('is-active');
				other.setAttribute('aria-pressed', 'false');
			});
			btn.classList.add('is-active');
			btn.setAttribute('aria-pressed', 'true');
			apply(btn.getAttribute('data-cs-filter') || 'all');
		});
	});

	apply('all');

	/* Give the sticky filter bar a shadow once it pins, so it separates from the cards. */
	var bar = document.querySelector('.cs-filter');
	if (bar && 'IntersectionObserver' in window) {
		var sentinel = document.createElement('div');
		sentinel.setAttribute('aria-hidden', 'true');
		bar.parentNode.insertBefore(sentinel, bar);
		new IntersectionObserver(function (entries) {
			bar.classList.toggle('is-stuck', !entries[0].isIntersecting);
		}, { threshold: 0 }).observe(sentinel);
	}
})();

/* ==========================================================================
   Case study call replay.
   Plays the recorded Ava clips in order and walks the transcript with them.
   With no audio deployed it becomes a timed "read as a sequence" instead of
   silently doing nothing.
   ========================================================================== */
(function () {
  /*
   * Every replay on the page gets its own player. Only the first one used to be
   * wired up (a single querySelector), so a second case study with the replay
   * switched on had a button that did nothing.
   */
  Array.prototype.forEach.call(document.querySelectorAll('[data-cs-call]'), initReplay);

  function initReplay(root) {
    var lines   = Array.prototype.slice.call(root.querySelectorAll('[data-cs-lines] .cs-call__line'));
    var steps   = Array.prototype.slice.call(root.querySelectorAll('[data-cs-flow] .cs-flow__step'));
    var button  = root.querySelector('[data-cs-play]');
    var label   = root.querySelector('[data-cs-playlabel]');
    var status  = root.querySelector('[data-cs-status]');
    var clips   = [];
    var reduce  = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    var hasAudio = root.getAttribute('data-has-audio') === '1';
    var audio   = null;
    var timers  = [];
    var playing = false;
    var index   = 0;

    try { clips = JSON.parse(root.getAttribute('data-clips') || '[]'); } catch (e) { clips = []; }

    function clearTimers() {
      timers.forEach(clearTimeout);
      timers = [];
    }

    function setStatus(msg) { if (status) status.textContent = msg || ''; }

    function reset() {
      clearTimers();
      if (audio) { try { audio.pause(); } catch (e) {} }
      playing = false;
      index = 0;
      lines.forEach(function (l) { l.classList.remove('is-active', 'is-done'); });
      steps.forEach(function (s) { s.classList.remove('is-active'); });
      root.classList.remove('is-playing');
      if (button) { button.setAttribute('aria-pressed', 'false'); }
      if (label) { label.textContent = hasAudio ? 'Play the call' : 'Read as a sequence'; }
    }

    function markLine(i) {
      lines.forEach(function (l, n) {
        l.classList.toggle('is-active', n === i);
        l.classList.toggle('is-done', n < i);
      });
      // Five flow steps spread across the transcript.
      var stepIndex = Math.min(steps.length - 1, Math.floor((i / Math.max(1, lines.length)) * steps.length));
      steps.forEach(function (s, n) { s.classList.toggle('is-active', n <= stepIndex); });
      if (lines[i] && lines[i].scrollIntoView && !reduce) {
        lines[i].scrollIntoView({ block: 'nearest', behavior: 'smooth' });
      }
    }

    function speak(i) {
      if (i >= lines.length) {
        setStatus('That is the whole call.');
        playing = false;
        root.classList.remove('is-playing');
        if (button) { button.setAttribute('aria-pressed', 'false'); }
        if (label) { label.textContent = 'Play again'; }
        return;
      }

      index = i;
      markLine(i);

      var url = clips[i] && clips[i].clip ? clips[i].clip : '';
      if (hasAudio && url) {
        audio = audio || new Audio();
        audio.src = url;
        audio.onended = function () { timers.push(setTimeout(function () { speak(i + 1); }, reduce ? 120 : 420)); };
        audio.onerror = function () { fallback(); };
        var p = audio.play();
        if (p && p.catch) { p.catch(fallback); }
        function fallback() { timers.push(setTimeout(function () { speak(i + 1); }, 2200)); }
      } else {
        // No audio for this line: hold it long enough to read.
        var words = (lines[i] ? lines[i].textContent : '').split(/\s+/).length;
        timers.push(setTimeout(function () { speak(i + 1); }, Math.max(1200, words * 190)));
      }
    }

    if (button) {
      button.setAttribute('aria-pressed', 'false');
      button.addEventListener('click', function () {
        if (playing) {
          clearTimers();
          if (audio) { try { audio.pause(); } catch (e) {} }
          playing = false;
          root.classList.remove('is-playing');
          button.setAttribute('aria-pressed', 'false');
          if (label) { label.textContent = 'Resume'; }
          setStatus('Paused.');
          return;
        }
        playing = true;
        root.classList.add('is-playing');
        button.setAttribute('aria-pressed', 'true');
        if (label) { label.textContent = 'Pause'; }
        setStatus(hasAudio ? 'Playing the recorded call…' : 'Stepping through the call…');
        speak(index > 0 && index < lines.length ? index : 0);
      });
    }

    // The first line is shown dimmed until play, so a screen reader gets the whole
    // transcript immediately rather than only the line being spoken.
    markLine(-1);
  }
})();
