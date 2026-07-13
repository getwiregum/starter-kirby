<?php

return function ($page) {
    return [
        'products' => $page->children()->listed()->template('product'),
    ];
};
