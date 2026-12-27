(() => {
  'use strict';
  const filter=document.querySelector('[data-cr-filter]');
  if (filter) {
    const cards=[...document.querySelectorAll('[data-cr-job]')];
    const count=document.querySelector('[data-cr-count]');
    const empty=document.querySelector('[data-cr-empty]');
    function render(updateUrl=true) {
      const params=new FormData(filter);
      const q=(params.get('q')||'').trim().toLowerCase();
      let n=0;
      cards.forEach(card=>{
        const matches=(!q || card.dataset.search.toLowerCase().includes(q))
          && ['dept','loc','type','exp'].every(k=>!params.get(k)||card.dataset[k]===params.get(k));
        card.hidden=!matches;
        if(matches)n++;
      });
      count.textContent=n+' '+(n===1?'position':'positions')+' available';
      empty.hidden=n!==0;
      if(updateUrl && !document.documentElement.hasAttribute('data-preview')){
        const url=new URL(location.href);
        ['q','dept','loc','type','exp'].forEach(k=>{const v=params.get(k);if(v)url.searchParams.set(k,v);else url.searchParams.delete(k)});
        history.replaceState(null,'',url);
      }
    }
    filter.addEventListener('input',()=>render());
    filter.addEventListener('change',()=>render());
    filter.addEventListener('submit',e=>{e.preventDefault();render()});
    document.querySelectorAll('[data-cr-clear]').forEach(a=>a.addEventListener('click',e=>{
      e.preventDefault(); [...filter.elements].forEach(el=>{if(el.name)el.value=''});
      render();
    }));
    render(false);
  }
  document.querySelectorAll('[data-cr-apply]').forEach(form=>{
    const resume=form.elements.resume;
    const filename=form.querySelector('[data-cr-filename]');
    const error=form.querySelector('[data-cr-file-error]');
    const submit=form.querySelector('button[type=submit]');
    const label=form.querySelector('[data-cr-submit-label]');
    const normal=label.textContent;
    function validateFile(){
      let message='';const file=resume.files[0];
      if(file && (!/\.(pdf|doc|docx)$/i.test(file.name)||file.size===0||file.size>5*1024*1024))message='Choose a PDF, DOC or DOCX file between 1 byte and 5 MB.';
      resume.setCustomValidity(message);
      error.textContent=message;error.hidden=!message;
      filename.textContent=file?file.name:'Choose your resume';
      return !message;
    }
    resume.addEventListener('change',validateFile);
    form.addEventListener('submit',event=>{
      if(!validateFile()||!form.checkValidity()){event.preventDefault();form.reportValidity();return}
      if(document.documentElement.hasAttribute('data-preview')){
        event.preventDefault();alert('Preview only — no application or resume was sent.');return;
      }
      const captchaError=form.querySelector('[data-cr-captcha-error]');
      const token=new FormData(form).get('cf-turnstile-response');
      if(captchaError && (typeof token!=='string'||!token.trim())){
        event.preventDefault();
        captchaError.textContent='Please complete the CAPTCHA verification.';
        captchaError.hidden=false;
        captchaError.focus();
        return;
      }
      if(captchaError)captchaError.hidden=true;
      submit.disabled=true;label.textContent='Submitting application…';
    });
    window.addEventListener('pageshow',()=>{submit.disabled=false;label.textContent=normal});
  });
  const notice=document.querySelector('[data-cr-status]');
  if(notice){
    if(notice.dataset.crStatus==='success')window.setTimeout(()=>{notice.hidden=true},7000);
    const url=new URL(location.href);url.searchParams.delete('status');history.replaceState(null,'',url);
  }
})();
