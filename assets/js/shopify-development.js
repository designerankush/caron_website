(() => {
  "use strict";
  document.querySelectorAll("[data-shop-process]").forEach((root) => {
    const tablist = root.querySelector("[data-shop-tabs]");
    const tabs = [...root.querySelectorAll("[data-shop-tab]")];
    const panels = [...root.querySelectorAll("[data-shop-panel]")];
    const controls = root.querySelector("[data-shop-controls]");
    const toggle = root.querySelector("[data-shop-toggle]");
    if (!tablist || !tabs.length || tabs.length !== panels.length || !controls || !toggle) return;

    const duration = 7500;
    const motion = window.matchMedia("(prefers-reduced-motion: reduce)");
    let current = 0, elapsed = 0, last = 0, raf = 0;
    let paused = motion.matches, visible = false, hovered = false, focused = false;
    const running = () => !paused && visible && !hovered && !focused && !document.hidden;

    function updateToggle() {
      toggle.textContent = paused ? "Play ▶" : "Pause Ⅱ";
      toggle.setAttribute("aria-label", paused ? "Play automatic phase changes" : "Pause automatic phase changes");
    }

    function select(index, focus = false) {
      current = (index + tabs.length) % tabs.length;
      elapsed = 0;
      last = 0;
      tabs.forEach((tab, i) => {
        const active = i === current;
        tab.classList.toggle("is-active", active);
        tab.setAttribute("aria-selected", String(active));
        tab.tabIndex = active ? 0 : -1;
        panels[i].hidden = !active;
      });
      root.style.setProperty("--shop-progress", "0");
      if (focus) tabs[current].focus();
    }

    function tick(time) {
      raf = 0;
      if (!running()) { last = 0; return; }
      if (last) elapsed += time - last;
      last = time;
      if (elapsed >= duration) select(current + 1);
      root.style.setProperty("--shop-progress", String(Math.min(1, elapsed / duration)));
      raf = requestAnimationFrame(tick);
    }

    function sync() {
      if (!running()) {
        cancelAnimationFrame(raf);
        raf = 0;
        last = 0;
      } else if (!raf) {
        raf = requestAnimationFrame(tick);
      }
    }

    tablist.setAttribute("role", "tablist");
    tabs.forEach((tab, i) => {
      tab.setAttribute("role", "tab");
      panels[i].setAttribute("role", "tabpanel");
      panels[i].setAttribute("aria-labelledby", tab.id);
      panels[i].tabIndex = 0;
      tab.addEventListener("click", () => select(i));
      tab.addEventListener("keydown", (e) => {
        let next;
        if (e.key === "ArrowRight" || e.key === "ArrowDown") next = current + 1;
        else if (e.key === "ArrowLeft" || e.key === "ArrowUp") next = current - 1;
        else if (e.key === "Home") next = 0;
        else if (e.key === "End") next = tabs.length - 1;
        else return;
        e.preventDefault();
        select(next, true);
      });
    });
    root.querySelector("[data-shop-prev]").addEventListener("click", () => select(current - 1));
    root.querySelector("[data-shop-next]").addEventListener("click", () => select(current + 1));
    toggle.addEventListener("click", () => { paused = !paused; updateToggle(); sync(); });
    root.addEventListener("pointerenter", (e) => { if (e.pointerType === "mouse") { hovered = true; sync(); } });
    root.addEventListener("pointerleave", () => { hovered = false; sync(); });
    root.addEventListener("focusin", () => { focused = true; sync(); });
    root.addEventListener("focusout", (e) => { if (!root.contains(e.relatedTarget)) { focused = false; sync(); } });
    document.addEventListener("visibilitychange", sync);
    if (motion.addEventListener) motion.addEventListener("change", (e) => { if (e.matches) { paused = true; updateToggle(); sync(); } });
    if ("IntersectionObserver" in window) {
      new IntersectionObserver((entries) => { visible = entries[0].isIntersecting; sync(); }, {threshold: 0.15}).observe(root);
    } else { visible = true; }
    root.classList.add("is-enhanced");
    controls.hidden = false;
    select(0);
    updateToggle();
    sync();
  });
})();
