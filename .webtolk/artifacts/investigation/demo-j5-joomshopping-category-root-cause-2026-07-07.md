# demo-j5 JoomShopping Category Root Cause - 2026-07-07

## Question

Why does `https://demo-j5.web-tolk.ru/joomshopping.md` not contain the visible product cards and prices shown on `https://demo-j5.web-tolk.ru/joomshopping`?

## Root Cause

The missing content is not the JoomShopping category component body itself.

It is separate module output rendered outside the category component buffer.

## Evidence

### What the HTML page contains inside the main category content

The external HTML snapshot shows that the category page main content contains only:

- breadcrumbs
- category image `Женская одежда`
- category heading/link `Женская одежда`
- footer text `Copyright MAXXmarketing GmbH`
- link `JoomShopping Download & Support`

Reference: `.webtolk/tmp/demo-j5-catalog-html.md`

### What the HTML page contains after that main content

The same HTML snapshot then shows separate blocks after the category content:

- heading `WT Joomshopping Swiper.js carousel`
- a 9-item product carousel with prices
- heading `Модуль просмотренных товаров WT JShopping Last Seen Products`

Those blocks are outside the earlier `main` category section in the captured page structure.

Reference: `.webtolk/tmp/demo-j5-catalog-html.md`

### What the Markdown page contains

The Markdown snapshot contains exactly the category-shell content:

- breadcrumbs
- category image
- category link `Женская одежда`
- `Copyright MAXXmarketing GmbH`
- `JoomShopping Download & Support`
- JSON-LD item list for the category page

It does not contain the carousel module or the last-seen-products module.

Reference: `.webtolk/tmp/demo-j5-catalog-md.md`

### Why the plugin behaves this way

The current live configuration already recorded in flow uses `extraction_method=component`.

In that mode the plugin prefers Joomla's component buffer as the Markdown source:

- `plg_system_wtmdsitealternateversion/src/Extension/WtMdSiteAlternateVersion.php:251-255`
- component buffer capture: `plg_system_wtmdsitealternateversion/src/Extension/WtMdSiteAlternateVersion.php:94-99`

So content rendered by separate modules outside the component buffer is excluded before Markdown conversion.

### Why this is specifically a module issue on this page

Existing stand evidence already records that demo-j5 has these installed modules/extensions:

- `WT Joomshopping Swiper.js carousel`
- `WT JShopping Last Seen Products`

Reference: `.webtolk/tmp/demo-j5-ext-offset360.json`

The missing product cards/prices on `/joomshopping` match the visible output of `WT Joomshopping Swiper.js carousel`, not a lost JoomShopping category component subtree.

## Conclusion

For `/joomshopping`, the current mismatch is not caused by JoomShopping category markup being stripped out of the component output.

The category component content is already present in Markdown.

What is missing is extra module content rendered around the page:

- `WT Joomshopping Swiper.js carousel`
- `WT JShopping Last Seen Products`

So the actual cause is page composition plus `extraction_method=component`, not a JoomShopping-specific category parsing failure.

## Practical Implication

If the owner wants `/joomshopping.md` to include those product cards too, that becomes a product decision:

- either broaden extraction beyond the component buffer;
- or deliberately collect selected module output for Markdown responses;
- and then review `strip_selectors` so module wrappers are not removed.

That is a broader behavior change than the already closed product-page selector fix.
