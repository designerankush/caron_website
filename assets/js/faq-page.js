(() => {
  'use strict';
  const faq = document.querySelector('.ci-faq');
  if (!faq) return;
  const search = faq.querySelector('#ci-faq-search');
  const searchWrap = faq.querySelector('.ci-faq__search');
  const clear = faq.querySelector('[data-faq-clear]');
  const reset = faq.querySelector('[data-faq-reset]');
  const result = faq.querySelector('[data-faq-result]');
  const empty = faq.querySelector('[data-faq-empty]');
  const groups = [...faq.querySelectorAll('[data-faq-group]')];
  const nav = [...faq.querySelectorAll('.ci-faq__nav a[data-faq-filter]')];
  const filters = [...faq.querySelectorAll('[data-faq-filter]')];
  if (!search || !searchWrap || !result || !empty || !groups.length) return;
  const known = groups.map(group => group.dataset.faqGroup);
  const params = new URLSearchParams(location.search);
  let active = known.includes(params.get('cat')) ? params.get('cat') : 'all';
  const normalise = text => text.toLowerCase().normalize('NFKD').replace(/[\u0300-\u036f]/g, '').trim();
  const entries = groups.map(group => ({
    group, items: [...group.querySelectorAll('[data-faq-item]')].map(item => ({
      item, text: normalise(item.textContent)
    }))
  }));
  function update() {
    const words = normalise(search.value).split(/\s+/).filter(Boolean);
    let total = 0;
    entries.forEach(({group, items}) => {
      let count = 0;
      items.forEach(({item,text}) => {
        const match = (active === 'all' || active === group.dataset.faqGroup) && words.every(word => text.includes(word));
        item.hidden = !match;
        if (match) count++;
      });
      group.hidden = count === 0;
      group.querySelector('[data-faq-count]').textContent = count + (count === 1 ? ' question' : ' questions');
      total += count;
    });
    nav.forEach(link => {
      if (link.dataset.faqFilter === active) link.setAttribute('aria-current','true');
      else link.removeAttribute('aria-current');
    });
    const selected = nav.find(link => link.dataset.faqFilter === active);
    result.textContent = total + (total === 1 ? ' question' : ' questions') + ' · ' + (active === 'all' ? 'All topics' : selected.querySelector('span').textContent);
    empty.hidden = total !== 0;
    clear.hidden = !search.value;
  }
  function choose(slug, scroll) {
    active = known.includes(slug) ? slug : 'all';
    update();
    if (scroll) faq.querySelector('#ci-faq-list').scrollIntoView({behavior:matchMedia('(prefers-reduced-motion: reduce)').matches?'instant':'smooth',block:'start'});
  }
  filters.forEach(link => link.addEventListener('click', event => {
    if (event.button !== 0 || event.metaKey || event.ctrlKey || event.shiftKey || event.altKey) return;
    event.preventDefault();
    // Quick links jump to relevant answers, clearing an unrelated search.
    if (!link.closest('.ci-faq__nav')) search.value = '';
    choose(link.dataset.faqFilter, !link.closest('.ci-faq__nav'));
  }));
  search.addEventListener('input', () => { active = 'all'; update(); });
  clear.addEventListener('click', () => { search.value = ''; update(); search.focus(); });
  reset.addEventListener('click', () => { search.value = ''; choose('all',false); search.focus(); });
  searchWrap.hidden = false;
  update();
})();
