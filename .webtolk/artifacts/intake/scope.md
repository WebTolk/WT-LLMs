# Scope

## 2026-06-23T12:50:00+04:00 - audit point 6 scope

In scope:
- inspect `com_wtllms/api/src/Controller/JsonControllerTrait.php`;
- inspect each REST controller that consumes `getJsonInput()`;
- compare the current behavior with local Joomla core input/API-controller patterns;
- collect static and safe runtime evidence for malformed JSON requests;
- document the findings and the Joomla-canonical remediation direction.

Out of scope:
- code implementation in this step;
- database/data cleanup caused by historical malformed requests;
- broader REST architecture refactor away from custom controllers in this step.

## 2026-06-23T12:17:17+04:00 - audit point 5 scope

In scope:
- remove special runtime handling of public `force_update=1` from `plg_system_wtmdsitealternateversion`;
- preserve canonical URL and alternate Markdown URL cleanup so `force_update` remains a no-op if present in incoming URLs;
- rebuild and browser-install the package on `joomla.local`;
- run focused runtime smoke with temporary plugin enablement, then restore the default disabled plugin state;
- record the Joomla Pagination allowed-parameter behavior as investigation context only.

Out of scope:
- cache-key normalization changes for arbitrary query parameters;
- new ACL for cache invalidation;
- CLI/API cache purge surface;
- changes to `?markdown=1`, `.md`, or `Accept: text/markdown` negotiation beyond removing `force_update` special behavior.

## 2026-06-22T19:20:00+04:00 - 0.1.23 scope

In scope:
- source and package payload changes for `pkg_wtllms` `0.1.23`;
- shared profile usage in generated `llms.txt`, `llms-full.txt`, and `llms.json`;
- component parameter for generation language;
- localized txt labels/section titles in English and Russian;
- REST/admin generation path alignment for `llms.txt` and `llms.json`;
- public schema descriptor update if generated JSON shape changes;
- browser and REST verification on `joomla.local`.

Out of scope:
- Joomla core fixes;
- `llms-full.txt` REST generation endpoint;
- runtime statistics;
- legacy migration fallbacks for unreleased intermediate shapes.

## In Scope
- Joomla system plugin structure: manifest, service provider, extension class, language files.
- Request detection for `.md`, `?markdown=1`, and `Accept: text/markdown`.
- `.md` route normalization before Joomla routing.
- Alternate Markdown discovery tag in HTML head.
- Extraction modes: component buffer, CSS selector, full page.
- HTML cleanup and original HTML-to-Markdown conversion.
- Absolute URL rewriting for links and images.
- YAML frontmatter: title, description, url, date, language.
- JSON-LD extraction and fenced code blocks.
- Markdown response headers and noindex canonical behavior.
- Joomla output cache usage for guest Markdown responses and cache invalidation on content changes.
- Shared packager config and Phing bridge.
- Flow artifacts, logs, QA, packaging, browser verification.

## Package Redesign Addendum
- Convert the deliverable from a single system plugin ZIP to a Joomla package.
- Add component `com_wtllms` under package `pkg_wtllms`.
- Rename the existing system plugin to include the WT prefix: `plg_system_wtmdsitealternateversion`.
- Component must generate physical root files: `llms.txt`, `llms-full.txt`, and `llms.json`.
- `llms-full.txt` is in scope since `0.1.4`.
- `llms.txt` must be a standalone manual Markdown document field suitable for pasting AI-generated content from chat; the component writes this field to `/llms.txt`.
- `llms.json` is filled manually through a compact form so URLs can be selected/controlled precisely.
- `llms.json` MVP form: raw JSON header, repeatable sections, and raw JSON footer.
- Each `llms.json` section has a title, intent, and repeatable links.
- Each link supports menu item selection or custom URL input.
- Versioning for generated llms content must use Joomla content history patterns, not ad hoc backup files.
- Request statistics for physical root files is a separate concern and likely requires a runtime plugin or server-log import.

## 0.1.4 Scope Addendum
- Add separate administrator views for `llms.txt`, `llms-full.txt`, and `llms.json`.
- Add component administrator menu links for all three views.
- Remove the owner-facing `title` field from the singleton edit UI.
- Keep note/version note in the right column, matching Joomla article-edit ergonomics.
- Remove the `Save & Close` toolbar button; keep Save/Apply, Generate Files, Versions, and Cancel.

## 0.1.5 Scope Addendum
- Add a `Просмотреть` toolbar link to `llmstxt`, `llmsfull`, and `llmsjson`.
- Use view-specific root-file targets:
  - `/llms.txt`;
  - `/llms-full.txt`;
  - `/llms.json`.
- Open the preview in a new tab.
- Do not change database schema or generation content.

## Out of Scope For This Slice
- Features outside the minimal administrator component `com_wtllms`.
- Vendor dependency on league/html-to-markdown or Composer packages.
- Cloudflare integration controls beyond documented compatibility note.
- Schema generation; existing page JSON-LD is extracted from rendered HTML.

## Boundaries
- Write scope is this repository only.
- Shared tools under `E:/.agents` are read/executed but not copied, except project-local `.webtolk` flow already copied.
- Joomla stand changes are limited to extension install/enable/configure and test content if needed.
