<?php $shop = page('shop') ?>
<header id="site-header" class="sticky top-0 z-40 border-b border-line bg-white">
  <div class="wrapper flex h-16 items-center justify-between gap-6">
    <!-- data-gummy makes the wordmark letters stretch toward the cursor (src/js/gummy-logo.js). -->
    <a href="<?= $site->url() ?>" class="text-xl font-bold uppercase leading-none no-underline [font-stretch:96%]" data-gummy>
      <?= $site->title()->esc() ?>
    </a>

    <div class="flex items-center gap-5">
      <!-- isOpen() is true on the shop and on every product inside it. -->
      <a class="text-[15px] font-semibold <?= $shop->isOpen() ? 'underline' : 'no-underline hover:underline' ?>" href="<?= $shop->url() ?>"<?= attr(['aria-current' => $shop->isActive() ? 'page' : null], ' ') ?>>Shop</a>
      <button class="relative inline-flex h-11 w-11 items-center justify-center transition hover:opacity-70" type="button" data-cart-modal-trigger aria-haspopup="dialog" aria-controls="cart-modal" aria-expanded="false" aria-label="Open cart">
        <svg class="h-5 w-5" aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
          <path d="M6.5 8.5h11l-1 11h-9l-1-11Z" />
          <path d="M9 9V6a3 3 0 0 1 6 0v3" />
        </svg>
        <span class="absolute -right-0.5 -top-0.5 grid h-5 min-w-5 place-items-center rounded-full bg-brand px-1 text-xs font-bold leading-none tabular-nums text-white" data-wiregum-cart-count hidden>0</span>
      </button>
    </div>
  </div>
</header>
