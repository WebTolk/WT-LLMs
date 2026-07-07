# Artifact Index

## 2026-07-07 Beta4 External Assurance Refresh

This index records the active development-flow artifacts after the owner-installed `1.0.0-beta4` package was externally checked on `demo-j5` against `10` HTML/Markdown page pairs.

## Context And Routing

- Project context: `.webtolk/context/project-context.yaml`
- Flow config: `.webtolk/config/config.yaml`
- Stage decision: `.webtolk/artifacts/orchestration/stage-decision.md`
- Next handoff: `.webtolk/artifacts/orchestration/next-skill-handoff.md`
- TODO backlog: `.webtolk/artifacts/orchestration/todo.md`
- Evolution cursor: `.webtolk/evolutions/cursor.json`

## Required Stage Artifacts

- Intake: `.webtolk/artifacts/intake/brief.md`; `.webtolk/artifacts/intake/scope.md`
- Investigation: `.webtolk/artifacts/investigation/investigation-report.md`; `.webtolk/artifacts/investigation/impact-analysis.md`; `.webtolk/artifacts/investigation/status-recovery-2026-07-07.md`; `.webtolk/artifacts/investigation/markdown-selector-cleanup-design-2026-07-06.md`; `.webtolk/artifacts/investigation/demo-j5-plugin-settings-impact-2026-07-07.md`; `.webtolk/artifacts/investigation/demo-j5-joomshopping-category-root-cause-2026-07-07.md`
- Domain: `.webtolk/artifacts/domain/decision-log.md`
- Architecture: `.webtolk/artifacts/architecture/architecture.md`; `.webtolk/artifacts/architecture/implementation-plan.md`; `.webtolk/artifacts/architecture/platform-readiness.md`; `.webtolk/artifacts/architecture/technical-specification.md`
- Implementation: `.webtolk/artifacts/implementation/changed-files.md`; `.webtolk/artifacts/implementation/change-summary.md`
- Assurance: `.webtolk/artifacts/assurance/review-findings.md`; `.webtolk/artifacts/assurance/test-plan.md`; `.webtolk/artifacts/assurance/test-cases.md`; `.webtolk/artifacts/assurance/browser-verification-report.md`; `.webtolk/artifacts/assurance/demo-j5-10-page-html-vs-md-2026-07-07.md`; `.webtolk/artifacts/assurance/full-user-browser-rest-ai-agent-report-2026-06-29.md`
- Release: `.webtolk/artifacts/release/release-notes.md`; `.webtolk/artifacts/release/migration-notes.md`; `.webtolk/artifacts/release/patch.md`
- Evolve: `.webtolk/artifacts/evolve/evolution-report.md`

## Current Status

- Current baseline: flow synchronized after demo-j5 Markdown parity investigation; repo is clean at `1020e71 Document demo-j5 Markdown parity investigation`.
- Latest committed source point: `1020e71 Document demo-j5 Markdown parity investigation`.
- Latest closed local cursor/evolution id: `pkg-wtllms-demo-j5-markdown-parity-investigation-2026-07-07`.
- Current repository state: clean `main...origin/main` checkout after the pushed end-of-day investigation slice.
- Current checkout root: `E:/dev/md-site-alternate-version-joomla-plugin`.
- Latest stand under active external check: owner-installed beta4 on `https://demo-j5.web-tolk.ru/`, verified through browser snapshots on `2026-07-07`.
- Latest local beta4 package: `.packages/pkg_wtllms_1.0.0-beta4.zip`, SHA256 `B4BF089BF9B2FBA40034FE8F931CA0FA61984BB390F7C43684D512AE2E01A48D`, size `106620` bytes, last write `2026-07-07T15:38:16+04:00`.
- Current release scope: selector-refinement payload, shared builder cleanup, and package exclude tightening that removes leaked scratch files from the installable ZIP.
- Runtime note: the external `10`-page comparison shows strong parity on article pages, tested product pages, contacts, and WT Yandex map item pages, but not on the homepage or the JoomShopping category-root page.
- Current open backlog: no active implementation backlog; one product-scope decision remains for `/` and `/joomshopping` Markdown extraction.

## Practical Resume Point

- Resume from `intake-scope` for the next owner request.
- If the owner resumes demo-j5 Markdown parity, decide first whether root/home Markdown should stay component-scoped or intentionally include selected module output.
