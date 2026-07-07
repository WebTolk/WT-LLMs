# demo-j5 Plugin Settings Impact - 2026-07-07

## Question

Do the current Markdown system-plugin settings influence the remaining content mismatch on the homepage and the JoomShopping category-root page?

## Short Answer

Yes.

The current saved plugin settings are part of the reason for the remaining mismatch.

## Evidence

### Saved live setting already recorded for demo-j5

Existing live-admin evidence in this flow already records:

- `extraction_method=component`
- `preserve_selectors=form.jshop`
- the product-page fix after removing raw `form` from the strip list and preserving `form.jshop`

References inside the current flow:

- `.webtolk/logs/verification-log.md`
- `.webtolk/artifacts/investigation/markdown-selector-cleanup-design-2026-07-06.md`
- `.webtolk/artifacts/orchestration/stage-decision.md`

### Source behavior tied to the setting

Plugin manifest exposes these relevant parameters:

- `extraction_method` with options `component`, `selector`, `full`
- `strip_selectors`
- `preserve_selectors`

Source confirms that when `extraction_method=component`, the plugin returns the Joomla component buffer first:

- `plg_system_wtmdsitealternateversion/wtmdsitealternateversion.xml:36-45`
- `plg_system_wtmdsitealternateversion/src/Extension/WtMdSiteAlternateVersion.php:249-269`
- `plg_system_wtmdsitealternateversion/src/Extension/WtMdSiteAlternateVersion.php:94-99`

That means module content outside the component buffer is not used as Markdown source when the component buffer is non-empty.

### Source behavior tied to strip rules

The default `strip_selectors` value includes module wrappers:

- `nav, .nav, .navigation, .breadcrumb, .breadcrumbs, .pagination, .pager, .moduletable, .module, .sidebar, aside`

References:

- `plg_system_wtmdsitealternateversion/wtmdsitealternateversion.xml:92-98`
- `plg_system_wtmdsitealternateversion/src/Extension/WtMdSiteAlternateVersion.php:511-523`

So even if extraction is widened later to `full` or a broader CSS selector, module-based homepage or carousel blocks can still be removed by the configured strip list.

### Route-specific evidence from the external check

Homepage HTML contains visible module-like content such as:

- `Удобный выбор ссылок для CTA`
- `WT Bootstrap image slider`
- `WT Joomshopping Swiper.js carousel`
- product cards like `Тестовый товар 1`, `Тестовый товар 5`

Homepage Markdown contains none of those strings.

JoomShopping category-root HTML contains:

- `WT Joomshopping Swiper.js carousel`
- product cards and prices like `50 ₽`, `700 ₽`, `480 ₽`

Category-root Markdown contains none of those strings.

At the same time, tested product pages are now correct in Markdown, which matches the role of `preserve_selectors=form.jshop`: it helps the product-body subtree, not homepage modules or category-root carousel modules.

## Conclusion

The remaining two mismatches are not explained by the old product-page selector bug anymore.

Current plugin settings do influence them in two ways:

1. `extraction_method=component` likely excludes homepage and category-root module content before conversion.
2. `strip_selectors` still targets `.module` and `.moduletable`, so broader extraction would still need selector review.

`preserve_selectors=form.jshop` appears relevant only to the previously fixed product-page case and does not explain the current homepage/category-root loss.

## Practical Next Check

If the owner wants the next investigation slice, the first controlled experiment should be:

- compare current `component` mode against `full` or a broader `selector` mode;
- inspect whether homepage/category-root content then appears;
- if it does, trim `strip_selectors` so required module blocks are not removed.
