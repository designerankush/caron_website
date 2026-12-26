(() => {
  'use strict';
  const form = document.getElementById('ci-contact-form');
  if (!form) return;
  const button = form.querySelector('.ci-contact__submit');
  const label = button.querySelector('[data-contact-label]');
  const status = document.getElementById('ci-contact-status');
  let submitting = false;
  const preview = form.dataset.preview === 'true';

  function showStatus(state, message, focus = true) {
    status.dataset.state = state;
    status.textContent = message;
    status.hidden = false;
    if (focus) status.focus({preventScroll: true});
  }
  function busy(value) {
    submitting = value;
    button.disabled = value;
    button.setAttribute('aria-busy', String(value));
    label.textContent = value ? 'Sending your message…' : 'Send my message';
  }
  const query = new URLSearchParams(window.location.search);
  if (query.get('status') === 'success') showStatus('success', 'Thank you! Your message was submitted successfully.', false);
  if (query.get('status') === 'error') showStatus('error', 'Your message could not be sent. Please try again or contact us directly.', false);

  form.addEventListener('submit', async event => {
    if (submitting) { event.preventDefault(); return; }
    if (!form.checkValidity()) { event.preventDefault(); form.reportValidity(); return; }
    if (!window.fetch || !window.FormData) return;
    event.preventDefault();
    status.hidden = true;
    busy(true);
    const controller = typeof AbortController === 'function' ? new AbortController() : null;
    const timeout = controller ? setTimeout(() => controller.abort(), 60000) : null;
    try {
      if (preview) {
        await new Promise(resolve => setTimeout(resolve, 850));
        showStatus('success', 'Preview complete. No email has been sent.');
        return;
      }
      const response = await fetch(form.action, {
        method: 'POST',
        body: new URLSearchParams(new FormData(form)),
        credentials: 'same-origin',
        redirect: 'follow',
        cache: 'no-store',
        headers: { 'Accept': 'application/json, text/html', 'X-Requested-With': 'XMLHttpRequest' },
        ...(controller ? { signal: controller.signal } : {})
      });
      if (!response.ok) throw new Error('http');
      const resultUrl = new URL(response.url, window.location.href);
      let accepted = false;
      let rejected = false;
      if ((response.headers.get('content-type') || '').includes('application/json')) {
        const data = await response.json();
        accepted = data.success === true || data.status === 'success';
        rejected = data.success === false || data.status === 'error';
      } else if (response.redirected && resultUrl.origin === window.location.origin) {
        const result = resultUrl.searchParams.get('status');
        rejected = result === 'error';
        accepted = result === 'success' || /^\/thank-you(?:\.php)?\/?$/.test(resultUrl.pathname);
      }
      if (rejected) {
        showStatus('error', 'Your message could not be sent. Please check your details or contact us directly.');
      } else if (accepted) {
        form.reset();
        showStatus('success', 'Thank you! Your message was submitted successfully. We look forward to speaking with you.');
      } else {
        showStatus('error', 'We could not confirm your submission. Please contact us directly rather than sending the same request again.');
      }
    } catch (error) {
      showStatus('error', 'We could not confirm your submission. Your message may have reached us. Please contact us directly before retrying.');
    } finally {
      if (timeout !== null) clearTimeout(timeout);
      busy(false);
    }
  });
  window.addEventListener('pageshow', () => { if (!submitting) busy(false); });
})();
