/**
 * Single Pelatihan Page Interactions
 * - Curriculum accordion toggles
 * - Smooth anchor tab scrolling + IntersectionObserver scroll-spy
 * - Sidebar registration form validation & AJAX submit
 */
(function () {
	'use strict';

	// 1. Curriculum Accordion toggles.
	document.querySelectorAll('[data-fc-accordion-trigger]').forEach((trigger) => {
		trigger.addEventListener('click', () => {
			const card = trigger.closest('.fc-accordion');
			if (!card) return;
			const isOpen = card.classList.toggle('is-open');
			trigger.setAttribute('aria-expanded', String(isOpen));
		});
	});

	// 2. Anchor Tabs Scroll-Spy & Smooth Scroll.
	const tabLinks = Array.from(document.querySelectorAll('.fc-detail-tab'));
	const sections = tabLinks
		.map((link) => {
			const id = link.getAttribute('href');
			return id && id.startsWith('#') ? document.querySelector(id) : null;
		})
		.filter(Boolean);

	function setActiveTab(sectionId) {
		tabLinks.forEach((link) => {
			const isMatch = link.getAttribute('href') === '#' + sectionId;
			link.classList.toggle('is-active', isMatch);
			if (isMatch) {
				link.setAttribute('aria-current', 'true');
			} else {
				link.removeAttribute('aria-current');
			}
		});
	}

	tabLinks.forEach((link) => {
		link.addEventListener('click', (event) => {
			const href = link.getAttribute('href');
			if (!href || !href.startsWith('#')) return;
			const target = document.querySelector(href);
			if (!target) return;
			event.preventDefault();
			setActiveTab(target.id);
			const y = target.getBoundingClientRect().top + window.scrollY - 150;
			window.scrollTo({ top: Math.max(0, y), behavior: 'smooth' });
		});
	});

	if ('IntersectionObserver' in window && sections.length > 0) {
		const observer = new IntersectionObserver(
			(entries) => {
				entries.forEach((entry) => {
					if (entry.isIntersecting) {
						setActiveTab(entry.target.id);
					}
				});
			},
			{
				rootMargin: '-160px 0px -55% 0px',
				threshold: 0.05,
			}
		);
		sections.forEach((sec) => observer.observe(sec));
	}

	// 3. Sidebar Quick Registration AJAX Form.
	const form = document.getElementById('fc-sidebar-registration-form');
	if (!form || typeof window.fcFormConfig === 'undefined') {
		return;
	}

	const alertBox = document.getElementById('fc-sidebar-form-alert');
	const submitBtn = form.querySelector('button[type="submit"]');
	const originalBtnHtml = submitBtn ? submitBtn.innerHTML : '';

	function clearFieldError(input) {
		input.classList.remove('is-invalid');
		const field = input.closest('.fc-field');
		const err = field ? field.querySelector('.fc-field__error') : null;
		if (err) {
			err.textContent = '';
			err.classList.remove('is-visible');
		}
	}

	function setFieldError(name, msg) {
		const input = form.querySelector('[name="' + name + '"]');
		if (!input) return;
		input.classList.add('is-invalid');
		const field = input.closest('.fc-field');
		const err = field ? field.querySelector('.fc-field__error') : null;
		if (err) {
			err.textContent = msg;
			err.classList.add('is-visible');
		}
	}

	function showAlert(type, message) {
		if (!alertBox) return;
		alertBox.className = 'fc-alert is-visible fc-alert--' + type;
		alertBox.textContent = message;
	}

	form.querySelectorAll('input, textarea').forEach((el) => {
		el.addEventListener('input', () => clearFieldError(el));
	});

	form.addEventListener('submit', async (event) => {
		event.preventDefault();

		if (alertBox) {
			alertBox.className = 'fc-alert';
			alertBox.textContent = '';
		}

		// Client-side validation.
		let hasError = false;
		const requiredFields = [
			{ name: 'nama', label: 'Nama lengkap wajib diisi.' },
			{ name: 'perusahaan', label: 'Nama perusahaan wajib diisi.' },
			{ name: 'email', label: 'Masukkan alamat email yang valid.' },
			{ name: 'hp', label: 'Masukkan nomor HP yang valid.' },
			{ name: 'pelatihan', label: 'Judul pelatihan wajib diisi.' },
			{ name: 'pesan', label: 'Pesan wajib diisi.' },
		];

		requiredFields.forEach((item) => {
			const input = form.querySelector('[name="' + item.name + '"]');
			if (!input) return;
			clearFieldError(input);
			const val = input.value.trim();

			if (!val) {
				setFieldError(item.name, item.label);
				hasError = true;
			} else if (item.name === 'email' && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(val)) {
				setFieldError(item.name, item.label);
				hasError = true;
			} else if (item.name === 'hp' && val.replace(/\D+/g, '').length < 8) {
				setFieldError(item.name, item.label);
				hasError = true;
			}
		});

		if (hasError) {
			return;
		}

		if (submitBtn) {
			submitBtn.disabled = true;
			submitBtn.innerHTML = '<span class="fc-spinner" aria-hidden="true"></span><span>Mengirim...</span>';
		}

		const data = new FormData(form);
		data.append('action', 'fc_submit_registration');
		data.append('nonce', window.fcFormConfig.nonce);
		data.append('source', 'sidebar');

		try {
			const res = await fetch(window.fcFormConfig.ajaxUrl, {
				method: 'POST',
				body: data,
			});
			const payload = await res.json();

			if (payload.success) {
				showAlert('success', payload.data.message);
				const pelatihanTitle = form.querySelector('[name="pelatihan"]').value;
				form.reset();
				form.querySelector('[name="pelatihan"]').value = pelatihanTitle;
			} else {
				if (payload.data && payload.data.errors) {
					Object.entries(payload.data.errors).forEach(([key, msg]) => setFieldError(key, msg));
				}
				showAlert('error', (payload.data && payload.data.message) || 'Gagal mengirim pendaftaran.');
			}
		} catch (err) {
			showAlert('error', 'Terjadi kesalahan jaringan. Silakan coba beberapa saat lagi.');
		} finally {
			if (submitBtn) {
				submitBtn.disabled = false;
				submitBtn.innerHTML = originalBtnHtml;
			}
		}
	});
})();
