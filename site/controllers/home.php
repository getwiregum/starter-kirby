<?php

use Kirby\Cms\Page;
use Kirby\Cms\Site;

return function (Page $page, Site $site) {
    $shop = $site->find('shop');

    // Editors pick featured products in the Panel. `listed()` drops any
    // product that was unpublished after it was picked.
    $featured = $page->featured()->toPages()->listed();

    // Fall back to the first three products of the shop.
    if ($featured->isEmpty() && $shop) {
        $featured = $shop->children()->listed()->template('product')->limit(3);
    }

    return [
        'shop' => $shop,
        'featured' => $featured,
    ];
};
