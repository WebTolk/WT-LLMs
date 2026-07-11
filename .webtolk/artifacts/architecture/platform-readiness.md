
## 2026-07-11T17:54:00+04:00 - REST generate endpoint add-back

- Reloaded local Joomla REST API knowledge from E:/.agents/docs/joomla-toolkit/joomla6-rest-api-core-full.md.
- Applied Joomla webservices pattern: custom service action is a manual Route, not createCRUDRoutes().
- New route POST /api/index.php/v1/wtllms/generate is protected (public => false) and dispatches to API controller task wtllms.generateFiles.
- API task reuses administrator GenerationService and checks component ACL action wtllms.generate.
- Runtime verification on joomla.local: authenticated POST returned success=true; unauthenticated POST returned Joomla API 401; public schema exposes the generate workflow step.
# Platform Readiness

## 2026-07-11 Joomla 6 PHPDoc And Controller Review

- Joomla Coding Standards DocBlock guidance loaded from local platform knowledge and Context7.
- Joomla 6.1 FormController/AdminController source inspected for task dispatch, view inference, and model selection.
- Intent/Page administrator controllers are confirmed necessary; REST separation is confirmed through the API route/controller/model chain.
- Detailed decision: `.webtolk/artifacts/investigation/intent-page-controller-necessity-2026-07-11.md`.

## 2026-07-11T09:05:05+04:00 - Demo J5 Assurance Reload

- Stage: `assurance`.
- Loaded Joomla platform contract plus required architecture, extension-structure, and REST API knowledge.
- Applied checks: install/update/uninstall safety, package child-extension state, webservices routing and registration, API authentication/response shape, ACL on protected writes, shared admin model behavior, and plugin state restoration.
- Runtime platform: Joomla 6.1.2 on `https://demo-j5.web-tolk.ru/`.
- Evidence: `.webtolk/artifacts/assurance/demo-j5-full-cycle-assurance-2026-07-11.md`.
- Result: core lifecycle and CRUD paths pass; release gate remains conditional due dashboard metadata mismatch and generated-file uninstall behavior.

## 2026-07-09T13:17:22+04:00 - stable 1.0.0 release packaging
- Reloaded the already active Joomla platform conclusions for the package/component/system-plugin/webservices-plugin payload.
- Reconfirmed that no new Joomla platform rule is introduced by this stable release because it formalizes the existing beta4 source payload.
- Reconfirmed that the active platform-sensitive behavior remains the same: discovery links belong in `onBeforeCompileHead()`, selector preservation remains the chosen cleanup strategy, and the single admin generation entrypoint remains intact.
- No platform blocker was found for the stable version bump, package rebuild, or flow closure.
- No Joomla install/update, browser rerun, database change, or stand mutation was performed in this release-packaging pass.


## 2026-07-09T11:28:48+04:00 - Flow immersion refresh on the clean checkpoint
- Reloaded the Joomla platform contract from `E:/.agents/platforms/joomla/platform.json`.
- Reloaded required local Joomla knowledge from `E:/.agents/docs/joomla-toolkit/README.md` and `E:/.agents/docs/joomla-toolkit/joomla-architecture-rules.md`.
- Reloaded conditional extension/API knowledge from `E:/.agents/docs/joomla-toolkit/joomla-extension-structures.md` and `E:/.agents/docs/joomla-toolkit/joomla6-rest-api-core-full.md` because the active package still contains a component, a system plugin, a webservices plugin, and REST routes.
- Reconfirmed the current platform conclusion from the latest committed checkpoint: the remaining open issue is a product-scope question around extraction boundaries and module output, not a missing Joomla platform pattern.
- No platform blocker was found for status reporting or for the next owner request.
- No implementation, package rebuild, install/update, browser rerun, database change, or stand mutation was performed in this recovery refresh.
## 2026-07-07T14:23:58+04:00 - Recovery sync on the July 6 continuation
- Reloaded the Joomla platform contract from `E:/.agents/platforms/joomla/platform.json`.
- Reloaded required local Joomla knowledge from `E:/.agents/docs/joomla-toolkit/README.md` and `E:/.agents/docs/joomla-toolkit/joomla-architecture-rules.md`.
- Reloaded conditional extension/API knowledge from `E:/.agents/docs/joomla-toolkit/joomla-extension-structures.md` and `E:/.agents/docs/joomla-toolkit/joomla6-rest-api-core-full.md` because the active package contains a component, a system plugin, a webservices plugin, and REST routes.
- Reconfirmed the current platform conclusion from the latest live proof: the Markdown alternate cleanup may protect exact content roots such as `form.jshop`, while discovery metadata still belongs in `onBeforeCompileHead` through `Document::addHeadLink()`.
- No platform blocker was found for status reporting or for the remaining builder-service duplication cleanup.
- No implementation, package rebuild, install/update, browser rerun, database change, or stand mutation was performed in this recovery refresh.

## 2026-07-05T09:22:48+04:00 - beta3 status-recovery refresh
- Reloaded the Joomla platform contract from `E:/.agents/platforms/joomla/platform.json`.
- Reloaded required local Joomla knowledge from `E:/.agents/docs/joomla-toolkit/README.md` and `E:/.agents/docs/joomla-toolkit/joomla-architecture-rules.md`.
- Reloaded conditional extension/API knowledge from `E:/.agents/docs/joomla-toolkit/joomla-extension-structures.md` and `E:/.agents/docs/joomla-toolkit/joomla6-rest-api-core-full.md` because the active package contains a component, a system plugin, a webservices plugin, and REST routes.
- Reconfirmed the current platform conclusion from the latest delivered slice: LLM discovery metadata belongs in `onBeforeCompileHead` through `Document::addHeadLink()`; visible body output is not part of the active `1.0.0-beta3` contract.
- No platform blocker was found for status reporting or for the next P1 builder-service duplication cleanup.
- No implementation, assurance, release, package install, browser check, database update, or stand mutation was performed in this refresh.

## 2026-07-04T14:55:00+04:00 - beta3 demo-j5 head-only LLM discovery
- Reloaded the Joomla platform contract from `E:/.agents/platforms/joomla/platform.json`.
- Reloaded required local Joomla knowledge from `E:/.agents/docs/joomla-toolkit/README.md` and `E:/.agents/docs/joomla-toolkit/joomla-architecture-rules.md`.
- Reloaded conditional extension/API knowledge from `E:/.agents/docs/joomla-toolkit/joomla-extension-structures.md` and `E:/.agents/docs/joomla-toolkit/joomla6-rest-api-core-full.md`.
- Applied Joomla document mutation boundaries: LLM discovery metadata belongs in `onBeforeCompileHead` through `Document::addHeadLink()`, not as visible body markup in `onAfterRender`.
- Used normal Joomla administrator installer endpoint for demo-j5 package update; browser UI instability was bypassed with the same authenticated `com_installer` multipart form submission.
- No database schema migration or REST contract migration is required.
- No Joomla platform blocker remains for this defect.

## 2026-07-04T11:44:32+04:00 - Local beta2 package rebuild
- Used PhpStorm MCP for project-file inspection before finalizing package evidence.
- Rebuilt the Joomla package through the shared Phing packager from `E:/.agents/tools/phing-packager/`.
- Kept shared packager outside the repository and kept package metadata aligned on `1.0.0-beta2`.
- Updated `.webtolk/build/package.config.json` to exclude local scratch/helper files (`*.tmp`, `admin-dashboard.yml`) from the installable package.
- Archive guard confirms no project-local `.webtolk`, `.packages`, IDE, Serena, Git, Codex, Playwright, root `.tmp`, or `admin-dashboard.yml` entries are present.
- No Joomla platform blocker was found for packaging. Joomla install/update and browser/runtime checks were not run in this pass.

## 2026-07-04T11:35:31+04:00 - E-checkout flow recovery
- Reloaded the Joomla platform contract from `E:/.agents/platforms/joomla/platform.json`.
- Reloaded required local Joomla knowledge from `E:/.agents/docs/joomla-toolkit/README.md` and `E:/.agents/docs/joomla-toolkit/joomla-architecture-rules.md`.
- Reloaded conditional extension/API knowledge from `E:/.agents/docs/joomla-toolkit/joomla-extension-structures.md` and `E:/.agents/docs/joomla-toolkit/joomla6-rest-api-core-full.md` because the active package contains a component, a system plugin, a webservices plugin, and REST routes.
- No platform blocker was found for status reporting or for the next P1 builder-service duplication cleanup.
- No implementation, assurance, release, package install, browser check, database update, or stand mutation was performed in this recovery pass.

## 2026-07-02T19:05:07+04:00 - Markdown breadcrumbs from Joomla pathway
- Reloaded the Joomla platform contract from `D:/.agents/platforms/joomla/platform.json` before this implementation pass.
- Reloaded local Joomla architecture knowledge from `D:/.agents/docs/joomla-toolkit/joomla-architecture-rules.md`.
- Checked local Joomla core `mod_breadcrumbs` implementation in `D:/.agents/docs/Joomla-core/5.x/5.4.5/modules/mod_breadcrumbs/` and `D:/.agents/docs/Joomla-core/6.x/6.1.0/modules/mod_breadcrumbs/`.
- Applied the core module data model instead of parsing rendered breadcrumbs HTML: breadcrumb items come from `SiteApplication::getPathway()`, Home comes from the default menu item, multilanguage home resolution uses `Multilanguage::isEnabled()`, and links are routed through `Route::_()`.
- No package rebuild, Joomla install/update, browser check, database update, or stand mutation was performed in this pass.

## 2026-07-02T18:55:03+04:00 - llms.json head discovery link
- Reloaded the Joomla platform contract from `D:/.agents/platforms/joomla/platform.json` before this implementation pass.
- Reloaded required local Joomla architecture knowledge from `D:/.agents/docs/joomla-toolkit/joomla-architecture-rules.md`.
- Applied existing Joomla document head-link pattern through `Document::addHeadLink()` in the same `onBeforeCompileHead` path as the Markdown alternate link.
- No platform blocker was found; the change is limited to HTML head discovery metadata for normal site pages.
- No package rebuild, Joomla install/update, browser check, database update, or stand mutation was performed in this pass.

## 2026-07-02T18:47:17+04:00 - System plugin parameter descriptions
- Reloaded the Joomla platform contract from `D:/.agents/platforms/joomla/platform.json` before this implementation pass.
- Reloaded required local Joomla architecture knowledge from `D:/.agents/docs/joomla-toolkit/joomla-architecture-rules.md`.
- Applied the Joomla plugin manifest/language pattern: parameter descriptions live in the plugin XML as language keys, with EN/RU values in plugin language files.
- No Joomla platform blocker was found; the change is limited to plugin form metadata and language strings.
- No package rebuild, Joomla install/update, browser check, database update, or stand mutation was performed in this pass.

## 2026-07-02 - Optional LLM page links block
- Reloaded the Joomla platform contract from `D:/.agents/platforms/joomla/platform.json` before implementation/assurance.
- Reloaded required local Joomla knowledge from `D:/.agents/docs/joomla-toolkit/README.md` and `D:/.agents/docs/joomla-toolkit/joomla-architecture-rules.md`.
- Reloaded plugin/extension structure knowledge from `D:/.agents/docs/joomla-toolkit/joomla-extension-structures.md`.
- Applied plugin event guidance: `onBeforeCompileHead` remains the head-link layer, while the new visible content block is a normal HTML body mutation after render and does not run for Markdown responses.
- No platform blocker was found; CLI installer fallback was used for local stand package update and recorded in logs.

## 2026-07-02 - Status recovery reload
- Reloaded the Joomla platform contract from `D:/.agents/platforms/joomla/platform.json`.
- Reloaded required local Joomla knowledge from `D:/.agents/docs/joomla-toolkit/README.md` and `D:/.agents/docs/joomla-toolkit/joomla-architecture-rules.md`.
- Reloaded conditional extension/API knowledge from `D:/.agents/docs/joomla-toolkit/joomla-extension-structures.md` and `D:/.agents/docs/joomla-toolkit/joomla6-rest-api-core-full.md` because this package contains a component, system plugin, webservices plugin, and REST surface.
- Historical `E:/.agents/...` paths remain in old evidence, but current routing uses `D:/.agents/...`.
- No platform blocker was found for status reporting or for continuing with the open builder-service duplication cleanup.
- No implementation, assurance, release, package install, or stand mutation was performed in this reload.

## 2026-07-02T18:38:03+04:00 - Flow immersion refresh
- Reloaded the project-local `.webtolk` flow before reporting current status.
- Reloaded the Joomla platform contract from `D:/.agents/platforms/joomla/platform.json`.
- Reloaded required local Joomla knowledge from `D:/.agents/docs/joomla-toolkit/README.md` and `D:/.agents/docs/joomla-toolkit/joomla-architecture-rules.md`.
- Reloaded conditional extension/API knowledge from `D:/.agents/docs/joomla-toolkit/joomla-extension-structures.md` and `D:/.agents/docs/joomla-toolkit/joomla6-rest-api-core-full.md` because the active package contains a component, a system plugin, a webservices plugin, and REST routes.
- Current operational paths use `D:/.agents/...`; `E:/.agents/...` in older evidence is historical.
- No platform blocker was found for status reporting or for the next P1 builder-service duplication cleanup.
- No implementation, assurance, release, package install, browser check, database update, or stand mutation was performed in this refresh.

## 2026-07-01 - Current machine reload
- Reloaded the Joomla platform contract from `D:/.agents/platforms/joomla/platform.json`.
- Reloaded required local Joomla knowledge from `D:/.agents/docs/joomla-toolkit/README.md` and `D:/.agents/docs/joomla-toolkit/joomla-architecture-rules.md`.
- Reloaded conditional extension/API knowledge from `D:/.agents/docs/joomla-toolkit/joomla-extension-structures.md` and `D:/.agents/docs/joomla-toolkit/joomla6-rest-api-core-full.md` because the project is a Joomla package with component, system plugin, webservices plugin, and REST/API surface.
- Current checkout root is `D:/Dev/WT-LLMs`; previous `E:/...` paths in older evidence are historical records from the source machine.
- Operational Joomla fallback stand `D:/OSPanel/home/joomla.local/public` exists on this device.
- Local `.packages` was absent after clone, but `.packages/pkg_wtllms_0.1.30.zip` was rebuilt locally on 2026-07-01 and browser-installed on `joomla.local`.
- No platform blocker was found for continuing with the open P1 cleanup tasks.

## 2026-06-23 - Audit point 6 platform notes
- Local Joomla framework input class `Joomla\Input\Json` decodes raw request JSON eagerly and normalizes non-array results to `[]`; invalid JSON is therefore not rejected automatically at the input layer.
- Local Joomla `ApiController::save()` also starts from decoded request data, but the canonical core path continues through model/form validation and framework exception handling instead of custom body-only responses.
- WT LLMs API controllers use `BaseController` plus a custom `JsonControllerTrait`, so this repo owns malformed-body detection and response semantics explicitly.
- Local Joomla application `AbstractApplication::close()` exits immediately; custom controllers that only queue headers and then call `close()` need explicit response-lifecycle care.

## 2026-06-23 - API rewrite platform notes
- Local Joomla REST architecture splits responsibilities across:
  - `webservices` plugins for route registration;
  - API controllers for route/task entry;
  - API/Admin models for persistence and validation;
  - optional API views when using JSON:API output.
- Local Joomla `ApiMVCFactory` allows API models/tables to reuse administrator models/tables when appropriate, but controllers themselves still belong to the API layer.
- Joomla core uses `createCRUDRoutes()` for normal CRUD resources and manual `Route` objects only for singleton or custom-task endpoints.
- Therefore the canonical WT LLMs rewrite should:
  - keep controllers in `/api`;
  - move transport-specific mapping out of administrator controllers;
  - reuse administrator models/services as the domain source of truth.

## 2026-06-23 - Audit point 5 platform notes
- Joomla request input for public query parameters must be treated as untrusted and non-authoritative for expensive regeneration paths.
- Joomla core Pagination in 6.1 uses an explicit allowlist (`paramsFromRequest`) before propagating request parameters into generated links; this was reviewed as local platform reference.
- No Joomla core API gap blocks this slice; the change is local to plugin runtime control flow.

## Platform
Joomla package extension targeting Joomla 5/6.

## Platform Contract
Loaded `E:/.agents/platforms/joomla/platform.json`.

## Required Knowledge Sources
- `E:/.agents/docs/joomla-toolkit/README.md`
- `E:/.agents/docs/joomla-toolkit/joomla-architecture-rules.md`

## Loaded Knowledge Sources
- `E:/.agents/platforms/joomla/platform.json`
- `E:/.agents/docs/joomla-toolkit/README.md`
- `E:/.agents/docs/joomla-toolkit/joomla-architecture-rules.md`
- `E:/.agents/docs/joomla-toolkit/joomla-extension-structures.md`
- `E:/.agents/docs/Joomla-core/5.x/5.4.5/`
- `E:/.agents/docs/Joomla-core/6.x/6.1.0/`
- `E:/.agents/docs/Joomla-core/6.x/6.1.0/libraries/src/Installer/Adapter/PackageAdapter.php`
- Context7 `/joomla/manual` package/component/form/content-history references.

## 2026-06-22T23:29:38+04:00 Refresh
- Reloaded the project AGENTS contract, `.webtolk` flow config/rules/context, shared Joomla platform contract, and Joomla toolkit architecture/extension-structure docs before completing `0.1.25`.
- Applied Joomla patterns already used by the component: AdminModel/FormController/HtmlView for singleton admin views, Joomla form XML, language constants, manifest menu entries, and postflight menu normalization for installed updates.
- No Joomla core edits were made.

## Platform Checks Required
- core-first-decision-making
- service-provider-and-di-patterns
- thin-controllers-and-model-service-boundaries
- acl-for-state-changing-actions
- webassetmanager-usage
- install-update-uninstall-safety
- deprecated-api-review
- child-extension-manifest-contract
- content-history-contract
- explicit-event-contracts
- typed-or-modern-event-patterns

## Platform Checks Applied
- Package manifest uses flat child extension directories in `0.1.2`, matching Joomla `PackageAdapter::copyBaseFiles()` directory branch.
- Package child ZIP archives remain valid when the child entry is an archive; Joomla passes non-directory child entries to `InstallerHelper::unpack()`.
- Component manifest file is `wtllms.xml`, not `com_wtllms.xml`.
- Component configuration is in separate `config.xml`.
- Component service provider registers MVC and dispatcher factories.
- Component view uses direct model calls and loads `form.validate`.
- Component controller uses Joomla `checkToken()` and typed input access through Joomla input.
- Component model uses Joomla `AdminModel`, not a repository layer.
- Component table implements `VersionableTableInterface` and matches Joomla core `Table::$typeAlias` visibility/type.
- Joomla content type `com_wtllms.document` is registered for content history.
- Plugin keeps modern service provider and subscriber/event pattern.

## Joomla 6 Compatibility Findings
- `MVCComponent::setRegistry()` is not available in Joomla 6.1 and was removed from the provider.
- `Table::$typeAlias` is public and untyped in Joomla 6.1; child table property must match.

## Evidence
- Context7 `/joomla/manual` was consulted for package/component/form examples.
- Local Joomla core `PackageAdapter`, `MVCComponent`, `ContentType`, `ContentHistory`, and `Versioning` files were checked.
- Browser verification passed on Joomla 6.1.0 fallback stand `http://joomla.local`.
- Browser package update for `.packages/package-final-75945df0/pkg_wtllms_0.1.2.zip` passed and installed component/plugin/package versions `0.1.2`.
- For `0.1.5`, local Joomla 6.1 toolbar core was checked for `LinkButton::url()`, `LinkButton::target()`, and inherited `ToolbarButton::attributes()`.
- Browser package update for `.packages/package-final-e8a0f7f3/pkg_wtllms_0.1.5.zip` passed and installed component/plugin/package versions `0.1.5`.

## Status
Loaded and applied for architecture, implementation, assurance, and release on 2026-06-15 after context compaction.

Reloaded for status recovery on 2026-06-16T11:02:58+04:00 from the shared Joomla platform contract, local Joomla toolkit files, and Context7 `/joomla/manual`.

Reloaded for `0.1.2` assurance on 2026-06-16T14:52:15+04:00 from the shared Joomla platform contract, local Joomla toolkit files, and local Joomla 6.1.0 `PackageAdapter`.

Reloaded for `0.1.5` implementation/assurance on 2026-06-16T17:30:00+04:00 from the shared Joomla platform contract, local Joomla toolkit files, and local Joomla 6.1.0 toolbar classes.

Reloaded for `0.1.23` profile-driven generation on 2026-06-22T19:20:00+04:00 from:
- `E:/.agents/platforms/joomla/platform.json`;
- `E:/.agents/docs/joomla-toolkit/README.md`;
- `E:/.agents/docs/joomla-toolkit/joomla-architecture-rules.md`;
- `E:/.agents/docs/joomla-toolkit/joomla6-rest-api-core-full.md`;
- `E:/.agents/docs/joomla-toolkit/joomla-extension-structures.md`.

Additional current-cycle checks:
- use Joomla component params for generation language;
- use Joomla language API and component language constants for txt prose;
- use Joomla URI/filesystem APIs for root links/files;
- keep REST route auth/public flags inside the webservices plugin route definitions.

## Blockers
None.

## 2026-07-09 Package Installer Template Readiness
- Global source template usage is compliant with the project file-template policy: catalog `joomla-branded-extension-classes`, template id `installer-script`, target root `script.php`.
- Adaptation decisions are aligned with local Joomla/package rules: package-level compatibility check stays in a Joomla installer service-provider script, the compatibility floor is `Joomla 5.0.0` plus `PHP 8.1.0`, and package-level plugin auto-enable is intentionally omitted.
- The omission of package-level plugin auto-enable matches the project context rule that the Markdown alternate system plugin stays disabled by default and that webservices auto-enable remains component-install-only.

## 2026-07-11 Status Recovery Reload
- Reloaded `E:/.agents/platforms/joomla/platform.json`.
- Reloaded required local Joomla knowledge: `E:/.agents/docs/joomla-toolkit/README.md` and `E:/.agents/docs/joomla-toolkit/joomla-architecture-rules.md`.
- Reloaded conditional extension-structure knowledge: `E:/.agents/docs/joomla-toolkit/joomla-extension-structures.md`.
- Applied platform knowledge only to status recovery and flow routing. No implementation, package rebuild, Joomla install/update, browser runtime check, database change, or remote stand mutation was performed in this reload.
- No platform blocker was found for resuming from `intake-scope`.
