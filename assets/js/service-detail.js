/* Service process tabs with automatic progress animation */
(() => {
  "use strict";

  for (const root of document.querySelectorAll("[data-ci-process]")) {
    const nav = root.querySelector("[data-ci-phase-tabs]");
    const tabs = [...root.querySelectorAll("[data-ci-phase-tab]")];
    const panels = [...root.querySelectorAll("[data-ci-phase]")];

    if (!nav || !tabs.length || tabs.length !== panels.length) continue;

    const map = new Map(panels.map((panel) => [panel.dataset.ciPhase, panel]));

    if (tabs.some((tab) => !map.has(tab.dataset.ciPhaseTab))) continue;

    nav.setAttribute("role", "tablist");
    nav.setAttribute("aria-orientation", "vertical");

    tabs.forEach((tab) => {
      tab.setAttribute("role", "tab");

      const panel = map.get(tab.dataset.ciPhaseTab);

      panel.setAttribute("role", "tabpanel");
      panel.setAttribute("aria-labelledby", tab.id);
      panel.tabIndex = 0;
    });

    const controls = root.querySelector("[data-ci-process-nav]");
    const prev = root.querySelector("[data-ci-phase-prev]");
    const next = root.querySelector("[data-ci-phase-next]");
    const position = root.querySelector("[data-ci-phase-position]");
    const play = root.querySelector("[data-ci-phase-autoplay]");
    const playIcon = root.querySelector("[data-ci-phase-autoplay-icon]");

    const motion = window.matchMedia("(prefers-reduced-motion: reduce)");

    // Automatic slide duration
    const rotationDelay = 8000;

    let active = 0;
    let timer = null;
    let paused = motion.matches;
    let progressAnimation = null;
    let running = false;

    // Create animated progress indicators
    const indicators = tabs.map((tab) => {
      const track = document.createElement("span");
      const fill = document.createElement("span");

      track.setAttribute("aria-hidden", "true");

      Object.assign(track.style, {
        position: "absolute",
        left: "10px",
        right: "10px",
        bottom: "4px",
        height: "3px",
        borderRadius: "3px",
        overflow: "hidden",
        background: "rgba(16,175,198,.16)",
        pointerEvents: "none",
        display: "none",
      });

      Object.assign(fill.style, {
        display: "block",
        width: "100%",
        height: "100%",
        borderRadius: "inherit",
        background: "var(--ci-accent, #10afc6)",
        transform: "scaleX(0)",
        transformOrigin: "left center",
      });

      track.appendChild(fill);
      tab.appendChild(track);

      return { track, fill };
    });

    function resetProgress() {
      if (progressAnimation) {
        progressAnimation.cancel();
        progressAnimation = null;
      }

      indicators.forEach(({ track, fill }, i) => {
        track.style.display = i === active ? "block" : "none";
        fill.style.transform = "scaleX(0)";
        fill.style.transition = "none";
      });
    }

    function startProgress() {
      const fill = indicators[active].fill;

      if (typeof fill.animate === "function") {
        progressAnimation = fill.animate(
          [{ transform: "scaleX(0)" }, { transform: "scaleX(1)" }],
          {
            duration: rotationDelay,
            easing: "linear",
            fill: "forwards",
          }
        );
      } else {
        void fill.offsetWidth;

        fill.style.transition = "transform " + rotationDelay + "ms linear";

        fill.style.transform = "scaleX(1)";
      }
    }

    function clearRotation() {
      if (timer !== null) {
        window.clearTimeout(timer);
        timer = null;
      }

      running = false;
      resetProgress();
    }

    function canRotate() {
      const bounds = root.getBoundingClientRect();
      const focus = document.activeElement;

      const keyboardReading =
        focus &&
        focus !== play &&
        root.contains(focus) &&
        focus.matches(":focus-visible");

      return (
        !paused &&
        !document.hidden &&
        !keyboardReading &&
        root.getClientRects().length > 0 &&
        bounds.bottom > 0 &&
        bounds.top <
          (window.innerHeight || document.documentElement.clientHeight)
      );
    }

    function schedule() {
      clearRotation();

      if (paused) return;

      running = canRotate();

      if (running) startProgress();

      timer = window.setTimeout(() => {
        timer = null;

        if (running && canRotate()) {
          activate((active + 1) % tabs.length, false, true);
        } else {
          schedule();
        }
      }, rotationDelay);
    }

    function updatePlay() {
      if (!play) return;

      const label = paused ? "Play automatic stages" : "Pause automatic stages";

      play.setAttribute("aria-label", label);
      play.title = label;

      if (playIcon) {
        playIcon.textContent = paused ? "▶" : "Ⅱ";
      }
    }

    function activate(index, focus, automatic = false) {
      active = index;

      tabs.forEach((tab, i) => {
        const selected = index === i;

        tab.setAttribute("aria-selected", String(selected));
        tab.tabIndex = selected ? 0 : -1;

        const panel = map.get(tab.dataset.ciPhaseTab);

        panel.hidden = !selected;
        panel.classList.remove("is-entering");

        if (selected) {
          panel.classList.add("is-entering");
        }
      });

      if (prev) prev.disabled = index === 0;
      if (next) next.disabled = index === tabs.length - 1;

      if (position) {
        position.setAttribute("aria-live", automatic ? "off" : "polite");

        position.textContent = index + 1 + " of " + tabs.length;
      }

      if (focus) tabs[index].focus();

      schedule();
    }

    // Manual tab selection
    tabs.forEach((tab, i) => {
      tab.addEventListener("click", () => activate(i, false));

      tab.addEventListener("keydown", (event) => {
        let nextIndex;

        if (event.key === "ArrowRight" || event.key === "ArrowDown") {
          nextIndex = (i + 1) % tabs.length;
        } else if (event.key === "ArrowLeft" || event.key === "ArrowUp") {
          nextIndex = (i - 1 + tabs.length) % tabs.length;
        } else if (event.key === "Home") {
          nextIndex = 0;
        } else if (event.key === "End") {
          nextIndex = tabs.length - 1;
        } else {
          return;
        }

        event.preventDefault();
        activate(nextIndex, true);
      });
    });

    // Previous button
    if (prev) {
      prev.addEventListener("click", () => {
        if (active > 0) activate(active - 1, true);
      });
    }

    // Next button
    if (next) {
      next.addEventListener("click", () => {
        if (active < tabs.length - 1) {
          activate(active + 1, true);
        }
      });
    }

    // Initialize
    root.classList.add("is-ready");
    nav.hidden = false;

    activate(0, false);

    if (controls) controls.hidden = false;

    updatePlay();

    // Pause and resume
    if (play) {
      play.addEventListener("click", () => {
        paused = !paused;
        updatePlay();
        schedule();
      });
    }

    root.addEventListener("focusin", schedule);

    root.addEventListener("focusout", () => {
      window.setTimeout(schedule, 0);
    });

    document.addEventListener("visibilitychange", schedule);

    // Start animation when the section enters the viewport
    function syncVisibility() {
      if (!paused && canRotate() !== running) {
        schedule();
      }
    }

    if ("IntersectionObserver" in window) {
      const observer = new IntersectionObserver(syncVisibility, {
        threshold: 0,
      });

      observer.observe(root);
    } else {
      window.addEventListener("scroll", syncVisibility, { passive: true });
    }

    window.addEventListener("resize", syncVisibility);

    const motionChanged = (event) => {
      if (event.matches) paused = true;

      updatePlay();
      schedule();
    };

    if (motion.addEventListener) {
      motion.addEventListener("change", motionChanged);
    } else if (motion.addListener) {
      motion.addListener(motionChanged);
    }
  }
})();

/* Service page navigation dropdown */
(() => {
  "use strict";

  for (const select of document.querySelectorAll("[data-ci-service-switch]")) {
    if (select.closest("[data-preview-service]")) continue;

    select.addEventListener("change", () => {
      const path = select.value;

      if (
        path !== select.dataset.currentService &&
        /^\/[a-z0-9-]+$/.test(path) &&
        [...select.options].some((option) => option.value === path)
      ) {
        window.location.assign(path);
      }
    });

    window.addEventListener("pageshow", () => {
      select.value = select.dataset.currentService;
    });
  }
})();
