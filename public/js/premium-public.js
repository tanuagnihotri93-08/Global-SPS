(() => {
  const reduceMotion = window.matchMedia("(prefers-reduced-motion: reduce)").matches;

  const formControls = document.querySelectorAll(
    ".form-panel input, .form-panel textarea, .form-panel select, .auth-form input",
  );
  const requiredNames = new Set([
    "name",
    "company",
    "email",
    "message",
    "first_name",
    "last_name",
    "password",
    "password_confirmation",
  ]);

  formControls.forEach((control) => {
    const isRequired =
      control.getAttribute("required") !== null ||
      (requiredNames.has(control.name) && control.closest("form"));

    if (isRequired) {
      control.setAttribute("aria-required", "true");
      const label = control.closest("label");
      if (label && !label.querySelector(".required-indicator")) {
        const indicator = document.createElement("span");
        indicator.className = "required-indicator";
        indicator.textContent = " *";
        indicator.setAttribute("aria-hidden", "true");
        label.appendChild(indicator);
      }
    }

    control.addEventListener("input", () => {
      if (!control.value.trim()) return;
      control.removeAttribute("aria-invalid");
      control.closest("label")?.classList.add("is-filled");
    });
  });

  document.querySelectorAll("form").forEach((form) => {
    form.addEventListener("submit", () => {
      const submitButton = form.querySelector('button[type="submit"]');
      if (!submitButton || submitButton.disabled) return;

      submitButton.disabled = true;
      submitButton.setAttribute("aria-busy", "true");
      submitButton.dataset.premiumOriginalLabel =
        submitButton.dataset.premiumOriginalLabel || submitButton.textContent.trim();
      submitButton.textContent = "Submitting...";

      window.setTimeout(() => {
        if (!document.querySelector('[aria-busy="true"]')) return;
        submitButton.disabled = false;
        submitButton.removeAttribute("aria-busy");
        submitButton.textContent = submitButton.dataset.premiumOriginalLabel;
      }, 12000);
    });
  });

  if (!reduceMotion && "IntersectionObserver" in window) {
    const targets = document.querySelectorAll(
      ".heading-row, .smarty-zone, .app-features, .cards, .stacker-options, .portal-grid",
    );
    const observer = new IntersectionObserver(
      (entries, currentObserver) => {
        entries.forEach((entry) => {
          if (!entry.isIntersecting) return;
          entry.target.classList.add("is-visible");
          currentObserver.unobserve(entry.target);
        });
      },
      { threshold: 0.08, rootMargin: "0px 0px -32px 0px" },
    );

    targets.forEach((target) => {
      target.classList.add("premium-reveal-ready");
      observer.observe(target);
    });
  }

  if (window.Swal) {
    const style = document.createElement("style");
    style.textContent =
      ".swal2-show{animation:premium-swal-enter .28s cubic-bezier(.22,1,.36,1) both}";
    document.head.appendChild(style);
  }
})();
