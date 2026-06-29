# Status Recovery - 2026-06-23

## Update
- Audit point 5 is now closed after package rebuild, browser install, and runtime smoke on `joomla.local`.
- Latest recorded patch/evolution id is `pkg-wtllms-audit-point-5-remove-force-update-2026-06-23`.
- Latest verified package remains `.packages/pkg_wtllms_0.1.25.zip`, now with SHA256 `702B872237968C42F4B2BABF941D9B1201BA8B9A6D58E8A1C6569D40200B7661`.
- Next recorded likely task is audit point 6: malformed JSON in `JsonControllerTrait::getJsonInput()` currently degrades to an empty request instead of returning HTTP 400.

## Question
Recover the current `.webtolk` development-flow state, load Joomla platform knowledge, and explain where the project stopped.

## Loaded Flow Sources
- `E:/.agents/AGENTS.md`
- `.webtolk/config/config.yaml`
- `.webtolk/rules/axioms.md`
- `.webtolk/rules/base.md`
- `.webtolk/context/project-context.yaml`
- `.webtolk/evolutions/cursor.json`
- `.webtolk/skills/flow-orchestrator/README.md`
- `.webtolk/skills/flow-orchestrator/contract.yaml`
- `.webtolk/config/mcp-registry.global.yaml`
- `.webtolk/config/mcp-registry.project.yaml`

## Loaded Joomla Platform Knowledge
- `E:/.agents/platforms/joomla/platform.json`
- `E:/.agents/docs/joomla-toolkit/README.md`
- `E:/.agents/docs/joomla-toolkit/joomla-architecture-rules.md`
- `E:/.agents/docs/joomla-toolkit/joomla-extension-structures.md`

## Current State
- Active project flow root is `.webtolk`.
- Project is a Joomla package `pkg_wtllms` with administrator component `com_wtllms`, system plugin `plg_system_wtmdsitealternateversion`, and webservices plugin `plg_webservices_wtllms`.
- Latest recorded patch/evolution id is `pkg-wtllms-audit-point-4-rest-admin-acl-2026-06-23`.
- `pending_patches` is empty in `.webtolk/evolutions/cursor.json`.
- Latest verified package is `.packages/pkg_wtllms_0.1.25.zip`.
- Verified SHA256 is `CB83C893C0C62219ED6CB3ED7CF13D6848DBC9DAA1A8DF4771FDB3D887044A5B`.
- Package verification timestamp in project context is `2026-06-23T10:40:00+04:00`.

## What Was Completed
- `0.1.25` clarified the Profile `audience` help text.
- Raw `llms.json` override controls were moved from Profile into a separate `Import` administrator view nested under `llms.json`.
- The public AI-agent schema now documents `import_fields`.
- The repository payload was migrated to the package-root layout; technical folders remain excluded from the final ZIP.
- Profile fieldsets now render as Joomla core Bootstrap tabs.
- Audit point 2 is closed: PHP 8.3-only typed class constants were removed from the active payload, and PHP 8.1 lint passed for all 62 active payload PHP files.
- Audit point 3 is closed: obsolete manual `llms.json` fields and legacy builder path were removed from the active package.
- Audit point 4 is closed: REST endpoints and administrator generation now enforce Joomla ACL, including custom permission `wtllms.generate`.
- Browser installer, installed metadata, Profile/Import views, public schema, and REST ACL smoke were verified on `joomla.local`.

## Current Stage Decision
The last implementation cycle is closed through `release / session-handoff`. No active implementation patch is pending.

## Handoff
Start fresh `intake-scope` plus `investigation` for the next requested change. The next recorded likely task is audit point 5 from `.webtolk/wtllms_component_review_for_agent.md`: restrict or remove public `force_update=1` behavior in the Markdown alternate system plugin.

## Tool Policy
- Serena was activated before project work.
- Joomla/platform knowledge was loaded before conclusions.
- PhpStorm MCP was used as the primary file-reading tool for project artifacts and documentation inside the repository.
- Shell was used only as controlled fallback for shared local Joomla knowledge outside the project root, current timestamp, and package hash verification.

## Risks
- No fresh browser/runtime verification was rerun during this recovery pass; the stop point is reconstructed from the latest verified 2026-06-23 artifacts.
- `scripts/build-package.ps1` remains a known tooling gap from earlier runs; direct shared packager CLI was the reliable path for recent package builds.
