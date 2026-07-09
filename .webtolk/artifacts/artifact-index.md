# Artifact Index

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
- Investigation: `.webtolk/artifacts/investigation/investigation-report.md`; `.webtolk/artifacts/investigation/impact-analysis.md`; `.webtolk/artifacts/investigation/status-recovery-2026-07-07.md`; `.webtolk/artifacts/investigation/status-recovery-2026-07-09.md`; `.webtolk/artifacts/investigation/markdown-selector-cleanup-design-2026-07-06.md`; `.webtolk/artifacts/investigation/demo-j5-plugin-settings-impact-2026-07-07.md`; `.webtolk/artifacts/investigation/demo-j5-joomshopping-category-root-cause-2026-07-07.md`; `.webtolk/artifacts/investigation/demo-j5-full-body-render-check-2026-07-09.md`
- Domain: `.webtolk/artifacts/domain/decision-log.md`
- Architecture: `.webtolk/artifacts/architecture/architecture.md`; `.webtolk/artifacts/architecture/implementation-plan.md`; `.webtolk/artifacts/architecture/platform-readiness.md`; `.webtolk/artifacts/architecture/technical-specification.md`
- Implementation: `.webtolk/artifacts/implementation/changed-files.md`; `.webtolk/artifacts/implementation/change-summary.md`
- Assurance: `.webtolk/artifacts/assurance/review-findings.md`; `.webtolk/artifacts/assurance/test-plan.md`; `.webtolk/artifacts/assurance/test-cases.md`; `.webtolk/artifacts/assurance/browser-verification-report.md`; `.webtolk/artifacts/assurance/demo-j5-10-page-html-vs-md-2026-07-07.md`; `.webtolk/artifacts/assurance/full-user-browser-rest-ai-agent-report-2026-06-29.md`
- Release: `.webtolk/artifacts/release/release-notes.md`; `.webtolk/artifacts/release/migration-notes.md`; `.webtolk/artifacts/release/patch.md`
- Evolve: `.webtolk/artifacts/evolve/evolution-report.md`

## Current Status

- Current baseline: public release metadata is aligned on `1.0.0`, `.packages/pkg_wtllms_1.0.0.zip` is built with static/package verification, and flow artifacts are synchronized for public release delivery.
- Latest committed source point before this release closure remains `6653ac8 Close day with demo-j5 investigation checkpoint`.
- Latest closed local cursor/evolution id: `pkg-wtllms-1.0.0-public-release-publication-2026-07-09`.
- Current repository state: the current working slice prepares the public release `1.0.0` with code, package, and flow updates included.
- Current checkout root: `E:/dev/md-site-alternate-version-joomla-plugin`.
- Latest stand under active external check: owner-installed beta4 on `https://demo-j5.web-tolk.ru/`, verified through browser snapshots on `2026-07-07`.
- Latest local package release: `.packages/pkg_wtllms_1.0.0.zip`, SHA256 `D029F6C29B7AF6C23B101557A2A0EFCDF3AE98DA02BB72B6C913A9C305B9F184`, size `110291` bytes, last write `2026-07-09T17:55:36+04:00`.
- Current release scope: deliver the public `1.0.0` package with selector refinement, shared builder cleanup, package-level installer script, and clarified post-install onboarding copy.
- Runtime note: the external `10`-page comparison shows strong parity on article pages, tested product pages, contacts, and WT Yandex map item pages, but not on the homepage or the JoomShopping category-root page.
- Current open backlog: no active implementation or product backlog remains; whole-page vs component-only Markdown extraction is already controlled by the plugin parameter.

## Practical Resume Point

- Resume from `intake-scope` for the next owner request.
- If the owner resumes demo-j5 Markdown parity, inspect the saved plugin extraction parameter first because whole-page vs component-only scope is already configurable.

## 2026-07-09 Public Release Publication Metadata

- External publication surface: SW JProjects project `118` and version `586` on `web-tolk.ru`.
- Public XML feeds: `https://web-tolk.ru/component/swjprojects/jupdate?element=wtllms&debug=1` and `https://web-tolk.ru/jchangelog?element=wtllms&debug=1`.
- Publication screenshot bundle: `.webtolk/artifacts/assurance/screenshots/2026-07-09-public-release/`.
- Rebuilt archive after manifest wiring: `.packages/pkg_wtllms_1.0.0.zip`, SHA256 `D029F6C29B7AF6C23B101557A2A0EFCDF3AE98DA02BB72B6C913A9C305B9F184`.
