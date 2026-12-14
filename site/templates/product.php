<?php snippet('layout', slots: true) ?>

<!-- A WireGum reference connects this Kirby page to a WireGum product. Public ID and slug both work; the wg_… ID stays stable across renames. -->
<article class="wrapper py-10 md:py-16" data-wiregum-product="<?= $page->wiregumProductId()->esc('attr') ?>">
  <a class="mb-8 inline-flex items-center gap-1.5 text-sm font-semibold no-underline transition hover:opacity-70" href="<?= $shop->url() ?>">
    <svg class="h-4 w-4" aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="m15 18-6-6 6-6" /></svg>
    Back to shop
  </a>

  <div class="grid items-start gap-10 md:grid-cols-2 lg:gap-16">
    <div class="overflow-hidden rounded-[10px] bg-surface-muted md:sticky md:top-24">
      <?php if ($cover = $page->cover()): ?>
        <?php $image = $cover->crop(1200, 1200) ?>
        <img class="aspect-square h-full w-full object-cover" src="<?= $image->url() ?>" width="<?= $image->width() ?>" height="<?= $image->height() ?>" alt="<?= $cover->alt()->or($page->title())->esc('attr') ?>">
      <?php endif ?>
    </div>

    <div class="flex max-w-xl flex-col items-start">
      <h1 class="display text-5xl md:text-6xl"><?= $page->title()->esc() ?></h1>
      <p class="mt-5 text-2xl font-semibold tabular-nums" data-wiregum-price><?= $page->fallbackPrice()->esc() ?></p>

      <?php if ($page->description()->isNotEmpty()): ?>
        <div class="mt-6 text-lg leading-snug">
          <?= $page->description()->kt() ?>
        </div>
      <?php endif ?>

      <div class="mt-9 grid w-full gap-5">
        <!-- The widget fills this with variant selectors; a CSS shimmer covers the loading state. Keep the element empty. -->
        <div data-wiregum-variant-selector></div>

        <div class="flex gap-3">
          <input class="w-20 rounded-[10px] border border-ink px-3 py-2.5 text-center text-sm tabular-nums" data-wiregum-quantity type="number" min="1" value="1" aria-label="Quantity">
          <button class="inline-flex flex-1 items-center justify-center gap-2 rounded-[10px] bg-ink px-6 py-3 text-[15px] font-semibold text-white transition hover:enabled:bg-ink/80" type="button" data-wiregum-add-to-cart><?= $page->ctaLabel()->or('Add to cart')->esc() ?></button>
        </div>
      </div>

      <!-- Only visible when the widget cannot reach an authorized workspace (html[data-wiregum-status="unavailable"]). -->
      <p class="mt-5 hidden text-xs leading-snug" data-wiregum-unavailable-note>
        Live commerce is disabled on this origin. The demo workspace only authorizes <code>http://starter-kirby.test</code> — see the README to connect your own workspace.
      </p>

      <p class="mt-5 inline-flex items-center gap-1.5 text-xs font-medium">
        <svg class="h-3.5 w-3.5" aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="5" y="11" width="14" height="9" rx="2" /><path d="M8 11V8a4 4 0 0 1 8 0v3" /></svg>
        Secure checkout via Stripe
      </p>
    </div>
  </div>
</article>

<?php endsnippet() ?>
