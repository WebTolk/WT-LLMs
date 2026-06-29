# Third-party `com_llmstxt` Review 2026-06-16

## Scope
Read-only review of `.webtolk/tmp/com_llms.zip`, a third-party Joomla administrator component distributed as `com_llmstxt`.

## Source Evidence
- Archive: `.webtolk/tmp/com_llms.zip`
- SHA256: `147CAF8F6A11DCACCD049F0F11EDBB72605820A191BC88CBF53CF025FD989011`
- Extracted review folder: `.webtolk/tmp/com_llmstxt-review`
- Manifest: `llmstxt.xml`
- Main model: `admin/src/Model/LlmstxtModel.php`
- Main template: `admin/tmpl/llmstxt/default.php`
- Config: `admin/config.xml`

## What It Is
`com_llmstxt` is a small administrator-only Joomla component for generating:

- `llms.txt`;
- `llms-full.txt`.

It has no custom database table, no content history, no editable document entity, and no `llms.json` support. Its state is stored in component parameters.

## Useful Ideas

### Automatic `llms-full.txt` generator
The most useful part is the `llms-full.txt` generation approach:

- read `sitemap.xml`;
- query published `com_content` articles and categories;
- reconstruct expected SEF URLs from category path + article alias;
- keep only articles whose URLs exist in the sitemap;
- group links by category;
- limit links per category;
- use article meta descriptions as link descriptions.

This can become a future `llms-full.txt` generator mode for `com_wtllms`, but should be implemented with Joomla routing where possible instead of relying only on category path + alias.

### Menu-based `## Links` section
The component can build a `## Links` section from selected Joomla menus:

- only selected menu types are used;
- only top-level site menu items are used;
- separator, heading, alias and container menu item types are excluded;
- menu item descriptions come from `note`, then `menu_meta_description`;
- menu item IDs can be excluded.

This is directly relevant to `com_wtllms`: the current manual `llms.json` link selector could later add a "generate from selected menus" helper.

### Editor guidance in component parameters
The RU/EN note fields in `admin/config.xml` are useful UX content:

- what the component generates;
- checklist before first generation;
- where article descriptions come from;
- where menu descriptions come from.

This should be adapted into `com_wtllms` help text or documentation, not copied verbatim.

### File preview and status panel
The component displays:

- current file existence;
- size;
- modified time;
- backup existence;
- preview tabs for `llms.txt` and `llms-full.txt`.

`com_wtllms` already has `llms.txt` DB/file drift status. A future enhancement could add preview panes and, if `llms-full.txt` is implemented, a second file-status block.

### Backup-before-overwrite behavior
Before writing root files, it copies the previous file to `.bak`.

This is useful as an optional safety layer, but should be reconciled with `com_wtllms` content history so backups do not become the primary versioning mechanism.

## Not Suitable For Direct Copy

### No Joomla content history
The third-party component has no versionable table/entity. This conflicts with the `com_wtllms` architecture where editable content is tracked through Joomla content history.

### `llms.txt` is generated, not manually authored
`com_llmstxt` generates `llms.txt` from site config and menus. `com_wtllms` intentionally keeps `llms.txt` as a pasted/manual Markdown document. The generator should not replace the current manual field.

### No `llms.json`
It does not address the current `com_wtllms` `llms.json` form/generation model.

### URL matching is brittle
Article URL matching is built from:

- category path;
- article alias;
- sitemap URL membership.

This may fail with custom routing, menu aliases, multilingual routing, non-standard SEF, category menu items, or extensions that alter article URLs. A `com_wtllms` implementation should prefer Joomla route generation or at least treat sitemap matching as a filter, not the only source of truth.

### Uses raw file functions
The component uses `file_put_contents()`, `@copy()`, `@file_get_contents()`, and `simplexml_load_*()`. For `com_wtllms`, prefer Joomla filesystem APIs and explicit error handling.

### Admin UI uses older helper style
The admin view uses `ToolbarHelper` and `HTMLHelper::_('behavior.formvalidator')`. It is acceptable in many Joomla 4/5 contexts but does not match the current `com_wtllms` implementation style.

## Static Check Results
- PHP lint passed for all extracted PHP files.
- XML parse passed for `llmstxt.xml`, `admin/config.xml`, and `admin/forms/config.xml`.
- No direct superglobal usage was found in the checked source.

## Recommended Backlog Items For `com_wtllms`

1. Add optional `llms-full.txt` generation mode.
   Use the third-party sitemap + article/category grouping idea, but generate URLs via Joomla-aware routing where possible.

2. Add "Generate Links From Menus" helper for `llms.json`.
   Reuse the idea of selected menus, top-level item filtering, excluded item IDs, and descriptions from menu note/meta description.

3. Add editor guidance/help text.
   Adapt the RU checklist and description-source explanations into `com_wtllms` documentation or help panels.

4. Add preview panes.
   Show generated `llms.txt`, `llms.json`, and future `llms-full.txt` before writing files.

5. Consider optional root-file backup.
   If added, keep Joomla content history as the authoritative versioning layer and treat `.bak` only as filesystem safety.

## Current Decision
Do not merge or install `com_llmstxt` as-is.

Use it as a reference for future generator features, especially `llms-full.txt`, menu-derived link suggestions, editor guidance, and preview/status UX.
