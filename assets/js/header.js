(function () {
    function init() {
        const header = document.getElementById('cn-header');
        if (!header) return;
        const toggle = header.querySelector('.cn-toggle');
        const links = header.querySelector('.cn-links');
        if (!toggle || !links) return;
        const drops = [...header.querySelectorAll('.cn-drop-toggle')];
        const setDrop = (b, open) => { const menu = document.getElementById(b.getAttribute('aria-controls')); if (!menu) return; b.setAttribute('aria-expanded', String(open)); menu.hidden = !open; };
        drops.forEach(b => b.addEventListener('click', () => { const open = b.getAttribute('aria-expanded') !== 'true'; drops.forEach(x => setDrop(x, false)); setDrop(b, open); }));
        document.addEventListener('click', e => { drops.forEach(b => { if (!b.closest('.cn-dropdown').contains(e.target)) setDrop(b, false); }); });
        document.addEventListener('keydown', e => { if (e.key === 'Escape') drops.forEach(b => { if (b.getAttribute('aria-expanded') === 'true') { setDrop(b, false); b.focus(); } }); });
        const setOpen = (open) => { if (!open) drops.forEach(b => setDrop(b, false)); links.classList.toggle('cn-open', open); toggle.setAttribute('aria-expanded', String(open)); };
        toggle.addEventListener('click', () => setOpen(toggle.getAttribute('aria-expanded') !== 'true'));
        links.querySelectorAll('a').forEach(a => a.addEventListener('click', () => setOpen(false)));
        document.addEventListener('keydown', e => { if (e.key === 'Escape' && toggle.getAttribute('aria-expanded') === 'true') { setOpen(false); toggle.focus(); } });
        document.addEventListener('click', e => { if (!header.contains(e.target)) setOpen(false); });
        const scroll = () => header.classList.toggle('cn-scrolled', window.scrollY > 60);
        window.addEventListener('scroll', scroll, { passive: true }); scroll();
    }
    if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', init); else init();
})();
