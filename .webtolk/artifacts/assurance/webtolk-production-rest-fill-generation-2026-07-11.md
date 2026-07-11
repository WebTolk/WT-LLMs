# WebTolk production WT LLMs REST fill and generation - 2026-07-11

## Scope

User request: authenticate on `web-tolk.ru`, read the existing public `llms.txt`, migrate it into `com_wtllms`, scan the Russian site, create an intent map, bind canonical pages, keep all instructions in Russian, fill through REST API, then regenerate and verify public AI files.

Credentials were used only for live administrator/REST access and are not stored in this artifact.

## Source scan

- Existing public file saved before regeneration: `.webtolk/tmp/webtolk-llms-public-before-2026-07-11.txt`.
- Sitemap scan found 626 URLs total and 281 Russian URLs after excluding `/en/` and `/versions`.
- Russian URL buckets: `/` 1, `/blog` 142, `/contacts` 1, `/dev` 120, `/for-clients` 4, `/get` 1, `/jchangelog` 1, `/shop` 6, `/uslugi` 5.
- Selected canonical scan saved to `.webtolk/tmp/webtolk-ru-scan-selected-2026-07-11.json`.
- Selected 29 canonical candidates across home, blog, contacts, extension catalog/categories, client documents, shop/products, and service pages.
- All selected canonical candidates had usable `.md` pages. Title extraction used metadata/front matter because rendered `.md` pages expose `## Breadcrumbs` as the first technical heading.

## REST fill

- Public schema endpoint used: `https://web-tolk.ru/api/index.php/v1/wtllms/llmsjson/schema`.
- Protected REST endpoints initially required Joomla API access; after administrator API access was enabled, Basic Auth REST worked.
- Before fill: profile was empty; `intents` and `pages` returned empty arrays; `llmstxt` contained the package placeholder.
- Raw JSON override was confirmed disabled and patched to `0` before generation data was written.
- Payload exported to `.webtolk/tmp/webtolk-wtllms-payload-2026-07-11.json`.
- REST write result saved to `.webtolk/tmp/webtolk-wtllms-rest-fill-result-2026-07-11.json`.
- Written data:
  - profile name: `WebTolk`;
  - manual `llms_txt` starts with `## Профессиональная деятельность`, without H1 or introductory quote;
  - 12 published intents;
  - 29 published canonical pages.

## Generation

Generation was run through the administrator dashboard entrypoint `index.php?option=com_wtllms&task=main.generate`, because the public schema states file generation is performed from the administrator main dashboard.

Dashboard cards after generation:

- `llms.txt`: generated `11.07.2026 17:15`, size `9.3 KB`.
- `llms.json`: generated `11.07.2026 17:15`, size `32 KB`.

## Public verification

Public check saved to `.webtolk/tmp/webtolk-wtllms-public-check-2026-07-11.json`.

- `https://web-tolk.ru/llms.txt`: HTTP 200, `text/plain; charset=UTF-8`, length 6509 bytes.
- `llms.txt` starts with generated `# WebTolk` and generated profile quote.
- Manual content is present and starts with `## Профессиональная деятельность` after generated profile sections.
- Old package placeholder `WT LLMs` is absent.
- `https://web-tolk.ru/llms.json`: HTTP 200, `application/json`, length 26537 bytes.
- JSON parsed successfully.
- `schema_version`: `1.0`.
- `generated_at`: `2026-07-11T13:15:31+00:00`.
- `profile.name`: `WebTolk`.
- `intents`: 12.
- `canonical_pages`: 29.
- Russian AI guidelines are present.

## Tooling notes

- `curl.exe` worked for individual REST probes, but PowerShell script execution repeatedly hit Windows Schannel `SEC_E_NO_CREDENTIALS`; REST fill was completed with Node `fetch` against the same WT LLMs REST API.
- Local Playwright browser launch from sandbox failed with `EPERM`; administrator generation was completed through the connected Playwright MCP browser session.
- PowerShell 5 misread UTF-8 without BOM for Cyrillic helper scripts; helper export was converted to UTF-8 BOM for Windows PowerShell execution.
