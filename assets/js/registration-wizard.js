/**
 * Fresh Consultant 3-Step Registration Wizard Controller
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

	function clearFieldError(input) {
		input.classList.remove('is-invalid');
		const field = input.closest('.fc-field');
		const err = field ? field.querySelector('.fc-field__error') : null;
		if (err) {
			err.textContent = '';
			err.classList.remove('is-visible');
		}
	}

	function setFieldError(input, message) {
		input.classList.add('is-invalid');
		const field = input.closest('.fc-field');
		const err = field ? field.querySelector('.fc-field__error') : null;
		if (err) {
			err.textContent = message;
			err.classList.add('is-visible');
		}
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
		currentStep = Math.max(1, Math.min(3, stepNum));
		hideAlert();

		steps.forEach((panel) => {
			const num = parseInt(panel.getAttribute('data-fc-step'), 10);
			panel.classList.toggle('is-active', num === currentStep);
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

		let valid = true;
		const inputs = panel.querySelectorAll('input, select, textarea');

		inputs.forEach((input) => {
			clearFieldError(input);
			const value = input.value.trim();

			if (input.hasAttribute('required') && !value) {
				setFieldError(input, input.getAttribute('data-error-msg') || 'Kolom ini wajib diisi.');
				valid = false;
				return;
			}

			if (input.type === 'email' && value && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(value)) {
				setFieldError(input, 'Masukkan alamat email yang valid.');
				valid = false;
				return;
			}

			if (input.name === 'hp' && value && value.replace(/\D+/g, '').length < 8) {
				setFieldError(input, 'Masukkan nomor HP / WhatsApp minimal 8 digit.');
				valid = false;
			}
		});

		return valid;
	}

	form.querySelectorAll('input, select, textarea').forEach((el) => {
		el.addEventListener('input', () => clearFieldError(el));
		el.addEventListener('change', () => clearFieldError(el));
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
			} else {
				showAlert('error', (payload.data && payload.data.message) || 'Pendaftaran gagal dikirim.');
			}
		} catch (err) {
			showAlert('error', 'Terjadi kesalahan jaringan. Silakan coba lagi.');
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
			if (headerBlock) headerBlock.style.display = '';
			form.style.display = '';
			if (successBlock) successBlock.classList.remove('is-visible');
			goToStep(1);
		});
	}
})();
