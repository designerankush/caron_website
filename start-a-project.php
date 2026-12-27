<?php
  $loadTurnstile = true;
  include 'includes/header.php';
?>

<link rel="stylesheet" href="/assets/css/start-a-project.css">

<main class="ci-start">
  <section class="ci-start__hero" aria-labelledby="ci-start-title">
    <div class="container ci-start__hero-grid">
      <div class="ci-start__hero-copy">
        <nav class="bread__crumb" aria-label="Breadcrumb">
          <a href="/">Home</a><span aria-hidden="true">/</span>
          <span aria-current="page">Start a project</span>
        </nav>
        
        <p class="ci-start__eyebrow">Build with Caron Infotech</p>
        <h1 id="ci-start-title">Your next big idea.<br><span>Let's make it real.</span></h1>
        <p class="ci-start__lead">From an early concept to a production-ready digital product, we bring strategy, design and engineering together to solve real business challenges.</p>
        <div class="ci-start__actions">
          <a class="ci-start__button" href="#contact">Discuss your project <span aria-hidden="true">↗</span></a>
          <a class="ci-start__text-link" href="#ci-start-process">See how we work <span aria-hidden="true">↓</span></a>
        </div>
        <div class="ci-start__assurance"><span>✓ Free initial consultation</span><span>✓ Clear scope &amp; estimates</span></div>
      </div>

      <div class="ci-start__brief">
        <div class="ci-start__brief-head"><div><p class="ci-start__eyebrow">Find your starting point</p><h2>What are you building?</h2></div><span class="ci-start__brief-mark" aria-hidden="true">↗</span></div>
        <p>Choose a service to begin your project brief.</p>
        <div class="ci-start__choices">
          <a href="#contact" data-ci-service="SaaS / Web Application"><span class="ci-start__choice-icon" aria-hidden="true">⌘</span><strong>Web &amp; SaaS</strong><small>Platforms, portals, websites</small><span class="ci-start__choice-arrow" aria-hidden="true">↗</span></a>
          <a href="#contact" data-ci-service="Mobile App (iOS / Android)"><span class="ci-start__choice-icon ci-start__phone" aria-hidden="true"></span><strong>Mobile apps</strong><small>iOS, Android, cross-platform</small><span class="ci-start__choice-arrow" aria-hidden="true">↗</span></a>
          <a href="#contact" data-ci-service="AI / ML Solution"><span class="ci-start__choice-icon" aria-hidden="true">✳</span><strong>AI &amp; automation</strong><small>Intelligent workflows, AI tools</small><span class="ci-start__choice-arrow" aria-hidden="true">↗</span></a>
          <a href="#contact" data-ci-service="UI/UX Design"><span class="ci-start__choice-icon ci-start__design" aria-hidden="true"></span><strong>UI/UX design</strong><small>Research, prototypes, redesigns</small><span class="ci-start__choice-arrow" aria-hidden="true">↗</span></a>
        </div>
        <a class="ci-start__unsure" href="#contact" data-ci-service="Not sure — need advice">Not sure which service you need? <strong>Let's explore together <span aria-hidden="true">→</span></strong></a>
      </div>
    </div>
  </section>

  <section class="ci-start__section container" aria-labelledby="ci-start-fit">
    <div class="ci-start__section-head">
      <div><p class="ci-start__eyebrow">Your business, your next move</p><h2 id="ci-start-fit">Every ambition needs<br>the right approach.</h2></div>
      <p>Choose a starting point based on where your business is today. We'll shape a development plan around your goals, not a one-size-fits-all solution.</p>
    </div>
    <div class="ci-start__fit-grid">
      <article class="ci-start__fit-card">
        <div class="ci-start__fit-art ci-start__fit-new" aria-hidden="true"><span></span><span></span><span></span><i></i></div>
        <h3>Launch something new</h3><p>Validate an idea, design an MVP and create a product that can grow with your users.</p>
        <a class="ci-start__text-link" href="#contact">Plan your launch <span aria-hidden="true">↗</span></a>
      </article>
      <article class="ci-start__fit-card">
        <div class="ci-start__fit-art ci-start__fit-grow" aria-hidden="true"><span></span><span></span><span></span><span></span><i>↗</i></div>
        <h3>Improve an existing product</h3><p>Modernise your platform, improve usability, integrate new features or resolve technical bottlenecks.</p>
        <a class="ci-start__text-link" href="#contact">Discuss improvements <span aria-hidden="true">↗</span></a>
      </article>
      <article class="ci-start__fit-card">
        <div class="ci-start__fit-art ci-start__fit-connect" aria-hidden="true"><span></span><span></span><span></span><i></i></div>
        <h3>Make your business smarter</h3><p>Connect systems, automate repetitive work and use data or AI to support better decisions.</p>
        <a class="ci-start__text-link" href="/automation-integrations">Explore automation <span aria-hidden="true">↗</span></a>
      </article>
    </div>
  </section>

  <section id="ci-start-process" class="ci-start__section ci-start__process" aria-labelledby="ci-start-process-title">
    <div class="container">
      <div class="ci-start__section-head">
        <div><p class="ci-start__eyebrow">Our development process</p><h2 id="ci-start-process-title">From the first conversation<br>to <span>the final product.</span></h2></div>
        <p>See how each stage moves your project forward, what we work on together and what you can expect before the next milestone.</p>
      </div>
      <div class="ci-start__roadmap ci-sp-cinema" data-ci-roadmap>
        <div class="ci-start__roadmap-nav">
          <nav aria-label="Development stages">
            <a href="#ci-stage-discover" data-ci-stage="0"><span class="ci-start__step-number">01</span><span><strong>Discover</strong><small>Define the problem</small></span></a>
            <a href="#ci-stage-design" data-ci-stage="1"><span class="ci-start__step-number">02</span><span><strong>Design &amp; plan</strong><small>Validate the direction</small></span></a>
            <a href="#ci-stage-build" data-ci-stage="2"><span class="ci-start__step-number">03</span><span><strong>Build &amp; integrate</strong><small>Develop the solution</small></span></a>
            <a href="#ci-stage-test" data-ci-stage="3"><span class="ci-start__step-number">04</span><span><strong>Test &amp; refine</strong><small>Verify quality</small></span></a>
            <a href="#ci-stage-launch" data-ci-stage="4"><span class="ci-start__step-number">05</span><span><strong>Launch &amp; evolve</strong><small>Release and improve</small></span></a>
          </nav>
        </div>
        <div class="ci-start__stage-area">
          <article class="ci-start__stage" id="ci-stage-discover" data-ci-panel>
            <div class="ci-start__stage-copy"><p class="ci-start__stage-kicker">Discovery &amp; strategy</p><h3>Clarity before code.</h3><p>We explore your audience, business objectives, existing technology and key requirements. Together we define the problem, priorities and success criteria.</p><div class="ci-start__deliverable"><small>What you can expect</small><strong>Scope outline · Requirements · Initial roadmap</strong></div></div>
            <div class="ci-start__scene ci-sp-scene ci-sp-discover" role="img" aria-label="Three project inputs connect into a defined project brief.">
              <div class="ci-sp-grid" aria-hidden="true"></div>
              <div class="ci-sp-scene-shell" aria-hidden="true">
                <div class="ci-sp-orbit ci-sp-orbit-outer"></div><div class="ci-sp-orbit ci-sp-orbit-inner"></div>
                <div class="ci-sp-discovery-lines"><i></i><i></i><i></i></div>
                <div class="ci-sp-input ci-sp-input-a"><span class="ci-sp-mini-icon">◎</span><div><strong>Business goals</strong><small>Objectives &amp; outcomes</small></div></div>
                <div class="ci-sp-input ci-sp-input-b"><span class="ci-sp-mini-icon">◈</span><div><strong>User needs</strong><small>Audience &amp; pain points</small></div></div>
                <div class="ci-sp-input ci-sp-input-c"><span class="ci-sp-mini-icon">⌘</span><div><strong>Technology</strong><small>Scope &amp; constraints</small></div></div>
                <div class="ci-sp-plan"><div class="ci-sp-plan-head"><span class="ci-sp-plan-logo">✳</span><span>Project brief</span><i></i></div><div class="ci-sp-plan-body"><span>Product direction</span><div class="ci-sp-plan-row"><i>✓</i> Requirements</div><div class="ci-sp-plan-row"><i>✓</i> Priorities</div><div class="ci-sp-plan-row"><i>✓</i> Roadmap</div></div><div class="ci-sp-plan-bottom"><span></span><strong>Direction defined</strong></div></div>
              </div>
            </div>
          </article>
          <article class="ci-start__stage" id="ci-stage-design" data-ci-panel>
            <div class="ci-start__stage-copy"><p class="ci-start__stage-kicker">Experience &amp; architecture</p><h3>See it before we build it.</h3><p>We map the user journey, explore interface concepts, select suitable technology and agree the delivery scope. Feedback shapes the plan before engineering starts.</p><div class="ci-start__deliverable"><small>What you can expect</small><strong>User flows · Prototypes · Technical plan</strong></div></div>
            <div class="ci-start__scene ci-sp-scene ci-sp-design" role="img" aria-label="A wireframe evolves into a desktop prototype and a responsive mobile design.">
              <div class="ci-sp-grid" aria-hidden="true"></div>
              <div class="ci-sp-scene-shell" aria-hidden="true">
                <div class="ci-sp-design-sheet"><div class="ci-sp-window-head"><i></i><i></i><i></i><small>Wireframe</small></div><div class="ci-sp-wirebody"><div class="ci-sp-wirebox"></div><span></span><span></span><div class="ci-sp-wiregrid"><i></i><i></i><i></i></div><span></span></div></div>
                <div class="ci-sp-design-arrow">→</div>
                <div class="ci-sp-product ci-sp-designed"><div class="ci-sp-window-head"><i></i><i></i><i></i><small>Prototype</small></div><div class="ci-sp-app-body"><aside><b></b><i></i><i></i><i></i></aside><div class="ci-sp-app-content"><div class="ci-sp-app-heading"></div><div class="ci-sp-app-hero"><span></span><span></span><b></b><div></div></div><div class="ci-sp-app-cards"><i></i><i></i><i></i></div></div></div></div>
                <div class="ci-sp-phone"><div class="ci-sp-phone-notch"></div><div class="ci-sp-phone-title"></div><div class="ci-sp-phone-hero"></div><span></span><span></span><i></i></div>
                <div class="ci-sp-design-tag"><i></i> Responsive prototype</div>
              </div>
            </div>
          </article>
          <article class="ci-start__stage" id="ci-stage-build" data-ci-panel>
            <div class="ci-start__stage-copy"><p class="ci-start__stage-kicker">Engineering &amp; integration</p><h3>Build in focused iterations.</h3><p>Our developers implement the frontend, backend, data model and integrations. Working increments and reviews help surface decisions while there is still time to adapt.</p><div class="ci-start__deliverable"><small>What you can expect</small><strong>Working features · Sprint reviews · Integrated application</strong></div></div>
            <div class="ci-start__scene ci-sp-scene ci-sp-build" role="img" aria-label="A code editor connects the frontend, API, and database in an illustrative implementation.">
              <div class="ci-sp-grid" aria-hidden="true"></div>
              <div class="ci-sp-scene-shell" aria-hidden="true">
                <div class="ci-sp-code"><div class="ci-sp-window-head"><i></i><i></i><i></i><small>Application / main.js</small></div><div class="ci-sp-code-body"><div><em>01</em><span>async</span> function <b>launch()</b> {</div><div><em>02</em> &nbsp; const app = <span>await</span> init();</div><div><em>03</em> &nbsp; <b>connect</b>(app, services);</div><div><em>04</em> &nbsp; <b>render</b>(app);</div><div><em>05</em> }</div><div class="ci-sp-code-terminal"><span>❯</span> Building application<span class="ci-sp-caret"></span></div></div></div>
                <div class="ci-sp-build-flow"><div class="ci-sp-build-packet"></div></div>
                <div class="ci-sp-integration-stack"><div><span>⌘</span><strong>Frontend</strong><i></i></div><div><span>{ }</span><strong>API layer</strong><i></i></div><div><span>▤</span><strong>Database</strong><i></i></div></div>
                <div class="ci-sp-build-status"><i></i><strong>Components connected</strong></div>
              </div>
            </div>
          </article>
          <article class="ci-start__stage" id="ci-stage-test" data-ci-panel>
            <div class="ci-start__stage-copy"><p class="ci-start__stage-kicker">Quality &amp; validation</p><h3>Ready means tested.</h3><p>We check agreed features, responsive behaviour, integrations, usability and performance. We review findings with you and resolve launch-critical issues before release.</p><div class="ci-start__deliverable"><small>What you can expect</small><strong>Test results · Fixes · Release readiness review</strong></div></div>
            <div class="ci-start__scene ci-sp-scene ci-sp-test" role="img" aria-label="An illustrative quality scan verifies the interface while release checks appear sequentially.">
              <div class="ci-sp-grid" aria-hidden="true"></div>
              <div class="ci-sp-scene-shell" aria-hidden="true">
                <div class="ci-sp-test-window"><div class="ci-sp-window-head"><i></i><i></i><i></i><small>Test environment</small></div><div class="ci-sp-test-app"><div class="ci-sp-test-layout"><div></div><div></div><div></div></div><div class="ci-sp-test-bars"><i></i><i></i><i></i><i></i></div><div class="ci-sp-scan"></div><div class="ci-sp-target-corners"></div></div><div class="ci-sp-test-foot"><i></i> Quality review</div></div>
                <div class="ci-sp-test-checks"><div class="ci-sp-check-head"><span>Release checklist</span><small>Illustrative</small></div><div class="ci-sp-check-row"><span>Functionality</span><i>✓</i></div><div class="ci-sp-check-row"><span>Responsiveness</span><i>✓</i></div><div class="ci-sp-check-row"><span>Integrations</span><i>✓</i></div><div class="ci-sp-check-row"><span>Performance</span><i>✓</i></div></div>
              </div>
            </div>
          </article>
          <article class="ci-start__stage" id="ci-stage-launch" data-ci-panel>
            <div class="ci-start__stage-copy"><p class="ci-start__stage-kicker">Deployment &amp; growth</p><h3>Launch with a plan to evolve.</h3><p>We prepare the production release, agree handover materials and discuss ongoing maintenance. Real user feedback can then guide the next iteration of your product.</p><div class="ci-start__deliverable"><small>What you can expect</small><strong>Deployment · Handover · Support plan</strong></div></div>
            <div class="ci-start__scene ci-sp-scene ci-sp-launch" role="img" aria-label="The product deploys, connects to monitoring, and begins a cycle of improvement.">
              <div class="ci-sp-grid" aria-hidden="true"></div>
              <div class="ci-sp-scene-shell" aria-hidden="true">
                <div class="ci-sp-launch-halo"></div><div class="ci-sp-launch-halo ci-sp-launch-halo-2"></div><div class="ci-sp-launch-floor"></div>
                <div class="ci-sp-product ci-sp-launched"><div class="ci-sp-window-head"><i></i><i></i><i></i><small>Production</small></div><div class="ci-sp-app-body"><aside><b></b><i></i><i></i><i></i></aside><div class="ci-sp-app-content"><div class="ci-sp-app-heading"></div><div class="ci-sp-app-hero"><span></span><span></span><b></b><div></div></div><div class="ci-sp-app-cards"><i></i><i></i><i></i></div></div></div></div>
                <div class="ci-sp-launch-chip ci-sp-launch-chip-a"><i></i> Deploy</div><div class="ci-sp-launch-chip ci-sp-launch-chip-b"><i></i> Monitor</div><div class="ci-sp-launch-chip ci-sp-launch-chip-c"><i></i> Improve</div>
                <div class="ci-sp-release-label"><span>✓</span><strong>Product released</strong></div>
              </div>
            </div>
          </article>
        </div>
        <div class="ci-start__playback" data-ci-controls hidden>
          <span class="ci-sp-current" data-ci-current aria-hidden="true">01 / 05</span>
          <div class="ci-start__progress" aria-hidden="true"><span data-ci-progress></span></div>
          <button type="button" data-ci-play>Pause animation</button>
        </div>
      </div>
    </div>
  </section>

  <section class="ci-start__section container" aria-labelledby="ci-start-engage">
    <div class="ci-start__section-head">
      <div><p class="ci-start__eyebrow">Flexible collaboration</p><h2 id="ci-start-engage">Work with us, your way.</h2></div>
      <p>We can discuss an engagement model that fits your scope, team and delivery needs. Costs and responsibilities are agreed before work begins.</p>
    </div>
    <div class="ci-start__engage-grid">
      <article><div class="ci-start__engage-top"><span class="ci-start__engage-icon" aria-hidden="true">▣</span><span>Defined scope</span></div><h3>Project-based delivery</h3><p>For businesses with a clear set of objectives and requirements.</p><ul><li>Agreed deliverables and milestones</li><li>Scope-based estimate</li><li>Planned review points</li></ul></article>
      <article><div class="ci-start__engage-top"><span class="ci-start__engage-icon" aria-hidden="true">↻</span><span>Evolving requirements</span></div><h3>Hourly engagement</h3><p>For improvements, experiments or ongoing work where priorities can change.</p><ul><li>Flexible development priorities</li><li>Time and effort reporting</li><li>Iterative delivery</li></ul></article>
      <article><div class="ci-start__engage-top"><span class="ci-start__engage-icon" aria-hidden="true">⊞</span><span>Ongoing capacity</span></div><h3>Dedicated collaboration</h3><p>For teams that need additional technical capacity over a longer period.</p><ul><li>Agreed roles and availability</li><li>Integration with your workflow</li><li>Regular alignment and reviews</li></ul></article>
    </div>
  </section>

  <section class="ci-start__section container" aria-labelledby="ci-start-prepare">
    <div class="ci-start__prepare">
      <div><p class="ci-start__eyebrow">Before we begin</p><h2 id="ci-start-prepare">A little detail.<br><span>A much better estimate.</span></h2><p>Don't worry if you don't have everything figured out. Share what you know, and we can work through the rest during discovery.</p><a class="ci-start__button" href="#contact">Share your project brief <span aria-hidden="true">↗</span></a></div>
      <div class="ci-start__checklist">
        <div><span aria-hidden="true">✓</span><div><h3>Your business goal</h3><p>What problem are you solving, and for whom?</p></div></div>
        <div><span aria-hidden="true">✓</span><div><h3>Features and references</h3><p>Must-have functionality, inspirations and existing systems.</p></div></div>
        <div><span aria-hidden="true">✓</span><div><h3>Budget and target timeline</h3><p>Share an estimated range and any important deadlines.</p></div></div>
        <div><span aria-hidden="true">✓</span><div><h3>Technical requirements</h3><p>Platforms, integrations, hosting or security needs, if known.</p></div></div>
      </div>
    </div>
  </section>
  <div class="container ci-start__next"><p>Have questions about pricing, ownership or delivery?</p><a class="ci-start__text-link" href="/faq">Explore our FAQs <span aria-hidden="true">↗</span></a></div>
</main>

<script src="/assets/js/start-a-project.js" defer></script>

<?php include 'includes/footer.php'; ?>
