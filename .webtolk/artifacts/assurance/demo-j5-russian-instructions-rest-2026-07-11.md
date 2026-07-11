# Demo J5 Russian Instructions REST Update

## Scope

Make WT LLMs instruction fields on `https://demo-j5.web-tolk.ru/` Russian through REST API, then regenerate public files.

## REST Data Updated

Endpoint: `PATCH /api/index.php/v1/wtllms/profile`

Updated profile instruction and context fields:

- `profile_type`: `обучение, демонстрация`
- `audience`: Russian audience groups
- `country`, `regions`, `cities`, `service_area`: Russian values
- `offices_json.address`: Russian address values
- `ai_usage_guidelines`: Russian instructions
- `do_not_claim`: Russian restrictions
- `fallback_behavior`: Russian fallback rules

Endpoint: `PATCH /api/index.php/v1/wtllms/llmstxt`

Updated manual `llms_txt` content:

- Starts directly with `## Основные разделы`.
- Does not include a manual level-one heading.
- Does not include a manual introductory blockquote.
- Adds Russian rules for demo-site data usage.

## Generation

REST generation endpoints were checked and returned `404`:

- `POST /api/index.php/v1/wtllms/document/generate`
- `POST /api/index.php/v1/wtllms/generate`

This matches the active contract: generation is owned by the administrator main dashboard, not REST API. Data writes were done through REST; the public files were regenerated through `view=main` dashboard generation.

Dashboard generation success message:

```text
Сгенерированы файлы: https://demo-j5.web-tolk.ru/llms.txt и https://demo-j5.web-tolk.ru/llms.json
```

## Verification

REST verification after PATCH:

- `GET /api/index.php/v1/wtllms/profile` returns Russian `ai_usage_guidelines`, `do_not_claim`, `fallback_behavior`, audience and geography values.
- `GET /api/index.php/v1/wtllms/llmstxt` returns the updated manual Markdown and file metadata.
- `last_generated_at`: `2026-07-11 07:12:26` UTC.
- Public file metadata after generation:
  - `llms.txt`: size `4404`, modified `2026-07-11 07:12:26` UTC.
  - `llms.json`: size `23492`, modified `2026-07-11 07:12:26` UTC.

Public content verification:

- `/llms.txt` contains Russian AI rules and Russian fallback instructions.
- `/llms.json` contains Russian `ai_usage_guidelines`, `do_not_claim`, and `fallback_behavior` arrays.
- Old English instruction phrases are absent from the fetched public content: `Describe the site`, `Do not present demo`, `If the requested detail`, `Suggest the closest`.
- Manual `llms_txt` no longer duplicates `# WebTolk Demo site`; the only H1 in public `llms.txt` is the generated profile heading.

## Residual Notes

Some canonical page names still reflect original public page titles, for example `Subcategory`, `Contact category 1`, `WT Yandex map items`, and `Cool man 1`. Those are page/entity names from the crawled site data, not AI instruction fields.

`curl.exe` body requests against `demo-j5` intermittently failed with local Windows Schannel `SEC_E_NO_CREDENTIALS`; HEAD and several body fetches succeeded. The generated file metadata and browser dashboard confirmation are authoritative for this run.