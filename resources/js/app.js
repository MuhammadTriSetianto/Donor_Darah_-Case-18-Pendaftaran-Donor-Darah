import './bootstrap';
import './workspace';
import './live-results';

document.addEventListener('click', event => {
    const opener = event.target.closest('[data-modal-open]');
    const closer = event.target.closest('[data-modal-close]');
    if (opener) {
        const dialog = document.getElementById(opener.dataset.modalOpen);
        if (dialog?.showModal) dialog.showModal();
    }
    if (closer) closer.closest('dialog')?.close();
});
document.querySelectorAll('dialog[data-modal]').forEach(dialog => {
    dialog.addEventListener('click', event => { if (event.target === dialog) dialog.close(); });
});

document.addEventListener('click', event => {
    const link = event.target.closest('a[href]');
    if (event.defaultPrevented || event.button !== 0 || event.ctrlKey || event.metaKey || event.shiftKey || event.altKey || !link || link.target || link.hasAttribute('download')) return;
    if (link.origin === location.origin && link.pathname !== location.pathname && !link.pathname.includes('/dokumen/')) document.body.classList.add('is-navigating');
});
window.addEventListener('pageshow', () => document.body.classList.remove('is-navigating'));

document.documentElement.classList.add('js');

document.querySelectorAll('[data-nav-toggle]').forEach((button) => {
    const navigation = document.getElementById(button.getAttribute('aria-controls'));
    if (!navigation) return;

    const setOpen = (open) => {
        button.setAttribute('aria-expanded', String(open));
        navigation.toggleAttribute('data-open', open);
    };

    button.addEventListener('click', () => setOpen(button.getAttribute('aria-expanded') !== 'true'));
    navigation.addEventListener('click', (event) => {
        if (event.target.closest('a')) setOpen(false);
    });
    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && button.getAttribute('aria-expanded') === 'true') {
            setOpen(false);
            button.focus();
        }
    });
});

// Opt-in for mutation forms; never caches form values or health information.
document.addEventListener('submit', (event) => {
        const form = event.target;
        if (!form.matches('form[data-prevent-double-submit]')) return;
        if (form.dataset.submitting === 'true') {
            event.preventDefault();
            return;
        }
        form.dataset.submitting = 'true';
        form.setAttribute('aria-busy', 'true');
        // Preserve the clicked submitter's name/value in the outgoing request.
        form.querySelectorAll('[type="submit"]').forEach((button) => button.setAttribute('aria-disabled', 'true'));
});

window.addEventListener('pageshow', () => {
    document.querySelectorAll('form[data-prevent-double-submit]').forEach((form) => {
        delete form.dataset.submitting;
        form.removeAttribute('aria-busy');
        form.querySelectorAll('[type="submit"]').forEach((button) => button.removeAttribute('aria-disabled'));
    });
});
