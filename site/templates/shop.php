<?php snippet('layout', slots: true) ?>
<?php slot() ?>

<section class="wrapper pt-16 md:pt-24">
  <div class="flex flex-wrap items-end justify-between gap-6">
    <h1 class="display text-6xl md:text-8xl"><?= $page->title()->esc() ?></h1>
    <p class="text-sm font-semibold tabular-nums"><?= $products->count() ?> <?= $products->count() === 1 ? 'product' : 'products' ?></p>
  </div>
  <?php if ($page->text()->isNotEmpty()): ?>
    <div class="mt-6 max-w-xl text-lg leading-snug">
      <?= $page->text()->kt() ?>
    </div>
  <?php endif ?>
</section>

<section class="wrapper py-12 md:py-16">
  <div class="grid gap-x-6 gap-y-12 sm:grid-cols-2">
    <?php foreach ($products as $product): ?>
      <?php snippet('product-card', ['product' => $product, 'quickAdd' => true, 'portrait' => true]) ?>
    <?php endforeach ?>
  </div>
</section>

<?php endslot() ?>
