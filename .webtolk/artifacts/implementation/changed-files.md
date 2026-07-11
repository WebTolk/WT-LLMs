# Changed Files

## 2026-07-11 Joomla 6 PHPDoc Coverage

- Active PHP class files under `com_wtllms/admin/src` and `com_wtllms/api/src`.
- Component/plugin `services/provider.php` files.
- `com_wtllms/script.php` and package-root `script.php`.
- Active class files under `plg_system_wtmdsitealternateversion/src` and `plg_webservices_wtllms/src`.
- `com_wtllms/admin/src/Model/DebugErrorAwareTrait.php` void-contract correction.
- `.webtolk/tmp/add-joomla-docblocks.php` repeatable AST audit/codemod helper.
- `.webtolk/artifacts/investigation/intent-page-controller-necessity-2026-07-11.md`.
- `.webtolk/artifacts/assurance/joomla6-phpdoc-controller-assurance-2026-07-11.md`.
- `.packages/pkg_wtllms_1.0.0.zip` and required flow artifacts/logs.

## 2026-07-11 llms.txt Administrator Menu Visibility

- `com_wtllms/admin/src/View/Llmstxt/HtmlView.php`
- `.packages/pkg_wtllms_1.0.0.zip`
- Required flow summary, assurance, release, orchestration, context, cursor, evolve, and log artifacts.

## 2026-07-11 REST Schema llms.txt Authoring Guidance

- `com_wtllms/admin/src/Service/SchemaDescriptorService.php`
- `.packages/pkg_wtllms_1.0.0.zip`
- Required implementation, assurance, release, orchestration, context, cursor, evolve, and log artifacts.

## 2026-07-11 Demo J5 Generation And Schema Correction

- `com_wtllms/admin/src/View/Llmstxt/HtmlView.php`
- `com_wtllms/admin/src/View/Llmsjson/HtmlView.php`
- `com_wtllms/admin/src/Controller/MainController.php`
- `com_wtllms/admin/src/View/Main/HtmlView.php`
- `com_wtllms/admin/src/Service/SchemaDescriptorService.php`
- `com_wtllms/admin/language/en-GB/com_wtllms.ini`
- `com_wtllms/admin/language/ru-RU/com_wtllms.ini`
- `language/en-GB/pkg_wtllms.sys.ini`
- `language/ru-RU/pkg_wtllms.sys.ini`
- `.packages/pkg_wtllms_1.0.0.zip`
- `.webtolk/artifacts/investigation/demo-j5-external-site-inventory-2026-07-11.md`
- `.webtolk/artifacts/assurance/demo-j5-content-fill-regeneration-2026-07-11.md`
- Required implementation, assurance, release, orchestration, evolve, context, cursor, and log artifacts.

## 2026-07-09T13:17:22+04:00 - stable 1.0.0 release packaging

- `pkg_wtllms.xml`
- `com_wtllms/wtllms.xml`
- `plg_system_wtmdsitealternateversion/wtmdsitealternateversion.xml`
- `plg_webservices_wtllms/wtllms.xml`
- `.webtolk/build/package.config.json`
- `.webtolk/build/component.config.json`
- `.webtolk/build/plugin.config.json`
  - Bumped release/build metadata from `1.0.0-beta4` to `1.0.0`.
- `.packages/pkg_wtllms_1.0.0.zip`
  - Rebuilt the installable stable package.
  - SHA256: `6355AA9962134B780FB6E2E6F3ADA3767609E39F52EE3AEE9A6B9F8992057AD9`.
  - Size: `106605` bytes.
- `.webtolk/artifacts/*`, `.webtolk/context/project-context.yaml`, `.webtolk/evolutions/cursor.json`, `.webtolk/logs/*`
  - Refreshed implementation, assurance, release, orchestration, evolve, context, and evidence state for the stable `1.0.0` baseline.


## 2026-07-07T15:38:16+04:00 - beta4 release packaging

- `pkg_wtllms.xml`
- `com_wtllms/wtllms.xml`
- `plg_system_wtmdsitealternateversion/wtmdsitealternateversion.xml`
- `plg_webservices_wtllms/wtllms.xml`
- `.webtolk/build/package.config.json`
- `.webtolk/build/component.config.json`
- `.webtolk/build/plugin.config.json`
  - Bumped release/build metadata from `1.0.0-beta3` to `1.0.0-beta4`.
  - Added package exclusions for root scratch files `tmp-*.md`, `__tmp_*.py`, and `demo-j5-*.png`.
- `plg_system_wtmdsitealternateversion/src/Extension/WtMdSiteAlternateVersion.php`
- `plg_system_wtmdsitealternateversion/language/en-GB/plg_system_wtmdsitealternateversion.ini`
- `plg_system_wtmdsitealternateversion/language/ru-RU/plg_system_wtmdsitealternateversion.ini`
  - Kept the selector-refinement payload in the release line: `preserve_selectors`, protected cleanup precedence, and refined selector guidance.
- `com_wtllms/admin/src/Service/BuilderSupportService.php`
- `com_wtllms/admin/src/Service/JsonBuilderService.php`
- `com_wtllms/admin/src/Service/TxtBuilderService.php`
  - Kept the shared-builder refactor in the release line.
- `.packages/pkg_wtllms_1.0.0-beta4.zip`
  - Rebuilt the installable package.
  - SHA256: `B4BF089BF9B2FBA40034FE8F931CA0FA61984BB390F7C43684D512AE2E01A48D`.
  - Size: `106620` bytes.
- `.webtolk/artifacts/*`, `.webtolk/context/project-context.yaml`, `.webtolk/evolutions/cursor.json`, `.webtolk/logs/*`
  - Refreshed implementation, assurance, release, orchestration, evolve, context, and evidence state for beta4.


## 2026-07-07T15:05:00+04:00 - Builder-service duplication cleanup

- `com_wtllms/admin/src/Service/BuilderSupportService.php`
  - Added the shared builder helper for profile loading, contact URL resolution, text normalization, list parsing, and repeatable-row normalization.
  - Kept JSON-list decoding opt-in so TXT and JSON builders can preserve their existing input rules.
- `com_wtllms/admin/src/Service/JsonBuilderService.php`
  - Replaced duplicated profile/contact/page parsing helpers with `BuilderSupportService`.
  - Preserved existing JSON output semantics by calling helper list splitters without TXT-only JSON-list decoding.
  - Kept existing public constructor call sites compatible through an optional helper dependency.
- `com_wtllms/admin/src/Service/TxtBuilderService.php`
  - Replaced duplicated parsing/normalization helpers with `BuilderSupportService`.
  - Preserved TXT-specific JSON-list fallback behavior by opting into helper JSON-list decoding where the old TXT builder already supported it.
  - Kept existing public constructor call sites compatible through an optional helper dependency.
- `.webtolk/artifacts/*`, `.webtolk/logs/*`
  - Refreshed implementation, assurance, orchestration, evolve, and evidence state for the P1 cleanup.

## 2026-07-06T13:52:05+04:00 - Markdown cleanup selector refinement

- `plg_system_wtmdsitealternateversion/src/Extension/WtMdSiteAlternateVersion.php`
  - Added protected-node handling for Markdown cleanup through `preserve_selectors`.
  - Marked the single extracted root node as protected when the source fragment resolves to one top-level element.
  - Made configured strip selectors respect protected nodes and protected descendants.
  - Removed blanket cleanup stripping of `form`, `button`, `input`, `select`, and `textarea`.
  - Reduced hardcoded cleanup to structural/non-content nodes such as `script`, `style`, `noscript`, `template`, `iframe`, `svg`, `canvas`, and hidden elements.
  - Extended the cache key to include both `strip_selectors` and `preserve_selectors` so Markdown cache variants follow cleanup settings.
- `plg_system_wtmdsitealternateversion/wtmdsitealternateversion.xml`
  - Removed raw `form` plus structural tags from the default `strip_selectors` value, leaving it focused on chrome wrappers.
  - Added `preserve_selectors` plugin parameter.
- `plg_system_wtmdsitealternateversion/language/en-GB/plg_system_wtmdsitealternateversion.ini`
  - Updated CSS-selector help text to document exact selectors such as `form#callback` and `form.form-select#callback`.
  - Rewrote strip-selector guidance to discourage broad `form` removal.
  - Added `preserve_selectors` label and description.
- `plg_system_wtmdsitealternateversion/language/ru-RU/plg_system_wtmdsitealternateversion.ini`
  - Added the matching Russian selector guidance and `preserve_selectors` texts.
- `.packages/pkg_wtllms_1.0.0-beta3.zip`
  - Rebuilt the package with the selector-cleanup changes.
  - SHA256: `FC8FB2E2D23958045D7B6730BC3F51B24D0A141E8CA85021CD3E1AD463529092`.
  - Size: `107858` bytes.
- `.webtolk/artifacts/*`, `.webtolk/logs/*`
  - Refreshed implementation, orchestration, assurance, and evidence state for this slice.

## 2026-07-04T14:55:00+04:00 - beta3 head-only LLM discovery

- `plg_system_wtmdsitealternateversion/src/Extension/WtMdSiteAlternateVersion.php`
  - Removed the non-Markdown `onAfterRender` body-injection branch for visible LLM links.
  - Removed the unused visible-link helper surface after the body block was deleted.
  - Kept LLM discovery in `handleBeforeCompileHead()` and added `/llms-full.txt` as a `text/plain` alternate head link.
- `plg_system_wtmdsitealternateversion/wtmdsitealternateversion.xml`
  - Removed `add_llms_page_links`.
  - Removed `llms_page_links_position`.
- `plg_system_wtmdsitealternateversion/language/en-GB/plg_system_wtmdsitealternateversion.ini`
- `plg_system_wtmdsitealternateversion/language/ru-RU/plg_system_wtmdsitealternateversion.ini`
  - Removed language constants that existed only for the visible body block.
- `pkg_wtllms.xml`
- `com_wtllms/wtllms.xml`
- `plg_system_wtmdsitealternateversion/wtmdsitealternateversion.xml`
- `plg_webservices_wtllms/wtllms.xml`
- `.webtolk/build/package.config.json`
- `.webtolk/build/component.config.json`
- `.webtolk/build/plugin.config.json`
  - Bumped release metadata from `1.0.0-beta2` to `1.0.0-beta3`.
- `.packages/pkg_wtllms_1.0.0-beta3.zip`
  - Built release ZIP through the Phing packaging bridge.
  - SHA256: `39D14352714A109933B0BB203140989650C35CEE965A8153A736B4974DBAEE97`.
  - Size: `105331` bytes.
- `.webtolk/context/project-context.yaml`, `.webtolk/evolutions/cursor.json`, `.webtolk/artifacts/*`, `.webtolk/logs/*`
  - Refreshed development-flow evidence for the demo-j5 verified beta3 release.

## 2026-07-04T11:44:32+04:00 - Local beta2 package rebuild

- `.webtolk/build/package.config.json`
  - Added root `*.tmp` and `admin-dashboard.yml` to package exclusions.
  - This prevents local scratch/helper files from entering the Joomla installable package.
- `.packages/pkg_wtllms_1.0.0-beta2.zip`
  - Rebuilt through Phing on the current `E:` checkout.
  - Final SHA256: `05A421B5765B60E945F9EFE3284D780FF732EEBF74F8B02CE68A13B5623377C9`.
  - Final size: `106931` bytes.
- `.webtolk/context/project-context.yaml`, `.webtolk/evolutions/cursor.json`, `.webtolk/artifacts/*`, `.webtolk/logs/*`
  - Refreshed package evidence and handoff state for the local rebuild.

## 2026-07-02T19:05:07+04:00 - Markdown breadcrumbs from Joomla pathway

- `plg_system_wtmdsitealternateversion/src/Extension/WtMdSiteAlternateVersion.php`
  - Added `renderBreadcrumbs()` and supporting helpers that mirror core `mod_breadcrumbs` data flow.
  - Markdown responses now include a `## Breadcrumbs` block before converted page content when Joomla Pathway data is available.
  - Breadcrumb Home is resolved from the current language default menu item, matching the core module approach.
  - Breadcrumb links are routed through `Route::_(..., absolute: true)` and the last breadcrumb is rendered as plain text.
  - The implementation no longer depends on rendered HTML breadcrumb markup, so existing `strip_selectors` can still remove breadcrumb module chrome from the main Markdown content.
- `.webtolk/artifacts/*`, `.webtolk/logs/*`
  - Refreshed implementation/static-assurance evidence for this follow-up.

## 2026-07-02T18:55:03+04:00 - llms.json head discovery link

- `plg_system_wtmdsitealternateversion/src/Extension/WtMdSiteAlternateVersion.php`
  - Added `/llms.json` to `handleBeforeCompileHead()` through `addHeadLink()`.
  - Existing head links remain: Markdown alternate URL and `/llms.txt` with `rel="llms-txt"`.
  - The new link uses `rel="alternate"`, `type="application/json"`, and `title="llms.json"`.
- `.webtolk/artifacts/*`, `.webtolk/logs/*`
  - Refreshed project-local implementation/static-assurance evidence for this follow-up.

## 2026-07-02T18:47:17+04:00 - System plugin parameter descriptions

- `plg_system_wtmdsitealternateversion/wtmdsitealternateversion.xml`
  - Added missing `description` language-key references for `enabled_markdown`, `include_jsonld`, and `enable_cache`.
  - Confirmed all non-Plugininfo plugin parameters now have descriptions.
- `plg_system_wtmdsitealternateversion/language/en-GB/plg_system_wtmdsitealternateversion.ini`
  - Added detailed descriptions for previously undescribed parameters.
  - Expanded existing descriptions for extraction method, CSS selector, alternate head links, visible LLM page links, position, strip selectors, and token estimate behavior.
  - Renamed the token setting label to `Characters Per Estimated Token`.
- `plg_system_wtmdsitealternateversion/language/ru-RU/plg_system_wtmdsitealternateversion.ini`
  - Added matching detailed Russian descriptions.
  - Renamed the token setting label to `Символов на один токен (оценка)`.

## 2026-07-02 - Optional LLM page links service block

- `plg_system_wtmdsitealternateversion/src/Extension/WtMdSiteAlternateVersion.php`
  - Added non-Markdown `onAfterRender` branch that optionally injects `.wt-llms-page-links` into normal HTML page body.
  - Added top/bottom insertion helpers and escaped output rows for canonical page, `llms.txt`, `llms-full.txt`, and `llms.json`.
- `plg_system_wtmdsitealternateversion/wtmdsitealternateversion.xml`
  - Added `add_llms_page_links` switcher.
  - Added `llms_page_links_position` list with `showon="add_llms_page_links:1"`.
  - Added detailed description constant for the existing alternate-link setting.
- `plg_system_wtmdsitealternateversion/language/en-GB/plg_system_wtmdsitealternateversion.ini`
  - Added English labels/descriptions/options/output labels for the new service block.
- `plg_system_wtmdsitealternateversion/language/ru-RU/plg_system_wtmdsitealternateversion.ini`
  - Added Russian labels/descriptions/options/output labels for the new service block.
- `.packages/pkg_wtllms_1.0.0-beta2.zip`
  - Rebuilt package; SHA256 `D414E173CFB9449441D590C4BC9ACD11689D5BFB95AC843F1F4819C7848AABAF`.
- `.webtolk/context/project-context.yaml`, `.webtolk/evolutions/cursor.json`, `.webtolk/artifacts/*`, `.webtolk/logs/*`
  - Refreshed project-local development-flow evidence for the expanded `1.0.0-beta2` package.

## 2026-07-02 - llms-txt head discovery link

- `plg_system_wtmdsitealternateversion/src/Extension/WtMdSiteAlternateVersion.php`
- `pkg_wtllms.xml`
- `com_wtllms/wtllms.xml`
- `plg_system_wtmdsitealternateversion/wtmdsitealternateversion.xml`
- `plg_webservices_wtllms/wtllms.xml`
- `.webtolk/build/package.config.json`
- `.webtolk/build/component.config.json`
- `.webtolk/build/plugin.config.json`
- `.webtolk/context/project-context.yaml`
- `.webtolk/evolutions/cursor.json`
- `.webtolk/artifacts/*`
- `.webtolk/logs/*`
- `.packages/pkg_wtllms_1.0.0-beta2.zip` (rebuilt, ignored by Git)

## 2026-07-01 - Version bump to 1.0.0-beta1

- `pkg_wtllms.xml`
- `com_wtllms/wtllms.xml`
- `plg_system_wtmdsitealternateversion/wtmdsitealternateversion.xml`
- `plg_webservices_wtllms/wtllms.xml`
- `.webtolk/build/package.config.json`
- `.webtolk/build/component.config.json`
- `.webtolk/build/plugin.config.json`
- `.webtolk/context/project-context.yaml`
- `.webtolk/evolutions/cursor.json`
- `.webtolk/artifacts/artifact-index.md`
- `.webtolk/artifacts/implementation/changed-files.md`
- `.webtolk/artifacts/implementation/change-summary.md`
- `.webtolk/artifacts/assurance/test-plan.md`
- `.webtolk/artifacts/assurance/test-cases.md`
- `.webtolk/artifacts/release/release-notes.md`
- `.webtolk/artifacts/release/migration-notes.md`
- `.webtolk/artifacts/release/patch.md`
- `.webtolk/logs/task-log.md`
- `.webtolk/logs/agent-log.md`
- `.webtolk/logs/verification-log.md`
- `.webtolk/logs/tool-telemetry.ndjson`
- `.packages/pkg_wtllms_1.0.0-beta1.zip` (rebuilt, ignored by Git)

## 2026-07-01 - Audit-fix cleanup

- `com_wtllms/admin/src/Model/ProfileModel.php`
- `com_wtllms/admin/src/Model/DocumentModel.php`
- `com_wtllms/script.php`
- `phing.xml`
- `.webtolk/build/package.config.json`
- `.webtolk/artifacts/architecture/architecture.md`
- `.webtolk/artifacts/architecture/implementation-plan.md`
- `.webtolk/artifacts/assurance/review-findings.md`
- `.webtolk/artifacts/assurance/test-plan.md`
- `.webtolk/artifacts/assurance/test-cases.md`
- `.webtolk/artifacts/implementation/changed-files.md`
- `.webtolk/artifacts/implementation/change-summary.md`
- `.webtolk/artifacts/evolve/evolution-report.md`
- `.webtolk/artifacts/release/release-notes.md`
- `.webtolk/artifacts/release/migration-notes.md`
- `.webtolk/artifacts/release/patch.md`
- `.webtolk/artifacts/artifact-index.md`
- `.webtolk/context/project-context.yaml`
- `.webtolk/evolutions/cursor.json`
- `.webtolk/logs/task-log.md`
- `.webtolk/logs/agent-log.md`
- `.webtolk/logs/verification-log.md`
- `.webtolk/logs/tool-telemetry.ndjson`
- `.packages/pkg_wtllms_0.1.30.zip` (rebuilt, ignored by Git)

## 2026-07-01 - API controller consolidation

- `com_wtllms/api/src/Controller/WtllmsController.php`
- `com_wtllms/script.php`
- `phing.xml`
- `.webtolk/build/package.config.json`
- Deleted `com_wtllms/api/src/Controller/DocumentController.php`
- Deleted `com_wtllms/api/src/Controller/ImportController.php`
- Deleted `com_wtllms/api/src/Controller/IntentsController.php`
- Deleted `com_wtllms/api/src/Controller/PagesController.php`
- Deleted `com_wtllms/api/src/Controller/ProfileController.php`
- Deleted `com_wtllms/api/src/Controller/SchemaController.php`
- `plg_webservices_wtllms/src/Extension/Wtllms.php`
- `.webtolk/artifacts/implementation/changed-files.md`
- `.webtolk/artifacts/implementation/change-summary.md`
- `.webtolk/artifacts/assurance/review-findings.md`
- `.webtolk/artifacts/assurance/test-cases.md`
- `.webtolk/artifacts/orchestration/todo.md`
- `.webtolk/artifacts/orchestration/stage-decision.md`
- `.webtolk/artifacts/orchestration/next-skill-handoff.md`
- `.webtolk/artifacts/release/release-notes.md`
- `.webtolk/artifacts/release/patch.md`
- `.webtolk/artifacts/release/migration-notes.md`
- `.webtolk/logs/task-log.md`
- `.webtolk/logs/agent-log.md`
- `.webtolk/logs/verification-log.md`
- `.webtolk/logs/tool-telemetry.ndjson`

## 2026-07-01 - P1 admin document generation handler removal

- `com_wtllms/admin/src/Controller/DocumentController.php`
- `com_wtllms/api/src/Controller/DocumentController.php`
- `plg_webservices_wtllms/src/Extension/Wtllms.php`
- `com_wtllms/admin/src/Service/SchemaDescriptorService.php`
- `README.md`
- `.webtolk/artifacts/orchestration/todo.md`
- `.webtolk/artifacts/assurance/review-findings.md`
- `.webtolk/artifacts/implementation/changed-files.md`
- `.webtolk/artifacts/implementation/change-summary.md`
- `.webtolk/artifacts/assurance/test-cases.md`
- `.webtolk/artifacts/orchestration/next-skill-handoff.md`
- `.webtolk/artifacts/orchestration/stage-decision.md`
- `.webtolk/artifacts/evolve/evolution-report.md`
- `.webtolk/artifacts/investigation/status-recovery-2026-07-01.md`
- `.webtolk/artifacts/artifact-index.md`
- `.webtolk/context/project-context.yaml`
- `.webtolk/logs/task-log.md`
- `.webtolk/logs/agent-log.md`
- `.webtolk/logs/verification-log.md`
- `.webtolk/logs/tool-telemetry.ndjson`

## 2026-06-29 - Joomla standards and security audit hardening

- `com_wtllms/admin/src/Service/TxtBuilderService.php`
- `com_wtllms/admin/src/View/Intent/HtmlView.php`
- `com_wtllms/admin/src/View/Intents/HtmlView.php`
- `com_wtllms/admin/src/View/Page/HtmlView.php`
- `com_wtllms/admin/src/View/Pages/HtmlView.php`
- `com_wtllms/admin/tmpl/_document_edit.php`
- `com_wtllms/admin/tmpl/import/edit.php`
- `com_wtllms/admin/tmpl/intent/edit.php`
- `com_wtllms/admin/tmpl/page/edit.php`
- `com_wtllms/admin/tmpl/profile/edit.php`
- `plg_system_wtmdsitealternateversion/src/Extension/WtMdSiteAlternateVersion.php`
- `.packages/pkg_wtllms_0.1.30.zip` (rebuilt, ignored by Git)
- `.webtolk/context/project-context.yaml`
- `.webtolk/evolutions/cursor.json`
- `.webtolk/artifacts/implementation/changed-files.md`
- `.webtolk/artifacts/implementation/change-summary.md`
- `.webtolk/artifacts/assurance/review-findings.md`
- `.webtolk/artifacts/assurance/test-cases.md`
- `.webtolk/artifacts/assurance/browser-verification-report.md`
- `.webtolk/artifacts/release/release-notes.md`
- `.webtolk/artifacts/orchestration/stage-decision.md`
- `.webtolk/artifacts/evolve/evolution-report.md`
- `.webtolk/logs/task-log.md`
- `.webtolk/logs/agent-log.md`
- `.webtolk/logs/verification-log.md`
- `.webtolk/logs/tool-telemetry.ndjson`

## 2026-06-29 - REST auth route-defaults cleanup and repository initialization

- `plg_webservices_wtllms/src/Extension/Wtllms.php`
- `README.md`
- `.gitignore`
- `.packages/pkg_wtllms_0.1.30.zip` (rebuilt, ignored by Git)
- `.webtolk/context/project-context.yaml`
- `.webtolk/evolutions/cursor.json`
- `.webtolk/artifacts/implementation/changed-files.md`
- `.webtolk/artifacts/implementation/change-summary.md`
- `.webtolk/artifacts/assurance/review-findings.md`
- `.webtolk/artifacts/assurance/test-plan.md`
- `.webtolk/artifacts/assurance/test-cases.md`
- `.webtolk/artifacts/assurance/browser-verification-report.md`
- `.webtolk/artifacts/assurance/full-user-browser-rest-ai-agent-report-2026-06-29.md`
- `.webtolk/artifacts/release/release-notes.md`
- `.webtolk/artifacts/release/migration-notes.md`
- `.webtolk/artifacts/release/patch.md`
- `.webtolk/artifacts/orchestration/stage-decision.md`
- `.webtolk/artifacts/orchestration/next-skill-handoff.md`
- `.webtolk/artifacts/orchestration/todo.md`
- `.webtolk/artifacts/evolve/evolution-report.md`
- `.webtolk/logs/task-log.md`
- `.webtolk/logs/agent-log.md`
- `.webtolk/logs/verification-log.md`
- `.webtolk/logs/tool-telemetry.ndjson`

## 2026-06-29 - P3 toolbar-generate language key cleanup and artifact reconciliation

- `com_wtllms/admin/language/en-GB/com_wtllms.ini`
- `com_wtllms/admin/language/ru-RU/com_wtllms.ini`
- `.packages/pkg_wtllms_0.1.30.zip`
- `.webtolk/context/project-context.yaml`
- `.webtolk/evolutions/cursor.json`
- `.webtolk/artifacts/implementation/changed-files.md`
- `.webtolk/artifacts/implementation/change-summary.md`
- `.webtolk/artifacts/assurance/review-findings.md`
- `.webtolk/artifacts/assurance/test-plan.md`
- `.webtolk/artifacts/assurance/test-cases.md`
- `.webtolk/artifacts/assurance/browser-verification-report.md`
- `.webtolk/artifacts/release/release-notes.md`
- `.webtolk/artifacts/release/migration-notes.md`
- `.webtolk/artifacts/release/patch.md`
- `.webtolk/artifacts/orchestration/stage-decision.md`
- `.webtolk/artifacts/orchestration/next-skill-handoff.md`
- `.webtolk/artifacts/orchestration/todo.md`
- `.webtolk/artifacts/evolve/evolution-report.md`
- `.webtolk/logs/task-log.md`
- `.webtolk/logs/agent-log.md`
- `.webtolk/logs/verification-log.md`
- `.webtolk/logs/tool-telemetry.ndjson`

## 2026-06-29 - P2 API administrator model bridge cleanup

- `com_wtllms/api/src/Controller/AbstractApiController.php`
- `com_wtllms/api/src/Controller/DocumentController.php`
- `com_wtllms/api/src/Controller/ProfileController.php`
- `com_wtllms/api/src/Controller/ImportController.php`
- `com_wtllms/api/src/Controller/IntentsController.php`
- `com_wtllms/api/src/Controller/PagesController.php`
- `com_wtllms/admin/src/Model/DocumentModel.php`
- `com_wtllms/admin/src/Model/ImportModel.php`
- `com_wtllms/script.php`
- Deleted `com_wtllms/api/src/Model/DocumentModel.php`
- Deleted `com_wtllms/api/src/Model/ImportModel.php`
- Deleted `com_wtllms/api/src/Model/IntentModel.php`
- Deleted `com_wtllms/api/src/Model/IntentsModel.php`
- Deleted `com_wtllms/api/src/Model/PageModel.php`
- Deleted `com_wtllms/api/src/Model/PagesModel.php`
- Deleted `com_wtllms/api/src/Model/ProfileModel.php`
- `.packages/pkg_wtllms_0.1.30.zip`
- `.webtolk/context/project-context.yaml`
- `.webtolk/evolutions/cursor.json`
- `.webtolk/artifacts/implementation/changed-files.md`
- `.webtolk/artifacts/implementation/change-summary.md`
- `.webtolk/artifacts/assurance/review-findings.md`
- `.webtolk/artifacts/assurance/test-plan.md`
- `.webtolk/artifacts/assurance/test-cases.md`
- `.webtolk/artifacts/assurance/browser-verification-report.md`
- `.webtolk/artifacts/release/release-notes.md`
- `.webtolk/artifacts/release/migration-notes.md`
- `.webtolk/artifacts/release/patch.md`
- `.webtolk/artifacts/orchestration/stage-decision.md`
- `.webtolk/artifacts/orchestration/next-skill-handoff.md`
- `.webtolk/artifacts/orchestration/todo.md`
- `.webtolk/artifacts/evolve/evolution-report.md`
- `.webtolk/logs/task-log.md`
- `.webtolk/logs/agent-log.md`
- `.webtolk/logs/verification-log.md`
- `.webtolk/logs/tool-telemetry.ndjson`

## 2026-06-28 - llms.json multiline rule arrays before plugin trigger

- `com_wtllms/admin/src/Service/JsonBuilderService.php`
- `pkg_wtllms.xml`
- `com_wtllms/wtllms.xml`
- `plg_system_wtmdsitealternateversion/wtmdsitealternateversion.xml`
- `plg_webservices_wtllms/wtllms.xml`
- `.packages/pkg_wtllms_0.1.30.zip`
- `.webtolk/context/project-context.yaml`
- `.webtolk/artifacts/implementation/changed-files.md`
- `.webtolk/artifacts/implementation/change-summary.md`
- `.webtolk/artifacts/assurance/review-findings.md`
- `.webtolk/artifacts/assurance/test-plan.md`
- `.webtolk/artifacts/assurance/test-cases.md`
- `.webtolk/artifacts/assurance/browser-verification-report.md`
- `.webtolk/artifacts/release/release-notes.md`
- `.webtolk/artifacts/release/migration-notes.md`
- `.webtolk/artifacts/release/patch.md`
- `.webtolk/artifacts/orchestration/stage-decision.md`
- `.webtolk/artifacts/orchestration/next-skill-handoff.md`
- `.webtolk/artifacts/evolve/evolution-report.md`
- `.webtolk/evolutions/cursor.json`
- `.webtolk/logs/task-log.md`
- `.webtolk/logs/agent-log.md`
- `.webtolk/logs/verification-log.md`
- `.webtolk/logs/tool-telemetry.ndjson`

## 2026-06-28 - Nested office list and ISO generated_at

- `com_wtllms/admin/src/Service/TxtBuilderService.php`
- `com_wtllms/admin/src/Service/JsonBuilderService.php`
- `com_wtllms/admin/src/Service/SchemaDescriptorService.php`
- `pkg_wtllms.xml`
- `com_wtllms/wtllms.xml`
- `plg_system_wtmdsitealternateversion/wtmdsitealternateversion.xml`
- `plg_webservices_wtllms/wtllms.xml`
- `.webtolk/build/package.config.json`
- `.webtolk/build/component.config.json`
- `.webtolk/build/plugin.config.json`
- `.packages/pkg_wtllms_0.1.29.zip`
- `.webtolk/context/project-context.yaml`
- `.webtolk/artifacts/implementation/changed-files.md`
- `.webtolk/artifacts/implementation/change-summary.md`
- `.webtolk/artifacts/assurance/test-cases.md`
- `.webtolk/artifacts/assurance/browser-verification-report.md`
- `.webtolk/artifacts/release/release-notes.md`
- `.webtolk/artifacts/release/migration-notes.md`
- `.webtolk/artifacts/release/patch.md`
- `.webtolk/artifacts/orchestration/stage-decision.md`
- `.webtolk/artifacts/orchestration/next-skill-handoff.md`
- `.webtolk/artifacts/evolve/evolution-report.md`
- `.webtolk/evolutions/cursor.json`
- `.webtolk/logs/task-log.md`
- `.webtolk/logs/agent-log.md`
- `.webtolk/logs/verification-log.md`
- `.webtolk/logs/tool-telemetry.ndjson`

## 2026-06-28 - llms.txt fallback multiline formatting fix

- `com_wtllms/admin/src/Service/TxtBuilderService.php`
- `pkg_wtllms.xml`
- `com_wtllms/wtllms.xml`
- `plg_system_wtmdsitealternateversion/wtmdsitealternateversion.xml`
- `plg_webservices_wtllms/wtllms.xml`
- `.webtolk/build/package.config.json`
- `.webtolk/build/component.config.json`
- `.webtolk/build/plugin.config.json`
- `.packages/pkg_wtllms_0.1.28.zip`
- `.webtolk/context/project-context.yaml`
- `.webtolk/artifacts/implementation/changed-files.md`
- `.webtolk/artifacts/implementation/change-summary.md`
- `.webtolk/artifacts/assurance/review-findings.md`
- `.webtolk/artifacts/assurance/test-cases.md`
- `.webtolk/artifacts/assurance/browser-verification-report.md`
- `.webtolk/artifacts/release/release-notes.md`
- `.webtolk/artifacts/release/migration-notes.md`
- `.webtolk/artifacts/release/patch.md`
- `.webtolk/artifacts/orchestration/stage-decision.md`
- `.webtolk/artifacts/orchestration/next-skill-handoff.md`
- `.webtolk/artifacts/evolve/evolution-report.md`
- `.webtolk/evolutions/cursor.json`
- `.webtolk/logs/task-log.md`
- `.webtolk/logs/agent-log.md`
- `.webtolk/logs/verification-log.md`
- `.webtolk/logs/tool-telemetry.ndjson`

## 2026-06-28 - Canonical page form save validation fix

- `com_wtllms/admin/forms/page.xml`
- `.packages/pkg_wtllms_0.1.27.zip`
- `.webtolk/context/project-context.yaml`
- `.webtolk/artifacts/implementation/changed-files.md`
- `.webtolk/artifacts/implementation/change-summary.md`
- `.webtolk/artifacts/assurance/review-findings.md`
- `.webtolk/artifacts/assurance/test-cases.md`
- `.webtolk/artifacts/assurance/browser-verification-report.md`
- `.webtolk/artifacts/release/release-notes.md`
- `.webtolk/artifacts/release/migration-notes.md`
- `.webtolk/artifacts/release/patch.md`
- `.webtolk/artifacts/orchestration/stage-decision.md`
- `.webtolk/artifacts/orchestration/next-skill-handoff.md`
- `.webtolk/logs/task-log.md`
- `.webtolk/logs/agent-log.md`
- `.webtolk/logs/verification-log.md`
- `.webtolk/logs/tool-telemetry.ndjson`

## 2026-06-28 - llms.json Import submenu order

- `com_wtllms/wtllms.xml`
- `.packages/pkg_wtllms_0.1.27.zip`
- `.webtolk/context/project-context.yaml`
- `.webtolk/artifacts/implementation/changed-files.md`
- `.webtolk/artifacts/implementation/change-summary.md`
- `.webtolk/artifacts/assurance/test-cases.md`
- `.webtolk/artifacts/assurance/browser-verification-report.md`
- `.webtolk/artifacts/orchestration/stage-decision.md`
- `.webtolk/artifacts/orchestration/next-skill-handoff.md`
- `.webtolk/logs/task-log.md`
- `.webtolk/logs/agent-log.md`
- `.webtolk/logs/verification-log.md`
- `.webtolk/logs/tool-telemetry.ndjson`

## 2026-06-28 - Profile toolbar cleanup and singleton-id recovery

- `com_wtllms/admin/src/View/Profile/HtmlView.php`
- `com_wtllms/admin/src/Model/ProfileModel.php`
- `.webtolk/artifacts/implementation/changed-files.md`
- `.webtolk/artifacts/implementation/change-summary.md`
- `.webtolk/artifacts/assurance/review-findings.md`
- `.webtolk/artifacts/assurance/test-cases.md`
- `.webtolk/artifacts/assurance/browser-verification-report.md`
- `.webtolk/logs/task-log.md`
- `.webtolk/logs/agent-log.md`
- `.webtolk/logs/verification-log.md`
- `.webtolk/artifacts/orchestration/stage-decision.md`
- `.webtolk/artifacts/orchestration/next-skill-handoff.md`
- `.webtolk/logs/tool-telemetry.ndjson`

## 2026-06-23 - 0.1.26 Joomla-canonical API rewrite

- `com_wtllms/api/src/Controller/AbstractApiController.php`
- `com_wtllms/api/src/Controller/DocumentController.php`
- `com_wtllms/api/src/Controller/ImportController.php`
- `com_wtllms/api/src/Controller/IntentsController.php`
- `com_wtllms/api/src/Controller/PagesController.php`
- `com_wtllms/api/src/Controller/ProfileController.php`
- `com_wtllms/api/src/Controller/SchemaController.php`
- `com_wtllms/api/src/Controller/JsonController.php` (deleted)
- `com_wtllms/api/src/Controller/JsonControllerTrait.php` (deleted)
- `com_wtllms/api/src/Model/DocumentModel.php`
- `com_wtllms/api/src/Model/ImportModel.php`
- `com_wtllms/api/src/Model/IntentModel.php`
- `com_wtllms/api/src/Model/IntentsModel.php`
- `com_wtllms/api/src/Model/PageModel.php`
- `com_wtllms/api/src/Model/PagesModel.php`
- `com_wtllms/api/src/Model/ProfileModel.php`
- `com_wtllms/admin/src/Model/DocumentModel.php`
- `com_wtllms/admin/src/Model/ImportModel.php`
- `com_wtllms/admin/src/Model/IntentModel.php`
- `com_wtllms/admin/src/Model/IntentsModel.php`
- `com_wtllms/admin/src/Model/PageModel.php`
- `com_wtllms/admin/src/Model/PagesModel.php`
- `com_wtllms/admin/src/Model/ProfileModel.php`
- `com_wtllms/admin/src/Service/SchemaDescriptorService.php`
- `plg_webservices_wtllms/src/Extension/Wtllms.php`
- `pkg_wtllms.xml`
- `com_wtllms/wtllms.xml`
- `plg_webservices_wtllms/wtllms.xml`
- `plg_system_wtmdsitealternateversion/wtmdsitealternateversion.xml`
- `.webtolk/build/package.config.json`
- `.webtolk/build/component.config.json`
- `.webtolk/build/plugin.config.json`
- `.webtolk/artifacts/implementation/change-summary.md`
- `.webtolk/artifacts/implementation/changed-files.md`
- `.webtolk/artifacts/assurance/review-findings.md`
- `.webtolk/artifacts/assurance/test-cases.md`
- `.webtolk/artifacts/assurance/browser-verification-report.md`
- `.webtolk/artifacts/orchestration/stage-decision.md`
- `.webtolk/artifacts/orchestration/next-skill-handoff.md`
- `.webtolk/artifacts/release/patch.md`
- `.webtolk/artifacts/release/release-notes.md`
- `.webtolk/artifacts/release/migration-notes.md`
- `.webtolk/artifacts/evolve/evolution-report.md`
- `.webtolk/context/project-context.yaml`
- `.webtolk/evolutions/cursor.json`
- `.webtolk/logs/task-log.md`
- `.webtolk/logs/agent-log.md`
- `.webtolk/logs/verification-log.md`
- `.webtolk/logs/tool-telemetry.ndjson`

## 2026-06-23 - API surface cleanup after route audit

- `com_wtllms/api/src/Controller/JsonControllerTrait.php`
- `.webtolk/artifacts/implementation/change-summary.md`
- `.webtolk/artifacts/implementation/changed-files.md`
- `.webtolk/artifacts/assurance/review-findings.md`
- `.webtolk/artifacts/assurance/test-cases.md`
- `.webtolk/logs/task-log.md`
- `.webtolk/logs/agent-log.md`
- `.webtolk/logs/verification-log.md`
- `.webtolk/logs/tool-telemetry.ndjson`

## 2026-06-23 - Audit point 6 admin-model-backed REST canon

- `com_wtllms/api/src/Controller/JsonControllerTrait.php`
- `com_wtllms/api/src/Controller/ProfileController.php`
- `com_wtllms/api/src/Controller/IntentsController.php`
- `com_wtllms/api/src/Controller/PagesController.php`
- `com_wtllms/api/src/Controller/DocumentController.php`
- `com_wtllms/admin/src/Model/ProfileModel.php`
- `com_wtllms/admin/src/Model/IntentModel.php`
- `com_wtllms/admin/src/Model/IntentsModel.php`
- `com_wtllms/admin/src/Model/PageModel.php`
- `com_wtllms/admin/src/Model/PagesModel.php`
- `com_wtllms/admin/src/Model/DocumentModel.php`
- `com_wtllms/admin/language/en-GB/com_wtllms.ini`
- `com_wtllms/admin/language/ru-RU/com_wtllms.ini`
- `.webtolk/artifacts/implementation/change-summary.md`
- `.webtolk/artifacts/implementation/changed-files.md`
- `.webtolk/artifacts/assurance/review-findings.md`
- `.webtolk/artifacts/assurance/test-cases.md`
- `.webtolk/artifacts/assurance/browser-verification-report.md`
- `.webtolk/artifacts/orchestration/stage-decision.md`
- `.webtolk/artifacts/orchestration/next-skill-handoff.md`
- `.webtolk/logs/task-log.md`
- `.webtolk/logs/agent-log.md`
- `.webtolk/logs/verification-log.md`
- `.webtolk/logs/tool-telemetry.ndjson`
- `.webtolk/evolutions/cursor.json`

## 2026-06-23 - Audit point 5 public force_update removal

- `plg_system_wtmdsitealternateversion/src/Extension/WtMdSiteAlternateVersion.php`
- `.packages/pkg_wtllms_0.1.25.zip`
- `.webtolk/context/project-context.yaml`
- `.webtolk/evolutions/cursor.json`
- updated flow artifacts and logs for audit point 5 closure

## 2026-06-23 - Audit point 4 REST/admin ACL checks

- `com_wtllms/admin/access.xml`
- `com_wtllms/admin/src/Controller/DocumentController.php`
- `com_wtllms/api/src/Controller/JsonControllerTrait.php`
- `com_wtllms/api/src/Controller/DocumentController.php`
- `com_wtllms/api/src/Controller/ProfileController.php`
- `com_wtllms/api/src/Controller/IntentsController.php`
- `com_wtllms/api/src/Controller/PagesController.php`
- `com_wtllms/api/src/Controller/JsonController.php`
- `com_wtllms/api/src/Controller/SchemaController.php`
- `com_wtllms/admin/language/en-GB/com_wtllms.ini`
- `com_wtllms/admin/language/ru-RU/com_wtllms.ini`
- `.packages/pkg_wtllms_0.1.25.zip`
- `.webtolk/context/project-context.yaml`
- `.webtolk/artifacts/implementation/change-summary.md`
- `.webtolk/artifacts/implementation/changed-files.md`
- `.webtolk/artifacts/assurance/test-cases.md`
- `.webtolk/artifacts/assurance/review-findings.md`
- `.webtolk/artifacts/release/patch.md`
- `.webtolk/artifacts/release/release-notes.md`
- `.webtolk/artifacts/release/migration-notes.md`
- `.webtolk/logs/task-log.md`
- `.webtolk/logs/agent-log.md`
- `.webtolk/logs/verification-log.md`
- `.webtolk/logs/tool-telemetry.ndjson`
- `.webtolk/evolutions/cursor.json`

## 2026-06-23 - Audit point 3 legacy llms.json fields removal

- `com_wtllms/admin/forms/document.xml`
- `com_wtllms/admin/forms/forms/document.xml`
- `com_wtllms/admin/src/Model/DocumentModel.php`
- `com_wtllms/admin/src/View/Llmsjson/HtmlView.php`
- `com_wtllms/admin/sql/install.mysql.utf8.sql`
- `com_wtllms/admin/language/en-GB/com_wtllms.ini`
- `com_wtllms/admin/language/ru-RU/com_wtllms.ini`
- `com_wtllms/script.php`
- `.packages/pkg_wtllms_0.1.25.zip`
- `.webtolk/context/project-context.yaml`
- `.webtolk/artifacts/implementation/change-summary.md`
- `.webtolk/artifacts/implementation/changed-files.md`
- `.webtolk/artifacts/assurance/test-cases.md`
- `.webtolk/artifacts/assurance/review-findings.md`
- `.webtolk/artifacts/release/patch.md`
- `.webtolk/artifacts/release/release-notes.md`
- `.webtolk/artifacts/release/migration-notes.md`
- `.webtolk/logs/task-log.md`
- `.webtolk/logs/agent-log.md`
- `.webtolk/logs/verification-log.md`
- `.webtolk/logs/tool-telemetry.ndjson`
- `.webtolk/evolutions/cursor.json`

## 2026-06-23 - Audit point 2 PHP 8.1 compatibility

- `com_wtllms/admin/src/Service/ComponentLogService.php`
- `plg_system_wtmdsitealternateversion/src/Extension/WtMdSiteAlternateVersion.php`

## 2026-06-23 - Profile fieldsets Bootstrap tabs

- `com_wtllms/admin/tmpl/profile/edit.php`

## 2026-06-23 - Package root migration and Phing exclusions

- `.webtolk/build/package.config.json`
- `.webtolk/build/component.config.json`
- `.webtolk/build/plugin.config.json`
- `pkg_wtllms.xml`
- `language/`
- `com_wtllms/`
- `plg_system_wtmdsitealternateversion/`
- `plg_webservices_wtllms/`
- deleted `administrator/`
- deleted `api/`
- deleted `plugins/`
- deleted `pkg_wtllms/`

## 2026-06-23 - SQL migration consolidation before public release

- `.webtolk/rules/base.md`
- `administrator/components/com_wtllms/script.php`
- `pkg_wtllms/com_wtllms/script.php`
- `administrator/components/com_wtllms/wtllms.xml`
- `pkg_wtllms/com_wtllms/wtllms.xml`
- deleted `administrator/components/com_wtllms/sql/updates/mysql/0.1.0.sql`
- deleted `administrator/components/com_wtllms/sql/updates/mysql/0.1.4.sql`
- deleted `administrator/components/com_wtllms/sql/updates/mysql/0.1.9.sql`
- deleted `administrator/components/com_wtllms/sql/updates/mysql/0.1.10.sql`
- deleted `pkg_wtllms/com_wtllms/admin/sql/updates/mysql/0.1.0.sql`
- deleted `pkg_wtllms/com_wtllms/admin/sql/updates/mysql/0.1.4.sql`
- deleted `pkg_wtllms/com_wtllms/admin/sql/updates/mysql/0.1.9.sql`
- deleted `pkg_wtllms/com_wtllms/admin/sql/updates/mysql/0.1.10.sql`

## 2026-06-22 - 0.1.25 Import view and audience help

- `administrator/components/com_wtllms/forms/import.xml`
- `pkg_wtllms/com_wtllms/admin/forms/import.xml`
- `administrator/components/com_wtllms/forms/profile.xml`
- `pkg_wtllms/com_wtllms/admin/forms/profile.xml`
- `administrator/components/com_wtllms/src/Controller/ImportController.php`
- `pkg_wtllms/com_wtllms/admin/src/Controller/ImportController.php`
- `administrator/components/com_wtllms/src/Model/ImportModel.php`
- `pkg_wtllms/com_wtllms/admin/src/Model/ImportModel.php`
- `administrator/components/com_wtllms/src/View/Import/HtmlView.php`
- `pkg_wtllms/com_wtllms/admin/src/View/Import/HtmlView.php`
- `administrator/components/com_wtllms/tmpl/import/edit.php`
- `pkg_wtllms/com_wtllms/admin/tmpl/import/edit.php`
- `administrator/components/com_wtllms/src/Controller/DisplayController.php`
- `pkg_wtllms/com_wtllms/admin/src/Controller/DisplayController.php`
- `administrator/components/com_wtllms/src/Model/ProfileModel.php`
- `pkg_wtllms/com_wtllms/admin/src/Model/ProfileModel.php`
- `api/components/com_wtllms/src/Controller/ProfileController.php`
- `pkg_wtllms/com_wtllms/api/src/Controller/ProfileController.php`
- `administrator/components/com_wtllms/src/Service/SchemaDescriptorService.php`
- `pkg_wtllms/com_wtllms/admin/src/Service/SchemaDescriptorService.php`
- `administrator/components/com_wtllms/language/en-GB/com_wtllms.ini`
- `administrator/components/com_wtllms/language/en-GB/com_wtllms.sys.ini`
- `administrator/components/com_wtllms/language/ru-RU/com_wtllms.ini`
- `administrator/components/com_wtllms/language/ru-RU/com_wtllms.sys.ini`
- `pkg_wtllms/com_wtllms/admin/language/en-GB/com_wtllms.ini`
- `pkg_wtllms/com_wtllms/admin/language/en-GB/com_wtllms.sys.ini`
- `pkg_wtllms/com_wtllms/admin/language/ru-RU/com_wtllms.ini`
- `pkg_wtllms/com_wtllms/admin/language/ru-RU/com_wtllms.sys.ini`
- `administrator/components/com_wtllms/wtllms.xml`
- `pkg_wtllms/com_wtllms/wtllms.xml`
- `administrator/components/com_wtllms/script.php`
- `pkg_wtllms/com_wtllms/script.php`
- `pkg_wtllms/pkg_wtllms.xml`
- `plugins/system/wtmdsitealternateversion/wtmdsitealternateversion.xml`
- `pkg_wtllms/plg_system_wtmdsitealternateversion/wtmdsitealternateversion.xml`
- `plugins/webservices/wtllms/wtllms.xml`
- `pkg_wtllms/plg_webservices_wtllms/wtllms.xml`
- `.webtolk/build/component.config.json`
- `.webtolk/build/package.config.json`
- `.webtolk/build/plugin.config.json`
- `scripts/build-package.ps1`
- `.packages/package-final-direct-0.1.25/pkg_wtllms_0.1.25.zip`

## 2026-06-22 - 0.1.24 Profile menu and REST same_as

- `administrator/components/com_wtllms/wtllms.xml`
- `pkg_wtllms/com_wtllms/wtllms.xml`
- `administrator/components/com_wtllms/script.php`
- `pkg_wtllms/com_wtllms/script.php`
- `api/components/com_wtllms/src/Controller/ProfileController.php`
- `pkg_wtllms/com_wtllms/api/src/Controller/ProfileController.php`
- `administrator/components/com_wtllms/language/en-GB/com_wtllms.ini`
- `administrator/components/com_wtllms/language/ru-RU/com_wtllms.ini`
- `pkg_wtllms/com_wtllms/admin/language/en-GB/com_wtllms.ini`
- `pkg_wtllms/com_wtllms/admin/language/ru-RU/com_wtllms.ini`
- `pkg_wtllms/pkg_wtllms.xml`
- `pkg_wtllms/plg_system_wtmdsitealternateversion/wtmdsitealternateversion.xml`
- `pkg_wtllms/plg_webservices_wtllms/wtllms.xml`
- `.webtolk/build/*.json`
- `scripts/build-package.ps1`
- `.webtolk/tmp/rest-profile-same-as-0.1.24.json`
- `.packages/package-final-direct-0.1.24c/pkg_wtllms_0.1.24.zip`

## Package
- `pkg_wtllms/pkg_wtllms.xml`
- `pkg_wtllms/language/en-GB/pkg_wtllms.ini`
- `pkg_wtllms/language/en-GB/pkg_wtllms.sys.ini`
- `pkg_wtllms/packages/com_wtllms.zip` *(generated child archive)*
- `pkg_wtllms/packages/plg_system_wtmdsitealternateversion.zip` *(generated child archive)*

## Component
- `administrator/components/com_wtllms/wtllms.xml`
- `administrator/components/com_wtllms/access.xml`
- `administrator/components/com_wtllms/config.xml`
- `administrator/components/com_wtllms/script.php`
- `administrator/components/com_wtllms/services/provider.php`
- `administrator/components/com_wtllms/forms/document.xml`
- `administrator/components/com_wtllms/sql/install.mysql.utf8.sql`
- `administrator/components/com_wtllms/sql/uninstall.mysql.utf8.sql`
- `administrator/components/com_wtllms/sql/updates/mysql/0.1.0.sql`
- `administrator/components/com_wtllms/src/Controller/DisplayController.php`
- `administrator/components/com_wtllms/src/Controller/DocumentController.php`
- `administrator/components/com_wtllms/src/Extension/WtllmsComponent.php`
- `administrator/components/com_wtllms/src/Model/DebugErrorAwareTrait.php`
- `administrator/components/com_wtllms/src/Model/DocumentModel.php`
- `administrator/components/com_wtllms/src/Table/DocumentTable.php`
- `administrator/components/com_wtllms/src/View/Document/HtmlView.php`
- `administrator/components/com_wtllms/tmpl/document/edit.php`
- `administrator/components/com_wtllms/language/en-GB/com_wtllms.ini`
- `administrator/components/com_wtllms/language/en-GB/com_wtllms.sys.ini`

## Renamed Plugin
- `plugins/system/wtmdsitealternateversion/wtmdsitealternateversion.xml`
- `plugins/system/wtmdsitealternateversion/services/provider.php`
- `plugins/system/wtmdsitealternateversion/src/Extension/WtMdSiteAlternateVersion.php`
- `plugins/system/wtmdsitealternateversion/language/en-GB/plg_system_wtmdsitealternateversion.ini`
- `plugins/system/wtmdsitealternateversion/language/en-GB/plg_system_wtmdsitealternateversion.sys.ini`

## Removed/Renamed Source Paths
- `plugins/system/mdsitealternateversion/*` renamed to `plugins/system/wtmdsitealternateversion/*`

## Build
- `.webtolk/build/component.config.json`
- `.webtolk/build/plugin.config.json`
- `.webtolk/build/package.config.json`
- `scripts/build-package.ps1`
- `.packages/package-final-0d90ba52/pkg_wtllms_0.1.0.zip` *(verified fresh package)*
- `.packages/package-final-c9c5c279/pkg_wtllms_0.1.0.zip` *(rebuilt on 2026-06-16 with current manifest dates)*
- `.packages/pkg_wtllms_0.1.0.zip` *(canonical copy of the latest rebuilt package)*
- `.packages/package-final-a4a64fa2/pkg_wtllms_0.1.1.zip` *(browser-verified package with `llms.txt` drift status)*
- `.packages/pkg_wtllms_0.1.1.zip` *(canonical copy of the latest `0.1.1` package)*
- `.packages/package-final-75945df0/pkg_wtllms_0.1.2.zip` *(browser-verified flat child-directory package)*
- `.packages/pkg_wtllms_0.1.2.zip` *(canonical copy of the latest `0.1.2` package)*

## 0.1.2 Version/Layout Update
- `pkg_wtllms/pkg_wtllms.xml`
- `pkg_wtllms/com_wtllms/**`
- `pkg_wtllms/plg_system_wtmdsitealternateversion/**`
- `administrator/components/com_wtllms/wtllms.xml`
- `plugins/system/wtmdsitealternateversion/wtmdsitealternateversion.xml`
- `.webtolk/build/component.config.json`
- `.webtolk/build/plugin.config.json`
- `.webtolk/build/package.config.json`
- `scripts/build-package.ps1`

## 0.1.3 Singleton Form Simplification
- `administrator/components/com_wtllms/forms/document.xml`
- `administrator/components/com_wtllms/src/Model/DocumentModel.php`
- `administrator/components/com_wtllms/wtllms.xml`
- `pkg_wtllms/com_wtllms/admin/forms/document.xml`
- `pkg_wtllms/com_wtllms/admin/forms/forms/document.xml`
- `pkg_wtllms/com_wtllms/admin/src/Model/DocumentModel.php`
- `pkg_wtllms/com_wtllms/wtllms.xml`
- `pkg_wtllms/pkg_wtllms.xml`
- `pkg_wtllms/plg_system_wtmdsitealternateversion/wtmdsitealternateversion.xml`
- `plugins/system/wtmdsitealternateversion/wtmdsitealternateversion.xml`
- `.webtolk/build/component.config.json`
- `.webtolk/build/plugin.config.json`
- `.webtolk/build/package.config.json`
- `scripts/build-package.ps1`
- `.packages/package-final-f8d2cbb6/pkg_wtllms_0.1.3.zip` *(browser-verified package)*
- `.packages/pkg_wtllms_0.1.3.zip` *(canonical copy of the latest `0.1.3` package)*

## 0.1.4 Split Admin Views And llms-full
- `administrator/components/com_wtllms/forms/document.xml`
- `administrator/components/com_wtllms/sql/install.mysql.utf8.sql`
- `administrator/components/com_wtllms/sql/updates/mysql/0.1.4.sql`
- `administrator/components/com_wtllms/script.php`
- `administrator/components/com_wtllms/src/Controller/DisplayController.php`
- `administrator/components/com_wtllms/src/Controller/DocumentController.php`
- `administrator/components/com_wtllms/src/Model/DocumentModel.php`
- `administrator/components/com_wtllms/src/View/DocumentEditView.php`
- `administrator/components/com_wtllms/src/View/Llmstxt/HtmlView.php`
- `administrator/components/com_wtllms/src/View/Llmsfull/HtmlView.php`
- `administrator/components/com_wtllms/src/View/Llmsjson/HtmlView.php`
- `administrator/components/com_wtllms/src/View/Document/HtmlView.php`
- `administrator/components/com_wtllms/tmpl/_document_edit.php`
- `administrator/components/com_wtllms/tmpl/llmstxt/edit.php`
- `administrator/components/com_wtllms/tmpl/llmsfull/edit.php`
- `administrator/components/com_wtllms/tmpl/llmsjson/edit.php`
- `administrator/components/com_wtllms/tmpl/document/edit.php`
- `administrator/components/com_wtllms/language/en-GB/com_wtllms.ini`
- `administrator/components/com_wtllms/language/en-GB/com_wtllms.sys.ini`
- `administrator/components/com_wtllms/wtllms.xml`
- `pkg_wtllms/com_wtllms/**`
- `plugins/system/wtmdsitealternateversion/wtmdsitealternateversion.xml`
- `pkg_wtllms/plg_system_wtmdsitealternateversion/wtmdsitealternateversion.xml`
- `pkg_wtllms/pkg_wtllms.xml`
- `.webtolk/build/component.config.json`
- `.webtolk/build/plugin.config.json`
- `.webtolk/build/package.config.json`
- `scripts/build-package.ps1`
- `.packages/package-final-bb97450c/pkg_wtllms_0.1.4.zip` *(browser-verified package)*
- `.packages/pkg_wtllms_0.1.4.zip` *(canonical copy of the latest `0.1.4` package)*

## 0.1.5 Preview Toolbar
- `administrator/components/com_wtllms/src/View/DocumentEditView.php`
- `administrator/components/com_wtllms/src/View/Llmstxt/HtmlView.php`
- `administrator/components/com_wtllms/src/View/Llmsfull/HtmlView.php`
- `administrator/components/com_wtllms/src/View/Llmsjson/HtmlView.php`
- `administrator/components/com_wtllms/language/en-GB/com_wtllms.ini`
- `administrator/components/com_wtllms/wtllms.xml`
- `pkg_wtllms/com_wtllms/admin/src/View/DocumentEditView.php`
- `pkg_wtllms/com_wtllms/admin/src/View/Llmstxt/HtmlView.php`
- `pkg_wtllms/com_wtllms/admin/src/View/Llmsfull/HtmlView.php`
- `pkg_wtllms/com_wtllms/admin/src/View/Llmsjson/HtmlView.php`
- `pkg_wtllms/com_wtllms/admin/language/en-GB/com_wtllms.ini`
- `pkg_wtllms/com_wtllms/wtllms.xml`
- `plugins/system/wtmdsitealternateversion/wtmdsitealternateversion.xml`
- `pkg_wtllms/plg_system_wtmdsitealternateversion/wtmdsitealternateversion.xml`
- `pkg_wtllms/pkg_wtllms.xml`
- `.webtolk/build/component.config.json`
- `.webtolk/build/plugin.config.json`
- `.webtolk/build/package.config.json`
- `scripts/build-package.ps1`
- `.packages/package-final-e8a0f7f3/pkg_wtllms_0.1.5.zip` *(browser-installed package)*
- `.packages/pkg_wtllms_0.1.5.zip` *(canonical copy of the latest `0.1.5` package)*

## 2026-06-17 Main Field Parent Stack
- `administrator/components/com_wtllms/forms/document.xml`
- `pkg_wtllms/com_wtllms/admin/forms/document.xml`
- `pkg_wtllms/com_wtllms/admin/forms/forms/document.xml`

## 0.1.6 Parent Stack Delivery
- `pkg_wtllms/pkg_wtllms.xml`
- `pkg_wtllms/com_wtllms/wtllms.xml`
- `administrator/components/com_wtllms/wtllms.xml`
- `pkg_wtllms/plg_system_wtmdsitealternateversion/wtmdsitealternateversion.xml`
- `plugins/system/wtmdsitealternateversion/wtmdsitealternateversion.xml`
- `.webtolk/build/component.config.json`
- `.webtolk/build/plugin.config.json`
- `.webtolk/build/package.config.json`
- `scripts/build-package.ps1`
- `.packages/package-final-33c3ecb9/pkg_wtllms_0.1.6.zip` *(browser-installed package)*
- `.packages/pkg_wtllms_0.1.6.zip` *(canonical copy of the latest `0.1.6` package)*

## 0.1.7 Toolbar, Menu, And Generation UI
- `administrator/components/com_wtllms/src/View/DocumentEditView.php`
- `pkg_wtllms/com_wtllms/admin/src/View/DocumentEditView.php`
- `administrator/components/com_wtllms/forms/document.xml`
- `pkg_wtllms/com_wtllms/admin/forms/document.xml`
- `pkg_wtllms/com_wtllms/admin/forms/forms/document.xml`
- `administrator/components/com_wtllms/language/en-GB/com_wtllms.ini`
- `pkg_wtllms/com_wtllms/admin/language/en-GB/com_wtllms.ini`
- `pkg_wtllms/pkg_wtllms.xml`
- `administrator/components/com_wtllms/wtllms.xml`
- `pkg_wtllms/com_wtllms/wtllms.xml`
- `plugins/system/wtmdsitealternateversion/wtmdsitealternateversion.xml`
- `pkg_wtllms/plg_system_wtmdsitealternateversion/wtmdsitealternateversion.xml`
- `.webtolk/build/component.config.json`
- `.webtolk/build/plugin.config.json`
- `.webtolk/build/package.config.json`
- `scripts/build-package.ps1`
- `.packages/package-final-fb3c392b/pkg_wtllms_0.1.7.zip` *(browser-installed package)*
- `.packages/pkg_wtllms_0.1.7.zip` *(canonical copy of the latest `0.1.7` package)*

## 0.1.8 llms.json Subform Fieldsets
- `administrator/components/com_wtllms/forms/document.xml`
- `pkg_wtllms/com_wtllms/admin/forms/document.xml`
- `pkg_wtllms/com_wtllms/admin/forms/forms/document.xml`
- `administrator/components/com_wtllms/language/en-GB/com_wtllms.ini`
- `pkg_wtllms/com_wtllms/admin/language/en-GB/com_wtllms.ini`
- `administrator/components/com_wtllms/src/View/DocumentEditView.php`
- `pkg_wtllms/com_wtllms/admin/src/View/DocumentEditView.php`
- `pkg_wtllms/pkg_wtllms.xml`
- `administrator/components/com_wtllms/wtllms.xml`
- `pkg_wtllms/com_wtllms/wtllms.xml`
- `plugins/system/wtmdsitealternateversion/wtmdsitealternateversion.xml`
- `pkg_wtllms/plg_system_wtmdsitealternateversion/wtmdsitealternateversion.xml`
- `.webtolk/build/component.config.json`
- `.webtolk/build/plugin.config.json`
- `.webtolk/build/package.config.json`
- `scripts/build-package.ps1`
- `.packages/package-final-cdbbb7d8/pkg_wtllms_0.1.8.zip` *(browser-installed package)*
- `.packages/pkg_wtllms_0.1.8.zip` *(canonical copy of the latest `0.1.8` package)*

## 0.1.9 Structured llms.json, API, Logging, And Webservices
- `administrator/components/com_wtllms/forms/profile.xml`
- `administrator/components/com_wtllms/forms/intent.xml`
- `administrator/components/com_wtllms/forms/page.xml`
- `administrator/components/com_wtllms/sql/updates/mysql/0.1.9.sql`
- `administrator/components/com_wtllms/src/Controller/ProfileController.php`
- `administrator/components/com_wtllms/src/Controller/IntentController.php`
- `administrator/components/com_wtllms/src/Controller/IntentsController.php`
- `administrator/components/com_wtllms/src/Controller/PageController.php`
- `administrator/components/com_wtllms/src/Controller/PagesController.php`
- `administrator/components/com_wtllms/src/Model/ProfileModel.php`
- `administrator/components/com_wtllms/src/Model/IntentModel.php`
- `administrator/components/com_wtllms/src/Model/IntentsModel.php`
- `administrator/components/com_wtllms/src/Model/PageModel.php`
- `administrator/components/com_wtllms/src/Model/PagesModel.php`
- `administrator/components/com_wtllms/src/Table/ProfileTable.php`
- `administrator/components/com_wtllms/src/Table/IntentTable.php`
- `administrator/components/com_wtllms/src/Table/PageTable.php`
- `administrator/components/com_wtllms/src/View/Profile/HtmlView.php`
- `administrator/components/com_wtllms/src/View/Intent/HtmlView.php`
- `administrator/components/com_wtllms/src/View/Intents/HtmlView.php`
- `administrator/components/com_wtllms/src/View/Page/HtmlView.php`
- `administrator/components/com_wtllms/src/View/Pages/HtmlView.php`
- `administrator/components/com_wtllms/src/Service/ComponentLogService.php`
- `administrator/components/com_wtllms/src/Service/JsonBuilderService.php`
- `administrator/components/com_wtllms/src/Service/SchemaDescriptorService.php`
- `administrator/components/com_wtllms/api/src/Controller/ProfileController.php`
- `administrator/components/com_wtllms/api/src/Controller/IntentsController.php`
- `administrator/components/com_wtllms/api/src/Controller/PagesController.php`
- `administrator/components/com_wtllms/api/src/Controller/JsonController.php`
- `administrator/components/com_wtllms/api/src/Controller/JsonControllerTrait.php`
- `administrator/components/com_wtllms/api/src/Controller/SchemaController.php`
- `plugins/webservices/wtllms/**`
- `pkg_wtllms/com_wtllms/**`
- `pkg_wtllms/plg_webservices_wtllms/**`
- `.packages/package-final-d7d52b00/pkg_wtllms_0.1.9.zip` *(built package, browser/runtime verification blocked)*
- `.packages/pkg_wtllms_0.1.9.zip` *(canonical package copy)*

## 0.1.9 Owner Corrections 2026-06-21
- `administrator/components/com_wtllms/script.php`
- `pkg_wtllms/com_wtllms/script.php`
- `administrator/components/com_wtllms/forms/profile.xml`
- `pkg_wtllms/com_wtllms/admin/forms/profile.xml`
- `administrator/components/com_wtllms/src/Model/ProfileModel.php`
- `pkg_wtllms/com_wtllms/admin/src/Model/ProfileModel.php`
- `administrator/components/com_wtllms/language/en-GB/com_wtllms.sys.ini`
- `pkg_wtllms/com_wtllms/admin/language/en-GB/com_wtllms.sys.ini`
- `.packages/package-final-36e6646e/pkg_wtllms_0.1.9.zip` *(browser-installed corrected package)*

## 0.1.9 Profile Name Default 2026-06-21
- `administrator/components/com_wtllms/forms/profile.xml`
- `pkg_wtllms/com_wtllms/admin/forms/profile.xml`
- `administrator/components/com_wtllms/src/Model/ProfileModel.php`
- `pkg_wtllms/com_wtllms/admin/src/Model/ProfileModel.php`
- `.packages/package-final-5c08b485/pkg_wtllms_0.1.9.zip` *(browser-installed corrected package)*

## 0.1.9 Profile Description Default 2026-06-21
- `administrator/components/com_wtllms/forms/profile.xml`
- `pkg_wtllms/com_wtllms/admin/forms/profile.xml`
- `administrator/components/com_wtllms/src/Model/ProfileModel.php`
- `pkg_wtllms/com_wtllms/admin/src/Model/ProfileModel.php`
- `.packages/package-final-00f206bd/pkg_wtllms_0.1.9.zip` *(browser-installed corrected package)*

## 0.1.9 Schema.org Same As Visibility 2026-06-21
- `administrator/components/com_wtllms/forms/profile.xml`
- `pkg_wtllms/com_wtllms/admin/forms/profile.xml`
- `.packages/package-final-60be175e/pkg_wtllms_0.1.9.zip` *(browser-installed corrected package)*

## 0.1.9 Joomla Main Card List Views 2026-06-21
- `administrator/components/com_wtllms/tmpl/intents/default.php`
- `administrator/components/com_wtllms/tmpl/pages/default.php`
- `pkg_wtllms/com_wtllms/admin/tmpl/intents/default.php`
- `pkg_wtllms/com_wtllms/admin/tmpl/pages/default.php`
- `.packages/package-final-b2f8b6e8/pkg_wtllms_0.1.9.zip` *(browser-installed corrected package)*

## 0.1.9 Offices Plain Subform 2026-06-21
- `administrator/components/com_wtllms/forms/profile.xml`
- `pkg_wtllms/com_wtllms/admin/forms/profile.xml`
- `.packages/package-final-03431766/pkg_wtllms_0.1.9.zip` *(browser-installed corrected package)*

## 0.1.9 Contacts Page Menu Item Mode And Fallback Hint 2026-06-21
- `administrator/components/com_wtllms/forms/profile.xml`
- `pkg_wtllms/com_wtllms/admin/forms/profile.xml`
- `administrator/components/com_wtllms/language/en-GB/com_wtllms.ini`
- `pkg_wtllms/com_wtllms/admin/language/en-GB/com_wtllms.ini`
- `administrator/components/com_wtllms/sql/install.mysql.utf8.sql`
- `pkg_wtllms/com_wtllms/admin/sql/install.mysql.utf8.sql`
- `administrator/components/com_wtllms/sql/updates/mysql/0.1.9.sql`
- `pkg_wtllms/com_wtllms/admin/sql/updates/mysql/0.1.9.sql`
- `administrator/components/com_wtllms/script.php`
- `pkg_wtllms/com_wtllms/script.php`
- `administrator/components/com_wtllms/src/Model/ProfileModel.php`
- `pkg_wtllms/com_wtllms/admin/src/Model/ProfileModel.php`
- `administrator/components/com_wtllms/src/Service/JsonBuilderService.php`
- `pkg_wtllms/com_wtllms/admin/src/Service/JsonBuilderService.php`
- `.packages/package-final-66a6c171/pkg_wtllms_0.1.9.zip` *(browser-installed corrected package)*

## 0.1.9 Edit Form Main-card Layout Correction 2026-06-22
- `administrator/components/com_wtllms/tmpl/profile/edit.php`
- `administrator/components/com_wtllms/tmpl/intent/edit.php`
- `administrator/components/com_wtllms/tmpl/page/edit.php`
- `administrator/components/com_wtllms/tmpl/_document_edit.php`
- `pkg_wtllms/com_wtllms/admin/tmpl/profile/edit.php`
- `pkg_wtllms/com_wtllms/admin/tmpl/intent/edit.php`
- `pkg_wtllms/com_wtllms/admin/tmpl/page/edit.php`
- `pkg_wtllms/com_wtllms/admin/tmpl/_document_edit.php`
- `.packages/package-final-3bc2d8e1/pkg_wtllms_0.1.9.zip` *(browser-installed corrected package)*
- `.packages/pkg_wtllms_0.1.9.zip` *(canonical copy of latest corrected `0.1.9` package; SHA256 `AD3010CA9F8F8FDCADDFBD464BCAC74BADF7CA24CD5B2C32F708A2C4E8D86EBC`)*

## 0.1.10 Link Source Switchers 2026-06-22
- `.webtolk/rules/base.md`
- `administrator/components/com_wtllms/forms/document.xml`
- `administrator/components/com_wtllms/forms/profile.xml`
- `administrator/components/com_wtllms/forms/page.xml`
- `administrator/components/com_wtllms/src/Model/DocumentModel.php`
- `administrator/components/com_wtllms/src/Model/PageModel.php`
- `administrator/components/com_wtllms/src/Model/PagesModel.php`
- `administrator/components/com_wtllms/src/Table/PageTable.php`
- `administrator/components/com_wtllms/src/Service/JsonBuilderService.php`
- `administrator/components/com_wtllms/src/Service/SchemaDescriptorService.php`
- `administrator/components/com_wtllms/tmpl/pages/default.php`
- `administrator/components/com_wtllms/sql/install.mysql.utf8.sql`
- `administrator/components/com_wtllms/sql/updates/mysql/0.1.10.sql`
- `administrator/components/com_wtllms/script.php`
- `administrator/components/com_wtllms/language/en-GB/com_wtllms.ini`
- matching `pkg_wtllms/com_wtllms/admin/**` package payload copies
- `pkg_wtllms/com_wtllms/api/src/Controller/ProfileController.php`
- `pkg_wtllms/com_wtllms/api/src/Controller/PagesController.php`
- `administrator/components/com_wtllms/wtllms.xml`
- `pkg_wtllms/com_wtllms/wtllms.xml`
- `plugins/system/wtmdsitealternateversion/wtmdsitealternateversion.xml`
- `pkg_wtllms/plg_system_wtmdsitealternateversion/wtmdsitealternateversion.xml`
- `plugins/webservices/wtllms/wtllms.xml`
- `pkg_wtllms/plg_webservices_wtllms/wtllms.xml`
- `pkg_wtllms/pkg_wtllms.xml`
- `.webtolk/build/component.config.json`
- `.webtolk/build/package.config.json`
- `.webtolk/build/plugin.config.json`
- `scripts/build-package.ps1`
- `.packages/package-final-4a1c94f7/pkg_wtllms_0.1.10.zip` *(browser-installed verified package)*
- `.packages/pkg_wtllms_0.1.10.zip` *(canonical copy of latest `0.1.10` package; SHA256 `FF00D25042DCF7B05D100E783B535FE8B5CE84C73E2C0A7A253E9B173EDBD354`)*

## 0.1.11 Language Constants And Plugininfo 2026-06-22
- `administrator/components/com_wtllms/forms/document.xml`
- `administrator/components/com_wtllms/forms/profile.xml`
- `administrator/components/com_wtllms/forms/intent.xml`
- `administrator/components/com_wtllms/forms/page.xml`
- `administrator/components/com_wtllms/language/en-GB/com_wtllms.ini`
- `administrator/components/com_wtllms/language/en-GB/com_wtllms.sys.ini`
- `administrator/components/com_wtllms/language/ru-RU/com_wtllms.ini`
- `administrator/components/com_wtllms/language/ru-RU/com_wtllms.sys.ini`
- `administrator/components/com_wtllms/src/Model/DocumentModel.php`
- `administrator/components/com_wtllms/src/Model/ProfileModel.php`
- `administrator/components/com_wtllms/src/Model/IntentModel.php`
- `administrator/components/com_wtllms/src/Model/PageModel.php`
- `administrator/components/com_wtllms/src/Service/JsonBuilderService.php`
- `administrator/components/com_wtllms/src/Service/ComponentLogService.php`
- `administrator/components/com_wtllms/src/Extension/WtllmsComponent.php`
- `administrator/components/com_wtllms/services/provider.php`
- `administrator/components/com_wtllms/script.php`
- `administrator/components/com_wtllms/wtllms.xml`
- `plugins/system/wtmdsitealternateversion/src/Fields/PlugininfoField.php`
- `plugins/system/wtmdsitealternateversion/wtmdsitealternateversion.xml`
- `plugins/system/wtmdsitealternateversion/language/en-GB/plg_system_wtmdsitealternateversion.ini`
- `plugins/system/wtmdsitealternateversion/language/en-GB/plg_system_wtmdsitealternateversion.sys.ini`
- `plugins/system/wtmdsitealternateversion/language/ru-RU/plg_system_wtmdsitealternateversion.ini`
- `plugins/system/wtmdsitealternateversion/language/ru-RU/plg_system_wtmdsitealternateversion.sys.ini`
- `plugins/webservices/wtllms/src/Fields/PlugininfoField.php`
- `plugins/webservices/wtllms/wtllms.xml`
- `plugins/webservices/wtllms/language/en-GB/plg_webservices_wtllms.ini`
- `plugins/webservices/wtllms/language/en-GB/plg_webservices_wtllms.sys.ini`
- `plugins/webservices/wtllms/language/ru-RU/plg_webservices_wtllms.ini`
- `plugins/webservices/wtllms/language/ru-RU/plg_webservices_wtllms.sys.ini`
- matching `pkg_wtllms/**` package payload copies
- `pkg_wtllms/language/ru-RU/pkg_wtllms.ini`
- `pkg_wtllms/language/ru-RU/pkg_wtllms.sys.ini`
- `.webtolk/build/component.config.json`
- `.webtolk/build/package.config.json`
- `.webtolk/build/plugin.config.json`
- `scripts/build-package.ps1`
- `.packages/package-final-030380a8/pkg_wtllms_0.1.11.zip` *(built package; SHA256 `69D85B5BBE4E9EBCF54DF47E67F43BE4ED9D416E117C3BCA72124126912F5F67`)*
- `.packages/pkg_wtllms_0.1.11.zip` *(canonical copy; same SHA256)*

## Accumulated Profile Wording Edits 2026-06-22

Status: source/package-payload language changes only; package rebuild and Joomla install intentionally deferred by owner instruction.

- `administrator/components/com_wtllms/language/ru-RU/com_wtllms.ini`
  - Changed Same As wording from "социальные страницы" to "ссылки на социальные сети".
  - Changed city examples from "Саратов, Энгельс" to "Москва, Саратов".
  - Changed office example from "Главный офис" to "центральный офис".
  - Clarified AI guidelines and recommended fact sources.
- `administrator/components/com_wtllms/language/en-GB/com_wtllms.ini`
  - Changed city examples from "Саратов, Энгельс" to "Москва, Саратов".
  - Clarified Same As, AI guidelines, and recommended fact sources.
- `pkg_wtllms/com_wtllms/admin/language/ru-RU/com_wtllms.ini`
  - Synced the same Russian wording changes into the package payload.
- `pkg_wtllms/com_wtllms/admin/language/en-GB/com_wtllms.ini`
  - Synced the same English wording changes into the package payload.

Verification:

- PhpStorm MCP inspections found no errors in the edited language files.
- Static guards found no active `социальные страницы`, `Саратов, Энгельс`, `Главный офис`, old preferred-source wording, or accidental `0.1.12` version bump.
- No package was built and no Joomla install/update was run for these accumulated edits.

## 0.1.12 View Info Blocks And Profile Wording 2026-06-22

- `administrator/components/com_wtllms/tmpl/_document_edit.php`
  - Added an info block before the form for `llmstxt`, `llmsfull`, and `llmsjson`.
- `administrator/components/com_wtllms/tmpl/profile/edit.php`
  - Added an info block before the profile form.
- `administrator/components/com_wtllms/tmpl/intent/edit.php`
  - Added an info block before the intent form.
- `administrator/components/com_wtllms/tmpl/page/edit.php`
  - Added an info block before the canonical page form.
- `administrator/components/com_wtllms/tmpl/intents/default.php`
  - Added an info block before the intents list form.
- `administrator/components/com_wtllms/tmpl/pages/default.php`
  - Added an info block before the pages list form.
- `administrator/components/com_wtllms/language/en-GB/com_wtllms.ini`
- `administrator/components/com_wtllms/language/ru-RU/com_wtllms.ini`
  - Added `COM_WTLLMS_VIEWINFO_*` constants and retained accumulated profile wording edits.
- `pkg_wtllms/com_wtllms/admin/tmpl/_document_edit.php`
- `pkg_wtllms/com_wtllms/admin/tmpl/profile/edit.php`
- `pkg_wtllms/com_wtllms/admin/tmpl/intent/edit.php`
- `pkg_wtllms/com_wtllms/admin/tmpl/page/edit.php`
- `pkg_wtllms/com_wtllms/admin/tmpl/intents/default.php`
- `pkg_wtllms/com_wtllms/admin/tmpl/pages/default.php`
- `pkg_wtllms/com_wtllms/admin/language/en-GB/com_wtllms.ini`
- `pkg_wtllms/com_wtllms/admin/language/ru-RU/com_wtllms.ini`
  - Synced source changes into package payload.
- `administrator/components/com_wtllms/wtllms.xml`
- `plugins/system/wtmdsitealternateversion/wtmdsitealternateversion.xml`
- `plugins/webservices/wtllms/wtllms.xml`
- `pkg_wtllms/pkg_wtllms.xml`
- `pkg_wtllms/com_wtllms/wtllms.xml`
- `pkg_wtllms/plg_system_wtmdsitealternateversion/wtmdsitealternateversion.xml`
- `pkg_wtllms/plg_webservices_wtllms/wtllms.xml`
- `.webtolk/build/package.config.json`
- `.webtolk/build/component.config.json`
- `.webtolk/build/plugin.config.json`
- `scripts/build-package.ps1`
  - Bumped package/component/plugin/build metadata to `0.1.12`.
- `.packages/package-final-f66ddc5f/pkg_wtllms_0.1.12.zip`
- `.packages/pkg_wtllms_0.1.12.zip`
  - Built package; SHA256 `BB8616A9423A54FFFF340521221F87CB5A44CE14682DD60E5804F6738A131288`.

Verification:

- PHP lint passed for changed administrator templates.
- PhpStorm MCP inspections found no errors in changed template/language/package manifest files.
- Archive checks confirmed package version `0.1.12`, ru-RU language files, and view-info constants.
- Joomla administrator browser install passed; installed metadata shows component, package, system plugin, and webservices plugin version `0.1.12`.
- Browser DOM checks confirmed `.wtllms-view-info` appears immediately before `form#adminForm` in `llmstxt`, `llmsfull`, `llmsjson`, `profile`, `intents`, `pages`, `intent.add`, and `page.add`.

## 0.1.13 View Info Headings 2026-06-22

- `administrator/components/com_wtllms/language/ru-RU/com_wtllms.ini`
- `administrator/components/com_wtllms/language/en-GB/com_wtllms.ini`
- `pkg_wtllms/com_wtllms/admin/language/ru-RU/com_wtllms.ini`
- `pkg_wtllms/com_wtllms/admin/language/en-GB/com_wtllms.ini`
  - Changed file-view info block titles from generic wording to `llms.txt`, `llms-full.txt`, and `llms.json`.
- `administrator/components/com_wtllms/wtllms.xml`
- `plugins/system/wtmdsitealternateversion/wtmdsitealternateversion.xml`
- `plugins/webservices/wtllms/wtllms.xml`
- `pkg_wtllms/pkg_wtllms.xml`
- `pkg_wtllms/com_wtllms/wtllms.xml`
- `pkg_wtllms/plg_system_wtmdsitealternateversion/wtmdsitealternateversion.xml`
- `pkg_wtllms/plg_webservices_wtllms/wtllms.xml`
- `.webtolk/build/package.config.json`
- `.webtolk/build/component.config.json`
- `.webtolk/build/plugin.config.json`
- `scripts/build-package.ps1`
  - Bumped package/component/plugin/build metadata to `0.1.13`.
- `.packages/package-final-687fd74a/pkg_wtllms_0.1.13.zip`
- `.packages/pkg_wtllms_0.1.13.zip`
  - Built package; SHA256 `A5BAADB5237B5453D38A585315D5A97175ABFB5C367CA1CFB612736A2C43F054`.

Verification:

- Static guards found no active generic "Что создаёт этот раздел" / "What this section creates" headings and no active `0.1.12` package metadata.
- Archive checks confirmed package version `0.1.13` and file-view titles.
- Joomla administrator browser install passed; installed metadata shows component, package, system plugin, and webservices plugin version `0.1.13`.
- Browser DOM checks confirmed headings `llms.txt`, `llms-full.txt`, and `llms.json` in the three file views.

## 0.1.14 Page Intents Fancy Select 2026-06-22

- `administrator/components/com_wtllms/forms/page.xml`
- `pkg_wtllms/com_wtllms/admin/forms/page.xml`
  - Added Joomla core `layout="joomla.form.field.list-fancy-select"` to the `intent_ids` SQL multiselect.
  - Kept `id AS value` for saved page-intent links and `CONCAT(intent_key, ' - ', title) AS text` for visible option labels.
- `administrator/components/com_wtllms/wtllms.xml`
- `plugins/system/wtmdsitealternateversion/wtmdsitealternateversion.xml`
- `plugins/webservices/wtllms/wtllms.xml`
- `pkg_wtllms/pkg_wtllms.xml`
- `pkg_wtllms/com_wtllms/wtllms.xml`
- `pkg_wtllms/plg_system_wtmdsitealternateversion/wtmdsitealternateversion.xml`
- `pkg_wtllms/plg_webservices_wtllms/wtllms.xml`
- `.webtolk/build/package.config.json`
- `.webtolk/build/component.config.json`
- `.webtolk/build/plugin.config.json`
- `scripts/build-package.ps1`
  - Bumped package/component/plugin/build metadata to `0.1.14`.
- `.packages/package-final-aea09906/pkg_wtllms_0.1.14.zip`
- `.packages/pkg_wtllms_0.1.14.zip`
  - Built package; SHA256 `D2294B34FBADB6544AE0526D8704190D89D5747DAEF0F2AA06F9F64759D7F68C`.

Verification:

- Local Joomla 6.1.0 core check confirmed `FormField` honors the XML `layout` attribute and `list-fancy-select` loads `choicesjs` plus `webcomponent.field-fancy-select`.
- PhpStorm MCP inspections found no errors in the edited page form XML and package manifest.
- Archive checks confirmed package version `0.1.14` and the `intent_ids` fancy-select layout in `com_wtllms/admin/forms/page.xml`.
- Joomla administrator browser install passed; installed metadata shows component, package, system plugin, and webservices plugin version `0.1.14`.
- Browser DOM check confirmed `jform[intent_ids][]` is a multiple select wrapped by `joomla-field-fancy-select` and initialized with Choices.
- Stand data check found `#__wtllms_intents` empty, so no option labels are currently visible on the add form; the SQL field definition stores IDs as values and would display `intent_key - title` as labels when intents exist.

## Flow Artifacts
- `.webtolk/context/project-context.yaml`
- `.webtolk/artifacts/**`
- `.webtolk/logs/task-log.md`
- `.webtolk/logs/agent-log.md`
- `.webtolk/logs/verification-log.md`
- `.webtolk/rules/base.md`
- `.webtolk/tmp/wtllms-stand-state.php` *(test helper, excluded from package roots)*

## 0.1.15 REST llms.txt Save Endpoint 2026-06-22

- `api/components/com_wtllms/src/Controller/DocumentController.php`
- `pkg_wtllms/com_wtllms/api/src/Controller/DocumentController.php`
  - Added `GET`/`PATCH` API controller for saved `llms_txt` content.
  - `PATCH` accepts JSON `llms_txt` or `content`, optional `id`, and writes to `#__wtllms_documents.llms_txt`.
  - Without `id`, the endpoint resolves the latest modified document row.
- `plugins/webservices/wtllms/src/Extension/Wtllms.php`
- `pkg_wtllms/plg_webservices_wtllms/src/Extension/Wtllms.php`
  - Added routes `GET /api/index.php/v1/wtllms/llms.txt` and `PATCH /api/index.php/v1/wtllms/llms.txt`.
- `administrator/components/com_wtllms/src/Service/SchemaDescriptorService.php`
- `pkg_wtllms/com_wtllms/admin/src/Service/SchemaDescriptorService.php`
  - Added `rest_api.llms_txt` and the `llms_txt` field descriptor.
- `administrator/components/com_wtllms/language/en-GB/com_wtllms.ini`
- `administrator/components/com_wtllms/language/ru-RU/com_wtllms.ini`
- `pkg_wtllms/com_wtllms/admin/language/en-GB/com_wtllms.ini`
- `pkg_wtllms/com_wtllms/admin/language/ru-RU/com_wtllms.ini`
  - Added REST save log/error constants.
- `administrator/components/com_wtllms/wtllms.xml`
- `plugins/system/wtmdsitealternateversion/wtmdsitealternateversion.xml`
- `plugins/webservices/wtllms/wtllms.xml`
- `pkg_wtllms/pkg_wtllms.xml`
- `pkg_wtllms/com_wtllms/wtllms.xml`
- `pkg_wtllms/plg_system_wtmdsitealternateversion/wtmdsitealternateversion.xml`
- `pkg_wtllms/plg_webservices_wtllms/wtllms.xml`
- `.webtolk/build/package.config.json`
- `.webtolk/build/component.config.json`
- `.webtolk/build/plugin.config.json`
- `scripts/build-package.ps1`
  - Bumped package/component/plugin/build metadata to `0.1.15`.
- `.webtolk/tmp/rest-seed/llms-txt-endpoint-test.json`
  - Added REST endpoint verification payload.
- `.packages/package-final-425bd43e/pkg_wtllms_0.1.15.zip`
  - Built and browser-installed package; SHA256 `18C31E75B9DD924BF8BBA8D09768FA9ADDF0052C1CE7831082AB18CC599DFFE5`.
- `.packages/pkg_wtllms_0.1.15.zip`
  - Canonical package copy; SHA256 `18C31E75B9DD924BF8BBA8D09768FA9ADDF0052C1CE7831082AB18CC599DFFE5`.

Verification:

- PhpStorm MCP inspections found no errors in `DocumentController.php`.
- PHP lint passed for the new API controller and touched webservices/schema files.
- Archive checks confirmed package version `0.1.15`, routes, and controller payload.
- Joomla administrator browser install passed; installed metadata shows component, package, system plugin, and webservices plugin version `0.1.15`.
- REST Basic Auth `codex:codexcodexcodex`:
  - `PATCH /api/index.php/v1/wtllms/llms.txt` returned `success=true`, `id=3`, `bytes=160` for the endpoint test payload;
  - cleanup PATCH restored the previously published demo `/llms.txt` content and returned `success=true`, `id=3`, `bytes=507`;
  - final `GET /api/index.php/v1/wtllms/llms.txt` returned restored `# Demo AI Services` Markdown and `modified=2026-06-22 13:51:20`;
  - `GET /api/index.php/v1/wtllms/schema` includes `rest_api.llms_txt`.

## 0.1.18 REST/Admin llms.txt Singleton Sync 2026-06-22

- `api/components/com_wtllms/src/Controller/DocumentController.php`
- `pkg_wtllms/com_wtllms/api/src/Controller/DocumentController.php`
  - Fixed default REST document resolution: without explicit `id`, `GET/PATCH /v1/wtllms/llms.txt` now uses singleton document `id=1`, matching the administrator form.
- `administrator/components/com_wtllms/src/Model/DocumentModel.php`
- `pkg_wtllms/com_wtllms/admin/src/Model/DocumentModel.php`
  - `loadFormData()` now loads the current singleton document from the database instead of stale `com_wtllms.edit.document.data` user-state.
- `administrator/components/com_wtllms/src/Controller/DisplayController.php`
- `pkg_wtllms/com_wtllms/admin/src/Controller/DisplayController.php`
  - Fixed document view default ids: `document`, `llmstxt`, `llmsfull`, `llmsjson`, and `profile` default to `id=1`; new intent/page forms still default to `id=0`.
- Manifests/build configs/scripts
  - Bumped package/component/plugin/build metadata to `0.1.18`.
- `.webtolk/tmp/rest-seed/llms-txt-singleton-sync-test.json`
  - Added REST/admin sync verification payload.
- `.packages/package-final-61590339/pkg_wtllms_0.1.18.zip`
- `.packages/pkg_wtllms_0.1.18.zip`
  - Built and browser-installed package; SHA256 `8BF6B9EA2EA45E5CF9E9D766A4112C27F0A05BCB50CB463C29ADE549A6D6900A`.

Investigation result:

- The `0.1.15` endpoint did write to the database, but selected the latest modified document row (`id=3`) while the admin singleton form uses `id=1`.
- After changing REST to `id=1`, the form still looked empty because `DisplayController` was injecting `id=0` for file views and `DocumentModel::loadFormData()` could also prefer stale user-state.
- Final `0.1.18` closes all three causes.

Verification:

- PHP lint passed for changed controllers/models.
- PhpStorm MCP inspections found no errors in changed source files.
- Archive checks confirmed package version `0.1.18` and the corrected DisplayController payload.
- Joomla administrator browser install passed; installed metadata shows component, package, system plugin, and webservices plugin version `0.1.18`.
- REST Basic Auth `PATCH /api/index.php/v1/wtllms/llms.txt` without `id` returned `success=true`, `id=1`, `bytes=145`.
- Direct DB check confirmed row `id=1` contains `# REST singleton sync 0.1.17`.
- Browser admin check on `view=llmstxt` confirmed:
  - `jform[id] = 1`;
  - `#jform_llms_txt` contains `# REST singleton sync 0.1.17`;
  - file-status alert reports database size `145` bytes.

## 0.1.20 REST Generate Endpoints For llms.txt And llms.json 2026-06-22

- `api/components/com_wtllms/src/Controller/DocumentController.php`
- `pkg_wtllms/com_wtllms/api/src/Controller/DocumentController.php`
  - Added `POST /api/index.php/v1/wtllms/llms.txt/generate` controller task.
  - Added `POST /api/index.php/v1/wtllms/llms.json/generate` controller task.
  - Both tasks default to singleton document `id=1`, write root files through Joomla filesystem API, update generation metadata, and return JSON with `success`, `id`, `path`, and `bytes`.
  - `llms.txt` writes persisted DB `llms_txt`; `llms.json` uses `JsonBuilderService`.
- `plugins/webservices/wtllms/src/Extension/Wtllms.php`
- `pkg_wtllms/plg_webservices_wtllms/src/Extension/Wtllms.php`
  - Added manual Joomla API routes for `document.generate` and `document.generateJson`.
- `administrator/components/com_wtllms/src/Service/SchemaDescriptorService.php`
- `pkg_wtllms/com_wtllms/admin/src/Service/SchemaDescriptorService.php`
  - Added `rest_api.llms_txt_generate` and `rest_api.llms_json_generate`.
- `administrator/components/com_wtllms/language/en-GB/com_wtllms.ini`
- `administrator/components/com_wtllms/language/ru-RU/com_wtllms.ini`
- `pkg_wtllms/com_wtllms/admin/language/en-GB/com_wtllms.ini`
- `pkg_wtllms/com_wtllms/admin/language/ru-RU/com_wtllms.ini`
  - Added REST generation log constants.
- Manifests/build configs/scripts
  - Bumped package/component/plugin/build metadata to `0.1.20`.
- `.packages/package-final-2eba9e1d/pkg_wtllms_0.1.20.zip`
- `.packages/pkg_wtllms_0.1.20.zip`
  - Built and browser-installed package; SHA256 `A459C358D34FE6C3662F6DB49288AE56E59B584FED7DF796FC020A1EB4A892E4`.

Verification:

- PhpStorm MCP inspections found no errors in the REST controller and webservices plugin.
- PHP lint passed for changed REST controller and webservices route files.
- Archive checks confirmed package version `0.1.20`.
- Joomla administrator browser install passed; installed metadata shows component, package, system plugin, and webservices plugin version `0.1.20`.
- REST Basic Auth `codex:codexcodexcodex`:
  - `POST /api/index.php/v1/wtllms/llms.txt/generate` returned `success=true`, `id=1`, `bytes=221`;
  - `POST /api/index.php/v1/wtllms/llms.json/generate` returned `success=true`, `id=1`, `bytes=4065`;
  - frontend `/llms.txt` returns the current singleton DB marker;
  - frontend `/llms.json` is valid JSON and contains `profile.name = Demo AI Services`;
  - schema includes `llms_txt_generate` and `llms_json_generate`.
- Scope note: `llms-full.txt` REST generation was intentionally not added in this patch.

## 0.1.21 REST llms.json AI Agent Schema Endpoint 2026-06-22

- `api/components/com_wtllms/src/Controller/JsonController.php`
- `pkg_wtllms/com_wtllms/api/src/Controller/JsonController.php`
  - Added `schema()` task that returns a detailed AI-agent fill-in schema.
- `plugins/webservices/wtllms/src/Extension/Wtllms.php`
- `pkg_wtllms/plg_webservices_wtllms/src/Extension/Wtllms.php`
  - Added `GET /api/index.php/v1/wtllms/llms.json/schema` as `json.schema`.
- `administrator/components/com_wtllms/src/Service/SchemaDescriptorService.php`
- `pkg_wtllms/com_wtllms/admin/src/Service/SchemaDescriptorService.php`
  - Added `rest_api.llms_json_schema`.
  - Added `getLlmsJsonAgentSchema()` with workflow, generation rules, profile field descriptions, intent field descriptions, canonical page field descriptions, generated document shape, and AI quality rules.
- Manifests/build configs/scripts
  - Bumped package/component/plugin/build metadata to `0.1.21`.
- `.packages/package-final-a5dace7e/pkg_wtllms_0.1.21.zip`
- `.packages/pkg_wtllms_0.1.21.zip`
  - Built and browser-installed package; SHA256 `0BD921CC0B1BF8D65DA5FDCF669D66095BEC385BBE3BFB5ED10E980BD03CACEA`.

Verification:

- PhpStorm MCP inspections found no errors in the changed REST controller, schema service, and webservices plugin.
- PHP lint passed for changed source/package REST controller, schema service, and webservices plugin files.
- Archive checks confirmed the expected controller/service/route payload and package version `0.1.21`.
- Joomla administrator browser install passed; installed metadata shows component, package, system plugin, and webservices plugin version `0.1.21`.
- REST Basic Auth `GET /api/index.php/v1/wtllms/llms.json/schema` returned valid JSON and includes `profile_fields`, `intent_fields`, `canonical_page_fields`, `workflow`, and `quality_rules_for_agents`.
- REST Basic Auth `GET /api/index.php/v1/wtllms/schema` includes `llms_json_schema`.

## 0.1.22 Public REST llms.json AI Agent Schema 2026-06-22

- `plugins/webservices/wtllms/src/Extension/Wtllms.php`
- `pkg_wtllms/plg_webservices_wtllms/src/Extension/Wtllms.php`
  - Added `$publicDefaults = $defaults + ['public' => true]`.
  - Changed only `GET /api/index.php/v1/wtllms/llms.json/schema` to use `$publicDefaults`.
  - Other WT LLMs REST routes continue to use the protected `$defaults`.
- Manifests/build configs/scripts
  - Bumped package/component/plugin/build metadata to `0.1.22`.
- `.packages/package-final-34303f65/pkg_wtllms_0.1.22.zip`
- `.packages/pkg_wtllms_0.1.22.zip`
  - Built and browser-installed package; SHA256 `218094A3BCA25C302F7F3B806C92FBBDB73E948192010BAE40BC393B712CD60D`.

Verification:

- PhpStorm MCP inspection found no errors in the webservices plugin route file.
- PHP lint passed for source/package webservices plugin route files.
- Joomla administrator browser install passed; installed metadata shows component, package, system plugin, and webservices plugin version `0.1.22`.
- Installed route file contains `$publicDefaults` and `llms.json/schema` uses it.
- Unauthenticated `GET /api/index.php/v1/wtllms/llms.json/schema` returns valid JSON with `profile_fields`, `intent_fields`, `canonical_page_fields`, `workflow`, and `quality_rules_for_agents`.
- Unauthenticated `GET /api/index.php/v1/wtllms/schema` remains blocked, confirming only the requested full schema endpoint was made public.

## 0.1.23 Profile-Driven Txt/Json Generation 2026-06-22

- `administrator/components/com_wtllms/src/Service/TxtBuilderService.php`
- `pkg_wtllms/com_wtllms/admin/src/Service/TxtBuilderService.php`
  - Added profile-driven Markdown generation for `llms.txt` and `llms-full.txt`.
  - Prepends the shared Profile title, quoted description, localized profile/geo/contact/AI-rule sections, manual content, and mutual AI-file links.
  - Uses Joomla component params for generation language and Joomla `ContentPrepareEvent` for content-plugin rendering.
  - Normalizes stored JSON-array strings into readable txt list rows.
- `administrator/components/com_wtllms/src/Model/DocumentModel.php`
- `pkg_wtllms/com_wtllms/admin/src/Model/DocumentModel.php`
  - Changed administrator generation and root-file status comparison to use generated txt content, not only raw DB fields.
- `api/components/com_wtllms/src/Controller/DocumentController.php`
- `pkg_wtllms/com_wtllms/api/src/Controller/DocumentController.php`
  - Changed REST `POST /llms.txt/generate` to write the same generated txt content as the administrator workflow.
- `administrator/components/com_wtllms/src/Service/JsonBuilderService.php`
- `pkg_wtllms/com_wtllms/admin/src/Service/JsonBuilderService.php`
  - Added `ai_files` with absolute URLs for `llms.txt`, `llms-full.txt`, and `llms.json`.
  - Adds `ai_files` even when `raw_json_override` is enabled.
  - Updated content-plugin rendering to Joomla `ContentPrepareEvent`.
- `administrator/components/com_wtllms/src/Service/SchemaDescriptorService.php`
- `pkg_wtllms/com_wtllms/admin/src/Service/SchemaDescriptorService.php`
  - Added `ai_files` to the schema descriptor and public AI-agent schema shape.
- `administrator/components/com_wtllms/config.xml`
- `pkg_wtllms/com_wtllms/admin/config.xml`
  - Added component option `generation_language`.
- `administrator/components/com_wtllms/language/en-GB/com_wtllms.ini`
- `administrator/components/com_wtllms/language/ru-RU/com_wtllms.ini`
- `pkg_wtllms/com_wtllms/admin/language/en-GB/com_wtllms.ini`
- `pkg_wtllms/com_wtllms/admin/language/ru-RU/com_wtllms.ini`
  - Added generation-language and txt prose constants in English and Russian.
- Manifests/build configs/scripts
  - Bumped package/component/plugin/build metadata to `0.1.23`.
- `.packages/package-final-direct-0.1.23d/pkg_wtllms_0.1.23.zip`
- `.packages/pkg_wtllms_0.1.23.zip`
  - Built and browser-installed package; SHA256 `75EC7AA99CBFFAB2514DC1E39EDEB5AE5B3E0E7B62B0707B4BB59729C95BFA09`.

Verification:

- PHP lint passed for changed source/package services, model, and REST controller.
- PhpStorm MCP inspections found no errors in changed source services and `DocumentModel`.
- XML parse passed for config/manifests.
- Browser installer uploaded and installed the final `0.1.23` ZIP on `joomla.local`.
- Installed metadata shows component, package, system plugin, and webservices plugin version `0.1.23`.
- REST Basic Auth `POST /api/index.php/v1/wtllms/llms.txt/generate` returned success and wrote `/llms.txt`.
- REST Basic Auth `POST /api/index.php/v1/wtllms/llms.json/generate` returned success and wrote `/llms.json`.
- Browser administrator `Generate Files` from `view=llmsfull` generated `llms.txt`, `llms-full.txt`, and `llms.json` and made `llms-full.txt` status in sync.
- Frontend `/llms.txt` and `/llms-full.txt` include shared Profile data and mutual AI-file links.
- Frontend `/llms.json` is valid JSON and contains `ai_files.llms_full_txt = http://joomla.local/llms-full.txt`.
- Public `GET /api/index.php/v1/wtllms/llms.json/schema` still works and includes `ai_files`; unauthenticated generic `/schema` remains blocked.

## 0.1.27 Public URLs And Document Contract Cleanup

- `com_wtllms/admin/src/Service/PublicUrlService.php`
  - Added a shared Joomla-aware public URL builder for generated root files, menu items, and internal site routes.
- `com_wtllms/admin/src/Service/JsonBuilderService.php`
  - Switched `ai_files`, menu item URL resolution, and manual/internal URL normalization to the shared public URL service.
- `com_wtllms/admin/src/Service/TxtBuilderService.php`
  - Switched generated AI-file links, menu item URL resolution, and manual/internal URL normalization to the shared public URL service.
- `com_wtllms/admin/src/Model/DocumentModel.php`
  - Changed administrator generation to return public root-file URLs instead of filesystem paths.
  - Removed active use of `last_generation_result`.
  - Removed dead unreleased generation helper methods no longer used after the admin-first API rewrite.
- `com_wtllms/api/src/Model/DocumentModel.php`
  - Removed `last_generation_result` from the REST document contract.
  - Kept `document/generate` shape but now returns public URLs under `data.paths`.
- `com_wtllms/admin/src/Service/SchemaDescriptorService.php`
  - Updated generation rules to describe public URL output and Joomla router-based normalization.
- `com_wtllms/admin/sql/install.mysql.utf8.sql`
  - Removed the unused `last_generation_result` column from the install schema for new installs.
- `com_wtllms/script.php`
  - Removed `last_generation_result` from content-history ignoreChanges.
- `pkg_wtllms.xml`
- `com_wtllms/wtllms.xml`
- `plg_system_wtmdsitealternateversion/wtmdsitealternateversion.xml`
- `plg_webservices_wtllms/wtllms.xml`
- `.webtolk/build/package.config.json`
- `.webtolk/build/component.config.json`
- `.webtolk/build/plugin.config.json`
- `scripts/build-package.ps1`
  - Bumped package/component/plugin/build metadata and package script references to `0.1.27`.
- `.packages/package-final-direct-0.1.27/pkg_wtllms_0.1.27.zip`
- `.packages/pkg_wtllms_0.1.27.zip`
  - Built, browser-installed, and runtime-verified `0.1.27`; SHA256 `2593DB397167AE68357748193CC847A4706D522D29C5FB30F7E012DDDBF580FE`.

Verification:

- PHP lint passed for changed administrator and API model/service files.
- Browser installer uploaded and installed `.packages/package-final-direct-0.1.27/pkg_wtllms_0.1.27.zip` on `joomla.local`.
- Administrator `Generate Files` now reports public `http://joomla.local/...` URLs.
- REST `GET /api/index.php/v1/wtllms/document` and `POST /api/index.php/v1/wtllms/document/generate` no longer expose `last_generation_result`.
- Runtime router smoke with temporary menu item page confirmed generated canonical URL `http://joomla.local/ru/materialy`; cleanup deleted the temporary page and restored the baseline `llms.json`.

## 2026-06-23 llms-full Stub View And MVC Placeholder

- `com_wtllms/admin/src/View/DocumentEditView.php`
  - Added toolbar capability flags for per-view stub handling.
- `com_wtllms/admin/src/View/Llmsfull/HtmlView.php`
  - Switched `llmsfull` to a stub view with disabled apply/generate/history actions.
- `com_wtllms/admin/tmpl/llmsfull/edit.php`
  - Replaced the shared document edit form with a dedicated placeholder screen for `llms-full.txt`.
- `com_wtllms/admin/src/Controller/DocumentController.php`
  - Added guards so direct `apply`, `save`, and `generate` calls from the `llmsfull` view redirect with a stub warning instead of using the old manual workflow.
- `com_wtllms/admin/src/Service/TxtBuilderService.php`
  - Replaced the current `llms-full.txt` builder with a technical placeholder output and retained AI-file cross-links.
- `com_wtllms/admin/src/Model/DocumentModel.php`
  - Retired manual `llms_full_txt` saving, exposed stub content for model/API consumers, and kept generation/status checks aligned to the placeholder output.
- `com_wtllms/api/src/Model/DocumentModel.php`
  - Removed `llms_full_txt` from REST writable fields and now returns the placeholder content instead of DB-backed manual content.
- `com_wtllms/admin/language/ru-RU/com_wtllms.ini`
- `com_wtllms/admin/language/en-GB/com_wtllms.ini`
  - Added stub-view and stub-file language strings for `llms-full.txt`.

Verification:

- PHP lint passed for changed view, controller, service, and model files.
- Active API writable fields no longer include `llms_full_txt`.
- Direct packager CLI produced `.packages/package-final-direct-0.1.27-llmsfull-stub/pkg_wtllms_0.1.27.zip`; the known Windows cleanup warning remained non-fatal after ZIP creation.
- Browser installer updated `joomla.local` to the new `0.1.27` rebuild and `view=llmsfull` now renders the placeholder without `Generate Files`.

## 2026-06-28 Duplicate `forms/forms` Cleanup

- `.webtolk/build/package.config.json`
  - Removed the obsolete exclude entry for `com_wtllms/admin/forms/forms/`.
- `com_wtllms/admin/forms/forms/document.xml`
  - Deleted the stale duplicate form XML left from the old package-wrapper layout.

## 2026-06-28 Main Dashboard View

- `com_wtllms/admin/src/Controller/DisplayController.php`
  - Switched the component default administrator view to `main` and bound `main` to the singleton `Document` model.
- `com_wtllms/admin/src/Controller/MainController.php`
  - Added a dedicated dashboard generation task that reuses the document generation pipeline and redirects back to `view=main`.
- `com_wtllms/admin/src/View/Main/HtmlView.php`
  - Added the dashboard view model, file-card preparation, formatted date/size labels, and inline dashboard styling.
- `com_wtllms/admin/tmpl/main/default.php`
  - Added the dashboard template with one large generate card and two preview cards for `llms.txt` and `llms.json`.
- `com_wtllms/admin/src/Model/DocumentModel.php`
  - Added dashboard file metadata helpers for public URL, file status, generation timestamp, and size.
- `com_wtllms/wtllms.xml`
  - Added `view=main` as the first submenu item before `Profile`.
- `com_wtllms/script.php`
  - Updated postflight admin menu link normalization so the component root and `COM_WTLLMS_MENU_MAIN` point to `view=main`.
- `com_wtllms/admin/language/en-GB/com_wtllms.ini`
- `com_wtllms/admin/language/ru-RU/com_wtllms.ini`
- `com_wtllms/admin/language/en-GB/com_wtllms.sys.ini`
- `com_wtllms/admin/language/ru-RU/com_wtllms.sys.ini`
  - Added dashboard menu, title, action, and file-metadata language strings.

## 2026-06-28 Main Dashboard Layout Refinement

- `com_wtllms/admin/src/View/Main/HtmlView.php`
  - Refined the dashboard card layout/styling, removed corner rounding, and added the planned `llms-full.txt` placeholder card behavior.
- `com_wtllms/admin/src/Model/DocumentModel.php`
  - Added a planned `llms-full.txt` dashboard card entry without preview URL or file metadata.
- `com_wtllms/admin/tmpl/main/default.php`
  - Rearranged the dashboard into a full-width top generate row plus a second row of three `col-12 col-md` file cards.
- `com_wtllms/admin/language/en-GB/com_wtllms.ini`
- `com_wtllms/admin/language/ru-RU/com_wtllms.ini`
  - Added the future-versions placeholder text for the `llms-full.txt` card.

## 2026-06-28 Main Dashboard Generate Button Joomla Styling

- `com_wtllms/admin/src/View/Main/HtmlView.php`
  - Removed the custom gradient styling from the generate action and disabled card-style hover transform/shadow for that button.
- `com_wtllms/admin/tmpl/main/default.php`
  - Switched the generate action class from `btn-link` to Joomla-style `btn-success`.

## 2026-06-28 Main Dashboard Custom CSS Removal

- `com_wtllms/admin/src/View/Main/HtmlView.php`
  - Removed `addInlineStyle()` usage and deleted the private dashboard CSS helper.
- `com_wtllms/admin/tmpl/main/default.php`
  - Replaced the remaining `wtllms-dashboard*` custom classes with Joomla/Bootstrap utility classes.
- `.packages/pkg_wtllms_0.1.27.zip`
- `.webtolk/context/project-context.yaml`
- `.webtolk/artifacts/implementation/change-summary.md`
- `.webtolk/artifacts/implementation/changed-files.md`
- `.webtolk/artifacts/assurance/review-findings.md`
- `.webtolk/artifacts/assurance/test-cases.md`
- `.webtolk/artifacts/assurance/browser-verification-report.md`
- `.webtolk/artifacts/orchestration/stage-decision.md`
- `.webtolk/artifacts/orchestration/next-skill-handoff.md`
- `.webtolk/artifacts/release/release-notes.md`
- `.webtolk/artifacts/release/patch.md`
- `.webtolk/artifacts/release/migration-notes.md`
- `.webtolk/artifacts/evolve/evolution-report.md`
- `.webtolk/evolutions/cursor.json`
- `.webtolk/logs/task-log.md`
- `.webtolk/logs/agent-log.md`
- `.webtolk/logs/verification-log.md`
- `.webtolk/logs/tool-telemetry.ndjson`

## 2026-06-28 Main Dashboard Placeholder Opacity Follow-up

- `com_wtllms/admin/tmpl/main/default.php`
  - Removed `bg-light` from the non-clickable placeholder card and changed it to the same base card surface with conditional `opacity-50`.
- `.packages/pkg_wtllms_0.1.27.zip`
- `.webtolk/context/project-context.yaml`
- `.webtolk/artifacts/implementation/change-summary.md`
- `.webtolk/artifacts/implementation/changed-files.md`
- `.webtolk/artifacts/assurance/review-findings.md`
- `.webtolk/artifacts/assurance/test-cases.md`
- `.webtolk/artifacts/assurance/browser-verification-report.md`
- `.webtolk/artifacts/orchestration/stage-decision.md`
- `.webtolk/artifacts/orchestration/next-skill-handoff.md`
- `.webtolk/artifacts/release/release-notes.md`
- `.webtolk/artifacts/release/patch.md`
- `.webtolk/artifacts/release/migration-notes.md`
- `.webtolk/artifacts/evolve/evolution-report.md`
- `.webtolk/evolutions/cursor.json`
- `.webtolk/logs/task-log.md`
- `.webtolk/logs/agent-log.md`
- `.webtolk/logs/verification-log.md`
- `.webtolk/logs/tool-telemetry.ndjson`

## 2026-06-28 Main Dashboard btn-success Text Follow-up

- `com_wtllms/admin/tmpl/main/default.php`
  - Removed the inner `h4`, `.small`, and `gap-1` text styling from the top generate button so the text inherits standard `btn-success` styles.
- `.packages/pkg_wtllms_0.1.27.zip`
- `.webtolk/context/project-context.yaml`
- `.webtolk/artifacts/implementation/change-summary.md`
- `.webtolk/artifacts/implementation/changed-files.md`
- `.webtolk/artifacts/assurance/review-findings.md`
- `.webtolk/artifacts/assurance/test-cases.md`
- `.webtolk/artifacts/assurance/browser-verification-report.md`
- `.webtolk/artifacts/orchestration/stage-decision.md`
- `.webtolk/artifacts/orchestration/next-skill-handoff.md`
- `.webtolk/artifacts/release/release-notes.md`
- `.webtolk/artifacts/release/patch.md`
- `.webtolk/artifacts/release/migration-notes.md`
- `.webtolk/artifacts/evolve/evolution-report.md`
- `.webtolk/evolutions/cursor.json`
- `.webtolk/logs/task-log.md`
- `.webtolk/logs/agent-log.md`
- `.webtolk/logs/verification-log.md`
- `.webtolk/logs/tool-telemetry.ndjson`

## 2026-06-28 Toolbar Generate Cleanup

- `com_wtllms/admin/src/View/DocumentEditView.php`
  - Removed the shared `document.generate` toolbar button from component edit views and deleted the unused `allowGenerate` property.
- `com_wtllms/admin/src/View/Llmsfull/HtmlView.php`
  - Removed the obsolete `allowGenerate = false` override.
- `.packages/pkg_wtllms_0.1.27.zip`
- `.webtolk/context/project-context.yaml`
- `.webtolk/artifacts/implementation/change-summary.md`
- `.webtolk/artifacts/implementation/changed-files.md`
- `.webtolk/artifacts/assurance/review-findings.md`
- `.webtolk/artifacts/assurance/test-cases.md`
- `.webtolk/artifacts/assurance/browser-verification-report.md`
- `.webtolk/artifacts/orchestration/stage-decision.md`
- `.webtolk/artifacts/orchestration/next-skill-handoff.md`
- `.webtolk/artifacts/release/release-notes.md`
- `.webtolk/artifacts/release/patch.md`
- `.webtolk/artifacts/release/migration-notes.md`
- `.webtolk/artifacts/evolve/evolution-report.md`
- `.webtolk/evolutions/cursor.json`
- `.webtolk/logs/task-log.md`
- `.webtolk/logs/agent-log.md`
- `.webtolk/logs/verification-log.md`
- `.webtolk/logs/tool-telemetry.ndjson`

## 2026-07-09 Package Installer Script Release Bump
- `script.php`
- `pkg_wtllms.xml`
- `language/en-GB/pkg_wtllms.sys.ini`
- `language/ru-RU/pkg_wtllms.sys.ini`
- `com_wtllms/wtllms.xml`
- `plg_system_wtmdsitealternateversion/wtmdsitealternateversion.xml`
- `plg_webservices_wtllms/wtllms.xml`
- `.webtolk/build/package.config.json`
- `.webtolk/build/component.config.json`
- `.webtolk/build/plugin.config.json`
- `.packages/pkg_wtllms_1.0.0.zip`
- `.webtolk/context/project-context.yaml`
- `.webtolk/artifacts/implementation/change-summary.md`
- `.webtolk/artifacts/implementation/changed-files.md`
- `.webtolk/artifacts/assurance/test-cases.md`
- `.webtolk/artifacts/release/release-notes.md`
- `.webtolk/artifacts/release/migration-notes.md`
- `.webtolk/artifacts/release/patch.md`
- `.webtolk/artifacts/architecture/platform-readiness.md`
- `.webtolk/artifacts/orchestration/stage-decision.md`
- `.webtolk/artifacts/evolve/evolution-report.md`
- `.webtolk/artifacts/artifact-index.md`
- `.webtolk/evolutions/cursor.json`
- `.webtolk/logs/task-log.md`
- `.webtolk/logs/agent-log.md`
- `.webtolk/logs/verification-log.md`
- `.webtolk/logs/tool-telemetry.ndjson`

## 2026-07-09 Post-Install Copy Clarification
- `language/en-GB/pkg_wtllms.sys.ini`
- `language/ru-RU/pkg_wtllms.sys.ini`
- `.webtolk/artifacts/implementation/change-summary.md`
- `.webtolk/artifacts/implementation/changed-files.md`
- `.webtolk/artifacts/assurance/test-cases.md`
- `.webtolk/artifacts/orchestration/stage-decision.md`
- `.webtolk/logs/task-log.md`
- `.webtolk/logs/agent-log.md`
- `.webtolk/logs/verification-log.md`

## 2026-07-09 Documentation Screenshot Capture
- `.webtolk/tmp/capture-doc-screenshots.py`
- `.webtolk/tmp/capture-addon-settings-screenshots.js`
- `.webtolk/tmp/doc-screenshot-capture-summary.json`
- `.webtolk/artifacts/assurance/screenshots/2026-07-09-public-release/README.md`
- `.webtolk/artifacts/assurance/screenshots/2026-07-09-public-release/ru-RU/*.png`
- `.webtolk/artifacts/assurance/screenshots/2026-07-09-public-release/en-GB/*.png`
- `.webtolk/artifacts/implementation/change-summary.md`
- `.webtolk/artifacts/implementation/changed-files.md`
- `.webtolk/artifacts/assurance/browser-verification-report.md`
- `.webtolk/artifacts/assurance/test-cases.md`
- `.webtolk/artifacts/orchestration/stage-decision.md`
- `.webtolk/logs/task-log.md`
- `.webtolk/logs/agent-log.md`
- `.webtolk/logs/verification-log.md`

## 2026-07-09 Public Release Publication Metadata
- `pkg_wtllms.xml`
- `.packages/pkg_wtllms_1.0.0.zip`
- `.webtolk/context/project-context.yaml`
- `.webtolk/evolutions/cursor.json`
- `.webtolk/artifacts/implementation/change-summary.md`
- `.webtolk/artifacts/assurance/browser-verification-report.md`
- `.webtolk/artifacts/assurance/test-cases.md`
- `.webtolk/artifacts/orchestration/stage-decision.md`
- `.webtolk/artifacts/orchestration/next-skill-handoff.md`
- `.webtolk/artifacts/release/release-notes.md`
- `.webtolk/artifacts/release/migration-notes.md`
- `.webtolk/artifacts/release/patch.md`
- `.webtolk/artifacts/evolve/evolution-report.md`
- `.webtolk/artifacts/artifact-index.md`
- `.webtolk/logs/task-log.md`
- `.webtolk/logs/agent-log.md`
- `.webtolk/logs/verification-log.md`
- `.webtolk/logs/tool-telemetry.ndjson`


## Checkpoint 2026-07-10T08:36:37+04:00 - llms-full stub cleanup

Files changed: `com_wtllms/admin/forms/document.xml`, `com_wtllms/admin/sql/install.mysql.utf8.sql`, `com_wtllms/admin/src/Model/DocumentModel.php`, `com_wtllms/admin/src/Controller/DocumentController.php`, `DisplayController.php`, `MainController.php`, `DocumentEditView.php`, `Main/HtmlView.php`, `TxtBuilderService.php`, `PublicUrlService.php`, `SchemaDescriptorService.php`, component language files, `com_wtllms/script.php`, `com_wtllms/wtllms.xml`, and `plg_system_wtmdsitealternateversion/src/Extension/WtMdSiteAlternateVersion.php`.

Files deleted: `com_wtllms/admin/src/View/Llmsfull/HtmlView.php`, `com_wtllms/admin/tmpl/llmsfull/edit.php`.

Reason: remove placeholder `llms-full.txt` contract and storage. `DocumentModel` remains because it still backs active singleton `llms.txt` state, generation, content history, main dashboard, and REST `/document`.

Follow-up: separate architecture slice is needed if the `DocumentModel`/`DocumentTable`/`#__wtllms_documents` naming should be renamed to `Llmstxt` or a clearer singleton state name.

## 2026-07-10 final cleanup checkpoint

Primary changed areas:
- `com_wtllms/admin/src/Model/LlmstxtModel.php`, `Table/LlmstxtTable.php`, `View/AiFileEditView.php`, `Controller/LlmstxtController.php`, `Service/GenerationService.php` added as the current llmstxt MVC/service surface.
- Removed old `Document*`, `View/Document`, `tmpl/document`, `Llmsfull`, and `_document_edit.php` files.
- `com_wtllms/admin/sql/install.mysql.utf8.sql` and `uninstall.mysql.utf8.sql` now own the `#__wtllms_llmstxt` schema and `com_wtllms.llmstxt` content type.
- `com_wtllms/script.php` is now SQL-free.
- `plg_webservices_wtllms/src/Extension/Wtllms.php` routes use `/v1/wtllms/llmstxt` and `/v1/wtllms/llmsjson/schema`; `plg_webservices_wtllms/sql/install.mysql.utf8.sql` enables the plugin on first install.
- `scripts/build-package.ps1` now targets `pkg_wtllms_1.0.0.zip` and clears `pkg_wtllms-*` stage directories.

## 2026-07-10T14:40:09+04:00 - singleton default layout cleanup

- com_wtllms/admin/src/Controller/DisplayController.php - removed custom display/layout/id inference; kept only explicit shared-model binding for main, llmstxt, and llmsjson.
- com_wtllms/admin/src/View/FileEditView.php - added neutral shared file edit view; replaces AiFileEditView.php.
- com_wtllms/admin/src/View/Llmstxt/HtmlView.php, com_wtllms/admin/src/View/Llmsjson/HtmlView.php - now extend FileEditView and use the active 	itleKey property.
- com_wtllms/admin/tmpl/llmstxt/default.php, llmsjson/default.php, profile/default.php, import/default.php - singleton forms now use Joomla's default layout.
- Deleted/removed from active source: singleton edit.php layouts and com_wtllms/admin/src/View/AiFileEditView.php.
- com_wtllms/wtllms.xml, com_wtllms/admin/presets/wtllms.xml, singleton controllers/templates - removed unnecessary layout=edit links for singleton forms.
- Installed joomla.local payload was synchronized for the same component files and old installed singleton edit.php / AiFileEditView.php files were removed.

## 2026-07-10T14:45:05+04:00 - remove shared file edit view

- Deleted com_wtllms/admin/src/View/FileEditView.php.
- Updated com_wtllms/admin/src/View/Llmstxt/HtmlView.php to extend Joomla HtmlView directly and own its display/toolbar logic.
- Updated com_wtllms/admin/src/View/Llmsjson/HtmlView.php to extend Joomla HtmlView directly and own its display/toolbar logic.
- Synced the same changes to installed joomla.local; removed installed src/View/FileEditView.php.

## 2026-07-10T14:55:09+04:00 - remove shared ai file edit partial

- Deleted com_wtllms/admin/tmpl/_ai_file_edit.php.
- Updated com_wtllms/admin/tmpl/llmstxt/default.php with explicit llms.txt form/status markup.
- Updated com_wtllms/admin/tmpl/llmsjson/default.php with explicit llms.json view-info markup.
- Updated com_wtllms/admin/src/View/Llmsjson/HtmlView.php to remove unused model/form/status loading.
- Updated com_wtllms/admin/src/View/Llmstxt/HtmlView.php to remove obsolete partial-contract properties.
- Updated com_wtllms/admin/src/Model/LlmstxtModel.php to provide status byte counts used by the explicit template.
- Synced the same files to installed joomla.local; removed installed 	mpl/_ai_file_edit.php.

## 2026-07-10T19:55:51+04:00 - full local assurance changed/evidence files
- Source/runtime changes already in working tree: singleton templates, `MainController.php`, `LlmstxtModel.php`, `GenerationService.php`, install/update SQL, package language copy, and root/component installer scripts.
- New assurance artifact: `.webtolk/artifacts/assurance/full-local-cycle-assurance-2026-07-10.md`.
- New local stand verification helpers: `E:/OSPanel/home/joomla.local/public/tmp/wtllms-verify-state.php`, `E:/OSPanel/home/joomla.local/public/tmp/wtllms-verify-crud.php`.
- Rebuilt package artifact: `.packages/pkg_wtllms_1.0.0.zip`, SHA256 `1885C0540919227632F64308F074ADE6F3DAB0804A5BB90C8293E5E751929E96`.
- Flow updates: task log, agent log, verification log, change summary, test plan, test cases, browser verification report, review findings, stage decision, next handoff, artifact index, project context, cursor, and tool telemetry.

## 2026-07-11T11:24:00+04:00 - DebugErrorAwareTrait namespace move

- Moved: `com_wtllms/admin/src/Model/DebugErrorAwareTrait.php` -> `com_wtllms/admin/src/Trait/DebugErrorAwareTrait.php`.
- Updated namespace: `Webtolk\Component\Wtllms\Administrator\Trait`.
- Updated imports in: `ProfileModel`, `ImportModel`, `LlmstxtModel`, `IntentModel`, `IntentsModel`, `PageModel`, `PagesModel`.

## 2026-07-11T11:34:00+04:00 - PSR-12 boolean type aliases

- script.php - PHPDoc type alias boolean changed to bool.
- plg_system_wtmdsitealternateversion/src/Extension/WtMdSiteAlternateVersion.php - PHPDoc type alias boolean changed to bool.
- com_wtllms/admin/src/Controller/PagesController.php - PHPDoc type alias boolean changed to bool.
- com_wtllms/admin/src/Controller/LlmstxtController.php - PHPDoc type alias boolean changed to bool.
- com_wtllms/admin/src/Controller/IntentsController.php - PHPDoc type alias boolean changed to bool.
- com_wtllms/admin/src/Table/ProfileTable.php - PHPDoc type alias boolean changed to bool.
- com_wtllms/admin/src/Table/PageTable.php - PHPDoc type alias boolean changed to bool.
- com_wtllms/admin/src/Table/LlmstxtTable.php - PHPDoc type alias boolean changed to bool.
- com_wtllms/admin/src/Table/IntentTable.php - PHPDoc type alias boolean changed to bool.
- com_wtllms/admin/src/View/Main/HtmlView.php - PHPDoc type alias boolean changed to bool.
- com_wtllms/admin/src/Service/BuilderSupportService.php - PHPDoc type alias boolean changed to bool.
- com_wtllms/admin/src/Service/ComponentLogService.php - PHPDoc type alias boolean changed to bool.
- com_wtllms/admin/src/Model/ImportModel.php - PHPDoc type alias boolean changed to bool.
- com_wtllms/admin/src/Model/IntentModel.php - PHPDoc type alias boolean changed to bool.
- com_wtllms/admin/src/Model/LlmstxtModel.php - PHPDoc type alias boolean changed to bool.
- com_wtllms/admin/src/Model/ProfileModel.php - PHPDoc type alias boolean changed to bool.
- com_wtllms/admin/src/Model/PageModel.php - PHPDoc type alias boolean changed to bool.

## 2026-07-11T14:42:49+04:00 - WebTolk upload evidence
- .webtolk/artifacts/release/webtolk-upload-version-586-2026-07-11.md - added live upload evidence for SW JProjects version 586.
- .webtolk/context/project-context.yaml - updated SW JProjects version state to unpublished.

## 2026-07-11T15:27:49+04:00 - plugin installer auto-enable scripts

- `plg_system_wtmdsitealternateversion/script.php` - added plugin-level Joomla installer script; initial install enables the Markdown alternate system plugin.
- `plg_system_wtllmsadminmenu/script.php` - added plugin-level Joomla installer script; initial install enables the administrator menu system plugin.
- `plg_system_wtmdsitealternateversion/wtmdsitealternateversion.xml` - added `<scriptfile>script.php</scriptfile>`.
- `plg_system_wtllmsadminmenu/wtllmsadminmenu.xml` - added `<scriptfile>script.php</scriptfile>`.
- `.packages/pkg_wtllms_1.0.0.zip` - rebuilt current package, SHA256 `B29760DA146531A7DB4F372FCD199C181B63B326E69688A185FB5A6539AD75E1`, size `121971` bytes.

## 2026-07-11T15:37:05+04:00 - WebTolk version 586 package replacement

- `.webtolk/artifacts/release/webtolk-upload-version-586-2026-07-11.md` - appended upload and download-hash evidence for the installer-script rebuild.
- `.webtolk/context/project-context.yaml` - synchronized SW JProjects uploaded package hash/size state.
- Release, verification, task, agent, and telemetry logs updated.

## 2026-07-11T16:14:40+04:00 - JED Checker cleanup and manifest compliance

- pkg_wtllms.xml - added WebTolk author email/site and removed child plugin folder method="upgrade" attributes.
- com_wtllms/wtllms.xml, plg_system_wtllmsadminmenu/wtllmsadminmenu.xml, plg_system_wtmdsitealternateversion/wtmdsitealternateversion.xml, plg_webservices_wtllms/wtllms.xml - added WebTolk author email/site.
- com_wtllms/admin/language/en-GB/com_wtllms.ini, com_wtllms/admin/language/ru-RU/com_wtllms.ini - added missing status/error language keys and normalized LF EOL.
- plg_system_wtmdsitealternateversion/language/en-GB/plg_system_wtmdsitealternateversion.ini, plg_system_wtmdsitealternateversion/language/ru-RU/plg_system_wtmdsitealternateversion.ini - added PLG_SYSTEM_WTMDSITEALTERNATEVERSION_HOME_LABEL and normalized LF EOL.
- plg_system_wtmdsitealternateversion/src/Extension/WtMdSiteAlternateVersion.php - switched breadcrumb home fallback to plugin-owned language key and corrected @return int PHPDoc alias.
- Multiple PHP source/template/provider files - added JED-detectable GPL headers without changing runtime logic.
- com_wtllms/api/src/Controller/WtllmsController.php - added GPL header and reused an ACL action constant for core.manage checks.
- .packages/pkg_wtllms_1.0.0.zip - rebuilt, SHA256 598EC58E92CD22598829E7F91D55F567F076239886E06E53445E3C95D5ED3761, size 126250 bytes.
- .webtolk/artifacts/assurance/jed-checker-joomla-local-2026-07-11.md - appended final browser JD Checker evidence.

## 2026-07-11T16:25:02+04:00 - malformed DocBlock text cleanup

- Fixed malformed generated DocBlock text in plg_system_wtmdsitealternateversion/src/Extension/WtMdSiteAlternateVersion.php:
  - The c a c h e  g r o u p value. -> Cache group used for generated Markdown responses.
  - The p r o t e c t e d  a t t r i b u t e value. -> DOM attribute used to mark nodes protected from cleanup.
- Search guard for spaced-letter DocBlock artifacts returned no matches across active package PHP payload.
- php -l plg_system_wtmdsitealternateversion/src/Extension/WtMdSiteAlternateVersion.php passed.
- PhpStorm errors-only inspection for the changed file passed.

## 2026-07-11 - REST generate endpoint add-back

- plg_webservices_wtllms/src/Extension/Wtllms.php - added manual Joomla webservices route POST v1/wtllms/generate -> wtllms.generateFiles.
- com_wtllms/api/src/Controller/WtllmsController.php - added generateFiles() API task using GenerationService, wtllms.generate ACL, and response payload with public URLs plus llmstxt metadata.
- com_wtllms/admin/src/Service/SchemaDescriptorService.php - added generate workflow step, source endpoint, and quality-rule guidance.
- README.md - documented protected POST /api/index.php/v1/wtllms/generate and corrected public schema endpoint spelling to /llmsjson/schema.

## 2026-07-11 - REST schema field parity and toolbar options

- com_wtllms/admin/src/Service/SchemaDescriptorService.php - documented REST-accepted profile.language, profile.site, intent.ordering, and page.ordering in the public AI-agent schema.
- com_wtllms/admin/src/View/Main/HtmlView.php - restored component Options toolbar button.
- com_wtllms/admin/src/View/Llmstxt/HtmlView.php - restored component Options toolbar button.
- com_wtllms/admin/src/View/Llmsjson/HtmlView.php - restored component Options toolbar button.
- com_wtllms/admin/src/View/Profile/HtmlView.php - restored component Options toolbar button.
- com_wtllms/admin/src/View/Import/HtmlView.php - restored component Options toolbar button.
- com_wtllms/admin/src/View/Intent/HtmlView.php - restored component Options toolbar button.
- com_wtllms/admin/src/View/Intents/HtmlView.php - restored component Options toolbar button.
- com_wtllms/admin/src/View/Page/HtmlView.php - restored component Options toolbar button.
- com_wtllms/admin/src/View/Pages/HtmlView.php - restored component Options toolbar button.
- .packages/pkg_wtllms_1.0.0.zip - rebuilt, SHA256 598EC58E92CD22598829E7F91D55F567F076239886E06E53445E3C95D5ED3761, size 126250 bytes.
- .webtolk/artifacts/assurance/rest-schema-toolbar-options-2026-07-11.md - added verification evidence.

### Follow-up 2026-07-11T18:11:06+04:00

- com_wtllms/admin/src/Service/SchemaDescriptorService.php - added public schema authentication block and refined llms.txt guidance for structured Intent/Page summary use.
- .packages/pkg_wtllms_1.0.0.zip - rebuilt, SHA256 598EC58E92CD22598829E7F91D55F567F076239886E06E53445E3C95D5ED3761, size 126250 bytes.
- .webtolk/artifacts/assurance/rest-schema-toolbar-options-2026-07-11.md - appended runtime public schema evidence.

## 2026-07-11T18:58:00+04:00 - Dashboard AI-agent prompt

- com_wtllms/admin/src/View/Main/HtmlView.php - prepares localized prompt from media/com_wtllms/prompts, replaces site URL shortcodes, registers copy JS through Joomla WebAssetManager.
- com_wtllms/admin/tmpl/main/default.php - renders dashboard <details>, hint, <pre>, and two copy buttons.
- com_wtllms/admin/language/en-GB/com_wtllms.ini - adds English UI labels for the prompt block.
- com_wtllms/admin/language/ru-RU/com_wtllms.ini - adds Russian UI labels and {{OWNER_INSTRUCTIONS}} hint.
- com_wtllms/wtllms.xml - installs component media assets.
- com_wtllms/media/joomla.asset.json - declares component media asset metadata.
- com_wtllms/media/js/admin-dashboard-prompt.js - implements copy-to-clipboard behavior.
- com_wtllms/media/prompts/get-started-prompt-for-ai.ru-RU.txt - Russian prompt payload copied from .webtolk/tmp/get-started-prompt-for-ai-ru.md.
- com_wtllms/media/prompts/get-started-prompt-for-ai.en-GB.txt - English prompt payload.

## 2026-07-11T21:40:28+04:00 - Dashboard AI Prompt Details Overflow
- com_wtllms/admin/tmpl/main/default.php: moved large-prompt scrolling responsibility to the details element with a max-height constraint and changed the pre block to wrap text instead of owning the scroll container.
