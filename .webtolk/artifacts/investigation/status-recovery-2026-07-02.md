# Status Recovery - 2026-07-02

## Scope

Reload the project-local `.webtolk` development flow, reconnect Joomla platform knowledge, verify the current repository/package/artifact state, and report what has already been done.

## Loaded Flow Sources

- `.webtolk/AGENTS.md`
- `.webtolk/config/config.yaml`
- `.webtolk/rules/axioms.md`
- `.webtolk/rules/base.md`
- `.webtolk/context/project-context.yaml`
- `.webtolk/skills/flow-orchestrator/contract.yaml`
- `.webtolk/skills/artifact-policy/contract.yaml`
- `.webtolk/artifacts/artifact-index.md`
- `.webtolk/artifacts/orchestration/stage-decision.md`
- `.webtolk/artifacts/orchestration/next-skill-handoff.md`
- `.webtolk/artifacts/orchestration/todo.md`
- `.webtolk/evolutions/cursor.json`

## Platform Knowledge Loaded

- `D:/.agents/platforms/joomla/platform.json`
- `D:/.agents/docs/joomla-toolkit/README.md`
- `D:/.agents/docs/joomla-toolkit/joomla-architecture-rules.md`
- `D:/.agents/docs/joomla-toolkit/joomla-extension-structures.md`
- `D:/.agents/docs/joomla-toolkit/joomla6-rest-api-core-full.md`

The shared platform contract still contains historical `E:` paths, but current project and session instructions route local knowledge through `D:/.agents/...`; this recovery used the `D:` paths.

## Current Repository State

- Branch: `main`.
- Head: `e6b5412 Release 1.0.0-beta1`.
- Remote: `origin/main`.
- Git status before recovery artifact writes: clean against `origin/main`.
- Git status after this recovery pass: dirty only because required `.webtolk` recovery artifacts/logs were updated.
- Active baseline: `pkg_wtllms 1.0.0-beta1`.
- Local package: `.packages/pkg_wtllms_1.0.0-beta1.zip`.
- Package SHA256: `870ADEDE51A0699F8A1A5FA10058AC851D326F85E3FB3F6EB215EC1B092A1DA3`.
- Package size: `117454` bytes.
- Package timestamp: `2026-07-01 18:31:58 +04:00`.

## Version Alignment

The following active metadata is aligned on `1.0.0-beta1`:

- `pkg_wtllms.xml`
- `com_wtllms/wtllms.xml`
- `plg_system_wtmdsitealternateversion/wtmdsitealternateversion.xml`
- `plg_webservices_wtllms/wtllms.xml`
- `.webtolk/build/package.config.json`
- `.webtolk/build/component.config.json`
- `.webtolk/build/plugin.config.json`

## Completed Work Recorded In Flow

- The package-root Joomla extension layout is the active repository layout.
- WT LLMs REST generation route `POST /document/generate` and obsolete `DocumentController::generate()` entrypoints were removed.
- Runtime generation is intentionally centralized in administrator dashboard `main.generate`.
- REST API controllers were consolidated to one route-bound `WtllmsController`.
- Public schema route remains `GET /api/index.php/v1/wtllms/llms.json/schema`.
- Protected REST endpoints are expected to require authentication and return Joomla API auth denial instead of the earlier empty 500.
- Profile/import/document/intents/pages REST surfaces and dashboard generation were verified in the previous cycles.
- Remote `demo-j5.web-tolk.ru` was filled and generated through WT LLMs REST/admin flow on 2026-07-01.
- Version metadata was bumped and packaged as `1.0.0-beta1`; archive/PHP/XML checks passed before the commit.

## Open Backlog

Only one active TODO remains in `.webtolk/artifacts/orchestration/todo.md`:

- P1: reduce duplication between `JsonBuilderService` and `TxtBuilderService` without changing generated `llms.txt` / `llms.json` output contracts.

## Verification Performed In This Recovery

- Serena project was active for `WT-LLMs`; onboarding was started because no Serena onboarding memory existed yet.
- Serena pattern search found the current core code anchors:
  - `com_wtllms/admin/src/Controller/MainController.php`
  - `com_wtllms/api/src/Controller/WtllmsController.php`
  - `com_wtllms/admin/src/Service/JsonBuilderService.php`
  - `com_wtllms/admin/src/Service/TxtBuilderService.php`
  - `plg_system_wtmdsitealternateversion/src/Extension/WtMdSiteAlternateVersion.php`
- Local `.webtolk` artifacts and Joomla platform docs were reloaded.
- Git branch/status/head were checked.
- Local package SHA256 was recalculated and matches project context/cursor evidence.
- Manifest/build version alignment was checked.

## Not Performed

- No source code changes.
- No package rebuild.
- No Joomla install/update.
- No browser runtime smoke.
- No database or remote stand changes.
- Git working tree is no longer clean after this pass because the required `.webtolk` recovery artifacts were written.

## Next Skill

Use `intake-scope` for a new owner request, or `implementation` for the remaining P1 builder-service duplication cleanup after restating the allowed change surface and expected parity checks.

## Refresh - 2026-07-02T18:38:03+04:00

This refresh supersedes the earlier same-day clean beta1 snapshot as the current local state.

### Scope

Reload the project-local `.webtolk` flow on the current dirty checkout, reconnect Joomla platform knowledge, verify package evidence, and report what has already been done. No source implementation, package rebuild, Joomla install, browser runtime smoke, database change, or remote stand change was performed in this refresh.

### Flow Sources Reloaded

- `.webtolk/AGENTS.md`
- `.webtolk/config/config.yaml`
- `.webtolk/rules/axioms.md`
- `.webtolk/rules/base.md`
- `.webtolk/context/project-context.yaml`
- `.webtolk/skills/flow-orchestrator/contract.yaml`
- `.webtolk/skills/artifact-policy/contract.yaml`
- `.webtolk/artifacts/artifact-index.md`
- `.webtolk/artifacts/orchestration/stage-decision.md`
- `.webtolk/artifacts/orchestration/next-skill-handoff.md`
- `.webtolk/artifacts/orchestration/todo.md`
- `.webtolk/evolutions/cursor.json`

### Platform Knowledge Reloaded

- `D:/.agents/platforms/joomla/platform.json`
- `D:/.agents/docs/joomla-toolkit/README.md`
- `D:/.agents/docs/joomla-toolkit/joomla-architecture-rules.md`
- `D:/.agents/docs/joomla-toolkit/joomla-extension-structures.md`
- `D:/.agents/docs/joomla-toolkit/joomla6-rest-api-core-full.md`

The shared platform contract still contains historical `E:` paths, but this project context and current session route local Joomla knowledge through `D:/.agents/...`.

### Current Repository State

- Branch: `main`.
- Head: `e6b5412 Release 1.0.0-beta1`.
- Remote: `origin/main`.
- Git status at refresh start: dirty; local uncommitted work already included beta2 code, build metadata, package-flow artifacts, and this untracked recovery artifact.
- Current local baseline recorded by project context/cursor/artifact index: `pkg_wtllms 1.0.0-beta2`.
- Local package: `.packages/pkg_wtllms_1.0.0-beta2.zip`.
- Package SHA256: `D414E173CFB9449441D590C4BC9ACD11689D5BFB95AC843F1F4819C7848AABAF`.

### Completed Work Recorded In Flow

- `1.0.0-beta1` version metadata was built and verified as `.packages/pkg_wtllms_1.0.0-beta1.zip`.
- `1.0.0-beta2` added `rel="llms-txt"` head discovery from the system plugin and was verified on `joomla.local`.
- `1.0.0-beta2` then added an optional default-off visible `.wt-llms-page-links` block with canonical page, `llms.txt`, `llms-full.txt`, and `llms.json` links, including plugin parameters, EN/RU language constants, package rebuild, local install, top/bottom output verification, and restored plugin params/disabled state.
- Active generation remains centralized in administrator dashboard `main.generate`.
- Public schema route remains `GET /api/index.php/v1/wtllms/llms.json/schema`.

### Open Backlog

- P1 remains open: reduce duplication between `JsonBuilderService` and `TxtBuilderService` without changing generated `llms.txt` / `llms.json` output contracts.

### Verification Performed In This Refresh

- Serena project `WT-LLMs` was active and onboarding had already been performed.
- Project-local `.webtolk` config, rules, context, orchestration artifacts, logs policy, and cursor were reloaded.
- Required Joomla platform contract and toolkit knowledge were reloaded from `D:/.agents/...`.
- Git branch/head/status were checked.
- Local beta2 package SHA256 was recalculated and matches project context/cursor evidence.

### Not Performed

- No source code changes beyond required status artifact/log writes.
- No package rebuild.
- No Joomla install/update.
- No browser runtime smoke.
- No database or remote stand changes.

### Next Skill

Use `intake-scope` for a new owner request. Use `implementation` for the remaining P1 builder-service duplication cleanup only after defining the allowed change surface and parity checks for `llms.txt`, `llms-full.txt`, and `llms.json`.
