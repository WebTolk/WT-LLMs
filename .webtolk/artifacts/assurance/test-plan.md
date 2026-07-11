# Test Plan

## 2026-07-11 - Joomla 6 PHPDoc and controller necessity

- Load Joomla 6 core and current Coding Standards DocBlock guidance.
- Scan every active payload class/member with AST and PHP_CodeSniffer.
- Add missing class, property, constant, and method blocks without changing signatures.
- Run repeat missing-comment audit, IDE inspections, full PHP lint, and package guard.
- Compare FormController/AdminController inference with WT LLMs task names and model mapping.
- Trace REST routes through API controller to administrator models.
- Rebuild/update demo-j5, smoke admin add/list tasks, run temporary REST CRUD, and restore collection counts.

## 2026-07-11 - llms.txt administrator menu regression

- Compare llms.txt and Profile view classes for menu-state mutations.
- Remove the llms.txt-only `hidemainmenu` assignment.
- Run IDE inspection/build, source search, and PHP lint.
- Rebuild/update demo-j5 and compare rendered main-menu visibility on both URLs.

## 2026-07-11 - explicit llms.txt authoring contract

- Add explicit manual-content rules to `llmstxt_fields.llms_txt.guidance`.
- Run PhpStorm inspection/build and PHP lint.
- Rebuild the same-version package and record its new hash.
- Update demo-j5 through Joomla administrator.
- Fetch the unauthenticated public schema and verify the exact returned guidance.

## 2026-07-11 - demo-j5 content fill and regeneration correction

- Remove Generate from llms.txt and llms.json toolbars while retaining dashboard generation.
- Correct success-message formatting and dashboard file metadata mapping.
- Compare every public-schema resource field with the real administrator/REST form contract.
- Crawl the external stand and record its real content sections before creating data.
- Populate Profile, llms.txt, Import, Intents, and Canonical Pages through authenticated REST.
- Regenerate through the administrator dashboard.
- Verify public files, counts, references, URL host normalization, uniqueness, and every canonical URL response.
- Rebuild the same `1.0.0` package, update demo-j5, and persist package/runtime evidence.

## 2026-07-11 - demo-j5 full lifecycle and CRUD assurance

- Verify exact package SHA256 before touching the public stand.
- Remove the installed beta package, clean-install `1.0.0`, update with the same ZIP, remove after populated tests, and final-reinstall.
- Exercise administrator Profile, llms.txt, Import, Intent, and Canonical Page create/read/update/delete capabilities supported by each resource.
- Exercise authenticated REST singleton GET/PATCH and collection/item POST/GET/PATCH/DELETE.
- Verify protected/public route authorization, content negotiation, removed routes, and invalid JSON/body handling.
- Generate through administrator `main.generate`; validate public text and JSON payloads against saved Admin and REST markers.
- Temporarily enable Markdown alternate, verify query and Accept triggers plus head discovery, then restore disabled state.
- Remove all test collection rows and finish with clean-install singleton defaults plus regenerated public files.
- Record browser fallback, findings, residual risks, final stand state, and release recommendation.

## 2026-07-09 - 1.0.0 stable release packaging

- Align package/component/system-plugin/webservices-plugin manifests and `.webtolk/build/*.json` on `1.0.0`.
- Keep the beta4 source payload unchanged while formalizing it as the stable release line.
- Build `.packages/pkg_wtllms_1.0.0.zip` through the shared Phing packager.
- Verify package hash/size and inspect the archive for forbidden local and scratch files.
- Verify all four manifest versions inside the ZIP are `1.0.0`.
- Run touched PHP lint for the shared builder-helper files and Markdown system plugin.
- Run `git diff --check`.
- Update implementation, assurance, release, orchestration, context, cursor, evolve, and log artifacts with the final stable package evidence.
- Do not claim Joomla install/runtime proof in this slice unless that verification is actually executed.


## 2026-07-07 - 1.0.0-beta4 selector refinement and builder cleanup release

- Align package/component/system-plugin/webservices-plugin manifests and `.webtolk/build/*.json` on `1.0.0-beta4`.
- Keep the selector-refinement payload in the release line and verify the build still reflects `preserve_selectors` plus refined cleanup behavior.
- Keep the shared `BuilderSupportService` refactor in the release line and verify touched PHP files remain syntax-clean.
- Expand package exclusions so root scratch files do not enter the installable ZIP.
- Build `.packages/pkg_wtllms_1.0.0-beta4.zip` through the shared Phing packager.
- Verify package hash/size and inspect the archive for forbidden scratch files.
- Parse package/component/plugin manifests as XML.
- Run `git diff --check`.
- Update implementation, assurance, release, orchestration, context, cursor, evolve, and log artifacts with the final beta4 package evidence.
- Do not claim Joomla install/runtime proof in this slice unless that verification is actually executed.


## 2026-07-04 - 1.0.0-beta3 head-only LLM discovery

- Verify the regression on `https://demo-j5.web-tolk.ru/`: `.wt-llms-page-links` appears in visible page body before the fix.
- Remove visible body output from `plg_system_wtmdsitealternateversion` and remove plugin params `add_llms_page_links` / `llms_page_links_position`.
- Keep discovery links in HTML `<head>` only: Markdown alternate, `/llms.txt` as `rel="llms-txt"`, `/llms-full.txt` as alternate text/plain, and `/llms.json` as alternate application/json.
- Align package, component, plugin, and `.webtolk/build/*.json` versions on `1.0.0-beta3`.
- Run PhpStorm searches/inspections for removed tokens, plugin PHP, and manifests.
- Run PHP lint for active payload PHP files and parse XML manifests.
- Build `.packages/pkg_wtllms_1.0.0-beta3.zip` through shared Phing packager with `phing.xml`.
- Inspect the ZIP for version alignment, forbidden local metadata absence, removed visible-link tokens absence, and expected head-link code presence.
- Install the ZIP on `https://demo-j5.web-tolk.ru/` through authenticated Joomla administrator installer endpoint using standard `codex` credentials.
- Verify frontend DOM has no `.wt-llms-page-links` body block and head contains the four discovery links.
- Verify REST and public AI files on `demo-j5`: public schema, authenticated profile, `/llms.txt`, `/llms-full.txt`, `/llms.json`, `/?markdown=1`, and `Accept: text/markdown`.
- Update implementation, assurance, release, orchestration, context, cursor, evolution, and log artifacts.

## 2026-07-01 - Version bump to 1.0.0-beta1

- Verify active package/component/plugin manifests and `.webtolk/build/*.json` are aligned on `1.0.0-beta1`.
- Build `.packages/pkg_wtllms_1.0.0-beta1.zip` with the project `phing.xml` bridge and shared Phing packager.
- Inspect the package archive for required payload files.
- Inspect the package archive for forbidden project-local files: `.webtolk/`, `.idea/`, `.serena/`, `.git/`, `.packages/`, and `phing.xml`.
- Verify manifest versions inside the ZIP are `1.0.0-beta1`.
- Run PHP syntax checks over active package PHP files.
- Parse package/component/plugin XML manifests.
- Run `git diff --check`.
- Update release, implementation, assurance, context, evolution, and log artifacts with the package path and SHA256.

## 2026-07-01 - API controller consolidation

- Use PhpStorm MCP/Serena to inspect API route map, API controllers, and component ACL.
- Compare WT LLMs controller shape with local Joomla core API router and `com_content` API controller usage.
- Verify no per-entity ACL scopes exist before removing entity-specific API controllers.
- Replace route-bound API controllers with one `WtllmsController`.
- Run PHP lint for changed PHP files.
- Run PhpStorm inspection for the new API controller and webservices plugin.
- Build package with shared Phing packager through the repository-relative `phing.xml` bridge.
- Inspect package archive: new controller present, deleted API controllers absent, project-local `phing.xml`, `.idea/`, and `.serena/` absent.
- Install the rebuilt ZIP through Joomla administrator browser installer.
- Verify installed `PLG_WEBSERVICES_WTLLMS` is enabled and public schema returns HTTP 200.
- Fill profile, document, import, intent, and canonical page through REST API.
- Run administrator dashboard `main.generate` as the only generation action.
- Verify `/llms.txt` and `/llms.json` contain the initial REST data.
- Edit profile, document, intent, and page through REST API.
- Run administrator dashboard `main.generate` again.
- Verify `/llms.txt` and `/llms.json` contain edited values and no longer contain the initial intent title or initial page URL.

## 2026-07-01 - Audit-fix cleanup

- Verify PhpStorm inspections report no errors for `ProfileModel`, `DocumentModel`, and `script.php`.
- Verify `DocumentModel::generateApiDocument()` no longer exists and no active source references it.
- Verify installer postflight enables `plugin/webservices/wtllms` only for `install`, not for update.
- Verify `phing.xml` imports the shared packager through `../../.agents/tools/phing-packager/build.xml`.
- Build package with Phing.
- Inspect package archive to confirm `.idea/`, `.serena/`, `.git/`, `.packages/`, `.webtolk/`, `phing.xml`, and old API `DocumentController.php` are absent.

## 2026-06-29 - REST auth route-defaults cleanup

- Enable Joomla debug temporarily on `joomla.local` to capture the protected unauthenticated REST failure.
- Compare WT LLMs webservices route defaults against Joomla core webservices route definitions.
- Patch only WT LLMs webservices route defaults, preserving public `llms.json/schema`.
- Run PhpStorm build diagnostics for `plg_webservices_wtllms/src/Extension/Wtllms.php`.
- Run `php -l` for the changed webservices plugin file.
- Build package with the shared Phing packager.
- Install the rebuilt package through the Joomla administrator browser installer.
- Verify installed route defaults on the test stand.
- Verify unauthenticated protected `/api/index.php/v1/wtllms/profile` returns a controlled Joomla API auth response.
- Verify public `/api/index.php/v1/wtllms/llms.json/schema` returns HTTP 200.
- Verify removed legacy `/api/index.php/v1/wtllms/schema` returns HTTP 404.
- Verify authenticated `/api/index.php/v1/wtllms/profile` still returns HTTP 200.
- Restore Joomla debug settings after diagnosis.

## 2026-06-29 - P3 toolbar-generate language key cleanup and artifact reconciliation

- Use PhpStorm MCP to verify `COM_WTLLMS_TOOLBAR_GENERATE` occurrences before and after cleanup.
- Use PhpStorm MCP to verify `COM_WTLLMS_TOOLBAR_PREVIEW` still has an active template usage.
- Use PhpStorm MCP to reconcile P1 state: `document.generate` references, `main.generate` references, and controller `generate()` methods.
- Run PhpStorm build diagnostics for changed language files.
- Build the package with the shared Phing packager.
- Inspect package archive language files to confirm the removed key is absent.
- Install the rebuilt package through Joomla administrator browser installer.
- Inspect installed EN/RU language files on `joomla.local` to confirm the removed key is absent and preview key remains.
- Validate `.webtolk/evolutions/cursor.json` after artifact updates.

## 2026-06-29 - P2 API administrator model bridge cleanup

- Verify source architecture with PhpStorm MCP: no `Webtolk\Component\Wtllms\Api\Model` references, no `com_wtllms/api/src/Model/*.php` files, and the `llms.json/schema` route remains registered.
- Run PhpStorm build/inspections for changed PHP files and resolve any errors.
- Run `php -l` on changed PHP files.
- Build the Joomla package ZIP with the shared Phing packager.
- Inspect the ZIP to confirm API models are absent and schema/webservices/script files are present.
- Install the package through the Joomla administrator browser installer path on `joomla.local`.
- Verify installed payload cleanup: obsolete `api/components/com_wtllms/src/Model` is gone and installed controllers contain the administrator-model bridge.
- Runtime-smoke public schema endpoint unauthenticated.
- Runtime-smoke protected REST endpoints with Basic Auth: `/profile`, `/document`, `/import`, `/intents`, and `/pages`. REST file generation is no longer part of the active contract.
- Verify generated frontend `/llms.json` remains valid JSON and includes the expected generated fields.

## 2026-06-28 - llms.json multiline rule arrays before plugin trigger
- Verify `JsonBuilderService` no longer normalizes multiline rule fields after `onWtllmsBeforeGenerateJson`.
- Verify one explicit pre-trigger helper populates `ai_usage_guidelines`, `do_not_claim`, `preferred_sources`, and `fallback_behavior`.
- Verify package/component/plugin manifests and `.webtolk/build/*.json` are aligned on `0.1.30`.
- Rebuild `.packages/pkg_wtllms_0.1.30.zip`.
- Install the rebuilt package on `joomla.local`.
- Run administrator dashboard generation instead of REST generation.
- Verify installed `administrator/components/com_wtllms/src/Service/JsonBuilderService.php` contains `applyMultilineRuleFields()` and no `normalizeMultilineRuleFields()`.
- Verify disk and HTTP `/llms.json` expose `fallback_behavior` as an array with one item per stored line.
- Verify residual import behavior is unchanged: raw JSON override remains passthrough and does not repair custom imported JSON.

## 2026-06-23 - Audit point 6 malformed JSON handling
- Verify `JsonControllerTrait` uses strict JSON decoding with `JSON_THROW_ON_ERROR`.
- Verify malformed JSON no longer degrades to `[]`.
- Verify empty raw body is rejected for WT LLMs REST write actions.
- Verify top-level JSON arrays/scalars are rejected for WT LLMs REST write actions.
- Verify empty object `{}` is rejected for WT LLMs REST write actions.
- Verify invalid request input branches no longer call `sendJson(..., 400)` style body-only responses.
- Rebuild `.packages/pkg_wtllms_0.1.25.zip`.
- Install the rebuilt package through Joomla administrator browser installer on `joomla.local`.
- Verify malformed JSON against:
  - `PATCH /api/index.php/v1/wtllms/profile`;
  - `PATCH /api/index.php/v1/wtllms/llms.txt`;
  - `POST /api/index.php/v1/wtllms/intents`;
  - `POST /api/index.php/v1/wtllms/pages`.
- Verify each malformed/invalid-body request returns:
  - `HTTP 400`;
  - `Content-Type: application/json; charset=utf-8` or the effective Joomla API JSON error type chosen by the implementation;
  - a clear message explaining the request-body problem.
- Verify valid write requests still succeed with the expected success payloads.

## 2026-06-23 - Audit point 5 public force_update removal
- Verify `plg_system_wtmdsitealternateversion/src/Extension/WtMdSiteAlternateVersion.php` no longer reads `force_update` from public input in `handleAfterRender()`.
- Verify canonical and alternate Markdown URL helpers still strip `force_update`.
- Rebuild `.packages/pkg_wtllms_0.1.25.zip`.
- Install the rebuilt package through Joomla administrator browser installer on `joomla.local`.
- Temporarily enable the installed system plugin.
- Verify `?markdown=1` and `?markdown=1&force_update=1` both return `text/markdown`.
- Verify the two markdown responses are byte-identical.
- Restore the installed system plugin to disabled state after runtime smoke.

## 0.1.25 Import View And Audience Help
- Verify `jform[audience]` help text in Profile describes target audience of the site/store and gives concrete examples.
- Verify Profile form and REST ProfileController no longer expose or accept raw JSON override fields.
- Verify the new Import view renders before-form schema guidance, links to the public llms.json schema, and contains only the raw JSON override controls.
- Verify the admin menu nests Import under `llms.json` before Intents and Pages.
- Verify public `/api/index.php/v1/wtllms/llms.json/schema` includes `import_fields` and mismatch behavior text.
- Verify browser save of raw JSON override and REST Basic Auth generation output imported JSON plus enforced `ai_files`.
- Disable raw JSON override after smoke testing and regenerate final structured `/llms.json`.

## Static Checks
- PHP syntax check for all component and plugin PHP files.
- XML parse check for component, plugin, package, form, ACL, and config XML files.
- Guard search for stale Joomla 6 incompatible patterns: `setRegistry()`, typed `$typeAlias`, and `type="url"` custom link field.
- Guard release version alignment across package, component, plugin, build configs, and build script.
- Guard singleton form simplification for `0.1.3`: `alias`, `state`, and `language` must be absent from source/package form XML while model defaults remain present.

## Build Checks
- Build component child ZIP.
- Build renamed plugin child ZIP.
- Build package ZIP.
- Verify package archive contains `pkg_wtllms.xml`, package languages, and the expected child extension layout for the release.
- For `0.1.1`, expected child layout is `packages/com_wtllms.zip` and `packages/plg_system_wtmdsitealternateversion.zip`.
- For `0.1.2`, expected child layout is flat directories `com_wtllms/` and `plg_system_wtmdsitealternateversion/`.
- For `0.1.3`, expected child layout remains flat directories and `com_wtllms/admin/forms/document.xml` must not contain `alias`, `state`, or `language` fields.
- For `0.1.4`, expected child layout remains flat directories; package component manifest must use `files folder="admin"` and include `llmstxt`, `llmsfull`, and `llmsjson` view/templates plus SQL update `0.1.4.sql`.
- For `0.1.5`, expected child layout remains flat directories and changed view classes/language files must be present in both source and package trees.
- Verify child extension payloads contain expected manifests, language files, services, source files, SQL, forms, and templates.

## Joomla Runtime Checks
- Install package through Joomla administrator browser installer on fallback stand `http://joomla.local` / Joomla 6.1.0.
- Verify installed extensions: `COM_WTLLMS`, `PLG_SYSTEM_WTMDSITEALTERNATEVERSION`, `PKG_WTLLMS`.
- Open component admin form.
- Verify `0.1.3` admin form DOM does not render `jform_alias`, `jform_state`, or `jform_language`.
- Verify `0.1.4` admin views:
  - default component URL opens `llms.txt`;
  - `view=llmstxt`, `view=llmsfull`, and `view=llmsjson` open separately;
  - no `jform_title` field is rendered;
  - no `Save & Close` toolbar button is rendered;
  - layout has main `.col-lg-9` and side `.col-lg-3` columns.
- Verify administrator menu links point to the three separate views.
- Verify `0.1.5` preview toolbar links:
  - `view=llmstxt` has `Просмотреть` pointing to `/llms.txt`;
  - `view=llmsfull` has `Просмотреть` pointing to `/llms-full.txt`;
  - `view=llmsjson` has `Просмотреть` pointing to `/llms.json`;
  - each preview link uses `target="_blank"` and `rel="noopener noreferrer"`.
- Verify `llms.txt` status alert for root-file/database mismatch.
- Verify `llms.txt` status alert for missing root file.
- Verify `llms.txt` status alert after generation reports file/database match.
- Create/save/generate initial `llms.txt` and `llms.json`.
- Verify `/llms.txt` and `/llms.json` from frontend.
- Verify `/llms-full.txt` from frontend.
- Modify content, regenerate, and verify changed frontend files.
- Verify Joomla content history has both current and changed version notes.
- Update package through browser installer and re-check component/front/history.


## Checkpoint 2026-07-10T08:36:37+04:00 - llms-full stub cleanup

Checks: source search for `llms-full|llms_full|LLMS_FULL|Llmsfull|llmsfull|buildLlmsFull`; PHP syntax lint for changed files and active payload; installed DB column/history/menu verification; installed obsolete file path verification; `git diff --check`.

Exit gate: no active-source `llms-full` references except installer cleanup; PHP lint passes; installed DB has no removed columns/history/menu tails; obsolete installed files do not exist; no whitespace errors.

Browser/runtime checks still required after package rebuild: administrator update/install, main dashboard render, generate action, `/llms.txt`, `/llms.json`, REST `/v1/wtllms/document` GET/PATCH.

## 2026-07-10 final assurance checkpoint

Checks required for this cleanup slice:
- PHP syntax lint for all active component and plugin PHP files.
- Source/package/installed grep guards for old `Document*`, `llmsfull`, `llms_full_txt`, old table, old content type, old REST routes, and deprecated Joomla API markers.
- SQL guard for installer scripts: no SQL operations in PHP installer scripts; SQL operations only in SQL files.
- Package build and archive inspection for new MVC/service files and absent old files.
- Joomla clean-install verification on `joomla.local` with DB table/content type checks and REST route smoke.

## 2026-07-10T19:55:51+04:00 - full local cycle assurance plan
- Verify delivery artifact: rebuild package, inspect hash/size/archive, lint installer scripts, guard old markers.
- Verify lifecycle: clean install, same-ZIP update, package uninstall, final reinstall through Joomla administrator browser UI.
- Verify administrator CRUD: profile, llmstxt, import, intents, pages through real admin form actions and CSRF tokens.
- Verify REST CRUD: public schema, protected unauthenticated denial, authenticated singleton and list CRUD through Joomla API routes.
- Verify generation: admin main dashboard generation, public `/llms.txt`, public valid `/llms.json`, absent `/llms-full.txt`.
- Verify Markdown alternate: temporary plugin enable, head links, query/Accept/suffix Markdown output, restore disabled state.
- Verify static assurance: source old-marker guard, `git diff --check`, PhpStorm inspections, PHP lint all active PHP files.

## 2026-07-11T18:58:00+04:00 - Dashboard AI-agent prompt

Scope: static PHP/XML/JSON checks, package ZIP guards, browser installer update on joomla.local, dashboard DOM verification, copy-button behavior, dashboard generation smoke, and public AI-file checks.

## 2026-07-11T21:40:28+04:00 - Dashboard AI Prompt Details Overflow
- Static template check: PHP lint.
- IDE check: PhpStorm inspection/build on the dashboard template.
- Repository check: git diff --check for whitespace/control-character issues.
- Browser/runtime check: deferred unless a package reinstall/sync is requested for joomla.local.
