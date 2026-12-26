<?php
// Detect current page
$currentPage = basename($_SERVER['PHP_SELF']);

// All service-related pages
$servicePages = [
  'service.php',
  'saas-development.php',
  'web-development.php',
  'mobile-development.php',
  'ui-ux-design.php',
  'game-development.php',
  'automation-integrations.php',
  'ar-vr-development.php',
  'ai-dapps-development.php',
  'blockchain-development.php',
  'digital-marketing.php',
];
?>

<header class="cn-header" id="cn-header">
    <nav class="cn-nav" aria-label="Main navigation">
        <a class="cs-site_branding" href="index.php">
            <img src="assets/img/logo.svg" alt="Caron Infotech" width="150" height="50">
        </a>
        <ul class="cn-links" id="cn-links">
            <li class="<?= $currentPage === 'index.php' ? 'active' : '' ?>">
                <a href="index.php">
                    <span class="cn-drawer__nav-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"
                            aria-hidden="true">
                            <path d="m3 10 9-7 9 7v9a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2zM9 21v-7h6v7"></path>
                        </svg></span>
                    Home
                </a>
            </li>

            <li class="cs-has_dropdown <?= in_array($currentPage, $servicePages) ? 'active' : '' ?>">
                <div class="cn-parent">
                    <a href="service.php">
                        <span class="cn-drawer__nav-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none"
                                stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"
                                aria-hidden="true">
                                <rect x="3" y="3" width="7" height="7" rx="2"></rect>
                                <rect x="14" y="3" width="7" height="7" rx="2"></rect>
                                <rect x="3" y="14" width="7" height="7" rx="2"></rect>
                                <rect x="14" y="14" width="7" height="7" rx="2"></rect>
                            </svg></span>
                        Services
                    </a>
                    <button type="button" class="cn-drop-toggle" aria-label="Toggle services submenu"
                        aria-expanded="false" aria-controls="cn-services">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                            <path d="m6 9 6 6 6-6" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round" />
                        </svg>
                    </button>
                </div>
                <ul class="cn-submenu" id="cn-services" hidden>
                    <li class="<?= $currentPage === 'saas-development.php' ? 'active' : '' ?>">
                        <a href="saas-development.php">SaaS Development</a>
                    </li>
                    <li class="<?= $currentPage === 'web-development.php' ? 'active' : '' ?>">
                        <a href="web-development.php">Web Development</a>
                    </li>
                    <li class="<?= $currentPage === 'mobile-development.php' ? 'active' : '' ?>">
                        <a href="mobile-development.php">Mobile App Development</a>
                    </li>
                    <li class="<?= $currentPage === 'ui-ux-design.php' ? 'active' : '' ?>">
                        <a href="ui-ux-design.php">UI / UX Design</a>
                    </li>
                    <li class="<?= $currentPage === 'game-development.php' ? 'active' : '' ?>">
                        <a href="game-development.php">Game Development</a>
                    </li>
                    <li class="<?= $currentPage === 'automation-integrations.php' ? 'active' : '' ?>">
                        <a href="automation-integrations.php">Automation & Integrations</a>
                    </li>
                    <li class="<?= $currentPage === 'ar-vr-development.php' ? 'active' : '' ?>">
                        <a href="ar-vr-development.php">AR VR Development</a>
                    </li>
                    <li class="<?= $currentPage === 'ai-dapps-development.php' ? 'active' : '' ?>">
                        <a href="ai-dapps-development.php">AI DAPPS Development</a>
                    </li>
                    <li class="<?= $currentPage === 'blockchain-development.php' ? 'active' : '' ?>">
                        <a href="blockchain-development.php">Blockchain Development</a>
                    </li>
                    <li class="<?= $currentPage === '3d-design-animation.php' ? 'active' : '' ?>">
                        <a href="3d-design-animation.php">3D Design and Animation</a>
                    </li>
                    <li class="<?= $currentPage === 'digital-marketing.php' ? 'active' : '' ?>">
                        <a href="digital-marketing.php">Digital Marketing</a>
                    </li>
                </ul>
            </li>
            <li class="<?= $currentPage === 'about.php' ? 'active' : '' ?>">
                <a href="about.php">
                    <span class="cn-drawer__nav-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"
                            aria-hidden="true">
                            <circle cx="12" cy="12" r="9"></circle>
                            <path d="M12 11v5M12 8h.01"></path>
                        </svg></span>
                    About
                </a>
            </li>
            <li class="<?= $currentPage === 'portfolio.php' ? 'active' : '' ?>">
                <a href="portfolio.php">
                    <span class="cn-drawer__nav-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"
                            aria-hidden="true">
                            <rect x="3" y="7" width="18" height="14" rx="2"></rect>
                            <path d="M8 7V5a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2M3 13h18"></path>
                        </svg></span>
                    Work
                </a>
            </li>
            <!-- <li><a href="/index.php#testi">Reviews</a></li> -->
            <!-- <li><a href="/index.php#process">Process</a></li> -->
            <!-- <li class="<?= $currentPage === 'blog.php' ? 'active' : '' ?>">
        <a href="blog.php">
          <span class="cn-drawer__nav-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="4" y="3" width="16" height="18" rx="2"></rect><path d="M8 8h8M8 12h8M8 16h4"></path></svg></span>
          Blog
        </a>
      </li> -->

      <!-- <li class="<?= $currentPage === 'careers.php' ? 'active' : '' ?>">
        <a href="careers.php">Careers</a>
      </li> -->

            <li class="<?= $currentPage === 'faq.php' ? 'active' : '' ?>">
                <a href="faq.php">
                    <span class="cn-drawer__nav-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"
                            aria-hidden="true">
                            <circle cx="12" cy="12" r="9"></circle>
                            <path d="M9.1 9a3 3 0 0 1 5.8 1c0 2-3 2-3 4M12 17h.01"></path>
                        </svg></span>
                    FAQ
                </a>
            </li>
            <li class="<?= $currentPage === 'contacts.php' ? 'active' : '' ?>">
                <a href="contacts.php">
                    <span class="cn-drawer__nav-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"
                            aria-hidden="true">
                            <rect x="3" y="5" width="18" height="14" rx="2"></rect>
                            <path d="m3 7 9 6 9-6"></path>
                        </svg></span>
                    Contact
                </a>
            </li>
            <li class="<?= $currentPage === 'start-a-project.php' ? 'active' : '' ?>">
                <a href="start-a-project.php">
                    <span class="cn-drawer__nav-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"
                            aria-hidden="true">
                            <path
                                d="m12 15-3-3a22 22 0 0 1 2-4c2.4-3.8 6.7-6 11-6 0 4.3-2.2 8.6-6 11a22 22 0 0 1-4 2zM9 12H4l2-4h5M12 15v5l4-2v-5M7 17c-2.5.4-4 2-4 4 2 0 3.6-1.5 4-4z">
                            </path>
                            <circle cx="16" cy="8" r="2"></circle>
                        </svg></span>
                    Start a Project
                </a>
            </li>
        </ul>

        <div class="cn-right">
            <span class="cn-status"><i></i>Taking Projects</span>
            <a class="cn-quote" href="#contact">Get a Quote →</a>
            <button class="cn-toggle" type="button" aria-label="Toggle navigation" aria-expanded="false"
                aria-controls="cn-links">
                <span></span><span></span><span></span>
            </button>
        </div>

    </nav>
</header>