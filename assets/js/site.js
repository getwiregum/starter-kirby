(() => {
  // src/js/cart-modal.js
  function cartModal() {
    const modal = document.querySelector("[data-cart-modal]");
    const panel = modal?.querySelector("[data-cart-modal-panel]");
    const triggers = document.querySelectorAll("[data-cart-modal-trigger]");
    const closeButtons = document.querySelectorAll("[data-cart-modal-close]");
    if (!modal || !panel || !triggers.length) {
      return;
    }
    let lastActiveElement = null;
    const setExpanded = (expanded) => {
      triggers.forEach((trigger) => {
        trigger.setAttribute("aria-expanded", String(expanded));
      });
    };
    const close = () => {
      modal.classList.add("hidden");
      delete document.documentElement.dataset.cartModalOpen;
      delete document.body.dataset.cartModalOpen;
      setExpanded(false);
      lastActiveElement?.focus();
    };
    const open = () => {
      lastActiveElement = document.activeElement;
      modal.classList.remove("hidden");
      document.documentElement.dataset.cartModalOpen = "true";
      document.body.dataset.cartModalOpen = "true";
      setExpanded(true);
      panel.querySelector("[data-cart-modal-close]")?.focus();
    };
    triggers.forEach((trigger) => trigger.addEventListener("click", open));
    closeButtons.forEach((button) => button.addEventListener("click", close));
    document.addEventListener("keydown", (event) => {
      if (modal.classList.contains("hidden")) {
        return;
      }
      if (event.key === "Escape") {
        close();
        return;
      }
      if (event.key === "Tab") {
        const focusable = Array.from(
          panel.querySelectorAll('a[href], button:not([disabled]), input:not([disabled]), select:not([disabled]), [tabindex]:not([tabindex="-1"])')
        );
        const first = focusable[0];
        const last = focusable.at(-1);
        if (!first || !last) {
          return;
        }
        if (event.shiftKey && document.activeElement === first) {
          event.preventDefault();
          last.focus();
        } else if (!event.shiftKey && document.activeElement === last) {
          event.preventDefault();
          first.focus();
        }
      }
    });
  }

  // src/js/gummy-logo.js
  var MIN_WIDTH = 75;
  var MAX_WIDTH = 125;
  var MIN_WEIGHT = 300;
  var MAX_WEIGHT = 760;
  var STEP = 7;
  var clampWidth = (value) => Math.min(MAX_WIDTH, Math.max(MIN_WIDTH, value));
  var weightFor = (width) => {
    const progress = (width - MIN_WIDTH) / (MAX_WIDTH - MIN_WIDTH);
    return MAX_WEIGHT - (MAX_WEIGHT - MIN_WEIGHT) * progress;
  };
  function gummyLogo() {
    const element = document.querySelector("[data-gummy]");
    if (!element || window.matchMedia("(prefers-reduced-motion: reduce)").matches) {
      return;
    }
    const text = element.textContent.trim();
    element.setAttribute("aria-label", text);
    element.classList.add("inline-flex", "items-baseline", "whitespace-nowrap");
    element.textContent = "";
    const letters = Array.from(text).map((letter) => {
      const span = document.createElement("span");
      span.className = "gummy-letter";
      span.setAttribute("aria-hidden", "true");
      span.textContent = letter === " " ? "\xA0" : letter;
      element.append(span);
      return span;
    });
    const apply = (span, width) => {
      span.style.setProperty("--gummy-stretch", `${width.toFixed(2)}%`);
      span.style.setProperty("--gummy-weight", weightFor(width).toFixed(2));
    };
    const reset = () => {
      letters.forEach((span) => {
        span.style.removeProperty("--gummy-stretch");
        span.style.removeProperty("--gummy-weight");
      });
    };
    const setPeakFromPointer = (event) => {
      const peakIndex = letters.reduce((closest, span, index) => {
        const closestRect = letters[closest].getBoundingClientRect();
        const rect = span.getBoundingClientRect();
        const closestDistance = Math.abs(event.clientX - (closestRect.left + closestRect.width / 2));
        const distance = Math.abs(event.clientX - (rect.left + rect.width / 2));
        return distance < closestDistance ? index : closest;
      }, 0);
      letters.forEach((span, index) => {
        apply(span, clampWidth(MIN_WIDTH + Math.abs(index - peakIndex) * STEP));
      });
    };
    element.addEventListener("pointerenter", setPeakFromPointer);
    element.addEventListener("pointermove", setPeakFromPointer);
    element.addEventListener("pointerleave", reset);
  }

  // src/js/wiregum.js
  function wiregum() {
    const configElement = document.querySelector("[data-wiregum-config]");
    if (!configElement) {
      return;
    }
    let config;
    try {
      config = JSON.parse(configElement.textContent);
    } catch {
      return;
    }
    const productReferences = Array.from(document.querySelectorAll("[data-wiregum-product]")).map((element) => element.getAttribute("data-wiregum-product")).filter(Boolean);
    if (!config.widgetUrl || !config.organization || productReferences.length === 0) {
      return;
    }
    const productsUrl = new URL("/api/storefront/products", config.widgetUrl);
    productsUrl.searchParams.set("organization", config.organization);
    productsUrl.searchParams.set("products", productReferences.join(","));
    productsUrl.searchParams.set("locale", config.locale || "en");
    document.documentElement.dataset.wiregumStatus = "loading";
    window.addEventListener(
      "wiregum:cart:updated",
      () => {
        document.documentElement.dataset.wiregumStatus = "ready";
      },
      { once: true }
    );
    fetch(productsUrl).then((response) => {
      if (!response.ok) {
        throw new Error("WireGum storefront is unavailable");
      }
      const script = document.createElement("script");
      script.async = true;
      script.src = config.widgetUrl;
      script.dataset.wiregumOrganization = config.organization;
      script.dataset.wiregumLocale = config.locale || "en";
      script.dataset.wiregumSuccessPath = config.successPath || "/";
      script.dataset.wiregumCancelPath = config.cancelPath || "/shop";
      document.head.append(script);
    }).catch(() => {
      document.documentElement.dataset.wiregumStatus = "unavailable";
      document.querySelectorAll("[data-wiregum-add-to-cart]").forEach((button) => {
        button.disabled = true;
        button.setAttribute("aria-disabled", "true");
        button.title = "Authorize this storefront origin in WireGum to enable checkout.";
      });
    });
  }

  // src/js/site.js
  cartModal();
  gummyLogo();
  wiregum();
})();
