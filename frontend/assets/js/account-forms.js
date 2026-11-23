(() => {
    'use strict';

    /* ===== Messages ===== */
    const MESSAGES = {
        signup: 'Your details are valid, but account creation is not connected yet.',
        login: 'Your details are valid, but sign-in is not connected yet.',
        social: (provider) => `${provider} sign-in is not connected yet.`,
    };

    /* ===== Selectors ===== */
    const SELECTORS = {
        forms: '.modal-auth-form, .auth-form',
        panel: '.login-box, .auth-panel',
        status: '.auth-modal-status, .auth-status',
        socialButtons: '.social-login-button',
        loginStatus: '.login-view .auth-modal-status',
    };

    /* ===== Helpers ===== */

    // Shows a message in the status element (if the page has one)
    const showStatus = (status, message) => {
        if (!status) {
            return;
        }
        status.textContent = message;
        status.classList.add('is-visible');
    };

    // Hides the status message
    const hideStatus = (status) => {
        status?.classList.remove('is-visible');
    };

    // Signup forms use .signup-modal-form (modal) or .auth-form (full page)
    const isSignupForm = (form) =>
        form.classList.contains('signup-modal-form') || form.classList.contains('auth-form');

    /* ===== Login / Sign Up forms ===== */
    const initAuthForms = () => {
        document.querySelectorAll(SELECTORS.forms).forEach((form) => {
            const panel = form.closest(SELECTORS.panel);
            const status = panel?.querySelector(SELECTORS.status);
            const message = isSignupForm(form) ? MESSAGES.signup : MESSAGES.login;

            // Clear the message as soon as the user edits a field
            form.addEventListener('input', () => hideStatus(status));

            // Placeholder behavior until the backend is connected
            form.addEventListener('submit', (event) => {
                event.preventDefault();
                showStatus(status, message);
            });
        });
    };

    /* ===== Social login buttons (Google / Facebook) ===== */
    const initSocialButtons = () => {
        document.querySelectorAll(SELECTORS.socialButtons).forEach((button) => {
            button.addEventListener('click', () => {
                const status = document.querySelector(SELECTORS.loginStatus);
                const provider = button.textContent.includes('Google') ? 'Google' : 'Facebook';
                showStatus(status, MESSAGES.social(provider));
            });
        });
    };

    /* ===== Init ===== */
    initAuthForms();
    initSocialButtons();
})();