# Status Recovery 2026-06-16

## Current Snapshot 2026-06-16T16:36:00+04:00

The `0.1.4` task is implemented and browser-verified.

Verified package:

- `.packages/package-final-bb97450c/pkg_wtllms_0.1.4.zip`;
- SHA256: `8EB14A85C606CBF5CA8C3AE188284BD1F3CC8F98071C8DCDF06945447576A4B6`;
- package layout: flat child directories `com_wtllms/` and `plg_system_wtmdsitealternateversion/`;
- Joomla stand: `http://joomla.local` / Joomla 6.1.0;
- installed versions: `COM_WTLLMS 0.1.4`, `PLG_SYSTEM_WTMDSITEALTERNATEVERSION 0.1.4`, `PKG_WTLLMS 0.1.4`;
- runtime schema contains `llms_full_txt`;
- admin menu links point to `llmstxt`, `llmsfull`, and `llmsjson`;
- default component URL opens `llms.txt`;
- all three admin views open and render article-like two-column layouts;
- `title`, `alias`, `state`, and `language` are not rendered in the owner-facing edit UI;
- `Save & Close` is not rendered;
- frontend `/llms.txt`, `/llms-full.txt`, and `/llms.json` checks passed.

Superseded build:

- `.packages/package-final-34c31381/pkg_wtllms_0.1.4.zip` failed browser install because the package component manifest used source-layout `<files>` paths instead of `files folder="admin"`.
- The final verified package is `.packages/package-final-bb97450c/pkg_wtllms_0.1.4.zip`.

Conclusion: `0.1.4` is now the latest completed flow baseline.

## Current Snapshot 2026-06-16T16:05:00+04:00

The `0.1.3` task is implemented and browser-verified.

Verified package:

- `.packages/package-final-f8d2cbb6/pkg_wtllms_0.1.3.zip`;
- SHA256: `29811ADD8F4B268A5DFCAF379BE052EB0E318F848C0EF1A24B0E9D5541370A19`;
- package layout: flat child directories `com_wtllms/` and `plg_system_wtmdsitealternateversion/`;
- Joomla stand: `http://joomla.local` / Joomla 6.1.0;
- installed versions: `COM_WTLLMS 0.1.3`, `PLG_SYSTEM_WTMDSITEALTERNATEVERSION 0.1.3`, `PKG_WTLLMS 0.1.3`;
- component form no longer renders `alias`, `state`, or `language`;
- component save and generate passed after removing those fields;
- frontend `/llms.txt` and `/llms.json` checks passed.

Implementation boundary:

- removed fields from form XML only;
- kept stored Joomla-compatible fields;
- model supplies alias/state/language defaults during save.

Conclusion: `0.1.3` is now the latest completed flow baseline.

## Current Snapshot 2026-06-16T14:38:00+04:00

Superseded by `0.1.2` verification on 2026-06-16T14:52:15+04:00.

## Current Snapshot 2026-06-16T14:52:15+04:00

The `0.1.2` task is factually implemented and browser-verified.

Verified package:

- `.packages/package-final-75945df0/pkg_wtllms_0.1.2.zip`;
- SHA256: `D7112867336A6904547E5222D6C4ADB3216AFE019A974666D06DF7A8BAF91B2E`;
- package layout: flat child directories `com_wtllms/` and `plg_system_wtmdsitealternateversion/`;
- Joomla stand: `http://joomla.local` / Joomla 6.1.0;
- installed versions: `COM_WTLLMS 0.1.2`, `PLG_SYSTEM_WTMDSITEALTERNATEVERSION 0.1.2`, `PKG_WTLLMS 0.1.2`;
- component form opens and `llms.txt` status reports DB/file match;
- frontend `/llms.txt` and `/llms.json` checks passed.

The package layout was reclassified from "constraint violation" to "valid project contract" after checking local Joomla 6.1 core: `PackageAdapter::copyBaseFiles()` installs child directories directly and only unpacks non-directory child entries.

The direct installer API helper for the unpacked folder failed in this Windows stand with a cache permission warning and `Class "Joomla\Plugin\Extension\Finder\Extension\Finder" not found`, but the browser installer passed and Joomla extension metadata confirms the installed `0.1.2` versions.

Conclusion: `0.1.2` is now the latest completed flow baseline after this assurance/release/evolve artifact update.

## Superseded Snapshot 2026-06-16T14:38:00+04:00

The current completed flow baseline is still `pkg_wtllms 0.1.1`.

At this earlier point, the workspace appeared to have moved into an unverified `0.1.2` state since the previous recovery:

- root source manifests now contain `0.1.2`:
  - `pkg_wtllms/pkg_wtllms.xml`;
  - `administrator/components/com_wtllms/wtllms.xml`;
  - `plugins/system/wtmdsitealternateversion/wtmdsitealternateversion.xml`;
- `.webtolk/build/*.json` and `scripts/build-package.ps1` also target `0.1.2`;
- `.packages/pkg_wtllms_0.1.2.zip` and `.packages/package-final-75945df0/pkg_wtllms_0.1.2.zip` exist;
- current `0.1.2` SHA256: `D7112867336A6904547E5222D6C4ADB3216AFE019A974666D06DF7A8BAF91B2E`;
- the current `0.1.2` package archive contains flat child folders (`com_wtllms/`, `plg_system_wtmdsitealternateversion/`) and does not contain `packages/com_wtllms.zip` or `packages/plg_system_wtmdsitealternateversion.zip`.

This was interpreted as conflicting with the then-active project release constraint that expected child ZIP archives.

Superseded conclusion: later Joomla core inspection and browser installer verification proved that the flat child-directory package layout is valid for `0.1.2`.

## Previous Snapshot 2026-06-16T13:47:10+04:00

The current completed flow baseline is `pkg_wtllms 0.1.1`, not `0.1.0`.

Latest completed and flow-recorded patch:

- patch id: `pkg-wtllms-0.1.1-llms-txt-drift-status-2026-06-16`;
- package: `.packages/package-final-a4a64fa2/pkg_wtllms_0.1.1.zip`;
- SHA256: `69BC12BB73670012B63B4233B2FE37F2E10375A918BEA4C907BF42EED3FA47DF`;
- verified on Joomla 6.1.0 fallback stand with browser installer, administrator form, `llms.txt` drift states, `Generate Files`, `/llms.txt`, and `/llms.json`.

Current handoff state:

- `.webtolk/evolutions/cursor.json` records no pending patches;
- release, migration, assurance, browser verification, and evolve artifacts are populated through `0.1.1`;
- the next requested feature or fix should start as a fresh intake unless the owner explicitly asks to repair the discovered `0.1.2` work-in-progress state.

Important open consistency issue:

- `.packages/pkg_wtllms_0.1.2.zip` and `.packages/package-final-4a504fe2/pkg_wtllms_0.1.2.zip` exist, created at 2026-06-16 13:04/13:05;
- `.webtolk/build/*.json`, `scripts/build-package.ps1`, and `pkg_wtllms/**` contain `0.1.2`;
- root source manifests `administrator/components/com_wtllms/wtllms.xml` and `plugins/system/wtmdsitealternateversion/wtmdsitealternateversion.xml` still contain `0.1.1`;
- `.webtolk` release/assurance/cursor artifacts do not record a completed `0.1.2` cycle.

Superseded conclusion: this was true before the 14:52 verification pass; current release/evolve/cursor artifacts now record `0.1.2` as verified.

## Question

Where did the previous development-flow cycle stop, what has already been completed, and what is the active handoff state?

## Context

The project-local development-flow root is `.webtolk`. The current project context identifies this repository as a Joomla package extension with:

- package: `pkg_wtllms`;
- administrator component: `com_wtllms`;
- system plugin: `plg_system_wtmdsitealternateversion`;
- verified Joomla stand: `http://joomla.local` / Joomla 6.1.0.

Shared Joomla platform knowledge was reloaded in this session from:

- `E:/.agents/platforms/joomla/platform.json`;
- `E:/.agents/docs/joomla-toolkit/README.md`;
- `E:/.agents/docs/joomla-toolkit/joomla-architecture-rules.md`;
- `E:/.agents/docs/joomla-toolkit/joomla-extension-structures.md`;
- Context7 `/joomla/manual`.

## Evidence

- `.webtolk/config/config.yaml` requires the full artifact chain by stage and conditional `platform-readiness` when `project-context.platform.id` is set.
- `.webtolk/context/project-context.yaml` records Joomla platform knowledge as loaded and points to `.webtolk/artifacts/architecture/platform-readiness.md`.
- `.webtolk/evolutions/cursor.json` has no pending patches and records `pkg-wtllms-0.1.1-llms-txt-drift-status-2026-06-16` as the latest patch.
- Required stage artifacts are present under intake, investigation, domain, architecture, implementation, assurance, release, and evolve.
- `.webtolk/artifacts/assurance/browser-verification-report.md` records browser install/update, component admin form, generate action, frontend `/llms.txt` and `/llms.json`, and Joomla content history evidence.
- `.webtolk/artifacts/release/release-notes.md` records the `0.1.1` package release contents and the superseded old plugin element.
- `.packages/package-final-a4a64fa2/pkg_wtllms_0.1.1.zip` is the latest verified package path in release and browser-verification artifacts.
- Archive checks for `.packages/pkg_wtllms_0.1.2.zip` show a valid-looking package archive, but `.webtolk` has no completed `0.1.2` release/assurance/cursor record.
- `git status --short` is not usable from the workspace root because it is not a git repository.

## Findings

The latest completed cycle is closed through release and evolve at `0.1.1`. It did not stop mid-implementation.

Completed work:

- migrated the project-local flow root to `.webtolk` and removed legacy local `.agents` roots after owner cleanup;
- restored Joomla/platform readiness as a required flow gate;
- designed and implemented package `pkg_wtllms`;
- added administrator component `com_wtllms`;
- renamed the system plugin from `mdsitealternateversion` to `wtmdsitealternateversion`;
- added package/component/plugin build configs and `scripts/build-package.ps1`;
- verified PHP syntax, XML parsing, archive contents, browser package install/update, admin save/generate, frontend generated files, and Joomla content history;
- added `llms.txt` DB/root-file drift status in the administrator form and verified missing, different and in-sync states;
- captured reusable Joomla 6.1, Windows packager, and drift-status lessons in evolve artifacts.

Superseded handoff: at that time `0.1.1` was the active completed baseline. Current handoff is `0.1.2`.

## Remaining Unknowns

- Whether Russian language files should be added.
- Whether a future stats plugin for `llms.txt` / `llms.json` requests is needed.
- Whether `llms-full.txt` should become in scope.
- Whether production sites already have the old `plg_system_mdsitealternateversion` installed and need an explicit migration/removal plan.

## Recommendation

For any new feature work, start a fresh intake in `.webtolk`.

For package delivery after the 14:52 verification pass, use verified `0.1.2`.
