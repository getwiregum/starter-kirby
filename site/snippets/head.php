<?php

use Kirby\Toolkit\Str;

$title = $page->isHomePage()
    ? $site->title()->value()
    : $page->title()->value() . ': ' . $site->title()->value();

$description = Str::excerpt(
    strip_tags($page->shortDescription()->or($page->text())->or($site->description())->kt()->value()),
    155
);

$ogImage = $page->cover()->toFile() ?? $page->image();

// WireGum settings live in site/config/config.php and can be overridden with env vars.
$widgetUrl = option('wiregum.widgetUrl', '');
$organization = option('wiregum.organization', '');
$locale = option('wiregum.locale', 'en');

?>
<!DOCTYPE html>
<html lang="<?= esc($locale) ?>" class="no-js">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= esc($title) ?></title>
  <?php if ($description): ?>
    <meta name="description" content="<?= esc($description) ?>">
  <?php endif ?>

  <meta property="og:title" content="<?= esc($title) ?>">
  <meta property="og:type" content="website">
  <meta property="og:url" content="<?= $page->url() ?>">
  <meta property="og:site_name" content="<?= $site->title()->esc() ?>">
  <?php if ($description): ?>
    <meta property="og:description" content="<?= esc($description) ?>">
  <?php endif ?>
  <?php if ($ogImage): ?>
    <meta property="og:image" content="<?= $ogImage->thumb(['width' => 1200, 'height' => 630, 'crop' => true])->url() ?>">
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
