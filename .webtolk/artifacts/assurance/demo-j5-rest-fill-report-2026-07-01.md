# demo-j5.web-tolk.ru REST Fill And AI Files Check - 2026-07-01

## Scope

- Remote stand: `https://demo-j5.web-tolk.ru/`
- Joomla administrator login: standard Codex credentials from the Joomla platform defaults.
- Component: WT LLMs installed on the remote stand before the run.
- Goal: scan public sections, fill WT LLMs data through REST API, generate AI files through the administrator dashboard, and verify public output.

## Platform Context

- Loaded project context: `.webtolk/context/project-context.yaml`.
- Loaded shared Joomla platform contract: `D:/.agents/platforms/joomla/platform.json`.
- Loaded local Joomla REST knowledge: `D:/.agents/docs/joomla-toolkit/joomla6-rest-api-core-full.md`.
- Applied operational Joomla API constraints:
  - protected WT LLMs REST routes require API authentication;
  - Joomla API content negotiation requires `Accept: application/vnd.api+json`;
  - route registration depends on the `webservices` plugin group.

## Remote Stand Access

- Public site opened with HTTP `200`.
- Administrator panel opened and authenticated successfully.
- WT LLMs dashboard opened at `https://demo-j5.web-tolk.ru/administrator/index.php?option=com_wtllms&view=main`.
- Joomla version shown by the administrator UI: `6.1.1`.

## REST Availability Finding

The first WT LLMs REST probes returned `404` because the remote stand had the first-party webservices plugin disabled:

- Plugin: `Web Services - WT LLMs`
- Extension id: `809`
- Folder/element: `webservices` / `wtllms`
- Initial state: disabled

The plugin was enabled through Joomla core REST:

- `PATCH /api/index.php/v1/plugins/809`
- Result: HTTP `200`, `enabled=1`

After that, WT LLMs REST routes responded:

- Public schema: `GET /api/index.php/v1/wtllms/llms.json/schema` -> HTTP `200`
- Authenticated `GET /profile` -> HTTP `200`
- Authenticated `GET /document` -> HTTP `200`
- Authenticated `GET /import` -> HTTP `200`
- Authenticated `GET /intents` -> HTTP `200`
- Authenticated `GET /pages` -> HTTP `200`

## Site Scan Summary

Public crawl and Joomla REST API inspection covered the active public sections:

- Same-host public HTML pages crawled: `32`
- Published site menu items found through Joomla REST: `12`
- Joomla content categories found: `8`
- Joomla article records found: `400`
- Joomla contact records found: `2`

Representative public sections:

- `/` - Home
- `/articles-com-content` - Articles
- `/articles-com-content/cities` - Cities
- `/joomshopping` - JoomShopping
- `/joomshopping/cart` - Cart
- `/joomshopping/wt-joomshopping-favorites` - WT JoomShopping Favorites
- `/contacts-com-contact` - Contacts
- `/wt-yandex-map-items` - WT Yandex map items
- `/wt-yandex-map-items/few-markers` - Few markers
- `/wt-yandex-map-items/many-markers` - Many markers
- `/search` - Search

The city/location article dataset is represented in WT LLMs as the canonical `cities` section instead of expanding all `400` article records into separate canonical AI pages.

## REST Data Fill

REST API was filled with:

- Profile singleton: updated.
- Document singleton: updated before generation; generation later rewrote `llms_txt` and the current `llms-full.txt` stub according to active component behavior.
- Import singleton: set to `raw_json_override=0`, `raw_json=''`.
- Intents: `9`.
- Canonical pages: `23`.

Intent IDs in generated `llms.json`:

- `browse_cities`
- `shop_catalog`
- `contact_people`
- `cart_checkout`
- `extension_demo`
- `map_examples`
- `read_articles`
- `search_site`
- `site_overview`

Key canonical page IDs verified in generated `llms.json`:

- `home`
- `joomshopping`
- `many_markers`
- `cities`
- `contacts`

## Generation

Generation was performed through the only active administrator entrypoint:

- WT LLMs dashboard button: `Сгенерировать файлы llms.txt и llms.json`

Administrator result:

- Success alert: generated `https://demo-j5.web-tolk.ru/llms.txt`, `https://demo-j5.web-tolk.ru/llms-full.txt`, and `https://demo-j5.web-tolk.ru/llms.json`.
- Dashboard showed `llms.txt` generated at `01.07.2026 18:18`, size `4.4 KB`.
- Dashboard showed `llms.json` generated at `01.07.2026 18:18`, size `16.5 KB`.

## Public File Verification

Unauthenticated public checks:

- `https://demo-j5.web-tolk.ru/llms.txt`
  - HTTP `200`
  - `Content-Type: text/plain; charset=UTF-8`
  - UTF-8 byte size: `4514`
  - Contains `WebTolk Demo site`, `JoomShopping`, `WT Yandex`, and `Cities`.
- `https://demo-j5.web-tolk.ru/llms-full.txt`
  - HTTP `200`
  - `Content-Type: text/plain; charset=UTF-8`
  - UTF-8 byte size: `749`
  - Current content is the intentional technical stub.
- `https://demo-j5.web-tolk.ru/llms.json`
  - HTTP `200`
  - `Content-Type: application/json`
  - UTF-8 byte size: `18991`
  - Parsed as JSON after explicit UTF-8 byte decoding.
  - `profile.name = WebTolk Demo site`
  - `intents = 9`
  - `canonical_pages = 23`
  - `ai_files` contains public URLs for all three AI files.

Representative canonical URLs returned HTTP `200`:

- `https://demo-j5.web-tolk.ru/`
- `https://demo-j5.web-tolk.ru/articles-com-content`
- `https://demo-j5.web-tolk.ru/articles-com-content/cities`
- `https://demo-j5.web-tolk.ru/joomshopping`
- `https://demo-j5.web-tolk.ru/contacts-com-contact`
- `https://demo-j5.web-tolk.ru/wt-yandex-map-items/many-markers`
- `https://demo-j5.web-tolk.ru/search`

## Residual Notes

- `llms-full.txt` remains a technical stub by active component design. Generation rewrites `document.llms_full_txt` to the stub, so manual REST content for this field is not retained after dashboard generation.
- The remote WT LLMs webservices plugin was disabled before the run. It is now enabled on `demo-j5.web-tolk.ru` to keep the REST API usable.
- No package source code was changed in this run.
