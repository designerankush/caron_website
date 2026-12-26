<nav class="ci-mobile-nav" aria-label="Mobile navigation" data-active="">
    <div class="ci-mobile-nav__bar" aria-hidden="true"></div>
    <div class="ci-mobile-nav__bubble" aria-hidden="true"></div>

    <ul class="ci-mobile-nav__items">
        <li class="<?= $currentPage === 'index.php' ? 'active' : '' ?>">
            <a class="ci-mobile-nav__link" data-ci-nav-key="home" href="index.php">
                <span class="ci-mobile-nav__icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"
                        stroke-linejoin="round" aria-hidden="true">
                        <path d="m3 10 9-7 9 7v9a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z" />
                        <path d="M9 21v-6a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v6" />
                    </svg>
                </span>
                <span class="ci-mobile-nav__label">Home</span>
            </a>
        </li>
        <li>
           <a class="ci-mobile-nav__link" data-ci-nav-key="project" href="start-a-project.php">
                <span class="ci-mobile-nav__icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"
                        stroke-linejoin="round" aria-hidden="true">
                        <path d="m12 15-3-3a22 22 0 0 1 2-4c2.4-3.8 6.7-6 11-6 0 4.3-2.2 8.6-6 11a22 22 0 0 1-4 2z" />
                        <path d="M9 12H4l2-4h5M12 15v5l4-2v-5M7 17c-2.5.4-4 2-4 4 2 0 3.6-1.5 4-4z" />
                        <circle cx="16" cy="8" r="2" />
                    </svg>
                </span>
                <span class="ci-mobile-nav__label">Start a Project</span>
            </a>
        </li>
        <li>
            <a class="ci-mobile-nav__link" data-ci-nav-key="portfolio" href="portfolio.php">
                <span class="ci-mobile-nav__icon">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"
                        stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <rect x="3" y="7" width="18" height="14" rx="2" />
                        <path d="M8 7V5a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2" />
                        <path d="M3 13h18" />
                        <rect x="10" y="11" width="4" height="4" rx="1" />
                    </svg>
                </span>
                <span class="ci-mobile-nav__label">Portfolio</span>
            </a>
        </li>
        <li>
            <a class="ci-mobile-nav__link" data-ci-nav-key="contact" href="contacts.php">
                <span class="ci-mobile-nav__icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"
                        stroke-linejoin="round" aria-hidden="true">
                        <path
                            d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.13.96.36 1.9.69 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.91.33 1.85.56 2.81.69A2 2 0 0 1 22 16.92z" />
                    </svg>
                </span>
                <span class="ci-mobile-nav__label">Contact</span>
            </a>
        </li>

    </ul>
</nav>
<div class="ci-mobile-nav__spacer" aria-hidden="true"></div>