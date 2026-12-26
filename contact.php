<?php
  $ciContactPage = true;
  $page_title = 'Contact Us | Caron Infotech';
  $meta_description = 'Have a software, web, mobile or AI project in mind? Contact Caron Infotech to discuss your requirements.';
  include 'includes/header.php';
?>

<main class="ci-contact" id="ci-contact-page">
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
          <div class="ci-contact__field--wide">
            <button type="submit" class="ci-contact__submit">
              <span data-contact-label>Send my message</span>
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
</main>

<script src="assets/js/contact-us.js?v=1" defer></script>

<?php include 'includes/footer.php'; ?>
