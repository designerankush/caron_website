let isSubmitting = false;
let noticeTimer;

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

form.addEventListener("submit", async (event) => {
  event.preventDefault();

  if (isSubmitting) return;

  notice.hidden = true;

  // Validate form
  if (!validateFile() || !form.checkValidity()) {
    form.reportValidity();
    return;
  }

  // Collect form data before disabling fields
  const formData = new FormData(form);
  const token = formData.get("cf-turnstile-response");

  const captchaError = form.querySelector("[data-cr-captcha-error]");

  // CAPTCHA validation
  if (typeof token !== "string" || !token.trim()) {
    if (captchaError) {
      captchaError.textContent = "Please complete the CAPTCHA verification.";

      captchaError.hidden = false;
      captchaError.focus();
    }

    return;
  }

  if (captchaError) captchaError.hidden = true;

  isSubmitting = true;

  // Disable all enabled form fields
  const fields = [
    ...form.querySelectorAll("input, select, textarea, button"),
  ].filter((field) => !field.disabled);

  fields.forEach((field) => {
    field.disabled = true;
  });

  // Show loading state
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
      showNotice("Please complete a fresh CAPTCHA verification and try again.");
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
    // Enable fields again
    fields.forEach((field) => {
      field.disabled = false;
    });

    isSubmitting = false;

    form.classList.remove("is-submitting");
    form.removeAttribute("aria-busy");

    submit.classList.remove("is-loading");
    label.textContent = normal;

    // Reset only the career CAPTCHA
    if (window.turnstile) {
      try {
        window.turnstile.reset("#ci-career-captcha");
      } catch (error) {
        console.warn("CAPTCHA reset unavailable.");
      }
    }
  }
});
