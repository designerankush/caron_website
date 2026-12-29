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
  function gtag() { dataLayer.push(arguments); }
  gtag('js', new Date());

  gtag('config', 'G-1GV7HF65ZY');
</script>

<!-- Script -->
<script src="/assets/js/plugins/jquery-3.6.0.min.js"></script>
<script src="/assets/js/plugins/isotope.pkg.min.js"></script>
<!-- Bootstrap JS + Popper -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="/assets/js/plugins/jquery.slick.min.js"></script>
<!-- <script src="assets/js/plugins/jquery.counter.min.js"></script> -->
<script src="/assets/js/plugins/lightgallery.min.js"></script>
<!-- <script src="/assets/js/plugins/wow.min.js"></script> -->
<!-- <script src="/assets/js/plugins/gsap.min.js"></script> -->
<script src="/assets/js/main.js"></script>

<!-- Header Script -->
<script src="/assets/js/header.js" defer></script>
<script src="/assets/js/client-reviews.js" defer></script>
<script src="/assets/js/mobile-bottom-nav.js" defer></script>

<!-- Cloudflare Turnstile -->
<script src="https://challenges.cloudflare.com/turnstile/v0/api.js" async defer></script>

<script src="/assets/js/request-quote.js"></script>

<?php
  $currentPage = trim(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH), '/');
?>
<?php if (in_array($currentPage, ['contact-us', 'contact-us.php'], true)): ?>
  <script src="assets/js/contact-us.js" defer></script>
<?php endif; ?>

</body>

</html>