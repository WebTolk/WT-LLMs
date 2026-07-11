# Next Skill Handoff

## 2026-07-11T10:03:52+04:00 - Joomla 6 PHPDoc closure

- Active payload class/member PHPDoc coverage is complete; repeat missing audit is zero.
- Intent/Page admin controllers remain by design; REST stays in the separate API controller and uses shared administrator models.
- Current package SHA256: `B597EC096F2CA2D66529680E0E533FCAE2E411C5790229D8FD7570C00BEE644E`.
- Demo-j5 final data: 9 intents and 32 pages after temporary CRUD cleanup.
- Next skill: `intake-scope` for new work.

## 2026-07-11T09:44:46+04:00 - llms.txt menu closure

- llms.txt no longer sets `hidemainmenu`; demo-j5 shows the same visible Joomla main menu as Profile.
- Current package SHA256: `57ECF5C14B411AEFE4DE0EF08E986FDB70365C5217A40717EDAB0333FAC6DEAA`.
- Next skill: `intake-scope` for new work.

## 2026-07-11T09:42:15+04:00 - schema-guidance closure

- Public llms.txt guidance now forbids H1/introductory quote duplication and requires manual Markdown to start with `##`.
- Live endpoint verification passed on demo-j5.
- Current package SHA256: `5FC56F1387C237D753A10BEEB63B1B0A37011158D564300010FD797F8C6C1D86`.
- Next skill: `intake-scope` for new work.

## 2026-07-11T09:31:53+04:00 - Release To Intake Handoff

- Completed: removed stray Generate toolbars, corrected success URLs and dashboard metadata, aligned public schema with real forms, corrected postflight route copy, inventoried demo-j5, populated it by REST, and regenerated.
- Current package: `.packages/pkg_wtllms_1.0.0.zip`, SHA256 `29C374AA7FAF5B99EB82EBA88E5C70999101ED90E4EB0F9E0FFC3867D67196D2`.
- Current stand data: factual Profile/llms.txt, Import disabled, 9 intents, 32 canonical pages.
- Runtime evidence: public files HTTP 200, llms.json valid, every canonical URL HTTP 200, no duplicate keys/URLs or broken intent references.
- Required next skill: `intake-scope` for unrelated work.
- Conditional next skill: `implementation` if the owner decides that uninstall must delete generated `llms.txt`, `llms.json`, and legacy `llms-full.txt`.

## 2026-07-11T09:05:05+04:00 - Assurance To Implementation Handoff

- Stage: `assurance` complete with conditional release recommendation.
- Evidence: `.webtolk/artifacts/assurance/demo-j5-full-cycle-assurance-2026-07-11.md`.
- Package/stand: exact `pkg_wtllms 1.0.0` SHA256 `1885C0540919227632F64308F074ADE6F3DAB0804A5BB90C8293E5E751929E96` is installed on demo-j5.
- Open implementation findings:
  - align dashboard file-info keys between `LlmstxtModel` and `Main/HtmlView`;
  - format generation success with the returned public URLs;
  - replace dotted schema route in package EN/RU postflight text;
  - implement the owner-selected generated-file uninstall policy, including legacy `llms-full.txt`.
- Final stand state is clean-install defaults with empty Intent/Page collections, regenerated public files without QA markers, and Markdown system plugin disabled.
- Allowed next skill: `implementation`; return to `code-assurance` after fixes.

## 2026-07-09T13:17:22+04:00 - After stable 1.0.0 local release build

- Completed in this slice:
  - bumped package/component/system-plugin/webservices-plugin and `.webtolk/build/*.json` from `1.0.0-beta4` to `1.0.0`;
  - rebuilt `.packages/pkg_wtllms_1.0.0.zip` as SHA256 `6355AA9962134B780FB6E2E6F3ADA3767609E39F52EE3AEE9A6B9F8992057AD9`;
  - synchronized release/implementation/assurance/context/cursor/log artifacts to the stable baseline.
- Current stop point:
  - local static/package assurance is complete for `1.0.0`;
  - no new functional source delta exists beyond formalizing the beta4 payload as stable;
  - Joomla install/update and browser/runtime verification were not rerun for this exact archive.
- Recommended next action:
  - proceed with VCS delivery for the stable release;
  - optionally run a fresh Joomla install/runtime smoke later if the owner wants stand proof for the exact `1.0.0` archive.


## 2026-07-09T12:16:48+04:00 - Extraction-scope question closed by owner clarification

- Completed in this slice:
  - recorded the owner clarification that root/home Markdown scope is already governed by the plugin parameter choosing whole-page vs component-only extraction;
  - removed the last remaining "open product question" framing from the active flow state.
- Current stop point:
  - branch main is clean at 6653ac8 and matches origin/main;
  - no active code or product backlog remains;
  - next work should start as a fresh request.
- Recommended next action:
  - start from intake-scope for the next owner request;
  - if demo-j5 parity is revisited later, first inspect the saved plugin extraction parameter before treating it as a code defect.
## 2026-07-09T11:28:48+04:00 - Flow immersion refresh on the clean checkpoint

- Completed in this slice:
  - reloaded the project-local `.webtolk` flow from the current `E:` checkout;
  - reloaded Joomla platform knowledge from `E:/.agents`;
  - verified that `main` is clean at `6653ac8 Close day with demo-j5 investigation checkpoint` and tracks `origin/main` with ahead/behind `0/0`;
  - corrected stale `1020e71` references in orchestration/context/log evidence so `.webtolk` matches the real repository head;
  - confirmed that the engineering backlog is closed and the only remaining open issue is product scope for `/` and `/joomshopping` Markdown output.
- Current stop point:
  - branch `main` is clean at `6653ac8` and matches `origin/main`;
  - latest local package remains `.packages/pkg_wtllms_1.0.0-beta4.zip` with local static/package verification only;
  - no active code change is pending.
- Recommended next action:
  - start from `intake-scope` for the next owner request;
  - if the owner resumes this topic, first decide the target contract for `/` and `/joomshopping` Markdown before changing extraction behavior.
## 2026-07-07T21:16:04+04:00 - End-of-day checkpoint after demo-j5 Markdown parity investigation

- Completed in this slice:
  - externally compared `10` public HTML pages and their Markdown alternates on `https://demo-j5.web-tolk.ru/`;
  - proved that the remaining mismatches are on `/` and `/joomshopping`;
  - proved that current plugin settings matter: `extraction_method=component` narrows the Markdown source and `strip_selectors` still targets module wrappers;
  - isolated the `/joomshopping` root cause as missing module output (`WT Joomshopping Swiper.js carousel`, `WT JShopping Last Seen Products`), not lost JoomShopping category component content;
  - verified that `https://demo-j5.web-tolk.ru/joomshopping/zhenskaya-odezhda.md` already contains nested subcategory `Аксессуары`, the category product listing, prices, and `Купить` links;
  - moved temporary evidence under `.webtolk/tmp/`, synchronized assurance/investigation/orchestration/log artifacts, committed, and pushed `6653ac8 Close day with demo-j5 investigation checkpoint`.
- Current stop point:
  - branch `main` is clean at `6653ac8` and matches `origin/main`;
  - no active code change is pending;
  - the only open question is product scope: should Markdown for root/home routes intentionally include surrounding module output or remain component-scoped.
- Recommended next action:
  - start from `intake-scope` for the next owner request;
  - if the owner resumes this topic, first decide the target contract for `/` and `/joomshopping` Markdown before changing extraction behavior.

## 2026-07-07T15:38:16+04:00 - After beta4 local release build

- Completed in this slice:
  - bumped package/component/system-plugin/webservices-plugin and `.webtolk/build/*.json` to `1.0.0-beta4`;
  - carried the July 6 selector-refinement payload into the release line;
  - carried the July 7 shared-builder refactor into the release line;
  - tightened package excludes and rebuilt `.packages/pkg_wtllms_1.0.0-beta4.zip` as SHA256 `B4BF089BF9B2FBA40034FE8F931CA0FA61984BB390F7C43684D512AE2E01A48D`.
- Current stop point:
  - local static/package assurance is complete;
  - Joomla install/update and browser/runtime verification were not rerun for beta4.
- Recommended next action:
  - commit/push this beta4 slice;
  - optionally run a fresh Joomla install/runtime smoke later if the owner wants stand proof for the beta4 package itself.


## 2026-07-07T15:05:00+04:00 - After builder-service duplication cleanup

- Completed in this slice:
  - added shared `BuilderSupportService` for profile loading, contact URL resolution, rendered-text normalization, list splitting, and row normalization;
  - rewired `JsonBuilderService` and `TxtBuilderService` to use the shared helper;
  - preserved TXT-only JSON-list fallback behavior explicitly;
  - verified syntax for all touched service files and ran targeted helper smoke for parsing/normalization behavior.
- Current stop point:
  - there is no active implementation backlog in `.webtolk/artifacts/orchestration/todo.md`;
  - no package rebuild/install/runtime proof was done for this refactor-only slice.
- Recommended next action:
  - start a fresh request from `intake-scope`;
  - or use `release-delivery` only if the owner wants a new local package plus Joomla install/runtime proof for the current dirty checkout.

## 2026-07-07T14:23:58+04:00 - After recovery sync on the July 6 continuation

- Completed before this recovery:
  - implemented `preserve_selectors` in `plg_system_wtmdsitealternateversion`;
  - removed blanket hardcoded form stripping and lowered strip-selector priority under protected nodes;
  - rebuilt `.packages/pkg_wtllms_1.0.0-beta3.zip` as SHA256 `FC8FB2E2D23958045D7B6730BC3F51B24D0A141E8CA85021CD3E1AD463529092`;
  - recorded live `demo-j5` proof that the plugin form contains `preserve_selectors`, saved `preserve_selectors=form.jshop`, and `test-product-1.md` again contains the product body.
- Current package reality:
  - release-verified beta3 package: SHA256 `39D14352714A109933B0BB203140989650C35CEE965A8153A736B4974DBAEE97`;
  - latest local rebuilt beta3 continuation package: SHA256 `FC8FB2E2D23958045D7B6730BC3F51B24D0A141E8CA85021CD3E1AD463529092`, size `107858`.
- Current stop point:
  - do not resume work on the reported `demo-j5` Markdown-loss issue unless the owner presents a new failing case;
  - the only open engineering backlog item is builder-service duplication cleanup between `JsonBuilderService` and `TxtBuilderService`.
- Recommended next action:
  - `release-delivery` if the owner wants this July 6 continuation formalized as a new delivery slice with refreshed release artifacts;
  - otherwise `implementation` only for builder-service duplication cleanup;
  - otherwise start fresh from `intake-scope`.

## 2026-07-06T13:52:05+04:00 - After selector-refinement implementation

- Completed locally:
  - implemented `preserve_selectors` in `plg_system_wtmdsitealternateversion`;
  - removed blanket hardcoded form/control stripping;
  - made configured strip selectors respect protected nodes and descendants;
  - updated plugin manifest defaults/help text;
  - rebuilt `.packages/pkg_wtllms_1.0.0-beta3.zip`.
- Current package:
  - path: `.packages/pkg_wtllms_1.0.0-beta3.zip`
  - SHA256: `FC8FB2E2D23958045D7B6730BC3F51B24D0A141E8CA85021CD3E1AD463529092`
  - size: `107858`
- Local checks already passed:
  - PHP syntax for `WtMdSiteAlternateVersion.php`
  - plugin manifest XML parse
  - Phing package rebuild
- Still not completed:
  - install the rebuilt package on `https://demo-j5.web-tolk.ru/`;
  - open the plugin settings in administrator;
  - set or verify:
    - `strip_selectors` without broad raw `form`, or keep raw `form` and add matching `preserve_selectors`;
    - example preservation target: `form.jshop` or the exact product-form class chain;
  - verify `test-product-1.md` now contains title, price, options, characteristics, and description.
- Current blocker from this environment:
  - MCP browser timed out on `/administrator/` and later on the public product page;
  - shell HTTPS access to the stand failed with SSL/TLS connection errors.
- Recommended immediate next action when stand access works again:
  - deploy the rebuilt ZIP;
  - in plugin settings test the priority case directly:
    - keep `strip_selectors` containing broad `form`;
    - set `preserve_selectors=form.jshop` or the exact multi-class product-form selector;
  - confirm Markdown keeps the product body despite the strip rule.

## 2026-07-06T12:50:12+04:00 - After demo-j5 Markdown cleanup selector design

- Completed: investigated why `test-product-1.md` does not reflect the HTML product page and designed a no-code selector-cleanup fix path.
- Confirmed live URLs:
  - `https://demo-j5.web-tolk.ru/joomshopping/zhenskaya-odezhda/test-product-1`
  - `https://demo-j5.web-tolk.ru/joomshopping/zhenskaya-odezhda/test-product-1.md`
- Confirmed runtime mismatch: HTML page contains product body fields inside `form.mb-4.row.g-0.jshop`; Markdown keeps frontmatter, breadcrumbs, and JSON-LD but loses the main product content.
- Confirmed live plugin settings on `demo-j5`:
  - `extraction_method=component`
  - `strip_selectors=nav, .nav, .navigation, .breadcrumb, .breadcrumbs, .pagination, .pager, .moduletable, .module, .sidebar, aside, form, script, style, noscript, iframe`
- Confirmed root cause: the cleanup path removes forms unconditionally and the saved strip list also removes raw `form`, so the JoomShopping product subtree is dropped before Markdown conversion.
- Design baseline:
  - add `preserve_selectors`;
  - stop blanket form stripping;
  - upgrade selector support to exact simple selectors with tag, id, and multiple classes;
  - protect extraction root and preserved nodes from strip/heuristic cleanup;
  - remove raw `form` from default strip-selector guidance.
- Implementation entrypoints for the next skill:
  - `plg_system_wtmdsitealternateversion/src/Extension/WtMdSiteAlternateVersion.php`
  - `plg_system_wtmdsitealternateversion/wtmdsitealternateversion.xml`
  - plugin EN/RU language files
- Required runtime proof for the next skill:
  - `test-product-1.md` must include product title, price, size/options, and characteristics;
  - a precisely targeted noisy form such as `form#callback` must still be removable;
  - breadcrumbs and JSON-LD retention must stay intact.

## 2026-07-05T09:22:48+04:00 - After beta3 flow recovery refresh

- Completed: project-local `.webtolk` flow and Joomla platform knowledge were reloaded from the current `E:` checkout and the current stop point was revalidated.
- Current baseline: `pkg_wtllms 1.0.0-beta3`.
- Repository state: `main` at `4f9f17b Release pkg_wtllms 1.0.0-beta3`, clean working tree.
- Local package: `.packages/pkg_wtllms_1.0.0-beta3.zip`.
- SHA256: `39D14352714A109933B0BB203140989650C35CEE965A8153A736B4974DBAEE97`.
- Runtime evidence carried forward: the last completed runtime proof remains the 2026-07-04 `demo-j5` install and verification where homepage body had no `.wt-llms-page-links`, homepage head contained Markdown alternate plus `/llms.txt`, `/llms-full.txt`, and `/llms.json`, REST schema/profile returned HTTP 200, and all public AI files returned HTTP 200.
- Platform state: loaded `E:/.agents/platforms/joomla/platform.json`, Joomla toolkit README, architecture rules, extension structures, and Joomla REST API notes.
- Active TODO: P1 builder-service duplication cleanup remains open.
- Next skill: `intake-scope` for a new owner request, or `implementation` for the open P1 only after confirming parity checks for generated `llms.txt` and `llms.json`.

## 2026-07-04T14:55:00+04:00 - After beta3 demo-j5 fix

- Completed: fixed demo-j5 issue where LLM discovery links were rendered as visible page text.
- Current baseline: `pkg_wtllms 1.0.0-beta3`.
- Local package: `.packages/pkg_wtllms_1.0.0-beta3.zip`.
- SHA256: `39D14352714A109933B0BB203140989650C35CEE965A8153A736B4974DBAEE97`.
- Runtime state: installed on `https://demo-j5.web-tolk.ru/` through Joomla `com_installer` using the standard authenticated admin session.
- Runtime proof: homepage body has no `.wt-llms-page-links`; homepage head contains Markdown alternate, `/llms.txt`, `/llms-full.txt`, and `/llms.json`; WT LLMs REST public schema and authenticated profile return HTTP 200; `/llms.txt`, `/llms-full.txt`, and `/llms.json` return HTTP 200; `/?markdown=1` and `Accept: text/markdown` return HTTP 200.
- Platform state: Joomla knowledge loaded from `E:/.agents/platforms/joomla/platform.json` and `E:/.agents/docs/joomla-toolkit/*`.
- Active TODO: P1 builder-service duplication cleanup remains open.
- Next skill: `intake-scope` for a new owner request, or `implementation` for the open P1 only after confirming that cleanup is now the desired next task.

## 2026-07-04T11:35:31+04:00 - After E-checkout flow reload

- Completed: project-local `.webtolk` flow and Joomla platform knowledge were reloaded from the current `E:` checkout.
- Current baseline: `pkg_wtllms 1.0.0-beta2`.
- Repository state before this status refresh: `main` at `77e6ff7 plg_system_wtmdsitealternateversion 1.0.0-beta2 - Improve LLM discovery metadata`, clean working tree.
- Version metadata: package, component, system plugin, webservices plugin, and `.webtolk/build/*.json` are aligned on `1.0.0-beta2`.
- Local package: `.packages/pkg_wtllms_1.0.0-beta2.zip`.
- SHA256: `05A421B5765B60E945F9EFE3284D780FF732EEBF74F8B02CE68A13B5623377C9`.
- Package rebuild note: first local rebuild leaked root `*.tmp` files and `admin-dashboard.yml`; `.webtolk/build/package.config.json` now excludes them and the final archive guard is clean.
- Historical package evidence: previous flow artifacts record beta2 package SHA256 `D414E173CFB9449441D590C4BC9ACD11689D5BFB95AC843F1F4819C7848AABAF`.
- Platform state: loaded `E:/.agents/platforms/joomla/platform.json`, Joomla toolkit README, architecture rules, extension structures, and Joomla REST API notes.
- Active TODO: P1 builder-service duplication cleanup remains open.
- Next skill: `intake-scope` for a new owner request; `implementation` for the open P1; `release-delivery` if the owner wants Joomla install/runtime verification for the rebuilt package next.

## 2026-07-02T17:38:39+04:00 - After optional LLM page links service block

- Completed: system plugin can optionally emit a visible `.wt-llms-page-links` service block into normal HTML page content.
- Version: `pkg_wtllms 1.0.0-beta2`.
- Package: `.packages/pkg_wtllms_1.0.0-beta2.zip`.
- SHA256: `D414E173CFB9449441D590C4BC9ACD11689D5BFB95AC843F1F4819C7848AABAF`.
- Parameters: `add_llms_page_links` is default-off; `llms_page_links_position` supports `top` and `bottom` and is shown only with `showon="add_llms_page_links:1"`.
- Output: canonical HTML page, `llms.txt`, `llms-full.txt`, and `llms.json` links render as separate rows inside the service block.
- Runtime proof: installed on `joomla.local`; default-disabled behavior passed; temporary bottom/top params showed correct placement; original params and disabled plugin state were restored.
- No database migration and no REST contract change.
- Active TODO: P1 builder-service duplication cleanup remains open.

## 2026-07-02T17:26:48+04:00 - After llms-txt head discovery link

- Completed: system plugin now emits `<link rel="llms-txt" type="text/plain" href="/llms.txt">` on normal site HTML output when the plugin and alternate links are enabled.
- Version: `pkg_wtllms 1.0.0-beta2`.
- Package: `.packages/pkg_wtllms_1.0.0-beta2.zip`.
- SHA256: `EA8CA108105835BEED513CF4B61D084A5741D449E09B5182F06B7D3C2DE36BD7`.
- Runtime state: installed on `joomla.local`; component/package/system-plugin/webservices-plugin metadata show `1.0.0-beta2`.
- Runtime proof: temporarily enabled `PLG_SYSTEM_WTMDSITEALTERNATEVERSION`, fetched `http://joomla.local/`, confirmed `href="/llms.txt" rel="llms-txt" type="text/plain"` and existing markdown alternate link; restored the system plugin to disabled.
- No database migration and no REST contract change.
- Active TODO: P1 builder-service duplication cleanup remains open.

## 2026-07-02T16:55:47+04:00 - After project flow reload on current clean checkout

- Completed: project-local `.webtolk` flow, artifact index, orchestration handoff, TODO, evolution cursor, and local Joomla platform knowledge were reloaded.
- Current baseline: `pkg_wtllms 1.0.0-beta1`.
- Repository state before recovery artifact writes: `main` at `e6b5412 Release 1.0.0-beta1`, clean against `origin/main`; current dirty tree is expected from this `.webtolk` status refresh.
- Local package: `.packages/pkg_wtllms_1.0.0-beta1.zip`, SHA256 `870ADEDE51A0699F8A1A5FA10058AC851D326F85E3FB3F6EB215EC1B092A1DA3`, size `117454`.
- Platform state: loaded `D:/.agents/platforms/joomla/platform.json`, Joomla toolkit README, architecture rules, extension structures, and Joomla 6 REST API notes.
- Verification in this pass: no code or runtime changes; package hash and version metadata were checked; Serena located current code anchors.
- Active TODO: P1 builder-service duplication cleanup in `JsonBuilderService` and `TxtBuilderService`.
- Required next gate for that P1: prove generated `llms.txt` and `llms.json` parity before/after the cleanup, then run PHP/XML/package/runtime assurance as release scope requires.
- Next skill: `intake-scope` for any new feature/fix, or `implementation` for the open P1 only after confirming the owner wants that cleanup now.

## 2026-07-01T15:50:00+04:00 - After API controller consolidation and full Joomla.local verification

- Completed: REST API controller surface consolidated to one `WtllmsController`; old API endpoint controllers removed; REST `document/generate` removed; generation remains only `main.generate`.
- Verified package: `.packages/pkg_wtllms_0.1.30.zip`, SHA256 `2B8AEBEBF61775F07708C40A65680C0D4D63F7CBBB2FED050935976EF36AE038`.
- Runtime state: package installed through Joomla administrator browser on `joomla.local`; installed `PLG_WEBSERVICES_WTLLMS` is enabled by package postflight.
- REST evidence: public `/api/index.php/v1/wtllms/llms.json/schema` HTTP 200; authenticated profile/document/import/intents/pages fill/edit cycle passed using markers `APIQA-20260701-1547` and `APIQA-EDIT-20260701-1549`.
- Generation evidence: dashboard `main.generate` was used after fill and after edit; `/llms.txt` and `/llms.json` reflected initial values first and edited values after the second generation.
- Stand note: core `plg_api-authentication_basic` was disabled on the Joomla 6.1.1 stand and was enabled via Joomla CLI for Basic Auth testing with `codex`; token auth was already enabled.
- Active TODO now: P1 builder-service duplication cleanup remains open.

## 2026-06-29T20:57:04+04:00 - After REST auth route-defaults fix

- Completed: fixed protected unauthenticated WT LLMs REST requests returning HTTP 500 by aligning `plg_webservices_wtllms` route defaults with Joomla core webservices conventions.
- Verified package: `.packages/pkg_wtllms_0.1.30.zip`, SHA256 `8DECDC38214353E2BE9247D2F3EAA06DEFC6FC5456ECD371FE16697DB74AFBD7`.
- Runtime state: `joomla.local` was updated through Joomla administrator browser installer; installed webservices file contains `public => false` for protected routes and `array_merge(..., ['public' => true])` for the public schema route.
- Evidence: unauthenticated `/api/index.php/v1/wtllms/profile` returns HTTP 401, public `/api/index.php/v1/wtllms/llms.json/schema` returns HTTP 200, removed `/api/index.php/v1/wtllms/schema` returns HTTP 404, authenticated `/profile` returns HTTP 200.
- Debug note: Joomla debug was temporarily enabled for diagnosis and restored to `debug=false`, `error_reporting=default`.
- Active TODOs now: P1 admin-generation-entrypoint cleanup and P1 builder-service duplication cleanup.
- Git delivery requested next: initialize local repo against `https://github.com/WebTolk/WT-LLMs.git`, keep existing remote `main` history, commit source plus `.webtolk` artifacts, and push to `main`.

## 2026-06-29T18:50:00+04:00 - After full browser/REST/AI-agent assurance

- Completed: full browser user testing, complete active REST API testing, generated AI-file checks, raw import override cycle, and content-history verification.
- Evidence report: `.webtolk/artifacts/assurance/full-user-browser-rest-ai-agent-report-2026-06-29.md`.
- Active finding: unauthenticated protected REST endpoint `GET /api/index.php/v1/wtllms/profile` returns HTTP 500 with `{"error":true,"code":0,"message":""}`. Expected next fix should produce controlled 401/403 while keeping public `/llms.json/schema` HTTP 200.
- Runtime test data remains on `joomla.local`: profile marker `AIQA-20260629-1814`, REST marker `AIQA-REST-20260629-1814`, intent id `6`, page id `7`; temporary REST-created intent/page were deleted.
- Import state: `raw_json_override=0`; raw JSON payload with `AIQA-RAW-OVERRIDE-1814` remains stored but disabled; final generated `/llms.json` is structured.
- Active TODOs: REST auth P1, admin-generation-entrypoint P1, builder-service duplication P1.

## 2026-06-29T18:14:24+04:00 - After P3 language cleanup and artifact reconciliation

- Completed: P3 toolbar-generate language key cleanup.
- Verified package: `.packages/pkg_wtllms_0.1.30.zip`, SHA256 `C9665FA89BD0E22E3BCA3DD52773EE16D70344631A71C5670A56BE630472FBB6`.
- Runtime state: `joomla.local` was updated through Joomla administrator browser installer; installed EN/RU component language files contain no `COM_WTLLMS_TOOLBAR_GENERATE`; `COM_WTLLMS_TOOLBAR_PREVIEW` remains present.
- Active TODOs now: P1 admin-generation-entrypoint cleanup and P1 builder-service duplication cleanup.
- Important reconciliation: do not treat the admin-generation-entrypoint P1 as done until `DocumentController::generate()` is removed or explicitly documented as intentional; PhpStorm found no `document.generate` references, one `main.generate` reference, and `generate()` methods in both `DocumentController` and `MainController`.
- Must keep: Joomla platform knowledge loaded; PhpStorm MCP first for project files; browser/admin installer path first for package verification; shell only as logged fallback.

## 2026-06-29T17:51:47+04:00 - After P2 API cleanup

- Completed: P2 API transport model cleanup.
- Must keep: Joomla platform knowledge loaded; PhpStorm MCP first for project files; browser/admin installer path first for package verification; shell only as logged fallback.
- Verified package: superseded by `.packages/pkg_wtllms_0.1.30.zip`, SHA256 `C9665FA89BD0E22E3BCA3DD52773EE16D70344631A71C5670A56BE630472FBB6`.
- Runtime state: `joomla.local` has no installed `api/components/com_wtllms/src/Model` directory; public `/api/index.php/v1/wtllms/llms.json/schema` returns HTTP 200; protected REST endpoints and document generation smoke passed.
- Superseded remaining TODOs: P3 is now closed. Active TODOs are P1 builder-service duplication cleanup and P1 admin-generation-entrypoint cleanup; the latter is not closed because `DocumentController::generate()` remains.

## 2026-06-29T11:35:11+04:00 - status recovery after 0.1.30 (superseded by 2026-06-29T17:51:47+04:00)

Superseded current state:
- `0.1.30` is the current verified package.
- Verified package is `.packages/pkg_wtllms_0.1.30.zip`.
- SHA256 is superseded by `A0838EA774A69C846A5A5B64E6F112F7F1EC9D4577FAE1E7E480327EA870B9F4`.
- `.webtolk/evolutions/cursor.json` has `pending_patches: []`.
- Latest cursor id is superseded by `pkg-wtllms-0.1.30-api-admin-model-bridge-cleanup-2026-06-29`.

What is already done:
- `.webtolk` flow state was reloaded from project-local config, rules, context, cursor, orchestration files, and logs.
- Joomla platform knowledge was reloaded from `E:/.agents/platforms/joomla/platform.json` and local Joomla toolkit docs.
- Required stage artifacts were checked and are present.
- Recovery state was written to `.webtolk/artifacts/investigation/status-recovery-2026-06-29.md`.

Next likely task:
- Fresh `intake-scope` for any new requested feature/fix.
- If the owner wants to continue existing cleanup, pick one item from `.webtolk/artifacts/orchestration/todo.md`.

Restart instructions:
- Treat `0.1.30` as the baseline.
- Reload Joomla platform knowledge before code/design/assurance/release work.
- Prefer PhpStorm MCP or Serena for source analysis; record shell fallback when those are unavailable or insufficient.

## 2026-06-28T23:10:15+04:00 - llms.json multiline rule arrays before plugin trigger

Historical state:
- `0.1.30` is the current verified package.
- Verified package is `.packages/pkg_wtllms_0.1.30.zip`.
- Historical SHA256 was `A1424BC281330FD8633902D48D58B056BE23DDC29A2BA800AF836D4C160E6F54`; the current SHA is recorded in the 2026-06-29T17:51:47+04:00 handoff above.
- Final disk and HTTP `http://joomla.local/llms.json` render `fallback_behavior` as a JSON array, not a multiline string.

What is already done:
- Replaced the repeated rule-field writes plus post-trigger normalization in `JsonBuilderService` with one pre-trigger `applyMultilineRuleFields()` helper.
- Removed the extra post-trigger normalization layer entirely.
- Realigned package/component/plugin manifests back to `0.1.30`.
- Rebuilt the package, installed it on `joomla.local`, regenerated root files, and verified the final stand output.

Next likely task:
- Optional only: decide whether raw imported custom JSON should stay pure passthrough or gain its own explicit normalization contract in a future slice.

Restart instructions:
- Treat `0.1.30` as the new verified baseline.
- For this repo, trust fresh installed-file reads and final HTTP bodies over any stale earlier generated captures.

## 2026-06-28T22:25:08+04:00 - Nested office list and ISO generated_at

Current state:
- `0.1.29` is the current verified package.
- Verified package is `.packages/pkg_wtllms_0.1.29.zip`.
- SHA256 is `FAD8CF4DAE3E90CF43CA732EA3E273719FFE051FF9CA748FD1A6BEC73C24B0D9`.
- Final HTTP `http://joomla.local/llms.txt` renders offices as nested bullets.
- Final HTTP `http://joomla.local/llms.json` returns `generated_at` as ISO datetime with timezone offset.

What is already done:
- Added `appendOfficeRows()` in `TxtBuilderService`.
- Switched JSON generation to `DATE_ATOM`.
- Updated the public AI-agent schema descriptor to match the new datetime contract.
- Rebuilt the package, installed it, regenerated root files, and verified disk plus HTTP output.

Next likely task:
- Optional only: decide whether the current stand should keep English section labels in generated txt files or switch generation language defaults back to Russian.

Restart instructions:
- Treat `0.1.29` as the new verified baseline.
- For this repo, when verification evidence conflicts temporarily, trust fresh stand-file reads and final HTTP bodies over stale earlier console captures.

## 2026-06-28T21:19:16+04:00 - llms.txt fallback formatting fixed

Current state:
- `0.1.28` is the current verified package.
- Verified package is `.packages/pkg_wtllms_0.1.28.zip`.
- SHA256 is `DD556E70A1A31F34929E8DD4C63DF5472B1B5BF07FFF1835313A9B5725020BDB`.
- Installed manifests and `#__extensions.manifest_cache` on `joomla.local` reflect `0.1.28`.
- Final HTTP `http://joomla.local/llms.txt` renders the multiline fallback rule correctly as nested bullet items.

What is already done:
- Fixed `TxtBuilderService` to distinguish single-line and multiline fallback rules.
- Bumped package/component/plugin/build metadata from `0.1.27` to `0.1.28`.
- Rebuilt the package, installed it, regenerated document files, and verified the final HTTP body.

Next likely task:
- Optional follow-up only: review why current generation language on the stand now yields English section labels with Russian content values.

Restart instructions:
- Treat `0.1.28` as the new verified baseline.
- For stand verification in this repo, prefer installed manifest files + runtime body when `cli extension:list` looks stale.

## 2026-06-28T20:41:34+04:00 - Canonical page save fix reinstalled

Current state:
- The canonical page form fix is packaged and reinstalled on `joomla.local`.
- Current verified package is `.packages/pkg_wtllms_0.1.27.zip`.
- SHA256 is `0FE9CF1F64CD4A1B23FA78BA83DF613BBE7A46A9848F767EF035FF119DC3717D`.
- Installed `administrator/components/com_wtllms/forms/page.xml` confirms field `url` is no longer unconditionally required while hidden by `showon`.

What is already done:
- Rebuilt the package after the `page.xml` fix.
- Reinstalled the package through Joomla CLI fallback.
- Verified installed extension metadata and the exact installed file payload on the stand.

Next likely task:
- Run a real administrator save smoke for `view=page&layout=edit`.
- Optionally split the current generic `COM_WTLLMS_ERROR_PAGE_URL_REQUIRED` into a menu-item-specific validation message.

Restart instructions:
- Reload Joomla platform knowledge before any runtime verification.
- Treat the package/install state as updated on the stand; the remaining gap is browser save proof, not deployment.

## 2026-06-28T18:53:59+04:00 - Canonical page save validation fix

Current state:
- Source fix is applied for `view=page&layout=edit`.
- The `url` field in `com_wtllms/admin/forms/page.xml` is no longer unconditionally required while hidden behind `showon`.
- Conditional `menu_item_id` / `url` validation remains in `com_wtllms/admin/src/Table/PageTable.php`.

What is already done:
- Localized the likely save blocker to a Joomla form-validation conflict rather than to `PageModel::save()`.
- Confirmed there are no other `required + showon` combinations in the component form XML set.
- Verified the edited XML parses successfully.

Next likely task:
- Rebuild/install the package and perform one real administrator save smoke for `page.add` / `page.edit` on `joomla.local`.
- If a user-facing validation message is still confusing in menu-item mode, split `COM_WTLLMS_ERROR_PAGE_URL_REQUIRED` into separate URL/menu-item messages.

Restart instructions:
- Reload Joomla platform knowledge before runtime verification.
- Start from browser admin verification if valid administrator credentials/session are available.
- Treat this handoff as source-fixed but runtime-unverified.

## 2026-06-28T18:16:02+04:00 - Codebase audit persistence

Current state:
- Read-only audit findings are saved in `.webtolk/artifacts/assurance/review-findings.md`.
- Separate follow-up tasks are split into `.webtolk/artifacts/orchestration/todo.md`.
- The current pass did not change source code, rebuild the package, or touch `joomla.local`.

What is already done:
- Rechecked the active payload for obvious PHP 8.1 compatibility regressions and older hot-path patterns.
- Captured four actionable findings only: orphaned admin generate path, builder-service duplication, thin API adapter-model layer, and orphaned toolbar language keys.
- Avoided speculative cleanup items that were not supported by the current source tree.

Next likely task:
- Pick one item from `.webtolk/artifacts/orchestration/todo.md` and move into `implementation`.
- If item 3 is chosen first, decide explicitly whether the API transport models are intentional architecture or cleanup debt before editing code.

Restart instructions:
- Reload Joomla platform knowledge before any code change.
- Treat this audit as static evidence only; runtime/package proof has not changed since the latest `0.1.27` package cycle.

## 2026-06-28 - llms.json Import submenu order

Current state:
- The requested menu-order change is implemented, packaged, installed, and verified on `joomla.local`.
- Current verified package is `.packages/pkg_wtllms_0.1.27.zip`.
- SHA256 is `0F977B332F4C7D51E2182883059EC578942BF9A5621EF668D501A600D58FAFF3`.
- Installed `llms.json` child order is `Intents`, `Pages`, `Import`.

Notes:
- Browser administrator login worked, but the installer upload tab was unstable in Playwright; Joomla CLI installer was used as controlled fallback.
- Installer script does not contain explicit menu `ordering` rewrites for this change.

Next skill:
- None for this task.

## 2026-06-28 - Profile toolbar and missing `id=1` recovery

Current state:
- Source implementation is updated for `view=profile`.
- `Profile` toolbar is configured with only `profile.apply`; no inline/CSS toolbar fallback was added.
- `ProfileModel` recovers missing singleton `#__wtllms_profiles.id=1` by moving the first existing row to `id=1`, or by inserting the singleton directly when the table is empty.
- If an existing row cannot be moved to `id=1`, save fails instead of persisting Profile under a non-singleton id.
- PHP lint passed for both changed PHP files.

Next skill:
- `assurance` if runtime proof is required.

Runtime checks still pending:
- rebuild package;
- install through Joomla administrator browser path;
- verify `view=profile` toolbar no longer shows `Сохранить и закрыть`;
- run a controlled stand scenario for deleted `#__wtllms_profiles.id=1`, with data backup/restore around the test.

Tooling note:
- Serena was loaded and activated, but symbol extraction reported no active languages.
- PhpStorm MCP was preferred but file reads timed out in this session; shell fallback was used and recorded in telemetry.

## 2026-06-23T15:33:10+04:00 - audit point 6 closure

Current state:
- WT LLMs `0.1.26` is the current verified package.
- Latest verified package is `.packages/package-final-direct-0.1.26/pkg_wtllms_0.1.26.zip`.
- SHA256 is `F331341365883D44FFF8C38DD3BAC922495031F2525A7A358280E5092DD456DC`.
- Package was browser-installed on `joomla.local`.
- Audit point 6 is closed in source and runtime: API contract now mirrors the administrator logic instead of keeping a separate bespoke REST design.
- `.webtolk/evolutions/cursor.json` points to `pkg-wtllms-0.1.26-joomla-canonical-api-rewrite-2026-06-23` with no pending patches.

What is already done:
- Rebuilt API controllers around a shared `AbstractApiController`.
- Moved API transport onto API models backed by administrator models and services.
- Replaced old ad hoc endpoints with singleton routes, CRUD routes, one generate endpoint, and the public schema endpoint.
- Rebuilt, browser-installed, and runtime-verified the package on `joomla.local`.

Next likely task:
- Start the next audit item or a new feature request from fresh intake, not from API recovery.

Restart instructions:
- Reload `E:/.agents/AGENTS.md` policy and `.webtolk` config/rules/context.
- Reload Joomla platform knowledge before any new code action.
- Treat the current API rewrite as completed and verified baseline.

## 2026-06-23T14:27:53+04:00 - Joomla.local admin and REST retest

Current state:
- Current installed WT LLMs admin and REST surface on `joomla.local` is runtime-working.
- Malformed JSON is no longer degrading to silent success on the tested endpoints; current runtime returns `HTTP 400` with `application/json; charset=utf-8`.
- REST CRUD and generate smoke passed for intents, pages, `llms.txt`, and `llms.json`, and cleanup returned the lists to empty.
- Current repo files still do not match the intended Joomla-canonical architecture: API controllers continue to contain controller-local SQL and write logic.
- Current tested admin UI still shows some pre-cleanup toolbar behavior (`Сохранить и закрыть`, injected `Очистить кэш`) on WT LLMs screens.

What is already done:
- Reused the authenticated Joomla administrator session and browser-verified `profile`, `intents`, `pages`, and `llmsjson`.
- Re-ran REST checks against the real stand with public schema, authenticated profile read, malformed JSON probes, intents/pages CRUD, and both generate endpoints.
- Reconciled the runtime result with the current source tree and corrected the false assumption that audit point 6 was already fully closed in source.

Next likely task:
- Implement the unfinished Joomla-canonical REST rewrite:
  - keep the current malformed-JSON handling and response semantics;
  - move API reads/writes/deletes out of controllers and into administrator models/services;
  - retest the package on `joomla.local` through administrator install and REST regression.

Restart instructions:
- Reload Joomla platform knowledge before runtime verification.
- Start from package build/install, not from code design.
- Treat the current source state as implementation-complete but assurance-pending.

## 2026-06-23T12:50:00+04:00 - audit point 6 investigation

Current state:
- Audit point 6 is confirmed by static and safe runtime evidence.
- `JsonControllerTrait::getJsonInput()` turns malformed JSON into `[]`.
- The impact is inconsistent by endpoint: some requests become silent success/no-op, some return secondary field errors, and `IntentsController::add()` can statically reach an empty/default insert path.
- Runtime evidence on `joomla.local` shows the current custom response helper still returns `HTTP 200 OK` and `Content-Type: text/html; charset=UTF-8` even for malformed-request error bodies.

What is already done:
- Compared WT LLMs custom controller flow against local Joomla `Joomla\Input\Json`, `ApiController`, and application response lifecycle.
- Confirmed this repo uses `BaseController` plus custom `JsonControllerTrait`, so malformed-body and response semantics are locally owned.
- Captured safe runtime evidence with malformed JSON against `/v1/wtllms/profile` and `/v1/wtllms/llms.txt`.

Next likely task:
- Implement audit point 6 in a Joomla-canonical way:
  - reject malformed JSON before field-level validation;
  - return a real `400` client error;
  - correct the response path so status and JSON content type actually reach the client.

Restart instructions:
- Reload Joomla platform knowledge before editing.
- Start with `JsonControllerTrait`, then review each caller.
- Preserve the current unreleased `0.1.25` audit-fix line.

## 2026-06-23T12:17:17+04:00 - audit point 5 closure

Current state:
- Audit point 5 from `.webtolk/wtllms_component_review_for_agent.md` is closed in source, package, and installed stand state.
- Latest verified package is `.packages/pkg_wtllms_0.1.25.zip`.
- SHA256 is `702B872237968C42F4B2BABF941D9B1201BA8B9A6D58E8A1C6569D40200B7661`.
- Package was browser-installed on `joomla.local` at `2026-06-23T12:17:17+04:00`.
- `.webtolk/evolutions/cursor.json` points to `pkg-wtllms-audit-point-5-remove-force-update-2026-06-23` with no pending patches.

What is already done:
- Public `force_update=1` no longer bypasses markdown cache reads or forces regeneration for guest traffic.
- Cache behavior and cache-key strategy are intentionally unchanged in this slice by owner decision.
- Joomla core Pagination allowlist behavior was reviewed as a platform reference for future query-surface normalization.
- Runtime smoke was executed with temporary plugin enablement and then the plugin was restored to disabled state.

Next likely task:
- Continue with audit point 6: malformed JSON currently degrades to an empty request in `JsonControllerTrait::getJsonInput()`.

Restart instructions:
- Reload `E:/.agents/AGENTS.md` policy and `.webtolk` config/rules/context.
- Reload Joomla platform knowledge before any code action.
- Reread `.webtolk/wtllms_component_review_for_agent.md`, starting at point 6.
- Prefer PhpStorm MCP for project search/read/inspection.
- Keep shell only for build, lint, XML/ZIP/hash checks, Joomla CLI, and runtime HTTP evidence.

## 2026-06-23T11:13:24+04:00 - recovery sync

Current state:
- Audit points 1-4 from `.webtolk/wtllms_component_review_for_agent.md` are closed in active source, package, and installed stand state.
- Latest verified package is `.packages/pkg_wtllms_0.1.25.zip`.
- SHA256 is `CB83C893C0C62219ED6CB3ED7CF13D6848DBC9DAA1A8DF4771FDB3D887044A5B`.
- Package was browser-installed on `joomla.local` at `2026-06-23T10:40:00+04:00`.
- Installed metadata confirms `COM_WTLLMS`, `PLG_SYSTEM_WTMDSITEALTERNATEVERSION`, `PLG_WEBSERVICES_WTLLMS`, and `PKG_WTLLMS` at version `0.1.25`.
- `.webtolk/evolutions/cursor.json` has `pending_patches: []` and last patch `pkg-wtllms-audit-point-4-rest-admin-acl-2026-06-23`.

What is already done:
- MySQL 8 install-risk cleanup is done by removing development-only update SQL and manual SQL replay before public release.
- PHP 8.1 compatibility cleanup is done by removing typed class constants from the active payload.
- Legacy manual `llms.json` fields and builder path are removed; structured generation plus Import override is the active contract.
- REST and administrator generation now enforce Joomla ACL, with custom `wtllms.generate`.

Next likely task:
- Continue with audit point 5: public `force_update=1` can create load in the Markdown alternate system plugin.

Restart instructions:
- Reload `E:/.agents/AGENTS.md` policy and `.webtolk` config/rules/context.
- Reload Joomla platform knowledge before any code action.
- Reread `.webtolk/wtllms_component_review_for_agent.md`, starting at point 5.
- Prefer PhpStorm MCP for project file reads and inspection.
- Keep shell only for build, lint, XML/ZIP/hash checks, Joomla CLI, and runtime HTTP evidence.

## 2026-06-23T10:50:00+04:00 - session restart handoff

Current state:
- Audit points 1-4 from `.webtolk/wtllms_component_review_for_agent.md` are closed in active source/package state.
- Latest verified package is `.packages/pkg_wtllms_0.1.25.zip`.
- SHA256 is `CB83C893C0C62219ED6CB3ED7CF13D6848DBC9DAA1A8DF4771FDB3D887044A5B`.
- Package was installed through Joomla browser installer on `joomla.local`.
- Installed metadata confirms `COM_WTLLMS`, `PLG_SYSTEM_WTMDSITEALTERNATEVERSION`, `PLG_WEBSERVICES_WTLLMS`, and `PKG_WTLLMS` at version `0.1.25`.
- `.webtolk/evolutions/cursor.json` has `pending_patches: []` and last patch `pkg-wtllms-audit-point-4-rest-admin-acl-2026-06-23`.

Closed audit work:
- Point 1 MySQL 8 install risk: development-only update SQL migrations and manual SQL runner removed before public release; install SQL is consolidated.
- Point 2 PHP 8.1 compatibility: PHP 8.3 typed class constants removed from active payload.
- Point 3 legacy manual `llms.json` fields: `json_header`, `json_sections`, `json_footer`, and `buildLegacyLlmsJson()` removed; structured generation plus Import override is the contract.
- Point 4 REST/admin ACL: REST operations check Joomla ACL, custom `wtllms.generate` added, administrator generation checks `core.edit` and `wtllms.generate`; runtime ACL smoke passed.

Next likely task:
- Continue with audit point 5: public `force_update=1` can create load in the Markdown alternate system plugin.

Restart instructions:
- Reload `E:/.agents/AGENTS.md` policy and `.webtolk` config/rules/context.
- Reload Joomla platform knowledge before any code action.
- Reread `.webtolk/wtllms_component_review_for_agent.md`, starting at point 5.
- Prefer PhpStorm MCP for project search/read/inspection/edit actions.
- Use shell only for build, lint, XML/ZIP/hash checks, Joomla CLI, curl/runtime evidence, and record fallback in telemetry.

## 2026-06-23T07:49:45+04:00 - status recovery

Current state:
- `pkg_wtllms 0.1.25` is the latest completed and verified package.
- Latest verified package is `.packages/package-final-direct-0.1.25/pkg_wtllms_0.1.25.zip`.
- SHA256 is `DE1A834811E1A0896F07F3B1C66401FEB63C2E32F93290030DC12165536DE861`.
- `.webtolk/evolutions/cursor.json` has `pending_patches: []`.

No required implementation handoff remains from the last cycle.

Next allowed skill:
- `intake-scope` for the next explicit feature, fix, migration, packaging, or release request.

Tool policy:
- keep PhpStorm/Serena first for source analysis;
- keep DevTools/Playwright first for Joomla browser verification;
- shell fallback is allowed for `.webtolk` artifact reads, local documentation reads, build/archive/hash checks, and HTTP/CLI evidence, with telemetry.

Known follow-up:
- `scripts/build-package.ps1` remains a known unreliable wrapper from prior runs; recent verified packages were built through direct shared packager CLI with absolute output directories.

## 2026-06-23T14:47:40+04:00 - API cleanup handoff

Current state:
- Joomla platform context was reloaded from the shared local contract and toolkit, then cross-checked with official Joomla manual material through Context7.
- Current source inspection shows the broad API rewrite is already partly in place: active API controllers mostly delegate to administrator models.
- `plg_webservices_wtllms` still binds the current API controller/task surface, so route-bound classes cannot be deleted blindly.

Next work:
- map `plg_webservices_wtllms` routes to exact API methods and downstream administrator model methods;
- classify each `/api` method as required entry point, thin adapter, or dead surface;
- delete only the dead surface, then rerun static checks and `joomla.local` REST regression.

Acceptance for the next slice:
- no registered route points to removed code;
- API controllers contain no avoidable business logic outside request adaptation/response shaping;
- malformed JSON still returns a real JSON `400`;
- authenticated CRUD/generate endpoints still pass on `joomla.local`.

## 2026-06-22T21:55:00+04:00 - 0.1.23 closure

Current state:
- `pkg_wtllms 0.1.23` is built, browser-installed, and runtime-verified on `joomla.local`.
- Latest verified package is `.packages/package-final-direct-0.1.23d/pkg_wtllms_0.1.23.zip`.
- SHA256 is `75EC7AA99CBFFAB2514DC1E39EDEB5AE5B3E0E7B62B0707B4BB59729C95BFA09`.

No required implementation handoff remains for this task.

Future note:
- If packaging is needed again, prefer direct packager CLI with absolute `--output-dir` until `scripts/build-package.ps1` hanging is investigated.

## 2026-06-22T19:20:00+04:00 - implementation handoff

Next work:
- inspect current source/package copies for duplicated profile fields and generation paths;
- implement `0.1.23` changes in source and package payloads;
- run assurance and package/install only after code is synchronized.

Tool policy:
- PhpStorm MCP first for project search/inspection;
- Serena first for symbol-level source understanding;
- shell fallback allowed for artifact reads, static checks, package build, and runtime HTTP evidence;
- browser verification through Playwright/Joomla administrator path.

Acceptance:
- `llms.txt`, `llms-full.txt`, and `llms.json` contain mutual links;
- txt files include localized Profile prose before manual txt content;
- `llms.json` includes the shared profile and machine-readable AI-file links;
- public `llms.json/schema` remains public;
- all changed flow artifacts/logs/cursor are updated.

## Timestamp
2026-06-22T18:45:00+04:00

## Current Stage
assurance / release-decision

## Current Status
`0.1.22` public REST route update for the full `llms.json` AI-agent schema endpoint has passed static/package assurance, browser install, unauthenticated public schema check, and protected endpoint control check.

Latest packaged/browser-verified baseline:

- package: `pkg_wtllms`;
- version: `0.1.22`;
- verified package: `.packages/package-final-34303f65/pkg_wtllms_0.1.22.zip`;
- canonical copy: `.packages/pkg_wtllms_0.1.22.zip`;
- SHA256: `218094A3BCA25C302F7F3B806C92FBBDB73E948192010BAE40BC393B712CD60D`;
- stand verification: browser-installed on `http://joomla.local`; installed metadata confirms component, package, system plugin, and webservices plugin version `0.1.22`; unauthenticated `GET /api/index.php/v1/wtllms/llms.json/schema` is verified.

Latest source-level change:

- id: `pkg-wtllms-0.1.22-public-llms-json-ai-agent-schema-2026-06-22`;
- status: implemented, packaged, browser-installed, and runtime-verified;
- summary: changed only the full `llms.json` AI-agent schema endpoint to a public Joomla REST route with `public => true`; generic `/schema` remains protected.

## Handoff Inputs
- `.webtolk/artifacts/implementation/changed-files.md`
- `.webtolk/artifacts/assurance/browser-verification-report.md`
- `.webtolk/artifacts/orchestration/stage-decision.md`
- `.webtolk/context/project-context.yaml`
- `.webtolk/evolutions/cursor.json`

## Unmet Prerequisites
No functional runtime/API prerequisite remains open for this public schema route.

## Timestamp
2026-06-23T16:56:16+04:00

## Current Stage
release / evolve handoff

## Current Status
`0.1.27` closes audit points 9, 11, and 12.

Latest packaged/browser-verified baseline:

- package: `pkg_wtllms`;
- version: `0.1.27`;
- verified package: `.packages/package-final-direct-0.1.27/pkg_wtllms_0.1.27.zip`;
- canonical copy: `.packages/pkg_wtllms_0.1.27.zip`;
- SHA256: `2593DB397167AE68357748193CC847A4706D522D29C5FB30F7E012DDDBF580FE`;
- stand verification: browser-installed on `http://joomla.local`; installed metadata confirms component, package, system plugin, and webservices plugin version `0.1.27`; administrator and REST generation now return public URLs; `last_generation_result` is gone from the active contract.

Latest source-level change:

- id: `pkg-wtllms-0.1.27-public-urls-remove-last-generation-result-2026-06-23`;
- status: implemented, packaged, browser-installed, and runtime-verified;
- summary: added shared public URL generation through Joomla routing, removed `last_generation_result`, and verified canonical-page router output on the Joomla stand.

## Handoff Inputs
- `.webtolk/artifacts/implementation/changed-files.md`
- `.webtolk/artifacts/assurance/browser-verification-report.md`
- `.webtolk/artifacts/release/patch.md`
- `.webtolk/context/project-context.yaml`
- `.webtolk/evolutions/cursor.json`

## Unmet Prerequisites
- Audit point 10 remains open for the next intake.
- Audit point 13 is deferred until explicitly resumed.

## Timestamp
2026-06-23T17:14:47+04:00

## Current Stage
implementation / assurance handoff

## Current Status
Working tree now contains an unreleased `llms-full.txt` stub slice.

Latest source-level change:

- id: `pkg-wtllms-llmsfull-stub-view-mvc-2026-06-23`;
- status: implemented, packaged, browser-installed, and admin-view verified;
- summary: `llmsfull` administrator view is now a placeholder screen, direct save/generate from that view is blocked, `llms-full.txt` generation returns a temporary technical stub, and REST no longer accepts manual `llms_full_txt` writes.

Verified package baseline is now:

- version `0.1.27`;
- package `.packages/package-final-direct-0.1.27-llmsfull-stub/pkg_wtllms_0.1.27.zip`;
- SHA256 `78F6FEA85CC1EF3261DE1F22A17266FCCEE7BBE76C3274AFC7499D893A21B05D`.

## Handoff Inputs
- `.webtolk/artifacts/implementation/changed-files.md`
- `.webtolk/artifacts/assurance/test-cases.md`
- `.webtolk/artifacts/orchestration/stage-decision.md`
- `.webtolk/context/project-context.yaml`
- `.webtolk/evolutions/cursor.json`

## Unmet Prerequisites
- runtime verification of generated `/llms-full.txt` stub content is still pending;
- audit point 10 remains open;
- audit point 13 remains deferred.

## 2026-06-28 Duplicate `forms/forms` Cleanup
- status: implemented and statically verified;
- summary: removed the stale `com_wtllms/admin/forms/forms/document.xml` duplicate and cleaned the obsolete packager exclude entry;
- residuals: no rebuild/install was run because the deleted path was already excluded from the active package and had no live references outside historical `.webtolk` records.

## 2026-06-28 Main Dashboard View
- status: implemented, packaged, installed, and runtime-verified through installed files plus stand menu-tree state;
- summary: `view=main` is now the default WT LLMs administrator dashboard with one large generate action and separate `llms.txt` / `llms.json` preview cards showing generation-date and file-size labels;
- residuals: direct authenticated browser DOM proof of the installed dashboard was blocked by an expired Joomla admin session and the limited Playwright action set in this run.

## 2026-06-28 Main Dashboard Layout Refinement
- status: implemented, packaged, and reinstalled;
- summary: the dashboard now uses a full-width top generate row, a second row of three equal file cards, no corner rounding, and a non-clickable `llms-full.txt` future-versions card;
- residuals: authenticated browser DOM capture of the refined installed layout remains unavailable in this run, but installed file guards confirm the structure.

## 2026-06-28 Main Dashboard Custom CSS Removal
- status: implemented, packaged, and reinstalled;
- summary: `view=main` no longer injects inline/custom CSS and now relies only on Joomla/Bootstrap utility classes while preserving the current dashboard layout and `btn-success` generate action;
- residuals: authenticated browser DOM capture remains unavailable in this run, but installed file guards confirm the removal of `addInlineStyle`, `getDashboardStyles`, and `wtllms-dashboard*` classes.

## 2026-06-28 Main Dashboard Placeholder Opacity Follow-up
- status: implemented, packaged, and reinstalled;
- summary: the `llms-full.txt` placeholder card now uses the same base card surface as the other dashboard tiles and is visually subdued only through `opacity-50`, which keeps it compatible with dark theme;
- residuals: no additional residuals beyond the general lack of authenticated browser DOM capture in this run.

## 2026-06-28 Main Dashboard btn-success Text Follow-up
- status: implemented, packaged, and reinstalled;
- summary: the top `Generate Files` button no longer uses inner heading/small text classes and now inherits standard Joomla `btn-success` text styling;
- residuals: no additional residuals beyond the general lack of authenticated browser DOM capture in this run.

## 2026-06-28 Toolbar Generate Cleanup
- status: implemented, packaged, and reinstalled;
- summary: the `Generate Files` toolbar button was removed from all component edit views and remains only in the main dashboard `view=main`;
- residuals: no additional residuals beyond the general lack of authenticated browser DOM capture in this run.

## 2026-07-01 P1 Admin Document Generation Handler Removal
- status: implemented and statically verified;
- summary: removed obsolete administrator `DocumentController::generate()`, API `DocumentController::generate()`, and REST `POST v1/wtllms/document/generate`; active generation now uses only dashboard `main.generate`;
- residuals: package rebuild/install is pending because `.packages` is absent in this clone; builder-service duplication P1 remains open.

## 2026-07-02T18:38:03+04:00 Flow Immersion Refresh
- current stage: orchestration / status-recovery;
- status: completed for flow/platform reload and status artifact refresh;
- summary: project-local `.webtolk` config/rules/context/orchestration state and Joomla platform knowledge were reloaded; current dirty checkout state and beta2 package hash were verified; no implementation, package rebuild, Joomla install, browser smoke, database change, or remote stand change was performed;
- handoff inputs: `.webtolk/artifacts/investigation/status-recovery-2026-07-02.md`; `.webtolk/artifacts/architecture/platform-readiness.md`; `.webtolk/artifacts/artifact-index.md`; `.webtolk/artifacts/orchestration/stage-decision.md`; `.webtolk/context/project-context.yaml`; `.webtolk/evolutions/cursor.json`;
- tool policy result: Serena first passed; shell fallback was used for non-code artifacts/docs and exact git/package checks, with telemetry recorded;
- unmet prerequisites: no blocker for a new intake; for the open P1 builder-service duplication cleanup, define allowed change surface and parity checks before editing;
- next skill: `intake-scope` for a new owner request, or `implementation` for the P1 builder-service duplication cleanup.

## 2026-07-06T14:35:32+04:00 - After browser-only demo-j5 test

- Confirmed live state on `demo-j5`:
  - public HTML `test-product-1` still contains the product body in `form.mb-4.row.g-0.jshop`;
  - public Markdown `test-product-1.md` still misses price, cart CTA, size/options, and characteristics;
  - live plugin settings still contain raw `form` in `strip_selectors`;
  - live plugin form still has no `preserve_selectors` field.
- This means the stand is still on the old plugin payload. The new local package is not installed there yet.
- Browser-only deploy attempts already tried:
  - direct upload from browser-session JS using localhost helper fetch;
  - local helper page that built a multipart form and submitted it to Joomla installer.
- Both attempts failed to produce a changed installed payload on the stand.
- Required first success signal on the next attempt:
  - plugin form on `extension_id=808` must show `preserve_selectors`.
- Only after that should the next skill retest:
  - `test-product-1.md` for price/cart/size/characteristics;
  - priority case where raw `form` remains in `strip_selectors` but `preserve_selectors=form.jshop` keeps the product body.

## 2026-07-09T12:37:00+04:00 - After demo-j5 full-body render check

- Confirmed scope split:
  - current `/llms.txt` is component-generated by `com_wtllms` and does not depend on `plg_system_wtmdsitealternateversion` `extraction_method`;
  - `full` only changes page-Markdown source selection inside the system plugin.
- Confirmed current root-page `full` behavior on `demo-j5`:
  - hero slider content survives;
  - offcanvas menu/cart text survives as noise;
  - `WT Joomshopping Swiper.js carousel` still disappears;
  - `WT JShopping Last Seen Products` still disappears.
- Why those two homepage modules still disappear:
  - current saved strip list still removes `.moduletable` and `.module`;
  - the useful homepage carousel/last-seen blocks are wrapped by those selectors.
- Required next step if `full` is chosen for future `llms-full.txt` or wide-page capture:
  - revise strip/noise rules first; changing only `extraction_method` is not sufficient.

## 2026-07-09T17:58:00+04:00 - Public Release Publication Closed
- Current public release package: `.packages/pkg_wtllms_1.0.0.zip`.
- Current public release SHA256: `D029F6C29B7AF6C23B101557A2A0EFCDF3AE98DA02BB72B6C913A9C305B9F184`.
- Publication ids: SW JProjects project `118`, version `586`.
- Public XML feed URLs: `https://web-tolk.ru/component/swjprojects/jupdate?element=wtllms&debug=1` and `https://web-tolk.ru/jchangelog?element=wtllms&debug=1`.
- Screenshot bundle for docs/publication: `.webtolk/artifacts/assurance/screenshots/2026-07-09-public-release/`.
- Resume point: fresh `intake-scope` for the next owner request. If publication metadata is revisited, reopen project `118` and version `586` first.

## 2026-07-10T08:02:20+04:00 - Current Resume Point
- Current stage: `orchestration / status-recovery` complete.
- Current git state: `main` clean at `d3b7e41 update server urls`, with `origin/main` at the same commit, before the 2026-07-10 status artifact refresh.
- Current local package: `.packages/pkg_wtllms_1.0.0.zip`.
- Current local package SHA256: `8049164596F7BAF9B0FD69F6795FC99CBA4D7AAB23E421850BB1E0AF53551A9C`.
- Current package manifest URLs: `https://web-tolk.ru/component/swjprojects/jupdate?element=wtllms` and `https://web-tolk.ru/jchangelog?element=wtllms`.
- Reconciliation note: earlier `D029...` flow entries describe the previous `debug=1` publication rebuild; use `804916...` for the current local archive.
- Next skill: `intake-scope` for a new owner request.
- If release assurance is requested: install/update the exact `804916...` package on a Joomla stand, then verify package metadata, update/changelog feeds, administrator UI, generation, public schema, and `/llms.txt` / `/llms-full.txt` / `/llms.json`.

## 2026-07-10 final handoff

Current package: `.packages/pkg_wtllms_1.0.0.zip`, SHA256 `3E2444270A4ACFBD9ADE2CD919C65C279F080D9A1F26B4B1E45BF3308CF807EE`.

Verified on `joomla.local` through clean CLI uninstall/install. Installed DB has only `#__wtllms_llmstxt` for the singleton llms.txt entity and only content type `com_wtllms.llmstxt`. Webservices plugin is enabled by plugin install SQL; system plugin remains disabled by Joomla default. Public schema route is `/api/index.php/v1/wtllms/llmsjson/schema`; protected singleton route is `/api/index.php/v1/wtllms/llmstxt`.

Known tooling note: packager creates a valid ZIP but returns a Windows cleanup warning while trying to unlink staging files; the leftover stage directory was manually removed.

## 2026-07-10T15:40:00+04:00 - Current Resume Point

- Current stage: orchestration / status-recovery after the admin menu nesting and MVC cleanup follow-ups.
- Current HEAD: 90171a7 Restore WT LLMs admin menu nesting.
- Working tree: one uncommitted source change remains in com_wtllms/admin/src/Service/GenerationService.php.
- Current package: .packages/pkg_wtllms_1.0.0.zip, SHA256 3AFC96BA8E0BD78AE45C1E3B2E4B60A0F2221F64FF41709727ECAB63B4142956, size 108469 bytes.
- Latest completed verification in logs: source/package checks and installed-file/DB checks for menu nesting; browser visual retest is still not recorded.
- Next skill: intake-scope for a new request, or code-assurance if the owner wants to close the remaining browser/UI smoke and the dirty GenerationService.php delta.
## 2026-07-10T18:55:00+04:00 - Current Resume Point

- Current stage: assurance complete for `joomla.local` save/generate regression recovery.
- Local stand: `E:\OSPanel\home\joomla.local\public` has the fixed component runtime files synced.
- Confirmed fixed failures: stale logger API, stale public URL API, dashboard POST CSRF mismatch, missing singleton `jform[id]`, and missing import storage columns.
- Fresh verification: `llmstxt.apply`, `profile.apply`, `import.apply`, and `main.generate` all return 303 on `joomla.local`; public `/llms.txt` and `/llms.json` return 200 and JSON parses successfully.
- DB note: `hds5i_wtllms_profiles` now contains `raw_json_override` and `raw_json`; import override was smoke-tested with a marker and restored to disabled (`raw_json_override=0`, empty raw JSON).
- Next required step before release/package delivery: rebuild `.packages/pkg_wtllms_1.0.0.zip`, verify archive contents include `sql/updates/mysql/1.0.0.sql`, then optionally reinstall/update-smoke the rebuilt package.

## 2026-07-10T19:55:51+04:00 - Current Resume Point

- Current stage: assurance complete for the full local `joomla.local` cycle.
- Current package: `.packages/pkg_wtllms_1.0.0.zip`, SHA256 `1885C0540919227632F64308F074ADE6F3DAB0804A5BB90C8293E5E751929E96`, size `109344` bytes.
- Current stand: `E:/OSPanel/home/joomla.local/public` has WT LLMs installed after final reinstall. Component and webservices/admin-menu plugins are enabled; Markdown system plugin is restored to disabled.
- Verified: browser install/update/uninstall/final reinstall; admin CRUD for profile/llmstxt/import/intents/pages; REST CRUD for `/profile`, `/llmstxt`, `/import`, `/intents`, `/pages`; admin generation; public `/llms.txt` and valid `/llms.json`; Markdown alternate via `/?markdown=1`, `Accept: text/markdown`, and advertised `/ru.md`.
- Local helper scripts on stand: `tmp/wtllms-verify-state.php` and `tmp/wtllms-verify-crud.php` were created through PhpStorm MCP and can be rerun for state checks.
- Important REST note: Joomla API on this stand requires `Accept: application/vnd.api+json` or `*/*`; `Accept: application/json` returns 406.
- Open decision only if owner wants stricter cleanup: whether package uninstall should delete generated public root files `/llms.txt` and `/llms.json`. Current lifecycle is clean for extension rows, schema, content types, menus, installed directories, and package manifests.
- VCS handoff: owner requested commit and push after this assurance checkpoint; commit/push verification should use this section plus package hash `1885C0540919227632F64308F074ADE6F3DAB0804A5BB90C8293E5E751929E96`.

## 2026-07-11T08:35:37+04:00 - Current Resume Point

- Current stage: `orchestration / status-recovery complete`.
- Current HEAD: `8904376 Verify WT LLMs full local lifecycle`.
- Working tree: clean.
- Current package: `.packages/pkg_wtllms_1.0.0.zip`, SHA256 `1885C0540919227632F64308F074ADE6F3DAB0804A5BB90C8293E5E751929E96`.
- Last completed evidence: `.webtolk/artifacts/assurance/full-local-cycle-assurance-2026-07-10.md`.
- Verified surfaces in that assurance: browser clean install, same-ZIP update, package uninstall, final reinstall, administrator CRUD, REST CRUD, administrator generation, public `/llms.txt`, valid `/llms.json`, and Markdown alternate generation.
- Next skill: `intake-scope` for a new owner request.
- If release/publication is reopened: start from the runtime-verified package hash above, then verify the intended public update/changelog feed behavior before changing publication metadata.
- If cleanup is reopened: decide whether generated public root files `/llms.txt` and `/llms.json` should be removed on package uninstall.