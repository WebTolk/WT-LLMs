# Full Local Cycle Assurance - 2026-07-10

## Scope
Verify the current `pkg_wtllms` package on `joomla.local` after the save/generate regression recovery: clean install schema, browser install/update/uninstall lifecycle, administrator CRUD, REST CRUD, file generation, Markdown alternate generation, and old-noise guards.

## Platform Knowledge Loaded
- `.webtolk` flow config/rules/context and MCP registries.
- `E:/.agents/platforms/joomla/platform.json`.
- `E:/.agents/docs/joomla-toolkit/README.md`.
- `E:/.agents/docs/joomla-toolkit/joomla-architecture-rules.md`.
- `E:/.agents/docs/joomla-toolkit/joomla-extension-structures.md`.
- `E:/.agents/docs/joomla-toolkit/joomla6-rest-api-core-full.md`.
- `E:/.agents/docs/Joomla-6-1-docs/core-api-overview-docs-new/cms/application/index.md`.
- `E:/.agents/docs/Joomla-6-1-docs/core-api-overview-docs-new/cms/installer/index.md`.

## Package Artifact
- Package: `.packages/pkg_wtllms_1.0.0.zip`.
- SHA256: `1885C0540919227632F64308F074ADE6F3DAB0804A5BB90C8293E5E751929E96`.
- Size: `109344` bytes.
- Archive extraction: `.webtolk/tmp/archive-check-1885c054`.
- Root package `script.php`: `php -l` passed; no SQL-operation markers were found.
- Component `com_wtllms/script.php`: `php -l` passed; no SQL-operation markers were found.
- SQL ownership: schema changes are in `com_wtllms/admin/sql/install.mysql.utf8.sql` and `com_wtllms/admin/sql/updates/mysql/1.0.0.sql` only.

## Local Stand Scripts
Created through PhpStorm MCP in the open `E:/OSPanel/home/joomla.local/public` project:
- `tmp/wtllms-verify-state.php`: read-only extension/schema/content-type/filesystem state probe.
- `tmp/wtllms-verify-crud.php`: read-only marker-based singleton/CRUD DB probe.
Both scripts passed PhpStorm error checks and `php -l`.

## Lifecycle Evidence
Browser installer workflow through Joomla administrator UI passed:
- Clean install: success message `Установка компонента успешно завершена`.
- Clean install DB/files: five extension rows, four tables, import columns, content type `com_wtllms.llmstxt`, no old document table/content type, system Markdown plugin installed disabled.
- Update with the same ZIP: success message `Спасибо за обновление расширения WT LLMs`; no duplicate extension rows or content types.
- Package uninstall from Manage: success message `Удаление пакета PKG_WTLLMS успешно завершено`; no WT extension rows, tables, content types, component/plugin directories, or package manifest files. Generated root `/llms.txt` and `/llms.json` remain as non-package user artifacts.
- Reinstall after uninstall: success message `Установка компонента успешно завершена`; stand left installed for functional verification.

## Administrator CRUD Evidence
Browser-context administrator form POSTs used real `adminForm` actions and Joomla CSRF tokens.
- `profile.apply`: saved marker `codex_admin_20260710_1548` to singleton profile.
- `llmstxt.apply`: saved marker `codex_admin_20260710_1548` to singleton llms.txt.
- `import.apply`: saved raw JSON override marker, then restored `raw_json_override=0` and empty raw JSON.
- `intent.apply`: created and updated intent id `1`, then `intents.delete` removed it.
- `page.apply`: created and updated page id `1`, then `pages.delete` removed it.
- DB probe confirmed profile/llmstxt singleton markers persisted and temporary admin intent/page rows were removed.

## REST CRUD Evidence
Browser `fetch` against Joomla API used `Accept: application/vnd.api+json`; `Accept: application/json` was observed to produce Joomla API `406 Could not match accept header` on this Joomla 6.1.1 stand.
- Public `GET /api/index.php/v1/wtllms/llmsjson/schema`: HTTP 200.
- Unauthenticated protected `GET /api/index.php/v1/wtllms/profile`: HTTP 401.
- Authenticated `GET/PATCH /profile`: HTTP 200.
- Authenticated `GET/PATCH /llmstxt`: HTTP 200.
- Authenticated `GET/PATCH /import`: HTTP 200.
- Authenticated `/intents`: POST 201, PATCH 200, GET 200, DELETE 200 for id `2`.
- Authenticated `/pages`: POST 201, PATCH 200, GET 200, DELETE 200 for id `2`.
- DB probe confirmed REST profile/llmstxt singleton markers persisted and temporary REST intent/page rows were removed.

## Generation Evidence
- Admin `view=main` form POST to `main.generate`: HTTP 200 after redirect and success text detected.
- Public `/llms.txt`: HTTP 200, `text/plain; charset=utf-8`, contains marker `codex_rest_20260710_1550`.
- Public `/llms.json`: HTTP 200, `application/json`, valid JSON, contains marker `codex_rest_20260710_1550`.
- Public `/llms-full.txt`: HTTP 404, confirming the removed old file is not regenerated.

## Markdown Alternate Evidence
System plugin `wtmdsitealternateversion` was enabled through `com_plugins` for the test and restored to disabled afterwards.
- Normal `/` HTML: head contains Markdown alternate, `/llms.txt`, and `/llms.json` discovery links.
- `/?markdown=1`: HTTP 200, `text/markdown; charset=utf-8`, frontmatter present, non-empty body, `X-Markdown-Tokens` present.
- `Accept: text/markdown` on `/`: HTTP 200, `text/markdown; charset=utf-8`, frontmatter present.
- Actual advertised alternate URL `http://joomla.local/ru.md`: HTTP 200, `text/markdown; charset=utf-8`, frontmatter present.
- `/index.md` was not used as proof because multilingual routing serves the root page through `/ru`; the real advertised alternate is `/ru.md`.
- Final state restored: `PLG_SYSTEM_WTMDSITEALTERNATEVERSION` enabled `0`.

## Static Assurance
- Active source guard for `llms-full|llmsfull|llms_full|getAiFileUrls|->log(` outside `.webtolk`, `.packages`, and `.git`: no matches.
- `git diff --check`: exit code 0; only Git line-ending warnings were emitted.
- PhpStorm inspections: no errors in `MainController.php`, `GenerationService.php`, `LlmstxtModel.php`, and stand verification scripts.
- PHP lint: passed for 60 active PHP files.

## Residual Notes
- The installed local stand is intentionally left with WT LLMs installed after the final reinstall and functional verification.
- The Markdown system plugin is restored to disabled, matching install default.
- Public generated `/llms.txt` and `/llms.json` contain the final REST marker data from the verification run.
