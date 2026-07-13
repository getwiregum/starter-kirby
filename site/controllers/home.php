<?php

return function ($page, $site) {
    $shop = $site->find('shop');

    // Editors pick featured products in the Panel; fall back to the first three.
    $featured = $page->featured()->toPages();

    if ($featured->isEmpty() && $shop) {
        $featured = $shop->children()->listed()->template('product')->limit(3);
    }

    return [
        'shop' => $shop,
        'featured' => $featured,
    ];
};
