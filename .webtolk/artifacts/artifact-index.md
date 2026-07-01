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

- Current baseline: `pkg_wtllms 1.0.0-beta1`.
- Latest verified flow point: `pkg-wtllms-1.0.0-beta1-version-bump-2026-07-01`.
- Current checkout root: `D:/Dev/WT-LLMs`.
- Local package directory: present.
- Latest local package: `.packages/pkg_wtllms_1.0.0-beta1.zip`, SHA256 `870ADEDE51A0699F8A1A5FA10058AC851D326F85E3FB3F6EB215EC1B092A1DA3`.
- Open P1 backlog: builder-service duplication cleanup.
- Update 2026-07-01: single-generation-entrypoint cleanup is implemented in source and marked closed in TODO; administrator `DocumentController::generate()`, API `DocumentController::generate()`, and REST `POST v1/wtllms/document/generate` are removed.
- Update 2026-07-01 late: package rebuild/install is complete on `D:/OSPanel/home/joomla.local/public`; API controller surface is consolidated to one `WtllmsController`; browser install and REST fill/edit/generate verification passed.
- Update 2026-07-01 audit-fix: `ProfileModel` bind error fixed; dead `generateApiDocument()` removed; webservices plugin auto-enable is install-only; Phing bridge is repository-relative; package archive excludes `.idea/` and `.serena/` with local metadata count `0`.
- Update 2026-07-01 demo-j5 runtime fill: remote stand `https://demo-j5.web-tolk.ru/` was authenticated, scanned, filled through WT LLMs REST API, generated through administrator `view=main`, and publicly verified. Report: `.webtolk/artifacts/assurance/demo-j5-rest-fill-report-2026-07-01.md`.
- Update 2026-07-01 version bump: package/component/plugin manifests and `.webtolk/build/*.json` are aligned on `1.0.0-beta1`; Phing built `.packages/pkg_wtllms_1.0.0-beta1.zip`; archive/version/PHP/XML/diff checks passed.
