<?php

use Kirby\Cms\Page;

// The cover image comes from the page model: see site/models/product.php.
return function (Page $page) {
    return [
        'shop' => $page->parent(),
    ];
};
