import './bootstrap';

/*
 * Submit feedback: buttons with `data-loading-text` show a spinner and the loading label while the
 * form submits, and are disabled to stop double submits. Restored if the page comes back from cache.
 */
const SPINNER =
    '<svg data-spinner class="size-4 shrink-0 animate-spin" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><path d="M21 12a9 9 0 1 1-6.219-8.56"/></svg>';

document.addEventListener('submit', (event) => {
    const form = event.target;

    if (!(form instanceof HTMLFormElement) || event.defaultPrevented) {
        return;
    }

    form.querySelectorAll('button[type="submit"][data-loading-text]').forEach((button) => {
        const label = button.querySelector('[data-button-label]') ?? button;
        button.dataset.originalLabel = label.textContent;
        button.dataset.originalHtml = button.innerHTML;
        label.textContent = button.dataset.loadingText;
        button.querySelector('svg:not([data-spinner])')?.remove();
        button.insertAdjacentHTML('afterbegin', SPINNER);
        button.setAttribute('aria-busy', 'true');
        // Disable on the next tick so the browser still sends the form data.
        setTimeout(() => (button.disabled = true), 0);
    });
});

window.addEventListener('pageshow', (event) => {
    if (!event.persisted) {
        return;
    }

    document.querySelectorAll('button[data-original-html]').forEach((button) => {
        button.innerHTML = button.dataset.originalHtml;
        button.disabled = false;
        button.removeAttribute('aria-busy');
    });
});

/*
 * Drawers (mobile navigation). A trigger with `data-drawer-open="id"` opens <dialog id="id">.
 * The native modal dialog traps focus, closes on Escape and returns focus to the trigger.
 */
document.addEventListener('click', (event) => {
    const opener = event.target.closest('[data-drawer-open]');
    if (opener) {
        const dialog = document.getElementById(opener.dataset.drawerOpen);
        if (dialog instanceof HTMLDialogElement) {
            dialog.showModal();
            opener.setAttribute('aria-expanded', 'true');
            dialog.addEventListener(
                'close',
                () => {
                    opener.setAttribute('aria-expanded', 'false');
                    opener.focus({ preventScroll: true });
                },
                { once: true },
            );
        }
        return;
    }

    if (event.target.closest('[data-drawer-close]')) {
        event.target.closest('dialog')?.close();
        return;
    }

    // Clicking the backdrop (the dialog element itself, outside its panel) closes it.
    if (event.target instanceof HTMLDialogElement && event.target.hasAttribute('data-drawer')) {
        event.target.close();
    }
});

/* Flash messages: dismiss button removes the message. */
document.addEventListener('click', (event) => {
    const dismiss = event.target.closest('[data-flash-dismiss]');
    if (dismiss) {
        dismiss.closest('[data-flash]')?.remove();
    }
});

/* Destination cover preview. Server validation remains authoritative. */
document.querySelectorAll('[data-image-upload]').forEach((container) => {
    const input = container.querySelector('[data-image-input]');
    const preview = container.querySelector('[data-image-preview]');
    const image = container.querySelector('[data-image-preview-image]');
    const status = container.querySelector('[data-image-preview-status]');
    const currentUrl = container.dataset.imageCurrentUrl;
    let objectUrl = null;

    input.addEventListener('change', () => {
        if (objectUrl) {
            URL.revokeObjectURL(objectUrl);
            objectUrl = null;
        }

        input.setCustomValidity('');
        preview.hidden = !currentUrl;
        if (currentUrl) image.src = currentUrl;
        else image.removeAttribute('src');
        status.textContent = currentUrl ? 'Current cover image.' : '';

        const file = input.files[0];
        if (!file) return;

        const allowedTypes = ['image/jpeg', 'image/png', 'image/webp'];
        if ((file.type && !allowedTypes.includes(file.type)) || file.size > 2 * 1024 * 1024) {
            const message = 'Choose a JPEG, PNG or WebP image up to 2 MB.';
            input.setCustomValidity(message);
            status.textContent = message;
            return;
        }

        objectUrl = URL.createObjectURL(file);
        image.src = objectUrl;
        preview.hidden = false;
        status.textContent = 'Selected image preview. Save the destination to upload it.';
    });
});
