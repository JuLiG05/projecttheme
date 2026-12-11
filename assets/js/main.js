import './menu.js';

const alignEventCardTitles = (grid) => {
	const titles = Array.from(grid.querySelectorAll('.event-card-title'));
	const descriptions = Array.from(grid.querySelectorAll('.event-card-description'));
	titles.forEach((title) => {
		title.style.minHeight = '';
	});
	descriptions.forEach((description) => {
		description.style.marginTop = '';
	});

	const visibleTitles = titles.filter((title) => !title.closest('.event-card')?.hidden);
	const maxHeight = Math.max(0, ...visibleTitles.map((title) => title.getBoundingClientRect().height));

	visibleTitles.forEach((title) => {
		title.style.minHeight = `${maxHeight}px`;
	});

	if (maxHeight > 0) {
		grid.querySelectorAll('.event-card:not([hidden])').forEach((card) => {
			if (card.querySelector('.event-card-title')) return;

			const description = card.querySelector('.event-card-description');
			if (description) {
				description.style.marginTop = `calc(${maxHeight}px + 0.5rem)`;
			}
		});
	}
};

const alignAllEventCardTitles = () => {
	document.querySelectorAll('.events-grid').forEach(alignEventCardTitles);
};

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
	alignAllEventCardTitles();
	window.addEventListener('resize', alignAllEventCardTitles);
	document.fonts?.ready.then(alignAllEventCardTitles);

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
			alignEventCardTitles(grid);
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
			alignEventCardTitles(grid);
		});
	});
});
