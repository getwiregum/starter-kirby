<?php snippet('layout', slots: true) ?>
<?php slot() ?>

<section class="wrapper pb-16 pt-20 md:pb-24 md:pt-32">
  <h1 class="display max-w-5xl text-5xl sm:text-7xl md:text-8xl"><?= $page->headline()->or($page->title())->esc() ?></h1>
  <?php if ($page->text()->isNotEmpty()): ?>
    <div class="mt-8 max-w-2xl text-xl leading-snug md:text-2xl">
      <?= $page->text()->kt() ?>
    </div>
  <?php endif ?>
  <div class="mt-10 flex flex-wrap items-center gap-6">
    <a class="inline-flex items-center justify-center gap-2 rounded-[10px] bg-ink px-6 py-3 text-[15px] font-semibold text-white no-underline transition hover:bg-ink/80" href="<?= $shop?->url() ?>">Browse the shop</a>
    <a class="text-[15px] font-semibold underline" href="https://wiregum.com/docs/kirby" target="_blank" rel="noreferrer">How it works</a>
  </div>
</section>

<!-- This section documents the starter itself, so its copy lives in the template rather than the Panel. -->
<section class="wrapper py-16 md:py-24" aria-labelledby="how-it-works">
  <h2 id="how-it-works" class="display text-4xl md:text-6xl">How it works</h2>

  <div class="mt-10 grid gap-x-10 gap-y-12 md:mt-14 md:grid-cols-3">
    <div>
      <span class="display block text-5xl" aria-hidden="true">01</span>
      <h3 class="mt-5 text-lg font-bold">Edit in Kirby</h3>
      <p class="mt-2 text-[15px] leading-snug">Pages, copy and product imagery live in the Panel. Each product links to WireGum through one stable public ID.</p>
    </div>
    <div>
      <span class="display block text-5xl" aria-hidden="true">02</span>
      <h3 class="mt-5 text-lg font-bold">Connect WireGum</h3>
      <p class="mt-2 text-[15px] leading-snug">The storefront widget hydrates live prices, variants and the cart straight from your WireGum workspace.</p>
    </div>
    <div>
      <span class="display block text-5xl" aria-hidden="true">03</span>
      <h3 class="mt-5 text-lg font-bold">Check out with Stripe</h3>
      <p class="mt-2 text-[15px] leading-snug">Checkout redirects to Stripe. WireGum keeps track of orders, stock and fulfilment for you.</p>
    </div>
  </div>
</section>

<?php if ($featured->isNotEmpty()): ?>
  <section class="wrapper py-16 md:py-24" aria-labelledby="featured-products">
    <div class="flex flex-wrap items-baseline justify-between gap-4">
      <h2 id="featured-products" class="display text-4xl md:text-6xl">Featured</h2>
      <a class="text-[15px] font-semibold underline" href="<?= $shop?->url() ?>">View all products</a>
    </div>

    <div class="mt-10 grid gap-x-6 gap-y-10 sm:grid-cols-2 lg:grid-cols-3 md:mt-14">
      <?php foreach ($featured as $product): ?>
        <?php snippet('product-card', ['product' => $product, 'headingLevel' => 'h3']) ?>
      <?php endforeach ?>
    </div>
  </section>
<?php endif ?>

<?php endslot() ?>
