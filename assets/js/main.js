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
})();
