<?php snippet('head') ?>

<body id="<?= $page->intendedTemplate()->name() ?>" class="flex min-h-screen flex-col bg-white text-ink antialiased">

  <a class="sr-only focus:not-sr-only focus:absolute focus:left-4 focus:top-4 focus:z-50 focus:rounded-[10px] focus:bg-ink focus:px-4 focus:py-2 focus:text-sm focus:text-white" href="#main">Skip to main content</a>

  <?php snippet('announcement') ?>
  <?php snippet('header') ?>

  <main id="main" class="flex-1">
    <!-- $slot holds everything a template renders between snippet('layout', slots: true) and endsnippet(). -->
    <?= $slot ?>
  </main>

  <?php snippet('footer') ?>
  <?php snippet('cart-drawer') ?>

  <?= js('assets/js/site.js', ['type' => 'module']) ?>
</body>
</html>
