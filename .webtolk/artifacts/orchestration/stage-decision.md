# Stage Decision

## 2026-07-11T10:03:52+04:00 - Joomla 6 PHPDoc release closure

- Current stage: `release`.
- Decision: PHPDoc coverage, controller necessity analysis, package delivery, admin smoke, and REST CRUD assurance passed.
- Controller decision: retain Intent/Page item and collection controllers.
- Next stage: `intake-ready`.

## 2026-07-11T09:44:46+04:00 - llms.txt menu release closure

- Current stage: `release`.
- Decision: the llms.txt administrator-menu regression is fixed, packaged, installed, and browser-verified against Profile.
- Next stage: `intake-ready`.

## 2026-07-11T09:42:15+04:00 - llms.txt schema-guidance release closure

- Current stage: `release`.
- Decision: requested public-schema clarification is implemented, packaged, installed, and verified on demo-j5.
- Next stage: `intake-ready`.

## 2026-07-11T09:31:53+04:00 - Release closure after demo-j5 correction

- Current stage: `release`.
- Decision: implementation and assurance gates passed for the requested toolbar, generation-message, dashboard-file-info, public-schema, external inventory, REST population, and regeneration scope.
- Package truth: `.packages/pkg_wtllms_1.0.0.zip`, SHA256 `29C374AA7FAF5B99EB82EBA88E5C70999101ED90E4EB0F9E0FFC3867D67196D2`, installed on demo-j5.
- Runtime truth: 9 intents, 32 canonical pages, valid public llms.txt/llms.json, and 32/32 canonical URLs HTTP 200.
- Residual: generated-root-file uninstall policy remains outside this correction and requires an owner decision before implementation.
- Next stage: `intake-ready` for new work, or `implementation` only if the owner selects an uninstall cleanup policy.

## 2026-07-11T09:05:05+04:00 - Demo J5 Full Cycle

- Current stage: `assurance`.
- Decision: core runtime acceptance passed, but release gate is conditional because two medium and two low findings remain open.
- Required assurance artifacts are populated and linked from the artifact index.
- Tool policy: PhpStorm MCP and Serena were attempted first; Serena had no PHP language server. Chrome DevTools MCP was unavailable, so Playwright MCP served as browser fallback. Shell was limited to external platform docs, Git/hash/time checks, and logged telemetry.
- Next skill: `implementation` for dashboard/status, success-message, and schema-route text fixes.
- Owner decision required before implementation: whether uninstall removes generated `/llms.txt`, `/llms.json`, and legacy `/llms-full.txt`, or preserves them with an explicit warning.

## 2026-07-09T13:17:22+04:00 - stable 1.0.0 release packaging completed locally

- Current stage: `release-delivery`.
- Decision: formalize the existing beta4 payload as stable `1.0.0` without adding a new functional code delta.
- Release basis: package/component/system-plugin/webservices-plugin manifests and `.webtolk/build/*.json` are aligned on `1.0.0`; the final package is `.packages/pkg_wtllms_1.0.0.zip`, SHA256 `6355AA9962134B780FB6E2E6F3ADA3767609E39F52EE3AEE9A6B9F8992057AD9`, size `106605` bytes.
- Assurance basis: Phing build passed; archive forbidden-entry and manifest-version guards passed; touched PHP lint passed; `git diff --check` passed after EOF normalization.
- Delivery note: this closes local packaging and artifact synchronization for the stable line only. Joomla install/update and browser/runtime proof were not rerun for the exact `1.0.0` archive.
- Next stage: after VCS delivery, the repository returns to `intake-ready`; optional future assurance is a fresh Joomla install/runtime smoke for the stable package.


## 2026-07-09T12:16:48+04:00 - extraction-scope question closed by existing plugin parameter

- Current stage: intake-ready.
- Decision: do not keep / and /joomshopping Markdown scope as an open product backlog item. The owner clarified that this is already solved by the system-plugin parameter deciding whether Markdown uses the whole page or only the component output.
- Repository state: branch main...origin/main, clean working tree, HEAD 6653ac8 Close day with demo-j5 investigation checkpoint, ahead/behind /0.
- Practical implication:
  - remaining parity differences on root/home routes are currently a runtime/plugin-configuration choice;
  - there is no active implementation task unless the owner later requests a code change beyond the existing parameterized behavior.
- Next stage: fresh intake-scope for the next owner request.
## 2026-07-09T11:28:48+04:00 - flow immersion refresh and closure-commit reconciliation

- Current stage: `intake-ready`.
- Decision: keep the repository closed for implementation. This slice only reloads flow truth, reloads Joomla platform knowledge, and corrects stale orchestration/context references to the real closure commit.
- Repository state: branch `main...origin/main`, clean working tree, `HEAD 6653ac8 Close day with demo-j5 investigation checkpoint`, ahead/behind `0/0`.
- Verified project state:
  - the latest committed closure is `6653ac8`, not the stale `1020e71` references left in some older flow artifacts;
  - the latest local package remains `.packages/pkg_wtllms_1.0.0-beta4.zip` with local static/package verification only;
  - no active implementation backlog remains in `todo.md`;
  - the only open question is whether `/` and `/joomshopping` Markdown should include surrounding module output or remain component-scoped.
- Tool policy result: Serena-first passed, shared Joomla knowledge was loaded before status reporting, and shell was used only as controlled fallback for non-code flow docs, git/package evidence, and artifact synchronization.
- Next stage: start fresh from `intake-scope` unless the owner explicitly resumes the root/home extraction-scope decision.
## 2026-07-07T21:16:04+04:00 - end-of-day checkpoint after demo-j5 investigation push

- Current stage: `intake-ready`.
- Decision: close today's slice with no active implementation work left in the repository.
- Repository state: branch `main`, clean working tree, latest pushed commit `6653ac8 Close day with demo-j5 investigation checkpoint`.
- Verified investigation state:
  - product-page Markdown fix remains good on the tested routes;
  - `/joomshopping.md` misses surrounding module output, not the JoomShopping category component body;
  - `joomshopping/zhenskaya-odezhda.md` already contains nested subcategory and category products;
  - `/` and `/joomshopping` still need a product-scope decision if module output should be included in Markdown.
- Next stage: start fresh from `intake-scope` unless the owner explicitly resumes the extraction-scope decision for root/home routes.

## 2026-07-07T18:18:00+04:00 - JoomShopping category-root loss is module output, not lost component body

- Current stage: `investigation-ready`.
- Decision: do not treat `/joomshopping.md` as a JoomShopping category parsing bug.
- Verified cause:
  - the category component body that JoomShopping itself renders is already present in Markdown;
  - the missing product cards/prices belong to separate page modules, primarily `WT Joomshopping Swiper.js carousel`, plus the visible last-seen-products module block;
  - current `extraction_method=component` excludes those module blocks before Markdown conversion.
- Practical implication: including that content would be a broader extraction-scope/product decision, not a narrow selector bugfix.
- Next stage: decide whether Markdown should stay component-scoped for such routes or intentionally include selected module output.

## 2026-07-07T18:05:00+04:00 - plugin settings are implicated in the two remaining parity gaps

- Current stage: `investigation-ready`.
- Decision: keep the product-page selector fix as closed for the tested routes and treat the remaining homepage/category-root mismatch as a settings-plus-extraction problem.
- Verified config impact:
  - recorded live admin evidence already shows `extraction_method=component` on `demo-j5`;
  - source returns the component buffer first in that mode;
  - configured/default strip selectors include `.module` and `.moduletable`.
- Practical implication:
  - homepage and category-root module content can be lost before conversion because it is outside the component buffer;
  - even broader extraction would still need strip-selector review.
- Next stage: controlled runtime comparison of `component` vs broader extraction mode, then strip-selector narrowing if needed.

## 2026-07-07T17:31:45+04:00 - demo-j5 beta4 external assurance found two remaining parity gaps

- Current stage: `assurance / investigation-ready`.
- Decision: do not reopen the earlier product-page selector-refinement work. The tested product routes now look correct from the public stand, but two broader Markdown parity gaps remain on other route types.
- Assurance basis:
  - external browser-first comparison covered `10` HTML pages and their Markdown alternates on `https://demo-j5.web-tolk.ru/`;
  - article list, article pages, tested product pages, contacts, and WT Yandex map item pages preserved their main visible content;
  - homepage Markdown and JoomShopping category-root Markdown did not preserve full visible body content.
- Findings that remain open:
  - `/?markdown=1` is skeletal compared with `/`;
  - `/joomshopping.md` drops the visible product-card listing and prices from `/joomshopping`.
- Environment note: shell/Python HTTPS probes to the stand reported TLS/certificate failures in this environment, so the assurance evidence is browser-snapshot based.
- Next stage: `investigation` for homepage/category-root Markdown extraction parity, unless the owner wants to stop at the verified product-page fix and document the remaining gaps as accepted scope.

## 2026-07-07T15:38:16+04:00 - beta4 release built with local static/package assurance

- Current stage: `release / static-assurance`.
- Decision: package the accumulated selector-refinement and builder-service cleanup as `pkg_wtllms 1.0.0-beta4`.
- Release basis: manifests and `.webtolk/build/*.json` are aligned on `1.0.0-beta4`; the final package is `.packages/pkg_wtllms_1.0.0-beta4.zip`, SHA256 `B4BF089BF9B2FBA40034FE8F931CA0FA61984BB390F7C43684D512AE2E01A48D`, size `106620` bytes.
- Assurance basis: touched PHP lint passed; manifest XML parse passed; Phing build passed; archive scratch-file guard passed after exclude tightening; `git diff --check` passed with only CRLF warnings.
- Delivery note: this slice closes local packaging and artifact synchronization only. Joomla install/update and browser/runtime proof were not rerun.
- Open backlog: no active implementation backlog remains.
- Next stage: `release-delivery` is locally complete for commit/push; optional future assurance would be a fresh Joomla install/runtime smoke for beta4.


## 2026-07-07T15:05:00+04:00 - Builder-service duplication cleanup completed with local assurance

- Current stage: `implementation / static-assurance`.
- Decision: close the long-running builder-duplication P1 at source level. The shared helper is extracted, both builders now consume it, and local static/helper-smoke verification passed without changing constructor call sites.
- Implementation basis: added `BuilderSupportService`; moved duplicated profile-loading, contact URL, rendered-text normalization, row normalization, and list-splitting behavior out of `JsonBuilderService` and `TxtBuilderService`; kept TXT-only JSON-list decoding explicit.
- Assurance basis: `php -l` passed for the three affected service files; helper smoke covered CSV/line/mixed-list parsing and row normalization; `git diff --check` passed with only LF/CRLF warnings.
- Not performed: package rebuild, Joomla install/update, browser/runtime proof.
- Open backlog: no active implementation backlog remains.
- Next stage: `intake-scope` for a new request, or `release-delivery` only if the owner wants a fresh package/install verification pass for the latest local refactor state.

## 2026-07-07T14:23:58+04:00 - Recovery sync after verified July 6 live fix

- Current stage: `orchestration / status-recovery`.
- Decision: do not reopen implementation for the reported `demo-j5` Markdown regression. The real stop point is the dirty July 6 continuation whose live browser evidence already shows the issue closed for the tested JoomShopping case.
- Flow basis: project-local `.webtolk` config, rules, context, artifact index, stage decision, handoff, TODO, logs, and evolution cursor were reloaded and compared against the recorded July 6 assurance evidence.
- Platform basis: Joomla platform contract and local Joomla toolkit knowledge were reloaded from `E:/.agents/...` before reporting state.
- Repository state: branch `main...origin/main`, `HEAD 4f9f17b Release pkg_wtllms 1.0.0-beta3 head-only LLM discovery`, dirty working tree with July 6 selector-refinement code/artifact changes already present.
- Package state: latest release-verified beta3 hash remains `39D14352714A109933B0BB203140989650C35CEE965A8153A736B4974DBAEE97`; latest local rebuilt beta3 package on this checkout is SHA256 `FC8FB2E2D23958045D7B6730BC3F51B24D0A141E8CA85021CD3E1AD463529092`, size `107858` bytes.
- Assurance basis: `.webtolk/artifacts/assurance/browser-verification-report.md` records that the live plugin form contains `preserve_selectors`, saved `preserve_selectors=form.jshop`, and `test-product-1.md` again contains price, cart CTA, options, characteristics, description, breadcrumbs, and JSON-LD.
- Open backlog: only P1 builder-service duplication cleanup remains.
- Next stage: `intake-scope` for a new request, `release-delivery` if the owner wants the July 6 continuation formalized as a separate delivery slice, or `implementation` only for the remaining builder-service duplication cleanup.

## 2026-07-06T13:52:05+04:00 - Selector-refinement implementation with remote-runtime blocker

- Current stage: `implementation / static-assurance`.
- Decision: the selector-cleanup refinement is implemented in source and packaged locally, but the stage cannot advance to completed remote assurance or release delivery from this environment.
- Implementation basis:
  - added `preserve_selectors`;
  - removed blanket form/control stripping from hardcoded cleanup;
  - made strip selectors respect protected nodes;
  - updated cache-key dimensions and administrator field guidance.
- Local verification basis:
  - PHP syntax passed;
  - plugin manifest XML parse passed;
  - Phing package rebuild passed;
  - local package `.packages/pkg_wtllms_1.0.0-beta3.zip` now has SHA256 `FC8FB2E2D23958045D7B6730BC3F51B24D0A141E8CA85021CD3E1AD463529092`.
- Remote blocker:
  - Playwright MCP repeatedly timed out on `https://demo-j5.web-tolk.ru/administrator/`;
  - later MCP navigation also timed out on the public product URL;
  - shell HTTPS probes to the stand failed with SSL/TLS connection errors, so fallback deploy was not available either.
- Next stage: resume at `assurance / release-delivery` only after stand reachability is restored or another environment performs the install. The first required proof is `test-product-1.md` containing the product body after either precise strip-selector tuning or the new `preserve_selectors` setting.

## 2026-07-06T12:50:12+04:00 - Markdown cleanup selector design after demo-j5 investigation

- Current stage: `investigation / architecture`.
- Decision: do not change code in this pass. The confirmed blocker is the Markdown cleanup policy, not the request trigger or the converter core.
- Runtime basis: `demo-j5` JoomShopping product HTML keeps the business content inside `form.mb-4.row.g-0.jshop`, while the `.md` version loses title/price/options/attributes after cleanup.
- Admin basis: the live plugin uses `extraction_method=component` and a strip list that still contains raw `form`.
- Code basis already confirmed in the current investigation: cleanup removes forms unconditionally and then applies configured strip selectors, so the product subtree is deleted before Markdown conversion.
- Architecture decision:
  - add `preserve_selectors`;
  - stop blanket form stripping;
  - expand selector matching for exact selectors such as `form#callback` and `form.form-select#callback`;
  - keep heuristics conservative and lower priority than protected nodes.
- Next stage: `implementation` only after the owner asks to build this selector-refinement slice; verification must use `demo-j5` product HTML/Markdown parity and at least one real noisy-form case.

## 2026-07-05T09:22:48+04:00 - Flow recovery on clean beta3 checkout

- Current stage: `orchestration / status-recovery`.
- Decision: do not advance implementation, assurance, release, or evolve in this pass. The correct stop point is already a closed `1.0.0-beta3` release line with clean repository state.
- Flow basis: project-local `.webtolk` config, rules, context, flow-orchestrator contract, artifact-policy contract, artifact index, handoff, todo, logs, and evolution cursor were reloaded.
- Platform basis: Joomla platform contract and local Joomla toolkit knowledge were reloaded from `E:/.agents/...` according to the current project instruction.
- Repository state: branch `main`, `HEAD 4f9f17b Release pkg_wtllms 1.0.0-beta3`, clean working tree.
- Package state: `.packages/pkg_wtllms_1.0.0-beta3.zip`, SHA256 `39D14352714A109933B0BB203140989650C35CEE965A8153A736B4974DBAEE97`, size `105331` bytes.
- Open backlog: only P1 builder-service duplication cleanup remains.
- Tool policy result: Serena-first passed; PhpStorm MCP exposed only Git-root inspection in this session; shell fallback was used for non-code artifacts/docs and exact git/package/hash evidence.
- Next stage: `intake-scope` for a new request, or `implementation` only if the owner explicitly resumes the open P1 builder-service duplication cleanup.

## 2026-07-04T14:55:00+04:00 - beta3 demo-j5 head-only LLM discovery fix

- Current stage: release / assurance / evolve complete.
- Decision: bump from `1.0.0-beta2` to `1.0.0-beta3` because the public HTML behavior changed: LLM discovery links must not render as visible page text.
- Implementation: removed `.wt-llms-page-links` body injection and obsolete plugin settings; kept discovery through Joomla `Document::addHeadLink()` in `onBeforeCompileHead`; added `/llms-full.txt` to the head link set.
- Platform basis: Joomla `onBeforeCompileHead` is the correct layer for document head metadata; normal page body mutation in `onAfterRender` is no longer used for LLM discovery.
- Package state: `.packages/pkg_wtllms_1.0.0-beta3.zip`, SHA256 `39D14352714A109933B0BB203140989650C35CEE965A8153A736B4974DBAEE97`, size `105331` bytes.
- Verification: PhpStorm MCP, PHP lint, XML parse, archive guards, Joomla demo-j5 install, Playwright DOM head/body check, REST public schema/authenticated profile, root AI-file HTTP checks, and Markdown alternate checks passed.
- Next stage: no follow-up for this defect; open backlog remains P1 builder-service duplication cleanup unless owner reprioritizes.

## 2026-07-04T11:35:31+04:00 - Project flow reload on E checkout

- Current stage: orchestration / status-recovery.
- Decision: the current code baseline is `pkg_wtllms 1.0.0-beta2` on `main`, with source and flow history already committed. This pass does not advance implementation, assurance, or release.
- Flow basis: project-local `.webtolk` config, rules, context, flow-orchestrator contract, artifact index, handoff, todo, logs, and evolution cursor were reloaded.
- Platform basis: Joomla platform contract and local Joomla toolkit knowledge were loaded from `E:/.agents/...` according to the current project instruction.
- Repository state before this artifact refresh: branch `main`, `HEAD 77e6ff7 plg_system_wtmdsitealternateversion 1.0.0-beta2 - Improve LLM discovery metadata`, clean working tree.
- Version state: package, component, system plugin, webservices plugin, and `.webtolk/build/*.json` metadata are aligned on `1.0.0-beta2`.
- Package state: `.packages/pkg_wtllms_1.0.0-beta2.zip` was rebuilt locally through Phing. Final SHA256 is `05A421B5765B60E945F9EFE3284D780FF732EEBF74F8B02CE68A13B5623377C9`.
- Packaging decision: exclude root `*.tmp` and `admin-dashboard.yml` from the package payload because they are local scratch/helper files and not Joomla installable extension files.
- Verification: PhpStorm inspections found no errors in the main system plugin file or package config; PHP syntax passed; archive guard found required entries, no forbidden local metadata, and all manifest versions aligned on `1.0.0-beta2`.
- Open backlog: only P1 builder-service duplication cleanup remains.
- Next stage: `intake-scope` for a new request, `implementation` for the open P1, or `release-delivery` if the next step is Joomla install/runtime verification for the rebuilt beta2 package.

## 2026-07-02T17:38:39+04:00 - Optional LLM page links service block

- Current stage: release / assurance / evolve complete.
- Decision: keep the release line at `1.0.0-beta2` because this is a continuation of the same owner-requested public HTML discovery behavior before delivery; rebuild the same package version with a new hash and full evidence.
- Implementation: `plg_system_wtmdsitealternateversion` now has `add_llms_page_links` and `llms_page_links_position`; the position field is hidden with `showon` until the block is enabled.
- Platform basis: visible page-body mutation belongs in `onAfterRender`, while the existing Markdown alternate response path remains isolated from normal HTML decoration.
- Package state: `.packages/pkg_wtllms_1.0.0-beta2.zip`, SHA256 `D414E173CFB9449441D590C4BC9ACD11689D5BFB95AC843F1F4819C7848AABAF`.
- Verification: PHP syntax passed; plugin manifest XML parse passed; manifest language keys present in EN/RU; archive guard found the new helper, `llms-full.txt`, and `showon`; package installed on `joomla.local`; default-disabled, bottom, and top runtime checks passed; plugin params and disabled state were restored.
- Next stage: no follow-up for this feature; open backlog remains P1 builder-service duplication cleanup.

## 2026-07-02T17:26:48+04:00 - llms-txt head discovery link

- Current stage: release / assurance / evolve complete.
- Decision: adding `<link rel="llms-txt" type="text/plain" href="/llms.txt">` changes the public site HTML contract, so the release line is bumped from `1.0.0-beta1` to `1.0.0-beta2`.
- Implementation: `plg_system_wtmdsitealternateversion` now adds the `llms-txt` head link in the existing `handleBeforeCompileHead()` path, immediately after the existing markdown alternate link.
- Platform basis: Joomla system plugin event `onBeforeCompileHead` is the correct head-mutation layer; no raw output mutation or template override is needed.
- Package state: `.packages/pkg_wtllms_1.0.0-beta2.zip`, SHA256 `EA8CA108105835BEED513CF4B61D084A5741D449E09B5182F06B7D3C2DE36BD7`.
- Verification: PHP syntax passed; manifest versions align on `1.0.0-beta2`; manifest XML parse passed; archive guard passed; package installed on `joomla.local`; frontend head contains `href="/llms.txt" rel="llms-txt" type="text/plain"` while the plugin is enabled; system plugin was restored to disabled after smoke.
- Next stage: no follow-up for this feature; open backlog remains P1 builder-service duplication cleanup.

## 2026-07-02T16:55:47+04:00 - Project flow reload and status recovery

- Current stage: orchestration / status-recovery.
- Decision: code, package, and stand runtime remain unchanged in this pass; the correct action is to keep the project at the verified `1.0.0-beta1` baseline and route the next actual work through fresh intake or the single open P1 implementation item.
- Flow basis: project-local `.webtolk` config, rules, context, flow-orchestrator contract, artifact policy, artifact index, handoff, todo, logs, and evolution cursor were reloaded.
- Platform basis: Joomla platform contract and local Joomla toolkit knowledge were reloaded from `D:/.agents/...`; historical `E:` paths in older evidence are treated as previous-machine records.
- Repository state before artifact refresh: branch `main`, `HEAD e6b5412 Release 1.0.0-beta1`, clean against `origin/main`; after this recovery pass the only expected dirty files are `.webtolk` recovery artifacts/logs.
- Package state: `.packages/pkg_wtllms_1.0.0-beta1.zip`, SHA256 `870ADEDE51A0699F8A1A5FA10058AC851D326F85E3FB3F6EB215EC1B092A1DA3`, size `117454`.
- Verification: manifest/build metadata is aligned on `1.0.0-beta1`; Serena found the current MainController, WtllmsController, JsonBuilderService, TxtBuilderService, and Markdown alternate system plugin anchors.
- Open backlog: only P1 builder-service duplication cleanup remains.
- Next stage: `intake-scope` for a new request, or `implementation` for the open P1 after restating parity checks.

## 2026-07-01T15:20:00+04:00 - API controller consolidation

- Current stage: release/assurance/evolve complete for API controller consolidation.
- Decision: collapse the route-bound REST API surface to one `WtllmsController` plus the internal `AbstractApiController` base. Separate endpoint controllers do not encode separate ACL or business rules in this component.
- ACL basis: `access.xml` exposes component-level actions only, and REST authorisation checks `core.manage`, `core.create`, `core.edit`, and `core.delete` against `com_wtllms`.
- Joomla basis: local Joomla 6.1 `ApiRouter::createCRUDRoutes()` expands to plain `Route` objects; core `com_content` keeps its own API controller surface small and does not multiply controllers for unrelated components' resources.
- Package state: `.packages/pkg_wtllms_0.1.30.zip`, SHA256 `2B8AEBEBF61775F07708C40A65680C0D4D63F7CBBB2FED050935976EF36AE038`.
- Verification: PHP lint passed for `WtllmsController.php`, `script.php`, and webservices route plugin; PhpStorm reports no errors; source/archive search confirms deleted API controllers are gone; browser installer passed on `joomla.local`; public schema `200`; REST fill/edit cycle passed; dashboard generation remains the only generation entrypoint and public files reflect edited REST data.
- Stand note: core Basic API authentication plugin was enabled for Basic Auth testing because it was disabled on the Joomla 6.1.1 stand; WT LLMs webservices plugin is now enabled by package postflight.
- Next stage: remaining open backlog is P1 builder-service duplication cleanup, unless owner reprioritizes.

## 2026-07-01T14:50:00+04:00 - P1 admin generation entrypoint cleanup

- Current stage: implementation/static-assurance complete for the owner-directed P1 cleanup.
- Decision: enforce one external generation entrypoint. Remove administrator `DocumentController::generate()`, API `DocumentController::generate()`, and REST route `POST v1/wtllms/document/generate`; keep only dashboard `main.generate`.
- Verification: Serena/source search after removal shows only `MainController::generate()` in active source; no `/document/generate`, `document.generate`, schema endpoint, or README endpoint remains; PHP lint passed for changed PHP files; `git diff --check` passed with line-ending warnings only.
- Package state: no package rebuild in this step because `.packages` is absent in this clone.
- Next stage: implementation can resume on the remaining P1 builder-service duplication cleanup, or release packaging can rebuild/install this cleanup when requested.

## 2026-06-29T21:31:00+04:00 - Joomla standards/security audit hardening complete

- Current stage: release/assurance/evolve complete after Joomla standards audit, security audit, code-style hardening, package rebuild, stand install, REST/frontend verification, and artifact update.
- Decision: no confirmed real exploitable security vulnerability was found. The applied changes are Joomla-canonical/code-style hardening: remove duplicate deprecated formvalidator loading, gate CRUD toolbar actions by component permissions, and normalize formatting deviations.
- Verification: PHP lint for 66 files passed; `git diff --check` passed; package `.packages/pkg_wtllms_0.1.30.zip` SHA256 `46D60AAEF31ADF628C41BA9A137BFCFC6CD4E9E9865467F4EB0EA9E25EE9E4C6` installed on `joomla.local`; REST public schema `200`; unauthenticated protected profile `401`; authenticated profile `200`; `POST /document/generate` `200`; frontend AI files `200` and `/llms.json` is valid JSON.
- Tooling note: browser installer/login was attempted first but Playwright button interaction stayed unstable; Joomla CLI installer fallback was used and recorded.
- Next stage: implementation can resume on the remaining open P1 tasks: admin-generation-entrypoint cleanup and builder-service duplication cleanup.

## 2026-06-29T20:57:04+04:00 - REST auth route-defaults P1 closed

- Current stage: release/evolve complete after REST-auth fix, package rebuild, Joomla administrator browser install, runtime REST verification, and debug restoration.
- Decision: the 500 was caused by non-core WT LLMs webservices route defaults. The fixed route map now uses Joomla core-style defaults: protected routes explicitly set `public => false`, public schema overrides to `public => true`, and the custom `format` default is removed.
- Verification: unauthenticated `GET /api/index.php/v1/wtllms/profile` returns HTTP 401; unauthenticated `GET /api/index.php/v1/wtllms/llms.json/schema` returns HTTP 200; removed `/api/index.php/v1/wtllms/schema` returns HTTP 404; authenticated `GET /profile` returns HTTP 200.
- Package state: `.packages/pkg_wtllms_0.1.30.zip`, SHA256 `8DECDC38214353E2BE9247D2F3EAA06DEFC6FC5456ECD371FE16697DB74AFBD7`.
- Test-site debug state restored: `debug=false`, `error_reporting=default`.
- Next stage: implementation can resume on the remaining active P1 tasks: admin-generation-entrypoint cleanup and builder-service duplication cleanup.

## 2026-06-29T18:50:00+04:00 - Full assurance complete with REST auth finding

- Current stage: assurance complete after browser user flow, REST contract testing, generated AI-file validation, import override cycle, and content-history verification.
- Decision: runtime behavior is mostly accepted for the tested user flows, but release-quality assurance has one active P1 finding: unauthenticated protected REST endpoints return HTTP 500 with an empty message instead of controlled 401/403.
- Generated AI-file state: structured `/llms.json` is valid and includes browser/REST markers; `/llms.txt` is useful; `/llms-full.txt` remains the known technical stub.
- Next stage: implementation should prioritize REST auth error handling, then the existing P1 cleanup tasks.
- Evidence: `.webtolk/artifacts/assurance/full-user-browser-rest-ai-agent-report-2026-06-29.md`.

## 2026-06-29T18:14:24+04:00 - P3 closed, artifacts reconciled

- Current stage: release/evolve complete after P3 language cleanup, package rebuild, browser install, installed-payload guard, and artifact reconciliation.
- Decision: P3 is closed. `COM_WTLLMS_TOOLBAR_GENERATE` is removed from source/package/installed EN/RU language files.
- Reconciliation: admin-generation-entrypoint P1 remains open because `DocumentController::generate()` still exists even though `document.generate` references are gone and `main.generate` is the visible dashboard path.
- Next stage: implementation can resume on open P1 items.
- Package state: `.packages/pkg_wtllms_0.1.30.zip`, SHA256 `C9665FA89BD0E22E3BCA3DD52773EE16D70344631A71C5670A56BE630472FBB6`.

## 2026-06-29T17:51:47+04:00 - P2 closed, release/evolve complete

- Current stage: evolve complete after P2 implementation, assurance, package rebuild, browser install, runtime REST smoke, and artifact update.
- Decision: P2 is closed. REST API model wrappers were extra surface and are removed; controllers bridge to administrator models. The public schema request is preserved and verified.
- Next stage: implementation can resume on the remaining active TODO items, starting with P1 builder-service duplication unless owner reprioritizes.
- Package state: `.packages/pkg_wtllms_0.1.30.zip`, SHA256 `A0838EA774A69C846A5A5B64E6F112F7F1EC9D4577FAE1E7E480327EA870B9F4`.

## Timestamp
2026-06-29T11:35:11+04:00

## Stage
orchestration / investigation

## Task
Reload `.webtolk` development-flow state, reload Joomla platform knowledge, verify required artifacts, and report the real stop point.

## Decision
- The current verified baseline is `pkg_wtllms 0.1.30`.
- Verified package remains `.packages/pkg_wtllms_0.1.30.zip`.
- SHA256 remains `A1424BC281330FD8633902D48D58B056BE23DDC29A2BA800AF836D4C160E6F54`.
- `.webtolk/evolutions/cursor.json` has no pending patches and points to `pkg-wtllms-0.1.30-llms-json-multiline-arrays-pre-trigger-2026-06-28`.
- Required stage artifacts are present across intake, investigation, domain, architecture, implementation, assurance, release, and evolve.
- Joomla platform knowledge was reloaded from the shared local contract and toolkit before reporting status.

Verification summary:
- `.webtolk/context/project-context.yaml`, `.webtolk/evolutions/cursor.json`, orchestration files, artifact index, and logs were reconciled.
- `flow-orchestrator` was loaded from local `README.md` and `contract.yaml`; the expected `SKILL.md` file is absent.
- No code, package, database, or stand runtime state was changed in this recovery pass.

## Next Skill
`intake-scope` for the next explicit feature/fix, or `implementation` only after the owner selects one existing backlog item from `.webtolk/artifacts/orchestration/todo.md`.

## Timestamp
2026-06-28T23:10:15+04:00

## Stage
release / assurance / evolve

## Task
Fix multiline rule-field output in generated `llms.json` before plugin trigger and remove the extra unreleased fallback layer.

## Decision
- The requested fix belongs in `JsonBuilderService` before `onWtllmsBeforeGenerateJson`, not as a post-trigger coercion step.
- Multiline rule fields are now assembled once through `applyMultilineRuleFields()` before plugins run.
- The unfinished unreleased `0.1.31` drift was corrected back to the intended `0.1.30` release line so manifests and build configs are aligned again.
- `0.1.30` is installed on `joomla.local`, root files were regenerated, and final disk plus HTTP `llms.json` now show `fallback_behavior` as an array.

Verification summary:
- Package `.packages/pkg_wtllms_0.1.30.zip` built with SHA256 `A1424BC281330FD8633902D48D58B056BE23DDC29A2BA800AF836D4C160E6F54`.
- Installed `JsonBuilderService.php` contains `applyMultilineRuleFields()` and no `normalizeMultilineRuleFields()`.
- Final disk and HTTP `llms.json` both render `fallback_behavior` as a two-item JSON array.

## Next Skill
None for this fix unless the owner wants the raw import override contract normalized separately in a future slice.

## Timestamp
2026-06-28T22:25:08+04:00

## Stage
release / assurance / evolve

## Task
Render office info in `llms.txt` as nested lists and change `generated_at` to ISO datetime.

## Decision
- The office formatting issue belonged in `TxtBuilderService`, not in profile storage or REST transport.
- `llms.txt` now emits one parent `Office` bullet plus nested detail bullets.
- `llms.json.generated_at` now uses ISO 8601 datetime with timezone offset, and the public schema descriptor matches that runtime contract.
- Because public generated output changed in both root files, the release line was bumped to `0.1.29`.
- `0.1.29` is installed on `joomla.local`, root files were regenerated, and final HTTP output matches the installed code.

Verification summary:
- Package `.packages/pkg_wtllms_0.1.29.zip` built with SHA256 `FAD8CF4DAE3E90CF43CA732EA3E273719FFE051FF9CA748FD1A6BEC73C24B0D9`.
- Installed `TxtBuilderService.php` contains `appendOfficeRows()`.
- Installed `JsonBuilderService.php` contains `Factory::getDate()->format(DATE_ATOM)`.
- Final HTTP `llms.txt` renders nested office bullets and final HTTP `llms.json` returns ISO datetime `generated_at`.

## Next Skill
None for this fix unless the owner wants the current generation-language behavior normalized next.

## Timestamp
2026-06-28T21:19:16+04:00

## Stage
release / assurance

## Task
Fix the broken `fallback_behavior` line in generated `joomla.local/llms.txt`.

## Decision
- The bug was in `TxtBuilderService`, not in stored profile data.
- Multiline `fallback_behavior` now renders as nested Markdown bullets.
- Because the generated user-facing artifact changed, the release line was bumped to `0.1.28`.
- `0.1.28` is installed on `joomla.local`, and final HTTP `llms.txt` output is corrected.

Verification summary:
- Package `.packages/pkg_wtllms_0.1.28.zip` built with SHA256 `DD556E70A1A31F34929E8DD4C63DF5472B1B5BF07FFF1835313A9B5725020BDB`.
- Installed manifest XML files and `#__extensions.manifest_cache` confirm `0.1.28`.
- Installed `TxtBuilderService.php` contains `appendMultilineRule()`.
- `http://joomla.local/llms.txt` now shows the fallback rule as a nested list.

## Next Skill
None for this fix unless the owner wants the English/Russian generation-language behavior reviewed next.

## Timestamp
2026-06-28T20:41:34+04:00

## Stage
release / assurance

## Task
Reinstall the package with the canonical page save validation fix on `joomla.local`.

## Decision
- Rebuilt `.packages/pkg_wtllms_0.1.27.zip` and reinstalled it on `joomla.local`.
- Verified installed extension metadata remains at `0.1.27`.
- Verified the installed payload, not just the archive: `administrator/components/com_wtllms/forms/page.xml` on the stand now contains the fixed non-required `url` field contract.

Verification summary:
- Phing package release target finished successfully.
- Joomla CLI installer returned `[OK] Extension installed successfully.`.
- Installed component file check confirms `showon="use_menu_item:0"` without unconditional `required="true"` on field `url`.

## Next Skill
`assurance` for an interactive administrator save smoke if the owner wants a real `page.save` browser proof next.

## Timestamp
2026-06-28T18:53:59+04:00

## Stage
implementation / assurance

## Task
Fix the save error in `view=page&layout=edit`.

## Decision
- The current root cause is the page-form XML contract, not the page table/model save logic.
- `com_wtllms/admin/forms/page.xml` no longer marks `url` as unconditionally required while it is hidden for the `Use Menu Item = Yes` branch.
- Conditional enforcement remains in `PageTable::check()`, which is the correct layer for mutually exclusive `menu_item_id` / `url` requirements.

Verification summary:
- `page.xml` parses successfully after the edit.
- The page form no longer contains a `required + showon` conflict.
- `PageTable::check()` still enforces both conditional branches.

## Next Skill
`assurance` for a real administrator save smoke on `joomla.local` once working administrator credentials/session are available for browser verification.

## Timestamp
2026-06-28T18:16:02+04:00

## Stage
assurance / orchestration

## Task
Persist the read-only codebase audit results and split the follow-up work into separate todo items.

## Decision
- The audit result is now persisted in `.webtolk/artifacts/assurance/review-findings.md`.
- Follow-up work is split into `.webtolk/artifacts/orchestration/todo.md` with four separate tasks instead of one vague cleanup note.
- No source, package, database, or installed-stand changes were made in this pass.

Verification summary:
- Project search showed no existing dedicated todo artifact, so a project-local orchestration todo file was created for this repo.
- Static audit evidence remains: active payload PHP 8.1 lint passed, no obvious active `JFactory`/`jexit()`/typed-const regression was found, and the saved findings focus on confirmed dead/duplicate surface only.

## Next Skill
`implementation` for the selected todo item, or `architecture` first if the API adapter-model layer needs an explicit keep/remove decision before code changes.

## Timestamp
2026-06-28T14:17:33+04:00

## Stage
release / assurance

## Task
Move the `Import` menu item to the end of the `llms.json` submenu group, rebuild the package, and install it on `joomla.local`.

## Decision
- `com_wtllms/wtllms.xml` now declares `llms.json` children in order: `Intents`, `Pages`, `Import`.
- Installer script menu-order mutation was removed per owner instruction; order is not forced through postflight `ordering` updates.
- Package `.packages/pkg_wtllms_0.1.27.zip` was rebuilt and installed on `joomla.local`.

Verification summary:
- `php -l com_wtllms/script.php` passed.
- Component manifest XML parsed and shows `Import` last in the `llms.json` child group.
- Archive payload contains the same manifest order and no `:ordering` mutation in `script.php`.
- Joomla CLI fallback install returned success after browser installer UI instability.
- Installed metadata shows WT LLMs extensions at `0.1.27`.
- Installed DB menu order under `llms.json`, ordered by `lft`, is `Intents`, `Pages`, `Import`.

## Next Skill
No open handoff for this menu-order task.

## Timestamp
2026-06-28T16:55:00+04:00

## Stage
implementation / assurance

## Task
Harden `view=profile` toolbar behavior (`Сохранить и закрыть`) and recover singleton profile behavior when `#__wtllms_profiles.id = 1` is missing.

## Decision
- `Profile` toolbar is reduced to the intended singleton action in `com_wtllms/admin/src/View/Profile/HtmlView.php`: `apply` only.
- `ProfileModel` now ensures singleton recovery for `id=1` on save, fails instead of saving under a non-singleton id when recovery cannot be applied, and safely handles mixed/empty JSON storage fields in helper methods.
- Static syntax checks passed for touched source files.

Verification summary:
- `php -l com_wtllms/admin/src/Model/ProfileModel.php` passed.
- `php -l com_wtllms/admin/src/View/Profile/HtmlView.php` passed.
- No package rebuild was executed in this pass to avoid unnecessary pre-release changes; the requested change remains source-level and can be verified at install time.

## Next Skill
`assurance` for save-path regression and toolbar rendering verification against the current stand.

## Timestamp
2026-06-23T15:33:10+04:00

## Stage
release / session-handoff

## Task
Close audit point 6 by rewriting WT LLMs API under Joomla canons, then rebuild, browser-install, and verify the new contract on `joomla.local`.

## Decision
Audit point 6 is closed in source, package, and installed runtime state.

Verified package:

- `.packages/package-final-direct-0.1.26/pkg_wtllms_0.1.26.zip`;
- SHA256 `F331341365883D44FFF8C38DD3BAC922495031F2525A7A358280E5092DD456DC`;
- browser-installed on `joomla.local`.

Verification summary:
- API controllers are now thin Joomla transport adapters over the administrator layer.
- Public API access is limited to `GET /api/index.php/v1/wtllms/llms.json/schema`.
- Authenticated runtime verification passed for `profile`, `document`, `import`, `intents`, `pages`, and `POST /document/generate`.
- Old unreleased API routes are no longer active on the stand.

## Next Skill
`intake-scope` / `investigation` for the next unresolved audit item or follow-up feature. No active implementation handoff remains from audit point 6.

## Timestamp
2026-06-23T14:27:53+04:00

## Stage
assurance / investigation

## Task
Retest the current WT LLMs administrator and REST API behavior on `joomla.local`, then reconcile the result with the current source tree and Joomla canons.

## Decision
Current runtime verification passed for the installed WT LLMs admin and REST surface, but audit point 6 must remain open at the architecture level.

Confirmed by current retest:
- malformed JSON is now rejected on the stand with real `HTTP 400` and `application/json; charset=utf-8`;
- authenticated REST CRUD and generate flows for profile, intents, pages, `llms.txt`, and `llms.json` work in the current installed state;
- admin WT LLMs views open normally in Joomla administrator.

Confirmed by current source inspection:
- API controllers still keep controller-local SQL/business logic and are not yet thin transport layers over administrator models/services;
- the earlier artifact claim that audit point 6 is fully resolved in source is not supported by the current repo files;
- the tested administrator UI still shows some pre-cleanup toolbar behavior (`Сохранить и закрыть`, injected `Очистить кэш`) on the current stand.

## Next Skill
`architecture` plus `implementation` for the unfinished Joomla-canonical REST rewrite: keep malformed-JSON handling as-is, but move API write/delete/read logic into administrator models/services and then rerun package/install/runtime assurance.

## Timestamp
2026-06-23T12:50:00+04:00

## Stage
orchestration / investigation

## Task
Investigate audit point 6 around malformed JSON handling in WT LLMs REST controllers and report the real behavior against Joomla core canons.

## Decision
Proceed with investigation only. The audit concern is valid, but the real issue is broader than a single `json_decode()` call: custom WT LLMs REST controllers both swallow malformed JSON into `[]` and emit body-only pseudo-errors without real HTTP error semantics.

Investigation summary:
- `JsonControllerTrait::getJsonInput()` normalizes malformed JSON to `[]`.
- Some write endpoints therefore return silent success/no-op.
- `IntentsController::add()` can statically insert a blank/default row from malformed JSON.
- Current `sendJson()` path does not surface real `400` or `application/json` headers on the stand.

## Next Skill
`domain-decision` plus `architecture` for an implementation that follows Joomla canons: fail fast on malformed JSON and return a real `400` response through a corrected response path.

## Timestamp
2026-06-23T12:17:17+04:00

## Stage
release / session-handoff

## Task
Close audit point 5 by removing public `force_update=1` cache-bypass behavior from the Markdown alternate system plugin, then synchronize the flow state.

## Decision
Audit point 5 is closed. The public `force_update` input no longer influences cache reads or regeneration behavior, while the current cache-key strategy remains unchanged by owner decision for this slice.

Verified package:

- `.packages/pkg_wtllms_0.1.25.zip`;
- SHA256 `702B872237968C42F4B2BABF941D9B1201BA8B9A6D58E8A1C6569D40200B7661`;
- browser-installed on `joomla.local` at `2026-06-23T12:17:17+04:00`.

Verification summary:
- PHP 8.1 lint passed for `plg_system_wtmdsitealternateversion/src/Extension/WtMdSiteAlternateVersion.php`.
- Joomla browser installer accepted the rebuilt package.
- Temporary plugin enablement smoke proved `?markdown=1` and `?markdown=1&force_update=1` return identical markdown output.
- Plugin state was restored to disabled after runtime verification.

## Next Skill
`intake-scope` plus `investigation` for audit point 6 (`JsonControllerTrait::getJsonInput()` turns malformed JSON into an empty request), while keeping Joomla platform knowledge loaded.

## Timestamp
2026-06-23T11:13:24+04:00

## Stage
orchestration / investigation

## Task
Reload `.webtolk` development-flow state, reload Joomla platform knowledge, sync required artifacts, and report the real project stop point.

## Decision
The active cycle is still closed at `release / session-handoff` after audit point 4. Recovery artifacts are now synchronized with the real latest package and cursor state.

Verified package:

- `.packages/pkg_wtllms_0.1.25.zip`;
- SHA256 `CB83C893C0C62219ED6CB3ED7CF13D6848DBC9DAA1A8DF4771FDB3D887044A5B`;
- browser-installed on `joomla.local` at `2026-06-23T10:40:00+04:00`.

Recovered stop point:
- audit points 1-4 from `.webtolk/wtllms_component_review_for_agent.md` are closed in the active source and package state;
- `.webtolk/evolutions/cursor.json` has `pending_patches: []`;
- latest patch/evolution id is `pkg-wtllms-audit-point-4-rest-admin-acl-2026-06-23`;
- required intake, investigation, domain, architecture, implementation, assurance, release, and evolve artifacts are present;
- `evolution-report.md` required synchronization to the current cursor and is now part of the recovery update.

## Next Skill
`intake-scope` plus `investigation` for audit point 5 (`force_update=1` public load risk), after rereading `.webtolk/wtllms_component_review_for_agent.md` point 5 and keeping Joomla platform rules loaded.

## Timestamp
2026-06-23T10:50:00+04:00

## Stage
release / session-handoff

## Task
Persist current state before session restart after audit point 4.

## Decision
Audit point 4 implementation, package build, browser install, and runtime ACL smoke passed. No active implementation handoff remains for points 1-4.

Verified package:

- `.packages/pkg_wtllms_0.1.25.zip`;
- SHA256 `CB83C893C0C62219ED6CB3ED7CF13D6848DBC9DAA1A8DF4771FDB3D887044A5B`;
- browser-installed on `joomla.local` at `2026-06-23T10:40:00+04:00`.

Verification summary:
- PhpStorm build, PHP 8.1 lint, XML parse, Phing package build, ZIP guard, browser installer, installed metadata, and REST ACL smoke passed.
- Temporary ACL test user was deleted and temporary root ACL change was restored.

## Next Skill
`intake-scope` / `investigation` for audit point 5 (`force_update=1` load risk), after reloading Joomla platform knowledge and the audit review.

## Timestamp
2026-06-23T07:49:45+04:00

## Stage
orchestration / investigation

## Task
Recover current `.webtolk` development-flow state, load Joomla platform knowledge, and report where the project stopped.

## Decision
The latest completed cycle is `pkg_wtllms 0.1.25`.

Verified package:

- `.packages/package-final-direct-0.1.25/pkg_wtllms_0.1.25.zip`;
- SHA256 `DE1A834811E1A0896F07F3B1C66401FEB63C2E32F93290030DC12165536DE861`;
- verified on `joomla.local` at `2026-06-22T23:29:38+04:00`.

Current flow state:
- `.webtolk/evolutions/cursor.json` has `pending_patches: []`;
- latest patch/evolution id is `pkg-wtllms-0.1.25-import-view-audience-help-2026-06-22`;
- all required stage artifact files are present and non-empty;
- no implementation handoff is active.

## Next Skill
`intake-scope` for the next requested feature, bugfix, migration, or release task.

## Tool Policy Result
Serena was activated and Joomla platform knowledge was loaded. Shell was used as controlled fallback for non-code `.webtolk` documents, local Joomla knowledge files, inventory checks, and package hash verification because direct MCP file-reading tools for those documents were not exposed in this session.

## Timestamp
2026-06-22T21:55:00+04:00

## Stage
release / evolve

## Task
Deliver `0.1.23` profile-driven txt/json generation, txt localization, generation language option, and mutual AI-file links.

## Decision
`0.1.23` implementation and assurance passed after two runtime corrections.

Verified package:

- `.packages/package-final-direct-0.1.23d/pkg_wtllms_0.1.23.zip`;
- canonical copy `.packages/pkg_wtllms_0.1.23.zip`;
- SHA256 `75EC7AA99CBFFAB2514DC1E39EDEB5AE5B3E0E7B62B0707B4BB59729C95BFA09`.

Verification summary:
- browser installer passed on Joomla 6.1.0 test stand;
- installed versions are `0.1.23`;
- REST Basic Auth generation passed for `llms.txt` and `llms.json`;
- browser administrator generation passed for all three files, including `llms-full.txt`;
- frontend txt files include shared profile data and mutual links;
- frontend JSON is valid and contains `ai_files`;
- public schema endpoint remains public and includes `ai_files`;
- unauthenticated generic schema remains blocked.

Build note:
- `scripts/build-package.ps1` hung before creating a ZIP during this run. Direct shared packager CLI with absolute output directory produced the verified package.

## Timestamp
2026-06-22T19:20:00+04:00

## Stage
implementation

## Task
Implement `0.1.23` profile-driven txt/json generation, mutual AI-file links, and generation-language configuration.

## Decision
Proceed to implementation after reloading Joomla platform knowledge and recording the intake/domain/architecture checkpoint.

## Required Gates
- PhpStorm MCP and Serena-assisted source inspection before edits.
- Static PHP/XML/language checks.
- Package build.
- Joomla administrator browser install/update.
- REST Basic Auth verification for `llms.txt` and `llms.json` generation.
- Public schema endpoint regression check.

## Previous Verified Baseline
`0.1.22` installed on `joomla.local`; package `.packages/package-final-34303f65/pkg_wtllms_0.1.22.zip`; SHA256 `218094A3BCA25C302F7F3B806C92FBBDB73E948192010BAE40BC393B712CD60D`.

## Timestamp
2026-06-22T18:45:00+04:00

## Stage
assurance / release-decision

## Task
Make the full `llms.json` AI-agent schema REST endpoint public.

## Decision
`0.1.22` implementation, static/package assurance, browser installation, unauthenticated public schema check, and protected endpoint control check passed.

Verified package:

- `.packages/package-final-34303f65/pkg_wtllms_0.1.22.zip`;
- canonical copy `.packages/pkg_wtllms_0.1.22.zip`;
- SHA256 `218094A3BCA25C302F7F3B806C92FBBDB73E948192010BAE40BC393B712CD60D`.

## Implemented Change
- `GET /api/index.php/v1/wtllms/llms.json/schema` now uses Joomla route defaults with `public => true`.
- Other WT LLMs REST routes continue to use protected defaults.

## Verification Summary
- browser installer submitted `0.1.22` through Joomla administrator and showed `Установка компонента успешно завершена.`;
- installed metadata shows `COM_WTLLMS`, `PLG_SYSTEM_WTMDSITEALTERNATEVERSION`, `PLG_WEBSERVICES_WTLLMS`, and `PKG_WTLLMS` as version `0.1.22`;
- unauthenticated `GET /api/index.php/v1/wtllms/llms.json/schema` returned valid JSON;
- unauthenticated generic `GET /api/index.php/v1/wtllms/schema` remains blocked.

## Timestamp
2026-06-23T14:47:40+04:00

## Stage
investigation / implementation-readiness

## Task
Assess the next `/api` cleanup slice against Joomla core canons before deleting more API classes or methods.

## Decision
Do not continue with broad `/api` deletion yet.

Current source inspection shows:
- active route registration still points into the current API controller set;
- current API controllers already mostly reuse administrator models instead of holding their own SQL/domain logic.

Therefore the next step is a narrow route/task matrix and selective dead-surface removal, not another architectural rewrite and not an admin-controller proxy layer.

## Required Gates
- PhpStorm MCP source audit for route -> controller -> model mapping.
- Joomla platform knowledge loaded from local toolkit plus official reference.
- Static verification after each deletion.
- `joomla.local` REST regression after any non-trivial `/api` cleanup.

## Next Skill
No open implementation prerequisite remains for the public `llms.json` schema endpoint.

## Timestamp
2026-06-23T16:56:16+04:00

## Stage
assurance / release-decision

## Task
Close audit points 9, 11, and 12 by returning public URLs from document generation, removing `last_generation_result`, and fixing generated URL normalization through Joomla routing.

## Decision
`0.1.27` implementation, package assurance, browser installation, administrator generation, REST document checks, and router smoke all passed.

Verified package:

- `.packages/package-final-direct-0.1.27/pkg_wtllms_0.1.27.zip`;
- canonical copy `.packages/pkg_wtllms_0.1.27.zip`;
- SHA256 `2593DB397167AE68357748193CC847A4706D522D29C5FB30F7E012DDDBF580FE`.

## Implemented Change
- Added a shared administrator-side `PublicUrlService` for root files, menu item URLs, and internal/manual site URL normalization.
- `Generate Files` and REST `POST /api/index.php/v1/wtllms/document/generate` now return public URLs instead of filesystem paths.
- Removed `last_generation_result` from the active contract and new-install schema.

## Verification Summary
- browser installer submitted `0.1.27` through Joomla administrator and showed `Установка компонента успешно завершена.`;
- installed metadata shows `COM_WTLLMS`, `PLG_SYSTEM_WTMDSITEALTERNATEVERSION`, `PLG_WEBSERVICES_WTLLMS`, and `PKG_WTLLMS` as version `0.1.27`;
- administrator generation alert shows public URLs for `llms.txt`, `llms-full.txt`, and `llms.json`;
- authenticated `GET /api/index.php/v1/wtllms/document` and `POST /api/index.php/v1/wtllms/document/generate` omit `last_generation_result`;
- temporary menu-item canonical page smoke generated `http://joomla.local/ru/materialy` and cleanup restored the baseline `llms.json`.

## Remaining Audit Scope
- point 10 remains open;
- point 13 is deferred by owner instruction.

## Timestamp
2026-06-23T17:14:47+04:00

## Stage
implementation / assurance-readiness

## Task
Turn `llms-full.txt` into a temporary stub in the administrator view and MVC layer because its final workflow will be redesigned separately.

## Decision
Source changes are implemented, packaged, installed, and browser-verified on `joomla.local`.

Current verified package:

- `.packages/package-final-direct-0.1.27-llmsfull-stub/pkg_wtllms_0.1.27.zip`;
- canonical copy `.packages/pkg_wtllms_0.1.27.zip`;
- SHA256 `78F6FEA85CC1EF3261DE1F22A17266FCCEE7BBE76C3274AFC7499D893A21B05D`.

## Implemented Change
- `llmsfull` administrator screen now renders a placeholder instead of the old manual textarea editor.
- Direct save/generate entry points from the `llmsfull` view are guarded with a warning redirect.
- `llms-full.txt` generation now produces a temporary technical stub and REST no longer accepts manual `llms_full_txt` writes.

## Verification Summary
- PHP lint passed for all changed administrator/API files in this slice.
- Active REST writable fields no longer include `llms_full_txt`.
- browser installer submitted the rebuilt `0.1.27` package through Joomla administrator and showed `Установка компонента успешно завершена.`;
- installed metadata remains `0.1.27` for component, package, system plugin, and webservices plugin;
- `view=llmsfull` now renders the placeholder text and no longer shows `Generate Files`.

## Next Gate
- Verify generated `/llms-full.txt` stub content after the next intentional generation run.
- Revisit audit point 10 around atomic publication if `llms-full.txt` gets a dedicated publisher workflow.

## 2026-06-28 Duplicate `forms/forms` Cleanup
- Stage: implementation plus static assurance only.
- Decision: completed without package rebuild because the removed path was already excluded from the active ZIP and had no live code/manifests references.
- Evidence gate: source tree no longer contains `com_wtllms/admin/forms/forms`, active build config no longer carries its exclusion, and current package/layout logic uses only `com_wtllms/admin/forms/document.xml`.

## 2026-06-28 Main Dashboard View
- Stage: implementation, assurance, and release completed.
- Decision: shipped a new default administrator `view=main` dashboard without introducing new persistence or API contracts.
- Evidence gate: static lint and manifest checks passed, package `.packages/pkg_wtllms_0.1.27.zip` SHA256 `4C0A77B0F74662F0316316A3E2FEE47D4E426544A71ADBF64C9FA54CAF6FA100` was installed on `joomla.local`, installed files contain the new dashboard surfaces, and DB menu order confirms `Main` is first.

## 2026-06-28 Main Dashboard Layout Refinement
- Stage: implementation, assurance, and release completed.
- Decision: adjusted only dashboard presentation and `llms-full.txt` card behavior without changing the active generation contract.
- Evidence gate: package `.packages/pkg_wtllms_0.1.27.zip` SHA256 `37AC238FDE33C1E6EBE7AB3D29A6E1681C2B4724418AA4F1B9FF39DF245D938C` was installed on `joomla.local`, and installed file guards confirm the new row layout and planned `llms-full.txt` placeholder.

## 2026-06-28 Main Dashboard Custom CSS Removal
- Stage: implementation, assurance, and release completed.
- Decision: normalized the dashboard to Joomla-style admin markup by removing the remaining view-local custom CSS without changing routes, generation behavior, or data contracts.
- Evidence gate: package `.packages/pkg_wtllms_0.1.27.zip` SHA256 `45EE940D684242728F23E98D2CFF5396ACCA8381E943077A659B46E95813C196` was installed on `joomla.local`, and installed guards confirm the absence of inline CSS helpers and custom dashboard classes.

## 2026-06-28 Main Dashboard Placeholder Opacity Follow-up
- Stage: implementation, assurance, and release completed.
- Decision: adjusted only the placeholder-card presentation for dark theme compatibility without changing dashboard logic or contracts.
- Evidence gate: package `.packages/pkg_wtllms_0.1.27.zip` SHA256 `A349254363710F8C6AAF93874B9EDCA04942E814A1B7E31D5DA8447982522F7B` was installed on `joomla.local`, and installed guards confirm `bg-light` is gone and `opacity-50` is present on the placeholder card.

## 2026-06-28 Main Dashboard btn-success Text Follow-up
- Stage: implementation, assurance, and release completed.
- Decision: adjusted only the inner text markup of the top generate button so it now uses standard `btn-success` text styling.
- Evidence gate: package `.packages/pkg_wtllms_0.1.27.zip` SHA256 `162322B0B2423C6962DC19E1ED2605A3386B0CBF0AADAA3C0A66E19F8DA77FB8` was installed on `joomla.local`, and source/package/installed guards confirm the removal of the inner heading and small-text classes.

## 2026-06-28 Toolbar Generate Cleanup
- Stage: implementation, assurance, and release completed.
- Decision: removed the `Generate Files` toolbar action from all component edit toolbars and kept generation only on the dashboard `view=main`.
- Evidence gate: package `.packages/pkg_wtllms_0.1.27.zip` SHA256 `0FE9CF1F64CD4A1B23FA78BA83DF613BBE7A46A9848F767EF035FF119DC3717D` was installed on `joomla.local`, and source/package/installed guards confirm `document.generate` is gone while `main.generate` remains.

## 2026-07-02T18:38:03+04:00 Flow Immersion Refresh
- Stage: orchestration / status-recovery.
- Task: reload project-local `.webtolk`, connect Joomla platform knowledge, verify current repository/package state, fill required status artifacts, and report what has already been done.
- Decision: current handoff stays at status/intake readiness. The checkout already contains uncommitted beta2 work and flow artifacts; this refresh does not advance implementation, assurance, or release.
- Tool policy: Serena was used first for project activation/onboarding and `.webtolk` discovery; shell was used as fallback for non-code artifact reads, local Joomla documentation reads, git status/log, package hash, and artifact updates; fallback is logged in telemetry.
- Platform gate: passed for status reporting; Joomla contract and required/conditional local toolkit sources were loaded from `D:/.agents/...`.
- Current evidence: branch `main`, head `e6b5412 Release 1.0.0-beta1`, dirty working tree with beta2 changes, package `.packages/pkg_wtllms_1.0.0-beta2.zip` SHA256 `D414E173CFB9449441D590C4BC9ACD11689D5BFB95AC843F1F4819C7848AABAF`.
- Next skill: `intake-scope` for a new owner request, or `implementation` for the open P1 builder-service duplication cleanup after the parity surface is restated.

## 2026-07-06T14:35:32+04:00 - Browser-only demo-j5 test confirms old live payload

- Current stage: `implementation complete / remote assurance blocked`.
- Decision: keep the code/package slice as complete locally, but do not mark remote assurance or release delivery complete.
- Browser proof:
  - public HTML product page still contains the business content inside `form.mb-4.row.g-0.jshop`;
  - public Markdown output still misses price, cart, sizes, and characteristics while keeping breadcrumbs and JSON-LD.
- Administrator proof:
  - the live plugin edit form still has raw `form` in `strip_selectors`;
  - the live plugin edit form does not expose `preserve_selectors`, which proves the new local payload is not installed on the stand.
- Browser-only deploy outcome:
  - attempted MCP-browser installation paths did not change the installed payload;
  - no successful installer success message or post-install field change was observed.
- Next stage: remote assurance can resume only after a successful stand update. The first confirmation step should be the presence of `preserve_selectors` in the live plugin form, followed by rechecking `test-product-1.md`.

## 2026-07-06T15:45:10+04:00 - demo-j5 live settings corrected and product Markdown verified

- Current stage: `assurance complete` for the reported JoomShopping product-page Markdown mismatch.
- Decision: the beta3 payload is installed on `demo-j5`, and the live fix is completed by configuration rather than further code changes.
- Applied live settings:
  - `strip_selectors` no longer contains raw `form`;
  - `preserve_selectors` is set to `form.jshop`.
- Runtime proof: `test-product-1.md` now includes price, cart CTA, sizes, characteristics, and description while breadcrumbs and JSON-LD remain present.
- Next stage: no additional implementation is required for this reported stand issue unless the owner wants broader selector presets or more page-type-specific cleanup tuning.

## 2026-07-09T13:52:27+04:00 - public 1.0.0 release alignment
- Current stage: `release` and `evolve` complete for the public `1.0.0` slice.
- Decision: the owner fixed the public release version at `1.0.0`, so the package-installer and post-install-copy additions are folded into the public `1.0.0` payload instead of being released under a separate patch number.
- Release evidence: `.packages/pkg_wtllms_1.0.0.zip`, SHA256 `3F9EB3DE9384B05FA46723653DCFC1B910B6B5B14BC3C144F3588A6231DAC377`, size `110174`, `92` entries, root `script.php` present, no forbidden local payload entries.
- Template evidence: package root `script.php` comes from global catalog `joomla-branded-extension-classes` template `installer-script`, adapted to `PKG_WTLLMS`, `Joomla 5.0.0`, `PHP 8.1.0`, and no package-level plugin auto-enable.
- Residual risk: this exact `1.0.0` archive has static/package verification only; Joomla install/update and browser/runtime proof remain pending.
## 2026-07-09T14:00:00+04:00 - post-install copy clarification
- Current stage: `implementation` and `assurance` complete for the text-only installer-message slice.
- Decision: keep this request as a source-text refinement only. The copy clarification is included in the rebuilt public `1.0.0` package; no extra version bump beyond `1.0.0` is used.
- Evidence: both `pkg_wtllms.sys.ini` files now describe the component purpose, generated AI files, REST API, and the public AI-agent schema endpoint `/api/index.php/v1/wtllms/llms.json/schema`.

## 2026-07-09 Documentation Screenshot Assurance Slice
- Current stage: `assurance`.
- Decision: completed the requested RU/EN documentation screenshot capture for the component and plugin admin surfaces on the live Joomla stand and stored the canonical set under `.webtolk/artifacts/assurance/screenshots/2026-07-09-public-release/`.
- Fallback note: kept DevTools-first navigation/browser verification, but screenshot pixels were captured via local Node + Chrome CDP because the exposed Playwright screenshot primitive timed out repeatedly on this stand.
- Residual note: older intermediate PNGs from an earlier failed naming scheme may still remain alongside the canonical set if the host keeps them locked; the `README.md` in the screenshot folder defines the authoritative files for documentation use.

## 2026-07-09T17:58:00+04:00 - public release publication metadata closed
- Current stage: `release` and `evolve` complete.
- Decision: the public `1.0.0` delivery is now closed not only at archive level, but also at publication-metadata level: SW JProjects project/version pages, bilingual SEO copy, screenshot slots, published XML feeds, package manifest URLs, and flow artifacts are synchronized.
- Release evidence: `.packages/pkg_wtllms_1.0.0.zip`, SHA256 `D029F6C29B7AF6C23B101557A2A0EFCDF3AE98DA02BB72B6C913A9C305B9F184`; SW JProjects project `118`; SW JProjects version `586`; update URL `https://web-tolk.ru/component/swjprojects/jupdate?element=wtllms&debug=1`; changelog URL `https://web-tolk.ru/jchangelog?element=wtllms&debug=1`.
- Residual risk: the exact public `1.0.0` archive now has package verification plus external publication/feed verification, but still no fresh Joomla install/update runtime smoke for this exact rebuilt hash.

## 2026-07-10T08:02:20+04:00 - flow recovery after update-server URL commit
- Current stage: `orchestration / status-recovery`.
- Decision: no implementation is open. Resume from `intake-scope` for the next owner request.
- Git evidence: `main` is clean at `d3b7e41 update server urls`, matching `origin/main`, before the 2026-07-10 status artifact refresh.
- Package evidence: current `.packages/pkg_wtllms_1.0.0.zip` SHA256 is `8049164596F7BAF9B0FD69F6795FC99CBA4D7AAB23E421850BB1E0AF53551A9C`, size `110275`, last write `2026-07-09T22:58:20+04:00`.
- Reconciliation: previous `D029F6C29B7AF6C23B101557A2A0EFCDF3AE98DA02BB72B6C913A9C305B9F184` is the 2026-07-09 publication-metadata rebuild before the later non-debug URL cleanup.
- Platform gate: Joomla platform contract and local toolkit sources were loaded from `E:/.agents`.
- Residual risk: the exact `804916...` archive still needs fresh Joomla install/update and browser/runtime verification before claiming runtime release proof.

## 2026-07-10 final stage decision

Stage: assurance complete for the cleanup slice.

Decision: ready for owner review. The active package and installed local stand are clean for the confirmed old `Document`/`llmsfull`/old SQL/table noise. Remaining work, if desired, is browser UI smoke for administrator edit/save/generate flows.

## 2026-07-10T15:40:00+04:00 - flow immersion checkpoint

- Current stage: orchestration / status-recovery.
- Decision: do not advance implementation from this reporting pass. Project flow and Joomla platform knowledge were reloaded; current state is summarized for owner handoff.
- Current HEAD: 90171a7 Restore WT LLMs admin menu nesting.
- Working tree: one modified source file, com_wtllms/admin/src/Service/GenerationService.php.
- Current package: .packages/pkg_wtllms_1.0.0.zip, SHA256 3AFC96BA8E0BD78AE45C1E3B2E4B60A0F2221F64FF41709727ECAB63B4142956, size 108469 bytes.
- Tool policy result: project MCP policy was checked; shell was used as controlled fallback for .webtolk artifact reads, local Joomla docs, git status/hash checks, and artifact synchronization because direct PhpStorm/Serena document tools were not exposed in this session.
- Next stage: intake-scope for a new owner request, or code-assurance if the owner wants a browser/UI smoke and review of the current uncommitted GenerationService.php delta.
## 2026-07-10T18:55:00+04:00 - local stand save/generate regression recovery

- Current stage: assurance complete for the local save/generate regression recovery.
- Decision: implementation changes are accepted locally because the administrator POST tasks now succeed on `joomla.local` and generation updates valid public files.
- Platform evidence: current local Joomla 6.1 docs were loaded from `E:/.agents/docs/Joomla-6-1-docs/`; `CMSApplication::checkToken($method = 'post')` and `Input::getMethod()` confirm the request-method-aware CSRF fix for `main.generate`.
- Runtime evidence: `llmstxt.apply`, `profile.apply`, and `import.apply` return 303; `llms.txt` and `profile` markers are visible after reload; import settings persisted in DB with `raw_json_override=1` and were then restored to `0`.
- Generation evidence: `main.generate` returns 303, `/llms.txt` returns HTTP 200, `/llms.json` returns HTTP 200 and parses as JSON; root files updated on 2026-07-10 18:47:43 local time.
- Residual: package `.packages/pkg_wtllms_1.0.0.zip` has not yet been rebuilt after these latest source/schema fixes.

## 2026-07-10T19:55:51+04:00 - full local cycle assurance complete

- Current stage: assurance complete for the requested clean install/update/uninstall, administrator CRUD, REST CRUD, file generation, and Markdown alternate verification on `joomla.local`.
- Decision: the rebuilt `.packages/pkg_wtllms_1.0.0.zip` is the current locally verified package, SHA256 `1885C0540919227632F64308F074ADE6F3DAB0804A5BB90C8293E5E751929E96`, size `109344` bytes.
- Evidence: `.webtolk/artifacts/assurance/full-local-cycle-assurance-2026-07-10.md` plus task, agent, verification, and tool telemetry logs.
- Installer-script SQL rule: confirmed; package and component installer scripts have no SQL operations. SQL is in install/update/uninstall SQL files.
- Residual risk: generated root files remain after uninstall by current behavior; they are not package-installed files. Decide separately if owner wants uninstall to delete generated public AI files.
- Next stage: VCS delivery by owner request, then owner review tomorrow. If release publication is reopened, use the `1885C0540919227632F64308F074ADE6F3DAB0804A5BB90C8293E5E751929E96` package hash as the local runtime-verified artifact.

## 2026-07-11T08:35:37+04:00 - flow recovery after full local lifecycle commit

- Current stage: `orchestration / status-recovery complete`.
- Decision: no implementation or assurance blocker is open in the current flow state. Resume from `intake-scope` for the next owner request.
- Platform gate: Joomla platform contract and required local Joomla toolkit sources were reloaded from `E:/.agents`.
- Tool policy result: Serena and PhpStorm MCP were checked/used first; shell was used as controlled fallback for external shared docs, git/hash evidence, and exact filesystem inventory, with telemetry recorded.
- Git evidence: `main` is clean at `8904376 Verify WT LLMs full local lifecycle`, matching `origin/main`.
- Package evidence: `.packages/pkg_wtllms_1.0.0.zip` SHA256 `1885C0540919227632F64308F074ADE6F3DAB0804A5BB90C8293E5E751929E96`.
- Assurance evidence: `.webtolk/artifacts/assurance/full-local-cycle-assurance-2026-07-10.md` records browser install/update/uninstall/reinstall, admin CRUD, REST CRUD, generation, public AI files, Markdown alternate generation, static guards, and PHP lint.
- Residual decision: generated root `/llms.txt` and `/llms.json` remain after uninstall by current behavior; decide separately if uninstall must delete generated site artifacts.