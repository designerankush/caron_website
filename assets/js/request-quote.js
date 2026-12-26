document.addEventListener("DOMContentLoaded", function () {
  const form = document.getElementById("ci-quote-form");
  if (!form) return;
  const submitBtn = form.querySelector(".ci-quote__submit");
  const notice = document.getElementById("ci-quote-notice");

  if (!submitBtn || !notice) return;
  const originalButton = submitBtn.innerHTML;

  let isSubmitting = false;
  let noticeTimer;

  const messages = {
    sent: "Thank you! Your quote request has been submitted successfully.",
    invalid: "Please complete all fields with valid details and try again.", 
    error: "We could not send your request. Please try again.", 
    wait: "Please wait a moment before sending another request.",
    unknown:
      "We could not confirm your submission. Please contact us directly before trying again.",
  };

  // Show success or error message
  function showNotice(status, message) {
    clearTimeout(noticeTimer);

    notice.dataset.status = status;
    notice.textContent = message;
    notice.hidden = false;

    // Automatically hide success message
    if (status === "sent") {
      noticeTimer = setTimeout(() => {
        notice.hidden = true;
      }, 5000);
    }
  }

  // Hide existing PHP success notice
  if (!notice.hidden && notice.dataset.status === "sent") {
    noticeTimer = setTimeout(() => {
      notice.hidden = true;
    }, 5000);
  }

  // AJAX form submission
  form.addEventListener("submit", async function (event) {
    event.preventDefault();

    // Prevent duplicate submission
    if (isSubmitting) return;

    // Browser validation
    if (!form.checkValidity()) {
      form.reportValidity();
      return;
    }

    isSubmitting = true;

    clearTimeout(noticeTimer);
    notice.hidden = true;

    // IMPORTANT:
    // Capture form values BEFORE disabling fields.
    const formData = new FormData(form);

    // Get currently enabled form controls
    const controls = Array.from(
      form.querySelectorAll("input, select, textarea, button")
    ).filter((control) => !control.disabled);

    // Disable all form controls
    controls.forEach((control) => {
      control.disabled = true;
    });

    // Show loading state
    form.classList.add("ci-quote--loading");
    form.setAttribute("aria-busy", "true");
    submitBtn.innerHTML = `
            <span class="ci-quote__loader" aria-hidden="true"></span>
            <span>Submitting your request...</span>
        `;

    try {
      const response = await fetch(form.action, {
        method: "POST",

        body: new URLSearchParams(formData),
        credentials: "same-origin", 
        redirect: "follow", 
        cache: "no-store", 
        headers: {
          Accept: "application/json, text/html", 
          "X-Requested-With": "XMLHttpRequest",
        },
      });

      let status = "";
      let serverMessage = "";
      const contentType = response.headers.get("content-type") || "";

      // Handle AJAX JSON response
      if (contentType.includes("application/json")) {
        const data = await response.json();

        status = data.quote_status || data.status || "";
        serverMessage = typeof data.message === "string" ? data.message : "";

        if (data.success === true || data.ok === true || status === "success") {
          status = "sent";
        } else if (!status && (data.success === false || data.ok === false)) {
          status = "error";
        }
      } else if (response.redirected) {
        // Support existing PHP redirect response
        const resultUrl = new URL(response.url, window.location.href);
        if (resultUrl.origin === window.location.origin) {
          status = resultUrl.searchParams.get("quote_status");
        }
      }

      // Successful submission
      if (response.ok && status === "sent") {
        form.reset();

        showNotice("sent", messages.sent);
      } else if (["invalid", "error", "wait"].includes(status)) {
        showNotice(status, serverMessage || messages[status]);
      } else {
        // Do not report success for an unknown response
        showNotice("error", messages.unknown);
      }
    } catch (error) {
      showNotice("error", messages.unknown);
    } finally {
      // Restore original enabled controls
      controls.forEach((control) => {
        control.disabled = false;
      });

      // Remove loading state
      form.classList.remove("ci-quote--loading");
      form.setAttribute("aria-busy", "false");

      // Restore original button
      submitBtn.innerHTML = originalButton;

      isSubmitting = false;
      if (window.turnstile) {
        try { window.turnstile.reset("#ci-quote-captcha"); } catch (_) {}
      }
    }
  });
});
