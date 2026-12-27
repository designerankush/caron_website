/* Progressive process tabs; content remains available if JS fails. */
(() => {
  'use strict';
  for(const root of document.querySelectorAll('[data-ci-process]')){
    const nav=root.querySelector('[data-ci-phase-tabs]');
    const tabs=[...root.querySelectorAll('[data-ci-phase-tab]')];
    const panels=[...root.querySelectorAll('[data-ci-phase]')];
    if(!nav||!tabs.length||tabs.length!==panels.length) continue;
    const map=new Map(panels.map(panel=>[panel.dataset.ciPhase,panel]));
    if(tabs.some(tab=>!map.has(tab.dataset.ciPhaseTab))) continue;
    nav.setAttribute('role','tablist');
    nav.setAttribute('aria-orientation','vertical');
    tabs.forEach(tab=>{
      tab.setAttribute('role','tab');
      const panel=map.get(tab.dataset.ciPhaseTab);
      panel.setAttribute('role','tabpanel');
      panel.setAttribute('aria-labelledby',tab.id);
      panel.tabIndex=0;
    });
    const controls=root.querySelector('[data-ci-process-nav]');
    const prev=root.querySelector('[data-ci-phase-prev]');
    const next=root.querySelector('[data-ci-phase-next]');
    const position=root.querySelector('[data-ci-phase-position]');
    const play=root.querySelector('[data-ci-phase-autoplay]');
    const playIcon=root.querySelector('[data-ci-phase-autoplay-icon]');
    const motion=window.matchMedia('(prefers-reduced-motion: reduce)');
    const rotationDelay=8000;
    let active=0, timer=null, inView=false, hovered=false, paused=motion.matches;
    function clearRotation(){
      if(timer!==null){window.clearTimeout(timer);timer=null;}
    }
    function canRotate(){
      return !paused && !hovered && inView && !document.hidden &&
        (!root.contains(document.activeElement)||document.activeElement===play) &&
        root.getClientRects().length>0;
    }
    function schedule(){
      clearRotation();
      if(canRotate()) timer=window.setTimeout(()=>{
        timer=null;
        if(canRotate())activate((active+1)%tabs.length,false,true);
      },rotationDelay);
    }
    function updatePlay(){
      if(!play)return;
      const label=paused?'Play automatic stages':'Pause automatic stages';
      play.setAttribute('aria-label',label);
      play.title=label;
      if(playIcon)playIcon.textContent=paused?'▶':'Ⅱ';
    }
    function activate(index,focus,automatic=false){
      active=index;
      tabs.forEach((tab,i)=>{
        const selected=index===i;
        tab.setAttribute('aria-selected',String(selected));
        tab.tabIndex=selected?0:-1;
        const panel=map.get(tab.dataset.ciPhaseTab);
        panel.hidden=!selected;
        panel.classList.remove('is-entering');
        if(selected) panel.classList.add('is-entering');
      });
      if(prev) prev.disabled=index===0;
      if(next) next.disabled=index===tabs.length-1;
      if(position){
        position.setAttribute('aria-live',automatic?'off':'polite');
        position.textContent=(index+1)+' of '+tabs.length;
      }
      if(focus)tabs[index].focus();
      schedule();
    }
    tabs.forEach((tab,i)=>{
      tab.addEventListener('click',()=>activate(i,false));
      tab.addEventListener('keydown',event=>{
        let next;
        if(event.key==='ArrowRight'||event.key==='ArrowDown')next=(i+1)%tabs.length;
        else if(event.key==='ArrowLeft'||event.key==='ArrowUp')next=(i-1+tabs.length)%tabs.length;
        else if(event.key==='Home')next=0;
        else if(event.key==='End')next=tabs.length-1;
        else return;
        event.preventDefault();activate(next,true);
      });
    });
    if(prev) prev.addEventListener('click',()=>{if(active>0)activate(active-1,true)});
    if(next) next.addEventListener('click',()=>{if(active<tabs.length-1)activate(active+1,true)});
    root.classList.add('is-ready');activate(0,false);nav.hidden=false;
    if(controls) controls.hidden=false;
    updatePlay();
    if(play)play.addEventListener('click',()=>{
      paused=!paused;
      updatePlay();
      schedule();
    });
    root.addEventListener('pointerenter',event=>{
      if(event.pointerType==='mouse'||event.pointerType==='pen'){hovered=true;clearRotation();}
    });
    root.addEventListener('pointerleave',event=>{
      if(event.pointerType==='mouse'||event.pointerType==='pen'){hovered=false;schedule();}
    });
    root.addEventListener('focusin',schedule);
    root.addEventListener('focusout',()=>window.setTimeout(schedule,0));
    document.addEventListener('visibilitychange',schedule);
    const motionChanged=event=>{if(event.matches)paused=true;updatePlay();schedule();};
    if(motion.addEventListener)motion.addEventListener('change',motionChanged);
    else if(motion.addListener)motion.addListener(motionChanged);
    if('IntersectionObserver' in window){
      const observer=new IntersectionObserver(entries=>{
        const entry=entries[0];
        inView=entry.isIntersecting&&entry.intersectionRatio>=.15;
        schedule();
      },{threshold:[0,.15]});
      observer.observe(root);
    }else{
      function checkView(){
        const rect=root.getBoundingClientRect();
        inView=rect.bottom>0&&rect.top<window.innerHeight&&root.getClientRects().length>0;
        schedule();
      }
      window.addEventListener('scroll',checkView,{passive:true});
      window.addEventListener('resize',checkView);
      checkView();
    }
  }
})();

// Service dropdown: production navigates to clean URLs; the offline preview handles page switching.
(() => {
  'use strict';
  for(const select of document.querySelectorAll('[data-ci-service-switch]')){
    if(select.closest('[data-preview-service]')) continue;
    select.addEventListener('change',()=>{
      const path=select.value;
      if(path!==select.dataset.currentService && /^\/[a-z0-9-]+$/.test(path) && [...select.options].some(option=>option.value===path)){
        window.location.assign(path);
      }
    });
    // Restore the displayed page on browser back/forward navigation.
    window.addEventListener('pageshow',()=>{select.value=select.dataset.currentService});
  }
})();
