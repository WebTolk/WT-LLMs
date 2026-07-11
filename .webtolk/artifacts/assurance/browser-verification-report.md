# Browser Verification Report

## 2026-07-11 - Joomla 6 PHPDoc package and controller smoke

- Installed the rebuilt package through Joomla administrator on demo-j5.
- Verified concrete admin task dispatch for `intent.add` and `page.add`.
- Verified Intent/Page list views and their batch action toolbars.
- Ran authenticated temporary REST CRUD for both entities from the browser context and removed both rows.
- Final REST counts remain 9 intents and 32 canonical pages.

## 2026-07-11 - llms.txt administrator menu parity

- Updated the rebuilt package on demo-j5 through Joomla administrator.
- `option=com_wtllms&view=llmstxt&id=1`: main-menu navigation exists, computed display is visible, and Components is present.
- `option=com_wtllms&view=profile&id=1`: the same three checks pass.
- Result: llms.txt now behaves like Profile with respect to Joomla administrator menu visibility.

## 2026-07-11 - public llms.txt schema guidance

- Updated `pkg_wtllms 1.0.0` through the demo-j5 Joomla administrator; installation completed successfully.
- Public endpoint `/api/index.php/v1/wtllms/llmsjson/schema` returns guidance that forbids manual H1/introductory blockquote, explains both are Profile-generated, forbids duplicate generated data, and requires the manual body to start with `##`.

## 2026-07-11 - demo-j5 corrected package and populated regeneration

- Playwright MCP was used because Chrome DevTools MCP was unavailable.
- Updated `pkg_wtllms 1.0.0` was installed through Joomla administrator.
- Browser verification confirmed no Generate action in llms.txt or llms.json toolbars.
- Dashboard generation rendered both real public URLs in the success message.
- Dashboard cards rendered current date, size, ready state, and preview links for both files.
- External traversal covered articles, JoomShopping categories/products/workflows, contacts, map examples, and search.
- After REST population, public llms.json contained 9 intents and 32 pages; all 32 canonical URLs returned HTTP 200.
- Detailed evidence: `.webtolk/artifacts/assurance/demo-j5-content-fill-regeneration-2026-07-11.md`.

## 2026-07-11 - demo-j5 full lifecycle

- Stand: `https://demo-j5.web-tolk.ru/`, Joomla 6.1.2.
- Browser tool: Playwright MCP fallback because Chrome DevTools MCP was unavailable.
- Administrator login, package remove/install/update/remove/reinstall, all component forms, list deletion actions, dashboard generation, and plugin enable/disable were executed in the browser session.
- REST requests were executed from the same Playwright context with Basic Auth and Joomla JSON:API Accept headers.
- Administrator CRUD passed for Profile, llms.txt, Import, Intent, and Canonical Page.
- REST CRUD passed for Profile, llmstxt, Import, Intents, and Pages.
- Markdown alternate query and Accept triggers passed while the plugin was enabled; the plugin was restored to disabled.
- Installer-only console noise: SovMart project icon requests timed out; no WT LLMs JavaScript error was observed.
- Screenshot capture was attempted twice through the browser tool and once through direct Playwright code, but all attempts timed out while waiting for fonts. Accessibility snapshots and exact runtime responses remain the browser evidence.
- Detailed evidence and final state: `.webtolk/artifacts/assurance/demo-j5-full-cycle-assurance-2026-07-11.md`.

## 2026-07-09 - stable 1.0.0 release packaging

- No new browser verification was executed for the exact `1.0.0` archive.
- Latest external runtime evidence still comes from the owner-installed `1.0.0-beta4` package on `https://demo-j5.web-tolk.ru/`.
- Local stable packaging evidence for `1.0.0` is static/package-only: build, ZIP guards, manifest-version checks, and touched PHP lint.


## 2026-07-07 - demo-j5 beta4 external 10-page HTML vs Markdown check

- Stand target: `https://demo-j5.web-tolk.ru/`.
- Package under test: owner-installed `pkg_wtllms 1.0.0-beta4` on `demo-j5`.
- Method:
  - Playwright external capture for `10` HTML pages and their Markdown alternates;
  - local snapshot-file comparison across `20` evidence files in `.webtolk/tmp/`.
- Strong pass cases:
  - article list and article pages preserve their main content;
  - both tested product pages preserve visible product data in Markdown;
  - contacts and WT Yandex map item pages preserve their main business content.
- Confirmed mismatches:
  - `https://demo-j5.web-tolk.ru/` vs `https://demo-j5.web-tolk.ru/?markdown=1`: Markdown output is skeletal and misses the homepage module/CTA/slider/product-widget content.
  - `https://demo-j5.web-tolk.ru/joomshopping` vs `https://demo-j5.web-tolk.ru/joomshopping.md`: Markdown keeps the category shell but drops the visible product-card listing and prices.
- Detailed pair-by-pair evidence: `.webtolk/artifacts/assurance/demo-j5-10-page-html-vs-md-2026-07-07.md`.
- Operational note: shell/Python HTTPS probes to the same stand reported TLS/certificate failures in this environment, so browser snapshots were used as the reliable external verification path.

## 2026-07-06 - demo-j5 Markdown cleanup selector refinement

- Stand target: `https://demo-j5.web-tolk.ru/`.
- Intended runtime target:
  - HTML `https://demo-j5.web-tolk.ru/joomshopping/zhenskaya-odezhda/test-product-1`
  - Markdown `https://demo-j5.web-tolk.ru/joomshopping/zhenskaya-odezhda/test-product-1.md`
- Local package: `.packages/pkg_wtllms_1.0.0-beta3.zip`, SHA256 `FC8FB2E2D23958045D7B6730BC3F51B24D0A141E8CA85021CD3E1AD463529092`.
- Static verification passed:
  - `php -l plg_system_wtmdsitealternateversion/src/Extension/WtMdSiteAlternateVersion.php`
  - plugin manifest XML parse
  - package rebuild through Phing
- Browser/runtime blocker:
  - Playwright MCP could open the public product page earlier in the investigation cycle, but during this implementation cycle `/administrator/` repeatedly timed out and later even the public product URL began timing out from the MCP browser backend;
  - shell HTTPS requests to the same stand failed with SSL/TLS connection errors, so the package could not be deployed by fallback from this environment.
- Conclusion for this pass:
  - source implementation and package build are ready;
  - live install, plugin-setting update, and final HTML-vs-Markdown runtime proof on `demo-j5` remain pending until the stand becomes reachable from this environment again or the deployment is performed from a machine with working access.

## 2026-07-04 - demo-j5 beta3 head-only LLM discovery



## 2026-06-29 - Joomla standards/security hardening

- Stand: `http://joomla.local`.
- Package: `.packages/pkg_wtllms_0.1.30.zip`, SHA256 `46D60AAEF31ADF628C41BA9A137BFCFC6CD4E9E9865467F4EB0EA9E25EE9E4C6`.
- Browser attempt: opened Joomla administrator installer and login form through Playwright. Login submit/button interaction stayed unstable: normal click timed out waiting for stable state and coordinate clicks did not submit the form.
- Installer fallback: installed the rebuilt package with Joomla CLI fallback from the same stand root; CLI returned `[OK] Extension installed successfully.`
- Installed payload confirmation: installed templates/views contain the expected formvalidator cleanup and permission-aware toolbar code.
- Runtime confirmation: public schema returned HTTP 200; unauthenticated protected profile returned HTTP 401; authenticated profile returned HTTP 200; document generation returned HTTP 200; `/llms.txt`, `/llms-full.txt`, and `/llms.json` returned HTTP 200; `/llms.json` parsed as valid JSON.

## 2026-06-29 - REST auth route-defaults cleanup

- Stand: `http://joomla.local`, administrator path.
- Package: `.packages/pkg_wtllms_0.1.30.zip`, SHA256 `8DECDC38214353E2BE9247D2F3EAA06DEFC6FC5456ECD371FE16697DB74AFBD7`.
- Browser flow: opened Joomla administrator installer in an authenticated session, uploaded the rebuilt ZIP, and submitted the installer form.
- Result: Joomla displayed success message `Установка компонента успешно завершена.`
- Runtime confirmation after browser install: unauthenticated protected `GET /api/index.php/v1/wtllms/profile` returns HTTP 401; public `GET /api/index.php/v1/wtllms/llms.json/schema` returns HTTP 200; removed legacy `GET /api/index.php/v1/wtllms/schema` returns HTTP 404; authenticated `GET /api/index.php/v1/wtllms/profile` returns HTTP 200.
- Debug restoration: test-site `configuration.php` is back to `debug=false`, `error_reporting=default`.

## 2026-06-29 - Full user browser testing

- Stand: `http://joomla.local`, administrator path.
- Profile UI: filled and saved `AIQA-20260629-1814` data; success message shown.
- Intent UI: created `aiqa.test.1814`, id `6`; success message shown.
- Canonical Page UI: created `aiqa-page-1814`, id `7`; success message shown.
- Dashboard generation UI: generated `llms.txt`, `llms-full.txt`, and `llms.json`; success message included public URLs.
- Change-data UI: changed profile description to `AIQA-CHANGED-20260629-1814` and regenerated through dashboard.
- Browser console: only local HTTP Cross-Origin-Opener-Policy warnings were reported.

## 2026-06-29 - P3 toolbar-generate language key cleanup

- Stand: `http://joomla.local`, administrator path.
- Package: `.packages/pkg_wtllms_0.1.30.zip`, SHA256 `C9665FA89BD0E22E3BCA3DD52773EE16D70344631A71C5670A56BE630472FBB6`.
- Browser flow: opened Joomla administrator, refreshed login form after an expired session warning, authenticated as `codex`, opened `com_installer&view=install`, uploaded the rebuilt ZIP, and submitted the installer form.
- Result: Joomla displayed success message `Установка компонента успешно завершена.`
- Installed guards: EN/RU component language files on `joomla.local` contain no `COM_WTLLMS_TOOLBAR_GENERATE`; `COM_WTLLMS_TOOLBAR_PREVIEW` remains present.

## 2026-06-29 - P2 API administrator model bridge cleanup

- Stand: `http://joomla.local`, administrator path.
- Package: `.packages/pkg_wtllms_0.1.30.zip`, SHA256 `A0838EA774A69C846A5A5B64E6F112F7F1EC9D4577FAE1E7E480327EA870B9F4`.
- Browser flow: opened Joomla administrator installer, authenticated as `codex`, switched to package upload, selected the ZIP, and submitted the install form.
- Result: Joomla displayed install success; an additional warning was present, so the browser result was confirmed with installed-file guards.
- Installed guards: `script.php` contains `removeObsoleteApiModels()`, installed API controllers contain `getAdministratorModel`, and installed `api/components/com_wtllms/src/Model` is absent.
- Runtime confirmation: public schema endpoint and authenticated REST endpoints returned HTTP 200 JSON after the browser install.

## 2026-06-28 - llms.json multiline rule arrays before plugin trigger

- Browser path status: PhpStorm MCP reads timed out in this run and no reliable authenticated browser installer flow was available from the surfaced toolset, so deployment used Joomla CLI fallback and runtime verification used final HTTP bodies.
- Install fallback: used Joomla CLI installer with package `E:\dev\md-site-alternate-version-joomla-plugin\.packages\pkg_wtllms_0.1.30.zip`.
- Package SHA256: `A1424BC281330FD8633902D48D58B056BE23DDC29A2BA800AF836D4C160E6F54`.
- Installed payload checks:
  - installed `administrator/components/com_wtllms/wtllms.xml` is `0.1.30`;
  - installed `administrator/components/com_wtllms/src/Service/JsonBuilderService.php` contains `applyMultilineRuleFields()`;
  - installed `administrator/components/com_wtllms/src/Service/JsonBuilderService.php` no longer contains `normalizeMultilineRuleFields()`.
- Runtime generation check: `POST /api/index.php/v1/wtllms/document/generate` returned success with root-file URLs.
- Final HTTP verification:
  - `http://joomla.local/llms.json` returns `fallback_behavior` as a JSON array with two items;
  - stand root `llms.json` on disk matches the same array shape.
- Contract note: raw JSON override behavior was intentionally not changed in this slice; imported custom JSON remains passthrough when override is enabled.

## 2026-06-28 - Nested office list and ISO generated_at

- Browser/runtime target: `http://joomla.local/llms.txt` and `http://joomla.local/llms.json`.
- Install fallback: used Joomla CLI installer with package `E:\dev\md-site-alternate-version-joomla-plugin\.packages\pkg_wtllms_0.1.29.zip`.
- Package SHA256: `FAD8CF4DAE3E90CF43CA732EA3E273719FFE051FF9CA748FD1A6BEC73C24B0D9`.
- Installed payload checks:
  - installed `administrator/components/com_wtllms/src/Service/TxtBuilderService.php` contains `appendOfficeRows()`;
  - installed `administrator/components/com_wtllms/src/Service/JsonBuilderService.php` contains `Factory::getDate()->format(DATE_ATOM)`;
  - installed `administrator/components/com_wtllms/src/Service/SchemaDescriptorService.php` documents `generated_at` as ISO 8601 datetime.
- Runtime generation check: `POST /api/index.php/v1/wtllms/document/generate` returned success with root-file URLs and updated `last_generated_at`.
- Final HTTP verification:
  - `http://joomla.local/llms.txt` now renders offices as nested bullets under each `Office` row;
  - `http://joomla.local/llms.json` now returns `generated_at = 2026-06-28T18:22:29+00:00`.
- Runtime note: an earlier stale `curl` capture in this run showed the pre-fix body; direct stand-file reads plus fresh `curl -i` verification confirmed the final HTTP output matches the regenerated root files.

## 2026-06-28 - llms.txt fallback multiline formatting fix

- Browser/runtime target: `http://joomla.local/llms.txt`.
- Install fallback: used Joomla CLI installer with package `E:\dev\md-site-alternate-version-joomla-plugin\.packages\pkg_wtllms_0.1.28.zip`.
- Package SHA256: `DD556E70A1A31F34929E8DD4C63DF5472B1B5BF07FFF1835313A9B5725020BDB`.
- Installed payload checks:
  - `administrator/components/com_wtllms/wtllms.xml` is `0.1.28`;
  - `plugins/webservices/wtllms/wtllms.xml` is `0.1.28`;
  - `plugins/system/wtmdsitealternateversion/wtmdsitealternateversion.xml` is `0.1.28`;
  - installed `administrator/components/com_wtllms/src/Service/TxtBuilderService.php` contains `appendMultilineRule()`.
- Runtime generation check: `POST /api/index.php/v1/wtllms/document/generate` returned success with root-file URLs.
- Final HTTP verification: `http://joomla.local/llms.txt` now renders:
  - `- When data is missing:`
  - `  - не выдумывать факты`
  - `  - при разногласии информации в llms.txt и на странице сайта приоритет у страниц сайта`
- Tooling caveat: in this run `php cli\\joomla.php extension:list` still showed stale `0.1.27`, so release verification used installed manifest XML files and `#__extensions.manifest_cache` instead.

## 2026-06-28 - Canonical page save validation fix reinstall

- Browser path status: browser-first install was not executed in this run because the currently available Playwright toolset exposed navigation/click/fill/upload primitives but no page snapshot/DOM reference surface for a reliable authenticated Joomla installer flow, and earlier admin-session automation in this session was not stable.
- Install fallback: used Joomla CLI installer from `E:\OSPanel\home\joomla.local\public` with package `E:\dev\md-site-alternate-version-joomla-plugin\.packages\pkg_wtllms_0.1.27.zip`.
- CLI install result: `[OK] Extension installed successfully.`
- Package SHA256: `0FE9CF1F64CD4A1B23FA78BA83DF613BBE7A46A9848F767EF035FF119DC3717D`.
- Installed metadata: `COM_WTLLMS`, `PLG_SYSTEM_WTMDSITEALTERNATEVERSION`, `PLG_WEBSERVICES_WTLLMS`, and `PKG_WTLLMS` remain version `0.1.27`.
- Installed payload check: `administrator/components/com_wtllms/forms/page.xml` now matches the fixed package entry; field `url` is hidden by `showon="use_menu_item:0"` without unconditional `required="true"`.
- Runtime gap: this pass did not complete a browser-admin save smoke for `page.add` / `page.edit`; the verified outcome here is package reinstall plus installed-file confirmation.

## 2026-06-28 - llms.json Import submenu order

- Browser path: opened `http://joomla.local/administrator/index.php?option=com_installer&view=install`, logged in as `codex`, and reached `Расширения: Установка`.
- Browser blocker: the upload tab interaction was unstable; normal Playwright click waited for element stability, coordinate click opened the SovMart authorization modal, and screenshot capture timed out on font loading.
- Install fallback: used Joomla CLI installer from `E:\OSPanel\home\joomla.local\public` with package `E:\dev\md-site-alternate-version-joomla-plugin\.packages\pkg_wtllms_0.1.27.zip`.
- CLI install result: `[OK] Extension installed successfully.`
- Package SHA256: `0F977B332F4C7D51E2182883059EC578942BF9A5621EF668D501A600D58FAFF3`.
- Installed metadata: `COM_WTLLMS`, `PLG_SYSTEM_WTMDSITEALTERNATEVERSION`, `PLG_WEBSERVICES_WTLLMS`, and `PKG_WTLLMS` are version `0.1.27`.
- Installed manifest check: `administrator/components/com_wtllms/wtllms.xml` lists `Intents`, then `Pages`, then `Import` inside the `llms.json` submenu group.
- Runtime DB menu order check: `#__menu` children under `COM_WTLLMS_MENU_LLMS_JSON` ordered by nested-set `lft` are `COM_WTLLMS_MENU_LLMS_JSON_INTENTS`, `COM_WTLLMS_MENU_LLMS_JSON_PAGES`, `COM_WTLLMS_MENU_LLMS_JSON_IMPORT`.

## 2026-06-28 - Profile toolbar and missing `id=1` recovery

- Browser/runtime verification was not executed for this source-only pass.
- Current static result: `view=profile` source toolbar now registers only `profile.apply`; there is no `save`, `save2copy`, `save2new`, `save2close`, `cancel`, or inline toolbar-hiding code in `com_wtllms/admin/src/View/Profile/HtmlView.php`.
- Current static result: `ProfileModel::save()` attempts to normalize the profile singleton before saving; if `#__wtllms_profiles.id=1` is missing, it moves the first existing row to `id=1`, or inserts a new row directly as `id=1` when the table is empty.
- Current static result: if the existing-row move cannot be applied, save returns `false` instead of continuing under a non-singleton id.
- Verification evidence retained for this pass: PHP lint passed for `ProfileModel.php` and `Profile/HtmlView.php`.
- Runtime gap: package rebuild, browser install, Profile save smoke, and a controlled stand test that temporarily removes/restores `#__wtllms_profiles.id=1` remain pending.

## 2026-06-23T15:33:10+04:00 - 0.1.26 Joomla-canonical API rewrite

- Package: `E:\\dev\\md-site-alternate-version-joomla-plugin\\.packages\\package-final-direct-0.1.26\\pkg_wtllms_0.1.26.zip`.
- SHA256: `F331341365883D44FFF8C38DD3BAC922495031F2525A7A358280E5092DD456DC`.
- Browser installer: package upload through Joomla administrator completed with `Установка компонента успешно завершена.`.
- Installed versions from Joomla CLI:
  - `COM_WTLLMS` version `0.1.26`, enabled.
  - `PLG_SYSTEM_WTMDSITEALTERNATEVERSION` version `0.1.26`, installed disabled.
  - `PLG_WEBSERVICES_WTLLMS` version `0.1.26`, enabled.
  - `PKG_WTLLMS` version `0.1.26`, enabled.
- Administrator smoke:
  - `view=profile`: title `llms.json: профиль, география, контакты и правила AI`; `form#adminForm` present.
  - `view=llmstxt`: title `llms.txt`; `form#adminForm` present.
  - `view=import`: title `llms.json: импорт`; `form#adminForm` present.
  - `view=intents`: title `llms.json: интенты`; `form#adminForm`, `table.table`, and `Создать` present.
  - `view=pages`: title `llms.json: канонические страницы`; `form#adminForm`, `table.table`, and `Создать` present.
- Browser console note: observed messages were only Chromium `Cross-Origin-Opener-Policy header has been ignored` warnings for plain `http://joomla.local`; no WT LLMs-specific runtime failure was required to complete the flows.
- REST auth: Basic Auth `codex:codexcodexcodex`.
- Public schema:
  - `GET /api/index.php/v1/wtllms/llms.json/schema`: HTTP `200`, `application/json; charset=utf-8`.
  - Workflow steps: `profile`, `document`, `import`, `intents`, `canonical_pages`, `generate`.
  - Source endpoints: `profile`, `document`, `import`, `intents`, `pages`, `document_generate`.
- Legacy-route removal:
  - `GET /api/index.php/v1/wtllms/schema`: HTTP `406`, body starts `Could not match accept header`.
  - `GET /api/index.php/v1/wtllms/llms.txt`: HTTP `406`, body starts `Could not match accept header`.
- Profile REST:
  - `GET /api/index.php/v1/wtllms/profile`: HTTP `200`, `application/json; charset=utf-8`.
  - malformed `PATCH /profile` with `[]`: HTTP `400`, JSON error `Request body must be a JSON object.`.
  - fallback-behavior patch and restore both returned HTTP `200`.
- Import REST:
  - `GET /api/index.php/v1/wtllms/import`: HTTP `200`.
  - no-op `PATCH /import` roundtrip returned HTTP `200`.
- Document REST and frontend generation:
  - `GET /api/index.php/v1/wtllms/document`: HTTP `200`.
  - `PATCH /document` with temporary marker content for `llms_txt` and `llms_full_txt`: HTTP `200`.
  - `POST /api/index.php/v1/wtllms/document/generate`: HTTP `200`, returned all three root paths.
  - Frontend `/llms.txt` and `/llms-full.txt`: HTTP `200`, contained the temporary marker.
  - Frontend `/llms.json`: HTTP `200`, `generated_at=2026-06-23`.
  - Restore `PATCH /document` and second `POST /document/generate` both returned HTTP `200`.
- Intents CRUD:
  - `POST /api/index.php/v1/wtllms/intents`: HTTP `201`, created id `4`.
  - `GET /api/index.php/v1/wtllms/intents/4`: HTTP `200`.
  - `PATCH /api/index.php/v1/wtllms/intents/4`: HTTP `200`, updated title to `Codex REST intent updated`.
  - `DELETE /api/index.php/v1/wtllms/intents/4`: HTTP `200`, `success=true`.
- Pages CRUD:
  - `POST /api/index.php/v1/wtllms/pages`: HTTP `201`, created id `4`.
  - `GET /api/index.php/v1/wtllms/pages/4`: HTTP `200`.
  - `PATCH /api/index.php/v1/wtllms/pages/4`: HTTP `200`, updated title to `Codex REST page updated`.
  - `DELETE /api/index.php/v1/wtllms/pages/4`: HTTP `200`, `success=true`.

## 2026-06-23T14:27:53+04:00 - Joomla.local admin WT LLMs retest

- Browser session reused the already authenticated Joomla administrator at `http://joomla.local/administrator/`.
- `view=profile`: page opened with title `llms.json: профиль, география, контакты и правила AI - WebTolk Local Test - Панель управления`; `form#adminForm` is present; `#jform_profile_name` is present; toolbar currently shows `Сохранить`, `Сохранить и закрыть`, and injected `Очистить кэш`.
- `view=intents`: page opened with title `llms.json: интенты - WebTolk Local Test - Панель управления`; `form#adminForm` is present; `table.table` is present; toolbar shows `Создать`, `Редактировать`, publication actions, `Удалить`, and injected `Очистить кэш`.
- `view=pages`: page opened with title `llms.json: канонические страницы - WebTolk Local Test - Панель управления`; `form#adminForm` is present; `table.table` is present; toolbar shows `Создать`, `Редактировать`, publication actions, `Удалить`, and injected `Очистить кэш`.
- `view=llmsjson`: page opened with title `llms.json - WebTolk Local Test - Панель управления`; `form#adminForm` is present; toolbar still contains `Сгенерировать файлы`, `Просмотреть`, `Версии`, and injected `Очистить кэш`.
- Runtime note from current DOM: the tested stand does not yet reflect the earlier toolbar-cleanup expectation for Profile/list screens; `Сохранить и закрыть` and injected cache-cleaner controls are still visible in the current installed state.

## 2026-06-23T12:17:17+04:00 - audit point 5 force_update removal

- Browser installer: uploaded `.packages/pkg_wtllms_0.1.25.zip` through `com_installer`; page showed `Установка компонента успешно завершена.`.
- System plugin edit page: opened `index.php?option=com_plugins&task=plugin.edit&extension_id=395`.
- Temporary runtime enablement: switched `jform[enabled]` from `0` to `1` and saved; Joomla showed `Плагин успешно сохранен.`.
- Frontend markdown smoke:
  - `http://joomla.local/?markdown=1` redirected to `/ru?markdown=1` and returned `Content-Type: text/markdown; charset=utf-8`, `X-Markdown-Tokens: 110`, canonical `Link: <http://joomla.local/ru>; rel="canonical"`;
  - `http://joomla.local/?markdown=1&force_update=1` redirected to `/ru?markdown=1&force_update=1` and returned the same markdown headers.
- Response equality: saved markdown bodies for both URLs had identical SHA256 `A8FF72C1650408632C7882797C36A37C4E3DBDF4AE7D552C354B40273A619B46`.
- Cleanup: restored `jform[enabled]` from `1` back to `0` and saved; Joomla again showed `Плагин успешно сохранен.`.

## 2026-06-22T23:29:38+04:00 - 0.1.25 import view and audience help

- Browser installer: uploaded `.packages/package-final-direct-0.1.25/pkg_wtllms_0.1.25.zip` through `com_installer`; page showed `Установка компонента успешно завершена.`
- Profile view: `http://joomla.local/administrator/index.php?option=com_wtllms&view=profile` rendered without `jform[raw_json_override]` and `jform[raw_json]`; `jform[audience]` description says it is the target audience of the site/store and gives concrete examples.
- Import view: `http://joomla.local/administrator/index.php?option=com_wtllms&view=import` rendered title `llms.json: импорт`, `.wtllms-view-info` before `form#adminForm`, schema link `http://joomla.local/api/index.php/v1/wtllms/llms.json/schema`, and raw JSON fields.
- Import save smoke: browser `import.apply` preserved enabled override and valid raw JSON in the form; REST generation wrote `/llms.json` with imported JSON and `ai_files`.
- Cleanup: browser `import.apply` disabled override; REST generation restored structured `/llms.json`.

## 2026-06-22T22:36:00+04:00 - 0.1.24 profile menu and same_as REST

- Browser used `http://joomla.local/administrator`.
- Previous partial `0.1.24` state was removed through Joomla administrator Manage after CLI fallback exposed only a generic removal failure.
- Browser installer uploaded `.packages/package-final-direct-0.1.24c/pkg_wtllms_0.1.24.zip`.
- Installed metadata confirms component/package/system-plugin/webservices-plugin version `0.1.24`.
- Webservices plugin was enabled for REST checks after clean reinstall.
- Browser profile view opened at `index.php?option=com_wtllms&view=profile`.
- Profile info block renders before `form#adminForm` and explains shared AI-file profile data.
- Browser textarea `jform[same_as]` loads `https://example.com/company\nhttps://social.example.com/company` after REST PATCH and does not start with `[`.
- Admin menu database order confirms Profile is first under WT LLMs; `Intents` and `Pages` remain nested under `llms.json`.

Notes:
- A failed intermediate `0.1.24b` install exposed two issues and was superseded: an invalid SQL `ordering` column assumption and a Joomla `DatabaseQuery::bind()` by-reference error. The verified package is `0.1.24c`.
- The earlier uninstall displayed warnings caused by the partial failed install state, but completed successfully and the final installed metadata is clean.

## 2026-06-22T21:55:00+04:00 - 0.1.23 profile-driven generation

- Browser logged into `http://joomla.local/administrator` as `codex`.
- Browser installer uploaded `.packages/package-final-direct-0.1.23d/pkg_wtllms_0.1.23.zip`.
- Installer displayed `Установка компонента успешно завершена.`
- Installed metadata confirms component/package/system-plugin/webservices-plugin version `0.1.23`.
- Browser administrator `view=llmsfull` displayed the `Сгенерировать файлы` toolbar button.
- Browser generation returned Joomla success message with paths for `llms.txt`, `llms-full.txt`, and `llms.json`.
- The `llms-full.txt` file-status message changed to in sync after generation.

Notes:
- Playwright normal click on the login submit button timed out waiting for element stability; forced Playwright click through `browser_run_code` was used for the same browser session.

## Environment
- Stand: `http://joomla.local`
- Root: `E:/OSPanel/home/joomla.local/public`
- Joomla: 6.1.0
- PHP: `E:/OSPanel/modules/PHP-8.3/php.exe`
- Admin credentials used: existing authenticated session / platform default `codex`

## Package Install
- URL: `http://joomla.local/administrator/index.php?option=com_installer&view=install`
- Method: browser upload tab `Загрузить и установить`.
- Package: `E:\dev\md-site-alternate-version-joomla-plugin\.packages\package-final-bd49941c\pkg_wtllms_0.1.0.zip`
- Result: `success`, `Установка пакета успешно завершена`.

## Runtime Fix And Update
- After Joomla 6 compatibility fixes, rebuilt package:
  `E:\dev\md-site-alternate-version-joomla-plugin\.packages\package-final-0d90ba52\pkg_wtllms_0.1.0.zip`
- Browser upload update result: `success`, `Установка пакета успешно завершена`.

## Component Admin Form
- URL: `http://joomla.local/administrator/index.php?option=com_wtllms&view=document&layout=edit&id=1`
- Result: page opens with title `WT LLMs - WebTolk Local Test - Панель управления`.
- Toolbar visible: `Сохранить`, `Сохранить и закрыть`, `Generate Files`, `Версии`, `Отменить`.
- Fieldsets visible: `Details`, `llms.txt`, `llms.json`, `Generation`.
- Console note: one browser console error is unrelated to the component: COOP header ignored on non-HTTPS `http://joomla.local`.

## Generate Current Version
- Filled `llms.txt` marker: `current-version-2026-06-15`.
- Filled `llms.json` header, section, nested custom URL `/services`, and footer.
- Generate result: `Generated files: E:\OSPanel\home\joomla.local\public/llms.txt and E:\OSPanel\home\joomla.local\public/llms.json`.
- Frontend `/llms.txt`: contains `current-version-2026-06-15`.
- Frontend `/llms.json`: contains section `Services`, intent `Find service pages`, URL `http://joomla.local/services`.

## Generate Changed Version
- Changed `llms.txt` marker: `changed-version-2026-06-15`.
- Changed `llms.json` header: `"revision": "changed"`.
- Generate result: success.
- Frontend `/llms.txt`: contains `changed-version-2026-06-15`.
- Frontend `/llms.json`: contains `"revision": "changed"` and preserves the `Services` link.

## Joomla Content History
- Evidence from `#__history`:
  - `com_wtllms.document.1`, note `changed version browser test`, save date `2026-06-15 14:09:50`.
  - `com_wtllms.document.1`, note `current version browser test`, save date `2026-06-15 14:09:14`.
  - Initial baseline row without version note, save date `2026-06-15 14:08:34`.

## Package Update 0.1.1
- URL: `http://joomla.local/administrator/index.php?option=com_installer&view=install`
- Method: browser upload tab `Загрузить и установить`.
- Package: `E:\dev\md-site-alternate-version-joomla-plugin\.packages\package-final-a4a64fa2\pkg_wtllms_0.1.1.zip`
- Result: `success`, `Установка пакета успешно завершена`.
- Installed versions from Joomla CLI:
  - `COM_WTLLMS` version `0.1.1`, enabled.
  - `PLG_SYSTEM_WTMDSITEALTERNATEVERSION` version `0.1.1`, installed disabled.
  - `PKG_WTLLMS` version `0.1.1`, enabled.

## llms.txt Drift Status 0.1.1
- DB value was set to marker `WTLLMS-DB-DRIFT-2026-06-16`.
- Existing root `llms.txt` differed from the DB value.
- Admin form status: `Root file .../llms.txt differs from the saved database version... Database size: 26 bytes. File size: 100 bytes.`
- After deleting `E:\OSPanel\home\joomla.local\public\llms.txt`, admin form status: `Root file .../llms.txt does not exist yet...`
- After `Generate Files`, admin form status: `Root file .../llms.txt matches the saved database version. Database size: 26 bytes. File size: 26 bytes.`
- Helper check after generation:
  - DB SHA1: `0b6963a61a1efd7de66b39091be1d0e5fd7a6d52`.
  - File SHA1: `0b6963a61a1efd7de66b39091be1d0e5fd7a6d52`.
  - `same: true`.

## Frontend After 0.1.1 Generate
- `/llms.txt`: `WTLLMS-DB-DRIFT-2026-06-16`.
- `/llms.json`: valid JSON with `revision: changed`, section `Services`, and URL `http://joomla.local/services`.

## Console Notes 0.1.1
- Browser console only showed the known COOP warning for non-HTTPS `http://joomla.local`.
- No component-specific JavaScript error was observed in the tested flows.

## Package Update 0.1.2
- URL: `http://joomla.local/administrator/index.php?option=com_installer&view=install`
- Method: browser upload tab `Загрузить и установить`.
- Package: `E:\dev\md-site-alternate-version-joomla-plugin\.packages\package-final-75945df0\pkg_wtllms_0.1.2.zip`
- SHA256: `D7112867336A6904547E5222D6C4ADB3216AFE019A974666D06DF7A8BAF91B2E`
- Result: success messages, including `Установка компонента успешно завершена.`
- Installed versions from Joomla CLI:
  - `COM_WTLLMS` version `0.1.2`, enabled.
  - `PLG_SYSTEM_WTMDSITEALTERNATEVERSION` version `0.1.2`, installed disabled.
  - `PKG_WTLLMS` version `0.1.2`, enabled.

## Component Admin Form After 0.1.2
- URL: `http://joomla.local/administrator/index.php?option=com_wtllms&view=document&layout=edit&id=1`
- Result: page opens with title `WT LLMs - WebTolk Local Test - Панель управления`.
- Toolbar visible: `Сохранить`, `Сохранить и закрыть`, `Generate Files`, `Версии`, `Отменить`.
- Fieldsets visible: `Details`, `llms.txt`, `llms.json`, `Generation`.
- `llms.txt` status: root file matches the saved database version, database size 26 bytes and file size 26 bytes.

## Frontend After 0.1.2 Update
- `/llms.txt`: `WTLLMS-DB-DRIFT-2026-06-16`.
- `/llms.json`: valid JSON with `revision: changed`, section `Services`, and URL `http://joomla.local/services`.

## Console Notes 0.1.2
- Browser console showed the known COOP warning for non-HTTPS `http://joomla.local`.
- SovMart installer panel logged/failed external icon requests; these are unrelated to WT LLMs install/runtime.
- No component-specific JavaScript error was observed in the tested admin form smoke.

## Package Update 0.1.3
- URL: `http://joomla.local/administrator/index.php?option=com_installer&view=install`
- Method: browser upload tab `Загрузить и установить`.
- Package: `E:\dev\md-site-alternate-version-joomla-plugin\.packages\package-final-f8d2cbb6\pkg_wtllms_0.1.3.zip`
- SHA256: `29811ADD8F4B268A5DFCAF379BE052EB0E318F848C0EF1A24B0E9D5541370A19`
- Result: success messages, including `Установка компонента успешно завершена.`
- Installed versions from Joomla CLI:
  - `COM_WTLLMS` version `0.1.3`, enabled.
  - `PLG_SYSTEM_WTMDSITEALTERNATEVERSION` version `0.1.3`, installed disabled.
  - `PKG_WTLLMS` version `0.1.3`, enabled.

## Component Admin Form After 0.1.3
- URL: `http://joomla.local/administrator/index.php?option=com_wtllms&view=document&layout=edit&id=1`
- Result: page opens with title `WT LLMs - WebTolk Local Test - Панель управления`.
- Removed fields verified in DOM:
  - `jform_alias`: absent.
  - `jform_state`: absent.
  - `jform_language`: absent.
  - form names `jform[alias]`, `jform[state]`, `jform[language]`: count `0`.
- Details fieldset now shows `Заголовок`, `Примечание`, and `Примечание версии`.
- Labels/text for `Алиас`, `Состояние`, and `Язык` were not present in the component form body.

## Save And Generate After 0.1.3
- Save action: `document.apply`.
- Save result: `success`, `WT LLMs document saved.`
- Generate action: `document.generate`.
- Generate result: `success`, `Generated files: E:\OSPanel\home\joomla.local\public/llms.txt and E:\OSPanel\home\joomla.local\public/llms.json`.
- `llms.txt` status after generation: root file matches the saved database version, database size 26 bytes and file size 26 bytes.

## Frontend After 0.1.3 Update
- `/llms.txt`: HTTP `200 OK`, content `WTLLMS-DB-DRIFT-2026-06-16`.
- `/llms.json`: HTTP `200 OK`, valid JSON with `revision: changed`, section `Services`, and URL `http://joomla.local/services`.

## Console Notes 0.1.3
- Browser console showed only known non-component stand noise from the local Joomla/admin environment.
- No component-specific JavaScript error blocked install, form rendering, save, or generate.

## Package Update 0.1.4
- URL: `http://joomla.local/administrator/index.php?option=com_installer&view=install`
- Method: browser upload tab `Загрузить и установить`.
- Final package: `E:\dev\md-site-alternate-version-joomla-plugin\.packages\package-final-bb97450c\pkg_wtllms_0.1.4.zip`
- SHA256: `8EB14A85C606CBF5CA8C3AE188284BD1F3CC8F98071C8DCDF06945447576A4B6`
- Result: success messages, including `Установка компонента успешно завершена.`
- Installed versions from Joomla CLI:
  - `COM_WTLLMS` version `0.1.4`, enabled.
  - `PLG_SYSTEM_WTMDSITEALTERNATEVERSION` version `0.1.4`, installed disabled.
  - `PKG_WTLLMS` version `0.1.4`, enabled.

## Superseded 0.1.4 Build Note
- First `0.1.4` browser upload from `.packages/package-final-34c31381/pkg_wtllms_0.1.4.zip` failed because `pkg_wtllms/com_wtllms/wtllms.xml` had been overwritten with the source manifest and lacked `files folder="admin"` for package layout.
- The package manifest was corrected and the final verified package is `.packages/package-final-bb97450c/pkg_wtllms_0.1.4.zip`.

## Admin Views After 0.1.4
- Default component URL `option=com_wtllms` opens `llms.txt`.
- `view=llmstxt`: textarea `jform[llms_txt]`, no `jform[title]`, no `Save & Close`, main `.col-lg-9`, side `.col-lg-3`.
- `view=llmsfull`: textarea `jform[llms_full_txt]`, no `jform[title]`, no `Save & Close`, main `.col-lg-9`, side `.col-lg-3`.
- `view=llmsjson`: textareas `jform[json_header]` and `jform[json_footer]`, no `jform[title]`, no `Save & Close`, main `.col-lg-9`, side `.col-lg-3`.

## Admin Menu Links After 0.1.4
- `COM_WTLLMS`: `index.php?option=com_wtllms&view=llmstxt`.
- `COM_WTLLMS_MENU_LLMS_TXT`: `index.php?option=com_wtllms&view=llmstxt`.
- `COM_WTLLMS_MENU_LLMS_FULL_TXT`: `index.php?option=com_wtllms&view=llmsfull`.
- `COM_WTLLMS_MENU_LLMS_JSON`: `index.php?option=com_wtllms&view=llmsjson`.

## llms-full Save And Generate
- `llmsfull` view saved marker content `WTLLMS-FULL-2026-06-16`.
- Save result: `success`, `WT LLMs document saved.`
- Generate result: `success`, generated paths for `llms.txt`, `llms-full.txt`, and `llms.json`.
- Runtime DB schema check: `llms_full_txt present`.

## Frontend After 0.1.4 Update
- `/llms.txt`: HTTP `200 OK`, content `WTLLMS-DB-DRIFT-2026-06-16`.
- `/llms-full.txt`: HTTP `200 OK`, content includes `WTLLMS-FULL-2026-06-16`.
- `/llms.json`: HTTP `200 OK`, valid JSON with `revision: changed`, section `Services`, and URL `http://joomla.local/services`.

## Package Update 0.1.5
- URL: `http://joomla.local/administrator/index.php?option=com_installer&view=install`
- Method: browser installer with `Joomla.submitbuttonpackage()` after setting `#install_package`.
- Package: `E:\dev\md-site-alternate-version-joomla-plugin\.packages\package-final-e8a0f7f3\pkg_wtllms_0.1.5.zip`
- SHA256: `5441209AEA1B80A985CF361DC9CB928EA409BC392AA33DDAD93CF9A24D1AD9CD`
- Result: success messages, including `Установка компонента успешно завершена.`
- Installed versions from Joomla CLI:
  - `COM_WTLLMS` version `0.1.5`, enabled.
  - `PLG_SYSTEM_WTMDSITEALTERNATEVERSION` version `0.1.5`, installed disabled.
  - `PKG_WTLLMS` version `0.1.5`, enabled.

## Preview Toolbar After 0.1.5
- `view=llmstxt`: `toolbar-preview`, text `Просмотреть`, href `http://joomla.local/llms.txt`, target `_blank`, rel `noopener noreferrer`.
- `view=llmsfull`: `toolbar-preview`, text `Просмотреть`, href `http://joomla.local/llms-full.txt`, target `_blank`, rel `noopener noreferrer`.
- `view=llmsjson`: `toolbar-preview`, text `Просмотреть`, href `http://joomla.local/llms.json`, target `_blank`, rel `noopener noreferrer`.
- Frontend request checks from browser context:
  - `/llms.txt`: HTTP `200`, `text/plain; charset=utf-8`.
  - `/llms-full.txt`: HTTP `200`, `text/plain; charset=utf-8`.
  - `/llms.json`: HTTP `200`, `application/json`.
- Direct popup-click verification was attempted after the DOM check; Playwright MCP transport closed while handling the popup. Evidence retained: rendered anchor target/rel/href and independent HTTP availability for each target.

## Package Update 0.1.6
- URL: `http://joomla.local/administrator/index.php?option=com_installer&view=install`
- Method: browser installer upload tab `Загрузить и установить`, setting `#install_package` and submitting through `Joomla.submitbuttonpackage()`.
- Package: `E:\dev\md-site-alternate-version-joomla-plugin\.packages\package-final-33c3ecb9\pkg_wtllms_0.1.6.zip`
- SHA256: `BFC11A1DF023DCFD009D1E3A067BB9F8F617C2EBEE1519ED26533C50CE6FAABF`
- Result: success message including `Установка компонента успешно завершена.`
- Installed versions from Joomla CLI:
  - `COM_WTLLMS` version `0.1.6`, enabled.
  - `PLG_SYSTEM_WTMDSITEALTERNATEVERSION` version `0.1.6`, installed disabled.
  - `PKG_WTLLMS` version `0.1.6`, enabled.

## Parent Stack After 0.1.6
- Installed form XML: `E:\OSPanel\home\joomla.local\public\administrator\components\com_wtllms\forms\document.xml`.
- Installed XML parse: passed.
- Installed XML contains `parentclass="stack"` for:
  - `llms_txt`;
  - `llms_full_txt`;
  - `json_header`;
  - `json_sections`;
  - `json_footer`.
- `view=llmstxt`: page title `llms.txt - WebTolk Local Test - Панель управления`, field `jform[llms_txt]` count `1`, `.stack` wrapper count `1`.
- `view=llmsfull`: page title `llms-full.txt - WebTolk Local Test - Панель управления`, field `jform[llms_full_txt]` count `1`, `.stack` wrapper count `1`.
- `view=llmsjson`: page title `llms.json - WebTolk Local Test - Панель управления`, fields `jform[json_header]` count `1`, `jform[json_sections]` count `2`, `jform[json_footer]` count `1`, `.stack` wrapper count `3`.
- Frontend request checks after install:
  - `/llms.txt`: HTTP `200`, `text/plain; charset=utf-8`.
  - `/llms-full.txt`: HTTP `200`, `text/plain; charset=utf-8`.
  - `/llms.json`: HTTP `200`, `application/json`.
- Screenshot evidence was attempted twice, but Playwright screenshot capture timed out after font loading; DOM/runtime evidence is retained instead.

## Package Update 0.1.7
- URL: `http://joomla.local/administrator/index.php?option=com_installer&view=install`
- Method: browser installer upload tab `Загрузить и установить`, setting `#install_package` and submitting through `Joomla.submitbuttonpackage()`.
- Package: `E:\dev\md-site-alternate-version-joomla-plugin\.packages\package-final-fb3c392b\pkg_wtllms_0.1.7.zip`
- SHA256: `BAEF4CF448492C1E5BD672F2FF1E72986CDCAB1F44229A1A7BAF0C81BD86037B`
- Installed versions from Joomla CLI:
  - `COM_WTLLMS` version `0.1.7`, enabled.
  - `PLG_SYSTEM_WTMDSITEALTERNATEVERSION` version `0.1.7`, installed disabled.
  - `PKG_WTLLMS` version `0.1.7`, enabled.

## Toolbar, Menu, And Generation UI After 0.1.7
- `view=llmstxt`: Joomla main admin menu visible; `WT LLMs` menu visible; `Отменить` toolbar button not visible; RegularLabs `Очистить кэш` toolbar button not visible (`display: none`); `Last Generation Result` field count `0`; `Last Generated At` field count `1`.
- `view=llmsfull`: Joomla main admin menu visible; `WT LLMs` menu visible; `Отменить` toolbar button not visible; RegularLabs `Очистить кэш` toolbar button not visible (`display: none`); `Last Generation Result` field count `0`; `Last Generated At` field count `1`.
- `view=llmsjson`: Joomla main admin menu visible; `WT LLMs` menu visible; `Отменить` toolbar button not visible; RegularLabs `Очистить кэш` toolbar button not visible (`display: none`); `Last Generation Result` field count `0`; `Last Generated At` field count `1`.

## Package Update 0.1.8
- URL: `http://joomla.local/administrator/index.php?option=com_installer&view=install`
- Method: browser installer upload tab `Загрузить и установить`, setting `#install_package` and submitting through `Joomla.submitbuttonpackage()`.
- Package: `E:\dev\md-site-alternate-version-joomla-plugin\.packages\package-final-cdbbb7d8\pkg_wtllms_0.1.8.zip`
- SHA256: `973871838100A8629A5DF42196817803A0A62D0A39BEA8C8D25264D7D4C97037`
- Installed versions from Joomla CLI:
  - `COM_WTLLMS` version `0.1.8`, enabled.
  - `PLG_SYSTEM_WTMDSITEALTERNATEVERSION` version `0.1.8`, installed disabled.
  - `PKG_WTLLMS` version `0.1.8`, enabled.
- Installed code check:
  - `administrator/components/com_wtllms/forms/document.xml` contains `groupByFieldset="true"`, `section_meta`, and `link_target`.
  - `administrator/components/com_wtllms/src/View/DocumentEditView.php` contains the final `#toolbar-Очистить-кэш` / `RegularLabs.CacheCleaner` hiding selector.
- Joomla cache cleaned through CLI after update.

## llms.json Subform Fieldsets After 0.1.8
- `view=llmsjson` page title: `llms.json - WebTolk Local Test - Панель управления`.
- DOM found two `.subform-table-sublayout-section-byfieldsets` instances and two repeatable tables.
- Field counts:
  - section title: `1`;
  - section intent: `1`;
  - source type: `1`;
  - menu item: `1`;
  - custom URL: `1`;
  - title override: `1`.
- Visible fieldset labels: `Section`, `Links`, `Link Target`, `Link Title`.
- Toolbar/menu retained from `0.1.7`:
  - `Отменить` toolbar button not visible;
  - RegularLabs `Очистить кэш` toolbar button id `toolbar-Очистить-кэш` present but hidden;
  - Joomla admin menu and `WT LLMs` submenu visible;
  - `Last Generation Result` absent;
  - `Last Generated At` present.

## Browser And Frontend Verification 0.1.9 - 2026-06-22
- Login: Playwright logged into `http://joomla.local/administrator` as `codex`.
- `view=llmstxt`: page title `llms.txt - WebTolk Local Test - Панель управления`; toolbar present; `Generate Files` and `Просмотреть` visible; `jform[llms_txt]` present; DB/root-file drift message visible.
- `view=llmsfull`: page title `llms-full.txt - WebTolk Local Test - Панель управления`; toolbar present; `Generate Files` and `Просмотреть` visible; `jform[llms_full_txt]` present; DB/root-file drift message visible.
- `view=llmsjson`: page title `llms.json - WebTolk Local Test - Панель управления`; `jform[json_header]`, `jform[json_sections]`, `Generate Files`, and `Просмотреть` present.
- `view=profile`: `#jform_site` and `#jform_language` absent; profile placeholders match owner wording; `contacts_use_menu_item=1`, `contacts_menu_item=113`, manual URL field hidden; fallback placeholder present; Offices renders plain repeatable wrapper without table layout.
- `view=intents` and `view=pages`: both render `.main-card table.table` and the `Создать` toolbar button.
- Generation: DOM-click fallback on `Generate Files` returned success message for generated `llms.txt`, `llms-full.txt`, and `llms.json`.
- Frontend checks after generation:
  - `/llms.txt`: HTTP `200`, `text/plain; charset=utf-8`, content starts `# WT LLMs`.
  - `/llms-full.txt`: HTTP `200`, `text/plain; charset=utf-8`, content starts `# WT LLMs Full`.
  - `/llms.json`: HTTP `200`, `application/json`, `generated_at` is `2026-06-22`, `contacts.primary_url` is `http://joomla.local/joomshopping`.

## REST API Verification 0.1.9 - 2026-06-22
- Authentication: Basic Auth `codex:codexcodexcodex`; `plg_api-authentication_basic`, `plg_api-authentication_token`, and `plg_webservices_wtllms` are enabled.
- Unauthenticated probe: REST returned `500` with Joomla `tokenfailure Authentication failed` log entries, confirming auth enforcement.
- `GET /api/index.php/v1/wtllms/schema`: HTTP `200`, valid schema descriptor body, includes routes for profile, intents, pages, json, and schema.
- `GET /api/index.php/v1/wtllms/profile`: HTTP `200`, returns singleton profile row with `site=http://joomla.local`, `profile_name=WebTolk Local Test`, `contacts_use_menu_item=1`, `contacts_menu_item=113`.
- `GET /api/index.php/v1/wtllms/json`: HTTP `200`, returns generated JSON body with `generated_at=2026-06-22` and `contacts.primary_url=http://joomla.local/joomshopping`.
- `GET /api/index.php/v1/wtllms/intents` and `/pages`: HTTP `200`, initially returned empty arrays.
- Intent CRUD: created id `2`, patched title/priority/notes, read back updated data, deleted id `2`, and DB cleanup check found no `codex_api_20260622_intent` rows.
- Canonical page CRUD: created id `1`, patched title/priority/summary, read back updated data, deleted id `1`, and DB cleanup check found no `codex_api_20260622_page` rows.
- Profile write/restore: patched `fallback_behavior`, read back the temporary value, restored the previous empty value, and DB check confirmed it is empty again.
- Component log: `administrator/logs/com_wtllms.php` records browser generation plus REST intent/page/profile save/delete/update entries.
- Contract risk: WT LLMs REST bodies are valid JSON, but Basic Auth responses use `Content-Type: text/html; charset=UTF-8` instead of `application/json`.

## Edit Form Main-card Layout Correction 0.1.9 - 2026-06-22
- Owner finding: settings fieldsets looked visually wrong because edit-form `fieldset.options-form` blocks were wrapped inside `.main-card`.
- Corrected package: `E:\dev\md-site-alternate-version-joomla-plugin\.packages\package-final-3bc2d8e1\pkg_wtllms_0.1.9.zip`.
- SHA256: `AD3010CA9F8F8FDCADDFBD464BCAC74BADF7CA24CD5B2C32F708A2C4E8D86EBC`.
- Browser installer: package upload showed `Установка компонента успешно завершена.`; installed code and DOM checks below confirm the new payload is active.
- Installed code guard: source installed under `E:\OSPanel\home\joomla.local\public\administrator\components\com_wtllms\tmpl\profile\edit.php`, `intent\edit.php`, `page\edit.php`, and `_document_edit.php` contains `fieldset class="options-form"` and no `.main-card`.
- `view=profile`: `mainCards=0`, `fieldsets=4`, `fieldsetsInsideMainCard=0`.
- `view=llmsjson`: `mainCards=0`, `fieldsets=3`, `fieldsetsInsideMainCard=0`, JSON sections still render.
- `view=intents`: `mainCards=1`, `tableInMainCard=true`, `editFieldsetsInsideMainCard=0`.
- `view=pages`: `mainCards=1`, `tableInMainCard=true`, `editFieldsetsInsideMainCard=0`.
- Installed extension metadata remains `0.1.9` for `COM_WTLLMS`, `PLG_SYSTEM_WTMDSITEALTERNATEVERSION`, `PLG_WEBSERVICES_WTLLMS`, and `PKG_WTLLMS`.

## Link Source Switchers 0.1.10 - 2026-06-22
- Package: `E:\dev\md-site-alternate-version-joomla-plugin\.packages\package-final-4a1c94f7\pkg_wtllms_0.1.10.zip`.
- SHA256: `FF00D25042DCF7B05D100E783B535FE8B5CE84C73E2C0A7A253E9B173EDBD354`.
- Browser installer: package upload showed `Установка компонента успешно завершена.`; installed metadata confirms `COM_WTLLMS`, `PLG_SYSTEM_WTMDSITEALTERNATEVERSION`, `PLG_WEBSERVICES_WTLLMS`, and `PKG_WTLLMS` are version `0.1.10`.
- `view=profile`: `contacts_use_menu_item` switcher is present and checked to menu mode; menu item field is visible with value `113`; manual URL is a text field and hidden by Joomla `showon`.
- `view=page&layout=edit`: `Use Menu Item` switcher is present and checked to menu mode; `menu_item_id` is visible; manual `url` is a text field and hidden by Joomla `showon`.
- `view=llmsjson`: after adding one section and one nested link row, link target controls render `Use Menu Item`, `menu_item_id`, and hidden `custom_url`; no `source_type` field remains in the DOM.
- REST Basic Auth `codex:codexcodexcodex`: created one canonical page with manual relative URL `/codex-relative-20260622` and one with `menu_item_id=113`; patched profile contacts to manual relative `/codex-contacts-20260622`; browser generation wrote all three root files.
- Frontend `/llms.json` after test generation contained absolute URLs built by the extension: `http://joomla.local/codex-contacts-20260622`, `http://joomla.local/codex-relative-20260622`, and `http://joomla.local/joomshopping`.
- Cleanup: REST deleted test canonical pages, restored profile contacts to menu item `113`, regenerated root files, and final `/llms.json` has `contact=http://joomla.local/joomshopping` with no `codex_*` test pages.
- REST MIME note: extension REST bodies remain valid JSON, but response headers still show `Content-Type: text/html; charset=UTF-8`. This is recorded as an external API contract observation; editing Joomla core is outside the task scope.

## Language Constants And Plugininfo 0.1.11 - 2026-06-22
- Package: `E:\dev\md-site-alternate-version-joomla-plugin\.packages\package-final-030380a8\pkg_wtllms_0.1.11.zip`.
- SHA256: `69D85B5BBE4E9EBCF54DF47E67F43BE4ED9D416E117C3BCA72124126912F5F67`.
- Scope: language/config/static package cycle for component, package, system plugin, and webservices plugin.
- Browser installer: package upload through Joomla administrator `com_installer` completed with success message `Установка компонента успешно завершена.`.
- Installed versions from Joomla CLI:
  - `COM_WTLLMS` version `0.1.11`, enabled.
  - `PLG_SYSTEM_WTMDSITEALTERNATEVERSION` version `0.1.11`, installed disabled.
  - `PLG_WEBSERVICES_WTLLMS` version `0.1.11`, enabled.
  - `PKG_WTLLMS` version `0.1.11`, enabled.
- Installed manifest checks:
  - component, system plugin, and webservices plugin manifests show version `0.1.11`;
  - plugin manifests include `addfieldprefix` and `type="Plugininfo"`;
  - plugin manifests use visible metadata `AI Content Tools` / `Copyright (c) 2026. All rights reserved.`.
- System plugin form:
  - URL opened: `option=com_plugins&task=plugin.edit&extension_id=390`;
  - page title: `Плагины: Система - WT MD Site Alternate Version - WebTolk Local Test - Панель управления`;
  - Plugininfo rendered with one SVG and link `https://web-tolk.ru/`;
  - plugin parameter fields render after Plugininfo.
- Webservices plugin form:
  - URL opened: `option=com_plugins&task=plugin.edit&extension_id=391`;
  - page title: `Плагины: Веб-сервисы - WT LLMs - WebTolk Local Test - Панель управления`;
  - Plugininfo rendered with one SVG and link `https://web-tolk.ru/`;
  - no Joomla alert/error was present on the form.
- Static package evidence:
  - archive contains English and Russian language files for component, package, system plugin, and webservices plugin;
  - plugin manifests contain `addfieldprefix` and `type="Plugininfo"`;
  - extracted `PlugininfoField.php` files contain the global field template with WebTolk logo/link preserved as required;
  - manifest metadata is version `0.1.11` and visible WebTolk author/email/url metadata is absent outside the copied Plugininfo template.
- Screenshot note: Playwright screenshot capture timed out while waiting for fonts after the DOM checks; DOM/runtime evidence above is retained.

## View Info Blocks And Profile Wording 0.1.12 - 2026-06-22
- Package: `E:\dev\md-site-alternate-version-joomla-plugin\.packages\package-final-f66ddc5f\pkg_wtllms_0.1.12.zip`.
- SHA256: `BB8616A9423A54FFFF340521221F87CB5A44CE14682DD60E5804F6738A131288`.
- Browser installer: package upload through Joomla administrator completed with success message `Установка компонента успешно завершена.`.
- Installed versions from Joomla CLI:
  - `COM_WTLLMS` version `0.1.12`, enabled.
  - `PLG_SYSTEM_WTMDSITEALTERNATEVERSION` version `0.1.12`, installed disabled.
  - `PLG_WEBSERVICES_WTLLMS` version `0.1.12`, enabled.
  - `PKG_WTLLMS` version `0.1.12`, enabled.
- `view=llmstxt`: info block is immediately before `form#adminForm`; text explains `/llms.txt` and links to `https://llmstxt.org/`.
- `view=llmsfull`: info block is immediately before `form#adminForm`; text explains `/llms-full.txt` and links to `https://llmstxt.org/`.
- `view=llmsjson`: info block is immediately before `form#adminForm`; text explains component-owned `llms.json` and states there is no external official standard.
- `view=profile`: info block is immediately before `form#adminForm`; `Рекомендуемые источники фактов` label and `/prices`, `/contacts` examples are visible.
- `view=intents`: info block is immediately before `form#adminForm`; list `.main-card` remains inside the form.
- `view=pages`: info block is immediately before `form#adminForm`; list `.main-card` remains inside the form.
- `task=intent.add`: info block is immediately before `form#adminForm`.
- `task=page.add`: info block is immediately before `form#adminForm`.

## View Info Headings 0.1.13 - 2026-06-22
- Package: `E:\dev\md-site-alternate-version-joomla-plugin\.packages\package-final-687fd74a\pkg_wtllms_0.1.13.zip`.
- SHA256: `A5BAADB5237B5453D38A585315D5A97175ABFB5C367CA1CFB612736A2C43F054`.
- Browser installer: package upload through Joomla administrator completed with success message `Установка компонента успешно завершена.`.
- Installed versions from Joomla CLI:
  - `COM_WTLLMS` version `0.1.13`, enabled.
  - `PLG_SYSTEM_WTMDSITEALTERNATEVERSION` version `0.1.13`, installed disabled.
  - `PLG_WEBSERVICES_WTLLMS` version `0.1.13`, enabled.
  - `PKG_WTLLMS` version `0.1.13`, enabled.
- `view=llmstxt`: `.wtllms-view-info h2` is `llms.txt`; info block remains immediately before `form#adminForm`.
- `view=llmsfull`: `.wtllms-view-info h2` is `llms-full.txt`; info block remains immediately before `form#adminForm`.
- `view=llmsjson`: `.wtllms-view-info h2` is `llms.json`; info block remains immediately before `form#adminForm`.

## Page Intents Fancy Select 0.1.14 - 2026-06-22
- Package: `E:\dev\md-site-alternate-version-joomla-plugin\.packages\package-final-aea09906\pkg_wtllms_0.1.14.zip`.
- SHA256: `D2294B34FBADB6544AE0526D8704190D89D5747DAEF0F2AA06F9F64759D7F68C`.
- Browser installer: package upload through Joomla administrator completed with success message `Установка компонента успешно завершена.`; the installer also showed the known stale empty-file warning.
- Installed versions from Joomla CLI:
  - `COM_WTLLMS` version `0.1.14`, enabled.
  - `PLG_SYSTEM_WTMDSITEALTERNATEVERSION` version `0.1.14`, installed disabled.
  - `PLG_WEBSERVICES_WTLLMS` version `0.1.14`, enabled.
  - `PKG_WTLLMS` version `0.1.14`, enabled.
- Installed form XML contains `layout="joomla.form.field.list-fancy-select"` on `intent_ids`.
- `task=page.add`: `#jform_intent_ids` exists with name `jform[intent_ids][]`, `multiple=true`, closest wrapper `joomla-field-fancy-select`, and Choices markup present.
- Current stand data: `#__wtllms_intents` is empty, so the field shows no selectable intent labels. The field SQL keeps `id` as submitted value and `intent_key - title` as visible option text.

## REST Test Data Seed - 2026-06-22
- REST auth: Basic Auth `codex:codexcodexcodex`.
- Payload files: `.webtolk/tmp/rest-seed/profile.json`, `intent-compare.json`, `intent-contact.json`, `page-*-bound.json`, and `profile-raw-json.json`.
- REST `PATCH /api/index.php/v1/wtllms/profile`: passed; profile is `Demo AI Services`, contacts are manual `/contacts`, and raw JSON override is enabled for the demo JSON.
- REST `POST /api/index.php/v1/wtllms/intents`: passed; created:
  - id `3`, `compare_services`;
  - id `4`, `contact_office`.
- REST `POST /api/index.php/v1/wtllms/pages`: passed; created:
  - id `4`, `demo_services`, `intent_ids` `[3,4]`;
  - id `6`, `demo_prices`, `intent_ids` `[3]`;
  - id `5`, `demo_contacts`, `intent_ids` `[4]`.
- REST `GET /api/index.php/v1/wtllms/json`: passed; returns demo JSON with `canonical_pages`, `intents`, `preferred_sources`, and `fallback_behavior`.
- Component administrator generation: saved test Markdown in `llms.txt` form and ran `Generate Files`; success message reports generated `llms.txt`, `llms-full.txt`, and `llms.json`.
- Frontend checks:
  - `/llms.txt`: HTTP `200`, `text/plain; charset=utf-8`, length `507`, starts with `# Demo AI Services`.
  - `/llms.json`: HTTP `200`, `application/json`, length `4065`, contains `Demo AI Services`, `demo_services`, `compare_services`, and `contact_office`.
- Post-seed page form check: `#jform_intent_ids` remains wrapped by `joomla-field-fancy-select`; option values are `3` and `4`, while visible option text is `compare_services - Compare demo services` and `contact_office - Contact the central office`.
- Limitation recorded: WT LLMs REST API currently has no write endpoint for raw `llms.txt` and no REST generate endpoint for root-file writes. The final file write was therefore performed through the normal component administrator workflow.

## REST llms.txt Save Endpoint 0.1.15 - 2026-06-22

- Package: `E:\dev\md-site-alternate-version-joomla-plugin\.packages\package-final-425bd43e\pkg_wtllms_0.1.15.zip`.
- SHA256: `18C31E75B9DD924BF8BBA8D09768FA9ADDF0052C1CE7831082AB18CC599DFFE5`.
- Browser installer: package upload through Joomla administrator completed with success message `Установка компонента успешно завершена.`; the installer also showed the known stale empty-file warning after submit.
- Installed versions from Joomla CLI:
  - `COM_WTLLMS` version `0.1.15`, enabled.
  - `PLG_SYSTEM_WTMDSITEALTERNATEVERSION` version `0.1.15`, installed disabled.
  - `PLG_WEBSERVICES_WTLLMS` version `0.1.15`, enabled.
  - `PKG_WTLLMS` version `0.1.15`, enabled.
- Installed runtime code check: `api/components/com_wtllms/src/Controller/DocumentController.php` contains explicit `(int)` casts before `resolveDocumentId()`.
- REST Basic Auth `codex:codexcodexcodex`:
  - `GET /api/index.php/v1/wtllms/schema`: includes `rest_api.llms_txt` as `/api/index.php/v1/wtllms/llms.txt`.
  - `PATCH /api/index.php/v1/wtllms/llms.txt`: accepted JSON `content`, returned `success=true`, document `id=3`, and `bytes=160` for the endpoint test payload.
  - Cleanup PATCH restored the previously published demo `/llms.txt` content and returned `success=true`, document `id=3`, and `bytes=507`.
  - Final `GET /api/index.php/v1/wtllms/llms.txt`: returned document `id=3`, `modified=2026-06-22 13:51:20`, and the restored Markdown beginning `# Demo AI Services`.
- Frontend `/llms.txt` after cleanup still starts with `# Demo AI Services`.
- Scope note: this endpoint saves the database `llms_txt` content. Root `/llms.txt` file generation remains the existing separate component generation workflow.

## REST/Admin llms.txt Singleton Sync 0.1.18 - 2026-06-22

- Root cause:
  - `0.1.15` REST `llms.txt` endpoint wrote to the latest modified row (`id=3`), while the administrator singleton form is designed around document `id=1`.
  - After the first fix, the admin form still rendered empty because `DisplayController` defaulted file views to `id=0`; hidden `jform[id]=1` came from XML default, not from the loaded database row.
  - `DocumentModel::loadFormData()` also had stale user-state priority, which could mask database changes after external REST writes.
- Package: `E:\dev\md-site-alternate-version-joomla-plugin\.packages\package-final-61590339\pkg_wtllms_0.1.18.zip`.
- Canonical copy: `E:\dev\md-site-alternate-version-joomla-plugin\.packages\pkg_wtllms_0.1.18.zip`.
- SHA256: `8BF6B9EA2EA45E5CF9E9D766A4112C27F0A05BCB50CB463C29ADE549A6D6900A`.
- Browser installer: package upload through Joomla administrator completed with success message `Установка компонента успешно завершена.`.
- Installed versions from Joomla CLI:
  - `COM_WTLLMS` version `0.1.18`, enabled.
  - `PLG_SYSTEM_WTMDSITEALTERNATEVERSION` version `0.1.18`, installed disabled.
  - `PLG_WEBSERVICES_WTLLMS` version `0.1.18`, enabled.
  - `PKG_WTLLMS` version `0.1.18`, enabled.
- Runtime code checks:
  - REST `DocumentController` defaults to document `id=1`.
  - `DisplayController` defaults `document`, `llmstxt`, `llmsfull`, `llmsjson`, and `profile` to `id=1`.
  - `DocumentModel::loadFormData()` loads the database item directly.
- REST Basic Auth `codex:codexcodexcodex`:
  - `PATCH /api/index.php/v1/wtllms/llms.txt` without `id` returned `success=true`, `id=1`, `bytes=145`.
  - `GET /api/index.php/v1/wtllms/llms.txt` returned `id=1` and the marker `# REST singleton sync 0.1.17`.
- DB check:
  - `hds5i_wtllms_documents.id=1` length is `145`, preview starts `# REST singleton sync 0.1.17`.
- Browser admin form check:
  - URL: `http://joomla.local/administrator/index.php?option=com_wtllms&view=llmstxt`.
  - `jform[id]` is `1`.
  - `#jform_llms_txt` contains the REST marker `# REST singleton sync 0.1.17`.
  - Status alert reports database size `145` bytes and root file size `507` bytes.

## REST Generate Endpoints 0.1.20 - 2026-06-22

- Package: `E:\dev\md-site-alternate-version-joomla-plugin\.packages\package-final-2eba9e1d\pkg_wtllms_0.1.20.zip`.
- Canonical copy: `E:\dev\md-site-alternate-version-joomla-plugin\.packages\pkg_wtllms_0.1.20.zip`.
- SHA256: `A459C358D34FE6C3662F6DB49288AE56E59B584FED7DF796FC020A1EB4A892E4`.
- Browser installer: package upload through Joomla administrator completed with success message `Установка компонента успешно завершена.`; the installer also showed the known stale empty-file warning after submit.
- Installed versions from Joomla CLI:
  - `COM_WTLLMS` version `0.1.20`, enabled.
  - `PLG_SYSTEM_WTMDSITEALTERNATEVERSION` version `0.1.20`, installed disabled.
  - `PLG_WEBSERVICES_WTLLMS` version `0.1.20`, enabled.
  - `PKG_WTLLMS` version `0.1.20`, enabled.
- Installed runtime code checks:
  - REST `DocumentController` contains `generateJson`, `JsonBuilderService`, and `(int) $this->input->getInt('id')` casts before singleton resolution.
  - Webservices plugin contains `v1/wtllms/llms.txt/generate` and `v1/wtllms/llms.json/generate` routes.
- REST Basic Auth `codex:codexcodexcodex`:
  - `POST /api/index.php/v1/wtllms/llms.txt/generate` returned `success=true`, `id=1`, path `E:\OSPanel\home\joomla.local\public/llms.txt`, and `bytes=221`.
  - `POST /api/index.php/v1/wtllms/llms.json/generate` returned `success=true`, `id=1`, path `E:\OSPanel\home\joomla.local\public/llms.json`, and `bytes=4065`.
  - `GET /api/index.php/v1/wtllms/schema` includes `llms_txt_generate` and `llms_json_generate`.
- Frontend checks after REST generation:
  - `/llms.txt`: HTTP `200`, content starts `# REST owner check 2026-06-22`.
  - `/llms.json`: HTTP `200`, valid JSON; `json_decode` passed and `profile.name` is `Demo AI Services`.
- Scope note: no `llms-full.txt` REST generate endpoint was added or executed in this cycle.

## REST llms.json AI Agent Schema 0.1.21 - 2026-06-22

- Package: `E:\dev\md-site-alternate-version-joomla-plugin\.packages\package-final-a5dace7e\pkg_wtllms_0.1.21.zip`.
- Canonical copy: `E:\dev\md-site-alternate-version-joomla-plugin\.packages\pkg_wtllms_0.1.21.zip`.
- SHA256: `0BD921CC0B1BF8D65DA5FDCF669D66095BEC385BBE3BFB5ED10E980BD03CACEA`.
- Browser installer: package upload through Joomla administrator completed with success message `Установка компонента успешно завершена.`; the installer also showed the known stale empty-file warning after submit.
- Installed versions from Joomla CLI:
  - `COM_WTLLMS` version `0.1.21`, enabled.
  - `PLG_SYSTEM_WTMDSITEALTERNATEVERSION` version `0.1.21`, installed disabled.
  - `PLG_WEBSERVICES_WTLLMS` version `0.1.21`, enabled.
  - `PKG_WTLLMS` version `0.1.21`, enabled.
- Installed runtime code checks:
  - REST `JsonController` contains `schema()` and calls `SchemaDescriptorService::getLlmsJsonAgentSchema()`.
  - Webservices plugin contains `v1/wtllms/llms.json/schema`.
- REST Basic Auth `codex:codexcodexcodex`:
  - `GET /api/index.php/v1/wtllms/llms.json/schema` returned HTTP `200` and valid JSON.
  - The response contains `profile_fields`, `intent_fields`, `canonical_page_fields`, `workflow`, and `quality_rules_for_agents`.
  - `GET /api/index.php/v1/wtllms/schema` includes `llms_json_schema`.
- MIME note: response body is valid JSON, but Joomla still reports `Content-Type: text/html; charset=UTF-8`; this is the previously recorded REST MIME issue, not a new endpoint-specific regression.

## Public REST llms.json AI Agent Schema 0.1.22 - 2026-06-22

- Package: `E:\dev\md-site-alternate-version-joomla-plugin\.packages\package-final-34303f65\pkg_wtllms_0.1.22.zip`.
- Canonical copy: `E:\dev\md-site-alternate-version-joomla-plugin\.packages\pkg_wtllms_0.1.22.zip`.
- SHA256: `218094A3BCA25C302F7F3B806C92FBBDB73E948192010BAE40BC393B712CD60D`.
- Browser installer: package upload through Joomla administrator completed with success message `Установка компонента успешно завершена.`; the installer also showed the known stale empty-file warning after submit.
- Installed versions from Joomla CLI:
  - `COM_WTLLMS` version `0.1.22`, enabled.
  - `PLG_SYSTEM_WTMDSITEALTERNATEVERSION` version `0.1.22`, installed disabled.
  - `PLG_WEBSERVICES_WTLLMS` version `0.1.22`, enabled.
  - `PKG_WTLLMS` version `0.1.22`, enabled.
- Installed runtime code checks:
  - Webservices plugin contains `$publicDefaults = $defaults + ['public' => true]`.
  - `v1/wtllms/llms.json/schema` uses `$publicDefaults`.
- Public REST checks:
  - unauthenticated `GET /api/index.php/v1/wtllms/llms.json/schema` returned valid JSON;
  - the JSON contains `profile_fields`, `intent_fields`, `canonical_page_fields`, `workflow`, and `quality_rules_for_agents`;
  - unauthenticated `GET /api/index.php/v1/wtllms/schema` remains blocked with `{"error":true,"code":0,"message":""}`.

## Public URLs And Router Normalization 0.1.27 - 2026-06-23

- Package: `E:\dev\md-site-alternate-version-joomla-plugin\.packages\package-final-direct-0.1.27\pkg_wtllms_0.1.27.zip`.
- Canonical copy: `E:\dev\md-site-alternate-version-joomla-plugin\.packages\pkg_wtllms_0.1.27.zip`.
- SHA256: `2593DB397167AE68357748193CC847A4706D522D29C5FB30F7E012DDDBF580FE`.
- Browser installer: package upload through Joomla administrator completed with success message `Установка компонента успешно завершена.`.
- Installed versions from Joomla CLI:
  - `COM_WTLLMS` version `0.1.27`, enabled.
  - `PLG_SYSTEM_WTMDSITEALTERNATEVERSION` version `0.1.27`, installed disabled.
  - `PLG_WEBSERVICES_WTLLMS` version `0.1.27`, enabled.
  - `PKG_WTLLMS` version `0.1.27`, enabled.
- Administrator generation check:
  - opened `view=llmsjson&layout=edit&id=1`;
  - clicked `Сгенерировать файлы`;
  - success alert now shows public URLs `http://joomla.local/llms.txt`, `http://joomla.local/llms-full.txt`, and `http://joomla.local/llms.json`.
- Public file checks:
  - frontend `GET /llms.json` returned valid JSON;
  - `ai_files.llms_txt`, `ai_files.llms_full_txt`, and `ai_files.llms_json` are public `http://joomla.local/...` URLs.
- REST checks with Basic Auth `codex:codexcodexcodex`:
  - `GET /api/index.php/v1/wtllms/document` returns the document singleton without `last_generation_result`;
  - `POST /api/index.php/v1/wtllms/document/generate` returns public URLs under `data.paths` and no `last_generation_result`.
- Canonical page router smoke:
  - temporary page `id=5` was created with `use_menu_item=1`, `menu_item_id=118`, and a minimal hidden manual URL to satisfy current form validation;
  - regenerated `llms.json` contains `canonical_pages[0].url = "http://joomla.local/ru/materialy"`, confirming Joomla site router URL generation from administrator context.
- Cleanup:
  - temporary page `id=5` was deleted through REST;
  - a final sequential regenerate plus `GET /llms.json` confirmed the baseline document again contains no `canonical_pages`.

## llms-full Stub View 0.1.27 Rebuild - 2026-06-23

- Package: `E:\dev\md-site-alternate-version-joomla-plugin\.packages\package-final-direct-0.1.27-llmsfull-stub\pkg_wtllms_0.1.27.zip`.
- Canonical copy: `E:\dev\md-site-alternate-version-joomla-plugin\.packages\pkg_wtllms_0.1.27.zip`.
- SHA256: `78F6FEA85CC1EF3261DE1F22A17266FCCEE7BBE76C3274AFC7499D893A21B05D`.
- Browser installer: package upload through Joomla administrator completed with success message `Установка компонента успешно завершена.`.
- Installed versions from Joomla CLI:
  - `COM_WTLLMS` version `0.1.27`, enabled.
  - `PLG_SYSTEM_WTMDSITEALTERNATEVERSION` version `0.1.27`, installed disabled.
  - `PLG_WEBSERVICES_WTLLMS` version `0.1.27`, enabled.
  - `PKG_WTLLMS` version `0.1.27`, enabled.
- Administrator `view=llmsfull` check:
  - page title is `llms-full.txt`;
  - placeholder title `llms-full.txt временно работает как заглушка` is visible;
  - placeholder description about disabled manual editing/generation is visible;
  - toolbar still contains `Просмотреть`;
  - `Сгенерировать файлы` is absent.

## Import submenu order follow-up - 2026-06-28

- Scope: post-fix verification after removing extra installer-script ordering actions for the `llms.json` submenu.
- Source checks:
  - `com_wtllms/wtllms.xml` defines submenu order as `Intents`, `Pages`, `Import`;
  - `com_wtllms/script.php` still nests the three submenu items under `COM_WTLLMS_MENU_LLMS_JSON`, but no longer writes any `ordering` values.
- Tooling note:
  - PhpStorm MCP text search timed out again during this follow-up;
  - confirmation was completed through Serena pattern search plus targeted shell reads.
- Result: the requested final state is preserved. Menu order comes from the manifest/package, while the installer script only reparents items under the `llms.json` node.

## Main dashboard view follow-up - 2026-06-28

- Package: `E:\dev\md-site-alternate-version-joomla-plugin\.packages\pkg_wtllms_0.1.27.zip`.
- SHA256: `4C0A77B0F74662F0316316A3E2FEE47D4E426544A71ADBF64C9FA54CAF6FA100`.
- Browser-first attempt:
  - Playwright successfully reached `http://joomla.local/administrator/index.php?option=com_installer&view=install`;
  - the available session was not authenticated anymore when checking `view=main`;
  - the exposed Playwright toolset in this session did not provide text input or file-upload actions, so authenticated dashboard DOM verification and browser installer upload could not be completed directly.
- Runtime fallback verification:
  - Joomla CLI installed `.packages/pkg_wtllms_0.1.27.zip` successfully;
  - installed metadata shows `COM_WTLLMS`, `PKG_WTLLMS`, `PLG_SYSTEM_WTMDSITEALTERNATEVERSION`, and `PLG_WEBSERVICES_WTLLMS` at `0.1.27`;
  - installed component files now include `src/Controller/MainController.php`, `src/View/Main/HtmlView.php`, and `tmpl/main/default.php`;
  - installed manifest `administrator/components/com_wtllms/wtllms.xml` lists `COM_WTLLMS_MENU_MAIN` before `COM_WTLLMS_MENU_LLMS_JSON_PROFILE`;
  - `#__menu` nested-set order for the administrator component is `Main`, `Profile`, `llms.txt`, `llms-full.txt`, `llms.json`, with nested `Intents`, `Pages`, `Import`;
  - live root files used by dashboard metadata are present on `joomla.local`: `llms.txt` size `491` bytes and `llms.json` size `478` bytes, both last written at `2026-06-23 16:39:13`.

## Main dashboard layout refinement follow-up - 2026-06-28

- Package: `E:\dev\md-site-alternate-version-joomla-plugin\.packages\pkg_wtllms_0.1.27.zip`.
- SHA256: `37AC238FDE33C1E6EBE7AB3D29A6E1681C2B4724418AA4F1B9FF39DF245D938C`.
- Runtime fallback verification:
  - Joomla CLI reinstalled the refined package successfully;
  - installed template `administrator/components/com_wtllms/tmpl/main/default.php` now contains the second-row `col-12 col-md` layout;
  - installed view style `administrator/components/com_wtllms/src/View/Main/HtmlView.php` now contains `border-radius: 0` and a row-style top generate card;
  - installed dashboard logic now contains `COM_WTLLMS_MAIN_LLMS_FULL_FUTURE`, proving the `llms-full.txt` card is intentionally informational and not linked.

## Main dashboard button styling follow-up - 2026-06-28

- Package: `E:\dev\md-site-alternate-version-joomla-plugin\.packages\pkg_wtllms_0.1.27.zip`.
- SHA256: `7F71821CBD005C9386E90DD9A657F2392A29AFD0FB9F48F96EAEB019A5F183CC`.
- Runtime fallback verification:
  - Joomla CLI reinstalled the package successfully;
  - installed template `administrator/components/com_wtllms/tmpl/main/default.php` now contains `btn-success` on the top generate action;
  - installed view style `administrator/components/com_wtllms/src/View/Main/HtmlView.php` now disables custom hover transform and shadow for the generate action.

## Main dashboard custom CSS removal follow-up - 2026-06-28

- Package: `E:\dev\md-site-alternate-version-joomla-plugin\.packages\pkg_wtllms_0.1.27.zip`.
- SHA256: `45EE940D684242728F23E98D2CFF5396ACCA8381E943077A659B46E95813C196`.
- Runtime fallback verification:
  - Joomla CLI reinstalled the package successfully;
  - installed view `administrator/components/com_wtllms/src/View/Main/HtmlView.php` no longer contains `addInlineStyle` or `getDashboardStyles`;
  - installed template `administrator/components/com_wtllms/tmpl/main/default.php` no longer contains `wtllms-dashboard` custom classes;
  - the installed dashboard template now uses Joomla/Bootstrap utility classes only, including `container-fluid`, `row`, `col-12 col-md`, `card`, `rounded-0`, and `btn-success`.
- Tooling note:
  - PhpStorm MCP timed out twice during this follow-up, once on project glob lookup and once on targeted `.webtolk` text search;
  - flow artifact synchronization and stand verification were completed through Serena plus targeted shell fallback.

## Main dashboard placeholder opacity follow-up - 2026-06-28

- Package: `E:\dev\md-site-alternate-version-joomla-plugin\.packages\pkg_wtllms_0.1.27.zip`.
- SHA256: `A349254363710F8C6AAF93874B9EDCA04942E814A1B7E31D5DA8447982522F7B`.
- Runtime fallback verification:
  - Joomla CLI reinstalled the package successfully;
  - source and packaged `com_wtllms/admin/tmpl/main/default.php` contain conditional `opacity-50` on the non-clickable placeholder card;
  - installed `administrator/components/com_wtllms/tmpl/main/default.php` no longer contains `bg-light` on that card and now uses the same base card surface as the other tiles.

## Main dashboard btn-success text follow-up - 2026-06-28

- Package: `E:\dev\md-site-alternate-version-joomla-plugin\.packages\pkg_wtllms_0.1.27.zip`.
- SHA256: `162322B0B2423C6962DC19E1ED2605A3386B0CBF0AADAA3C0A66E19F8DA77FB8`.
- Runtime fallback verification:
  - Joomla CLI reinstalled the package successfully;
  - source and packaged `com_wtllms/admin/tmpl/main/default.php` no longer contain the top-button inner `h4 mb-0`, `.small`, or `gap-1` text styling;
  - installed `administrator/components/com_wtllms/tmpl/main/default.php` now uses plain `span` plus `<small>` inside the `btn-success` button.

## Toolbar generate cleanup follow-up - 2026-06-28

- Package: `E:\dev\md-site-alternate-version-joomla-plugin\.packages\pkg_wtllms_0.1.27.zip`.
- SHA256: `0FE9CF1F64CD4A1B23FA78BA83DF613BBE7A46A9848F767EF035FF119DC3717D`.
- Runtime fallback verification:
  - Joomla CLI reinstalled the package successfully;
  - source, packaged, and installed `DocumentEditView.php` no longer contain `document.generate` or `allowGenerate`;
  - source and installed `tmpl/main/default.php` still contain `task=main.generate`, proving the action remains only in `view=main`.

## Remote demo-j5 REST Fill And AI File Verification - 2026-07-01

- Stand: `https://demo-j5.web-tolk.ru/`.
- Browser path:
  - opened `/administrator/`;
  - authenticated with standard Codex Joomla credentials;
  - opened `administrator/index.php?option=com_wtllms&view=main`;
  - clicked `Сгенерировать файлы llms.txt и llms.json`;
  - Joomla success alert reported generated `llms.txt`, `llms-full.txt`, and `llms.json`.
- REST setup:
  - initial WT LLMs REST probes returned `404`;
  - core Joomla plugins API showed `Web Services - WT LLMs` id `809` disabled;
  - `PATCH /api/index.php/v1/plugins/809` enabled it;
  - WT LLMs schema/profile/document/import/intents/pages routes then returned HTTP `200`.
- Data fill:
  - profile/document/import singletons patched through REST;
  - 9 intents created;
  - 23 canonical pages created;
  - all writes used `Accept: application/vnd.api+json`.
- Public verification:
  - `/llms.txt` returned HTTP `200`, `text/plain; charset=UTF-8`, `4514` UTF-8 bytes, and includes `JoomShopping`, `WT Yandex`, and `Cities`;
  - `/llms-full.txt` returned HTTP `200`, `text/plain; charset=UTF-8`, `749` UTF-8 bytes, and is still the current technical stub;
  - `/llms.json` returned HTTP `200`, `application/json`, `18991` UTF-8 bytes, parsed as JSON, and contains 9 intents plus 23 canonical pages;
  - sample canonical URLs for Home, Articles, Cities, JoomShopping, Contacts, Many markers, and Search returned HTTP `200`.

## 2026-07-06 - demo-j5 browser-only runtime proof after deployment attempts

- Browser-only live checks were completed from Playwright MCP on the current public product page and through authenticated administrator fetches from the same browser session.
- Public HTML proof on `test-product-1`:
  - main product content is rendered inside `form.mb-4.row.g-0.jshop`;
  - HTML contains price `50 ₽`, size selector, `В корзину`, `Характеристики`, and description text.
- Public Markdown proof on `test-product-1.md`:
  - HTTP `200`, `Content-Type: text/markdown; charset=utf-8`;
  - Markdown still lacks price, cart CTA, size block, and characteristics;
  - breadcrumbs and JSON-LD are still present.
- Authenticated administrator proof:
  - plugin edit page `extension_id=808` opens successfully through browser-session `fetch`;
  - live plugin params still include raw `form` in `strip_selectors`;
  - the live plugin form does not contain the new `preserve_selectors` field;
  - the live plugin form does not contain the new strip-selector warning text added in the local source.
- Browser-only deploy attempts:
  - direct browser-side fetch upload from `https://demo-j5...` to localhost helper failed because the secure page could not fetch `http://127.0.0.1:8765/...`;
  - local helper page with top-level installer form submit navigated to a browser timeout/error page and did not change the installed plugin payload.
- Conclusion:
  - `demo-j5` is still on the old installed plugin payload;
  - the public Markdown mismatch observed now is expected for the old live code and settings;
  - browser-only installation was not achieved with the currently exposed MCP browser primitives.

## 2026-07-06 - demo-j5 plugin settings corrected after beta3 install

- Stand: `https://demo-j5.web-tolk.ru/`.
- Plugin page: `extension_id=808`.
- Confirmed installed payload: the live plugin form contains the new `preserve_selectors` field from `1.0.0-beta3`.
- Applied live settings:
  - `strip_selectors = nav, .nav, .navigation, .breadcrumb, .breadcrumbs, .pagination, .pager, .moduletable, .module, .sidebar, aside`
  - `preserve_selectors = form.jshop`
- Save result: browser-session `plugin.apply` POST returned a success state and a fresh reload of the plugin form showed the saved values above.
- Public runtime result after save:
  - `test-product-1.md` returns HTTP `200` `text/markdown; charset=utf-8`;
  - Markdown now contains price `50 ₽`, `В корзину`, size/options, characteristics, and description;
  - breadcrumbs and JSON-LD remain present.
- Conclusion: the main `demo-j5` product-page regression is fixed by the new beta3 payload plus the corrected plugin settings.

## 2026-07-09 Public Release Documentation Screenshots
- Stand: `http://joomla.local/administrator/`.
- Languages captured: `ru-RU` and `en-GB`.
- Viewport: `1920x1080` (`16:9`).
- Live routes captured:
  - `index.php?option=com_wtllms&view=main`
  - `index.php?option=com_wtllms&view=profile`
  - `index.php?option=com_wtllms&view=pages`
  - `index.php?option=com_plugins&view=plugin&layout=edit&extension_id=396`
- Runtime capture metadata summary:
  - `view=main` titles rendered as `WT LLMs: дашборд` / `WT LLMs Dashboard`.
  - `view=profile` titles rendered as RU/EN profile screens; scroll heights were `1234` and `1228`, so top/bottom pairs were captured.
  - `view=pages` titles rendered as RU/EN canonical pages screens; scroll height was `1228`, so top/bottom pairs were captured.
  - plugin edit title rendered as `Плагины: Веб-сервисы - WT LLMs` / `Plugins: Web Services - WT LLMs`; scroll height was exactly `1080`, so one screenshot per language was sufficient.
- Saved screenshot index: `.webtolk/artifacts/assurance/screenshots/2026-07-09-public-release/README.md`.
- Capture metadata: `.webtolk/tmp/doc-screenshot-capture-summary.json`.
- Tooling note: Playwright MCP navigation/login/DOM probing worked, but `browser_take_screenshot` and `page.screenshot()` hung repeatedly. Final PNG capture used a local Node helper with Chrome DevTools Protocol against the same live Joomla stand.

## 2026-07-09 Public Release SW JProjects Publication
- Stand: `https://web-tolk.ru/administrator/`.
- Authentication: administrator session created with the owner-provided account `webtolkai`.
- Project publication proof:
  - created SW JProjects project `id=118`;
  - project state kept unpublished;
  - category `Компоненты`, extra category `Расширения для Joomla 4 - Joomla 6`, download type `free`;
  - bilingual RU/EN titles, intro text, detailed descriptions, project meta tags, versions-page meta tags, and documentation-page meta tags were filled from an SEO standpoint;
  - project URLs saved for GitHub, documentation, support, and demo;
  - relation row saved for `llmstxt.org`.
- Screenshot publication proof:
  - uploaded RU/EN metadata, versions, and documentation screenshots from `.webtolk/artifacts/assurance/screenshots/2026-07-09-public-release/`;
  - saved preview images now resolve under `/images/swjprojects/projects/118/{lang}/meta*.png`.
- Version publication proof:
  - created SW JProjects version `id=586` and uploaded `.packages/pkg_wtllms_1.0.0.zip`;
  - corrected the saved major/minor/patch widget values to `1/0/0` after the first save persisted `0/0/0`;
  - saved bilingual version metadata plus RU/EN changelog rows.
- Published feed proof:
  - update server URL `https://web-tolk.ru/component/swjprojects/jupdate?element=wtllms&debug=1` returns HTTP `200 application/xml` and includes `<version>1.0.0</version>` plus `version_id=586` in the download URL;
  - changelog URL `https://web-tolk.ru/jchangelog?element=wtllms&debug=1` returns HTTP `200 application/xml` and includes `pkg_wtllms` `1.0.0`;
  - non-debug public URLs still returned `404` on `2026-07-09`, so the working `debug=1` URLs were carried into the package manifest.

## 2026-07-10T19:55:51+04:00 - browser verification report addendum
- Browser MCP used for Joomla administrator installer upload, update, Manage uninstall, final reinstall, admin CRUD form POSTs, REST API fetches, main generation, and Markdown alternate verification.
- Install/update/uninstall UI messages were observed in administrator pages: `Установка компонента успешно завершена`, `Спасибо за обновление расширения WT LLMs`, and `Удаление пакета PKG_WTLLMS успешно завершено`.
- REST browser fetch evidence used Joomla API `Accept: application/vnd.api+json`; `Accept: application/json` was observed to trigger Joomla API 406 on this stand.
- Markdown browser evidence: normal `/` head links include `text/markdown`, `/llms.txt`, and `/llms.json`; advertised `http://joomla.local/ru.md` returns `text/markdown` with frontmatter.
- The Markdown system plugin was enabled only for verification through `com_plugins` and restored to disabled through the same admin controller.

## 2026-07-11T18:58:00+04:00 - Dashboard AI-agent prompt

Browser verification on http://joomla.local/administrator/index.php?option=com_wtllms&view=main passed after installing .packages/pkg_wtllms_1.0.0.zip SHA256 0FDF3A757C20A05800701A07EAFB4B0A7CDACC3FC5B90761A26673D477E305AB. DOM evidence: details present, summary Промпт для настройки сайта ИИ-агентом, hint includes {{OWNER_INSTRUCTIONS}}, two copy buttons, prompt length 16531, site/schema/file URLs replaced with http://joomla.local/, raw site/schema placeholders absent, script loaded from /media/com_wtllms/js/admin-dashboard-prompt.js, copy label changed from Скопировать to Скопировано.

## 2026-07-11T21:40:28+04:00 - Dashboard AI Prompt Details Overflow
Browser verification was not rerun in this microtask because the user requested a source UI adjustment only. Source-level evidence confirms the scroll container is now details, not pre; live browser verification requires reinstalling or syncing the changed package to joomla.local.
