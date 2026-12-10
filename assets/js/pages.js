/**
 * Secondary Pages Interactions (Artikel & Aktivitas)
 * Handles interactive category pill filtering and Article Reader / Activity Lightbox modal.
 */
(function () {
	'use strict';

	// 1. Category / Activity Pill Filtering.
	const filterGroup = document.querySelector('[data-fc-pill-filter]');
	const cards = Array.from(document.querySelectorAll('[data-fc-filter-card]'));

	if (filterGroup && cards.length > 0) {
		const buttons = Array.from(filterGroup.querySelectorAll('[data-fc-pill-value]'));

		buttons.forEach((btn) => {
			btn.addEventListener('click', () => {
				const target = btn.getAttribute('data-fc-pill-value') || 'all';

				buttons.forEach((b) => {
					const isActive = b === btn;
					b.classList.toggle('is-active', isActive);
					b.setAttribute('aria-pressed', String(isActive));
				});

				cards.forEach((card) => {
					const cat = card.getAttribute('data-fc-category') || '';
					const show = target === 'all' || cat === target;
					card.classList.toggle('is-hidden', !show);
				});
			});
		});
	}

	// 2. Reader / Lightbox Modal.
	const modal = document.getElementById('fc-content-modal');
	if (!modal) {
		return;
	}

	const modalImg = document.getElementById('fc-modal-img');
	const modalBadge = document.getElementById('fc-modal-badge');
	const modalMeta = document.getElementById('fc-modal-meta');
	const modalTitle = document.getElementById('fc-modal-title');
	const modalProse = document.getElementById('fc-modal-prose');
	const closeButtons = modal.querySelectorAll('[data-fc-modal-close]');

	function openModalFromCard(card) {
		if (!card) return;
		const img = card.getAttribute('data-modal-img') || '';
		const badge = card.getAttribute('data-modal-badge') || '';
		const meta = card.getAttribute('data-modal-meta') || '';
		const title = card.getAttribute('data-modal-title') || '';
		const bodyTemplate = card.querySelector('.fc-card-full-content');

		if (modalImg) {
			modalImg.src = img;
			modalImg.alt = title;
		}
		if (modalBadge) modalBadge.textContent = badge;
		if (modalMeta) modalMeta.textContent = meta;
		if (modalTitle) modalTitle.textContent = title;
		if (modalProse && bodyTemplate) {
			modalProse.innerHTML = bodyTemplate.innerHTML;
		}

		modal.classList.add('is-open');
		modal.setAttribute('aria-hidden', 'false');
		document.body.style.overflow = 'hidden';
	}

	function closeModal() {
		modal.classList.remove('is-open');
		modal.setAttribute('aria-hidden', 'true');
		document.body.style.overflow = '';
	}

	document.querySelectorAll('[data-fc-open-modal]').forEach((trigger) => {
		trigger.addEventListener('click', (event) => {
			event.preventDefault();
			const card = trigger.closest('[data-fc-filter-card]');
			openModalFromCard(card);
		});
	});

	closeButtons.forEach((btn) => btn.addEventListener('click', closeModal));

	modal.addEventListener('click', (event) => {
		if (event.target === modal) {
			closeModal();
		}
	});

	document.addEventListener('keydown', (event) => {
		if (event.key === 'Escape' && modal.classList.contains('is-open')) {
			closeModal();
		}
	});
})();
