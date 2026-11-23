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
});
