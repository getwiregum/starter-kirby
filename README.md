# WireGum × Kirby starter

A small, production-minded storefront starter for [Kirby 6](https://getkirby.com) and [WireGum](https://wiregum.com).

Kirby owns the editorial layer: pages, copy and product imagery stay in the Panel. WireGum provides live prices, variants, cart state and Stripe Checkout through its storefront widget. Stripe handles the payments.

Read the full integration guide at [wiregum.com/docs/kirby](https://wiregum.com/docs/kirby).

> [!IMPORTANT]
> This starter is MIT-licensed, but **Kirby itself is commercial software**. It is free to try on a local machine, and you must [buy a Kirby license](https://getkirby.com/buy) as soon as your site goes public. Kirby is not bundled with this repository — `composer install` downloads it into the git-ignored `kirby/` folder.

## What is included

- A home page with a hero, a "how it works" section and featured products picked in the Panel
- A shop catalog with quick add-to-cart, and product pages with live prices and variant selectors
- An accessible, fully themeable cart drawer
- Graceful degradation: the widget checks that the storefront API is reachable from the current origin. If it is not, Kirby's images, copy and fallback prices stay visible and the buy buttons are disabled. No widget error replaces your content
- Four seeded demo products, including a t-shirt with Size and Color variants, wired to the public WireGum demo workspace
- Tailwind CSS v4 with a small token set (Mona Sans, monochrome palette, WireGum pink reserved for the cart badge) and a few small dependency-free ES modules

## Requirements

- PHP 8.3 or newer
- Composer
- Node.js 18.20 or newer
- A [Kirby license](https://getkirby.com/buy) for any public site — trying it locally is free
- A WireGum workspace with the storefront domain authorized

## Quick start

```sh
composer install
npm install
npm run build
composer start
```

Open `http://localhost:8000` for the storefront and `http://localhost:8000/panel` to create the first Kirby user.

During development, run `npm run dev` in a second terminal to watch Tailwind and JavaScript changes.

### Try the live demo flow

The seeded content points at the public WireGum demo workspace, which authorizes the local origin `http://starter-kirby.test` and the hosted demo at `https://starter-kirby.wiregum.com`. Serve the project locally under `http://starter-kirby.test` (with [Laravel Herd](https://herd.laravel.com) or Valet, a folder named `starter-kirby` gives you exactly that) and the full flow works out of the box: live prices, variant selectors, cart and Stripe test checkout.

On any other origin (including `localhost:8000`) the demo runs in fallback mode by design: Kirby's content and fallback prices stay visible while **Add to cart** and checkout are disabled. Connect your own workspace and authorize your origin to lift that.

## Connect your own workspace

WireGum settings live in [site/config/config.php](site/config/config.php) and can be overridden per environment:

| Env var                | What it is                                                                                            |
| ---------------------- | ----------------------------------------------------------------------------------------------------- |
| `WIREGUM_WIDGET_URL`   | The storefront widget URL for your WireGum instance, e.g. `https://wiregum.com/api/storefront/widget` |
| `WIREGUM_ORGANIZATION` | Your workspace slug, from the WireGum dashboard                                                       |
| `WIREGUM_LOCALE`       | The storefront locale, e.g. `en` or `it`                                                              |

Alternatively, use Kirby's host-specific config (e.g. `site/config/config.example.com.php`), with no extra tooling needed.

Then:

1. In WireGum → Storefront settings, authorize the exact origin your site runs on (including `localhost:8000` for local work) and add at least one shipping rate
2. In the Kirby Panel, set each product's **WireGum product ID** to a reference from WireGum → Products: either the public ID (`wg_…`) or the product slug. The ID survives renames, the slug is easier to read; this starter uses the IDs
3. Replace the demo product IDs and imagery before using the starter for a real store

## How the integration works

- [site/snippets/head.php](site/snippets/head.php) embeds the WireGum settings as a JSON `data-wiregum-config` block and loads the widget script; no custom JavaScript is needed
- The widget reads the config, hydrates the commerce markup, and exposes its lifecycle on `<html data-wiregum-status>` (`loading`, `ready`, `unavailable`) for the CSS skeleton. When the origin is not authorized it keeps the Kirby markup intact and disables the buy buttons instead
- Templates mark up commerce hooks with `data-wiregum-*` attributes: the product scope ([site/templates/product.php](site/templates/product.php)), prices, the variant selector, quantity and add-to-cart
- The cart drawer ([site/snippets/cart-drawer.php](site/snippets/cart-drawer.php)) contains a hidden `data-wiregum-cart-item` template the widget clones for every line, keeping the markup fully themeable
- The widget renders variant selectors automatically for multi-variant products, as shown by the seeded t-shirt

The key integration points carry short code comments explaining each pattern.

## Editing content

Everything editorial is in the Panel: the home hero and featured products, the shop introduction, the not-found message, and per-product copy, imagery, fallback price and CTA label. The site blueprint stays free of infrastructure settings by design.

## Project structure

```text
assets/css/tailwind.css    Design tokens and WireGum widget styling (Tailwind v4)
content/                   Seeded content and demo product images
site/blueprints/           Panel schemas for Site, Home, Shop, Product and Error
site/controllers/          Template logic (featured products, catalog)
site/models/               Page model for products (cover image with fallback)
site/plugins/              Cache busting for css() and js()
site/snippets/             Layout, header, footer, product card, cart drawer
site/templates/            Storefront page templates
src/js/                    Cart drawer a11y, cart badge and wordmark effect
```

## Deploying

Deploy like any Kirby site: PHP 8.3+, point the web server at the project root, make `media/`, `site/cache/`, `site/sessions/` and `site/accounts/` writable, and set the `WIREGUM_*` env vars for the target host. Remember to authorize the production origin in WireGum.

## Links

- [WireGum](https://wiregum.com) · [Kirby guide](https://wiregum.com/docs/kirby) · [GitHub](https://github.com/getwiregum)
- [Kirby CMS](https://getkirby.com)

## License

The starter code (templates, snippets, blueprints, styles and scripts) is [MIT-licensed](LICENSE).

Kirby has its own [proprietary license](https://getkirby.com/license) and is therefore not part of this repository: Composer installs it separately. You can develop and test locally for free, but every public Kirby site needs a [paid license](https://getkirby.com/buy).
