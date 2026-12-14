<?php

use Kirby\Cms\File;
use Kirby\Cms\Page;

/**
 * Page model for product pages
 *
 * Kirby loads this class for every page with the `product` template.
 * Model methods take precedence over content fields with the same name,
 * so `$product->cover()` returns a file instead of the raw `cover` field.
 */
class ProductPage extends Page
{
    /**
     * The cover picked in the Panel, or the first image as a fallback
     */
    public function cover(): File|null
    {
        return $this->content()->get('cover')->toFile() ?? $this->image();
    }
}
