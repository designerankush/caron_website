(() => {
  'use strict';
  const page = document.querySelector('.ci-start');
  if (!page) return;

  // Use the existing quote form and matching option values; never send a request here.
  page.querySelectorAll('[data-ci-service]').forEach(link => {
    link.addEventListener('click', e => {
      if (e.button !== 0 || e.metaKey || e.ctrlKey || e.shiftKey || e.altKey) return;
      const select = document.querySelector('#ci-q-service');
      if (select && select.tagName === 'SELECT' && !select.disabled &&
          [...select.options].some(option => option.value === link.dataset.ciService)) {
        select.value = link.dataset.ciService;
        select.dispatchEvent(new Event('change', {bubbles: true}));
      }
    });
  });

  const root = page.querySelector('[data-ci-roadmap]');
  if (!root) return;
  const links = [...root.querySelectorAll('[data-ci-stage]')];
  const panels = [...root.querySelectorAll('[data-ci-panel]')];
  const controls = root.querySelector('[data-ci-controls]');
  const toggle = root.querySelector('[data-ci-play]');
  const progress = root.querySelector('[data-ci-progress]');
  const current = root.querySelector('[data-ci-current]');
  if (!links.length || links.length !== panels.length || !controls || !toggle || !progress) return;

  const motion = matchMedia('(prefers-reduced-motion: reduce)');
  const compact = matchMedia('(max-width: 767px)');
  const duration = 9000;
  let index = 0, elapsed = 0, last = 0, visible = false, frame = 0;
  let playing = !motion.matches && !compact.matches;
  let manual = false;

  function selectStage(next, animate) {
    index = next;
    links.forEach((link, i) => {
      if (i === index) link.setAttribute('aria-current', 'step');
      else link.removeAttribute('aria-current');
      if (i < index) link.classList.add('is-complete');
      else link.classList.remove('is-complete');
    });
    panels.forEach((panel, i) => {
      panel.hidden = i !== index;
      panel.classList.remove('is-animating');
    });
    if (animate && !motion.matches) panels[index].classList.add('is-animating');
    elapsed = 0;
    progress.style.transform = 'scaleX(0)';
    if (current) current.textContent = String(index + 1).padStart(2, '0') + ' / ' + String(panels.length).padStart(2, '0');
  }
  function updateControl() {
    toggle.textContent = playing ? 'Pause animation' : 'Play animation';
  }
  function stopFrame() {
    if (frame) cancelAnimationFrame(frame);
    frame = 0;
    last = 0;
  }
  function tick(now) {
    frame = 0;
    if (!playing || !visible || document.hidden) return;
    if (last) elapsed += Math.min(now - last, 100);
    last = now;
    if (elapsed >= duration) selectStage((index + 1) % panels.length, true);
    progress.style.transform = 'scaleX(' + (elapsed / duration) + ')';
    frame = requestAnimationFrame(tick);
  }
  function sync() {
    updateControl();
    if ((!playing && !manual) || !visible || document.hidden) root.classList.add('is-suspended');
    else root.classList.remove('is-suspended');
    if (playing && visible && !document.hidden) {
      if (!frame) frame = requestAnimationFrame(tick);
    } else stopFrame();
  }
  links.forEach((link, i) => {
    link.addEventListener('click', e => {
      if (e.button !== 0 || e.metaKey || e.ctrlKey || e.shiftKey || e.altKey) return;
      e.preventDefault();
      playing = false;
      manual = true;
      selectStage(i, true);
      sync();
    });
  });
  toggle.addEventListener('click', () => {
    playing = !playing;
    manual = false;
    if (playing && elapsed === 0 && !motion.matches) {
      panels[index].classList.remove('is-animating');
      void panels[index].offsetWidth;
      panels[index].classList.add('is-animating');
    }
    sync();
  });
  document.addEventListener('visibilitychange', sync);
  function motionChanged() { if (motion.matches || compact.matches) { playing = false; manual = false; } sync(); }
  motion.addEventListener('change', motionChanged);
  compact.addEventListener('change', motionChanged);
  // Keep autoplay from switching content while keyboard focus is on a step.
  root.querySelector('nav').addEventListener('focusin', () => { playing = false; manual = false; sync(); });
  root.classList.add('is-ready');
  controls.hidden = false;
  const hashIndex = panels.findIndex(panel => '#' + panel.id === location.hash);
  if (hashIndex >= 0) playing = false;
  selectStage(hashIndex >= 0 ? hashIndex : 0, false);
  sync();
  if ('IntersectionObserver' in window) {
    const observer = new IntersectionObserver(entries => {
      const wasVisible = visible;
      visible = entries[0].isIntersecting;
      if (visible && !wasVisible && playing && elapsed === 0 && !motion.matches) {
        panels[index].classList.add('is-animating');
      }
      sync();
    }, {threshold: 0.25});
    observer.observe(root);
  } else { visible = true; sync(); }
})();
