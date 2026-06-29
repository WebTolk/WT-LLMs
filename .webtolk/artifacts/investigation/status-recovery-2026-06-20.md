# Status Recovery 2026-06-20

## Question
Restore the current project-local `.webtolk` development-flow state, load Joomla platform knowledge, and report where the project stopped and what has already been completed.

## Loaded Flow Sources
- `E:/.agents/AGENTS.md`
- `.webtolk/config/config.yaml`
- `.webtolk/rules/axioms.md`
- `.webtolk/rules/base.md`
- `.webtolk/context/project-context.yaml`
- `.webtolk/evolutions/cursor.json`
- `.webtolk/skills/flow-orchestrator/README.md`
- `.webtolk/skills/flow-orchestrator/contract.yaml`

## Loaded Platform And Toolchain Knowledge
- `E:/.agents/platforms/joomla/platform.json`
- `E:/.agents/docs/joomla-toolkit/README.md`
- `E:/.agents/docs/joomla-toolkit/joomla-architecture-rules.md`
- `E:/.agents/docs/joomla-toolkit/joomla-extension-structures.md`
- `E:/.agents/toolchains/php/toolchain.json`

## Current Baseline
- Project-local flow root: `.webtolk`.
- Product shape: Joomla package `pkg_wtllms`.
- Child extensions: administrator component `com_wtllms` and system plugin `plg_system_wtmdsitealternateversion`.
- Latest packaged/browser-verified version: `0.1.5`.
- Latest verified package: `.packages/package-final-e8a0f7f3/pkg_wtllms_0.1.5.zip`.
- SHA256: `5441209AEA1B80A985CF361DC9CB928EA409BC392AA33DDAD93CF9A24D1AD9CD`.
- Verified stand: `http://joomla.local` / Joomla `6.1.0`.

## Completed Work
- Migrated the project-local development flow to `.webtolk`.
- Restored mandatory Joomla/platform-readiness discipline in the active flow.
- Reworked the old standalone Markdown alternate plugin direction into package-based `pkg_wtllms`.
- Implemented `com_wtllms` and renamed the system plugin to `wtmdsitealternateversion`.
- Verified package install/update, generated frontend files, and Joomla content-history behavior for the initial package cycle.
- Released `0.1.1` with `llms.txt` DB/root-file drift status.
- Released `0.1.2` with flat child extension directories in the package layout and verified it against Joomla `PackageAdapter` and the browser installer.
- Released `0.1.3` with `alias`, `state`, and `language` removed from the owner-facing singleton form while preserving model defaults.
- Released `0.1.4` with separate administrator views/menu links for `llms.txt`, `llms-full.txt`, and `llms.json`, plus `llms-full.txt` storage/generation.
- Released `0.1.5` with `Просмотреть` toolbar links mapped to `/llms.txt`, `/llms-full.txt`, and `/llms.json`.
- Implemented the 2026-06-17 narrow form XML change: `parentclass="stack"` on the main edit-zone fields in source and package payload form copies.

## Current Stop Point
The latest fully packaged and browser-verified delivery remains `pkg_wtllms 0.1.5`.

The latest source-level change is the 2026-06-17 `parentclass="stack"` form XML update. It is statically verified, but it has not been rebuilt into a new package and has not been browser/UI verified after install.

`cursor.json` records `pkg-wtllms-main-fields-parentclass-stack-2026-06-17` as a pending patch with stage `implementation/assurance`.

## Evidence Read
- `.webtolk/artifacts/implementation/changed-files.md`
- `.webtolk/artifacts/implementation/change-summary.md`
- `.webtolk/artifacts/assurance/review-findings.md`
- `.webtolk/artifacts/assurance/test-cases.md`
- `.webtolk/artifacts/assurance/browser-verification-report.md`
- `.webtolk/artifacts/release/release-notes.md`
- `.webtolk/artifacts/orchestration/stage-decision.md`
- `.webtolk/artifacts/orchestration/next-skill-handoff.md`
- `.webtolk/logs/task-log.md`
- `.webtolk/logs/agent-log.md`
- `.webtolk/logs/verification-log.md`
- `.webtolk/logs/tool-telemetry.ndjson`

## Required Artifact Status
- Required stage artifacts from `.webtolk/config/config.yaml` are present.
- Joomla `platform-readiness` artifact is present.
- This recovery pass updated the investigation and orchestration handoff artifacts plus required logs.

## Next Allowed Route
Use `release-delivery` if the `parentclass="stack"` UI-form change must be shipped as an installable package.

Required follow-up for delivery:
- rebuild the package from current source/package payload;
- verify archive contents and hash;
- install/update through the Joomla browser installer;
- verify the administrator form renders the intended stacked fields;
- update release, assurance, evolve, and cursor artifacts after runtime proof.

## Tool Policy Result
Serena project activation was available, but the exposed tool set did not include `initial_instructions` or arbitrary file reads. Shell was used as logged fallback for `.webtolk` artifacts and shared local Joomla/PHP knowledge files after MCP/Serena policy routing.

## Residual Risks
- No new runtime/browser verification was executed during this read-only recovery pass.
- The status is based on persisted `.webtolk` artifacts, logs, package hashes, and previous verification records.
