(function ($) {
  'use strict';

  /*
  |--------------------------------------------------------------------------
  | Template Name: Carroninfotech
  | Author: Ankush
  | Version: 3.0.0
  |--------------------------------------------------------------------------
  | TABLE OF CONTENTS:
  |--------------------------------------------------------------------------
  | 1. Preloader
  | 2. Sticky Header
  | 3. Scroll Up
  | 4. Cursor Animation
  */

  /*--------------------------------------------------------------
    Scripts initialization
  --------------------------------------------------------------*/
  $.exists = function (selector) {
    return $(selector).length > 0;
  };

  $(window).on('load', function () {
    $(window).trigger('scroll');
    $(window).trigger('resize');
    preloader(); 
  });

  $(function () {
    $(window).trigger('resize');
    stickyHeader(); 
    scrollUp();
  });

  $(window).on('scroll', function () {
    showScrollUp();
  });

  /*--------------------------------------------------------------
    1. Preloader
  --------------------------------------------------------------*/
  $('body').addClass('is-loading');

  function preloader() {
      $('.cs-preloader_in').fadeOut(150);
      $('.cs-preloader').delay(160).fadeOut(300, function () {
        $(this).addClass('is-hidden');

        $('body')
            .removeClass('is-loading')
            .addClass('is-loaded');
      });
  
      // Handle pages without a preloader
      if (!$('.cs-preloader').length) {
          $('body')
              .removeClass('is-loading')
              .addClass('is-loaded');
      }
  }

  /*--------------------------------------------------------------
    2. Sticky Header
  --------------------------------------------------------------*/
  function stickyHeader() {
    var $window = $(window);
    var lastScrollTop = 0;
    var $header = $('.cs-sticky_header');
    var headerHeight = $header.outerHeight() + 30;

    $window.scroll(function () {
      var windowTop = $window.scrollTop();

      if (windowTop >= headerHeight) {
        $header.addClass('cs-gescout_sticky');
      } else {
        $header.removeClass('cs-gescout_sticky');
        $header.removeClass('cs-gescout_show');
      }

      if ($header.hasClass('cs-gescout_sticky')) {
        if (windowTop < lastScrollTop) {
          $header.addClass('cs-gescout_show');
        } else {
          $header.removeClass('cs-gescout_show');
        }
      }

      lastScrollTop = windowTop;
    });
  }
    
  /*--------------------------------------------------------------
    3. Scroll Up
  --------------------------------------------------------------*/
  function scrollUp() {
    $('.cs-scrollup').on('click', function (e) {
      e.preventDefault();
      $('html,body').animate(
        {
          scrollTop: 0,
        },
        0,
      );
    });
  }
  // For Scroll Up
  function showScrollUp() {
    let scroll = $(window).scrollTop();
    if (scroll >= 350) {
      $('.cs-scrollup').addClass('cs-scrollup_show');
    } else {
      $('.cs-scrollup').removeClass('cs-scrollup_show');
    }
  }

  /*--------------------------------------------------------------
    4. Cursor Animation
  --------------------------------------------------------------*/
  $(function () {
    $('body').append('<span class="cs-cursor_lg d"></span>');
    $('body').append('<span class="cs-cursor_sm"></span>');
    $(
      '.cs-text_btn, .cs-site_header a, .cs-down_btn, .cs-social_btns a, .cs-menu_widget',
    ).on('mouseenter', function () {
      $('.cs-cursor_lg').addClass('opacity-0');
      $('.cs-cursor_sm').addClass('opacity-0');
    });
    $(
      '.cs-text_btn, .cs-site_header a, .cs-down_btn, .cs-social_btns a, .cs-menu_widget',
    ).on('mouseleave', function () {
      $('.cs-cursor_lg').removeClass('opacity-0');
      $('.cs-cursor_sm').removeClass('opacity-0');
    });
  });
  function cursorMovingAnimation(event) {
    try {
      const timing = gsap.timeline({
        defaults: {
          x: event.clientX,
          y: event.clientY,
        },
      });

      timing
        .to('.cs-cursor_lg', {
          ease: 'power2.out',
        })
        .to(
          '.cs-cursor_sm',
          {
            ease: 'power2.out',
          },
          '-=0.4',
        );
    } catch (err) {
      console.log(err);
    }
  }
  document.addEventListener('mousemove', cursorMovingAnimation);
})(jQuery); // End of use strict


// Hamburger
(() => {
  function init() {
      const header = document.querySelector('#cn-header, .cn-header');
      if (!header || header.dataset.cnDrawerReady) return;
      const toggle = header.querySelector('.cn-toggle');
      const links = header.querySelector('.cn-links');
      if (!toggle || !links) return;
      header.dataset.cnDrawerReady = 'true';
      const media = window.matchMedia('(max-width: 1000px)');
      const preview = document.body.hasAttribute('data-cn-drawer-preview');
      const mobile = () => preview || media.matches;
      const reduced = window.matchMedia('(prefers-reduced-motion: reduce)');
      const anchor = document.createComment('Caron navigation original position');
      links.before(anchor);

      const drops = Array.from(links.querySelectorAll('.cn-drop-toggle'));
      function setDrop(button, open) {
          const menu = document.getElementById(button.getAttribute('aria-controls'));
          if (!menu) return;
          button.setAttribute('aria-expanded', String(open));
          menu.hidden = !open;
      }
      drops.forEach(button => button.addEventListener('click', event => {
          event.preventDefault();
          const open = button.getAttribute('aria-expanded') !== 'true';
          drops.forEach(other => setDrop(other, false));
          setDrop(button, open);
      }));
      document.addEventListener('click', event => {
          drops.forEach(button => {
              const group = button.closest('.cn-dropdown') || button.parentElement;
              if (group && !group.contains(event.target)) setDrop(button, false);
          });
      });

      const svg = path => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' + path + '</svg>';
       
      function iconFor(label) {
          label = label.toLowerCase();
          if (label.includes('home')) return icons.home;
          if (label.includes('service')) return icons.services;
          if (label.includes('about')) return icons.about;
          if (/work|portfolio/.test(label)) return icons.work;
          if (label.includes('blog')) return icons.blog;
          if (label.includes('faq')) return icons.faq;
          if (label.includes('contact')) return icons.contact;
          if (/project|quote/.test(label)) return icons.project;
          if (label.includes('process')) return icons.process;
          if (label.includes('review')) return icons.reviews;
          return icons.default;
      }
   
      function normalize(path) { return path.replace(/\/+$/, '').replace(/\.php$/, '').replace(/\/index$/, '') || '/'; }
      function markActive() {
          links.querySelectorAll('a[href]').forEach(link => {
              if (link.dataset.cnDrawerCurrent) {
                  link.removeAttribute('aria-current');
                  delete link.dataset.cnDrawerCurrent;
              }
              if (link.getAttribute('aria-current') || link.closest('.cn-submenu') && link.getAttribute('href') === '#') return;
              const href = link.getAttribute('href');
              if (!href || href === '#' || href.startsWith('javascript:')) return;
              let url;
              try { url = new URL(href, location.href); } catch (_) { return; }
              if (url.origin !== location.origin || normalize(url.pathname) !== normalize(location.pathname)) return;
              if (url.hash && url.hash !== location.hash) return;
              link.setAttribute('aria-current', url.hash ? 'location' : 'page');
              link.dataset.cnDrawerCurrent = 'true';
          });
      }

      const drawer = document.createElement('dialog');
      drawer.id = 'cn-mobile-drawer';
      drawer.className = 'cn-drawer';
      drawer.setAttribute('aria-labelledby','cn-drawer-title');
      drawer.innerHTML = '<div class="cn-drawer__panel"><div class="cn-drawer__head"><div class="cn-drawer__brand-slot"></div><button type="button" class="cn-drawer__close" aria-label="Close navigation">' +
          svg('<path d="m6 6 12 12M18 6 6 18"/>') +
          '</button></div><div class="cn-drawer__body"><h2 id="cn-drawer-title" class="cn-drawer__title">Menu</h2><div class="cn-drawer__nav-slot"></div></div><div class="cn-drawer__foot"><a class="cn-drawer__cta" href="#contact">Get a Quote ' +
          svg('<path d="M5 12h14m-7-7 7 7-7 7"/>') +
          '</a></div></div>';
      document.body.append(drawer);
      const brandSlot = drawer.querySelector('.cn-drawer__brand-slot');
      const originalLogo = header.querySelector('.cn-logo');
      if (originalLogo) {
          const brand = originalLogo.cloneNode(true);
          brand.removeAttribute('id');
          brand.querySelectorAll('[id]').forEach(el => el.removeAttribute('id'));
          brand.classList.add('cn-drawer__brand');
          brandSlot.append(brand);
      } else {
          brandSlot.innerHTML = '<a class="cn-drawer__brand" href="/index.php"><img src="assets/img/logo.svg" alt="Caron Infotech" width="150" height="50"></a>';
      }
      const navSlot = drawer.querySelector('.cn-drawer__nav-slot');
      const closeButton = drawer.querySelector('.cn-drawer__close');
      toggle.setAttribute('aria-controls', drawer.id);
      toggle.setAttribute('aria-expanded', 'false');
      toggle.setAttribute('aria-haspopup','dialog');
      let closing = false;
      let closeTimer = 0;
      let savedOverflow = '';
      let overflowLocked = false;

      function unlock() {
          if (overflowLocked) {
              document.body.style.overflow = savedOverflow;
              overflowLocked = false;
          }
      }
      function restore(focus) {
          clearTimeout(closeTimer);
          drawer.classList.remove('cn-drawer--open');
          drops.forEach(button => setDrop(button,false));            
          if (anchor.parentNode) anchor.after(links);
          links.classList.remove('cn-open');
          toggle.setAttribute('aria-expanded','false');
          closing = false;
          unlock();
          if (focus) toggle.focus({preventScroll:true});
      }
      function closeDrawer(immediate = false, focus = true) {
          if (!drawer.open) return;
          if (closing && !immediate) return;
          closing = true;
          drawer.classList.remove('cn-drawer--open');
          toggle.setAttribute('aria-expanded','false');
          const finish = () => {
              if (!drawer.open) return;
              drawer.close();
              restore(focus);
          };
          clearTimeout(closeTimer);
          if (immediate || reduced.matches) finish();
          else closeTimer = setTimeout(finish, 340);
      }
      function openDrawer() {
          if (!mobile() || drawer.open) return;
          if (typeof drawer.showModal !== 'function') {
              // Very old browser: retain the previous header dropdown.
              links.classList.toggle('cn-open');
              toggle.setAttribute('aria-expanded', String(links.classList.contains('cn-open')));
              return;
          }
          markActive();
          navSlot.append(links);
          links.classList.remove('cn-open');
          savedOverflow = document.body.style.overflow;
          document.body.style.overflow = 'hidden';
          overflowLocked = true;
          drawer.showModal();
          toggle.setAttribute('aria-expanded','true');
          closeButton.focus({preventScroll:true});
          requestAnimationFrame(() => requestAnimationFrame(() => {
              if (drawer.open && !closing) drawer.classList.add('cn-drawer--open');
          }));
      }
      toggle.addEventListener('click', () => drawer.open ? closeDrawer() : openDrawer());
      closeButton.addEventListener('click', () => closeDrawer());
      drawer.addEventListener('cancel', event => { event.preventDefault(); closeDrawer(); });
      drawer.addEventListener('close', () => { if (navSlot.contains(links)) restore(false); });
      drawer.addEventListener('click', event => {
          if (event.target !== drawer) return;
          const r = drawer.getBoundingClientRect();
          if (event.clientX < r.left || event.clientX > r.right ||
              event.clientY < r.top || event.clientY > r.bottom) closeDrawer();
      });
      drawer.addEventListener('click', event => {
          const link = event.target.closest('a[href]');
          if (!link || link.getAttribute('href') === '#') return;
          // Close immediately so existing delegated modal handlers can work.
          closeDrawer(true, false);
      });
      document.addEventListener('keydown', event => {
          if (event.key !== 'Escape' || drawer.open) return;
          drops.forEach(button => {
              if (button.getAttribute('aria-expanded') === 'true') { setDrop(button, false); button.focus(); }
          });
      });
      links.addEventListener('click', event => {
          if (!drawer.open && event.target.closest('a[href]')) {
              links.classList.remove('cn-open');
              toggle.setAttribute('aria-expanded', 'false');
              drops.forEach(button => setDrop(button,false));
          }
      });
      function syncMedia() {
          if (!mobile()) { if (drawer.open) closeDrawer(true,false); else restore(false); }
      }
      if (media.addEventListener) media.addEventListener('change',syncMedia);
      else media.addListener(syncMedia);
      const scroll = () => header.classList.toggle('cn-scrolled', window.scrollY > 60);
      window.addEventListener('scroll', scroll, {passive:true});
      window.addEventListener('pageshow', () => { if (drawer.open) closeDrawer(true,false); });
      scroll();
  }
  if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', init);
  else init();
})();

// Mobile Bottom Sticky
document.addEventListener('DOMContentLoaded', function () {
  const nav = document.querySelector('.ci-mobile-nav');
  if (!nav) return;

  const links = Array.from(
    nav.querySelectorAll('.ci-mobile-nav__link')
  );

  function normalizePath(path) {
    path = path.toLowerCase()
        .replace(/\/+$/, '')
        .replace(/\.php$/, '');
    if (path === '/index' || path === '') {
        return '/';
    }
    return path;
  }

  function setActive(index) {
    links.forEach(link => {
        link.classList.remove('active');
        link.removeAttribute('aria-current');
    });

    if (index < 0 || index >= links.length) {
        nav.dataset.active = '';
        return;
    }

    const activeLink = links[index];
    activeLink.classList.add('active');
    activeLink.setAttribute('aria-current', 'page');
    nav.dataset.active = activeLink.dataset.ciNavKey;
    const position = ((index + 0.5) / links.length) * 100;
    nav.style.setProperty(
      '--ci-mobile-x',
      position + '%'
    );
  }

  function detectActivePage() {
    const currentPath = normalizePath(
      window.location.pathname
    );

    const activeIndex = links.findIndex(link => {
      const url = new URL(
          link.href,
          window.location.href
      );
      return (
          url.origin === window.location.origin &&
          normalizePath(url.pathname) === currentPath
      );
    });

    setActive(activeIndex);
  }

  links.forEach((link, index) => {
    link.addEventListener('click', function () {
        setActive(index);
    });
  });

  detectActivePage();

  window.addEventListener('pageshow', detectActivePage);
  window.addEventListener('popstate', detectActivePage);

  requestAnimationFrame(() => {
    requestAnimationFrame(() => {
      nav.classList.add('is-ready');
    });
  });

});


// Request Quote JS
document.addEventListener("DOMContentLoaded", function () {
  const form = document.getElementById("ci-quote-form");
  if (!form) return;
  const submitBtn = form.querySelector(".ci-quote__submit");
  const notice = document.getElementById("ci-quote-notice");

  if (!submitBtn || !notice) return;
  const originalButton = submitBtn.innerHTML;

  let isSubmitting = false;
  let noticeTimer;

  const messages = {
    sent: "Thank you! Your quote request has been submitted successfully.",
    invalid: "Please complete all fields with valid details and try again.", 
    error: "We could not send your request. Please try again.", 
    wait: "Please wait a moment before sending another request.",
    unknown:
      "We could not confirm your submission. Please contact us directly before trying again.",
  };

  // Show success or error message
  function showNotice(status, message) {
    clearTimeout(noticeTimer);

    notice.dataset.status = status;
    notice.textContent = message;
    notice.hidden = false;

    // Automatically hide success message
    if (status === "sent") {
      noticeTimer = setTimeout(() => {
        notice.hidden = true;
      }, 5000);
    }
  }

  // Hide existing PHP success notice
  if (!notice.hidden && notice.dataset.status === "sent") {
    noticeTimer = setTimeout(() => {
      notice.hidden = true;
    }, 5000);
  }

  // AJAX form submission
  form.addEventListener("submit", async function (event) {
    event.preventDefault();

    // Prevent duplicate submission
    if (isSubmitting) return;

    // Browser validation
    if (!form.checkValidity()) {
      form.reportValidity();
      return;
    }

    isSubmitting = true;

    clearTimeout(noticeTimer);
    notice.hidden = true;

    // IMPORTANT:
    // Capture form values BEFORE disabling fields.
    const formData = new FormData(form);

    // Get currently enabled form controls
    const controls = Array.from(
      form.querySelectorAll("input, select, textarea, button")
    ).filter((control) => !control.disabled);

    // Disable all form controls
    controls.forEach((control) => {
      control.disabled = true;
    });

    // Show loading state
    form.classList.add("ci-quote--loading");
    form.setAttribute("aria-busy", "true");
    submitBtn.innerHTML = `
            <span class="ci-quote__loader" aria-hidden="true"></span>
            <span>Submitting your request...</span>
        `;

    try {
      const response = await fetch(form.action, {
        method: "POST",

        body: new URLSearchParams(formData),
        credentials: "same-origin", 
        redirect: "follow", 
        cache: "no-store", 
        headers: {
          Accept: "application/json, text/html", 
          "X-Requested-With": "XMLHttpRequest",
        },
      });

      let status = "";
      let serverMessage = "";
      const contentType = response.headers.get("content-type") || "";

      // Handle AJAX JSON response
      if (contentType.includes("application/json")) {
        const data = await response.json();

        status = data.quote_status || data.status || "";
        serverMessage = typeof data.message === "string" ? data.message : "";

        if (data.success === true || data.ok === true || status === "success") {
          status = "sent";
        } else if (!status && (data.success === false || data.ok === false)) {
          status = "error";
        }
      } else if (response.redirected) {
        // Support existing PHP redirect response
        const resultUrl = new URL(response.url, window.location.href);
        if (resultUrl.origin === window.location.origin) {
          status = resultUrl.searchParams.get("quote_status");
        }
      }

      // Successful submission
      if (response.ok && status === "sent") {
        form.reset();

        showNotice("sent", messages.sent);
      } else if (["invalid", "error", "wait"].includes(status)) {
        showNotice(status, serverMessage || messages[status]);
      } else {
        // Do not report success for an unknown response
        showNotice("error", messages.unknown);
      }
    } catch (error) {
      showNotice("error", messages.unknown);
    } finally {
      // Restore original enabled controls
      controls.forEach((control) => {
        control.disabled = false;
      });

      // Remove loading state
      form.classList.remove("ci-quote--loading");
      form.setAttribute("aria-busy", "false");

      // Restore original button
      submitBtn.innerHTML = originalButton;

      isSubmitting = false;
      if (window.turnstile) {
        try { window.turnstile.reset("#ci-quote-captcha"); } catch (_) {}
      }
    }
  });
});

// Client Review Js
jQuery(function ($) {
  const $section = $('.ci-reviews');
  const $slider = $section.find('.ci-reviews__grid');
  const $controls = $section.find('.ci-reviews__controls');
  const $dots = $section.find('.ci-reviews__dots');
  const $play = $section.find('.ci-reviews__play');

  const mobile = window.matchMedia('(max-width: 600px)');
  const reducedMotion = window.matchMedia(
      '(prefers-reduced-motion: reduce)'
  );

  let paused = reducedMotion.matches;

  if (!$slider.length) return;

  if (typeof $.fn.slick !== 'function') {
      console.error('Slick Slider library is not loaded.');
      return;
  }

  function initSlider() {

      if (mobile.matches) {

          if (!$slider.hasClass('slick-initialized')) {

              $controls.removeAttr('hidden');

              // Remove old static pagination dots.
              $dots.empty();

              $slider.slick({

                  rows: 0,

                  slidesToShow: 1,
                  slidesToScroll: 1,

                  infinite: true,

                  autoplay: !paused,
                  autoplaySpeed: 4000,

                  speed: 500,
                  cssEase: 'ease-in-out',

                  dots: true,
                  appendDots: $dots,

                  arrows: true,

                  prevArrow: $section.find('.ci-reviews__prev'),
                  nextArrow: $section.find('.ci-reviews__next'),

                  adaptiveHeight: true,

                  swipe: true,
                  swipeToSlide: true,
                  touchMove: true,
                  draggable: true,

                  pauseOnHover: true,
                  pauseOnFocus: true,

                  accessibility: true

              });

              $controls.find('button').prop('disabled', false);

              $play.attr('data-paused', String(paused));
              $play.attr(
                  'aria-label',
                  paused ? 'Play automatic slides' : 'Pause automatic slides'
              );
          }

      } else {
          if ($slider.hasClass('slick-initialized')) {
              $slider.slick('unslick');
          }
          $controls.attr('hidden', true);
      }
  }

  // Pause / Play button
  $play.off('click.ciReviews').on('click.ciReviews', function () {
    if (!$slider.hasClass('slick-initialized')) return;

    paused = !paused;

    $slider.slick(paused ? 'slickPause' : 'slickPlay');

    $play.attr('data-paused', String(paused));

    $play.attr(
        'aria-label',
        paused ? 'Play automatic slides' : 'Pause automatic slides'
    );

  });

  // Initialize on page load.
  initSlider();

  // Initialize or destroy when breakpoint changes.
  if (mobile.addEventListener) {
      mobile.addEventListener('change', initSlider);
  } else {
      mobile.addListener(initSlider);
  }

});