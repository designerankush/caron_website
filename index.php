<?php
$isHomePage = true;
$ciHomeUpgrade = true;
$loadTurnstile = true;
include 'includes/header.php';
?>
<?php if (empty($ciHomeUpgradeCssLoaded)): ?>
  <link rel="stylesheet" href="/assets/css/home-upgrade.css">
<?php endif; ?>

<!-- Hero Section -->
<?php include 'includes/home-hero.php'; ?>

<!-- Marque -->
<?php include 'includes/home/services-marquee.php'; ?>

<div class="ci-hx">
  <section id="service" class="ci-hx-section ci-hx-expertise ci-hx-expertise-v4" aria-labelledby="ci-hx-services-title">
    <div class="container">
      <div class="ci-hx-heading">
        <div>
          <p class="ci-hx-kicker">Our Expertise</p>
          <h2 id="ci-hx-services-title">From idea to<br><span>digital impact.</span></h2>
        </div>
        <div>
          <p>Strategy, design, engineering and growth — explore our services for every stage of your digital journey.
          </p><a class="ci-hx-link" href="/service">Explore all services <span aria-hidden="true">↗</span></a>
        </div>
      </div>
      <div class="ci-hx-offer-grid ci-hx-icon-grid">
        <a class="ci-hx-offer" href="/saas-development.php">
          <div class="ci-hx-icon-box" aria-hidden="true"><svg class="ci-hx-icon" width="48" height="48"
              viewBox="0 0 48 48" fill="none" stroke="currentColor" stroke-width="1.65" stroke-linecap="round"
              stroke-linejoin="round" focusable="false">
              <path d="M12 33h24a8 8 0 0 0 0-16h-1.5A11 11 0 0 0 13 18a7.5 7.5 0 0 0-1 15Z" />
              <g class="ci-hx-icon-motion ci-hx-icon-lift">
                <path d="M24 34V22m-5 5 5-5 5 5" />
              </g>
            </svg></div>
          <div class="ci-hx-offer-body">
            <h3>SaaS &amp; Software Development</h3>
            <p>Scalable SaaS platforms, enterprise systems and cloud-native applications.</p>
            <span class="ci-hx-offer-action">Explore service <span aria-hidden="true">↗</span></span>
          </div>
        </a>
        <a class="ci-hx-offer" href="/web-development.php">
          <div class="ci-hx-icon-box" aria-hidden="true"><svg class="ci-hx-icon" width="48" height="48"
              viewBox="0 0 48 48" fill="none" stroke="currentColor" stroke-width="1.65" stroke-linecap="round"
              stroke-linejoin="round" focusable="false">
              <rect x="5" y="8" width="38" height="31" rx="5" />
              <path d="M5 17h38m-32-4h1m4 0h1" />
              <g class="ci-hx-icon-motion ci-hx-icon-breathe">
                <path d="m18 23-5 5 5 5m12-10 5 5-5 5m-4-12-4 14" />
              </g>
            </svg></div>
          <div class="ci-hx-offer-body">
            <h3>Web &amp; eCommerce Development</h3>
            <p>High-performance websites, web applications and commerce experiences.</p>
            <span class="ci-hx-offer-action">Explore service <span aria-hidden="true">↗</span></span>
          </div>
        </a>
        <a class="ci-hx-offer"
          href="<?= is_file(__DIR__ . '/shopify-development.php') ? '/shopify-development' : '/web-development.php' ?>">
          <div class="ci-hx-icon-box" aria-hidden="true"><svg class="ci-hx-icon" width="48" height="48"
              viewBox="0 0 48 48" fill="none" stroke="currentColor" stroke-width="1.65" stroke-linecap="round"
              stroke-linejoin="round" focusable="false">
              <path d="M12 16h24l4 24H8l4-24Z" />
              <path d="M18 16v-4a6 6 0 0 1 12 0v4" />
              <g class="ci-hx-icon-motion ci-hx-icon-lift">
                <path d="m19 28 4 4 8-9" />
              </g>
            </svg></div>
          <div class="ci-hx-offer-body">
            <h3>Shopify Development</h3>
            <p>Custom storefronts, Liquid themes, apps and integrations.</p>
            <span class="ci-hx-offer-action">Explore service <span aria-hidden="true">↗</span></span>
          </div>
        </a>
        <a class="ci-hx-offer" href="/mobile-development.php">
          <div class="ci-hx-icon-box" aria-hidden="true"><svg class="ci-hx-icon" width="48" height="48"
              viewBox="0 0 48 48" fill="none" stroke="currentColor" stroke-width="1.65" stroke-linecap="round"
              stroke-linejoin="round" focusable="false">
              <rect x="13" y="5" width="22" height="38" rx="5" />
              <path d="M21 9h6m-5 30h4" />
              <g class="ci-hx-icon-motion ci-hx-icon-breathe">
                <rect x="18" y="18" width="12" height="10" rx="2" />
                <path d="m21 23 2 2 4-4" />
              </g>
            </svg></div>
          <div class="ci-hx-offer-body">
            <h3>Mobile App Development</h3>
            <p>Native and cross-platform apps for iOS and Android.</p>
            <span class="ci-hx-offer-action">Explore service <span aria-hidden="true">↗</span></span>
          </div>
        </a>
        <a class="ci-hx-offer" href="/ui-ux-design.php">
          <div class="ci-hx-icon-box" aria-hidden="true"><svg class="ci-hx-icon" width="48" height="48"
              viewBox="0 0 48 48" fill="none" stroke="currentColor" stroke-width="1.65" stroke-linecap="round"
              stroke-linejoin="round" focusable="false">
              <rect x="5" y="7" width="38" height="34" rx="4" />
              <path d="M5 15h38M11 21v13m5-13h12m-12 6h8m-8 7h8" />
              <g class="ci-hx-icon-motion ci-hx-icon-cursor">
                <path d="m29 24 10 7-5 1-2 5-3-13Z" />
              </g>
            </svg></div>
          <div class="ci-hx-offer-body">
            <h3>UI/UX Design</h3>
            <p>Research, intuitive interfaces and design systems.</p>
            <span class="ci-hx-offer-action">Explore service <span aria-hidden="true">↗</span></span>
          </div>
        </a>
        <a class="ci-hx-offer" href="/ai-dapps-development.php">
          <div class="ci-hx-icon-box" aria-hidden="true"><svg class="ci-hx-icon" width="48" height="48"
              viewBox="0 0 48 48" fill="none" stroke="currentColor" stroke-width="1.65" stroke-linecap="round"
              stroke-linejoin="round" focusable="false">
              <rect x="10" y="10" width="28" height="28" rx="7" />
              <path d="M17 5v5m7-5v5m7-5v5M17 38v5m7-5v5m7-5v5M5 17h5m-5 7h5m-5 7h5m28-14h5m-5 7h5m-5 7h5" />
              <g class="ci-hx-icon-motion ci-hx-icon-breathe">
                <circle cx="24" cy="24" r="6" />
                <path d="M24 16v3m0 10v3m-8-8h3m10 0h3" />
              </g>
            </svg></div>
          <div class="ci-hx-offer-body">
            <h3>AI &amp; DApps Development</h3>
            <p>Intelligent workflows, AI applications and decentralized products.</p>
            <span class="ci-hx-offer-action">Explore service <span aria-hidden="true">↗</span></span>
          </div>
        </a>
        <a class="ci-hx-offer" href="/automation-integrations.php">
          <div class="ci-hx-icon-box" aria-hidden="true"><svg class="ci-hx-icon" width="48" height="48"
              viewBox="0 0 48 48" fill="none" stroke="currentColor" stroke-width="1.65" stroke-linecap="round"
              stroke-linejoin="round" focusable="false">
              <rect x="5" y="6" width="13" height="12" rx="3" />
              <rect x="30" y="30" width="13" height="12" rx="3" />
              <path d="M11.5 18v12a6 6 0 0 0 6 6H30M18 12h12a6 6 0 0 1 6 6v6" />
              <g class="ci-hx-icon-motion ci-hx-icon-cursor">
                <path d="m32 20 4 4 4-4M26 32l4 4-4 4" />
              </g>
            </svg></div>
          <div class="ci-hx-offer-body">
            <h3>Automation &amp; Integrations</h3>
            <p>Connect business tools and simplify repetitive operations.</p>
            <span class="ci-hx-offer-action">Explore service <span aria-hidden="true">↗</span></span>
          </div>
        </a>
        <a class="ci-hx-offer" href="/blockchain-development.php">
          <div class="ci-hx-icon-box" aria-hidden="true"><svg class="ci-hx-icon" width="48" height="48"
              viewBox="0 0 48 48" fill="none" stroke="currentColor" stroke-width="1.65" stroke-linecap="round"
              stroke-linejoin="round" focusable="false">
              <path d="m24 5 9 5v10l-9 5-9-5V10l9-5Zm-13 18 9 5v10l-9 5-9-5V28l9-5Zm26 0 9 5v10l-9 5-9-5V28l9-5Z" />
              <g class="ci-hx-icon-motion ci-hx-icon-breathe">
                <path d="M24 25v8m-4 0h8" />
              </g>
            </svg></div>
          <div class="ci-hx-offer-body">
            <h3>Blockchain Development</h3>
            <p>Smart contracts, Web3 platforms and distributed systems.</p>
            <span class="ci-hx-offer-action">Explore service <span aria-hidden="true">↗</span></span>
          </div>
        </a>
        <a class="ci-hx-offer" href="/game-development.php">
          <div class="ci-hx-icon-box" aria-hidden="true"><svg class="ci-hx-icon" width="48" height="48"
              viewBox="0 0 48 48" fill="none" stroke="currentColor" stroke-width="1.65" stroke-linecap="round"
              stroke-linejoin="round" focusable="false">
              <path d="M15 14h18c4 0 6 3 7 7l4 13a5 5 0 0 1-9 4l-5-7H18l-5 7a5 5 0 0 1-9-4l4-13c1-4 3-7 7-7Z" />
              <path d="M14 20v10m-5-5h10" />
              <g class="ci-hx-icon-motion ci-hx-icon-breathe">
                <circle cx="31" cy="23" r="1.6" />
                <circle cx="36" cy="28" r="1.6" />
              </g>
            </svg></div>
          <div class="ci-hx-offer-body">
            <h3>Game Development</h3>
            <p>Immersive 2D and 3D games across platforms.</p>
            <span class="ci-hx-offer-action">Explore service <span aria-hidden="true">↗</span></span>
          </div>
        </a>
        <a class="ci-hx-offer" href="/ar-vr-development.php">
          <div class="ci-hx-icon-box" aria-hidden="true"><svg class="ci-hx-icon" width="48" height="48"
              viewBox="0 0 48 48" fill="none" stroke="currentColor" stroke-width="1.65" stroke-linecap="round"
              stroke-linejoin="round" focusable="false">
              <path d="M9 14h30a5 5 0 0 1 5 5v11a5 5 0 0 1-5 5h-8l-7-6-7 6H9a5 5 0 0 1-5-5V19a5 5 0 0 1 5-5Z" />
              <path d="M4 23H1m43 0h3" />
              <g class="ci-hx-icon-motion ci-hx-icon-breathe">
                <circle cx="15" cy="24" r="4" />
                <circle cx="33" cy="24" r="4" />
              </g>
            </svg></div>
          <div class="ci-hx-offer-body">
            <h3>AR/VR Development</h3>
            <p>Interactive augmented and virtual reality experiences.</p>
            <span class="ci-hx-offer-action">Explore service <span aria-hidden="true">↗</span></span>
          </div>
        </a>
        <a class="ci-hx-offer" href="/3d-design-animation.php">
          <div class="ci-hx-icon-box" aria-hidden="true"><svg class="ci-hx-icon" width="48" height="48"
              viewBox="0 0 48 48" fill="none" stroke="currentColor" stroke-width="1.65" stroke-linecap="round"
              stroke-linejoin="round" focusable="false">
              <path d="m24 5 16 9v20l-16 9-16-9V14L24 5Zm0 19 16-10M24 24 8 14m16 10v19" />
              <g class="ci-hx-icon-motion ci-hx-icon-orbit">
                <path d="m17 10 16 9v8" />
              </g>
            </svg></div>
          <div class="ci-hx-offer-body">
            <h3>3D Design &amp; Animation</h3>
            <p>Product visualization, modeling and motion.</p>
            <span class="ci-hx-offer-action">Explore service <span aria-hidden="true">↗</span></span>
          </div>
        </a>
        <a class="ci-hx-offer" href="/digital-marketing.php">
          <div class="ci-hx-icon-box" aria-hidden="true"><svg class="ci-hx-icon" width="48" height="48"
              viewBox="0 0 48 48" fill="none" stroke="currentColor" stroke-width="1.65" stroke-linecap="round"
              stroke-linejoin="round" focusable="false">
              <path d="M7 7v34h35" />
              <path d="M13 33v-5m9 5V23m9 10V17m9 16V11" />
              <g class="ci-hx-icon-motion ci-hx-icon-cursor">
                <path d="m12 22 10-6 9-5 9-5m-7 0h7v7" />
              </g>
            </svg></div>
          <div class="ci-hx-offer-body">
            <h3>Digital Marketing</h3>
            <p>Search visibility, campaigns and digital growth.</p>
            <span class="ci-hx-offer-action">Explore service <span aria-hidden="true">↗</span></span>
          </div>
        </a>
      </div>
    </div>
  </section>

  <section class="ci-hx-section ci-hx-recent" id="recent-projects" aria-labelledby="ci-hx-recent-title">
    <div class="container">
      <div class="ci-hx-heading">
        <div>
          <p class="ci-hx-kicker">Selected work</p>
          <h2 id="ci-hx-recent-title">Recently completed<br><span>projects.</span></h2>
        </div>
        <div>
          <p>Explore our work across commerce, health, sports and mobile technology.</p><a class="ci-hx-link"
            href="/portfolio">View all projects <span aria-hidden="true">↗</span></a>
        </div>
      </div>
      <div class="ci-hx-projects">
        <article class="ci-hx-project"><a href="/portfolio-project?slug=next-gen">
            <div class="ci-hx-project-photo"><img src="/assets/img/portfolio-v2/next-gen.webp" alt="Next Gen"
                width="1000" height="608" loading="lazy" decoding="async" fetchpriority="low"></div>
            <div class="ci-hx-project-copy"><span class="ci-hx-category">Sports technology</span>
              <h3>Next Gen<span class="ci-hx-arrow" aria-hidden="true">↗</span></h3>
              <p>Football development and player connections.</p>
            </div>
          </a>
        </article>

        <article class="ci-hx-project"><a href="/portfolio-project?slug=plumeo">
            <div class="ci-hx-project-photo"><img src="/assets/img/portfolio-v2/plumeo.webp" alt="Plumeo" width="1000"
                height="608" loading="lazy" decoding="async" fetchpriority="low"></div>
            <div class="ci-hx-project-copy"><span class="ci-hx-category">Shopify · Education</span>
              <h3>Plumeo<span class="ci-hx-arrow" aria-hidden="true">↗</span></h3>
              <p>A commerce experience for children’s writing improvement.</p>
            </div>
          </a>
        </article>

        <article class="ci-hx-project"><a href="/portfolio-project?slug=inside-injury">
            <div class="ci-hx-project-photo"><img src="/assets/img/portfolio-v2/inside-injury.webp" alt="Inside Injury"
                width="1000" height="608" loading="lazy" decoding="async" fetchpriority="low"></div>
            <div class="ci-hx-project-copy"><span class="ci-hx-category">Health technology</span>
              <h3>Inside Injury<span class="ci-hx-arrow" aria-hidden="true">↗</span></h3>
              <p>Athlete injury analysis and recovery insights.</p>
            </div>
          </a>
        </article>

        <article class="ci-hx-project"><a href="/portfolio-project?slug=cribbage">
            <div class="ci-hx-project-photo"><img src="/assets/img/portfolio-v2/cribbage.webp" alt="Cribbage"
                width="1000" height="608" loading="lazy" decoding="async" fetchpriority="low"></div>
            <div class="ci-hx-project-copy"><span class="ci-hx-category">Mobile app</span>
              <h3>Cribbage<span class="ci-hx-arrow" aria-hidden="true">↗</span></h3>
              <p>A digital scoring experience for traditional Cribbage.</p>
            </div>
          </a>
        </article>

        <article class="ci-hx-project"><a href="/portfolio-project?slug=mazakins-kids-learning-app">
            <div class="ci-hx-project-photo"><img src="/assets/img/portfolio-v2/mazakins-kids-learning-app.webp"
                alt="Mazakins" width="1000" height="608" loading="lazy" decoding="async" fetchpriority="low"></div>
            <div class="ci-hx-project-copy"><span class="ci-hx-category">Learning app</span>
              <h3>Mazakins<span class="ci-hx-arrow" aria-hidden="true">↗</span></h3>
              <p>Interactive learning experiences designed for children.</p>
            </div>
          </a>
        </article>

        <article class="ci-hx-project"><a href="/portfolio-project?slug=level-up-mobile-app">
            <div class="ci-hx-project-photo"><img src="/assets/img/portfolio-v2/level-up-mobile-app.webp" alt="Level Up"
                width="1000" height="608" loading="lazy" decoding="async" fetchpriority="low"></div>
            <div class="ci-hx-project-copy"><span class="ci-hx-category">Mobile app</span>
              <h3>Level Up<span class="ci-hx-arrow" aria-hidden="true">↗</span></h3>
              <p>Connecting people with home maintenance professionals.</p>
            </div>
          </a>
        </article>

      </div>
    </div>
  </section>
</div>

<div class="ci-hx ci-hx-portfolio-stack-wrap">
  <section class="ci-hx-section ci-hx-featured ci-hx-featured-v2" id="featured-portfolio"
    aria-labelledby="ci-hx-featured-title">
    <div class="container">
      <div class="ci-hx-heading">
        <div>
          <p class="ci-hx-kicker">Case studies</p>
          <h2 id="ci-hx-featured-title">Our top rated<br><span>portfolio.</span></h2>
        </div>
        <div>
          <p>Explore the digital experiences behind our selected work — from financial platforms to education and
            fundraising.</p><a class="ci-hx-link" href="/portfolio">Explore all projects <span
              aria-hidden="true">↗</span></a>
        </div>
      </div>
      <div class="ci-hx-story-list ci-hx-sticky-stack">
        <article class="ci-hx-story">
          <a class="ci-hx-story-link" href="/portfolio-project?slug=funding-donation-platform-for-kids">
            <div class="ci-hx-story-visual"><img src="/assets/img/portfolio-v2/funding-donation-platform-for-kids.webp"
                alt="Mini Heart" width="1000" height="608" loading="lazy" decoding="async" fetchpriority="low"></div>
            <div class="ci-hx-story-content">
              <p class="ci-hx-story-type">Web application</p>
              <h3>Mini Heart</h3>
              <p class="ci-hx-story-headline">Making giving easier.</p>
              <p class="ci-hx-story-desc">A dedicated digital experience built around children’s fundraising and
                donations.</p>
              <span class="ci-hx-story-action">View project <span aria-hidden="true">↗</span></span>
            </div>
          </a>
        </article>
        <article class="ci-hx-story">
          <a class="ci-hx-story-link" href="/portfolio-project?slug=big-billion-exchange">
            <div class="ci-hx-story-visual"><img src="/assets/img/portfolio-v2/big-billion-exchange.webp"
                alt="Big Billion Exchange" width="1000" height="608" loading="lazy" decoding="async"
                fetchpriority="low"></div>
            <div class="ci-hx-story-content">
              <p class="ci-hx-story-type">Blockchain</p>
              <h3>Big Billion Exchange</h3>
              <p class="ci-hx-story-headline">Trade with clarity.</p>
              <p class="ci-hx-story-desc">A digital asset exchange interface focused on presenting the trading
                experience.</p>
              <span class="ci-hx-story-action">View project <span aria-hidden="true">↗</span></span>
            </div>
          </a>
        </article>
        <article class="ci-hx-story">
          <a class="ci-hx-story-link" href="/portfolio-project?slug=quiz-app">
            <div class="ci-hx-story-visual"><img src="/assets/img/portfolio-v2/quiz-app.webp" alt="Quiz App"
                width="1000" height="597" loading="lazy" decoding="async" fetchpriority="low"></div>
            <div class="ci-hx-story-content">
              <p class="ci-hx-story-type">iOS &amp; Android</p>
              <h3>Quiz App</h3>
              <p class="ci-hx-story-headline">Learning on the move.</p>
              <p class="ci-hx-story-desc">A quiz and assessment experience designed for mobile learning.</p>
              <span class="ci-hx-story-action">View project <span aria-hidden="true">↗</span></span>
            </div>
          </a>
        </article>
      </div>
    </div>
  </section>
</div>

<!-- Moving Text -->
<div class="cs-moving_text_wrap cs-bold cs-primary_font">
  <div class="cs-moving_text_in">
    <div class="cs-moving_text">Our reputed world wide partners</div>
    <div class="cs-moving_text">Our reputed world wide partners</div>
  </div>
</div>

<!-- Start Partner Logo -->
<!-- <div class="container">
    <div class="cs-partner_logo_wrap">
      <div class="cs-partner_logo">
        <img src="assets/img/partner_1.svg" alt="Partner" width="125" height="95">
      </div>
      <div class="cs-partner_logo">
        <img src="assets/img/partner_2.svg" alt="Partner" width="125" height="95">
      </div>
      <div class="cs-partner_logo">
        <img src="assets/img/partner_3.svg" alt="Partner" width="125" height="95">
      </div>
      <div class="cs-partner_logo">
        <img src="assets/img/partner_4.svg" alt="Partner" width="125" height="95">
      </div>
      <div class="cs-partner_logo">
        <img src="assets/img/partner_5.svg" alt="Partner" width="125" height="95">
      </div>
    </div>
  </div> -->
<!-- End Partner Logo -->

<!-- Reviews -->
<?php include 'includes/home/client-reviews.php'; ?>

<script>
  (() => {
    const cards = document.querySelectorAll(".ci-hx-icon-grid .ci-hx-offer");
    if (!cards.length || !("IntersectionObserver" in window) ||
      window.matchMedia("(prefers-reduced-motion: reduce)").matches) return;
    const observer = new IntersectionObserver(entries => {
      entries.forEach(({ target, isIntersecting }) => {
        if (!isIntersecting) return;
        observer.unobserve(target);
        const glyph = target.querySelector(".ci-hx-icon-motion");
        if (!glyph) return;
        glyph.addEventListener("animationend", () => target.classList.remove("is-icon-visible"), { once: true });
        target.classList.add("is-icon-visible");
        window.setTimeout(() => target.classList.remove("is-icon-visible"), 3600);
      });
    }, { threshold: .2 });
    cards.forEach(card => observer.observe(card));
  })();
</script>

<?php include 'includes/footer.php'; ?>