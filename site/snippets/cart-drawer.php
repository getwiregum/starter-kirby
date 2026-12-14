<div id="cart-modal" class="fixed inset-0 z-50 hidden" role="dialog" aria-modal="true" aria-labelledby="cart-modal-title" data-cart-modal>
  <button class="absolute inset-0 h-full w-full cursor-default bg-ink/25" type="button" data-cart-modal-close aria-label="Close cart"></button>

  <aside class="absolute right-0 top-0 flex h-full w-full max-w-md flex-col bg-white" data-cart-modal-panel>
    <div class="flex items-center justify-between border-b border-line px-6 py-4">
      <h2 id="cart-modal-title" class="text-base font-semibold">Your cart</h2>
      <button class="inline-flex h-10 w-10 items-center justify-center transition hover:opacity-70" type="button" data-cart-modal-close aria-label="Close cart">
        <svg class="h-5 w-5" aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
          <path d="M18 6 6 18" />
          <path d="m6 6 12 12" />
        </svg>
      </button>
    </div>

    <!-- The hidden item is a WireGum template: the widget clones one per cart line, so the drawer stays fully themeable. -->
    <div class="wiregum-cart min-h-0 flex-1 px-6 py-6" data-wiregum-cart>
      <div data-wiregum-cart-empty>
        <span>Your cart is empty.</span>
        <a class="font-semibold underline" href="<?= page('shop')->url() ?>">Browse the shop</a>
      </div>

      <ul data-wiregum-cart-items>
        <li data-wiregum-cart-item hidden>
          <span data-wiregum-cart-item-name></span>
          <span data-wiregum-cart-item-price></span>
          <div data-wiregum-cart-item-row>
            <div data-wiregum-cart-item-controls>
              <button data-wiregum-cart-decrement type="button" aria-label="Decrease quantity"></button>
              <span data-wiregum-cart-item-quantity></span>
              <button data-wiregum-cart-increment type="button" aria-label="Increase quantity"></button>
            </div>
            <span data-wiregum-cart-item-subtotal></span>
          </div>
          <button data-wiregum-cart-remove type="button">Remove</button>
        </li>
      </ul>

      <div data-cart-footer>
        <!-- The widget renders a shipping country selector here when the workspace ships to more than one country. -->
        <div data-wiregum-country-selector></div>
        <div data-wiregum-cart-summary>
          <span>Total</span>
          <span data-wiregum-cart-total></span>
        </div>
        <button data-wiregum-checkout type="button">Checkout</button>
        <p class="text-center text-xs">Secure payment via Stripe Checkout.</p>
      </div>
    </div>
  </aside>
</div>
