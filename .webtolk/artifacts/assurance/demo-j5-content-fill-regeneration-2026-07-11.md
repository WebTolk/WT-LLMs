# Demo J5 Content Fill And Regeneration Assurance

## Delivery

- Package: `.packages/pkg_wtllms_1.0.0.zip`.
- Size: `109266` bytes.
- SHA256: `29C374AA7FAF5B99EB82EBA88E5C70999101ED90E4EB0F9E0FFC3867D67196D2`.
- Installed on `https://demo-j5.web-tolk.ru/` through Joomla administrator update.

## Implemented Corrections

- Removed the Generate toolbar action from both `llmstxt` and read-only `llmsjson` views; dashboard `main.generate` remains the only UI generation entrypoint.
- Generation now formats `COM_WTLLMS_GENERATE_SUCCESS` through `Text::sprintf()` with the two public URLs returned by `GenerationService`.
- Dashboard cards now consume the model's real `state`, `modified`, `size`, and `file` keys.
- Public schema now describes `profile_fields.use_schema_org` and the writable `llmstxt_fields.llms_txt` field.
- Package postflight copy now points to `/api/index.php/v1/wtllms/llmsjson/schema`.

## Static And Package Verification

- PhpStorm inspections reported no problems in the five changed PHP files.
- PhpStorm project build completed successfully.
- PHP lint passed for every changed PHP file.
- Source/package guards found no orphaned Generate toolbar key and no old dotted schema route.
- Archive guards confirmed the controller URL formatting and both new schema descriptors.
- `git diff --check` passed apart from standard working-copy line-ending warnings.

## REST Population

- Profile, llmstxt, and import singletons were populated by authenticated REST PATCH.
- Created 9 intents and 32 canonical pages through authenticated REST POST.
- No duplicate intent keys or canonical URLs were produced.
- Every canonical-page intent reference resolves to an existing intent.

## Public Schema Parity

| Resource | Form/API fields | Missing from schema | Undocumented schema fields |
|---|---:|---:|---:|
| Profile | 20 | 0 | 0 |
| llms.txt | 1 | 0 | 0 |
| Import | 2 | 0 | 0 |
| Intents | 7 | 0 | 0 |
| Canonical pages | 11 | 0 | 0 |

- Generated-document top-level keys also match the public descriptor.
- The optional per-record language key is correctly omitted while the site uses global language.
- `use_schema_org` is documented as reserved and does not claim automatic Joomla Schema.org import.

## Browser And Runtime Verification

- `view=llmstxt&id=1` toolbar contains Save, Save & Close, Versions, and Cache; Generate is absent.
- `view=llmsjson&id=1` contains no Generate action.
- Dashboard generation showed: `Сгенерированы файлы: https://demo-j5.web-tolk.ru/llms.txt и https://demo-j5.web-tolk.ru/llms.json`.
- Dashboard reported `llms.txt` at 3.2 KB and `llms.json` at 22 KB with generation date `11.07.2026 09:29` and preview links.
- Public `/llms.txt` returned HTTP 200 and contained the saved profile/section content.
- Public `/llms.json` returned HTTP 200, valid JSON, 9 intents, and 32 pages.
- All 32 generated canonical URLs returned HTTP 200.
- No broken intent references, duplicate keys, duplicate URLs, or wrong-host canonical URLs were found.

## Residual

- The earlier lifecycle finding that generated root files survive package uninstall remains an owner-policy decision and was not changed by this focused correction.
