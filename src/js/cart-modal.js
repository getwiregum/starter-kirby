export default function cartModal() {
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

    // Keep keyboard focus inside the drawer while the page behind it is inert.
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
