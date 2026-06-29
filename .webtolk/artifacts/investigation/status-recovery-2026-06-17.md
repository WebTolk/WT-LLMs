# Status Recovery 2026-06-17

## Question
Restore the current project-local `.webtolk` development-flow state, load Joomla platform knowledge, and report where the project stopped and what has already been completed.

## Loaded Flow Sources
- `.webtolk/config/config.yaml`
- `.webtolk/rules/axioms.md`
- `.webtolk/rules/base.md`
- `.webtolk/context/project-context.yaml`
- `.webtolk/config/mcp-registry.global.yaml`
- `.webtolk/config/mcp-registry.project.yaml`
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
- Current product shape: Joomla package `pkg_wtllms`.
- Child extensions: administrator component `com_wtllms` and system plugin `plg_system_wtmdsitealternateversion`.
- Latest completed version: `0.1.5`.
- Latest verified package: `.packages/package-final-e8a0f7f3/pkg_wtllms_0.1.5.zip`.
- SHA256: `5441209AEA1B80A985CF361DC9CB928EA409BC392AA33DDAD93CF9A24D1AD9CD`.
- Verified stand: `http://joomla.local` / Joomla `6.1.0`.

## Completed Work
- Migrated the project-local development flow to `.webtolk` and removed legacy local flow roots after confirmation.
- Restored mandatory Joomla/platform-readiness discipline in the active flow.
- Reworked the old standalone Markdown alternate plugin direction into package-based `pkg_wtllms`.
- Implemented `com_wtllms` with administrator editing and generation for `llms.txt` and `llms.json`.
- Renamed the system plugin to the WT-prefixed `wtmdsitealternateversion`.
- Verified package install/update, generated frontend files, and Joomla content-history behavior for the initial package cycle.
- Rebuilt `0.1.0` metadata with `creationDate` `16.06.2026` and author `WebTolk`.
- Released `0.1.1` with `llms.txt` DB/root-file drift status in the administrator form.
- Released `0.1.2` with flat child extension directories in the package layout, verified against Joomla `PackageAdapter` and the browser installer.
- Released `0.1.3` with `alias`, `state`, and `language` removed from the owner-facing singleton form while preserving model defaults.
- Released `0.1.4` with separate administrator views/menu links for `llms.txt`, `llms-full.txt`, and `llms.json`, plus `llms-full.txt` storage/generation.
- Released `0.1.5` with `Просмотреть` toolbar links mapped to `/llms.txt`, `/llms-full.txt`, and `/llms.json`.

## Verification Evidence Read
- `.webtolk/artifacts/orchestration/stage-decision.md`
- `.webtolk/artifacts/orchestration/next-skill-handoff.md`
- `.webtolk/artifacts/release/release-notes.md`
- `.webtolk/artifacts/release/patch.md`
- `.webtolk/artifacts/evolve/evolution-report.md`
- `.webtolk/evolutions/cursor.json`
- `.webtolk/logs/task-log.md`
- `.webtolk/logs/agent-log.md`
- `.webtolk/logs/verification-log.md`
- `.webtolk/logs/tool-telemetry.ndjson`

## Current Stop Point
The latest development cycle is closed at `release / evolve` for `pkg_wtllms 0.1.5`.

There is no active implementation task and no pending patch recorded in `cursor.json`.

## Next Allowed Route
Use `intake-scope` for any new feature or production migration task.

Known candidate next items from the handoff/evolution artifacts:
- add Russian language files;
- add request statistics;
- add richer generated-file preview/read-only output;
- prepare migration/removal for production sites that still have the old `plg_system_mdsitealternateversion`.

## Tool Policy Result
PhpStorm MCP was checked and used for project file discovery. Shell was used as fallback for reading non-code `.webtolk` markdown/yaml/json artifacts and shared Joomla/PHP knowledge files, because the exposed PhpStorm MCP tools do not provide arbitrary document reads. This fallback is recorded in `.webtolk/logs/tool-telemetry.ndjson`.

## Residual Risks
- No runtime/browser verification was rerun during this read-only recovery pass.
- Current status is based on persisted `.webtolk` artifacts, logs, package hashes, and prior verification records.
