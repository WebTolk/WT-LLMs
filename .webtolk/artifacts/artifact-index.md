# Artifact Index

## 2026-07-07 Beta4 Local Release Refresh

This index records the active development-flow artifacts after packaging the accumulated selector-refinement and builder-cleanup work as a local `1.0.0-beta4` release candidate on `E:/dev/md-site-alternate-version-joomla-plugin`.

## Context And Routing

- Project context: `.webtolk/context/project-context.yaml`
- Flow config: `.webtolk/config/config.yaml`
- Stage decision: `.webtolk/artifacts/orchestration/stage-decision.md`
- Next handoff: `.webtolk/artifacts/orchestration/next-skill-handoff.md`
- TODO backlog: `.webtolk/artifacts/orchestration/todo.md`
- Evolution cursor: `.webtolk/evolutions/cursor.json`

## Required Stage Artifacts

- Intake: `.webtolk/artifacts/intake/brief.md`; `.webtolk/artifacts/intake/scope.md`
- Investigation: `.webtolk/artifacts/investigation/investigation-report.md`; `.webtolk/artifacts/investigation/impact-analysis.md`; `.webtolk/artifacts/investigation/status-recovery-2026-07-07.md`; `.webtolk/artifacts/investigation/markdown-selector-cleanup-design-2026-07-06.md`
- Domain: `.webtolk/artifacts/domain/decision-log.md`
- Architecture: `.webtolk/artifacts/architecture/architecture.md`; `.webtolk/artifacts/architecture/implementation-plan.md`; `.webtolk/artifacts/architecture/platform-readiness.md`; `.webtolk/artifacts/architecture/technical-specification.md`
- Implementation: `.webtolk/artifacts/implementation/changed-files.md`; `.webtolk/artifacts/implementation/change-summary.md`
- Assurance: `.webtolk/artifacts/assurance/review-findings.md`; `.webtolk/artifacts/assurance/test-plan.md`; `.webtolk/artifacts/assurance/test-cases.md`; `.webtolk/artifacts/assurance/browser-verification-report.md`; `.webtolk/artifacts/assurance/full-user-browser-rest-ai-agent-report-2026-06-29.md`
- Release: `.webtolk/artifacts/release/release-notes.md`; `.webtolk/artifacts/release/migration-notes.md`; `.webtolk/artifacts/release/patch.md`
- Evolve: `.webtolk/artifacts/evolve/evolution-report.md`

## Current Status

- Current baseline: local package `pkg_wtllms 1.0.0-beta4` prepared for commit/push.
- Latest committed source point before the beta4 release commit: `4f9f17b Release pkg_wtllms 1.0.0-beta3 head-only LLM discovery`.
- Latest closed local cursor/evolution id: `pkg-wtllms-1.0.0-beta4-selector-refinement-builder-cleanup-2026-07-07`.
- Current repository state: dirty `main...origin/main` checkout containing the July 6 selector refinement, the July 7 builder cleanup, and synchronized beta4 flow artifacts.
- Current checkout root: `E:/dev/md-site-alternate-version-joomla-plugin`.
- Latest release-verified package on a stand remains `.packages/pkg_wtllms_1.0.0-beta3.zip`, SHA256 `39D14352714A109933B0BB203140989650C35CEE965A8153A736B4974DBAEE97`, verified on `2026-07-04T14:55:00+04:00`.
- Latest local beta4 package: `.packages/pkg_wtllms_1.0.0-beta4.zip`, SHA256 `B4BF089BF9B2FBA40034FE8F931CA0FA61984BB390F7C43684D512AE2E01A48D`, size `106620` bytes, last write `2026-07-07T15:38:16+04:00`.
- Current release scope: selector-refinement payload, shared builder cleanup, and package exclude tightening that removes leaked scratch files from the installable ZIP.
- Runtime note: beta4 has no fresh Joomla install/update or browser/runtime proof; the latest live proof still belongs to the earlier beta3 stand verification and the July 6 `demo-j5` configuration correction.
- Current open backlog: none.

## Practical Resume Point

- Commit and push this beta4 slice first.
- Optional later assurance: install beta4 on a Joomla stand and rerun browser/runtime smoke if the owner wants stand proof for this exact package.
