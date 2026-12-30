/**
 * Katuluba Paul theme scripts. No dependencies.
 */
(function () {
	'use strict';

	var doc = document.documentElement;
	var data = window.kpData || {};
	var header = document.getElementById('masthead');

	function $(sel, ctx) {
		return (ctx || document).querySelector(sel);
	}
	function $$(sel, ctx) {
		return Array.prototype.slice.call((ctx || document).querySelectorAll(sel));
	}

	/* Colour mode ------------------------------------------------------- */
	var themeBtn = $('[data-theme-toggle]');
	var themeLabel = $('[data-theme-label]');

	function currentTheme() {
		return doc.getAttribute('data-theme') === 'dark' ? 'dark' : 'light';
	}
	function syncThemeButton() {
		if (!themeBtn) { return; }
		var dark = currentTheme() === 'dark';
		themeBtn.setAttribute('aria-pressed', dark ? 'true' : 'false');
		if (themeLabel) { themeLabel.textContent = dark ? data.toLight : data.toDark; }
	}
	if (themeBtn) {
		themeBtn.addEventListener('click', function () {
			var next = currentTheme() === 'dark' ? 'light' : 'dark';
			doc.setAttribute('data-theme', next);
			doc.style.colorScheme = next;
			try { localStorage.setItem('kp-theme', next); } catch (e) { /* storage unavailable */ }
			syncThemeButton();
		});
		syncThemeButton();
	}

	/* Mobile navigation ------------------------------------------------- */
	var menuBtn = $('[data-menu-toggle]');
	var menuLabel = $('[data-menu-label]');
	var mq = window.matchMedia('(min-width: 900px)');

	function setMenu(open) {
		if (!menuBtn || !header) { return; }
		header.classList.toggle('nav-open', open);
		menuBtn.setAttribute('aria-expanded', open ? 'true' : 'false');
		if (menuLabel) { menuLabel.textContent = open ? data.menuShut : data.menuOpen; }
	}
	if (menuBtn) {
		menuBtn.addEventListener('click', function () {
			setMenu(menuBtn.getAttribute('aria-expanded') !== 'true');
		});
		var handleMq = function (e) { if (e.matches) { setMenu(false); } };
		if (mq.addEventListener) { mq.addEventListener('change', handleMq); } else if (mq.addListener) { mq.addListener(handleMq); }
		$$('a', $('#primary-nav')).forEach(function (a) {
			a.addEventListener('click', function () { setMenu(false); });
		});
	}

	/* Search panel ------------------------------------------------------ */
	var searchBtn = $('[data-search-toggle]');
	var searchPanel = $('#search-panel');

	function setSearch(open, focus) {
		if (!searchBtn || !searchPanel) { return; }
		searchPanel.hidden = !open;
		searchBtn.setAttribute('aria-expanded', open ? 'true' : 'false');
		if (open) {
			var input = $('input[type="search"]', searchPanel);
			if (input) { input.focus(); }
		} else if (focus) {
			searchBtn.focus();
		}
	}
	if (searchBtn && searchPanel) {
		searchBtn.addEventListener('click', function () {
			setSearch(searchPanel.hidden, true);
		});
	}

	document.addEventListener('keydown', function (e) {
		if (e.key !== 'Escape') { return; }
		if (searchPanel && !searchPanel.hidden) { setSearch(false, true); }
		if (menuBtn && menuBtn.getAttribute('aria-expanded') === 'true') { setMenu(false); menuBtn.focus(); }
	});

	/* Scroll effects: header border, progress, back to top -------------- */
	var progress = $('.progress');
	var progressBar = $('.progress__bar');
	var article = $('.article .prose') || $('.article');
	var toTop = $('[data-to-top]');
	var ticking = false;

	function onScroll() {
		var y = window.pageYOffset || doc.scrollTop;

		if (header) { header.classList.toggle('is-stuck', y > 8); }

		if (progress && progressBar && article) {
			var rect = article.getBoundingClientRect();
			var top = rect.top + y;
			var total = rect.height - window.innerHeight * 0.5;
			var ratio = total > 0 ? (y - top + window.innerHeight * 0.3) / total : 1;
			ratio = Math.max(0, Math.min(1, ratio));
			progressBar.style.transform = 'scaleX(' + ratio.toFixed(4) + ')';
			progress.setAttribute('aria-valuenow', String(Math.round(ratio * 100)));
		}

		if (toTop) {
			var show = y > window.innerHeight * 0.8;
			if (show) { toTop.hidden = false; }
			toTop.classList.toggle('is-visible', show);
		}
		ticking = false;
	}
	window.addEventListener('scroll', function () {
		if (!ticking) { ticking = true; window.requestAnimationFrame(onScroll); }
	}, { passive: true });
	window.addEventListener('resize', onScroll);
	onScroll();

	if (toTop) {
		toTop.addEventListener('click', function () {
			var reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
			window.scrollTo({ top: 0, behavior: reduce ? 'auto' : 'smooth' });
			var skip = $('.skip-link');
			if (skip) { skip.focus({ preventScroll: true }); skip.blur(); }
		});
	}

	/* Table of contents ------------------------------------------------- */
	var toc = $('.toc');
	if (toc) {
		// Collapse on small screens, open on desktop.
		if (!window.matchMedia('(min-width: 1024px)').matches) { toc.removeAttribute('open'); }

		var links = $$('.toc__list a', toc);
		var map = {};
		var heads = [];
		links.forEach(function (a) {
			var id = decodeURIComponent(a.getAttribute('href').slice(1));
			var el = document.getElementById(id);
			if (el) { map[id] = a; heads.push(el); }
		});

		if (heads.length && 'IntersectionObserver' in window) {
			var setActive = function (id) {
				links.forEach(function (a) { a.classList.remove('is-active'); a.removeAttribute('aria-current'); });
				if (map[id]) {
					map[id].classList.add('is-active');
					map[id].setAttribute('aria-current', 'location');
				}
			};
			var io = new IntersectionObserver(function (entries) {
				entries.forEach(function (entry) {
					if (entry.isIntersecting) { setActive(entry.target.id); }
				});
			}, { rootMargin: '-80px 0px -70% 0px', threshold: 0 });
			heads.forEach(function (h) { io.observe(h); });
		}
	}

	/* Copy link --------------------------------------------------------- */
	$$('[data-copy-link]').forEach(function (btn) {
		btn.addEventListener('click', function () {
			var url = btn.getAttribute('data-copy-link');
			var status = btn.closest('.share') ? $('.share__status', btn.closest('.share')) : null;
			var say = function (msg) {
				if (!status) { return; }
				status.textContent = msg;
				window.setTimeout(function () { status.textContent = ''; }, 2500);
			};
			if (navigator.clipboard && window.isSecureContext) {
				navigator.clipboard.writeText(url).then(function () { say(data.copied); }, function () { say(data.copyFail); });
				return;
			}
			var ta = document.createElement('textarea');
			ta.value = url;
			ta.setAttribute('readonly', '');
			ta.style.position = 'fixed';
			ta.style.opacity = '0';
			document.body.appendChild(ta);
			ta.select();
			try { say(document.execCommand('copy') ? data.copied : data.copyFail); } catch (e) { say(data.copyFail); }
			document.body.removeChild(ta);
		});
	});
})();
