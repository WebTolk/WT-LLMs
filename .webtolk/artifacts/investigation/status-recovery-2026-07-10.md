# Status Recovery - 2026-07-10

## Scope

Reload project-local `.webtolk` development flow, load Joomla platform knowledge from `E:/.agents`, reconcile the latest release/package state, and record the current resume point.

## Flow Inputs Loaded

- `.webtolk/config/config.yaml`
- `.webtolk/rules/axioms.md`
- `.webtolk/rules/base.md`
- `.webtolk/context/project-context.yaml`
- `.webtolk/skills/flow-orchestrator/README.md`
- `.webtolk/skills/flow-orchestrator/contract.yaml`
- `.webtolk/skills/artifact-policy/README.md`
- `.webtolk/skills/artifact-policy/contract.yaml`

## Joomla Platform Knowledge Loaded

- `E:/.agents/platforms/joomla/platform.json`
- `E:/.agents/docs/joomla-toolkit/README.md`
- `E:/.agents/docs/joomla-toolkit/joomla-architecture-rules.md`
- `E:/.agents/docs/joomla-toolkit/joomla-extension-structures.md`
- `E:/.agents/docs/joomla-toolkit/joomla6-rest-api-core-full.md`

## Current Git State

- Branch: `main`
- HEAD: `d3b7e41 update server urls`
- Remote tracking: `origin/main` at the same commit in the current checkout
- Working tree: clean at the time of recovery
- Previous public-release publication commit: `9005903 Publish WT LLMs 1.0.0 metadata`

## Current Package State

- Current local package: `.packages/pkg_wtllms_1.0.0.zip`
- Current local package SHA256: `8049164596F7BAF9B0FD69F6795FC99CBA4D7AAB23E421850BB1E0AF53551A9C`
- Current local package size: `110275` bytes
- Current package last write time: `2026-07-09T22:58:20+04:00`
- Packaged `pkg_wtllms.xml` contains the non-debug update server URL `https://web-tolk.ru/component/swjprojects/jupdate?element=wtllms` and changelog URL `https://web-tolk.ru/jchangelog?element=wtllms`.

## Reconciled Difference From Earlier Artifacts

Earlier `2026-07-09T17:58:00+04:00` flow artifacts recorded package SHA256 `D029F6C29B7AF6C23B101557A2A0EFCDF3AE98DA02BB72B6C913A9C305B9F184` with `debug=1` SW JProjects feed URLs.

The later committed change `d3b7e41 update server urls` removed `debug=1` from `pkg_wtllms.xml`. The current local ZIP is therefore a newer local package rebuild with SHA256 `8049164596F7BAF9B0FD69F6795FC99CBA4D7AAB23E421850BB1E0AF53551A9C`.

Historical `D029...` release notes remain useful as the publication-metadata closure evidence, but the active local package hash for future delivery or stand checks is `804916...`.

## Current Status

- `.webtolk` remains the active project-local development-flow root.
- Public `1.0.0` source and flow work is already committed and pushed through `d3b7e41`.
- No source implementation work is currently open.
- Whole-page vs component-only Markdown extraction is already controlled by the system plugin extraction parameter.
- The latest stable local archive still lacks fresh Joomla install/update and browser/runtime smoke for this exact `804916...` hash.

## Resume Point

Start a new owner request from `intake-scope`.

If the next task is release assurance, begin by installing/updating `.packages/pkg_wtllms_1.0.0.zip` SHA256 `8049164596F7BAF9B0FD69F6795FC99CBA4D7AAB23E421850BB1E0AF53551A9C` on a Joomla stand, then verify package metadata, update server/changelog behavior, administrator UI, generation, REST schema, and frontend AI files.

If the next task revisits SW JProjects, reopen project `118` and version `586` first and verify whether the non-debug public feed URLs are live before changing the manifest again.

## Tool Policy

Shell was used as fallback for non-code artifact reads, package hash/archive inspection, git status/log, and flow artifact updates after the required flow and Joomla platform context were loaded. No code files were changed in this recovery slice.
