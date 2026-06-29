# Full User Browser, REST, and AI-Agent Assurance Report - 2026-06-29

## 2026-06-29T20:57:04+04:00 - Follow-up resolution

- The REST-auth finding from this report is resolved in the same `0.1.30` line.
- Fixed file: `plg_webservices_wtllms/src/Extension/Wtllms.php`.
- New package: `.packages/pkg_wtllms_0.1.30.zip`, SHA256 `8DECDC38214353E2BE9247D2F3EAA06DEFC6FC5456ECD371FE16697DB74AFBD7`.
- Verification after browser install: unauthenticated protected `/api/index.php/v1/wtllms/profile` returns HTTP 401; public `/api/index.php/v1/wtllms/llms.json/schema` returns HTTP 200; removed legacy `/api/index.php/v1/wtllms/schema` returns HTTP 404; authenticated `/profile` returns HTTP 200.
- Joomla debug was temporarily enabled for diagnosis and restored to `debug=false`, `error_reporting=default`.

## Scope

- Stand: `http://joomla.local`.
- Package baseline: `.packages/pkg_wtllms_0.1.30.zip`, SHA256 `C9665FA89BD0E22E3BCA3DD52773EE16D70344631A71C5670A56BE630472FBB6`.
- Test marker: `AIQA-20260629-1814`.
- Surfaces tested: Joomla administrator UI, WT LLMs REST API, generated `/llms.txt`, `/llms-full.txt`, `/llms.json`, and Joomla content history.

## Browser User Flow

| Case | Result | Evidence |
|---|---|---|
| Login to Joomla administrator | Passed | Logged in as `codex` after refreshing an expired login form. |
| Fill Profile through UI | Passed | Saved profile with marker `AIQA-20260629-1814`; Joomla message: `Профиль WT LLMs сохранён.` |
| Create Intent through UI | Passed | Created `aiqa.test.1814`, id `6`; Joomla message: `Интент WT LLMs сохранён.` |
| Create Canonical Page through UI | Passed | Created `aiqa-page-1814`, id `7`, linked to intent id `6`; Joomla message: `Каноническая страница WT LLMs сохранена.` |
| Generate through visible dashboard entrypoint | Passed | `view=main` generation returned links to `llms.txt`, `llms-full.txt`, and `llms.json`. |
| Change Profile through UI and regenerate | Passed | Changed description to `AIQA-CHANGED-20260629-1814`, saved, and regenerated through `view=main`. |
| Browser console | Informational | Console only reported local HTTP Cross-Origin-Opener-Policy trust warnings; no WT LLMs JavaScript failure was observed. |

## REST API Flow

| Endpoint/Operation | Result | Evidence |
|---|---|---|
| Public `GET /llms.json/schema` | Passed | HTTP 200 without authentication. |
| Unauthenticated `GET /profile` | Failed | HTTP 500 with `{"error":true,"code":0,"message":""}`; should be a controlled auth denial. |
| Authenticated `GET /profile` | Passed | Returned browser-saved profile. |
| Authenticated `PATCH /profile` | Passed | Wrote `AIQA-REST-20260629-1814`; response HTTP 200 and final files include the marker. |
| Authenticated `GET/PATCH /document` | Passed | PATCH wrote `AIQA-DOCUMENT-REST-1814`; final `llms.txt` includes it. |
| Authenticated `GET/PATCH /import` disabled mode | Passed | `raw_json_override=0` stored raw JSON without replacing structured output. |
| Authenticated `POST/GET/PATCH/DELETE /intents` | Passed | Temporary REST intent was created with HTTP 201, read, updated, deleted with HTTP 200. |
| Authenticated `POST/GET/PATCH/DELETE /pages` | Passed | Temporary REST page was created with HTTP 201, read, updated, deleted with HTTP 200. |
| Authenticated `POST /document/generate` | Passed | Returned HTTP 200 and public generated file URLs. |
| Import raw override cycle | Passed | Enabling `raw_json_override=1` made `/llms.json` contain `AIQA-RAW-OVERRIDE-1814`; disabling override and regenerating restored structured output. |
| Removed legacy routes | Passed | `/schema`, `/llms.txt`, `/llms.json/generate`, and `/llms.txt/generate` returned HTTP 404. |

## Generated AI Files

| File | Result | AI-agent assessment |
|---|---|---|
| `/llms.txt` | Passed | HTTP 200 `text/plain`; includes profile, contact URL, office, AI rules, `AIQA-REST-20260629-1814`, and `AIQA-DOCUMENT-REST-1814`. Useful as a short discovery file. |
| `/llms-full.txt` | Limited/pass | HTTP 200 `text/plain`; intentionally remains a technical stub. It links to AI files but does not yet provide full expanded context. |
| `/llms.json` | Passed | HTTP 200 `application/json`; valid JSON; `schema_version=1.0`; has `generated_at`, `profile`, `canonical_pages`, `intents`, `ai_files`, rule arrays, and extension marker. |

## Machine Checks

- `llms.json` parsed with `ConvertFrom-Json`.
- `canonical_pages[]` contains `id=aiqa-page-1814`, URL `http://joomla.local/aiqa/browser-flow-1814`, and linked intent `aiqa.test.1814`.
- `intents[]` contains `id=aiqa.test.1814`.
- `fallback_behavior` is an array with 3 entries.
- `ai_files` contains `llms_txt`, `llms_full_txt`, and `llms_json`.
- Final structured output no longer contains `AIQA-RAW-OVERRIDE-1814` after raw override was disabled.
- Joomla content history exists for `com_wtllms.document.1`: 10 versions, latest save `2026-06-29 14:48:00`.

## Findings

1. Blocking for API correctness: unauthenticated protected REST requests return HTTP 500 with an empty message instead of a controlled 401/403 response.
2. Known limitation: `/llms-full.txt` is still a technical stub, so an AI agent cannot use it as an expanded context file yet.

## Final Runtime State

- Browser-created records remain on the stand: intent id `6` (`aiqa.test.1814`) and page id `7` (`aiqa-page-1814`).
- Temporary REST-created intent/page records were deleted after CRUD verification.
- Import raw override is disabled (`raw_json_override=0`).
- Generated files are in structured mode and include the UI/REST test markers.
