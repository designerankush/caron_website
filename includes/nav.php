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
        <a href="index.php">Home</a>
      </li> 

      <li class="cs-has_dropdown <?= in_array($currentPage, $servicePages) ? 'active' : '' ?>">
        <div class="cn-parent">
          <a href="service.php">Services</a>
          <button type="button" class="cn-drop-toggle" aria-label="Toggle services submenu" aria-expanded="false" aria-controls="cn-services">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="m6 9 6 6 6-6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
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
        <a href="about.php">About</a>
      </li>
      <li class="<?= $currentPage === 'portfolio.php' ? 'active' : '' ?>">
        <a href="portfolio.php">Work</a>
      </li>
      <!-- <li><a href="/index.php#testi">Reviews</a></li> -->
      <!-- <li><a href="/index.php#process">Process</a></li> -->
      <li class="<?= $currentPage === 'blog.php' ? 'active' : '' ?>">
        <a href="blog.php">Blog</a>
      </li>

      <!-- <li class="<?= $currentPage === 'careers.php' ? 'active' : '' ?>">
        <a href="careers.php">Careers</a>
      </li> -->

      <li class="<?= $currentPage === 'faq.php' ? 'active' : '' ?>">
        <a href="faq.php">FAQ</a>
      </li>
      <li class="<?= $currentPage === 'contacts.php' ? 'active' : '' ?>">
        <a href="contacts.php">Contact</a>
      </li>
      <li class="<?= $currentPage === 'start-a-project.php' ? 'active' : '' ?>">
        <a href="start-a-project.php">Start a Project</a>
      </li>
    </ul>

    <div class="cn-right">
      <span class="cn-status"><i></i>Taking Projects</span>
      <a class="cn-quote" href="#contact">Get a Quote →</a>
      <button class="cn-toggle" type="button" aria-label="Toggle navigation" aria-expanded="false" aria-controls="cn-links">
        <span></span><span></span><span></span>
      </button>
    </div>

  </nav>
</header>