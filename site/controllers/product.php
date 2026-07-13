<?php

return function ($page) {
    return [
        'shop' => $page->parent(),
        'cover' => $page->cover()->toFile() ?? $page->image(),
    ];
};
