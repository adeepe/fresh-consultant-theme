/**
 * Fresh Consultant Main UI Script
 * Handles header scroll state, navigation dropdowns, mobile drawer, and search modal.
 */
(function () {
	'use strict';

	const header = document.querySelector('.fc-header');
	const mobileToggle = document.querySelector('[data-fc-mobile-toggle]');
	const mobileMenu = document.querySelector('[data-fc-mobile-menu]');
	const searchTriggers = document.querySelectorAll('[data-fc-search-open]');
	const searchModal = document.querySelector('[data-fc-search-modal]');
	const searchCloseBtns = document.querySelectorAll('[data-fc-search-close]');
	const searchInput = searchModal ? searchModal.querySelector('input[type="search"]') : null;

	// 1. Sticky / Scrolled header feedback.
	if (header) {
		const updateHeaderScroll = () => {
			if (window.scrollY > 36) {
				header.classList.add('is-scrolled');
			} else {
				header.classList.remove('is-scrolled');
			}
		};
		updateHeaderScroll();
		window.addEventListener('scroll', updateHeaderScroll, { passive: true });
	}

	// 2. Mobile drawer toggle.
	if (mobileToggle && mobileMenu) {
		mobileToggle.addEventListener('click', () => {
			const isOpen = mobileMenu.classList.toggle('is-open');
			mobileToggle.setAttribute('aria-expanded', String(isOpen));
		});
	}

	// 3. Clickable dropdown toggles (accessible + touch friendly).
	document.querySelectorAll('.fc-nav__dropdown-toggle').forEach((btn) => {
		btn.addEventListener('click', (event) => {
			event.preventDefault();
			const parent = btn.closest('.fc-nav__item--has-dropdown');
			if (!parent) return;
			const isOpen = parent.classList.toggle('is-open');
			btn.setAttribute('aria-expanded', String(isOpen));
		});
	});

	// Close desktop dropdowns when clicking outside.
	document.addEventListener('click', (event) => {
		if (!event.target.closest('.fc-nav__item--has-dropdown')) {
			document.querySelectorAll('.fc-nav__item--has-dropdown.is-open').forEach((item) => {
				if (!item.closest('.fc-mobile-menu')) {
					item.classList.remove('is-open');
					const btn = item.querySelector('.fc-nav__dropdown-toggle');
					if (btn) btn.setAttribute('aria-expanded', 'false');
				}
			});
		}
	});

	// 4. Header Search Modal (or focus archive search input directly when already on listing page).
	const openSearchModal = () => {
		const archiveSearchInput = document.getElementById('fc-archive-search-input');
		if (archiveSearchInput) {
			archiveSearchInput.scrollIntoView({ behavior: 'smooth', block: 'center' });
			setTimeout(() => archiveSearchInput.focus(), 260);
			return;
		}
		if (!searchModal) return;
		searchModal.classList.add('is-open');
		searchModal.setAttribute('aria-hidden', 'false');
		document.body.style.overflow = 'hidden';
		if (searchInput) {
			setTimeout(() => searchInput.focus(), 120);
		}
	};

	const closeSearchModal = () => {
		if (!searchModal) return;
		searchModal.classList.remove('is-open');
		searchModal.setAttribute('aria-hidden', 'true');
		document.body.style.overflow = '';
	};

	searchTriggers.forEach((btn) => btn.addEventListener('click', openSearchModal));
	searchCloseBtns.forEach((btn) => btn.addEventListener('click', closeSearchModal));

	if (searchModal) {
		searchModal.addEventListener('click', (event) => {
			if (event.target === searchModal) {
				closeSearchModal();
			}
		});
	}

	document.addEventListener('keydown', (event) => {
		if (event.key === 'Escape') {
			closeSearchModal();
		}
	});

	// 5. Global Toast Notification API (window.fcToast.show).
	const toastStack = document.getElementById('fc-toast-stack');
	const toastIcons = {
		success: '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 6 9 17l-5-5"/></svg>',
		error: '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>',
		info: '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="10"/><line x1="12" y1="16" x2="12" y2="12"/><line x1="12" y1="8" x2="12.01" y2="8"/></svg>',
	};

	function showToast(type, title, message, duration = 4800) {
		if (!toastStack) return;
		const safeType = ['success', 'error', 'info'].includes(type) ? type : 'info';
		const toast = document.createElement('div');
		toast.className = 'fc-toast fc-toast--' + safeType;
		toast.setAttribute('role', safeType === 'error' ? 'alert' : 'status');

		toast.innerHTML =
			'<span class="fc-toast__icon">' + toastIcons[safeType] + '</span>' +
			'<div class="fc-toast__body">' +
				'<div class="fc-toast__title"></div>' +
				'<div class="fc-toast__msg"></div>' +
			'</div>' +
			'<button type="button" class="fc-toast__close" aria-label="Tutup notifikasi">' +
				'<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"><path d="M18 6 6 18M6 6l12 12"/></svg>' +
			'</button>' +
			'<span class="fc-toast__timer" style="animation-duration:' + duration + 'ms;"></span>';

		toast.querySelector('.fc-toast__title').textContent = title;
		toast.querySelector('.fc-toast__msg').textContent = message;

		let closed = false;
		const dismiss = () => {
			if (closed) return;
			closed = true;
			toast.classList.remove('is-visible');
			toast.classList.add('is-leaving');
			setTimeout(() => toast.remove(), 300);
		};

		toast.querySelector('.fc-toast__close').addEventListener('click', dismiss);
		toastStack.appendChild(toast);

		// Keep at most 3 stacked toasts.
		while (toastStack.children.length > 3) {
			toastStack.firstElementChild.remove();
		}

		requestAnimationFrame(() => toast.classList.add('is-visible'));
		setTimeout(dismiss, duration);
	}

	window.fcToast = { show: showToast };

	// 6. Scroll Reveal Observer (for sections and cards).
	const revealTargets = document.querySelectorAll('.fc-detail-section, .fc-related-section, .fc-catalog-section .fc-section-header, .fc-vm-card, .fc-feature-card, .fc-cred-card, .fc-cta-banner');
	if ('IntersectionObserver' in window && revealTargets.length > 0) {
		revealTargets.forEach((el) => el.classList.add('fc-reveal'));
		const revealObserver = new IntersectionObserver(
			(entries, obs) => {
				entries.forEach((entry) => {
					if (entry.isIntersecting) {
						entry.target.classList.add('is-revealed');
						obs.unobserve(entry.target);
					}
				});
			},
			{ threshold: 0.08, rootMargin: '0px 0px -40px 0px' }
		);
		revealTargets.forEach((el) => revealObserver.observe(el));
	}

	// 7. Back-to-Top Floating Button.
	const backToTopBtn = document.getElementById('fc-back-to-top');
	if (backToTopBtn) {
		const toggleBackToTop = () => {
			backToTopBtn.classList.toggle('is-visible', window.scrollY > 420);
		};
		toggleBackToTop();
		window.addEventListener('scroll', toggleBackToTop, { passive: true });
		backToTopBtn.addEventListener('click', () => {
			window.scrollTo({ top: 0, behavior: 'smooth' });
		});
	}

	// 8. Smooth Cross-Page Navigation Feedback & Hover Prefetch.
	const routeProgress = document.getElementById('fc-route-progress');
	const prefetchedUrls = new Set();

	function isInternalPageLink(anchor) {
		if (!anchor || !anchor.href) return false;
		if (anchor.target && anchor.target !== '_self') return false;
		if (anchor.hasAttribute('download')) return false;
		if (anchor.getAttribute('href').startsWith('#')) return false;
		try {
			const url = new URL(anchor.href, window.location.origin);
			if (url.origin !== window.location.origin) return false;
			if (url.pathname.startsWith('/wp-admin') || url.pathname.startsWith('/wp-login')) return false;
			return url.href !== window.location.href;
		} catch (e) {
			return false;
		}
	}

	function prefetchUrl(href) {
		if (prefetchedUrls.has(href)) return;
		prefetchedUrls.add(href);
		const link = document.createElement('link');
		link.rel = 'prefetch';
		link.href = href;
		link.as = 'document';
		document.head.appendChild(link);
	}

	// Prefetch navbar and footer tabs on hover/touch for near-instant switching.
	document.querySelectorAll('.fc-header a, .fc-footer a').forEach((anchor) => {
		if (!isInternalPageLink(anchor)) return;
		anchor.addEventListener('pointerenter', () => prefetchUrl(anchor.href), { passive: true });
	});

	// Show sleek top route progress bar when navigating between pages.
	document.addEventListener('click', (event) => {
		if (event.defaultPrevented || event.metaKey || event.ctrlKey || event.shiftKey || event.altKey) {
			return;
		}
		const anchor = event.target.closest('a');
		if (!isInternalPageLink(anchor)) return;

		if (routeProgress) {
			routeProgress.classList.add('is-active');
		}
		document.body.classList.add('is-navigating');
	});

	// Reset transition state cleanly when returning via browser Back/Forward cache.
	window.addEventListener('pageshow', () => {
		document.body.classList.remove('is-navigating');
		if (routeProgress) {
			routeProgress.classList.remove('is-active');
		}
	});
})();
