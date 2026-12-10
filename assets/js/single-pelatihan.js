/**
 * Single Pelatihan Page Interactions
 * - Reading progress bar
 * - Smooth CSS-grid curriculum accordion toggles
 * - Smooth anchor tab scrolling + IntersectionObserver scroll-spy
 * - Real-time form validation (valid/invalid/shake) + AJAX submit + toast notifications
 */
(function () {
	'use strict';

	// 1. Reading Progress Bar.
	const progressBar = document.getElementById('fc-reading-progress-bar');
	if (progressBar) {
		const updateProgress = () => {
			const scrollTop = window.scrollY;
			const docHeight = document.documentElement.scrollHeight - window.innerHeight;
			const pct = docHeight > 0 ? Math.min(100, Math.max(0, (scrollTop / docHeight) * 100)) : 0;
			progressBar.style.width = pct.toFixed(1) + '%';
		};
		updateProgress();
		window.addEventListener('scroll', updateProgress, { passive: true });
	}

	// 2. Curriculum Accordion toggles.
	document.querySelectorAll('[data-fc-accordion-trigger]').forEach((trigger) => {
		trigger.addEventListener('click', () => {
			const card = trigger.closest('.fc-accordion');
			if (!card) return;
			const isOpen = card.classList.toggle('is-open');
			trigger.setAttribute('aria-expanded', String(isOpen));
		});
	});

	// 3. Anchor Tabs Scroll-Spy & Smooth Scroll.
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

	// 4. Sidebar Quick Registration AJAX Form with Real-Time Validation & Toasts.
	const form = document.getElementById('fc-sidebar-registration-form');
	if (!form || typeof window.fcFormConfig === 'undefined') {
		return;
	}

	const alertBox = document.getElementById('fc-sidebar-form-alert');
	const submitBtn = form.querySelector('button[type="submit"]');
	const originalBtnHtml = submitBtn ? submitBtn.innerHTML : '';

	const fieldRules = {
		nama: { required: true, minLen: 2, msg: 'Nama lengkap wajib diisi (minimal 2 karakter).' },
		perusahaan: { required: true, minLen: 2, msg: 'Nama perusahaan wajib diisi.' },
		email: { required: true, email: true, msg: 'Masukkan alamat email yang valid (contoh: nama@perusahaan.com).' },
		hp: { required: true, phone: true, msg: 'Masukkan nomor HP / WhatsApp valid (9–15 digit).' },
		pelatihan: { required: true, minLen: 3, msg: 'Judul pelatihan wajib diisi.' },
		pesan: { required: true, minLen: 4, msg: 'Tuliskan pesan atau pertanyaan singkat Anda.' },
	};

	function setFieldState(input, errorMsg, shake) {
		const field = input.closest('.fc-field');
		const errEl = field ? field.querySelector('.fc-field__error') : null;

		if (errorMsg) {
			input.classList.remove('is-valid');
			input.classList.add('is-invalid');
			if (errEl) {
				errEl.textContent = errorMsg;
				errEl.classList.add('is-visible');
			}
			if (shake && field) {
				field.classList.remove('is-shaking');
				void field.offsetWidth;
				field.classList.add('is-shaking');
			}
			return false;
		}

		input.classList.remove('is-invalid');
		if (input.value.trim().length > 0) {
			input.classList.add('is-valid');
		} else {
			input.classList.remove('is-valid');
		}
		if (errEl) {
			errEl.textContent = '';
			errEl.classList.remove('is-visible');
		}
		return true;
	}

	function validateField(input, shake = false) {
		const rule = fieldRules[input.name];
		if (!rule) return true;
		const val = input.value.trim();

		if (rule.required && !val) {
			return setFieldState(input, rule.msg, shake);
		}
		if (rule.minLen && val.length < rule.minLen) {
			return setFieldState(input, rule.msg, shake);
		}
		if (rule.email && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(val)) {
			return setFieldState(input, rule.msg, shake);
		}
		if (rule.phone) {
			const digits = val.replace(/\D+/g, '');
			if (digits.length < 9 || digits.length > 15) {
				return setFieldState(input, rule.msg, shake);
			}
		}

		return setFieldState(input, '', false);
	}

	function showAlert(type, message) {
		if (!alertBox) return;
		alertBox.className = 'fc-alert is-visible fc-alert--' + type;
		alertBox.textContent = message;
	}

	// Real-time validation on blur and re-check on input.
	form.querySelectorAll('input, textarea').forEach((el) => {
		el.addEventListener('blur', () => {
			if (el.value.trim().length > 0 || el.classList.contains('is-invalid')) {
				validateField(el, false);
			}
		});
		el.addEventListener('input', () => {
			if (el.classList.contains('is-invalid') || el.classList.contains('is-valid')) {
				validateField(el, false);
			}
		});
	});

	form.addEventListener('submit', async (event) => {
		event.preventDefault();

		if (alertBox) {
			alertBox.className = 'fc-alert';
			alertBox.textContent = '';
		}

		let firstInvalid = null;
		Object.keys(fieldRules).forEach((name) => {
			const input = form.querySelector('[name="' + name + '"]');
			if (!input) return;
			const ok = validateField(input, true);
			if (!ok && !firstInvalid) {
				firstInvalid = input;
			}
		});

		if (firstInvalid) {
			firstInvalid.focus();
			if (window.fcToast) {
				window.fcToast.show('error', 'Formulir Belum Lengkap', 'Mohon periksa kembali kolom yang ditandai merah.');
			}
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
				if (window.fcToast) {
					window.fcToast.show('success', 'Pendaftaran Berhasil (' + payload.data.code + ')', 'Tim konsultan kami akan segera menghubungi Anda.');
				}
				const pelatihanTitle = form.querySelector('[name="pelatihan"]').value;
				form.reset();
				form.querySelectorAll('.is-valid, .is-invalid').forEach((el) => el.classList.remove('is-valid', 'is-invalid'));
				form.querySelector('[name="pelatihan"]').value = pelatihanTitle;
			} else {
				if (payload.data && payload.data.errors) {
					Object.entries(payload.data.errors).forEach(([key, msg]) => {
						const input = form.querySelector('[name="' + key + '"]');
						if (input) setFieldState(input, msg, true);
					});
				}
				const errMsg = (payload.data && payload.data.message) || 'Gagal mengirim pendaftaran.';
				showAlert('error', errMsg);
				if (window.fcToast) {
					window.fcToast.show('error', 'Pendaftaran Gagal', errMsg);
				}
			}
		} catch (err) {
			const netMsg = 'Terjadi kesalahan jaringan. Silakan coba beberapa saat lagi.';
			showAlert('error', netMsg);
			if (window.fcToast) {
				window.fcToast.show('error', 'Koneksi Bermasalah', netMsg);
			}
		} finally {
			if (submitBtn) {
				submitBtn.disabled = false;
				submitBtn.innerHTML = originalBtnHtml;
			}
		}
	});
})();
