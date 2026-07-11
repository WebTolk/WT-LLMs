# Change Summary

## 2026-07-11T10:03:52+04:00 - Joomla 6 PHPDoc coverage

- Added Joomla 6-style DocBlocks for active classes, properties, constants, and methods across component, API, plugins, installers, and service providers.
- Added 372 missing blocks; repeat AST and PHPCS missing-comment checks report zero omissions.
- Corrected `DebugErrorAwareTrait::setError()` to the actual Joomla 5.4/6.1 void contract.
- Retained all Intent/Page administrator controllers after Joomla core and REST-boundary analysis.
- Rebuilt, installed, and runtime-verified the package on demo-j5.

## 2026-07-11T09:44:46+04:00 - llms.txt administrator menu visibility

- Removed the llms.txt view's forced `hidemainmenu=true` assignment.
- The llms.txt singleton now preserves the Joomla administrator main menu in the same way as the Profile singleton.
- Rebuilt and browser-updated the package on demo-j5.

## 2026-07-11T09:42:15+04:00 - explicit llms.txt REST schema guidance

- Extended `llmstxt_fields.llms_txt.guidance` to prohibit a manual H1 and introductory blockquote because both are generated from Profile.
- The schema now requires manual content to start directly with a level-two Markdown heading (`##`) and not duplicate generated Profile sections, Intents, or Canonical Pages.
- Rebuilt and browser-updated `pkg_wtllms 1.0.0` on demo-j5; the public schema endpoint returns the new contract.

## 2026-07-11T09:31:53+04:00 - demo-j5 generation, dashboard, and schema correction

- Removed Generate toolbar actions from llms.txt and llms.json edit views; generation remains on the main dashboard only.
- Formatted generation success with the returned public llms.txt and llms.json URLs.
- Aligned dashboard file cards with the model's actual status payload so state, date, size, filename, and preview are visible.
- Extended the public AI-agent schema to cover all real Profile, llms.txt, Import, Intent, and Canonical Page form fields.
- Corrected the package postflight schema URL to the active `/llmsjson/schema` route.
- Rebuilt and installed `pkg_wtllms 1.0.0`, populated the external demo site through REST, and regenerated valid public files containing 9 intents and 32 canonical pages.

## 2026-07-09T13:17:22+04:00 - stable 1.0.0 release packaging

Formalized the existing beta4 payload as `pkg_wtllms 1.0.0` and aligned release/build metadata with the current codebase.

Implemented:
- bumped package/component/system-plugin/webservices-plugin manifests and `.webtolk/build/*.json` from `1.0.0-beta4` to `1.0.0`;
- kept the selector-refinement release payload unchanged in the stable line;
- kept the shared `BuilderSupportService` refactor unchanged in the stable line;
- synchronized `.webtolk` release/orchestration/context/evolution/log artifacts to the new stable package baseline.

Tested:
- Phing built `.packages/pkg_wtllms_1.0.0.zip`;
- PHP lint passed for `BuilderSupportService.php`, `JsonBuilderService.php`, `TxtBuilderService.php`, and `WtMdSiteAlternateVersion.php`;
- archive guard confirmed `91` entries, zero forbidden local/scratch entries, and `1.0.0` in all four manifests inside the ZIP;
- `git diff --check` passed after EOF normalization.

Not changed:
- no database schema;
- no WT LLMs REST contract;
- no new Joomla stand install/update proof in this slice.


## 2026-07-07T15:38:16+04:00 - beta4 release packaging

Packaged the already accumulated post-beta3 work as `pkg_wtllms 1.0.0-beta4` and aligned release/build metadata with the current codebase.

Implemented:
- bumped package/component/system-plugin/webservices-plugin manifests and `.webtolk/build/*.json` to `1.0.0-beta4`;
- kept the July 6 selector-refinement code in the release line: `preserve_selectors`, protected cleanup precedence, and no blanket form stripping;
- kept the July 7 builder-helper refactor in the release line through shared `BuilderSupportService`;
- tightened package excludes so root scratch files do not enter the Joomla ZIP.

Tested:
- Phing built `.packages/pkg_wtllms_1.0.0-beta4.zip`;
- PHP lint passed for `BuilderSupportService.php`, `JsonBuilderService.php`, `TxtBuilderService.php`, and `WtMdSiteAlternateVersion.php`;
- manifest XML parse passed for package/component/system-plugin/webservices-plugin manifests;
- archive guard confirmed no `demo-j5-*.png`, `tmp-*.md`, or `__tmp_*.py` payload leakage;
- `git diff --check` passed with only standard LF/CRLF warnings.

Not changed:
- no database schema;
- no WT LLMs REST contract;
- no new Joomla stand install/update proof in this slice.


## 2026-07-07T15:05:00+04:00 - Builder-service duplication cleanup

Reduced duplicated builder logic between `JsonBuilderService` and `TxtBuilderService` without changing their external constructor call sites or the intended `llms.txt` / `llms.json` contracts.

Implemented:
- added shared `BuilderSupportService` for profile loading, contact URL resolution, text normalization, row normalization, and list splitting;
- switched `JsonBuilderService` to the shared helper for profile fields, contacts, page URLs, multiline rule parsing, and row normalization;
- switched `TxtBuilderService` to the same helper for profile/geo/rules parsing, contacts URL resolution, office text normalization, and multiline rule parsing;
- kept the JSON builder on its previous non-JSON-list decoding behavior while allowing the TXT builder to preserve its existing JSON-list fallback behavior through an explicit helper flag.

Tested:
- `php -l` passed for `BuilderSupportService.php`, `JsonBuilderService.php`, and `TxtBuilderService.php`;
- `git diff --check` passed with only pre-existing LF/CRLF working-copy warnings;
- targeted helper smoke passed for CSV/line/mixed-list parsing and row normalization paths.

Not changed:
- no package version bump;
- no package rebuild/install;
- no database schema;
- no WT LLMs REST contract;
- no selector-cleanup or Markdown-alternate runtime behavior.

## 2026-07-06T13:52:05+04:00 - Markdown cleanup selector refinement

Refined Markdown cleanup so useful content can survive mixed-content layouts where the main business block lives inside a form or other wrapper that previously looked like noise.

Implemented:
- added `preserve_selectors` to protect exact DOM subtrees from cleanup;
- made configured strip selectors lower priority than protected nodes and their descendants;
- removed blanket stripping of `form` and interactive controls from the hardcoded cleanup layer;
- kept only structural/non-content nodes in the hardcoded cleanup layer;
- updated plugin help text so administrators can use exact selectors such as `form#callback` and `form.form-select#callback`;
- removed raw `form` from the default strip-selector guidance;
- extended the Markdown cache key with cleanup-related params to avoid stale cross-setting output;
- rebuilt `.packages/pkg_wtllms_1.0.0-beta3.zip` with SHA256 `FC8FB2E2D23958045D7B6730BC3F51B24D0A141E8CA85021CD3E1AD463529092`.

Tested:
- PHP syntax check for `WtMdSiteAlternateVersion.php` passed;
- plugin manifest XML parse passed;
- package rebuild through Phing passed;
- recorded live `demo-j5` proof confirms the plugin form contains `preserve_selectors`, saved `preserve_selectors=form.jshop`, and `test-product-1.md` again contains the product body while breadcrumbs and JSON-LD remain.

Delivery state:
- no version bump was introduced beyond `1.0.0-beta3`;
- release-verified beta3 hash remains `39D14352714A109933B0BB203140989650C35CEE965A8153A736B4974DBAEE97` from the July 4 release closure;
- the July 6 continuation is a later local beta3 rebuild with its own hash and recorded live proof.

Not changed:
- no manifest version bump;
- no database schema;
- no WT LLMs REST contract;
- no root `llms.txt`, `llms-full.txt`, or `llms.json` generation logic.

## 2026-07-04T14:55:00+04:00 - beta3 head-only LLM discovery

Fixed the system plugin so LLM discovery resources are advertised in the HTML head only and are no longer rendered as visible page text.

Implemented:
- removed `.wt-llms-page-links` body injection from normal HTML pages;
- removed the obsolete plugin settings `add_llms_page_links` and `llms_page_links_position`;
- removed EN/RU language strings used only by the visible body block;
- kept existing Markdown alternate, `/llms.txt`, and `/llms.json` head links;
- added `/llms-full.txt` as a `rel="alternate"` `type="text/plain"` head link;
- bumped package/component/system-plugin/webservices-plugin and `.webtolk/build/*.json` metadata to `1.0.0-beta3`;
- rebuilt `.packages/pkg_wtllms_1.0.0-beta3.zip`;
- installed the package on `https://demo-j5.web-tolk.ru/` and verified frontend, REST, Markdown alternate, and root AI files.

Not changed:
- no database schema;
- no WT LLMs REST route contract;
- no generated `llms.txt`, `llms-full.txt`, or `llms.json` data model.

## 2026-07-04T11:44:32+04:00 - Local beta2 package rebuild

Rebuilt the installable `pkg_wtllms 1.0.0-beta2` archive on the current `E:` machine.

Implemented:
- ran the Phing packaging bridge from the current checkout;
- detected that the first rebuilt ZIP included root local scratch/helper files (`*.tmp`, `admin-dashboard.yml`);
- updated `.webtolk/build/package.config.json` to exclude those files from future packages;
- rebuilt `.packages/pkg_wtllms_1.0.0-beta2.zip`;
- verified the final ZIP contains required Joomla payload entries, no forbidden local metadata, no root scratch files, and aligned manifest versions.

Not changed:
- no PHP source behavior;
- no manifest version;
- no database schema;
- no Joomla stand install/update;
- no browser/runtime smoke.

## 2026-07-02T19:05:07+04:00 - Markdown breadcrumbs from Joomla pathway

Added breadcrumbs rendering to Markdown responses generated by `plg_system_wtmdsitealternateversion`.

Implemented:
- inspected Joomla 5.4.5 and 6.1.0 `mod_breadcrumbs` helper/dispatcher/template logic;
- used Joomla Pathway as the source of breadcrumb items instead of scraping the rendered module HTML;
- added Home from the default menu item with multilanguage default-menu handling;
- deduplicated the first two items when Home and the first pathway item point to the same link;
- routed non-final breadcrumb links through Joomla `Route::_()` with absolute URL output;
- inserted the resulting `## Breadcrumbs` block before the converted page content.

Not changed:
- no plugin parameter was added for breadcrumbs in this pass;
- no visible HTML page block behavior changed;
- no manifest version changed;
- no package rebuild;
- no Joomla stand install/update.

## 2026-07-02T18:55:03+04:00 - llms.json head discovery link

Added `llms.json` discovery to normal HTML page heads in `plg_system_wtmdsitealternateversion`.

Implemented:
- kept the existing Markdown alternate head link unchanged;
- kept the existing `/llms.txt` `rel="llms-txt"` head link unchanged;
- added `/llms.json` as an `alternate` `application/json` link with `title="llms.json"`;
- reused the same `add_alternate_link` setting and non-Markdown site-page guard as the existing head links.

Not changed:
- no visible page body block behavior;
- no Markdown response behavior;
- no plugin parameters;
- no manifest version;
- no package rebuild;
- no Joomla stand install/update.

## 2026-07-02T18:47:17+04:00 - System plugin parameter descriptions

Added complete administrator help text for every configurable parameter of `plg_system_wtmdsitealternateversion`.

Implemented:
- all non-Plugininfo fields in `wtmdsitealternateversion.xml` now have `description` attributes;
- EN/RU language files now explain the operational effect of each parameter;
- the former "Token Estimation Divisor" wording is replaced with a clearer "Characters Per Estimated Token" / "Символов на один токен (оценка)" label;
- the token estimate description explicitly says the setting affects only the approximate `X-Markdown-Tokens` response header and does not limit output or call an AI model.

Not changed:
- no runtime conversion logic;
- no manifest version;
- no package rebuild;
- no Joomla stand install/update.

## 2026-07-02 - Optional LLM page links service block

- Added `add_llms_page_links` system-plugin parameter for a visible service block in normal HTML page content. The parameter is off by default.
- Added `llms_page_links_position` list parameter with `top` and `bottom` options; the field uses `showon="add_llms_page_links:1"` so it appears only when the block is enabled.
- Added detailed EN/RU field descriptions and EN/RU output labels for canonical page, `llms.txt`, `llms-full.txt`, and `llms.json`.
- Added `.wt-llms-page-links` HTML output in `onAfterRender` for non-Markdown site pages only. Markdown responses are unchanged.
- Rebuilt `.packages/pkg_wtllms_1.0.0-beta2.zip` with SHA256 `D414E173CFB9449441D590C4BC9ACD11689D5BFB95AC843F1F4819C7848AABAF`, installed it on `joomla.local`, verified default-disabled behavior plus bottom/top insertion, and restored plugin params and disabled state.

## 2026-07-02 - llms-txt head discovery link

- Added a second head link in `plg_system_wtmdsitealternateversion` `handleBeforeCompileHead()`:
  `<link rel="llms-txt" type="text/plain" href="/llms.txt">`.
- Kept the existing markdown alternate link unchanged.
- The new link is emitted only in the same normal site HTML path as the existing alternate link: site application, plugin enabled, alternate links enabled, and not during markdown response rendering.
- Bumped package/component/system-plugin/webservices-plugin manifests and `.webtolk/build/*.json` from `1.0.0-beta1` to `1.0.0-beta2` because this is a public HTML behavior change.
- Rebuilt `.packages/pkg_wtllms_1.0.0-beta2.zip`, installed it on `joomla.local`, verified installed payload and frontend HTML head output, and restored the system plugin to its original disabled state after the runtime smoke.

## 2026-07-01 - Version bump to 1.0.0-beta1

- Bumped the package, component, system plugin, and webservices plugin manifest versions from `0.1.30` to `1.0.0-beta1`.
- Bumped `.webtolk/build/package.config.json`, `.webtolk/build/component.config.json`, and `.webtolk/build/plugin.config.json` to `1.0.0-beta1`.
- Rebuilt the installable package through the project `phing.xml` bridge and shared Phing packager.
- Built `.packages/pkg_wtllms_1.0.0-beta1.zip` with SHA256 `870ADEDE51A0699F8A1A5FA10058AC851D326F85E3FB3F6EB215EC1B092A1DA3`.
- Verified archive contents, forbidden local metadata exclusions, manifest versions inside the ZIP, PHP syntax, XML parse, and `git diff --check`.
- No database schema, REST route, ACL, or generated-file behavior changed in this version-bump slice.

## 2026-07-01 - Audit-fix cleanup

- Fixed the Joomla `DatabaseQuery::bind()` by-reference error in `ProfileModel::ensureProfileSingletonId()` by binding a local variable instead of `self::PROFILE_SINGLETON_ID`.
- Removed dead `DocumentModel::generateApiDocument()` code left after REST generation removal.
- Changed installer `postflight()` so `plugin/webservices/wtllms` is auto-enabled only during initial install; updates preserve administrator plugin state.
- Replaced the machine-specific Phing import with repository-relative `../../.agents/tools/phing-packager/build.xml`.
- Expanded package exclusions so `.idea/`, `.serena/`, `.git/`, `.packages/`, `.codex/`, `.webtolk/`, helper scripts, and `phing.xml` stay out of the installable ZIP.
- Reconciled active `.webtolk` artifacts so the current REST contract has no `/document/generate` endpoint.

## 2026-07-01 - API controller consolidation

- Compared WT LLMs API controllers with Joomla core `com_content` API routing and controller structure.
- Confirmed WT LLMs ACL is component-level: `com_wtllms/admin/access.xml` defines component actions only, and REST `assertAccess()` checks `authorise($action, 'com_wtllms')`.
- Replaced six thin endpoint controllers with one `WtllmsController` that keeps transport tasks for profile, document, import, intents, pages, and the public schema.
- Kept all business logic in administrator models and services; the new controller still delegates to the same `getApiData()`, `saveApi()`, `deleteApi()`, and schema service methods.
- Replaced `createCRUDRoutes()` with explicit `Route` definitions so all REST routes resolve to `wtllms.*` tasks while preserving the same external URLs.
- Public route remains only `GET v1/wtllms/llms.json/schema`; protected routes remain under Joomla webservices auth and component ACL.
- Fixed the package install path for this cloned machine by pointing `phing.xml` to the shared Phing packager.
- Excluded `phing.xml` from the final package archive because it is project-local build infrastructure, not extension payload.
- Added installer postflight activation for `plugin/webservices/wtllms` so WT LLMs REST routes are active after initial package install.
- Rebuilt `.packages/pkg_wtllms_0.1.30.zip`, SHA256 `2B8AEBEBF61775F07708C40A65680C0D4D63F7CBBB2FED050935976EF36AE038`.
- Browser-installed the package on `joomla.local`; installed metadata shows `PLG_WEBSERVICES_WTLLMS` enabled.
- Runtime assurance passed: public schema `200`; authenticated profile `200`; REST fill profile/document/import/intent/page; dashboard generation; HTTP `/llms.txt` and `/llms.json` checks; REST edit; second dashboard generation; edited values reflected in public files.
- Note: the test stand core `plg_api-authentication_basic` plugin was disabled after the Joomla 6.1.1 update and was enabled by Joomla CLI for Basic Auth REST testing; this is stand configuration, not package payload.

## 2026-07-01 - P1 admin document generation handler removal

- Removed the obsolete administrator `DocumentController::generate()` method after Serena and source search found no active admin `document.generate` usage.
- Removed REST generation as well after owner clarification that there must be one external generation point.
- Kept dashboard generation through `MainController::generate()` as the only active generation entrypoint.
- Removed `POST v1/wtllms/document/generate` from the webservices route map and removed API `DocumentController::generate()`.
- Removed `/document/generate` from the public AI-agent schema and README.
- Removed now-unused imports from the administrator document controller.
- No data schema, manifest version, language string, or generation output format was changed.
- Superseded by the same-day API controller consolidation package rebuild and Joomla.local runtime verification.

## 2026-06-29 - Joomla standards and security audit hardening

- Reloaded Joomla platform knowledge and compared the codebase against local Joomla core/controller/model behavior.
- Confirmed no real exploitable security vulnerability in the audited surface; REST/admin ACL behavior is backed by explicit WT LLMs checks or Joomla core controller/model defaults.
- Removed duplicate/deprecated `HTMLHelper::_('behavior.formvalidator')` calls from edit templates because the corresponding views already register `form.validate` through WebAssetManager.
- Made `Pages`, `Intents`, `Page`, and `Intent` toolbars permission-aware through `ContentHelper::getActions('com_wtllms')`.
- Fixed code-style issues in `TxtBuilderService` constructor formatting and cast spacing in `WtMdSiteAlternateVersion`.
- Rebuilt `.packages/pkg_wtllms_0.1.30.zip` with SHA256 `46D60AAEF31ADF628C41BA9A137BFCFC6CD4E9E9865467F4EB0EA9E25EE9E4C6`.
- Installed the package on `joomla.local` through Joomla CLI fallback after browser login/button interaction stayed unstable in Playwright.
- Runtime checks passed: public schema `200`, unauthenticated protected profile `401`, authenticated profile `200`, document generation `200`, and frontend `/llms.txt`, `/llms-full.txt`, `/llms.json` all `200` with valid `/llms.json`.

## 2026-06-29 - REST auth route-defaults cleanup

- Diagnosed the unauthenticated protected REST HTTP 500 with Joomla debug enabled on the test stand.
- Confirmed Joomla core protected API routes return HTTP 401 and WT LLMs protected routes diverged because their route defaults included a non-core custom `format` default; the public schema override also must explicitly override the protected default.
- Changed `plg_webservices_wtllms/src/Extension/Wtllms.php` so protected route defaults are `['component' => 'com_wtllms', 'public' => false]`.
- Changed public schema defaults to `array_merge($defaults, ['public' => true])` so the schema route actually overrides protected defaults.
- Removed the custom `format` route default to match Joomla core webservices route definitions.
- Added a short Russian `README.md` for GitHub with component purpose, capabilities, REST API overview, installation notes, and system requirements.
- Rebuilt `.packages/pkg_wtllms_0.1.30.zip` with SHA256 `8DECDC38214353E2BE9247D2F3EAA06DEFC6FC5456ECD371FE16697DB74AFBD7`.
- Browser-installed the rebuilt package on `joomla.local`, verified protected unauthenticated `/profile` returns HTTP 401, public `/llms.json/schema` remains HTTP 200, removed `/schema` returns HTTP 404, authenticated `/profile` returns HTTP 200, and restored Joomla debug settings.

## 2026-06-29 - P3 toolbar-generate language key cleanup and artifact reconciliation

- Removed orphaned `COM_WTLLMS_TOOLBAR_GENERATE` from EN/RU administrator component language files.
- Kept `COM_WTLLMS_TOOLBAR_PREVIEW` because it is still used by the main dashboard file cards.
- Rebuilt `.packages/pkg_wtllms_0.1.30.zip` with SHA256 `C9665FA89BD0E22E3BCA3DD52773EE16D70344631A71C5670A56BE630472FBB6`.
- Browser-installed the rebuilt package on `joomla.local` and verified installed language files.
- Reconciled TODO/state artifacts with the codebase: P3 is closed; the admin-generation-entrypoint P1 remains open because `DocumentController::generate()` still exists even though `document.generate` references are gone and `main.generate` is the visible dashboard entrypoint.

## 2026-06-29 - P2 API administrator model bridge cleanup

- Removed the redundant `com_wtllms/api/src/Model` transport wrapper layer.
- REST controllers now resolve administrator models through the Joomla component MVC factory and call explicit administrator API methods.
- Kept the schema endpoint outside the model bridge: `SchemaController` still returns `SchemaDescriptorService::getLlmsJsonAgentSchema()`, and the webservices route `v1/wtllms/llms.json/schema` remains present and public.
- Added administrator-model API helpers where the removed wrappers previously carried behavior: document generation response shaping and import get/save.
- Added Joomla installer `postflight()` cleanup for the obsolete installed `api/components/com_wtllms/src/Model` directory because Joomla extension updates do not automatically delete orphaned files.
- Built `.packages/pkg_wtllms_0.1.30.zip` with SHA256 `A0838EA774A69C846A5A5B64E6F112F7F1EC9D4577FAE1E7E480327EA870B9F4`.
- Installed through the Joomla administrator browser installer path and verified schema, protected REST endpoints, generation, installed cleanup, and generated `/llms.json`.

## 2026-06-28 - llms.json multiline rule arrays before plugin trigger

- Moved multiline rule-field handling in `JsonBuilderService` into one explicit pre-trigger step instead of keeping ad hoc field writes plus a second normalization layer after plugin trigger.
- Added `applyMultilineRuleFields()` to populate `ai_usage_guidelines`, `do_not_claim`, `preferred_sources`, and `fallback_behavior` as arrays before `onWtllmsBeforeGenerateJson`.
- Removed the extra post-trigger normalization path that had been added during an unfinished unreleased attempt and conflicted with the requested clean contract.
- Corrected the accidental unreleased version drift by aligning package, component, and plugin manifests back to the intended `0.1.30`, matching `.webtolk/build/{package,component,plugin}.json`.
- Built `.packages/pkg_wtllms_0.1.30.zip` with SHA256 `A1424BC281330FD8633902D48D58B056BE23DDC29A2BA800AF836D4C160E6F54`.
- Installed and regenerated on `joomla.local`; runtime verification passed:
  - installed `JsonBuilderService.php` contains `applyMultilineRuleFields()` and no `normalizeMultilineRuleFields()`;
  - disk and HTTP `/llms.json` now expose `fallback_behavior` as a JSON array instead of one multiline string.

## 2026-06-28 - Nested office list and ISO generated_at

- Changed generated `llms.txt` contact offices from one flat semicolon-joined line per office to a nested Markdown list.
- Added `TxtBuilderService::appendOfficeRows()` so office name stays on the parent bullet and phone/email/address/working-hours render as child bullets.
- Changed generated `llms.json.generated_at` from date-only to ISO 8601 datetime with timezone offset.
- Updated the public AI-agent schema descriptor so `generated_at` now documents the real datetime shape instead of `YYYY-MM-DD`.
- Because both `llms.txt` and `llms.json` public outputs changed, the release line was bumped from `0.1.28` to `0.1.29`.
- Built `.packages/pkg_wtllms_0.1.29.zip` with SHA256 `FAD8CF4DAE3E90CF43CA732EA3E273719FFE051FF9CA748FD1A6BEC73C24B0D9`.
- Installed and regenerated on `joomla.local`; runtime verification passed:
  - disk and HTTP `/llms.txt` now show each office as a nested list;
  - disk and HTTP `/llms.json` now show `generated_at` as `2026-06-28T18:22:29+00:00`.

## 2026-06-28 - llms.txt fallback multiline formatting fix

- Fixed the generated `llms.txt` AI-rules section when `fallback_behavior` contains multiple lines.
- `TxtBuilderService` now keeps one-line fallback rules as a single row, but renders multi-line fallback rules as a nested Markdown list.
- Because this is real content behavior change, the release line was correctly bumped from `0.1.27` to `0.1.28` across package/component/plugin/build metadata.
- Built `.packages/pkg_wtllms_0.1.28.zip` with SHA256 `DD556E70A1A31F34929E8DD4C63DF5472B1B5BF07FFF1835313A9B5725020BDB`.
- Installed evidence on `joomla.local` passed:
  - installed component/plugin/package manifests are `0.1.28`;
  - installed `administrator/components/com_wtllms/src/Service/TxtBuilderService.php` contains `appendMultilineRule()`;
  - regenerated `http://joomla.local/llms.txt` now renders `When data is missing:` with two nested bullet items.
- Tooling note: in this run `php cli\\joomla.php extension:list` lagged behind and still showed `0.1.27`, while installed manifest XML files and `#__extensions.manifest_cache` already reflected `0.1.28`.

## 2026-06-28 - Canonical page form save validation fix

- Removed the unconditional `required="true"` flag from `com_wtllms/admin/forms/page.xml` field `url`.
- Kept the real conditional requirement in `PageTable::check()`:
  - when `Use Menu Item = Yes`, `menu_item_id` must be selected;
  - when `Use Menu Item = No`, `url` must be filled.
- This avoids the Joomla form-validation conflict where a hidden `showon="use_menu_item:0"` field was still treated as required during `page.save`.
- Static verification passed: `page.xml` parses as valid XML, the `required + showon` conflict is gone from the page form, and conditional link validation still exists in `PageTable`.
- Rebuilt and reinstalled `.packages/pkg_wtllms_0.1.27.zip` on `joomla.local` through Joomla CLI fallback.
- Installed payload verification passed: `administrator/components/com_wtllms/forms/page.xml` on the stand matches the fixed package entry and no longer marks `url` as unconditionally required.

## 2026-06-28 - llms.json Import submenu order

- Moved `COM_WTLLMS_MENU_LLMS_JSON_IMPORT` to the end of the `llms.json` submenu in `com_wtllms/wtllms.xml`.
- Kept installer script free of explicit menu-order rewrites per owner instruction; `com_wtllms/script.php` was not left with `ordering`/nested-set order mutation.
- Rebuilt `.packages/pkg_wtllms_0.1.27.zip` with SHA256 `0F977B332F4C7D51E2182883059EC578942BF9A5621EF668D501A600D58FAFF3`.
- Installed the rebuilt package on `joomla.local` through Joomla CLI fallback after browser installer tab interaction became unstable.
- Verified installed manifest and `#__menu` nested-set order under `llms.json`: `Intents`, `Pages`, `Import`.

## 2026-06-28 - Profile singleton recovery and toolbar cleanup

- Removed the remaining `Profile` toolbar regression vector by explicitly keeping only `Apply` in `com_wtllms/admin/src/View/Profile/HtmlView.php`.
- Hardened `ProfileModel::save()` when the singleton row `#__wtllms_profiles.id = 1` is missing:
  - resolved `ParameterType` import;
  - fixed JSON helper return handling for non-string payloads;
  - fixed malformed return paths (`decodeJsonObject`) that could return `null`;
  - changed empty JSON normalization to persist canonical empty JSON values;
  - added deterministic singleton-id recovery flow that updates an existing first row to `id = 1` before save when `id=1` is missing;
  - made save fail instead of continuing under a non-singleton id if that recovery update cannot be applied.
- Verified with PHP syntax lint for both touched files.

## 2026-06-23 - 0.1.26 Joomla-canonical API rewrite

- Superseded the earlier partial audit-point-6 notes with the final source and runtime state now installed on `joomla.local`.
- Rebuilt WT LLMs REST around the administrator domain layer instead of keeping bespoke API-only behavior:
  - singleton surfaces: `profile`, `document`, `import`;
  - collection surfaces: `intents`, `pages`;
  - then-current generation surface: `POST /api/index.php/v1/wtllms/document/generate`, removed on 2026-07-01;
  - public schema surface only: `GET /api/index.php/v1/wtllms/llms.json/schema`.
- Added `AbstractApiController` as the shared thin-controller base for ACL checks, strict JSON-object parsing, id guards, model lookup, and real `application/json` responses.
- Added API transport models (`ProfileModel`, `DocumentModel`, `ImportModel`, `IntentModel`, `IntentsModel`, `PageModel`, `PagesModel`) that adapt the administrator models instead of introducing a second business-logic layer.
- Updated administrator models to expose normalized REST helpers and removed `final` where API transport inheritance is now intentional.
- Replaced the old ad hoc route map in `plg_webservices_wtllms` with canonical Joomla CRUD routing for `intents` and `pages`, plus explicit singleton/generate/schema routes.
- Removed obsolete API surfaces and contracts:
  - `JsonController.php`;
  - `JsonControllerTrait.php`;
  - `/api/index.php/v1/wtllms/schema`;
  - `/api/index.php/v1/wtllms/json`;
  - `/api/index.php/v1/wtllms/llms.txt`;
  - `/api/index.php/v1/wtllms/llms.txt/generate`;
  - `/api/index.php/v1/wtllms/llms.json/generate`.
- Rewrote `SchemaDescriptorService` so the public llms.json schema documents the new `profile -> document -> import -> intents -> canonical_pages -> generate` workflow and the new endpoint names.
- Rebuilt package `0.1.26`, browser-installed it on `joomla.local`, and verified administrator forms plus the full REST contract end to end.

## 2026-06-23 - API surface cleanup after route audit

- Rechecked `/api` against the active Joomla webservices routes before deleting anything.
- Confirmed that all API controller classes are still route-bound through `plg_webservices_wtllms/src/Extension/Wtllms.php`, so no class-level deletion is safe in this slice.
- Removed one genuinely unused API-surface branch from `JsonControllerTrait`: `getJsonInput()` no longer exposes the unused `allowEmpty` toggle and now has a single behavior for write payload validation.
- Removed one redundant Joomla-application call from `sendJson()`: `setBody()` was unnecessary in the current response path because the helper already sends headers, echoes the JSON body, and immediately closes the application.
- Kept the rest of the API controller/class surface intact because those classes and tasks are part of live route contracts.

## 2026-06-23 - Audit point 6 admin-model-backed REST canon

- Reworked WT LLMs REST controllers so they no longer write directly through ad hoc SQL. `ProfileController`, `IntentsController`, `PagesController`, and `DocumentController` now use the canonical administrator MVC layer through `bootComponent(...)->getMVCFactory()->createModel(..., 'Administrator')`.
- Moved REST write logic into administrator models:
  - `ProfileModel`: `getApiData()` and `saveApi()`;
  - `IntentModel` / `PageModel`: `getApiData()`, `saveApi()`, `deleteApi()`;
  - `DocumentModel`: `getApiData()`, `saveApi()`, `generateLlmsTxtApi()`, `generateLlmsJsonApi()`;
  - `IntentsModel` / `PagesModel`: `getApiItems()` for normalized collection output.
- Tightened request parsing in `JsonControllerTrait`:
  - empty body -> `400`;
  - malformed JSON -> `400`;
  - non-object top-level JSON -> `400`;
  - empty object for write actions -> `400`.
- Corrected JSON response semantics so the application sends actual headers before close; the custom helper now emits a real status code and `application/json; charset=utf-8`.
- Added explicit `id` requirement for `PATCH` / `DELETE` on intents and pages, preventing the previous accidental create-on-edit path when `id` was absent.
- Normalized API field shapes at the model boundary:
  - `same_as` and `user_questions` as arrays on read, newline text in storage;
  - `intent_ids` and `offices_json` as arrays on read, JSON in storage;
  - `extensions_json` may be supplied as a decoded object/array and is stored as JSON text.
- Static assurance for this slice passed via PHP lint on all changed controllers/models. Package rebuild, Joomla install, and live REST regression are still pending.

## 2026-06-23 - Audit point 5 public force_update removal

- Removed public `force_update=1` cache-bypass behavior from the Markdown alternate system plugin.
- `handleAfterRender()` now always uses the normal guest-cache read path when cache is enabled.
- Kept `getCanonicalUrl()` and `getMarkdownUrl()` cleanup of `force_update`, so the parameter remains ignored and does not change canonical links or alternate Markdown URLs.
- Reviewed Joomla core Pagination allowed-parameter behavior: it uses a filtered allowlist, not raw query propagation. This was documented as local platform reference only; no cache-key normalization change was made in this slice.
- Rebuilt and browser-installed `.packages/pkg_wtllms_0.1.25.zip`; temporary runtime smoke enabled the system plugin, verified identical markdown output for `?markdown=1` and `?markdown=1&force_update=1`, then restored the plugin to disabled state.

## 2026-06-23 - Audit point 4 REST/admin ACL checks

- Added custom Joomla ACL action `wtllms.generate` to the component access contract for root-file generation.
- Added REST ACL checks through the shared JSON controller trait using Joomla `User::authorise()` and core `NotAllowed` exceptions.
- Mapped REST operations to Joomla permissions:
  - read endpoints: `core.manage`;
  - profile/document edit: `core.edit`;
  - intents/pages create: `core.create`;
  - intents/pages edit: `core.edit`;
  - intents/pages delete: `core.delete`;
  - root-file generation: `wtllms.generate`.
- Kept public unauthenticated access for `GET /api/index.php/v1/wtllms/llms.json/schema`.
- Added administrator generation checks: `DocumentController::generate()` now requires both `core.edit` and `wtllms.generate` before saving and generating files.
- Rebuilt and browser-installed `.packages/pkg_wtllms_0.1.25.zip` on `joomla.local`; SHA256 `CB83C893C0C62219ED6CB3ED7CF13D6848DBC9DAA1A8DF4771FDB3D887044A5B`.

## 2026-06-23 - Audit point 3 legacy llms.json fields removal

- Removed the obsolete manual `llms.json` editor fields `json_header`, `json_sections`, and `json_footer` from active document form XML.
- Removed the unused legacy builder path `DocumentModel::buildLegacyLlmsJson()` and helper code that only served those removed fields.
- Consolidated the install SQL schema by removing the obsolete columns from `#__wtllms_documents`; no update SQL migration was added because there has been no public release and the project rule forbids empty/development-only migrations.
- Removed legacy content-history field mappings and language strings for the deleted manual JSON editor fields.
- Kept the product contract: generated `llms.json` is built from Profile, Intents, Canonical Pages, `extensions_json`, and extension events; complete raw JSON replacement remains isolated in the Import view.
- Rebuilt and browser-installed `.packages/pkg_wtllms_0.1.25.zip` on `joomla.local`; SHA256 `31234285AFD73F0A0BA8BB9D412FC6FC7F1FC4A81811BC7AAB227774CA34D77D`.

## 2026-06-23 - Audit point 2 PHP 8.1 compatibility

- Lowered code syntax requirements to the minimum Joomla 5 PHP level by removing PHP 8.3 typed class constants.
- Replaced `private const string CATEGORY` with `private const CATEGORY` in the component log service.
- Replaced `private const string CACHE_GROUP` with `private const CACHE_GROUP` in the Markdown alternate system plugin.
- No behavior or constant values were changed.

## 2026-06-23 - Profile fieldsets Bootstrap tabs

- Changed the Profile administrator edit template so each Profile form fieldset renders in its own Joomla/Bootstrap 5 tab.
- Used Joomla core `HTMLHelper::_('uitab.*')` helpers instead of custom tab markup.
- Preserved existing fieldset names, labels, field rendering, form action, token, validation, and keepalive behavior.

## 2026-06-23 - Package root migration and Phing exclusions

- Migrated the repository layout to the package-root model: the repository root now contains the package manifest and package payload directories directly.
- Kept technical/project-flow directories in the repository and in packager exclusions so they do not enter the final ZIP.
- Changed `.webtolk/build/package.config.json` to build from the repository root with `.packages` as the output/stage base.
- Updated auxiliary part configs to point at the new root payload paths instead of the removed `pkg_wtllms` wrapper.
- Verified file hashes before cleanup: wrapper payload files matched the new root payload files.
- Removed old duplicate package source trees from the working layout: `administrator/`, `api/`, `plugins/`, and `pkg_wtllms/`.
- Confirmed the active package payload remains in `pkg_wtllms.xml`, `language/`, `com_wtllms/`, `plg_system_wtmdsitealternateversion/`, and `plg_webservices_wtllms/`.

## 2026-06-23 - SQL migration consolidation before public release

- Added project rule: do not create empty SQL migrations when there are no real database schema changes or intentional data-structure/data transformations.
- Added project rule: before the first public release, development-only SQL update migrations may be consolidated into install SQL and removed from the release payload.
- Removed all active component update SQL migration files from source and package payload because this package has not had a public release line yet.
- Removed the component manifest `<update><schemas>` declarations so the future package does not advertise an empty update path.
- Removed `ensureStructuredJsonSchema()` and its SQL-file parser helpers from source and package installer scripts.
- Kept `install.mysql.utf8.sql` and `uninstall.mysql.utf8.sql`; these are required install/uninstall schema files, not release-line update migrations.

## 2026-06-22 - 0.1.25 Import view and audience help

- Clarified `jform[audience]` in English and Russian as the target audience of the site/store, with examples for retail, wholesale, service, education, residents/applicants, and business representatives.
- Moved `raw_json_override` and `raw_json` out of Profile into a separate singleton Import view with its own form, controller, model, view, template, toolbar, menu entry, and info block.
- Nested the `Import` admin menu item under `llms.json` before `Intents` and `Pages` through the component manifest and installer menu repair script.
- Removed raw JSON write fields from REST ProfileController and ProfileModel validation while keeping generation support through the Import model.
- Extended the public llms.json AI-agent schema with `import_fields`, import workflow notes, and explicit behavior for schema mismatches.
- Built and browser-installed `pkg_wtllms_0.1.25.zip` on `joomla.local`.

## Package Conversion
- Converted the extension delivery from a single system plugin ZIP to Joomla package `pkg_wtllms`.
- Package contains:
  - administrator component `com_wtllms`;
  - renamed system plugin `plg_system_wtmdsitealternateversion`.
- Added package build script `scripts/build-package.ps1` that builds child archives and then the installable package.

## Component Added
- Added `com_wtllms` administrator component with a single edit screen.
- `llms.txt` is a standalone raw Markdown textarea intended for copy-paste from AI chat output.
- The `llms.txt` fieldset now shows a passive file-status alert comparing the root `JPATH_ROOT/llms.txt` file to the saved database version.
- `llms.json` is a one-page manual form:
  - raw JSON header;
  - repeatable sections with `title`, `intent`;
  - nested repeatable links using menu item or custom URL;
  - raw JSON footer.
- Generate action writes `JPATH_ROOT/llms.txt` and `JPATH_ROOT/llms.json`.
- `llms-full.txt` is intentionally out of MVP scope.

## Joomla Versioning
- Added Joomla content history support through `VersionableModelTrait`, `VersionableTableInterface`, component params, and `#__content_types` registration.
- Browser/runtime evidence on Joomla 6.1.0 shows history rows for:
  - `current version browser test`;
  - `changed version browser test`.

## Plugin Rename
- Renamed plugin element from `mdsitealternateversion` to `wtmdsitealternateversion`.
- Updated namespace, class name, manifest, language keys, cache group, service provider, and package child metadata.

## Runtime Fixes From Stand Assurance
- Removed Joomla 5-era `setRegistry()` call from component service provider; Joomla 6.1 `MVCComponent` does not provide it.
- Changed `DocumentTable::$typeAlias` to untyped public property to match Joomla `Table`.
- Prevented empty generated readonly fields from being saved as invalid MySQL datetime values.
- Translated fieldset legends in the component edit template with `Text::_()`.
- Changed custom link field from `url` to `text` so relative URLs such as `/services` are accepted.

## Build Fixes
- Package child archives now use `.zip` filenames because Joomla `PackageAdapter` calls `InstallerHelper::unpack()` for non-directory child files.
- Package config excludes generated `packages/install_*` and legacy extensionless child archives.
- Build script uses unique output directories to avoid Windows file-lock collisions.

## 0.1.1 Release Update
- Added root-file drift detection for `llms.txt` with `missing`, `different`, `in_sync`, and `unreadable` states.
- Bumped package, component, plugin and build config versions to `0.1.1`.
- Persisted the project rule that release naming follows semver-compatible V.R.M (`MAJOR.MINOR.PATCH`).

## 0.1.2 Release Update
- Bumped package, component, plugin, build configs, and build script to `0.1.2`.
- Changed `pkg_wtllms` package manifest from child archive entries under `packages/` to flat child extension directories:
  - `com_wtllms/`;
  - `plg_system_wtmdsitealternateversion/`.
- Updated the package build to exclude generated child ZIP staging and produce the flat package archive.
- Verified through local Joomla 6.1 `PackageAdapter` source that directory child entries are a supported install path.
- Browser installer verified `.packages/package-final-75945df0/pkg_wtllms_0.1.2.zip` on Joomla 6.1.0.

## 0.1.3 Release Update
- Removed `alias`, `state`, and `language` from the `com_wtllms` singleton document edit form in source and package copies.
- Kept compatible internal defaults in `DocumentModel::save()`:
  - alias is generated from title when missing;
  - state defaults to published (`1`);
  - language defaults to all languages (`*`).
- Bumped package, component, plugin, build configs, and build script to `0.1.3`.
- Browser installer verified `.packages/package-final-f8d2cbb6/pkg_wtllms_0.1.3.zip` on Joomla 6.1.0.

## 0.1.4 Release Update
- Added separate administrator views and templates:
  - `view=llmstxt`;
  - `view=llmsfull`;
  - `view=llmsjson`.
- Added component administrator menu links for all three views and postflight normalization for existing menu rows.
- Added `llms_full_txt` storage and SQL update `0.1.4.sql`.
- Added generation of `/llms-full.txt`.
- Removed owner-facing `title` field from the edit form; title remains an internal compatibility default.
- Changed edit layout to a wide main content column plus right metadata/generation column.
- Removed the `Save & Close` toolbar button.
- Fixed the package component manifest to use `files folder="admin"` for the flat package layout.
- Bumped package, component, plugin, build configs, and build script to `0.1.4`.
- Browser installer verified `.packages/package-final-bb97450c/pkg_wtllms_0.1.4.zip` on Joomla 6.1.0.

## 0.1.5 Release Update
- Added a `Просмотреть` toolbar link to the shared document edit view.
- The preview link opens the matching frontend root file in a new tab:
  - `view=llmstxt` -> `/llms.txt`;
  - `view=llmsfull` -> `/llms-full.txt`;
  - `view=llmsjson` -> `/llms.json`.
- Implemented the link with Joomla core `Toolbar::linkButton()` and `target="_blank"` / `rel="noopener noreferrer"`.
- Bumped package, component, plugin, build configs, and build script to `0.1.5`.
- Browser installer verified `.packages/package-final-e8a0f7f3/pkg_wtllms_0.1.5.zip` on Joomla 6.1.0.

## 2026-06-17 Main Field Parent Stack
- Added `parentclass="stack"` to the top-level fields rendered in the main edit column:
  - `llms_txt`;
  - `llms_full_txt`;
  - `json_header`;
  - `json_sections`;
  - `json_footer`.
- Applied the same form XML change to the source component form and both package payload form copies.
- No package rebuild or browser reinstall was performed in this narrow implementation pass.

## 0.1.6 Parent Stack Delivery
- Rebuilt the `parentclass="stack"` form XML change as `pkg_wtllms 0.1.6`.
- Browser-installed `.packages/package-final-33c3ecb9/pkg_wtllms_0.1.6.zip` on Joomla 6.1.0 fallback stand.
- Verified installed component/plugin/package versions are `0.1.6`.
- Verified installed form XML and administrator DOM rendering for the stacked main edit-zone fields.

## 0.1.7 Toolbar, Menu, And Generation UI
- Removed the `Cancel` toolbar action from WT LLMs edit views.
- Restored Joomla admin menu visibility by removing the `hidemainmenu` flag.
- Hid the RegularLabs cache-cleaner toolbar button inside the component toolbar.
- Removed `Last Generation Result` from the form UI while keeping stored/runtime generation result handling intact.
- Rebuilt and browser-installed `.packages/package-final-fb3c392b/pkg_wtllms_0.1.7.zip` on Joomla 6.1.0 fallback stand.

## 0.1.8 llms.json Subform Fieldsets
- Changed `json_sections` to Joomla core `groupByFieldset` repeatable-table layout.
- Grouped section `title` and `intent` into the `Section` fieldset.
- Grouped the nested `links` subform into the `Links` fieldset.
- Changed nested `links` to Joomla core `groupByFieldset` repeatable-table layout.
- Grouped link source type plus `menu_item_id` / `custom_url` `showon` fields into `Link Target`.
- Moved `title_override` into `Link Title`.
- Added fieldset language strings to source and package payload language files.
- Bumped package, component, plugin, build configs, and build script to `0.1.8`.
- Strengthened the RegularLabs cache-cleaner toolbar hiding selector after browser verification of the first `0.1.8` archive exposed the retained-toolbar regression.
- Rebuilt and browser-installed `.packages/package-final-cdbbb7d8/pkg_wtllms_0.1.8.zip` on Joomla 6.1.0 fallback stand.

## 0.1.9 Structured llms.json, API, And Owner Corrections
- Added structured `llms.json` administration for profile, intents, and canonical pages.
- Added REST webservices for schema, generated JSON preview, profile, intents, and pages.
- Added component logging for generation and REST write/delete operations.
- Applied owner UI corrections through the `0.1.9` cycle: nested admin menu under `llms.json`, hidden profile site/language fields with model defaults, profile placeholder defaults, Schema.org / Same As showon ordering, list-view Joomla `main-card` wrappers, plain Offices repeatable subform, Contacts Page menu/manual URL mode, and Russian fallback hint.
- Browser and REST Basic Auth assurance passed on 2026-06-22. Open release risk: REST bodies are valid JSON, but Basic Auth responses still use `Content-Type: text/html; charset=UTF-8`.

## 0.1.9 Edit Form Main-card Layout Correction
- Removed `.main-card` wrappers from edit-form templates so Joomla `fieldset.options-form` blocks are not visually nested too deeply.
- Affected edit views: `profile`, `intent`, `page`, and shared document edit layout for `llmstxt`, `llmsfull`, and `llmsjson`.
- Retained `.main-card` on list views only: `intents` and `pages` still wrap their table views in Joomla main-card.
- Rebuilt and browser-installed `.packages/package-final-3bc2d8e1/pkg_wtllms_0.1.9.zip` on Joomla 6.1.0; installed DOM confirms edit views have `0` `.main-card` wrappers and list views still have table-in-main-card.

## 0.1.10 Link Source Switchers
- Replaced the old link-source selector with a consistent `Use Menu Item` Joomla radio switcher everywhere a link is entered:
  document `llms.json` links, profile contacts link, and canonical pages.
- Menu mode uses Joomla `menuitem` fields and resolves the selected site menu item through `Factory::getApplication()->getMenu('site')->getItem()`.
- Manual mode stores a text URL so relative paths such as `/services` are accepted; generated JSON converts relative URLs to absolute URLs with `Uri::root()`.
- Removed legacy `source_type` handling and old schema compatibility branches because there have been no releases requiring migration support.
- Replaced raw file writes in document generation with `Joomla\Filesystem\File::write()` after checking local Joomla 6.1 source.
- Added canonical-page schema columns `use_menu_item` and `menu_item_id`, SQL update `0.1.10.sql`, installer schema normalization, table validation, model casts, list display, API read/write fields, and REST validation.
- Added the project rule that local Joomla knowledge and local Joomla source are the first source of truth for Joomla API decisions.
- Bumped package, component, system plugin, webservices plugin, build configs, and build script to semver patch version `0.1.10`.
- Rebuilt and browser-installed `.packages/package-final-4a1c94f7/pkg_wtllms_0.1.10.zip`; SHA256 `FF00D25042DCF7B05D100E783B535FE8B5CE84C73E2C0A7A253E9B173EDBD354`.

## 0.1.11 Language Constants And Plugininfo
- Added Russian language files for the administrator component, package, system plugin, and webservices plugin.
- Added missing English language keys for form hints, runtime errors, REST errors, and component log messages.
- Replaced direct form hints and runtime user-facing/log messages with Joomla language constants.
- Added `PlugininfoField` to both plugins from the global Joomla template, preserving the template logo and markup as requested.
- Added `PLG_WTMDSITEALTERNATEVERSION_DESC` and `PLG_WTLLMS_DESC` in English and Russian so the global `PlugininfoField` can render plugin descriptions.
- Removed visible WebTolk metadata from manifests/build configs and removed domain-specific monument examples; the only remaining WebTolk URL is inside the copied `PlugininfoField` template.
- Bumped package, component, system plugin, webservices plugin, build configs, and build script to semver patch version `0.1.11`.
- Built `.packages/package-final-030380a8/pkg_wtllms_0.1.11.zip`; SHA256 `69D85B5BBE4E9EBCF54DF47E67F43BE4ED9D416E117C3BCA72124126912F5F67`.

## 0.1.27 Public URLs And URL Normalization
- Added a shared administrator-side `PublicUrlService` so generated file links, menu item links, and internal/manual site URLs resolve to public URLs through Joomla routing.
- Changed document generation to return public URLs instead of server filesystem paths in both the administrator workflow and REST `document/generate`.
- Removed `last_generation_result` from the active document contract and new-install schema; unreleased dead helper methods were deleted.
- Rebuilt and browser-installed `pkg_wtllms 0.1.27`; runtime verification passed for admin generation, REST document routes, and canonical-page router output.

## 2026-06-23 llms-full Temporary Stub
- Converted the `llmsfull` administrator screen into a placeholder view instead of the old manual textarea workflow.
- Disabled direct save/generate actions from the `llmsfull` view and redirected manual task hits with a warning.
- Replaced the current `llms-full.txt` builder with a temporary technical stub and stopped REST/manual writes to `llms_full_txt`.
- Static verification, package rebuild, browser install, and placeholder-view runtime verification passed on `joomla.local`.

## 2026-06-28 Duplicate `forms/forms` Cleanup
- Removed the stale duplicate `com_wtllms/admin/forms/forms/document.xml` left from the old wrapper/package-copy layout.
- Removed the obsolete `com_wtllms/admin/forms/forms/` exclude from `.webtolk/build/package.config.json`.
- Static verification confirmed that the active source/package path now relies only on `com_wtllms/admin/forms/document.xml`.

## 2026-06-28 Main Dashboard View
- Added a new administrator `view=main` as the default WT LLMs entry screen and made it the first submenu item before `Profile`.
- Used the JL Sitemap control-panel idea as UI reference, but implemented a WT LLMs-specific dashboard with one large `Generate Files` action and two file cards for `llms.txt` and `llms.json`.
- Added a dedicated `MainController` generation action for the dashboard and reused the existing document generation pipeline instead of adding parallel generation logic.
- Added dashboard file metadata in `DocumentModel` so each file card can show generation date and file size directly from the current root files.
- Rebuilt `.packages/pkg_wtllms_0.1.27.zip`, installed it on `joomla.local`, and verified the installed menu tree now starts with `Main`, then `Profile`, while the nested `llms.json` order remains `Intents`, `Pages`, `Import`.

## 2026-06-28 Main Dashboard Layout Refinement
- Refined the dashboard layout so the `Generate Files` action is now a narrow full-width first row instead of a tall left-side card.
- Changed the second row to three equal `col-12 col-md` file cards.
- Removed card corner rounding.
- Added a non-clickable `llms-full.txt` placeholder card that says it will be implemented in future versions instead of showing file metadata.

## 2026-06-28 Main Dashboard Generate Button Joomla Styling
- Removed the custom green gradient from the top generate action.
- Switched the action to Joomla-style `btn-success`.
- Removed the card-style hover transform/shadow from the generate action so it behaves like a normal admin button row.

## 2026-06-28 Main Dashboard Custom CSS Removal
- Removed the remaining inline/custom CSS from the `view=main` dashboard.
- Dropped `HtmlView` inline-style injection and the private dashboard CSS helper.
- Rewrote the dashboard template to rely on Joomla/Bootstrap utility classes only.
- Kept the same dashboard structure and `btn-success` action while normalizing the surface to Joomla-style admin markup.
- Rebuilt `.packages/pkg_wtllms_0.1.27.zip` with SHA256 `45EE940D684242728F23E98D2CFF5396ACCA8381E943077A659B46E95813C196` and reinstalled it on `joomla.local`.

## 2026-06-28 Main Dashboard Placeholder Opacity Follow-up
- Removed `bg-light` from the non-clickable `llms-full.txt` placeholder card so it does not invert in dark theme.
- Kept the placeholder on the same base `card` surface as the other tiles and lowered it with `opacity-50`.
- Rebuilt `.packages/pkg_wtllms_0.1.27.zip` with SHA256 `A349254363710F8C6AAF93874B9EDCA04942E814A1B7E31D5DA8447982522F7B` and reinstalled it on `joomla.local`.

## 2026-06-28 Main Dashboard btn-success Text Follow-up
- Removed the inner `h4` and `.small` text classes from the top `Generate Files` button in `view=main`.
- Left the button itself as standard Joomla `btn-success` and let the label/subtitle inherit its default text styling.
- Rebuilt `.packages/pkg_wtllms_0.1.27.zip` with SHA256 `162322B0B2423C6962DC19E1ED2605A3386B0CBF0AADAA3C0A66E19F8DA77FB8` and reinstalled it on `joomla.local`.

## 2026-06-28 Toolbar Generate Cleanup
- Removed the shared `document.generate` toolbar action from component edit views.
- `Generate Files` now remains only in `view=main` as the dashboard action `main.generate`.
- Removed the no-longer-used `allowGenerate` flags from the shared edit-view layer.
- Rebuilt `.packages/pkg_wtllms_0.1.27.zip` with SHA256 `0FE9CF1F64CD4A1B23FA78BA83DF613BBE7A46A9848F767EF035FF119DC3717D` and reinstalled it on `joomla.local`.

## 2026-07-09 Package Installer Script Release Bump
- Copied the package-level installer scaffold from the global Joomla file-template catalog `joomla-branded-extension-classes`, template id `installer-script`, into root `script.php`.
- Recorded the required manual substitutions for this template use: `joomla_element=pkg_wtllms`, language prefix `PKG_WTLLMS`, compatibility floor `Joomla 5.0.0` and `PHP 8.1.0`, WT LLMs-specific post-install copy, and explicit removal of the donor `enablePlugin()` behavior.
- Added package manifest `<scriptfile>script.php</scriptfile>` and expanded `language/*/pkg_wtllms.sys.ini` with the installer-script message keys used by the new package-level installer.
- Because this changes installable package behavior beyond metadata, bumped package/component/plugin/build metadata from `1.0.0` to `1.0.0` before rebuilding the release ZIP.
- Rebuilt `.packages/pkg_wtllms_1.0.0.zip` with SHA256 `3F9EB3DE9384B05FA46723653DCFC1B910B6B5B14BC3C144F3588A6231DAC377`, size `110174` bytes, and `92` archive entries.

## 2026-07-09 Post-Install Copy Clarification
- Rewrote the package installer post-install text to explain what WT LLMs does in practical terms instead of generic release copy.
- Added concise product messaging about structured site data, generated public AI files, the protected REST API surface, and the public AI-agent schema endpoint `/api/index.php/v1/wtllms/llms.json/schema`.
- Kept the change text-only inside `language/*/pkg_wtllms.sys.ini`; installer runtime logic and package versioning were not changed in this slice.

## 2026-07-09 Documentation Screenshot Capture
- Added a reproducible local screenshot-capture helper under `.webtolk/tmp` to document the public `1.0.0` admin UI in Russian and English.
- Captured the WT LLMs component dashboard, profile, and canonical pages views at `1920x1080` / `16:9` on `joomla.local`.
- Captured the `Web Services - WT LLMs` plugin edit screen on the same stand; the plugin page fits into a single viewport, while `profile` and `pages` required top/bottom pairs.
- Saved the canonical documentation set in `.webtolk/artifacts/assurance/screenshots/2026-07-09-public-release/` and indexed it with a local `README.md` plus JSON capture metadata.
- DevTools-first browser navigation remained in use for the live Joomla verification path; direct Playwright screenshot capture timed out repeatedly, so image capture fell back to a local Node + Chrome CDP helper and that fallback is logged here.

## 2026-07-09 Public Release Publication Metadata
- Created public SW JProjects release metadata for WT LLMs on `web-tolk.ru`: project `118` plus version `586` with bilingual SEO text, screenshots, changelog entries, update server wiring, and free-download settings.
- Embedded the published SW JProjects update server and changelog URLs into `pkg_wtllms.xml` and rebuilt the stable `1.0.0` package.
- Verified the rebuilt ZIP now contains `<updateservers>` plus `<changelogurl>` and that the published XML feeds return HTTP `200`.


## Checkpoint 2026-07-10T08:36:37+04:00 - llms-full stub cleanup

Removed the temporary `llms-full.txt` placeholder from source, new-install SQL, admin UI, generated file list, public discovery links, API schema hints, and installed `joomla.local` DB/filesystem tails.

Behavioural effect: generation now reports and writes active `llms.txt` and `llms.json` only; updates drop `llms_full_txt` and old JSON-tail columns from `#__wtllms_documents` when present; installed content history and admin menu tails were cleaned on `joomla.local` after backups.

Compatibility note: `DocumentModel` was intentionally kept. Its name is now semantically broad, but it is not dead code.

Known limits: package rebuild and browser install/update smoke remain pending.

## 2026-07-10 final cleanup checkpoint

- Removed the old `Document` MVC surface from active source and package: `DocumentModel`, `DocumentTable`, `DocumentController`, `View/Document`, `DocumentEditView`, `document.xml`, and `_document_edit.php` are replaced by the `llmstxt` MVC naming and shared `AiFileEditView` partial.
- Added `GenerationService` as the single file-generation service used by `MainController`; generation is no longer embedded in the singleton model.
- Removed `llms_full_txt` / `llmsfull` from source, package, installed payload, discovery links, form, model, SQL, and dashboard output.
- Renamed storage from `#__wtllms_documents` to `#__wtllms_llmstxt`; install SQL now contains only fields required by the accepted admin form plus Joomla/history system fields: `id`, `asset_id`, `title`, `llms_txt`, `last_generated_at`, `created`, `created_by`, `modified`, `modified_by`, `checked_out`, `checked_out_time`.
- Removed SQL operations from component installer script; current SQL operations live in SQL files only. Added install-only SQL to the webservices plugin to enable REST routes without reintroducing PHP installer SQL.
- Rebuilt package `.packages/pkg_wtllms_1.0.0.zip`, SHA256 `3E2444270A4ACFBD9ADE2CD919C65C279F080D9A1F26B4B1E45BF3308CF807EE`.

## 2026-07-10T14:40:09+04:00 - singleton default layout cleanup

- Verified against local Joomla 6.1 docs and core BaseController / HtmlView: Joomla MVC reads view and layout from input, creates the requested view, and does not classify views as list or edit views.
- Removed the DisplayController::display() magic that inferred layout=edit and singleton IDs from view names.
- Converted singleton admin forms (llmstxt, llmsjson, profile, import) to default.php layouts and removed layout=edit from their menu links, preset links, form actions, and redirects.
- Renamed the shared file form view from AiFileEditView to FileEditView, removed the temporary llmsTxtFileStatus alias, removed inline CSS, and kept status rendering in the shared layout.
- Synced the changed files to the installed joomla.local component copy after permission-approved file writes.

## 2026-07-10T14:45:05+04:00 - remove shared file edit view

- Removed com_wtllms/admin/src/View/FileEditView.php; the shared view inheritance layer was a leftover abstraction from the old DocumentEditView cleanup and hid screen-specific behavior.
- Llmstxt\HtmlView now explicitly loads LlmstxtModel, exposes its own form/status fields, and owns its toolbar actions including apply/save/generate/history.
- Llmsjson\HtmlView now explicitly loads the same model state needed by the shared layout but owns its toolbar separately; it no longer exposes llmstxt.apply/save buttons from a shared base class.
- Kept _ai_file_edit.php as a rendering partial only. Shared business behavior remains in LlmstxtModel / GenerationService, not in view inheritance.

## 2026-07-10T14:55:09+04:00 - remove shared ai file edit partial

- Removed com_wtllms/admin/tmpl/_ai_file_edit.php; it was a leftover shared partial with unclear AI/file-edit naming and hid the actual screen markup.
- llmstxt/default.php now owns its form markup, llms.txt view info, root-file status alert, token, and fieldset rendering explicitly.
- llmsjson/default.php now owns its view info markup directly and no longer renders an empty form.
- Llmsjson\HtmlView was simplified to toolbar rendering only; it no longer loads the llmstxt form/status just to satisfy the removed partial contract.
- LlmstxtModel::getRootTextFileStatus() now returns database_bytes and file_bytes, matching the explicit llmstxt status template.

## 2026-07-10T15:04:36+04:00 - package rebuild after MVC cleanup

Rebuilt the current pkg_wtllms 1.0.0 package after the final MVC/layout cleanup.

- Output: .packages/pkg_wtllms_1.0.0.zip.
- SHA256: 3AFC96BA8E0BD78AE45C1E3B2E4B60A0F2221F64FF41709727ECAB63B4142956.
- Size: 108469 bytes.

## 2026-07-10T15:26:38+04:00 - administrator menu nesting restore

- Fixed plg_system_wtllmsadminmenu so admin menu nesting is based on parsed option:view keys instead of exact raw links.
- This restores Intents, Canonical Pages, and Import under llms.json even when singleton links include id=1.
- Synced the fixed plugin file to installed joomla.local; installed extension wtllmsadminmenu is enabled.
- Rebuilt .packages/pkg_wtllms_1.0.0.zip, SHA256 3AFC96BA8E0BD78AE45C1E3B2E4B60A0F2221F64FF41709727ECAB63B4142956, size 108469 bytes.

## 2026-07-10T15:40:00+04:00 - flow immersion status checkpoint

- Reloaded project-local `.webtolk` config, rules, orchestration artifacts, logs, cursor, and artifact index.
- Reloaded Joomla platform knowledge from `E:/.agents/platforms/joomla/platform.json` plus required local Joomla toolkit docs before reporting state.
- Current HEAD is `90171a7 Restore WT LLMs admin menu nesting`.
- Current working tree has one uncommitted code change in `com_wtllms/admin/src/Service/GenerationService.php`: generation now passes a shared `PublicUrlService` and logger into `TxtBuilderService` / `JsonBuilderService`.
- Current package is `.packages/pkg_wtllms_1.0.0.zip`, SHA256 `3AFC96BA8E0BD78AE45C1E3B2E4B60A0F2221F64FF41709727ECAB63B4142956`, size `108469` bytes.
## 2026-07-10T18:55:00+04:00 - local stand save/generate regression recovery

- Fixed local administrator save regressions found after the singleton/layout cleanup.
- Added explicit singleton `jform[id]=1` hidden fields to `llmstxt`, `profile`, and `import` default layouts so Joomla form controllers keep saving the intended singleton row.
- Replaced stale `ComponentLogService::log()` calls with the actual `info()` API in `LlmstxtModel` and `GenerationService`.
- Replaced stale `PublicUrlService::getAiFileUrls()` with `buildGeneratedFilesUrls()` in `GenerationService`.
- Updated `MainController::generate()` to validate CSRF from the real request method: POST for the dashboard form and GET for existing toolbar links.
- Restored the schema contract for import settings by adding `raw_json_override` and `raw_json` to component install SQL and update SQL `1.0.0.sql`; applied the same ALTER to the local `joomla.local` DB.
- Synced changed runtime files into the installed `E:\OSPanel\home\joomla.local\public\administrator\components\com_wtllms` component copy for live smoke testing.

## 2026-07-10T19:55:51+04:00 - package/runtime assurance closure
- Rebuilt the current source as `.packages/pkg_wtllms_1.0.0.zip` SHA256 `1885C0540919227632F64308F074ADE6F3DAB0804A5BB90C8293E5E751929E96`, size `109344` bytes.
- Confirmed package and component installer scripts remain SQL-free; all schema operations for this release live in SQL files.
- Confirmed browser install, update, uninstall, and final reinstall pass on `joomla.local`.
- Confirmed administrator CRUD and REST CRUD for current active views/routes, including singleton `profile`, `llmstxt`, `import`, and list CRUD for `intents` and `pages`.
- Confirmed active file generation writes `/llms.txt` and `/llms.json` only; `/llms-full.txt` remains absent.
- Confirmed Markdown alternate generation still works when the system plugin is temporarily enabled and the plugin is restored to disabled afterwards.

## 2026-07-11T11:24:00+04:00 - DebugErrorAwareTrait namespace move

Moved `DebugErrorAwareTrait` out of the `Model` namespace into a dedicated `Trait` namespace and added explicit imports to every model that uses it. Behavior is unchanged; this is a source organization and namespace correction.

## 2026-07-11T11:34:00+04:00 - PSR-12 boolean type aliases
- Replaced PHPDoc type alias boolean with bool in code files found by rg.
- Left SchemaDescriptorService string schema values integer boolean unchanged because they are public data descriptors, not PHPDoc/PHP types.

## 2026-07-11T11:47:00+04:00 - package rebuild
- Rebuilt .packages/pkg_wtllms_1.0.0.zip with SHA256 ED6147775029730EA2350B5A5B4714182687A94ECEDB120B0D38BDE423982760, size 119686 bytes.
- Archive guard passed: contains com_wtllms/admin/src/Trait/DebugErrorAwareTrait.php; old model trait path is absent.

## 2026-07-11T15:27:49+04:00 - system plugin installer scripts

Added install-only auto-enable installer scripts to both system plugins:

- `plg_system_wtmdsitealternateversion` now enables itself from its own plugin `install()` hook.
- `plg_system_wtllmsadminmenu` now enables itself from its own plugin `install()` hook.
- Both plugin `update()` hooks intentionally do not change enabled state, preserving administrator-disabled plugins during package updates.
- The package-level installer remains free of this system-plugin enable logic.

## 2026-07-11T16:14:40+04:00 - JED Checker cleanup and package manifest compliance

- Checked the local official Joomla Manual package-installation page; child package entries do not use method="upgrade", so pkg_wtllms.xml now keeps method="upgrade" only on the root <extension> element.
- Added WebTolk standard manifest email and site metadata to the package, component, system-plugin, and webservices-plugin manifests.
- Added JED-detectable GPL headers to the PHP files previously reported without GPL license headers.
- Added missing WT LLMs language constants and normalized language INI EOL to LF.
- Replaced direct core language fallback keys in the Markdown breadcrumb home label with plugin-owned EN/RU keys.
- Kept the remaining JAMSS item as a documented false positive on the explicit API ACL check.
- Rebuilt .packages/pkg_wtllms_1.0.0.zip SHA256 598EC58E92CD22598829E7F91D55F567F076239886E06E53445E3C95D5ED3761, size 126250 bytes.

## 2026-07-11T16:25:02+04:00 - malformed DocBlock text cleanup

- Fixed malformed generated DocBlock text in plg_system_wtmdsitealternateversion/src/Extension/WtMdSiteAlternateVersion.php:
  - The c a c h e  g r o u p value. -> Cache group used for generated Markdown responses.
  - The p r o t e c t e d  a t t r i b u t e value. -> DOM attribute used to mark nodes protected from cleanup.
- Search guard for spaced-letter DocBlock artifacts returned no matches across active package PHP payload.
- php -l plg_system_wtmdsitealternateversion/src/Extension/WtMdSiteAlternateVersion.php passed.
- PhpStorm errors-only inspection for the changed file passed.

## 2026-07-11 - REST generate endpoint add-back

- Added protected POST /api/index.php/v1/wtllms/generate as an owner-requested REST method for root AI-file generation.
- The endpoint calls the same administrator GenerationService as dashboard generation and returns public file URLs plus current llmstxt file metadata.
- Updated the public llms.json schema workflow and README to document the new generate endpoint and corrected the schema URL to /llmsjson/schema.

## 2026-07-11 - REST schema field parity and toolbar options

- Added missing public schema descriptors for the existing REST payload fields profile.language, profile.site, intent.ordering, and page.ordering.
- Restored the standard Joomla component Options toolbar button in all active WT LLMs administrator views, guarded by core.admin on com_wtllms.
- Rebuilt .packages/pkg_wtllms_1.0.0.zip with SHA256 598EC58E92CD22598829E7F91D55F567F076239886E06E53445E3C95D5ED3761, size 126250 bytes.

### Follow-up 2026-07-11T18:11:06+04:00

- Added authentication to the public AI-agent schema: Joomla user API token via X-Joomla-Token, credentials supplied separately, and required permissions core.manage, core.create, core.edit, wtllms.generate.
- Refined llmstxt_fields.llms_txt.guidance to avoid mechanically dumping all structured Intents and Canonical Pages data; agents should write a concise human-readable summary and curated important canonical links.
- Rebuilt and installed .packages/pkg_wtllms_1.0.0.zip on joomla.local; public schema verification passed.

## 2026-07-11T18:58:00+04:00 - Dashboard AI-agent prompt

Added a localized collapsible AI-agent setup prompt to the WT LLMs dashboard. Prompt bodies are installed under media/com_wtllms/prompts as .txt files with Markdown syntax because the shared packager excludes *.md. The dashboard replaces site-derived shortcodes and keeps {{OWNER_INSTRUCTIONS}} visible with a localized hint.

## 2026-07-11T21:40:28+04:00 - Dashboard AI Prompt Details Overflow
Opened AI-agent prompt details no longer expands into a huge page section. The details element is capped at min(70vh, 38rem) and scrolls internally; the pre keeps Markdown text readable with pre-wrap line wrapping.
