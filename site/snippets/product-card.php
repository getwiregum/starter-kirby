<?php
// $product:      the product page to render
// $quickAdd:     show an add-to-cart button on the card (shop catalog)
// $portrait:     use a 4/5 image crop instead of a square one
// $headingLevel: heading tag for the product name, depends on the surrounding hierarchy
$quickAdd ??= false;
$portrait ??= false;
$headingLevel ??= 'h2';

$cover = $product->cover()->toFile() ?? $product->image();
$alt = $cover?->alt()->value() ?: $product->title()->value();
?>
<article class="group flex flex-col" data-wiregum-product="<?= $product->wiregumProductId()->esc() ?>">
  <a class="block overflow-hidden rounded-[10px] bg-surface-muted <?= $portrait ? 'aspect-4/5' : 'aspect-square' ?> no-underline" href="<?= $product->url() ?>" aria-label="View <?= $product->title()->esc() ?>" tabindex="-1">
    <?php if ($cover): ?>
      <img class="h-full w-full object-cover transition duration-500 group-hover:scale-[1.03]" src="<?= $cover->thumb(['width' => 900, 'height' => $portrait ? 1125 : 900, 'crop' => true])->url() ?>" alt="<?= esc($alt) ?>">
    <?php endif ?>
  </a>

  <div class="flex flex-1 flex-col gap-1.5 pt-4">
    <div class="flex items-baseline justify-between gap-4">
      <<?= $headingLevel ?> class="text-base font-semibold">
        <a class="no-underline hover:underline" href="<?= $product->url() ?>"><?= $product->title()->esc() ?></a>
      </<?= $headingLevel ?>>
      <span class="shrink-0 text-base font-semibold tabular-nums" data-wiregum-price><?= $product->fallbackPrice()->esc() ?></span>
    </div>

    <?php if ($product->shortDescription()->isNotEmpty()): ?>
      <p class="text-sm leading-snug"><?= $product->shortDescription()->esc() ?></p>
    <?php endif ?>

    <?php if ($quickAdd): ?>
      <!-- Inside a data-wiregum-product scope the widget wires this button to the product's default variant. -->
      <button class="mt-4 inline-flex items-center justify-center gap-2 self-start rounded-[10px] bg-ink px-6 py-3 text-[15px] font-semibold text-white transition hover:enabled:bg-ink/80" type="button" data-wiregum-add-to-cart><?= $product->ctaLabel()->or('Add to cart')->esc() ?></button>
    <?php endif ?>
  </div>
</article>
