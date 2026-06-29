# Flow Migration Audit: `.agents` -> `.webtolk`

- timestamp: 2026-06-15T15:45:00+04:00
- project: `E:/dev/md-site-alternate-version-joomla-plugin`
- old root: `.agents`
- backup root: `.agents.backup-20260615-151751`
- new root: `.webtolk`
- skeleton source: `E:/.agents/new-development-flow/.webtolk`
- re-audit status: Joomla/platform discipline restored and rechecked after initial audit.

## Scope

Audit whether the project-local development flow was migrated without losing historical artifacts, logs, context, package configuration, project settings, rules, axioms, and reusable flow contracts.

Global shared infrastructure under `E:/.agents` is intentionally out of scope for renaming and remains referenced as external tooling/documentation.

## File-Set Parity

`.agents` and `.agents.backup-20260615-151751` each contain 110 files with identical relative paths.

`.webtolk` contains all 110 historical relative paths plus this audit report, for 111 files total.

| group | count |
| --- | ---: |
| root files | 2 |
| historical artifacts | 18 |
| audit reports added after migration | 1 |
| build | 1 |
| config | 12 |
| context | 5 |
| evolutions | 3 |
| extensions | 10 |
| logs | 6 |
| patches | 1 |
| rules | 9 |
| skills | 21 |
| templates | 22 |

Live `.agents` is byte-identical to `.agents.backup-20260615-151751`: 110/110 files, no path diffs, no hash diffs.

`.webtolk` has every historical file from backup. The only relative file-set addition is `artifacts/investigation/flow-migration-audit-2026-06-15.md`.

## Historical Artifacts And Logs

Historical surfaces were preserved:

- `artifacts/**`: 18/18 files present in `.webtolk`; no path diffs.
- `logs/**`: 6/6 files present in `.webtolk`; no path diffs.
- `build/package.config.json`: present and preserved.
- `context/project-context.yaml`: present and normalized to `.webtolk`.
- `evolutions/cursor.json`: present and preserved.
- `patches/`, `extensions/`, `skills/`, `templates/`, `rules/`, `config/`: complete relative file set present.

Content comparison backup -> `.webtolk` for the 110 historical files:

- 72 files are byte-identical.
- 7 files differ only by expected root normalization from project-local `.agents` to `.webtolk`:
  - `artifacts/intake/brief.md`
  - `artifacts/intake/scope.md`
  - `artifacts/investigation/investigation-report.md`
  - `context/project-context.yaml`
  - `rules/toolchain/javascript.contract.yaml`
  - `rules/toolchain/php.contract.yaml`
  - `rules/toolchain/README.md`
- 31 files differ because `.webtolk` intentionally keeps the new skeleton contract or because migration/audit logs were appended.

## Skeleton Comparison

The source skeleton has 89 files. The new `.webtolk` has 111 files.

The 22 additional files in `.webtolk` are expected preserved project-local content plus this audit report:

- all 18 `artifacts/**` files;
- `artifacts/investigation/flow-migration-audit-2026-06-15.md`;
- `build/package.config.json`;
- `config/file-template-catalog.schema.json`;
- `templates/artifacts/platform-readiness.template.md`.

For the 89 files common with the skeleton, 6 differ:

- `context/project-context.yaml`: project-specific values filled.
- `rules/base.md`: Joomla/platform `platform-readiness` gate restored from the old project flow.
- `config/config.yaml`: top-level file-template and platform-readiness conditional requirements restored from the old project flow.
- `config/runtime.schema.json`: top-level `file_templates` requirement restored from the old project flow.
- `logs/task-log.md`: migration/audit entries appended.
- `logs/verification-log.md`: migration/audit verification entries appended.

All other common base `rules/`, `axioms`, `config` schemas, `skills/`, `templates/`, `extensions/`, `patches/`, `README.md`, and `AGENTS.md` files are byte-identical to the new skeleton.

## Context And Settings

`.webtolk/context/project-context.yaml` is filled with project-specific data:

- project name and summary;
- repository root;
- `primary_artifact_root: .webtolk`;
- Joomla plugin metadata;
- global Joomla platform/doc sources under `E:/.agents`;
- deployment/test stand data;
- package output settings;
- overlays for Joomla, PHP, domain, PhpStorm, Serena, Playwright, QA, and packager;
- verification constraints for `.md`, `?markdown=1`, and `Accept: text/markdown`;
- artifact locations under `.webtolk/artifacts`;
- file template selection policy and global template catalog source.

`.webtolk/build/package.config.json` is present and the root `phing.xml` resolves to it. The shared packager import remains `E:/.agents/tools/phing-packager/build.xml`.

## Rules, Axioms, And Contract Differences

New `.webtolk/rules/axioms.md` is byte-identical to old `.agents/rules/axioms.md`.

New `.webtolk/rules/base.md` started from the new skeleton, then the Joomla/platform discipline from the old project flow was restored as active policy.

Restored active rule:

- `platform-readiness` is required for platform-aware `architecture`, `implementation`, `assurance`, and `release` stages.

Restored active config:

- `artifacts.conditional_required.platform_knowledge` is present in `.webtolk/config/config.yaml`;
- top-level `file_templates` is present in `.webtolk/config/config.yaml`;
- `.webtolk/config/runtime.schema.json` again requires and permits `file_templates`.

Current active project settings:

- project-specific platform knowledge remains filled in `.webtolk/context/project-context.yaml`;
- `platform-readiness.md` exists under `.webtolk/artifacts/architecture/`;
- `file_templates` policy remains filled in both `.webtolk/config/config.yaml` and `.webtolk/context/project-context.yaml`;
- old config/rules remain recoverable in `.agents.backup-20260615-151751`.

Audit decision update: this was a policy delta, not file loss. The stricter Joomla/platform gate has now been deliberately restored in `.webtolk` without replacing the new skeleton wholesale.

## Link And Token Verification

PhpStorm MCP checks over active project files, excluding `.agents` and `.agents.backup-*`, found:

- no `agents_root`;
- no old `agents/build` or `./agents/build` paths;
- no malformed `..webtolk`;
- no nested `.webtolk/logs/logs`;
- no `primary_artifact_root: .agents`.

Remaining `.agents` references are expected:

- global shared paths like `E:/.agents/...`;
- migration-log text;
- explicit backup path `.agents.backup-20260615-151751`.

## Verification Commands

- live `.agents` vs backup: no path diffs, no hash diffs.
- backup vs `.webtolk`: one expected added audit report; no missing historical files; 72 exact hash matches; 7 normalized root-name matches; 31 skeleton/log diffs.
- skeleton vs `.webtolk`: 22 expected added files; 6 expected common-file diffs.
- packager bridge: `php E:\.agents\tools\phing-packager\phing-latest.phar -f phing.xml "1. Info"` resolved config to `.webtolk\build\package.config.json`.

## Conclusion

Historical artifacts, logs, build config, project context, cursor, patches, extensions, templates, skills, rules, and config files were all carried forward by file set. No historical file is missing from `.webtolk`.

The active `.webtolk` flow is based on the new skeleton with the project-required Joomla discipline restored: conditional `platform-readiness` gating and mandatory global file-template runtime config are active again.

Cleanup update: `.agents` and `.agents.backup-20260615-151751` were deleted after owner approval. PhpStorm verification shows `.webtolk` remains the only project-local development-flow root.
