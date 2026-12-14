<?php

use Kirby\Cms\Page;

return function (Page $page) {
    return [
        'products' => $page->children()->listed()->template('product'),
    ];
};
