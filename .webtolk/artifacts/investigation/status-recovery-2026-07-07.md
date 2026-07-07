# Status Recovery - 2026-07-07

## Scope

Reload the project-local `.webtolk` development flow from the current `E:` checkout, reload Joomla platform knowledge from `E:/.agents`, verify the real repository/package/runtime stop point after the 2026-07-06 selector-refinement cycle, and resync required recovery/orchestration artifacts without changing source code or stand runtime.

## Loaded Flow Sources

- `E:/.agents/AGENTS.md`
- `.webtolk/config/config.yaml`
- `.webtolk/rules/axioms.md`
- `.webtolk/rules/base.md`
- `.webtolk/context/project-context.yaml`
- `.webtolk/skills/flow-orchestrator/README.md`
- `.webtolk/skills/flow-orchestrator/contract.yaml`
- `.webtolk/skills/artifact-policy/contract.yaml`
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

## Flow-Orchestrator Result

- Current stage inferred from the actual state: `orchestration / status-recovery`, with the latest business issue already closed at `assurance` on `2026-07-06`.
- Required orchestration artifacts are present: `artifact-index`, `stage-decision`, `next-skill-handoff`, and `todo`.
- Required stage artifacts across intake, investigation, domain, architecture, implementation, assurance, release, and evolve are present.
- Practical next skills from this stop point:
  - `release-delivery` if the owner wants the selector-refinement continuation formalized as a fresh deliverable beyond the current local beta3 continuation;
  - `implementation` only for the remaining builder-service duplication cleanup;
  - otherwise `intake-scope` for a new request.

## Current Repository State

- Checkout root: `E:/dev/md-site-alternate-version-joomla-plugin`.
- Branch: `main...origin/main`.
- Head: `4f9f17b Release pkg_wtllms 1.0.0-beta3 head-only LLM discovery`.
- Git state at this recovery point: dirty working tree.
- Dirty tracked flow/code files already present before this recovery write:
  - July 6 selector-refinement source changes in `plg_system_wtmdsitealternateversion/*`;
  - multiple `.webtolk` artifacts/logs already updated for the July 6 cycle.
- Untracked local evidence/helpers already present:
  - `.webtolk/artifacts/investigation/markdown-selector-cleanup-design-2026-07-06.md`;
  - screenshot/temporary evidence files such as `demo-j5-*.png` and `tmp-*.md`;
  - helper scratch file `__tmp_check_urls.py`.

## Package State

- Latest released-and-verified package line remains `1.0.0-beta3`.
- Last fully release-verified package:
  - path: `.packages/pkg_wtllms_1.0.0-beta3.zip`
  - SHA256: `39D14352714A109933B0BB203140989650C35CEE965A8153A736B4974DBAEE97`
  - verified at: `2026-07-04T14:55:00+04:00`
- Latest local rebuilt package on the current dirty checkout:
  - path: `.packages/pkg_wtllms_1.0.0-beta3.zip`
  - SHA256: `FC8FB2E2D23958045D7B6730BC3F51B24D0A141E8CA85021CD3E1AD463529092`
  - size: `107858` bytes
  - last write time: `2026-07-06T13:36:58+04:00`
- This latest local package belongs to the selector-refinement continuation and does not have a version bump beyond `1.0.0-beta3`.

## Real Stop Point

- The owner-reported `demo-j5` JoomShopping product-page Markdown mismatch is already closed for the tested live case.
- What was done before this recovery:
  - investigated the real runtime loss on `demo-j5` and traced it to Markdown cleanup removing the useful `form.jshop` subtree;
  - implemented the local selector-refinement continuation with `preserve_selectors`, protected-node cleanup precedence, and removal of blanket form stripping;
  - rebuilt the local beta3 package with SHA256 `FC8FB2E2D23958045D7B6730BC3F51B24D0A141E8CA85021CD3E1AD463529092`;
  - later confirmed on the live stand that the plugin form exposes `preserve_selectors`, saved `preserve_selectors=form.jshop`, removed raw `form` from `strip_selectors`, and verified that `test-product-1.md` now contains the price, cart CTA, size/options, characteristics, description, breadcrumbs, and JSON-LD.
- The selector-refinement P1 is therefore closed for the reported `demo-j5` issue.
- `.webtolk/evolutions/cursor.json` had not yet been synchronized to this latest July 6 continuation before the current recovery refresh.
- The only remaining open backlog item is the older builder-service duplication cleanup between `JsonBuilderService` and `TxtBuilderService`.

## Tool Policy Result

- Serena was used first for project activation/instructions.
- Shared Joomla platform knowledge was loaded from `E:/.agents` before status reporting.
- PhpStorm MCP was used for project-file reads and artifact synchronization in this recovery refresh.
- Shell remained a controlled fallback only for exact timestamp, git, and package/hash evidence.

## Not Performed In This Recovery

- No source code change.
- No package rebuild.
- No Joomla install/update.
- No fresh browser/runtime smoke beyond the already recorded July 6 evidence.
- No database mutation.

## Next Skill

Use `release-delivery` if the owner wants the selector-refinement continuation turned into a formal deliverable/release slice. Use `implementation` only for the remaining builder-service duplication cleanup. Otherwise treat the repo as ready for a fresh `intake-scope`.