
  <!-- Start Footer -->
  <?php include 'request-quote.php'; ?>

  <?php include 'footer-content.php'; ?>

  <!-- <section>
    <div class="container">
      <div class="cs-cta cs-style1 cs-bg text-center cs-shape_wrap_1 cs-position_1" data-src="assets/img/cta_bg.jpeg">
        <div class="cs-shape_1"></div>
        <div class="cs-shape_1"></div>
        <div class="cs-shape_1"></div>
        <div class="cs-cta_in">
          <h2 class="cs-cta_title cs-semi_bold cs-m0"> Let’s brainstorm the<br> next big thing together!! </h2>
          <div class="cs-height_70 cs-height_lg_30"></div>
          
          <div class="text-center">
            <button class="cs-btn cs-style1" id="openQuoteModal">
                Consult now
                <svg width="26" height="12" viewBox="0 0 26 12" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path
                  d="M25.5307 6.53033C25.8236 6.23744 25.8236 5.76256 25.5307 5.46967L20.7577 0.696699C20.4648 0.403806 19.99 0.403806 19.6971 0.696699C19.4042 0.989593 19.4042 1.46447 19.6971 1.75736L23.9397 6L19.6971 10.2426C19.4042 10.5355 19.4042 11.0104 19.6971 11.3033C19.99 11.5962 20.4648 11.5962 20.7577 11.3033L25.5307 6.53033ZM0.000366211 6.75H25.0004V5.25H0.000366211V6.75Z"
                  fill="currentColor" />
              </svg>
            </button>

        </div>
        </div>
      </div>
    </div>
  </section> -->
  <!-- End CTA -->

<?php include 'mobile-bottom-nav.php'; ?>

<!-- Quote Modal -->
<div class="cs-modal" id="quoteModal">
  <div class="cs-modal-overlay"></div>

  <div class="cs-modal-content">
    <button class="cs-modal-close" id="closeQuoteModal">&times;</button>

    <h2 class="cs-modal-title">Let’s Get Started</h2>
    <p class="cs-modal-subtitle">
      Tell us about your project and we’ll get back to you shortly.
    </p>

    <form action="mail_go.php" method="POST" class="cs-form">

      <div class="cs-form-group">
        <input type="text" name="full-name" placeholder="Full Name*" required>
      </div>

      <div class="cs-form-group">
        <input type="email" name="email" placeholder="Email Address*" required>
      </div>

      <div class="cs-form-group">
        <input type="text" name="number" placeholder="Phone Number">
      </div>

      <div class="cs-form-group">
        <select name="project" required>
          <option value="">Select Project Type*</option>
          <option>SaaS Development</option>
          <option>Web Development</option>
          <option>Mobile App Development</option>
          <option>UI / UX Design</option>
          <option>Game Development</option>
          <option>Automation & Integrations</option>
        </select>
      </div>

      <div class="cs-form-group">
        <textarea name="message" rows="4" placeholder="Tell us about your project"></textarea>
      </div>

      <button type="submit" class="cs-btn cs-style1 w-100">
        Submit Request
      </button>

    </form>
  </div>
</div>


<!-- PWD -->
<script>
if ('serviceWorker' in navigator) {
    window.addEventListener('load', function () { 
        navigator.serviceWorker
            .register('/service-worker.js')
            .then(function () {
                console.log('Caron PWA registered successfully');
            })
            .catch(function (error) {
                console.error('PWA registration failed:', error);
            }); 
    });
}
</script>

<!-- Google tag (gtag.js) -->
<script async src="https://www.googletagmanager.com/gtag/js?id=G-1GV7HF65ZY"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());

  gtag('config', 'G-1GV7HF65ZY');
</script>
 
  <!-- Script -->
  <script src="assets/js/plugins/jquery-3.6.0.min.js"></script>
  <script src="assets/js/plugins/isotope.pkg.min.js"></script>
  <!-- Bootstrap JS + Popper -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
  <script src="assets/js/plugins/jquery.slick.min.js"></script>
  <!-- <script src="assets/js/plugins/jquery.counter.min.js"></script> -->
  <script src="assets/js/plugins/lightgallery.min.js"></script>
  <script src="assets/js/plugins/wow.min.js"></script>
  <script src="assets/js/plugins/gsap.min.js"></script>
  <script src="assets/js/main.js"></script>
  <!-- <script src="assets/js/contact.js?v=2.0"></script> -->
  <!-- <script src="assets/js/quote-popup.js"></script> -->

  <!-- Header Script -->
  <script src="assets/js/header.js" defer></script>
  <script src="assets/js/client-reviews.js" defer></script>
  <script src="assets/js/mobile-bottom-nav.js" defer></script>

  <!-- Cloudflare Turnstile -->
  <?php if (!empty($loadTurnstile)): ?>
    <script src="https://challenges.cloudflare.com/turnstile/v0/api.js" async defer></script>
  <?php endif; ?>

  <script src="assets/js/contact-us.js" defer></script>
  <script src="assets/js/request-quote.js"></script>
</body>

</html>