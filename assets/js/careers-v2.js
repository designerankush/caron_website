(() => {
  "use strict";

  /* ==========================================
     CAREER LISTING FILTERS
  ========================================== */

  const filter = document.querySelector("[data-cr-filter]");

  if (filter) {
    const cards = [...document.querySelectorAll("[data-cr-job]")];

    const count = document.querySelector("[data-cr-count]");
    const empty = document.querySelector("[data-cr-empty]");

    function render(updateUrl = true) {
      const params = new FormData(filter);

      const q = (params.get("q") || "").trim().toLowerCase();

      let n = 0;

      cards.forEach((card) => {
        const matches =
          (!q || card.dataset.search.toLowerCase().includes(q)) &&
          ["dept", "loc", "type", "exp"].every(
            (key) => !params.get(key) || card.dataset[key] === params.get(key)
          );

        card.hidden = !matches;

        if (matches) n++;
      });

      if (count) {
        count.textContent =
          n + " " + (n === 1 ? "position" : "positions") + " available";
      }

      if (empty) empty.hidden = n !== 0;

      if (updateUrl) {
        const url = new URL(location.href);

        ["q", "dept", "loc", "type", "exp"].forEach((key) => {
          const value = params.get(key);

          if (value) {
            url.searchParams.set(key, value);
          } else {
            url.searchParams.delete(key);
          }
        });

        history.replaceState(null, "", url);
      }
    }

    filter.addEventListener("input", () => render());

    filter.addEventListener("change", () => render());

    filter.addEventListener("submit", (event) => {
      event.preventDefault();
      render();
    });

    document.querySelectorAll("[data-cr-clear]").forEach((link) => {
      link.addEventListener("click", (event) => {
        event.preventDefault();

        [...filter.elements].forEach((field) => {
          if (field.name) field.value = "";
        });

        render();
      });
    });

    render(false);
  }

  /* ==========================================
     CAREER APPLICATION FORM
  ========================================== */

  const form = document.querySelector("[data-cr-apply]");

  if (!form) return;

  const resume = form.elements.resume;

  const filename = form.querySelector("[data-cr-filename]");
  const fileError = form.querySelector("[data-cr-file-error]");
  const captchaError = form.querySelector("[data-cr-captcha-error]");

  const submit = form.querySelector('button[type="submit"]');
  const label = form.querySelector("[data-cr-submit-label]");

  if (!resume || !submit || !label || !filename || !fileError) {
    console.error("Career application: required form elements missing.");
    return;
  }

  const normalLabel = label.textContent;

  let isSubmitting = false;
  let noticeTimer = null;

  /* ==========================================
     SUCCESS / ERROR MESSAGE
  ========================================== */

  const notice = document.createElement("div");

  notice.className = "cr-notice";
  notice.setAttribute("role", "status");
  notice.setAttribute("aria-live", "polite");
  notice.hidden = true;

  submit.insertAdjacentElement("afterend", notice);

  function showNotice(message, success = false) {
    clearTimeout(noticeTimer);

    notice.className = "cr-notice " + (success ? "cr-success" : "cr-error");

    notice.textContent = message;
    notice.hidden = false;

    if (success) {
      noticeTimer = setTimeout(() => {
        notice.hidden = true;
      }, 7000);
    }
  }

  /* ==========================================
     RESUME VALIDATION
  ========================================== */

  function validateFile() {
    const file = resume.files[0];

    let message = "";

    if (file) {
      const allowed = /\.(pdf|doc|docx)$/i.test(file.name);

      if (!allowed || file.size === 0 || file.size > 5 * 1024 * 1024) {
        message = "Please upload a PDF, DOC or DOCX file up to 5 MB.";
      }
    }

    resume.setCustomValidity(message);

    fileError.textContent = message;
    fileError.hidden = !message;
    filename.textContent = file ? file.name : "Choose your resume";
    return !message;
  }

  resume.addEventListener("change", validateFile);

  /* ==========================================
     AJAX SUBMISSION
  ========================================== */
  form.addEventListener("submit", async (event) => {
    event.preventDefault();

    if (isSubmitting) return;

    clearTimeout(noticeTimer);
    notice.hidden = true;

    if (!validateFile() || !form.checkValidity()) {
      form.reportValidity();
      return;
    }

    // Capture values BEFORE disabling fields
    const formData = new FormData(form);

    const token = formData.get("cf-turnstile-response");

    if (typeof token !== "string" || !token.trim()) {
      if (captchaError) {
        captchaError.textContent = "Please complete the CAPTCHA verification.";
        captchaError.hidden = false;
        captchaError.focus();
      } else {
        showNotice("Please complete the CAPTCHA verification.");
      }
      return;
    }

    if (captchaError) {
      captchaError.hidden = true;
    }

    isSubmitting = true;

    // Disable all currently enabled form controls
    const fields = [
      ...form.querySelectorAll("input, select, textarea, button"),
    ].filter((field) => !field.disabled);

    fields.forEach((field) => {
      field.disabled = true;
    });

    form.classList.add("is-submitting");
    form.setAttribute("aria-busy", "true");
    submit.classList.add("is-loading");
    label.textContent = "Submitting application…";

    try {
      const response = await fetch(form.action, {
        method: "POST",
        body: formData,
        credentials: "same-origin",
        redirect: "follow",
      });

      const result = new URL(response.url);
      const status = result.searchParams.get("status");

      if (
        response.ok &&
        response.redirected &&
        result.origin === window.location.origin &&
        /^\/career(?:\.php)?\/?$/.test(result.pathname) &&
        status === "success"
      ) {
        form.reset();
        validateFile();
        showNotice(
          "Thank you! Your application has been submitted successfully.",
          true
        );
      } else if (status === "captcha") {
        showNotice(
          "Please complete a fresh CAPTCHA verification and try again."
        );
      } else if (status === "error") {
        showNotice("Unable to submit your application. Please try again.");
      } else {
        showNotice(
          "We could not confirm your submission. Please contact HR before trying again."
        );
      }
    } catch (error) {
      showNotice(
        "We could not confirm your submission. Please contact HR before trying again."
      );
    } finally {
      // Restore all form controls
      fields.forEach((field) => {
        field.disabled = false;
      });

      isSubmitting = false;

      form.classList.remove("is-submitting");
      form.removeAttribute("aria-busy");
      submit.classList.remove("is-loading");
      label.textContent = normalLabel;

      // Reset ONLY the career CAPTCHA
      if (window.turnstile) {
        try {
          window.turnstile.reset("#ci-career-captcha");
        } catch (error) {
          console.warn("Career CAPTCHA reset unavailable.");
        }
      }
    }
  });

  /* ==========================================
     FALLBACK PHP STATUS MESSAGE
  ========================================== */
  const phpNotice = document.querySelector("[data-cr-status]");
  if (phpNotice) {
    if (phpNotice.dataset.crStatus === "success") {
      setTimeout(() => {
        phpNotice.hidden = true;
      }, 7000);
    }

    const url = new URL(window.location.href);
    url.searchParams.delete("status");
    history.replaceState(null, "", url);
  }
})();
