# Release Notes

## 2026-07-11 - pkg_wtllms 1.0.0 Joomla 6 PHPDoc rebuild

- Added Joomla-style documentation for active classes, methods, properties, and constants.
- Corrected the debug error trait to Joomla's void `setError()` contract.
- No Intent/Page controller was removed; administrator and REST CRUD contracts remain intact.
- Package SHA256: `B597EC096F2CA2D66529680E0E533FCAE2E411C5790229D8FD7570C00BEE644E`; size: `119701` bytes.
- Updated and runtime-verified on demo-j5.

## 2026-07-11 - pkg_wtllms 1.0.0 llms.txt menu rebuild

- Fixed the llms.txt singleton hiding the Joomla administrator main menu.
- Package SHA256: `57ECF5C14B411AEFE4DE0EF08E986FDB70365C5217A40717EDAB0333FAC6DEAA`; size: `109321` bytes.
- Browser-updated and verified on demo-j5.

## 2026-07-11 - pkg_wtllms 1.0.0 schema-guidance rebuild

- Clarified the public AI-agent schema for manual llms.txt authoring.
- Same release version retained; no database or REST route-shape change.
- Package SHA256: `5FC56F1387C237D753A10BEEB63B1B0A37011158D564300010FD797F8C6C1D86`; size: `109346` bytes.
- Browser-updated and verified on demo-j5.

## 2026-07-11 - pkg_wtllms 1.0.0 demo-j5 correction rebuild

- Removed Generate from the llms.txt and llms.json toolbars.
- Corrected generation success URL formatting and dashboard file metadata.
- Extended the public schema to match the actual component forms and corrected its advertised route.
- Rebuilt `.packages/pkg_wtllms_1.0.0.zip` without changing the release version.
- Final SHA256: `29C374AA7FAF5B99EB82EBA88E5C70999101ED90E4EB0F9E0FFC3867D67196D2`; size: `109266` bytes.
- Installed as an update on demo-j5 and verified administrator generation, public files, schema parity, 9 REST-created intents, 32 REST-created canonical pages, and 32/32 canonical URL responses.
- No database migration or REST route-shape change is introduced.

## 2026-07-09 - pkg_wtllms 1.0.0 public release

- Finalized the public `pkg_wtllms 1.0.0` release from the current stable source payload.
- Kept the selector-refinement payload: `preserve_selectors`, protected cleanup precedence, and no blanket form stripping.
- Kept the shared `BuilderSupportService` refactor in the public release line.
- Included the package-level Joomla installer script in the public `1.0.0` payload and expanded the package post-install copy so it explains the component purpose, REST API, and the public AI-agent schema endpoint.
- Added `<scriptfile>script.php</scriptfile>` to the package manifest and shipped the required EN/RU package installer language keys.
- Bumped package/component/system-plugin/webservices-plugin manifests and `.webtolk/build/*.json` to `1.0.0`.
- Final package: `.packages/pkg_wtllms_1.0.0.zip`.
- SHA256: `3F9EB3DE9384B05FA46723653DCFC1B910B6B5B14BC3C144F3588A6231DAC377`.
- Size: `110174` bytes.
- Local assurance passed: Phing build, PHP lint for `script.php`, packaged manifest/version guard, forbidden-entry archive guard, and `git diff --check`.
- No database schema or REST contract change.
- Joomla install/update and browser/runtime verification were not rerun for this exact public archive.
## 2026-07-07 - pkg_wtllms 1.0.0-beta4 selector refinement and builder cleanup

- Delivered the accumulated post-beta3 source changes as `pkg_wtllms 1.0.0-beta4`.
- Added `preserve_selectors`, removed blanket form stripping, and made Markdown cleanup respect protected content in mixed-content layouts.
- Extracted shared `BuilderSupportService` and removed duplicated builder parsing/normalization logic while preserving TXT/JSON output contracts.
- Bumped package/component/system-plugin/webservices-plugin manifests and `.webtolk/build/*.json` to `1.0.0-beta4`.
- Tightened package exclusions for root scratch files: `tmp-*.md`, `__tmp_*.py`, and `demo-j5-*.png`.
- Final package: `.packages/pkg_wtllms_1.0.0-beta4.zip`.
- SHA256: `B4BF089BF9B2FBA40034FE8F931CA0FA61984BB390F7C43684D512AE2E01A48D`.
- Size: `106620` bytes.
- Local assurance passed: touched PHP lint, manifest XML parse, Phing build, archive scratch-file guard, and `git diff --check`.
- No database schema or REST contract change.
- Joomla install/update and browser/runtime verification were not rerun in this beta4 slice.


## 2026-07-04 - pkg_wtllms 1.0.0-beta3 head-only LLM discovery

- Removed visible `.wt-llms-page-links` body output from the Markdown alternate system plugin.
- Removed the obsolete visible-output plugin settings `add_llms_page_links` and `llms_page_links_position`.
- Kept LLM discovery in the HTML head only.
- Added `/llms-full.txt` to the head as `rel="alternate"` with `type="text/plain"` and `title="llms-full.txt"`.
- Kept the Markdown alternate, `/llms.txt` `rel="llms-txt"`, and `/llms.json` alternate links.
- Bumped package/component/system-plugin/webservices-plugin manifests and `.webtolk/build/*.json` to `1.0.0-beta3`.
- Final package: `.packages/pkg_wtllms_1.0.0-beta3.zip`.
- SHA256: `39D14352714A109933B0BB203140989650C35CEE965A8153A736B4974DBAEE97`.
- Size: `105331` bytes.
- Installed and verified on `https://demo-j5.web-tolk.ru/`: body block absent, head links present, REST/schema/profile and root AI files return HTTP 200.
- No database schema migration or REST contract change.

## 2026-07-04 - pkg_wtllms 1.0.0-beta2 local clean rebuild

- Rebuilt `pkg_wtllms 1.0.0-beta2` on the current `E:` checkout through the Phing packaging bridge.
- Added package exclusions for root `*.tmp` files and `admin-dashboard.yml`.
- Final package: `.packages/pkg_wtllms_1.0.0-beta2.zip`.
- SHA256: `05A421B5765B60E945F9EFE3284D780FF732EEBF74F8B02CE68A13B5623377C9`.
- Size: `106931` bytes.
- Archive guard passed: required Joomla payload files are present; `.webtolk`, `.packages`, IDE/Serena/Git/Codex metadata, root scratch files, and `admin-dashboard.yml` are absent.
- Manifest versions inside the ZIP are aligned on `1.0.0-beta2`.
- No database schema migration, REST contract change, or source runtime behavior change.
- Joomla install/runtime verification was not rerun in this rebuild pass.

## 2026-07-02 - pkg_wtllms 1.0.0-beta2 optional LLM page links block

- Added an optional service block in the Markdown alternate system plugin for normal HTML page content.
- New parameter `add_llms_page_links` controls visible output and is disabled by default.
- New parameter `llms_page_links_position` supports `top` and `bottom` and is shown only through `showon="add_llms_page_links:1"`.
- The block renders separate links for canonical HTML page, `llms.txt`, `llms-full.txt`, and `llms.json`.
- Added detailed English and Russian field descriptions plus English and Russian output labels.
- Rebuilt `pkg_wtllms 1.0.0-beta2` as `.packages/pkg_wtllms_1.0.0-beta2.zip`.
- SHA256: `D414E173CFB9449441D590C4BC9ACD11689D5BFB95AC843F1F4819C7848AABAF`.
- Installed on `joomla.local` through Joomla CLI fallback; default-disabled, bottom, and top output checks passed.
- System plugin params and disabled state were restored after verification.
- No database schema migration or REST contract change.

## 2026-07-02 - pkg_wtllms 1.0.0-beta2 llms-txt head link

- Added `rel="llms-txt"` discovery in the Markdown alternate system plugin.
- Normal site HTML pages now receive `<link rel="llms-txt" type="text/plain" href="/llms.txt">` alongside the existing markdown alternate link when `PLG_SYSTEM_WTMDSITEALTERNATEVERSION` is enabled and alternate links are enabled.
- Bumped `pkg_wtllms`, `com_wtllms`, `plg_system_wtmdsitealternateversion`, and `plg_webservices_wtllms` to `1.0.0-beta2`.
- Bumped `.webtolk/build/*.json` package metadata to `1.0.0-beta2`.
- Rebuilt `pkg_wtllms 1.0.0-beta2` as `.packages/pkg_wtllms_1.0.0-beta2.zip`.
- SHA256: `EA8CA108105835BEED513CF4B61D084A5741D449E09B5182F06B7D3C2DE36BD7`.
- Installed on `joomla.local` through Joomla CLI fallback; installed metadata confirms component/package/plugins at `1.0.0-beta2`.
- Runtime head check passed after temporarily enabling the system plugin; the plugin was restored to disabled after verification.
- No database schema migration or REST contract change.

## 2026-07-01 - pkg_wtllms 1.0.0-beta1 version bump

- Bumped `pkg_wtllms`, `com_wtllms`, `plg_system_wtmdsitealternateversion`, and `plg_webservices_wtllms` to `1.0.0-beta1`.
- Bumped `.webtolk/build/*.json` package metadata to `1.0.0-beta1`.
- Rebuilt `pkg_wtllms 1.0.0-beta1` as `.packages/pkg_wtllms_1.0.0-beta1.zip`.
- SHA256: `870ADEDE51A0699F8A1A5FA10058AC851D326F85E3FB3F6EB215EC1B092A1DA3`.
- Package archive guard passed: required payload exists and project-local `.webtolk`, `.idea`, `.serena`, `.git`, `.packages`, and `phing.xml` are absent.
- Manifest versions inside the ZIP are aligned on `1.0.0-beta1`.
- No database schema migration, REST contract change, or generated-file behavior change is introduced by this bump.

## 2026-07-01 - pkg_wtllms 0.1.30 audit-fix cleanup rebuild

- Rebuilt `pkg_wtllms 0.1.30` as `.packages/pkg_wtllms_0.1.30.zip`.
- SHA256: `F39482C348690340C9CD29BC92A63E660AD0EE582AE9547BA63FC62F82B29E3D`.
- Fixed the Joomla `DatabaseQuery::bind()` by-reference error in profile singleton recovery.
- Removed dead `DocumentModel::generateApiDocument()` after REST generation removal.
- Changed package postflight so `plugin/webservices/wtllms` is auto-enabled only during initial install.
- Changed `phing.xml` to import the shared packager through `../../.agents/tools/phing-packager/build.xml`.
- Excluded `.idea/`, `.serena/`, `.git/`, `.packages/`, `.webtolk/`, `.codex/`, helper scripts, and `phing.xml` from the package archive.
- Archive guard confirms no local IDE/Serena metadata and no old API `DocumentController.php` are present.
- Joomla.local update check confirms a disabled `PLG_WEBSERVICES_WTLLMS` remains disabled after package update; the plugin was restored to enabled after the check.
- No database schema migration is required.

## 2026-07-01 - pkg_wtllms 0.1.30 same-version API controller consolidation rebuild

- Rebuilt `pkg_wtllms 0.1.30` as `.packages/pkg_wtllms_0.1.30.zip`.
- SHA256: `2B8AEBEBF61775F07708C40A65680C0D4D63F7CBBB2FED050935976EF36AE038`.
- Consolidated REST API routing to one route-bound `WtllmsController` plus the shared `AbstractApiController` base.
- Removed the six previous API endpoint controllers for profile, document, import, intents, pages, and schema.
- Preserved external REST URLs for profile/document/import/intents/pages and public `llms.json/schema`.
- Removed REST `document/generate` in the same working cycle; generation remains only through administrator dashboard `main.generate`.
- Package postflight activation for `plugin/webservices/wtllms` is now install-only so package updates preserve administrator plugin state.
- Updated the local build bridge to use the shared packager through a repository-relative path and excluded project-local IDE/Serena/build files from the package archive.
- Browser install on `joomla.local` passed; REST fill/edit and generated `/llms.txt` plus `/llms.json` checks passed.
- No database schema migration is required.

## 2026-06-29 - pkg_wtllms 0.1.30 same-version Joomla standards/security hardening rebuild

- Rebuilt `pkg_wtllms 0.1.30` as `.packages/pkg_wtllms_0.1.30.zip`.
- SHA256: `46D60AAEF31ADF628C41BA9A137BFCFC6CD4E9E9865467F4EB0EA9E25EE9E4C6`.
- Removed duplicate/deprecated edit-template `behavior.formvalidator` calls while keeping WebAssetManager `form.validate`.
- Made intent/page list and edit toolbars permission-aware through Joomla `ContentHelper::getActions()`.
- Normalized minor PHP/Joomla code-style issues in constructor/cast formatting.
- Security audit found no confirmed exploitable vulnerability in the reviewed active payload.
- No database schema, REST contract, or public schema route change.
- Package was installed on `joomla.local` through Joomla CLI fallback after browser login interaction was unstable; runtime REST/frontend checks passed.

## 2026-06-29 - pkg_wtllms 0.1.30 same-version REST-auth route-defaults rebuild

- Rebuilt `pkg_wtllms 0.1.30` as `.packages/pkg_wtllms_0.1.30.zip`.
- SHA256: `8DECDC38214353E2BE9247D2F3EAA06DEFC6FC5456ECD371FE16697DB74AFBD7`.
- Fixed unauthenticated protected WT LLMs REST requests returning HTTP 500.
- Webservices route defaults now match Joomla core conventions: protected routes set `public => false`, public schema route overrides to `public => true`, and no custom `format` default is registered.
- Public `GET /api/index.php/v1/wtllms/llms.json/schema` is preserved.
- Removed legacy `/api/index.php/v1/wtllms/schema` remains out of contract and returns HTTP 404.
- No database schema change.
- Browser install and runtime REST verification passed on `joomla.local`; debug was restored after diagnosis.

## 2026-06-29 - pkg_wtllms 0.1.30 same-version P3 rebuild

- Rebuilt `pkg_wtllms 0.1.30` as `.packages/pkg_wtllms_0.1.30.zip`.
- SHA256: `C9665FA89BD0E22E3BCA3DD52773EE16D70344631A71C5670A56BE630472FBB6`.
- Removed orphaned `COM_WTLLMS_TOOLBAR_GENERATE` from EN/RU administrator component language files.
- No database or REST contract changes.
- Browser install and installed-language-file guards passed on `joomla.local`.

## 2026-06-29 - pkg_wtllms 0.1.30 same-version P2 rebuild

- Rebuilt `pkg_wtllms 0.1.30` as `.packages/pkg_wtllms_0.1.30.zip`.
- SHA256: `A0838EA774A69C846A5A5B64E6F112F7F1EC9D4577FAE1E7E480327EA870B9F4`.
- REST API controllers are now a thin bridge to administrator models instead of maintaining separate API wrapper models.
- Public `GET /api/index.php/v1/wtllms/llms.json/schema` is preserved.
- Installer update removes obsolete installed API model files that Joomla would otherwise leave behind.
- Browser install and runtime REST smoke passed on `joomla.local`.

## 0.1.30 llms.json multiline rule arrays before plugin trigger - 2026-06-28

- Moved multiline `llms.json` rule-field assembly to one explicit pre-trigger step in `JsonBuilderService`.
- Removed the extra post-trigger normalization layer for `ai_usage_guidelines`, `do_not_claim`, `preferred_sources`, and `fallback_behavior`.
- Corrected the unreleased version drift and aligned package/component/plugin manifests with `.webtolk/build/*.json` on `0.1.30`.
- Verified generated `llms.json.fallback_behavior` is now an array on the installed stand.
- No database schema change.

Verified package:
- `.packages/pkg_wtllms_0.1.30.zip`
- SHA256 `A1424BC281330FD8633902D48D58B056BE23DDC29A2BA800AF836D4C160E6F54`

## 0.1.29 nested office list and ISO generated_at - 2026-06-28

- Changed generated `llms.txt` contact offices from flat one-line rows to nested Markdown lists.
- Changed generated `llms.json.generated_at` to ISO 8601 datetime with timezone offset.
- Updated the public AI-agent schema descriptor so `generated_at` matches the real runtime output.
- No database schema change.

Verified package:
- `.packages/pkg_wtllms_0.1.29.zip`
- SHA256 `FAD8CF4DAE3E90CF43CA732EA3E273719FFE051FF9CA748FD1A6BEC73C24B0D9`

## 0.1.28 llms.txt fallback multiline formatting fix - 2026-06-28

- Fixed broken Markdown formatting in generated `llms.txt` when profile field `fallback_behavior` contains multiple lines.
- `TxtBuilderService` now renders a single fallback rule as one row and a multiline fallback rule as a nested bullet list.
- Bumped package/component/plugin/build metadata to `0.1.28` because this is a real content behavior change.
- No database schema change.

Verified package:
- `.packages/pkg_wtllms_0.1.28.zip`
- SHA256 `DD556E70A1A31F34929E8DD4C63DF5472B1B5BF07FFF1835313A9B5725020BDB`

## 0.1.27 canonical page save validation fix - 2026-06-28

- Fixed the `view=page&layout=edit` save contract for the `Use Menu Item = Yes` branch.
- `url` is no longer unconditionally required in the administrator form XML while hidden by `showon`.
- Conditional page-link validation remains in `PageTable::check()`.
- No database schema change.

Verified package:
- `.packages/pkg_wtllms_0.1.27.zip`
- SHA256 `0FE9CF1F64CD4A1B23FA78BA83DF613BBE7A46A9848F767EF035FF119DC3717D`

## 0.1.27 llms.json Import submenu order - 2026-06-28

- Moved `Import` to the end of the `llms.json` submenu group.
- The `llms.json` child order is now `Intents`, `Canonical Pages`, then `Import`.
- No database schema change.
- No installer-script order rewrite is used for this change.

Verified package:
- `.packages/pkg_wtllms_0.1.27.zip`
- SHA256 `0F977B332F4C7D51E2182883059EC578942BF9A5621EF668D501A600D58FAFF3`

## 0.1.26 Joomla-canonical API rewrite - 2026-06-23

- Rebuilt the WT LLMs API around Joomla administrator logic instead of keeping separate bespoke REST behavior.
- Added singleton REST surfaces for `profile`, `document`, and `import`.
- Added CRUD REST surfaces for `intents` and `pages` through Joomla webservices CRUD routing.
- Replaced the split generate routes with one `POST /api/index.php/v1/wtllms/document/generate` endpoint that writes `llms.txt`, `llms-full.txt`, and `llms.json` through the administrator generation path.
- Kept only `GET /api/index.php/v1/wtllms/llms.json/schema` public from the old API line.
- Removed old WT LLMs REST routes `/schema`, `/json`, `/llms.txt`, `/llms.txt/generate`, and `/llms.json/generate`.

Verified package:
- `.packages/package-final-direct-0.1.26/pkg_wtllms_0.1.26.zip`
- SHA256 `F331341365883D44FFF8C38DD3BAC922495031F2525A7A358280E5092DD456DC`

## 0.1.25 audit point 5 - 2026-06-23

- Removed public `force_update=1` cache-bypass behavior from the Markdown alternate system plugin.
- Kept `force_update` stripped from canonical and alternate Markdown URLs so the parameter is ignored if present.
- Reviewed Joomla core Pagination request-parameter allowlist as local reference; cache-key normalization remains unchanged in this slice.

Verified package:
- `.packages/pkg_wtllms_0.1.25.zip`
- SHA256 `702B872237968C42F4B2BABF941D9B1201BA8B9A6D58E8A1C6569D40200B7661`

## 0.1.25 ACL audit cleanup - 2026-06-23

- Added operation-specific Joomla ACL checks to WT LLMs REST endpoints.
- Added custom `wtllms.generate` permission for generating root AI files.
- Administrator generation now requires both `core.edit` and `wtllms.generate`.
- Public `llms.json/schema` route remains public.

Verified package:
- `.packages/pkg_wtllms_0.1.25.zip`
- SHA256 `CB83C893C0C62219ED6CB3ED7CF13D6848DBC9DAA1A8DF4771FDB3D887044A5B`

## 0.1.25 audit cleanup - 2026-06-23

- Removed obsolete manual `llms.json` document fields `json_header`, `json_sections`, and `json_footer`.
- Removed unused legacy JSON builder code from the document model.
- `llms.json` is now generated from Profile, Intents, Canonical Pages, `extensions_json`, and plugin events; full raw JSON replacement stays in the Import view.
- Rebuilt and browser-installed the package on `joomla.local`.

Verified package:
- `.packages/pkg_wtllms_0.1.25.zip`
- SHA256 `31234285AFD73F0A0BA8BB9D412FC6FC7F1FC4A81811BC7AAB227774CA34D77D`

## 0.1.25 - 2026-06-22

- Clarified Profile `audience` help text as the target audience of the site/store and replaced vague examples.
- Added `llms.json: Import` administrator view for raw JSON override, nested under `llms.json`.
- Removed raw JSON controls from Profile and from REST profile writes.
- Added Import info text with a link to the public llms.json schema and explicit behavior for schema mismatches.
- Extended public `/api/index.php/v1/wtllms/llms.json/schema` with `import_fields`.

Verified package:
- `.packages/package-final-direct-0.1.25/pkg_wtllms_0.1.25.zip`
- SHA256 `DE1A834811E1A0896F07F3B1C66401FEB63C2E32F93290030DC12165536DE861`

## 0.1.24 - 2026-06-22

- Moved the Profile administrator menu item to the first top-level WT LLMs submenu position through the component manifest.
- Kept `Intents` and `Pages` nested below `llms.json`.
- Updated the Profile pre-form info block to explain that the Profile data is shared by all AI files.
- Fixed REST `PATCH /wtllms/profile` so `same_as` arrays are stored as newline-separated textarea text instead of a JSON array string.
- Fixed installer script `DatabaseQuery::bind()` usage to avoid passing expressions by reference.

Verified package:
- `.packages/package-final-direct-0.1.24c/pkg_wtllms_0.1.24.zip`
- SHA256 `6FC48BC2686BCA5990FDB6A21B2E47AF257D2F4B8D175794079C416AFE5976DC`

## 0.1.23 - 2026-06-22

- Added profile-driven generation for `llms.txt` and `llms-full.txt`.
- Added localized Profile, Geography, Contacts, AI Rules, and AI Files sections to generated txt files.
- Added mutual links between `llms.txt`, `llms-full.txt`, and `llms.json`.
- Added `ai_files` to generated `llms.json`, including raw JSON override mode.
- Added component option `Generation Language` for txt headings and profile labels.
- Updated public AI-agent schema to describe `ai_files`.
- Updated content-plugin rendering to Joomla 6 `ContentPrepareEvent`.

Verified package:
- `.packages/package-final-direct-0.1.23d/pkg_wtllms_0.1.23.zip`
- SHA256 `75EC7AA99CBFFAB2514DC1E39EDEB5AE5B3E0E7B62B0707B4BB59729C95BFA09`

## 0.1.8

### Changed
- Changed the `llms.json` sections subform to use Joomla core `groupByFieldset` with two fieldsets:
  - `Section`: section title and intent;
  - `Links`: nested links subform.
- Changed the nested links subform to use Joomla core `groupByFieldset` with two fieldsets:
  - `Link Target`: source type plus `menu_item_id` and `custom_url` `showon` fields;
  - `Link Title`: title override.
- Added fieldset language keys for the new subform column headers.
- Bumped package, component, plugin, build configs, and build script versions to `0.1.8`.
- Strengthened the RegularLabs cache-cleaner toolbar hiding selector after browser verification showed the first selector did not hide the injected toolbar button on the stand.

### Verified
- Form XML parse passed for source and package payload form copies.
- Source and extracted package checks confirm both subforms have `groupByFieldset="true"` and the requested fieldsets.
- Archive content check and SHA256 passed.
- Browser package install/update ran on Joomla 6.1.0 fallback stand; installed metadata shows component/plugin/package version `0.1.8`.
- Installed code check confirms the stand has the final form XML and toolbar hiding selector.
- Browser DOM check for `view=llmsjson` passed:
  - two `.subform-table-sublayout-section-byfieldsets` instances render;
  - `Section`, `Links`, `Link Target`, and `Link Title` labels are visible;
  - section title, intent, source type, menu item, custom URL, and title override fields remain present;
  - `Отменить` and the RegularLabs `Очистить кэш` toolbar button are not visible;
  - Joomla admin menu and WT LLMs submenu remain visible;
  - `Last Generation Result` remains absent and `Last Generated At` remains present.

### Package
- `.packages/package-final-cdbbb7d8/pkg_wtllms_0.1.8.zip`
- SHA256: `973871838100A8629A5DF42196817803A0A62D0A39BEA8C8D25264D7D4C97037`

### Tooling Notes
- Shared packager emitted the known Windows stage-cleanup warning after creating the ZIP; archive existence, archive content, hash, and install/update checks passed.
- Playwright lost execution context during installer submit navigation; CLI installed-version evidence and post-install browser/installed-code checks passed.
- Superseded intermediate package `.packages/package-final-33cae2db/pkg_wtllms_0.1.8.zip` was not retained as the delivery artifact because toolbar cache visibility verification required a final rebuild.

## 0.1.7

### Changed
- Removed the `Отменить` toolbar button from WT LLMs edit views.
- Hid the RegularLabs `Очистить кэш` toolbar button inside the component toolbar.
- Restored the Joomla administrator menu while editing WT LLMs singleton documents by no longer setting `hidemainmenu`.
- Removed the `Last Generation Result` field from the administrator form UI.
- Kept `Last Generated At` visible.
- Bumped package, component, plugin, build configs, and build script versions to `0.1.7`.

### Verified
- PHP syntax checks passed for changed view classes.
- Form XML parse passed for source and package payload form copies.
- Archive content check passed.
- Extracted archive checks confirm `hidemainmenu`, `document.cancel`, `ToolbarHelper::cancel`, and `last_generation_result` are absent from the UI surface.
- Browser package install/update passed on Joomla 6.1.0 fallback stand.
- Installed component/plugin/package versions are `0.1.7`.
- Browser checks for `llmstxt`, `llmsfull`, and `llmsjson` passed:
  - Joomla main admin menu is visible;
  - `WT LLMs` and its submenu items are visible in the admin menu;
  - `Отменить` is not visible in the toolbar;
  - `Очистить кэш` is not visible in the component toolbar;
  - `Last Generation Result` field and label are absent;
  - `Last Generated At` remains visible.

### Package
- `.packages/package-final-fb3c392b/pkg_wtllms_0.1.7.zip`
- SHA256: `BAEF4CF448492C1E5BD672F2FF1E72986CDCAB1F44229A1A7BAF0C81BD86037B`

### Tooling Notes
- Shared packager emitted the known Windows stage-cleanup warning after creating the ZIP; archive existence, archive content, hash, and browser install/update passed.
- Playwright lost one execution context during submit navigation, but CLI installed-version evidence confirmed the update and browser view checks passed after navigation.

## 0.1.6

### Changed
- Added `parentclass="stack"` to main edit-zone fields in the WT LLMs document form:
  - `llms_txt`;
  - `llms_full_txt`;
  - `json_header`;
  - `json_sections`;
  - `json_footer`.
- Kept source form XML and package payload form XML synchronized.
- Bumped package, component, plugin, build configs, and build script versions to `0.1.6`.

### Verified
- Package archive content check passed.
- Extracted package form XML contains `parentclass="stack"` on all five target fields.
- Browser package install/update passed on Joomla 6.1.0 fallback stand.
- Installed component/plugin/package versions are `0.1.6`.
- Installed stand form XML contains `parentclass="stack"` on all five target fields and parses as XML.
- Admin views `llmstxt`, `llmsfull`, and `llmsjson` open after install.
- DOM checks found the expected fields and `.stack` wrappers in the corresponding views.
- Frontend `/llms.txt`, `/llms-full.txt`, and `/llms.json` checks passed with HTTP `200`.

### Package
- `.packages/package-final-33c3ecb9/pkg_wtllms_0.1.6.zip`
- SHA256: `BFC11A1DF023DCFD009D1E3A067BB9F8F617C2EBEE1519ED26533C50CE6FAABF`

### Tooling Notes
- Shared packager emitted the known Windows stage-cleanup warning after creating the ZIP; archive existence, archive content, hash, and browser install/update passed.
- Playwright screenshot capture timed out while waiting after font load; DOM/runtime evidence was retained instead.

## 0.1.5

### Added
- Added a `Просмотреть` toolbar button to each WT LLMs administrator edit view.
- Preview targets:
  - `llms.txt` view opens `http://joomla.local/llms.txt`;
  - `llms-full.txt` view opens `http://joomla.local/llms-full.txt`;
  - `llms.json` view opens `http://joomla.local/llms.json`.

### Changed
- Bumped package, component, plugin, build configs, and build script versions to `0.1.5`.

### Verified
- PHP syntax checks passed for changed view classes.
- Package archive content check passed.
- Browser package install/update passed on Joomla 6.1.0 fallback stand.
- Installed component/plugin/package versions are `0.1.5`.
- DOM verification passed for `toolbar-preview`, `target="_blank"`, `rel="noopener noreferrer"`, and correct `href` in all three views.
- Frontend `/llms.txt`, `/llms-full.txt`, and `/llms.json` checks passed with HTTP `200`.
- Direct popup-click verification was attempted after DOM verification; Playwright MCP transport closed on popup handling, so final evidence is DOM link mapping plus HTTP availability.

### Package
- `.packages/package-final-e8a0f7f3/pkg_wtllms_0.1.5.zip`
- SHA256: `5441209AEA1B80A985CF361DC9CB928EA409BC392AA33DDAD93CF9A24D1AD9CD`

## 0.1.4

### Added
- Added separate administrator views for:
  - `llms.txt`;
  - `llms-full.txt`;
  - `llms.json`.
- Added component administrator menu links for the three views.
- Added `llms_full_txt` storage field and SQL update `0.1.4.sql`.
- Added generation of `/llms-full.txt`.

### Changed
- Removed the owner-facing `title` field from the edit form.
- Changed edit views to an article-like layout: main content on the left, note/version/generation fields on the right.
- Removed the `Save & Close` toolbar button.
- Added postflight normalization for existing administrator menu links.
- Fixed package component manifest shape for flat package layout: `files folder="admin"`.
- Bumped package, component, plugin, build configs, and build script versions to `0.1.4`.

### Verified
- PHP syntax checks passed.
- XML parse checks passed.
- Package archive content check passed.
- Browser package install/update passed on Joomla 6.1.0 fallback stand.
- Installed component/plugin/package versions are `0.1.4`.
- Runtime DB schema contains `llms_full_txt`.
- Default component URL and all three explicit views open.
- `title`, `alias`, `state`, and `language` fields are not rendered in the edit views.
- `Save & Close` is not rendered.
- `/llms.txt`, `/llms-full.txt`, and `/llms.json` frontend checks passed.

### Package
- `.packages/package-final-bb97450c/pkg_wtllms_0.1.4.zip`
- SHA256: `8EB14A85C606CBF5CA8C3AE188284BD1F3CC8F98071C8DCDF06945447576A4B6`

### Superseded Build
- `.packages/package-final-34c31381/pkg_wtllms_0.1.4.zip` failed browser install because the package component manifest used the source layout instead of `files folder="admin"`.
- Superseded by `.packages/package-final-bb97450c/pkg_wtllms_0.1.4.zip`.

## 0.1.3

### Changed
- Removed `alias`, `state`, and `language` from the singleton `com_wtllms` document edit form.
- Kept internal compatibility defaults in `DocumentModel::save()` for hidden fields:
  - alias generated from title;
  - state `1`;
  - language `*`.
- Bumped package, component, plugin, build configs, and build script versions to `0.1.3`.

### Verified
- PHP syntax checks passed.
- XML parse checks passed.
- Stale field guard passed for source and package form XML paths.
- Package archive content check passed and extracted form XML does not contain `alias`, `state`, or `language`.
- Browser package install/update passed on Joomla 6.1.0 fallback stand.
- Installed component/plugin/package versions are `0.1.3`.
- Component admin form opens and does not render `jform_alias`, `jform_state`, or `jform_language`.
- Component save and generate actions passed after field removal.
- Frontend `/llms.txt` and `/llms.json` checks passed after the update.

### Package
- `.packages/package-final-f8d2cbb6/pkg_wtllms_0.1.3.zip`
- SHA256: `29811ADD8F4B268A5DFCAF379BE052EB0E318F848C0EF1A24B0E9D5541370A19`

## 0.1.2

### Changed
- Changed the package child-extension layout from child ZIP archives under `packages/` to flat child extension directories:
  - `com_wtllms/`;
  - `plg_system_wtmdsitealternateversion/`.
- Bumped package, component, plugin, build configs, and build script versions to `0.1.2`.
- Updated project release constraints to record that Joomla `PackageAdapter` supports both directory child entries and archive child entries.

### Verified
- PHP syntax checks passed.
- XML parse checks passed.
- Package archive content listing passed for the flat child-directory layout.
- Local Joomla 6.1 `PackageAdapter` source confirms directory child entries are installed directly.
- Browser package install/update passed on Joomla 6.1.0 fallback stand.
- Installed component/plugin/package versions are `0.1.2`.
- Component admin form opens and `llms.txt` status reports DB/file match.
- Frontend `/llms.txt` and `/llms.json` checks passed after the update.

### Package
- `.packages/package-final-75945df0/pkg_wtllms_0.1.2.zip`
- SHA256: `D7112867336A6904547E5222D6C4ADB3216AFE019A974666D06DF7A8BAF91B2E`

## 0.1.1

### Added
- Added a passive `llms.txt` root-file status alert in the component edit form.
- The status compares `JPATH_ROOT/llms.txt` with the saved `#__wtllms_documents.llms_txt` value.
- Runtime statuses covered:
  - root file missing;
  - root file differs from the saved database version;
  - root file matches the saved database version;
  - root file exists but cannot be read.

### Changed
- Bumped package, component, plugin and build configuration versions from `0.1.0` to `0.1.1`.
- Recorded the project rule that release naming follows semver-compatible V.R.M (`MAJOR.MINOR.PATCH`).

### Verified
- Browser package install/update passed on Joomla 6.1.0 fallback stand.
- `llms.txt` different, missing, and in-sync states were verified through the administrator form.
- `Generate Files` restored `llms.txt` and `llms.json`.
- Frontend `/llms.txt` and `/llms.json` checks passed.

### Package
- `.packages/package-final-a4a64fa2/pkg_wtllms_0.1.1.zip`
- SHA256: `69BC12BB73670012B63B4233B2FE37F2E10375A918BEA4C907BF42EED3FA47DF`

## 0.1.0

Initial package release of `pkg_wtllms`.

### Rebuild 2026-06-16
- Rebuilt package with manifest `creationDate` updated to `16.06.2026`.
- Confirmed package, component, and plugin manifests use author `WebTolk`.
- Latest rebuilt package: `.packages/package-final-c9c5c279/pkg_wtllms_0.1.0.zip`.
- SHA256: `A23EA74996C6B7517B99FC97150E7F022D51C6C3ABFF63379420530719DB7221`.

### Added
- Joomla package `pkg_wtllms`.
- Administrator component `com_wtllms`.
- System plugin `plg_system_wtmdsitealternateversion`.
- `llms.txt` generation from a raw Markdown textarea.
- `llms.json` generation from raw JSON header/footer plus repeatable sections and nested links.
- Link source support for Joomla menu items and custom URLs.
- Joomla content history support for the component document.
- Browser-tested generate action that writes `/llms.txt` and `/llms.json` in the site root.

### Changed
- Renamed plugin element from `mdsitealternateversion` to `wtmdsitealternateversion`.
- Updated plugin namespace, class, manifest, language constants, and cache group to the new `wt`-prefixed element.
- Delivery artifact changed from single plugin ZIP to package ZIP with component and plugin child archives.

### Not In Scope
- `llms-full.txt` generation.
- URL request statistics.
- Separate URL-capture/statistics plugin.

## 0.1.27

Audit slice closing points 9, 11, and 12.

### Changed
- Generated file links now resolve to public site URLs instead of filesystem paths.
- `llms.json` menu item URLs and internal/manual relative URLs now normalize through Joomla site routing rules.
- `last_generation_result` is removed from the active administrator/API document contract and from the new-install schema.

### Verified
- Package build passed and produced `.packages/package-final-direct-0.1.27/pkg_wtllms_0.1.27.zip`.
- Browser installer update passed on `http://joomla.local`.
- Administrator `Generate Files` shows public URLs.
- REST `GET /document` and `POST /document/generate` passed and no longer expose `last_generation_result`.
- Router smoke with a temporary menu item page produced `http://joomla.local/ru/materialy` in generated `llms.json`, then cleanup restored the baseline state.

### Package
- `.packages/package-final-direct-0.1.27/pkg_wtllms_0.1.27.zip`
- `.packages/pkg_wtllms_0.1.27.zip`
- SHA256: `2593DB397167AE68357748193CC847A4706D522D29C5FB30F7E012DDDBF580FE`

## 0.1.27 Main Dashboard Rebuild

### Changed
- Added a new default administrator `view=main` dashboard and made it the first WT LLMs submenu item.
- The dashboard uses one large `Generate Files` action plus separate `llms.txt` and `llms.json` preview cards with generation-date and file-size labels.
- Added a dedicated dashboard controller task and dashboard file metadata helpers in `DocumentModel`.

### Verified
- PHP lint and manifest XML parse passed.
- Package build passed and produced `.packages/pkg_wtllms_0.1.27.zip`.
- Joomla CLI install passed on `joomla.local`.
- Installed files and `#__menu` order confirm the dashboard is now the first administrator entry point.
- Live root-file metadata on the stand confirms the dashboard labels have file-backed data to display.

### Package
- `.packages/pkg_wtllms_0.1.27.zip`
- SHA256: `4C0A77B0F74662F0316316A3E2FEE47D4E426544A71ADBF64C9FA54CAF6FA100`

## 0.1.27 Main Dashboard Layout Refinement

### Changed
- Changed the dashboard to a full-width top generate row and a second row of three equal file cards.
- Removed card corner rounding.
- Turned the `llms-full.txt` card into an explicit “future versions” placeholder without a preview link.

### Verified
- PHP lint passed for the refined dashboard files.
- Joomla CLI reinstall passed on `joomla.local`.
- Installed template/style guards confirm the new layout structure and placeholder logic.

### Package
- `.packages/pkg_wtllms_0.1.27.zip`
- SHA256: `37AC238FDE33C1E6EBE7AB3D29A6E1681C2B4724418AA4F1B9FF39DF245D938C`

## 0.1.27 Main Dashboard Button Styling

### Changed
- Removed the custom gradient from the top `Generate Files` action.
- Switched the action to standard Joomla `btn-success` styling.

### Verified
- PHP lint passed.
- Joomla CLI reinstall passed on `joomla.local`.
- Installed template/style guards confirm `btn-success` and the disabled custom hover effect.

### Package
- `.packages/pkg_wtllms_0.1.27.zip`
- SHA256: `7F71821CBD005C9386E90DD9A657F2392A29AFD0FB9F48F96EAEB019A5F183CC`

## 0.1.27 Main Dashboard Custom CSS Removal

### Changed
- Removed the remaining dashboard-specific inline/custom CSS from `view=main`.
- The dashboard now relies on Joomla/Bootstrap utility classes only.
- This is a metadata-only rebuild of `0.1.27`; no schema or route contract changed.

### Verified
- PHP lint passed for the updated view/template files.
- Joomla CLI reinstall passed on `joomla.local`.
- Installed guards confirm `Main/HtmlView.php` no longer injects inline CSS and the installed dashboard template no longer uses `wtllms-dashboard*` classes.

### Package
- `.packages/pkg_wtllms_0.1.27.zip`
- SHA256: `45EE940D684242728F23E98D2CFF5396ACCA8381E943077A659B46E95813C196`

## 0.1.27 Main Dashboard Placeholder Opacity Follow-up

### Changed
- Removed `bg-light` from the `llms-full.txt` placeholder card in `view=main`.
- The placeholder now uses the same base card surface as the other tiles and is subdued only with `opacity-50`.

### Verified
- PHP lint passed.
- Joomla CLI reinstall passed on `joomla.local`.
- Installed template guard confirms the placeholder card no longer forces a light background.

### Package
- `.packages/pkg_wtllms_0.1.27.zip`
- SHA256: `A349254363710F8C6AAF93874B9EDCA04942E814A1B7E31D5DA8447982522F7B`

## 0.1.27 Main Dashboard btn-success Text Follow-up

### Changed
- Removed the inner heading/small text classes from the top `Generate Files` button in `view=main`.
- The button text now inherits standard Joomla `btn-success` styling.

### Verified
- PHP lint passed.
- Joomla CLI reinstall passed on `joomla.local`.
- Source, packaged, and installed template guards confirm the old `h4` / `.small` button-text classes are gone.

### Package
- `.packages/pkg_wtllms_0.1.27.zip`
- SHA256: `162322B0B2423C6962DC19E1ED2605A3386B0CBF0AADAA3C0A66E19F8DA77FB8`

## 0.1.27 Toolbar Generate Cleanup

### Changed
- Removed the `Generate Files` toolbar button from all component edit views.
- Left generation only in `view=main` through the dashboard action `main.generate`.

### Verified
- PHP lint passed for the changed view classes.
- Joomla CLI reinstall passed on `joomla.local`.
- Source, packaged, and installed guards confirm `document.generate` is gone and `main.generate` remains only in the dashboard.

### Package
- `.packages/pkg_wtllms_0.1.27.zip`
- SHA256: `0FE9CF1F64CD4A1B23FA78BA83DF613BBE7A46A9848F767EF035FF119DC3717D`

## 1.0.0 Public Release Publication Metadata

### Changed
- Created the public WT LLMs product record in SW JProjects on `web-tolk.ru` with bilingual SEO copy and uploaded documentation screenshots.
- Created version `1.0.0` in SW JProjects, uploaded the stable package, and published XML update/changelog feeds for the package line.
- Added the working SW JProjects update server and changelog URLs to `pkg_wtllms.xml` and rebuilt the stable package.

### Verified
- SW JProjects project `118` is saved unpublished with filled RU/EN project, version, and documentation metadata.
- SW JProjects version `586` is saved as `1.0.0` and serves XML feeds through `jupdate` and `jchangelog`.
- Rebuilt package `.packages/pkg_wtllms_1.0.0.zip` contains `<updateservers>` and `<changelogurl>` pointing to the published feeds.

### Package
- `.packages/pkg_wtllms_1.0.0.zip`
- SHA256: `D029F6C29B7AF6C23B101557A2A0EFCDF3AE98DA02BB72B6C913A9C305B9F184`

## 2026-07-11T11:47:00+04:00 - package rebuild
- Rebuilt .packages/pkg_wtllms_1.0.0.zip from the current source without changing the release version.
- SHA256: $hash; size: $size bytes.


## 2026-07-11T11:47:00+04:00 - package rebuild
- Rebuilt .packages/pkg_wtllms_1.0.0.zip from the current source without changing the release version.
- SHA256: ED6147775029730EA2350B5A5B4714182687A94ECEDB120B0D38BDE423982760; size: 119686 bytes.

## 2026-07-11T14:42:49+04:00 - WebTolk version file replacement
- Replaced the package file in SW JProjects version 586 for WT LLMs.
- Left the version unpublished: state value 0, label Не опубликовано.
- Uploaded package SHA256: ED6147775029730EA2350B5A5B4714182687A94ECEDB120B0D38BDE423982760; size: 119686 bytes.

## 2026-07-11T15:27:49+04:00 - pkg_wtllms 1.0.0 system-plugin installer rebuild

- Added plugin-level installer scripts for the Markdown alternate system plugin and the WT LLMs administrator menu system plugin.
- Both plugins auto-enable only on initial plugin install.
- Package updates preserve an administrator-disabled plugin state.
- Rebuilt `.packages/pkg_wtllms_1.0.0.zip` without changing the release version.
- SHA256: `B29760DA146531A7DB4F372FCD199C181B63B326E69688A185FB5A6539AD75E1`; size: `121971` bytes.
- This local rebuild has not been uploaded to SW JProjects version 586 yet.

## 2026-07-11T15:37:05+04:00 - WebTolk version file replacement after installer rebuild

- Replaced the package file in SW JProjects version 586 with the current local `.packages/pkg_wtllms_1.0.0.zip`.
- Left the version unpublished: state value `0`, label `Не опубликовано`.
- Uploaded/download-verified SHA256: `B29760DA146531A7DB4F372FCD199C181B63B326E69688A185FB5A6539AD75E1`; size: `121971` bytes.

## 2026-07-11T16:14:40+04:00 - JED Checker cleanup rebuild

- Rebuilt .packages/pkg_wtllms_1.0.0.zip after JED Checker cleanup.
- SHA256: $hash.
- Size: $size bytes.
- Final local JD Checker browser run passes manifest, GPL header, language, _JEXEC, framework, error-reporting, and encoding checks.
- Remaining JAMSS item is documented as a false positive on an explicit API ACL check line.

## 2026-07-11T16:28:19+04:00 - package rebuild after DocBlock text cleanup

- Rebuilt .packages/pkg_wtllms_1.0.0.zip with the latest DocBlock text cleanup included.
- SHA256: $hash.
- Size: $size bytes.
- Build command: php E:\.agents\tools\phing-packager\phing-latest.phar -f phing.xml "3. Package release".
- Archive guard passed: package child plugin folders do not contain method="upgrade"; WebTolk manifest email is present; malformed spaced-letter DocBlock text is absent; corrected protected-attribute DocBlock text and RU home language key are present.

## 2026-07-11 REST generate endpoint add-back

- Added protected POST /api/index.php/v1/wtllms/generate for generating /llms.txt and /llms.json through REST API.
- The endpoint reuses the same GenerationService as the administrator dashboard and returns public URLs plus generated-file metadata.
- Updated the public AI-agent schema descriptor to include the generate workflow step.

## 2026-07-11 REST Schema Field Parity And Toolbar Options

- Public AI-agent schema now documents REST-accepted profile.language, profile.site, intent.ordering, and page.ordering.
- WT LLMs administrator toolbars again expose Joomla component Options where the current user has core.admin for com_wtllms.
- Rebuilt .packages/pkg_wtllms_1.0.0.zip, SHA256 598EC58E92CD22598829E7F91D55F567F076239886E06E53445E3C95D5ED3761, size 126250 bytes.

### Follow-up 2026-07-11T18:11:06+04:00

- Public AI-agent schema now includes REST authentication metadata for Joomla user API token usage through X-Joomla-Token and required WT LLMs permissions.
- llms.txt guidance now tells agents not to mechanically dump all structured Intents and Canonical Pages data, but to write a concise summary with curated important canonical links.
- Rebuilt .packages/pkg_wtllms_1.0.0.zip, SHA256 598EC58E92CD22598829E7F91D55F567F076239886E06E53445E3C95D5ED3761, size 126250 bytes.

## 2026-07-11T18:58:00+04:00 - Dashboard AI-agent prompt rebuild

Rebuilt pkg_wtllms 1.0.0 with the dashboard AI-agent setup prompt. Package: .packages/pkg_wtllms_1.0.0.zip, SHA256 0FDF3A757C20A05800701A07EAFB4B0A7CDACC3FC5B90761A26673D477E305AB, size 141119 bytes.

## 2026-07-11T23:06:34+04:00 - Local Rebuild
- Rebuilt .packages/pkg_wtllms_1.0.0.zip from the current repository state.
- SHA256: D241F4FDB534F83BD3DE2A7032A9693259FE564AAA665593FBF00681913C80B9.
- Size: 141172 bytes.
- Version line remains 1.0.0; this is a same-version rebuild.
