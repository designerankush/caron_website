<?php
$ciQuoteStatus = $_GET['quote_status'] ?? '';
$ciQuoteNotices = [
    'sent' => 'Thank you! Your quote request was submitted to our mail service.',
    'invalid' => 'Please complete all fields with valid details and try again.',
    'error' => 'We could not send your request. Please try again or contact us directly.',
    'wait' => 'Please wait a moment before sending another request.'
];
?>
<section id="contact" class="ci-quote" aria-labelledby="ci-quote-title">
  <div class="container ci-quote__grid">
    <div class="ci-quote__intro">
      <span class="ci-quote__eyebrow">Start a project</span>
      <h2 id="ci-quote-title">Let's build<br>your <span>next big</span><br>thing.</h2>
      <p class="ci-quote__lead">Drop us a message and we'll reply within <strong>24 hours</strong> with a free consultation and rough estimate. No obligation.</p>
      <ul class="ci-quote__benefits">
        <li>Free consultation — zero obligation</li>
        <li>Reply within 24 hours — guaranteed</li>
        <li>Fixed-scope pricing — no surprise invoices</li>
        <li>NDA signed before we discuss your idea</li>
      </ul>
      <div class="ci-quote__direct">
        <p>Or reach us directly</p>
        <a class="ci-quote__phone" href="tel:+919872612298">+91 98726 12298</a>
        <a href="mailto:manish@caroninfotech.com">manish@caroninfotech.com</a>
        <a href="mailto:hr@caroninfotech.com">hr@caroninfotech.com</a>
      </div>
    </div>

    <div class="ci-quote__card">
      <h3>Tell us about your project</h3>
      <p class="ci-quote__subtitle">We reply within 24 hours with a free quote.</p>
      <form action="/quote-request.php" method="post" id="ci-quote-form" class="ci-quote__form">
        <div class="ci-quote__grid">
          <div class="ci-quote__field">
            <label for="ci-q-name">Full name</label>
            <input id="ci-q-name" name="full-name" type="text" placeholder="Full Name" autocomplete="name" required minlength="3" maxlength="100">
          </div>
          <div class="ci-quote__field">
            <label for="ci-q-email">Email</label>
            <input id="ci-q-email" name="email" type="email" placeholder="email@domain.com" autocomplete="email" required maxlength="254">
          </div>
          <div class="ci-quote__field">
            <label for="ci-q-phone">Phone / WhatsApp</label>
            <input id="ci-q-phone" name="number" type="tel" placeholder="+91 98765 00000" autocomplete="tel" required minlength="7" maxlength="25">
          </div>
          <div class="ci-quote__field">
            <label for="ci-q-budget">Budget range</label>
            <select id="ci-q-budget" name="budget" required>
              <option value="" disabled selected>Select...</option>
              <option>Under $5,000</option>
              <option>$5,000 – $15,000</option>
              <option>$15,000 – $50,000</option>
              <option>$50,000+</option>
              <option>Not sure yet</option>
            </select>
          </div>
          <div class="ci-quote__field ci-quote__full">
            <label for="ci-q-service">Service needed</label>
            <select id="ci-q-service" name="project" required>
              <option value="" disabled selected>What do you need?</option>
              <option>SaaS / Web Application</option>
              <option>Mobile App (iOS / Android)</option>
              <option>AI / ML Solution</option>
              <option>Blockchain / Web3</option>
              <option>UI/UX Design</option>
              <option>Game Development</option>
              <option>AR / VR</option>
              <option>Not sure — need advice</option>
            </select>
          </div>
          <div class="ci-quote__field ci-quote__full">
            <label for="ci-q-message">Project details</label>
            <textarea id="ci-q-message" name="message" placeholder="Describe what you want to build, your timeline, and any key requirements..." required minlength="10" maxlength="5000" rows="4"></textarea>
          </div>
          
          <div class="ci-quote__trap" aria-hidden="true">
            <label for="ci-q-website">Leave this empty</label>
            <input type="text" id="ci-q-website" name="website" tabindex="-1" autocomplete="off">
          </div>
             
          <!-- Cloudflare Turnstile CAPTCHA -->
          <div class="ci-quote__captcha"> 
            <div id="ci-quote-captcha"
                class="cf-turnstile"
                data-sitekey="0x4AAAAAAHC3kqFP3UUf5dbC"
                data-theme="dark"
                data-size="flexible"
                data-action="quote"
                data-refresh-expired="auto">
            </div> 
          </div>
        </div>

        <button class="ci-quote__submit" type="submit">Get My Free Quote <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 12h15m-6-6 6 6-6 6"/></svg></button>

       <?php
          $ciQuoteMessage = is_string($ciQuoteStatus)
              ? ($ciQuoteNotices[$ciQuoteStatus] ?? '')
              : '';
        ?> 
        <div class="ci-quote__notice"
            id="ci-quote-notice"
            role="status"
            aria-live="polite"
            data-status="<?= htmlspecialchars(
                $ciQuoteMessage !== '' ? $ciQuoteStatus : '',
                ENT_QUOTES,
                'UTF-8'
            ) ?>"
            <?= $ciQuoteMessage === '' ? 'hidden' : '' ?>> 
            <?= htmlspecialchars(
                $ciQuoteMessage,
                ENT_QUOTES,
                'UTF-8'
            ) ?> 
        </div>
        <p class="ci-quote__privacy"><svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><rect x="5" y="10" width="14" height="11" rx="2"/><path d="M8 10V7a4 4 0 0 1 8 0v3"/></svg> 100% confidential. We never spam or share your details.</p>
      </form>
    </div>
  </div>
</section>
