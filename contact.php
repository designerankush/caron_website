<?php
  $ciContactPage = true;
  $page_title = 'Contact Us | Caron Infotech';
  $meta_description = 'Have a software, web, mobile or AI project in mind? Contact Caron Infotech to discuss your requirements.';
  include 'includes/header.php';
?>

<section class="ci-contact" id="ci-contact-page">
  <div class="ci-contact__ambient" aria-hidden="true"></div>
  <div class="container">
    <nav class="ci-contact__breadcrumb" aria-label="Breadcrumb">
      <a href="/">Home</a>
      <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="m9 18 6-6-6-6"/></svg>
      <span aria-current="page">Contact</span>
    </nav>

    <div class="ci-contact__layout">
      <section class="ci-contact__intro" aria-labelledby="ci-contact-heading">
        <span class="ci-contact__eyebrow"><span aria-hidden="true"></span> Let's connect</span>
        <h1 id="ci-contact-heading">Great ideas start with<br class="ci-contact__desktop-break"> a <em>conversation.</em></h1>
        <p class="ci-contact__lead">Have a new project, a technical challenge, or an idea you want to bring to life? Tell us what you're building. We'll help you find the right solution.</p>
        <div class="ci-contact__details">
          <a class="ci-contact__detail" href="mailto:manish@caroninfotech.com">
            <span class="ci-contact__icon"><svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.65" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="5" width="18" height="14" rx="3"/><path d="m4 7 8 6 8-6"/></svg></span>
            <span><small>Email us</small><strong>manish@caroninfotech.com</strong></span>
            <svg class="ci-contact__detail-arrow" aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M7 17 17 7M7 7h10v10"/></svg>
          </a>
          <a class="ci-contact__detail" href="tel:+919872612298">
            <span class="ci-contact__icon"><svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.65" stroke-linecap="round" stroke-linejoin="round"><path d="M8 3H5a2 2 0 0 0-2 2c0 8.8 7.2 16 16 16a2 2 0 0 0 2-2v-3l-5-2-2 2a14 14 0 0 1-6-6l2-2-2-5Z"/></svg></span>
            <span><small>Give us a call</small><strong>+91 98726 12298</strong></span>
            <svg class="ci-contact__detail-arrow" aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M7 17 17 7M7 7h10v10"/></svg>
          </a>
          <a class="ci-contact__detail" href="https://www.google.com/maps/search/?api=1&amp;query=Jubilee+Walk+Sector+70+SAS+Nagar+Punjab+India" target="_blank" rel="noopener noreferrer">
            <span class="ci-contact__icon"><svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.65" stroke-linecap="round" stroke-linejoin="round"><path d="M20 10c0 5-8 11-8 11S4 15 4 10a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="2.5"/></svg></span>
            <span><small>Visit our office</small><strong>#538, 5th Floor, Jubilee Walk</strong><span class="ci-contact__address">Sector 70, SAS Nagar, Punjab, India 160071</span></span>
            <svg class="ci-contact__detail-arrow" aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M7 17 17 7M7 7h10v10"/></svg>
          </a>
        </div>
        <div class="ci-contact__careers">
          <span>Looking to join our team?</span>
          <a href="mailto:hr@caroninfotech.com">hr@caroninfotech.com <span aria-hidden="true">↗</span></a>
        </div>
      </section>

      <section class="ci-contact__card" aria-labelledby="ci-contact-form-title">
        <div class="ci-contact__card-top">
          <h2 id="ci-contact-form-title">Tell us about your project.</h2>
          <p>Share a few details and let's discuss the next step.</p>
        </div>
        <form class="ci-contact__form" id="ci-contact-form" action="/mail_go.php" method="POST">
          <div class="ci-contact__field">
            <label for="ci-contact-name">Full name <span>*</span></label>
            <input id="ci-contact-name" name="full-name" type="text" placeholder="John Smith" autocomplete="name" required minlength="3" maxlength="120">
          </div>
          <div class="ci-contact__field">
            <label for="ci-contact-email">Work email <span>*</span></label>
            <input id="ci-contact-email" name="email" type="email" placeholder="you@company.com" autocomplete="email" required maxlength="254">
          </div>
          <div class="ci-contact__field">
            <label for="ci-contact-phone">Phone / WhatsApp <span>*</span></label>
            <input id="ci-contact-phone" name="number" type="tel" placeholder="+91 98765 00000" autocomplete="tel" required minlength="10" maxlength="15" pattern="[0-9+\- ]{10,15}" title="Enter 10–15 characters using digits, spaces, + or hyphen.">
          </div>
          <div class="ci-contact__field">
            <label for="ci-contact-service">I'm interested in <span>*</span></label>
            <select id="ci-contact-service" name="project" required>
              <option value="" selected disabled>Select a service</option>
              <option value="Mobile Development">Mobile Development</option>
              <option value="Web Development">Web Development</option>
              <option value="Game Development">Game Development</option>
              <option value="E-commerce">E-commerce</option>
              <option value="Digital Marketing">Digital Marketing</option>
              <option value="Others">AI / Other Solutions</option>
            </select>
          </div>
          <div class="ci-contact__field ci-contact__field--wide">
            <label for="ci-contact-message">Project details <span>*</span></label>
            <textarea id="ci-contact-message" name="message" rows="5" minlength="10" maxlength="4000" required placeholder="Tell us about your idea, goals, timeline and requirements…"></textarea>
          </div>

          <!-- Cloudflare Turnstile CAPTCHA -->
          <div class="ci-contact__field--wide">
            <div id="ci-contact-captcha"
                class="cf-turnstile"
                data-sitekey="0x4AAAAAAHC3kqFP3UUf5dbC"
                data-theme="dark"
                data-size="flexible"
                data-action="contact" 
                data-refresh-expired="auto">
            </div>
          </div>

          <div class="ci-contact__field--wide">
            <button type="submit" class="ci-contact__submit">
              <span data-contact-label>Send message</span>
              <svg class="ci-contact__send-arrow" aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M4 12h15m-6-6 6 6-6 6"/></svg>
              <span class="ci-contact__spinner" aria-hidden="true"></span>
            </button>
            <div id="ci-contact-status" class="ci-contact__status" role="status" aria-live="polite" tabindex="-1" hidden></div>
            <p class="ci-contact__privacy"><svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><rect x="5" y="10" width="14" height="11" rx="2"/><path d="M8 10V7a4 4 0 0 1 8 0v3m-4 5v2"/></svg> Your details are used to respond to your enquiry.</p>
          </div>
        </form>
      </section>
    </div>
  </div>
</section>

<!--  -->
<section class="ci-planning">
    <div class="container">
      <div class="ci-planning__container">

          <!-- Scrolling Right Column -->
          <div class="ci-planning__right">
              <div class="ci-planning__card">
                  <div class="ci-planning__card-header">
                      <h3>Your project brief</h3>
                      <p>
                          Information that helps define
                          your solution.
                      </p>
                  </div>

                  <!-- Business Objectives -->
                  <div class="ci-planning__item">
                      <div class="ci-planning__icon">
                          <svg width="26" height="26"
                              viewBox="0 0 24 24"
                              fill="none"
                              stroke="currentColor"
                              stroke-width="1.6"
                              stroke-linecap="round"
                              stroke-linejoin="round">
                              <circle cx="12" cy="12" r="9"/>
                              <circle cx="12" cy="12" r="5"/>
                              <circle cx="12" cy="12" r="1"/>
                          </svg>
                      </div>

                      <div>
                          <h4>Business Objectives</h4>
                          <p>
                              Define your goals, target audience,
                              business challenges and expected outcomes.
                              Understanding your objectives helps us
                              build solutions that deliver meaningful
                              business value.
                          </p>
                      </div>
                  </div>

                  <!-- Product Requirements -->
                  <div class="ci-planning__item">
                      <div class="ci-planning__icon">
                          <svg width="26" height="26"
                              viewBox="0 0 24 24"
                              fill="none"
                              stroke="currentColor"
                              stroke-width="1.6"
                              stroke-linecap="round"
                              stroke-linejoin="round">
                              <path d="m12 2 10 5-10 5L2 7l10-5z"/>
                              <path d="m2 12 10 5 10-5"/>
                              <path d="m2 17 10 5 10-5"/>
                          </svg>
                      </div>

                      <div>
                          <h4>Product Requirements</h4>
                          <p>
                              Outline essential features, user roles,
                              platform requirements and key
                              functionalities. This helps establish
                              the foundation for your product.
                          </p>
                      </div> 
                  </div>

                  <!-- Existing Systems -->
                  <div class="ci-planning__item">
                      <div class="ci-planning__icon">
                          <svg width="26" height="26"
                              viewBox="0 0 24 24"
                              fill="none"
                              stroke="currentColor"
                              stroke-width="1.6"
                              stroke-linecap="round"
                              stroke-linejoin="round">
                              <rect x="9" y="2"
                                    width="6" height="6" rx="1"/>
                              <rect x="2" y="16"
                                    width="6" height="6" rx="1"/>
                              <rect x="16" y="16"
                                    width="6" height="6" rx="1"/>
                              <path d="M12 8v4M5 16v-4h14v4"/>
                          </svg> 
                      </div>

                      <div>
                          <h4>Existing Systems & Integrations</h4> 
                          <p>
                              Share details about your current software,
                              third-party services, APIs, databases
                              and migration requirements so we can
                              plan a seamless integration strategy.
                          </p>
                      </div> 
                  </div>

                  <!-- Delivery Expectations -->
                  <div class="ci-planning__item">
                      <div class="ci-planning__icon"> 
                          <svg width="26" height="26"
                              viewBox="0 0 24 24"
                              fill="none"
                              stroke="currentColor"
                              stroke-width="1.6"
                              stroke-linecap="round"
                              stroke-linejoin="round">
                              <rect x="3" y="5"
                                    width="18" height="16" rx="2"/>
                              <path d="M16 3v4M8 3v4M3 10h18"/>
                              <path d="m8 15 2 2 5-5"/>
                          </svg> 
                      </div>

                      <div>
                          <h4>Delivery Expectations</h4> 
                          <p>
                              Identify your preferred launch timeline,
                              development priorities, important
                              milestones and budget considerations
                              to establish a realistic delivery plan.
                          </p>
                      </div>
                  </div>

                  <!-- Technical Considerations -->
                  <div class="ci-planning__item">
                      <div class="ci-planning__icon"> 
                          <svg width="26" height="26"
                              viewBox="0 0 24 24"
                              fill="none"
                              stroke="currentColor"
                              stroke-width="1.6"
                              stroke-linecap="round"
                              stroke-linejoin="round">
                              <path d="M12 22s8-4 8-11V5l-8-3-8 3v6
                              c0 7 8 11 8 11z"/>
                              <path d="m9 12 2 2 4-4"/>
                          </svg>
                      </div>

                      <div>
                          <h4>Technical Considerations</h4>
                          <p>
                              Consider scalability, data security,
                              performance, hosting infrastructure
                              and future expansion to ensure your
                              solution can support long-term growth.
                          </p>
                      </div>
                  </div>
              </div> 
          </div> 

          <!-- Sticky Left Column -->
          <div class="ci-planning__left">
              <span class="ci-planning__subtitle">
                  Plan Your Project
              </span>

              <h2>
                  Great products begin with
                  <em>the right questions.</em>
              </h2>

              <p class="ci-planning__intro">
                  You don't need a complete technical specification
                  to get started. A clear understanding of your
                  business objectives helps us identify the right
                  solution, technology and development strategy.
              </p>

              <div class="ci-planning__note">

                  <h3>Not sure where to begin?</h3>

                  <p>
                      Start with the problem you want to solve.
                      Technical decisions can follow.
                  </p>

                  <a href="#ci-contact-form"
                    class="ci-planning__link">
                      Discuss your idea

                      <svg width="20" height="20"
                          viewBox="0 0 24 24"
                          fill="none"
                          stroke="currentColor"
                          stroke-width="1.7"
                          stroke-linecap="round"
                          stroke-linejoin="round">
                          <path d="M5 12h14m-6-6 6 6-6 6"/>
                      </svg>

                  </a>

              </div>

          </div>
 
      </div> 
    </div> 
</section>

<!-- Cloudflare Turnstile -->
<script src="https://challenges.cloudflare.com/turnstile/v0/api.js" async defer></script>
<script src="assets/js/contact-us.js" defer></script>

<?php include 'includes/footer.php'; ?>
