const siteFlash = window.SiteFlash || { success: null, errors: [] };

if (window.Swal && (siteFlash.success || siteFlash.errors?.length)) {
  const siteToast = window.Swal.mixin({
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

  if (siteFlash.success) {
    siteToast.fire({ icon: "success", title: siteFlash.success });
  }

  if (siteFlash.errors?.length) {
    window.Swal.fire({
      icon: "error",
      title: "Please check the form",
      text: siteFlash.errors.slice(0, 4).join(" "),
      confirmButtonText: "Review fields",
      buttonsStyling: false,
      customClass: {
        popup: "gsp-swal-popup",
        title: "gsp-swal-title",
        confirmButton: "gsp-swal-confirm",
      },
    });
  }
}

const menuButton = document.querySelector("[data-menu]");
const primaryNavigation = document.getElementById("primary-navigation");

const setNavigationOpen = (isOpen) => {
  if (!menuButton || !primaryNavigation) return;
  primaryNavigation.classList.toggle("open", isOpen);
  menuButton.setAttribute("aria-expanded", String(isOpen));
};

menuButton?.addEventListener("click", () => {
  setNavigationOpen(menuButton.getAttribute("aria-expanded") !== "true");
});

primaryNavigation?.querySelectorAll("a").forEach((link) => {
  link.addEventListener("click", () => setNavigationOpen(false));
});

document.addEventListener("keydown", (event) => {
  if (event.key === "Escape") setNavigationOpen(false);
});

document.addEventListener("click", (event) => {
  if (
    primaryNavigation?.classList.contains("open") &&
    !primaryNavigation.contains(event.target) &&
    !menuButton?.contains(event.target)
  ) {
    setNavigationOpen(false);
  }
});

window.addEventListener(
  "resize",
  () => {
    if (window.innerWidth > 820 && primaryNavigation?.classList.contains("open")) {
      setNavigationOpen(false);
    }
  },
  { passive: true },
);

const siteNavigation = document.querySelector(".nav");
let navigationScrollFrame = 0;
const updateNavigationScrollState = () => {
  if (!siteNavigation) return;
  siteNavigation.classList.toggle("is-scrolled", window.scrollY > 8);
  navigationScrollFrame = 0;
};
window.addEventListener(
  "scroll",
  () => {
    if (navigationScrollFrame) return;
    navigationScrollFrame = window.requestAnimationFrame(updateNavigationScrollState);
  },
  { passive: true },
);
updateNavigationScrollState();

document.querySelectorAll("button[data-loading-label]").forEach((button) => {
  const form = button.closest("form");
  if (!form) return;

  form.addEventListener("submit", () => {
    button.disabled = true;
    button.setAttribute("aria-busy", "true");
    form.setAttribute("aria-busy", "true");
    const label = button.querySelector("[data-submit-label]");
    if (label) label.textContent = button.dataset.loadingLabel;
  });
});

const answers = {
  production:
    "I can explain production trends using your authorized shift and daily machine reports. This demo does not contain live reports.",
  downtime:
    "I can summarize downtime by reason, duration and frequency when your machine alarm and downtime data is connected. No live machine data is used here.",
  alarms:
    "I can identify recurring alarms and help compare them across dates using approved machine logs. This is an illustrative response.",
};
document.querySelectorAll("[data-question]").forEach((btn) =>
  btn.addEventListener("click", () => {
    const area = document.getElementById("chat-main");
    if (!area) return;
    const bubble = document.createElement("div");
    bubble.className = "bubble user";
    bubble.textContent = btn.textContent;
    area.appendChild(bubble);
    const response = document.createElement("div");
    response.className = "bubble bot";
    response.textContent = answers[btn.dataset.question];
    area.appendChild(response);
    area.scrollIntoView({ behavior: "smooth", block: "nearest" });
  }),
);
const motionPreference = window.matchMedia("(prefers-reduced-motion: reduce)");
const reducedMotion = motionPreference.matches;

if (!reducedMotion) {
  document.documentElement.classList.add("page-transition-enabled");

  document.addEventListener("click", (event) => {
    if (motionPreference.matches) return;
    if (
      event.defaultPrevented ||
      event.button !== 0 ||
      event.metaKey ||
      event.ctrlKey ||
      event.shiftKey ||
      event.altKey
    ) return;

    const link = event.target.closest("a[href]");
    if (!link || link.hasAttribute("download") || link.target && link.target !== "_self") return;
    if (link.dataset.noPageTransition !== undefined) return;

    let destination;
    try {
      destination = new URL(link.href, window.location.href);
    } catch {
      return;
    }

    if (destination.origin !== window.location.origin) return;
    if (
      destination.pathname === window.location.pathname &&
      destination.search === window.location.search
    ) return;
    if (document.documentElement.classList.contains("page-transition-leaving")) return;

    event.preventDefault();
    document.documentElement.classList.add("page-transition-leaving");
    window.setTimeout(() => window.location.assign(destination.href), 165);
  });

  window.addEventListener("pageshow", () => {
    document.documentElement.classList.remove("page-transition-leaving");
  });
}

if (!reducedMotion && "IntersectionObserver" in window) {
  const revealTargets = document.querySelectorAll(
    [
      "main > section",
      ".cards > .card",
      ".app-features > .feature",
      ".smarty-zone > .feature",
      ".stacker-options > .feature",
    ].join(","),
  );
  const revealImages = document.querySelectorAll(
    ".card .visual img, .feature > img",
  );
  const revealImageSet = new Set(revealImages);
  const revealObserver = new IntersectionObserver(
    (entries, observer) => {
      entries.forEach((entry) => {
        if (!entry.isIntersecting) return;
        entry.target.classList.add("is-visible");
        observer.unobserve(entry.target);
      });
    },
    { threshold: 0.08, rootMargin: "0px 0px -24px 0px" },
  );

  [...revealTargets, ...revealImages].forEach((element) => {
    const isImage = revealImageSet.has(element);
    element.classList.add(isImage ? "scroll-reveal-image" : "scroll-reveal");
    if (!isImage && element.parentElement?.matches(".cards, .app-features, .portal-grid")) {
      const siblingIndex = [...element.parentElement.children].indexOf(element);
      element.style.transitionDelay = `${Math.min(siblingIndex % 4, 3) * 55}ms`;
    }
    const rect = element.getBoundingClientRect();
    if (rect.top < window.innerHeight * 0.96 && rect.bottom > 0) {
      element.classList.add("is-visible");
    } else {
      revealObserver.observe(element);
    }
  });
}

const counterTargets = document.querySelectorAll("[data-counter], .stat b");
const animateCounter = (element) => {
  if (element.dataset.counterAnimated === "true") return;
  element.dataset.counterAnimated = "true";

  const rawValue = element.dataset.counter || element.textContent.trim();
  const match = rawValue.match(/^([^\d-]*)(-?\d[\d,]*(?:\.\d+)?)(.*)$/);
  if (!match) return;

  const prefix = match[1];
  const target = Number(match[2].replaceAll(",", ""));
  const suffix = match[3];
  if (!Number.isFinite(target)) return;

  const decimals = (match[2].split(".")[1] || "").length;
  const formatValue = (value) =>
    new Intl.NumberFormat(undefined, {
      minimumFractionDigits: decimals,
      maximumFractionDigits: decimals,
    }).format(value);

  if (reducedMotion) {
    element.textContent = `${prefix}${formatValue(target)}${suffix}`;
    return;
  }

  const startTime = performance.now();
  const duration = 1350;
  const drawFrame = (now) => {
    const progress = Math.min((now - startTime) / duration, 1);
    const eased = 1 - Math.pow(1 - progress, 3);
    element.textContent = `${prefix}${formatValue(target * eased)}${suffix}`;
    if (progress < 1) window.requestAnimationFrame(drawFrame);
  };
  window.requestAnimationFrame(drawFrame);
};

if (counterTargets.length) {
  if (!reducedMotion && "IntersectionObserver" in window) {
    const counterObserver = new IntersectionObserver(
      (entries, observer) => {
        entries.forEach((entry) => {
          if (!entry.isIntersecting) return;
          animateCounter(entry.target);
          observer.unobserve(entry.target);
        });
      },
      { threshold: 0.55 },
    );
    counterTargets.forEach((counter) => counterObserver.observe(counter));
  } else {
    counterTargets.forEach(animateCounter);
  }
}
