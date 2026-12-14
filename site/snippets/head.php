<?php

$title = $page->isHomePage()
    ? $site->title()->value()
    : $page->title()->value() . ': ' . $site->title()->value();

// The first non-empty field wins. `excerpt()` renders KirbyText,
// strips the HTML and shortens the result without cutting words.
$description = $page->shortDescription()
    ->or($page->text())
    ->or($site->description())
    ->excerpt(155)
    ->value();

// Product pages have a cover (site/models/product.php), other pages use their first image.
$ogImage = $page instanceof ProductPage ? $page->cover() : $page->image();

// WireGum settings live in site/config/config.php and can be overridden with env vars.
$widgetUrl = option('wiregum.widgetUrl', '');
$organization = option('wiregum.organization', '');
$locale = option('wiregum.locale', 'en');

?>
<!DOCTYPE html>
<html lang="<?= esc($locale, 'attr') ?>" class="no-js">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= esc($title) ?></title>
  <?php if ($description): ?>
    <meta name="description" content="<?= esc($description, 'attr') ?>">
  <?php endif ?>

  <meta property="og:title" content="<?= esc($title, 'attr') ?>">
  <meta property="og:type" content="website">
  <meta property="og:url" content="<?= $page->url() ?>">
  <meta property="og:site_name" content="<?= $site->title()->esc('attr') ?>">
  <?php if ($description): ?>
    <meta property="og:description" content="<?= esc($description, 'attr') ?>">
  <?php endif ?>
  <?php if ($ogImage): ?>
    <meta property="og:image" content="<?= $ogImage->crop(1200, 630)->url() ?>">
    <meta name="twitter:card" content="summary_large_image">
  <?php else: ?>
    <meta name="twitter:card" content="summary">
  <?php endif ?>

  <link rel="icon" href="<?= url('favicon.ico') ?>" sizes="32x32">
  <link rel="preload" href="<?= url('assets/fonts/MonaSansVF.woff2') ?>" as="font" type="font/woff2" crossorigin>

  <script>
    document.documentElement.classList.remove('no-js');
    document.documentElement.classList.add('js');
  </script>

  <?= css('assets/css/site.css') ?>

  <?php if ($widgetUrl !== '' && $organization !== ''): ?>
    <!-- The widget reads this config, hydrates the [data-wiregum-*] markup, and exposes html[data-wiregum-status] for the CSS skeleton. Kirby markup stays intact when this origin is not authorized. -->
    <script type="application/json" data-wiregum-config><?= json_encode([
      'organization' => $organization,
      'locale' => $locale,
      'successPath' => '/',
      'cancelPath' => '/shop',
    ], JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?></script>
    <script async src="<?= esc($widgetUrl, 'attr') ?>"></script>
  <?php endif ?>
</head>
