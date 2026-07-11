# Review Findings

## 2026-07-11T10:03:52+04:00 - Joomla 6 PHPDoc and controller review

- Resolved: 372 missing class/member DocBlocks; repeat audit reports zero missing blocks.
- Resolved: local `setError()` override incorrectly advertised/returned a value while Joomla 5.4/6.1 parent contract is void.
- Decision: retain Intent/Page item and collection controllers. Named task dispatch and singular-model mapping make them necessary for administrator CRUD.
- REST remains independent through `WtllmsController`; full temporary Intent/Page REST CRUD passed after package update.
- Residual style backlog: the full shared PSR-12/Joomla ruleset still reports unrelated EOL/multiline, PSR1 side-effect, and legacy installer-name findings. Missing-DocBlock count remains zero.

## 2026-07-11T09:44:46+04:00 - llms.txt menu regression closure

Resolved: `view=llmstxt&id=1` no longer sets Joomla's `hidemainmenu` input. Browser comparison with `view=profile&id=1` confirms the main administrator menu exists and is visible on both screens.

## 2026-07-11T09:42:15+04:00 - llms.txt guidance closure

Resolved: the public REST schema now explicitly states that the manual llms.txt field must not contain an H1 or introductory blockquote, must not duplicate generated profile/structured data, and must start with `##`. No new finding was introduced.

## 2026-07-11T09:31:53+04:00 - demo-j5 correction closure

Resolved:
- dashboard false-missing state: view/model keys are aligned and live size/date/status are shown;
- literal generation placeholders: success message now contains both returned public URLs;
- stale package schema URL: postflight copy now uses the active `/llmsjson/schema` route;
- incomplete public schema: exact field comparison is 20/20 Profile, 1/1 llms.txt, 2/2 Import, 7/7 Intents, and 11/11 Canonical Pages.

No new CRUD, generation, schema-parity, canonical-link, or browser regression was found. The only carried residual is the owner-policy question of whether package uninstall should remove already generated root files.

## 2026-07-11T09:05:05+04:00 - demo-j5 full cycle findings

1. **Medium:** the main dashboard reports both generated files as missing even when `/llms.txt` and `/llms.json` exist and return 200. `LlmstxtModel::getDashboardFileInfo()` and `Main/HtmlView::prepareFileCards()` use incompatible array keys.
2. **Medium:** package uninstall leaves `/llms.txt`, `/llms.json`, and legacy `/llms-full.txt` publicly available. On demo-j5 this preserved populated QA data until the final reinstall and regeneration.
3. **Low:** generation success renders literal `%s` placeholders because `MainController::generate()` uses `Text::_()` and ignores the generated URL result.
4. **Low:** package postflight text advertises removed route `/api/index.php/v1/wtllms/llms.json/schema`; active public route is `/api/index.php/v1/wtllms/llmsjson/schema`.

No critical CRUD, generation-write, authentication, or package-lifecycle failure was found. Release recommendation is conditional; route/text and dashboard fixes should return to `implementation`, and generated-file uninstall policy requires an owner decision.

## 2026-07-09 - 1.0.0 stable release packaging

Findings:
- No new blocking package/static finding appeared while formalizing the beta4 payload as `1.0.0`.
- This stable release is a version-line formalization of the existing selector-refinement and shared-builder payload, not a new functional code delta.

Resolution:
- Aligned all version-bearing manifests and `.webtolk/build/*.json` on `1.0.0`.
- Rebuilt `.packages/pkg_wtllms_1.0.0.zip` and rechecked archive metadata, forbidden entries, and touched PHP syntax.

Residual risk:
- No blocking local static/package finding remains.
- Joomla install/update and browser/runtime verification were not rerun for this exact stable archive.


## 2026-07-07 - demo-j5 beta4 external HTML vs Markdown parity

Findings:
- The homepage Markdown alternate is incomplete: `https://demo-j5.web-tolk.ru/?markdown=1` keeps only a skeletal shell and misses visible homepage content such as CTA text blocks, slider content, and featured product widgets that are present on `https://demo-j5.web-tolk.ru/`.
- The JoomShopping category-root Markdown alternate is incomplete: `https://demo-j5.web-tolk.ru/joomshopping.md` keeps the category heading/breadcrumb shell but drops the visible product-card listing and prices rendered on `https://demo-j5.web-tolk.ru/joomshopping`.
- The selector-refinement target that drove beta4 appears successful on the tested product pages: `test-product-1.md` and `testovyj-tovar-5.md` preserve the main product content from the external stand.

Resolution:
- No source change was made in this pass.
- Captured browser evidence for `10` HTML/Markdown page pairs and recorded the full comparison in `.webtolk/artifacts/assurance/demo-j5-10-page-html-vs-md-2026-07-07.md`.

Residual risk:
- The homepage and JoomShopping category-root routes still do not provide full content parity for Markdown consumers on the public stand.
- Non-browser HTTPS checks from this environment currently report TLS/certificate failures for `demo-j5`, which limits repeatable shell-based external verification.

## 2026-07-07 - 1.0.0-beta4 release packaging

Findings:
- The first local `beta4` archive accidentally included root scratch evidence files (`demo-j5-*.png`, `tmp-*.md`, `__tmp_check_urls.py`) because package excludes were still too narrow.
- The release payload also had to carry forward two real code changes together: selector-refinement in the Markdown system plugin and the builder-service deduplication refactor.

Resolution:
- Expanded `.webtolk/build/package.config.json` excludes for the scratch-file patterns.
- Rebuilt `.packages/pkg_wtllms_1.0.0-beta4.zip` after the exclusion fix.
- Kept the selector-refinement and builder-helper refactor in the beta4 release line and aligned all version-bearing files on `1.0.0-beta4`.

Residual risk:
- No blocking local package/static finding remains after the rebuild.
- Joomla install/update and browser/runtime verification were not rerun in this beta4 slice.


## 2026-07-07 - Builder-service duplication cleanup

Findings:
- `JsonBuilderService` and `TxtBuilderService` kept parallel helper logic for profile loading, contact URL resolution, rendered-text normalization, repeatable-row normalization, and list splitting.
- The TXT builder had additional JSON-list fallback handling in its list splitters, while the JSON builder intentionally did not; this difference had to stay explicit instead of being flattened by refactor.

Resolution:
- Extracted the shared logic into `BuilderSupportService`.
- Rewired both builders to use the helper while preserving the TXT-only JSON-list decoding through an explicit boolean flag.
- Kept both builder constructor call sites backward-compatible by making the helper dependency optional.

Residual risk:
- No blocking local static finding remains.
- This slice did not include package rebuild/install or browser/runtime verification; those remain separate delivery checks if the owner wants a fresh package proof for this refactor.

## 2026-07-04 - 1.0.0-beta3 head-only LLM discovery

Findings:
- `https://demo-j5.web-tolk.ru/` rendered `.wt-llms-page-links` as visible body content, which violates the requested discovery contract because LLM discovery links must be emitted as `<link>` elements in `<head>`.
- The beta2 plugin setting `add_llms_page_links` made the visible page-body block configurable but still kept a body-output path in the product surface.
- The pre-fix head output included Markdown alternate, `/llms.txt`, and `/llms.json`; `/llms-full.txt` was missing from the normal HTML head.

Resolution:
- Removed the page-body block path and its plugin parameters/language strings.
- Kept normal HTML discovery in `onBeforeCompileHead()` only: Markdown alternate, `/llms.txt` with `rel="llms-txt"`, `/llms-full.txt` alternate text/plain, and `/llms.json` alternate application/json.
- Bumped release metadata to `1.0.0-beta3`, rebuilt `.packages/pkg_wtllms_1.0.0-beta3.zip`, and installed it on `demo-j5`.

Residual risk:
- Joomla core REST `/extensions` search confirmed component/package `1.0.0-beta3`; plugin entries were not returned in the queried page range, so plugin deployment is proven by administrator Latest Actions plus runtime system-plugin behavior instead of that REST listing.
- No blocking runtime finding after Playwright DOM, HTTP head/body, public REST schema, authenticated REST profile, root AI files, and Markdown alternate checks.

## 2026-07-01 - API controller consolidation

Findings:
- WT LLMs REST ACL has no per-entity scopes: `access.xml` contains component actions only, and `AbstractApiController::assertAccess()` authorises against `com_wtllms`.
- Administrator models carry the actual validation and persistence behavior; the removed API controllers were thin routing wrappers.
- Joomla core `com_content` API evidence supports a smaller controller surface: `com_content` owns one articles controller, while categories, fields, and history live in their own components.

Resolution:
- Added `WtllmsController` as the single route-bound API controller for profile, document, import, intents, pages, and schema tasks.
- Deleted the six entity/singleton/schema API controllers that no longer own unique ACL or business logic.
- Replaced canonical `createCRUDRoutes()` calls with explicit route definitions pointing to `wtllms.*` tasks while preserving external URLs.

Residual risk:
- No blocking runtime finding after browser install and REST fill/edit regression on `joomla.local`.
- `WtllmsController` intentionally keeps repeated small task methods to mirror route responsibilities without introducing a second abstraction layer.
- Stand note: core `plg_api-authentication_basic` was disabled and had to be enabled for Basic Auth tests; package postflight now ensures WT LLMs webservices plugin itself is enabled only on initial install.

## 2026-07-01 - P1 admin document generation handler removal

Findings:
- No active source reference to administrator `document.generate` was found before removal.
- The owner clarified that there must be one external generation point, not one admin point plus one REST point.
- Active generation now remains only as `main.generate` in `com_wtllms/admin/tmpl/main/default.php`, handled by `com_wtllms/admin/src/Controller/MainController.php`.

Resolution:
- Removed only `com_wtllms/admin/src/Controller/DocumentController.php::generate()`.
- Removed the now-unused `DocumentModel` and `NotAllowed` imports from the administrator document controller.
- Kept `guardLlmsFullStubView()` because `apply()` and `save()` still use it for the `llmsfull` placeholder view.
- Removed REST route `POST v1/wtllms/document/generate`, API `DocumentController::generate()`, and the endpoint references from the public AI-agent schema and README.

Residual risk:
- Package rebuild and installed-stand verification are pending because this clone does not currently contain `.packages`.
- Builder-service duplication P1 remains open.

## 2026-07-01 - Audit-fix cleanup

Findings:
- PhpStorm confirmed the Joomla `DatabaseQuery::bind()` by-reference error in `ProfileModel::ensureProfileSingletonId()`.
- The package archive included ignored local `.idea/` and `.serena/` files because package exclusions overrode the shared packager defaults.
- `DocumentModel::generateApiDocument()` was dead code after REST generation removal.
- Installer postflight re-enabled `plugin/webservices/wtllms` on updates, which could override an administrator's explicit disabled state.

Resolution:
- Bound the profile singleton id through a local variable.
- Removed the dead `generateApiDocument()` method.
- Made webservices plugin auto-enable install-only.
- Made the Phing bridge repository-relative and expanded package exclusions for local metadata/cache/build folders.

Residual risk:
- Full browser install/runtime verification is still separate from this static/package cleanup unless explicitly requested for this slice.

## 2026-06-29 - Joomla standards and security audit hardening

Findings:
- No confirmed exploitable security vulnerability was found in the audited active payload. Checked request input, REST ACL boundaries, admin save/delete defaults against Joomla core, generated-file writes, raw JSON handling, output escaping, plugin HTML parsing, and dangerous PHP primitives.
- Joomla core evidence confirms `FormController::save()` performs token checks and delegates create/edit ACL through `allowSave()`, while `AdminModel` enforces `core.delete` and `core.edit.state` for delete/publish/reorder flows.
- Confirmed code-style/canonical issues:
  - edit templates still loaded deprecated `HTMLHelper::_('behavior.formvalidator')` while their views already use WebAssetManager `form.validate`;
  - `Pages`, `Intents`, `Page`, and `Intent` toolbar buttons were always rendered instead of being permission-aware like other WT LLMs views;
  - `TxtBuilderService` had a constructor brace style mismatch;
  - `WtMdSiteAlternateVersion` had cast spacing deviations from Joomla/PHP style.

Resolution:
- Removed duplicate/deprecated formvalidator template calls and kept `behavior.keepalive`.
- Added `ContentHelper::getActions('com_wtllms')` gates to page/intent list and edit toolbar actions.
- Normalized constructor brace placement and cast spacing.
- Kept public `/api/index.php/v1/wtllms/llms.json/schema` unchanged.

Residual risk:
- Browser package upload could not be completed in this run because Playwright login clicks remained unstable; Joomla CLI installer fallback was used and recorded.
- Existing P1 tasks remain open: `DocumentController::generate()` cleanup/documentation and builder-service duplication cleanup.

## 2026-06-29 - REST auth route-defaults cleanup

Findings:
- The previous REST-auth P1 is resolved. The root cause was WT LLMs webservices route defaults, not component business logic: protected routes had non-core defaults, and the public-schema override must explicitly override the protected default.
- The old removed REST route `/api/index.php/v1/wtllms/schema` is a legacy route from the unreleased/private API contract and is not part of the active WT LLMs contract.

Resolution:
- Protected WT LLMs webservices routes now explicitly use `public => false`.
- Public `GET /api/index.php/v1/wtllms/llms.json/schema` uses `array_merge($defaults, ['public' => true])`.
- The custom `format` route default was removed to match Joomla core webservices route patterns.

Residual risk:
- `/llms-full.txt` remains the known technical stub.
- P1 admin-generation-entrypoint cleanup and P1 builder-service duplication cleanup remain open.

## 2026-06-29 - Full browser, REST, and AI-agent assurance

Findings:
- Protected REST endpoints without authentication return HTTP 500 with `{"error":true,"code":0,"message":""}` instead of a controlled Joomla API auth denial response. Reproduced with unauthenticated `GET /api/index.php/v1/wtllms/profile`.
- `/llms-full.txt` remains a technical stub. This is an explicit current limitation, but from an AI-agent perspective it is not yet an expanded context source.

Resolution:
- No code was changed in this assurance pass.
- Full evidence is recorded in `.webtolk/artifacts/assurance/full-user-browser-rest-ai-agent-report-2026-06-29.md`.

Residual risk:
- API clients may treat unauthenticated protected requests as server failures instead of auth failures until the 500 response is fixed.
- AI agents should prefer `/llms.json` and `/llms.txt` for now; `/llms-full.txt` should be advertised as a stub until implemented.

## 2026-06-29 - P3 toolbar-generate language key cleanup and artifact reconciliation

Findings:
- `COM_WTLLMS_TOOLBAR_GENERATE` was an orphaned language constant in EN/RU administrator component language files.
- Artifact drift: the handoff language suggested the old admin-generation-entrypoint P1 might be functionally closed, but the code still contains `DocumentController::generate()`.

Resolution:
- Removed the orphaned language constant from both active language files.
- Kept `COM_WTLLMS_TOOLBAR_PREVIEW` because `com_wtllms/admin/tmpl/main/default.php` still renders it.
- Updated TODO/handoff/context so P1 remains open until `DocumentController::generate()` is removed or explicitly documented.

Residual risk:
- P1 builder duplication is still intentionally open.
- P1 admin-generation-entrypoint cleanup is still open at controller level; no visible `document.generate` route reference was found, but the callable method remains.

## 2026-06-29 - P2 API administrator model bridge cleanup

Findings:
- No blocking findings after the cleanup.

Resolution:
- REST controllers remain thin, route/action logic stays in controllers, data and generation behavior is delegated to administrator models, and installer cleanup uses Joomla filesystem APIs from `script.php`.
- `GET /api/index.php/v1/wtllms/llms.json/schema` remains a public route and returned HTTP 200 with JSON.

Residual risk:
- Same-version `0.1.30` rebuild changes package hash and installer cleanup behavior, so downstream consumers should use the latest SHA256 `A0838EA774A69C846A5A5B64E6F112F7F1EC9D4577FAE1E7E480327EA870B9F4`.

## 2026-06-28T23:10:15+04:00 - llms.json multiline rule-field contract cleanup

Findings:
- `JsonBuilderService` still carried an extra post-trigger normalization layer for multiline rule fields, even though the requested contract was to build them correctly before `onWtllmsBeforeGenerateJson`.
- The working tree was also left in an unfinished unreleased version state: payload manifests had been bumped to `0.1.31` while `.webtolk/build/*.json` still declared `0.1.30`.

Resolution:
- Replaced the repeated inline field writes plus post-trigger normalization with one explicit `applyMultilineRuleFields()` step before the plugin trigger.
- Removed the extra post-trigger normalization methods entirely.
- Realigned package/component/plugin manifests back to `0.1.30`, matching the build configs, then rebuilt and installed that clean line.

Residual risk:
- Raw JSON override remains a deliberate passthrough contract. If imported custom JSON contains multiline strings, this slice does not normalize or repair that imported payload.

## 2026-06-28T21:19:16+04:00 - llms.txt fallback multiline formatting regression

Findings:
- Generated `http://joomla.local/llms.txt` broke the AI-rules Markdown list when profile field `fallback_behavior` contained multiple lines.
- The root cause was `TxtBuilderService`: `fallback_behavior` was rendered through `appendRow()` as a scalar value, so embedded newlines escaped the list structure.

Resolution:
- Added `appendMultilineRule()` in `TxtBuilderService`.
- Single-line fallback rules still render as one row, while multiline fallback rules now render as nested bullet items.
- Rebuilt and installed `0.1.28`, then regenerated `llms.txt` on `joomla.local`.

Residual risk:
- In this run `php cli\\joomla.php extension:list` lagged and still reported `0.1.27`; verification therefore relied on installed manifest XML files, `#__extensions.manifest_cache`, installed service file content, and the final HTTP `llms.txt` body.

## 2026-06-28T18:53:59+04:00 - Canonical page save validation conflict

Findings:
- `com_wtllms/admin/forms/page.xml` marked `url` as `required="true"` while also hiding it behind `showon="use_menu_item:0"`.
- For `view=page&layout=edit`, this creates a Joomla form-validation conflict in the `Use Menu Item = Yes` branch: the user is expected to save with `menu_item_id`, but the hidden `url` field can still invalidate `page.save`.

Resolution:
- Removed the unconditional XML-level required flag from `url`.
- Kept the actual business rule in `com_wtllms/admin/src/Table/PageTable.php`, where link validation is already conditional on `use_menu_item`.

Residual risk:
- Runtime browser save was not re-verified in this pass because automated administrator login with the surfaced `codex` credentials did not succeed in this environment.
- `PageTable::check()` still reuses `COM_WTLLMS_ERROR_PAGE_URL_REQUIRED` for the missing-menu-item branch, so the message text remains imprecise when `Use Menu Item = Yes` and no menu item is selected.

## 2026-06-28T18:16:02+04:00 - Codebase audit for overengineering and obsolete/dead surface

Findings:
- `com_wtllms/admin/src/Controller/DocumentController.php` still contains `generate()` even though the current administrator generation flow is initiated from `com_wtllms/admin/src/Controller/MainController.php` and `com_wtllms/admin/tmpl/main/default.php`. This leaves a second overlapping admin entrypoint with no clear remaining purpose.
- `com_wtllms/admin/src/Service/JsonBuilderService.php` and `com_wtllms/admin/src/Service/TxtBuilderService.php` duplicate helper responsibilities around public URL building, plain-text rendering, mixed-list splitting, link normalization, and row normalization. The duplicated methods include `buildContactsPrimaryUrl`, `buildMenuItemUrl`, `renderPlain`, `splitCsv`, `splitLines`, `splitMixedList`, `normalizeLinkUrl`, `normalizeRows`, and `getPublicUrlService`.
- `com_wtllms/api/src/Model/ProfileModel.php`, `IntentModel.php`, `PageModel.php`, and `DocumentModel.php` are mostly thin transport adapters over administrator models. This may be intentional for the current Joomla API layer, but as written it is extra surface with limited domain value and should be either justified explicitly or simplified later.
- `COM_WTLLMS_TOOLBAR_GENERATE` remains in `com_wtllms/admin/language/en-GB/com_wtllms.ini` and `com_wtllms/admin/language/ru-RU/com_wtllms.ini` after the toolbar button was removed from edit screens.

Confirmed baseline:
- Active payload under `com_wtllms`, `plg_system_wtmdsitealternateversion`, and `plg_webservices_wtllms` passed PHP 8.1 lint.
- No obvious active `JFactory`, raw superglobal request handling in the reviewed hot paths, `jexit()`, or PHP 8.3 typed class constants were found in the active payload during this pass.

Residual risk:
- This was a static read-only audit. No package rebuild, Joomla install, or runtime retest was executed in this pass.
- The API adapter-model finding depends on architectural intent. If these wrappers stay, that choice should be documented so future cleanup does not oscillate.

## 2026-06-28 - Profile singleton recovery and toolbar action cleanup

Findings:
- `ProfileModel::save()` previously had non-deterministic `id` behavior when the `#__wtllms_profiles` singleton row (`id=1`) disappeared, because it inserted a new row with auto ID and then tried to rewrite it.
- The save path also had type mismatches in JSON helpers (`decodeJsonField`, `decodeJsonObject`) that could produce runtime warnings for mixed/non-array payloads.
- `Profile` view toolbar could still expose `Сохранить и закрыть`; source changes now configure only the intended singleton action for this view.

Resolution:
- Implemented deterministic `ensureProfileSingletonId()` flow:
  - if `id=1` is missing, an existing first profile row is moved to `id=1` before save;
  - if table is empty, save proceeds with `id=1` insert;
  - if the existing row cannot be moved to `id=1`, save fails instead of persisting under a random id;
  - saves then set the model state back to `id=1`.
- Fixed JSON helper types and fallback behavior:
  - `decodeJsonField` now accepts mixed JSON inputs safely;
  - `decodeJsonObject` always returns arrays;
  - `normalizeJsonValue` falls back to expected JSON defaults for empty values.
- Added `ParameterType` import and kept toolbar configuration to one supported action (`apply`) in `Profile` view.

Residual risk:
- Browser verification against this updated behavior on `joomla.local` is still pending until the rebuilt package is installed on the stand.

## 2026-06-23T15:33:10+04:00 - 0.1.26 Joomla-canonical API rewrite

Findings:
- No blocking findings remain after rebuilding, browser-installing, and runtime-verifying the rewritten `0.1.26` package on `joomla.local`.
- The then-current WT LLMs API contract matched the Joomla-canonical admin-backed design: public `llms.json/schema`; authenticated singleton `profile`, `document`, `import`; CRUD `intents` and `pages`; unified `POST /document/generate`. The generation REST endpoint was later removed on 2026-07-01.
- Legacy API routes are no longer part of the contract. On the tested stand, old public probes for `/api/index.php/v1/wtllms/schema` and `/api/index.php/v1/wtllms/llms.txt` returned `406 Could not match accept header`, which is acceptable evidence that those JSON routes are gone.

Residual risk:
- Private development consumers of the old unreleased WT LLMs REST contract must switch to the new `0.1.26` endpoints before their next runtime verification. Public backward compatibility is not required for this line.

## 2026-06-23T14:41:10+04:00 - API cleanup after route audit

Findings:
- No API controller class is safely removable right now. All current `/api` controller classes are still referenced by live routes in `plg_webservices_wtllms/src/Extension/Wtllms.php`.
- The confirmed dead surface inside `/api` was smaller than expected:
  - `JsonControllerTrait::getJsonInput(bool $allowEmpty = false)` exposed an unused branch flag;
  - `JsonControllerTrait::sendJson()` called `setBody()` even though the helper already emits headers, echoes the JSON body, and immediately closes the Joomla application.

Resolution:
- Removed the unused `allowEmpty` argument and kept one strict request-body policy for WT LLMs write endpoints.
- Removed the redundant `setBody()` call from the current custom response path.

Residual risk:
- This cleanup does not close the broader architecture gap already recorded above; it only removes confirmed dead API surface without touching live route contracts.

## 2026-06-23T14:27:53+04:00 - Joomla.local admin and REST retest

Findings:
- Current installed/runtime state on `joomla.local` does reject malformed JSON correctly. `PATCH /api/index.php/v1/wtllms/profile` and `PATCH /api/index.php/v1/wtllms/llms.txt` now return `HTTP 400` with `Content-Type: application/json; charset=utf-8` and error `Request body must contain valid JSON.`.
- Current WT LLMs REST CRUD and generate flows are runtime-working on the stand: authenticated `GET`, `POST`, `PATCH`, `DELETE`, `POST /llms.txt/generate`, and `POST /llms.json/generate` all returned successful JSON responses in the current retest, and cleanup left `intents`/`pages` empty again.
- The larger Joomla-canonical architecture task is still not closed in source. Current repo files `ProfileController.php`, `IntentsController.php`, `PagesController.php`, and `DocumentController.php` still contain controller-local SQL read/write/delete logic instead of acting as thin transport layers over administrator models/services.
- Current administrator UI on the tested stand also shows pre-cleanup toolbar behavior on some screens: Profile still renders `Сохранить и закрыть`, and the injected `Очистить кэш` button is visible on Profile, Intents, Pages, and `llms.json`.

Resolution:
- Treat malformed-JSON handling and response semantics as runtime-confirmed fixed.
- Do not treat the architectural part of audit point 6 as closed yet; the current source tree does not match the intended Joomla-canonical admin-model delegation design.

Residual risk:
- Earlier artifact text in this file claimed audit point 6 was fully resolved in source. That claim is not supported by the current repo files and must be considered superseded by this retest.
- Because API controllers still own SQL write logic, REST behavior can drift from administrator model rules and future admin-side domain changes.

## 2026-06-23 - Audit point 6: malformed JSON request handling (historical investigation, superseded by current retest for runtime behavior)

Finding:
- This was the pre-fix investigation result. The current runtime retest at `2026-06-23T14:27:53+04:00` supersedes it for malformed-JSON behavior and response semantics.
- The remaining reusable part of this earlier finding is architectural only: malformed JSON handling was locally owned by WT LLMs controllers/trait rather than inherited from a Joomla-canonical thin API layer.

Joomla-canonical direction:
- The repo should reject malformed JSON before field-level validation and surface it through a real `400` response path, closer to Joomla core exception/validation handling rather than custom body-only pseudo-errors.

Residual risk:
- Runtime semantics are now fixed on the stand, but the architectural rewrite is still incomplete while controllers keep direct SQL/business logic.

## 2026-06-23 - Audit point 5: public force_update load trigger

Finding:
- Confirmed. The system plugin treated public `force_update=1` as a cache-bypass flag in `handleAfterRender()`, which allowed any visitor to force a fresh Markdown regeneration for guest traffic.

Resolution:
- Removed public `force_update` handling from the cache-read branch.
- Kept `force_update` stripped from canonical and alternate Markdown URLs so the parameter is functionally ignored if it still appears in incoming requests.
- Rebuilt and browser-installed the package, temporarily enabled the plugin, and verified that `?markdown=1` and `?markdown=1&force_update=1` now return identical markdown output.

Residual risk:
- Broader cache-key/query-string normalization remains intentionally unchanged in this slice by owner decision. Arbitrary query parameters outside `force_update` were not normalized here.

## 2026-06-23 - Audit point 4: REST/API and generation ACL

Finding:
- Confirmed. REST endpoints were authenticated but did not check operation-specific Joomla ACL, and administrator file generation only checked the form token.

Resolution:
- Added `wtllms.generate` as a component ACL action for writing generated root AI files.
- Added REST ACL checks before each protected operation using Joomla `User::authorise()`:
  - `core.manage` for protected read/schema/preview endpoints;
  - `core.edit` for profile and document edits;
  - `core.create` / `core.edit` / `core.delete` for intents and canonical pages;
  - `wtllms.generate` for generated-file writes. Since 2026-07-01 this applies to administrator dashboard generation only.
- Kept the public `llms.json/schema` route public and unauthenticated.
- Added administrator generation checks for both `core.edit` and `wtllms.generate` before save/generate.

Residual risk:
- Runtime ACL smoke covered a temporary Registered API user without `com_wtllms` rights and the existing Super User. More granular UI-permission matrix testing can be added later if custom non-super administrator roles are introduced.

## 2026-06-23 - Audit point 3: legacy manual llms.json editor fields

Finding:
- Confirmed. The audit correctly identified that `json_header`, `json_sections`, and `json_footer` were an obsolete parallel data model after structured Profile/Intents/Canonical Pages generation was introduced.

Resolution:
- Removed the legacy fields from document form XML and fresh install SQL.
- Removed unused `DocumentModel::buildLegacyLlmsJson()` and helper methods that only served those fields.
- Removed legacy content-history mappings and language keys.
- Preserved the intended customization model: `extensions_json`, `onWtllmsBeforeGenerateJson`, and the separate Import view for intentional full raw JSON replacement.

Residual risk:
- Existing private development installs that already have the old columns will keep unused columns until a reinstall or explicit cleanup. This is acceptable before public release; no release-line migration was added.

## 2026-06-23 - Audit point 2: PHP 8.3-only typed class constants

Finding:
- Confirmed. Active payload used PHP 8.3 typed class constants in `ComponentLogService.php` and `WtMdSiteAlternateVersion.php`, while the project target should remain compatible with Joomla 5 minimum PHP 8.1.

Resolution:
- Removed the type declarations from both class constants while preserving names and values.
- Chose the Joomla 5/PHP 8.1 compatibility path instead of declaring a Joomla 6/PHP 8.3-only package.

Residual risk:
- Runtime install of this exact rebuilt ZIP was not run in this pass; static PHP 8.1 lint and package content guard passed.

## 2026-06-23 - Profile fieldsets Bootstrap tabs

Finding:
- Profile view rendered all form fieldsets sequentially, which made the Profile page dense after the fieldset split.

Resolution:
- Rendered each existing Profile fieldset in a separate Joomla core UI tab using `HTMLHelper::_('uitab.*')`.
- Kept the fieldset markup inside each tab so Joomla form styling remains consistent.

Residual risk:
- Closed by the 2026-06-23 browser install pass: package was installed through Joomla administrator using standard local credentials and Profile tabs were verified in the browser.

## 2026-06-23 - Package root migration

Finding:
- Confirmed layout drift: the repository had both Joomla source-layout trees (`administrator/`, `api/`, `plugins/`) and package-layout wrapper `pkg_wtllms/`, while the intended package model is repository root as package root plus excluded technical folders.

Resolution:
- Moved package payload to the repository root.
- Updated Phing package configuration to build from the repository root and exclude `.webtolk`, `.packages`, local tool folders, helper scripts, and removed duplicate source trees.
- Updated auxiliary part configs away from the removed wrapper path.
- Removed old duplicate trees after hash parity verification.

Residual risk:
- Closed by the 2026-06-23 package/install pass: Phing build, archive content guard, and Joomla.local install metadata passed.

## 2026-06-23 - Package install on Joomla.local

Finding:
- Browser installer could not be used directly because `http://joomla.local/administrator/index.php?option=com_installer&view=install` presented the Joomla login form and no admin credentials were available in the surfaced project artifacts.

Resolution:
- Used Joomla's own CLI installer as fallback with the built ZIP path.
- Verified installed extension metadata through `extension:list`: component, package, system plugin, and webservices plugin are all installed as version `0.1.25`.

Residual risk:
- Browser UI smoke after this exact install was not run because administrator login remained unavailable.

## 2026-06-23 - Audit point 1: MySQL 8 install risk

Finding:
- Confirmed and fixed. `0.1.10.sql` used MariaDB-specific `ADD COLUMN IF NOT EXISTS`, and installer `postflight()` manually executed update SQL files through `ensureStructuredJsonSchema()`.

Resolution:
- Removed development-only update SQL migration files from source and package payload because there has been no public release requiring upgrade migrations.
- Removed the manual SQL update runner from both installer scripts.
- Removed empty schema update declarations from both component manifests.
- Retained the consolidated install SQL as the source of truth for fresh public package installation.

Residual risk:
- Runtime browser install was not rerun in this pass; static install-surface checks passed.

## 2026-06-22T23:29:38+04:00 - 0.1.25

Findings:
- No blocking code issues remain after verification.
- Caught and fixed missing Import language constants for save/log messages before packaging.
- Confirmed raw JSON controls were removed from Profile and REST ProfileController; generation still uses the existing stored columns through the new Import view.

Residual risk:
- REST responses still use the previously observed `text/html` MIME header for valid JSON bodies. This was not changed in `0.1.25`.
- Serena symbol extraction reported `Active languages: []`; source verification used PhpStorm MCP plus PHP lint and runtime checks.
- `scripts/build-package.ps1` remains bypassed because the prior wrapper hang has not been investigated; the verified package was built through direct shared packager CLI.

## 2026-06-22T21:55:00+04:00 - 0.1.23

Findings:
- No blocking code issues remain after verification.
- Initial REST `llms.txt/generate` failed because `TxtBuilderService` and existing `JsonBuilderService` used generic `Joomla\Event\Event` for `onContentPrepare`; fixed to Joomla 6 `Joomla\CMS\Event\Content\ContentPrepareEvent`.
- Initial `llms.json` verification missed `ai_files` when `raw_json_override` was enabled; fixed by injecting `ai_files` into raw override output.
- Initial txt output rendered JSON-array strings literally for some REST-seeded profile fields; fixed by decoding JSON-array strings into list values before Markdown rendering.

Residual risk:
- REST responses still use the previously observed `text/html` MIME header for valid JSON bodies. This was not changed in `0.1.23`.
- Project wrapper `scripts/build-package.ps1` hung before creating a ZIP; the verified package was built with the same shared packager through direct CLI and absolute `--output-dir`.

## Findings
No blocking findings remain after package update and Joomla 6.1 browser verification.

## 0.1.4 Findings
- Fixed during assurance: the first `0.1.4` package build copied the source component manifest into the package payload. Joomla then looked for `com_wtllms/access.xml` instead of `com_wtllms/admin/access.xml` and browser install failed. The package manifest now uses `files folder="admin"` and the final package `.packages/package-final-bb97450c/pkg_wtllms_0.1.4.zip` installs successfully.

## 0.1.5 Findings
- No code-level blocking findings found. Preview links are rendered through Joomla core `Toolbar::linkButton()` and point to the expected root files.
- Tooling note: Playwright MCP transport closed during an attempted popup-click check. This does not change the implementation finding because the rendered anchors include the expected `href`, `target="_blank"`, and `rel="noopener noreferrer"`, and each target returns HTTP `200`.

## 2026-06-17 Parent Stack Findings
- No XML or IDE-inspection errors found after adding `parentclass="stack"` to the main-zone top-level fields.
- Package/browser verification was not rerun; this pass verified form XML structure and synchronized package payload copies only.

## 0.1.6 Findings
- No blocking findings found after rebuilding and browser-installing `pkg_wtllms 0.1.6`.
- Packager emitted the known Windows cleanup warning after creating a valid ZIP; archive content, hash, browser installer, installed extension metadata, and runtime form checks passed.
- Playwright screenshot capture timed out after font loading. This does not block the release because DOM checks verified the expected fields and `.stack` wrappers in all three admin views.

## 0.1.7 Findings
- No blocking findings found after rebuilding and installing `pkg_wtllms 0.1.7`.
- The RegularLabs cache-cleaner button is injected by a third-party extension, not by `com_wtllms`; the component now hides that injected toolbar button while leaving the global Joomla header control untouched.
- Playwright lost execution context during installer submit navigation, but installed extension metadata and post-install browser checks passed.

## 0.1.8 Findings
- No blocking findings found after rebuilding and installing `pkg_wtllms 0.1.8`.
- Fixed during assurance: the first `0.1.8` archive `.packages/package-final-33cae2db/pkg_wtllms_0.1.8.zip` rendered the requested subform fieldsets but did not hide the injected RegularLabs cache-cleaner toolbar button. The final package `.packages/package-final-cdbbb7d8/pkg_wtllms_0.1.8.zip` includes a stronger selector and passed toolbar visibility checks.
- The `groupByFieldset` change preserves existing field names, so no schema or data migration is required.

## 0.1.9 Findings
- Full release-level assurance is still pending for REST/API and generation, but the browser install blocker is resolved.
- Static package evidence exists: `.packages/package-final-d7d52b00/pkg_wtllms_0.1.9.zip` SHA256 `C67986B2F56230E7A37C265D0D5F21609507B8B3A6D75B2F66C84B73F261DD9B` contains the expected structured admin/API/webservices payload.
- Fixed during assurance: first navigation nesting postflight used `DatabaseQuery::bind()` with object properties/expressions instead of stable variables. Joomla requires by-reference bind values, so the corrected script stores parent id, level, and item id in local variables before binding.
- Fixed after owner correction: profile, intents, and canonical pages are now nested admin-menu children of `llms.json` instead of sibling component submenu entries.
- Fixed after owner correction: `view=profile` no longer shows `Site URL` or `Language`; `ProfileModel::save()` fills `site` from `Uri::root()` and stores `language` as `*`.
- Fixed after owner correction: empty `Profile Name` now defaults to Joomla site name, and the field hint says `По умолчанию - имя сайта`.
- Fixed after owner correction: empty `Profile Description` now defaults to Joomla global site description (`MetaDesc`), and the field hint says `По умолчанию - описание сайта`.
- Fixed after owner correction: `Use Joomla Schema.org Data` now appears before `Same As URLs`, and `Same As URLs` is hidden via Joomla `showon` when Schema.org data is enabled.
- Fixed after owner correction: intents and canonical pages list views are wrapped in Joomla `main-card` in source and package payload, and installed DOM confirms `.main-card table.table`.
- Fixed after owner correction: `Offices` no longer uses `joomla.form.field.subform.repeatable-table`; it uses the plain Joomla repeatable subform layout and creates `div.subform-repeatable-group` without a table.
- Fixed after owner correction: `Contacts Page` now supports switcher-controlled menu-item mode and manual URL mode. Menu mode loads the selected site menu item and builds the generated URL from the menu item route/link; manual mode preserves the previous text URL behavior.
- Fixed during runtime assurance: JSON generation failed in administrator context because `AdministratorApplication::getParams()` does not exist. `JsonBuilderService` now uses Joomla `ComponentHelper::getParams('com_wtllms')`.
- Fixed after owner correction: `Fallback Behavior` now has a Russian placeholder hint with two example sentences.
- Passed during 2026-06-22 assurance: browser admin views, browser generation, frontend root files, REST Basic Auth read/write/delete flows, schema descriptor, and component log evidence all passed on `joomla.local`.
- Fixed after owner correction: edit-form templates no longer wrap `fieldset.options-form` blocks inside `.main-card`; `profile`, `intent`, `page`, and shared document edit layout render fieldsets directly, while list views retain Joomla `.main-card` around their tables.
- New residual API contract finding: WT LLMs REST endpoints return HTTP `200` with valid JSON bodies, but response headers are `Content-Type: text/html; charset=UTF-8` under Basic Auth. This should be corrected before final release if strict API consumers rely on the MIME type.

## 0.1.10 Findings
- No blocking extension findings remain after rebuilding and browser-installing `pkg_wtllms 0.1.10`.
- Fixed after owner correction: all link-entry surfaces now use the `Use Menu Item` switcher pattern with Joomla `menuitem` fields for menu mode and text fields for manual relative/absolute URLs.
- Fixed after owner correction: legacy `source_type` handling was removed instead of kept for old data because there have been no releases requiring old-schema support.
- Fixed after owner correction: relative manual URLs are converted to absolute generated URLs with `Uri::root()` in the extension.
- Fixed after owner correction: document file generation uses `Joomla\Filesystem\File::write()` after checking local Joomla Framework filesystem source; no deprecated `Joomla\CMS\Filesystem\File` or raw `file_put_contents()` remains in the changed surface.
- Verified through browser and REST Basic Auth: profile contacts, canonical pages, and nested `llms.json` link rows expose the expected switchers; generated `/llms.json` contains absolute URLs for both manual relative and menu-item sources; test REST rows were cleaned up and profile mode was restored.
- REST MIME note remains an external API contract observation: bodies are valid JSON, but headers still show `Content-Type: text/html; charset=UTF-8`. This task does not include Joomla core changes.

## 0.1.20 Findings
- No blocking extension findings remain after rebuilding and browser-installing `pkg_wtllms 0.1.20`.
- Added and verified `POST /api/index.php/v1/wtllms/llms.txt/generate`.
- Added and verified `POST /api/index.php/v1/wtllms/llms.json/generate`.
- Both endpoints default to singleton document `id=1` and write root files through Joomla filesystem API.
- Schema descriptor exposes `llms_txt_generate` and `llms_json_generate`.
- `llms-full.txt` REST generation remains intentionally out of scope by owner instruction.
- Known nonblocking installer note remains: Joomla installer can display the stale empty-file warning after successful package upload; installed metadata and runtime checks are authoritative.

## 0.1.21 Findings
- No blocking extension findings remain after rebuilding and browser-installing `pkg_wtllms 0.1.21`.
- Added and verified `GET /api/index.php/v1/wtllms/llms.json/schema`.
- The endpoint returns a detailed AI-agent fill-in contract with workflow, field purpose, field types, required flags, generated output paths, examples, generated document shape, and quality rules.
- The generic REST schema descriptor now exposes `llms_json_schema`.
- REST MIME note remains unchanged: bodies are valid JSON, but Joomla still sends `Content-Type: text/html; charset=UTF-8`.

## 0.1.22 Findings
- No blocking extension findings remain after rebuilding and browser-installing `pkg_wtllms 0.1.22`.
- Changed only `GET /api/index.php/v1/wtllms/llms.json/schema` to a public Joomla REST route.
- Unauthenticated schema request returns valid JSON.
- Unauthenticated generic `/api/index.php/v1/wtllms/schema` remains blocked, so the rest of the REST surface was not accidentally made public.

## Fixed During Assurance
- Removed unsupported `WtllmsComponent::setRegistry()` call for Joomla 6.1.
- Made `DocumentTable::$typeAlias` public and untyped to match Joomla core `Table`.
- Avoided saving empty generated readonly fields as invalid MySQL datetime values.
- Translated fieldset legends in `tmpl/document/edit.php`.
- Switched custom URL field from URL input/filter to text/string so relative links work.
- Corrected package child archive names to `.zip`.
- Removed/excluded generated `pkg_wtllms/packages/install_*` leftovers.

## Residual Risks
- System plugin is installed disabled by Joomla default. This does not affect `com_wtllms` file generation.
- UI language is currently English-only for component-specific strings.
- Shared packager cleanup warnings remain a Windows/tooling issue; package content and browser installation were verified.
- CLI installer cleanup on the fallback Windows stand is unreliable; browser installer is the authoritative verification path for this run.
- `0.1.9` runtime/API assurance passed on 2026-06-22, except for the REST MIME type contract risk: JSON bodies are valid, but Basic Auth responses are served as `text/html; charset=UTF-8`.
- Direct popup-click proof for `0.1.5` is unavailable due Playwright MCP transport closure; DOM and HTTP evidence were recorded instead.

## Checks
- PHP syntax checks passed.
- XML parse passed.
- Browser package install/update passed on Joomla 6.1.0.
- Admin create/save/generate flow passed.
- Frontend current and changed `llms.txt` / `llms.json` checks passed.
- Joomla content history rows for current and changed versions are present.
- 2026-06-16 metadata rebuild archive check passed for package/component/plugin `creationDate` and author.
- 2026-06-16 `0.1.1` package install and `llms.txt` drift/missing/in-sync browser checks passed on Joomla 6.1.0.
- 2026-06-16 `0.1.4` package install, separate admin views, menu links, `llms_full_txt` schema, `llms-full.txt` generation, and frontend checks passed on Joomla 6.1.0.
- 2026-06-16 `0.1.5` package install, preview toolbar DOM mapping, installed version checks, and frontend target checks passed on Joomla 6.1.0.
- 2026-06-17 form XML parse and PhpStorm XML inspection passed after the main-zone `parentclass="stack"` update.
- 2026-06-20 `0.1.6` package build, archive extraction, browser install, installed version checks, installed form XML checks, admin DOM checks, and frontend HTTP checks passed.
- 2026-06-20 `0.1.7` package build, archive checks, browser install, installed version checks, admin menu checks, toolbar checks, and generation-field checks passed.
- 2026-06-20 `0.1.8` package build, archive checks, browser install, installed version checks, installed-code checks, `llmsjson` subform DOM checks, and retained toolbar/menu checks passed.
- 2026-06-21 `0.1.9` list view `main-card` package build, archive checks, browser install, and installed DOM checks passed.
- 2026-06-21 `0.1.9` `Offices` plain repeatable subform XML, package archive, browser install, and installed DOM/add-row checks passed.
- 2026-06-21 `0.1.9` `Contacts Page` menu/manual mode, schema updater, profile save, generation, frontend JSON, and fallback hint checks passed.
- 2026-06-22 edit-form main-card layout correction passed PHP lint, PhpStorm MCP inspection, source/package guards, archive checks, browser install, installed-code checks, and DOM checks for edit views and list views.
- 2026-06-22 `0.1.10` link source switchers passed PHP lint, XML parse, PhpStorm MCP inspections, source/package guards, archive checks, browser install, installed metadata checks, admin DOM checks, REST Basic Auth write/read/delete/restore checks, browser generation, and frontend `/llms.json` URL normalization checks.
- 2026-06-22 `0.1.20` REST generate endpoints passed PhpStorm MCP inspections, PHP lint, package build/archive checks, browser install, installed metadata checks, REST Basic Auth `POST` checks for `llms.txt` and `llms.json`, schema route checks, frontend file checks, and JSON validity check.
- 2026-06-22 `0.1.21` REST llms.json AI-agent schema endpoint passed PhpStorm MCP inspections, PHP lint, package build/archive checks, browser install, installed metadata checks, REST Basic Auth schema checks, and JSON validity check.
- 2026-06-22 `0.1.22` public route update passed PhpStorm MCP inspection, PHP lint, package build/archive checks, browser install, installed metadata checks, unauthenticated public schema check, and unauthenticated protected schema control check.

## Residual Notes
- The unreadable-file status was implemented but not forced on the Windows stand because the relevant site-root file permissions are environment-specific; missing, different, and in-sync runtime states were verified.

## 0.1.27 Audit Points 9, 11, And 12
- Closed audit point 9: administrator generation and REST `POST /api/index.php/v1/wtllms/document/generate` now return public root-file URLs, not server filesystem paths.
- Closed audit point 11: `last_generation_result` is removed from the active administrator/API document contract, install schema, and history ignore map.
- Closed audit point 12: generated menu item URLs now use Joomla site routing from administrator context, and internal/manual relative URLs are normalized to public URLs consistently.

## Remaining Audit Scope
- Audit point 10 remains open.
- Audit point 13 is explicitly deferred by owner instruction on 2026-06-23.

## 2026-06-23 llms-full Stub Status
- `llms-full.txt` is now intentionally a temporary stub in the working tree: the old manual edit workflow is disabled in the `llmsfull` administrator view and REST no longer accepts manual `llms_full_txt` writes.
- This slice is now packaged and installed on `joomla.local`; the `llmsfull` administrator view renders the expected placeholder and no longer shows `Generate Files`.

## 2026-06-28 Main Dashboard View
- No code findings in the added `view=main` slice after static inspection.
- Residual verification gap: authenticated browser DOM proof of the installed dashboard itself was blocked by an expired Joomla administrator session and the available Playwright toolset lacked text input/upload primitives; installed files, menu-tree DB state, and live root-file metadata were verified instead.

## 2026-06-28 Main Dashboard Layout Refinement
- No code findings in the layout-refinement slice after static inspection.
- Residual verification gap remains the same: installed file content was verified, but authenticated browser DOM capture of the adjusted dashboard layout was still unavailable in this run.

## 2026-06-28 Main Dashboard Custom CSS Removal
- No code findings in the custom-CSS removal slice after static inspection.
- Residual verification gap remains limited to authenticated browser DOM capture; installed source-on-stand checks confirm the CSS helper and custom dashboard classes are gone.

## 2026-06-28 Main Dashboard Placeholder Opacity Follow-up
- No code findings in the placeholder-opacity follow-up.
- Installed template verification confirms the placeholder card no longer forces a light background in dark theme.

## 2026-06-28 Main Dashboard btn-success Text Follow-up
- No code findings in the button-text follow-up.
- Source, packaged, and installed template verification confirms the top generate button no longer uses inner `h4` / `.small` text classes.

## 2026-06-28 Toolbar Generate Cleanup
- No code findings in the toolbar cleanup slice.
- Source, packaged, and installed guards confirm `document.generate` was removed from edit toolbars and `main.generate` remains only in the dashboard.


## Checkpoint 2026-07-10T08:36:37+04:00 - llms-full stub cleanup

Summary: `llms-full.txt` placeholder removed. No live source references remain outside installer cleanup. Installed `joomla.local` schema/history/menu/filesystem tails were cleaned after backups.

Finding: `DocumentModel` is misnamed for the current UI, but it is still active and should not be deleted in this cleanup. It supports `llmstxt`, `llmsjson`, main dashboard, generation, REST `/document`, table binding, and content history.

Residual risk: browser/package smoke remains pending. Renaming `DocumentModel`/`DocumentTable`/`com_wtllms.document` needs a separate migration/refactor plan because content history and REST compatibility are involved.

## 2026-07-10 final review checkpoint

No blocking findings remain for the requested cleanup slice.

Resolved findings:
- Old installed dev payload survived an upgrade install because Joomla does not remove deleted files or rerun install SQL as a rename migration. Resolved by clean uninstall/reinstall on the local stand and manual removal of old dev DB artifacts from the installed instance.
- `CMSObject` was not retained in the new shared edit view; `Session::checkToken()` was replaced with `BaseController::checkToken('get')`.
- Webservices plugin auto-enable was moved from PHP installer logic to plugin install SQL, keeping installer scripts SQL-free.

Residual note:
- Browser administrator UI smoke was not rerun in this checkpoint; CLI install plus source/package/installed/DB/REST guards passed.

## 2026-07-10 admin menu regression follow-up

No source-level blocker remains in the menu correction after local Joomla documentation review.

Resolved findings:
- Lost view in component menu links was caused by using separate view attributes together with link in manifest submenu entries; Joomla core ignores separate view when link exists. Submenu links now include view inside link.
- Deep submenu nesting should not be implemented by installer SQL. Component installer script is SQL-free again; nesting is done at render preprocessing by a dedicated administrator-only system plugin.
- Root component menu now declares view="main" through manifest-supported root menu attributes.

Residual verification gap:
- Local runtime reinstall/browser confirmation is blocked by Joomla stand cache permission errors in administrator/cache/language; static lint/XML/package/source guards passed.

## 2026-07-10T19:55:51+04:00 - assurance review findings update
- No current lifecycle blocker remains on `joomla.local`: install/update/uninstall/final reinstall pass through the browser administrator workflow.
- No SQL operations are present in package or component installer scripts for this release; this matches the project rule that schema operations belong to SQL files.
- No active-source matches remain for old `llms-full`/`llmsfull`/`llms_full`, stale `getAiFileUrls`, or stale `ComponentLogService::log()` markers outside excluded build/flow directories.
- Joomla API content negotiation finding: use `Accept: application/vnd.api+json` or `*/*` for WT LLMs REST smoke; `Accept: application/json` alone returns 406 on the verified Joomla 6.1.1 stand.
- Generated root `/llms.txt` and `/llms.json` remain after package uninstall as user-generated public files; extension rows, schema, content types, menus, installed directories, and package manifests are removed cleanly.
