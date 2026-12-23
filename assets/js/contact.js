
document.addEventListener('DOMContentLoaded', function () {

  const form = document.getElementById('cs-form');
  const submitBtn = document.getElementById('cs-submit-btn');

  // ==========================================
  // CONTACT FORM VALIDATION
  // Only execute if the contact form exists
  // ==========================================

  if (form) {

    // Live validation clean-up
    form.querySelectorAll('input, textarea, select').forEach(el => {

      const clearInvalid = () => {
        el.classList.remove('is-invalid');
      };

      el.addEventListener('input', clearInvalid);
      el.addEventListener('change', clearInvalid);

      el.addEventListener('blur', () => {
        if (el.checkValidity()) {
          clearInvalid();
        }
      });

    });

    form.addEventListener('submit', function (e) {

      let hasError = false;

      const fullName = form.elements.namedItem('full-name');
      const email = form.elements.namedItem('email');
      const project = form.elements.namedItem('project');
      const number = form.elements.namedItem('number');
      const message = form.elements.namedItem('message');

      // Ensure all required form elements exist
      if (!fullName || !email || !project || !number || !message) {
        e.preventDefault();
        console.error('Contact form: Required fields are missing.');
        return;
      }

      // Reset validation states
      [fullName, email, project, number, message].forEach(f => {
        f.classList.remove('is-invalid');
      });

      // HTML5 validation
      [fullName, email, number, message].forEach(f => {
        if (!f.checkValidity()) {
          f.classList.add('is-invalid');
          hasError = true;
        }
      });

      // Validate project selection
      const allowedProjects = [
        'Mobile Development',
        'Web Development',
        'Game Development',
        'E-commerce',
        'Digital Marketing',
        'Others'
      ];

      if (!project.value || !allowedProjects.includes(project.value)) {
        project.classList.add('is-invalid');
        hasError = true;
      }

      // Extra email validation
      const emailPattern = /^\S+@\S+\.\S+$/;

      if (
        email.value.trim() &&
        !emailPattern.test(email.value.trim())
      ) {
        email.classList.add('is-invalid');
        hasError = true;
      }

      // Extra phone validation
      const phonePattern = /^[0-9+\- ]{10,15}$/;

      if (
        number.value.trim() &&
        !phonePattern.test(number.value.trim())
      ) {
        number.classList.add('is-invalid');
        hasError = true;
      }

      // Stop submission if validation fails
      if (hasError) {
        e.preventDefault();
        return;
      }

      // Prevent double submission
      if (form.dataset.submitting === 'true') {
        e.preventDefault();
        return;
      }

      form.dataset.submitting = 'true';

      if (submitBtn) {
        submitBtn.disabled = true;
      }

    });

    // Restore form state when navigating back
    window.addEventListener('pageshow', function () {
      delete form.dataset.submitting;

      if (submitBtn) {
        submitBtn.disabled = false;
      }
    });

  }

  // ==========================================
  // SUCCESS / ERROR MODAL
  // Independent of contact form availability
  // ==========================================

  const params = new URLSearchParams(window.location.search);
  const status = params.get('status');

  if (status !== 'success' && status !== 'error') {
    return;
  }

  const card = document.getElementById('statusModalCard');
  const icon = document.getElementById('statusIcon');
  const title = document.getElementById('statusTitle');
  const text = document.getElementById('statusText');
  const hint = document.getElementById('statusHint');
  const modalEl = document.getElementById('statusModal');

  // Prevent errors when modal HTML is unavailable
  if (!card || !icon || !title || !text || !hint || !modalEl) {
    return;
  }

  // Ensure Bootstrap is loaded
  if (
    typeof bootstrap === 'undefined' ||
    typeof bootstrap.Modal !== 'function'
  ) {
    console.warn('Contact form: Bootstrap Modal is unavailable.');
    return;
  }

  card.classList.remove('ci-success', 'ci-error');

  if (status === 'success') {

    card.classList.add('ci-success');

    icon.innerHTML = `
      <svg viewBox="0 0 24 24" fill="none">
        <path
          d="M20 6L9 17l-5-5"
          stroke="#16a34a"
          stroke-width="2.5"
          stroke-linecap="round"
          stroke-linejoin="round"
        />
      </svg>`;

    title.textContent = 'Message sent';

    text.innerHTML =
      'Thanks! Your query was sent successfully. Our team will reach out shortly.';

    hint.textContent =
      'You’ll also receive a copy in your inbox if applicable.';

  } else {

    card.classList.add('ci-error');

    icon.innerHTML = `
      <svg viewBox="0 0 24 24" fill="none">
        <path
          d="M6 6l12 12M18 6L6 18"
          stroke="#dc3545"
          stroke-width="2.5"
          stroke-linecap="round"
          stroke-linejoin="round"
        />
      </svg>`;

    title.textContent = 'Couldn’t send your message';

    text.innerHTML =
      'Something went wrong while sending your message. ' +
      'Please try again in a moment. You can also email us at ' +
      '<a href="mailto:contact@caroninfotech.com">' +
      'contact@caroninfotech.com</a> or call ' +
      '<a href="tel:+919872612298">+91 98726 12298</a>.';

    hint.textContent =
      'If the issue persists, contact us directly.';

  }

  // Initialize Bootstrap modal
  const modal = bootstrap.Modal.getOrCreateInstance(modalEl, {
    backdrop: true,
    keyboard: true
  });

  modalEl.addEventListener('hidden.bs.modal', () => {

    const url = new URL(window.location.href);

    url.searchParams.delete('status');

    window.history.replaceState(
      null,
      '',
      url.pathname + url.search + url.hash
    );

  }, { once: true });

  modal.show();

  // Automatically close success modal
  if (status === 'success') {

    setTimeout(() => {

      if (modalEl.classList.contains('show')) {
        modal.hide();
      }

    }, 4000);

  }

});
