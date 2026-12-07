(() => {
  const reduceMotion = window.matchMedia("(prefers-reduced-motion: reduce)").matches;
  const mainContent = document.querySelector(".cms-admin-content");

  if (mainContent && !reduceMotion) {
    mainContent.classList.add("premium-admin-enter");
  }

  if (document.body.classList.contains("gsp-dashboard-page")) {
    document.querySelectorAll(".gsp-kpi, .gsp-panel").forEach((panel, index) => {
      panel.style.setProperty("--gsp-enter-delay", `${Math.min(index * 55, 330)}ms`);
    });
  }

  document.querySelectorAll(".cms-profile-form, .cms-product-form, .cms-module-form").forEach((form) => {
    form.querySelectorAll("input, textarea, select").forEach((control) => {
      if (
        control.type !== "hidden" &&
        !control.closest("[style]") &&
        control.name &&
        ["name", "email", "category", "status", "role", "password", "password_confirmation", "current_password", "company_name"].includes(control.name)
      ) {
        control.setAttribute("aria-required", "true");
      }

      control.addEventListener("blur", () => {
        const label = control.closest("label");
        if (!label) return;
        label.classList.toggle("is-filled", control.value.trim() !== "");
      });
    });

    form.addEventListener("submit", () => {
      const submitButton = form.querySelector('button[type="submit"]');
      if (!submitButton || submitButton.disabled) return;

      submitButton.disabled = true;
      submitButton.setAttribute("aria-busy", "true");
      submitButton.dataset.premiumOriginalLabel =
        submitButton.dataset.premiumOriginalLabel || submitButton.textContent.trim();
      submitButton.textContent = "Saving...";
    });
  });

  document.querySelectorAll(".cms-table tbody tr, .cms-module-table tbody tr").forEach((row) => {
    row.tabIndex = 0;
  });

  if (window.Swal) {
    const style = document.createElement("style");
    style.textContent =
      ".swal2-show{animation:premium-admin-popover .24s cubic-bezier(.22,1,.36,1) both}";
    document.head.appendChild(style);
  }
})();
