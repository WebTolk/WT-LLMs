# Artifact Index

## 2026-07-01 Current Machine Recovery

This index records the active development-flow artifacts after reloading the cloned repository on `D:/Dev/WT-LLMs`.

## Context And Routing

- Project context: `.webtolk/context/project-context.yaml`
- Flow config: `.webtolk/config/config.yaml`
- Stage decision: `.webtolk/artifacts/orchestration/stage-decision.md`
- Next handoff: `.webtolk/artifacts/orchestration/next-skill-handoff.md`
- TODO backlog: `.webtolk/artifacts/orchestration/todo.md`
- Evolution cursor: `.webtolk/evolutions/cursor.json`

## Required Stage Artifacts

- Intake: `.webtolk/artifacts/intake/brief.md`; `.webtolk/artifacts/intake/scope.md`
- Investigation: `.webtolk/artifacts/investigation/investigation-report.md`; `.webtolk/artifacts/investigation/impact-analysis.md`; `.webtolk/artifacts/investigation/status-recovery-2026-07-01.md`
- Domain: `.webtolk/artifacts/domain/decision-log.md`
- Architecture: `.webtolk/artifacts/architecture/architecture.md`; `.webtolk/artifacts/architecture/implementation-plan.md`; `.webtolk/artifacts/architecture/platform-readiness.md`; `.webtolk/artifacts/architecture/technical-specification.md`
- Implementation: `.webtolk/artifacts/implementation/changed-files.md`; `.webtolk/artifacts/implementation/change-summary.md`
- Assurance: `.webtolk/artifacts/assurance/review-findings.md`; `.webtolk/artifacts/assurance/test-plan.md`; `.webtolk/artifacts/assurance/test-cases.md`; `.webtolk/artifacts/assurance/browser-verification-report.md`; `.webtolk/artifacts/assurance/full-user-browser-rest-ai-agent-report-2026-06-29.md`
- Release: `.webtolk/artifacts/release/release-notes.md`; `.webtolk/artifacts/release/migration-notes.md`; `.webtolk/artifacts/release/patch.md`
- Evolve: `.webtolk/artifacts/evolve/evolution-report.md`

## Current Status

- Current baseline: `pkg_wtllms 0.1.30`.
- Latest verified flow point: `pkg-wtllms-0.1.30-api-controller-consolidation-2026-07-01`.
- Current checkout root: `D:/Dev/WT-LLMs`.
- Local package directory: present.
- Latest local package: `.packages/pkg_wtllms_0.1.30.zip`, SHA256 `2B8AEBEBF61775F07708C40A65680C0D4D63F7CBBB2FED050935976EF36AE038`.
- Open P1 backlog: builder-service duplication cleanup.
- Update 2026-07-01: single-generation-entrypoint cleanup is implemented in source and marked closed in TODO; administrator `DocumentController::generate()`, API `DocumentController::generate()`, and REST `POST v1/wtllms/document/generate` are removed.
- Update 2026-07-01 late: package rebuild/install is complete on `D:/OSPanel/home/joomla.local/public`; API controller surface is consolidated to one `WtllmsController`; browser install and REST fill/edit/generate verification passed.
