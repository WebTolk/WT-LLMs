# Status Recovery - 2026-07-01

## Timestamp
2026-07-01T14:36:59+04:00

## Task
Reload the project-local `.webtolk` development flow after cloning the repository on another machine, reconnect Joomla platform knowledge from the local `D:/.agents` layer, normalize current-machine paths in operational artifacts, and summarize the current stop point.

## Loaded Flow Sources
- `.webtolk/AGENTS.md`
- `.webtolk/config/config.yaml`
- `.webtolk/rules/axioms.md`
- `.webtolk/rules/base.md`
- `.webtolk/context/project-context.yaml`
- `.webtolk/skills/flow-orchestrator/contract.yaml`
- `.webtolk/skills/artifact-policy/contract.yaml`

## Loaded Joomla Platform Knowledge
- `D:/.agents/platforms/joomla/platform.json`
- `D:/.agents/docs/joomla-toolkit/README.md`
- `D:/.agents/docs/joomla-toolkit/joomla-architecture-rules.md`
- `D:/.agents/docs/joomla-toolkit/joomla-extension-structures.md`
- `D:/.agents/docs/joomla-toolkit/joomla6-rest-api-core-full.md`

## Current Local Environment
- Repository root: `D:/Dev/WT-LLMs`.
- Active branch: `main`, aligned with `origin/main` at `d7e58da Harden Joomla admin code style`.
- Working tree before artifact refresh: clean.
- Operational Joomla fallback stand exists: `D:/OSPanel/home/joomla.local/public`.
- Local `.packages` directory is absent after clone; package ZIP and SHA records in existing artifacts are historical verification evidence until a local rebuild is run.
- Version-bearing manifests are aligned on `0.1.30`.

## Current Stop Point
The latest closed baseline recorded in `.webtolk/evolutions/cursor.json` is `pkg_wtllms 0.1.30` with cursor id `pkg-wtllms-0.1.30-joomla-standards-security-hardening-2026-06-29`.

Recorded verified package evidence:

- package: `.packages/pkg_wtllms_0.1.30.zip`
- SHA256: `46D60AAEF31ADF628C41BA9A137BFCFC6CD4E9E9865467F4EB0EA9E25EE9E4C6`
- verified at: `2026-06-29T21:31:00+04:00`
- cursor pending patches: none

## What Is Already Done
- `0.1.30` Joomla standards/security hardening is recorded complete: no confirmed exploitable vulnerability was found; redundant deprecated `behavior.formvalidator` template loads were removed where views already load `form.validate`; Intents/Pages toolbar actions became permission-aware; minor style issues were normalized.
- REST auth route defaults were fixed: protected WT LLMs REST routes use `public => false`, the public `GET /api/index.php/v1/wtllms/llms.json/schema` route uses `public => true`, removed `/schema` returns `404`, and unauthenticated protected `/profile` returns `401`.
- P2 API administrator model bridge cleanup is complete: REST controllers now resolve administrator models directly and the obsolete `com_wtllms/api/src/Model` layer is removed, with installer cleanup recorded.
- P3 toolbar-generate language cleanup is complete: orphaned `COM_WTLLMS_TOOLBAR_GENERATE` constants were removed while `COM_WTLLMS_TOOLBAR_PREVIEW` remains.
- The main dashboard `view=main` is the visible generation entrypoint; edit toolbars no longer expose `document.generate`.
- The P1 generation-entrypoint cleanup is complete as of 2026-07-01: administrator `DocumentController::generate()`, API `DocumentController::generate()`, and REST `POST v1/wtllms/document/generate` are removed; only dashboard `main.generate` remains active.
- `/llms-full.txt` remains an intentional technical stub.

## Open Follow-Up
Active P1 backlog remains:

- reduce duplication between `JsonBuilderService` and `TxtBuilderService` without changing generated output contracts.

## Required Artifact Check
Required stage artifacts exist for all configured flow stages. This recovery updated the operational project context and logs, added `.webtolk/artifacts/artifact-index.md`, and added this status-recovery artifact for the current machine.

## Tool Policy Result
Serena was activated first for project-aware search. Shell was used as controlled fallback for reading `.webtolk` artifacts, local Joomla platform documentation, git/package state, and exact path checks. The fallback is recorded in the logs because no PhpStorm MCP file-read tools were exposed in this session.
