<footer id="site-footer">
  <div class="wrapper flex flex-col gap-8 pb-8 pt-20 md:flex-row md:items-end md:justify-between md:pt-28">
    <div class="max-w-sm">
      <p class="text-xl font-bold uppercase leading-none [font-stretch:96%]"><?= $site->title()->esc() ?></p>
      <p class="mt-3 text-[15px] leading-snug">A demo storefront: Kirby owns the content, WireGum runs the commerce, Stripe handles the payments.</p>
    </div>
    <nav class="flex flex-wrap gap-x-6 gap-y-2 text-[15px] font-semibold" aria-label="Footer">
      <a class="no-underline hover:underline" href="https://wiregum.com" target="_blank" rel="noreferrer">WireGum</a>
      <a class="no-underline hover:underline" href="https://wiregum.com/docs/kirby" target="_blank" rel="noreferrer">Documentation</a>
      <a class="no-underline hover:underline" href="https://github.com/getwiregum/starter-kirby" target="_blank" rel="noreferrer">GitHub</a>
      <a class="no-underline hover:underline" href="https://getkirby.com" target="_blank" rel="noreferrer">Kirby CMS</a>
    </nav>
  </div>
  <div class="wrapper flex flex-wrap items-center justify-between gap-3 pb-8 text-xs">
    <span>&copy; <?= date('Y') ?> <?= $site->title()->esc() ?></span>
    <span>MIT-licensed starter kit</span>
  </div>
</footer>
