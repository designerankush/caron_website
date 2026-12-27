(() => {
  'use strict';
  const page = document.querySelector('.ci-service');
  if (!page) return;
  const filters = page.querySelector('[data-ci-service-filters]');
  const buttons = [...page.querySelectorAll('[data-ci-filter]')];
  const cards = [...page.querySelectorAll('[data-ci-service-category]')];
  const count = page.querySelector('[data-ci-service-count]');
  const reduced = matchMedia('(prefers-reduced-motion: reduce)');
  const explorer = page.querySelector('[data-ci-explorer]');
  const picker = page.querySelector('[data-ci-picker]');
  const picks = [...page.querySelectorAll('[data-ci-service-pick]')];
  const pickerCount = page.querySelector('[data-ci-picker-count]');
  if (filters && buttons.length && cards.length && count && explorer && picker && pickerCount && picks.length === cards.length) {
    let selected = -1;
    function select(index, animate) {
      if (!cards[index] || picks[index].hidden) return;
      if (selected === index && !cards[index].hidden) return;
      selected = index;
      cards.forEach((card,i) => {
        card.hidden = i !== selected;
        card.classList.remove('is-entering');
        picks[i].setAttribute('aria-pressed', String(i === selected));
      });
      if (animate && !reduced.matches) {
        void cards[selected].offsetWidth;
        cards[selected].classList.add('is-entering');
      }
    }
    function filter(category, animate) {
      let visible = 0, first = -1;
      picks.forEach((pick,i) => {
        const show = category === 'all' || cards[i].dataset.ciServiceCategory === category;
        pick.hidden = !show;
        if (show) {
          visible++;
          if (first < 0) first = i;
        }
      });
      buttons.forEach(button => button.setAttribute('aria-pressed', String(button.dataset.ciFilter === category)));
      count.textContent = visible + (visible === 1 ? ' service' : ' services');
      pickerCount.textContent = count.textContent;
      if (first >= 0) select(selected >= 0 && !picks[selected].hidden ? selected : first, animate);
    }
    buttons.forEach(button => button.addEventListener('click', () => filter(button.dataset.ciFilter, true)));
    picks.forEach((pick,i) => pick.addEventListener('click', () => select(i, true)));
    picker.hidden = false;
    explorer.classList.add('is-ready');
    filters.hidden = false;
    filter('all', false);
  }
  // Search and filter the technology directory; all rows remain available without JS.
  const stack = page.querySelector('[data-ci-stack-directory]');
  if (stack) {
    const stackControls = stack.querySelector('[data-ci-stack-controls]');
    const stackFilters = [...stack.querySelectorAll('[data-ci-stack-filter]')];
    const stackCards = [...stack.querySelectorAll('[data-ci-stack-group]')];
    const stackSearch = stack.querySelector('[data-ci-stack-search]');
    const stackResults = stack.querySelector('[data-ci-stack-results]');
    const stackEmpty = stack.querySelector('[data-ci-stack-empty]');
    const stackReset = stack.querySelector('[data-ci-stack-reset]');
    let activeGroup = 'all';
    const normalize = text => text.trim().toLowerCase();
    function updateStack() {
      const query = normalize(stackSearch.value);
      let visible = 0;
      stackCards.forEach(card => {
        const matching = !query || normalize(card.textContent).includes(query);
        const show = (activeGroup === 'all' || card.dataset.ciStackGroup === activeGroup) && matching;
        card.hidden = !show;
        if (show) visible++;
        card.querySelectorAll('li').forEach(item => {
          item.classList.toggle('is-stack-match', Boolean(query && normalize(item.textContent).includes(query)));
        });
      });
      stackFilters.forEach(button => button.setAttribute('aria-pressed', String(button.dataset.ciStackFilter === activeGroup)));
      stackResults.textContent = visible + (visible === 1 ? ' technology stack' : ' technology stacks');
      stackEmpty.hidden = visible !== 0;
    }
    stackFilters.forEach(button => button.addEventListener('click', () => {
      activeGroup = button.dataset.ciStackFilter;
      updateStack();
    }));
    stackSearch.addEventListener('input', updateStack);
    stackReset.addEventListener('click', () => {
      activeGroup = 'all';
      stackSearch.value = '';
      updateStack();
      stackSearch.focus();
    });
    updateStack();
    stackControls.hidden = false;
  }
  const reviews = page.querySelector('[data-ci-review-track]');
  const controls = page.querySelector('[data-ci-review-controls]');
  const prev = page.querySelector('[data-ci-review-prev]');
  const next = page.querySelector('[data-ci-review-next]');
  if (reviews && controls && prev && next) {
    function update() {
      const max = reviews.scrollWidth - reviews.clientWidth;
      prev.disabled = reviews.scrollLeft <= 2;
      next.disabled = reviews.scrollLeft >= max - 2;
      controls.hidden = max <= 2;
    }
    function move(direction) {
      const first = reviews.querySelector('.ci-service__review');
      if (!first) return;
      const gap = parseFloat(getComputedStyle(reviews).columnGap) || 0;
      reviews.scrollBy({ left: direction * (first.getBoundingClientRect().width + gap), behavior: reduced.matches ? 'auto' : 'smooth' });
    }
    prev.addEventListener('click', () => move(-1));
    next.addEventListener('click', () => move(1));
    reviews.addEventListener('scroll', update, {passive:true});
    window.addEventListener('resize', update);
    if ('ResizeObserver' in window) new ResizeObserver(update).observe(reviews);
    update();
  }
})();
