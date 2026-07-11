# Task Log

## 2026-07-11T10:03:52+04:00

- Task: add Joomla 6 PHPDoc to active class members and determine whether Intent/Page controllers are necessary with REST considered.
- Result: 372 blocks added, zero missing on repeat audit, controllers retained, package updated, admin/REST assurance passed.
- Package SHA256: `B597EC096F2CA2D66529680E0E533FCAE2E411C5790229D8FD7570C00BEE644E`.

## 2026-07-11T09:44:46+04:00

- Task: make llms.txt preserve the Joomla administrator menu like Profile.
- Status: completed, packaged, updated, and browser-verified.
- Package SHA256: `57ECF5C14B411AEFE4DE0EF08E986FDB70365C5217A40717EDAB0333FAC6DEAA`.

## 2026-07-11T09:42:15+04:00

- Task: add explicit generated-prefix/manual-heading rules to the public llms.txt REST schema.
- Status: completed, packaged, installed, and live-verified.
- Package SHA256: `5FC56F1387C237D753A10BEEB63B1B0A37011158D564300010FD797F8C6C1D86`.

## 2026-07-11T09:31:53+04:00

- Task: correct demo-j5 generation UI/message/file status/schema, inventory the external site, populate WT LLMs through REST, and regenerate.
- Status: completed; package updated on stand and all requested runtime checks passed.
- Result: 9 intents, 32 canonical pages, valid public files, 32/32 canonical URLs HTTP 200.
- Package: `pkg_wtllms_1.0.0.zip`, SHA256 `29C374AA7FAF5B99EB82EBA88E5C70999101ED90E4EB0F9E0FFC3867D67196D2`.
- Residual: generated files surviving uninstall remains an explicit owner-policy decision.

## 2026-07-11T09:05:05+04:00

- Task: full demo-j5 package lifecycle, administrator CRUD, REST CRUD, generation, and Markdown assurance.
- Files: assurance artifacts, platform readiness, orchestration handoff, project context, and required logs.
- Tools: PhpStorm MCP, Serena policy check, Playwright MCP browser fallback, controlled shell fallback.
- Status: core test scope passed; release recommendation conditional with two medium and two low findings.
- Risks: generated files remain public after uninstall; dashboard file state is incorrect; postflight schema URL is stale.

## 2026-07-09T12:16:48+04:00 - Product-question closure by plugin-parameter clarification
- Agent/role: Codex orchestration.
- Task/scope: record the owner clarification that the remaining root/home Markdown scope choice is not an open product backlog item because it is already controlled by the plugin extraction parameter.
- Files changed/analyzed: .webtolk/artifacts/orchestration/{stage-decision.md,next-skill-handoff.md,todo.md}; .webtolk/artifacts/artifact-index.md; .webtolk/context/project-context.yaml; .webtolk/artifacts/investigation/status-recovery-2026-07-09.md; .webtolk/logs/*.
- Current status: completed for artifact clarification only.
- Verification: no code change is needed; active flow state no longer treats whole-page vs component-only extraction as an unresolved product question.
- Follow-up/residual risks: if route parity is revisited later, first inspect the saved plugin parameter before opening a code task.
## 2026-07-09T11:28:48+04:00 - Flow immersion and artifact reconciliation
- Agent/role: Codex orchestration/status-recovery.
- Task/scope: reload the project-local `.webtolk` flow, reload Joomla platform knowledge from `E:/.agents`, verify the real git/package stop point, reconcile stale commit references, and synchronize required artifacts/logs without touching source code or stand runtime.
- Files changed/analyzed: `.webtolk/artifacts/investigation/status-recovery-2026-07-09.md`; `.webtolk/artifacts/artifact-index.md`; `.webtolk/artifacts/orchestration/{stage-decision.md,next-skill-handoff.md}`; `.webtolk/artifacts/architecture/platform-readiness.md`; `.webtolk/context/project-context.yaml`; `.webtolk/evolutions/cursor.json`; `.webtolk/logs/*`.
- Current status: completed for recovery/artifact sync.
- Verification: `main` is clean at `6653ac8`, tracks `origin/main`, and is ahead/behind `0/0`; the latest local package remains beta4 with static/package-only proof; the only open item is the product-scope decision for `/` and `/joomshopping`.
- Follow-up/residual risks: no code, package, browser runtime, or database state changed in this pass; if the owner resumes demo-j5 Markdown parity, decide extraction scope before implementation.
## 2026-07-07T21:16:04+04:00 - End-of-day flow closure
- Agent/role: Codex orchestration/closure.
- Task/scope: persist the final stop point after the demo-j5 Markdown parity investigation and pushed commit so the next session can resume without reconstruction.
- Files changed/analyzed: `.webtolk/artifacts/orchestration/next-skill-handoff.md`; `.webtolk/artifacts/orchestration/todo.md`; `.webtolk/context/project-context.yaml`; `.webtolk/artifacts/artifact-index.md`; `.webtolk/evolutions/cursor.json`; `.webtolk/artifacts/orchestration/stage-decision.md`; `.webtolk/logs/*`.
- Current status: closure checkpoint complete.
- Verification: repository is clean at pushed commit `6653ac8`; current open item is only the product-scope decision for `/` and `/joomshopping` Markdown extraction.
- Follow-up/residual risks: no technical blocker is open; any continuation should begin with an owner decision on target Markdown scope for root/home routes.

## 2026-07-07T20:41:00+04:00 - zhenskaya-odezhda category-page verification
- Agent/role: Codex assurance.
- Task/scope: check `https://demo-j5.web-tolk.ru/joomshopping/zhenskaya-odezhda` and its Markdown alternate to answer whether nested categories and category products reach Markdown on an actual JoomShopping category page.
- Files changed/analyzed: `.webtolk/tmp/demo-j5-category-zhenskaya-odezhda.html`; `.webtolk/tmp/demo-j5-category-zhenskaya-odezhda.md.txt`; `.webtolk/artifacts/assurance/demo-j5-10-page-html-vs-md-2026-07-07.md`; `.webtolk/logs/*`.
- Current status: verification complete.
- Verification: nested subcategory `Аксессуары`, category products, prices, and `Купить` links are present in Markdown for this route.
- Follow-up/residual risks: root `/joomshopping` still differs because its missing content is separate module output.

## 2026-07-07T18:18:00+04:00 - JoomShopping category-root cause check on demo-j5
- Agent/role: Codex investigation.
- Task/scope: isolate whether the `/joomshopping` Markdown mismatch is caused by JoomShopping component loss or by surrounding page composition.
- Files changed/analyzed: `.webtolk/tmp/demo-j5-catalog-html.md`; `.webtolk/tmp/demo-j5-catalog-md.md`; `.webtolk/tmp/demo-j5-ext-offset360.json`; `plg_system_wtmdsitealternateversion/src/Extension/WtMdSiteAlternateVersion.php`; `.webtolk/artifacts/investigation/demo-j5-joomshopping-category-root-cause-2026-07-07.md`; `.webtolk/artifacts/orchestration/stage-decision.md`; `.webtolk/logs/*`.
- Current status: completed as a read-only root-cause pass.
- Verification: the Markdown page already contains the JoomShopping category-shell content; the missing cards/prices belong to separate modules outside the component buffer, mainly `WT Joomshopping Swiper.js carousel`.
- Follow-up/residual risks: whether Markdown should include those modules is now a product-scope decision, not just a technical bug diagnosis.

## 2026-07-07T18:05:00+04:00 - plugin-settings impact check for remaining demo-j5 Markdown gaps
- Agent/role: Codex investigation.
- Task/scope: verify whether the current Markdown system-plugin settings influence the two remaining external mismatches on `demo-j5`: homepage and JoomShopping category root.
- Files changed/analyzed: `.webtolk/tmp/*` external evidence snapshots; `plg_system_wtmdsitealternateversion/wtmdsitealternateversion.xml`; `plg_system_wtmdsitealternateversion/src/Extension/WtMdSiteAlternateVersion.php`; `.webtolk/artifacts/investigation/demo-j5-plugin-settings-impact-2026-07-07.md`; `.webtolk/artifacts/orchestration/stage-decision.md`; `.webtolk/logs/*`.
- Current status: completed as a read-only investigation.
- Verification: current settings do influence the issue; `extraction_method=component` and module-stripping selectors are both relevant, while `preserve_selectors=form.jshop` explains only the already fixed product-page case.
- Follow-up/residual risks: final proof of the exact winning config still needs a controlled runtime config experiment on the stand.

## 2026-07-07T17:31:45+04:00 - demo-j5 external 10-page HTML vs Markdown assurance
- Agent/role: Codex browser-assurance and flow synchronization.
- Task/scope: verify the owner-installed beta4 package on `demo-j5` from the outside by comparing `10` public HTML pages with their Markdown alternates, then persist the real runtime stop point in `.webtolk`.
- Files changed/analyzed: public `demo-j5` HTML/Markdown routes; local snapshot evidence in `.webtolk/tmp/`; `.webtolk/artifacts/assurance/*`; `.webtolk/artifacts/artifact-index.md`; `.webtolk/artifacts/orchestration/stage-decision.md`; `.webtolk/logs/*`.
- Current status: external assurance complete with two confirmed parity failures.
- Verification: articles, tested product pages, contacts, and WT Yandex map item pages preserved main content; homepage Markdown and JoomShopping category-root Markdown did not preserve full visible body content.
- Follow-up/residual risks: next real backlog is homepage/category-root Markdown parity investigation; shell/Python HTTPS probes to `demo-j5` reported TLS/certificate failures in this environment, so browser snapshots were the reliable evidence path.

Use `templates/logs/task-log.template.md` for each appended entry.

## 2026-07-07T15:38:16+04:00 - Beta4 release packaging and local assurance
- Agent/role: Codex release/static-assurance.
- Task/scope: turn the accumulated selector-refinement and builder-cleanup work into `pkg_wtllms 1.0.0-beta4`, clean the package payload, and synchronize release/evolve artifacts before git delivery.
- Files changed/analyzed: version-bearing package/component/plugin manifests; `.webtolk/build/*.json`; `.webtolk/context/project-context.yaml`; `.webtolk/evolutions/cursor.json`; release/assurance/evolve/orchestration artifacts; `.webtolk/logs/*`; `.packages/pkg_wtllms_1.0.0-beta4.zip`.
- Current status: local release packaging complete and ready for commit/push.
- Verification: Phing rebuilt beta4; final SHA256 is `B4BF089BF9B2FBA40034FE8F931CA0FA61984BB390F7C43684D512AE2E01A48D`; size is `106620`; archive scratch-file guard passed after exclude tightening; touched PHP lint, manifest XML parse, and `git diff --check` passed.
- Follow-up/residual risks: Joomla install/update and browser/runtime proof were not rerun for beta4; latest stand-verified package remains beta3.

## 2026-07-07T15:05:00+04:00 - Builder-service duplication cleanup
- Agent/role: Codex implementation/static-assurance.
- Task/scope: close the remaining P1 by extracting shared builder behavior from `JsonBuilderService` and `TxtBuilderService`, then run local verification.
- Files changed/analyzed: `com_wtllms/admin/src/Service/BuilderSupportService.php`; `com_wtllms/admin/src/Service/JsonBuilderService.php`; `com_wtllms/admin/src/Service/TxtBuilderService.php`; `.webtolk/artifacts/*`; `.webtolk/logs/*`.
- Current status: completed for source refactor and local assurance.
- Verification: `php -l` passed for all three service files; helper smoke passed for parsing/normalization behavior; `git diff --check` passed with only LF/CRLF warnings.
- Follow-up/residual risks: no package rebuild/install/runtime proof was run in this slice; next step is fresh intake or optional release-delivery if the owner wants package/runtime verification for the dirty checkout.

## 2026-07-07T14:23:58+04:00 - Recovery sync after verified July 6 continuation
- Agent/role: Codex orchestration/status-recovery.
- Task/scope: reload `.webtolk`, reload Joomla platform knowledge from `E:/.agents`, compare recovery/orchestration/context artifacts with the recorded July 6 live proof, and synchronize required flow artifacts without touching source code.
- Files changed/analyzed: `.webtolk/artifacts/artifact-index.md`; `.webtolk/artifacts/investigation/status-recovery-2026-07-07.md`; `.webtolk/artifacts/orchestration/{stage-decision.md,next-skill-handoff.md,todo.md}`; `.webtolk/artifacts/architecture/platform-readiness.md`; `.webtolk/artifacts/evolve/evolution-report.md`; `.webtolk/artifacts/implementation/change-summary.md`; `.webtolk/context/project-context.yaml`; `.webtolk/evolutions/cursor.json`; `.webtolk/logs/*`.
- Current status: completed for artifact synchronization.
- Verification: current head remains `4f9f17b`; working tree is dirty because the July 6 selector-refinement continuation already exists locally; local beta3 package SHA256 is `FC8FB2E2D23958045D7B6730BC3F51B24D0A141E8CA85021CD3E1AD463529092`; recorded browser proof confirms `preserve_selectors=form.jshop` restores the tested `demo-j5` product Markdown content.
- Follow-up/residual risks: no fresh browser/install/runtime mutation was run in this pass; the only active backlog item remains builder-service duplication cleanup.

## 2026-07-06T13:52:05+04:00 - Markdown cleanup selector refinement implementation
- Agent/role: Codex implementation/static-assurance.
- Task/scope: implement the designed selector-cleanup refinement for Markdown output, rebuild the package, and verify it as far as this environment allows.
- Files changed/analyzed: `plg_system_wtmdsitealternateversion/src/Extension/WtMdSiteAlternateVersion.php`; `plg_system_wtmdsitealternateversion/wtmdsitealternateversion.xml`; plugin EN/RU language files; `.packages/pkg_wtllms_1.0.0-beta3.zip`; `.webtolk/artifacts/*`; `.webtolk/logs/*`.
- Current status: implementation complete; local static assurance complete; remote deploy/runtime assurance blocked by stand reachability from this environment.
- Verification: PHP syntax passed; plugin manifest XML parse passed; Phing rebuilt `.packages/pkg_wtllms_1.0.0-beta3.zip` with SHA256 `FC8FB2E2D23958045D7B6730BC3F51B24D0A141E8CA85021CD3E1AD463529092`.
- Follow-up/residual risks: the live `demo-j5` proof that `test-product-1.md` now keeps product fields is still pending because MCP browser access to `/administrator/` timed out and shell HTTPS access failed with SSL/TLS errors.

## 2026-07-06T12:50:12+04:00 - demo-j5 Markdown cleanup selector investigation and design
- Agent/role: Codex investigation/architecture.
- Task/scope: inspect why `test-product-1.md` diverges from the HTML JoomShopping product page on `demo-j5`, verify live plugin settings through Joomla administrator, and design a safer selector-cleanup strategy without changing code.
- Files changed/analyzed: live `demo-j5` HTML/Markdown output; live Joomla administrator plugin params; `plg_system_wtmdsitealternateversion/src/Extension/WtMdSiteAlternateVersion.php`; `plg_system_wtmdsitealternateversion/wtmdsitealternateversion.xml`; `.webtolk/artifacts/investigation/markdown-selector-cleanup-design-2026-07-06.md`; `.webtolk/artifacts/domain/decision-log.md`; `.webtolk/artifacts/architecture/{architecture.md,implementation-plan.md}`; `.webtolk/artifacts/orchestration/*`; `.webtolk/logs/*`.
- Current status: completed as a read-only investigation/design pass.
- Verification: confirmed product content is rendered in `form.mb-4.row.g-0.jshop` on HTML, absent on `.md`, and removed by the current cleanup policy because forms are stripped implicitly and through saved raw `form` selectors.
- Follow-up/residual risks: no source or stand changes were made yet; implementation must verify both product-content preservation and precise noisy-form removal on `demo-j5`.

## 2026-07-05T09:22:48+04:00 - Flow recovery on clean beta3 checkout
- Agent/role: Codex orchestration/status-recovery.
- Task/scope: reload `.webtolk`, reload Joomla platform knowledge from `E:/.agents`, verify current git/package/artifact state, and record the real stop point.
- Files changed/analyzed: `.webtolk/context/project-context.yaml`, `.webtolk/artifacts/investigation/status-recovery-2026-07-05.md`, `.webtolk/artifacts/artifact-index.md`, `.webtolk/artifacts/orchestration/stage-decision.md`, `.webtolk/artifacts/orchestration/next-skill-handoff.md`, `.webtolk/artifacts/architecture/platform-readiness.md`, `.webtolk/logs/*`.
- Current status: completed for recovery/artifact refresh.
- Verification: `main` is clean at `4f9f17b`; local package `.packages/pkg_wtllms_1.0.0-beta3.zip` exists with SHA256 `39D14352714A109933B0BB203140989650C35CEE965A8153A736B4974DBAEE97`; required stage artifacts are present.
- Follow-up/residual risks: no fresh runtime/browser verification was run in this pass; open backlog remains P1 builder-service duplication cleanup.

## 2026-07-04T16:27:40+04:00 - Final beta3 package rebuild and artifact lock
- Agent/role: Codex release closure.
- Task/scope: fix all required `.webtolk` artifacts, rebuild package, then prepare git commit/push.
- Files changed/analyzed: `.webtolk` artifacts/context/cursor/logs, version-bearing manifests, system plugin payload, final `.packages/pkg_wtllms_1.0.0-beta3.zip`.
- Current status: final package rebuilt; release hash updated in flow artifacts.
- Verification: Phing build passed; final SHA256 `39D14352714A109933B0BB203140989650C35CEE965A8153A736B4974DBAEE97`; archive removed-token guard passed; cursor JSON remains valid.
- Follow-up/residual risks: remote runtime was verified earlier on `demo-j5` for the same beta3 source payload; no additional remote reinstall was run after this local ZIP timestamp/hash refresh.

## 2026-07-04T14:55:00+04:00 - demo-j5 head-only LLM discovery fix
- Agent/role: Codex implementation, release, and assurance.
- Task/scope: remove visible `.wt-llms-page-links` body output and keep LLM discovery links only in the HTML head for `https://demo-j5.web-tolk.ru/`.
- Files changed/analyzed: system plugin PHP/manifest/language files, package/component/plugin manifests, `.webtolk/build/*.json`, `.webtolk` context, implementation, assurance, release, orchestration, evolve, cursor, and logs.
- Current status: complete; `.packages/pkg_wtllms_1.0.0-beta3.zip` built and installed on `demo-j5`.
- Verification: package SHA256 `39D14352714A109933B0BB203140989650C35CEE965A8153A736B4974DBAEE97`; PhpStorm search/inspection, PHP lint for 61 files, XML parse, archive guards, authenticated Joomla installer POST, Playwright DOM, REST, root AI files, and Markdown alternate checks passed.
- Follow-up/residual risks: Joomla core REST extensions listing confirmed component/package beta3; plugin install is confirmed by administrator Latest Actions and runtime head-link behavior because plugin entries were not returned in the queried REST page range.

## 2026-07-02T17:38:39+04:00 - Optional LLM page links service block
- Agent/role: Codex implementation and assurance.
- Task/scope: add configurable visible links to canonical page, `llms.txt`, `llms-full.txt`, and `llms.json` in normal HTML page content from the Markdown alternate system plugin.
- Files changed/analyzed: `plg_system_wtmdsitealternateversion/src/Extension/WtMdSiteAlternateVersion.php`, plugin manifest XML, EN/RU plugin language files, `.packages/pkg_wtllms_1.0.0-beta2.zip`, `.webtolk` artifacts/logs.
- Current status: release/assurance complete; package rebuilt and installed on `joomla.local`.
- Verification: package SHA256 `D414E173CFB9449441D590C4BC9ACD11689D5BFB95AC843F1F4819C7848AABAF`; PHP lint, XML parse, language-key guard, archive guard, default-disabled runtime, bottom runtime, top runtime, and stand restoration passed.
- Follow-up/residual risks: no follow-up for this feature; P1 builder-service duplication cleanup remains open.

## 2026-07-01T15:20:00+04:00 - API controller consolidation
- Agent/role: Codex implementation.
- Task/scope: reduce WT LLMs API controller surface after ACL and Joomla core comparison.
- Files changed/analyzed: `com_wtllms/api/src/Controller/WtllmsController.php`, deleted old API endpoint controllers, `plg_webservices_wtllms/src/Extension/Wtllms.php`, `com_wtllms/admin/access.xml`, local Joomla core `ApiRouter.php` and `com_content` API controller.
- Current status: release/assurance complete; package built and browser-installed on `joomla.local`.
- Verification: package SHA256 `2B8AEBEBF61775F07708C40A65680C0D4D63F7CBBB2FED050935976EF36AE038`; public schema `200`; REST fill/edit; dashboard generation after fill and edit; `/llms.txt` and `/llms.json` checks passed.
- Follow-up/residual risks: builder-service duplication P1 remains open; core Basic API auth was enabled on the stand for Basic Auth REST testing.

## 2026-06-29T21:31:00+04:00 - Joomla standards/security audit hardening
- Task: reload Joomla platform knowledge, audit active codebase for Joomla standards/code style and real security vulnerabilities, harden confirmed style/canonical issues, rebuild/install package, verify runtime, and commit/push.
- Files: active WT LLMs PHP templates/views/services/system plugin; `.packages/pkg_wtllms_0.1.30.zip`; `.webtolk/context/project-context.yaml`; `.webtolk/evolutions/cursor.json`; `.webtolk/artifacts/*`; `.webtolk/logs/*`.
- Tools: Serena instructions; PhpStorm MCP search/symbol/build where available; local Joomla platform/toolkit/core reads; Playwright browser login/install attempt; Joomla CLI installer fallback; PHP lint; Phing package build; curl REST/frontend checks; shell fallback for archive and installed-payload guards.
- Status: passed_with_browser_install_fallback.
- Notes: No confirmed exploitable security vulnerability found. New package hash is `46D60AAEF31ADF628C41BA9A137BFCFC6CD4E9E9865467F4EB0EA9E25EE9E4C6`.

## 2026-06-29T18:50:00+04:00 - Full browser, REST, and AI-agent assurance
- Task: run full user testing through Joomla browser UI, REST API, generated files, AI-agent artifact checks, and content-history verification.
- Files: `.webtolk/artifacts/assurance/full-user-browser-rest-ai-agent-report-2026-06-29.md`; `.webtolk/artifacts/assurance/*`; `.webtolk/logs/*`; runtime generated files on `joomla.local`.
- Tools: Serena instructions; Joomla platform/toolkit reads; PhpStorm MCP route/model reads; Playwright browser UI; curl REST checks; PHP mysqli read-only DB check; shell fallback for generated-file and content-history verification.
- Status: passed_with_finding.
- Notes: Main finding is unauthenticated protected REST returning HTTP 500 instead of controlled 401/403. Runtime test data with marker `AIQA-20260629-1814` remains on the stand.

## 2026-06-29T18:14:24+04:00 - P3 toolbar-generate language key cleanup and artifact reconciliation
- Task: remove orphaned `COM_WTLLMS_TOOLBAR_GENERATE` language keys, reconcile `.webtolk` artifacts with current codebase state, rebuild/install package, and verify installed payload.
- Files: `com_wtllms/admin/language/en-GB/com_wtllms.ini`; `com_wtllms/admin/language/ru-RU/com_wtllms.ini`; `.packages/pkg_wtllms_0.1.30.zip`; `.webtolk/context/project-context.yaml`; `.webtolk/artifacts/*`; `.webtolk/evolutions/cursor.json`; `.webtolk/logs/*`.
- Tools: Serena instructions; memory quick pass; Joomla platform/toolkit reads; PhpStorm MCP search/read/build; Playwright Joomla administrator install; shell fallback for package build, hash/archive guards, installed-file guards, and cursor validation.
- Status: passed.
- Notes: New package hash is `C9665FA89BD0E22E3BCA3DD52773EE16D70344631A71C5670A56BE630472FBB6`. P3 is closed. P1 admin-generation-entrypoint cleanup remains open because `DocumentController::generate()` still exists.

## 2026-06-29T17:51:47+04:00 - P2 API administrator model bridge cleanup
- Task: remove redundant WT LLMs API model wrapper surface, keep REST as a bridge to administrator models, preserve public schema retrieval, rebuild/install package, verify runtime, and update flow artifacts.
- Files: API controllers; administrator `DocumentModel` and `ImportModel`; `com_wtllms/script.php`; deleted `com_wtllms/api/src/Model/*.php`; `.packages/pkg_wtllms_0.1.30.zip`; `.webtolk/context/project-context.yaml`; `.webtolk/artifacts/*`; `.webtolk/evolutions/cursor.json`; `.webtolk/logs/*`.
- Tools: Serena instructions/project activation; PhpStorm MCP search/read/build/inspection; Playwright browser installer path; shell fallback for PHP lint, package build, archive/hash guards, installed-file checks, and HTTP runtime smoke.
- Status: passed.
- Notes: New package hash is `A0838EA774A69C846A5A5B64E6F112F7F1EC9D4577FAE1E7E480327EA870B9F4`; public schema endpoint and protected REST endpoints remain working.

## 2026-06-29T11:35:11+04:00 - Development-flow status recovery
- Task: reload `.webtolk` flow state, reload Joomla platform knowledge, verify required artifacts, and report the current project stop point.
- Files: `.webtolk/artifacts/investigation/status-recovery-2026-06-29.md`; `.webtolk/artifacts/orchestration/stage-decision.md`; `.webtolk/artifacts/orchestration/next-skill-handoff.md`; `.webtolk/logs/task-log.md`; `.webtolk/logs/agent-log.md`; `.webtolk/logs/verification-log.md`; `.webtolk/logs/tool-telemetry.ndjson`.
- Tools: Serena instructions/project activation; shared Joomla platform/toolkit reads; shell fallback for `.webtolk` artifact reads, shared documentation reads, and artifact inventory.
- Status: passed.
- Notes: No code, package, database, or stand runtime changes were made. The current verified baseline remains `.packages/pkg_wtllms_0.1.30.zip` SHA256 `A1424BC281330FD8633902D48D58B056BE23DDC29A2BA800AF836D4C160E6F54`.

## 2026-06-28T23:10:15+04:00 - llms.json multiline rule arrays before plugin trigger
- Task: move multiline `llms.json` rule-field assembly to the pre-trigger generation path, remove the extra post-trigger normalization layer, align the release line, rebuild the package, install it on `joomla.local`, regenerate files, and verify final `llms.json`.
- Files: `com_wtllms/admin/src/Service/JsonBuilderService.php`; `pkg_wtllms.xml`; `com_wtllms/wtllms.xml`; `plg_system_wtmdsitealternateversion/wtmdsitealternateversion.xml`; `plg_webservices_wtllms/wtllms.xml`; `.packages/pkg_wtllms_0.1.30.zip`; `.webtolk/context/project-context.yaml`; `.webtolk/artifacts/*`; `.webtolk/evolutions/cursor.json`; `.webtolk/logs/*`.
- Tools: Serena instructions and project activation; PhpStorm MCP attempted project file reads and timed out; shell fallback for file reads, PHP lint, Phing build, Joomla CLI install, installed-file checks, disk-file reads, and HTTP verification with `curl.exe`.
- Status: passed.
- Notes: The previously half-applied `0.1.31` state was corrected back to the intended `0.1.30` release line before packaging, and final verification used fresh stand-file reads plus HTTP `http://joomla.local/llms.json`.

## 2026-06-28T22:25:08+04:00 - Nested office list and ISO generated_at
- Task: change generated `llms.txt` office output to nested Markdown lists, switch `llms.json.generated_at` to ISO datetime, rebuild the package, install it on `joomla.local`, regenerate files, and verify final HTTP output.
- Files: `com_wtllms/admin/src/Service/TxtBuilderService.php`; `com_wtllms/admin/src/Service/JsonBuilderService.php`; `com_wtllms/admin/src/Service/SchemaDescriptorService.php`; version-bearing manifests/configs; `.packages/pkg_wtllms_0.1.29.zip`; `.webtolk/context/project-context.yaml`; `.webtolk/artifacts/*`; `.webtolk/evolutions/cursor.json`; `.webtolk/logs/*`.
- Tools: PhpStorm MCP attempted index/file lookups and timed out; Serena instructions loaded but symbol extraction had no active languages; shell fallback for `rg`, file reads, PHP lint, Phing build, Joomla CLI install, disk-file reads, and HTTP verification with `curl.exe`.
- Status: passed.
- Notes: An early stale `curl` capture in this run did not match the regenerated stand files; final verification used fresh disk reads plus `curl -i` against `joomla.local`.

## 2026-06-28T21:19:16+04:00 - llms.txt fallback multiline formatting fix
- Task: fix the broken fallback-behavior line in generated `joomla.local/llms.txt`, rebuild the package, install it on the stand, regenerate the files, and verify the final HTTP body.
- Files: `com_wtllms/admin/src/Service/TxtBuilderService.php`; `pkg_wtllms.xml`; `com_wtllms/wtllms.xml`; `plg_system_wtmdsitealternateversion/wtmdsitealternateversion.xml`; `plg_webservices_wtllms/wtllms.xml`; `.webtolk/build/{package,component,plugin}.config.json`; `.packages/pkg_wtllms_0.1.28.zip`; `.webtolk/context/project-context.yaml`; `.webtolk/artifacts/*`; `.webtolk/evolutions/cursor.json`; `.webtolk/logs/*`.
- Tools: shell fallback after repeated PhpStorm MCP timeouts; PHP lint; Phing package build; Joomla CLI install; direct DB verification of `#__extensions.manifest_cache`; HTTP regenerate and HTTP `llms.txt` verification with `curl.exe`.
- Status: passed.
- Notes: `php cli\\joomla.php extension:list` lagged and still printed `0.1.27`; installed manifest files, DB manifest cache, installed source file content, and final HTTP output were used as stronger verification evidence.

## 2026-06-28T20:41:34+04:00 - Reinstall canonical page save fix on Joomla.local
- Task: rebuild the package after the canonical page form fix and install it again on `joomla.local`.
- Files: `.packages/pkg_wtllms_0.1.27.zip`; installed `administrator/components/com_wtllms/forms/page.xml`; `.webtolk/context/project-context.yaml`; `.webtolk/artifacts/implementation/changed-files.md`; `.webtolk/artifacts/implementation/change-summary.md`; `.webtolk/artifacts/assurance/test-cases.md`; `.webtolk/artifacts/assurance/browser-verification-report.md`; `.webtolk/artifacts/release/release-notes.md`; `.webtolk/artifacts/release/migration-notes.md`; `.webtolk/artifacts/release/patch.md`; `.webtolk/artifacts/orchestration/stage-decision.md`; `.webtolk/artifacts/orchestration/next-skill-handoff.md`; `.webtolk/logs/task-log.md`; `.webtolk/logs/agent-log.md`; `.webtolk/logs/verification-log.md`; `.webtolk/logs/tool-telemetry.ndjson`.
- Tools: Phing package build; package hash check; Joomla CLI `extension:install` and `extension:list`; installed-file verification; browser-first path skipped because the currently available Playwright toolset in this run did not provide a reliable authenticated installer workflow.
- Status: passed with CLI fallback.
- Notes: Installed payload verification was done against the actual stand file `administrator/components/com_wtllms/forms/page.xml`, not only against the ZIP archive.

## 2026-06-28T18:53:59+04:00 - Canonical page save validation fix
- Task: fix the save error in `view=page&layout=edit` by correcting the administrator form contract.
- Files: `com_wtllms/admin/forms/page.xml`; `.webtolk/artifacts/implementation/changed-files.md`; `.webtolk/artifacts/implementation/change-summary.md`; `.webtolk/artifacts/assurance/review-findings.md`; `.webtolk/artifacts/assurance/test-cases.md`; `.webtolk/artifacts/orchestration/stage-decision.md`; `.webtolk/artifacts/orchestration/next-skill-handoff.md`; `.webtolk/logs/task-log.md`; `.webtolk/logs/agent-log.md`; `.webtolk/logs/verification-log.md`; `.webtolk/logs/tool-telemetry.ndjson`.
- Tools: PhpStorm MCP attempted project search and timed out; shell fallback for targeted source search, local Joomla/runtime diagnostics, XML verification, and artifact sync.
- Status: passed static.
- Notes: Runtime administrator save smoke is still pending because automated login with the surfaced `codex` credentials did not succeed in this environment.

## 2026-06-28T18:16:02+04:00 - Read-only codebase audit persistence
- Task: save the results of the overengineering/obsolete-surface audit into project artifacts and split the follow-up into separate todo items.
- Files: `.webtolk/artifacts/assurance/review-findings.md`; `.webtolk/artifacts/orchestration/todo.md`; `.webtolk/artifacts/orchestration/stage-decision.md`; `.webtolk/artifacts/orchestration/next-skill-handoff.md`; `.webtolk/logs/task-log.md`; `.webtolk/logs/agent-log.md`; `.webtolk/logs/verification-log.md`; `.webtolk/logs/tool-telemetry.ndjson`.
- Tools: Serena instructions loaded; PhpStorm MCP attempted artifact read but timed out; shell fallback for `.webtolk` artifact/log reads and static audit evidence capture; no code/package/runtime mutation tools were used.
- Status: passed read-only.
- Notes: No component source changes were made in this pass; the deliverable is persisted audit state plus a separate todo backlog.

## 2026-06-28T14:17:33+04:00 - Move Import to end of llms.json submenu
- Task: move `Import` to the end of the `llms.json` submenu group, rebuild the package, and install it on `joomla.local`.
- Files: `com_wtllms/wtllms.xml`; `.packages/pkg_wtllms_0.1.27.zip`; `.webtolk/context/project-context.yaml`; `.webtolk/artifacts/*`; `.webtolk/logs/*`.
- Tools: PhpStorm MCP attempted search but timed out; shell fallback for targeted search/static checks/package build/archive checks; Playwright browser login/installer attempt; Joomla CLI installer fallback; read-only DB verification through mysqli.
- Status: passed.
- Notes: Owner rejected installer-script order mutation; final implementation relies on manifest order only. Browser installer UI was unstable after login, so Joomla CLI fallback installed the package successfully.

## 2026-06-28T16:55:00+04:00 - Profile toolbar and singleton-id recovery
- Task: fix `view=profile` action set and make `ProfileModel` resilient when `#__wtllms_profiles.id=1` is missing.
- Files: `com_wtllms/admin/src/View/Profile/HtmlView.php`; `com_wtllms/admin/src/Model/ProfileModel.php`; `.webtolk/artifacts/implementation/changed-files.md`; `.webtolk/artifacts/implementation/change-summary.md`; `.webtolk/artifacts/assurance/review-findings.md`; `.webtolk/artifacts/assurance/test-cases.md`; `.webtolk/artifacts/orchestration/stage-decision.md`; `.webtolk/logs/task-log.md`; `.webtolk/logs/agent-log.md`; `.webtolk/logs/verification-log.md`; `.webtolk/logs/tool-telemetry.ndjson`.
- Tools: Serena activation; PhpStorm MCP attempted reads but timed out; shell fallback for `.webtolk`/shared docs/code reads and PHP lint; no public package rebuild this pass.
- Status: passed static.
- Notes: No install on `joomla.local` was executed in this pass because the change is still at source/static assurance stage.

## 2026-06-23T15:33:10+04:00 - Close audit point 6 with Joomla-canonical API rewrite
- Task: finish the WT LLMs API redesign under Joomla canons, rebuild the package, install it through Joomla administrator, verify REST/admin behavior on `joomla.local`, and sync all required `.webtolk` artifacts.
- Files: `com_wtllms/api/src/Controller/*.php`; `com_wtllms/api/src/Model/*.php`; `com_wtllms/admin/src/Model/*.php`; `com_wtllms/admin/src/Service/SchemaDescriptorService.php`; `plg_webservices_wtllms/src/Extension/Wtllms.php`; manifests/build configs bumped to `0.1.26`; `.packages/package-final-direct-0.1.26/pkg_wtllms_0.1.26.zip`; `.webtolk/artifacts/*`; `.webtolk/context/project-context.yaml`; `.webtolk/logs/*`; `.webtolk/evolutions/cursor.json`.
- Tools: Serena instructions already loaded; PhpStorm MCP search/read for project files and artifacts; PHP lint; direct shared packager CLI; Playwright browser installer/admin smoke; `curl.exe` Basic Auth REST probes; Joomla CLI `extension:list`.
- Status: passed. Package `0.1.26` SHA256 `F331341365883D44FFF8C38DD3BAC922495031F2525A7A358280E5092DD456DC` is browser-installed and runtime-verified on `joomla.local`.
- Notes: This entry supersedes the earlier partial audit-point-6 artifacts that still described the source as architecturally open.

## 2026-06-23T14:41:10+04:00 - API cleanup after route audit
- Task: remove only confirmed unnecessary methods/surface inside `com_wtllms/api`, while preserving Joomla webservices route contracts.
- Files: `com_wtllms/api/src/Controller/JsonControllerTrait.php`; `.webtolk/artifacts/implementation/changed-files.md`; `.webtolk/artifacts/implementation/change-summary.md`; `.webtolk/artifacts/assurance/review-findings.md`; `.webtolk/artifacts/assurance/test-cases.md`; `.webtolk/logs/task-log.md`; `.webtolk/logs/agent-log.md`; `.webtolk/logs/verification-log.md`; `.webtolk/logs/tool-telemetry.ndjson`.
- Tools: PhpStorm MCP route/code reads and text searches; shell fallback for current timestamp and PHP lint.
- Status: passed.
- Notes: No API controller class was deleted because all of them are still referenced by active routes; this slice removed only the unused `allowEmpty` branch and redundant `setBody()` call from the API JSON trait.

## 2026-06-23T14:27:53+04:00 - Joomla.local admin and REST retest
- Task: retest the current WT LLMs administrator and REST API surfaces on `joomla.local`, using the Joomla administrator UI and authenticated REST requests, then reconcile the result with the current source tree.
- Files: `.webtolk/artifacts/assurance/review-findings.md`; `.webtolk/artifacts/assurance/test-cases.md`; `.webtolk/artifacts/assurance/browser-verification-report.md`; `.webtolk/artifacts/orchestration/stage-decision.md`; `.webtolk/artifacts/orchestration/next-skill-handoff.md`; `.webtolk/logs/task-log.md`; `.webtolk/logs/agent-log.md`; `.webtolk/logs/verification-log.md`; `.webtolk/logs/tool-telemetry.ndjson`; current source `com_wtllms/api/src/Controller/*.php`.
- Tools: Playwright browser navigation/runtime DOM checks; PhpStorm MCP file reads; shell fallback for timestamp and authenticated `curl.exe` REST probes.
- Status: passed runtime assurance, open architecture finding.
- Notes: The stand now confirms real `400 application/json` handling for malformed JSON, but current source still keeps controller-local SQL in WT LLMs API controllers, so audit point 6 cannot be marked architecturally closed.

## 2026-06-23T13:27:13+04:00 - Audit point 6 Joomla-canonical REST rewrite
- Task: implement audit point 6 by moving WT LLMs REST write logic into administrator models, keeping API controllers thin, and fixing malformed JSON plus HTTP response semantics.
- Files: `com_wtllms/api/src/Controller/JsonControllerTrait.php`; `com_wtllms/api/src/Controller/ProfileController.php`; `com_wtllms/api/src/Controller/IntentsController.php`; `com_wtllms/api/src/Controller/PagesController.php`; `com_wtllms/api/src/Controller/DocumentController.php`; `com_wtllms/admin/src/Model/ProfileModel.php`; `com_wtllms/admin/src/Model/IntentModel.php`; `com_wtllms/admin/src/Model/IntentsModel.php`; `com_wtllms/admin/src/Model/PageModel.php`; `com_wtllms/admin/src/Model/PagesModel.php`; `com_wtllms/admin/src/Model/DocumentModel.php`; `com_wtllms/admin/language/en-GB/com_wtllms.ini`; `com_wtllms/admin/language/ru-RU/com_wtllms.ini`; `.webtolk/artifacts/*`; `.webtolk/logs/*`; `.webtolk/evolutions/cursor.json`.
- Tools: Serena instructions/activation; PhpStorm MCP reads for source and artifacts; shell fallback for timestamp and PHP lint.
- Status: implementation complete, static assurance passed, runtime/package assurance pending.
- Notes: No package rebuild or Joomla install was executed in this pass; the deliverable here is source implementation plus synchronized flow state.

## 2026-06-23T12:50:00+04:00 - Audit point 6 malformed JSON investigation
- Task: investigate malformed JSON handling in WT LLMs REST controllers, compare it with Joomla core canons, and report the real behavior without changing code.
- Files: `com_wtllms/api/src/Controller/JsonControllerTrait.php`; `com_wtllms/api/src/Controller/DocumentController.php`; `com_wtllms/api/src/Controller/ProfileController.php`; `com_wtllms/api/src/Controller/IntentsController.php`; `com_wtllms/api/src/Controller/PagesController.php`; `.webtolk/artifacts/*`; local Joomla core `libraries/vendor/joomla/input/src/Json.php`; local Joomla core `libraries/src/MVC/Controller/ApiController.php`; local Joomla application base classes.
- Tools: Serena instructions; PhpStorm MCP search/read for project files and artifacts; local Joomla core reads; safe `curl.exe` runtime probes on `joomla.local`.
- Status: passed investigation. Audit point 6 is confirmed and the response-path issue was also exposed.
- Notes: No code changes were made in this step; runtime probes were limited to safe malformed-JSON PATCH requests that did not mutate stored data.

## 2026-06-23T12:17:17+04:00 - Audit point 5 force_update removal
- Task: remove public `force_update=1` behavior from the Markdown alternate system plugin, keep cache strategy unchanged, and verify on `joomla.local`.
- Files: `plg_system_wtmdsitealternateversion/src/Extension/WtMdSiteAlternateVersion.php`; `.packages/pkg_wtllms_0.1.25.zip`; `.webtolk/artifacts/*`; `.webtolk/context/project-context.yaml`; `.webtolk/logs/*`; `.webtolk/evolutions/cursor.json`.
- Tools: Serena instructions; PhpStorm MCP search/read for project files and artifacts; local Joomla core Pagination source as platform reference; PHP 8.1 lint; Phing package build; Playwright browser installer and plugin state toggle; curl runtime smoke.
- Status: passed. Package `.packages/pkg_wtllms_0.1.25.zip` SHA256 `702B872237968C42F4B2BABF941D9B1201BA8B9A6D58E8A1C6569D40200B7661` is browser-installed on `joomla.local`.
- Notes: Temporary plugin enablement was used only for runtime smoke and was restored to disabled after verification.

## 2026-06-23T11:13:24+04:00 - Development-flow recovery sync
- Task: reload `.webtolk` state, reload Joomla platform knowledge, reconcile the real stop point, and synchronize required recovery/evolve artifacts.
- Files: `.webtolk/artifacts/investigation/status-recovery-2026-06-23.md`; `.webtolk/artifacts/orchestration/stage-decision.md`; `.webtolk/artifacts/orchestration/next-skill-handoff.md`; `.webtolk/artifacts/evolve/evolution-report.md`; `.webtolk/logs/task-log.md`; `.webtolk/logs/agent-log.md`; `.webtolk/logs/verification-log.md`.
- Tools: PhpStorm MCP file reads; Serena activation; shared Joomla platform/toolkit reads; shell fallback for current timestamp and `.packages/pkg_wtllms_0.1.25.zip` SHA256 confirmation.
- Status: passed. Recovery artifacts now point to the latest closed cycle `pkg-wtllms-audit-point-4-rest-admin-acl-2026-06-23` and the verified package `.packages/pkg_wtllms_0.1.25.zip` SHA256 `CB83C893C0C62219ED6CB3ED7CF13D6848DBC9DAA1A8DF4771FDB3D887044A5B`.
- Notes: No code or runtime state changed in this pass; the deliverable is synchronized development-flow state and handoff clarity.

## 2026-06-23T10:40:00+04:00 - Audit point 4 REST/admin ACL checks
- Task: add Joomla ACL checks to authenticated REST operations and administrator generation, then package/install/test on `joomla.local`.
- Files: `com_wtllms/admin/access.xml`; `com_wtllms/admin/src/Controller/DocumentController.php`; `com_wtllms/api/src/Controller/*Controller.php`; `com_wtllms/api/src/Controller/JsonControllerTrait.php`; `com_wtllms/admin/language/*/com_wtllms.ini`; `.packages/pkg_wtllms_0.1.25.zip`; `.webtolk/artifacts/*`; `.webtolk/context/project-context.yaml`; `.webtolk/logs/*`; `.webtolk/evolutions/cursor.json`.
- Tools: PhpStorm MCP search/read/build; local Joomla platform/core source reads; PHP 8.1 lint; XML parse; Phing package build; archive guard; Playwright browser installer; Joomla CLI and curl runtime ACL smoke.
- Status: passed. Package `.packages/pkg_wtllms_0.1.25.zip` SHA256 `CB83C893C0C62219ED6CB3ED7CF13D6848DBC9DAA1A8DF4771FDB3D887044A5B` is browser-installed on `joomla.local`.
- Notes: Runtime smoke used a temporary Registered API user with only `core.login.api`; protected WT LLMs endpoints returned `403`, public schema returned `200`, Super User returned `200`; temporary user was deleted and root ACL rules restored.

## 2026-06-23T10:20:00+04:00 - Audit point 3 legacy llms.json fields removal
- Task: remove obsolete manual `llms.json` fields after owner confirmed `json_header`, `json_sections`, and `json_footer` are anachronisms replaced by structured entities and Import override.
- Files: `com_wtllms/admin/forms/document.xml`; `com_wtllms/admin/forms/forms/document.xml`; `com_wtllms/admin/src/Model/DocumentModel.php`; `com_wtllms/admin/src/View/Llmsjson/HtmlView.php`; `com_wtllms/admin/sql/install.mysql.utf8.sql`; `com_wtllms/admin/language/*/com_wtllms.ini`; `com_wtllms/script.php`; `.packages/pkg_wtllms_0.1.25.zip`; `.webtolk/artifacts/*`; `.webtolk/context/project-context.yaml`; `.webtolk/logs/*`; `.webtolk/evolutions/cursor.json`.
- Tools: Serena instructions; PhpStorm MCP search/read/build; local Joomla platform knowledge reload; PHP 8.1 lint; XML parse; Phing package build; archive guard; Playwright browser installer and runtime DOM check; Joomla CLI metadata check.
- Status: passed. Package `.packages/pkg_wtllms_0.1.25.zip` SHA256 `31234285AFD73F0A0BA8BB9D412FC6FC7F1FC4A81811BC7AAB227774CA34D77D` is browser-installed on `joomla.local`; installed `view=llmsjson` has no legacy JSON fields and keeps generation workflow.
- Notes: No SQL update migration was created because the package has not had a public release and the project rule forbids empty/development-only migrations.

## 2026-06-23T10:00:00+04:00 - Audit point 2 PHP 8.1 compatibility
- Task: lower code syntax requirements to Joomla 5 minimum PHP 8.1 by removing PHP 8.3-only typed class constants.
- Files: `com_wtllms/admin/src/Service/ComponentLogService.php`; `plg_system_wtmdsitealternateversion/src/Extension/WtMdSiteAlternateVersion.php`; `.packages/pkg_wtllms_0.1.25.zip`; `.webtolk/artifacts/*`; `.webtolk/context/project-context.yaml`; `.webtolk/logs/*`.
- Tools: PhpStorm MCP search/apply_patch/build; PHP 8.1 lint; Phing package build; archive guard.
- Status: passed static/package assurance. Active payload PHP 8.1 lint passed for 62 files; rebuilt package SHA256 `507E3F9AC8E80BBFD11C936FC2CC3A5E902290E7FA9F380EE20E695C0AEEC10F`.
- Notes: Browser reinstall of this exact rebuilt package was not run in this pass.

## 2026-06-23T09:40:00+04:00 - Reload Joomla platform knowledge and audit review
- Task: reread Joomla platform knowledge and `.webtolk/wtllms_component_review_for_agent.md` before continuing audit work.
- Files: `.webtolk/wtllms_component_review_for_agent.md`; `.webtolk/context/project-context.yaml`; `.webtolk/rules/base.md`; shared `E:/.agents/platforms/joomla/platform.json`; shared `E:/.agents/docs/joomla-toolkit/*`.
- Tools: PhpStorm MCP reads for project files; shell fallback for shared local platform docs outside the project root.
- Status: passed. Audit review and platform knowledge are reloaded; project context was synchronized to the latest browser-installed root-layout package.
- Notes: Next audit item after closed MySQL install risk is item 2, PHP/Joomla compatibility around typed class constants.

## 2026-06-23T09:25:00+04:00 - Browser install Profile tabs package on Joomla.local
- Task: rebuild the package after Profile tabs and install it on `joomla.local` using standard local administrator credentials.
- Files: `.packages/pkg_wtllms_0.1.25.zip`; installed `administrator/components/com_wtllms/tmpl/profile/edit.php`; `.webtolk/artifacts/assurance/*`; `.webtolk/artifacts/release/patch.md`; `.webtolk/logs/*`; `.webtolk/evolutions/cursor.json`.
- Tools: Phing global packager; archive/template guard; Playwright browser login, installer upload, and Profile tab check; Joomla CLI metadata check; installed-file string check.
- Status: passed. Browser installer returned `Установка компонента успешно завершена.` and Profile view tabs render/switch correctly.
- Notes: Standard local credentials used for browser login were accepted after `admin/admin` was rejected.

## 2026-06-23T09:05:00+04:00 - Profile fieldsets as Bootstrap 5 tabs
- Task: render each Profile form fieldset in a separate Bootstrap 5 tab.
- Files: `com_wtllms/admin/tmpl/profile/edit.php`; `.webtolk/artifacts/implementation/*`; `.webtolk/artifacts/assurance/*`; `.webtolk/logs/*`; `.webtolk/evolutions/cursor.json`.
- Tools: PhpStorm MCP search/read/apply_patch/build; Joomla core pattern check via local core `uitab` usage; PHP lint.
- Status: passed static assurance. Template syntax is valid and PhpStorm build returned success with limited diagnostics.
- Notes: Browser UI verification and package reinstall were not run in this pass.

## 2026-06-23T08:45:00+04:00 - Build and install package on Joomla.local
- Task: build the package after package-root migration and install it on `joomla.local`.
- Files: `.packages/pkg_wtllms_0.1.25.zip`; `.webtolk/artifacts/assurance/test-cases.md`; `.webtolk/artifacts/assurance/review-findings.md`; `.webtolk/artifacts/release/patch.md`; `.webtolk/logs/*`; `.webtolk/evolutions/cursor.json`.
- Tools: Phing global packager; archive listing/hash guard; Playwright browser navigation to administrator installer; Joomla CLI fallback installer and metadata check.
- Status: passed. Package `.packages/pkg_wtllms_0.1.25.zip` SHA256 `4EAEF2E95B3EED1FB637C1980A4513F42527DEB398CD5EE40283438E54FE0537` is installed on `joomla.local`; installed metadata shows component, package, system plugin, and webservices plugin version `0.1.25`.
- Notes: Browser administrator install path presented the login form and no admin credentials were available in surfaced project artifacts, so Joomla CLI installer was used as fallback.

## 2026-06-23T08:20:00+04:00 - Migrate repository to package-root layout
- Task: make the repository root the package root, keep technical folders only as excluded project/build infrastructure, and remove duplicate source/wrapper trees before public release.
- Files: `.webtolk/build/package.config.json`; `.webtolk/build/component.config.json`; `.webtolk/build/plugin.config.json`; root payload `pkg_wtllms.xml`, `language/`, `com_wtllms/`, `plg_system_wtmdsitealternateversion/`, `plg_webservices_wtllms/`; removed `administrator/`, `api/`, `plugins/`, `pkg_wtllms/`; `.webtolk/artifacts/*`; `.webtolk/logs/*`; `.webtolk/evolutions/cursor.json`.
- Tools: PhpStorm MCP search/read/replace for project files; shell fallback for hash comparison and filesystem existence checks because PhpStorm MCP does not provide tree hash/list/delete primitives; apply_patch for flow artifact updates.
- Status: implementation structure updated; assurance needs final Phing package build and ZIP content check.
- Notes: Old duplicate tree deletion was completed manually by the owner after the first shell deletion attempt hit filesystem access/path handling issues; future shell fallback must explicitly set project `workdir` and verify resolved paths before destructive operations.

## 2026-06-23T07:49:45+04:00 - Remove development-only SQL migrations before public release
- Task: record the project rule against empty SQL migrations, remove all active update SQL migrations before first public release, and clean installer/update declarations accordingly.
- Files: `.webtolk/rules/base.md`; `administrator/components/com_wtllms/script.php`; `pkg_wtllms/com_wtllms/script.php`; `administrator/components/com_wtllms/wtllms.xml`; `pkg_wtllms/com_wtllms/wtllms.xml`; deleted active source/package `sql/updates/mysql/*.sql`; `.webtolk/artifacts/implementation/*`; `.webtolk/artifacts/assurance/*`; `.webtolk/logs/*`.
- Tools: PhpStorm MCP search/read/replace for project files; apply_patch for precise SQL-file deletion and flow artifact/log updates; shell fallback for filesystem deletion verification, PHP lint, and XML parse.
- Status: passed static assurance. Active source/package update migration directories are empty; install SQL remains consolidated; no `schemapath` or `ensureStructuredJsonSchema` remains in active source/package files.
- Follow-up: rebuild/install package when proceeding with the next release candidate or next audit fix batch.

## 2026-06-23T07:49:45+04:00 - Audit triage: MySQL 8 install risk
- Task: read `.webtolk/wtllms_component_review_for_agent.md` and answer audit point 1, "Установка на MySQL 8 может падать".
- Files: `.webtolk/wtllms_component_review_for_agent.md`; `administrator/components/com_wtllms/sql/updates/mysql/0.1.10.sql`; `pkg_wtllms/com_wtllms/admin/sql/updates/mysql/0.1.10.sql`; `administrator/components/com_wtllms/script.php`; `pkg_wtllms/com_wtllms/script.php`.
- Tools: PhpStorm MCP read/search for project files; shell fallback only for initial review-file read and broad text probe before PhpStorm MCP tools were loaded.
- Status: confirmed. `ADD COLUMN IF NOT EXISTS` is present in `0.1.10.sql`, and `postflight()` still calls `ensureStructuredJsonSchema()`, which manually executes `0.1.9.sql` and `0.1.10.sql` via `explode(';')`.
- Follow-up: implement a MySQL-compatible migration repair in source and package payload after owner confirms proceeding with the point 1 fix.

## 2026-06-23T07:49:45+04:00 - Development-flow status recovery
- Task: reload `.webtolk` flow state, load Joomla platform knowledge, resolve current handoff, and report what was completed.
- Files: `.webtolk/artifacts/investigation/status-recovery-2026-06-23.md`; `.webtolk/artifacts/orchestration/stage-decision.md`; `.webtolk/artifacts/orchestration/next-skill-handoff.md`; `.webtolk/config/config.yaml`; `.webtolk/rules/axioms.md`; `.webtolk/rules/base.md`; `.webtolk/context/project-context.yaml`; `.webtolk/evolutions/cursor.json`; `.webtolk/logs/*`.
- Tools: Serena activation; shared Joomla platform contract; local Joomla toolkit docs; shell fallback for `.webtolk`/local-doc reads and package hash verification; apply_patch for flow artifacts/logs.
- Status: completed. Latest completed cycle is `pkg_wtllms 0.1.25`; verified package `.packages/package-final-direct-0.1.25/pkg_wtllms_0.1.25.zip`; SHA256 `DE1A834811E1A0896F07F3B1C66401FEB63C2E32F93290030DC12165536DE861`; `pending_patches` is empty.
- Follow-up: start fresh `intake-scope` for the next requested feature, bugfix, migration, or release task.

## 2026-06-22T23:29:38+04:00 - Complete 0.1.25 import view and audience help
- Task: clarify the Profile `audience` field as target audience of the site/store, move raw llms.json override controls from Profile into a separate `Import` administrator view nested under `llms.json`, and document import schema/behavior.
- Files: source/package Import MVC/form/template; source/package Profile forms/models/REST profile controller; source/package language `.ini` and `.sys.ini`; source/package component manifests and installer scripts; source/package schema service; manifests/build configs/scripts; `.packages/package-final-direct-0.1.25/pkg_wtllms_0.1.25.zip`; `.webtolk` artifacts/logs.
- Tools: Serena instructions; PhpStorm MCP search/read/build; local Joomla platform/toolkit docs; PHP lint; XML parse; direct shared packager CLI; Playwright browser installer/admin form checks; Joomla CLI metadata; REST Basic Auth; public frontend curl checks.
- Status: passed. Package `0.1.25` is installed on `joomla.local`; Import is nested under `llms.json`; Profile has no raw JSON fields; public schema exposes `import_fields`; raw import generation and final structured generation passed.
- Follow-up: `scripts/build-package.ps1` remains bypassed for this cycle because direct packager CLI is the reliable path after the prior wrapper hang.

## 2026-06-22T22:36:00+04:00 - Complete 0.1.24 profile menu and REST same_as normalization
- Task: move the WT LLMs Profile admin menu item to the top level as the first submenu item, clarify the Profile info block, and fix REST `same_as` array input so it stores textarea text instead of a JSON array string.
- Files: source/package `wtllms.xml`; source/package `script.php`; source/package REST `ProfileController.php`; source/package component language files; `.packages/package-final-direct-0.1.24c/pkg_wtllms_0.1.24.zip`; `.webtolk` artifacts/logs.
- Tools: Serena instructions; PhpStorm MCP search/build; local Joomla platform/toolkit docs; local Joomla 6.1 `com_menus` preset/menu source; PHP lint; direct shared packager CLI; Playwright browser uninstall/install and DOM checks; Joomla CLI metadata; REST Basic Auth.
- Status: passed. Package `0.1.24` is installed on `joomla.local`; Profile is first top-level WT LLMs submenu item; `same_as` REST array input stores newline-separated text and loads correctly in the admin textarea.
- Follow-up: `scripts/build-package.ps1` remains bypassed for this cycle; use direct packager CLI until wrapper hang is investigated.

## 2026-06-22T19:20:00+04:00 - Start 0.1.23 profile-driven generation
- Task: fix development-flow artifacts, refresh Joomla platform knowledge, and start implementation for shared Profile generation, txt localization, generation language, and mutual AI-file links.
- Files: `.webtolk/artifacts/intake/brief.md`; `.webtolk/artifacts/intake/scope.md`; `.webtolk/artifacts/domain/decision-log.md`; `.webtolk/artifacts/architecture/implementation-plan.md`; `.webtolk/artifacts/architecture/platform-readiness.md`; `.webtolk/artifacts/orchestration/stage-decision.md`; `.webtolk/artifacts/orchestration/next-skill-handoff.md`.
- Tools: Serena initial instructions/activation; PhpStorm MCP discovery; local Joomla platform/toolkit docs; shell fallback for flow artifacts; apply_patch.
- Status: in_progress.
- Follow-up: inspect generation/controller/model/service code and implement `0.1.23`.

## 2026-06-22T21:55:00+04:00 - Complete 0.1.23 profile-driven generation
- Task: implement, package, install, and verify shared Profile generation for txt/json, txt localization, generation language, and mutual AI-file links.
- Files: `TxtBuilderService.php`; `JsonBuilderService.php`; `DocumentModel.php`; REST `DocumentController.php`; component `config.xml`; schema service; EN/RU language files; manifests/build configs/scripts; `.packages/package-final-direct-0.1.23d/pkg_wtllms_0.1.23.zip`; `.webtolk` artifacts/logs.
- Tools: Serena; PhpStorm MCP search/inspection; local Joomla 6.1 core docs; PHP lint; XML/version guards; shared packager direct CLI; Playwright browser installer and admin generation; Joomla CLI metadata; REST Basic Auth; frontend curl checks.
- Status: passed. Package `0.1.23` is installed on `joomla.local`; REST and browser generation passed.
- Follow-up: investigate `scripts/build-package.ps1` hang before using wrapper for future releases.

## 2026-06-22T13:27:00+04:00 - Seed test llms data on stand
- Task: fill the Joomla test stand with test data through WT LLMs REST API and generate root `llms.txt` / `llms.json`.
- Files: `.webtolk/tmp/rest-seed/*.json`; `.webtolk/tmp/rest-seed/seed-rest.ps1`; `http://joomla.local/api/index.php/v1/wtllms/*`; root files on `joomla.local`.
- Tools: PhpStorm MCP route/source checks; local installed controller reads; `curl.exe` Basic Auth REST requests; Playwright administrator save/generate; frontend curl checks; component log read.
- Status: passed. REST profile/intents/pages/raw JSON data is seeded, and root `/llms.txt` plus `/llms.json` return HTTP 200 with the demo content.
- Follow-up: existing REST API has no write route for raw `llms.txt` and no generate route; `llms.txt` save and physical file generation were done through the component administrator workflow.

## 2026-06-22T12:50:00+04:00 - Package and install 0.1.14 page intents fancy select
- Task: make canonical page `jform[intent_ids][]` use Joomla core fancy select and verify whether intent IDs are visible.
- Files: `administrator/components/com_wtllms/forms/page.xml`; `pkg_wtllms/com_wtllms/admin/forms/page.xml`; package/component/plugin manifests; `.webtolk/build/*.json`; `scripts/build-package.ps1`; `.packages/package-final-aea09906/pkg_wtllms_0.1.14.zip`; `.webtolk` artifacts/logs.
- Tools: PhpStorm MCP search/replacements/inspections; local Joomla 6.1.0 core layout check; `rg`; shared packager; archive/hash checks; Playwright browser installer and DOM checks; Joomla CLI installed metadata; read-only stand DB query; apply_patch.
- Status: passed. Package `.packages/package-final-aea09906/pkg_wtllms_0.1.14.zip` SHA256 `D2294B34FBADB6544AE0526D8704190D89D5747DAEF0F2AA06F9F64759D7F68C` is built and installed.
- Follow-up: release-delivery can proceed from `0.1.14`.

## 2026-06-22T11:45:00+04:00 - Package and install 0.1.13 view info headings
- Task: replace generic file-view info headings with section names and install the package on the Joomla test stand.
- Files: `administrator/components/com_wtllms/language/en-GB/com_wtllms.ini`; `administrator/components/com_wtllms/language/ru-RU/com_wtllms.ini`; package language copies; package/component/plugin manifests; `.webtolk/build/*.json`; `scripts/build-package.ps1`; `.packages/package-final-687fd74a/pkg_wtllms_0.1.13.zip`; `.webtolk` artifacts/logs.
- Tools: PhpStorm MCP search/replacements/inspections; `rg`; shared packager; archive/hash checks; Playwright browser installer and DOM checks; Joomla CLI installed metadata; apply_patch.
- Status: passed. Package `.packages/package-final-687fd74a/pkg_wtllms_0.1.13.zip` SHA256 `A5BAADB5237B5453D38A585315D5A97175ABFB5C367CA1CFB612736A2C43F054` is built and installed.
- Follow-up: release-delivery can proceed from `0.1.13`.

## 2026-06-22T11:35:00+04:00 - Package and install 0.1.12 view info blocks
- Task: add pre-form info blocks to WT LLMs component views, package accumulated wording edits, and install on the Joomla test stand.
- Files: component templates under `administrator/components/com_wtllms/tmpl/**`; source/package `com_wtllms.ini`; package payload templates/languages; package/component/plugin manifests; `.webtolk/build/*.json`; `scripts/build-package.ps1`; `.packages/package-final-f66ddc5f/pkg_wtllms_0.1.12.zip`; `.webtolk` artifacts/logs.
- Tools: PhpStorm MCP search/replacements/inspections; local/web standards check for `llmstxt.org`; PHP lint; shared packager; archive/hash checks; Playwright browser installer and DOM checks; Joomla CLI installed metadata; apply_patch.
- Status: passed. Package `.packages/package-final-f66ddc5f/pkg_wtllms_0.1.12.zip` SHA256 `BB8616A9423A54FFFF340521221F87CB5A44CE14682DD60E5804F6738A131288` is built and installed.
- Follow-up: release-delivery can proceed from `0.1.12`.

## 2026-06-22T11:10:00+04:00 - Accumulate profile wording edits
- Task: clarify profile-form field descriptions without building or installing a new package.
- Files: `administrator/components/com_wtllms/language/ru-RU/com_wtllms.ini`; `administrator/components/com_wtllms/language/en-GB/com_wtllms.ini`; `pkg_wtllms/com_wtllms/admin/language/ru-RU/com_wtllms.ini`; `pkg_wtllms/com_wtllms/admin/language/en-GB/com_wtllms.ini`; `.webtolk/artifacts/implementation/changed-files.md`.
- Tools: Serena activation, PhpStorm MCP replacements and inspections, `rg` guards, apply_patch.
- Status: accumulated, not packaged. Version metadata remains `0.1.11`; no package build or Joomla install was run by owner instruction.
- Follow-up: when owner asks to package, bump semver patch, rebuild, install through Joomla administrator, and verify the updated profile help text.

## 2026-06-22T10:50:00+04:00 - Install 0.1.11 on Joomla test stand
- Task: install `pkg_wtllms 0.1.11` on `http://joomla.local` and verify Plugininfo renders in plugin edit forms.
- Files: `.packages/package-final-030380a8/pkg_wtllms_0.1.11.zip`; installed manifests under `E:\OSPanel\home\joomla.local\public`; `.webtolk/artifacts/assurance/browser-verification-report.md`; `.webtolk/artifacts/orchestration/stage-decision.md`; `.webtolk/artifacts/orchestration/next-skill-handoff.md`; `.webtolk/logs/*`.
- Tools: PhpStorm MCP package discovery; Playwright MCP browser installer and plugin form checks; Joomla CLI extension metadata; shell fallback for installed manifest reads; apply_patch.
- Status: passed. Test stand now has `COM_WTLLMS`, `PLG_SYSTEM_WTMDSITEALTERNATEVERSION`, `PLG_WEBSERVICES_WTLLMS`, and `PKG_WTLLMS` version `0.1.11`.
- Follow-up: release-delivery can use `.packages/package-final-030380a8/pkg_wtllms_0.1.11.zip` SHA256 `69D85B5BBE4E9EBCF54DF47E67F43BE4ED9D416E117C3BCA72124126912F5F67`.

## Entry

- timestamp: 2026-06-21T22:08:50+04:00
- task: Add `Contacts Page` switcher between Joomla menu item and manual URL, fix generation logic, and add `Fallback Behavior` hint.
- files: profile form XML/language/model copies; profile SQL/update scripts; component installer scripts; JSON builder source/package copies; `.packages/package-final-66a6c171/pkg_wtllms_0.1.9.zip`; `.webtolk/artifacts/**`; `.webtolk/logs/*`.
- tools: apply_patch; Joomla core `MenuitemField` and menu item knowledge; PHP lint; XML parse; shared packager; archive guard; Joomla browser installer; Playwright DOM/save/generate checks; PHP JSON/file and DB evidence.
- status: passed
- risks: Full `0.1.9` REST/API and component-log verification still pending.
- stage: implementation/assurance
- next-step: Continue `code-assurance` with REST/API checks, schema descriptor checks, and component log checks.

## Entry

- timestamp: 2026-06-21T21:50:00+04:00
- task: Change `Offices` from table subform layout to plain Joomla repeatable subform.
- files: `administrator/components/com_wtllms/forms/profile.xml`; `pkg_wtllms/com_wtllms/admin/forms/profile.xml`; `.packages/package-final-03431766/pkg_wtllms_0.1.9.zip`; `.webtolk/artifacts/**`; `.webtolk/logs/*`.
- tools: apply_patch; Joomla core layout check; XML parse; shared packager; archive guard; Joomla browser installer; Playwright DOM/add-row check.
- status: passed
- risks: Full `0.1.9` generation and REST/API verification still pending.
- stage: implementation/assurance
- next-step: Continue `code-assurance` with intent/page CRUD, generation, frontend JSON, REST/API, schema descriptor, and log checks.

## Entry

- timestamp: 2026-06-21T21:48:00+04:00
- task: Wrap intents and pages list views in Joomla `main-card`.
- files: `administrator/components/com_wtllms/tmpl/intents/default.php`; `administrator/components/com_wtllms/tmpl/pages/default.php`; `pkg_wtllms/com_wtllms/admin/tmpl/intents/default.php`; `pkg_wtllms/com_wtllms/admin/tmpl/pages/default.php`; `.packages/package-final-b2f8b6e8/pkg_wtllms_0.1.9.zip`; `.webtolk/artifacts/**`; `.webtolk/logs/*`.
- tools: apply_patch; PHP lint; shared packager; archive guard; Joomla browser installer; Playwright DOM checks.
- status: passed
- risks: Full `0.1.9` generation and REST/API verification still pending.
- stage: implementation/assurance
- next-step: Continue `code-assurance` with intent/page CRUD, generation, frontend JSON, REST/API, schema descriptor, and log checks.

## Entry

- timestamp: 2026-06-21T21:37:00+04:00
- task: Move `Use Joomla Schema.org Data` before `Same As URLs` and hide Same As via showon.
- files: profile form XML source and package copies; `.packages/package-final-60be175e/pkg_wtllms_0.1.9.zip`; `.webtolk/artifacts/**`; `.webtolk/logs/*`.
- tools: apply_patch; XML parse; shared packager; Joomla browser installer; Playwright DOM toggle check.
- status: passed
- risks: Full `0.1.9` generation and REST/API verification still pending.
- stage: implementation/assurance
- next-step: Continue `code-assurance` with intent/page CRUD, generation, frontend JSON, REST/API, schema descriptor, and log checks.

## Entry

- timestamp: 2026-06-21T21:35:00+04:00
- task: Add default site-description behavior for empty `Profile Description`.
- files: profile form XML/model source and package copies; `.packages/package-final-00f206bd/pkg_wtllms_0.1.9.zip`; `.webtolk/artifacts/**`; `.webtolk/logs/*`.
- tools: apply_patch; PHP lint; XML parse; shared packager; Joomla browser installer; Playwright DOM/save check; shell fallback for DB/config evidence.
- status: passed
- risks: Current stand has empty Joomla `MetaDesc`; full `0.1.9` generation and REST/API verification still pending.
- stage: implementation/assurance
- next-step: Continue `code-assurance` with intent/page CRUD, generation, frontend JSON, REST/API, schema descriptor, and log checks.

## Entry

- timestamp: 2026-06-21T21:30:00+04:00
- task: Add default site-name behavior for empty `Profile Name`.
- files: profile form XML/model source and package copies; `.packages/package-final-5c08b485/pkg_wtllms_0.1.9.zip`; `.webtolk/artifacts/**`; `.webtolk/logs/*`.
- tools: apply_patch; PHP lint; XML parse; shared packager; Joomla browser installer; Playwright DOM/save check; shell fallback for DB evidence.
- status: passed
- risks: Full `0.1.9` generation and REST/API verification still pending.
- stage: implementation/assurance
- next-step: Continue `code-assurance` with intent/page CRUD, generation, frontend JSON, REST/API, schema descriptor, and log checks.

## Entry

- timestamp: 2026-06-21T21:25:00+04:00
- task: Apply owner corrections for nested `llms.json` admin navigation and simplified profile form.
- files: `administrator/components/com_wtllms/script.php`; `pkg_wtllms/com_wtllms/script.php`; profile form XML/model copies; language sys files; `.packages/package-final-36e6646e/pkg_wtllms_0.1.9.zip`; `.webtolk/artifacts/**`; `.webtolk/logs/*`.
- tools: apply_patch; PHP lint; XML parse; shared packager; Joomla browser installer; Joomla plugin edit UI; Playwright DOM checks; shell fallback for installed metadata and DB evidence.
- status: passed-partial
- risks: Full `0.1.9` generation and REST/API verification still pending.
- stage: implementation/assurance
- next-step: Continue `code-assurance` with intent/page CRUD, generation, frontend JSON, REST/API, schema descriptor, and log checks.

## Entry

- timestamp: 2026-06-21T21:12:00+04:00
- task: Recover current `.webtolk` state after `0.1.9` build and fill handoff artifacts.
- files: `.webtolk/artifacts/investigation/status-recovery-2026-06-21.md`; `.webtolk/artifacts/orchestration/stage-decision.md`; `.webtolk/artifacts/orchestration/next-skill-handoff.md`; `.webtolk/artifacts/implementation/changed-files.md`; `.webtolk/artifacts/assurance/test-cases.md`; `.webtolk/artifacts/assurance/review-findings.md`; `.webtolk/logs/verification-log.md`; `.webtolk/logs/task-log.md`; `.webtolk/logs/agent-log.md`.
- tools: Serena project activation; Joomla platform contract and toolkit; shell fallback for artifact/package reads; apply_patch.
- status: blocked
- risks: Browser administrator workflow is unavailable because `joomla.local` returns HTTP 503 from OSPanel/PHP runtime before Joomla handles the request.
- stage: assurance
- next-step: Restore OSPanel/PHP runtime, then resume browser installer and REST/runtime verification for `pkg_wtllms 0.1.9`.

## Entry

- timestamp: 2026-06-21T17:32:00+04:00
- task: Scope structured `llms.json`, REST API, schema descriptor, logging, and plugin triggers for `pkg_wtllms 0.1.9`.
- files: `.webtolk/artifacts/intake/llms-json-universal-structure-2026-06-21.md`; `.webtolk/artifacts/architecture/llms-json-universal-structure-2026-06-21.md`; `.webtolk/artifacts/architecture/llms-json-universal-implementation-plan-2026-06-21.md`; `.webtolk/artifacts/orchestration/*`; `.webtolk/logs/*`.
- tools: Serena activation; Joomla platform contract; local Joomla toolkit and REST API docs; Context7 `/joomla/manual`; shell fallback for artifact and source inventory.
- status: in_progress
- risks: REST runtime verification may require API authentication setup on the stand.
- stage: intake/architecture
- next-step: Implement source and package payload changes.

## Entry

- timestamp: 2026-06-21T18:45:00+04:00
- task: Add browser and REST verification gates for structured `llms.json`.
- files: `.webtolk/artifacts/architecture/llms-json-universal-implementation-plan-2026-06-21.md`; `.webtolk/logs/task-log.md`; `.webtolk/logs/tool-telemetry.ndjson`.
- tools: PhpStorm MCP dependency probe; shell fallback; apply_patch.
- status: completed
- risks: REST verification may need Joomla API authentication setup on `joomla.local`.
- stage: assurance planning
- next-step: Finish package build/install, then execute browser and REST checks.

## Entry

- timestamp: 2026-06-21T17:08:28+04:00
- task: Recover current `.webtolk` development-flow state and report completed work.
- files: `.webtolk/config/config.yaml`; `.webtolk/rules/axioms.md`; `.webtolk/rules/base.md`; `.webtolk/context/project-context.yaml`; `.webtolk/evolutions/cursor.json`; `.webtolk/artifacts/investigation/status-recovery-2026-06-21.md`; `.webtolk/artifacts/orchestration/stage-decision.md`; `.webtolk/artifacts/orchestration/next-skill-handoff.md`; `.webtolk/logs/*`.
- tools: Serena project activation; Joomla platform contract; Joomla toolkit docs; shell fallback for non-code artifact/document reads and package hash confirmation; apply_patch for required artifact/log updates.
- status: completed
- risks: No fresh browser/runtime verification was rerun during this read-only recovery pass.
- stage: orchestration/investigation
- next-step: Start fresh `intake-scope` for new feature, bugfix, production migration, or release work.

## Entry

- timestamp: 2026-06-20T13:51:40+04:00
- task: Remove toolbar Cancel/cache-cleaner, restore admin menu, remove `Last Generation Result`, package and install.
- files: `administrator/components/com_wtllms/src/View/DocumentEditView.php`; `pkg_wtllms/com_wtllms/admin/src/View/DocumentEditView.php`; form XML copies; language files; manifests/build configs/scripts; `.packages/package-final-fb3c392b/pkg_wtllms_0.1.7.zip`; `.webtolk/artifacts/**`; `.webtolk/logs/*`; `.webtolk/evolutions/cursor.json`.
- tools: apply_patch; PHP lint; XML parse; `rg` guards; shared packager; archive/hash checks; Playwright browser installer and DOM checks; Joomla CLI extension list; shell fallback.
- status: completed
- risks: RegularLabs cache-cleaner toolbar button is third-party injected and is hidden in the component toolbar via inline style; global Joomla header controls are not changed.
- stage: implementation/assurance/release/evolve
- next-step: Use `.packages/package-final-fb3c392b/pkg_wtllms_0.1.7.zip` as the latest verified package.

## Entry

- timestamp: 2026-06-20T13:33:55+04:00
- task: Confirm `parentclass="stack"` for `llms_txt` and analogous main WT LLMs form fields.
- files: `administrator/components/com_wtllms/forms/document.xml`; `pkg_wtllms/com_wtllms/admin/forms/document.xml`; `pkg_wtllms/com_wtllms/admin/forms/forms/document.xml`; `.webtolk/artifacts/orchestration/*`; `.webtolk/logs/*`.
- tools: `rg` guard; PowerShell XML parse; shell fallback; apply_patch for flow/log updates.
- status: completed
- risks: Package rebuild and browser UI verification were not run because the source/package XML state already matched the requested change.
- stage: implementation/assurance
- next-step: Use `release-delivery` only if a new installable ZIP and browser verification are required.

## Entry

- timestamp: 2026-06-20T13:24:40+04:00
- task: Recover current `.webtolk` development-flow state and report completed work.
- files: `.webtolk/config/config.yaml`; `.webtolk/rules/axioms.md`; `.webtolk/rules/base.md`; `.webtolk/context/project-context.yaml`; `.webtolk/evolutions/cursor.json`; `.webtolk/artifacts/investigation/status-recovery-2026-06-20.md`; `.webtolk/artifacts/orchestration/stage-decision.md`; `.webtolk/artifacts/orchestration/next-skill-handoff.md`; `.webtolk/logs/*`.
- tools: Serena project activation; Joomla platform contract; Joomla toolkit docs; PHP toolchain contract; shell fallback for non-code artifact/document reads; apply_patch for required artifact/log updates.
- status: completed
- risks: No runtime/browser verification was rerun during this read-only recovery pass.
- stage: orchestration/investigation
- next-step: Use `release-delivery` if the pending `parentclass="stack"` form XML change must be rebuilt into an installable package and browser-verified.

## Entry

- timestamp: 2026-06-17T12:31:31+04:00
- task: Add `parentclass="stack"` to fields in the main WT LLMs edit zone.
- files: `administrator/components/com_wtllms/forms/document.xml`; `pkg_wtllms/com_wtllms/admin/forms/document.xml`; `pkg_wtllms/com_wtllms/admin/forms/forms/document.xml`; `.webtolk/artifacts/implementation/*`; `.webtolk/artifacts/assurance/*`; `.webtolk/artifacts/orchestration/*`; `.webtolk/logs/*`; `.webtolk/evolutions/cursor.json`.
- tools: PhpStorm MCP file discovery and XML inspections; shell fallback for file reads, XML parse, and `rg` guards; apply_patch.
- status: completed
- risks: Package rebuild and browser installer/UI verification were not rerun in this narrow pass.
- stage: implementation/assurance
- next-step: Use `release-delivery` if this change must be rebuilt into an installable package.

## Entry

- timestamp: 2026-06-17T11:20:52+04:00
- task: Recover current `.webtolk` development-flow state and report completed work.
- files: `.webtolk/config/config.yaml`; `.webtolk/rules/axioms.md`; `.webtolk/rules/base.md`; `.webtolk/context/project-context.yaml`; `.webtolk/config/mcp-registry.global.yaml`; `.webtolk/config/mcp-registry.project.yaml`; `.webtolk/artifacts/investigation/status-recovery-2026-06-17.md`; `.webtolk/artifacts/orchestration/stage-decision.md`; `.webtolk/artifacts/orchestration/next-skill-handoff.md`; `.webtolk/logs/*`; `.webtolk/evolutions/cursor.json`.
- tools: PhpStorm MCP file discovery; Joomla platform contract and local Joomla toolkit docs; PHP toolchain contract; shell fallback for non-code artifact/document reads; apply_patch for required artifact/log updates.
- status: completed
- risks: No runtime/browser verification was rerun during this read-only recovery pass; conclusion is based on persisted `.webtolk` artifacts, logs, package hashes, and prior verification evidence.
- stage: orchestration/investigation
- next-step: Start fresh `intake-scope` for new feature work; current implementation cycle has no pending patches.

## Entry

- timestamp: 2026-06-16T17:30:00+04:00
- task: Add a `Просмотреть` toolbar link to each WT LLMs administrator view.
- files: `administrator/components/com_wtllms/src/View/DocumentEditView.php`; `administrator/components/com_wtllms/src/View/Llmstxt/HtmlView.php`; `administrator/components/com_wtllms/src/View/Llmsfull/HtmlView.php`; `administrator/components/com_wtllms/src/View/Llmsjson/HtmlView.php`; `administrator/components/com_wtllms/language/en-GB/com_wtllms.ini`; package source copies; manifests/build configs/scripts; `.packages/package-final-e8a0f7f3/pkg_wtllms_0.1.5.zip`; `.webtolk/artifacts/**`; `.webtolk/context/project-context.yaml`; `.webtolk/evolutions/cursor.json`; `.webtolk/logs/*`.
- tools: Serena initial instructions and project activation; Joomla platform knowledge; apply_patch; Copy-Item package-source sync; PHP lint; rg guards; shared packager; tar archive checks; Get-FileHash; Playwright browser installer/DOM checks; Joomla CLI extension list; curl frontend checks; shell fallback.
- status: completed
- risks: Shared packager emitted the known Windows stage-cleanup warning after creating a valid ZIP. Direct popup-click verification was attempted, but Playwright MCP transport closed during popup handling; DOM and HTTP target evidence were retained.
- stage: implementation/assurance/release/evolve
- next-step: Use `.packages/package-final-e8a0f7f3/pkg_wtllms_0.1.5.zip` as the latest verified package.

## Entry

- timestamp: 2026-06-16T16:36:00+04:00
- task: Split WT LLMs administrator editing into separate `llms.txt`, `llms-full.txt`, and `llms.json` views/menu items.
- files: `administrator/components/com_wtllms/**`; `pkg_wtllms/com_wtllms/**`; `pkg_wtllms/pkg_wtllms.xml`; `plugins/system/wtmdsitealternateversion/wtmdsitealternateversion.xml`; `.webtolk/build/*.json`; `scripts/build-package.ps1`; `.packages/package-final-bb97450c/pkg_wtllms_0.1.4.zip`; `.webtolk/artifacts/**`; `.webtolk/context/project-context.yaml`; `.webtolk/evolutions/cursor.json`; `.webtolk/logs/*`.
- tools: Serena initial instructions and project activation; Joomla platform knowledge; PhpStorm MCP discovery; apply_patch; Copy-Item package-source sync; PHP lint; XML parse; JSON parse; rg guards; shared packager; tar archive checks; Get-FileHash; Playwright browser installer/admin checks; Joomla CLI extension list; curl frontend checks; shell fallback.
- status: completed
- risks: Shared packager emitted the known Windows stage-cleanup warning after creating valid ZIPs. First `0.1.4` build was installer-invalid because package manifest used source layout; fixed and superseded by final package `package-final-bb97450c`.
- stage: implementation/assurance/release/evolve
- next-step: Use `.packages/package-final-bb97450c/pkg_wtllms_0.1.4.zip` as the latest verified package.

## Entry

- timestamp: 2026-06-16T16:05:00+04:00
- task: Remove unnecessary `alias`, `state`, and `language` fields from the `com_wtllms` singleton document form.
- files: `administrator/components/com_wtllms/forms/document.xml`; `administrator/components/com_wtllms/src/Model/DocumentModel.php`; `pkg_wtllms/com_wtllms/admin/forms/document.xml`; `pkg_wtllms/com_wtllms/admin/forms/forms/document.xml`; `pkg_wtllms/com_wtllms/admin/src/Model/DocumentModel.php`; manifests/build configs/scripts; `.packages/package-final-f8d2cbb6/pkg_wtllms_0.1.3.zip`; `.webtolk/artifacts/**`; `.webtolk/context/project-context.yaml`; `.webtolk/evolutions/cursor.json`; `.webtolk/logs/*`.
- tools: Serena initial instructions and project activation; PhpStorm MCP discovery; apply_patch; PHP lint; XML parse; rg guard searches; shared packager; tar archive checks; Get-FileHash; Playwright browser installer/admin checks; Joomla CLI extension list; curl frontend checks; shell fallback.
- status: completed
- risks: Shared packager emitted the known Windows stage-cleanup warning after creating a valid ZIP; archive/hash/browser/runtime checks passed.
- stage: implementation/assurance/release/evolve
- next-step: Use `.packages/package-final-f8d2cbb6/pkg_wtllms_0.1.3.zip` as the latest verified package.

## Entry

- timestamp: 2026-06-16T15:30:03+04:00
- task: Review third-party `com_llmstxt` archive dropped into `.webtolk/tmp`.
- files: `.webtolk/tmp/com_llms.zip`; `.webtolk/tmp/com_llmstxt-review/**`; `.webtolk/artifacts/investigation/com-llmstxt-review-2026-06-16.md`; `.webtolk/logs/*`
- tools: Serena pattern search; shell fallback for ZIP listing/extraction, PHP lint, XML parse, and source inspection; apply_patch for artifact/log updates.
- status: completed
- risks: Review was static/read-only; component was not installed on the Joomla stand because the task was to inspect usefulness, not test deployment.
- stage: investigation
- next-step: Treat `com_llmstxt` as a reference for future `llms-full.txt`, menu-derived links, editor help, preview, and backup features.

## Entry

- timestamp: 2026-06-16T14:52:15+04:00
- task: Verify whether `pkg_wtllms 0.1.2` is factually implemented and close required `.webtolk` artifacts.
- files: `pkg_wtllms/**`; `administrator/components/com_wtllms/**`; `plugins/system/wtmdsitealternateversion/**`; `.webtolk/build/*.json`; `scripts/build-package.ps1`; `.packages/package-final-75945df0/pkg_wtllms_0.1.2.zip`; `.webtolk/artifacts/**`; `.webtolk/context/project-context.yaml`; `.webtolk/evolutions/cursor.json`; `.webtolk/logs/*`.
- tools: Serena activation and pattern search; Joomla platform contract and local Joomla toolkit docs; local Joomla 6.1 `PackageAdapter`; PHP lint; XML parse; tar archive listing; SHA256; Playwright browser installer/admin smoke; curl frontend checks; Joomla CLI extension list; shell fallback; apply_patch.
- status: completed
- risks: Direct installer API helper for the unpacked `0.1.2` folder failed on this Windows stand with cache/plugin-class errors, but browser installer passed and installed extension metadata confirms `0.1.2`.
- stage: assurance/release/evolve
- next-step: Use `.packages/package-final-75945df0/pkg_wtllms_0.1.2.zip` as the latest verified package; start fresh intake for new work.

## Entry

- timestamp: 2026-06-16T14:38:00+04:00
- task: Recover current `.webtolk` development-flow state after fresh `0.1.2` package artifacts appeared.
- files: `.webtolk/config/config.yaml`; `.webtolk/rules/axioms.md`; `.webtolk/rules/base.md`; `.webtolk/context/project-context.yaml`; `.webtolk/artifacts/investigation/status-recovery-2026-06-16.md`; `.webtolk/artifacts/orchestration/stage-decision.md`; `.webtolk/artifacts/orchestration/next-skill-handoff.md`; `.webtolk/logs/*`; `.webtolk/evolutions/cursor.json`; `.packages/package-final-75945df0/pkg_wtllms_0.1.2.zip`; source manifests.
- tools: Serena initial instructions and project activation; Joomla platform contract and local Joomla toolkit docs; shell fallback for non-code artifact, package, archive, hash, and manifest inspection; apply_patch for required artifact/log updates.
- status: completed
- risks: Superseded by the 2026-06-16T14:52:15 verification entry. At this earlier checkpoint the flat child-folder package layout had not yet been checked against Joomla `PackageAdapter` or browser-verified.
- stage: orchestration/investigation
- next-step: Treat `0.1.1` as the latest completed release. Route `0.1.2` to intake/repair before delivery.

## Entry

- timestamp: 2026-05-30T08:21:42+04:00
- task: Rename the project-local development-flow package root from the legacy hidden root to `.webtolk`.
- files: `development-flow-package-plan.md`; `.webtolk/README.md`; `.webtolk/context/project-context.yaml`; `.webtolk/context/project-context.template.yaml`; `.webtolk/context/joomla-extension.project-context.template.yaml`; `.webtolk/rules/toolchain/README.md`; `.webtolk/rules/toolchain/php.contract.yaml`; `.webtolk/rules/toolchain/javascript.contract.yaml`; `.webtolk/logs/task-log.md`; `.webtolk/logs/verification-log.md`
- tools: Serena/PHPStorm discovery attempted first; shell fallback for filesystem inspection and directory move; apply_patch for targeted text edits.
- status: completed
- risks: The workspace root is not a git repository, so no git diff/status evidence is available from this root.
- stage: implementation
- next-step: Re-run textual and path checks before delivery.

## Entry

- timestamp: 2026-06-15T15:25:00+04:00
- task: Migrate this project-local development-flow root from `.agents` to `.webtolk`.
- files: `.agents.backup-20260615-151751/**`; `.webtolk/**`; `phing.xml`; `.serena/memories/*.md`
- tools: PhpStorm MCP for project search and excluded-file inventory; PowerShell for backup, skeleton copy, and filesystem-only cleanup; apply_patch for targeted text fixes.
- status: completed
- risks: Original `.agents` and backup remain intentionally for rollback until explicit cleanup approval.
- stage: migration
- next-step: Delete the legacy `.agents` and backup only after explicit user confirmation.

## Entry

- timestamp: 2026-06-15T15:45:00+04:00
- task: Audit old `.agents`, backup, new `.webtolk`, and skeleton for migration completeness.
- files: `.agents/**`; `.agents.backup-20260615-151751/**`; `.webtolk/**`; `E:/.agents/new-development-flow/.webtolk/**`; `.webtolk/artifacts/investigation/flow-migration-audit-2026-06-15.md`
- tools: PhpStorm MCP for project file discovery and active-reference checks; PowerShell for path/hash/file-set comparisons; apply_patch for audit artifact.
- status: completed
- risks: New skeleton drops the old active `platform-readiness` gate from base rules unless restored deliberately as a project overlay/rule.
- stage: investigation
- next-step: Decide whether to keep new skeleton policy or restore the stricter old Joomla/platform readiness gate.

## Entry

- timestamp: 2026-06-15T15:55:00+04:00
- task: Restore mandatory Joomla/platform development-flow discipline in active `.webtolk`.
- files: `.webtolk/rules/base.md`; `.webtolk/config/config.yaml`; `.webtolk/config/runtime.schema.json`; `.webtolk/artifacts/investigation/flow-migration-audit-2026-06-15.md`
- tools: PhpStorm MCP for targeted search; PowerShell read-only schema inspection; apply_patch for contract edits.
- status: completed
- risks: `.webtolk` now intentionally diverges from the bare skeleton to preserve this Joomla plugin project's stricter rules.
- stage: implementation
- next-step: Verify that platform-readiness, global templates and project-local root references resolve as active policy.

## Entry

- timestamp: 2026-06-15T16:05:00+04:00
- task: Repeat migration audit after restoring Joomla/platform discipline.
- files: `.agents/**`; `.agents.backup-20260615-151751/**`; `.webtolk/**`; `.webtolk/artifacts/investigation/flow-migration-audit-2026-06-15.md`
- tools: PhpStorm MCP for active-reference and policy searches; PowerShell for hash/file-set comparisons and JSON validation; apply_patch for audit report update.
- status: completed
- risks: No missing historical files found; `.webtolk` intentionally has one extra audit report and active Joomla policy overrides over the bare skeleton.
- stage: assurance
- next-step: Keep `.agents` and backup until owner approves cleanup.

## Entry

- timestamp: 2026-06-15T16:20:00+04:00
- task: Confirm cleanup of legacy project-local flow roots after owner deletion.
- files: `.agents`; `.agents.backup-20260615-151751`; `.webtolk/**`
- tools: PhpStorm MCP `list_directory_tree` and `search_file` checks.
- status: completed
- risks: None for flow-root cleanup; `.webtolk` remains present and old local roots are absent.
- stage: release
- next-step: Use `.webtolk` as the only project-local development-flow root.

## Entry

- timestamp: 2026-06-15T16:25:00+04:00
- task: Recover current project state from `.webtolk` development-flow artifacts and reload Joomla platform knowledge.
- files: `.webtolk/config/config.yaml`; `.webtolk/rules/axioms.md`; `.webtolk/rules/base.md`; `.webtolk/context/project-context.yaml`; `.webtolk/artifacts/**`; `.webtolk/logs/**`; `.webtolk/evolutions/cursor.json`
- tools: Serena activation and instruction load; Context7 `/joomla/manual`; shell fallback for artifact reads and filesystem/package presence checks; apply_patch for artifact/log updates.
- status: completed
- risks: Git status cannot be used because this workspace root is not a git repository; current conclusion is based on `.webtolk` artifacts and filesystem evidence.
- stage: orchestration
- next-step: Start a fresh intake if the owner asks for new plugin work; otherwise no active implementation task remains.

## Entry

- timestamp: 2026-06-15T16:35:00+04:00
- task: Inspect external `llms.json` sample and record package/component generation requirements.
- files: `.webtolk/artifacts/intake/scope.md`; `.webtolk/artifacts/domain/decision-log.md`; `.webtolk/artifacts/architecture/architecture.md`; `.webtolk/artifacts/architecture/implementation-plan.md`; `.webtolk/logs/task-log.md`; `.webtolk/logs/agent-log.md`; `.webtolk/logs/verification-log.md`; `.webtolk/logs/tool-telemetry.ndjson`
- tools: curl fallback for `http://sinay-s.ru/llms.json` after browser fetch failed; apply_patch for artifact updates.
- status: completed
- risks: External sample is a point-in-time observation from 2026-06-15 and may change later.
- stage: architecture
- next-step: Wait for owner approval before code changes.

## Entry

- timestamp: 2026-06-15T16:24:46+04:00
- task: Design `com_wtllms` admin form as large sections with nested subforms and shared link blocks.
- files: `.webtolk/artifacts/architecture/architecture.md`; `.webtolk/artifacts/architecture/implementation-plan.md`; `.webtolk/artifacts/domain/decision-log.md`; `.webtolk/logs/task-log.md`; `.webtolk/logs/agent-log.md`
- tools: shell fallback for artifact reads; apply_patch for artifact updates.
- status: completed
- risks: Exact Joomla XML subform implementation still needs validation during implementation, especially nested subforms and dynamic intent selectors.
- stage: architecture
- next-step: Do not edit code until owner approves implementation.

## Entry

- timestamp: 2026-06-15T16:39:20+04:00
- task: Correct MVP boundary for `llms.txt`, `llms.json`, and `llms-full.txt`.
- files: `.webtolk/artifacts/intake/scope.md`; `.webtolk/artifacts/architecture/architecture.md`; `.webtolk/artifacts/architecture/implementation-plan.md`; `.webtolk/artifacts/domain/decision-log.md`; `.webtolk/logs/task-log.md`; `.webtolk/logs/agent-log.md`; `.webtolk/logs/tool-telemetry.ndjson`
- tools: shell fallback for artifact reads; apply_patch for artifact updates.
- status: completed
- risks: Raw JSON header/footer need validation UX during implementation so invalid JSON cannot silently generate a broken file.
- stage: architecture
- next-step: Wait for implementation approval; code remains untouched.

## Entry

- timestamp: 2026-06-15T16:44:50+04:00
- task: Assemble final technical specification for package `pkg_wtllms`.
- files: `.webtolk/artifacts/architecture/technical-specification.md`; `.webtolk/artifacts/intake/scope.md`; `.webtolk/logs/task-log.md`; `.webtolk/logs/agent-log.md`
- tools: shell fallback for reading current flow artifacts; apply_patch for specification and log updates.
- status: completed
- risks: Specification is implementation-ready but still requires validation of exact Joomla subform XML behavior during coding.
- stage: architecture
- next-step: Start implementation only after owner approval.

## Entry

- timestamp: 2026-06-15T18:16:00+04:00
- task: Implement and verify Joomla package `pkg_wtllms`.
- files: `pkg_wtllms/**`; `administrator/components/com_wtllms/**`; `plugins/system/wtmdsitealternateversion/**`; `.webtolk/build/*.json`; `scripts/build-package.ps1`; `.webtolk/artifacts/**`; `.webtolk/context/project-context.yaml`
- tools: Joomla platform knowledge; Context7 `/joomla/manual`; local Joomla core 5.4.5/6.1.0; Serena activation with fallback; PhpStorm MCP reads; Playwright browser installer/admin checks; shell fallback for lint/build/curl/DB evidence; apply_patch.
- status: completed
- risks: Shared packager and Joomla CLI installer both have Windows cleanup issues; browser installer and archive content checks were used as authoritative verification.
- stage: assurance/release/evolve
- next-step: Optional follow-up only: add Russian language files, stats plugin, or `llms-full.txt` when requested.

## Entry

- timestamp: 2026-06-16T11:02:58+04:00
- task: Recover current `.webtolk` development-flow state and report completed work.
- files: `.webtolk/config/config.yaml`; `.webtolk/rules/axioms.md`; `.webtolk/rules/base.md`; `.webtolk/context/project-context.yaml`; `.webtolk/artifacts/**`; `.webtolk/logs/**`; `.webtolk/evolutions/cursor.json`; `.packages/package-final-0d90ba52/pkg_wtllms_0.1.0.zip`; `.webtolk/artifacts/investigation/status-recovery-2026-06-16.md`
- tools: Serena initial instructions and project activation; Joomla platform knowledge; Context7 `/joomla/manual`; PhpStorm MCP dependency probe; shell fallback for artifact, archive, and filesystem status reads; apply_patch for required artifact/log updates.
- status: completed
- risks: Serena symbol extraction is unavailable in this repo session (`Active languages: []`); workspace root is not a git repository, so status is based on `.webtolk`, archive, and runtime evidence.
- stage: investigation
- next-step: Start fresh intake for new requested work; current implementation cycle has no pending patches.

## Entry

- timestamp: 2026-06-16T11:16:08+04:00
- task: Rebuild `pkg_wtllms` package with current manifest date and WebTolk author metadata.
- files: `pkg_wtllms/pkg_wtllms.xml`; `administrator/components/com_wtllms/wtllms.xml`; `plugins/system/wtmdsitealternateversion/wtmdsitealternateversion.xml`; `pkg_wtllms/packages/*.zip`; `.packages/package-final-c9c5c279/pkg_wtllms_0.1.0.zip`; `.packages/pkg_wtllms_0.1.0.zip`; `.webtolk/**`
- tools: `scripts/build-package.ps1`; `tar`; `Expand-Archive`; `Get-FileHash`; shell fallback; apply_patch.
- status: completed
- risks: Shared packager again emitted Windows cleanup warnings after creating valid ZIPs; archive existence, hash, listing, and manifest extraction checks passed.
- stage: release
- next-step: Use `.packages/package-final-c9c5c279/pkg_wtllms_0.1.0.zip` or canonical `.packages/pkg_wtllms_0.1.0.zip` for the rebuilt package.

## Entry

- timestamp: 2026-06-16T11:40:00+04:00
- task: Investigate `llms.txt` DB/file drift info field and Joomla template override scanner reuse.
- files: `administrator/components/com_wtllms/src/Model/DocumentModel.php`; `administrator/components/com_wtllms/forms/document.xml`; `administrator/components/com_wtllms/tmpl/document/edit.php`; `E:/.agents/docs/Joomla-core/6.x/6.1.0/administrator/components/com_templates/**`; `E:/.agents/docs/Joomla-core/6.x/6.1.0/plugins/installer/override/**`; `.webtolk/artifacts/investigation/llms-txt-db-file-drift-info-field-2026-06-16.md`
- tools: Serena pattern search; shell fallback for Joomla core and project file reads; apply_patch for investigation artifact and logs.
- status: completed
- risks: No code changed. The conclusion is based on Joomla 6.1.0 local core sources.
- stage: investigation
- next-step: If approved, implement a component-owned status check rather than reusing `com_templates` storage/events.

## Entry

- timestamp: 2026-06-16T11:42:29+04:00
- task: Implement and fully test `llms.txt` DB/file drift status for `pkg_wtllms`.
- files: `administrator/components/com_wtllms/src/Model/DocumentModel.php`; `administrator/components/com_wtllms/src/View/Document/HtmlView.php`; `administrator/components/com_wtllms/tmpl/document/edit.php`; `administrator/components/com_wtllms/language/en-GB/com_wtllms.ini`; `pkg_wtllms/pkg_wtllms.xml`; `administrator/components/com_wtllms/wtllms.xml`; `plugins/system/wtmdsitealternateversion/wtmdsitealternateversion.xml`; `.webtolk/build/*.json`; `scripts/build-package.ps1`; `.webtolk/rules/base.md`; `.packages/package-final-a4a64fa2/pkg_wtllms_0.1.1.zip`; `.webtolk/artifacts/**`
- tools: apply_patch; PHP lint; XML parse; shared packager; tar; Get-FileHash; Playwright browser install/admin checks; curl frontend checks; Joomla CLI extension list; shell fallback; temporary `.webtolk/tmp/wtllms-stand-state.php` test helper.
- status: completed
- risks: Shared packager emitted known Windows cleanup warnings after creating valid ZIPs. The unreadable-file status was not forced on Windows; missing, different, and in-sync states were browser-verified.
- stage: implementation/assurance/release/evolve
- next-step: Use `.packages/package-final-a4a64fa2/pkg_wtllms_0.1.1.zip` for delivery.

## Entry

- timestamp: 2026-06-16T11:48:00+04:00
- task: Normalize release patch artifact headings after the completed `0.1.1` test cycle.
- files: `.webtolk/artifacts/release/patch.md`; `.webtolk/logs/task-log.md`
- tools: apply_patch; shell fallback for artifact validation.
- status: completed
- risks: None; historical `0.1.0` and current `0.1.1` facts were preserved.
- stage: release
- next-step: Deliver the verified `0.1.1` package summary to the owner.

## Entry

- timestamp: 2026-06-16T13:47:10+04:00
- task: Recover current `.webtolk` development-flow state, reload Joomla platform knowledge, and report completed work.
- files: `.webtolk/config/config.yaml`; `.webtolk/rules/axioms.md`; `.webtolk/rules/base.md`; `.webtolk/context/project-context.yaml`; `.webtolk/artifacts/investigation/status-recovery-2026-06-16.md`; `.webtolk/artifacts/orchestration/stage-decision.md`; `.webtolk/artifacts/orchestration/next-skill-handoff.md`; `.webtolk/artifacts/release/*`; `.webtolk/artifacts/assurance/browser-verification-report.md`; `.webtolk/artifacts/evolve/evolution-report.md`; `.webtolk/logs/*`; `.webtolk/evolutions/cursor.json`; `.packages/*`
- tools: Serena initial instructions and project activation; Joomla platform contract and local Joomla toolkit docs; shell fallback for `.webtolk`, package, archive, and manifest inspection; apply_patch for required artifact/log updates.
- status: completed
- risks: Superseded by the 2026-06-16T14:52:15 verification entry. At this earlier checkpoint PhpStorm MCP file-navigation tools were not exposed and `0.1.2` had not yet been flow-verified.
- stage: orchestration/investigation
- next-step: Superseded by verified `0.1.2`; start fresh intake for new work.

## Entry

- timestamp: 2026-06-20T14:31:20+04:00
- task: Group `llms.json` section and link subforms with Joomla core `groupByFieldset`, package, and install on the test stand.
- files: `administrator/components/com_wtllms/forms/document.xml`; `pkg_wtllms/com_wtllms/admin/forms/document.xml`; `pkg_wtllms/com_wtllms/admin/forms/forms/document.xml`; `administrator/components/com_wtllms/language/en-GB/com_wtllms.ini`; `pkg_wtllms/com_wtllms/admin/language/en-GB/com_wtllms.ini`; `administrator/components/com_wtllms/src/View/DocumentEditView.php`; `pkg_wtllms/com_wtllms/admin/src/View/DocumentEditView.php`; package/component/plugin manifests; `.webtolk/build/*.json`; `scripts/build-package.ps1`; `.webtolk/artifacts/**`; `.webtolk/context/project-context.yaml`; `.webtolk/evolutions/cursor.json`.
- tools: Serena initial instructions and project activation; local Joomla core documentation for `SubformField::groupByFieldset`; apply_patch; XML parse; version/content `rg`; shared packager; tar extraction; Get-FileHash; Playwright installer and DOM checks; Joomla CLI extension list and cache clean; shell fallback.
- status: completed
- risks: Shared packager emitted the known Windows stage-cleanup warning after creating a valid ZIP. Playwright lost execution context during installer submit navigation, so installed metadata and post-install DOM checks are retained as authoritative evidence. The first `0.1.8` archive was superseded by the final rebuild after toolbar cache visibility verification.
- stage: implementation/assurance/release/evolve
- next-step: Use `.packages/package-final-cdbbb7d8/pkg_wtllms_0.1.8.zip` for delivery.
## 2026-06-21T18:56:00+04:00 - Safety rule added for OS permission blockers
- Task: record user rule for serious OS permission/destructive blockers.
- Files: `.webtolk/rules/base.md`, `.webtolk/logs/task-log.md`, `.webtolk/logs/agent-log.md`.
- Tools: PhpStorm MCP inspection, shell fallback, apply_patch.
- Status: added Safety Stop Discipline to project base rules.
- Follow-up: continue Joomla stand install/tests only within explicit extension scope; stop and report if broader ACL/OS remediation is required.

## 2026-06-21T18:58:00+04:00 - Joomla browser-admin preference recorded
- Task: record user preference for Joomla stand operations.
- Files: `.webtolk/rules/base.md`, `.webtolk/logs/task-log.md`, `.webtolk/logs/agent-log.md`.
- Tools: Playwright MCP, apply_patch.
- Status: added Joomla Stand Operation Preference: use administrator browser UI first for install/update/uninstall; CLI is a recorded fallback.
- Follow-up: current browser admin URL returns `503 - Сервис недоступен`; investigate as browser-path blocker before changing stand state further.

## 2026-06-21T19:00:00+04:00 - Joomla stand browser path blocked by PHP FastCGI
- Task: check restarted local server and continue browser-admin installation/testing.
- Files: `E:\OSPanel\logs\PHP-8.3.log`, `E:\OSPanel\logs\Apache\apache_error.log`, `E:\OSPanel\home\joomla.local\.osp\project.ini`.
- Tools: Playwright MCP, curl.exe, read-only shell diagnostics.
- Status: blocked. `http://joomla.local/` and `/administrator/index.php` return HTTP 503. Apache is running, but `PHP-8.3.log` reports `Cannot bind/listen socket - [9] Bad file descriptor` and `Couldn't create FastCGI listen socket on port 127.0.1.39:9000`.
- Follow-up: wait for user to fix/restart OSPanel/PHP runtime. Do not install `pkg_wtllms 0.1.9` through fallback CLI or manual file copy while browser admin path is unavailable.

## 2026-06-22T08:10:27+04:00 - Development-flow status recovery
- Task: reload `.webtolk` flow state, Joomla platform knowledge, and current handoff point.
- Files: `.webtolk/artifacts/investigation/status-recovery-2026-06-22.md`, `.webtolk/config/config.yaml`, `.webtolk/rules/axioms.md`, `.webtolk/rules/base.md`, `.webtolk/context/project-context.yaml`, `.webtolk/skills/flow-orchestrator/README.md`, `.webtolk/skills/flow-orchestrator/contract.yaml`, `.webtolk/evolutions/cursor.json`, `.webtolk/artifacts/orchestration/stage-decision.md`, `.webtolk/artifacts/orchestration/next-skill-handoff.md`, `.webtolk/artifacts/implementation/changed-files.md`, `.webtolk/artifacts/assurance/test-cases.md`.
- Tools: Serena activation, Joomla platform contract and local Joomla toolkit docs, shell fallback for artifact/package reads, apply_patch for recovery artifact and log updates.
- Status: completed. Current active stage is `assurance` for `pkg_wtllms 0.1.9`; latest package hash is `FD0C8E92BF569D28C3FAE31079D6CE64678A38D4E8752AEAC08DB1F4A6FBAACD`.
- Follow-up: execute REST/API checks, schema descriptor check, and component log evidence before `0.1.9` release/evolve closure.

## 2026-06-22T08:29:10+04:00 - Browser and REST API assurance
- Task: run browser, frontend, REST Basic Auth, schema descriptor, CRUD, cleanup, and component-log checks for `pkg_wtllms 0.1.9`.
- Files: `.webtolk/artifacts/assurance/test-cases.md`, `.webtolk/artifacts/assurance/browser-verification-report.md`, `.webtolk/artifacts/assurance/review-findings.md`, `.webtolk/artifacts/orchestration/stage-decision.md`, `.webtolk/artifacts/orchestration/next-skill-handoff.md`, `.webtolk/logs/task-log.md`, `.webtolk/logs/agent-log.md`, `.webtolk/logs/verification-log.md`.
- Tools: Playwright MCP; PhpStorm MCP file/index tools; curl.exe and PowerShell `Invoke-WebRequest` for HTTP evidence; read-only MariaDB CLI fallback because PhpStorm MCP database connections were unavailable; apply_patch.
- Status: passed-with-open-risk. Browser/admin/frontend/REST functional checks passed; REST response bodies are valid JSON but Basic Auth responses use `Content-Type: text/html; charset=UTF-8`.
- Follow-up: decide whether to fix REST MIME type before release-delivery.

## 2026-06-22T08:51:38+04:00 - Edit form main-card layout correction
- Task: fix owner finding that settings fieldsets looked visually poor because `.main-card` was applied too deeply around edit forms.
- Files: `administrator/components/com_wtllms/tmpl/profile/edit.php`; `administrator/components/com_wtllms/tmpl/intent/edit.php`; `administrator/components/com_wtllms/tmpl/page/edit.php`; `administrator/components/com_wtllms/tmpl/_document_edit.php`; matching `pkg_wtllms/com_wtllms/admin/tmpl/**` copies; `.webtolk/artifacts/**`; `.webtolk/context/project-context.yaml`; `.webtolk/logs/**`.
- Tools: PhpStorm MCP inspections; PHP lint; `rg` source/package guard; shared package build; archive content checks; browser Joomla installer; browser DOM verification; Joomla CLI installed metadata; apply_patch.
- Status: passed-with-open-risk. Edit forms no longer wrap `fieldset.options-form` in `.main-card`; list views retain `.main-card table.table`; package `.packages/package-final-3bc2d8e1/pkg_wtllms_0.1.9.zip` SHA256 `AD3010CA9F8F8FDCADDFBD464BCAC74BADF7CA24CD5B2C32F708A2C4E8D86EBC` is installed and verified.
- Follow-up: decide whether to fix REST MIME type before release-delivery.

## 2026-06-22T09:25:00+04:00 - Link source switchers and local Joomla knowledge rule
- Task: replace link source selectors with `Use Menu Item` switchers everywhere links are entered; normalize relative manual URLs; use Joomla APIs and local Joomla knowledge first.
- Files: document/profile/page form XML; `DocumentModel.php`; `JsonBuilderService.php`; page model/table/list files; SQL install/update `0.1.10.sql`; installer script; package payload copies; REST profile/pages controllers; manifests/build configs/scripts; `.webtolk/rules/base.md`; `.webtolk/artifacts/**`; `.webtolk/context/project-context.yaml`; `.webtolk/evolutions/cursor.json`; `.webtolk/logs/**`.
- Tools: local Joomla 6.1 source/docs; PhpStorm MCP symbol/search/inspection; PHP lint; XML parse; source/package guards; shared package build; archive checks; browser Joomla installer; browser DOM checks; REST Basic Auth; frontend `/llms.json` checks; apply_patch.
- Status: passed. Package `.packages/package-final-4a1c94f7/pkg_wtllms_0.1.10.zip` SHA256 `FF00D25042DCF7B05D100E783B535FE8B5CE84C73E2C0A7A253E9B173EDBD354` is built, browser-installed, and verified.
- Follow-up: no Joomla core change is in scope. REST response bodies are valid JSON; MIME header observation remains outside this extension task unless an extension-local Joomla-supported API path is found later.

## 2026-06-22T10:20:00+04:00 - Language constants and Plugininfo
- Task: implement English/Russian language constants throughout component and plugins, add global `PlugininfoField`, remove WebTolk metadata and monument examples except copied Plugininfo template.
- Files: component forms/languages/models/services/API payload; system and webservices plugin manifests/languages/fields; package payload copies; package/root languages; build configs; build script; `.webtolk` artifacts.
- Tools: PhpStorm MCP file discovery and inspections; global template `E:\.agents\templates\files\PlugininfoField\PlugininfoField.php`; PHP lint; XML parse; language-key parity script; archive/hash checks; shared packager.
- Status: passed static/package assurance. Package `.packages/package-final-030380a8/pkg_wtllms_0.1.11.zip` SHA256 `69D85B5BBE4E9EBCF54DF47E67F43BE4ED9D416E117C3BCA72124126912F5F67` is built.
- Follow-up: run Joomla browser install/update as the next runtime gate if release closure is required.

## 2026-06-23T14:47:40+04:00 - API cleanup investigation plan
- Task: analyze the next `/api` cleanup step against Joomla core canons before removing more classes or methods.
- Files: `plg_webservices_wtllms/src/Extension/Wtllms.php`; `com_wtllms/api/src/Controller/*`; `.webtolk/artifacts/investigation/*`; `.webtolk/artifacts/orchestration/*`.
- Tools: PhpStorm MCP project search; local Joomla platform contract/toolkit docs; Context7 official Joomla manual; shell fallback for shared-doc reads and timestamps.
- Status: investigation updated. Broad `/api` deletion is deferred; next step is route/task matrixing and selective dead-surface removal only.
- Follow-up: continue with a source-level matrix of active routes, API entry methods, and reused administrator model methods, then run static and `joomla.local` REST regression after any further cleanup.

## 2026-06-22T13:46:00+04:00 - REST llms.txt save endpoint
- Task: add endpoint for saving `llms.txt` through REST API with Basic Auth.
- Files: `api/components/com_wtllms/src/Controller/DocumentController.php`; `pkg_wtllms/com_wtllms/api/src/Controller/DocumentController.php`; webservices route files; schema descriptor files; component language files; package manifests/build configs; `.webtolk` artifacts and logs.
- Tools: local Joomla platform knowledge; Serena; PhpStorm MCP search/inspection; PHP lint; shared packager; archive checks; Playwright browser installer; Joomla CLI metadata; `curl.exe` REST Basic Auth.
- Status: passed. Package `.packages/package-final-425bd43e/pkg_wtllms_0.1.15.zip` SHA256 `18C31E75B9DD924BF8BBA8D09768FA9ADDF0052C1CE7831082AB18CC599DFFE5` is browser-installed on `joomla.local`.
- Follow-up: root `/llms.txt` file writing still uses the existing Generate Files workflow; this endpoint saves the persisted DB content.

## 2026-06-22T15:36:00+04:00 - REST/admin llms.txt singleton sync
- Task: investigate why REST-saved `llms.txt` did not appear in the admin form and fix the data path.
- Files: REST `DocumentController.php`; admin `DisplayController.php`; admin `DocumentModel.php`; matching package payload copies; manifests/build configs; `.webtolk` artifacts and logs.
- Tools: Serena; PhpStorm MCP search/inspection; local Joomla source/docs; MariaDB read-only SELECT; PHP lint; shared packager; archive checks; Playwright browser installer/form checks; REST Basic Auth.
- Status: passed. Package `.packages/package-final-61590339/pkg_wtllms_0.1.18.zip` SHA256 `8BF6B9EA2EA45E5CF9E9D766A4112C27F0A05BCB50CB463C29ADE549A6D6900A` is browser-installed on `joomla.local`.
- Follow-up: current DB `id=1` contains the REST sync marker and root `/llms.txt` still contains the older generated demo file until Generate Files is run.

## 2026-06-23T16:56:16+04:00 - Audit points 9, 11, and 12
- Task: return public URLs from document generation, remove `last_generation_result`, and fix generated URL normalization through Joomla routing without introducing DTOs.
- Files: administrator `DocumentModel.php`; administrator `JsonBuilderService.php`; administrator `TxtBuilderService.php`; new `PublicUrlService.php`; API `DocumentModel.php`; install SQL; schema descriptor; build manifests/configs; `.webtolk` artifacts.
- Tools: Serena activation/memories; PhpStorm MCP project search; local Joomla platform/core docs already loaded; PHP lint; direct shared packager CLI; Playwright browser installer/admin flow; Joomla CLI metadata; REST/public `curl.exe` checks.
- Status: passed. Package `.packages/package-final-direct-0.1.27/pkg_wtllms_0.1.27.zip` SHA256 `2593DB397167AE68357748193CC847A4706D522D29C5FB30F7E012DDDBF580FE` is browser-installed on `joomla.local`.
- Follow-up: audit point 10 remains open; audit point 13 is deferred by owner instruction.

## 2026-06-22T16:41:00+04:00 - REST generate endpoints for llms.txt and llms.json
- Task: add REST API generation endpoints for root `llms.txt` and `llms.json`; do not implement `llms-full.txt` generation yet.
- Files: REST `DocumentController.php`; webservices route files; schema descriptor files; language constants; package payload copies; manifests/build configs; `.webtolk` artifacts and logs.
- Tools: local Joomla platform contract and REST docs; PhpStorm MCP search/inspection; PHP lint; shared packager; archive checks; Playwright browser installer; Joomla CLI installed metadata; REST Basic Auth via `curl.exe`; frontend file checks; PHP `json_decode`.
- Status: passed. Package `.packages/package-final-2eba9e1d/pkg_wtllms_0.1.20.zip` SHA256 `A459C358D34FE6C3662F6DB49288AE56E59B584FED7DF796FC020A1EB4A892E4` is browser-installed on `joomla.local`.
- Follow-up: `llms-full.txt` REST generation remains intentionally out of scope.

## 2026-06-22T18:25:00+04:00 - REST llms.json AI-agent schema endpoint
- Task: add a REST endpoint that describes the `llms.json` data schema for AI agents, including what to fill and why.
- Files: REST `JsonController.php`; webservices route files; schema descriptor service; package payload copies; manifests/build configs; `.webtolk` artifacts and logs.
- Tools: local Joomla platform contract and REST docs; Serena; PhpStorm MCP search/inspection; PHP lint; shared packager; archive checks; Playwright browser installer; Joomla CLI installed metadata; REST Basic Auth via `curl.exe`; PHP `json_decode`.
- Status: passed. Package `.packages/package-final-a5dace7e/pkg_wtllms_0.1.21.zip` SHA256 `0BD921CC0B1BF8D65DA5FDCF669D66095BEC385BBE3BFB5ED10E980BD03CACEA` is browser-installed on `joomla.local`.
- Follow-up: REST MIME header still reports `text/html` for valid JSON bodies, same as previous REST endpoints.

## 2026-06-22T18:45:00+04:00 - Public REST llms.json AI-agent schema
- Task: make `GET /api/index.php/v1/wtllms/llms.json/schema` public while keeping other REST endpoints protected.
- Files: source/package webservices route files; manifests/build configs/scripts; `.webtolk` artifacts and logs.
- Tools: local Joomla REST docs; Serena; PhpStorm MCP inspection; PHP lint; shared packager; archive/hash checks; Playwright browser installer; Joomla CLI installed metadata; unauthenticated REST checks.
- Status: passed. Package `.packages/package-final-34303f65/pkg_wtllms_0.1.22.zip` SHA256 `218094A3BCA25C302F7F3B806C92FBBDB73E948192010BAE40BC393B712CD60D` is browser-installed on `joomla.local`.
- Follow-up: none for public route scope.

## 2026-06-23T17:14:47+04:00 - llms-full temporary stub
- Task: replace the current `llmsfull` manual workflow with a temporary placeholder in view/MVC because the final `llms-full.txt` workflow will be redesigned separately.
- Files: `admin/src/View/DocumentEditView.php`; `admin/src/View/Llmsfull/HtmlView.php`; `admin/tmpl/llmsfull/edit.php`; `admin/src/Controller/DocumentController.php`; `admin/src/Service/TxtBuilderService.php`; administrator/API `DocumentModel.php`; language files; `.webtolk` artifacts.
- Tools: local Joomla platform rules already loaded; PhpStorm MCP search; targeted shell reads; PHP lint.
- Status: implemented and statically verified.
- Follow-up: package was built and installed on `joomla.local`; next runtime check is the generated `/llms-full.txt` stub content after an intentional generation run.

## 2026-06-28T14:53:31+04:00 - Import submenu order and installer-script verification
- Task: confirm that the `Import` submenu stays last under `llms.json` via manifest order only, and that `script.php` no longer forces ordering after the user's request to remove extra installer actions.
- Files: `com_wtllms/wtllms.xml`; `com_wtllms/script.php`; `.webtolk/artifacts/assurance/browser-verification-report.md`; `.webtolk/logs/*`.
- Tools: PhpStorm MCP attempt, Serena search, shell fallback for targeted line reads and log synchronization.
- Status: passed. `wtllms.xml` keeps the order `Intents > Pages > Import`, and `script.php` only reparents submenu items under `llms.json` without any `ordering` updates.
- Follow-up: none for the installer script; package/install proof for this same menu-order slice remains `.packages/pkg_wtllms_0.1.27.zip` installed on `joomla.local`.

## 2026-06-28T15:17:48+04:00 - Remove stale duplicate `forms/forms`
- Task: delete the obsolete `com_wtllms/admin/forms/forms` duplicate after confirming it is a leftover of the old package-wrapper layout.
- Files: `com_wtllms/admin/forms/forms/document.xml`; `.webtolk/build/package.config.json`; `.webtolk/artifacts/*`; `.webtolk/logs/*`.
- Tools: PhpStorm MCP attempt; shell fallback for deletion and targeted verification; apply_patch for config/artifact updates.
- Status: passed. The duplicate tree is gone and the obsolete exclude entry was removed from `.webtolk/build/package.config.json`.
- Follow-up: none required before the next package rebuild because the deleted path was already excluded from the active ZIP.

## 2026-06-28T15:48:26+04:00 - Add WT LLMs main dashboard view
- Task: add `view=main` as a JL Sitemap-inspired WT LLMs dashboard, move it before `Profile`, show one large generate action plus `llms.txt` and `llms.json` preview cards with generation date and file size labels, rebuild the package, and install it on `joomla.local`.
- Files: `com_wtllms/admin/src/Controller/{DisplayController.php,MainController.php}`; `com_wtllms/admin/src/View/Main/HtmlView.php`; `com_wtllms/admin/tmpl/main/default.php`; `com_wtllms/admin/src/Model/DocumentModel.php`; `com_wtllms/wtllms.xml`; `com_wtllms/script.php`; admin language files; `.packages/pkg_wtllms_0.1.27.zip`; `.webtolk/artifacts/*`; `.webtolk/context/project-context.yaml`; `.webtolk/evolutions/cursor.json`; `.webtolk/logs/*`.
- Tools: Joomla platform contract; JL Sitemap local UI reference; Serena; PhpStorm MCP attempt; PHP lint; XML parse; Phing package bridge; Playwright browser navigation; Joomla CLI install and metadata checks; DB query fallback; apply_patch.
- Status: passed. Package `.packages/pkg_wtllms_0.1.27.zip` SHA256 `4C0A77B0F74662F0316316A3E2FEE47D4E426544A71ADBF64C9FA54CAF6FA100` is installed on `joomla.local`.
- Follow-up: direct authenticated browser DOM proof of the installed dashboard remains a tooling gap for this run because the Joomla admin session expired and the available Playwright actions did not include text input or upload.

## 2026-06-28T16:01:19+04:00 - Refine WT LLMs main dashboard layout
- Task: change the dashboard layout to a narrow full-width top generate row, a second row of three `col-12 col-md` file cards, remove card rounding, and turn `llms-full.txt` into a future-versions placeholder card without preview.
- Files: `com_wtllms/admin/src/View/Main/HtmlView.php`; `com_wtllms/admin/src/Model/DocumentModel.php`; `com_wtllms/admin/tmpl/main/default.php`; admin language files; `.packages/pkg_wtllms_0.1.27.zip`; `.webtolk/artifacts/*`; `.webtolk/context/project-context.yaml`; `.webtolk/evolutions/cursor.json`; `.webtolk/logs/*`.
- Tools: Serena; PHP lint; Phing package bridge; Joomla CLI reinstall; installed-file guard search; apply_patch.
## 2026-07-04T11:44:32+04:00 - Rebuild 1.0.0-beta2 package through Phing
- Task: rebuild the installable `pkg_wtllms 1.0.0-beta2` ZIP on the current machine using Phing, verify payload cleanliness, and update flow artifacts.
- Files: `.webtolk/build/package.config.json`; `.packages/pkg_wtllms_1.0.0-beta2.zip`; `.webtolk/context/project-context.yaml`; `.webtolk/evolutions/cursor.json`; `.webtolk/artifacts/*`; `.webtolk/logs/*`.
- Tools: PhpStorm MCP for project-file inspection; Phing packager; ZIP archive guard; PHP lint; git diff check; shell fallback for external build/hash/archive commands.
- Status: passed. Final package SHA256 `05A421B5765B60E945F9EFE3284D780FF732EEBF74F8B02CE68A13B5623377C9`.
- Follow-up: Joomla install/update and browser/runtime smoke were not rerun in this rebuild pass.

## 2026-07-04T11:35:31+04:00 - Flow recovery on E checkout
- Task: reload project-local `.webtolk` development flow, load Joomla platform knowledge from `E:/.agents`, verify current git/version/package state, and report what has already been done.
- Files: `.webtolk/artifacts/investigation/status-recovery-2026-07-04.md`; `.webtolk/artifacts/artifact-index.md`; `.webtolk/artifacts/orchestration/stage-decision.md`; `.webtolk/artifacts/orchestration/next-skill-handoff.md`; `.webtolk/artifacts/architecture/platform-readiness.md`; `.webtolk/logs/*`.
- Tools: Serena initial instructions/project activation; local Joomla platform docs; shell fallback for non-code `.webtolk` reads, git status/log, version checks, and package inventory.
- Status: completed for recovery/artifact refresh. Code, package, database, Joomla stand, browser runtime, and remote stands were not changed.
- Follow-up: `.packages/pkg_wtllms_1.0.0-beta2.zip` is absent in this checkout; rebuild before package delivery or stand smoke. Open P1 remains builder-service duplication cleanup.

- Status: passed. Package `.packages/pkg_wtllms_0.1.27.zip` SHA256 `37AC238FDE33C1E6EBE7AB3D29A6E1681C2B4724418AA4F1B9FF39DF245D938C` is reinstalled on `joomla.local`.
- Follow-up: browser-authenticated DOM proof of the refined layout remains the only tooling gap in this run.

## 2026-06-28T16:24:56+04:00 - Switch main dashboard generate button to Joomla btn-success
- Task: remove the custom gradient from the top `Generate Files` action and make it Joomla-style with `btn-success`.
- Files: `com_wtllms/admin/src/View/Main/HtmlView.php`; `com_wtllms/admin/tmpl/main/default.php`; `.packages/pkg_wtllms_0.1.27.zip`; `.webtolk/artifacts/*`; `.webtolk/context/project-context.yaml`; `.webtolk/evolutions/cursor.json`; `.webtolk/logs/*`.
- Tools: Serena; PHP lint; Phing package bridge; Joomla CLI reinstall; installed-file guard search; apply_patch.
- Status: passed. Package `.packages/pkg_wtllms_0.1.27.zip` SHA256 `7F71821CBD005C9386E90DD9A657F2392A29AFD0FB9F48F96EAEB019A5F183CC` is reinstalled on `joomla.local`.
- Follow-up: authenticated browser DOM capture of this visual tweak remains outside the available toolset in this run.

## 2026-06-28T16:56:47+04:00 - Remove remaining custom CSS from main dashboard
- Task: remove the remaining inline/custom CSS from `view=main`, keep the existing Joomla-style layout, rebuild the package, verify the installed payload, and synchronize `.webtolk`.
- Files: `com_wtllms/admin/src/View/Main/HtmlView.php`; `com_wtllms/admin/tmpl/main/default.php`; `.packages/pkg_wtllms_0.1.27.zip`; `.webtolk/artifacts/*`; `.webtolk/context/project-context.yaml`; `.webtolk/evolutions/cursor.json`; `.webtolk/logs/*`.
- Tools: Serena; PhpStorm MCP attempts; shell fallback for flow-file reads and installed-file guards; PHP lint; Phing package bridge; Joomla CLI reinstall; apply_patch.
- Status: passed. Package `.packages/pkg_wtllms_0.1.27.zip` SHA256 `45EE940D684242728F23E98D2CFF5396ACCA8381E943077A659B46E95813C196` is reinstalled on `joomla.local`.
- Follow-up: authenticated browser DOM capture of the final installed dashboard remains unavailable in this run; installed source-on-stand verification is complete.

## 2026-06-28T17:14:07+04:00 - Make llms-full placeholder card dark-theme safe
- Task: remove the forced light background from the `llms-full.txt` placeholder card in `view=main` and leave it visually subdued only through `opacity`.
- Files: `com_wtllms/admin/tmpl/main/default.php`; `.packages/pkg_wtllms_0.1.27.zip`; `.webtolk/artifacts/*`; `.webtolk/context/project-context.yaml`; `.webtolk/evolutions/cursor.json`; `.webtolk/logs/*`.
- Tools: Serena; PHP lint; Phing package bridge; Joomla CLI reinstall; source/package/installed template guards; apply_patch.
- Status: passed. Package `.packages/pkg_wtllms_0.1.27.zip` SHA256 `A349254363710F8C6AAF93874B9EDCA04942E814A1B7E31D5DA8447982522F7B` is reinstalled on `joomla.local`.
- Follow-up: none for code; authenticated browser DOM capture remains outside the current toolset.

## 2026-06-29T20:57:04+04:00 - REST auth route-defaults fix and GitHub delivery prep
- Task: fix unauthenticated protected WT LLMs REST HTTP 500, restore test-site debug, generate Russian README, update flow artifacts, and prepare repository delivery to `https://github.com/WebTolk/WT-LLMs`.
- Files: `plg_webservices_wtllms/src/Extension/Wtllms.php`; `README.md`; `.gitignore`; `.webtolk/context/project-context.yaml`; `.webtolk/evolutions/cursor.json`; `.webtolk/artifacts/*`; `.webtolk/logs/*`.
- Tools: Joomla platform knowledge, Serena initial instructions, PhpStorm MCP build/open, Playwright browser installer, Phing packager, PHP lint, curl HTTP verification, shell fallback for package/hash/stand/debug/artifact checks.
- Status: implementation, browser install, runtime verification, debug restoration, README, and artifact synchronization passed.
- Follow-up: initialize/fetch Git remote, commit, and push to `main` without force-push.

## 2026-06-28T17:26:05+04:00 - Remove custom button-text classes from main dashboard generate action
- Task: remove the inner text styling from the top `Generate Files` button in `view=main` so it uses standard Joomla `btn-success` text colors.
- Files: `com_wtllms/admin/tmpl/main/default.php`; `.packages/pkg_wtllms_0.1.27.zip`; `.webtolk/artifacts/*`; `.webtolk/context/project-context.yaml`; `.webtolk/evolutions/cursor.json`; `.webtolk/logs/*`.
- Tools: Serena; PHP lint; Phing package bridge; Joomla CLI reinstall; source/package/installed template guards; apply_patch.
- Status: passed. Package `.packages/pkg_wtllms_0.1.27.zip` SHA256 `162322B0B2423C6962DC19E1ED2605A3386B0CBF0AADAA3C0A66E19F8DA77FB8` is reinstalled on `joomla.local`.
- Follow-up: none for code; authenticated browser DOM capture remains outside the current toolset.

## 2026-06-28T17:34:59+04:00 - Keep Generate Files only in view=main
- Task: remove the `Generate Files` toolbar action from all component edit views and leave generation only in the main dashboard.
- Files: `com_wtllms/admin/src/View/DocumentEditView.php`; `com_wtllms/admin/src/View/Llmsfull/HtmlView.php`; `.packages/pkg_wtllms_0.1.27.zip`; `.webtolk/artifacts/*`; `.webtolk/context/project-context.yaml`; `.webtolk/evolutions/cursor.json`; `.webtolk/logs/*`.
- Tools: Serena; PHP lint; Phing package bridge; Joomla CLI reinstall; source/package/installed guards; apply_patch.
- Status: passed. Package `.packages/pkg_wtllms_0.1.27.zip` SHA256 `0FE9CF1F64CD4A1B23FA78BA83DF613BBE7A46A9848F767EF035FF119DC3717D` is reinstalled on `joomla.local`.
- Follow-up: none for code; authenticated browser DOM capture remains outside the current toolset.

## 2026-07-01T14:36:59+04:00 - Project Flow Recovery On D: Checkout
- Task: reload project-local `.webtolk` development flow, connect Joomla platform knowledge from the current machine, normalize operational path context, and report the stop point.
- Files: `.webtolk/context/project-context.yaml`; `.webtolk/artifacts/investigation/status-recovery-2026-07-01.md`; `.webtolk/artifacts/architecture/platform-readiness.md`; `.webtolk/artifacts/artifact-index.md`; `.webtolk/logs/task-log.md`; `.webtolk/logs/agent-log.md`; `.webtolk/logs/verification-log.md`.
- Tools: Serena project activation/search; local Joomla platform docs; git status/log; shell fallback for artifact/doc reads and filesystem checks; apply_patch.
- Status: completed for recovery/artifact refresh. Code was not changed.
- Follow-up: local `.packages` is absent in this clone; rebuild package before claiming fresh local package evidence. Active P1 backlog remains `DocumentController::generate()` cleanup/documentation and builder-service duplication cleanup.

## 2026-07-01T14:50:00+04:00 - Enforce single generation entrypoint
- Task: close P1 by deleting unused generation entrypoints so only dashboard `main.generate` remains.
- Files: `com_wtllms/admin/src/Controller/DocumentController.php`; `com_wtllms/api/src/Controller/DocumentController.php`; `plg_webservices_wtllms/src/Extension/Wtllms.php`; `com_wtllms/admin/src/Service/SchemaDescriptorService.php`; `README.md`; `.webtolk/artifacts/*`; `.webtolk/context/project-context.yaml`; `.webtolk/logs/*`.
- Tools: Serena reference/pattern search; shell fallback for literal source searches and PHP lint; apply_patch.
- Status: implemented and statically verified. Admin `DocumentController::generate()`, API `DocumentController::generate()`, and REST route `POST v1/wtllms/document/generate` are removed; dashboard `main.generate` remains.
- Follow-up: rebuild/install package in a release pass when local `.packages` is available or recreated; remaining P1 is builder-service duplication cleanup.

## 2026-07-01T17:47:16+04:00 - Audit-fix cleanup after package review
- Task: fix all audit findings from the Joomla/platform code review without preserving the removed private REST generation contract.
- Files: `ProfileModel.php`; `DocumentModel.php`; `script.php`; `phing.xml`; `.webtolk/build/package.config.json`; `.webtolk` architecture/implementation/assurance/release/context/evolution/log artifacts.
- Tools: Serena/PhpStorm MCP; Joomla platform rules; PHP lint; XML parse; Phing package bridge; ZIP archive guards; apply_patch.
- Status: passed. Package `.packages/pkg_wtllms_0.1.30.zip` SHA256 `F39482C348690340C9CD29BC92A63E660AD0EE582AE9547BA63FC62F82B29E3D` was rebuilt and archive metadata guard passed. Joomla.local update check confirmed disabled `PLG_WEBSERVICES_WTLLMS` remains disabled after package update; plugin was restored to enabled and public schema returned HTTP 200.
- Follow-up: full browser installer workflow was not rerun in this cleanup slice; remaining P1 is builder-service duplication cleanup.

## 2026-07-01T18:21:02+04:00 - Fill remote demo-j5 WT LLMs data
- Task: scan `https://demo-j5.web-tolk.ru/`, fill WT LLMs profile/document/import/intents/pages through REST API, run dashboard generation, and verify public AI files.
- Files: `.webtolk/artifacts/assurance/demo-j5-rest-fill-report-2026-07-01.md`; `.webtolk/artifacts/assurance/browser-verification-report.md`; `.webtolk/artifacts/assurance/test-cases.md`; `.webtolk/artifacts/artifact-index.md`; `.webtolk/logs/*`.
- Tools: Playwright MCP; Joomla core REST API; WT LLMs REST API; local Joomla platform contract and REST documentation; HTTP byte/JSON checks.
- Status: passed. The remote WT LLMs REST surface was available after enabling the disabled webservices plugin id `809`; 9 intents and 23 canonical pages were saved; generation through `view=main` succeeded; public `llms.txt`, `llms-full.txt`, and `llms.json` returned HTTP 200.
- Follow-up: keep `llms-full.txt` stub status visible in future product planning; no code change was made in this runtime fill.

## 2026-07-01T18:33:04+04:00 - Bump package to 1.0.0-beta1
- Task: update version metadata to `1.0.0-beta1`, rebuild the Joomla package, verify package contents, update flow artifacts, commit, and push.
- Files: `pkg_wtllms.xml`; `com_wtllms/wtllms.xml`; `plg_system_wtmdsitealternateversion/wtmdsitealternateversion.xml`; `plg_webservices_wtllms/wtllms.xml`; `.webtolk/build/*.json`; `.webtolk` release/implementation/assurance/context/evolution/log artifacts.
- Tools: Serena config, Joomla platform contract, Phing packager, PHP lint, XML parse, ZIP archive inspection, git.
- Status: verification passed before commit. Built `.packages/pkg_wtllms_1.0.0-beta1.zip` SHA256 `870ADEDE51A0699F8A1A5FA10058AC851D326F85E3FB3F6EB215EC1B092A1DA3`; archive versions are aligned on `1.0.0-beta1`.
- Follow-up: browser installation was not rerun for this version-only slice.
## 2026-07-02T17:26:48+04:00 - Add llms-txt Head Discovery Link
- Task: make the Markdown alternate system plugin add `<link rel="llms-txt" type="text/plain" href="/llms.txt">` to normal site HTML output.
- Files: `plg_system_wtmdsitealternateversion/src/Extension/WtMdSiteAlternateVersion.php`; package/component/plugin manifests; `.webtolk/build/*.json`; `.webtolk` artifacts/logs/context/cursor; `.packages/pkg_wtllms_1.0.0-beta2.zip`.
- Tools: Serena symbol overview/search; PhpStorm file open; local Joomla platform docs; PHP lint; Phing package bridge; ZIP archive guard; Joomla CLI install fallback; HTTP frontend head check.
- Status: passed. Package `.packages/pkg_wtllms_1.0.0-beta2.zip` SHA256 `EA8CA108105835BEED513CF4B61D084A5741D449E09B5182F06B7D3C2DE36BD7` is installed on `joomla.local`.
- Follow-up: none for this feature. System plugin was restored to disabled after runtime smoke; open backlog remains builder-service duplication cleanup.

## 2026-07-02T16:55:47+04:00 - Project Flow Reload And Status Recovery
- Task: reload project-local `.webtolk` development flow, connect Joomla platform knowledge, verify current repository/package state, and report what has already been done.
- Files: `.webtolk/context/project-context.yaml`; `.webtolk/artifacts/investigation/status-recovery-2026-07-02.md`; `.webtolk/artifacts/orchestration/stage-decision.md`; `.webtolk/artifacts/orchestration/next-skill-handoff.md`; `.webtolk/artifacts/artifact-index.md`; `.webtolk/artifacts/architecture/platform-readiness.md`; `.webtolk/logs/*`.
- Tools: Serena activation/onboarding/search; local Joomla platform docs; git status/log; package hash; manifest/build version checks; shell fallback for non-code artifact/doc reads.
- Status: completed for recovery/artifact refresh. Code, package, database, browser runtime, and remote stands were not changed.
- Follow-up: only active backlog item remains P1 builder-service duplication cleanup between `JsonBuilderService` and `TxtBuilderService`.

## 2026-07-02T18:38:03+04:00 - Flow Immersion Refresh On Dirty Beta2 Checkout
- Task: reload project-local `.webtolk` development flow, connect Joomla platform knowledge, fill required status/orchestration artifacts, and summarize the current state.
- Files: `.webtolk/artifacts/investigation/status-recovery-2026-07-02.md`; `.webtolk/artifacts/architecture/platform-readiness.md`; `.webtolk/artifacts/artifact-index.md`; `.webtolk/artifacts/orchestration/stage-decision.md`; `.webtolk/artifacts/orchestration/next-skill-handoff.md`; `.webtolk/logs/task-log.md`; `.webtolk/logs/agent-log.md`; `.webtolk/logs/verification-log.md`; `.webtolk/logs/tool-telemetry.ndjson`.
- Tools: Serena activation/onboarding check and `.webtolk` discovery; local Joomla platform docs; git status/log; package hash; shell fallback for non-code artifact/doc reads and exact filesystem evidence.
- Status: completed for recovery/status artifact refresh. No source implementation, package rebuild, Joomla install/update, browser runtime check, database change, or remote stand change was performed.
- Follow-up: open P1 remains builder-service duplication cleanup with required output parity verification.

## 2026-07-02T18:47:17+04:00 - System Plugin Parameter Descriptions
- Task: add detailed administrator descriptions to every system-plugin parameter and clarify the token estimate divider.
- Files: `plg_system_wtmdsitealternateversion/wtmdsitealternateversion.xml`; `plg_system_wtmdsitealternateversion/language/en-GB/plg_system_wtmdsitealternateversion.ini`; `plg_system_wtmdsitealternateversion/language/ru-RU/plg_system_wtmdsitealternateversion.ini`; `.webtolk` implementation/assurance/platform/log artifacts.
- Tools: Serena symbol overview and pattern search; local Joomla platform docs; shell fallback for exact file reads and validation; apply_patch.
- Status: implemented and statically verified. No package rebuild or Joomla stand update was performed.
- Follow-up: package/install/browser admin form verification is needed only when this text change is included in the next release build.

## 2026-07-02T18:55:03+04:00 - llms.json Head Discovery Link
- Task: add an HTML head `link` tag for `/llms.json` alongside the existing Markdown alternate and `/llms.txt` links.
- Files: `plg_system_wtmdsitealternateversion/src/Extension/WtMdSiteAlternateVersion.php`; `.webtolk` implementation/assurance/platform/log artifacts.
- Tools: Serena symbol overview and method inspection; local Joomla platform docs; PHP lint; source guard; `git diff --check`; apply_patch.
- Status: implemented and statically verified. No package rebuild or Joomla stand update was performed.
- Follow-up: rebuild/install/browser head verification is needed when this implementation-only follow-up is released.

## 2026-07-02T19:05:07+04:00 - Markdown Breadcrumbs From Joomla Pathway
- Task: add breadcrumbs rendering to Markdown responses, using the same source data model as core `mod_breadcrumbs`.
- Files: `plg_system_wtmdsitealternateversion/src/Extension/WtMdSiteAlternateVersion.php`; local Joomla core `mod_breadcrumbs` files read-only; `.webtolk` implementation/assurance/platform/log artifacts.
- Tools: Serena symbol overview/search/method inspection; local Joomla platform docs; local Joomla 5.4.5/6.1.0 core module reads; PHP lint; source guard; `git diff --check`; apply_patch.
- Status: implemented and statically verified. No package rebuild or Joomla stand update was performed.
- Follow-up: rebuild/install and HTTP Markdown output verification are needed when this follow-up is released.

## 2026-07-06T14:35:32+04:00 - demo-j5 browser-only live test and deploy attempts
- Agent/role: Codex runtime assurance.
- Task/scope: verify the current public HTML/Markdown mismatch on `demo-j5`, inspect the live plugin form through MCP-browser admin fetches, and attempt a browser-only package install path.
- Files changed/analyzed: live public product HTML/Markdown, live plugin edit HTML for `extension_id=808`, local helper pages under `.packages/`, `.webtolk/artifacts/*`, `.webtolk/logs/*`.
- Current status: live proof completed; browser-only deploy attempt failed to update the stand.
- Verification: HTML still contains the product form and commerce fields; Markdown still misses price/cart/size/characteristics; live plugin form still lacks `preserve_selectors` and still keeps raw `form` in `strip_selectors`.
- Follow-up/residual risks: `demo-j5` remains on the old plugin payload; a successful stand update is still required before the new selector strategy can be runtime-verified.

## 2026-07-06T15:45:10+04:00 - demo-j5 live plugin setting correction and re-test
- Agent/role: Codex runtime assurance/live configuration.
- Task/scope: correct `demo-j5` plugin settings after beta3 install and re-run the product-page Markdown proof.
- Files changed/analyzed: live plugin form `extension_id=808`; live product HTML/Markdown output; `.webtolk/artifacts/assurance/browser-verification-report.md`; `.webtolk/artifacts/orchestration/stage-decision.md`; `.webtolk/logs/*`.
- Current status: completed on the stand.
- Verification: saved `strip_selectors` without raw `form`; saved `preserve_selectors=form.jshop`; public `test-product-1.md` now contains price, cart CTA, sizes, characteristics, description, breadcrumbs, and JSON-LD.
- Follow-up/residual risks: this proof is for the tested JoomShopping product pattern; other layouts with different useful form wrappers may still need their own preserve selectors.

## 2026-07-09T12:37:00+04:00 - demo-j5 full-body render check
- Task: verify what really changes on `demo-j5` if the Markdown system plugin uses `extraction_method=full`, and confirm whether that affects the current `/llms.txt`.
- Files: `.webtolk/tmp/demo-j5-home-2026-07-09.html`; `.webtolk/tmp/render-demo-j5-full-body.php`; `.webtolk/tmp/demo-j5-home-full-body-2026-07-09.md`; `plg_system_wtmdsitealternateversion/src/Extension/WtMdSiteAlternateVersion.php`; `com_wtllms/admin/src/Model/DocumentModel.php`; `com_wtllms/admin/src/Service/TxtBuilderService.php`; `.webtolk/artifacts/investigation/demo-j5-full-body-render-check-2026-07-09.md`; `.webtolk/artifacts/orchestration/next-skill-handoff.md`; `.webtolk/logs/*`.
- Tools: PhpStorm indexed search first; shell fallback for fresh HTTP capture, exact file reads, and temporary PHP reproduction of the plugin cleanup pipeline; controlled file-edit fallback because `apply_patch` is unavailable in the current Windows sandbox wrapper.
- Status: completed as a read-only investigation slice. No package rebuild, stand mutation, database change, or remote admin save was performed.
- Follow-up: if `full` is considered for future `llms-full.txt` or broad page capture, first revise the strip/noise policy because current `.moduletable/.module` cleanup still removes useful homepage modules while offcanvas/cart noise survives.

## 2026-07-09T13:17:22+04:00 - stable 1.0.0 release packaging
- Task/scope: formalize the current beta4 payload as `pkg_wtllms 1.0.0`, rebuild the installable ZIP, and synchronize release/assurance/orchestration/context artifacts before VCS delivery.
- Files changed/analyzed: version-bearing package/component/plugin manifests; `.webtolk/build/*.json`; `.webtolk/context/project-context.yaml`; `.webtolk/evolutions/cursor.json`; release/implementation/assurance/orchestration/platform artifacts; `.webtolk/logs/*`; `.packages/pkg_wtllms_1.0.0.zip`.
- Tools: PhpStorm indexed search for release-bearing files first; shell fallback for package build, hash/archive guards, exact non-code artifact edits, and EOF normalization because direct IDE write tools were not exposed in this session.
- Verification: Phing rebuilt `1.0.0`; final SHA256 is `6355AA9962134B780FB6E2E6F3ADA3767609E39F52EE3AEE9A6B9F8992057AD9`; size is `106605`; archive has `91` entries and zero forbidden local/scratch entries; touched PHP lint, manifest-version guard, and `git diff --check` passed.
- Follow-up/residual risks: Joomla install/update and browser/runtime proof were not rerun for the exact stable archive; latest stand evidence still comes from the owner-installed beta4 package on `demo-j5`.

## 2026-07-09T13:52:27+04:00 - package installer script release bump
- Task/scope: add a package-level installer script from the global WebTolk/Joomla template set, adapt it for WT LLMs, and rebuild the installable package under correct release versioning rules.
- Files changed/analyzed: `script.php`; `pkg_wtllms.xml`; `language/*/pkg_wtllms.sys.ini`; component/system-plugin/webservices-plugin manifests; `.webtolk/build/*.json`; `.packages/pkg_wtllms_1.0.0.zip`; `.webtolk` implementation/assurance/release/platform/orchestration/evolve/context/cursor/log artifacts.
- Tools: PhpStorm indexed search first; shell fallback for template reads under `E:\.agents`, exact text edits because `apply_patch` is unavailable in the current Windows sandbox wrapper, package rebuild, and archive/hash guards.
- Verification: `php -l script.php` passed; package/component/plugin manifests parsed as XML; Phing rebuilt `.packages/pkg_wtllms_1.0.0.zip`; final SHA256 is `3F9EB3DE9384B05FA46723653DCFC1B910B6B5B14BC3C144F3588A6231DAC377`; size is `110174`; archive has `92` entries; root `script.php` and package sys language files are present; forbidden-entry guard passed.
- Follow-up/residual risks: the exact `1.0.0` archive has not yet been installed and browser-verified on a Joomla stand.

## 2026-07-09T14:00:00+04:00 - post-install copy clarification
- Task/scope: expand the package installer post-install description so it briefly explains what WT LLMs does, why it is useful, and how REST plus the public AI-agent schema endpoint fit the onboarding flow.
- Files changed/analyzed: `language/en-GB/pkg_wtllms.sys.ini`; `language/ru-RU/pkg_wtllms.sys.ini`; `.webtolk` implementation/assurance/orchestration/log artifacts.
- Tools: PhpStorm file reads first; shell fallback for exact text edits and artifact synchronization because `apply_patch` remains unavailable in the current Windows sandbox wrapper.
- Verification: both language files now mention structured site data, generated public AI files, protected REST API, and public `/api/index.php/v1/wtllms/llms.json/schema`; no PHP, manifest, version, or package payload logic changed.

## 2026-07-09T17:32:19+04:00 - documentation screenshots for public 1.0.0 admin UI
- Task/scope: capture Russian and English documentation screenshots for the WT LLMs component and plugin admin UI, keep 16:9 / 1920x1080, split longer views into multiple screenshots, and save the result in project agent artifacts.
- Files changed/analyzed: live Joomla administrator routes com_wtllms view=main/profile/pages and com_plugins view=plugin extension_id=396; .webtolk/tmp/capture-doc-screenshots.py; .webtolk/tmp/capture-addon-settings-screenshots.js; .webtolk/tmp/doc-screenshot-capture-summary.json; .webtolk/artifacts/assurance/screenshots/2026-07-09-public-release/**; implementation/assurance/orchestration/log artifacts.
- Tools: PhpStorm indexed search for artifact/context navigation; Playwright MCP for live admin login/context probing; shell fallback for exact file edits and PNG header inspection because apply_patch/view_image are not reliable in the current Windows sandbox wrapper; Node + Chrome CDP helper for final screenshot pixel capture after Playwright screenshot timeouts.
- Verification: canonical screenshot set saved for
u-RU and en-GB; all canonical PNG headers are 1920x1080; profile/pages lower sections were captured separately; plugin edit screen fit in a single viewport.
- Risks: screenshot folder may still contain a few older intermediate PNGs from the earlier failed naming scheme because direct deletion returned access denied; the folder README marks the canonical documentation set.

## 2026-07-09T17:58:00+04:00 - Public Release Publication Metadata
- Task: publish the stable WT LLMs release metadata on `web-tolk.ru`, wire the exact update/changelog XML URLs into the package manifest, rebuild the package, and synchronize required `.webtolk` artifacts before VCS delivery.
- Files: `pkg_wtllms.xml`; `.packages/pkg_wtllms_1.0.0.zip`; `.webtolk/context/project-context.yaml`; `.webtolk/evolutions/cursor.json`; release/assurance/orchestration/evolve artifacts; `.webtolk/logs/*`.
- Tools: Serena initial instructions and activation; PhpStorm indexed lookup/edit support; Playwright browser admin workflow on `web-tolk.ru`; shell fallback for local Joomla/platform docs, package rebuild/hash/archive guards, ZIP manifest inspection, and artifact synchronization.
- Status: completed with public publication metadata closed.
- Follow-up: commit and push the synchronized public `1.0.0` slice.

## 2026-07-10T08:02:20+04:00 - Flow Recovery After Update Server URL Commit
- Task: reload `.webtolk`, load Joomla platform knowledge from `E:/.agents`, reconcile current git/package state, and record the current resume point.
- Files: `.webtolk/artifacts/investigation/status-recovery-2026-07-10.md`; `.webtolk/context/project-context.yaml`; `.webtolk/artifacts/artifact-index.md`; `.webtolk/artifacts/orchestration/stage-decision.md`; `.webtolk/artifacts/orchestration/next-skill-handoff.md`; `.webtolk/logs/*`.
- Tools: local flow artifact reads; Joomla platform contract/toolkit docs; git status/log/show; package hash/archive inspection; shell fallback for non-code evidence; PowerShell artifact updates after `apply_patch` sandbox failure.
- Status: completed for status recovery. Working tree was clean before artifact updates; current HEAD is `d3b7e41 update server urls`; current local package hash is `8049164596F7BAF9B0FD69F6795FC99CBA4D7AAB23E421850BB1E0AF53551A9C`.
- Follow-up: fresh `intake-scope` for the next owner request; if release assurance resumes, run Joomla install/update and browser/runtime smoke for the exact `804916...` archive.

## 2026-07-10T08:45:00+04:00 - SQL Tail Audit
- Task: read-only audit of old SQL columns/data and installed-instance garbage for WT LLMs.
- Files analyzed: source/package SQL, forms, models, services, installed `joomla.local` component files, installed MariaDB schema/data, content history rows.
- Tools: Serena initial instructions; local Joomla platform docs already loaded; rg/Get-Content fallback; MariaDB read-only `SHOW`/`SELECT` queries with `--ssl=0`.
- Status: completed read-only. Findings recorded in `.webtolk/artifacts/investigation/sql-tail-audit-2026-07-10.md`.
- Follow-up: decide whether to implement a cleanup migration/postflight for installed `json_header`, `json_sections`, `json_footer`, `last_generation_result`, old update SQL files, and the half-retired `llms_full_txt` contract.

## 2026-07-10T08:35:47+04:00 - llms-full stub removal and installed DB cleanup

- Task: remove `llms_full_txt` field/model surface/form/db tails and answer `DocumentModel` usage question.
- Files: component form, install SQL, installer script, admin MVC, services, language files, manifest, system plugin discovery link, `.webtolk` artifacts.
- Tools: Serena instructions/project activation, Joomla platform docs, shell fallback, PHP syntax lint, MariaDB client/mysqldump, git diff check.
- Status: Source cleanup completed. Installed `joomla.local` DB columns/history/menu cleaned after backups. Obsolete installed files removed with elevated scoped `Remove-Item`.
- Follow-up: package rebuild and Joomla browser install/update smoke remain pending.

## 2026-07-10T08:42:25+04:00 - pre-release noise audit

- Task: audit current forms-first codebase for stale noise before public release.
- Files analyzed: admin forms, MVC/controllers/models/views/tables, REST webservices, SQL/install scripts, package archive, installed `joomla.local` payload, `.webtolk` current/release artifacts.
- Status: report written to `.webtolk/artifacts/investigation/pre-release-noise-audit-2026-07-10.md`.
- Key findings: `Document*` layer and REST `/document` are stale naming/entrypoint noise around `llms.txt`; generation should move from model to service; package and installed payload are stale; `.webtolk` current artifacts contain old `llms-full` and `document` requirements.

## 2026-07-10T09:25:00+04:00 final cleanup checkpoint

Completed requested cleanup implementation and verification. Active source/package/installed stand now use `llmstxt` MVC naming, `GenerationService`, `/v1/wtllms/llmstxt`, `/v1/wtllms/llmsjson/schema`, and `#__wtllms_llmstxt`. Removed confirmed `llmsfull` and `Document` noise from active payload. Installer scripts contain no SQL operations; SQL operations are in SQL files.

## 2026-07-10T14:40:09+04:00 - singleton default layout and MVC cleanup
- Agent/role: Codex implementation/static-assurance.
- Task/scope: answer the Joomla MVC layout question, remove the custom DisplayController view/layout inference, replace singleton edit layouts with default layouts, and clean the temporary shared view naming/inline-style regression.
- Files changed/analyzed: Joomla 6.1 local docs/core BaseController and HtmlView; com_wtllms display controller, singleton views/templates/controllers, component manifest, admin preset, installed joomla.local component payload.
- Status: completed for source and installed local stand file sync.
- Verification: PHP lint and XML parse passed; source and installed grep guards found no old AiFileEditView/inline-style/alias markers and no singleton layout=edit links.
- Follow-up/residual risks: browser click-through was not rerun in this slice; installed files are synchronized for direct admin retest.

## 2026-07-10T14:45:05+04:00 - Remove shared FileEditView abstraction
- Agent/role: Codex implementation/static-assurance.
- Task/scope: redesign the singleton file views without FileEditView.php, keeping Joomla MVC explicit and moving common behavior away from view inheritance.
- Files changed/analyzed: Llmstxt/HtmlView.php, Llmsjson/HtmlView.php, removed FileEditView.php, installed joomla.local component payload.
- Status: completed for source and installed stand file sync.
- Verification: source/installed grep guards passed; PHP lint passed for both source and installed views.
- Follow-up/residual risks: browser UI retest is still separate; this slice is source and installed-file cleanup.

## 2026-07-10T14:55:09+04:00 - Remove shared _ai_file_edit.php partial
- Agent/role: Codex implementation/static-assurance.
- Task/scope: remove the unclear shared AI file edit partial and make llmstxt / llmsjson default templates explicit.
- Files changed/analyzed: llmstxt/default.php, llmsjson/default.php, Llmstxt/HtmlView.php, Llmsjson/HtmlView.php, LlmstxtModel.php, removed _ai_file_edit.php, installed joomla.local component payload.
- Status: completed for source and installed stand file sync.
- Verification: source and installed grep guards passed; PHP lint passed for changed source and installed files.
- Follow-up/residual risks: package rebuild/browser UI retest remains separate from this source cleanup slice.

## 2026-07-10T15:26:38+04:00 - Restore administrator menu nesting
- Agent/role: Codex implementation/static-assurance.
- Task/scope: fix broken WT LLMs administrator menu nesting after singleton links gained id=1.
- Files changed/analyzed: plg_system_wtllmsadminmenu/src/Extension/WtllmsAdminMenu.php, local Joomla menu preprocessing docs/core, installed joomla.local plugin payload, package ZIP.
- Status: completed for source, installed stand file sync, and package rebuild.
- Verification: PHP lint, link-key smoke, installed plugin enabled check, package archive guard.
- Follow-up/residual risks: browser visual retest was not run; installed plugin code and enabled state are corrected for immediate admin refresh.

## 2026-07-10T15:40:00+04:00 - Flow immersion and current handoff refresh
- Task/scope: reload .webtolk development flow, load Joomla platform knowledge, reconcile current package/hash/git state, and fill required status artifacts before reporting.
- Files changed/analyzed: .webtolk/config/config.yaml, rules, MCP registries, project context, orchestration artifacts, artifact index, task/verification logs, GenerationService.php, current package ZIP.
- Tools: shell fallback for non-code flow documents, local Joomla docs, git status/log, package hash, and artifact synchronization after checking project MCP policy.
- Status: completed for status recovery.
- Follow-up/residual risks: working tree still has one uncommitted GenerationService.php source change; browser UI smoke for the latest menu/generation cleanup is not recorded.
## 2026-07-10T18:55:00+04:00 - local stand save/generate regression recovery

- Continued from the owner report that save flows broke after cleanup.
- Loaded project flow/platform context, `E:/.agents/platforms/joomla/platform.json`, and current Joomla 6.1 docs from `E:/.agents/docs/Joomla-6-1-docs/`.
- Fixed and synced source/runtime for singleton save forms, logger calls, generated-file URL calls, request-method-aware token checking, and import schema persistence.
- Verified `llmstxt.apply`, `profile.apply`, `import.apply`, and `main.generate` on `joomla.local` with HTTP/DB/file evidence.

## 2026-07-10T19:55:51+04:00 - full local lifecycle and CRUD assurance
- Task: verify the current clean WT LLMs package through browser install/update/uninstall, administrator CRUD, REST CRUD, file generation, and Markdown alternate generation on `joomla.local`.
- Files/artifacts: `.packages/pkg_wtllms_1.0.0.zip`; `.webtolk/artifacts/assurance/full-local-cycle-assurance-2026-07-10.md`; Joomla-local `tmp/wtllms-verify-state.php` and `tmp/wtllms-verify-crud.php`.
- Tools: PhpStorm MCP for source/stand file reads and verification-script creation; Playwright MCP browser for Joomla administrator install/update/uninstall, admin CRUD, REST fetch, and Markdown checks; PHP scripts from `joomla.local`; shell fallback for package/hash/archive/lint and artifact synchronization.
- Status: completed. Package hash `1885C0540919227632F64308F074ADE6F3DAB0804A5BB90C8293E5E751929E96`, size `109344` bytes.
- Follow-up: review/stage the changed source and flow artifacts; no runtime blocker remains on the local stand.
- Flow artifact note: `project-context.yaml` was normalized through PhpStorm MCP so the historical `notes` text is valid YAML and the current package/context fields parse cleanly.
- VCS note: owner requested commit and push after this checkpoint; stage and handoff artifacts were updated before staging.

## 2026-07-11T08:35:37+04:00 - Flow Recovery After Full Local Lifecycle Commit
- Task: reload `.webtolk`, load Joomla platform knowledge from `E:/.agents`, reconcile current git/package state, fill required recovery/orchestration artifacts, and report the resume point.
- Files: `.webtolk/artifacts/investigation/status-recovery-2026-07-11.md`; `.webtolk/artifacts/orchestration/stage-decision.md`; `.webtolk/artifacts/orchestration/next-skill-handoff.md`; `.webtolk/artifacts/artifact-index.md`; `.webtolk/artifacts/architecture/platform-readiness.md`; `.webtolk/context/project-context.yaml`; `.webtolk/logs/*`.
- Tools: Serena project activation/manual; PhpStorm MCP project file discovery and artifact reads; local Joomla platform docs; shell fallback for external docs, git status/log, package hash, and artifact inventory.
- Status: completed for status recovery. Current HEAD is `8904376 Verify WT LLMs full local lifecycle`; working tree is clean; current package SHA256 is `1885C0540919227632F64308F074ADE6F3DAB0804A5BB90C8293E5E751929E96`.
- Follow-up: start the next owner request from `intake-scope`; if release/publication is reopened, use the runtime-verified package hash above as the local assurance baseline.

## 2026-07-11T10:52:00+04:00

- Task: investigate how the Markdown alternate for the home page is created and what URL it receives.
- Files analyzed: `plg_system_wtmdsitealternateversion/src/Extension/WtMdSiteAlternateVersion.php`, `plg_system_wtmdsitealternateversion/wtmdsitealternateversion.xml`, project flow/platform documents.
- Status: completed as read-only investigation.
- Result: source-level home Markdown URL is `https://demo-j5.web-tolk.ru/?markdown=1`; `.md` suffix is used only when the current path is not `/`.
- Runtime note: live `demo-j5` currently returns HTML for `/?markdown=1` and does not advertise the Markdown alternate in the home head, consistent with the plugin being disabled after prior assurance.

## 2026-07-11T11:14:00+04:00

- Task: make WT LLMs instructions on demo-j5 Russian via REST API.
- Files/artifacts: `.webtolk/artifacts/assurance/demo-j5-russian-instructions-rest-2026-07-11.md`; temporary REST JSON request bodies under `.webtolk/tmp/`.
- Status: completed.
- Result: Profile AI rules, restrictions, fallback behavior, audience/geography, and manual `llms_txt` were patched through REST API; public files were regenerated through the administrator dashboard because generation is not an active REST endpoint.
- Verification: REST GET confirms saved Russian fields; dashboard reports successful generation; public file metadata shows `2026-07-11 07:12:26` UTC, `llms.txt` 4404 bytes and `llms.json` 23492 bytes.

## 2026-07-11T11:24:00+04:00

- Task: move `DebugErrorAwareTrait` into `com_wtllms/admin/src/Trait` and fix namespaces.
- Status: completed in source.
- Verification: PHP lint passed for the moved trait and all 7 affected models; grep guard confirms explicit imports and no old trait file in `Model`.

## 2026-07-11T11:34:00+04:00
- Applied PSR-12 PHPDoc alias cleanup: boolean -> bool in changed PHP files; schema descriptor strings intentionally unchanged.

## 2026-07-11T11:47:00+04:00
- Rebuilt .packages/pkg_wtllms_1.0.0.zip and prepared current source for commit/push.


## 2026-07-11T11:47:00+04:00
- Rebuilt .packages/pkg_wtllms_1.0.0.zip and prepared current source for commit/push.

## 2026-07-11T14:42:49+04:00
- Replaced the ZIP file in WebTolk SW JProjects version 586 with .packages/pkg_wtllms_1.0.0.zip and left the version unpublished.

## 2026-07-11T15:27:49+04:00 - system plugin installer scripts

Task: Add installer scripts for system plugins and move auto-enable behavior into each plugin installer.
Files: `plg_system_wtmdsitealternateversion/script.php`, `plg_system_wtllmsadminmenu/script.php`, both plugin XML manifests, `.packages/pkg_wtllms_1.0.0.zip`, flow artifacts.
Tools: Serena instructions/project activation, local Joomla platform docs, Context7 Joomla coding standards, shell fallback for file/QA/build commands.
Status: Implemented and packaged. Runtime browser install/update not run for this exact rebuild.
Risks: Live SW JProjects version 586 still contains the previous uploaded package until this new ZIP is uploaded.

## 2026-07-11T15:37:05+04:00 - upload current package to WebTolk version 586

Task: Replace the file in SW JProjects version 586 with the current rebuilt `pkg_wtllms_1.0.0.zip`.
Files/artifacts: `.packages/pkg_wtllms_1.0.0.zip`, `.webtolk/artifacts/release/webtolk-upload-version-586-2026-07-11.md`, release/context/log artifacts.
Tools: Playwright browser admin session for upload/save/download verification; PhpStorm opened project artifacts; shell fallback for artifact text updates.
Status: Uploaded and verified. Version remains unpublished.
Risks: None known for upload state; live install/update verification of this exact rebuild remains separate from publication upload.

## 2026-07-11T15:49:20+04:00 - JED Checker browser verification

Task: Check the current WT LLMs package with JED Checker on `joomla.local` through the Joomla administrator UI.
Files/artifacts: `.packages/pkg_wtllms_1.0.0.zip`, `.webtolk/artifacts/assurance/jed-checker-joomla-local-2026-07-11.md`, assurance/log artifacts.
Tools: Playwright browser admin workflow, PhpStorm search/open for source/artifact verification, shell fallback for artifact writing.
Status: Completed with findings; no source changes made.
Risks: JED Checker JAMSS warning on `assertAccess('core.manage')` appears to be a false positive but was not changed.

## 2026-07-11T16:14:40+04:00 - JED Checker cleanup continuation

- Loaded local Joomla Manual package installation page and confirmed no child method="upgrade" on package constituent entries.
- Fixed manifest metadata, child folder method attributes, JED GPL headers, language keys/EOL, and plugin-owned breadcrumb home label.
- Rebuilt package .packages/pkg_wtllms_1.0.0.zip SHA256 598EC58E92CD22598829E7F91D55F567F076239886E06E53445E3C95D5ED3761, size 126250 bytes.
- Re-ran JD Checker through Joomla administrator browser UI on joomla.local; final language/XML/GPL checks pass, with one documented JAMSS false positive on ACL check.

## 2026-07-11T16:25:02+04:00 - malformed DocBlock text cleanup

- Fixed malformed generated DocBlock text in plg_system_wtmdsitealternateversion/src/Extension/WtMdSiteAlternateVersion.php:
  - The c a c h e  g r o u p value. -> Cache group used for generated Markdown responses.
  - The p r o t e c t e d  a t t r i b u t e value. -> DOM attribute used to mark nodes protected from cleanup.
- Search guard for spaced-letter DocBlock artifacts returned no matches across active package PHP payload.
- php -l plg_system_wtmdsitealternateversion/src/Extension/WtMdSiteAlternateVersion.php passed.
- PhpStorm errors-only inspection for the changed file passed.

## 2026-07-11T16:28:19+04:00 - package rebuild after DocBlock text cleanup

- Rebuilt .packages/pkg_wtllms_1.0.0.zip with the latest DocBlock text cleanup included.
- SHA256: $hash.
- Size: $size bytes.
- Build command: php E:\.agents\tools\phing-packager\phing-latest.phar -f phing.xml "3. Package release".
- Archive guard passed: package child plugin folders do not contain method="upgrade"; WebTolk manifest email is present; malformed spaced-letter DocBlock text is absent; corrected protected-attribute DocBlock text and RU home language key are present.

## 2026-07-11T17:16:00+04:00 - web-tolk.ru WT LLMs production REST fill and generation

- Read and saved existing public `https://web-tolk.ru/llms.txt` before regeneration.
- Scanned Russian sitemap surface: 626 total URLs, 281 Russian URLs; selected 29 canonical candidates from home, blog, contacts, `/dev`, `/for-clients`, `/shop`, and `/uslugi`.
- Filled production `com_wtllms` through REST API: profile `WebTolk`, manual Russian `llms_txt` starting at `## Профессиональная деятельность`, 12 intents, 29 canonical pages.
- Ran administrator dashboard generation for `llms.txt` and `llms.json`; dashboard cards show `11.07.2026 17:15`, sizes `9.3 KB` and `32 KB`.
- Public verification passed: `/llms.txt` HTTP 200, generated H1/quote from profile present, manual H2 present, old placeholder absent; `/llms.json` HTTP 200 and valid JSON with 12 intents and 29 canonical pages.
- Evidence: `.webtolk/artifacts/assurance/webtolk-production-rest-fill-generation-2026-07-11.md`, `.webtolk/tmp/webtolk-wtllms-rest-fill-result-2026-07-11.json`, `.webtolk/tmp/webtolk-wtllms-public-check-2026-07-11.json`.

## 2026-07-11T17:54:00+04:00 - REST generate endpoint add-back

- Added authenticated `POST /api/index.php/v1/wtllms/generate` route and API controller task `generateFiles()`.
- Updated public schema descriptor and README to document the new generation endpoint.
- Rebuilt `.packages/pkg_wtllms_1.0.0.zip` SHA256 `9727AE0B24CE5E0203CD5FE1F7C6DEC4A8798D4747239CE671A13E2F090E1BD8`, size `125322` bytes.
- Installed the package on `joomla.local` through Joomla CLI fallback and verified authenticated POST generation, unauthenticated 401, public schema, and regenerated public root files.

- 2026-07-11T18:07:15+04:00 REST schema field parity and toolbar options restored; package rebuilt SHA256 1FF992708D45EFD217FEF951B33CD54B9D58729333A659CDF4C83F66B3C9D9FC, size 126074 bytes.

- 2026-07-11T18:11:06+04:00 Added public schema authentication block and refined llms.txt agent guidance; rebuilt and installed package SHA256 598EC58E92CD22598829E7F91D55F567F076239886E06E53445E3C95D5ED3761, size 126250 bytes.

## 2026-07-11T18:58:00+04:00 - dashboard AI-agent prompt release cycle

- Added localized dashboard prompt details/pre/copy UI and prompt payloads in component media.
- Rebuilt .packages/pkg_wtllms_1.0.0.zip SHA256 0FDF3A757C20A05800701A07EAFB4B0A7CDACC3FC5B90761A26673D477E305AB, size 141119 bytes.
- Browser-installed package on joomla.local, verified dashboard prompt, copy behavior, generation, and public AI files.

## 2026-07-11T21:40:28+04:00 - Dashboard AI prompt details overflow
- Task: constrain the large AI-agent prompt block on the WT LLMs dashboard so the opened details element fits within the Bootstrap row.
- Files: com_wtllms/admin/tmpl/main/default.php.
- Status: implemented source-level UI adjustment; package rebuild/install not requested in this microtask.
- Risks: live stand will need package reinstall or source sync before browser DOM reflects this exact tweak.

## 2026-07-11T23:06:34+04:00 - Package rebuild, commit and push requested
- Task: rebuild pkg_wtllms package and deliver current repository state by git commit/push.
- Package: .packages/pkg_wtllms_1.0.0.zip.
- SHA256: D241F4FDB534F83BD3DE2A7032A9693259FE564AAA665593FBF00681913C80B9.
- Size: 141172 bytes.
- Status: package rebuilt; commit/push in progress.
