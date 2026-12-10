/**
 * Fresh Consultant 3-Step Registration Wizard Controller
 * Features:
 * - Directional slide transitions between steps
 * - Real-time blur/input validation with green valid state & shake on error
 * - Live summary preview & AJAX submission with toast notifications
 */
(function () {
	'use strict';

	const form = document.getElementById('fc-registration-wizard-form');
	if (!form) {
		return;
	}

	const steps = Array.from(form.querySelectorAll('[data-fc-step]'));
	const progressBars = Array.from(document.querySelectorAll('[data-fc-progress-bar]'));
	const stepCounterEl = document.getElementById('fc-wizard-step-counter');
	const stepLabelEl = document.getElementById('fc-wizard-step-label');
	const alertBox = document.getElementById('fc-wizard-alert');
	const headerBlock = document.getElementById('fc-wizard-header-block');
	const successBlock = document.getElementById('fc-wizard-success');
	const successCodeEl = document.getElementById('fc-wizard-success-code');
	const successDescEl = document.getElementById('fc-wizard-success-desc');
	const resetWizardBtn = document.getElementById('fc-wizard-reset-btn');
	const submitBtn = document.getElementById('fc-wizard-submit-btn');
	const originalSubmitHtml = submitBtn ? submitBtn.innerHTML : '';

	const stepLabels = {
		1: 'Kebutuhan Pelatihan',
		2: 'Data Kontak & PIC',
		3: 'Detail Pelaksanaan & Konfirmasi',
	};

	let currentStep = 1;

	function setFieldState(input, errorMsg, shake) {
		const field = input.closest('.fc-field');
		const err = field ? field.querySelector('.fc-field__error') : null;

		if (errorMsg) {
			input.classList.remove('is-valid');
			input.classList.add('is-invalid');
			if (err) {
				err.textContent = errorMsg;
				err.classList.add('is-visible');
			}
			if (shake && field) {
				field.classList.remove('is-shaking');
				void field.offsetWidth;
				field.classList.add('is-shaking');
			}
			return false;
		}

		input.classList.remove('is-invalid');
		if (input.value.trim().length > 0 && input.hasAttribute('required')) {
			input.classList.add('is-valid');
		} else {
			input.classList.remove('is-valid');
		}
		if (err) {
			err.textContent = '';
			err.classList.remove('is-visible');
		}
		return true;
	}

	function validateSingleInput(input, shake = false) {
		const value = input.value.trim();

		if (input.hasAttribute('required') && !value) {
			return setFieldState(input, input.getAttribute('data-error-msg') || 'Kolom ini wajib diisi.', shake);
		}

		if (input.type === 'email' && value && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(value)) {
			return setFieldState(input, 'Masukkan alamat email yang valid (contoh: nama@perusahaan.com).', shake);
		}

		if (input.name === 'hp' && value) {
			const digits = value.replace(/\D+/g, '');
			if (digits.length < 9 || digits.length > 15) {
				return setFieldState(input, 'Masukkan nomor HP / WhatsApp valid (9–15 digit).', shake);
			}
		}

		return setFieldState(input, '', false);
	}

	function hideAlert() {
		if (!alertBox) return;
		alertBox.className = 'fc-alert';
		alertBox.textContent = '';
	}

	function showAlert(type, message) {
		if (!alertBox) return;
		alertBox.className = 'fc-alert is-visible fc-alert--' + type;
		alertBox.textContent = message;
	}

	function updateSummaryPreview() {
		const map = {
			pelatihan: form.querySelector('[name="pelatihan"]').value.trim() || 'Konsultasi Program Pelatihan',
			peserta: form.querySelector('[name="peserta"]').value.trim() || '1 Peserta',
			perusahaan: form.querySelector('[name="perusahaan"]').value.trim() || '-',
			pic: form.querySelector('[name="nama"]').value.trim() || '-',
		};

		Object.entries(map).forEach(([key, val]) => {
			const el = document.querySelector('[data-fc-summary="' + key + '"]');
			if (el) el.textContent = val;
		});
	}

	function goToStep(stepNum) {
		const prevStep = currentStep;
		currentStep = Math.max(1, Math.min(3, stepNum));
		const dirClass = currentStep >= prevStep ? 'is-dir-next' : 'is-dir-prev';
		hideAlert();

		steps.forEach((panel) => {
			const num = parseInt(panel.getAttribute('data-fc-step'), 10);
			panel.classList.remove('is-dir-next', 'is-dir-prev');
			const isMatch = num === currentStep;
			panel.classList.toggle('is-active', isMatch);
			if (isMatch) {
				panel.classList.add(dirClass);
			}
		});

		const progressTrack = document.querySelector('.fc-wizard__progress');
		if (progressTrack) {
			progressTrack.setAttribute('aria-valuenow', String(currentStep));
		}

		progressBars.forEach((bar) => {
			const num = parseInt(bar.getAttribute('data-fc-progress-bar'), 10);
			bar.classList.toggle('is-active', num === currentStep);
			bar.classList.toggle('is-done', num < currentStep);
		});

		if (stepCounterEl) {
			stepCounterEl.textContent = 'Langkah ' + currentStep + ' dari 3';
		}

		if (stepLabelEl) {
			stepLabelEl.textContent = stepLabels[currentStep] || '';
		}

		if (currentStep === 3) {
			updateSummaryPreview();
		}

		// Focus first input of newly active step for keyboard accessibility.
		const activePanel = form.querySelector('[data-fc-step="' + currentStep + '"]');
		const firstInput = activePanel ? activePanel.querySelector('input, select, textarea') : null;
		if (firstInput) {
			firstInput.focus({ preventScroll: true });
		}
	}

	function validateStep(stepNum) {
		const panel = form.querySelector('[data-fc-step="' + stepNum + '"]');
		if (!panel) return true;

		let firstInvalid = null;
		const inputs = panel.querySelectorAll('input, select, textarea');

		inputs.forEach((input) => {
			const ok = validateSingleInput(input, true);
			if (!ok && !firstInvalid) {
				firstInvalid = input;
			}
		});

		if (firstInvalid) {
			firstInvalid.focus();
			if (window.fcToast) {
				window.fcToast.show('error', 'Data Langkah ' + stepNum + ' Belum Lengkap', 'Lengkapi kolom wajib yang ditandai merah sebelum melanjutkan.');
			}
			return false;
		}

		return true;
	}

	// Real-time blur & live re-validation.
	form.querySelectorAll('input, select, textarea').forEach((el) => {
		el.addEventListener('blur', () => {
			if (el.value.trim().length > 0 || el.classList.contains('is-invalid')) {
				validateSingleInput(el, false);
			}
		});
		el.addEventListener('input', () => {
			if (el.classList.contains('is-invalid') || el.classList.contains('is-valid')) {
				validateSingleInput(el, false);
			}
		});
		el.addEventListener('change', () => validateSingleInput(el, false));
	});

	// Next / Prev button triggers.
	form.querySelectorAll('[data-fc-next]').forEach((btn) => {
		btn.addEventListener('click', () => {
			if (validateStep(currentStep)) {
				goToStep(currentStep + 1);
			}
		});
	});

	form.querySelectorAll('[data-fc-prev]').forEach((btn) => {
		btn.addEventListener('click', () => {
			goToStep(currentStep - 1);
		});
	});

	// Final Step AJAX Submission.
	form.addEventListener('submit', async (event) => {
		event.preventDefault();

		if (currentStep < 3) {
			if (validateStep(currentStep)) {
				goToStep(currentStep + 1);
			}
			return;
		}

		if (!validateStep(3)) {
			return;
		}

		if (typeof window.fcFormConfig === 'undefined') {
			return;
		}

		hideAlert();

		if (submitBtn) {
			submitBtn.disabled = true;
			submitBtn.innerHTML = '<span class="fc-spinner" aria-hidden="true"></span><span>Mengirim Pendaftaran...</span>';
		}

		const data = new FormData(form);
		data.append('action', 'fc_submit_registration');
		data.append('nonce', window.fcFormConfig.nonce);
		data.append('source', 'wizard');

		try {
			const res = await fetch(window.fcFormConfig.ajaxUrl, {
				method: 'POST',
				body: data,
			});
			const payload = await res.json();

			if (payload.success) {
				if (headerBlock) headerBlock.style.display = 'none';
				form.style.display = 'none';
				if (successCodeEl) successCodeEl.textContent = 'Kode Referensi: ' + payload.data.code;
				if (successDescEl) successDescEl.textContent = payload.data.message;
				if (successBlock) successBlock.classList.add('is-visible');
				if (window.fcToast) {
					window.fcToast.show('success', 'Pendaftaran Terkirim (' + payload.data.code + ')', 'Data kebutuhan pelatihan Anda berhasil disimpan.');
				}
			} else {
				const errMsg = (payload.data && payload.data.message) || 'Pendaftaran gagal dikirim.';
				showAlert('error', errMsg);
				if (window.fcToast) {
					window.fcToast.show('error', 'Pendaftaran Gagal', errMsg);
				}
			}
		} catch (err) {
			const netMsg = 'Terjadi kesalahan jaringan. Silakan coba lagi.';
			showAlert('error', netMsg);
			if (window.fcToast) {
				window.fcToast.show('error', 'Koneksi Bermasalah', netMsg);
			}
		} finally {
			if (submitBtn) {
				submitBtn.disabled = false;
				submitBtn.innerHTML = originalSubmitHtml;
			}
		}
	});

	if (resetWizardBtn) {
		resetWizardBtn.addEventListener('click', () => {
			form.reset();
			form.querySelectorAll('.is-valid, .is-invalid').forEach((el) => el.classList.remove('is-valid', 'is-invalid'));
			if (headerBlock) headerBlock.style.display = '';
			form.style.display = '';
			if (successBlock) successBlock.classList.remove('is-visible');
			goToStep(1);
		});
	}
})();
