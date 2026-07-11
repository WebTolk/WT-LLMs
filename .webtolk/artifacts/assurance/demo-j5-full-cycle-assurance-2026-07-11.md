# Demo J5 Full Cycle Assurance - 2026-07-11

## Scope

- Stand: `https://demo-j5.web-tolk.ru/` (Joomla 6.1.2).
- Package: `.packages/pkg_wtllms_1.0.0.zip`.
- SHA256: `1885C0540919227632F64308F074ADE6F3DAB0804A5BB90C8293E5E751929E96`.
- Browser authority fallback: Playwright MCP because Chrome DevTools MCP was unavailable.
- Tested surfaces: package install/update/uninstall/final reinstall, administrator CRUD, REST CRUD, administrator generation, public AI files, and Markdown alternate delivery.

## Platform Knowledge Loaded

- `E:/.agents/platforms/joomla/platform.json`
- `E:/.agents/docs/joomla-toolkit/README.md`
- `E:/.agents/docs/joomla-toolkit/joomla-architecture-rules.md`
- `E:/.agents/docs/joomla-toolkit/joomla-extension-structures.md`
- `E:/.agents/docs/joomla-toolkit/joomla6-rest-api-core-full.md`

## Lifecycle Result

1. Removed the previously installed `1.0.0-beta4` package through Joomla Extension Manager.
2. Clean-installed the exact local `1.0.0` ZIP; Joomla reported successful component/package installation.
3. Uploaded the same ZIP again; Joomla rendered the package update postflight and completed successfully.
4. Executed administrator and REST CRUD plus generation against `1.0.0`.
5. Removed the populated `1.0.0` package; extension rows and REST routes disappeared.
6. Final clean reinstall completed; component, package, webservices plugin, admin-menu plugin, and Markdown plugin all report version `1.0.0`.

Final plugin state:

- `plugin/webservices/wtllms`: enabled.
- `plugin/system/wtllmsadminmenu`: enabled.
- `plugin/system/wtmdsitealternateversion`: restored to disabled after temporary Markdown smoke.

## Administrator CRUD

- Profile singleton: create-from-default/save, read-back, and update passed.
- llms.txt singleton: save, read-back, and update passed.
- Import singleton: enabled valid raw JSON, read it back, then REST disabled and cleared it.
- Intent: create `id=1`, read/edit, update, and delete passed.
- Canonical Page: create `id=1`, read/edit, update, intent relation, relative URL normalization input, and delete passed.

All successful administrator writes displayed Joomla success messages. Test Intent/Page rows were deleted before final lifecycle cleanup.

## REST CRUD

Protected endpoints used Basic Auth and `Accept: application/vnd.api+json`.

- `GET/PATCH /profile`: 200.
- `GET/PATCH /llmstxt`: 200.
- `GET/PATCH /import`: 200.
- `POST /intents`: 201; `GET/PATCH/DELETE /intents/2`: 200; GET after delete: 404.
- `POST /pages`: 201; `GET/PATCH/DELETE /pages/2`: 200; GET after delete: 404.
- Unauthenticated protected `GET /profile`: 401.
- Public unauthenticated `GET /llmsjson/schema`: 200.
- Removed `/llms.json/schema` and `/schema`: 404.
- `Accept: application/json` on the protected API: 406, consistent with the stand's Joomla JSON:API content negotiation.
- Malformed/non-object/invalid page payload checks returned 400.

## Generation And Public Output

- Administrator `main.generate` wrote `/llms.txt` and `/llms.json`.
- Generated `/llms.txt`: 200, `text/plain`, contained the REST-updated profile and llms.txt markers during the populated phase.
- Generated `/llms.json`: 200, valid JSON, contained both administrator and REST Intents/Pages with absolute URLs and correct intent keys.
- After final reinstall, generation was rerun from clean defaults; no `QA` or `20260711` test markers remain in `/llms.txt` or `/llms.json`.

## Markdown Alternate

The system plugin was enabled temporarily, then restored to disabled.

- Normal HTML: 200; no visible `.wt-llms-page-links` block.
- Head discovery exposed Markdown alternate, `/llms.txt` (`rel=llms-txt`), and `/llms.json`.
- `/?markdown=1`: 200, `text/markdown`.
- `Accept: text/markdown`: 200 and byte-identical to the query-triggered response.
- After plugin disable, the Markdown head link disappeared.

## Findings

### Medium - Dashboard reports generated files as missing

Runtime evidence: after successful generation and public 200 responses, both dashboard cards still show unknown date/size and `File not generated`.

Source cause: `LlmstxtModel::getDashboardFileInfo()` returns `state`, `modified`, `size`, and `file`; `Main/HtmlView::prepareFileCards()` reads `status`, `generated_at`, `size_bytes`, and `filename`.

### Medium - Removed/stale public artifacts survive uninstall

After package uninstall, `/llms.txt`, `/llms.json`, and legacy `/llms-full.txt` all remained HTTP 200. The current package no longer generates or advertises `llms-full.txt`, but the old stub is still public. This can leave stale or previously entered data public after uninstall.

### Low - Generation success placeholders are not formatted

The browser message is `Generated files: %s and %s`. `MainController::generate()` discards the returned URLs and calls `Text::_()` instead of formatting the two placeholders.

### Low - Post-install/update/uninstall text links to a removed schema route

The package language files advertise `/api/index.php/v1/wtllms/llms.json/schema`, which returns 404. The active public route is `/api/index.php/v1/wtllms/llmsjson/schema`.

## Non-Product Browser Noise

Installer pages logged external SovMart image timeouts. No WT LLMs JavaScript console error was observed.

## Release Recommendation

Core package lifecycle, administrator CRUD, REST CRUD, generation, and Markdown delivery pass. Release gate is **conditional / implementation required** because the dashboard status is materially incorrect and uninstall leaves current/legacy generated public data behind. No critical data-loss or API CRUD blocker was found.

## Final Stand State

- WT LLMs `1.0.0` is installed.
- REST data is back to clean-install defaults; Intent and Page lists are empty.
- Public `/llms.txt` and `/llms.json` were regenerated without test markers.
- Markdown alternate system plugin is disabled.
