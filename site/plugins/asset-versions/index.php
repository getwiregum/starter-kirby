<?php

use Kirby\Cms\App;
use Kirby\Filesystem\F;

/**
 * Cache busting for css() and js()
 *
 * Kirby passes every URL printed by css() and js() through the `css` and
 * `js` components. This plugin replaces both to append the file's
 * modification time, e.g. assets/css/site.css?v=1765720000, so browsers
 * download a fresh copy after every `npm run build`.
 */
$withVersion = function (App $kirby, string $url): string {
    $file = $kirby->root('index') . '/' . $url;

    // Leave remote URLs and missing files untouched.
    if (F::exists($file) === false) {
        return $url;
    }

    return $url . '?v=' . F::modified($file);
};

App::plugin('getwiregum/asset-versions', [
    'components' => [
        'css' => $withVersion,
        'js' => $withVersion,
    ],
]);
