(function () {
	'use strict';

	/* ---------- Mobile menu ---------- */
	/*
	 * The panel was only closable by tapping a link inside it: Escape did
	 * nothing, tapping the page behind it did nothing, and focus stayed wherever
	 * it was. It now closes on Escape (returning focus to the button), on a tap
	 * outside the header, and on any link inside it.
	 */
	var header = document.querySelector('.header');
	var toggle = document.querySelector('.menu-toggle');
	if (header && toggle) {
		var setMenu = function (open, returnFocus) {
			header.classList.toggle('menu-open', open);
			toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
			/* "Open menu" that still says "Open" while the panel is open misleads. */
			var name = open ? toggle.getAttribute('data-label-close') : toggle.getAttribute('data-label-open');
			if (name) { toggle.setAttribute('aria-label', name); }
			if (!open && returnFocus) {
				toggle.focus();
			}
		};
		var isOpen = function () {
			return header.classList.contains('menu-open');
		};

		toggle.addEventListener('click', function () {
			setMenu(!isOpen(), false);
		});

		header.querySelectorAll('nav a').forEach(function (a) {
			a.addEventListener('click', function () {
				setMenu(false, false);
			});
		});

		document.addEventListener('keydown', function (e) {
			if (('Escape' === e.key || 'Esc' === e.key) && isOpen()) {
				setMenu(false, true);
			}
		});

		/* The panel lives inside .header, so this one check covers the toggle
		   too and cannot fight the click handler above. */
		document.addEventListener('click', function (e) {
			if (isOpen() && !header.contains(e.target)) {
				setMenu(false, false);
			}
		});
	}


	/* ---------- Header: shrink on scroll + highlight current section ---------- */
	if (header) {
		var onScroll = function () { header.classList.toggle('is-scrolled', window.scrollY > 12); };
		onScroll();
		window.addEventListener('scroll', onScroll, { passive: true });
		var links = Array.prototype.slice.call(header.querySelectorAll('nav a[href*="#"]'));
		var map = [];
		links.forEach(function (a) {
			var id = a.getAttribute('href').split('#')[1];
			var el = id && document.getElementById(id);
			if (el) { map.push({ a: a, el: el }); }
		});
		if (map.length && 'IntersectionObserver' in window) {
			var spy = new IntersectionObserver(function (entries) {
				entries.forEach(function (e) {
					if (!e.isIntersecting) { return; }
					map.forEach(function (m) { m.a.classList.toggle('is-active', m.el === e.target); });
				});
			}, { rootMargin: '-40% 0px -55% 0px' });
			map.forEach(function (m) { spy.observe(m.el); });
		}
	}

	/* ---------- Jump navigation (the YouTube SEO page) ---------- */
	/*
	 * The bar is sticky, so it also has to say where the reader is. Same idea as
	 * the header links above, but on its own nav and with aria-current="true"
	 * for assistive tech, not just a colour.
	 */
	var jump = document.querySelector('.ys-index');
	if (jump && 'IntersectionObserver' in window) {
		var spots = [];
		Array.prototype.slice.call(jump.querySelectorAll('a[href^="#"]')).forEach(function (a) {
			var el = document.getElementById(a.getAttribute('href').slice(1));
			if (el) { spots.push({ a: a, el: el }); }
		});
		if (spots.length) {
			var spyJump = new IntersectionObserver(function (entries) {
				entries.forEach(function (e) {
					if (!e.isIntersecting) { return; }
					spots.forEach(function (s) {
						var on = s.el === e.target;
						s.a.classList.toggle('is-current', on);
						if (on) { s.a.setAttribute('aria-current', 'true'); }
						else { s.a.removeAttribute('aria-current'); }
					});
				});
			}, { rootMargin: '-140px 0px -55% 0px' });
			spots.forEach(function (s) { spyJump.observe(s.el); });
		}
	}

	/* ---------- Scroll reveal ---------- */
	/*
	 * [data-reveal] starts at opacity 0, so if this never runs the text is
	 * invisible even though it is in the DOM (failed request, cached/deferred
	 * script, a JS error earlier in the page). Two guards:
	 *  1. a <noscript> rule in functions.php covers JS being off entirely;
	 *  2. this safety timer reveals everything after 3s no matter what, so a
	 *     slow or broken observer can never leave content hidden.
	 */
	var items = document.querySelectorAll('[data-reveal]');
	var revealAll = function () {
		items.forEach(function (item) { item.classList.add('revealed'); });
	};

	if ('IntersectionObserver' in window) {
		var observer = new IntersectionObserver(function (entries) {
			entries.forEach(function (entry) {
				if (entry.isIntersecting) {
					entry.target.classList.add('revealed');
					observer.unobserve(entry.target);
				}
			});
		}, { threshold: 0.12, rootMargin: '0px 0px -5% 0px' });
		items.forEach(function (item) { observer.observe(item); });

		window.setTimeout(function () {
			var stuck = document.querySelectorAll('[data-reveal]:not(.revealed)');
			/* Only force blocks that are already in (or above) the viewport. */
			stuck.forEach(function (item) {
				var r = item.getBoundingClientRect();
				if (r.top < window.innerHeight && r.bottom > 0) { item.classList.add('revealed'); }
			});
		}, 3000);
	} else {
		revealAll();
	}


	/* ---------- Reviews slider (infinite loop) ---------- */
	(function () {
		var root = document.querySelector('[data-t-slider]');
		if (!root) { return; }
		var viewport = root.querySelector('[data-t-viewport]');
		var track = root.querySelector('[data-t-track]');
		var dotsWrap = root.querySelector('[data-t-dots]');
		var bar = root.querySelector('[data-t-progress]');
		var prev = root.querySelector('[data-t-prev]');
		var next = root.querySelector('[data-t-next]');
		var real = Array.prototype.slice.call(root.querySelectorAll('.t-slide'));
		var n = real.length;
		var counter = root.querySelector('[data-t-count]');
		var pauseBtn = root.querySelector('[data-t-pause]');
		if (!viewport || !track || !n) { return; }

		var loop = false; /* no cloned slides: every review appears exactly once */
		var all = Array.prototype.slice.call(track.querySelectorAll('.t-slide'));
		var base = 0;

		var DELAY = 5500;
		var reduce = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
		var current = base, raf = 0, started = 0, hovering = false, dragging = false, visible = false;

		var dots = real.map(function (s, i) {
			var d = document.createElement('button');
			d.type = 'button'; d.className = 't-dot';
			d.setAttribute('aria-label', 'Go to review ' + (i + 1));
			d.addEventListener('click', function () { goTo(base + i); });
			dotsWrap.appendChild(d);
			return d;
		});

		function setActive(k) {
			current = k;
			if (counter) { counter.textContent = ((((k % n) + n) % n) + 1) + ' / ' + n; }
			all.forEach(function (s, x) { s.classList.toggle('is-active', x === k); });
			dots.forEach(function (d, x) {
				var on = x === ((k % n) + n) % n;
				d.classList.toggle('is-active', on);
				/* Buttons in a group, so aria-current, not aria-selected. */
				if (on) { d.setAttribute('aria-current', 'true'); } else { d.removeAttribute('aria-current'); }
			});
		}
		function offsetFor(k) { var s = all[k]; return s.offsetLeft - (viewport.clientWidth - s.offsetWidth) / 2; }
		function jump(k) {
			var snap = viewport.style.scrollSnapType;
			viewport.style.scrollSnapType = 'none';
			viewport.scrollLeft = offsetFor(k);
			setActive(k);
			void viewport.offsetWidth;
			viewport.style.scrollSnapType = snap;
		}
		function goTo(k) {
			k = Math.max(0, Math.min(all.length - 1, k));
			var left = offsetFor(k);
			/*
			 * Element.scrollTo() is missing in older WebKit builds, where the call
			 * threw and the arrows and dots did nothing at all. Assigning
			 * scrollLeft always works, it just cannot animate.
			 */
			if (typeof viewport.scrollTo === 'function') {
				viewport.scrollTo({ left: left, behavior: reduce ? 'auto' : 'smooth' });
			} else {
				viewport.scrollLeft = left;
			}
			setActive(k);
			restart();
		}
		function nearest() {
			var mid = viewport.scrollLeft + viewport.clientWidth / 2, best = 0, bestD = Infinity;
			all.forEach(function (s, k) {
				var d = Math.abs(s.offsetLeft + s.offsetWidth / 2 - mid);
				if (d < bestD) { bestD = d; best = k; }
			});
			return best;
		}
		/* When resting on a clone, silently hop to the same slide in the middle set. */
		function recenter() {
			if (!loop) { return; }
			if (current < n) { jump(current + n); } else if (current >= 2 * n) { jump(current - n); }
		}

		/* Autoplay with progress bar */
		function stopTimer() { cancelAnimationFrame(raf); raf = 0; }
		function tick(now) {
			if (!started) { started = now; }
			var p = Math.min(1, (now - started) / DELAY);
			if (bar) { bar.style.transform = 'scaleX(' + p + ')'; }
			if (p >= 1) { started = 0; goTo(current >= n - 1 ? 0 : current + 1); return; }
			raf = requestAnimationFrame(tick);
		}
		function canPlay() { return n > 1 && !reduce && visible && !hovering && !dragging && !document.hidden && !root.hasAttribute('data-user-paused'); }
		function restart() {
			stopTimer(); started = 0;
			if (bar) { bar.style.transform = 'scaleX(0)'; }
			root.classList.toggle('is-paused', !canPlay());
			if (canPlay()) { raf = requestAnimationFrame(tick); }
		}

		var scrollT;
		viewport.addEventListener('scroll', function () {
			var k = nearest();
			if (k !== current) { setActive(k); }
			clearTimeout(scrollT);
			scrollT = setTimeout(function () { if (!dragging) { recenter(); restart(); } }, 160);
		}, { passive: true });

		prev.addEventListener('click', function () { goTo(current <= 0 ? n - 1 : current - 1); });
		next.addEventListener('click', function () { goTo(current >= n - 1 ? 0 : current + 1); });
		viewport.addEventListener('keydown', function (e) {
			if (e.key === 'ArrowRight') { e.preventDefault(); goTo(current >= n - 1 ? 0 : current + 1); }
			if (e.key === 'ArrowLeft') { e.preventDefault(); goTo(current <= 0 ? n - 1 : current - 1); }
		});
		all.forEach(function (s, k) { s.addEventListener('click', function () { if (k !== current) { goTo(k); } }); });

		root.addEventListener('mouseenter', function () { hovering = true; restart(); });
		root.addEventListener('mouseleave', function () { hovering = false; restart(); });
		root.addEventListener('focusin', function () { hovering = true; restart(); });
		root.addEventListener('focusout', function () { hovering = false; restart(); });
		document.addEventListener('visibilitychange', restart);

		/* Mouse drag (touch uses native swipe) */
		var sx = 0, sl = 0, moved = false;
		viewport.addEventListener('pointerdown', function (e) {
			if (e.pointerType !== 'mouse') { return; }
			dragging = true; moved = false; sx = e.clientX; sl = viewport.scrollLeft;
		});
		window.addEventListener('pointermove', function (e) {
			if (!dragging) { return; }
			var dx = e.clientX - sx;
			if (Math.abs(dx) > 4) { moved = true; viewport.classList.add('is-dragging'); }
			viewport.scrollLeft = sl - dx;
		});
		window.addEventListener('pointerup', function () {
			if (!dragging) { return; }
			dragging = false; viewport.classList.remove('is-dragging');
			goTo(nearest());
		});

		var resizeT;
		window.addEventListener('resize', function () {
			clearTimeout(resizeT);
			resizeT = setTimeout(function () { jump(current); }, 120);
		});

		if ('IntersectionObserver' in window) {
			new IntersectionObserver(function (en) { visible = en[0].isIntersecting; restart(); }, { threshold: 0.35 }).observe(root);
		} else { visible = true; }

		if (pauseBtn) {
			pauseBtn.addEventListener('click', function () {
				var on = !root.hasAttribute('data-user-paused');
				if (on) { root.setAttribute('data-user-paused', ''); } else { root.removeAttribute('data-user-paused'); }
				pauseBtn.setAttribute('aria-pressed', on ? 'true' : 'false');
				pauseBtn.setAttribute('aria-label', on ? 'Resume auto-play' : 'Pause auto-play');
				/* The glyph is drawn in CSS from [aria-pressed], so nothing is injected here. */
				restart();
			});
		}

		/*
		 * Count-up for the "50+" proof stat.
		 *
		 * The value is server-rendered as "50+", so it must stay correct if this
		 * never runs. It is only zeroed once the observer actually fires; setting
		 * it to "0" up front meant a stat that never came into view (hidden
		 * section, observer never firing) advertised "0+ AI agents delivered".
		 */
		var stat = document.querySelector('.t-proof [data-count]');
		if (stat) {
			var target = parseInt(stat.getAttribute('data-count'), 10);
			if (!isNaN(target) && !reduce && 'IntersectionObserver' in window) {
				var io = new IntersectionObserver(function (en) {
					if (!en[0].isIntersecting) { return; }
					io.disconnect();
					var t0 = performance.now();
					stat.textContent = '0';
					(function step(now) {
						var progress = Math.min(1, (now - t0) / 1400);
						stat.textContent = Math.round(target * (1 - Math.pow(1 - progress, 3)));
						if (progress < 1) { requestAnimationFrame(step); }
					})(t0);
				}, { threshold: 0.6 });
				io.observe(stat);
			}
		}

		jump(base);
		window.addEventListener('load', function () { jump(current); restart(); });
		restart();
	})();

	/* ---------- Voice demo ---------- */
	var card = document.querySelector('[data-voice-card]');
	var button = document.querySelector('[data-voice-player]');
	if (!card || !button) { return; }

	var icon = button.querySelector('.play-icon');
	var label = button.querySelector('.duration');
	var bar = card.querySelector('.voice-progress i');
	var chat = card.querySelector('[data-chat]');
	var lines = Array.prototype.slice.call(card.querySelectorAll('.chat-line'));
	var audioUrl = button.getAttribute('data-audio');
	var synth = window.speechSynthesis;
	var hasSpeech = !!synth && typeof window.SpeechSynthesisUtterance !== 'undefined';

	var playing = false;
	var runId = 0;
	var timeEl = card.querySelector('[data-voice-time]');
	var statusEl = card.querySelector('[data-voice-status]');
	var callTimer = null;
	var callStart = 0;

	/* Call timer: makes the demo read as a live call rather than a clip. */
	function startTimer() {
		callStart = Date.now();
		if (callTimer) { window.clearInterval(callTimer); }
		if (!timeEl) { return; }
		timeEl.textContent = '0:00';
		callTimer = window.setInterval(function () {
			var s = Math.floor((Date.now() - callStart) / 1000);
			timeEl.textContent = Math.floor(s / 60) + ':' + ('0' + (s % 60)).slice(-2);
		}, 250);
	}

	/*
	 * Call state drives the visible "phone call" cues: the status pill text, the
	 * ringing class on the card (which animates the avatar) and the timer, which
	 * should not start until the call is actually connected.
	 */
	function setCallState(state) {
		card.classList.toggle('is-ringing', state === 'ringing');
		card.classList.toggle('is-connected', state === 'connected');
		if (statusEl) {
			statusEl.textContent = state === 'ringing' ? 'Ringing\u2026'
				: (state === 'connected' ? 'On call' : 'Ready now');
		}
		if (state === 'connected') { startTimer(); }
		if (state === 'idle') { stopTimer(); }
	}
	var audio = null;
	var voices = { ai: null, caller: null };

	/* Choose the most natural-sounding voices the browser offers. */
	var naturalHint = /natural|neural|online|premium|enhanced|siri/i;
	var femalePrefs = [/aria/i, /jenny/i, /sonia/i, /libby/i, /natasha/i, /ava/i, /allison/i, /samantha/i, /serena/i, /joanna/i, /karen/i, /moira/i, /tessa/i, /google uk english female/i, /google us english/i, /zira/i, /female/i];
	var malePrefs = [/guy/i, /davis/i, /ryan/i, /eric/i, /christopher/i, /daniel/i, /google uk english male/i, /alex/i, /aaron/i, /tom/i, /david/i, /mark/i, /fred/i, /male/i];

	function score(voice, prefs) {
		var s = -1;
		for (var i = 0; i < prefs.length; i++) {
			if (prefs[i].test(voice.name)) { s = (prefs.length - i) * 2; break; }
		}
		if (s < 0) { return -1; }
		if (naturalHint.test(voice.name)) { s += 40; }
		if (/^en[-_](us|gb)/i.test(voice.lang)) { s += 3; }
		return s;
	}

	function best(list, prefs, exclude) {
		var top = null, topScore = -1;
		list.forEach(function (v) {
			if (exclude && v === exclude) { return; }
			var sc = score(v, prefs);
			if (sc > topScore) { top = v; topScore = sc; }
		});
		return top;
	}

	function loadVoices() {
		if (!hasSpeech) { return; }
		var list = synth.getVoices().filter(function (v) { return /^en/i.test(v.lang); });
		if (!list.length) { return; }
		voices.ai = best(list, femalePrefs) || list[0];
		voices.caller = best(list, malePrefs, voices.ai);
	}
	if (hasSpeech) {
		loadVoices();
		if (typeof synth.addEventListener === 'function') { synth.addEventListener('voiceschanged', loadVoices); }
		else { synth.onvoiceschanged = loadVoices; }
	}

	function setUI(on) {
		playing = on;
		button.classList.toggle('is-playing', on);
		card.classList.toggle('is-live', on);
		button.setAttribute('aria-pressed', on ? 'true' : 'false');
		/* The play/pause glyph is drawn in CSS from .is-playing. */
		label.textContent = on ? 'Playing\u2026' : 'Tap to listen';
		if (!on) { stopTimer(); }
	}

	function highlight(index) {
		chat.classList.add('is-started');
		lines.forEach(function (el, i) {
			el.classList.toggle('is-active', i === index);
			el.classList.toggle('is-done', i < index);
		});
		if (lines[index]) {
			var el = lines[index];
			var top = Math.max(0, el.offsetTop - chat.offsetTop - 12);
			if (typeof chat.scrollTo === 'function') { chat.scrollTo({ top: top, behavior: 'smooth' }); }
			else { chat.scrollTop = top; }
		}
		bar.style.width = Math.round((index / lines.length) * 100) + '%';
	}

	function reset(completed) {
		lines.forEach(function (el) { el.classList.remove('is-active'); if (!completed) { el.classList.remove('is-done'); } });
		bar.style.width = completed ? '100%' : '0%';
		if (!completed) { chat.classList.remove('is-started'); }
	}

	function stop(completed) {
		runId++;
		if (audio) { audio.pause(); audio.currentTime = 0; }
		if (clipAudio) { clipAudio.onended = null; clipAudio.onerror = null; clipAudio.pause(); clipAudio.currentTime = 0; }
		stopRinging();
		card.classList.remove('is-ringing', 'is-connected');
		if (hasSpeech) { synth.cancel(); }
		setUI(false);
		reset(!!completed);
	}

	/* Recorded audio mode: sync the transcript to playback time. */
	function playAudio() {
		if (!audio) {
			audio = new Audio(audioUrl);
			audio.preload = 'auto';
			audio.addEventListener('ended', function () { stop(true); });
			audio.addEventListener('timeupdate', function () {
				if (!audio.duration) { return; }
				var total = lines.reduce(function (n, el) { return n + el.textContent.length; }, 0);
				var pos = audio.currentTime / audio.duration * total, acc = 0, idx = 0;
				for (var i = 0; i < lines.length; i++) {
					acc += lines[i].textContent.length;
					if (pos < acc) { idx = i; break; }
					idx = i;
				}
				highlight(idx);
			});
		}
		setUI(true);
		highlight(0);
		var p = audio.play();
		if (p && p.catch) { p.catch(function () { stop(false); }); }
	}

	/* Speech synthesis mode: Ava (soft female voice) and a caller, line by line.
	   Each line carries its own delivery (pace, pitch, pause) and is spoken sentence by
	   sentence so it sounds like a conversation instead of one flat read-out. */
	function speakLine(index, id) {
		if (id !== runId) { return; }
		if (index >= lines.length) { stop(true); return; }

		var el = lines[index];
		var isAi = el.classList.contains('ai');
		var text = el.querySelector('.chat-text').textContent;
		var parts = (text.match(/[^.!?]+[.!?]*/g) || [text]).map(function (p) { return p.trim(); }).filter(Boolean);
		var v = isAi ? voices.ai : voices.caller;
		var rate = parseFloat(el.getAttribute('data-rate')) || (isAi ? 0.93 : 1);
		var pitch = parseFloat(el.getAttribute('data-pitch')) || (isAi ? 1.08 : 0.95);
		var pause = parseInt(el.getAttribute('data-pause'), 10) || (isAi ? 380 : 260);
		/* No separate caller voice on this device: lower the pitch so the two speakers still differ. */
		if (!isAi && (!v || v === voices.ai)) { pitch = 0.7; }

		highlight(index);
		(function next(i) {
			if (id !== runId) { return; }
			if (i >= parts.length) {
				window.setTimeout(function () { speakLine(index + 1, id); }, pause);
				return;
			}
			var u = new window.SpeechSynthesisUtterance(parts[i]);
			if (v) { u.voice = v; u.lang = v.lang; } else { u.lang = 'en-US'; }
			u.rate = rate;
			/* A touch of lift on questions, a soft landing on statements. */
			u.pitch = Math.max(0.1, Math.min(2, pitch + (/\?$/.test(parts[i]) ? 0.06 : (i === parts.length - 1 ? -0.03 : 0))));
			u.volume = 1;
			u.onend = function () {
				if (id !== runId) { return; }
				window.setTimeout(function () { next(i + 1); }, i < parts.length - 1 ? 190 : 0);
			};
			u.onerror = function () { if (id === runId) { stop(false); } };
			synth.speak(u);
		})(0);
	}

	function playSpeech() {
		runId++;
		loadVoices();
		if (synth.speaking || synth.pending) { synth.cancel(); }
		setUI(true);
		highlight(0);
		speakLine(0, runId);
	}

	/*
	 * Recorded-clip mode: the real voice demo.
	 * Each transcript line has its own clip. They are played one after another
	 * with a short pause between turns, which sounds like a phone call instead of
	 * one continuous read-out, and keeps the transcript highlight in sync with
	 * what is actually being said (no guessing from audio.duration).
	 */
	/*
	 * Ringback tone.
	 * Real phone ringback is two tones at once (440Hz + 480Hz), on for 2s, off for
	 * 4s. Generating it with the Web Audio API means no extra asset to download and
	 * it starts the instant the visitor presses play, which is what sells the
	 * "this is a live call" feeling more than any visual cue.
	 */
	var ringCtx = null;
	var ringTimer = null;

	function ringOnce() {
		try {
			var Ctx = window.AudioContext || window.webkitAudioContext;
			if (!Ctx) { return; }
			if (!ringCtx) { ringCtx = new Ctx(); }
			if (ringCtx.state === 'suspended') { ringCtx.resume(); }

			var now = ringCtx.currentTime;
			var gain = ringCtx.createGain();
			gain.connect(ringCtx.destination);
			/* Gentle, like a phone in another room — not a system beep. */
			gain.gain.setValueAtTime(0, now);
			gain.gain.linearRampToValueAtTime(0.14, now + 0.04);

			[440, 480].forEach(function (freq) {
				var osc = ringCtx.createOscillator();
				osc.type = 'sine';
				osc.frequency.value = freq;
				osc.connect(gain);
				osc.start(now);
				osc.stop(now + 1.05);
			});

			gain.gain.setValueAtTime(0.14, now + 0.85);
			gain.gain.linearRampToValueAtTime(0, now + 1.05);

			/* A second burst a half second later reads as "ring ring". */
			window.setTimeout(function () {
				if (!ringCtx || ringCtx.state === 'closed') { return; }
				var t = ringCtx.currentTime;
				var g2 = ringCtx.createGain();
				g2.connect(ringCtx.destination);
				g2.gain.setValueAtTime(0, t);
				g2.gain.linearRampToValueAtTime(0.14, t + 0.04);
				[440, 480].forEach(function (freq) {
					var o = ringCtx.createOscillator();
					o.type = 'sine';
					o.frequency.value = freq;
					o.connect(g2);
					o.start(t);
					o.stop(t + 1.05);
				});
				g2.gain.setValueAtTime(0.14, t + 0.85);
				g2.gain.linearRampToValueAtTime(0, t + 1.05);
			}, 600);
		} catch (e) {
			/* Audio is a nice-to-have: never let it block the demo. */
		}
	}

	function startRinging() {
		if (ringTimer) { return; }
		ringOnce();
		ringTimer = window.setInterval(ringOnce, 3200);
	}

	function stopRinging() {
		if (ringTimer) { window.clearInterval(ringTimer); ringTimer = null; }
	}

	var clipLineClips = lines.map(function (el) { return el.getAttribute('data-clip') || ''; });
	var hasClips = clipLineClips.length > 0 && clipLineClips.every(Boolean);
	var clipAudio = null;

	function playClips() {
		var id = ++runId;
		setUI(true);
		highlight(0);

		/* Ring for ~2 seconds, then Ava picks up. */
		setCallState('ringing');
		startRinging();
		window.setTimeout(function () {
			if (id !== runId) { return; }
			stopRinging();
			setCallState('connected');
			playFrom(0, id);
		}, 2100);

		function playFrom(i, id) {
			if (id !== runId) { return; }
			if (i >= lines.length) { stop(true); return; }

			highlight(i);
			var el = lines[i];
			var isAi = el.classList.contains('ai');
			var gap = parseInt(el.getAttribute('data-pause'), 10) || (isAi ? 420 : 280);

			if (!clipAudio) {
				clipAudio = new Audio();
				clipAudio.preload = 'auto';
			}
			clipAudio.pause();
			clipAudio.src = clipLineClips[i];

			clipAudio.onended = function () {
				if (id !== runId) { return; }
				window.setTimeout(function () { playFrom(i + 1, id); }, gap);
			};
			clipAudio.onerror = function () {
				/* One missing clip should not kill the demo: skip to the next line. */
				if (id !== runId) { return; }
				window.setTimeout(function () { playFrom(i + 1, id); }, 200);
			};

			var p = clipAudio.play();
			if (p && p.catch) {
				p.catch(function () {
					if (id !== runId) { return; }
					/* Autoplay refused (rare for a click): fall back to device speech. */
					if (hasSpeech) { playSpeech(); } else { stop(false); }
				});
			}
		}
	}

	/* Fallback when neither audio nor speech is available: animate the transcript. */
	function playSilent() {
		var id = ++runId, i = 0;
		setUI(true);
		(function tick() {
			if (id !== runId) { return; }
			if (i >= lines.length) { stop(true); return; }
			highlight(i++);
			window.setTimeout(tick, 2600);
		})();
	}

	button.addEventListener('click', function () {
		if (playing) { stop(false); return; }
		reset(false);
		/* Priority: the recorded line clips (real voice), then a single recorded
		   demo file, then the device voice, then the silent transcript. */
		if (hasClips) { playClips(); }
		else if (audioUrl) { playAudio(); }
		else if (hasSpeech) { playSpeech(); }
		else { playSilent(); }
	});

	window.addEventListener('beforeunload', function () { if (hasSpeech) { synth.cancel(); } });
})();
