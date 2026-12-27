(() => {
  'use strict';
  const root=document.querySelector('[data-ci-blog-detail]');
  if(!root)return;
  const body=root.querySelector('[data-ci-blog-body]');
  const toc=root.querySelector('[data-ci-blog-toc]');
  const list=root.querySelector('[data-ci-blog-toc-list]');
  const progress=root.querySelector('[data-ci-blog-progress]');
  const headings=body?[...body.querySelectorAll('h2,h3')]:[];
  const links=[];
  const used=new Set([...document.querySelectorAll('[id]')].map(el=>el.id));
  if(headings.length && toc && list){
    headings.forEach((heading,i)=>{
      if(!heading.id || document.getElementById(heading.id)!==heading){
        const base='article-'+(heading.textContent.toLowerCase().trim().replace(/[^a-z0-9]+/g,'-').replace(/^-|-$/g,'')||String(i+1));
        let id=base,n=2;
        while(used.has(id))id=base+'-'+n++;
        heading.id=id;used.add(id);
      }
      const li=document.createElement('li');
      if(heading.tagName==='H3')li.className='is-sub';
      const a=document.createElement('a');
      a.href='#'+encodeURIComponent(heading.id);
      a.textContent=heading.textContent.trim();
      li.appendChild(a);list.appendChild(li);links.push(a);
    });
    toc.hidden=false;
  }
  let pending=false;
  function update(){
    pending=false;
    if(body && progress){
      const rect=body.getBoundingClientRect();
      const usable=Math.max(1,rect.height-window.innerHeight+160);
      const amount=Math.max(0,Math.min(1,(120-rect.top)/usable));
      progress.style.transform='scaleX('+amount+')';
    }
    let active=-1;
    headings.forEach((h,i)=>{if(h.getBoundingClientRect().top<=160)active=i});
    links.forEach((a,i)=>{
      if(i===active)a.setAttribute('aria-current','location');
      else a.removeAttribute('aria-current');
    });
  }
  function requestUpdate(){if(!pending){pending=true;requestAnimationFrame(update)}}
  window.addEventListener('scroll',requestUpdate,{passive:true});
  window.addEventListener('resize',requestUpdate);
  update();
  const copy=root.querySelector('[data-ci-blog-copy]');
  const status=root.querySelector('[data-ci-blog-copy-status]');
  if(copy && status)copy.addEventListener('click',async()=>{
    try{await navigator.clipboard.writeText(copy.dataset.url);status.textContent='Link copied.'}
    catch{status.textContent='Unable to copy. Copy the article URL from your browser.'}
  });
})();
