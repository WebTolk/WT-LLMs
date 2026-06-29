# Base Rules

## Stage Gates

- `intake` requires brief and scope.
- `investigation` requires a stated question, known unknowns and impact surface.
- `architecture` requires decision log, implementation plan and platform-readiness when `platform.id` is set.
- `implementation` requires allowed change surface, tracked changed files and platform-readiness when `platform.id` is set.
- `assurance` requires findings, test plan, executed cases, residual risks and platform-readiness when `platform.id` is set.
- `release` requires release notes, migration notes, delivery summary and platform-readiness when `platform.id` is set.
- `evolve` requires patch and evolution report or an explicit no-update decision.

## Artifact Discipline

- one artifact per concern
- reuse templates without deleting sections
- record assumptions explicitly
- when a section is not applicable, mark it as `Not applicable` with reason
- if source file templates are used, record catalog id, template id and substitutions

## Logging Discipline

- update task, agent and verification logs after each substantive step
- include tool telemetry references when fallback occurs

## Safety Stop Discipline

- if work hits a serious operating-system permission problem or a condition that could require broad/destructive remediation on a test stand or host OS, stop instead of forcing a workaround
- describe the exact blocker, affected paths/commands, observed errors and potential destructive consequences
- wait for explicit user direction before changing ACLs, ownership, service state, cache directories beyond narrow task files, or deleting/reinstalling large unrelated surfaces
- narrow, user-authorized extension uninstall/install operations may continue only when the affected extension scope is clear and the command is a standard Joomla operation

## Joomla Stand Operation Preference

- for Joomla test stand work, prefer the normal administrator browser workflow first
- install, update and uninstall extensions through Joomla administrator UI when the browser path is available
- use CLI for stand-changing Joomla operations only when the browser workflow is blocked, explicitly requested or needed for read-only diagnostics, and record the fallback reason
- do not manually copy extension files into a stand as the primary installation path

## Joomla Knowledge Priority

- for Joomla API, extension architecture, platform behavior and deprecation checks, use the local shared knowledge base and local Joomla source tree first
- external documentation tools are allowed only as secondary confirmation when local knowledge is missing, ambiguous or demonstrably stale
- do not replace a local Joomla API with raw PHP or invented alternatives until the local Joomla Framework/CMS sources have been checked

## Release Versioning Discipline

- release names, package filenames, manifests, SQL update files and project release artifacts must follow semver-compatible V.R.M naming: `MAJOR.MINOR.PATCH`
- metadata-only rebuilds keep the same V.R.M version and must be recorded as rebuilds with date/hash evidence instead of inventing a new version suffix
- a version bump is required only when the release content changes beyond rebuild metadata; schema changes must keep SQL update filename, manifest version and package/build config version aligned
- do not create empty SQL migrations when there are no real database schema changes or intentional data-structure/data transformations
- before the first public release, development-only SQL update migrations may be consolidated into the install SQL and removed from the release payload; keep only migrations that are required for an already distributed public version line

## Next-Step Resolution

- if required artifact is missing, create it
- if current stage failed validation, stay in stage
- if platform knowledge is pending or blocked for an active platform, route to platform-readiness before architecture, implementation, assurance or release
- if risks remain unresolved, route to investigation or assurance
- if reusable learning exists, route to evolve before closing task
