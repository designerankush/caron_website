document.addEventListener('DOMContentLoaded', function () {

    const nav = document.querySelector('.ci-mobile-nav');

    if (!nav) return;

    const links = Array.from(
        nav.querySelectorAll('.ci-mobile-nav__link')
    );

    function normalizePath(path) {

        path = path.toLowerCase()
            .replace(/\/+$/, '')
            .replace(/\.php$/, '');

        if (path === '/index' || path === '') {
            return '/';
        }

        return path;
    }

    function setActive(index) {

        links.forEach(link => {
            link.classList.remove('active');
            link.removeAttribute('aria-current');
        });

        if (index < 0 || index >= links.length) {
            nav.dataset.active = '';
            return;
        }

        const activeLink = links[index];

        activeLink.classList.add('active');
        activeLink.setAttribute('aria-current', 'page');

        nav.dataset.active = activeLink.dataset.ciNavKey;

        const position = ((index + 0.5) / links.length) * 100;

        nav.style.setProperty(
            '--ci-mobile-x',
            position + '%'
        );
    }

    function detectActivePage() {

        const currentPath = normalizePath(
            window.location.pathname
        );

        const activeIndex = links.findIndex(link => {

            const url = new URL(
                link.href,
                window.location.href
            );

            return (
                url.origin === window.location.origin &&
                normalizePath(url.pathname) === currentPath
            );

        });

        setActive(activeIndex);
    }

    links.forEach((link, index) => {

        link.addEventListener('click', function () {
            setActive(index);
        });

    });

    detectActivePage();

    window.addEventListener('pageshow', detectActivePage);
    window.addEventListener('popstate', detectActivePage);

    requestAnimationFrame(() => {
        requestAnimationFrame(() => {
            nav.classList.add('is-ready');
        });
    });

});