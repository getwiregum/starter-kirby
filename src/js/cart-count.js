// The widget keeps [data-wiregum-cart-count] in sync with the cart.
// The badge starts hidden in header.php and only shows up once the
// cart holds at least one item, so it never displays a "0".
export default function cartCount() {
  document.querySelectorAll("[data-wiregum-cart-count]").forEach((badge) => {
    const update = () => {
      const count = Number.parseInt(badge.textContent, 10) || 0;
      badge.hidden = count === 0;
    };

    update();
    new MutationObserver(update).observe(badge, {
      characterData: true,
      childList: true,
      subtree: true,
    });
  });
}
