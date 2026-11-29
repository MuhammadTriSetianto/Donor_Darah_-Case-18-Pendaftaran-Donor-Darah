import './bootstrap';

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
document.querySelectorAll('form[data-prevent-double-submit]').forEach((form) => {
    form.addEventListener('submit', (event) => {
        if (form.dataset.submitting === 'true') {
            event.preventDefault();
            return;
        }
        form.dataset.submitting = 'true';
        form.setAttribute('aria-busy', 'true');
        // Preserve the clicked submitter's name/value in the outgoing request.
        form.querySelectorAll('[type="submit"]').forEach((button) => button.setAttribute('aria-disabled', 'true'));
    });
});

window.addEventListener('pageshow', () => {
    document.querySelectorAll('form[data-prevent-double-submit]').forEach((form) => {
        delete form.dataset.submitting;
        form.removeAttribute('aria-busy');
        form.querySelectorAll('[type="submit"]').forEach((button) => button.removeAttribute('aria-disabled'));
    });
});
