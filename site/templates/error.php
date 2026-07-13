<?php snippet('layout', slots: true) ?>
<?php slot() ?>

<section class="wrapper flex flex-col items-start py-24 md:py-36">
  <h1 class="display text-7xl md:text-9xl"><?= $page->title()->esc() ?></h1>
  <p class="mt-6 max-w-md text-lg leading-snug">The page you are looking for does not exist or has been moved.</p>
  <div class="mt-10 flex flex-wrap items-center gap-6">
    <a class="inline-flex items-center justify-center gap-2 rounded-[10px] bg-ink px-6 py-3 text-[15px] font-semibold text-white no-underline transition hover:bg-ink/80" href="<?= $site->url() ?>">Back home</a>
    <a class="text-[15px] font-semibold underline" href="<?= page('shop')->url() ?>">Browse the shop</a>
  </div>
</section>

<?php endslot() ?>
