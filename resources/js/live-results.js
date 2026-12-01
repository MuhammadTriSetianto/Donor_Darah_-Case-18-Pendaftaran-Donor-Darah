import { mountIcons } from './workspace';

for (const form of document.querySelectorAll('[data-live-search]')) {
    let timer;
    let pending;
    const results = document.querySelector('[data-results]');
    const feedback = document.querySelector('[data-search-feedback]');
    async function refresh() {
        const url = new URL(form.action);
        for (const [key,value] of new FormData(form)) if (value) url.searchParams.set(key,value);
        const controller = new AbortController();
        pending = controller;
        results.setAttribute('aria-busy','true');
        try {
            const response = await fetch(url,{signal:controller.signal,headers:{'X-Requested-With':'XMLHttpRequest'}});
            if (!response.ok) throw new Error();
            const page = new DOMParser().parseFromString(await response.text(),'text/html');
            const next = page.querySelector('[data-results]');
            if (!next) throw new Error();
            if (controller.signal.aborted) return;
            results.querySelectorAll('[data-motion]').forEach(el => el.dispatchEvent(new Event('dispose')));
            results.replaceChildren(...next.childNodes);
            results.dataset.count = next.dataset.count;
            feedback.textContent = next.dataset.count + ' hasil ditemukan.';
            history.replaceState(null,'',url);
            mountIcons(results);
        } catch {
            if (!controller.signal.aborted) feedback.textContent = 'Gagal memperbarui hasil. Gunakan tombol Cari untuk mencoba kembali.';
        } finally {
            if (pending === controller) results.removeAttribute('aria-busy');
        }
    }
    form.addEventListener('input', () => {
        pending?.abort();
        clearTimeout(timer);
        timer = setTimeout(refresh,250);
    });
    const initial = new URLSearchParams(location.search);
    if ([...new FormData(form)].some(([key,value]) => String(value) !== (initial.get(key) ?? ''))) refresh();
}
