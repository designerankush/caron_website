(() => {
    function init() {
        const header = document.querySelector('#cn-header, .cn-header');
        if (!header || header.dataset.cnDrawerReady) return;
        const toggle = header.querySelector('.cn-toggle');
        const links = header.querySelector('.cn-links');
        if (!toggle || !links) return;
        header.dataset.cnDrawerReady = 'true';
        const media = window.matchMedia('(max-width: 1000px)');
        const preview = document.body.hasAttribute('data-cn-drawer-preview');
        const mobile = () => preview || media.matches;
        const reduced = window.matchMedia('(prefers-reduced-motion: reduce)');
        const anchor = document.createComment('Caron navigation original position');
        links.before(anchor);

        const drops = Array.from(links.querySelectorAll('.cn-drop-toggle'));
        function setDrop(button, open) {
            const menu = document.getElementById(button.getAttribute('aria-controls'));
            if (!menu) return;
            button.setAttribute('aria-expanded', String(open));
            menu.hidden = !open;
        }
        drops.forEach(button => button.addEventListener('click', event => {
            event.preventDefault();
            const open = button.getAttribute('aria-expanded') !== 'true';
            drops.forEach(other => setDrop(other, false));
            setDrop(button, open);
        }));
        document.addEventListener('click', event => {
            drops.forEach(button => {
                const group = button.closest('.cn-dropdown') || button.parentElement;
                if (group && !group.contains(event.target)) setDrop(button, false);
            });
        });

        const svg = path => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' + path + '</svg>';
         
        function iconFor(label) {
            label = label.toLowerCase();
            if (label.includes('home')) return icons.home;
            if (label.includes('service')) return icons.services;
            if (label.includes('about')) return icons.about;
            if (/work|portfolio/.test(label)) return icons.work;
            if (label.includes('blog')) return icons.blog;
            if (label.includes('faq')) return icons.faq;
            if (label.includes('contact')) return icons.contact;
            if (/project|quote/.test(label)) return icons.project;
            if (label.includes('process')) return icons.process;
            if (label.includes('review')) return icons.reviews;
            return icons.default;
        }
     
        function normalize(path) { return path.replace(/\/+$/, '').replace(/\.php$/, '').replace(/\/index$/, '') || '/'; }
        function markActive() {
            links.querySelectorAll('a[href]').forEach(link => {
                if (link.dataset.cnDrawerCurrent) {
                    link.removeAttribute('aria-current');
                    delete link.dataset.cnDrawerCurrent;
                }
                if (link.getAttribute('aria-current') || link.closest('.cn-submenu') && link.getAttribute('href') === '#') return;
                const href = link.getAttribute('href');
                if (!href || href === '#' || href.startsWith('javascript:')) return;
                let url;
                try { url = new URL(href, location.href); } catch (_) { return; }
                if (url.origin !== location.origin || normalize(url.pathname) !== normalize(location.pathname)) return;
                if (url.hash && url.hash !== location.hash) return;
                link.setAttribute('aria-current', url.hash ? 'location' : 'page');
                link.dataset.cnDrawerCurrent = 'true';
            });
        }

        const drawer = document.createElement('dialog');
        drawer.id = 'cn-mobile-drawer';
        drawer.className = 'cn-drawer';
        drawer.setAttribute('aria-labelledby','cn-drawer-title');
        drawer.innerHTML = '<div class="cn-drawer__panel"><div class="cn-drawer__head"><div class="cn-drawer__brand-slot"></div><button type="button" class="cn-drawer__close" aria-label="Close navigation">' +
            svg('<path d="m6 6 12 12M18 6 6 18"/>') +
            '</button></div><div class="cn-drawer__body"><h2 id="cn-drawer-title" class="cn-drawer__title">Menu</h2><div class="cn-drawer__nav-slot"></div></div><div class="cn-drawer__foot"><a class="cn-drawer__cta" href="#contact">Get a Quote ' +
            svg('<path d="M5 12h14m-7-7 7 7-7 7"/>') +
            '</a></div></div>';
        document.body.append(drawer);
        const brandSlot = drawer.querySelector('.cn-drawer__brand-slot');
        const originalLogo = header.querySelector('.cn-logo');
        if (originalLogo) {
            const brand = originalLogo.cloneNode(true);
            brand.removeAttribute('id');
            brand.querySelectorAll('[id]').forEach(el => el.removeAttribute('id'));
            brand.classList.add('cn-drawer__brand');
            brandSlot.append(brand);
        } else {
            brandSlot.innerHTML = '<a class="cn-drawer__brand" href="/index.php"><img src="assets/img/logo.svg" alt="Caron Infotech" width="150" height="50"></a>';
        }
        const navSlot = drawer.querySelector('.cn-drawer__nav-slot');
        const closeButton = drawer.querySelector('.cn-drawer__close');
        toggle.setAttribute('aria-controls', drawer.id);
        toggle.setAttribute('aria-expanded', 'false');
        toggle.setAttribute('aria-haspopup','dialog');
        let closing = false;
        let closeTimer = 0;
        let savedOverflow = '';
        let overflowLocked = false;

        function unlock() {
            if (overflowLocked) {
                document.body.style.overflow = savedOverflow;
                overflowLocked = false;
            }
        }
        function restore(focus) {
            clearTimeout(closeTimer);
            drawer.classList.remove('cn-drawer--open');
            drops.forEach(button => setDrop(button,false));            
            if (anchor.parentNode) anchor.after(links);
            links.classList.remove('cn-open');
            toggle.setAttribute('aria-expanded','false');
            closing = false;
            unlock();
            if (focus) toggle.focus({preventScroll:true});
        }
        function closeDrawer(immediate = false, focus = true) {
            if (!drawer.open) return;
            if (closing && !immediate) return;
            closing = true;
            drawer.classList.remove('cn-drawer--open');
            toggle.setAttribute('aria-expanded','false');
            const finish = () => {
                if (!drawer.open) return;
                drawer.close();
                restore(focus);
            };
            clearTimeout(closeTimer);
            if (immediate || reduced.matches) finish();
            else closeTimer = setTimeout(finish, 340);
        }
        function openDrawer() {
            if (!mobile() || drawer.open) return;
            if (typeof drawer.showModal !== 'function') {
                // Very old browser: retain the previous header dropdown.
                links.classList.toggle('cn-open');
                toggle.setAttribute('aria-expanded', String(links.classList.contains('cn-open')));
                return;
            }
            markActive();
            navSlot.append(links);
            links.classList.remove('cn-open');
            savedOverflow = document.body.style.overflow;
            document.body.style.overflow = 'hidden';
            overflowLocked = true;
            drawer.showModal();
            toggle.setAttribute('aria-expanded','true');
            closeButton.focus({preventScroll:true});
            requestAnimationFrame(() => requestAnimationFrame(() => {
                if (drawer.open && !closing) drawer.classList.add('cn-drawer--open');
            }));
        }
        toggle.addEventListener('click', () => drawer.open ? closeDrawer() : openDrawer());
        closeButton.addEventListener('click', () => closeDrawer());
        drawer.addEventListener('cancel', event => { event.preventDefault(); closeDrawer(); });
        drawer.addEventListener('close', () => { if (navSlot.contains(links)) restore(false); });
        drawer.addEventListener('click', event => {
            if (event.target !== drawer) return;
            const r = drawer.getBoundingClientRect();
            if (event.clientX < r.left || event.clientX > r.right ||
                event.clientY < r.top || event.clientY > r.bottom) closeDrawer();
        });
        drawer.addEventListener('click', event => {
            const link = event.target.closest('a[href]');
            if (!link || link.getAttribute('href') === '#') return;
            // Close immediately so existing delegated modal handlers can work.
            closeDrawer(true, false);
        });
        document.addEventListener('keydown', event => {
            if (event.key !== 'Escape' || drawer.open) return;
            drops.forEach(button => {
                if (button.getAttribute('aria-expanded') === 'true') { setDrop(button, false); button.focus(); }
            });
        });
        links.addEventListener('click', event => {
            if (!drawer.open && event.target.closest('a[href]')) {
                links.classList.remove('cn-open');
                toggle.setAttribute('aria-expanded', 'false');
                drops.forEach(button => setDrop(button,false));
            }
        });
        function syncMedia() {
            if (!mobile()) { if (drawer.open) closeDrawer(true,false); else restore(false); }
        }
        if (media.addEventListener) media.addEventListener('change',syncMedia);
        else media.addListener(syncMedia);
        const scroll = () => header.classList.toggle('cn-scrolled', window.scrollY > 60);
        window.addEventListener('scroll', scroll, {passive:true});
        window.addEventListener('pageshow', () => { if (drawer.open) closeDrawer(true,false); });
        scroll();
    }
    if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', init);
    else init();
})();
