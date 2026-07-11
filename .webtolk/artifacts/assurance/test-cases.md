# Test Cases

## 2026-07-11T10:03:52+04:00 - Joomla 6 PHPDoc and controllers

| Check | Result | Evidence |
|---|---|---|
| Missing DocBlocks | Passed | 372 inserted; repeat AST and PHPCS missing-comment checks return 0. |
| PHP syntax | Passed | 57/57 active PHP files lint clean. |
| IDE inspections | Passed | 49 payload class/provider files checked; corrected sole `setError()` mismatch. |
| Package content | Passed | ZIP contains documented `IntentController.php`; package size increased consistently with PHPDoc payload. |
| Admin Intent task | Passed | `intent.add` resolves to edit form with standard save/cancel toolbar. |
| Admin Page task | Passed | `page.add` resolves to edit form with standard save/cancel toolbar. |
| Admin list tasks | Passed | Intent/Page lists expose standard batch CRUD toolbars. |
| REST Intent CRUD | Passed | 201/200/200/200, then 404 after delete. |
| REST Page CRUD | Passed | 201/200/200/200, then 404 after delete. |
| Cleanup | Passed | Temporary IDs 10 and 33 removed; final counts 9 intents and 32 pages. |

## 2026-07-11T09:44:46+04:00 - llms.txt administrator menu

| Check | Result | Evidence |
|---|---|---|
| Root cause | Passed | llms.txt alone forced `hidemainmenu=true`; Profile did not. |
| Static checks | Passed | PhpStorm inspection/build and PHP lint passed; llms.txt no longer contains `hidemainmenu`. |
| Package update | Passed | Joomla administrator reported successful update. |
| llms.txt menu | Passed | Main-menu navigation exists, is visible, and contains Components. |
| Profile parity | Passed | The same main-menu checks return identical positive results on Profile. |

## 2026-07-11T09:42:15+04:00 - public llms.txt guidance

| Check | Result | Evidence |
|---|---|---|
| Source schema guidance | Passed | Explicit H1/blockquote prohibition and `##` start requirement are present in `SchemaDescriptorService`. |
| PHP/IDE checks | Passed | PHP lint, PhpStorm inspection, and targeted build passed. |
| Package update | Passed | Joomla administrator reports successful component installation/update. |
| Public endpoint | Passed | `/api/index.php/v1/wtllms/llmsjson/schema` returns the exact new guidance. |

## 2026-07-11T09:31:53+04:00 - demo-j5 corrected generation and populated output

| Check | Result | Evidence |
|---|---|---|
| Corrected package | Passed | `pkg_wtllms_1.0.0.zip`, 109266 bytes, SHA256 `29C374AA7FAF5B99EB82EBA88E5C70999101ED90E4EB0F9E0FFC3867D67196D2`. |
| llms.txt toolbar | Passed | Save/Save & Close/Versions/Cache present; Generate absent. |
| llms.json toolbar | Passed | Generate absent. |
| Generation message | Passed | Both absolute public URLs rendered instead of literal placeholders. |
| Dashboard metadata | Passed | Date, 3.2 KB / 22 KB sizes, ready state, and previews shown. |
| Public schema parity | Passed | Profile 20/20, llmstxt 1/1, Import 2/2, Intents 7/7, Pages 11/11. |
| REST content fill | Passed | 3 singleton PATCH requests, 9 Intent POSTs, and 32 Page POSTs succeeded. |
| Public generation | Passed | llms.txt and valid llms.json HTTP 200; JSON contains 9 intents and 32 pages. |
| Canonical URL check | Passed | 32/32 HTTP 200; no duplicates, wrong hosts, or broken intent references. |

## 2026-07-11T09:05:05+04:00 - demo-j5 full package and CRUD cycle

| Check | Result | Evidence |
|---|---|---|
| Package identity | Passed | `.packages/pkg_wtllms_1.0.0.zip`, SHA256 `1885C0540919227632F64308F074ADE6F3DAB0804A5BB90C8293E5E751929E96`. |
| Remove prior beta4 | Passed | Package row removed through Joomla Extension Manager. |
| Clean install 1.0.0 | Passed | Joomla installer success; component/package/plugins version `1.0.0`. |
| Same-ZIP update | Passed | Update postflight rendered and installer completed successfully. |
| Admin Profile/llms.txt/Import | Passed | Save, read-back, and update success messages verified. |
| Admin Intent CRUD | Passed | Created/updated `id=1`; list read passed; delete reported one row. |
| Admin Page CRUD | Passed | Created/updated `id=1` with Intent relation; delete reported one row. |
| REST singleton CRUD | Passed | GET/PATCH Profile, llmstxt, Import returned 200 and persisted markers. |
| REST Intent CRUD | Passed | POST 201; GET/PATCH/DELETE 200; GET after delete 404. |
| REST Page CRUD | Passed | POST 201; GET/PATCH/DELETE 200; GET after delete 404. |
| REST auth | Passed | Unauthenticated protected Profile returned 401. |
| Public schema | Passed | Unauthenticated `/llmsjson/schema` returned 200. |
| Removed routes | Passed | `/llms.json/schema` and `/schema` returned 404. |
| Content negotiation | Passed with platform note | `application/vnd.api+json` passed; `application/json` returned expected stand-specific 406. |
| Invalid body validation | Passed | Malformed/non-object payloads and page without manual URL returned 400. |
| Admin generation | Passed with UI findings | Public files were written; success text retained `%s` and dashboard cards falsely reported missing. |
| Public llms.txt | Passed | 200 `text/plain`; populated-phase REST markers present. |
| Public llms.json | Passed | 200 valid JSON; Admin and REST Intents/Pages plus absolute URLs verified. |
| Markdown query trigger | Passed | `/?markdown=1` returned 200 `text/markdown`. |
| Markdown Accept trigger | Passed | 200 and byte-identical to query-trigger response. |
| Markdown discovery/body | Passed | Head links present while enabled; no visible `.wt-llms-page-links`; link removed after disable. |
| Populated uninstall | Passed with residual | Extension/API removed; three generated root files remained public. |
| Final reinstall | Passed | WT LLMs `1.0.0` installed; webservices/admin-menu enabled; Markdown plugin disabled. |
| Final data cleanup | Passed | Intent/Page lists empty; singleton defaults restored by reinstall; regenerated public files contain no QA markers. |

## 2026-07-09T13:17:22+04:00 - stable 1.0.0 release packaging

| Check | Result | Evidence |
|---|---|---|
| Version alignment | Passed | `pkg_wtllms.xml`, `com_wtllms/wtllms.xml`, both plugin manifests, and `.webtolk/build/*.json` declare `1.0.0`. |
| Phing package build | Passed | `php E:\.agents\tools\phing-packager\phing-latest.phar -f phing.xml "3. Package release"` created `.packages/pkg_wtllms_1.0.0.zip`. |
| Package hash | Passed | SHA256 `6355AA9962134B780FB6E2E6F3ADA3767609E39F52EE3AEE9A6B9F8992057AD9`. |
| Package size | Passed | `106605` bytes; last write `2026-07-09 13:17:22 +04:00`. |
| Archive forbidden-entry guard | Passed | ZIP contains `91` entries and zero forbidden `.webtolk`, `.packages`, IDE, VCS, root scratch, or helper-file entries. |
| Archive manifest versions | Passed | `pkg_wtllms.xml`, `com_wtllms/wtllms.xml`, `plg_system_wtmdsitealternateversion/wtmdsitealternateversion.xml`, and `plg_webservices_wtllms/wtllms.xml` inside the ZIP all declare `1.0.0`. |
| PHP syntax: shared helper | Passed | `php -l com_wtllms/admin/src/Service/BuilderSupportService.php` returned no syntax errors. |
| PHP syntax: JSON builder | Passed | `php -l com_wtllms/admin/src/Service/JsonBuilderService.php` returned no syntax errors. |
| PHP syntax: TXT builder | Passed | `php -l com_wtllms/admin/src/Service/TxtBuilderService.php` returned no syntax errors. |
| PHP syntax: Markdown system plugin | Passed | `php -l plg_system_wtmdsitealternateversion/src/Extension/WtMdSiteAlternateVersion.php` returned no syntax errors. |
| Diff whitespace check | Passed | `git diff --check` passed after EOF normalization. |

Not executed:
- Joomla install/update;
- browser or HTTP runtime verification.


## 2026-07-07T17:31:45+04:00 - demo-j5 beta4 external 10-page HTML vs Markdown check

| Check | Result | Evidence |
|---|---|---|
| Home page parity | Failed | `.webtolk/tmp/demo-j5-home-html.md` vs `.webtolk/tmp/demo-j5-home-md.md`: Markdown misses visible homepage CTA/slider/product-widget content. |
| Articles list parity | Passed | `.webtolk/tmp/demo-j5-articles-html.md` vs `.webtolk/tmp/demo-j5-articles-md.md`. |
| Article 1 parity | Passed | `.webtolk/tmp/demo-j5-article1-html.md` vs `.webtolk/tmp/demo-j5-article1-md.md`. |
| Article 2 parity | Passed with minor loss | `.webtolk/tmp/demo-j5-article2-html.md` vs `.webtolk/tmp/demo-j5-article2-md.md`: main article body remains present. |
| JoomShopping category-root parity | Failed | `.webtolk/tmp/demo-j5-catalog-html.md` vs `.webtolk/tmp/demo-j5-catalog-md.md`: Markdown drops the visible product-card listing and prices. |
| JoomShopping product 1 parity | Passed | `.webtolk/tmp/demo-j5-product1-html.md` and `.webtolk/tmp/demo-j5-product1-md.md` both contain product title, price, options, characteristics, and description. |
| JoomShopping product 5 parity | Passed | `.webtolk/tmp/demo-j5-product5-html.md` and `.webtolk/tmp/demo-j5-product5-md.md` both contain product title, price, options, and description. |
| Contacts parity | Passed | `.webtolk/tmp/demo-j5-contacts-html.md` vs `.webtolk/tmp/demo-j5-contacts-md.md`: business/contact content remains present. |
| WT Yandex map page parity: few markers | Passed | `.webtolk/tmp/demo-j5-few-markers-html.md` vs `.webtolk/tmp/demo-j5-few-markers-md.md`. |
| WT Yandex map page parity: many markers | Passed | `.webtolk/tmp/demo-j5-many-markers-html.md` vs `.webtolk/tmp/demo-j5-many-markers-md.md`. |
| External verification transport | Passed with shell fallback blocked | Public stand pages were reachable in Playwright; non-browser HTTPS probes from this environment reported TLS/certificate failures, so browser snapshots were used as the main evidence source. |

## 2026-07-07T15:38:16+04:00 - beta4 release packaging

| Check | Result | Evidence |
|---|---|---|
| Version alignment | Passed | `pkg_wtllms.xml`, `com_wtllms/wtllms.xml`, both plugin manifests, and `.webtolk/build/*.json` declare `1.0.0-beta4`. |
| Phing package build | Passed | `php E:\.agents\tools\phing-packager\phing-latest.phar -f phing.xml "3. Package release"` created `.packages/pkg_wtllms_1.0.0-beta4.zip`. |
| Package hash | Passed | SHA256 `B4BF089BF9B2FBA40034FE8F931CA0FA61984BB390F7C43684D512AE2E01A48D`. |
| Package size | Passed | `106620` bytes; last write `2026-07-07 15:38:16 +04:00`. |
| Archive scratch-file guard | Passed | ZIP listing has no `demo-j5-*.png`, `tmp-*.md`, or `__tmp_*.py` entries after the exclude fix. |
| Archive entry count | Passed | Final ZIP contains `91` entries. |
| PHP syntax: shared helper | Passed | `php -l com_wtllms/admin/src/Service/BuilderSupportService.php` returned no syntax errors. |
| PHP syntax: JSON builder | Passed | `php -l com_wtllms/admin/src/Service/JsonBuilderService.php` returned no syntax errors. |
| PHP syntax: TXT builder | Passed | `php -l com_wtllms/admin/src/Service/TxtBuilderService.php` returned no syntax errors. |
| PHP syntax: Markdown system plugin | Passed | `php -l plg_system_wtmdsitealternateversion/src/Extension/WtMdSiteAlternateVersion.php` returned no syntax errors. |
| Manifest XML parse | Passed | Package, component, system plugin, and webservices plugin manifests parsed successfully. |
| Diff whitespace check | Passed | `git diff --check` returned no whitespace errors; Git printed only standard LF-to-CRLF warnings. |

Not executed:
- Joomla install/update;
- browser or HTTP runtime verification.


## 2026-07-07T15:05:00+04:00 - Builder-service duplication cleanup

| Check | Result | Evidence |
|---|---|---|
| PHP syntax: shared helper | Passed | `php -l com_wtllms/admin/src/Service/BuilderSupportService.php` returned no syntax errors. |
| PHP syntax: JSON builder | Passed | `php -l com_wtllms/admin/src/Service/JsonBuilderService.php` returned no syntax errors. |
| PHP syntax: TXT builder | Passed | `php -l com_wtllms/admin/src/Service/TxtBuilderService.php` returned no syntax errors. |
| Shared helper parsing smoke | Passed | Targeted PHP smoke covered CSV parsing, newline parsing, mixed-list parsing, TXT JSON-list decoding, JSON non-decoding preservation, and repeatable-row normalization. |
| Diff whitespace check | Passed | `git diff --check` returned no whitespace errors; only standard Windows LF-to-CRLF working-copy warnings were printed. |

Not executed:
- package rebuild;
- Joomla install/update;
- browser or HTTP runtime verification.

## 2026-07-04T14:55:00+04:00 - beta3 head-only LLM discovery

| Check | Result | Evidence |
|---|---|---|
| PhpStorm plugin inspection | Passed with pre-existing weak warnings | PhpStorm MCP `get_file_problems` reported no syntax/XML errors; weak warnings are existing style/duplication notes. The new unused `escapeHtmlAttribute()` warning was resolved by deleting the now-dead helper. |
| Active source guard | Passed | PhpStorm MCP search found no active payload matches for `add_llms_page_links`, `llms_page_links_position`, `.wt-llms-page-links`, or `PLG_SYSTEM_WTMDSITEALTERNATEVERSION_PAGE_LINKS`. |
| PHP syntax | Passed | `php -l` passed for all 61 active package PHP files. |
| XML parse | Passed | Package, component, system plugin, and webservices plugin XML manifests parsed successfully. |
| Phing package build | Passed | `php E:\.agents\tools\phing-packager\phing-latest.phar -f phing.xml "3. Package release"` created `.packages/pkg_wtllms_1.0.0-beta3.zip`. |
| Package hash | Passed | SHA256 `39D14352714A109933B0BB203140989650C35CEE965A8153A736B4974DBAEE97`; size `105331` bytes. |
| Archive guard | Passed | ZIP has 90 entries; forbidden local metadata and root scratch files are absent. |
| Archive removed-token guard | Passed | Extracted ZIP has no matches for `wt-llms-page-links`, `add_llms_page_links`, `llms_page_links_position`, or `PLG_SYSTEM_WTMDSITEALTERNATEVERSION_PAGE_LINKS`. |
| Archive head-link guard | Passed | Extracted system plugin contains `/llms.txt`, `/llms-full.txt`, and `/llms.json` head-link registrations. |
| demo-j5 pre-fix confirmation | Passed | `https://demo-j5.web-tolk.ru/` initially rendered `<section class="wt-llms-page-links">` in body and did not include `/llms-full.txt` in head. |
| demo-j5 package install | Passed | Standard Joomla `com_installer` multipart upload with authenticated admin session returned `Установка компонента успешно завершена.`; dashboard Latest Actions shows package, component, system plugin, and webservices plugin installed by `codex`. |
| demo-j5 installed metadata | Passed partial | Joomla core REST `/api/index.php/v1/extensions` confirms `WT LLMs` component and package version `1.0.0-beta3`. Plugin install is confirmed by dashboard Latest Actions and runtime system-plugin behavior. |
| demo-j5 frontend DOM | Passed | Playwright DOM check: `bodyBlockCount=0`, body text has no LLM service-link block, head contains Markdown alternate, `/llms.txt`, `/llms-full.txt`, and `/llms.json` links. |
| demo-j5 REST public schema | Passed | `GET /api/index.php/v1/wtllms/llms.json/schema` returned `200 application/json; charset=utf-8`. |
| demo-j5 REST authenticated profile | Passed | Basic Auth `GET /api/index.php/v1/wtllms/profile` returned `200 application/json; charset=utf-8`. |
| demo-j5 root AI files | Passed | `/llms.txt` returned `200 text/plain`, `/llms-full.txt` returned `200 text/plain`, `/llms.json` returned `200 application/json` and parsed as valid JSON. |
| demo-j5 Markdown alternate | Passed | `/?markdown=1` and `Accept: text/markdown` both returned `200 text/markdown; charset=utf-8`. |

## 2026-07-04T11:44:32+04:00 - Local beta2 package rebuild

| Check | Result | Evidence |
|---|---|---|
| PhpStorm package config inspection | Passed | PhpStorm MCP `get_file_problems` found no errors in `.webtolk/build/package.config.json`. |
| PhpStorm plugin inspection | Passed | PhpStorm MCP `get_file_problems` found no errors in `plg_system_wtmdsitealternateversion/src/Extension/WtMdSiteAlternateVersion.php`. |
| Phing package build | Passed | `php E:\.agents\tools\phing-packager\phing-latest.phar -f phing.xml "3. Package release"` created `.packages/pkg_wtllms_1.0.0-beta2.zip`. |
| First archive payload guard | Failed then fixed | Initial local rebuild contained root `.tmp` files and `admin-dashboard.yml`; package config exclusions were updated. |
| Final package hash | Passed | SHA256 `05A421B5765B60E945F9EFE3284D780FF732EEBF74F8B02CE68A13B5623377C9`. |
| Final package size | Passed | `106931` bytes, timestamp `2026-07-04 11:44:32 +04:00`. |
| Archive required entries | Passed | Required package, component, system plugin, webservices plugin, `MainController`, `WtllmsController`, and system plugin files are present. |
| Archive forbidden entries | Passed | Guard found no `.webtolk/`, `.packages/`, `.idea/`, `.serena/`, `.git/`, `.codex/`, `.playwright-mcp/`, `admin-dashboard.yml`, or root `.tmp` entries. |
| Archive manifest versions | Passed | `pkg_wtllms.xml`, `com_wtllms/wtllms.xml`, `plg_system_wtmdsitealternateversion/wtmdsitealternateversion.xml`, and `plg_webservices_wtllms/wtllms.xml` inside the ZIP declare `1.0.0-beta2`. |
| PHP syntax | Passed | `php -l plg_system_wtmdsitealternateversion/src/Extension/WtMdSiteAlternateVersion.php` returned no syntax errors. |
| Diff whitespace check | Passed | `git diff --check` returned no whitespace errors; Git printed only standard LF-to-CRLF working-copy warnings. |

Not executed:
- Joomla install/update;
- browser or HTTP runtime verification.

## 2026-07-02T19:05:07+04:00 - Markdown breadcrumbs from Joomla pathway

| Check | Result | Evidence |
|---|---|---|
| Local Joomla module logic reviewed | Passed | Checked `mod_breadcrumbs` helper/dispatcher/template in local Joomla 5.4.5 and 6.1.0 core trees. |
| PHP syntax | Passed | `php -l plg_system_wtmdsitealternateversion/src/Extension/WtMdSiteAlternateVersion.php` returned no syntax errors. |
| Source guard | Passed | Source contains `renderBreadcrumbs()`, `getPathway()`, `getHomeBreadcrumb()`, `Multilanguage::isEnabled()`, `Route::_()`, and `## Breadcrumbs`. |
| Whitespace check | Passed | `git diff --check` returned no whitespace errors; only standard Windows LF-to-CRLF warnings were printed. |

Not executed:
- package rebuild;
- Joomla install/update;
- browser or HTTP Markdown runtime verification.

## 2026-07-02T18:55:03+04:00 - llms.json head discovery link

| Check | Result | Evidence |
|---|---|---|
| PHP syntax | Passed | `php -l plg_system_wtmdsitealternateversion/src/Extension/WtMdSiteAlternateVersion.php` returned no syntax errors. |
| Source guard | Passed | `handleBeforeCompileHead()` contains Markdown alternate, `/llms.txt` with `rel="llms-txt"`, and `/llms.json` with `type="application/json"`. |
| Whitespace check | Passed | `git diff --check` returned no whitespace errors; only standard Windows LF-to-CRLF warnings were printed. |

Not executed:
- package rebuild;
- Joomla install/update;
- browser frontend head verification.

## 2026-07-02T18:47:17+04:00 - System plugin parameter descriptions

| Check | Result | Evidence |
|---|---|---|
| Plugin manifest XML parses | Passed | `[xml] Get-Content plg_system_wtmdsitealternateversion/wtmdsitealternateversion.xml -Raw` completed without exception. |
| Every non-Plugininfo parameter has a description | Passed | Guard found `10` configurable fields and no missing `description` attributes. |
| EN/RU language files define every manifest description key | Passed | Guard reported: `OK: 10 fields have descriptions and EN/RU keys.` |
| Main plugin PHP syntax remains valid | Passed | `php -l plg_system_wtmdsitealternateversion/src/Extension/WtMdSiteAlternateVersion.php`. |
| Whitespace check | Passed | `git diff --check` returned no whitespace errors; only standard Windows LF-to-CRLF warnings were printed. |

Not executed:
- package rebuild;
- Joomla install/update;
- browser administrator form verification.

## 2026-07-02 - Optional LLM page links service block

| Case | Result | Evidence |
|---|---|---|
| PHP syntax | Passed | `php -l plg_system_wtmdsitealternateversion/src/Extension/WtMdSiteAlternateVersion.php` returned no syntax errors after adding the content-block helpers. |
| Plugin manifest XML parse | Passed | `[xml](Get-Content plg_system_wtmdsitealternateversion/wtmdsitealternateversion.xml -Raw)` parsed successfully. |
| Manifest language keys | Passed | All `PLG_SYSTEM_WTMDSITEALTERNATEVERSION_*` constants referenced by the plugin manifest are present in both `en-GB` and `ru-RU` plugin language files. |
| Version alignment | Passed | Package, component, system-plugin, webservices-plugin manifests remain aligned on `1.0.0-beta2`. |
| Phing package build | Passed | `php D:/.agents/tools/phing-packager/phing-latest.phar -f phing.xml "3. Package release"` rebuilt `.packages/pkg_wtllms_1.0.0-beta2.zip`. |
| Package hash | Passed | SHA256 `D414E173CFB9449441D590C4BC9ACD11689D5BFB95AC843F1F4819C7848AABAF`. |
| Archive guard | Passed | ZIP payload contains `addLlmsPageLinksBlock`, `llms-full.txt`, and `showon="add_llms_page_links:1"`. |
| Joomla install/update | Passed with CLI fallback | `php cli/joomla.php extension:install --path=D:/Dev/WT-LLMs/.packages/pkg_wtllms_1.0.0-beta2.zip` returned `[OK] Extension installed successfully.` from `D:/OSPanel/home/joomla.local/public`. |
| Default page-block behavior | Passed | With the system plugin temporarily enabled and default params restored, `http://joomla.local/` still contains the head `rel="llms-txt"` link but does not contain `.wt-llms-page-links`. |
| Bottom page-block runtime | Passed | After temporarily setting `add_llms_page_links=1` and `llms_page_links_position=bottom`, frontend HTML contains `.wt-llms-page-links`, canonical label, `/llms.txt`, `/llms-full.txt`, `/llms.json`, and the block appears before `</body>`. |
| Top page-block runtime | Passed | After temporarily setting `llms_page_links_position=top`, frontend HTML contains `.wt-llms-page-links` after the opening `<body>` tag. |
| Stand state restoration | Passed | Plugin params were restored to the original JSON without `add_llms_page_links`; `PLG_SYSTEM_WTMDSITEALTERNATEVERSION` was restored to disabled (`enabled=0`). |

## 2026-07-02 - llms-txt head discovery link

| Case | Result | Evidence |
|---|---|---|
| Serena/IDE source inspection | Passed | Serena symbol overview found `WtMdSiteAlternateVersion::handleBeforeCompileHead()` and PhpStorm opened the plugin file before editing. |
| PHP syntax | Passed | `php -l plg_system_wtmdsitealternateversion/src/Extension/WtMdSiteAlternateVersion.php` returned no syntax errors. |
| Version alignment | Passed | `pkg_wtllms.xml`, `com_wtllms/wtllms.xml`, both plugin manifests, and `.webtolk/build/*.json` declare `1.0.0-beta2`. |
| Manifest XML parse | Passed | Package, component, system plugin, and webservices plugin XML manifests parsed successfully. |
| Phing package build | Passed | `php D:/.agents/tools/phing-packager/phing-latest.phar -f phing.xml "3. Package release"` created `.packages/pkg_wtllms_1.0.0-beta2.zip`. |
| Package hash | Passed | SHA256 `EA8CA108105835BEED513CF4B61D084A5741D449E09B5182F06B7D3C2DE36BD7`. |
| Archive guard | Passed | ZIP payload contains the updated system plugin with `addHeadLink('/llms.txt', 'llms-txt', 'rel', ['type' => 'text/plain'])` and package manifest version `1.0.0-beta2`. |
| Joomla install/update | Passed with CLI fallback | `php cli/joomla.php extension:install --path=D:/Dev/WT-LLMs/.packages/pkg_wtllms_1.0.0-beta2.zip` returned `[OK] Extension installed successfully.` |
| Installed metadata | Passed | `COM_WTLLMS`, `PLG_SYSTEM_WTMDSITEALTERNATEVERSION`, `PLG_WEBSERVICES_WTLLMS`, and `PKG_WTLLMS` show version `1.0.0-beta2` on `joomla.local`. |
| Installed payload guard | Passed | Installed `plugins/system/wtmdsitealternateversion/src/Extension/WtMdSiteAlternateVersion.php` contains the `llms-txt` head link. |
| Frontend head runtime | Passed | With `PLG_SYSTEM_WTMDSITEALTERNATEVERSION` temporarily enabled, `http://joomla.local/` contains `<link href="/llms.txt" rel="llms-txt" type="text/plain"...>` and still contains the existing markdown alternate link. |
| Stand state restoration | Passed | `PLG_SYSTEM_WTMDSITEALTERNATEVERSION` was restored to disabled after the runtime check. |
| Diff whitespace check | Passed | `git diff --check` returned no errors; Git reported only standard Windows LF-to-CRLF warnings. |

## 2026-07-01 - Version bump to 1.0.0-beta1

| Case | Result | Evidence |
|---|---|---|
| Version alignment | Passed | `pkg_wtllms.xml`, `com_wtllms/wtllms.xml`, `plg_system_wtmdsitealternateversion/wtmdsitealternateversion.xml`, `plg_webservices_wtllms/wtllms.xml`, and `.webtolk/build/*.json` declare `1.0.0-beta1`. |
| Phing package build | Passed | `php D:/.agents/tools/phing-packager/phing-latest.phar -f phing.xml "3. Package release"` created `.packages/pkg_wtllms_1.0.0-beta1.zip`. |
| Package hash | Passed | SHA256 `870ADEDE51A0699F8A1A5FA10058AC851D326F85E3FB3F6EB215EC1B092A1DA3`. |
| Archive guard | Passed | Archive contains package/component/plugin manifests and `com_wtllms/api/src/Controller/WtllmsController.php`; archive excludes `.webtolk/`, `.idea/`, `.serena/`, `.git/`, `.packages/`, `phing.xml`, and old API `DocumentController.php`. |
| Archive manifest versions | Passed | `pkg_wtllms.xml`, `com_wtllms/wtllms.xml`, `plg_system_wtmdsitealternateversion/wtmdsitealternateversion.xml`, and `plg_webservices_wtllms/wtllms.xml` inside the ZIP all contain `1.0.0-beta1`. |
| PHP syntax | Passed | `php -l` passed for all 61 active package PHP files. |
| XML parse | Passed | Package, component, system plugin, and webservices plugin XML manifests parsed successfully. |
| Diff whitespace check | Passed | `git diff --check` returned exit code 0; Git reported only standard LF-to-CRLF working-copy warnings. |

## 2026-07-01 - Audit-fix cleanup

| Case | Result | Evidence |
|---|---|---|
| PhpStorm changed-file errors | Passed | PhpStorm reports no errors for `ProfileModel.php`, `DocumentModel.php`, `script.php`, and `plg_webservices_wtllms/src/Extension/Wtllms.php`. |
| PHP syntax | Passed | `D:/OSPanel/modules/PHP-8.3/php.exe -l` passed for all 61 PHP files. |
| XML parse | Passed | PHP SimpleXML parse passed for all 12 XML files. |
| Removed generation dead code | Passed | Source and package checks confirm `DocumentModel::generateApiDocument()` is absent. |
| Removed REST generation route | Passed | Source search over active payload and README returns no `document/generate` or `v1/wtllms/document/generate` matches. |
| Install-only webservices activation | Passed | `com_wtllms/script.php` calls `ensureWebservicesPluginEnabled()` only inside `strtolower($type) === 'install'`. Packaged `script.php` contains the same guard. |
| Phing build | Passed | `D:/OSPanel/modules/PHP-8.3/php.exe D:/.agents/tools/phing-packager/phing-latest.phar -f phing.xml "3. Package release"` completed through `../../.agents/tools/phing-packager/build.xml`. |
| Package archive guard | Passed | `.packages/pkg_wtllms_0.1.30.zip` SHA256 `F39482C348690340C9CD29BC92A63E660AD0EE582AE9547BA63FC62F82B29E3D`; required payload files are present; `phing.xml`, old API `DocumentController.php`, `.idea/`, `.serena/`, `.gitignore`, `.webtolk/`, and local metadata are absent; local metadata count is `0`. |
| Webservices update preserves disabled state | Passed | On `joomla.local`, `PLG_WEBSERVICES_WTLLMS` was temporarily disabled, package update returned `[OK] Extension installed successfully.`, and the plugin remained disabled. The plugin was then restored to its original enabled state. |
| Public schema after restore | Passed | `GET http://joomla.local/api/index.php/v1/wtllms/llms.json/schema` with `Accept: application/vnd.api+json` returned HTTP `200`, `application/json; charset=utf-8`, length `19437`. |

## 2026-07-01 - API controller consolidation

| Case | Result | Evidence |
|---|---|---|
| ACL scope audit | Passed | `com_wtllms/admin/access.xml` has component actions only; REST `assertAccess()` uses `authorise($action, 'com_wtllms')`; no item-level ACL branch found in API/admin model checks. |
| Joomla core controller comparison | Passed | Local Joomla 6.1 `com_content` API uses one own articles controller; standard CRUD route expansion is simple `Route` definitions around controller tasks. |
| API route consolidation | Passed static | `plg_webservices_wtllms/src/Extension/Wtllms.php` now maps profile/document/import/intents/pages/schema routes to `wtllms.*` tasks. |
| Removed API endpoint controllers | Passed static | Source search for deleted API controller class names returns only administrator controller names, not `com_wtllms/api/src/Controller/*Controller.php`. |
| PHP syntax | Passed | `D:/OSPanel/modules/PHP-8.3/php.exe -l` passed for `com_wtllms/api/src/Controller/WtllmsController.php` and `plg_webservices_wtllms/src/Extension/Wtllms.php`. |
| PhpStorm inspection | Passed with weak warnings | `WtllmsController.php` has no IDE errors; warnings are style-only compatibility/default-value notes. `Wtllms.php` has no problems. |
| Package rebuild | Passed | `.packages/pkg_wtllms_0.1.30.zip` rebuilt with SHA256 `2B8AEBEBF61775F07708C40A65680C0D4D63F7CBBB2FED050935976EF36AE038`; archive contains `WtllmsController.php` and no deleted API endpoint controllers or `phing.xml`. |
| Browser installer update | Passed | Joomla administrator installer at `http://joomla.local/administrator/index.php?option=com_installer&view=install` returned `success` / `Установка компонента успешно завершена.` |
| Installed REST route activation | Passed | Installed metadata shows `PLG_WEBSERVICES_WTLLMS` version `0.1.30` enabled; public `GET /api/index.php/v1/wtllms/llms.json/schema` returned HTTP 200. |
| REST fill through API | Passed | Basic Auth REST filled profile/document/import, created intent `id=1` and page `id=1`; GET checks returned marker `APIQA-20260701-1547`. |
| Generated result check after fill | Passed | Dashboard `main.generate` returned success; `/llms.txt` contains `APIQA-20260701-1547` and `APIQA Office`; `/llms.json` is valid JSON with the filled profile, intent, and page. |
| REST edit through API | Passed | Basic Auth REST edited profile/document/intent/page with marker `APIQA-EDIT-20260701-1549`; GET checks returned edited values. |
| Generated result check after edit | Passed | Second dashboard `main.generate` returned success; `/llms.txt` has edited heading; `/llms.json` has edited profile, edited intent title, and `http://joomla.local/apiqa-edited`; old initial intent title and `/apiqa-initial` are absent. |
| Stand authentication prerequisite | Passed with setup note | Core `plg_api-authentication_basic` was disabled after Joomla 6.1.1 update and was enabled via Joomla CLI to allow Basic Auth tests with `codex`; token auth was already enabled. |

## 2026-07-01 - P1 single generation entrypoint cleanup

| Case | Result | Evidence |
|---|---|---|
| Confirm no active admin `document.generate` source reference remains | Passed | Serena/source search after removal shows no `document.generate` in administrator source; active `main.generate` remains in dashboard template. |
| Confirm there is one active generation entrypoint | Passed | Source search after removal shows only `com_wtllms/admin/src/Controller/MainController.php::generate()`. No active `/document/generate` route, API generate method, or schema/README endpoint remains. |
| PHP syntax for changed admin controller | Passed | `D:/OSPanel/modules/PHP-8.3/php.exe -l com_wtllms/admin/src/Controller/DocumentController.php` returned no syntax errors. |
| Package rebuild / Joomla install | Not run | Local `.packages` directory is absent in this clone; rebuild/install remains a release verification step. |

## 2026-06-29 - Joomla standards and security audit hardening

| Case | Result | Evidence |
|---|---|---|
| Joomla platform/core knowledge reload | Passed | Loaded `E:/.agents/platforms/joomla/platform.json`, Joomla toolkit README/rules, and local Joomla 6.1 core controller/model sources. |
| Security audit: dangerous primitives | Passed | PhpStorm/rg search found no active raw superglobals, `JFactory`, `jexit`, `eval`, shell execution, or `unserialize` in the active payload. |
| Security audit: admin ACL defaults | Passed | Local Joomla core `FormController` and `AdminModel` confirm token and ACL enforcement for save/delete/publish/reorder flows; WT LLMs REST controllers keep explicit `assertAccess()` checks. |
| PHP syntax | Passed | `php -l` passed for 66 active PHP payload files. |
| Code-style guard | Passed | Search found no remaining `behavior.formvalidator` in active PHP templates and no selected cast-spacing violations in `WtMdSiteAlternateVersion.php`; `git diff --check` passed. |
| Package rebuild | Passed | `.packages/pkg_wtllms_0.1.30.zip` rebuilt with SHA256 `46D60AAEF31ADF628C41BA9A137BFCFC6CD4E9E9865467F4EB0EA9E25EE9E4C6`. |
| Package archive guard | Passed | Archive contains updated toolbar views/templates/system plugin and no `behavior.formvalidator` in `page/edit.php`; `Pages/HtmlView.php` contains `ContentHelper` permission gates. |
| Browser installer attempt | Blocked with fallback | Playwright opened Joomla administrator, but login submit/button interaction stayed unstable; package installation used Joomla CLI fallback. |
| Joomla CLI installer fallback | Passed | `php cli\joomla.php extension:install --path=...pkg_wtllms_0.1.30.zip` returned `[OK] Extension installed successfully.` |
| Installed payload guard | Passed | Installed `page/edit.php` contains `behavior.keepalive` only; installed `Pages/HtmlView.php` contains permission-aware toolbar gates; installed system plugin has no selected cast-spacing violations. |
| REST public schema | Passed | Unauthenticated `GET /api/index.php/v1/wtllms/llms.json/schema` returned HTTP `200`. |
| REST protected boundary | Passed | Unauthenticated `GET /api/index.php/v1/wtllms/profile` returned HTTP `401`; authenticated `GET /profile` returned HTTP `200`. |
| REST generation and frontend files | Passed | Authenticated `POST /document/generate` returned HTTP `200` JSON with public file URLs; frontend `/llms.txt`, `/llms-full.txt`, and `/llms.json` returned HTTP `200`; `/llms.json` parsed as valid JSON. |

## 2026-06-29 - REST auth route-defaults cleanup

| Case | Result | Evidence |
|---|---|---|
| Joomla debug diagnosis | Passed | Debug temporarily enabled; unauthenticated `/api/index.php/v1/wtllms/profile` reproduced HTTP 500 before the route-defaults fix; core API route checks returned HTTP 401. |
| PhpStorm build diagnostics | Passed | Build for `plg_webservices_wtllms/src/Extension/Wtllms.php` returned success with limited diagnostics. |
| PHP syntax | Passed | `php -l plg_webservices_wtllms/src/Extension/Wtllms.php` returned no syntax errors. |
| Package rebuild | Passed | `.packages/pkg_wtllms_0.1.30.zip` rebuilt with SHA256 `8DECDC38214353E2BE9247D2F3EAA06DEFC6FC5456ECD371FE16697DB74AFBD7`. |
| Browser installer update | Passed | Joomla administrator installer displayed success: `Установка компонента успешно завершена.` |
| Installed route-default guard | Passed | Installed `plugins/webservices/wtllms/src/Extension/Wtllms.php` contains protected `public => false`, public schema `array_merge(..., ['public' => true])`, and no custom `format` default. |
| REST unauth protected endpoint | Passed | Unauthenticated `GET /api/index.php/v1/wtllms/profile` returned HTTP 401 with Joomla API JSON error payload. |
| REST public schema | Passed | Unauthenticated `GET /api/index.php/v1/wtllms/llms.json/schema` returned HTTP 200 JSON. |
| Removed legacy route | Passed | Unauthenticated `GET /api/index.php/v1/wtllms/schema` returned HTTP 404 JSON. |
| REST authenticated profile | Passed | Basic Auth `GET /api/index.php/v1/wtllms/profile` returned HTTP 200 JSON. |
| Debug restoration | Passed | `configuration.php` restored to `debug=false` and `error_reporting=default`. |

## 2026-06-29 - Full browser, REST, and AI-agent assurance

| Case | Result | Evidence |
|---|---|---|
| Browser Profile fill/save | Passed | Saved marker `AIQA-20260629-1814`; success message shown. |
| Browser Intent create/save | Passed | Created `aiqa.test.1814`, id `6`; success message shown. |
| Browser Page create/save | Passed | Created `aiqa-page-1814`, id `7`; success message shown. |
| Browser dashboard generate | Passed | `view=main` generated `llms.txt`, `llms-full.txt`, and `llms.json`. |
| Browser edit/regenerate | Passed | Profile description changed to `AIQA-CHANGED-20260629-1814`; regenerated successfully. |
| REST public schema | Passed | Unauthenticated `GET /llms.json/schema` returned HTTP 200. |
| REST unauth protected endpoint | Failed | Unauthenticated `GET /profile` returned HTTP 500 with empty error message. |
| REST singleton endpoints | Passed | Authenticated `GET/PATCH /profile`, `GET/PATCH /document`, and `GET/PATCH /import` returned HTTP 200. |
| REST CRUD endpoints | Passed | Authenticated intents/pages create, read, update, list, and delete passed; create returned HTTP 201. |
| REST document generation | Passed | Authenticated `POST /document/generate` returned HTTP 200 and generated file URLs. |
| REST import raw override | Passed | Raw override generated custom `llms.json`, then disabling override restored structured output. |
| Removed legacy routes | Passed | Removed routes returned HTTP 404. |
| Generated files as AI artifacts | Passed with limitation | `/llms.json` valid and complete for structured use; `/llms.txt` useful; `/llms-full.txt` is still a stub. |
| Joomla content history | Passed | `com_wtllms.document.1` has 10 history versions; latest save `2026-06-29 14:48:00`. |

## 2026-06-29 - P3 toolbar-generate language key cleanup and artifact reconciliation

| Case | Result | Evidence |
|---|---|---|
| Source orphan key search | Passed | PhpStorm search found no `COM_WTLLMS_TOOLBAR_GENERATE` after cleanup. |
| Source preview key guard | Passed | `COM_WTLLMS_TOOLBAR_PREVIEW` remains in EN/RU language files and is used by `com_wtllms/admin/tmpl/main/default.php`. |
| P1 reconciliation: visible route | Passed | PhpStorm search found no `document.generate` references and one `main.generate` reference in the main dashboard template. |
| P1 reconciliation: controller method | Open | PhpStorm search found `generate()` in both `DocumentController.php` and `MainController.php`, so the admin-generation-entrypoint P1 remains open. |
| PhpStorm build diagnostics | Passed | Build for the changed EN/RU language files returned success with limited diagnostics. |
| Package rebuild | Passed | `.packages/pkg_wtllms_0.1.30.zip` rebuilt with SHA256 `C9665FA89BD0E22E3BCA3DD52773EE16D70344631A71C5670A56BE630472FBB6`. |
| Package archive guard | Passed | Archive EN/RU language files contain no `COM_WTLLMS_TOOLBAR_GENERATE`. |
| Browser installer update | Passed | Joomla administrator installer displayed success: `Установка компонента успешно завершена.` |
| Installed payload guard | Passed | Installed EN/RU language files contain no `COM_WTLLMS_TOOLBAR_GENERATE`; installed `COM_WTLLMS_TOOLBAR_PREVIEW` remains present. |

## 2026-06-29 - P2 API administrator model bridge cleanup

| Case | Result | Evidence |
|---|---|---|
| PhpStorm source guard: API model wrapper namespace removed | Passed | `search_in_files_by_text` found no `Webtolk\Component\Wtllms\Api\Model` references. |
| PhpStorm file guard: API model wrapper files removed | Passed | `find_files_by_glob com_wtllms/api/src/Model/*.php` returned `[]`. |
| Schema route preserved | Passed | PhpStorm search found `v1/wtllms/llms.json/schema` in `plg_webservices_wtllms/src/Extension/Wtllms.php`; unauthenticated HTTP returned `200 OK`. |
| Static PHP syntax | Passed | `php -l` passed for changed API controllers, admin models, webservices plugin, and installer script. |
| PhpStorm project validation | Passed | Build/inspection checks returned no code errors after changing `failJson()` away from an invalid `never` return. |
| Package archive guard | Passed | `.packages/pkg_wtllms_0.1.30.zip` SHA256 `A0838EA774A69C846A5A5B64E6F112F7F1EC9D4577FAE1E7E480327EA870B9F4`; archive contains schema controller, webservices plugin, and `script.php`, but no `com_wtllms/api/src/Model`. |
| Browser installer update | Passed | Joomla administrator installer showed success after package upload; installed payload checks confirmed the new package was applied. |
| Installed obsolete API models cleanup | Passed | `E:/OSPanel/home/joomla.local/public/api/components/com_wtllms/src/Model` no longer exists after update. |
| Authenticated REST smoke | Passed | `/profile`, `/document`, `/import`, `/intents`, `/pages`, and `POST /document/generate` returned HTTP 200 JSON. |
| Generated frontend JSON smoke | Passed | `http://joomla.local/llms.json` returned valid JSON with updated `generated_at`, `fallback_behavior` array, and `ai_files`. |

| Case | Result | Evidence |
|---|---|---|
| llms.json multiline rule-field pre-trigger assembly | Passed | Installed `administrator/components/com_wtllms/src/Service/JsonBuilderService.php` contains `applyMultilineRuleFields()` and no longer contains `normalizeMultilineRuleFields()`; version-bearing manifests and `.webtolk/build/*.json` are aligned on `0.1.30` |
| llms.json fallback_behavior array runtime on Joomla.local | Passed with CLI install fallback | Package `.packages/pkg_wtllms_0.1.30.zip` SHA256 `A1424BC281330FD8633902D48D58B056BE23DDC29A2BA800AF836D4C160E6F54` was installed; `POST /api/index.php/v1/wtllms/document/generate` returned success; final disk and HTTP `http://joomla.local/llms.json` render `fallback_behavior` as `["не выдумывать факты", "при разногласии информации в llms.txt и на странице сайта приоритет у страниц сайта"]` |
| llms.txt offices nested list rendering | Passed | Package `.packages/pkg_wtllms_0.1.29.zip` SHA256 `FAD8CF4DAE3E90CF43CA732EA3E273719FFE051FF9CA748FD1A6BEC73C24B0D9` was installed; regenerated disk and HTTP `http://joomla.local/llms.txt` render each office as `- Office: ...` with nested `Phone`, `Email`, `Address`, and `Working hours` child bullets |
| llms.json generated_at ISO datetime | Passed | Regenerated disk and HTTP `http://joomla.local/llms.json` contain `generated_at: 2026-06-28T18:22:29+00:00`; installed `JsonBuilderService.php` uses `Factory::getDate()->format(DATE_ATOM)`; `SchemaDescriptorService.php` documents ISO 8601 datetime with timezone offset |
| llms.txt fallback multiline formatting | Passed | Installed `administrator/components/com_wtllms/src/Service/TxtBuilderService.php` contains `appendMultilineRule()` and no longer renders `fallback_behavior` through `appendRow()` only |
| llms.txt fallback formatting runtime on Joomla.local | Passed with CLI install fallback | Package `.packages/pkg_wtllms_0.1.28.zip` SHA256 `DD556E70A1A31F34929E8DD4C63DF5472B1B5BF07FFF1835313A9B5725020BDB` was installed; `POST /api/index.php/v1/wtllms/document/generate` returned success; final `http://joomla.local/llms.txt` renders `When data is missing:` with two nested bullet items |
| Canonical page save form hidden-required conflict | Passed static | `com_wtllms/admin/forms/page.xml` no longer contains a `required` field combined with `showon`; XML parses successfully; `PageTable::check()` still enforces conditional link requirements for `use_menu_item` vs `url` |
| Canonical page save fix installed on Joomla.local | Passed with CLI fallback | Phing rebuilt `.packages/pkg_wtllms_0.1.27.zip`; Joomla CLI `extension:install --path=...` returned `[OK] Extension installed successfully.`; installed `administrator/components/com_wtllms/forms/page.xml` matches the package entry and field `url` has `filter="string" showon="use_menu_item:0"` without `required="true"` |
| llms.json Import submenu moved to end | Passed | Source and installed `com_wtllms/wtllms.xml` order is `COM_WTLLMS_MENU_LLMS_JSON_INTENTS`, `COM_WTLLMS_MENU_LLMS_JSON_PAGES`, `COM_WTLLMS_MENU_LLMS_JSON_IMPORT`; installed DB query by `lft` under `COM_WTLLMS_MENU_LLMS_JSON` returned `Intents`, `Pages`, `Import` |
| Package rebuild and install after Import submenu move | Passed with CLI fallback | Phing created `.packages/pkg_wtllms_0.1.27.zip`; SHA256 `0F977B332F4C7D51E2182883059EC578942BF9A5621EF668D501A600D58FAFF3`; browser installer login passed but upload tab interaction was unstable, so Joomla CLI `extension:install --path=...` returned `[OK] Extension installed successfully.`; installed metadata shows WT LLMs extensions at `0.1.27` |
| Profile singleton recovery after deleted row `#__wtllms_profiles.id=1` | Passed static | PHP lint for `com_wtllms/admin/src/Model/ProfileModel.php`; code audit confirms `ensureProfileSingletonId()` rewires the first existing profile row to `id=1` before save when `id=1` is missing, inserts directly as `id=1` when the table is empty, and fails save if the row move cannot be applied |
| PHP lint 0.1.26 rewritten API | Passed | `php -l` passed for all changed API controllers/models, administrator models, schema service, and versioned manifests/build-adjacent PHP payload files |
| Package build 0.1.26 | Passed | Direct shared packager created `.packages/package-final-direct-0.1.26/pkg_wtllms_0.1.26.zip`; SHA256 `F331341365883D44FFF8C38DD3BAC922495031F2525A7A358280E5092DD456DC` |
| Browser install and metadata 0.1.26 | Passed | Joomla administrator installer accepted the ZIP with `Установка компонента успешно завершена.`; Joomla CLI shows `COM_WTLLMS`, `PLG_SYSTEM_WTMDSITEALTERNATEVERSION`, `PLG_WEBSERVICES_WTLLMS`, and `PKG_WTLLMS` version `0.1.26` |
| Browser admin smoke 0.1.26 | Passed | `view=profile`, `view=llmstxt`, `view=import`, `view=intents`, and `view=pages` each render `form#adminForm`; `intents` and `pages` keep list tables and `Создать`; browser console shows only HTTP-origin COOP warnings, no WT LLMs UI failure |
| Public schema contract 0.1.26 | Passed | Unauthenticated `GET /api/index.php/v1/wtllms/llms.json/schema` returned HTTP `200` and `application/json; charset=utf-8`; workflow exposes `profile`, `document`, `import`, `intents`, `canonical_pages`, and `generate`; `source_endpoints` expose `document_generate` and no legacy `/json` or `/schema` contract |
| Legacy route removal 0.1.26 | Passed | Unauthenticated probes to `/api/index.php/v1/wtllms/schema` and `/api/index.php/v1/wtllms/llms.txt` returned `406 Could not match accept header`, confirming the old route contract is no longer active |
| REST singleton/document/import flow 0.1.26 | Passed | Authenticated `GET /profile`, malformed `PATCH /profile` with `[]`, profile patch/restore, `GET/PATCH /import`, `GET/PATCH /document`, and `POST /document/generate` all returned the expected JSON statuses; malformed body returns `HTTP 400` with `application/json; charset=utf-8` |
| Frontend root files after REST generation 0.1.26 | Passed | After temporary REST document patch and `POST /document/generate`, frontend `/llms.txt` and `/llms-full.txt` contained the temporary marker, `/llms.json` returned HTTP `200` with `generated_at=2026-06-23`; restore patch plus regenerate returned the root files to the original content |
| REST intents/pages CRUD 0.1.26 | Passed | Authenticated `POST/GET/PATCH/DELETE /intents` and `/pages` succeeded; temporary rows were created, updated, and deleted cleanly; final delete responses returned `success=true` |
| API route-bound class audit 2026-06-23 | Passed | `plg_webservices_wtllms/src/Extension/Wtllms.php` still maps live routes to `profile`, `document`, `json`, `schema`, `intents`, and `pages` controllers, so no `/api` controller class is currently dead |
| API trait cleanup static verification 2026-06-23 | Passed | `JsonControllerTrait::getJsonInput()` no longer exposes `allowEmpty`; no API caller passes an argument; `sendJson()` no longer calls redundant `setBody()`; PHP 8.3 lint passed for `JsonControllerTrait.php` |
| Joomla.local admin smoke retest 2026-06-23 | Passed with findings | Browser-verified `profile`, `intents`, `pages`, and `llmsjson` open in administrator; each view has `form#adminForm`; `intents`/`pages` render list tables; `llmsjson` still has `Сгенерировать файлы`; Profile currently still shows `Сохранить и закрыть`, and injected `Очистить кэш` is visible on the tested views |
| Public REST llms.json schema retest 2026-06-23 | Passed | Unauthenticated `GET /api/index.php/v1/wtllms/llms.json/schema` returned `HTTP 200`, `Content-Type: application/json; charset=utf-8`, and the current schema body |
| REST profile read retest 2026-06-23 | Passed | Authenticated `GET /api/index.php/v1/wtllms/profile` returned `HTTP 200`, `Content-Type: application/json; charset=utf-8`; `same_as` is normalized as an array and `offices_json` as an array |
| REST malformed JSON profile retest 2026-06-23 | Passed | Authenticated `PATCH /api/index.php/v1/wtllms/profile` with body `{bad` returned `HTTP 400`, `Content-Type: application/json; charset=utf-8`, body `Request body must contain valid JSON.` |
| REST malformed JSON llms.txt retest 2026-06-23 | Passed | Authenticated `PATCH /api/index.php/v1/wtllms/llms.txt` with body `{bad` returned `HTTP 400`, `Content-Type: application/json; charset=utf-8`, body `Request body must contain valid JSON.` |
| REST intents CRUD cleanup retest 2026-06-23 | Passed | Authenticated `POST /intents` created id `3`; `PATCH /intents/3` returned success; `GET /intents` returned the updated row with `user_questions` array; `DELETE /intents/3` returned success; final `GET /intents` returned `{\"data\":[]}` |
| REST pages CRUD cleanup retest 2026-06-23 | Passed | Authenticated `POST /pages` created id `3`; `PATCH /pages/3` returned success; `GET /pages` returned the updated row with `intent_ids` array; `DELETE /pages/3` returned success; final `GET /pages` returned `{\"data\":[]}` |
| REST generate endpoints retest 2026-06-23 | Passed | Authenticated `POST /llms.txt/generate` returned `HTTP 200`, `id=1`, path `E:\\OSPanel\\home\\joomla.local\\public/llms.txt`, `bytes=491`; `POST /llms.json/generate` returned `HTTP 200`, path `E:\\OSPanel\\home\\joomla.local\\public/llms.json`, `bytes=443` |
| Audit point 6 malformed JSON behavior current state | Passed | Current source/runtime state rejects malformed JSON with real `HTTP 400` and `application/json; charset=utf-8` on tested endpoints |
| Audit point 6 Joomla-canonical controller delegation current state | Failed canon closure | Current `ProfileController`, `IntentsController`, `PagesController`, and `DocumentController` still contain controller-local SQL read/write/delete logic; thin administrator-model delegation is not present in the current repo files |
| Audit point 5 force_update static code removal | Passed | `WtMdSiteAlternateVersion.php` no longer reads `force_update` in `handleAfterRender()`; canonical and alternate URL helpers still strip `force_update` from generated URLs |
| Package rebuild after force_update removal | Passed | Phing created `.packages/pkg_wtllms_0.1.25.zip`; SHA256 `702B872237968C42F4B2BABF941D9B1201BA8B9A6D58E8A1C6569D40200B7661` |
| Browser install package after force_update removal | Passed | Joomla browser installer returned `Установка компонента успешно завершена.` for `.packages/pkg_wtllms_0.1.25.zip` |
| Runtime smoke with temporary plugin enablement | Passed | Installed system plugin was temporarily switched from disabled to enabled, `?markdown=1` and `?markdown=1&force_update=1` both returned `Content-Type: text/markdown; charset=utf-8`, `X-Markdown-Tokens: 110`, and identical SHA256 `A8FF72C1650408632C7882797C36A37C4E3DBDF4AE7D552C354B40273A619B46`; plugin was then restored to disabled state |
| Audit point 4 REST/admin ACL static checks | Passed | PhpStorm build succeeded; PHP 8.1 lint passed for changed admin/API controllers and `JsonControllerTrait`; XML parse passed for `access.xml`, component manifest, and package manifest; PhpStorm search confirmed `wtllms.generate`, `assertAccess()`, and `NotAllowed` are present in the expected active payload files |
| Package rebuild after ACL checks | Passed | Phing created `.packages/pkg_wtllms_0.1.25.zip`; archive guard found 91 entries, no forbidden technical/source-layout folders, and ACL matches in `com_wtllms/admin/access.xml`, admin generation controller, and protected API controllers; SHA256 `CB83C893C0C62219ED6CB3ED7CF13D6848DBC9DAA1A8DF4771FDB3D887044A5B` |
| Browser install ACL package on Joomla.local | Passed | Joomla browser installer returned `Установка компонента успешно завершена.`; installed metadata shows `COM_WTLLMS`, `PLG_SYSTEM_WTMDSITEALTERNATEVERSION`, `PLG_WEBSERVICES_WTLLMS`, and `PKG_WTLLMS` at `0.1.25` |
| REST ACL runtime smoke | Passed | Public unauthenticated `GET /v1/wtllms/llms.json/schema` returned HTTP `200`; temporary authenticated Registered API user with only `core.login.api` and no `com_wtllms` rights returned `403` for `GET /profile`, `PATCH /profile`, `DELETE /intents/1`, and `POST /llms.json/generate`; Super User `codex` returned HTTP `200` for `GET /profile` and `POST /llms.json/generate`; temporary user was deleted and root ACL rules were restored |
| Audit point 3 legacy llms.json field removal | Passed | PhpStorm search over active payload found no `json_header`, `json_sections`, `json_footer`, `buildLegacyLlmsJson`, `decodeJsonFragment`, or deleted language keys; PHP 8.1 lint passed for changed `DocumentModel.php` and `script.php`; document form XML, nested form XML, component manifest, and package manifest parsed as XML |
| Package rebuild after legacy llms.json removal | Passed | Phing created `.packages/pkg_wtllms_0.1.25.zip`; archive guard found 91 entries, required package payload present, forbidden technical/source-layout folders absent, and no legacy JSON-field matches inside PHP/XML/INI/SQL entries; SHA256 `31234285AFD73F0A0BA8BB9D412FC6FC7F1FC4A81811BC7AAB227774CA34D77D` |
| Browser install and llms.json admin view after legacy removal | Passed | Joomla browser installer returned `Установка компонента успешно завершена.`; CLI metadata shows `COM_WTLLMS`, `PLG_SYSTEM_WTMDSITEALTERNATEVERSION`, `PLG_WEBSERVICES_WTLLMS`, and `PKG_WTLLMS` at `0.1.25`; browser `view=llmsjson` has zero `json_header`, `json_sections`, and `json_footer` inputs/texts, still has `Сгенерировать файлы`, and the info text points to Profile/Intents/Canonical Pages plus Import override |
| Audit point 2 PHP 8.1 parse compatibility | Passed | Removed all active payload typed class constants; PhpStorm search over `com_wtllms`, `plg_system_wtmdsitealternateversion`, and `plg_webservices_wtllms` found no `public/protected/private const string|int|bool|float|array`; PHP 8.1.34 lint passed for all 62 active payload PHP files |
| PHP 8.1 compatible package rebuild | Passed | Phing rebuilt `.packages/pkg_wtllms_0.1.25.zip`; archive guard confirmed `ComponentLogService.php` and `WtMdSiteAlternateVersion.php` contain no `private const string`, required payload exists, and technical/source-layout folders are absent; SHA256 `507E3F9AC8E80BBFD11C936FC2CC3A5E902290E7FA9F380EE20E695C0AEEC10F` |
| Browser install Profile tabs package on Joomla.local | Passed | Rebuilt `.packages/pkg_wtllms_0.1.25.zip` SHA256 `701F822D7012984133630920A04E212BC4D4FD6464C1431B9DD4B714A5A5B78A`; logged into `joomla.local/administrator` with standard local credentials; Joomla browser installer returned `Установка компонента успешно завершена.`; installed metadata shows component, package, system plugin, and webservices plugin version `0.1.25`; installed `administrator/components/com_wtllms/tmpl/profile/edit.php` contains `wtllms-profile-tabs`; browser Profile view shows tabs `Профиль`, `География`, `Контакты`, `Правила и ограничения AI`, and switching to `География` activates its tabpanel |
| Profile fieldsets Bootstrap tabs | Passed static assurance | `com_wtllms/admin/tmpl/profile/edit.php` now uses Joomla core `uitab.startTabSet`, `uitab.addTab`, `uitab.endTab`, and `uitab.endTabSet` to render `profile`, `geo`, `contacts`, and `ai_rules` fieldsets as separate Bootstrap 5 tabs; `php -l` passed; PhpStorm build returned success with limited diagnostics |
| Phing package release after package-root migration | Passed | `php E:\.agents\tools\phing-packager\phing-latest.phar -f phing.xml "3. Package release"` created `.packages/pkg_wtllms_0.1.25.zip` from repository root |
| Package ZIP content guard after root migration | Passed | Archive has 91 entries and includes `pkg_wtllms.xml`, package language files, `com_wtllms/wtllms.xml`, and both plugin manifests; forbidden technical/source-layout entries `.webtolk/`, `.packages/`, `.playwright-mcp/`, `.serena/`, `.idea/`, `scripts/`, `administrator/`, `api/`, `plugins/`, `pkg_wtllms/`, and `phing.xml` were absent; SHA256 `4EAEF2E95B3EED1FB637C1980A4513F42527DEB398CD5EE40283438E54FE0537` |
| Joomla.local package installation after root migration | Passed with CLI fallback | Browser admin was reachable only as login form and credentials were not present in surfaced project artifacts; `php cli\joomla.php extension:install --path=E:\dev\md-site-alternate-version-joomla-plugin\.packages\pkg_wtllms_0.1.25.zip` returned `[OK] Extension installed successfully.`; `extension:list` shows `COM_WTLLMS`, `PLG_SYSTEM_WTMDSITEALTERNATEVERSION`, `PLG_WEBSERVICES_WTLLMS`, and `PKG_WTLLMS` at version `0.1.25` |
| Package root migration structure | Passed | Filesystem check confirmed old duplicate trees `administrator`, `api`, `plugins`, and `pkg_wtllms` are absent; root payload trees `com_wtllms`, `language`, `plg_system_wtmdsitealternateversion`, `plg_webservices_wtllms`, and `pkg_wtllms.xml` are present |
| Package payload pre-cleanup hash parity | Passed | SHA256 comparison showed old wrapper payload and new root payload matched before cleanup: `language` 4 files, `com_wtllms` 71 files, system plugin 8 files, webservices plugin 8 files, and `pkg_wtllms.xml` |
| Phing package root config | Passed | `.webtolk/build/package.config.json` now uses repository root `../..`, `.packages` output/stage paths, and excludes technical folders plus the removed duplicate source trees |
| SQL migration consolidation before public release | Passed | Active source and package payload `sql/updates/mysql` directories contain no files; `install.mysql.utf8.sql` contains the current consolidated schema including `use_menu_item` and `menu_item_id`; both manifests no longer contain `schemapath`; both `script.php` files no longer reference `ensureStructuredJsonSchema`; PHP lint and manifest XML parse passed |
| PhpStorm MCP build 0.1.25 | Passed with limited diagnostics | `build_project` returned success; PhpStorm reported limited build diagnostics collection |
| PHP lint 0.1.25 | Passed | `php -l` passed for source/package Import controller/model/view/template and SchemaDescriptorService |
| XML parse 0.1.25 | Passed | source/package import form XML plus component/package manifests parsed through PowerShell `[xml]` |
| Static field placement guard 0.1.25 | Passed | `rg` found no `raw_json` or `raw_json_override` in Profile form XML and REST ProfileController files |
| Package build 0.1.25 | Passed | direct packager CLI created `.packages/package-final-direct-0.1.25/pkg_wtllms_0.1.25.zip`; SHA256 `DE1A834811E1A0896F07F3B1C66401FEB63C2E32F93290030DC12165536DE861` |
| Browser package install 0.1.25 | Passed with Joomla stale-warning note | Joomla installer showed `Установка компонента успешно завершена.`; a stale empty-file warning was also present after submit state, consistent with prior installer runs |
| Installed metadata 0.1.25 | Passed | Joomla CLI shows component/package/system plugin/webservices plugin version `0.1.25`; webservices enabled, system plugin disabled |
| Browser Profile view 0.1.25 | Passed | Profile view contains no raw JSON fields; `audience` description explains target audience of site/store and gives examples; info block is before form |
| Browser Import view 0.1.25 | Passed | Import view contains info block before form, schema link, `raw_json_override`, and `raw_json` |
| Admin menu nesting 0.1.25 | Passed | DB menu rows show Import level 3 under `llms.json`, ordered before Intents and Pages |
| Public schema import fields 0.1.25 | Passed | unauthenticated `/api/index.php/v1/wtllms/llms.json/schema` returns valid JSON with `import_fields` |
| Raw import generation 0.1.25 | Passed | browser save enabled raw override; REST Basic Auth JSON generation wrote imported JSON plus `ai_files`; override disabled and structured generation restored final `/llms.json` |
| PHP lint all extension PHP files | Passed | `No syntax errors detected` for component and plugin files |
| XML parse | Passed | `wtllms.xml`, `config.xml`, `access.xml`, `forms/document.xml`, `wtmdsitealternateversion.xml`, `pkg_wtllms.xml` parsed as XML |
| Stale pattern guard | Passed | no `setRegistry(`, `protected string $typeAlias`, or `type="url"` in active source/build paths |
| Package build | Passed | `.packages/package-final-0d90ba52/pkg_wtllms_0.1.0.zip` created |
| Package rebuild 2026-06-16 | Passed | `.packages/package-final-c9c5c279/pkg_wtllms_0.1.0.zip` created; canonical `.packages/pkg_wtllms_0.1.0.zip` has matching SHA256 |
| Manifest metadata check 2026-06-16 | Passed | Package, component, and plugin manifests extracted from the rebuilt archive use `creationDate` `16.06.2026` and author `WebTolk` |
| Package build 0.1.1 | Passed | `.packages/package-final-a4a64fa2/pkg_wtllms_0.1.1.zip` created; canonical `.packages/pkg_wtllms_0.1.1.zip` has matching SHA256 `69BC12BB73670012B63B4233B2FE37F2E10375A918BEA4C907BF42EED3FA47DF` |
| Version alignment 0.1.1 | Passed | package, component, plugin manifests, `.webtolk/build/*.json`, and `scripts/build-package.ps1` all use `0.1.1` |
| Package content | Passed | archive contains only `language/en-GB/*`, `packages/com_wtllms.zip`, `packages/plg_system_wtmdsitealternateversion.zip`, `pkg_wtllms.xml` |
| Browser package install | Passed | Joomla admin installer: `Установка пакета успешно завершена` |
| Browser package install 0.1.1 | Passed | Joomla admin installer upload of `.packages/package-final-a4a64fa2/pkg_wtllms_0.1.1.zip`: `Установка пакета успешно завершена` |
| Installed extensions | Passed | CLI list: component id 386 version `0.1.1` enabled, plugin id 387 version `0.1.1` installed disabled, package id 388 version `0.1.1` enabled |
| Component admin form | Passed | page title `WT LLMs - WebTolk Local Test - Панель управления`; fieldsets render translated labels |
| llms.txt drift status | Passed | With DB marker `WTLLMS-DB-DRIFT-2026-06-16` and existing different root file, admin form shows warning that root file differs from saved database version |
| llms.txt missing status | Passed | After removing `E:\OSPanel\home\joomla.local\public\llms.txt`, admin form shows info that root file does not exist yet |
| llms.txt in-sync status | Passed | After `Generate Files`, admin form shows root file matches saved database version; helper reports matching SHA1 |
| Generate current version | Passed | success message generated `llms.txt` and `llms.json` |
| Frontend current files | Passed | `/llms.txt` contained `current-version-2026-06-15`; `/llms.json` contained section `Services` and URL `http://joomla.local/services` |
| Generate changed version | Passed | success message generated updated files |
| Frontend changed files | Passed | `/llms.txt` contained `changed-version-2026-06-15`; `/llms.json` contained `"revision": "changed"` |
| Joomla content history | Passed | DB rows for `com_wtllms.document.1`: `current version browser test` and `changed version browser test` |
| Browser package update | Passed | Joomla admin installer update with rebuilt package: `Установка пакета успешно завершена` |
| Post-update verification | Passed | component opens, frontend changed files remain available, content history remains present |
| Frontend after 0.1.1 generate | Passed | `/llms.txt` returns `WTLLMS-DB-DRIFT-2026-06-16`; `/llms.json` remains valid JSON with `revision: changed` and `Services` link |
| Version alignment 0.1.2 | Passed | package, component, plugin manifests, `.webtolk/build/*.json`, and `scripts/build-package.ps1` all use `0.1.2` |
| Package content 0.1.2 | Passed | `.packages/package-final-75945df0/pkg_wtllms_0.1.2.zip` contains `pkg_wtllms.xml`, package languages, `com_wtllms/**`, and `plg_system_wtmdsitealternateversion/**`; it does not use `packages/*.zip` child archives |
| Joomla core package-layout check 0.1.2 | Passed | local Joomla 6.1 `PackageAdapter::copyBaseFiles()` installs child directories directly and unpacks only non-directory child entries |
| Browser package update 0.1.2 | Passed | Joomla administrator installer upload of `.packages/package-final-75945df0/pkg_wtllms_0.1.2.zip` returned success messages |
| Installed extensions 0.1.2 | Passed | CLI list: component id 386 version `0.1.2` enabled, plugin id 387 version `0.1.2` installed disabled, package id 388 version `0.1.2` enabled |
| Component admin form after 0.1.2 | Passed | form opens at `option=com_wtllms&view=document&layout=edit&id=1`; toolbar and fieldsets render; `llms.txt` status reports DB/file match |
| Frontend after 0.1.2 update | Passed | `/llms.txt` returns `WTLLMS-DB-DRIFT-2026-06-16`; `/llms.json` returns valid JSON with `revision: changed` and `Services` link |
| Version alignment 0.1.3 | Passed | package, component, plugin manifests, `.webtolk/build/*.json`, and `scripts/build-package.ps1` all use `0.1.3` |
| Removed singleton form fields 0.1.3 | Passed | no `name="alias"`, `name="state"`, or `name="language"` remains in active source/package form XML paths |
| Model defaults for hidden fields 0.1.3 | Passed | `DocumentModel::save()` supplies alias, state `1`, and language `*` when the form POST omits those fields |
| Package build 0.1.3 | Passed | `.packages/package-final-f8d2cbb6/pkg_wtllms_0.1.3.zip` created; SHA256 `29811ADD8F4B268A5DFCAF379BE052EB0E318F848C0EF1A24B0E9D5541370A19` |
| Package content 0.1.3 | Passed | archive contains flat child directories and `com_wtllms/admin/forms/document.xml` without `alias`, `state`, or `language` |
| Browser package update 0.1.3 | Passed | Joomla administrator installer upload returned success messages |
| Installed extensions 0.1.3 | Passed | CLI list: component id 386 version `0.1.3` enabled, plugin id 387 version `0.1.3` installed disabled, package id 388 version `0.1.3` enabled |
| Component admin form after 0.1.3 | Passed | DOM has no `jform_alias`, `jform_state`, `jform_language`; details fieldset shows title, note, and version note |
| Component save/generate after 0.1.3 | Passed | `document.apply` returned `WT LLMs document saved`; `document.generate` returned generated `/llms.txt` and `/llms.json` paths |
| Frontend after 0.1.3 update | Passed | `/llms.txt` and `/llms.json` return `200 OK`; JSON remains valid with `revision: changed` and `Services` link |
| Version alignment 0.1.4 | Passed | package, component, plugin manifests, `.webtolk/build/*.json`, and `scripts/build-package.ps1` all use `0.1.4` |
| SQL schema 0.1.4 | Passed | install SQL and update SQL include `llms_full_txt`; runtime DB check reports `llms_full_txt present` |
| Package content 0.1.4 | Passed | final archive contains `src/View/Llmstxt`, `src/View/Llmsfull`, `src/View/Llmsjson`, matching templates, and `sql/updates/mysql/0.1.4.sql` |
| Package manifest 0.1.4 | Passed | archive component manifest uses `files folder="admin"` and submenu entries for `llmstxt`, `llmsfull`, and `llmsjson` |
| Browser package update 0.1.4 | Passed | Joomla administrator installer upload of `.packages/package-final-bb97450c/pkg_wtllms_0.1.4.zip` returned success |
| Installed extensions 0.1.4 | Passed | CLI list: component id 386 version `0.1.4` enabled, plugin id 387 version `0.1.4` installed disabled, package id 388 version `0.1.4` enabled |
| Administrator menu links 0.1.4 | Passed | `#__menu` admin links point to `view=llmstxt`, `view=llmsfull`, and `view=llmsjson` after postflight normalization |
| Separate admin views 0.1.4 | Passed | default component URL and all three explicit views open; each view has no `jform[title]`; each view has `.col-lg-9` main and `.col-lg-3` side columns |
| Toolbar 0.1.4 | Passed | `Save & Close` text is absent in `llmstxt`, `llmsfull`, and `llmsjson`; toolbar keeps Save, Generate Files, Versions, Cancel |
| llms-full save/generate 0.1.4 | Passed | `llmsfull` save returned success; generate wrote `/llms.txt`, `/llms-full.txt`, and `/llms.json`; root file status became in-sync |
| Frontend after 0.1.4 update | Passed | `/llms.txt`, `/llms-full.txt`, and `/llms.json` return `200 OK`; `/llms-full.txt` contains `WTLLMS-FULL-2026-06-16` |
| Version alignment 0.1.5 | Passed | package, component, plugin manifests, `.webtolk/build/*.json`, and `scripts/build-package.ps1` all use `0.1.5` |
| PHP lint changed 0.1.5 views | Passed | `php -l` reports no syntax errors for `DocumentEditView`, `Llmstxt`, `Llmsfull`, and `Llmsjson` view classes |
| Package content 0.1.5 | Passed | `.packages/package-final-e8a0f7f3/pkg_wtllms_0.1.5.zip` contains component admin view classes, language file, package manifest, and plugin payload |
| Browser package update 0.1.5 | Passed | Joomla administrator installer upload returned `Установка компонента успешно завершена.` |
| Installed extensions 0.1.5 | Passed | CLI list: component id 386 version `0.1.5` enabled, plugin id 387 version `0.1.5` installed disabled, package id 388 version `0.1.5` enabled |
| Preview toolbar mapping 0.1.5 | Passed | `llmstxt`, `llmsfull`, and `llmsjson` each render `toolbar-preview` text `Просмотреть` with correct `href`, `target="_blank"`, and `rel="noopener noreferrer"` |
| Frontend preview targets 0.1.5 | Passed | `/llms.txt` HTTP `200` text/plain; `/llms-full.txt` HTTP `200` text/plain; `/llms.json` HTTP `200` application/json |
| Main field parent stack 2026-06-17 | Passed | `parentclass="stack"` is present on `llms_txt`, `llms_full_txt`, `json_header`, `json_sections`, and `json_footer` in source and both package form XML copies |
| XML parse after parent stack 2026-06-17 | Passed | PowerShell XML parse passed for `administrator/components/com_wtllms/forms/document.xml`, `pkg_wtllms/com_wtllms/admin/forms/document.xml`, and `pkg_wtllms/com_wtllms/admin/forms/forms/document.xml` |
| PhpStorm XML inspection after parent stack 2026-06-17 | Passed | PhpStorm `get_file_problems(errorsOnly=true)` returned no errors for all three edited form XML files |
| Package build 0.1.6 | Passed | `.packages/package-final-33c3ecb9/pkg_wtllms_0.1.6.zip` created; SHA256 `BFC11A1DF023DCFD009D1E3A067BB9F8F617C2EBEE1519ED26533C50CE6FAABF` |
| Package content 0.1.6 | Passed | archive contains flat child directories, package/component/plugin manifests, and `com_wtllms/admin/forms/document.xml` with five `parentclass="stack"` fields |
| Browser package update 0.1.6 | Passed | Joomla administrator installer returned success message `Установка компонента успешно завершена.` |
| Installed extensions 0.1.6 | Passed | CLI list: component id 386 version `0.1.6` enabled, plugin id 387 version `0.1.6` installed disabled, package id 388 version `0.1.6` enabled |
| Installed form XML 0.1.6 | Passed | installed `administrator/components/com_wtllms/forms/document.xml` parses as XML and contains `parentclass="stack"` for `llms_txt`, `llms_full_txt`, `json_header`, `json_sections`, and `json_footer` |
| Admin form DOM after 0.1.6 | Passed | `llmstxt`, `llmsfull`, and `llmsjson` views open; expected fields render and `.stack` wrappers are present |
| Frontend after 0.1.6 update | Passed | `/llms.txt`, `/llms-full.txt`, and `/llms.json` return HTTP `200` with expected content types |
| Version alignment 0.1.7 | Passed | package, component, plugin manifests, `.webtolk/build/*.json`, and `scripts/build-package.ps1` all use `0.1.7` |
| PHP lint changed 0.1.7 view | Passed | `php -l` reports no syntax errors for source and package `DocumentEditView.php` |
| XML parse after 0.1.7 form change | Passed | source and package payload form XML files parse as XML |
| Removed toolbar/form UI guards 0.1.7 | Passed | no `hidemainmenu`, `document.cancel`, `ToolbarHelper::cancel`, `last_generation_result`, or `COM_WTLLMS_FIELD_LAST_GENERATION_RESULT_LABEL` remains in the UI surface paths |
| Package build 0.1.7 | Passed | `.packages/package-final-fb3c392b/pkg_wtllms_0.1.7.zip` created; SHA256 `BAEF4CF448492C1E5BD672F2FF1E72986CDCAB1F44229A1A7BAF0C81BD86037B` |
| Package content 0.1.7 | Passed | archive contains version `0.1.7`, package component manifest `files folder="admin"`, submenu entries, no `last_generation_result` form field, and no `Cancel` toolbar code |
| Browser package update 0.1.7 | Passed | package upload submitted through Joomla browser installer; CLI installed metadata shows `0.1.7` for component/plugin/package |
| Admin menu after 0.1.7 | Passed | `llmstxt`, `llmsfull`, and `llmsjson` each show the Joomla main admin menu and `WT LLMs` submenu |
| Toolbar after 0.1.7 | Passed | `Отменить` is not visible; RegularLabs `Очистить кэш` toolbar button is not visible in all three views |
| Generation field after 0.1.7 | Passed | `Last Generation Result` field and label are absent; `Last Generated At` remains present in all three views |
| Version alignment 0.1.8 | Passed | package, component, plugin manifests, `.webtolk/build/*.json`, and `scripts/build-package.ps1` all use `0.1.8` |
| XML parse after 0.1.8 form grouping | Passed | source and package payload form XML files parse as XML |
| Form grouping source guard 0.1.8 | Passed | all three form XML copies contain `groupByFieldset="true"`, `section_meta`, `section_links`, `link_target`, and `link_title`; old subform `col-md-4` / `col-md-12` classes are absent |
| Package build 0.1.8 | Passed | `.packages/package-final-cdbbb7d8/pkg_wtllms_0.1.8.zip` created; SHA256 `973871838100A8629A5DF42196817803A0A62D0A39BEA8C8D25264D7D4C97037` |
| Package content 0.1.8 | Passed | extracted archive contains version `0.1.8`, both `groupByFieldset` subforms, requested fieldsets, language keys, and final cache-cleaner toolbar hiding selector |
| Browser package update 0.1.8 | Passed | package upload submitted through Joomla browser installer; CLI installed metadata shows `0.1.8` for component/plugin/package |
| Installed code 0.1.8 | Passed | installed form XML and `DocumentEditView.php` on `joomla.local` contain the final `0.1.8` changes; Joomla cache cleaned |
| llmsjson subform DOM after 0.1.8 | Passed | `llmsjson` renders two `section-byfieldsets` layouts; `Section`, `Links`, `Link Target`, and `Link Title` are visible; section/link field names remain present |
| Toolbar/menu retention after 0.1.8 | Passed | `Отменить` and RegularLabs `Очистить кэш` toolbar buttons are not visible; Joomla admin menu remains visible; `Last Generation Result` remains absent; `Last Generated At` remains present |
| Package build 0.1.9 | Passed | `.packages/package-final-d7d52b00/pkg_wtllms_0.1.9.zip` exists with SHA256 `C67986B2F56230E7A37C265D0D5F21609507B8B3A6D75B2F66C84B73F261DD9B` |
| Package content 0.1.9 | Passed | Archive contains profile/intent/page admin MVC files, API controllers, JSON/schema services, component logger, SQL update `0.1.9.sql`, and `plg_webservices_wtllms` |
| Browser package update 0.1.9 | Blocked | `joomla.local` returns HTTP 503 before Joomla handles the request; OSPanel PHP-8.3 FastCGI cannot bind/listen on `127.0.1.39:9000` |
| Runtime/API verification 0.1.9 | Blocked | Admin UI, generation, frontend `/llms.json`, REST/API, and schema descriptor checks are pending until the Joomla stand is restored |
| Package build corrected 0.1.9 | Passed | `.packages/package-final-36e6646e/pkg_wtllms_0.1.9.zip` exists with SHA256 `3197C85D19F8F9716C5CAC5A1CC5DB6475F7E23D9C629458F002C0676528975A` |
| Browser package update corrected 0.1.9 | Passed | Joomla administrator installer returned `Установка компонента успешно завершена.` |
| Installed extensions corrected 0.1.9 | Passed | Component, package, and both plugins are installed as `0.1.9`; `PLG_WEBSERVICES_WTLLMS` was enabled through Joomla plugin edit UI |
| Nested llms.json admin menu | Passed | DB shows `Profile`, `Intents`, and `Canonical Pages` as level `3` children with `parent_id` equal to the `llms.json` menu item id; browser left menu shows them under `llms.json` |
| Profile form hides site/language | Passed | Browser DOM has no `#jform_site`, no `#jform_language`, and no `Site URL` text |
| Profile save auto-fills site/language | Passed | Saving profile through browser writes `site` as `http://joomla.local` and `language` as `*` in `#__wtllms_profiles` |
| Profile Name hint and empty default | Passed | Corrected package `.packages/package-final-5c08b485/pkg_wtllms_0.1.9.zip` installed through browser; `#jform_profile_name` placeholder is `По умолчанию - имя сайта`; saving an empty value stores `WebTolk Local Test`, matching Joomla `sitename` |
| Profile Description hint and empty default | Passed | Corrected package `.packages/package-final-00f206bd/pkg_wtllms_0.1.9.zip` installed through browser; `#jform_profile_description` placeholder is `По умолчанию - описание сайта`; saving an empty value stores Joomla `MetaDesc`; current stand has empty `MetaDesc`, so the stored value is empty |
| Schema.org / Same As ordering and showon | Passed | Corrected package `.packages/package-final-60be175e/pkg_wtllms_0.1.9.zip` installed through browser; XML has `use_schema_org` before `same_as`; browser DOM shows `Same As URLs` visible for `No`, hidden for `Yes`, and visible again after switching back to `No` |
| Intents and pages list views use Joomla main-card | Passed | Corrected package `.packages/package-final-b2f8b6e8/pkg_wtllms_0.1.9.zip` installed through browser; SHA256 `61A49B827C535B89BC3187ECC97488E2E312E84D90E8EE21743A81703126A161`; `view=intents` and `view=pages` each have `.main-card table.table` in installed DOM |
| Offices field uses plain repeatable subform | Passed | Corrected package `.packages/package-final-03431766/pkg_wtllms_0.1.9.zip` installed through browser; SHA256 `6A734418EFD8D8AB4339E051C64D4D34C6B23794756051258E0E0CDB90A24BB5`; installed `view=profile` has `subform-repeatable-wrapper subform-layout`, no `subform-table-layout`, no `<table>`, and adding an office creates `div.subform-repeatable-group` |
| Contacts Page menu item/manual mode and Fallback Behavior hint | Passed | Corrected package `.packages/package-final-66a6c171/pkg_wtllms_0.1.9.zip` installed through browser; SHA256 `FD0C8E92BF569D28C3FAE31079D6CE64678A38D4E8752AEAC08DB1F4A6FBAACD`; profile DOM shows switcher, menuitem field, manual URL field, and fallback placeholder; `showon` toggles menu/manual fields; menu mode with Itemid `113` generates `contacts.primary_url=http://joomla.local/joomshopping`; manual mode generates `contacts.primary_url=https://example.com/manual-contacts`; stand was returned to menu mode |
| Browser admin login 2026-06-22 | Passed | Playwright logged into `http://joomla.local/administrator` as `codex`; `option=com_wtllms` opened `llms.txt - WebTolk Local Test - Панель управления` |
| Browser `llmstxt` view 2026-06-22 | Passed | `view=llmstxt` renders toolbar, `Generate Files`, `Просмотреть`, and `jform[llms_txt]`; root-file drift message is visible |
| Browser `llmsfull` view 2026-06-22 | Passed | `view=llmsfull` renders toolbar, `Generate Files`, `Просмотреть`, and `jform[llms_full_txt]`; root-file drift message is visible |
| Browser `llmsjson` view 2026-06-22 | Passed | `view=llmsjson` renders `jform[json_header]`, `jform[json_sections]`, `Generate Files`, and `Просмотреть` |
| Browser profile view 2026-06-22 | Passed | `view=profile` hides `#jform_site` and `#jform_language`; `Profile Name` placeholder is `По умолчанию - имя сайта`; `Profile Description` placeholder is `По умолчанию - описание сайта`; `Fallback Behavior` placeholder is present; `contacts_use_menu_item=1`, `contacts_menu_item=113`, manual URL hidden; Offices uses plain repeatable wrapper without table layout |
| Browser intents/pages list views 2026-06-22 | Passed | `view=intents` and `view=pages` both render `.main-card table.table` and the `Создать` toolbar button |
| Browser generate files 2026-06-22 | Passed | DOM-click fallback on `Generate Files` from `view=llmsjson` returned Joomla success message: generated `llms.txt`, `llms-full.txt`, and `llms.json` |
| Frontend root files after browser generation 2026-06-22 | Passed | `/llms.txt` HTTP `200` `text/plain`; `/llms-full.txt` HTTP `200` `text/plain`; `/llms.json` HTTP `200` `application/json`, `generated_at=2026-06-22`, `contacts.primary_url=http://joomla.local/joomshopping` |
| REST Basic Auth setup 2026-06-22 | Passed | `plg_api-authentication_basic`, `plg_api-authentication_token`, and `plg_webservices_wtllms` are enabled; unauthenticated REST requests logged `tokenfailure`, while Basic Auth `codex:codexcodexcodex` succeeded |
| REST schema descriptor 2026-06-22 | Passed with risk | `GET /api/index.php/v1/wtllms/schema` with Basic Auth returned HTTP `200` and valid schema descriptor body with `rest_api` routes; response header was `Content-Type: text/html; charset=UTF-8` instead of `application/json` |
| REST JSON preview 2026-06-22 | Passed with risk | `GET /api/index.php/v1/wtllms/json` with Basic Auth returned HTTP `200` and valid JSON body matching generated profile/geo/contact data; response header was `Content-Type: text/html; charset=UTF-8` |
| REST profile read/write/restore 2026-06-22 | Passed with risk | `GET /profile` returned profile row; `PATCH /profile` updated `fallback_behavior`, follow-up `GET` confirmed the change, and a second `PATCH` restored the previous empty value; response headers were `text/html` while bodies were valid JSON |
| REST intents CRUD cleanup 2026-06-22 | Passed with risk | `POST /intents` created id `2`; `PATCH /intents/2` updated title/priority/notes; `GET /intents` confirmed updated data; `DELETE /intents/2` succeeded; DB cleanup check found `0` rows for `codex_api_20260622_intent`; REST response headers were `text/html` while bodies were valid JSON |
| REST canonical pages CRUD cleanup 2026-06-22 | Passed with risk | `POST /pages` created id `1`; `PATCH /pages/1` updated title/priority/summary; `GET /pages` confirmed updated data; `DELETE /pages/1` succeeded; DB cleanup check found `0` rows for `codex_api_20260622_page`; REST response headers were `text/html` while bodies were valid JSON |
| Component log evidence 2026-06-22 | Passed | `administrator/logs/com_wtllms.php` records browser generation, REST intent save/delete, REST canonical page save/delete, and REST profile update entries from `2026-06-22T04:21:50+00:00` through `2026-06-22T04:25:43+00:00` |
| PhpStorm MCP assurance support 2026-06-22 | Passed with limitation | PhpStorm MCP indexed API controllers, forms, webservices plugin, and `ComponentLogService`; `list_database_connections` returned no configured DB connections, so DB verification used read-only MariaDB CLI fallback |
| PHP lint edit template layout correction 2026-06-22 | Passed | `php -l` passed for source `profile/edit.php`, `intent/edit.php`, `page/edit.php`, and `_document_edit.php` after removing edit-form `.main-card` wrappers |
| PhpStorm MCP edit template inspection 2026-06-22 | Passed with weak warnings | PhpStorm `get_file_problems` found no errors in the four source edit templates; reported existing weak warnings for duplicated template fragments and redundant casts only |
| Source/package `main-card` guard 2026-06-22 | Passed | `rg` found `main-card` only in `intents/default.php` and `pages/default.php` source/package list templates; edit templates contain `fieldset class="options-form"` without `.main-card` |
| Package rebuild edit layout correction 2026-06-22 | Passed | `.packages/package-final-3bc2d8e1/pkg_wtllms_0.1.9.zip` created; SHA256 `AD3010CA9F8F8FDCADDFBD464BCAC74BADF7CA24CD5B2C32F708A2C4E8D86EBC`; known Windows packager cleanup warning occurred after valid ZIP creation |
| Archive content guard edit layout correction 2026-06-22 | Passed | ZIP payload `profile/edit.php`, `intent/edit.php`, `page/edit.php`, and `_document_edit.php` contain `options-form` and no `main-card`; list template payload keeps `main-card` |
| Browser package update edit layout correction 2026-06-22 | Passed with installer-note | Browser installer upload of `.packages/package-final-3bc2d8e1/pkg_wtllms_0.1.9.zip` showed `Установка компонента успешно завершена.`; a later repeated submit state also showed the empty-file warning `Пожалуйста, выберите файл для загрузки.`, so installed code/DOM checks are retained as authority |
| Installed template guard edit layout correction 2026-06-22 | Passed | Installed `joomla.local` edit templates contain `fieldset class="options-form"` and no `.main-card`; installed extension metadata remains `0.1.9` for component, package, system plugin, and webservices plugin |
| Browser DOM edit layout correction 2026-06-22 | Passed | Installed `view=profile` has `mainCards=0`, `fieldsets=4`, `fieldsetsInsideMainCard=0`; installed `view=llmsjson` has `mainCards=0`, `fieldsets=3`, `fieldsetsInsideMainCard=0` |
| Browser DOM list main-card retention 2026-06-22 | Passed | Installed `view=intents` and `view=pages` each have `mainCards=1`, `tableInMainCard=true`, and `editFieldsetsInsideMainCard=0` |
| Version alignment 0.1.10 | Passed | package, component, system plugin, webservices plugin manifests, `.webtolk/build/*.json`, and `scripts/build-package.ps1` all use `0.1.10` |
| Local Joomla API/source review 0.1.10 | Passed | local Joomla 6.1 source and docs were used for `Joomla\Filesystem\File`, `MenuItem`, `menuitem` form field, `Uri::root()`, and application menu access decisions |
| PHP lint 0.1.10 changed files | Passed | `php -l` passed for changed services, models, table, installer script, and package API controllers |
| XML parse 0.1.10 forms/manifests | Passed | document/profile/page form XML and package/component/plugin manifests parsed successfully |
| Deprecated/raw API guard 0.1.10 | Passed | no `Joomla\CMS\Filesystem`, `file_put_contents`, `source_type`, `COM_WTLLMS_FIELD_SOURCE_TYPE`, or `OPTION_CUSTOM_URL` remains in active source/package paths |
| PhpStorm MCP inspections 0.1.10 | Passed with weak warnings | PhpStorm found no errors in changed form XML or core changed PHP files; only weak warnings for duplicated package/stage copies, unhandled Joomla exceptions, and existing duplicated fragments |
| Package build 0.1.10 | Passed | `.packages/package-final-4a1c94f7/pkg_wtllms_0.1.10.zip` and canonical `.packages/pkg_wtllms_0.1.10.zip` created; SHA256 `FF00D25042DCF7B05D100E783B535FE8B5CE84C73E2C0A7A253E9B173EDBD354` |
| Archive content guard 0.1.10 | Passed | ZIP contains `document.xml`, `page.xml`, `0.1.10.sql`, `DocumentModel.php`, `JsonBuilderService.php`, REST `PagesController.php`, version `0.1.10`, `Use Menu Item`, `menu_item_id`, and `Uri::root()`; no `source_type` or old package version remains |
| Browser package update 0.1.10 | Passed with installer-note | Browser installer upload of `.packages/package-final-4a1c94f7/pkg_wtllms_0.1.10.zip` showed `Установка компонента успешно завершена.`; installed metadata shows component, package, system plugin, and webservices plugin version `0.1.10`; Joomla also showed the known empty-file warning after submit state |
| Browser profile link switcher 0.1.10 | Passed | `view=profile` has `contacts_use_menu_item` switcher, visible menu item field value `113`, and hidden manual text field `contacts_primary_url` |
| Browser canonical page link switcher 0.1.10 | Passed | `view=page&layout=edit` has `Use Menu Item`, visible `menu_item_id` default `101`, and hidden manual `url` text field |
| Browser llms.json nested link switcher 0.1.10 | Passed | after adding a section and link row, DOM has no `source_type`, has `Use Menu Item`, visible `menu_item_id`, and hidden `custom_url` text field inside the nested link subform |
| REST Basic Auth link data 0.1.10 | Passed with MIME note | Basic Auth `codex:codexcodexcodex` created manual-relative and menu-item canonical pages, patched profile contacts to a relative manual URL, generated JSON, then cleaned up test rows and restored profile mode |
| Frontend generated URL normalization 0.1.10 | Passed | `/llms.json` generated `http://joomla.local/codex-contacts-20260622`, `http://joomla.local/codex-relative-20260622`, and menu URL `http://joomla.local/joomshopping`; after cleanup final JSON has `contact=http://joomla.local/joomshopping` and no test pages |
| REST MIME recheck 0.1.10 | Observed external contract risk | REST bodies are valid JSON and HTTP `200`, but Basic Auth responses still report `Content-Type: text/html; charset=UTF-8`; no Joomla core edit is in scope for this extension task |
| PhpStorm MCP inspections 0.1.11 | Passed with weak warnings | PhpStorm found no XML errors in plugin manifests/package manifest/form XML and no blocking PHP errors in changed service/model/API/plugininfo files; `PlugininfoField` reports only template-shape weak warnings |
| PHP lint 0.1.11 changed PHP | Passed | `php -l` passed for changed component models/services, package API controllers, and both plugin `PlugininfoField.php` files |
| XML parse 0.1.11 changed XML | Passed | component forms, plugin manifests, and package manifest parsed as XML |
| Language key parity 0.1.11 | Passed | English/Russian key-set comparison passed for component `.ini`/`.sys.ini`, system plugin `.ini`/`.sys.ini`, and webservices plugin `.ini`/`.sys.ini` |
| Plugininfo archive content 0.1.11 | Passed | ZIP contains both `src/Fields/PlugininfoField.php` files, `addfieldprefix`, `type="Plugininfo"`, and plugin description constants in en-GB/ru-RU |
| Package build 0.1.11 | Passed with known cleanup warning | `.packages/package-final-030380a8/pkg_wtllms_0.1.11.zip` and canonical `.packages/pkg_wtllms_0.1.11.zip` created with SHA256 `69D85B5BBE4E9EBCF54DF47E67F43BE4ED9D416E117C3BCA72124126912F5F67`; packager emitted the known post-ZIP Windows cleanup warning |
| WebTolk/monument guard 0.1.11 | Passed with template exception | no monument references and no WebTolk metadata remain in active source/package surfaces; `web-tolk.ru` remains only inside copied `PlugininfoField` template as requested |
| PhpStorm MCP inspections 0.1.20 | Passed | no errors in source REST `DocumentController.php` and webservices `Wtllms.php` after adding generate routes |
| PHP lint 0.1.20 changed files | Passed | `php -l` passed for source/package REST controller and webservices route files |
| Package build 0.1.20 | Passed with known cleanup warning | `.packages/package-final-2eba9e1d/pkg_wtllms_0.1.20.zip` and canonical `.packages/pkg_wtllms_0.1.20.zip` created with SHA256 `A459C358D34FE6C3662F6DB49288AE56E59B584FED7DF796FC020A1EB4A892E4`; packager emitted the known post-ZIP Windows cleanup warning |
| Browser package update 0.1.20 | Passed with installer-note | browser installer showed `Установка компонента успешно завершена.`; installed metadata shows component, package, system plugin, and webservices plugin version `0.1.20`; Joomla also showed the known stale empty-file warning after submit state |
| REST llms.txt generate 0.1.20 | Passed | Basic Auth `POST /api/index.php/v1/wtllms/llms.txt/generate` returned `success=true`, `id=1`, path `E:\OSPanel\home\joomla.local\public/llms.txt`, and `bytes=221`; frontend `/llms.txt` starts `# REST owner check 2026-06-22` |
| REST llms.json generate 0.1.20 | Passed | Basic Auth `POST /api/index.php/v1/wtllms/llms.json/generate` returned `success=true`, `id=1`, path `E:\OSPanel\home\joomla.local\public/llms.json`, and `bytes=4065`; frontend `/llms.json` passed `json_decode` and has `profile.name=Demo AI Services` |
| REST schema generate routes 0.1.20 | Passed | Basic Auth `GET /api/index.php/v1/wtllms/schema` includes `llms_txt_generate` and `llms_json_generate` |
| PhpStorm MCP inspections 0.1.21 | Passed | no errors in source REST `JsonController.php`, `SchemaDescriptorService.php`, and webservices `Wtllms.php` after adding the AI-agent schema endpoint |
| PHP lint 0.1.21 changed files | Passed | `php -l` passed for source/package REST controller, schema service, and webservices route files |
| Package build 0.1.21 | Passed with known cleanup warning | `.packages/package-final-a5dace7e/pkg_wtllms_0.1.21.zip` and canonical `.packages/pkg_wtllms_0.1.21.zip` created with SHA256 `0BD921CC0B1BF8D65DA5FDCF669D66095BEC385BBE3BFB5ED10E980BD03CACEA`; packager emitted the known post-ZIP Windows cleanup warning |
| Browser package update 0.1.21 | Passed with installer-note | browser installer showed `Установка компонента успешно завершена.`; installed metadata shows component, package, system plugin, and webservices plugin version `0.1.21`; Joomla also showed the known stale empty-file warning after submit state |
| REST llms.json AI-agent schema 0.1.21 | Passed with MIME note | Basic Auth `GET /api/index.php/v1/wtllms/llms.json/schema` returned HTTP `200` and valid JSON with `profile_fields`, `intent_fields`, `canonical_page_fields`, `workflow`, and `quality_rules_for_agents`; header still reports `Content-Type: text/html; charset=UTF-8` as in prior REST endpoints |
| REST generic schema route pointer 0.1.21 | Passed | Basic Auth `GET /api/index.php/v1/wtllms/schema` includes `llms_json_schema` as `/api/index.php/v1/wtllms/llms.json/schema` |
| Public REST llms.json AI-agent schema 0.1.22 | Passed | unauthenticated `GET /api/index.php/v1/wtllms/llms.json/schema` returns valid JSON with `profile_fields`, `intent_fields`, `canonical_page_fields`, `workflow`, and `quality_rules_for_agents` |
| REST auth boundary 0.1.22 | Passed | unauthenticated `GET /api/index.php/v1/wtllms/schema` remains blocked, confirming only `llms.json/schema` was made public |
| PHP lint 0.1.23 changed files | Passed | `php -l` passed for source/package `TxtBuilderService.php`, `JsonBuilderService.php`, `DocumentModel.php`, and REST `DocumentController.php` |
| PhpStorm MCP inspections 0.1.23 | Passed | no errors in source `TxtBuilderService.php`, `JsonBuilderService.php`, and `DocumentModel.php` |
| XML/version guards 0.1.23 | Passed | component config/manifests parsed as XML; active manifests/build configs/scripts use `0.1.23`; no active `0.1.22` remains |
| Package build 0.1.23 | Passed with wrapper note | direct packager CLI created `.packages/package-final-direct-0.1.23d/pkg_wtllms_0.1.23.zip`; SHA256 `75EC7AA99CBFFAB2514DC1E39EDEB5AE5B3E0E7B62B0707B4BB59729C95BFA09`; project wrapper hung before creating ZIP and was bypassed |
| Browser package update 0.1.23 | Passed | browser installer showed `Установка компонента успешно завершена.` for the final `0.1.23` package |
| Installed metadata 0.1.23 | Passed | Joomla CLI shows `COM_WTLLMS`, `PKG_WTLLMS`, `PLG_SYSTEM_WTMDSITEALTERNATEVERSION`, and `PLG_WEBSERVICES_WTLLMS` version `0.1.23` |
| REST llms.txt generate 0.1.23 | Passed | Basic Auth `POST /api/index.php/v1/wtllms/llms.txt/generate` returned success, `id=1`, `bytes=1848`; frontend `/llms.txt` includes profile quote, generated profile sections, and links to `llms-full.txt` and `llms.json` |
| REST llms.json generate 0.1.23 | Passed | Basic Auth `POST /api/index.php/v1/wtllms/llms.json/generate` returned success, `id=1`, `bytes=4257`; frontend `/llms.json` passed `json_decode` and contains `ai_files.llms_full_txt` |
| Browser generate all files 0.1.23 | Passed | browser administrator `Generate Files` from `view=llmsfull` generated all three root files and changed `llms-full.txt` status to in sync |
| Frontend llms-full cross-links 0.1.23 | Passed | frontend `/llms-full.txt` includes shared profile sections and links to `llms.txt` and `llms.json` |
| Public schema regression 0.1.23 | Passed | unauthenticated `/api/index.php/v1/wtllms/llms.json/schema` returns valid JSON and includes `ai_files`; unauthenticated `/api/index.php/v1/wtllms/schema` remains blocked |
| PHP lint 0.1.24 changed files | Passed | `php -l` passed for source/package REST `ProfileController.php` and source/package installer `script.php` |
| PhpStorm MCP build check 0.1.24 | Passed with limited diagnostics | PhpStorm build action returned success for changed PHP files; project reports limited build diagnostics |
| Package build 0.1.24 | Passed with wrapper note | direct packager CLI created `.packages/package-final-direct-0.1.24c/pkg_wtllms_0.1.24.zip`; SHA256 `6FC48BC2686BCA5990FDB6A21B2E47AF257D2F4B8D175794079C416AFE5976DC`; `scripts/build-package.ps1` remains bypassed after prior hang |
| Browser package reinstall 0.1.24 | Passed with partial-state note | previous failed `0.1.24b` left a partial component; browser uninstall completed with expected warnings, then browser install of `0.1.24c` completed and installed metadata shows component/package/plugins at `0.1.24` |
| Admin menu order 0.1.24 | Passed | Joomla admin menu rows show Profile first at level 2 under WT LLMs, then `llms.txt`, `llms-full.txt`, and `llms.json`; `Intents` and `Pages` remain level 3 under `llms.json` |
| Profile info block 0.1.24 | Passed | browser profile view shows `.wtllms-view-info` before `form#adminForm` and explains Profile data is shared by `llms.txt`, `llms-full.txt`, and `llms.json` |
| REST same_as normalization 0.1.24 | Passed | Basic Auth `PATCH /api/index.php/v1/wtllms/profile` with `same_as` array stored newline-separated text; REST GET and browser textarea show text, not JSON array |
| PHP lint 0.1.27 changed files | Passed | `php -l` passed for `PublicUrlService.php`, `JsonBuilderService.php`, `TxtBuilderService.php`, administrator `DocumentModel.php`, and API `DocumentModel.php` |
| Package build 0.1.27 | Passed with known cleanup warning | direct packager CLI created `.packages/package-final-direct-0.1.27/pkg_wtllms_0.1.27.zip`; SHA256 `2593DB397167AE68357748193CC847A4706D522D29C5FB30F7E012DDDBF580FE`; the shared packager still emitted the known post-ZIP Windows cleanup warning |
| Browser package update 0.1.27 | Passed | browser installer showed `Установка компонента успешно завершена.` for the final `0.1.27` package |
| Installed metadata 0.1.27 | Passed | Joomla CLI shows `COM_WTLLMS`, `PKG_WTLLMS`, `PLG_SYSTEM_WTMDSITEALTERNATEVERSION`, and `PLG_WEBSERVICES_WTLLMS` version `0.1.27` |
| Admin generate all files 0.1.27 | Passed | administrator `Generate Files` now reports public `http://joomla.local/llms.txt`, `http://joomla.local/llms-full.txt`, and `http://joomla.local/llms.json` |
| REST document read contract 0.1.27 | Passed | Basic Auth `GET /api/index.php/v1/wtllms/document` returns `id`, file fields, `modified`, and `last_generated_at`, and no longer includes `last_generation_result` |
| REST document generate contract 0.1.27 | Passed | Basic Auth `POST /api/index.php/v1/wtllms/document/generate` returns public URLs under `data.paths` and no longer includes `last_generation_result` |
| Public ai_files URLs 0.1.27 | Passed | frontend `/llms.json` contains public `ai_files` URLs for `llms.txt`, `llms-full.txt`, and `llms.json` |
| Canonical page router smoke 0.1.27 | Passed | temporary page with `use_menu_item=1` and menu item `118` generated `canonical_pages[0].url = http://joomla.local/ru/materialy`, proving Joomla site router resolution from administrator context |
| Runtime cleanup 0.1.27 | Passed | temporary page `id=5` was deleted through REST and a sequential regenerate/fetch confirmed `/llms.json` returned to the baseline without `canonical_pages` |
| PHP lint llms-full stub slice 2026-06-23 | Passed | `php -l` passed for `DocumentEditView.php`, `Llmsfull/HtmlView.php`, `DocumentController.php`, `TxtBuilderService.php`, administrator `DocumentModel.php`, and API `DocumentModel.php` |
| REST writable fields llms-full stub slice 2026-06-23 | Passed | active API `DocumentModel` writable fields now contain only `llms_txt`; `llms_full_txt` manual writes are no longer part of the active REST save path |
| Package build llms-full stub slice 2026-06-23 | Passed with known cleanup warning | direct packager CLI created `.packages/package-final-direct-0.1.27-llmsfull-stub/pkg_wtllms_0.1.27.zip`; SHA256 `78F6FEA85CC1EF3261DE1F22A17266FCCEE7BBE76C3274AFC7499D893A21B05D`; the known post-ZIP Windows cleanup warning remained |
| Browser package update llms-full stub slice 2026-06-23 | Passed | Joomla browser installer returned `Установка компонента успешно завершена.` for the rebuilt `0.1.27` package |
| Installed metadata llms-full stub slice 2026-06-23 | Passed | Joomla CLI shows `COM_WTLLMS`, `PKG_WTLLMS`, `PLG_SYSTEM_WTMDSITEALTERNATEVERSION`, and `PLG_WEBSERVICES_WTLLMS` version `0.1.27` after install |
| Browser llmsfull placeholder slice 2026-06-23 | Passed | `view=llmsfull` renders the placeholder title/description, keeps `Просмотреть`, and no longer shows `Сгенерировать файлы` |
| Duplicate forms path removed 2026-06-28 | Passed | `com_wtllms/admin/forms/forms` no longer exists, `.webtolk/build/package.config.json` no longer excludes it, and active source/build search has no live `forms/forms` references outside historical `.webtolk` logs/artifacts |
| PHP lint main dashboard slice 2026-06-28 | Passed | `php -l` passed for `DisplayController.php`, `MainController.php`, `Main/HtmlView.php`, `DocumentModel.php`, and `tmpl/main/default.php` |
| Component manifest main menu slice 2026-06-28 | Passed | `wtllms.xml` parsed as XML and declares `COM_WTLLMS_MENU_MAIN` before `COM_WTLLMS_MENU_LLMS_JSON_PROFILE` |
| Package content main dashboard slice 2026-06-28 | Passed | `.packages/pkg_wtllms_0.1.27.zip` contains `admin/src/Controller/MainController.php`, `admin/src/View/Main/HtmlView.php`, and `admin/tmpl/main/default.php` |
| Installed files main dashboard slice 2026-06-28 | Passed | `administrator/components/com_wtllms/src/Controller/MainController.php`, `src/View/Main/HtmlView.php`, and `tmpl/main/default.php` exist on `joomla.local` after install |
| Installed menu order main dashboard slice 2026-06-28 | Passed | `#__menu` nested-set order for `com_wtllms` is `COM_WTLLMS_MENU_MAIN`, `COM_WTLLMS_MENU_LLMS_JSON_PROFILE`, `COM_WTLLMS_MENU_LLMS_TXT`, `COM_WTLLMS_MENU_LLMS_FULL_TXT`, `COM_WTLLMS_MENU_LLMS_JSON`, then nested `Intents`, `Pages`, `Import` |
| Root file metadata source main dashboard slice 2026-06-28 | Passed | live root files on `joomla.local` exist as `llms.txt` 491 bytes and `llms.json` 478 bytes with timestamp `2026-06-23 16:39:13`, matching the data source used by dashboard labels |
| PHP lint main dashboard layout refinement 2026-06-28 | Passed | `php -l` passed for updated `Main/HtmlView.php`, `DocumentModel.php`, and `tmpl/main/default.php` |
| Installed template guard main dashboard layout refinement 2026-06-28 | Passed | installed template contains `col-12 col-md`; installed view style contains `border-radius: 0` and `flex-direction: row`; installed view logic contains `COM_WTLLMS_MAIN_LLMS_FULL_FUTURE` placeholder handling |
| Installed template guard main dashboard button styling 2026-06-28 | Passed | installed template contains `btn-success`; installed view style contains `wtllms-dashboard-card-generate:hover` with `transform: none` and `box-shadow: none` |
| Installed template guard main dashboard custom CSS removal 2026-06-28 | Passed | installed `Main/HtmlView.php` contains no `addInlineStyle` or `getDashboardStyles`; installed template contains no `wtllms-dashboard` classes and uses Joomla/Bootstrap utility classes with `btn-success`, `container-fluid`, `row`, `col-12 col-md`, `card`, and `rounded-0` |
| Installed template guard main dashboard placeholder opacity 2026-06-28 | Passed | installed template contains no `bg-light` on the non-clickable placeholder card and now uses the same `card rounded-0 shadow-sm h-100` surface with conditional `opacity-50` |
| Installed template guard main dashboard btn-success text 2026-06-28 | Passed | source, packaged, and installed templates replace the top button inner `h4 mb-0` and `.small` spans with plain `span` plus `<small>`, so the text now inherits standard `btn-success` styling |
| Installed guard toolbar generate main only 2026-06-28 | Passed | source, packaged, and installed `DocumentEditView.php` contain no `document.generate` or `allowGenerate`; source and installed dashboard template still contain `task=main.generate` |
| Remote demo-j5 WT LLMs REST fill 2026-07-01 | Passed with product limitation | `demo-j5.web-tolk.ru` was authenticated with standard Joomla credentials; disabled `Web Services - WT LLMs` plugin id `809` was enabled through core REST; public crawl/API scan found 32 public HTML pages, 12 menu items, 8 content categories, 400 articles, and 2 contacts; WT LLMs REST now stores 9 intents and 23 canonical pages |
| Remote demo-j5 AI file generation 2026-07-01 | Passed with known stub | administrator dashboard `view=main` generated `llms.txt`, `llms-full.txt`, and `llms.json`; public checks returned HTTP `200`; `llms.json` parsed as UTF-8 JSON with `profile.name=WebTolk Demo site`, 9 intents, 23 canonical pages, and public `ai_files`; `llms-full.txt` remains the active technical stub by design |

## Tooling Gaps
- Shared packager creates valid ZIP files on Windows but exits non-zero during cleanup because just-zipped staging files remain locked. `scripts/build-package.ps1` treats that case as non-fatal only when the expected ZIP exists, then uses unique output directories.
- Joomla CLI `extension:install` on the fallback Windows stand can fail on `InstallerHelper::cleanupInstall()` even for valid archives; browser installer was used for definitive install/update verification.
- Direct installer API helper for the `0.1.2` unpacked folder failed in this stand with a cache permission warning and `Class "Joomla\Plugin\Extension\Finder\Extension\Finder" not found`; browser installer succeeded and installed all WT LLMs extensions as `0.1.2`.
- Serena was activated and instructions loaded, but symbol extraction reported `Active languages: []`; PhpStorm MCP and targeted shell reads were used for source inspection fallback.
- Direct popup-click verification for `0.1.5` was attempted after DOM verification, but Playwright MCP transport closed while handling the popup. DOM anchor attributes and HTTP target checks are the retained evidence.
- Playwright screenshot capture for `0.1.6` timed out after font loading; DOM/runtime evidence was retained instead.
- Playwright lost one execution context during `0.1.7` installer submit navigation; installed metadata and post-install browser checks passed.
- Playwright lost execution context during `0.1.8` installer submit navigation; installed metadata, installed-code checks, and post-install browser DOM checks passed.
- During `0.1.23`, `scripts/build-package.ps1` created empty output directories and did not produce a ZIP before interruption. Direct `php E:\.agents\tools\phing-packager\bin\packager.php package --config=.webtolk\build\package.config.json --output-dir=<absolute project .packages dir>` completed in seconds and produced the verified ZIP.
- During `0.1.23`, Playwright regular button clicks on the Joomla login submit button timed out waiting for element stability; `browser_run_code` with forced click logged in successfully and the browser installer path was retained.

## 2026-07-09 Package Installer Script Assurance
- Package installer template adaptation: Passed. Root `script.php` comes from global catalog `joomla-branded-extension-classes` template `installer-script`, adapted to `PKG_WTLLMS`, `Joomla 5.0.0`, `PHP 8.1.0`, and no package-level plugin auto-enable.
- Package manifest scriptfile: Passed. Source and packaged `pkg_wtllms.xml` contain `<scriptfile>script.php</scriptfile>`.
- Package installer archive guard: Passed. `.packages/pkg_wtllms_1.0.0.zip` SHA256 `3F9EB3DE9384B05FA46723653DCFC1B910B6B5B14BC3C144F3588A6231DAC377` contains root `script.php`, both package sys language files, no forbidden local entries, and `92` archive entries.
- PHP lint package installer script: Passed. `php -l script.php` returned no syntax errors.

## 2026-07-09 Post-Install Copy Assurance
- EN post-install copy mentions structured AI data, generated public files, the protected REST API, and the public schema endpoint: Passed.
- RU post-install copy mentions structured AI data, generated public files, the protected REST API, and the public schema endpoint: Passed.
- Scope is text-only: no installer PHP logic, manifest, or package version changed in this slice: Passed.

## 2026-07-09 Documentation Screenshot Cases
| Case | Status | Evidence |
| --- | --- | --- |
| RU component dashboard screenshot | Passed | `.webtolk/artifacts/assurance/screenshots/2026-07-09-public-release/ru-RU/component-main-dashboard-ru-RU.png`; runtime title `WT LLMs: дашборд`; PNG header `1920x1080` |
| RU component profile top/bottom screenshots | Passed | `.webtolk/artifacts/assurance/screenshots/2026-07-09-public-release/ru-RU/component-profile-top-ru-RU.png` and `component-profile-bottom-ru-RU.png`; runtime scroll height `1234`; bottom capture reached `scrollY=154` |
| RU component pages top/bottom screenshots | Passed | `.webtolk/artifacts/assurance/screenshots/2026-07-09-public-release/ru-RU/component-pages-top-ru-RU.png` and `component-pages-bottom-ru-RU.png`; runtime scroll height `1228`; bottom capture reached `scrollY=148` |
| RU plugin screenshot | Passed | `.webtolk/artifacts/assurance/screenshots/2026-07-09-public-release/ru-RU/plugin-settings-ru-RU.png`; runtime title `Плагины: Веб-сервисы - WT LLMs`; scroll height `1080` |
| EN component dashboard screenshot | Passed | `.webtolk/artifacts/assurance/screenshots/2026-07-09-public-release/en-GB/component-main-dashboard-en-GB.png`; runtime title `WT LLMs Dashboard`; PNG header `1920x1080` |
| EN component profile top/bottom screenshots | Passed | `.webtolk/artifacts/assurance/screenshots/2026-07-09-public-release/en-GB/component-profile-top-en-GB.png` and `component-profile-bottom-en-GB.png`; runtime scroll height `1228`; bottom capture reached `scrollY=148` |
| EN component pages top/bottom screenshots | Passed | `.webtolk/artifacts/assurance/screenshots/2026-07-09-public-release/en-GB/component-pages-top-en-GB.png` and `component-pages-bottom-en-GB.png`; runtime scroll height `1228`; bottom capture reached `scrollY=148` |
| EN plugin screenshot | Passed | `.webtolk/artifacts/assurance/screenshots/2026-07-09-public-release/en-GB/plugin-settings-en-GB.png`; runtime title `Plugins: Web Services - WT LLMs`; scroll height `1080` |
| Screenshot geometry guard | Passed | all canonical PNG files in the screenshot set parse as `1920x1080` via PNG IHDR inspection |

## 2026-07-09 Public Release Publication Cases
| Case | Status | Evidence |
| --- | --- | --- |
| SW JProjects project `118` saved unpublished with bilingual SEO fields | Passed | project save alert confirmed; category `Компоненты`, free download, RU/EN title/intro/full text/meta data persisted |
| SW JProjects screenshot slots filled from local artifact bundle | Passed | saved preview image paths resolve under `/images/swjprojects/projects/118/ru-RU/meta*.png` and `/images/swjprojects/projects/118/en-GB/meta*.png` |
| SW JProjects version `586` saved as `1.0.0` with uploaded public package | Passed | major/minor/patch recheck after save shows `1/0/0`; version page save alert confirmed |
| Public update server XML for WT LLMs | Passed with route caveat | `https://web-tolk.ru/component/swjprojects/jupdate?element=wtllms&debug=1` returns HTTP `200 application/xml`; body includes `<version>1.0.0</version>` and `version_id=586` |
| Public changelog XML for WT LLMs | Passed with route caveat | `https://web-tolk.ru/jchangelog?element=wtllms&debug=1` returns HTTP `200 application/xml`; non-debug URL remained `404` on `2026-07-09` |
| Rebuilt public package embeds update server and changelog URLs | Passed | rebuilt `pkg_wtllms.xml` inside `.packages/pkg_wtllms_1.0.0.zip` contains `<updateservers>` and `<changelogurl>`; SHA256 `D029F6C29B7AF6C23B101557A2A0EFCDF3AE98DA02BB72B6C913A9C305B9F184` |


## Checkpoint 2026-07-10T08:36:37+04:00 - llms-full stub cleanup

Executed: source search found only installer cleanup references; PHP `-l` passed for changed files and active payload; installed `hds5i_wtllms_documents` no longer has `llms_full_txt`, `json_header`, `json_sections`, `json_footer`, or `last_generation_result`; old history key count is `0`; old menu item count is `0`; obsolete installed `Llmsfull` folders and `/llms-full.txt` were removed; `git diff --check` passed with LF/CRLF warnings only.

Failures handled: normal `Remove-Item` on installed files failed with Windows `Access denied`; scoped elevated `Remove-Item -Force` succeeded.

Skipped: browser/package smoke, PHPStan, PHP-CS-Fixer.

## 2026-07-10 final assurance results

- PASS: `php -l` across `com_wtllms`, `plg_webservices_wtllms`, and `plg_system_wtmdsitealternateversion` returned no syntax errors.
- PASS: source grep returned no active old `Document*`, `document.xml`, `llmsfull`, `llms_full_txt`, `#__wtllms_documents`, `com_wtllms.document`, `/v1/wtllms/document`, `/llms.json/schema`, `CMSObject`, `JFactory`, `jexit()`, or `Session::checkToken` matches.
- PASS: archive `.packages/pkg_wtllms_1.0.0.zip` contains `LlmstxtModel`, `LlmstxtTable`, `GenerationService`, `llmstxt.xml`, and webservices plugin install SQL; old Document/Llmsfull paths are absent.
- PASS: clean Joomla install on `joomla.local` produced table `#__wtllms_llmstxt`, no `#__wtllms_documents`, columns exactly `id,asset_id,title,llms_txt,last_generated_at,created,created_by,modified,modified_by,checked_out,checked_out_time`, and only content type `com_wtllms.llmstxt`.
- PASS: public REST schema `GET /api/index.php/v1/wtllms/llmsjson/schema` returned HTTP 200 JSON; protected `GET /api/index.php/v1/wtllms/llmstxt` returned HTTP 401 unauthenticated.
- NOTE: shared packager still returns a Windows cleanup warning after ZIP creation; the produced ZIP is valid and leftover `.packages/.stage` was manually removed.

## 2026-07-10T19:55:51+04:00 - executed full local cycle cases
- PASS: package rebuild/hash/size: `.packages/pkg_wtllms_1.0.0.zip` SHA256 `1885C0540919227632F64308F074ADE6F3DAB0804A5BB90C8293E5E751929E96`, `109344` bytes.
- PASS: archive/root and component installer scripts linted and SQL-operation grep returned no matches.
- PASS: browser clean install created current extension rows, four WT tables, import columns, and only `com_wtllms.llmstxt` content type.
- PASS: browser update with same ZIP did not duplicate extension rows/content types.
- PASS: browser package uninstall removed extension rows, WT tables, WT content type, component/plugin directories, and package manifest.
- PASS: browser final reinstall restored package for functional checks.
- PASS: admin CRUD through form POSTs with CSRF tokens for profile, llmstxt, import, intents, pages; temporary intent/page rows cleaned.
- PASS: REST CRUD with `Accept: application/vnd.api+json`; schema 200 public, protected profile 401 without auth, authenticated singleton and list CRUD passed.
- PASS: admin `main.generate` updated `/llms.txt` and `/llms.json`; JSON parsed; `/llms-full.txt` returned 404.
- PASS: Markdown alternate query, Accept header, and advertised `/ru.md` returned `text/markdown` with frontmatter; plugin was restored disabled.
- PASS: active-source old-marker grep, `git diff --check`, PhpStorm inspections, and PHP lint for 60 files.

## 2026-07-11T11:24:00+04:00 - DebugErrorAwareTrait namespace move

- PASS: `php -l com_wtllms/admin/src/Trait/DebugErrorAwareTrait.php`.
- PASS: `php -l` for `ProfileModel`, `ImportModel`, `LlmstxtModel`, `IntentModel`, `IntentsModel`, `PageModel`, and `PagesModel`.
- PASS: grep guard confirms no `DebugErrorAwareTrait.php` remains under `com_wtllms/admin/src/Model` and every model imports `Webtolk\Component\Wtllms\Administrator\Trait\DebugErrorAwareTrait`.

## 2026-07-11T11:34:00+04:00 - PSR-12 boolean type aliases
- Static search:
g -n '\bboolean\b' com_wtllms plg_system_wtmdsitealternateversion plg_webservices_wtllms script.php; expected remaining hits only in SchemaDescriptorService public schema strings.
- Syntax: php -l over changed PHP files.
- Whitespace: git diff --check.

## 2026-07-11T15:27:49+04:00 - system plugin installer auto-enable assurance

| Check | Result | Evidence |
|---|---|---|
| Joomla knowledge loaded | Passed | Loaded `E:/.agents/platforms/joomla/platform.json`, local Joomla toolkit docs, Joomla 6.1.0 core, and Context7 Joomla coding standards reference. |
| PHP syntax: md-version plugin installer | Passed | `php -l plg_system_wtmdsitealternateversion/script.php`. |
| PHP syntax: admin-menu plugin installer | Passed | `php -l plg_system_wtllmsadminmenu/script.php`. |
| Plugin manifest XML parse | Passed | Both system plugin XML manifests parsed successfully after adding `<scriptfile>script.php</scriptfile>`. |
| Install-only guard | Passed | Packaged scripts call `enablePlugin()` from `install()` only; `update()` returns true without changing `#__extensions.enabled`. |
| Package rebuild | Passed | `.packages/pkg_wtllms_1.0.0.zip`, SHA256 `B29760DA146531A7DB4F372FCD199C181B63B326E69688A185FB5A6539AD75E1`, size `121971` bytes. |
| Archive guard | Passed | ZIP contains both plugin `script.php` files and both plugin manifests with `<scriptfile>script.php</scriptfile>`. |

Not executed: live Joomla browser install/update for this exact rebuild. Static/package assurance confirms the installer contract; runtime stand verification can be run as a separate full cycle if required.

## 2026-07-11T15:49:20+04:00 - JED Checker on joomla.local

| Check | Result | Evidence |
|---|---|---|
| Browser admin login | Passed | Logged in to `http://joomla.local/administrator/` as `codex`. |
| JED Checker component | Passed | Opened `option=com_jedchecker`; Latest Actions showed JED Checker installed on the stand. |
| Package upload | Passed | Uploaded `.packages/pkg_wtllms_1.0.0.zip`; JED Checker reported successful unzip. |
| JED Checker run | Completed with findings | Report saved to `.webtolk/artifacts/assurance/jed-checker-joomla-local-2026-07-11.md`. |
| Package identity | Passed | SHA256 `B29760DA146531A7DB4F372FCD199C181B63B326E69688A185FB5A6539AD75E1`, size `121971` bytes. |

Summary: manifest XML findings `5`; update-server informational entry `1`; PHP GPL header findings `27 missing / 35 found`; JAMSS warning `1`; language-file findings `11`. `_JEXEC`, deprecated framework, `error_reporting(0)`, and base64 checks passed.

## 2026-07-11T16:14:40+04:00 - JED Checker final re-run

- php -l passed for 29 touched PHP files, including plugin installer scripts and API/controller/template files.
- php -l plg_system_wtmdsitealternateversion/src/Extension/WtMdSiteAlternateVersion.php passed after breadcrumb-language fallback change.
- XML parse passed for the five active manifests.
- LF EOL checks passed for JED-reported language files.
- PhpStorm inspections: pkg_wtllms.xml, plugin manifests, component language file, and errors-only changed plugin class check passed; remaining non-error weak warnings are pre-existing style/environment warnings.
- Archive guard passed for missing child method="upgrade", new plugin home label keys, and absence of direct MOD_BREADCRUMBS_HOME / JHOME use in packaged plugin code.
- Browser JD Checker final result: all sections pass except one documented JAMSS false-positive notice on ssertAccess(self::ACTION_MANAGE).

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

| REST generate endpoint 2026-07-11 | Passed | Authenticated POST /api/index.php/v1/wtllms/generate on joomla.local returned success=true, public llms_txt/llms_json URLs, last_generated_at=2026-07-11 13:53:12, and file metadata; unauthenticated POST returned HTTP 401; public /llms.json parsed with generated_at=2026-07-11T13:53:12+00:00. |

## 2026-07-11 - REST schema field parity and toolbar options

| Check | Result | Evidence |
|---|---|---|
| PHP syntax | Passed | php -l passed for SchemaDescriptorService.php and 9 touched administrator view files. |
| Public schema service data | Passed | Direct service check returned profile.language=yes, profile.site=yes, intent.ordering=yes, page.ordering=yes. |
| Toolbar options source guard | Passed | ToolbarHelper::preferences('com_wtllms') appears in Main, Llmstxt, Llmsjson, Profile, Import, Intent, Intents, Page, and Pages views. |
| Whitespace | Passed | git diff --check returned no errors; only LF/CRLF warnings. |
| Package build | Passed | .packages/pkg_wtllms_1.0.0.zip, SHA256 598EC58E92CD22598829E7F91D55F567F076239886E06E53445E3C95D5ED3761, size 126250 bytes. |
| Package guards | Passed | ZIP contains the new schema descriptors and 9 packaged Options toolbar calls. |

### Follow-up 2026-07-11T18:11:06+04:00

| Check | Result | Evidence |
|---|---|---|
| Schema authentication block | Passed | Public joomla.local schema returns required=true, type=joomla_user_api_token, header=X-Joomla-Token, separate credentials flag, and required permissions. |
| llms.txt guidance refinement | Passed | Public joomla.local schema contains the exact instruction against mechanical Intents/Canonical Pages dumps and asks for concise summary plus curated links. |
| Package/runtime | Passed | Rebuilt package SHA256 598EC58E92CD22598829E7F91D55F567F076239886E06E53445E3C95D5ED3761, size 126250 bytes; Joomla CLI install on joomla.local succeeded. |

## 2026-07-11T18:58:00+04:00 - Dashboard AI-agent prompt

- PASS: PHP lint for changed dashboard PHP files.
- PASS: manifest XML and asset JSON parse.
- PASS: ZIP contains media JS and both localized prompt payloads.
- PASS: browser installer update on joomla.local.
- PASS: dashboard details/hint/pre/copy buttons render.
- PASS: site shortcodes are replaced; {{OWNER_INSTRUCTIONS}} remains visible.
- PASS: copy button changes label to Скопировано.
- PASS: dashboard generation and public /llms.txt + /llms.json checks.

## 2026-07-11T21:40:28+04:00 - Dashboard AI Prompt Details Overflow
- TC-DASH-PROMPT-OVERFLOW-001: verify dashboard template renders details with bounded max-height and internal overflow; source check passed.
- TC-DASH-PROMPT-OVERFLOW-002: verify pre no longer owns the vertical scroll and wraps long prompt lines; source check passed.
- TC-DASH-PROMPT-OVERFLOW-003: run PHP lint and IDE build/inspection; passed with unrelated existing warnings noted.
