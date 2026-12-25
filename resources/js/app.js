import './bootstrap';

// Give every submitted form instant feedback and stop double submits.
// Buttons opt in with `data-loading-text`; the label is restored if the page is restored from cache.
document.addEventListener('submit', (event) => {
    const form = event.target;

    if (!(form instanceof HTMLFormElement) || event.defaultPrevented) {
        return;
    }

    form.querySelectorAll('button[type="submit"][data-loading-text]').forEach((button) => {
        button.dataset.originalLabel = button.textContent;
        button.textContent = button.dataset.loadingText;
        button.setAttribute('aria-busy', 'true');
        // Disable on the next tick so the browser still sends the form data.
        setTimeout(() => (button.disabled = true), 0);
    });
});

window.addEventListener('pageshow', (event) => {
    if (!event.persisted) {
        return;
    }

    document.querySelectorAll('button[data-original-label]').forEach((button) => {
        button.textContent = button.dataset.originalLabel;
        button.disabled = false;
        button.removeAttribute('aria-busy');
    });
});
