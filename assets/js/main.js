import './menu.js';

class General {
	constructor() {
		this.testVariable = 'script working';
		this.init();
	}

	init() {
		// for tests purposes only
		console.log(this.testVariable);
	}
}

document.addEventListener('DOMContentLoaded', () => {
	new General();

	document.querySelectorAll('.events-filter').forEach((filter) => {
		const grid = filter.parentElement?.querySelector('.events-grid');
		if (!grid) return;

		filter.addEventListener('click', (event) => {
			const button = event.target.closest('.events-filter-button');
			if (!button) return;

			filter.querySelectorAll('.events-filter-button').forEach((item) => {
				item.classList.toggle('is-active', item === button);
			});

			const category = button.dataset.category || '';
			grid.querySelectorAll('.event-card').forEach((card) => {
				card.hidden = category !== '' && card.dataset.eventCategory !== category;
			});
		});
	});

	document.querySelectorAll('.projecttheme-filter').forEach((filter) => {
		filter.addEventListener('click', (event) => {
			const button = event.target.closest('.projecttheme-filter-button');
			if (!button) return;

			filter.querySelectorAll('.projecttheme-filter-button').forEach((item) => {
				const active = item === button;
				item.classList.toggle('is-active', active);
				item.setAttribute('aria-pressed', active ? 'true' : 'false');
			});

			const category = button.dataset.filterCategory || '';
			let grid = null;
			const targetSelector = filter.dataset.filterTarget;

			if (targetSelector) {
				grid = document.querySelector(targetSelector);
			} else {
				grid = filter.parentElement?.querySelector('.events-grid');
			}
			if (!grid) return;

			grid.querySelectorAll('[data-event-category], [data-filter-category]').forEach((item) => {
				const itemCategory = item.dataset.eventCategory ?? item.dataset.filterCategory ?? '';
				item.hidden = category !== '' && itemCategory !== category;
			});
		});
	});
});
