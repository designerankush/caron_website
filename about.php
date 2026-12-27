<?php
  $loadTurnstile = true;
  include 'includes/header.php';
?>

<link rel="stylesheet" href="/assets/css/about-us.css">

<main class="ci-about">
  <section class="ci-about__hero" aria-labelledby="ci-about-title">
    <div class="container">
      <nav class="bread__crumb" aria-label="Breadcrumb">
        <a href="/">Home</a>
        <span>/</span>
        <span aria-current="page">About us</span>
      </nav>
      
      <div class="ci-about__hero-stage">
        <img class="ci-about__hero-image" src="/assets/img/about/about-hero-studio.webp" alt="Illustrative modern software development workspace" fetchpriority="high">
        <div class="ci-about__hero-copy">
          <p class="ci-about__eyebrow"><span></span> About Caron Infotech</p>
          <h1 id="ci-about-title">Technology<br>with purpose.<br><em>People at heart.</em></h1>
          <p class="ci-about__lead">We bring strategy, design and engineering together to turn complex challenges into meaningful digital products.</p>
          <div class="ci-about__actions">
            <a class="ci-about__button" href="#contact">Let's work together <span aria-hidden="true">↗</span></a>
            <a class="ci-about__link" href="#ci-about-work">Explore our work <span aria-hidden="true">↓</span></a>
          </div>
        </div>
        <div class="ci-about__hero-caption">
          <span class="ci-about__live-dot" aria-hidden="true"></span>
          <div><strong>Strategy. Design. Engineering.</strong><small>One connected product journey.</small></div>
        </div>
      </div>
      <div class="ci-about__expertise" aria-label="Our expertise">
        <a href="web-development">Web &amp; Software <span aria-hidden="true">↗</span></a>
        <a href=" mobile-development">Mobile Development <span aria-hidden="true">↗</span></a>
        <a href="ai-dapps-development">AI &amp; Automation <span aria-hidden="true">↗</span></a>
        <a href=" ui-ux-design">UI/UX Design <span aria-hidden="true">↗</span></a>
      </div>
    </div>
  </section>

  <section class="ci-about__section ci-about__story" aria-labelledby="ci-about-story">
    <div class="container">
      <div class="ci-about__story-grid">
        <div class="ci-about__story-copy">
          <p class="ci-about__eyebrow"><span></span> Who we are</p>
          <h2 id="ci-about-story">Good technology starts with <em>understanding.</em></h2>
          <p>At Caron Infotech, we believe the best digital products begin with people, problems and business goals. We combine the creativity of designers with the precision of engineers to make technology work for you.</p>
          <p>From a first concept to an evolving platform, we focus on practical solutions, dependable execution and long-term value.</p>
          <a class="ci-about__link" href="#ci-about-process">Get to know our approach <span aria-hidden="true">↓</span></a>
        </div>
        <div class="ci-about__purpose-grid">
          <article class="ci-about__purpose ci-about__purpose--accent">
            <span class="ci-about__purpose-label">Our mission</span>
            <h3>Make technology work for people.</h3>
            <p>Make technology simpler, more accessible and more effective through purposeful design and dependable engineering.</p>
            <span class="ci-about__purpose-mark" aria-hidden="true">↗</span>
          </article>
          <article class="ci-about__purpose">
            <span class="ci-about__purpose-label">Our vision</span>
            <h3>Build for what comes next.</h3>
            <p>Become a trusted technology partner for businesses creating meaningful, adaptable digital products for the future.</p>
            <span class="ci-about__purpose-mark" aria-hidden="true">◎</span>
          </article>
        </div>
      </div>
    </div>
  </section>

  <section class="ci-about__section ci-about__values" aria-labelledby="ci-about-values">
    <div class="container">
      <div class="ci-about__section-heading">
        <div><p class="ci-about__eyebrow"><span></span> Our principles</p><h2 id="ci-about-values">What makes a <em>great partnership.</em></h2></div>
        <p>Good collaboration is more than delivering a product. Here is what guides the decisions we make along the way.</p>
      </div>
      <div class="ci-about__values-grid">
        <article class="ci-about__value"><div class="ci-about__value-icon" aria-hidden="true">◇</div><h3>Quality by design</h3><p>Thoughtful architecture, intuitive experiences and careful testing throughout development.</p></article>
        <article class="ci-about__value"><div class="ci-about__value-icon" aria-hidden="true">⇄</div><h3>Open collaboration</h3><p>Clear communication, shared goals and honest feedback from concept to delivery.</p></article>
        <article class="ci-about__value"><div class="ci-about__value-icon" aria-hidden="true">↗</div><h3>Meaningful innovation</h3><p>The right tools for your business goals, not simply the latest trend.</p></article>
      </div>
    </div>
  </section>

  <section class="ci-about__section ci-about__work" aria-labelledby="ci-about-work">
    <div class="container">
      <div class="ci-about__section-heading">
        <div><p class="ci-about__eyebrow"><span></span> Selected projects</p><h2 id="ci-about-work">Ideas made <em>real.</em></h2></div>
        <div><p>Explore our work across different industries, business challenges and digital experiences.</p><a class="ci-about__link" href="/portfolio">View full portfolio <span aria-hidden="true">↗</span></a></div>
      </div>
      <div class="ci-about__work-list">
        <article class="ci-about__case">
          <a class="ci-about__case-image" href="/level-up-case-study" aria-label="View Level Up case study"><img src="/assets/img/portfolios/levelUp-admin.jpg" alt="Level Up service marketplace dashboard" loading="lazy" width="1200" height="730"></a>
          <div class="ci-about__case-body">
            <span class="ci-about__case-type">Service marketplace · Web application</span>
            <h3>Level Up</h3>
            <p>A digital platform designed to connect service providers with customers, with a clear interface and a scalable foundation.</p>
            <a class="ci-about__case-link" href="/level-up-case-study">Explore the project <span aria-hidden="true">↗</span></a>
          </div>
        </article>
        <article class="ci-about__case ci-about__case--reverse">
          <a class="ci-about__case-image" href="/blushbar-case-study" aria-label="View BlushBar case study"><img src="/assets/img/portfolios/blushbar_thumb.jpg" alt="BlushBar beauty services website design" loading="lazy" width="1200" height="730"></a>
          <div class="ci-about__case-body">
            <span class="ci-about__case-type">Beauty &amp; lifestyle · Web design</span>
            <h3>BlushBar</h3>
            <p>A brand-led digital experience, balancing luxury visual design with intuitive service discovery on desktop and mobile.</p>
            <a class="ci-about__case-link" href="/blushbar-case-study">Explore the project <span aria-hidden="true">↗</span></a>
          </div>
        </article>
      </div>
    </div>
  </section>

  <section class="ci-about__section ci-about__process" aria-labelledby="ci-about-process">
    <div class="container">
      <div class="ci-about__process-panel">
        <div class="ci-about__section-heading">
          <div><p class="ci-about__eyebrow"><span></span> How we work</p><h2 id="ci-about-process">From first conversation<br>to <em>the final product.</em></h2></div>
          <p>A clear, collaborative path from your first idea to launch. Explore each stage to see how your project takes shape.</p>
        </div>

        <div class="ci-about__process-switcher" data-process>
          <div class="ci-about__process-controls" hidden>
            <div class="ci-about__process-tabs" role="tablist" aria-label="Project stages">
              <button type="button" class="ci-about__process-tab" id="ci-process-tab-1" role="tab" aria-controls="ci-process-stage-1" aria-selected="true"><span class="ci-about__tab-no">01</span><span>Discover</span><span class="ci-about__tab-progress" aria-hidden="true"></span></button>
              <button type="button" class="ci-about__process-tab" id="ci-process-tab-2" role="tab" aria-controls="ci-process-stage-2" aria-selected="false" tabindex="-1"><span class="ci-about__tab-no">02</span><span>Design</span><span class="ci-about__tab-progress" aria-hidden="true"></span></button>
              <button type="button" class="ci-about__process-tab" id="ci-process-tab-3" role="tab" aria-controls="ci-process-stage-3" aria-selected="false" tabindex="-1"><span class="ci-about__tab-no">03</span><span>Build</span><span class="ci-about__tab-progress" aria-hidden="true"></span></button>
              <button type="button" class="ci-about__process-tab" id="ci-process-tab-4" role="tab" aria-controls="ci-process-stage-4" aria-selected="false" tabindex="-1"><span class="ci-about__tab-no">04</span><span>Launch</span><span class="ci-about__tab-progress" aria-hidden="true"></span></button>
            </div>
          </div>

          <div class="ci-about__process-stages">
            <article class="ci-about__stage" id="ci-process-stage-1" aria-labelledby="ci-process-title-1">
              <div class="ci-about__stage-copy">
                <span class="ci-about__stage-label">01 / Discovery</span>
                <h3 id="ci-process-title-1">Discover &amp; define.</h3>
                <p>Before we write a line of code, we understand your business, audience and challenges. Together, we agree on priorities and define the right direction.</p>
                <div class="ci-about__stage-result"><span>Focus</span><strong>A clear project scope and direction.</strong></div>
              </div>
              <div class="ci-about__stage-visual">
                <div class="ci-about__flow-heading"><span></span> Project planning</div>
                <div class="ci-about__flow">
                  <div class="ci-about__flow-node">Business goals</div><div class="ci-about__flow-node">Audience needs</div><div class="ci-about__flow-node">Requirements</div>
                </div>
                <div class="ci-about__flow-output">Project brief &amp; scope <span aria-hidden="true">↘</span></div>
              </div>
            </article>
            <article class="ci-about__stage" id="ci-process-stage-2" aria-labelledby="ci-process-title-2">
              <div class="ci-about__stage-copy">
                <span class="ci-about__stage-label">02 / Experience</span>
                <h3 id="ci-process-title-2">Design &amp; validate.</h3>
                <p>We explore ideas, shape user journeys and model the interface. Feedback helps refine the experience before development starts.</p>
                <div class="ci-about__stage-result"><span>Focus</span><strong>An agreed, user-centred design direction.</strong></div>
              </div>
              <div class="ci-about__stage-visual ci-about__stage-visual--design">
                <div class="ci-about__flow-heading"><span></span> Experience design</div>
                <div class="ci-about__flow">
                  <div class="ci-about__flow-node">User flows</div><div class="ci-about__flow-node">Wireframes</div><div class="ci-about__flow-node">Prototype</div>
                </div>
                <div class="ci-about__flow-output">Design direction <span aria-hidden="true">↘</span></div>
              </div>
            </article>
            <article class="ci-about__stage" id="ci-process-stage-3" aria-labelledby="ci-process-title-3">
              <div class="ci-about__stage-copy">
                <span class="ci-about__stage-label">03 / Engineering</span>
                <h3 id="ci-process-title-3">Build &amp; refine.</h3>
                <p>Development moves forward in focused iterations. We implement features, review progress and test the product as it takes shape.</p>
                <div class="ci-about__stage-result"><span>Focus</span><strong>A working product ready for validation.</strong></div>
              </div>
              <div class="ci-about__stage-visual ci-about__stage-visual--build">
                <div class="ci-about__flow-heading"><span></span> Product engineering</div>
                <div class="ci-about__flow">
                  <div class="ci-about__flow-node">Development</div><div class="ci-about__flow-node">Testing</div><div class="ci-about__flow-node">Feedback</div>
                </div>
                <div class="ci-about__flow-output">Working product <span aria-hidden="true">↘</span></div>
              </div>
            </article>
            <article class="ci-about__stage" id="ci-process-stage-4" aria-labelledby="ci-process-title-4">
              <div class="ci-about__stage-copy">
                <span class="ci-about__stage-label">04 / Delivery</span>
                <h3 id="ci-process-title-4">Launch &amp; evolve.</h3>
                <p>We prepare the product for launch, review final requirements and discuss the next steps as your business and users grow.</p>
                <div class="ci-about__stage-result"><span>Focus</span><strong>A coordinated launch and future roadmap.</strong></div>
              </div>
              <div class="ci-about__stage-visual ci-about__stage-visual--launch">
                <div class="ci-about__flow-heading"><span></span> Product delivery</div>
                <div class="ci-about__flow">
                  <div class="ci-about__flow-node">Final review</div><div class="ci-about__flow-node">Deployment</div><div class="ci-about__flow-node">Next steps</div>
                </div>
                <div class="ci-about__flow-output">Launch &amp; evolution <span aria-hidden="true">↗</span></div>
              </div>
            </article>
          </div>

          <div class="ci-about__process-footer">
            <a class="ci-about__link" href="/start-a-project">Start your project <span aria-hidden="true">↗</span></a>
            <button type="button" class="ci-about__process-toggle" data-process-toggle hidden><span aria-hidden="true" data-process-icon>Ⅱ</span><span data-process-label>Pause animation</span></button>
          </div>
        </div>
      </div>
    </div>
  </section>

  <section class="ci-about__section ci-about__feedback" aria-labelledby="ci-about-feedback">
    <div class="container">
      <div class="ci-about__feedback-layout">
        <div class="ci-about__feedback-intro">
          <p class="ci-about__eyebrow"><span></span> Client feedback</p>
          <h2 id="ci-about-feedback">Trust is <em>earned.</em></h2>
          <p>Hear it from the people we've worked with.</p>
          <a class="ci-about__link" href="https://www.upwork.com/freelancers/~0134311cac2c37acdf" target="_blank">More client reviews <span aria-hidden="true">↗</span></a>
        </div>
        <div class="ci-about__feedback-grid">
          <figure class="ci-about__quote ci-about__quote--featured">
            <div class="ci-about__quote-mark" aria-hidden="true">“</div>
            <blockquote><p>They brought a wealth of knowledge and expertise. The attention to detail and dedication to meeting deadlines were particularly impressive — the project was delivered on schedule to a high standard.</p></blockquote>
            <figcaption><span class="ci-about__avatar" aria-hidden="true">BC</span><div><strong>Brian CS</strong><small>HTC Website</small></div></figcaption>
          </figure>
          <figure class="ci-about__quote">
            <div class="ci-about__quote-mark" aria-hidden="true">“</div>
            <blockquote><p>Work was completed to a high standard and in full accordance with our brief. We can highly recommend Caron Infotech to anyone looking for quality software development.</p></blockquote>
            <figcaption><span class="ci-about__avatar" aria-hidden="true">WS</span><div><strong>WetSpot Group</strong><small>Mini Hearts App</small></div></figcaption>
          </figure>
        </div>
      </div>
    </div>
  </section>

  <section class="ci-about__section ci-about__leadership" aria-labelledby="ci-about-leaders">
    <div class="container">
      <div class="ci-about__section-heading">
        <div>
          <p class="ci-about__eyebrow"><span></span> Our people</p>
          <h2 id="ci-about-leaders">Meet our <em>leadership.</em></h2>
        </div>
        <p>Driven by a shared belief in purposeful technology, strong relationships and quality delivery.</p>
      </div>
      <div class="ci-about__team-grid">
        <article class="ci-about__person">
          <div class="ci-about__portrait"><img src="/assets/img/team/manish.jpg" alt="Manish Srivastav" loading="lazy"></div>
          <div class="ci-about__person-info"><span>Chief Executive Officer</span>
            <h3>Manish Srivastav</h3>
            <a class="ci-about__social" href="https://www.linkedin.com/in/manish-srivastav-698855120/" target="_blank" rel="noopener noreferrer" aria-label="Manish Srivastav on LinkedIn">LinkedIn <span aria-hidden="true">↗</span></a>
          </div>
        </article>
        <article class="ci-about__person">
          <div class="ci-about__portrait"><img src="assets/img/team/ankush.webp" alt="Ankush Kumar" loading="lazy"></div>
          <div class="ci-about__person-info">
            <span>Lead Shopify Developer</span>
            <h3>Ankush Kumar</h3>
            <a class="ci-about__social" href="https://www.linkedin.com/in/ankushkamrana/" target="_blank" rel="noopener noreferrer" aria-label="Ankush Kumar on LinkedIn">LinkedIn <span aria-hidden="true">↗</span></a>
          </div>
        </article>
        <article class="ci-about__person">
          <div class="ci-about__portrait"><img src="assets/img/female-placeholder.webp" alt="Nancy Kumar" loading="lazy"></div>
          <div class="ci-about__person-info">
            <span>Sr. Unity Game Developer</span>
            <h3>Nancy</h3>
            <a class="ci-about__social" href="" target="_blank" rel="noopener noreferrer" aria-label="Nancy on LinkedIn">LinkedIn <span aria-hidden="true">↗</span></a>
          </div>
        </article>
        <article class="ci-about__person">
          <div class="ci-about__portrait"><img src="assets/img/female-placeholder.webp" alt="Meenakshi" loading="lazy"></div>
          <div class="ci-about__person-info">
            <span>Digital Marketing Expert</span>
            <h3>Meenakshi</h3>
            <a class="ci-about__social" href=" target="_blank" rel="noopener noreferrer" aria-label="Meenakshi on LinkedIn">LinkedIn <span aria-hidden="true">↗</span></a>
          </div>
        </article>
        <article class="ci-about__person">
          <div class="ci-about__portrait"><img src="assets/img/female-placeholder.webp" alt="Pragya" loading="lazy"></div>
          <div class="ci-about__person-info">
            <span>Sr. Shopify Developer</span>
            <h3>Pragya</h3>
            <a class="ci-about__social" href=" target="_blank" rel="noopener noreferrer" aria-label="Pragya on LinkedIn">LinkedIn <span aria-hidden="true">↗</span></a>
          </div>
        </article>
      </div>
      <div class="ci-about__careers">
        <p>Interested in joining our team?</p>
        <a class="ci-about__link" href="/careers">Explore careers <span aria-hidden="true">↗</span></a>
      </div>
    </div>
  </section>

  <section class="ci-about__section ci-about__engage" aria-labelledby="ci-about-engage">
    <div class="container">
      <div class="ci-about__section-heading">
        <div>
          <p class="ci-about__eyebrow"><span></span> Work with us</p>
          <h2 id="ci-about-engage">Your next move.<br><em>Our next challenge.</em></h2>
        </div>
        <p>Let's find the right way to work together for your goals, timeline and budget.</p>
      </div>
      <div class="ci-about__engage-list">
        <a class="ci-about__engage-item" href="#contact">
          <span class="ci-about__engage-icon" aria-hidden="true">◎</span><span class="ci-about__engage-arrow" aria-hidden="true">↗</span>
          <h3>Build a new product</h3><p>Launch an MVP, a new platform or a complete digital product.</p>
          <span class="ci-about__engage-cta">Plan your product</span>
        </a>
        <a class="ci-about__engage-item" href="#contact">
          <span class="ci-about__engage-icon" aria-hidden="true">+</span><span class="ci-about__engage-arrow" aria-hidden="true">↗</span>
          <h3>Extend your team</h3><p>Bring additional design or engineering expertise into your existing project.</p>
          <span class="ci-about__engage-cta">Discuss your team</span>
        </a>
        <a class="ci-about__engage-item" href="#contact">
          <span class="ci-about__engage-icon" aria-hidden="true">↗</span><span class="ci-about__engage-arrow" aria-hidden="true">↗</span>
          <h3>Improve your product</h3><p>Modernize software, automate workflows or improve the customer experience.</p>
          <span class="ci-about__engage-cta">Discuss improvements</span>
        </a>
      </div>
    </div>
  </section>
</main>

<script>
(() => {
  const root = document.querySelector('[data-process]');
  if (!root) return;
  const tabs = [...root.querySelectorAll('[role="tab"]')];
  const stages = [...root.querySelectorAll('.ci-about__stage')];
  const toggle = root.querySelector('[data-process-toggle]');
  const controls = root.querySelector('.ci-about__process-controls');
  if (!toggle || !controls || tabs.length !== 4 || stages.length !== 4) return;
  const reduce = window.matchMedia('(prefers-reduced-motion: reduce)');
  const duration = 6000;
  let index = 0, elapsed = 0, frame = 0, last = 0;
  let playing = !reduce.matches, visible = !('IntersectionObserver' in window);

  function updateToggle() {
    toggle.querySelector('[data-process-icon]').textContent = playing ? 'Ⅱ' : '▶';
    toggle.querySelector('[data-process-label]').textContent = playing ? 'Pause animation' : 'Play animation';
  }
  function select(next, manual = false) {
    if (manual) playing = false;
    index = (next + tabs.length) % tabs.length;
    elapsed = 0;
    tabs.forEach((tab, n) => {
      const active = n === index;
      tab.setAttribute('aria-selected', String(active));
      tab.tabIndex = active ? 0 : -1;
      tab.style.setProperty('--progress', '0');
      stages[n].hidden = !active;
      stages[n].classList.toggle('is-active', active);
    });
    updateToggle();
    sync();
  }
  function tick(now) {
    frame = 0;
    if (!playing || !visible || document.hidden) { last = 0; return; }
    if (last) elapsed += now - last;
    last = now;
    if (elapsed >= duration) {
      select(index + 1);
      return;
    }
    tabs[index].style.setProperty('--progress', Math.min(elapsed / duration, 1));
    frame = requestAnimationFrame(tick);
  }
  function sync() {
    if (frame) cancelAnimationFrame(frame);
    frame = 0;
    last = 0;
    if (playing && visible && !document.hidden) frame = requestAnimationFrame(tick);
  }

  stages.forEach((panel, n) => {
    panel.setAttribute('role', 'tabpanel');
    panel.setAttribute('aria-labelledby', tabs[n].id);
    panel.tabIndex = 0;
  });
  controls.hidden = false;
  toggle.hidden = false;
  tabs.forEach((tab, n) => {
    tab.addEventListener('click', () => select(n, true));
    tab.addEventListener('keydown', event => {
      const key = event.key;
      let next = n;
      if (key === 'ArrowRight') next = n + 1;
      else if (key === 'ArrowLeft') next = n - 1;
      else if (key === 'Home') next = 0;
      else if (key === 'End') next = tabs.length - 1;
      else return;
      event.preventDefault();
      select(next, true);
      tabs[index].focus();
    });
  });
  root.addEventListener('focusin', event => {
    if (event.target.closest('[role="tab"],[role="tabpanel"]')) {
      playing = false;
      updateToggle();
      sync();
    }
  });
  toggle.addEventListener('click', () => {
    if (reduce.matches) return;
    playing = !playing;
    updateToggle();
    sync();
  });
  function applyMotionPreference() {
    if (reduce.matches) playing = false;
    toggle.hidden = reduce.matches;
    updateToggle();
    sync();
  }
  if (reduce.addEventListener) reduce.addEventListener('change', applyMotionPreference);
  document.addEventListener('visibilitychange', sync);
  if ('IntersectionObserver' in window) {
    new IntersectionObserver(entries => {
      visible = entries.some(entry => entry.isIntersecting);
      if (visible) root.classList.add('is-ready');
      sync();
    }, { threshold: .15 }).observe(root);
  } else root.classList.add('is-ready');
  select(0);
  applyMotionPreference();
})();
</script>

<?php include 'includes/footer.php'; ?>
