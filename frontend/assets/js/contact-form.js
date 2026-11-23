(() => {
	const form = document.querySelector('.contact-form-panel form');
	const status = document.querySelector('.contact-form-status');

	if (!form || !status) {
		return;
	}

	form.addEventListener('input', () => status.classList.remove('is-visible'));
	form.addEventListener('submit', (event) => {
		event.preventDefault();
		status.classList.add('is-visible');
	});
})();