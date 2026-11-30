const workspace = document.querySelector('[data-workspace]');
const reduced = matchMedia('(prefers-reduced-motion: reduce)');

if (workspace) {
    const button = workspace.querySelector('[data-sidebar-toggle]');
    const panel = document.getElementById('workspace-sidebar');
    const content = document.getElementById('main-content');
    const mobile = matchMedia('(max-width: 47.999rem)');
    let desktopOpen = true;
    try { desktopOpen = sessionStorage.getItem('sidebar-minimized') !== 'yes'; } catch {}
    function setOpen(open) {
        workspace.classList.toggle('sidebar-closed', !open);
        panel.inert = mobile.matches && !open;
        content.inert = mobile.matches && open;
        button.setAttribute('aria-expanded', String(open));
        const label = mobile.matches ? (open ? 'Tutup navigasi' : 'Buka navigasi') : (open ? 'Perkecil sidebar' : 'Perluas sidebar');
        button.setAttribute('aria-label',label);
        button.title = label;
        button.dispatchEvent(new Event('sidebar-change'));
    }
    function toggle() {
        const open = button.getAttribute('aria-expanded') !== 'true';
        if (!mobile.matches) {
            desktopOpen = open;
            try { sessionStorage.setItem('sidebar-minimized', open ? 'no' : 'yes'); } catch {}
        }
        setOpen(open);
    }
    setOpen(!mobile.matches && desktopOpen);
    button.addEventListener('click', toggle);
    workspace.querySelector('[data-sidebar-close]').addEventListener('click', () => { setOpen(false); button.focus(); });
    document.addEventListener('keydown', event => {
        if (event.key === 'Escape' && mobile.matches && !panel.inert) { setOpen(false); button.focus(); }
    });
    mobile.addEventListener('change', () => setOpen(!mobile.matches && desktopOpen));
}

let player;
let assets;
export async function mountIcons(root = document) {
    const icons = [...root.querySelectorAll('[data-motion]:not([data-mounted])')];
    if (!icons.length || reduced.matches) return;
    icons.forEach(icon => icon.dataset.mounted = 'true');
    try {
        player ??= import('lottie-web/build/player/lottie_light');
        assets ??= import('./motion-assets');
        const [{ default: lottie }, { animations }] = await Promise.all([player, assets]);
        for (const icon of icons) {
            if (!icon.isConnected || reduced.matches) continue;
            const name = icon.dataset.motion;
            const host = document.createElement('span');
            icon.append(host);
            const anim = lottie.loadAnimation({container:host, renderer:'svg', loop:false, autoplay:false, animationData:structuredClone(animations[name])});
            icon.addEventListener('dispose', () => anim.destroy(), {once:true});
            anim.addEventListener('DOMLoaded', () => {
                icon.classList.add('motion-ready');
                if (name === 'menu') {
                    const button = icon.closest('button');
                    const frame = () => button.getAttribute('aria-expanded') === 'true' ? 12 : 0;
                    anim.goToAndStop(frame(), true);
                    button.addEventListener('sidebar-change', () => {
                        if (reduced.matches) anim.goToAndStop(frame(),true);
                        else anim.playSegments([anim.currentFrame + anim.firstFrame,frame()],true);
                    });
                } else anim.goToAndPlay(0,true);
            });
        }
    } catch { /* Static icons remain available. */ }
}
mountIcons();
