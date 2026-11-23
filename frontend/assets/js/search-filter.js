
(() => {
	const distanceField = document.querySelector('.distance-field');
	const distanceSelect = document.querySelector('#search-distance');

	if (distanceField && distanceSelect) {
		const openDistanceSelect = (event) => {
			event?.preventDefault();
			event?.stopPropagation();
			distanceField.classList.add('is-open');
			if (typeof distanceSelect.showPicker === 'function') {
				distanceSelect.showPicker();
				return;
			}
			distanceSelect.focus();
		};

		distanceField.addEventListener('click', (event) => {
			if (event.target === distanceField || event.target === distanceSelect || event.target.closest('.select-chevron')) {
				openDistanceSelect(event);
			}
		});

		distanceSelect.addEventListener('focus', () => distanceField.classList.add('is-open'));
		distanceSelect.addEventListener('blur', () => distanceField.classList.remove('is-open'));
		distanceSelect.addEventListener('change', () => {
			distanceSelect.blur();
			distanceField.classList.remove('is-open');
		});
	}

	const filterForm = document.querySelector('#opportunity-search-form');
	const cards = [...document.querySelectorAll('[data-opportunity-card]')];
	const count = document.querySelector('[data-result-count]');
	const emptyState = document.querySelector('[data-empty-state]');
	const pagination = document.querySelector('[data-pagination]');
	const pageButtons = pagination?.querySelector('[data-page-buttons]');
	const previousPageButton = pagination?.querySelector('[data-page-previous]');
	const nextPageButton = pagination?.querySelector('[data-page-next]');
	const pageSize = 10;
	let currentPage = 1;

	if (!filterForm || !cards.length || !count || !emptyState) {
		return;
	}

	// Filter chips: one popover open at a time, closed by clicking outside or pressing Escape.
	const filterChips = [...filterForm.querySelectorAll('[data-filter-chip]')];

	filterChips.forEach((chip) => {
		chip.addEventListener('toggle', () => {
			if (!chip.open) {
				return;
			}
			filterChips.forEach((otherChip) => {
				if (otherChip !== chip) {
					otherChip.open = false;
				}
			});
		});
	});

	document.addEventListener('click', (event) => {
		if (!event.target.closest('[data-filter-chip]')) {
			filterChips.forEach((chip) => {
				chip.open = false;
			});
		}
	});

	document.addEventListener('keydown', (event) => {
		if (event.key !== 'Escape') {
			return;
		}
		const openChip = filterChips.find((chip) => chip.open);
		if (openChip) {
			openChip.open = false;
			openChip.querySelector('summary')?.focus();
		}
	});

	// Reset / Select All inside each checkbox popover.
	filterForm.addEventListener('click', (event) => {
		const action = event.target.closest('[data-filter-reset], [data-filter-select-all]');
		if (!action) {
			return;
		}

		const shouldCheck = action.hasAttribute('data-filter-select-all');
		action.closest('.filter-popover')
			?.querySelectorAll('input[type="checkbox"]')
			.forEach((checkbox) => {
				checkbox.checked = shouldCheck;
			});
	});

	// Clear (X) button inside the location field.
	const locationInput = filterForm.querySelector('#search-location');
	const locationClear = filterForm.querySelector('[data-clear-location]');

	const syncLocationClear = () => {
		if (locationInput && locationClear) {
			locationClear.hidden = locationInput.value === '';
		}
	};

	locationInput?.addEventListener('input', syncLocationClear);
	locationClear?.addEventListener('click', () => {
		locationInput.value = '';
		syncLocationClear();
		locationInput.focus();
	});
	syncLocationClear();

	const getFilters = () => {
		const data = new FormData(filterForm);
		const text = (name) => String(data.get(name) ?? '').trim().toLowerCase();
		const list = (name) => data.getAll(name).map((value) => String(value).trim().toLowerCase());

		return {
			keyword: text('keyword'),
			location: text('location'),
			distance: text('distance'),
			date_from: text('date_from'),
			date_to: text('date_to'),
			// Checkbox groups: an empty list means "no filter", otherwise match any checked value.
			location_type: list('location_type'),
			cause: list('cause'),
			good_for: list('good_for'),
			duration: list('duration'),
			skill: list('skill'),
		};
	};
	let appliedFilters = getFilters();

	const words = (value) => (value || '').split(' ').filter(Boolean);
	const matchesAny = (selected, cardValues) => !selected.length || cardValues.some((value) => selected.includes(value));

	const matchesOpportunity = (card, filters) => {
		const searchableText = `${card.dataset.title} ${card.dataset.skills}`;

		return (!filters.keyword || searchableText.includes(filters.keyword))
			&& (!filters.location || card.dataset.location.includes(filters.location))
			&& matchesAny(filters.location_type, [card.dataset.locationType])
			&& matchesAny(filters.cause, [card.dataset.cause])
			&& matchesAny(filters.good_for, words(card.dataset.goodFor))
			&& matchesAny(filters.duration, [card.dataset.duration])
			&& (!filters.date_from || card.dataset.date >= filters.date_from)
			&& (!filters.date_to || card.dataset.date <= filters.date_to)
			&& (!filters.distance || card.dataset.locationType === 'remote' || Number(card.dataset.distance) <= Number(filters.distance))
			&& matchesAny(filters.skill, words(card.dataset.skills));
	};

	const renderPagination = (totalPages, hasResults) => {
		if (!pagination || !pageButtons || !previousPageButton || !nextPageButton) {
			return;
		}

		pagination.hidden = !hasResults;
		previousPageButton.disabled = currentPage === 1;
		nextPageButton.disabled = currentPage === totalPages;
		pageButtons.replaceChildren();

		const firstPage = totalPages > 5
			? Math.min(Math.max(1, currentPage - 2), totalPages - 4)
			: 1;

		for (let offset = 0; offset < 5; offset += 1) {
			const pageNumber = firstPage + offset;
			const pageButton = document.createElement('button');
			pageButton.type = 'button';
			pageButton.className = 'pagination-page';
			pageButton.dataset.pageNumber = String(pageNumber);
			pageButton.setAttribute('aria-label', `Page ${pageNumber}`);
			pageButton.disabled = pageNumber > totalPages;

			if (pageNumber === currentPage) {
				pageButton.setAttribute('aria-current', 'page');
			}

			if (pageNumber <= 5) {
				const pageImage = document.createElement('img');
				pageImage.src = `frontend/assets/images/${pageNumber}.png`;
				pageImage.alt = '';
				pageButton.append(pageImage);
			} else {
				const pageLabel = document.createElement('span');
				pageLabel.className = 'pagination-page-label';
				pageLabel.textContent = String(pageNumber);
				pageButton.append(pageLabel);
			}

			pageButtons.append(pageButton);
		}
	};

	const updateResults = () => {
		const matchingCards = cards.filter((card) => matchesOpportunity(card, appliedFilters));
		const totalPages = Math.max(1, Math.ceil(matchingCards.length / pageSize));
		currentPage = Math.min(currentPage, totalPages);
		const pageStart = (currentPage - 1) * pageSize;
		const visibleCards = new Set(matchingCards.slice(pageStart, pageStart + pageSize));

		cards.forEach((card) => {
			card.hidden = !visibleCards.has(card);
		});

		count.textContent = String(matchingCards.length);
		emptyState.hidden = matchingCards.length > 0;
		renderPagination(totalPages, matchingCards.length > 0);
	};

	const resetToFirstPage = () => {
		currentPage = 1;
		updateResults();
	};

	filterForm.addEventListener('submit', (event) => {
		event.preventDefault();
		filterChips.forEach((chip) => {
			chip.open = false;
		});
		appliedFilters = getFilters();
		resetToFirstPage();
	});

	pageButtons?.addEventListener('click', (event) => {
		const pageButton = event.target.closest('[data-page-number]');
		if (!pageButton || pageButton.disabled) {
			return;
		}

		currentPage = Number(pageButton.dataset.pageNumber);
		updateResults();
		document.querySelector('.search-results').scrollIntoView({ behavior: 'smooth', block: 'start' });
	});

	previousPageButton?.addEventListener('click', () => {
		if (currentPage > 1) {
			currentPage -= 1;
			updateResults();
		}
	});

	nextPageButton?.addEventListener('click', () => {
		currentPage += 1;
		updateResults();
		document.querySelector('.search-results').scrollIntoView({ behavior: 'smooth', block: 'start' });
	});

	// The X in the filter bar: a native reset restores the checkboxes PHP pre-checked
	// (e.g. ?cause=environment), so uncheck everything afterwards and refresh the list.
	filterForm.addEventListener('reset', () => {
		window.setTimeout(() => {
			filterForm.querySelectorAll('.filter-popover input[type="checkbox"]').forEach((checkbox) => {
				checkbox.checked = false;
			});
			syncLocationClear();
			appliedFilters = getFilters();
			resetToFirstPage();
		}, 0);
	});

	updateResults();
})();
