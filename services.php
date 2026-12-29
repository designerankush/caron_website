<?php
$loadTurnstile = true;
include 'includes/header.php';
?>

<link rel="stylesheet" href="/assets/css/service-overview.css">

<main class="ci-service">
  <section class="ci-service__hero" aria-labelledby="ci-service-title">
    <div class="container ci-service__hero-grid">
      <div>
        <nav class="bread__crumb" aria-label="Breadcrumb">
          <a href="/">Home</a><span aria-hidden="true">/</span><span aria-current="page">Services</span>
        </nav>
        <p class="ci-service__eyebrow">Digital product &amp; software engineering</p>
        <h1 id="ci-service-title">Technology that<br>moves your <span>business forward.</span></h1>
        <p class="ci-service__lead">We combine product strategy, thoughtful design and modern engineering to build
          digital solutions that solve real problems — from an ambitious idea to an evolving enterprise system.</p>
        <div class="ci-service__actions">
          <a class="ci-service__button" href="#ci-service-catalog">Explore our services <span
              aria-hidden="true">↓</span></a>
          <a class="ci-service__link" href="/start-a-project">Discuss your project <span aria-hidden="true">↗</span></a>
        </div>
      </div>
      <div class="ci-service__hero-visual">
        <img src="/assets/img/service-overview/hero.webp" width="1120" height="750"
          alt="Software interfaces across desktop, tablet and mobile devices" fetchpriority="high">
        <div class="ci-service__hero-overlay">
          <span>From concept to scale</span>
          <div class="ci-service__hero-flow">
            <span>Strategy</span><i aria-hidden="true">→</i><span>Design</span><i
              aria-hidden="true">→</i><span>Engineering</span>
          </div>
        </div>
      </div>
    </div>
  </section>

  <section class="ci-service__section container" id="ci-service-catalog" aria-labelledby="ci-service-catalog-title">
    <div class="ci-service__section-head">
      <div>
        <p class="ci-service__eyebrow">Our capabilities</p>
        <h2 id="ci-service-catalog-title">Everything you need<br>to <span>build what's next.</span></h2>
      </div>
      <p>Choose a capability to explore how we can help, what you can build, and the service that best fits your next
        project.</p>
    </div>
    <div class="ci-service__filters" data-ci-service-filters hidden>
      <div class="ci-service__filter-buttons" role="group" aria-label="Filter services">
        <button type="button" data-ci-filter="all" aria-pressed="true">All services</button>
        <button type="button" data-ci-filter="product" aria-pressed="false">Product engineering</button>
        <button type="button" data-ci-filter="intelligence" aria-pressed="false">AI &amp; automation</button>
        <button type="button" data-ci-filter="design" aria-pressed="false">Design &amp; immersive</button>
        <button type="button" data-ci-filter="growth" aria-pressed="false">Growth</button>
      </div>
      <p data-ci-service-count role="status" aria-live="polite">11 services</p>
    </div>
    <div class="ci-service__explorer" data-ci-explorer>
      <div class="ci-service__picker" data-ci-picker hidden>
        <div class="ci-service__picker-head">
          <h3>Choose a service</h3><span data-ci-picker-count>11 services</span>
        </div>
        <div class="ci-service__picker-list" data-ci-picker-list role="group" aria-label="Choose a service">
          <button type="button" class="ci-service__picker-item" data-ci-service-pick="0" data-ci-pick-category="product"
            aria-pressed="false" aria-controls="ci-service-panel-0"><span>SaaS &amp; product development</span><span
              class="ci-service__picker-arrow" aria-hidden="true">→</span></button>
          <button type="button" class="ci-service__picker-item" data-ci-service-pick="1" data-ci-pick-category="product"
            aria-pressed="false" aria-controls="ci-service-panel-1"><span>Web development</span><span
              class="ci-service__picker-arrow" aria-hidden="true">→</span></button>
          <button type="button" class="ci-service__picker-item" data-ci-service-pick="2" data-ci-pick-category="product"
            aria-pressed="false" aria-controls="ci-service-panel-2"><span>Mobile app development</span><span
              class="ci-service__picker-arrow" aria-hidden="true">→</span></button>
          <button type="button" class="ci-service__picker-item" data-ci-service-pick="3"
            data-ci-pick-category="intelligence" aria-pressed="false" aria-controls="ci-service-panel-3"><span>AI &amp;
              intelligent applications</span><span class="ci-service__picker-arrow" aria-hidden="true">→</span></button>
          <button type="button" class="ci-service__picker-item" data-ci-service-pick="4"
            data-ci-pick-category="intelligence" aria-pressed="false"
            aria-controls="ci-service-panel-4"><span>Automation &amp; integrations</span><span
              class="ci-service__picker-arrow" aria-hidden="true">→</span></button>
          <button type="button" class="ci-service__picker-item" data-ci-service-pick="5" data-ci-pick-category="design"
            aria-pressed="false" aria-controls="ci-service-panel-5"><span>UI/UX design</span><span
              class="ci-service__picker-arrow" aria-hidden="true">→</span></button>
          <button type="button" class="ci-service__picker-item" data-ci-service-pick="6" data-ci-pick-category="product"
            aria-pressed="false" aria-controls="ci-service-panel-6"><span>Blockchain development</span><span
              class="ci-service__picker-arrow" aria-hidden="true">→</span></button>
          <button type="button" class="ci-service__picker-item" data-ci-service-pick="7" data-ci-pick-category="design"
            aria-pressed="false" aria-controls="ci-service-panel-7"><span>Game development</span><span
              class="ci-service__picker-arrow" aria-hidden="true">→</span></button>
          <button type="button" class="ci-service__picker-item" data-ci-service-pick="8" data-ci-pick-category="design"
            aria-pressed="false" aria-controls="ci-service-panel-8"><span>AR/VR development</span><span
              class="ci-service__picker-arrow" aria-hidden="true">→</span></button>
          <button type="button" class="ci-service__picker-item" data-ci-service-pick="9" data-ci-pick-category="design"
            aria-pressed="false" aria-controls="ci-service-panel-9"><span>3D design &amp; animation</span><span
              class="ci-service__picker-arrow" aria-hidden="true">→</span></button>
          <button type="button" class="ci-service__picker-item" data-ci-service-pick="10" data-ci-pick-category="growth"
            aria-pressed="false" aria-controls="ci-service-panel-10"><span>Digital marketing</span><span
              class="ci-service__picker-arrow" aria-hidden="true">→</span></button>
        </div>
        <a class="ci-service__picker-help" href="/start-a-project">Need help choosing? <span
            aria-hidden="true">↗</span></a>
      </div>
      <div class="ci-service__grid" data-ci-service-panels>
        <article id="ci-service-panel-0" class="ci-service__card" data-ci-service-category="product">
          <a class="ci-service__card-link" href="/saas-development" aria-label="Explore SaaS &amp; product development">
            <div class="ci-service__card-image"><img src="/assets/img/service-overview/saas.webp" width="760"
                height="430" alt="" loading="lazy" decoding="async"><span class="ci-service__card-arrow"
                aria-hidden="true">↗</span></div>
            <div class="ci-service__card-body">
              <p class="ci-service__card-category">Product engineering</p>
              <h3>SaaS &amp; product development</h3>
              <p class="ci-service__description">Build a new software product or evolve an existing platform, with the
                architecture and features your business needs to grow.</p>
              <ul class="ci-service__tags" aria-label="Capabilities">
                <li>MVP development</li>
                <li>Subscriptions &amp; billing</li>
                <li>Multi-tenant platforms</li>
              </ul>
              <span class="ci-service__card-cta">Explore service <span aria-hidden="true">↗</span></span>
            </div>
          </a>
        </article>
        <article id="ci-service-panel-1" class="ci-service__card" data-ci-service-category="product">
          <a class="ci-service__card-link" href="/web-development" aria-label="Explore Web development">
            <div class="ci-service__card-image"><img src="/assets/img/service-overview/web.webp" width="760"
                height="430" alt="" loading="lazy" decoding="async"><span class="ci-service__card-arrow"
                aria-hidden="true">↗</span></div>
            <div class="ci-service__card-body">
              <p class="ci-service__card-category">Product engineering</p>
              <h3>Web development</h3>
              <p class="ci-service__description">High-performance websites, eCommerce experiences and custom web
                applications designed around usability and business objectives.</p>
              <ul class="ci-service__tags" aria-label="Capabilities">
                <li>Custom web apps</li>
                <li>eCommerce</li>
                <li>CMS development</li>
              </ul>
              <span class="ci-service__card-cta">Explore service <span aria-hidden="true">↗</span></span>
            </div>
          </a>
        </article>
        <article id="ci-service-panel-2" class="ci-service__card" data-ci-service-category="product">
          <a class="ci-service__card-link" href="/mobile-development" aria-label="Explore Mobile app development">
            <div class="ci-service__card-image"><img src="/assets/img/service-overview/mobile.webp" width="760"
                height="430" alt="" loading="lazy" decoding="async"><span class="ci-service__card-arrow"
                aria-hidden="true">↗</span></div>
            <div class="ci-service__card-body">
              <p class="ci-service__card-category">Product engineering</p>
              <h3>Mobile app development</h3>
              <p class="ci-service__description">Create intuitive iOS, Android and cross-platform applications, with
                reliable backends and a consistent user experience.</p>
              <ul class="ci-service__tags" aria-label="Capabilities">
                <li>iOS &amp; Android</li>
                <li>Cross-platform apps</li>
                <li>API integration</li>
              </ul>
              <span class="ci-service__card-cta">Explore service <span aria-hidden="true">↗</span></span>
            </div>
          </a>
        </article>
        <article id="ci-service-panel-3" class="ci-service__card" data-ci-service-category="intelligence">
          <a class="ci-service__card-link" href="/ai-dapps-development"
            aria-label="Explore AI &amp; intelligent applications">
            <div class="ci-service__card-image"><img src="/assets/img/service-overview/ai.webp" width="760" height="430"
                alt="" loading="lazy" decoding="async"><span class="ci-service__card-arrow" aria-hidden="true">↗</span>
            </div>
            <div class="ci-service__card-body">
              <p class="ci-service__card-category">AI &amp; automation</p>
              <h3>AI &amp; intelligent applications</h3>
              <p class="ci-service__description">Bring AI into your products and operations with practical solutions
                that consider data quality, user experience and ongoing model costs.</p>
              <ul class="ci-service__tags" aria-label="Capabilities">
                <li>AI assistants &amp; chatbots</li>
                <li>LLM integration</li>
                <li>Intelligent search</li>
              </ul>
              <span class="ci-service__card-cta">Explore service <span aria-hidden="true">↗</span></span>
            </div>
          </a>
        </article>
        <article id="ci-service-panel-4" class="ci-service__card" data-ci-service-category="intelligence">
          <a class="ci-service__card-link" href="/automation-integrations"
            aria-label="Explore Automation &amp; integrations">
            <div class="ci-service__card-image"><img src="/assets/img/service-overview/automation.webp" width="760"
                height="430" alt="" loading="lazy" decoding="async"><span class="ci-service__card-arrow"
                aria-hidden="true">↗</span></div>
            <div class="ci-service__card-body">
              <p class="ci-service__card-category">AI &amp; automation</p>
              <h3>Automation &amp; integrations</h3>
              <p class="ci-service__description">Connect your business systems, automate repetitive tasks and build
                dependable workflows that reduce manual effort.</p>
              <ul class="ci-service__tags" aria-label="Capabilities">
                <li>API integrations</li>
                <li>Workflow automation</li>
                <li>CRM &amp; ERP connections</li>
              </ul>
              <span class="ci-service__card-cta">Explore service <span aria-hidden="true">↗</span></span>
            </div>
          </a>
        </article>
        <article id="ci-service-panel-5" class="ci-service__card" data-ci-service-category="design">
          <a class="ci-service__card-link" href="/ui-ux-design" aria-label="Explore UI/UX design">
            <div class="ci-service__card-image"><img src="/assets/img/service-overview/ux.webp" width="760" height="430"
                alt="" loading="lazy" decoding="async"><span class="ci-service__card-arrow" aria-hidden="true">↗</span>
            </div>
            <div class="ci-service__card-body">
              <p class="ci-service__card-category">Design &amp; immersive</p>
              <h3>UI/UX design</h3>
              <p class="ci-service__description">Transform complex ideas into intuitive digital experiences, with
                research, user journeys, prototypes and design systems.</p>
              <ul class="ci-service__tags" aria-label="Capabilities">
                <li>User research</li>
                <li>Interactive prototypes</li>
                <li>Design systems</li>
              </ul>
              <span class="ci-service__card-cta">Explore service <span aria-hidden="true">↗</span></span>
            </div>
          </a>
        </article>
        <article id="ci-service-panel-6" class="ci-service__card" data-ci-service-category="product">
          <a class="ci-service__card-link" href="/blockchain-development" aria-label="Explore Blockchain development">
            <div class="ci-service__card-image"><img src="/assets/img/service-overview/blockchain.webp" width="760"
                height="430" alt="" loading="lazy" decoding="async"><span class="ci-service__card-arrow"
                aria-hidden="true">↗</span></div>
            <div class="ci-service__card-body">
              <p class="ci-service__card-category">Product engineering</p>
              <h3>Blockchain development</h3>
              <p class="ci-service__description">Explore distributed-ledger applications, smart contracts and Web3
                integrations with a clear focus on feasibility and security requirements.</p>
              <ul class="ci-service__tags" aria-label="Capabilities">
                <li>Smart contracts</li>
                <li>dApps</li>
                <li>Web3 integrations</li>
              </ul>
              <span class="ci-service__card-cta">Explore service <span aria-hidden="true">↗</span></span>
            </div>
          </a>
        </article>
        <article id="ci-service-panel-7" class="ci-service__card" data-ci-service-category="design">
          <a class="ci-service__card-link" href="/game-development" aria-label="Explore Game development">
            <div class="ci-service__card-image"><img src="/assets/img/service-overview/game.webp" width="760"
                height="430" alt="" loading="lazy" decoding="async"><span class="ci-service__card-arrow"
                aria-hidden="true">↗</span></div>
            <div class="ci-service__card-body">
              <p class="ci-service__card-category">Design &amp; immersive</p>
              <h3>Game development</h3>
              <p class="ci-service__description">Create engaging original games, from core gameplay and interactive
                mechanics to cross-platform implementation and testing.</p>
              <ul class="ci-service__tags" aria-label="Capabilities">
                <li>2D &amp; 3D games</li>
                <li>Unity &amp; Unreal</li>
                <li>Gameplay systems</li>
              </ul>
              <span class="ci-service__card-cta">Explore service <span aria-hidden="true">↗</span></span>
            </div>
          </a>
        </article>
        <article id="ci-service-panel-8" class="ci-service__card" data-ci-service-category="design">
          <a class="ci-service__card-link" href="/ar-vr-development" aria-label="Explore AR/VR development">
            <div class="ci-service__card-image"><img src="/assets/img/service-overview/arvr.webp" width="760"
                height="430" alt="" loading="lazy" decoding="async"><span class="ci-service__card-arrow"
                aria-hidden="true">↗</span></div>
            <div class="ci-service__card-body">
              <p class="ci-service__card-category">Design &amp; immersive</p>
              <h3>AR/VR development</h3>
              <p class="ci-service__description">Build immersive learning, product visualisation and interactive
                experiences across supported AR and VR platforms.</p>
              <ul class="ci-service__tags" aria-label="Capabilities">
                <li>AR experiences</li>
                <li>VR simulations</li>
                <li>Interactive training</li>
              </ul>
              <span class="ci-service__card-cta">Explore service <span aria-hidden="true">↗</span></span>
            </div>
          </a>
        </article>
        <article id="ci-service-panel-9" class="ci-service__card" data-ci-service-category="design">
          <a class="ci-service__card-link" href="/3d-design-animation" aria-label="Explore 3D design &amp; animation">
            <div class="ci-service__card-image"><img src="/assets/img/service-overview/3d.webp" width="760" height="430"
                alt="" loading="lazy" decoding="async"><span class="ci-service__card-arrow" aria-hidden="true">↗</span>
            </div>
            <div class="ci-service__card-body">
              <p class="ci-service__card-category">Design &amp; immersive</p>
              <h3>3D design &amp; animation</h3>
              <p class="ci-service__description">Bring products, characters and environments to life through purposeful
                3D modelling, rendering and animation.</p>
              <ul class="ci-service__tags" aria-label="Capabilities">
                <li>3D modelling</li>
                <li>Product visualisation</li>
                <li>Motion graphics</li>
              </ul>
              <span class="ci-service__card-cta">Explore service <span aria-hidden="true">↗</span></span>
            </div>
          </a>
        </article>
        <article id="ci-service-panel-10" class="ci-service__card" data-ci-service-category="growth">
          <a class="ci-service__card-link" href="/digital-marketing" aria-label="Explore Digital marketing">
            <div class="ci-service__card-image"><img src="/assets/img/service-overview/marketing.webp" width="760"
                height="430" alt="" loading="lazy" decoding="async"><span class="ci-service__card-arrow"
                aria-hidden="true">↗</span></div>
            <div class="ci-service__card-body">
              <p class="ci-service__card-category">Growth</p>
              <h3>Digital marketing</h3>
              <p class="ci-service__description">Improve your digital presence with data-informed marketing, SEO,
                content and campaigns aligned with your business goals.</p>
              <ul class="ci-service__tags" aria-label="Capabilities">
                <li>SEO &amp; content</li>
                <li>Campaign strategy</li>
                <li>Analytics</li>
              </ul>
              <span class="ci-service__card-cta">Explore service <span aria-hidden="true">↗</span></span>
            </div>
          </a>
        </article>
      </div>
    </div>
  </section>

  <section class="ci-service__solutions ci-service__section" aria-labelledby="ci-service-solutions-title">
    <div class="container ci-service__solutions-grid">
      <div class="ci-service__solutions-intro">
        <p class="ci-service__eyebrow">Solutions for businesses</p>
        <h2 id="ci-service-solutions-title">Not just software.<br><span>Better ways to work.</span></h2>
        <p>Tell us what is holding your business back. We can help you identify a practical digital solution and define
          the roadmap around your users, processes and systems.</p>
        <a class="ci-service__link" href="/start-a-project">Plan your solution <span aria-hidden="true">↗</span></a>
      </div>
      <div class="ci-service__solution-list">
        <article>
          <div class="ci-service__solution-visual ci-service__visual-crm" aria-hidden="true"><svg
              xmlns="http://www.w3.org/2000/svg" viewBox="0 0 96 96" fill="none" focusable="false" aria-hidden="true">
              <defs>
                <linearGradient id="crm-panel" x1="0" y1="0" x2="1" y2="1">
                  <stop stop-color="#36818d" />
                  <stop offset="1" stop-color="#183e49" />
                </linearGradient>
                <linearGradient id="crm-depth" x1="0" y1="0" x2="1" y2="1">
                  <stop stop-color="#285d68" />
                  <stop offset="1" stop-color="#102d35" />
                </linearGradient>
                <linearGradient id="crm-bright" x1="0" y1="0" x2="1" y2="1">
                  <stop stop-color="#b1f5ef" />
                  <stop offset=".45" stop-color="#64d4d9" />
                  <stop offset="1" stop-color="#1ca1b0" />
                </linearGradient>
              </defs>
              <rect x="19" y="13" width="64" height="56" rx="9" fill="url(#crm-depth)" stroke="#3a7781" />
              <rect x="10" y="23" width="65" height="55" rx="8" fill="url(#crm-panel)" stroke="#65b7c1" />
              <path d="M10 35H75" stroke="#43818a" />
              <circle cx="17" cy="29" r="1.5" fill="#72e8ed" />
              <circle cx="22" cy="29" r="1.5" fill="#4c8c95" />
              <circle cx="27" cy="29" r="1.5" fill="#4c8c95" />
              <rect x="17" y="41" width="17" height="13" rx="3" fill="#25616b" />
              <rect x="17" y="59" width="17" height="12" rx="3" fill="#25505b" />
              <path d="M21 45h8M21 49h5M21 63h8M21 67h5" stroke="#a0dfe3" stroke-width="1.5" stroke-linecap="round" />
              <rect x="40" y="41" width="29" height="30" rx="4" fill="#102b33" stroke="#28525c" />
              <path d="M44 64h20" stroke="#568088" />
              <rect x="45" y="56" width="4" height="8" rx="1" fill="#43939d" />
              <rect x="52" y="51" width="4" height="13" rx="1" fill="#60c7ce" />
              <rect x="59" y="45" width="4" height="19" rx="1" fill="url(#crm-bright)" />
              <circle cx="78" cy="76" r="12" fill="#113e47" stroke="#60d7de" stroke-width="1.5" />
              <path d="m73 76 3.5 3.5L83 72" fill="none" stroke="#99f2ee" stroke-width="2.4" stroke-linecap="round"
                stroke-linejoin="round" />
            </svg></div>
          <div>
            <h3>Custom CRM &amp; ERP systems</h3>
            <p>Manage customers, orders, inventory, operations and reporting in one workflow tailored to your business.
            </p><a href="/saas-development">Explore business applications ↗</a>
          </div>
        </article>
        <article>
          <div class="ci-service__solution-visual ci-service__visual-portal" aria-hidden="true"><svg
              xmlns="http://www.w3.org/2000/svg" viewBox="0 0 96 96" fill="none" focusable="false" aria-hidden="true">
              <defs>
                <linearGradient id="portal-panel" x1="0" y1="0" x2="1" y2="1">
                  <stop stop-color="#36818d" />
                  <stop offset="1" stop-color="#183e49" />
                </linearGradient>
                <linearGradient id="portal-depth" x1="0" y1="0" x2="1" y2="1">
                  <stop stop-color="#285d68" />
                  <stop offset="1" stop-color="#102d35" />
                </linearGradient>
                <linearGradient id="portal-bright" x1="0" y1="0" x2="1" y2="1">
                  <stop stop-color="#b1f5ef" />
                  <stop offset=".45" stop-color="#64d4d9" />
                  <stop offset="1" stop-color="#1ca1b0" />
                </linearGradient>
              </defs>
              <rect x="14" y="16" width="64" height="60" rx="9" fill="url(#portal-depth)" stroke="#3a7781" />
              <rect x="21" y="23" width="64" height="60" rx="9" fill="url(#portal-panel)" stroke="#65b7c1" />
              <path d="M21 35h64" stroke="#43818a" />
              <circle cx="28" cy="29" r="1.5" fill="#72e8ed" />
              <circle cx="33" cy="29" r="1.5" fill="#4c8c95" />
              <circle cx="38" cy="29" r="1.5" fill="#4c8c95" />
              <rect x="28" y="42" width="25" height="32" rx="5" fill="#102b33" stroke="#346977" />
              <circle cx="40.5" cy="52" r="5.5" fill="url(#portal-bright)" />
              <path d="M31 68v-2a9.5 9.5 0 0 1 19 0v2Z" fill="#459ca7" />
              <rect x="59" y="44" width="19" height="5" rx="2" fill="#69cbd1" />
              <rect x="59" y="54" width="16" height="3" rx="1.5" fill="#60949e" />
              <rect x="59" y="61" width="19" height="3" rx="1.5" fill="#446e78" />
              <path d="M15 64 28 68v9c0 7-6 12-13 15C8 89 2 84 2 77v-9Z" fill="url(#portal-bright)" stroke="#8ce6e6" />
              <path d="M10 77h10v7H10z" fill="#123c46" />
              <path d="M12 77v-3a3 3 0 0 1 6 0v3" stroke="#123c46" fill="none" stroke-width="2" />
            </svg></div>
          <div>
            <h3>Customer &amp; employee portals</h3>
            <p>Make information, services, documents and communication more accessible through secure, role-based
              digital experiences.</p><a href="/web-development">Explore web platforms ↗</a>
          </div>
        </article>
        <article>
          <div class="ci-service__solution-visual ci-service__visual-ai" aria-hidden="true"><svg
              xmlns="http://www.w3.org/2000/svg" viewBox="0 0 96 96" fill="none" focusable="false" aria-hidden="true">
              <defs>
                <linearGradient id="ai-panel" x1="0" y1="0" x2="1" y2="1">
                  <stop stop-color="#36818d" />
                  <stop offset="1" stop-color="#183e49" />
                </linearGradient>
                <linearGradient id="ai-depth" x1="0" y1="0" x2="1" y2="1">
                  <stop stop-color="#285d68" />
                  <stop offset="1" stop-color="#102d35" />
                </linearGradient>
                <linearGradient id="ai-bright" x1="0" y1="0" x2="1" y2="1">
                  <stop stop-color="#b1f5ef" />
                  <stop offset=".45" stop-color="#64d4d9" />
                  <stop offset="1" stop-color="#1ca1b0" />
                </linearGradient>
              </defs>
              <g fill="none" stroke="#4d98a4" stroke-width="2" stroke-linecap="round">
                <path
                  d="M16 31h11m-14 17h14m-11 17h11M69 31h11m-11 17h14m-14 17h11M31 16v11m17-14v14m17-11v11M31 69v11m17-11v14m17-14v11" />
              </g>
              <g fill="#69cdd4">
                <circle cx="13" cy="48" r="3" />
                <circle cx="83" cy="48" r="3" />
                <circle cx="48" cy="13" r="3" />
                <circle cx="48" cy="83" r="3" />
              </g>
              <rect x="25" y="25" width="48" height="48" rx="11" fill="#0b303a" stroke="#387b87"
                transform="translate(3 4)" />
              <rect x="24" y="24" width="48" height="48" rx="11" fill="url(#ai-panel)" stroke="#75cad3"
                stroke-width="1.4" />
              <rect x="31" y="31" width="34" height="34" rx="6" fill="#12313a" stroke="#407680" />
              <path d="M48 33c2 10 5 13 15 15-10 2-13 5-15 15-2-10-5-13-15-15 10-2 13-5 15-15Z"
                fill="url(#ai-bright)" />
              <path d="M71 8c1.1 6 3 7.9 9 9-6 1.1-7.9 3-9 9-1.1-6-3-7.9-9-9 6-1.1 7.9-3 9-9Z" fill="#a6f7f0" />
            </svg></div>
          <div>
            <h3>AI-enabled operations</h3>
            <p>Reduce repetitive work with intelligent assistants, business knowledge search, document processing and
              workflow automation.</p><a href="/ai-dapps-development">Explore AI solutions ↗</a>
          </div>
        </article>
        <article>
          <div class="ci-service__solution-visual ci-service__visual-connect" aria-hidden="true"><svg
              xmlns="http://www.w3.org/2000/svg" viewBox="0 0 96 96" fill="none" focusable="false" aria-hidden="true">
              <defs>
                <linearGradient id="connect-panel" x1="0" y1="0" x2="1" y2="1">
                  <stop stop-color="#36818d" />
                  <stop offset="1" stop-color="#183e49" />
                </linearGradient>
                <linearGradient id="connect-depth" x1="0" y1="0" x2="1" y2="1">
                  <stop stop-color="#285d68" />
                  <stop offset="1" stop-color="#102d35" />
                </linearGradient>
                <linearGradient id="connect-bright" x1="0" y1="0" x2="1" y2="1">
                  <stop stop-color="#b1f5ef" />
                  <stop offset=".45" stop-color="#64d4d9" />
                  <stop offset="1" stop-color="#1ca1b0" />
                </linearGradient>
              </defs>
              <path d="M48 48 21 21M48 48l27-27M48 48 21 75M48 48l27 27" stroke="#72bbc4" stroke-width="2.4"
                stroke-dasharray="3 3" stroke-linecap="round" />
              <g stroke="#65b7c1" stroke-width="1.2" fill="url(#connect-panel)">
                <rect x="8" y="8" width="25" height="25" rx="6" />
                <rect x="63" y="8" width="25" height="25" rx="6" />
                <rect x="8" y="63" width="25" height="25" rx="6" />
                <rect x="63" y="63" width="25" height="25" rx="6" />
              </g>
              <g fill="none" stroke="#9be0e4" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
                <path d="M14 17h13v10H14zM14 20h13" />
                <ellipse cx="75.5" cy="17" rx="7" ry="3" />
                <path d="M68.5 17v8c0 4 14 4 14 0v-8M68.5 21c0 4 14 4 14 0" />
                <path d="M15 70h11v11H15zM18 75h5M18 78h5" />
                <path d="m69 75 4 4 9-9" />
              </g>
              <rect x="31" y="34" width="34" height="34" rx="10" fill="#0e323c" stroke="#337987" />
              <rect x="31" y="30" width="34" height="34" rx="10" fill="url(#connect-bright)" stroke="#9fe9e9" />
              <g fill="none" stroke="#153c47" stroke-width="2.5" stroke-linecap="round">
                <path d="M45 43l4-4a5 5 0 0 1 7 7l-4 4M51 51l-4 4a5 5 0 0 1-7-7l4-4M45 50l6-6" />
              </g>
            </svg></div>
          <div>
            <h3>Connected business systems</h3>
            <p>Connect your existing software, payments, CRM, ERP and external services through reliable integrations
              and automation.</p><a href="/automation-integrations">Explore integrations ↗</a>
          </div>
        </article>
      </div>
    </div>
  </section>

  <section class="ci-service__section container" aria-labelledby="ci-service-context-title">
    <div class="ci-service__section-head">
      <div>
        <p class="ci-service__eyebrow">Built for real-world needs</p>
        <h2 id="ci-service-context-title">Different industries.<br><span>Distinct challenges.</span></h2>
      </div>
      <p>Software should reflect the way your industry operates. These are examples of solutions we can explore with
        you, based on your requirements and applicable regulations.</p>
    </div>
    <div class="ci-service__industry-grid">
      <article>
        <h3>Retail &amp; eCommerce</h3>
        <p>Online stores, custom checkout, order management and inventory integrations.</p>
      </article>
      <article>
        <h3>Healthcare &amp; wellness</h3>
        <p>Appointment systems, customer portals and workflow tools with appropriate data safeguards.</p>
      </article>
      <article>
        <h3>Education &amp; training</h3>
        <p>Learning applications, assessments, student dashboards and interactive experiences.</p>
      </article>
      <article>
        <h3>Fintech &amp; business services</h3>
        <p>Payment integrations, administrative dashboards and workflow automation.</p>
      </article>
      <article>
        <h3>Real estate &amp; logistics</h3>
        <p>Property platforms, booking workflows, asset tracking and operational portals.</p>
      </article>
      <article>
        <h3>Gaming &amp; entertainment</h3>
        <p>Interactive games, immersive content, 3D visualisation and digital experiences.</p>
      </article>
    </div>
  </section>

  <section class="ci-service__section ci-service__technology ci-service__stack" aria-labelledby="ci-service-tech-title">
    <div class="container">
      <div class="ci-service__section-head">
        <div>
          <p class="ci-service__eyebrow">Technology expertise</p>
          <h2 id="ci-service-tech-title">The right stack for<br><span>the right problem.</span></h2>
        </div>
        <p>From custom storefronts and complex applications to cloud infrastructure and emerging platforms, we select
          the technologies that fit your product and its goals.</p>
      </div>
      <div class="ci-service__stack-directory" data-ci-stack-directory>
        <div class="ci-service__stack-toolbar" data-ci-stack-controls hidden>
          <div class="ci-service__stack-toolbar-top">
            <p class="ci-service__stack-results" data-ci-stack-results role="status" aria-live="polite">14 technology
              stacks</p>
            <div class="ci-service__stack-search">
              <label for="ci-stack-search" class="ci-service__stack-search-label">Search technologies</label>
              <input id="ci-stack-search" type="search" data-ci-stack-search placeholder="Search technologies…"
                autocomplete="off">
            </div>
          </div>
          <div class="ci-service__stack-filters" role="group" aria-label="Filter technology stacks">
            <button type="button" data-ci-stack-filter="all" aria-pressed="true">All stacks</button>
            <button type="button" data-ci-stack-filter="web" aria-pressed="false">Web engineering</button>
            <button type="button" data-ci-stack-filter="commerce" aria-pressed="false">Commerce &amp; CMS</button>
            <button type="button" data-ci-stack-filter="mobile" aria-pressed="false">Mobile &amp; immersive</button>
            <button type="button" data-ci-stack-filter="infrastructure" aria-pressed="false">Data &amp; cloud</button>
            <button type="button" data-ci-stack-filter="emerging" aria-pressed="false">AI &amp; Web3</button>
            <button type="button" data-ci-stack-filter="quality" aria-pressed="false">Design &amp; testing</button>
          </div>
        </div>
        <div class="ci-service__stack-grid" data-ci-stack-list>
          <article class="ci-service__stack-card" data-ci-stack-group="web">
            <div class="ci-service__stack-heading">
              <h3>Frontend development</h3>
              <p>Responsive interfaces and interactive web applications.</p>
            </div>
            <ul class="ci-service__stack-items" aria-label="Frontend development technologies">
              <li>HTML5</li>
              <li>CSS3</li>
              <li>JavaScript</li>
              <li>TypeScript</li>
              <li>React</li>
              <li>Next.js</li>
              <li>Vue.js</li>
              <li>Nuxt.js</li>
              <li>Angular</li>
              <li>Tailwind CSS</li>
              <li>Bootstrap</li>
              <li>Svelte</li>
            </ul>
          </article>
          <article class="ci-service__stack-card" data-ci-stack-group="web">
            <div class="ci-service__stack-heading">
              <h3>Backend development</h3>
              <p>Application logic, APIs, authentication and business systems.</p>
            </div>
            <ul class="ci-service__stack-items" aria-label="Backend development technologies">
              <li>PHP</li>
              <li>Laravel</li>
              <li>Symfony</li>
              <li>Node.js</li>
              <li>Express.js</li>
              <li>NestJS</li>
              <li>Python</li>
              <li>Django</li>
              <li>FastAPI</li>
              <li>Flask</li>
              <li>ASP.NET Core</li>
              <li>Java / Spring Boot</li>
            </ul>
          </article>
          <article class="ci-service__stack-card" data-ci-stack-group="commerce">
            <div class="ci-service__stack-heading">
              <h3>Shopify development</h3>
              <p>Custom storefronts, theme engineering, Shopify Plus solutions, app development and headless commerce.
              </p>
            </div>
            <ul class="ci-service__stack-items" aria-label="Shopify development technologies">
              <li>Shopify</li>
              <li>Shopify Plus</li>
              <li>Liquid</li>
              <li>Online Store 2.0</li>
              <li>Shopify Themes</li>
              <li>Shopify Apps</li>
              <li>Hydrogen</li>
              <li>Oxygen</li>
              <li>GraphQL</li>
              <li>Storefront API</li>
              <li>Admin API</li>
              <li>Shopify Functions</li>
              <li>Checkout Extensions</li>
              <li>Theme App Extensions</li>
              <li>Shopify CLI</li>
              <li>Polaris</li>
              <li>App Bridge</li>
              <li>Webhooks</li>
            </ul>
          </article>
          <article class="ci-service__stack-card" data-ci-stack-group="commerce">
            <div class="ci-service__stack-heading">
              <h3>CMS &amp; website platforms</h3>
              <p>Flexible websites, content management, visual builders and eCommerce platforms.</p>
            </div>
            <ul class="ci-service__stack-items" aria-label="CMS &amp; website platforms technologies">
              <li>WordPress</li>
              <li>Framer</li>
              <li>Wix</li>
              <li>Webflow</li>
              <li>Magento</li>
              <li>WooCommerce</li>
              <li>Drupal</li>
              <li>Joomla</li>
              <li>Squarespace</li>
              <li>Ghost</li>
              <li>HubSpot CMS</li>
              <li>BigCommerce</li>
              <li>Elementor</li>
              <li>Gutenberg</li>
              <li>ACF</li>
            </ul>
          </article>
          <article class="ci-service__stack-card" data-ci-stack-group="web">
            <div class="ci-service__stack-heading">
              <h3>Full-stack architectures</h3>
              <p>Combine frontend, backend and data services around your product.</p>
            </div>
            <ul class="ci-service__stack-items" aria-label="Full-stack architectures technologies">
              <li>MERN</li>
              <li>MEAN</li>
              <li>LAMP</li>
              <li>Laravel + React</li>
              <li>Laravel + Vue</li>
              <li>Next.js + Node.js</li>
            </ul>
          </article>
          <article class="ci-service__stack-card" data-ci-stack-group="infrastructure">
            <div class="ci-service__stack-heading">
              <h3>Databases &amp; data platforms</h3>
              <p>Relational and document databases, caching and managed data services.</p>
            </div>
            <ul class="ci-service__stack-items" aria-label="Databases &amp; data platforms technologies">
              <li>MySQL</li>
              <li>PostgreSQL</li>
              <li>MongoDB</li>
              <li>Redis</li>
              <li>SQLite</li>
              <li>Firebase</li>
              <li>Supabase</li>
            </ul>
          </article>
          <article class="ci-service__stack-card" data-ci-stack-group="mobile">
            <div class="ci-service__stack-heading">
              <h3>Mobile app development</h3>
              <p>Native and cross-platform mobile experiences.</p>
            </div>
            <ul class="ci-service__stack-items" aria-label="Mobile app development technologies">
              <li>React Native</li>
              <li>Flutter</li>
              <li>Swift</li>
              <li>Kotlin</li>
              <li>Android</li>
              <li>iOS</li>
              <li>Expo</li>
            </ul>
          </article>
          <article class="ci-service__stack-card" data-ci-stack-group="commerce">
            <div class="ci-service__stack-heading">
              <h3>Headless CMS</h3>
              <p>Structured content with flexible frontend delivery across websites, apps and digital products.</p>
            </div>
            <ul class="ci-service__stack-items" aria-label="Headless CMS technologies">
              <li>Strapi</li>
              <li>Contentful</li>
              <li>Sanity</li>
              <li>Directus</li>
              <li>Payload CMS</li>
              <li>Storyblok</li>
            </ul>
          </article>
          <article class="ci-service__stack-card" data-ci-stack-group="emerging">
            <div class="ci-service__stack-heading">
              <h3>AI &amp; machine learning</h3>
              <p>Model integration, intelligent search and AI-enabled workflows.</p>
            </div>
            <ul class="ci-service__stack-items" aria-label="AI &amp; machine learning technologies">
              <li>Python</li>
              <li>OpenAI API</li>
              <li>LLM integration</li>
              <li>RAG</li>
              <li>LangChain</li>
              <li>TensorFlow</li>
              <li>PyTorch</li>
            </ul>
          </article>
          <article class="ci-service__stack-card" data-ci-stack-group="infrastructure">
            <div class="ci-service__stack-heading">
              <h3>Cloud &amp; DevOps</h3>
              <p>Cloud infrastructure, application delivery and monitoring.</p>
            </div>
            <ul class="ci-service__stack-items" aria-label="Cloud &amp; DevOps technologies">
              <li>AWS</li>
              <li>Microsoft Azure</li>
              <li>Google Cloud</li>
              <li>Docker</li>
              <li>Kubernetes</li>
              <li>GitHub Actions</li>
              <li>Linux</li>
              <li>Apache</li>
              <li>Nginx</li>
              <li>CI/CD</li>
            </ul>
          </article>
          <article class="ci-service__stack-card" data-ci-stack-group="infrastructure">
            <div class="ci-service__stack-heading">
              <h3>APIs &amp; automation</h3>
              <p>Reliable connections between services, payments and business workflows.</p>
            </div>
            <ul class="ci-service__stack-items" aria-label="APIs &amp; automation technologies">
              <li>REST APIs</li>
              <li>GraphQL</li>
              <li>Webhooks</li>
              <li>OAuth 2.0</li>
              <li>Stripe</li>
              <li>PayPal</li>
              <li>Zapier</li>
              <li>Make</li>
              <li>n8n</li>
            </ul>
          </article>
          <article class="ci-service__stack-card" data-ci-stack-group="mobile">
            <div class="ci-service__stack-heading">
              <h3>Game, AR/VR &amp; 3D</h3>
              <p>Interactive applications, simulations and immersive experiences.</p>
            </div>
            <ul class="ci-service__stack-items" aria-label="Game, AR/VR &amp; 3D technologies">
              <li>Unity</li>
              <li>Unreal Engine</li>
              <li>C#</li>
              <li>C++</li>
              <li>Blender</li>
              <li>WebXR</li>
            </ul>
          </article>
          <article class="ci-service__stack-card" data-ci-stack-group="emerging">
            <div class="ci-service__stack-heading">
              <h3>Blockchain &amp; Web3</h3>
              <p>Smart-contract and decentralised application integrations.</p>
            </div>
            <ul class="ci-service__stack-items" aria-label="Blockchain &amp; Web3 technologies">
              <li>Solidity</li>
              <li>Ethereum</li>
              <li>EVM</li>
              <li>Web3.js</li>
              <li>ethers.js</li>
              <li>WalletConnect</li>
            </ul>
          </article>
          <article class="ci-service__stack-card" data-ci-stack-group="quality">
            <div class="ci-service__stack-heading">
              <h3>Design, quality &amp; testing</h3>
              <p>Design collaboration, prototypes and software validation.</p>
            </div>
            <ul class="ci-service__stack-items" aria-label="Design, quality &amp; testing technologies">
              <li>Figma</li>
              <li>Adobe XD</li>
              <li>Playwright</li>
              <li>Cypress</li>
              <li>Jest</li>
              <li>Postman</li>
              <li>Selenium</li>
            </ul>
          </article>
        </div>
        <div class="ci-service__stack-empty" data-ci-stack-empty hidden>
          <h3>No matching technologies</h3>
          <p>Try a different keyword or browse all stacks.</p>
          <button type="button" data-ci-stack-reset>Show all stacks</button>
        </div>
      </div>
    </div>
  </section>

  <section class="ci-service__section container" aria-labelledby="ci-service-delivery-title">
    <div class="ci-service__delivery">
      <div>
        <p class="ci-service__eyebrow">More than development</p>
        <h2 id="ci-service-delivery-title">Built to last.<br><span>Designed to evolve.</span></h2>
        <p>We take a long-term view of software delivery, considering what happens before, during and after launch.</p>
        <a class="ci-service__button" href="/start-a-project#ci-start-process">Explore our development process <span
            aria-hidden="true">↗</span></a>
      </div>
      <div class="ci-service__delivery-list">
        <article><span aria-hidden="true">✓</span>
          <div>
            <h3>Strategy &amp; architecture</h3>
            <p>A clear scope, technical approach and priorities before development starts.</p>
          </div>
        </article>
        <article><span aria-hidden="true">✓</span>
          <div>
            <h3>Quality &amp; security</h3>
            <p>Considered access controls, testing, performance reviews and maintainable code.</p>
          </div>
        </article>
        <article><span aria-hidden="true">✓</span>
          <div>
            <h3>Launch &amp; handover</h3>
            <p>Deployment, agreed documentation and access to the deliverables included in your project.</p>
          </div>
        </article>
        <article><span aria-hidden="true">✓</span>
          <div>
            <h3>Maintenance &amp; growth</h3>
            <p>Discuss ongoing support, dependency updates, feature improvements and scaling as your product evolves.
            </p>
          </div>
        </article>
      </div>
    </div>
  </section>

</main>

<script src="/assets/js/service-overview.js" defer></script>

<?php include 'includes/footer.php'; ?>