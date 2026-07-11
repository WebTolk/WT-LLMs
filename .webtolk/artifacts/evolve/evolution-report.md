# Evolution Report

## 2026-07-11 - Joomla PHPDoc and thin-controller retention

- Stable documentation rule: class constants follow Joomla core property-style blocks with summary, `@var`, and `@since`.
- Stable audit rule: PHPDoc completion requires AST coverage for constants and promoted-constructor parameters in addition to PHPCS missing-comment sniffs.
- Stable architecture rule: a thin or property-only Joomla controller is not dead code when the task dispatcher requires its concrete name.
- Stable REST rule: API independence must be traced at route/controller/model boundaries; independent REST routing does not make administrator task controllers removable.

## 2026-07-11 - Singleton administrator menu state

- Stable UI rule: WT LLMs singleton forms must not set `hidemainmenu`; they should preserve Joomla navigation consistently with Profile.
- Stable regression check: compare the rendered administrator navigation DOM between sibling singleton views, not only toolbar/source state.

## 2026-07-11 - Generated-prefix authoring contracts

- Stable schema rule: when a builder automatically prepends structural Markdown, the writable-field schema must name the generated blocks and explicitly state the first allowed manual heading level.
- Stable wording rule: avoiding duplication is not enough; schema guidance must separately prohibit generated H1/quote content and provide the required `##` starting form.

## 2026-07-11 - Generation UI and schema contract alignment

- Stable UI rule: the main dashboard is the sole administrator generation entrypoint; singleton file views must not reintroduce Generate toolbars.
- Stable controller rule: translated messages with substitution placeholders must use `Text::sprintf()` and the service result must not be discarded.
- Stable view-model rule: dashboard status arrays are contracts; model and view key names must be verified together and covered by rendered runtime checks.
- Stable schema rule: the public AI-agent schema must be mechanically compared with every writable form/API field before release.
- Stable content-fill rule: populate a live stand only from externally observed facts, then validate every generated canonical URL and intent reference.

## 2026-07-07 - Beta4 packaging and release-hash separation

- Stable packaging rule: package-root Joomla repositories need explicit scratch-file excludes when local screenshots, helper scripts, or temporary notes accumulate at the repository root.
- Stable release rule: a same-day release slice may need a second rebuild purely to clean leaked archive payload; archive inspection is a required truth signal, not an optional extra.
- Stable evidence rule: keep stand-verified release hashes distinct from the latest local package hash whenever local packaging moves ahead of runtime-installed proof.

## 2026-07-07 - Shared builder support layer

- Stable project rule: when `llms.txt` and `llms.json` share parsing or normalization behavior, define it once in a dedicated support helper instead of letting the two builders drift.
- Stable compatibility rule: if one builder intentionally supports a broader input shape than the other, keep that difference explicit at the call site instead of hiding it inside duplicated private helpers.
- Stable refactor rule: for this codebase, helper extraction can stay constructor-compatible by making the shared dependency optional and lazily instantiating it from the same DB/public-URL inputs.

## 2026-07-06 - Selector refinement for Markdown cleanup

- Stable cleanup rule: do not strip broad containers such as `form` before checking whether they are the actual content root for the current page type.
- Stable plugin rule: cleanup protection needs an explicit administrator surface; `preserve_selectors` is the durable escape hatch for mixed-content layouts such as JoomShopping product pages.
- Stable precedence rule: protected nodes and their descendants win over configured strip selectors and generic cleanup heuristics.
- Stable verification rule: for Markdown-alternate fixes, browser proof must compare the normal HTML page and the `.md` response, not only source or package state.
- Delivery lesson: a same-version local rebuild can still carry a materially different package hash on an unreleased/dirty continuation, so artifacts must distinguish release-verified hash from the latest local rebuilt hash.

## 2026-07-04 - Head-only LLM discovery replaces visible service block

- Stable product rule: LLM discovery links for this plugin belong in the HTML `<head>`, not in visible page body text.
- Superseded beta2 lesson: the optional `.wt-llms-page-links` service block is removed from the active product contract; future work must not reintroduce page-body LLM service links unless explicitly requested as a separate visible-content feature.
- Stable verification rule: head-link work must be checked in rendered browser DOM, not only by package/source search, because Joomla document rendering can diverge from source intent.
- Stand-operation lesson: when Playwright file upload redirects unexpectedly, an authenticated Joomla `com_installer` multipart POST with a fresh administrator token/cookie is an acceptable installer fallback and must be recorded with dashboard/runtime evidence.
- Reusable release rule reinforced: changing public discovery behavior requires a new package version and fresh hash; beta3 supersedes beta2 packages for this contract.

## 2026-07-02 - Optional LLM page links service block

- Stable UI rule: visible service links in page content must be opt-in even when related discovery links in `<head>` are enabled by default.
- Stable plugin-form rule: dependent placement options should use Joomla `showon` and stay hidden until the controlling output switch is enabled.
- Stable rendering rule: page-body service blocks should be inserted after final render in `onAfterRender`, while Markdown alternate responses must stay on their existing response-replacement path.
- Stand-operation lesson reinforced: runtime checks that temporarily alter plugin params must restore both params and enabled state, not only plugin enabled state.

## 2026-07-02 - llms-txt head discovery link

- Stable release rule reinforced: a public HTML head contract change is content behavior, so the package moved from `1.0.0-beta1` to `1.0.0-beta2` instead of reusing the previous package version/hash.
- Stable plugin rule: the `llms-txt` discovery link belongs beside the existing markdown alternate link in `onBeforeCompileHead`; it should not be emitted during markdown response rendering.
- Stand-operation lesson: the system plugin can be installed disabled by administrator choice; runtime checks may temporarily enable it, but must restore the original state after proof.
- Reusable verification: for head-link changes, source/package/installed payload checks are not enough; fetch a normal frontend HTML page and verify the rendered `<head>` output.

## 2026-07-01 - 1.0.0-beta1 release metadata bump

- Treat `1.0.0-beta1` as the current release baseline after the 2026-07-01 audit-fix and remote demo-j5 runtime fill.
- For future version-only release slices, update package/component/plugin manifests and all `.webtolk/build/*.json` metadata together before running Phing.
- Do not rewrite historical `.webtolk` package hashes when bumping version; append a new release entry with the new package path and SHA256.
- Latest archive-verified package: `.packages/pkg_wtllms_1.0.0-beta1.zip`, SHA256 `870ADEDE51A0699F8A1A5FA10058AC851D326F85E3FB3F6EB215EC1B092A1DA3`.

## 2026-07-01 - API controller consolidation

- Stable project rule: do not keep separate API controllers when they only wrap the same component-level ACL and delegate to the same administrator models.
- Stable Joomla rule reinforced: `ApiRouter::createCRUDRoutes()` is convenient, but explicit `Route` definitions are acceptable when one controller intentionally owns several transport tasks.
- Stable delivery rule: browser install can succeed while a webservices plugin remains disabled; package postflight may activate first-party REST plugins on initial install, but updates must preserve an administrator's explicit disabled state.
- Stand lesson: core API Basic Auth can drift independently of the package; record when it is enabled for REST testing and do not confuse it with extension payload behavior.
- Current invariant: file generation is single-entrypoint through administrator dashboard `main.generate`; REST writes data only.
- Stable packaging rule: project-local IDE and agent metadata (`.idea/`, `.serena/`) must be explicitly excluded when a project package config overrides shared packager defaults.

## 2026-06-29 - REST auth route-defaults cleanup

- Durable learning: for Joomla webservices plugins, keep route defaults aligned with core route definitions. Do not add custom route defaults such as `format` unless local Joomla core behavior has been checked.
- Durable learning: when a protected route and public route share a defaults array, PHP array union (`$defaults + ['public' => true]`) does not override existing keys; use an explicit override merge.
- Project rule impact: future WT LLMs route additions must preserve public schema explicitly and leave all other routes protected by default.
- Reusable layer update: no global Joomla rule update was made in this pass; the knowledge is recorded in project artifacts and cursor because the issue was project route metadata specific.

## 2026-06-29 - P3 toolbar-generate language key cleanup and artifact reconciliation

- Stable artifact rule: do not mark a cleanup TODO closed only because UI references are gone; if a callable controller path remains, the artifact must keep the task open or explicitly document the compatibility reason.
- Stable language rule: after toolbar/action cleanup, search both source and packaged/installed language files for orphan constants; keep language keys that still have template usage, such as `COM_WTLLMS_TOOLBAR_PREVIEW`.
- Stable release rule: even language-only cleanup changes the package hash; update context/cursor/release artifacts after rebuild and browser install.

## 2026-06-29 - P2 API administrator model bridge cleanup

- Stable project rule: WT LLMs REST API must not grow a parallel model layer when administrator models already expose the required operation contract; keep REST as controller transport plus ACL/request/response shaping.
- Stable Joomla update rule: if a package removes payload files or directories, add explicit installer `postflight()` cleanup because Joomla extension updates do not remove orphaned installed files automatically.
- Preserved invariant: public `GET /api/index.php/v1/wtllms/llms.json/schema` is a required AI-agent contract endpoint and must be guarded in future API simplifications.
- Reusable check: every API-surface reduction must verify source, package archive, installed payload, route registration, and runtime HTTP behavior.

## 2026-06-28 - 0.1.30 llms.json multiline rule arrays before trigger

- Stable project rule reinforced: if the owner rejects compatibility theater on a private pre-release line, remove the extra fallback layer instead of normalizing the same data twice.
- Reusable generator rule: multiline structured rule fields should be assembled once before extension events, so plugins receive the intended normalized shape rather than a half-built intermediate contract.
- Release-discipline lesson: when an unreleased version bump is interrupted, realign manifests and build configs before the next package build instead of carrying accidental version drift forward.

## 2026-06-28 - 0.1.29 nested office list and ISO generated_at

- Stable project rule reinforced: if a generated public artifact changes shape or formatting in a way consumers can observe, it is a patch release, not a same-version rebuild.
- Reusable rendering rule: text builders must not flatten structured contact groups into ad hoc delimiter strings when Markdown can express a proper nested list.
- Contract lesson: runtime field descriptors such as `generated_at` in the public schema must be updated in the same patch as the actual serializer, otherwise the published AI-agent contract drifts immediately.

## 2026-06-28 - 0.1.28 llms.txt fallback multiline formatting

- Stable project rule reinforced: content-affecting output changes are patch releases, not same-version rebuilds. The `llms.txt` formatting fix required a bump from `0.1.27` to `0.1.28`.
- Reusable rendering rule: profile fields that can legally store multiple lines must not be emitted through scalar row helpers in Markdown builders; use a helper that distinguishes one-line and multi-line cases.
- Stand-verification lesson: in this environment `php cli\\joomla.php extension:list` may lag behind the real installed state; installed manifest XML, `#__extensions.manifest_cache`, installed source files, and final HTTP bodies are stronger truth signals.

## 2026-06-23 - 0.1.26 Joomla-canonical API rewrite

- Stable project rule reinforced: in this package, the API layer is transport only. Joomla administrator models/services own the domain behavior, normalization, and persistence rules.
- Stable project rule reinforced: when the package has no public release line yet, replace a bad private REST contract instead of preserving ad hoc endpoints for compatibility theater.
- Reusable Joomla note: `createCRUDRoutes()` is the preferred route surface for standard entity collections; singleton and special-task endpoints should stay explicit around it.
- Product rule superseded on 2026-07-01: only `GET /api/index.php/v1/wtllms/llms.json/schema` is public, and generated-file writes are administrator dashboard-only through `main.generate`.

## 2026-06-23 - audit point 5 force_update removal

- Stable project rule reinforced: public query parameters must not act as unauthenticated expensive-regeneration toggles for frontend markdown output.
- Reusable Joomla note: core Pagination in 6.1 propagates only an explicit allowlist of request parameters (`paramsFromRequest`) into generated links; this is a useful reference pattern when reasoning about query-surface control.
- Product rule for this slice: `force_update` is ignored if present; broader query normalization remains deferred until explicitly requested.

## 2026-06-23 - audit cleanup and handoff sync

- Stable project rule reinforced: for this package, the active release truth is the root payload plus `.packages/pkg_wtllms_0.1.25.zip`; old wrapper/source-layout trees must not remain in parallel once root-layout parity is verified.
- Stable project rule reinforced: when a Joomla package has not yet entered a public release line, development-only update SQL can be consolidated into install SQL instead of shipping fake release migrations.
- Stable project rule reinforced: WT LLMs generation is permission-sensitive. REST and administrator generation must check Joomla ACL explicitly; authenticated transport alone is not an authorization model.
- Stable project rule reinforced: for this product, full raw `llms.json` replacement is an advanced Import concern, while the main JSON contract stays structured through Profile, Intents, Canonical Pages, `extensions_json`, and extension events.
- Recovery lesson: `evolutions/cursor.json` may be ahead of `evolution-report.md`; during flow recovery, compare cursor, release notes, stage decision, and verification logs before declaring the stop point.
- Tooling note: PhpStorm MCP is the preferred project file/document reader in this repo; shell fallback should stay limited to package hash, time, lint/build, and runtime evidence outside MCP coverage.

## 2026-06-22 - 0.1.25 import view

- Stable project rule reinforced: raw full-document override is an advanced llms.json import concern and should not live in the shared Profile form.
- The public AI-agent schema must document administrator-only import fields separately from REST profile fields to avoid agents trying to write unsupported profile payload keys.
- Tooling note: Serena instructions were loaded, but symbol extraction reported `Active languages: []`; PhpStorm MCP remained the primary project-aware code tool, with shell fallback recorded for lint/XML/runtime checks.

## Reusable Learnings
- For Joomla package child extensions, package manifest child files should use `.zip` filenames when the child is an archive; Joomla `PackageAdapter` passes non-directory files to `InstallerHelper::unpack()`.
- Joomla package child extensions can also be flat directories; Joomla 6.1 `PackageAdapter::copyBaseFiles()` installs child directories directly through `Installer::install($package['dir'])`.
- Joomla 6.1 `MVCComponent` does not provide `setRegistry()`; component providers should only call methods actually present on the target core class.
- Joomla `Table::$typeAlias` is public and untyped; child table declarations must not narrow visibility or add a PHP property type.
- Readonly form fields still submit values. Empty generated fields should be unset before `AdminModel::save()` when DB columns are nullable datetime/text managed by post-save actions.
- Joomla fieldset labels returned from `$form->getFieldsets()` need explicit `Text::_()` in custom templates.
- For manually entered links, `type="url"` can be too strict for relative URLs. Use text/string and normalize in the model when relative URLs are valid business input.
- On Windows, shared packager can create valid ZIPs but fail during cleanup. Verify expected ZIP existence and archive content before treating cleanup warnings as build failure.
- For singleton Joomla component profiles that are not routed content items, keep conventional DB fields such as `alias`, `state`, and `language` internal and supply model defaults instead of exposing them in the edit form.
- Package component manifests for flat package layout must keep `files folder="admin"` when the component payload stores administrator files under `com_component/admin/`; copying the source manifest into the package payload can break installer file paths.
- Joomla administrator submenu rows may keep old links on update; postflight normalization is appropriate when introducing new component admin views for an existing installed component.
- Joomla core `Toolbar::linkButton()` is suitable for administrator preview links; `target()` and `attributes()` provide new-tab and rel behavior without custom toolbar HTML.
- `parentclass="stack"` is the correct Joomla form XML control for making large main edit-zone fields render as stacked field blocks without broad template changes.
- Singleton admin tools that are edited repeatedly should keep Joomla navigation visible; avoid `hidemainmenu` unless the form truly needs modal-like edit isolation.
- Third-party toolbar injections such as RegularLabs cache cleaner can be hidden in the component toolbar without touching global Joomla header controls.
- Joomla core `SubformField` `groupByFieldset` works with `repeatable-table` for two-column grouping when the subform inner `<form>` contains fieldsets; this changes administrator layout without changing stored field names.
- Browser verification should include previous UI requirements after layout-only releases because a package with the same target version can still reveal a retained-behavior regression before final packaging.

## Candidate Future Enhancements
- Add optional statistics plugin for `llms.txt`, `llms-full.txt`, and `llms.json` requests.
- Add Russian language files.
- Add admin preview of generated `llms.json` before writing files.
- Add explicit old-plugin migration script if production sites already have `plg_system_mdsitealternateversion`.

## Current Status
- `.webtolk` is the active project-local development-flow root.
- Current release-verified package line is `pkg_wtllms 1.0.0`.
- Release-verified package path: `.packages/pkg_wtllms_1.0.0.zip`.
- Release-verified package SHA256: `D029F6C29B7AF6C23B101557A2A0EFCDF3AE98DA02BB72B6C913A9C305B9F184`.
- Latest local rebuilt package on the active public-release continuation has SHA256 `D029F6C29B7AF6C23B101557A2A0EFCDF3AE98DA02BB72B6C913A9C305B9F184`.
- Latest closed cursor/evolution id is now the public-release publication closure.
- The reported `demo-j5` Markdown-loss issue is already closed for the tested live case; the remaining active P1 implementation handoff is builder-service duplication cleanup.

## 2026-07-01 Admin Generation Entrypoint Cleanup
- Removed obsolete administrator `DocumentController::generate()` after confirming no active admin `document.generate` source reference remained.
- Removed REST generation as a second external entrypoint after owner clarification; dashboard `MainController::generate()` is the only active generation surface.
- Static lesson: when Joomla dynamic task dispatch is involved, pair symbol reference checks with literal task/template/route searches before deleting an old controller action.

## 0.1.1 Learnings
- `llms.txt` DB/file drift is component-owned runtime state, not a template override concern.
- `com_templates` override scanner is a useful UI pattern but not a reusable data model for root-file checks.
- Semver-compatible V.R.M release naming is now a project rule: feature/fix work bumps patch version, metadata-only rebuilds stay on the same version with date/hash evidence.

## 0.1.2 Learnings
- The earlier project rule that package child extensions must always be ZIP archives was too narrow.
- The accurate rule is: child archive entries must be valid archives, while child directory entries are also supported and installed directly by Joomla `PackageAdapter`.
- Browser installer remains the authoritative Windows stand verification path; direct CLI/API installer helpers can fail because of environment-specific cache/plugin issues even when the browser installer succeeds.

## 0.1.3 Learnings
- Owner-facing singleton document editing should show only fields that map to a meaningful workflow.
- `alias`, `state`, and `language` remain useful as compatibility/storage fields, but for this component they are not user decisions.
- Hiding those fields requires save-layer defaults, because Joomla `AdminModel::save()` no longer receives them from the form POST.

## 0.1.4 Learnings
- Splitting a singleton editor into multiple views can still preserve one shared `AdminModel` and content-history type when the views edit one logical generation profile.
- For persistent singleton tools, `Save & Close` is usually the wrong toolbar affordance because there is no useful list view to close into.
- A package build can be archive-valid but installer-invalid when the package-specific component manifest layout is overwritten by the source-layout manifest.

## 0.1.5 Learnings
- View-specific toolbar actions can stay in the shared edit view when each concrete view supplies only a small target property.
- For generated physical files, DOM verification of the anchor plus HTTP verification of the target is sufficient evidence when popup handling is unstable in the browser automation layer.

## 0.1.6 Learnings
- For this split-view singleton editor, the main form XML is shared across all views, so layout-only field wrapper changes must be synchronized in source and package payload copies before packaging.
- Installed form XML plus DOM `.stack` wrapper checks are enough to verify a Joomla form layout XML change when no save/generate behavior changed.

## 0.1.7 Learnings
- For persistent singleton edit screens, Joomla's default edit-form `Cancel` and `hidemainmenu` conventions can be counterproductive because the user stays in the same tool rather than returning to a list.
- If a generated diagnostic field is not part of the normal operator workflow, keep it as stored/runtime state but remove it from the form UI.

## 0.1.8 Learnings
- For nested Joomla subforms, prefer core `groupByFieldset` over custom template work when the desired layout is column grouping by semantic fieldsets.
- Keep the source component form XML and both package payload form XML copies synchronized before build; the installed stand should be checked against the payload result, not only source.
- CSS `:has()` selectors around toolbar web components can be brittle in injected third-party toolbar buttons; combine a stable generated toolbar id selector with an onclick fallback when browser evidence exposes a miss.

## 0.1.27 Learnings
- From administrator context, public site URLs for generated content should be built through Joomla routing primitives, not by concatenating server paths or raw menu routes.
- A small shared URL service is enough here; introducing DTOs or a second API-specific normalization layer would only duplicate the administrator generation logic.
- For an unreleased REST contract, removing dead fields such as `last_generation_result` from code, schema, and docs immediately is cleaner than preserving non-canonical transitional payloads.

## 2026-06-28 Main Dashboard Learnings
- For Joomla administrator dashboards, prefer Joomla/Bootstrap utility classes over view-local inline CSS when the layout can be expressed with existing utility markup.
- If a purely visual follow-up stays within the same unreleased version line, record it as a rebuild with a new package hash instead of inventing a version bump.
- When PhpStorm MCP is unavailable due to repeated timeouts, Serena plus targeted shell verification is an acceptable documented fallback for artifact synchronization and installed-file guards.
- For placeholder tiles in Joomla dark theme, avoid `bg-light` when the intent is only visual de-emphasis; standard card surface plus opacity is the safer cross-theme choice.
- For `btn-success` in Joomla admin, avoid nested heading/text utility classes when the goal is to keep the default button foreground color; plain inline text inherits the intended theme styling more reliably.
- For this component’s singleton/document workflow, generation belongs on the dedicated dashboard rather than in every edit toolbar; centralizing it avoids repeated entry points and keeps edit views focused on persistence plus preview/history.

## 2026-06-29 Joomla Standards/Security Audit Learnings
- For permission-sensitive administrator views, hide toolbar actions with `ContentHelper::getActions()` even when Joomla controller/model layers already enforce ACL; this aligns UI affordances with the real permission model and avoids misleading controls.
- If a view already registers `form.validate` through WebAssetManager, keeping template-level `HTMLHelper::_('behavior.formvalidator')` is redundant legacy surface and should be removed.
- Treat Joomla core controller/model defaults as evidence in security audits before reporting vulnerabilities; default `FormController`/`AdminModel` ACL checks prevent several false positives.

## 2026-07-09 Package Installer Script Learnings
- When a requested delivery change modifies installable package behavior after a stable tag candidate already exists, treat it as a new patch release rather than silently rebuilding the same stable version.
- The global Joomla `installer-script` template is usable for package roots in this flow, but only after recording the catalog id/template id and explicitly auditing donor behaviors such as plugin auto-enable.
- For this project, package-level installer UX can be added without changing child-extension runtime logic; the safe boundary is compatibility checks and messaging only, while extension-state mutations stay in the component installer when they are intentionally install-only.

## 2026-07-09 Public Release Publication Learnings
- When SW JProjects generates working public XML feed URLs that still require `debug=1`, carry the exact working URLs into the package manifest instead of assuming the shorter public route is already live.
- For bilingual public WebTolk releases, publication completeness includes three SEO layers in SW JProjects: project page, versions page, and documentation page, plus matching RU/EN screenshot slots.
- SW JProjects version major/minor/patch widgets should be re-read after save before trusting the generated feed; the first persisted `0.0.0` save on version `586` required an explicit correction to `1.0.0`.

## 2026-07-11T18:58:00+04:00 - Dashboard AI-agent prompt

Reusable findings: the shared phing packager excludes *.md, so large Markdown-syntax prompt payloads intended for installation should use a package-compatible extension such as .txt unless the packager contract is changed. Direct WebAssetManager registration for this dashboard script needs the full media URI media/com_wtllms/js/admin-dashboard-prompt.js; extension-relative com_wtllms/js/... did not render a script tag in the administrator document.
