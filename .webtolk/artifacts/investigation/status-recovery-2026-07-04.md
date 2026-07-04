# Status Recovery - 2026-07-04

## 2026-07-04T14:55:00+04:00 - Superseded by beta3 continuation

This recovery artifact captured the clean `1.0.0-beta2` stop point before the owner-reported `demo-j5` defect was fixed. The current continuation supersedes that baseline with `1.0.0-beta3`: visible `.wt-llms-page-links` body output was removed, head-only LLM discovery was deployed, `.packages/pkg_wtllms_1.0.0-beta3.zip` was built with SHA256 `39D14352714A109933B0BB203140989650C35CEE965A8153A736B4974DBAEE97`, and `https://demo-j5.web-tolk.ru/` passed browser DOM, REST, root AI-file, and Markdown alternate verification.

## Scope

Reload the project-local `.webtolk` development flow from the current `E:` checkout, load Joomla platform knowledge from the shared local `E:/.agents` layer, verify current repository/package/artifact state, and report what has already been done.

## Loaded Flow Sources

- `E:/.agents/AGENTS.md`
- `.webtolk/config/config.yaml`
- `.webtolk/rules/axioms.md`
- `.webtolk/rules/base.md`
- `.webtolk/context/project-context.yaml`
- `.webtolk/skills/flow-orchestrator/README.md`
- `.webtolk/skills/flow-orchestrator/contract.yaml`
- `.webtolk/artifacts/artifact-index.md`
- `.webtolk/artifacts/orchestration/stage-decision.md`
- `.webtolk/artifacts/orchestration/next-skill-handoff.md`
- `.webtolk/artifacts/orchestration/todo.md`
- `.webtolk/evolutions/cursor.json`
- `.webtolk/logs/task-log.md`
- `.webtolk/logs/agent-log.md`
- `.webtolk/logs/verification-log.md`

## Platform Knowledge Loaded

- `E:/.agents/platforms/joomla/platform.json`
- `E:/.agents/docs/joomla-toolkit/README.md`
- `E:/.agents/docs/joomla-toolkit/joomla-architecture-rules.md`
- `E:/.agents/docs/joomla-toolkit/joomla-extension-structures.md`
- `E:/.agents/docs/joomla-toolkit/joomla6-rest-api-core-full.md`

This session used the current project instruction: shared skills, platform contracts, and local documentation are loaded from `E:/.agents`.

## Current Repository State

- Checkout root: `E:/dev/md-site-alternate-version-joomla-plugin`.
- Branch: `main`.
- Head: `77e6ff7 plg_system_wtmdsitealternateversion 1.0.0-beta2 - Improve LLM discovery metadata`.
- Git status before this recovery artifact update: clean.
- Active version metadata: `1.0.0-beta2`.
- Active metadata files aligned on `1.0.0-beta2`:
  - `pkg_wtllms.xml`
  - `com_wtllms/wtllms.xml`
  - `plg_system_wtmdsitealternateversion/wtmdsitealternateversion.xml`
  - `plg_webservices_wtllms/wtllms.xml`
  - `.webtolk/build/package.config.json`
  - `.webtolk/build/component.config.json`
  - `.webtolk/build/plugin.config.json`

## Package State

- The current checkout contains historical `.packages/pkg_wtllms_0.1.x.zip` archives up to `0.1.30`.
- `.packages/pkg_wtllms_1.0.0-beta2.zip` has now been rebuilt locally through Phing.
- Current local package SHA256: `05A421B5765B60E945F9EFE3284D780FF732EEBF74F8B02CE68A13B5623377C9`.
- Current local package size: `106931` bytes.
- Earlier `.webtolk` evidence records a previously built and stand-verified `1.0.0-beta2` package with SHA256 `D414E173CFB9449441D590C4BC9ACD11689D5BFB95AC843F1F4819C7848AABAF`.
- The first local rebuild on this machine included root `*.tmp` files and `admin-dashboard.yml`; `.webtolk/build/package.config.json` was updated to exclude those local scratch/helper files, then the package was rebuilt and archive guards passed.

## Completed Work Recorded In Flow

- `pkg_wtllms` evolved from the original Markdown alternate plugin repository into the WT LLMs package with component, system plugin, and webservices plugin.
- REST generation entrypoints were removed from the public/private API surface; active generation is centralized in administrator dashboard `main.generate`.
- REST API controllers were consolidated to the single route-bound `WtllmsController`.
- Public schema remains `GET /api/index.php/v1/wtllms/llms.json/schema`.
- Protected REST endpoints were fixed to return Joomla API authentication denial instead of the earlier empty HTTP 500.
- `1.0.0-beta2` added LLM discovery metadata in the system plugin:
  - `rel="llms-txt"` head discovery for `/llms.txt`;
  - optional default-off visible page links block for canonical page, `llms.txt`, `llms-full.txt`, and `llms.json`;
  - `/llms.json` head discovery link;
  - detailed system-plugin parameter descriptions;
  - Markdown breadcrumbs from Joomla Pathway data.
- The latest source-level changes are committed on `main`.

## Open Backlog

Only one active TODO remains in `.webtolk/artifacts/orchestration/todo.md`:

- P1: reduce duplication between `JsonBuilderService` and `TxtBuilderService` without changing generated `llms.txt` / `llms.json` output contracts.

## Verification Performed In This Recovery

- Serena initial instructions were loaded and the project was active.
- Project-local `.webtolk` flow config, rules, context, orchestration artifacts, logs, and cursor were reloaded.
- Joomla platform contract and required/conditional toolkit docs were loaded from `E:/.agents`.
- Git branch/status/head were checked.
- Version metadata alignment for package/component/plugins/build configs was checked.
- `.packages/pkg_wtllms_1.0.0-beta2.zip` absence was initially verified, then the package was rebuilt.
- Final archive guard confirmed required payload entries, no forbidden local metadata or root scratch files, and all manifest versions aligned on `1.0.0-beta2`.

## Not Performed

- No source code changes.
- Package rebuild was performed through Phing after the initial status recovery.
- No Joomla install/update.
- No browser runtime smoke.
- No database or remote stand changes.

## Next Skill

Use `intake-scope` for a new owner request. Use `implementation` for the open P1 builder-service duplication cleanup only after defining output parity checks. Use `release-delivery` plus Joomla install/runtime smoke if the owner wants this rebuilt package verified on the stand.
