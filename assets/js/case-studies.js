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
