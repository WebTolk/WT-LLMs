# Patch

## pkg-wtllms-1.0.0-joomla6-phpdoc-2026-07-11

- Stage: release.
- Package: `.packages/pkg_wtllms_1.0.0.zip`.
- SHA256: `B597EC096F2CA2D66529680E0E533FCAE2E411C5790229D8FD7570C00BEE644E`.
- Size: `119701` bytes.
- Scope: Joomla 6 PHPDoc coverage plus correction of the inherited void `setError()` contract.
- Verification: zero missing DocBlocks, 57-file PHP lint, 49-file IDE inspection, package content guard, Joomla browser update, admin controller smoke, and temporary REST Intent/Page CRUD.

## pkg-wtllms-1.0.0-llmstxt-admin-menu-2026-07-11

- Stage: release.
- Package: `.packages/pkg_wtllms_1.0.0.zip`.
- SHA256: `57ECF5C14B411AEFE4DE0EF08E986FDB70365C5217A40717EDAB0333FAC6DEAA`.
- Size: `109321` bytes.
- Scope: preserve Joomla administrator main menu on the llms.txt singleton.
- Verification: IDE inspection/build, PHP lint, package update, and live llms.txt/Profile DOM comparison.

## pkg-wtllms-1.0.0-llmstxt-schema-guidance-2026-07-11

- Stage: release.
- Package: `.packages/pkg_wtllms_1.0.0.zip`.
- SHA256: `5FC56F1387C237D753A10BEEB63B1B0A37011158D564300010FD797F8C6C1D86`.
- Size: `109346` bytes.
- Scope: explicit public REST schema guidance for manual llms.txt Markdown structure.
- Verification: IDE inspection/build, PHP lint, Phing build, Joomla browser update, and live public endpoint response.

## pkg-wtllms-1.0.0-demo-j5-generation-schema-correction-2026-07-11

- Stage: release.
- Package: `.packages/pkg_wtllms_1.0.0.zip`.
- SHA256: `29C374AA7FAF5B99EB82EBA88E5C70999101ED90E4EB0F9E0FFC3867D67196D2`.
- Size: `109266` bytes.
- Scope: toolbar regression removal, success-message formatting, dashboard file metadata, schema/form parity, and postflight schema URL correction.
- Verification: PhpStorm inspections/build, PHP lint, archive guards, Joomla update, REST population, browser generation, public file validation, and 32/32 canonical URL checks.
- Runtime state: demo-j5 contains a factual profile, curated llms.txt, 9 intents, and 32 canonical pages generated from the externally inventoried site.

## pkg-wtllms-1.0.0-public-release-2026-07-09

- Stage: release.
- Package: `.packages/pkg_wtllms_1.0.0.zip`.
- SHA256: `3F9EB3DE9384B05FA46723653DCFC1B910B6B5B14BC3C144F3588A6231DAC377`.
- Size: `110174` bytes.
- Scope: ship the public `1.0.0` release with selector refinement, shared builder cleanup, the package-level Joomla installer script, and clarified post-install onboarding copy.
- Template source: catalog `joomla-branded-extension-classes`, template id `installer-script`, target `script.php`.
- Manual substitutions: `joomla_element=pkg_wtllms`; language prefix `PKG_WTLLMS`; minimum compatibility `Joomla 5.0.0` and `PHP 8.1.0`; WT LLMs-specific post-install text; donor `enablePlugin()` removed.
- Version state: package, component, system plugin, webservices plugin, and `.webtolk/build/*.json` declare the public release version `1.0.0`.
- Verification: `php -l script.php`; XML parse for package/component/plugin manifests; Phing release build; packaged-manifest/scriptfile guard; forbidden-entry archive guard; `git diff --check`.
- Runtime note: Joomla install/update and browser/runtime verification were not rerun for this exact delivery slice.
## pkg-wtllms-1.0.0-beta4-selector-refinement-builder-cleanup-2026-07-07

- Stage: release.
- Package: `.packages/pkg_wtllms_1.0.0-beta4.zip`.
- SHA256: `B4BF089BF9B2FBA40034FE8F931CA0FA61984BB390F7C43684D512AE2E01A48D`.
- Size: `106620` bytes.
- Scope: formalize the July 6 selector-refinement work and the July 7 builder-service duplication cleanup as the next beta release.
- Code change: `plg_system_wtmdsitealternateversion` now supports `preserve_selectors`, stops blanket form stripping, and keeps protected business-content subtrees ahead of cleanup selectors.
- Code change: `JsonBuilderService` and `TxtBuilderService` now share `BuilderSupportService` for profile loading, URL normalization, text normalization, list splitting, and repeatable-row normalization while preserving TXT-only JSON-list decoding behavior.
- Build change: `.webtolk/build/package.config.json` now excludes root scratch files `tmp-*.md`, `__tmp_*.py`, and `demo-j5-*.png` from the installable ZIP.
- Version change: package, component, system plugin, webservices plugin, and `.webtolk/build/*.json` now declare `1.0.0-beta4`.
- Verification: PHP lint for touched service/plugin files; XML parse for four manifests; Phing release build; archive scratch-file guard; `git diff --check` with only standard CRLF warnings.
- Runtime note: Joomla install/update and browser/runtime verification were not rerun in this beta4 delivery slice.


## pkg-wtllms-1.0.0-beta3-head-only-llm-discovery-2026-07-04

- Stage: release.
- Package: `.packages/pkg_wtllms_1.0.0-beta3.zip`.
- SHA256: `39D14352714A109933B0BB203140989650C35CEE965A8153A736B4974DBAEE97`.
- Size: `105331` bytes.
- Scope: fix demo-j5 runtime issue where `#wt-llms-page-links` / `.wt-llms-page-links` LLM discovery links appeared as visible page text instead of head-only discovery metadata.
- Code change: non-Markdown `onAfterRender` now returns without injecting body links; visible body-link helper methods were removed; `/llms-full.txt` was added to the existing head-link set.
- Parameter change: removed `add_llms_page_links` and `llms_page_links_position` from the system plugin manifest and removed their EN/RU language constants.
- Version change: package, component, system plugin, webservices plugin, and `.webtolk/build/*.json` now declare `1.0.0-beta3`.
- Verification: PhpStorm MCP checks; active source guard; PHP lint for 61 files; XML parse for four manifests; Phing release build; archive guards; Joomla demo-j5 install through standard `com_installer`; Playwright DOM verification; REST/schema/profile checks; root AI-file HTTP checks; Markdown alternate checks.

## pkg-wtllms-1.0.0-beta2-clean-local-rebuild-2026-07-04

- Stage: release.
- Package: `.packages/pkg_wtllms_1.0.0-beta2.zip`.
- SHA256: `05A421B5765B60E945F9EFE3284D780FF732EEBF74F8B02CE68A13B5623377C9`.
- Size: `106931` bytes.
- Scope: rebuild the current `1.0.0-beta2` package on the `E:` machine and keep local scratch/helper files out of the installable archive.
- Packaging change: `.webtolk/build/package.config.json` now excludes root `*.tmp` and `admin-dashboard.yml`.
- Verification: PhpStorm MCP inspections; Phing package build; ZIP archive guard with `90` entries; required payload present; forbidden local metadata and root scratch files absent; package/component/system-plugin/webservices-plugin manifest versions all `1.0.0-beta2`; PHP lint; `git diff --check`.
- Runtime note: Joomla install/update and browser/runtime verification were not rerun in this rebuild pass.

## pkg-wtllms-1.0.0-beta2-llms-page-links-block-2026-07-02

- Stage: release.
- Package: `.packages/pkg_wtllms_1.0.0-beta2.zip`.
- SHA256: `D414E173CFB9449441D590C4BC9ACD11689D5BFB95AC843F1F4819C7848AABAF`.
- Scope: add an optional visible service block with LLM discovery links to normal HTML page content from the Markdown alternate system plugin.
- Code change: `WtMdSiteAlternateVersion::handleAfterRender()` now injects `.wt-llms-page-links` only for non-Markdown site HTML pages when `add_llms_page_links` is enabled.
- Parameter change: added `add_llms_page_links` switcher and `llms_page_links_position` top/bottom selector with `showon="add_llms_page_links:1"`.
- Language change: added EN/RU labels, detailed descriptions, options, and output row labels for canonical page, `llms.txt`, `llms-full.txt`, and `llms.json`.
- Verification: PHP lint; plugin manifest XML parse; manifest language key guard; Phing build; ZIP archive guard; Joomla CLI install fallback; runtime default-disabled, bottom, and top output checks; plugin params and disabled state restored.

## pkg-wtllms-1.0.0-beta2-llms-txt-head-link-2026-07-02

- Stage: release.
- Package: `.packages/pkg_wtllms_1.0.0-beta2.zip`.
- SHA256: `EA8CA108105835BEED513CF4B61D084A5741D449E09B5182F06B7D3C2DE36BD7`.
- Scope: expose the generated `/llms.txt` file through a standard HTML head discovery link from the Markdown alternate system plugin.
- Code change: `WtMdSiteAlternateVersion::handleBeforeCompileHead()` now adds `addHeadLink('/llms.txt', 'llms-txt', 'rel', ['type' => 'text/plain'])` after the existing markdown alternate link.
- Manifest/build change: package, component, system plugin, webservices plugin, and `.webtolk/build/*.json` now declare `1.0.0-beta2`.
- Verification: Serena and PhpStorm source inspection; PHP lint; manifest XML parse; Phing build; ZIP archive guard; Joomla CLI install fallback; installed metadata/payload guard; frontend head runtime check; system plugin restored to disabled after smoke; `git diff --check` passed with only CRLF warnings.

## pkg-wtllms-1.0.0-beta1-version-bump-2026-07-01

- Stage: release.
- Package: `.packages/pkg_wtllms_1.0.0-beta1.zip`.
- SHA256: `870ADEDE51A0699F8A1A5FA10058AC851D326F85E3FB3F6EB215EC1B092A1DA3`.
- Scope: release metadata bump from `0.1.30` to `1.0.0-beta1`.
- Manifest change: package, component, system plugin, and webservices plugin XML versions now declare `1.0.0-beta1`.
- Build change: `.webtolk/build/package.config.json`, `.webtolk/build/component.config.json`, and `.webtolk/build/plugin.config.json` now declare `1.0.0-beta1`.
- Verification: Phing package build passed; archive guard passed; archive manifest versions are aligned; PHP lint passed for 61 files; package/component/plugin XML parse passed; `git diff --check` passed with only standard Windows CRLF warnings.
- Runtime note: this version-bump slice did not rerun browser installation; the ZIP is archive-verified and ready for Joomla package update.

## pkg-wtllms-0.1.30-audit-fix-cleanup-2026-07-01

- Stage: release.
- Package: `.packages/pkg_wtllms_0.1.30.zip`.
- SHA256: `F39482C348690340C9CD29BC92A63E660AD0EE582AE9547BA63FC62F82B29E3D`.
- Scope: fix all confirmed audit findings after REST generation removal without preserving private backwards compatibility.
- Code change: fixed `ProfileModel::ensureProfileSingletonId()` by binding a local `$profileId` variable instead of `self::PROFILE_SINGLETON_ID`.
- Code change: removed dead `DocumentModel::generateApiDocument()`.
- Installer change: `plugin/webservices/wtllms` is enabled from `postflight()` only when `$type` is `install`.
- Build change: `phing.xml` imports the shared packager through `../../.agents/tools/phing-packager/build.xml`.
- Packaging change: `.webtolk/build/package.config.json` excludes local VCS/IDE/agent/build folders and `phing.xml`.
- Artifact change: active `.webtolk` architecture, assurance, release, context, and evolution notes now describe the current REST contract without `/document/generate`.
- Verification: PhpStorm errors clean for changed PHP files; PHP lint passed for 61 files; XML parse passed for 12 files; Phing rebuilt the package; archive guard passed with local metadata count `0`; Joomla.local update check confirmed disabled `PLG_WEBSERVICES_WTLLMS` remains disabled after update and public schema returns HTTP 200 after restoring the plugin.

## pkg-wtllms-0.1.30-api-controller-consolidation-2026-07-01

- Stage: release.
- Package: `.packages/pkg_wtllms_0.1.30.zip`.
- SHA256: `2B8AEBEBF61775F07708C40A65680C0D4D63F7CBBB2FED050935976EF36AE038`.
- Scope: minimize REST API controller surface, remove REST document generation, and keep one administrator dashboard generation entrypoint.
- Code change: added `com_wtllms/api/src/Controller/WtllmsController.php`, deleted six old route-bound API controllers, rewired `plg_webservices_wtllms/src/Extension/Wtllms.php` to `wtllms.*` tasks, and enabled `plugin/webservices/wtllms` from `com_wtllms/script.php` postflight.
- Build change: `phing.xml` now imports the shared packager from `D:/.agents/tools/phing-packager/build.xml`; `.webtolk/build/package.config.json` excludes `phing.xml` from the final ZIP.
- Verification: PhpStorm inspection, PHP lint, package archive guard, Joomla administrator browser install, installed webservices plugin enabled, public schema HTTP 200, REST fill/edit, dashboard generation, `/llms.txt` and `/llms.json` HTTP checks.

## pkg-wtllms-0.1.30-rest-auth-route-defaults-2026-06-29

- Stage: release.
- Package: `.packages/pkg_wtllms_0.1.30.zip`.
- SHA256: `8DECDC38214353E2BE9247D2F3EAA06DEFC6FC5456ECD371FE16697DB74AFBD7`.
- Scope: align WT LLMs webservices route defaults with Joomla core conventions so protected unauthenticated REST requests return controlled API auth denial instead of HTTP 500, while preserving public `llms.json/schema`.
- Code change: `plg_webservices_wtllms/src/Extension/Wtllms.php` sets protected defaults to `['component' => 'com_wtllms', 'public' => false]`, builds public schema defaults through `array_merge($defaults, ['public' => true])`, and removes the custom `format` route default.
- Verification: PhpStorm build, PHP syntax check, Phing package build, Joomla administrator browser installer, installed-file guard, unauthenticated protected `/profile` HTTP 401, public `/llms.json/schema` HTTP 200, removed legacy `/schema` HTTP 404, authenticated `/profile` HTTP 200, debug restored.

## pkg-wtllms-0.1.30-toolbar-generate-language-key-cleanup-2026-06-29

- Stage: release.
- Package: `.packages/pkg_wtllms_0.1.30.zip`.
- SHA256: `C9665FA89BD0E22E3BCA3DD52773EE16D70344631A71C5670A56BE630472FBB6`.
- Scope: remove orphaned `COM_WTLLMS_TOOLBAR_GENERATE` EN/RU language constants and reconcile `.webtolk` artifacts with the current codebase.
- Verification: PhpStorm source searches, PhpStorm build for changed language files, Phing package build, archive language guards, Joomla browser installer, installed language-file guards, cursor JSON validation.

## pkg-wtllms-0.1.30-api-admin-model-bridge-cleanup-2026-06-29

- Stage: release.
- Package: `.packages/pkg_wtllms_0.1.30.zip`.
- SHA256: `A0838EA774A69C846A5A5B64E6F112F7F1EC9D4577FAE1E7E480327EA870B9F4`.
- Scope: remove redundant API model wrappers, bridge REST controllers to administrator models, preserve schema endpoint, and clean obsolete installed API models during Joomla update.
- Verification: PhpStorm source guards, PHP syntax checks, package archive guard, Joomla browser installer, installed-file guards, public schema HTTP 200, authenticated REST HTTP 200, generated `/llms.json` JSON smoke.

## 2026-06-28 - llms.json multiline rule arrays before plugin trigger

- Moved multiline rule-field handling in `JsonBuilderService` into a single pre-trigger helper.
- Added `applyMultilineRuleFields()` for `ai_usage_guidelines`, `do_not_claim`, `preferred_sources`, and `fallback_behavior`.
- Removed the extra post-trigger normalization layer.
- Realigned package/component/plugin manifests back to `0.1.30` to match `.webtolk/build/*.json`.
- Built package: `.packages/pkg_wtllms_0.1.30.zip`.
- SHA256: `A1424BC281330FD8633902D48D58B056BE23DDC29A2BA800AF836D4C160E6F54`.
- Installed on `joomla.local` through Joomla CLI fallback.
- Verification passed against installed `JsonBuilderService.php`, regenerated stand root `llms.json`, and final HTTP `http://joomla.local/llms.json`.

## 2026-06-28 - Nested office list and ISO generated_at

- Changed generated `llms.txt` office rendering from flat semicolon-separated strings to nested Markdown list items.
- Added `appendOfficeRows()` in `TxtBuilderService` so office details render as child bullets under each office item.
- Changed generated `llms.json.generated_at` to `Factory::getDate()->format(DATE_ATOM)`.
- Updated `SchemaDescriptorService` to document `generated_at` as ISO 8601 datetime with timezone offset.
- Bumped package/component/plugin/build metadata to `0.1.29`.
- Built package: `.packages/pkg_wtllms_0.1.29.zip`.
- SHA256: `FAD8CF4DAE3E90CF43CA732EA3E273719FFE051FF9CA748FD1A6BEC73C24B0D9`.
- Installed on `joomla.local` through Joomla CLI fallback.
- Verification passed against installed service files, regenerated root files on disk, and final HTTP `http://joomla.local/llms.txt` / `http://joomla.local/llms.json`.

## 2026-06-28 - llms.txt fallback multiline formatting fix

- Fixed generated `llms.txt` formatting when `fallback_behavior` contains multiple lines.
- Added `appendMultilineRule()` in `TxtBuilderService` so multiline fallback rules render as nested list items instead of breaking Markdown structure.
- Bumped package/component/plugin/build metadata to `0.1.28`.
- Built package: `.packages/pkg_wtllms_0.1.28.zip`.
- SHA256: `DD556E70A1A31F34929E8DD4C63DF5472B1B5BF07FFF1835313A9B5725020BDB`.
- Installed on `joomla.local` through Joomla CLI fallback.
- Verification passed against installed manifests, installed `TxtBuilderService.php`, `#__extensions.manifest_cache`, and final HTTP `http://joomla.local/llms.txt`.

## 2026-06-28 - Canonical page save validation fix

- Fixed the `view=page&layout=edit` save contract by removing the unconditional XML-level `required="true"` from page field `url`.
- Kept the actual mutually exclusive link validation in `PageTable::check()`:
  - menu-item mode requires `menu_item_id`;
  - manual-link mode requires `url`.
- Rebuilt and reinstalled package: `.packages/pkg_wtllms_0.1.27.zip`.
- SHA256: `0FE9CF1F64CD4A1B23FA78BA83DF613BBE7A46A9848F767EF035FF119DC3717D`.
- Installed on `joomla.local` through Joomla CLI fallback because the available browser toolset in this run was not sufficient for a reliable authenticated installer upload flow.
- Installed payload check passed: `administrator/components/com_wtllms/forms/page.xml` matches the fixed package entry and no longer marks hidden field `url` as required.

## 2026-06-28 - llms.json Import submenu order

- Moved `COM_WTLLMS_MENU_LLMS_JSON_IMPORT` to the end of the `llms.json` submenu in the component manifest.
- Final `llms.json` child order: `Intents`, `Pages`, `Import`.
- Kept installer script free of explicit menu-order rewrites per owner instruction.
- Rebuilt and installed package: `.packages/pkg_wtllms_0.1.27.zip`.
- SHA256: `0F977B332F4C7D51E2182883059EC578942BF9A5621EF668D501A600D58FAFF3`.
- Installed on `joomla.local` through Joomla CLI fallback after browser installer UI instability.
- Runtime DB menu-order check passed: nested-set `lft` order under `llms.json` is `Intents`, `Pages`, `Import`.

## 2026-06-23 - 0.1.26 Joomla-canonical API rewrite

- Closed audit point 6 by rewriting the WT LLMs API to follow Joomla administrator/domain ownership.
- Added a thin shared API controller base and API transport models backed by administrator models.
- Replaced the old ad hoc REST contract with:
  - public `GET /api/index.php/v1/wtllms/llms.json/schema`;
  - authenticated `profile`, `document`, and `import` singleton routes;
  - authenticated CRUD `intents` and `pages`;
  - authenticated `POST /api/index.php/v1/wtllms/document/generate`.
- Removed obsolete unreleased routes `/schema`, `/json`, `/llms.txt`, `/llms.txt/generate`, and `/llms.json/generate`.
- Rebuilt and browser-installed package: `.packages/package-final-direct-0.1.26/pkg_wtllms_0.1.26.zip`.
- SHA256: `F331341365883D44FFF8C38DD3BAC922495031F2525A7A358280E5092DD456DC`.
- Runtime assurance passed on `joomla.local`: admin views load, schema is public, malformed JSON returns `400 application/json`, document generate writes all three root files, and intents/pages CRUD passed with cleanup.

## 2026-06-23 - Audit point 5 public force_update removal

- Closed audit point 5 by removing the public `force_update=1` cache-bypass path from the Markdown alternate system plugin.
- Kept `force_update` stripped from canonical and alternate Markdown URLs so it remains a no-op if externally supplied.
- Rebuilt and browser-installed package: `.packages/pkg_wtllms_0.1.25.zip`.
- SHA256: `702B872237968C42F4B2BABF941D9B1201BA8B9A6D58E8A1C6569D40200B7661`.
- Runtime smoke passed on `joomla.local`: with temporary plugin enablement, `?markdown=1` and `?markdown=1&force_update=1` returned identical markdown output; plugin state was restored to disabled after verification.

## 2026-06-23 - Audit point 4 REST/admin ACL checks

- Closed audit point 4 by adding operation-specific ACL checks to WT LLMs REST and administrator generation.
- Added custom action `wtllms.generate` for root-file generation.
- Protected REST operations with Joomla ACL:
  - reads: `core.manage`;
  - writes: `core.edit` / `core.create`;
  - deletes: `core.delete`;
  - generation: `wtllms.generate`.
- Kept `GET /api/index.php/v1/wtllms/llms.json/schema` public.
- Rebuilt and browser-installed package: `.packages/pkg_wtllms_0.1.25.zip`.
- SHA256: `CB83C893C0C62219ED6CB3ED7CF13D6848DBC9DAA1A8DF4771FDB3D887044A5B`.
- Runtime ACL smoke passed on `joomla.local`.

## 2026-06-23 - Audit point 3 legacy llms.json fields removal

- Closed audit point 3 by removing the obsolete manual `llms.json` fields:
  - `json_header`;
  - `json_sections`;
  - `json_footer`;
  - `buildLegacyLlmsJson()`.
- `llms.json` generation now has one active structured source of truth: Profile, Intents, Canonical Pages, `extensions_json`, and plugin events.
- Full raw JSON replacement remains available through the separate Import view only.
- Rebuilt and browser-installed package: `.packages/pkg_wtllms_0.1.25.zip`.
- SHA256: `31234285AFD73F0A0BA8BB9D412FC6FC7F1FC4A81811BC7AAB227774CA34D77D`.
- Browser runtime check passed on `joomla.local`: `view=llmsjson` contains no legacy fields and keeps generation/preview/history workflow.

## 2026-06-23 - PHP 8.1 compatibility rebuild

- Closed audit point 2 by removing PHP 8.3 typed class constants from active payload.
- Rebuilt package: `.packages/pkg_wtllms_0.1.25.zip`.
- SHA256: `507E3F9AC8E80BBFD11C936FC2CC3A5E902290E7FA9F380EE20E695C0AEEC10F`.
- PHP 8.1.34 lint passed for all 62 active payload PHP files.
- Archive guard passed: corrected files are included, `private const string` is absent, and technical/source-layout folders are excluded.

## 2026-06-23 - Profile tabs browser-installed package

- Rebuilt package after the Profile tab template change.
- Artifact: `.packages/pkg_wtllms_0.1.25.zip`.
- SHA256: `701F822D7012984133630920A04E212BC4D4FD6464C1431B9DD4B714A5A5B78A`.
- Installed through the Joomla administrator browser installer on `joomla.local`.
- Browser installer result: `Установка компонента успешно завершена.`
- Runtime Profile view verification passed: Profile fieldsets render as separate tabs and the `География` tab switches to its own panel.

## 2026-06-23 - Package-root build/install

- Built release package through global Phing bridge from the repository root.
- Artifact: `.packages/pkg_wtllms_0.1.25.zip`.
- SHA256: `4EAEF2E95B3EED1FB637C1980A4513F42527DEB398CD5EE40283438E54FE0537`.
- Archive content guard passed: technical folders and old duplicate source-layout trees are absent from the ZIP.
- Installed the package on `joomla.local` via Joomla CLI fallback because browser admin required login credentials.
- Installed metadata confirms `COM_WTLLMS`, `PLG_SYSTEM_WTMDSITEALTERNATEVERSION`, `PLG_WEBSERVICES_WTLLMS`, and `PKG_WTLLMS` at version `0.1.25`.

## pkg-wtllms-0.1.25-import-view-audience-help-2026-06-22

### Patch

## pkg-wtllms-1.0.0-public-release-2026-07-09

- Stage: release.
- Package: .packages/pkg_wtllms_1.0.0.zip.
- SHA256: $hash.
- Size: $size bytes.
- Scope: ship the public 1.0.0 release with selector refinement, shared builder cleanup, the package-level Joomla installer script, and clarified post-install onboarding copy.
- Template source: catalog joomla-branded-extension-classes, template id installer-script, target script.php.
- Manual substitutions: joomla_element=pkg_wtllms; language prefix PKG_WTLLMS; minimum compatibility Joomla 5.0.0 and PHP 8.1.0; WT LLMs-specific post-install text; donor EnablePlugin() removed.
- Version state: package, component, system plugin, webservices plugin, and .webtolk/build/*.json declare the public release version 1.0.0.
- Verification: php -l script.php; XML parse for package/component/plugin manifests; Phing release build; packaged-manifest/scriptfile guard; forbidden-entry archive guard; git diff --check.
- Runtime note: Joomla install/update and browser/runtime verification were not rerun for this exact delivery slice.

## pkg-wtllms-1.0.0-beta4-selector-refinement-builder-cleanup-2026-07-07

- Stage: release.
- Package: `.packages/pkg_wtllms_1.0.0-beta4.zip`.
- SHA256: `B4BF089BF9B2FBA40034FE8F931CA0FA61984BB390F7C43684D512AE2E01A48D`.
- Size: `106620` bytes.
- Scope: formalize the July 6 selector-refinement work and the July 7 builder-service duplication cleanup as the next beta release.
- Code change: `plg_system_wtmdsitealternateversion` now supports `preserve_selectors`, stops blanket form stripping, and keeps protected business-content subtrees ahead of cleanup selectors.
- Code change: `JsonBuilderService` and `TxtBuilderService` now share `BuilderSupportService` for profile loading, URL normalization, text normalization, list splitting, and repeatable-row normalization while preserving TXT-only JSON-list decoding behavior.
- Build change: `.webtolk/build/package.config.json` now excludes root scratch files `tmp-*.md`, `__tmp_*.py`, and `demo-j5-*.png` from the installable ZIP.
- Version change: package, component, system plugin, webservices plugin, and `.webtolk/build/*.json` now declare `1.0.0-beta4`.
- Verification: PHP lint for touched service/plugin files; XML parse for four manifests; Phing release build; archive scratch-file guard; `git diff --check` with only standard CRLF warnings.
- Runtime note: Joomla install/update and browser/runtime verification were not rerun in this beta4 delivery slice.
 ID
`pkg-wtllms-0.1.25-import-view-audience-help-2026-06-22`

### Summary
Clarified Profile audience help, moved raw llms.json import controls to a dedicated Import view nested under `llms.json`, documented import schema behavior, built and browser-installed `0.1.25`.

### Verification
- PhpStorm MCP build, PHP lint, XML parse, and static field-placement guards passed.
- Browser installer installed the package on `joomla.local`.
- Joomla CLI metadata shows component, package, system plugin, and webservices plugin version `0.1.25`.
- Browser Profile/Import checks passed.
- Public schema check and REST Basic Auth raw import generation checks passed.

### Verified Package
`.packages/package-final-direct-0.1.25/pkg_wtllms_0.1.25.zip`

SHA256: `DE1A834811E1A0896F07F3B1C66401FEB63C2E32F93290030DC12165536DE861`

## Historical 0.1.0 Patch

### Patch

## pkg-wtllms-1.0.0-public-release-2026-07-09

- Stage: release.
- Package: .packages/pkg_wtllms_1.0.0.zip.
- SHA256: $hash.
- Size: $size bytes.
- Scope: ship the public 1.0.0 release with selector refinement, shared builder cleanup, the package-level Joomla installer script, and clarified post-install onboarding copy.
- Template source: catalog joomla-branded-extension-classes, template id installer-script, target script.php.
- Manual substitutions: joomla_element=pkg_wtllms; language prefix PKG_WTLLMS; minimum compatibility Joomla 5.0.0 and PHP 8.1.0; WT LLMs-specific post-install text; donor EnablePlugin() removed.
- Version state: package, component, system plugin, webservices plugin, and .webtolk/build/*.json declare the public release version 1.0.0.
- Verification: php -l script.php; XML parse for package/component/plugin manifests; Phing release build; packaged-manifest/scriptfile guard; forbidden-entry archive guard; git diff --check.
- Runtime note: Joomla install/update and browser/runtime verification were not rerun for this exact delivery slice.

## pkg-wtllms-1.0.0-beta4-selector-refinement-builder-cleanup-2026-07-07

- Stage: release.
- Package: `.packages/pkg_wtllms_1.0.0-beta4.zip`.
- SHA256: `B4BF089BF9B2FBA40034FE8F931CA0FA61984BB390F7C43684D512AE2E01A48D`.
- Size: `106620` bytes.
- Scope: formalize the July 6 selector-refinement work and the July 7 builder-service duplication cleanup as the next beta release.
- Code change: `plg_system_wtmdsitealternateversion` now supports `preserve_selectors`, stops blanket form stripping, and keeps protected business-content subtrees ahead of cleanup selectors.
- Code change: `JsonBuilderService` and `TxtBuilderService` now share `BuilderSupportService` for profile loading, URL normalization, text normalization, list splitting, and repeatable-row normalization while preserving TXT-only JSON-list decoding behavior.
- Build change: `.webtolk/build/package.config.json` now excludes root scratch files `tmp-*.md`, `__tmp_*.py`, and `demo-j5-*.png` from the installable ZIP.
- Version change: package, component, system plugin, webservices plugin, and `.webtolk/build/*.json` now declare `1.0.0-beta4`.
- Verification: PHP lint for touched service/plugin files; XML parse for four manifests; Phing release build; archive scratch-file guard; `git diff --check` with only standard CRLF warnings.
- Runtime note: Joomla install/update and browser/runtime verification were not rerun in this beta4 delivery slice.
 ID
`pkg-wtllms-0.1.0-2026-06-15`

### Summary
Implemented Joomla package `pkg_wtllms` containing:

- administrator component `com_wtllms`;
- renamed system plugin `plg_system_wtmdsitealternateversion`.

### Main Changes
- Added component source, SQL schema, form XML, service provider, admin model/controller/view/table/template, language files, and installer script.
- Added Joomla content history registration for `com_wtllms.document`.
- Added package manifest and package language files.
- Renamed the existing plugin from `mdsitealternateversion` to `wtmdsitealternateversion`.
- Added build configs and `scripts/build-package.ps1`.
- Added Windows-safe build wrapper behavior for shared packager cleanup warnings.

### Verified Package
`.packages/package-final-0d90ba52/pkg_wtllms_0.1.0.zip`

### Latest Rebuilt Package
`.packages/package-final-c9c5c279/pkg_wtllms_0.1.0.zip`

SHA256: `A23EA74996C6B7517B99FC97150E7F022D51C6C3ABFF63379420530719DB7221`

Rebuilt on 2026-06-16 with package, component, and plugin manifest `creationDate` set to `16.06.2026` and author confirmed as `WebTolk`.

## Current 0.1.8 Patch

### Patch

## pkg-wtllms-1.0.0-public-release-2026-07-09

- Stage: release.
- Package: .packages/pkg_wtllms_1.0.0.zip.
- SHA256: $hash.
- Size: $size bytes.
- Scope: ship the public 1.0.0 release with selector refinement, shared builder cleanup, the package-level Joomla installer script, and clarified post-install onboarding copy.
- Template source: catalog joomla-branded-extension-classes, template id installer-script, target script.php.
- Manual substitutions: joomla_element=pkg_wtllms; language prefix PKG_WTLLMS; minimum compatibility Joomla 5.0.0 and PHP 8.1.0; WT LLMs-specific post-install text; donor EnablePlugin() removed.
- Version state: package, component, system plugin, webservices plugin, and .webtolk/build/*.json declare the public release version 1.0.0.
- Verification: php -l script.php; XML parse for package/component/plugin manifests; Phing release build; packaged-manifest/scriptfile guard; forbidden-entry archive guard; git diff --check.
- Runtime note: Joomla install/update and browser/runtime verification were not rerun for this exact delivery slice.

## pkg-wtllms-1.0.0-beta4-selector-refinement-builder-cleanup-2026-07-07

- Stage: release.
- Package: `.packages/pkg_wtllms_1.0.0-beta4.zip`.
- SHA256: `B4BF089BF9B2FBA40034FE8F931CA0FA61984BB390F7C43684D512AE2E01A48D`.
- Size: `106620` bytes.
- Scope: formalize the July 6 selector-refinement work and the July 7 builder-service duplication cleanup as the next beta release.
- Code change: `plg_system_wtmdsitealternateversion` now supports `preserve_selectors`, stops blanket form stripping, and keeps protected business-content subtrees ahead of cleanup selectors.
- Code change: `JsonBuilderService` and `TxtBuilderService` now share `BuilderSupportService` for profile loading, URL normalization, text normalization, list splitting, and repeatable-row normalization while preserving TXT-only JSON-list decoding behavior.
- Build change: `.webtolk/build/package.config.json` now excludes root scratch files `tmp-*.md`, `__tmp_*.py`, and `demo-j5-*.png` from the installable ZIP.
- Version change: package, component, system plugin, webservices plugin, and `.webtolk/build/*.json` now declare `1.0.0-beta4`.
- Verification: PHP lint for touched service/plugin files; XML parse for four manifests; Phing release build; archive scratch-file guard; `git diff --check` with only standard CRLF warnings.
- Runtime note: Joomla install/update and browser/runtime verification were not rerun in this beta4 delivery slice.
 ID
`pkg-wtllms-0.1.8-llmsjson-subform-fieldsets-2026-06-20`

### Summary
Grouped the `llms.json` section and link repeatable subforms into Joomla core `groupByFieldset` two-column layouts and delivered the change as `pkg_wtllms 0.1.8`.

### Main Changes
- Added `groupByFieldset="true"` to the `json_sections` subform.
- Grouped section `title` and `intent` under fieldset `section_meta`.
- Grouped nested `links` under fieldset `section_links`.
- Added `groupByFieldset="true"` to nested `links`.
- Grouped link `source_type`, `menu_item_id`, and `custom_url` under fieldset `link_target`.
- Grouped link `title_override` under fieldset `link_title`.
- Added fieldset language keys to source and package payload language files.
- Bumped package, component, plugin, build configs, and `scripts/build-package.ps1` to `0.1.8`.
- Strengthened the RegularLabs cache-cleaner toolbar hiding selector so the final installed `0.1.8` keeps the previous toolbar requirement intact.

### Verified Package
`.packages/package-final-cdbbb7d8/pkg_wtllms_0.1.8.zip`

SHA256: `973871838100A8629A5DF42196817803A0A62D0A39BEA8C8D25264D7D4C97037`

### Verification
- XML parse checks passed for source and package payload form XML.
- Version alignment checks passed for manifests, build configs, and build script.
- Archive extraction checks confirm the final package contains `groupByFieldset`, all four requested fieldsets, final toolbar hiding selector, and version `0.1.8`.
- Browser installer update ran on Joomla 6.1.0; CLI installed metadata shows component/plugin/package version `0.1.8`.
- Installed source checks confirm the stand has the final form XML and toolbar hiding selector.
- Browser DOM checks for `llmsjson` confirm two `section-byfieldsets` subform layouts, all requested field labels and field names, hidden Cancel/cache toolbar buttons, visible Joomla admin menu, absent `Last Generation Result`, and present `Last Generated At`.

## Historical 0.1.7 Patch

### Patch

## pkg-wtllms-1.0.0-public-release-2026-07-09

- Stage: release.
- Package: .packages/pkg_wtllms_1.0.0.zip.
- SHA256: $hash.
- Size: $size bytes.
- Scope: ship the public 1.0.0 release with selector refinement, shared builder cleanup, the package-level Joomla installer script, and clarified post-install onboarding copy.
- Template source: catalog joomla-branded-extension-classes, template id installer-script, target script.php.
- Manual substitutions: joomla_element=pkg_wtllms; language prefix PKG_WTLLMS; minimum compatibility Joomla 5.0.0 and PHP 8.1.0; WT LLMs-specific post-install text; donor EnablePlugin() removed.
- Version state: package, component, system plugin, webservices plugin, and .webtolk/build/*.json declare the public release version 1.0.0.
- Verification: php -l script.php; XML parse for package/component/plugin manifests; Phing release build; packaged-manifest/scriptfile guard; forbidden-entry archive guard; git diff --check.
- Runtime note: Joomla install/update and browser/runtime verification were not rerun for this exact delivery slice.

## pkg-wtllms-1.0.0-beta4-selector-refinement-builder-cleanup-2026-07-07

- Stage: release.
- Package: `.packages/pkg_wtllms_1.0.0-beta4.zip`.
- SHA256: `B4BF089BF9B2FBA40034FE8F931CA0FA61984BB390F7C43684D512AE2E01A48D`.
- Size: `106620` bytes.
- Scope: formalize the July 6 selector-refinement work and the July 7 builder-service duplication cleanup as the next beta release.
- Code change: `plg_system_wtmdsitealternateversion` now supports `preserve_selectors`, stops blanket form stripping, and keeps protected business-content subtrees ahead of cleanup selectors.
- Code change: `JsonBuilderService` and `TxtBuilderService` now share `BuilderSupportService` for profile loading, URL normalization, text normalization, list splitting, and repeatable-row normalization while preserving TXT-only JSON-list decoding behavior.
- Build change: `.webtolk/build/package.config.json` now excludes root scratch files `tmp-*.md`, `__tmp_*.py`, and `demo-j5-*.png` from the installable ZIP.
- Version change: package, component, system plugin, webservices plugin, and `.webtolk/build/*.json` now declare `1.0.0-beta4`.
- Verification: PHP lint for touched service/plugin files; XML parse for four manifests; Phing release build; archive scratch-file guard; `git diff --check` with only standard CRLF warnings.
- Runtime note: Joomla install/update and browser/runtime verification were not rerun in this beta4 delivery slice.
 ID
`pkg-wtllms-0.1.7-toolbar-menu-generation-ui-2026-06-20`

### Summary
Cleaned up the WT LLMs edit UI toolbar, restored Joomla admin menu visibility, and removed the `Last Generation Result` form field.

### Main Changes
- Removed `ToolbarHelper::cancel('document.cancel')` from the edit toolbar.
- Removed `hidemainmenu` from the edit view so the Joomla admin menu remains visible.
- Added an inline style that hides RegularLabs cache-cleaner buttons injected into the component toolbar.
- Removed `last_generation_result` from source and package form XML copies.
- Removed the unused `COM_WTLLMS_FIELD_LAST_GENERATION_RESULT_LABEL` language string.
- Bumped package, component, plugin, build configs, and `scripts/build-package.ps1` to `0.1.7`.

### Verified Package
`.packages/package-final-fb3c392b/pkg_wtllms_0.1.7.zip`

SHA256: `BAEF4CF448492C1E5BD672F2FF1E72986CDCAB1F44229A1A7BAF0C81BD86037B`

### Verification
- PHP syntax checks passed.
- XML parse checks passed.
- Archive listing and SHA256 checks passed.
- Browser installer update passed on Joomla 6.1.0.
- Installed package, component, and plugin versions are `0.1.7`.
- All three edit views show the Joomla admin menu and WT LLMs submenu.
- `Отменить` is absent from the component toolbar.
- RegularLabs `Очистить кэш` toolbar button is not visible in the component toolbar.
- `Last Generation Result` field and label are absent.
- `Last Generated At` remains present.

## Historical 0.1.6 Patch

### Patch

## pkg-wtllms-1.0.0-public-release-2026-07-09

- Stage: release.
- Package: .packages/pkg_wtllms_1.0.0.zip.
- SHA256: $hash.
- Size: $size bytes.
- Scope: ship the public 1.0.0 release with selector refinement, shared builder cleanup, the package-level Joomla installer script, and clarified post-install onboarding copy.
- Template source: catalog joomla-branded-extension-classes, template id installer-script, target script.php.
- Manual substitutions: joomla_element=pkg_wtllms; language prefix PKG_WTLLMS; minimum compatibility Joomla 5.0.0 and PHP 8.1.0; WT LLMs-specific post-install text; donor EnablePlugin() removed.
- Version state: package, component, system plugin, webservices plugin, and .webtolk/build/*.json declare the public release version 1.0.0.
- Verification: php -l script.php; XML parse for package/component/plugin manifests; Phing release build; packaged-manifest/scriptfile guard; forbidden-entry archive guard; git diff --check.
- Runtime note: Joomla install/update and browser/runtime verification were not rerun for this exact delivery slice.

## pkg-wtllms-1.0.0-beta4-selector-refinement-builder-cleanup-2026-07-07

- Stage: release.
- Package: `.packages/pkg_wtllms_1.0.0-beta4.zip`.
- SHA256: `B4BF089BF9B2FBA40034FE8F931CA0FA61984BB390F7C43684D512AE2E01A48D`.
- Size: `106620` bytes.
- Scope: formalize the July 6 selector-refinement work and the July 7 builder-service duplication cleanup as the next beta release.
- Code change: `plg_system_wtmdsitealternateversion` now supports `preserve_selectors`, stops blanket form stripping, and keeps protected business-content subtrees ahead of cleanup selectors.
- Code change: `JsonBuilderService` and `TxtBuilderService` now share `BuilderSupportService` for profile loading, URL normalization, text normalization, list splitting, and repeatable-row normalization while preserving TXT-only JSON-list decoding behavior.
- Build change: `.webtolk/build/package.config.json` now excludes root scratch files `tmp-*.md`, `__tmp_*.py`, and `demo-j5-*.png` from the installable ZIP.
- Version change: package, component, system plugin, webservices plugin, and `.webtolk/build/*.json` now declare `1.0.0-beta4`.
- Verification: PHP lint for touched service/plugin files; XML parse for four manifests; Phing release build; archive scratch-file guard; `git diff --check` with only standard CRLF warnings.
- Runtime note: Joomla install/update and browser/runtime verification were not rerun in this beta4 delivery slice.
 ID
`pkg-wtllms-0.1.6-parentclass-stack-2026-06-20`

### Summary
Delivered the main edit-zone `parentclass="stack"` form layout change as an installable Joomla package.

### Main Changes
- Added `parentclass="stack"` to:
  - `llms_txt`;
  - `llms_full_txt`;
  - `json_header`;
  - `json_sections`;
  - `json_footer`.
- Kept source and package payload form XML synchronized.
- Bumped package, component, plugin, build configs, and `scripts/build-package.ps1` to `0.1.6`.

### Verified Package
`.packages/package-final-33c3ecb9/pkg_wtllms_0.1.6.zip`

SHA256: `BFC11A1DF023DCFD009D1E3A067BB9F8F617C2EBEE1519ED26533C50CE6FAABF`

### Verification
- Archive listing and SHA256 checks passed.
- Extracted package form XML contains all five target `parentclass="stack"` fields.
- Browser installer update passed on Joomla 6.1.0.
- Installed package, component, and plugin versions are `0.1.6`.
- Installed form XML contains all five target `parentclass="stack"` fields and parses as XML.
- Admin views `llmstxt`, `llmsfull`, and `llmsjson` open and render the expected fields plus `.stack` wrappers.
- Frontend `/llms.txt`, `/llms-full.txt`, and `/llms.json` HTTP checks passed.

## Historical 0.1.5 Patch

### Patch

## pkg-wtllms-1.0.0-public-release-2026-07-09

- Stage: release.
- Package: .packages/pkg_wtllms_1.0.0.zip.
- SHA256: $hash.
- Size: $size bytes.
- Scope: ship the public 1.0.0 release with selector refinement, shared builder cleanup, the package-level Joomla installer script, and clarified post-install onboarding copy.
- Template source: catalog joomla-branded-extension-classes, template id installer-script, target script.php.
- Manual substitutions: joomla_element=pkg_wtllms; language prefix PKG_WTLLMS; minimum compatibility Joomla 5.0.0 and PHP 8.1.0; WT LLMs-specific post-install text; donor EnablePlugin() removed.
- Version state: package, component, system plugin, webservices plugin, and .webtolk/build/*.json declare the public release version 1.0.0.
- Verification: php -l script.php; XML parse for package/component/plugin manifests; Phing release build; packaged-manifest/scriptfile guard; forbidden-entry archive guard; git diff --check.
- Runtime note: Joomla install/update and browser/runtime verification were not rerun for this exact delivery slice.

## pkg-wtllms-1.0.0-beta4-selector-refinement-builder-cleanup-2026-07-07

- Stage: release.
- Package: `.packages/pkg_wtllms_1.0.0-beta4.zip`.
- SHA256: `B4BF089BF9B2FBA40034FE8F931CA0FA61984BB390F7C43684D512AE2E01A48D`.
- Size: `106620` bytes.
- Scope: formalize the July 6 selector-refinement work and the July 7 builder-service duplication cleanup as the next beta release.
- Code change: `plg_system_wtmdsitealternateversion` now supports `preserve_selectors`, stops blanket form stripping, and keeps protected business-content subtrees ahead of cleanup selectors.
- Code change: `JsonBuilderService` and `TxtBuilderService` now share `BuilderSupportService` for profile loading, URL normalization, text normalization, list splitting, and repeatable-row normalization while preserving TXT-only JSON-list decoding behavior.
- Build change: `.webtolk/build/package.config.json` now excludes root scratch files `tmp-*.md`, `__tmp_*.py`, and `demo-j5-*.png` from the installable ZIP.
- Version change: package, component, system plugin, webservices plugin, and `.webtolk/build/*.json` now declare `1.0.0-beta4`.
- Verification: PHP lint for touched service/plugin files; XML parse for four manifests; Phing release build; archive scratch-file guard; `git diff --check` with only standard CRLF warnings.
- Runtime note: Joomla install/update and browser/runtime verification were not rerun in this beta4 delivery slice.
 ID
`pkg-wtllms-0.1.5-preview-toolbar-2026-06-16`

### Summary
Added a `Просмотреть` toolbar link to each WT LLMs administrator edit view.

### Main Changes
- Added shared preview link rendering in `DocumentEditView` through Joomla core `Toolbar::linkButton()`.
- Added per-view root file mapping:
  - `llmstxt` -> `/llms.txt`;
  - `llmsfull` -> `/llms-full.txt`;
  - `llmsjson` -> `/llms.json`.
- Added `target="_blank"` and `rel="noopener noreferrer"` for preview links.
- Bumped package, component, plugin, build configs, and `scripts/build-package.ps1` to `0.1.5`.

### Verified Package
`.packages/package-final-e8a0f7f3/pkg_wtllms_0.1.5.zip`

SHA256: `5441209AEA1B80A985CF361DC9CB928EA409BC392AA33DDAD93CF9A24D1AD9CD`

### Verification
- PHP syntax checks passed.
- Archive listing and SHA256 checks passed.
- Browser installer update passed on Joomla 6.1.0.
- Installed package, component, and plugin versions are `0.1.5`.
- DOM verification found `toolbar-preview` with text `Просмотреть`, correct `href`, `target="_blank"`, and `rel="noopener noreferrer"` in all three edit views.
- Frontend `/llms.txt`, `/llms-full.txt`, and `/llms.json` HTTP checks passed.
- Direct popup-click verification was attempted but Playwright MCP transport closed during popup handling; retained evidence confirms anchor behavior and target availability.

## Historical 0.1.4 Patch

### Patch

## pkg-wtllms-1.0.0-public-release-2026-07-09

- Stage: release.
- Package: .packages/pkg_wtllms_1.0.0.zip.
- SHA256: $hash.
- Size: $size bytes.
- Scope: ship the public 1.0.0 release with selector refinement, shared builder cleanup, the package-level Joomla installer script, and clarified post-install onboarding copy.
- Template source: catalog joomla-branded-extension-classes, template id installer-script, target script.php.
- Manual substitutions: joomla_element=pkg_wtllms; language prefix PKG_WTLLMS; minimum compatibility Joomla 5.0.0 and PHP 8.1.0; WT LLMs-specific post-install text; donor EnablePlugin() removed.
- Version state: package, component, system plugin, webservices plugin, and .webtolk/build/*.json declare the public release version 1.0.0.
- Verification: php -l script.php; XML parse for package/component/plugin manifests; Phing release build; packaged-manifest/scriptfile guard; forbidden-entry archive guard; git diff --check.
- Runtime note: Joomla install/update and browser/runtime verification were not rerun for this exact delivery slice.

## pkg-wtllms-1.0.0-beta4-selector-refinement-builder-cleanup-2026-07-07

- Stage: release.
- Package: `.packages/pkg_wtllms_1.0.0-beta4.zip`.
- SHA256: `B4BF089BF9B2FBA40034FE8F931CA0FA61984BB390F7C43684D512AE2E01A48D`.
- Size: `106620` bytes.
- Scope: formalize the July 6 selector-refinement work and the July 7 builder-service duplication cleanup as the next beta release.
- Code change: `plg_system_wtmdsitealternateversion` now supports `preserve_selectors`, stops blanket form stripping, and keeps protected business-content subtrees ahead of cleanup selectors.
- Code change: `JsonBuilderService` and `TxtBuilderService` now share `BuilderSupportService` for profile loading, URL normalization, text normalization, list splitting, and repeatable-row normalization while preserving TXT-only JSON-list decoding behavior.
- Build change: `.webtolk/build/package.config.json` now excludes root scratch files `tmp-*.md`, `__tmp_*.py`, and `demo-j5-*.png` from the installable ZIP.
- Version change: package, component, system plugin, webservices plugin, and `.webtolk/build/*.json` now declare `1.0.0-beta4`.
- Verification: PHP lint for touched service/plugin files; XML parse for four manifests; Phing release build; archive scratch-file guard; `git diff --check` with only standard CRLF warnings.
- Runtime note: Joomla install/update and browser/runtime verification were not rerun in this beta4 delivery slice.
 ID
`pkg-wtllms-0.1.4-split-admin-views-2026-06-16`

### Summary
Split the administrator editing surface into separate views/menu items for `llms.txt`, `llms-full.txt`, and `llms.json`, and added `llms-full.txt` storage/generation.

### Main Changes
- Added `llms_full_txt` table field, install SQL, update SQL `0.1.4.sql`, and postflight schema fallback.
- Added shared `DocumentEditView` plus `Llmstxt`, `Llmsfull`, and `Llmsjson` view classes.
- Added separate templates for the three views using a wide main content column and right metadata column.
- Removed the owner-facing `title` field from form XML.
- Removed the `Save & Close` toolbar button.
- Added component submenu links and postflight menu-link normalization.
- Fixed package component manifest `files folder="admin"` after a superseded failed build.

### Verified Package
`.packages/package-final-bb97450c/pkg_wtllms_0.1.4.zip`

SHA256: `8EB14A85C606CBF5CA8C3AE188284BD1F3CC8F98071C8DCDF06945447576A4B6`

### Verification
- PHP syntax checks passed.
- XML parse checks passed.
- Package content listing and manifest extraction passed.
- Browser installer update passed on Joomla 6.1.0.
- Installed package, component, and plugin versions are `0.1.4`.
- Runtime DB column `llms_full_txt` is present.
- Admin menu links point to `llmstxt`, `llmsfull`, and `llmsjson`.
- Default component URL and all three views open.
- `title`, `alias`, `state`, and `language` are absent from edit views.
- `Save & Close` is absent.
- Save/generate passed for `llms-full.txt`.
- Frontend `/llms.txt`, `/llms-full.txt`, and `/llms.json` checks passed.

## Historical 0.1.3 Patch

### Patch

## pkg-wtllms-1.0.0-public-release-2026-07-09

- Stage: release.
- Package: .packages/pkg_wtllms_1.0.0.zip.
- SHA256: $hash.
- Size: $size bytes.
- Scope: ship the public 1.0.0 release with selector refinement, shared builder cleanup, the package-level Joomla installer script, and clarified post-install onboarding copy.
- Template source: catalog joomla-branded-extension-classes, template id installer-script, target script.php.
- Manual substitutions: joomla_element=pkg_wtllms; language prefix PKG_WTLLMS; minimum compatibility Joomla 5.0.0 and PHP 8.1.0; WT LLMs-specific post-install text; donor EnablePlugin() removed.
- Version state: package, component, system plugin, webservices plugin, and .webtolk/build/*.json declare the public release version 1.0.0.
- Verification: php -l script.php; XML parse for package/component/plugin manifests; Phing release build; packaged-manifest/scriptfile guard; forbidden-entry archive guard; git diff --check.
- Runtime note: Joomla install/update and browser/runtime verification were not rerun for this exact delivery slice.

## pkg-wtllms-1.0.0-beta4-selector-refinement-builder-cleanup-2026-07-07

- Stage: release.
- Package: `.packages/pkg_wtllms_1.0.0-beta4.zip`.
- SHA256: `B4BF089BF9B2FBA40034FE8F931CA0FA61984BB390F7C43684D512AE2E01A48D`.
- Size: `106620` bytes.
- Scope: formalize the July 6 selector-refinement work and the July 7 builder-service duplication cleanup as the next beta release.
- Code change: `plg_system_wtmdsitealternateversion` now supports `preserve_selectors`, stops blanket form stripping, and keeps protected business-content subtrees ahead of cleanup selectors.
- Code change: `JsonBuilderService` and `TxtBuilderService` now share `BuilderSupportService` for profile loading, URL normalization, text normalization, list splitting, and repeatable-row normalization while preserving TXT-only JSON-list decoding behavior.
- Build change: `.webtolk/build/package.config.json` now excludes root scratch files `tmp-*.md`, `__tmp_*.py`, and `demo-j5-*.png` from the installable ZIP.
- Version change: package, component, system plugin, webservices plugin, and `.webtolk/build/*.json` now declare `1.0.0-beta4`.
- Verification: PHP lint for touched service/plugin files; XML parse for four manifests; Phing release build; archive scratch-file guard; `git diff --check` with only standard CRLF warnings.
- Runtime note: Joomla install/update and browser/runtime verification were not rerun in this beta4 delivery slice.
 ID
`pkg-wtllms-0.1.3-simplify-singleton-form-2026-06-16`

### Summary
Removed non-workflow internal fields from the `com_wtllms` singleton document form while preserving Joomla-compatible stored defaults.

### Main Changes
- Removed `alias`, `state`, and `language` fields from active source and package form XML.
- Added explicit model defaults for `state` and `language`; alias generation from title remains in place.
- Bumped package, component, plugin, build configs, and `scripts/build-package.ps1` to `0.1.3`.
- Rebuilt the flat child-directory package archive.

### Verified Package
`.packages/package-final-f8d2cbb6/pkg_wtllms_0.1.3.zip`

SHA256: `29811ADD8F4B268A5DFCAF379BE052EB0E318F848C0EF1A24B0E9D5541370A19`

### Verification
- PHP syntax checks passed.
- XML parse checks passed.
- Source/package form XML field-removal guard passed.
- Package content listing and extracted form XML checks passed.
- Browser installer update passed on Joomla 6.1.0.
- Installed package, component, and plugin versions are `0.1.3`.
- Component form DOM does not render `jform_alias`, `jform_state`, or `jform_language`.
- Component save/generate passed after field removal.
- Frontend `/llms.txt` and `/llms.json` checks passed.

## Historical 0.1.2 Patch

### Patch

## pkg-wtllms-1.0.0-public-release-2026-07-09

- Stage: release.
- Package: .packages/pkg_wtllms_1.0.0.zip.
- SHA256: $hash.
- Size: $size bytes.
- Scope: ship the public 1.0.0 release with selector refinement, shared builder cleanup, the package-level Joomla installer script, and clarified post-install onboarding copy.
- Template source: catalog joomla-branded-extension-classes, template id installer-script, target script.php.
- Manual substitutions: joomla_element=pkg_wtllms; language prefix PKG_WTLLMS; minimum compatibility Joomla 5.0.0 and PHP 8.1.0; WT LLMs-specific post-install text; donor EnablePlugin() removed.
- Version state: package, component, system plugin, webservices plugin, and .webtolk/build/*.json declare the public release version 1.0.0.
- Verification: php -l script.php; XML parse for package/component/plugin manifests; Phing release build; packaged-manifest/scriptfile guard; forbidden-entry archive guard; git diff --check.
- Runtime note: Joomla install/update and browser/runtime verification were not rerun for this exact delivery slice.

## pkg-wtllms-1.0.0-beta4-selector-refinement-builder-cleanup-2026-07-07

- Stage: release.
- Package: `.packages/pkg_wtllms_1.0.0-beta4.zip`.
- SHA256: `B4BF089BF9B2FBA40034FE8F931CA0FA61984BB390F7C43684D512AE2E01A48D`.
- Size: `106620` bytes.
- Scope: formalize the July 6 selector-refinement work and the July 7 builder-service duplication cleanup as the next beta release.
- Code change: `plg_system_wtmdsitealternateversion` now supports `preserve_selectors`, stops blanket form stripping, and keeps protected business-content subtrees ahead of cleanup selectors.
- Code change: `JsonBuilderService` and `TxtBuilderService` now share `BuilderSupportService` for profile loading, URL normalization, text normalization, list splitting, and repeatable-row normalization while preserving TXT-only JSON-list decoding behavior.
- Build change: `.webtolk/build/package.config.json` now excludes root scratch files `tmp-*.md`, `__tmp_*.py`, and `demo-j5-*.png` from the installable ZIP.
- Version change: package, component, system plugin, webservices plugin, and `.webtolk/build/*.json` now declare `1.0.0-beta4`.
- Verification: PHP lint for touched service/plugin files; XML parse for four manifests; Phing release build; archive scratch-file guard; `git diff --check` with only standard CRLF warnings.
- Runtime note: Joomla install/update and browser/runtime verification were not rerun in this beta4 delivery slice.
 ID
`pkg-wtllms-0.1.2-flat-package-layout-2026-06-16`

### Summary
Changed the `pkg_wtllms` package to use flat child extension directories and verified the package installs on Joomla 6.1.0.

### Main Changes
- Changed `pkg_wtllms/pkg_wtllms.xml` from `<files folder="packages"><file ...>` child archive entries to `<files><folder ...>` child directory entries.
- Bumped package, component, plugin, build configs, and `scripts/build-package.ps1` to `0.1.2`.
- Updated project context, architecture, platform-readiness, assurance, release, and evolve artifacts to record the package-layout contract.

### Verified Package
`.packages/package-final-75945df0/pkg_wtllms_0.1.2.zip`

SHA256: `D7112867336A6904547E5222D6C4ADB3216AFE019A974666D06DF7A8BAF91B2E`

### Verification
- PHP syntax checks passed.
- XML parse checks passed.
- Package content listing passed for the flat child-directory layout.
- Local Joomla 6.1 `PackageAdapter::copyBaseFiles()` confirms directory child entries are installed directly.
- Browser installer update passed on Joomla 6.1.0.
- Installed package, component, and plugin versions are `0.1.2`.
- Component admin form opened and `llms.txt` status reported DB/file match.
- Frontend `/llms.txt` and `/llms.json` checks passed.

## Historical 0.1.1 Patch

### Patch

## pkg-wtllms-1.0.0-public-release-2026-07-09

- Stage: release.
- Package: .packages/pkg_wtllms_1.0.0.zip.
- SHA256: $hash.
- Size: $size bytes.
- Scope: ship the public 1.0.0 release with selector refinement, shared builder cleanup, the package-level Joomla installer script, and clarified post-install onboarding copy.
- Template source: catalog joomla-branded-extension-classes, template id installer-script, target script.php.
- Manual substitutions: joomla_element=pkg_wtllms; language prefix PKG_WTLLMS; minimum compatibility Joomla 5.0.0 and PHP 8.1.0; WT LLMs-specific post-install text; donor EnablePlugin() removed.
- Version state: package, component, system plugin, webservices plugin, and .webtolk/build/*.json declare the public release version 1.0.0.
- Verification: php -l script.php; XML parse for package/component/plugin manifests; Phing release build; packaged-manifest/scriptfile guard; forbidden-entry archive guard; git diff --check.
- Runtime note: Joomla install/update and browser/runtime verification were not rerun for this exact delivery slice.

## pkg-wtllms-1.0.0-beta4-selector-refinement-builder-cleanup-2026-07-07

- Stage: release.
- Package: `.packages/pkg_wtllms_1.0.0-beta4.zip`.
- SHA256: `B4BF089BF9B2FBA40034FE8F931CA0FA61984BB390F7C43684D512AE2E01A48D`.
- Size: `106620` bytes.
- Scope: formalize the July 6 selector-refinement work and the July 7 builder-service duplication cleanup as the next beta release.
- Code change: `plg_system_wtmdsitealternateversion` now supports `preserve_selectors`, stops blanket form stripping, and keeps protected business-content subtrees ahead of cleanup selectors.
- Code change: `JsonBuilderService` and `TxtBuilderService` now share `BuilderSupportService` for profile loading, URL normalization, text normalization, list splitting, and repeatable-row normalization while preserving TXT-only JSON-list decoding behavior.
- Build change: `.webtolk/build/package.config.json` now excludes root scratch files `tmp-*.md`, `__tmp_*.py`, and `demo-j5-*.png` from the installable ZIP.
- Version change: package, component, system plugin, webservices plugin, and `.webtolk/build/*.json` now declare `1.0.0-beta4`.
- Verification: PHP lint for touched service/plugin files; XML parse for four manifests; Phing release build; archive scratch-file guard; `git diff --check` with only standard CRLF warnings.
- Runtime note: Joomla install/update and browser/runtime verification were not rerun in this beta4 delivery slice.
 ID
`pkg-wtllms-0.1.1-llms-txt-drift-status-2026-06-16`

### Summary
Added a component-owned `llms.txt` database/root-file drift status in the administrator edit form and bumped release naming to semver-compatible `0.1.1`.

### Main Changes
- Added `DocumentModel::getLlmsTxtFileStatus()` for exact DB/file content comparison.
- Added administrator `llms.txt` status alert rendering before the textarea.
- Added language strings for missing, different, in-sync, and unreadable file states.
- Persisted the project release versioning rule in `.webtolk/rules/base.md`.
- Bumped package, component, plugin and build config versions to `0.1.1`.
- Rebuilt package `.packages/package-final-a4a64fa2/pkg_wtllms_0.1.1.zip`.

### Verified Package
`.packages/package-final-a4a64fa2/pkg_wtllms_0.1.1.zip`

SHA256: `69BC12BB73670012B63B4233B2FE37F2E10375A918BEA4C907BF42EED3FA47DF`

### Verification
- PHP syntax checks passed.
- XML parse checks passed.
- Package content listing passed.
- Browser package install/update passed on Joomla 6.1.0.
- Component admin save/generate passed.
- Frontend `/llms.txt` and `/llms.json` current/changed checks passed.
- Joomla content history rows for current/changed versions passed.
- Latest rebuild archive listing passed; package and child manifests were extracted and checked for `creationDate` and `author`.
- `0.1.1` PHP syntax checks passed.
- `0.1.1` XML parse checks passed.
- `0.1.1` archive listing and SHA256 checks passed.
- Browser installer update passed on Joomla 6.1.0.
- Admin form displayed `different`, `missing`, and `in_sync` `llms.txt` status states.
- Frontend `/llms.txt` and `/llms.json` checks passed after generation.

## Historical 0.1.27 Patch

### Patch

## pkg-wtllms-1.0.0-public-release-2026-07-09

- Stage: release.
- Package: .packages/pkg_wtllms_1.0.0.zip.
- SHA256: $hash.
- Size: $size bytes.
- Scope: ship the public 1.0.0 release with selector refinement, shared builder cleanup, the package-level Joomla installer script, and clarified post-install onboarding copy.
- Template source: catalog joomla-branded-extension-classes, template id installer-script, target script.php.
- Manual substitutions: joomla_element=pkg_wtllms; language prefix PKG_WTLLMS; minimum compatibility Joomla 5.0.0 and PHP 8.1.0; WT LLMs-specific post-install text; donor EnablePlugin() removed.
- Version state: package, component, system plugin, webservices plugin, and .webtolk/build/*.json declare the public release version 1.0.0.
- Verification: php -l script.php; XML parse for package/component/plugin manifests; Phing release build; packaged-manifest/scriptfile guard; forbidden-entry archive guard; git diff --check.
- Runtime note: Joomla install/update and browser/runtime verification were not rerun for this exact delivery slice.

## pkg-wtllms-1.0.0-beta4-selector-refinement-builder-cleanup-2026-07-07

- Stage: release.
- Package: `.packages/pkg_wtllms_1.0.0-beta4.zip`.
- SHA256: `B4BF089BF9B2FBA40034FE8F931CA0FA61984BB390F7C43684D512AE2E01A48D`.
- Size: `106620` bytes.
- Scope: formalize the July 6 selector-refinement work and the July 7 builder-service duplication cleanup as the next beta release.
- Code change: `plg_system_wtmdsitealternateversion` now supports `preserve_selectors`, stops blanket form stripping, and keeps protected business-content subtrees ahead of cleanup selectors.
- Code change: `JsonBuilderService` and `TxtBuilderService` now share `BuilderSupportService` for profile loading, URL normalization, text normalization, list splitting, and repeatable-row normalization while preserving TXT-only JSON-list decoding behavior.
- Build change: `.webtolk/build/package.config.json` now excludes root scratch files `tmp-*.md`, `__tmp_*.py`, and `demo-j5-*.png` from the installable ZIP.
- Version change: package, component, system plugin, webservices plugin, and `.webtolk/build/*.json` now declare `1.0.0-beta4`.
- Verification: PHP lint for touched service/plugin files; XML parse for four manifests; Phing release build; archive scratch-file guard; `git diff --check` with only standard CRLF warnings.
- Runtime note: Joomla install/update and browser/runtime verification were not rerun in this beta4 delivery slice.
 ID
`pkg-wtllms-0.1.27-public-urls-remove-last-generation-result-2026-06-23`

### Summary
Closed audit points 9, 11, and 12 by returning public URLs from document generation, removing `last_generation_result` from the active contract, and normalizing generated URLs through Joomla site routing.

### Main Changes
- Added `PublicUrlService` for generated root-file URLs, menu item routes, and internal/manual site URL normalization.
- Changed administrator and REST document generation to return public URLs instead of server filesystem paths.
- Removed `last_generation_result` from the administrator/API document model contract, install SQL, and content-history ignore map.
- Removed dead unreleased generation helper methods left over before the admin-first API rewrite.
- Bumped package/component/plugin/build metadata to `0.1.27`.

### Verified Package
`.packages/package-final-direct-0.1.27/pkg_wtllms_0.1.27.zip`

SHA256: `2593DB397167AE68357748193CC847A4706D522D29C5FB30F7E012DDDBF580FE`

### Verification
- PHP syntax checks passed.
- Package build/archive/hash checks passed.
- Browser package install/update passed on Joomla 6.1.0.
- Administrator `Generate Files` now reports public URLs.
- REST document read/generate passed and no longer exposes `last_generation_result`.
- Frontend `/llms.json` contains public `ai_files`.
- Temporary menu item page smoke proved router-based canonical URL generation and was cleaned up.

## 2026-06-28 Main Dashboard View

### Main Changes
- Added `view=main` as the default WT LLMs administrator entry screen and the first submenu item.
- Added a JL Sitemap-inspired dashboard template with a large generation action and separate preview cards for `llms.txt` and `llms.json`.
- Added file-metadata helpers so the dashboard can show generation date and size labels directly from current root files.
- Added a dedicated `MainController` generation task that reuses the existing root-file generation pipeline.

### Verified Package
`.packages/pkg_wtllms_0.1.27.zip`

SHA256: `4C0A77B0F74662F0316316A3E2FEE47D4E426544A71ADBF64C9FA54CAF6FA100`

### Verification
- PHP syntax checks passed.
- Package build/archive/hash checks passed.
- Joomla CLI install passed on `joomla.local`.
- Installed component files include the new dashboard controller, view, and template.
- Installed menu order on the stand is `Main`, `Profile`, `llms.txt`, `llms-full.txt`, `llms.json`, with nested `Intents`, `Pages`, `Import`.

## 2026-06-28 Main Dashboard Layout Refinement

### Main Changes
- Refined the dashboard layout to a full-width top generate row and a three-card second row.
- Removed card rounding.
- Replaced the `llms-full.txt` file-metadata card with a future-versions placeholder card without preview.

### Verified Package
`.packages/pkg_wtllms_0.1.27.zip`

SHA256: `37AC238FDE33C1E6EBE7AB3D29A6E1681C2B4724418AA4F1B9FF39DF245D938C`

### Verification
- PHP syntax checks passed.
- Joomla CLI reinstall passed on `joomla.local`.
- Installed template/style guards confirm the refined row layout and `llms-full.txt` placeholder behavior.

## 2026-06-28 Main Dashboard Custom CSS Removal

### Main Changes
- Removed the remaining inline/custom CSS helper from `Main/HtmlView.php`.
- Replaced the last dashboard-specific custom classes in `tmpl/main/default.php` with Joomla/Bootstrap utility classes.

### Verified Package
`.packages/pkg_wtllms_0.1.27.zip`

SHA256: `45EE940D684242728F23E98D2CFF5396ACCA8381E943077A659B46E95813C196`

### Verification
- PHP syntax checks passed.
- Joomla CLI reinstall passed on `joomla.local`.
- Installed file guards confirm the dashboard no longer injects custom CSS and no longer ships `wtllms-dashboard*` classes.

## 2026-06-28 Main Dashboard Placeholder Opacity Follow-up

### Main Changes
- Removed `bg-light` from the non-clickable `llms-full.txt` placeholder card.
- Left the placeholder on the same `card` surface as the other tiles and reduced it with conditional `opacity-50`.

### Verified Package
`.packages/pkg_wtllms_0.1.27.zip`

SHA256: `A349254363710F8C6AAF93874B9EDCA04942E814A1B7E31D5DA8447982522F7B`

### Verification
- PHP syntax checks passed.
- Joomla CLI reinstall passed on `joomla.local`.
- Installed template guard confirms the placeholder card no longer uses `bg-light`.

## 2026-06-28 Main Dashboard btn-success Text Follow-up

### Main Changes
- Removed the inner `h4`, `.small`, and `gap-1` text styling from the top generate button.
- Left the button itself on the same standard `btn-success` surface.

### Verified Package
`.packages/pkg_wtllms_0.1.27.zip`

SHA256: `162322B0B2423C6962DC19E1ED2605A3386B0CBF0AADAA3C0A66E19F8DA77FB8`

### Verification
- PHP syntax checks passed.
- Joomla CLI reinstall passed on `joomla.local`.
- Source, packaged, and installed template guards confirm the button now uses plain text elements inside `btn-success`.

## 2026-06-28 Toolbar Generate Cleanup

### Main Changes
- Removed the shared `document.generate` toolbar action from `DocumentEditView`.
- Removed the obsolete `allowGenerate` override from `Llmsfull\HtmlView`.
- Kept generation only in dashboard `view=main` through `main.generate`.

### Verified Package
`.packages/pkg_wtllms_0.1.27.zip`

SHA256: `0FE9CF1F64CD4A1B23FA78BA83DF613BBE7A46A9848F767EF035FF119DC3717D`

### Verification
- PHP syntax checks passed.
- Joomla CLI reinstall passed on `joomla.local`.
- Source, packaged, and installed guards confirm `document.generate` is gone and `main.generate` remains only in the dashboard.

## 2026-07-09 Public Release Publication Metadata

### Main Changes
- Published WT LLMs in SW JProjects with bilingual SEO fields, screenshots, release metadata, and changelog rows.
- Embedded the published update/changelog XML endpoints into `pkg_wtllms.xml`.
- Rebuilt the stable package so the public `1.0.0` archive matches the live publication metadata.

### Verified Package
`.packages/pkg_wtllms_1.0.0.zip`

SHA256: `D029F6C29B7AF6C23B101557A2A0EFCDF3AE98DA02BB72B6C913A9C305B9F184`

### Verification
- External SW JProjects project save, screenshot upload, and version save passed.
- Published update and changelog XML feeds returned HTTP `200`.
- Rebuilt ZIP contains the expected `updateservers` and `changelogurl` nodes.

## 2026-07-11T11:47:00+04:00 - package rebuild
- Package: .packages/pkg_wtllms_1.0.0.zip.
- SHA256: ED6147775029730EA2350B5A5B4714182687A94ECEDB120B0D38BDE423982760.
- Size: 119686 bytes.
- Build command: php E:\.agents\tools\phing-packager\phing-latest.phar -f phing.xml '3. Package release'.

## 2026-07-11T14:42:49+04:00 - WebTolk version file replacement
- Target: web-tolk.ru SW JProjects project 118, version 586.
- Action: replaced version file with .packages/pkg_wtllms_1.0.0.zip.
- Publication state after save: unpublished.
- SHA256: ED6147775029730EA2350B5A5B4714182687A94ECEDB120B0D38BDE423982760.
- Size: 119686 bytes.

## 2026-07-11T15:27:49+04:00 - installer auto-enable patch

Changed:
- Added install-only auto-enable installer scripts to `plg_system_wtmdsitealternateversion` and `plg_system_wtllmsadminmenu`.
- Added plugin manifest `scriptfile` declarations for both system plugins.
- Rebuilt package `.packages/pkg_wtllms_1.0.0.zip` SHA256 `B29760DA146531A7DB4F372FCD199C181B63B326E69688A185FB5A6539AD75E1`, size `121971` bytes.

Compatibility:
- No database schema change.
- No REST route or generated AI-file contract change.
- Updates intentionally do not re-enable disabled system plugins.

## 2026-07-11T15:37:05+04:00 - WebTolk upload patch evidence

Delivered:
- SW JProjects version `586` now serves `.packages/pkg_wtllms_1.0.0.zip` SHA256 `B29760DA146531A7DB4F372FCD199C181B63B326E69688A185FB5A6539AD75E1`, size `121971` bytes.
- Version state remains unpublished.

## pkg-wtllms-1.0.0-jed-checker-cleanup-2026-07-11

- Stage: release.
- Package: .packages/pkg_wtllms_1.0.0.zip.
- SHA256: $hash.
- Size: $size bytes.
- Scope: JED Checker cleanup after local joomla.local administrator scan: manifest metadata, package child-folder method cleanup, GPL headers, language keys/EOL, and plugin-owned breadcrumb home label.
- Joomla Manual check: local Manual package example uses method="upgrade" on the package root only; child constituent entries use type/id/group without method.
- Verification: PHP lint for touched PHP files, XML parse for five manifests, PhpStorm inspections/errors-only checks, archive content guards, and final browser JD Checker run.
- Final JED Checker: XML manifests, XML links, XML license, GPL headers, _JEXEC, framework, error_reporting, encoding, and language files pass. One JAMSS false-positive notice remains on $this->assertAccess(self::ACTION_MANAGE);.

## 2026-07-11T16:28:19+04:00 - package rebuild after DocBlock text cleanup

- Rebuilt .packages/pkg_wtllms_1.0.0.zip with the latest DocBlock text cleanup included.
- SHA256: $hash.
- Size: $size bytes.
- Build command: php E:\.agents\tools\phing-packager\phing-latest.phar -f phing.xml "3. Package release".
- Archive guard passed: package child plugin folders do not contain method="upgrade"; WebTolk manifest email is present; malformed spaced-letter DocBlock text is absent; corrected protected-attribute DocBlock text and RU home language key are present.

## pkg-wtllms-1.0.0-rest-schema-field-parity-toolbar-options-2026-07-11

- Scope: public schema parity for existing REST fields and restoration of the component Options toolbar button across WT LLMs admin views.
- Code change: SchemaDescriptorService documents profile.language, profile.site, intent.ordering, and page.ordering.
- UI change: all active administrator views add ToolbarHelper::preferences('com_wtllms') behind core.admin.
- Verification: PHP lint, direct schema service check, git diff --check, package rebuild, and ZIP guards passed.
- Package: .packages/pkg_wtllms_1.0.0.zip, SHA256 598EC58E92CD22598829E7F91D55F567F076239886E06E53445E3C95D5ED3761, size 126250 bytes.

### Follow-up 2026-07-11T18:11:06+04:00

- Added schema authentication block for Joomla user API token REST usage.
- Refined llms.txt authoring guidance for concise summaries and curated canonical links instead of mechanical structured-data dumps.
- Rebuilt .packages/pkg_wtllms_1.0.0.zip, SHA256 598EC58E92CD22598829E7F91D55F567F076239886E06E53445E3C95D5ED3761, size 126250 bytes, and verified the public schema on joomla.local.

## 2026-07-11T18:58:00+04:00 - Dashboard AI-agent prompt

Patch id: pkg-wtllms-1.0.0-dashboard-ai-agent-prompt-2026-07-11. Adds dashboard prompt UI, localized prompt payloads, copy JS media asset, and package/runtime verification evidence.

## 2026-07-11T23:06:34+04:00 - Package Delivery Patch
- Package: .packages/pkg_wtllms_1.0.0.zip.
- SHA256: D241F4FDB534F83BD3DE2A7032A9693259FE564AAA665593FBF00681913C80B9.
- Size: 141172 bytes.
- Built by shared phing-packager target: 3. Package release.
