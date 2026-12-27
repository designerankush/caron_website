(() => {
  const PAGE_SIZE = 16;
  function init() {
    const reduced = window.matchMedia(
      "(prefers-reduced-motion: reduce)"
    ).matches;
    const gallery = document.querySelector("[data-pf-gallery]");
    if (gallery) {
      const grid = gallery.querySelector("[data-pf-grid]");
      const cards = [...grid.querySelectorAll("[data-pf-card]")];
      const filters = [...gallery.querySelectorAll("[data-pf-filter]")];
      const search = gallery.querySelector("[data-pf-search]");
      const more = gallery.querySelector("[data-pf-more]");
      const count = gallery.querySelector("[data-pf-count]");
      const progress = gallery.querySelector("[data-pf-progress]");
      const empty = gallery.querySelector("[data-pf-empty]");
      let category = "all",
        limit = PAGE_SIZE,
        isotope = null;
      // Isotope FitRows animates both the filtered cards and their new positions.
      if (typeof window.Isotope === "function") {
        try {
          grid.classList.add("ci-pf-isotope");
          cards.forEach((card) => {
            card.hidden = false;
          });
          isotope = new window.Isotope(grid, {
            itemSelector: "[data-pf-card]",
            layoutMode: "fitRows",
            fitRows: {
              gutter: 24,
            },
            percentPosition: true,
            isJQueryFiltering: false,
            initLayout: false,
            transitionDuration: "0.42s",
            hiddenStyle: {
              opacity: 0,
              transform: "scale(0.95)",
            }, 
            visibleStyle: {
              opacity: 1,
              transform: "scale(1)",
            },
          });
        } catch (error) {
          grid.classList.remove("ci-pf-isotope");
          isotope = null;
        }
      }
      const render = () => {
        const term = search.value.trim().toLowerCase();
        const matches = cards.filter(
          (card) =>
            (category === "all" ||
              card.dataset.categories.split(" ").includes(category)) &&
            card.dataset.search.toLowerCase().includes(term)
        );
        const visible = new Set(matches.slice(0, limit));
        cards.forEach((card) => {
          const show = visible.has(card);
          card.classList.toggle("ci-pf-visible", show);
          card.setAttribute("aria-hidden", String(!show));
          card.inert = !show;
          if (!isotope) card.hidden = !show;
        });
        if (isotope) {
          isotope.arrange({ filter: (el) => visible.has(el) });
          isotope.option({ transitionDuration: reduced ? 0 : "0.42s" });
        }
        count.textContent =
          "Showing " + visible.size + " of " + matches.length + " projects";
        more.hidden = visible.size >= matches.length;
        progress.style.setProperty(
          "--pf-progress",
          (matches.length ? (visible.size / matches.length) * 100 : 0) + "%"
        );
        progress.hidden = !matches.length;
        empty.hidden = !!matches.length;
        filters.forEach((btn) =>
          btn.setAttribute(
            "aria-pressed",
            String(btn.dataset.pfFilter === category)
          )
        );
      };
      filters.forEach((btn) =>
        btn.addEventListener("click", () => {
          category = btn.dataset.pfFilter;
          limit = PAGE_SIZE;
          render();
        })
      );
      search.addEventListener("input", () => {
        limit = PAGE_SIZE;
        render();
      });
      more.addEventListener("click", () => {
        limit += PAGE_SIZE;
        render();
      });
      gallery.querySelector("[data-pf-clear]").addEventListener("click", () => {
        category = "all";
        search.value = "";
        limit = PAGE_SIZE;
        render();
      });
      render();
      // Preview hash routing can temporarily hide the gallery.
      window.addEventListener("hashchange", () => {
        if (isotope && !gallery.hidden)
          requestAnimationFrame(() => isotope.layout());
      });
      if (isotope && document.fonts && document.fonts.ready)
        document.fonts.ready.then(() => {
          if (!gallery.hidden) isotope.layout();
        });
    }

    // LightGallery receives one slide for each currently displayed project.
    // Linked projects keep their dedicated "View project" link beneath the artwork.
    const host = document.createElement("div");
    host.hidden = true;
    document.body.append(host);
    const dialog = document.createElement("dialog");
    dialog.className = "ci-pf-dialog ci-pf-dialog-slider";
    dialog.innerHTML =
      '<header><div><strong></strong><small data-pf-slide-count></small></div><button type="button" data-pf-close aria-label="Close preview">×</button></header><div class="ci-pf-dialog-stage"><button type="button" data-pf-prev aria-label="Previous image">‹</button><img alt=""><button type="button" data-pf-next aria-label="Next image">›</button></div>';
    document.body.append(dialog);
    let slides = [],
      current = 0,
      lightboxActive = false;
    const image = dialog.querySelector("img");
    const showSlide = (index) => {
      current = (index + slides.length) % slides.length;
      const item = slides[current];
      dialog.querySelector("strong").textContent = item.title;
      dialog.querySelector("[data-pf-slide-count]").textContent =
        current + 1 + " / " + slides.length;
      image.src = item.src;
      image.alt = item.title;
      dialog.querySelector("[data-pf-prev]").hidden = slides.length < 2;
      dialog.querySelector("[data-pf-next]").hidden = slides.length < 2;
      if (!reduced && image.animate)
        image.animate(
          [
            { opacity: 0, transform: "scale(.98)" },
            { opacity: 1, transform: "scale(1)" },
          ],
          { duration: 260, easing: "ease-out" }
        );
    };
    dialog
      .querySelector("[data-pf-close]")
      .addEventListener("click", () => dialog.close());
    dialog
      .querySelector("[data-pf-prev]")
      .addEventListener("click", () => showSlide(current - 1));
    dialog
      .querySelector("[data-pf-next]")
      .addEventListener("click", () => showSlide(current + 1));
    dialog.addEventListener("click", (e) => {
      if (e.target === dialog) dialog.close();
    });
    dialog.addEventListener("keydown", (e) => {
      if (e.key === "ArrowLeft") {
        e.preventDefault();
        showSlide(current - 1);
      } else if (e.key === "ArrowRight") {
        e.preventDefault();
        showSlide(current + 1);
      }
    });
    const escapeHtml = (value) => {
      const el = document.createElement("span");
      el.textContent = value;
      return el.innerHTML;
    };
    document.addEventListener("click", (e) => {
      const trigger = e.target.closest("[data-pf-preview]");
      if (!trigger) return;
      const scope = trigger.closest("[data-pf-gallery], .ci-pf-detail");
      const covers = scope
        ? [
            ...scope.querySelectorAll(
              ".ci-pf-cover[data-pf-preview], .ci-pf-detail-image[data-pf-preview]"
            ),
          ].filter((el) => {
            const card = el.closest("[data-pf-card]");
            return (
              !card ||
              (!card.hidden && card.getAttribute("aria-hidden") !== "true")
            );
          })
        : [trigger];
      const selected =
        trigger.closest("[data-pf-card]")?.querySelector(".ci-pf-cover") ||
        trigger;
      if (!covers.includes(selected)) covers.push(selected);
      slides = covers.map((el) => ({
        src: el.dataset.pfPreview,
        title: el.dataset.pfTitle || "Project artwork",
      }));
      current = Math.max(0, covers.indexOf(selected));
      const $ = window.jQuery;
      if ($ && $.fn && typeof $.fn.lightGallery === "function") {
        try {
          const $host = $(host);
          if (lightboxActive || document.body.classList.contains("lg-on"))
            return;
          lightboxActive = true;
          // Normal close has already destroyed the LG modules; do not destroy again.
          $host.removeData("lightGallery");
          $host.one("onCloseAfter.lg", () => {
            $host.removeData("lightGallery");
            lightboxActive = false;
            trigger.focus({ preventScroll: true });
          });
          $host.lightGallery({
            dynamic: true,
            index: current,
            dynamicEl: slides.map((s) => ({
              src: s.src,
              subHtml:
                '<div class="ci-pf-lg-caption">' +
                escapeHtml(s.title) +
                "</div>",
            })),
            addClass: "ci-pf-lightbox",
            mode: "lg-slide",
            speed: reduced ? 0 : 420,
            backdropDuration: reduced ? 0 : 280,
            controls: true,
            counter: true,
            loop: true,
            keyPress: true,
            escKey: true,
            enableSwipe: true,
            enableDrag: true,
            download: false,
            hash: false,
            thumbnail: false,
            autoplay: false,
            autoplayControls: false,
            fullScreen: false,
          });
          return;
        } catch (error) {
          lightboxActive = false; /* Native slider fallback. */
        }
      }
      showSlide(current);
      if (typeof dialog.showModal === "function") dialog.showModal();
      else window.open(slides[current].src, "_blank", "noopener");
    });
  }
  if (document.readyState === "loading")
    document.addEventListener("DOMContentLoaded", init);
  else init();
})();
