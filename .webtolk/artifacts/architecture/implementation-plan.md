# Implementation Plan

## 2026-06-23 - Audit point 6 implementation slice
- Refactor `JsonControllerTrait::getJsonInput()` into a strict request-body decoder for write actions.
- Decode with `json_decode($raw, true, 512, JSON_THROW_ON_ERROR)`.
- Reject these cases with client-request exceptions and status `400`:
  - empty raw body;
  - malformed JSON;
  - non-object top-level JSON;
  - empty object `{}` for current write endpoints.
- Replace controller-local body-only request-error responses with exceptions:
  - `DocumentController::edit()` missing content;
  - `PagesController::validateLinkData()` invalid link payload;
  - any similar write-path validation branch.
- Repair the shared JSON responder so real HTTP status and `application/json` content type are emitted before application shutdown.
- Keep successful custom JSON payloads for this slice; do not mix this fix with the broader `ApiController`/Model/Table rewrite.
- Rebuild `.packages/pkg_wtllms_0.1.25.zip`.
- Browser-install the rebuilt package on `joomla.local`.
- Run focused malformed-JSON runtime checks for write endpoints and verify actual status/header/body semantics.
- Update flow artifacts, logs, context, cursor, and handoff toward audit point 6 closure or audit point 7 follow-up.

## 2026-06-23 - Audit point 5 implementation slice
- Remove public `force_update` read from `handleAfterRender()` in the Markdown alternate system plugin.
- Keep `getCanonicalUrl()` and `getMarkdownUrl()` cleanup of `force_update` so the parameter remains a no-op if externally present.
- Rebuild `.packages/pkg_wtllms_0.1.25.zip`.
- Browser-install the rebuilt package on `joomla.local`.
- Temporarily enable the system plugin for focused runtime smoke of `?markdown=1` and `?markdown=1&force_update=1`, then restore the default disabled state.
- Update flow artifacts, logs, cursor, and handoff to point at audit point 6 as the next likely task.

## Slice 1: Source Skeleton
Create Joomla plugin manifest, service provider, extension class, language files.

## Slice 2: Request And Head Behavior
Implement `.md` route normalization, markdown request detection, alternate link generation.

## Slice 3: Conversion
Implement DOM cleanup, URL absolutization, selector extraction, HTML-to-Markdown conversion, frontmatter, JSON-LD extraction.

## Slice 4: Cache And Headers
Implement Joomla cache group, logged-in bypass, content invalidation, headers/body replacement.

## Slice 5: Build Setup
Add `.webtolk/build/package.config.json` and `phing.xml` for shared packager.

## Slice 6: Assurance
Run PHP syntax checks, PhpStorm inspections where useful, XML parse, package build, ZIP content check, browser install/runtime tests.

## Next Iteration: Package And WT LLMs Component

### Slice A: Flow And Rename Preparation
- Update package/component/plugin scope artifacts.
- Rename plugin identity from `mdsitealternateversion` to `wtmdsitealternateversion`.
- Preserve existing Markdown alternate behavior.

### Slice B: Package Skeleton
- Add package manifest `pkg_wtllms`.
- Configure package build to include component and plugin.
- Keep manifest/package versions synchronized.

### Slice C: Component Skeleton
- Add administrator component `com_wtllms`.
- Add service provider, MVC structure, language files, access/config files, and SQL install/update files.
- Add a versionable llms document/profile entity.

### Slice D: Intent Map Admin Form
- Add a standalone manual `llms.txt` Markdown textarea/editor for copy-pasting ready AI-generated content.
- Add a single-page `llms.json` form with no tabs.
- Add raw JSON header textarea.
- Add repeatable sections subform with `title`, `intent`, and nested links subform.
- Add link rows with menu item selection or custom URL.
- Add raw JSON footer textarea.
- Keep nested data to a maximum of three levels: top-level form data, section row, link row.
- Store `llms.txt` content and `llms.json` form data in the versionable component entity.

### Slice E: File Generators
- Generate `llms.txt`.
- Generate `llms-full.txt` since `0.1.4`.
- Generate `llms.json` from raw header JSON, manual sections/links, and raw footer JSON.

## 0.1.4 Implementation Addendum
- Add `llms_full_txt` to install SQL and update SQL `0.1.4.sql`.
- Add `view=llmstxt`, `view=llmsfull`, and `view=llmsjson` administrator views and templates.
- Keep one shared `DocumentModel` and one `com_wtllms.document` content-history type.
- Remove `title` from the form XML and keep model/table defaults for internal title/alias compatibility.
- Move the edit template to a wide main column plus right metadata column.
- Remove toolbar `Save & Close`.
- Add postflight menu-link normalization for existing administrator menu rows.

## 0.1.5 Implementation Addendum
- Add shared preview toolbar button in `DocumentEditView`.
- Use Joomla core `Toolbar::linkButton()` for the preview link.
- Add per-view preview target mapping:
  - `llmstxt` -> `/llms.txt`;
  - `llmsfull` -> `/llms-full.txt`;
  - `llmsjson` -> `/llms.json`.
- Open preview links in a new tab with `target="_blank"` and `rel="noopener noreferrer"`.

### Slice F: Optional Statistics Design
- Do not block MVP on request statistics.
- Define whether stats are gathered by runtime plugin, Joomla-routed files, or access-log import.

### Slice G: Assurance
- Verify package install/update.
- Verify component admin edit/versioning.
- Verify root file creation.
- Verify JSON validity and contract shape.
- Verify renamed plugin still serves Markdown alternate responses.

## 0.1.23 Implementation Addendum
- Inspect current Profile, Document, JSON builder, REST controller, and webservices route contracts through PhpStorm MCP/Serena.
- Add a Joomla component option for generation language.
- Add a txt builder/generation path that prepends localized Profile Markdown to `llms.txt` and `llms-full.txt`.
- Add mutual cross-links in generated txt files and generated `llms.json`.
- Keep Profile REST as the single API surface for profile data; remove only actual duplicate profile fields if present in other schemas.
- Update English/Russian language constants in source and package copies.
- Bump package/component/plugin versions to `0.1.23`.
- Run static checks, build package, install through Joomla administrator, then verify browser/frontend output after administrator dashboard generation.

## 2026-06-23 - WT LLMs API rewrite implementation slice
- Remove the old custom REST route set from `plg_webservices_wtllms` and register the new surface:
  - singleton `profile`;
  - singleton `document`;
  - singleton `import`;
  - CRUD `intents`;
  - CRUD `pages`;
  - public `llms.json/schema`.
- Replace the old API controller set with a new thin-controller layer:
  - shared abstract API controller helper;
  - singleton controllers for `profile`, `document`, `import`, and public schema;
  - CRUD controllers for `intents` and `pages`.
- Introduce `com_wtllms/api/src/Model` classes that inherit administrator behavior and own only REST request/response normalization.
- Remove the old preview and split-generate API endpoints from controller code and from the schema descriptor output.
- Superseded 2026-07-01: REST generation is removed; `DocumentModel::generateFiles(1)` is called only from administrator dashboard generation.
- Update the public `llms.json` schema descriptor so its workflow and endpoint catalog match the rewritten API.
- Delete unused `/api` classes/helpers left by the old endpoint design.
- Bump package/component/plugin/build versions for the new API release.
- Run static checks, rebuild the package, browser-install it on `joomla.local`, and verify:
  - administrator views still work;
  - REST singleton/profile/import/document flows work;
  - REST CRUD for intents/pages works;
  - administrator dashboard `main.generate` writes all files;
  - public `GET /api/index.php/v1/wtllms/llms.json/schema` still works without authentication.

## 2026-07-06 - Markdown cleanup selector refinement slice

- Remove hardcoded global form deletion from `plg_system_wtmdsitealternateversion` cleanup.
- Add plugin parameter `preserve_selectors` with EN/RU language strings and manifest wiring.
- Remove raw `form` from the default `strip_selectors` manifest value.
- Extend the selector matcher to support exact simple selectors with:
  - optional tag;
  - optional `#id`;
  - multiple `.class` tokens;
  - existing comma-group and descendant-chain behavior.
- Protect the extraction root and all `preserve_selectors` matches from explicit strip and heuristic cleanup.
- Keep default structural cleanup limited to non-content tags such as `script`, `style`, `noscript`, `iframe`, and `template`.
- Add or adjust cleanup mode so aggressive heuristics are optional rather than implicit.
- Verify on `https://demo-j5.web-tolk.ru/joomshopping/zhenskaya-odezhda/test-product-1` that Markdown output contains product body fields while a precisely targeted noisy form such as `form#callback` can still be removed.
- Update `.webtolk` architecture, investigation, assurance, orchestration, and log artifacts with the final implementation/verification evidence.


## Checkpoint 2026-07-10T08:36:37+04:00 - llms-full stub cleanup

Objective: remove the temporary `llms-full.txt` stub surface and its DB storage while keeping the active singleton `DocumentModel`/`#__wtllms_documents` contract for `llms.txt` and generation state.

Preconditions: Joomla platform knowledge loaded; Serena instructions loaded; investigation confirmed `DocumentModel` is still referenced by `llmstxt`, `llmsjson`, main dashboard, content history, REST `/v1/wtllms/document`, and generation.

Change slices executed: removed `llms_full_txt` from form/install SQL/model/API data; deleted `Llmsfull` view/template; removed dashboard card, menu, head discovery link, public URL entry, txt stub builder, schema descriptor mentions, and language strings; changed installer postflight to drop old columns and remove installed `llmsfull` payload/root stub file.

Verification hooks: source search allows only installer cleanup references; PHP syntax lint passed; installed DB columns/history/menu cleaned; obsolete installed files removed after scoped elevated deletion.

Rollback: DB backups are in `.webtolk/tmp/db-backups/joomla-local-hds5i-wtllms-documents-before-llms-full-cleanup-20260710-083119.sql` and `.webtolk/tmp/db-backups/joomla-local-content-history-menu-before-llms-full-cleanup-20260710-083230.sql`.

Fallback: shell fallback used because `apply_patch` failed on Windows sandbox split writable roots and installed cleanup required DB/filesystem tools.

### 2026-07-11 REST generation endpoint add-back

Owner request supersedes the 2026-07-01 single-generation-entrypoint decision: add authenticated POST /api/index.php/v1/wtllms/generate, keep dashboard generation, and make both paths call GenerationService.
