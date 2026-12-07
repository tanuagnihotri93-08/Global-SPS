const adminMenuButton = document.getElementById("admin-menu-toggle");
const adminSidebar = document.getElementById("admin-sidebar");
const adminFlash = window.AdminFlash || { success: null, errors: [] };

if (window.Swal) {
  const adminToast = window.Swal.mixin({
    toast: true,
    position: "top-end",
    showConfirmButton: false,
    timer: 4500,
    timerProgressBar: true,
    customClass: {
      popup: "gsp-swal-toast",
      title: "gsp-swal-toast-title",
      timerProgressBar: "gsp-swal-progress",
    },
  });

  if (adminFlash.success) {
    adminToast.fire({ icon: "success", title: adminFlash.success });
  }

  if (adminFlash.errors?.length) {
    window.Swal.fire({
      icon: "error",
      title: "Please check the form",
      text: adminFlash.errors.slice(0, 4).join(" "),
      confirmButtonText: "Review fields",
      buttonsStyling: false,
      customClass: {
        popup: "gsp-swal-popup",
        title: "gsp-swal-title",
        confirmButton: "gsp-swal-confirm",
      },
    });
  }

  document.addEventListener("click", (event) => {
    const infoControl = event.target.closest("[data-swal-info]");
    if (!infoControl) return;

    event.preventDefault();
    adminToast.fire({ icon: "info", title: infoControl.dataset.swalInfo });
  });

  document.addEventListener("submit", (event) => {
    const form = event.target.closest("form[data-swal-confirm]");
    if (!form) return;

    if (form.dataset.swalConfirmed === "true") {
      delete form.dataset.swalConfirmed;
      return;
    }

    event.preventDefault();
    const submitter = event.submitter;

    window.Swal.fire({
      icon: "warning",
      title: "Confirm this action",
      text: form.dataset.swalConfirm,
      showCancelButton: true,
      confirmButtonText: "Continue",
      cancelButtonText: "Cancel",
      buttonsStyling: false,
      customClass: {
        popup: "gsp-swal-popup",
        title: "gsp-swal-title",
        confirmButton: "gsp-swal-confirm",
        cancelButton: "gsp-swal-cancel",
        actions: "gsp-swal-actions",
      },
    }).then((result) => {
      if (!result.isConfirmed) return;
      form.dataset.swalConfirmed = "true";
      if (submitter) form.requestSubmit(submitter);
      else form.requestSubmit();
    });
  });
}

const closeAdminMenu = () => {
  document.body.classList.remove("admin-menu-open");
  adminMenuButton?.setAttribute("aria-expanded", "false");
  adminMenuButton?.setAttribute("aria-label", "Open dashboard navigation");
};

const profileMenu = document.querySelector(".cms-profile-menu");
const closeProfileMenu = () => {
  if (profileMenu?.hasAttribute("open")) {
    profileMenu.removeAttribute("open");
  }
};

adminMenuButton?.addEventListener("click", () => {
  const isOpen = document.body.classList.toggle("admin-menu-open");
  adminMenuButton.setAttribute("aria-expanded", String(isOpen));
  adminMenuButton.setAttribute("aria-label", isOpen ? "Close dashboard navigation" : "Open dashboard navigation");
});

document.addEventListener("click", (event) => {
  if (
    document.body.classList.contains("admin-menu-open") &&
    !adminSidebar?.contains(event.target) &&
    !adminMenuButton?.contains(event.target)
  ) {
    closeAdminMenu();
  }

  if (profileMenu?.hasAttribute("open") && !profileMenu.contains(event.target)) {
    closeProfileMenu();
  }
});

const workspaceSearchInput = document.querySelector(".cms-search input");
const searchableItems = [
  ...document.querySelectorAll(".cms-product-table tbody tr, .cms-module-table tbody tr"),
].filter((row) => !row.closest("[data-datatable-wrap]") && !row.querySelector(".cms-empty"));
const timelineItems = [...document.querySelectorAll(".cms-product-timeline .cms-timeline-item")];

const filterWorkspaceItems = (query) => {
  const term = query.trim().toLowerCase();
  const targets = searchableItems.length ? searchableItems : timelineItems;
  targets.forEach((item) => {
    const matches = term === "" || item.textContent.toLowerCase().includes(term);
    item.hidden = !matches;
  });
};

workspaceSearchInput?.addEventListener("input", (event) => {
  filterWorkspaceItems(event.target.value);
});

workspaceSearchInput?.addEventListener("keydown", (event) => {
  if (event.key === "Escape") {
    workspaceSearchInput.value = "";
    filterWorkspaceItems("");
    workspaceSearchInput.blur();
    return;
  }

  if (event.key !== "Enter") return;
  const query = workspaceSearchInput.value.trim();
  if (!query) return;

  const moduleSearchInput = document.querySelector(".cms-product-filter input[name='q'], .cms-module-filter input[name='q']");
  const moduleFilterForm = moduleSearchInput?.closest("form");
  if (moduleSearchInput && moduleFilterForm) {
    event.preventDefault();
    moduleSearchInput.value = query;
    moduleFilterForm.submit();
    return;
  }

  const productsNavLink = document.querySelector(".cms-sidebar-nav a[href*='/products']");
  if (productsNavLink) {
    event.preventDefault();
    const destination = new URL(productsNavLink.href, window.location.href);
    destination.searchParams.set("q", query);
    window.location.assign(destination.toString());
  }
});

document.addEventListener("keydown", (event) => {
  if (event.key === "Escape") {
    closeAdminMenu();
    closeProfileMenu();
    return;
  }

  if (
    event.key === "/" &&
    !event.ctrlKey &&
    !event.metaKey &&
    !event.altKey &&
    workspaceSearchInput &&
    !event.target.closest("input, textarea, select, [contenteditable='true']")
  ) {
    event.preventDefault();
    workspaceSearchInput.focus();
    workspaceSearchInput.select();
  }
});
