/**
 * Fresh Consultant Archive Live Search, Multi-Filter & Dual-Section Pagination
 */
(function () {
	'use strict';

	const filterForm = document.getElementById('fc-archive-filter-form');
	const sertSection = document.getElementById('fc-section-sertifikasi');
	const nonSection = document.getElementById('fc-section-non-sertifikasi');
	const sertContent = document.getElementById('fc-content-sertifikasi');
	const nonContent = document.getElementById('fc-content-non-sertifikasi');

	if (!filterForm || typeof window.fcArchiveConfig === 'undefined') {
		return;
	}

	const searchInput = document.getElementById('fc-archive-search-input');
	const selects = filterForm.querySelectorAll('select[data-fc-filter]');
	const resetBtn = document.getElementById('fc-filter-reset-btn');
	const sertCountEl = document.getElementById('fc-count-sertifikasi');
	const nonCountEl = document.getElementById('fc-count-non-sertifikasi');
	const loadingBar = document.getElementById('fc-filter-loading-bar');
	const initialParams = new URLSearchParams(window.location.search);

	const state = {
		q: searchInput ? searchInput.value.trim() : '',
		kategori: getSelectVal('kategori'),
		metode: getSelectVal('metode'),
		sertifikasi: getSelectVal('sertifikasi'),
		lokasi: getSelectVal('lokasi'),
		sort: getSelectVal('sort') || 'terbaru',
		page_sert: Math.max(1, parseInt(initialParams.get('page_sert') || '1', 10) || 1),
		page_non: Math.max(1, parseInt(initialParams.get('page_non') || '1', 10) || 1),
	};

	let abortController = null;

	function getSelectVal(name) {
		const el = filterForm.querySelector('select[name="' + name + '"]');
		return el ? el.value : '';
	}

	function syncSelectHighlights() {
		let hasActiveFilter = Boolean(state.q);

		selects.forEach((select) => {
			const pill = select.closest('.fc-select-pill');
			const val = select.value;
			const isNonDefault = select.name === 'sort' ? val !== '' && val !== 'terbaru' : val !== '';

			if (pill) {
				pill.classList.toggle('is-active', isNonDefault);
			}
			if (isNonDefault) {
				hasActiveFilter = true;
			}
		});

		if (resetBtn) {
			resetBtn.classList.toggle('is-visible', hasActiveFilter);
		}
	}

	function syncUrlParams() {
		if (!window.history || !window.history.replaceState) {
			return;
		}
		const url = new URL(window.location.href);
		const keys = ['q', 'kategori', 'metode', 'sertifikasi', 'lokasi', 'sort', 'page_sert', 'page_non'];
		keys.forEach((key) => url.searchParams.delete(key));

		if (state.q) url.searchParams.set('q', state.q);
		if (state.kategori) url.searchParams.set('kategori', state.kategori);
		if (state.metode) url.searchParams.set('metode', state.metode);
		if (state.sertifikasi) url.searchParams.set('sertifikasi', state.sertifikasi);
		if (state.lokasi) url.searchParams.set('lokasi', state.lokasi);
		if (state.sort && state.sort !== 'terbaru') url.searchParams.set('sort', state.sort);
		if (state.page_sert > 1) url.searchParams.set('page_sert', String(state.page_sert));
		if (state.page_non > 1) url.searchParams.set('page_non', String(state.page_non));

		window.history.replaceState({}, '', url.toString());
	}

	async function fetchCatalog(scrollTarget) {
		if (abortController) {
			abortController.abort();
		}
		abortController = new AbortController();

		if (sertSection) sertSection.classList.add('is-loading');
		if (nonSection) nonSection.classList.add('is-loading');
		if (loadingBar) loadingBar.classList.add('is-active');

		syncSelectHighlights();
		syncUrlParams();

		const body = new FormData();
		body.append('action', 'fc_filter_pelatihan');
		body.append('nonce', window.fcArchiveConfig.nonce);
		body.append('q', state.q);
		body.append('kategori', state.kategori);
		body.append('metode', state.metode);
		body.append('sertifikasi', state.sertifikasi);
		body.append('lokasi', state.lokasi);
		body.append('sort', state.sort);
		body.append('page_sert', String(state.page_sert));
		body.append('page_non', String(state.page_non));

		try {
			const response = await fetch(window.fcArchiveConfig.ajaxUrl, {
				method: 'POST',
				body: body,
				signal: abortController.signal,
			});

			if (!response.ok) {
				throw new Error('Network error');
			}

			const payload = await response.json();
			if (!payload.success || !payload.data) {
				throw new Error('Invalid response');
			}

			const data = payload.data;

			if (sertSection && sertContent) {
				sertSection.classList.toggle('is-hidden', !data.show_sertifikasi);
				if (data.show_sertifikasi) {
					sertContent.innerHTML = data.sertifikasi_html;
					if (sertCountEl) {
						sertCountEl.textContent = data.sertifikasi_total + ' Program';
					}
				}
			}

			if (nonSection && nonContent) {
				nonSection.classList.toggle('is-hidden', !data.show_non_sertifikasi);
				if (data.show_non_sertifikasi) {
					nonContent.innerHTML = data.non_sertifikasi_html;
					if (nonCountEl) {
						nonCountEl.textContent = data.non_sertifikasi_total + ' Program';
					}
				}
			}

			if (scrollTarget) {
				const top = scrollTarget.getBoundingClientRect().top + window.scrollY - 96;
				window.scrollTo({ top: Math.max(0, top), behavior: 'smooth' });
			}
		} catch (err) {
			if (err.name !== 'AbortError') {
				console.error('Failed to filter pelatihan:', err);
				if (window.fcToast) {
					window.fcToast.show('error', 'Gagal Memuat Data', 'Terjadi kendala jaringan saat memfilter program pelatihan.');
				}
			}
		} finally {
			if (sertSection) sertSection.classList.remove('is-loading');
			if (nonSection) nonSection.classList.remove('is-loading');
			if (loadingBar) loadingBar.classList.remove('is-active');
		}
	}

	function resetAllFilters() {
		state.q = '';
		state.kategori = '';
		state.metode = '';
		state.sertifikasi = '';
		state.lokasi = '';
		state.sort = 'terbaru';
		state.page_sert = 1;
		state.page_non = 1;

		if (searchInput) searchInput.value = '';
		selects.forEach((select) => {
			select.value = select.name === 'sort' ? 'terbaru' : '';
		});

		fetchCatalog();
		if (window.fcToast) {
			window.fcToast.show('info', 'Filter Direset', 'Menampilkan seluruh program pelatihan yang tersedia.', 3000);
		}
	}

	// Search form submit.
	filterForm.addEventListener('submit', (event) => {
		event.preventDefault();
		state.q = searchInput ? searchInput.value.trim() : '';
		state.page_sert = 1;
		state.page_non = 1;
		fetchCatalog();
		if (window.fcToast) {
			window.fcToast.show('info', 'Filter Direset', 'Menampilkan seluruh program pelatihan yang tersedia.', 3000);
		}
	});

	// Native clear ("x") button on <input type="search">.
	if (searchInput) {
		searchInput.addEventListener('search', () => {
			const nextQuery = searchInput.value.trim();
			if (nextQuery !== state.q) {
				state.q = nextQuery;
				state.page_sert = 1;
				state.page_non = 1;
				fetchCatalog();
			}
		});
	}

	// Filter dropdown change.
	selects.forEach((select) => {
		select.addEventListener('change', () => {
			state[select.name] = select.value;
			state.page_sert = 1;
			state.page_non = 1;
			fetchCatalog();
		});
	});

	// Delegated click handler for Pagination buttons and Empty-state Reset buttons.
	document.addEventListener('click', (event) => {
		const resetTrigger = event.target.closest('[data-fc-reset-filters]');
		if (resetTrigger) {
			event.preventDefault();
			resetAllFilters();
			return;
		}

		const pageBtn = event.target.closest('.fc-page-btn');
		if (!pageBtn || pageBtn.classList.contains('is-disabled') || pageBtn.classList.contains('is-active')) {
			return;
		}

		const sectionKey = pageBtn.getAttribute('data-section');
		const nextPage = parseInt(pageBtn.getAttribute('data-page'), 10);
		if (!sectionKey || Number.isNaN(nextPage)) {
			return;
		}

		event.preventDefault();
		if (sectionKey === 'non-sertifikasi') {
			state.page_non = nextPage;
			fetchCatalog(nonSection);
		} else {
			state.page_sert = nextPage;
			fetchCatalog(sertSection);
		}
	});

	syncSelectHighlights();
})();
