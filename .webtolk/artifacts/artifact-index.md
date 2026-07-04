# Artifact Index

## 2026-07-04 Current Machine Recovery

This index records the active development-flow artifacts after reloading and verifying the cloned repository on `E:/dev/md-site-alternate-version-joomla-plugin`.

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
- Latest status recovery: `.webtolk/artifacts/investigation/status-recovery-2026-07-02.md`
- Current status recovery: `.webtolk/artifacts/investigation/status-recovery-2026-07-04.md`

## Current Status

- Current baseline: `pkg_wtllms 1.0.0-beta3`.
- Latest committed source point: `77e6ff7 plg_system_wtmdsitealternateversion 1.0.0-beta2 - Improve LLM discovery metadata`.
- Latest verified flow point in historical artifacts: `pkg-wtllms-1.0.0-beta2-llms-page-links-block-2026-07-02`.
- Latest source-level follow-ups are included in the current `main` commit: parameter descriptions, `/llms.json` head discovery, and Markdown breadcrumbs from Joomla Pathway.
- Current checkout root: `E:/dev/md-site-alternate-version-joomla-plugin`.
- Local package directory: present.
- Latest local package: `.packages/pkg_wtllms_1.0.0-beta3.zip`, SHA256 `39D14352714A109933B0BB203140989650C35CEE965A8153A736B4974DBAEE97`, size `105331` bytes, rebuilt on `2026-07-04T16:27:40+04:00`.
- Historical beta2 package evidence: `.packages/pkg_wtllms_1.0.0-beta2.zip`, SHA256 `D414E173CFB9449441D590C4BC9ACD11689D5BFB95AC843F1F4819C7848AABAF`, was previously built and verified on `joomla.local`.
- Open P1 backlog: builder-service duplication cleanup.
- Update 2026-07-01: single-generation-entrypoint cleanup is implemented in source and marked closed in TODO; administrator `DocumentController::generate()`, API `DocumentController::generate()`, and REST `POST v1/wtllms/document/generate` are removed.
- Update 2026-07-01 late: package rebuild/install is complete on `D:/OSPanel/home/joomla.local/public`; API controller surface is consolidated to one `WtllmsController`; browser install and REST fill/edit/generate verification passed.
- Update 2026-07-01 audit-fix: `ProfileModel` bind error fixed; dead `generateApiDocument()` removed; webservices plugin auto-enable is install-only; Phing bridge is repository-relative; package archive excludes `.idea/` and `.serena/` with local metadata count `0`.
- Update 2026-07-01 demo-j5 runtime fill: remote stand `https://demo-j5.web-tolk.ru/` was authenticated, scanned, filled through WT LLMs REST API, generated through administrator `view=main`, and publicly verified. Report: `.webtolk/artifacts/assurance/demo-j5-rest-fill-report-2026-07-01.md`.
- Update 2026-07-01 version bump: package/component/plugin manifests and `.webtolk/build/*.json` are aligned on `1.0.0-beta1`; Phing built `.packages/pkg_wtllms_1.0.0-beta1.zip`; archive/version/PHP/XML/diff checks passed.
- Update 2026-07-02 status recovery: project-local `.webtolk` flow and Joomla platform knowledge were reloaded on `D:/Dev/WT-LLMs`; git was clean on `main` at `e6b5412` before writing this recovery refresh; local package SHA256 still matches `870ADEDE51A0699F8A1A5FA10058AC851D326F85E3FB3F6EB215EC1B092A1DA3`; no code/package/runtime changes were made.
- Update 2026-07-02 llms-txt head link: package/component/plugin manifests and `.webtolk/build/*.json` are aligned on `1.0.0-beta2`; Phing built `.packages/pkg_wtllms_1.0.0-beta2.zip`, SHA256 `EA8CA108105835BEED513CF4B61D084A5741D449E09B5182F06B7D3C2DE36BD7`; package was installed on `joomla.local`; frontend HTML head was verified to include `rel="llms-txt"` with `href="/llms.txt"` while the system plugin was temporarily enabled, then the plugin was restored to disabled.
- Update 2026-07-02 LLM page links block: same `1.0.0-beta2` package was rebuilt with SHA256 `D414E173CFB9449441D590C4BC9ACD11689D5BFB95AC843F1F4819C7848AABAF`; system plugin now has an optional default-off content block setting, `showon`-controlled position field, EN/RU language constants, and runtime-verified top/bottom insertion of canonical, `llms.txt`, `llms-full.txt`, and `llms.json` links on `joomla.local`; plugin params and disabled state were restored after smoke.
- Update 2026-07-02T18:38:03+04:00 flow immersion refresh: project-local `.webtolk` flow and Joomla platform knowledge were reloaded again on the dirty beta2 checkout; git is on `main` at `e6b5412 Release 1.0.0-beta1` with uncommitted beta2 code/artifact changes already present; `.packages/pkg_wtllms_1.0.0-beta2.zip` SHA256 was recalculated as `D414E173CFB9449441D590C4BC9ACD11689D5BFB95AC843F1F4819C7848AABAF`; no code/package/runtime changes were made by this refresh beyond status artifacts/logs.
- Update 2026-07-02T18:47:17+04:00 system plugin parameter descriptions: `plg_system_wtmdsitealternateversion/wtmdsitealternateversion.xml` now assigns descriptions to all non-Plugininfo parameters, EN/RU language files contain detailed descriptions for each parameter, and the token estimate setting is labelled as estimated characters per token. Manifest/language guards and `git diff --check` passed; no package rebuild/install was run.
- Update 2026-07-02T18:55:03+04:00 llms.json head discovery: `plg_system_wtmdsitealternateversion/src/Extension/WtMdSiteAlternateVersion.php` now adds `/llms.json` as an `alternate` `application/json` head link alongside the existing Markdown alternate link and `/llms.txt` `rel="llms-txt"` link. PHP lint and source guard passed; no package rebuild/install was run.
- Update 2026-07-02T19:05:07+04:00 Markdown breadcrumbs: `plg_system_wtmdsitealternateversion/src/Extension/WtMdSiteAlternateVersion.php` now renders a `## Breadcrumbs` Markdown block from Joomla Pathway/Home/default-menu data before converted page content. The implementation follows core `mod_breadcrumbs` data logic from Joomla 5.4.5/6.1.0 instead of parsing rendered HTML. PHP lint, source guard, and `git diff --check` passed; no package rebuild/install was run.
- Update 2026-07-04 package rebuild: Phing rebuilt `.packages/pkg_wtllms_1.0.0-beta2.zip`; the first local archive exposed leaked root scratch files, so `.webtolk/build/package.config.json` now excludes `*.tmp` and `admin-dashboard.yml`; final ZIP SHA256 is `05A421B5765B60E945F9EFE3284D780FF732EEBF74F8B02CE68A13B5623377C9`, archive guard passed with `90` entries, no forbidden local metadata, and all package/component/plugin manifests aligned on `1.0.0-beta2`.
- Update 2026-07-04 beta3 demo-j5 fix: visible `.wt-llms-page-links` body output was removed; head-only discovery now includes Markdown alternate, `/llms.txt`, `/llms-full.txt`, and `/llms.json`; `.packages/pkg_wtllms_1.0.0-beta3.zip` SHA256 `39D14352714A109933B0BB203140989650C35CEE965A8153A736B4974DBAEE97` was installed on `https://demo-j5.web-tolk.ru/`; Playwright DOM and REST checks passed.
