# Artifact Index

## 2026-07-11 Joomla 6 PHPDoc And Controller Assurance

- `.webtolk/artifacts/investigation/intent-page-controller-necessity-2026-07-11.md`
- `.webtolk/artifacts/assurance/joomla6-phpdoc-controller-assurance-2026-07-11.md`
- `.webtolk/tmp/add-joomla-docblocks.php`
- Required implementation, assurance, architecture, release, orchestration, evolve, context, cursor, and log artifacts.

## 2026-07-11 llms.txt Administrator Menu Fix

- Source: `com_wtllms/admin/src/View/Llmstxt/HtmlView.php`.
- Package: `.packages/pkg_wtllms_1.0.0.zip`, SHA256 `57ECF5C14B411AEFE4DE0EF08E986FDB70365C5217A40717EDAB0333FAC6DEAA`.
- Evidence: test cases, browser report, release patch, orchestration handoff, context/cursor, and logs.

## 2026-07-11 llms.txt Public Schema Guidance

- Source: `com_wtllms/admin/src/Service/SchemaDescriptorService.php`.
- Package: `.packages/pkg_wtllms_1.0.0.zip`, SHA256 `5FC56F1387C237D753A10BEEB63B1B0A37011158D564300010FD797F8C6C1D86`.
- Evidence: assurance test cases/browser report, release patch/notes, orchestration handoff, context/cursor, and logs.

## 2026-07-11 Demo J5 Content Fill And Regeneration

- `.webtolk/artifacts/investigation/demo-j5-external-site-inventory-2026-07-11.md`
- `.webtolk/artifacts/assurance/demo-j5-content-fill-regeneration-2026-07-11.md`
- `.webtolk/artifacts/implementation/change-summary.md`
- `.webtolk/artifacts/implementation/changed-files.md`
- `.webtolk/artifacts/assurance/review-findings.md`
- `.webtolk/artifacts/assurance/test-plan.md`
- `.webtolk/artifacts/assurance/test-cases.md`
- `.webtolk/artifacts/assurance/browser-verification-report.md`
- `.webtolk/artifacts/release/release-notes.md`
- `.webtolk/artifacts/release/migration-notes.md`
- `.webtolk/artifacts/release/patch.md`
- `.webtolk/artifacts/evolve/evolution-report.md`
- `.webtolk/artifacts/orchestration/stage-decision.md`
- `.webtolk/artifacts/orchestration/next-skill-handoff.md`
- `.webtolk/context/project-context.yaml`
- `.webtolk/evolutions/cursor.json`
- `.webtolk/logs/task-log.md`
- `.webtolk/logs/agent-log.md`
- `.webtolk/logs/verification-log.md`
- `.webtolk/logs/tool-telemetry.ndjson`

## 2026-07-11 Demo J5 Full Cycle Assurance

- `.webtolk/artifacts/assurance/demo-j5-full-cycle-assurance-2026-07-11.md`
- `.webtolk/artifacts/assurance/review-findings.md`
- `.webtolk/artifacts/assurance/test-plan.md`
- `.webtolk/artifacts/assurance/test-cases.md`
- `.webtolk/artifacts/assurance/browser-verification-report.md`
- `.webtolk/artifacts/architecture/platform-readiness.md`
- `.webtolk/artifacts/orchestration/stage-decision.md`
- `.webtolk/artifacts/orchestration/next-skill-handoff.md`
- `.webtolk/context/project-context.yaml`
- `.webtolk/logs/task-log.md`
- `.webtolk/logs/agent-log.md`
- `.webtolk/logs/verification-log.md`
- `.webtolk/logs/tool-telemetry.ndjson`

## 2026-07-09 Stable Release Packaging And Flow Synchronization

This index records the active development-flow artifacts after formalizing the current beta4 payload as the stable `1.0.0` release, rebuilding the local package, and synchronizing the project flow surfaces on `2026-07-09`.

## Context And Routing

- Project context: `.webtolk/context/project-context.yaml`
- Flow config: `.webtolk/config/config.yaml`
- Stage decision: `.webtolk/artifacts/orchestration/stage-decision.md`
- Next handoff: `.webtolk/artifacts/orchestration/next-skill-handoff.md`
- TODO backlog: `.webtolk/artifacts/orchestration/todo.md`
- Evolution cursor: `.webtolk/evolutions/cursor.json`

## Required Stage Artifacts

- Intake: `.webtolk/artifacts/intake/brief.md`; `.webtolk/artifacts/intake/scope.md`
- Investigation: `.webtolk/artifacts/investigation/investigation-report.md`; `.webtolk/artifacts/investigation/impact-analysis.md`; `.webtolk/artifacts/investigation/status-recovery-2026-07-07.md`; `.webtolk/artifacts/investigation/status-recovery-2026-07-09.md`; `.webtolk/artifacts/investigation/status-recovery-2026-07-10.md`; `.webtolk/artifacts/investigation/sql-tail-audit-2026-07-10.md`; `.webtolk/artifacts/investigation/markdown-selector-cleanup-design-2026-07-06.md`; `.webtolk/artifacts/investigation/demo-j5-plugin-settings-impact-2026-07-07.md`; `.webtolk/artifacts/investigation/demo-j5-joomshopping-category-root-cause-2026-07-07.md`; `.webtolk/artifacts/investigation/demo-j5-full-body-render-check-2026-07-09.md`
- Domain: `.webtolk/artifacts/domain/decision-log.md`
- Architecture: `.webtolk/artifacts/architecture/architecture.md`; `.webtolk/artifacts/architecture/implementation-plan.md`; `.webtolk/artifacts/architecture/platform-readiness.md`; `.webtolk/artifacts/architecture/technical-specification.md`
- Implementation: `.webtolk/artifacts/implementation/changed-files.md`; `.webtolk/artifacts/implementation/change-summary.md`
- Assurance: `.webtolk/artifacts/assurance/review-findings.md`; `.webtolk/artifacts/assurance/test-plan.md`; `.webtolk/artifacts/assurance/test-cases.md`; `.webtolk/artifacts/assurance/browser-verification-report.md`; `.webtolk/artifacts/assurance/demo-j5-10-page-html-vs-md-2026-07-07.md`; `.webtolk/artifacts/assurance/full-user-browser-rest-ai-agent-report-2026-06-29.md`
- Release: `.webtolk/artifacts/release/release-notes.md`; `.webtolk/artifacts/release/migration-notes.md`; `.webtolk/artifacts/release/patch.md`
- Evolve: `.webtolk/artifacts/evolve/evolution-report.md`

## Current Status

- Current baseline: public release metadata is aligned on `1.0.0`, `.packages/pkg_wtllms_1.0.0.zip` exists locally, and flow artifacts are synchronized through the 2026-07-10 status recovery.
- Latest committed source point is `d3b7e41 update server urls` on `main` / `origin/main`.
- Latest closed local cursor/evolution id: `pkg-wtllms-1.0.0-public-release-publication-2026-07-09`.
- Current repository state: working tree clean after public release commits before the 2026-07-10 status artifact refresh.
- Current checkout root: `E:/dev/md-site-alternate-version-joomla-plugin`.
- Latest stand under active external check: owner-installed beta4 on `https://demo-j5.web-tolk.ru/`, verified through browser snapshots on `2026-07-07`.
- Latest local package release: `.packages/pkg_wtllms_1.0.0.zip`, SHA256 `8049164596F7BAF9B0FD69F6795FC99CBA4D7AAB23E421850BB1E0AF53551A9C`, size `110275` bytes, last write `2026-07-09T22:58:20+04:00`.
- Current release scope: deliver the public `1.0.0` package with selector refinement, shared builder cleanup, package-level installer script, and clarified post-install onboarding copy.
- Runtime note: the external `10`-page comparison shows strong parity on article pages, tested product pages, contacts, and WT Yandex map item pages, but not on the homepage or the JoomShopping category-root page.
- Current open backlog: no active implementation or product backlog remains; whole-page vs component-only Markdown extraction is already controlled by the plugin parameter. Fresh Joomla install/update runtime smoke is still pending for the exact `804916...` package.

## Practical Resume Point

- Resume from `intake-scope` for the next owner request.
- If release assurance is requested, start from `.packages/pkg_wtllms_1.0.0.zip` SHA256 `8049164596F7BAF9B0FD69F6795FC99CBA4D7AAB23E421850BB1E0AF53551A9C`.
- If the owner resumes demo-j5 Markdown parity, inspect the saved plugin extraction parameter first because whole-page vs component-only scope is already configurable.

## 2026-07-09 Public Release Publication Metadata

- External publication surface: SW JProjects project `118` and version `586` on `web-tolk.ru`.
- Public XML feeds now recorded in the package manifest without `debug=1`: `https://web-tolk.ru/component/swjprojects/jupdate?element=wtllms` and `https://web-tolk.ru/jchangelog?element=wtllms`.
- Publication screenshot bundle: `.webtolk/artifacts/assurance/screenshots/2026-07-09-public-release/`.
- Rebuilt archive after the later `d3b7e41` URL cleanup: `.packages/pkg_wtllms_1.0.0.zip`, SHA256 `8049164596F7BAF9B0FD69F6795FC99CBA4D7AAB23E421850BB1E0AF53551A9C`.

- `.webtolk/artifacts/architecture/implementation-plan.md` - current implementation plan for llms-full cleanup.
- `.webtolk/artifacts/implementation/changed-files.md` - changed files for llms-full cleanup.
- `.webtolk/artifacts/implementation/change-summary.md` - summary of llms-full cleanup.
- `.webtolk/artifacts/assurance/test-plan.md` - test plan for llms-full cleanup.
- `.webtolk/artifacts/assurance/test-cases.md` - executed cases for llms-full cleanup.
- `.webtolk/artifacts/assurance/review-findings.md` - review findings for llms-full cleanup.
- `.webtolk/artifacts/investigation/pre-release-noise-audit-2026-07-10.md` - forms-first pre-release stale noise audit.

## 2026-07-10 final cleanup additions

- implementation/change-summary.md: final cleanup checkpoint for `Document -> Llmstxt`, `GenerationService`, SQL/table cleanup, and package hash.
- implementation/changed-files.md: final changed area map.
- assurance/test-plan.md, test-cases.md, review-findings.md: final lint/source/package/installed/DB/REST verification evidence.
- logs/verification-log.md: exact command-level evidence summary and final package hash.
- orchestration/next-skill-handoff.md: resumable state after clean install verification.

## 2026-07-10 flow immersion refresh

- Current HEAD: 90171a7 Restore WT LLMs admin menu nesting.
- Current dirty file: com_wtllms/admin/src/Service/GenerationService.php.
- Current package: .packages/pkg_wtllms_1.0.0.zip, SHA256 3AFC96BA8E0BD78AE45C1E3B2E4B60A0F2221F64FF41709727ECAB63B4142956, size 108469 bytes.
- Current resume point: fresh intake-scope, unless the owner wants code-assurance for browser/admin UI smoke and the remaining dirty generation-service delta.
## 2026-07-10T18:55:00+04:00 - local stand save/generate recovery

- Implementation: `.webtolk/artifacts/implementation/change-summary.md` records singleton form, logger, generation URL, CSRF, and import schema fixes.
- Assurance: `.webtolk/logs/verification-log.md` records PhpStorm MCP checks, PHP lint, `git diff --check`, HTTP admin save smoke, DB smoke, and public file generation smoke.
- Handoff: `.webtolk/artifacts/orchestration/next-skill-handoff.md` records the current resume point and package rebuild prerequisite.

## 2026-07-10 full local cycle assurance

- New assurance artifact: `.webtolk/artifacts/assurance/full-local-cycle-assurance-2026-07-10.md`.
- Current runtime-verified package: `.packages/pkg_wtllms_1.0.0.zip`, SHA256 `1885C0540919227632F64308F074ADE6F3DAB0804A5BB90C8293E5E751929E96`, size `109344` bytes.
- Verified surfaces: browser install/update/uninstall/reinstall, administrator CRUD, REST CRUD, admin generation, public AI files, Markdown alternate generation, static guards, and PHP lint.
- Current resume point: `.webtolk/artifacts/orchestration/next-skill-handoff.md` section `2026-07-10T19:55:51+04:00 - Current Resume Point`.

## 2026-07-11 status recovery

- New investigation artifact: `.webtolk/artifacts/investigation/status-recovery-2026-07-11.md`.
- Updated orchestration artifacts: `.webtolk/artifacts/orchestration/stage-decision.md`; `.webtolk/artifacts/orchestration/next-skill-handoff.md`.
- Updated platform evidence: `.webtolk/artifacts/architecture/platform-readiness.md`.
- Updated logs: `.webtolk/logs/task-log.md`; `.webtolk/logs/agent-log.md`; `.webtolk/logs/verification-log.md`; `.webtolk/logs/tool-telemetry.ndjson`.
- Current HEAD: `8904376 Verify WT LLMs full local lifecycle`.
- Current working tree: clean.
- Current runtime-verified package remains `.packages/pkg_wtllms_1.0.0.zip`, SHA256 `1885C0540919227632F64308F074ADE6F3DAB0804A5BB90C8293E5E751929E96`.
- Current resume point: fresh `intake-scope` for the next owner request.
## 2026-07-11T11:14:00+04:00 - demo-j5 Russian Instructions REST Update

- Assurance: `.webtolk/artifacts/assurance/demo-j5-russian-instructions-rest-2026-07-11.md`
- Scope: REST update of Profile and llms.txt instruction fields to Russian; administrator dashboard regeneration because generation is not exposed by REST.
- Status: completed.

## 2026-07-11T16:14:40+04:00 - JED Checker cleanup

- Assurance: ssurance/jed-checker-joomla-local-2026-07-11.md appended final browser JD Checker evidence.
- Implementation: implementation/change-summary.md and implementation/changed-files.md record manifest metadata, child method="upgrade" cleanup, GPL headers, language fixes, and breadcrumb home label changes.
- Release: .packages/pkg_wtllms_1.0.0.zip, SHA256 $hash, size $size bytes.
- Final JD Checker: XML, GPL, JEXEC, framework, error_reporting, encoding, and language checks pass; JAMSS has one documented ACL false positive.

## 2026-07-11 REST generate endpoint add-back

- Assurance: `.webtolk/artifacts/assurance/rest-generate-endpoint-2026-07-11.md`
- Source contract: `POST /api/index.php/v1/wtllms/generate`
- Package evidence: `.packages/pkg_wtllms_1.0.0.zip` SHA256 `9727AE0B24CE5E0203CD5FE1F7C6DEC4A8798D4747239CE671A13E2F090E1BD8`

- .webtolk/artifacts/assurance/rest-schema-toolbar-options-2026-07-11.md - verification evidence for public schema field parity and restored component Options toolbar buttons.
