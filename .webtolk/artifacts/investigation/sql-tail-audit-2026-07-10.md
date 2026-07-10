# SQL Tail Audit - 2026-07-10

## Scope

Read-only audit for obsolete SQL/data tails in the active source/package and in the installed local Joomla instance `http://joomla.local`.

The check focuses on old columns, old data, old SQL update files, and whether current forms/models still read or write those fields.

## Sources Checked

- Source install SQL: `com_wtllms/admin/sql/install.mysql.utf8.sql`
- Source installer script: `com_wtllms/script.php`
- Source forms: `com_wtllms/admin/forms/*.xml`
- Source models/services/views: `com_wtllms/admin/src/**`, `com_wtllms/api/src/**`
- Current package ZIP: `.packages/pkg_wtllms_1.0.0.zip`
- Installed files: `E:/OSPanel/home/joomla.local/public/administrator/components/com_wtllms/`
- Installed DB: `joomla.local`, prefix `hds5i_`, read through local MariaDB client with `--ssl=0`
- Joomla platform knowledge loaded from `E:/.agents/platforms/joomla/platform.json` and `E:/.agents/docs/joomla-toolkit/`

## Current Source And Package Findings

### Removed From Active Source/Package

These old fields/contracts are absent from current source install SQL and active source references:

- `json_header`
- `json_sections`
- `json_footer`
- `last_generation_result`
- `source_type`
- `buildLegacyLlmsJson`
- `generateApiDocument` in current source
- REST `document.generate` route in current source

The packaged `com_wtllms/admin/sql/install.mysql.utf8.sql` in `.packages/pkg_wtllms_1.0.0.zip` also does not contain `json_header`, `json_sections`, `json_footer`, `last_generation_result`, or `source_type`.

### Still Present By Design Or Partially Retired

- `extensions_json` is active. It is in Profile form/model and `JsonBuilderService` merges it into the generated `extensions` section.
- `raw_json_override` and `raw_json` are active, but isolated to Import form/model. Profile form/API no longer own them.
- `use_menu_item` and `menu_item_id` are active replacements for the old `source_type`/manual URL switch.
- `last_generated_at` is active. `DocumentModel::generateFiles()` updates it and dashboard/status code reads it.
- `llms_full_txt` still exists in install SQL and content-history mapping, but current product behavior treats `llms-full.txt` as a temporary stub.

## Forms And Models Processing

### Document / llms.txt

Current source:

- `Llmstxt\HtmlView::$mainFieldsets = ['llms_txt']`, so the normal llms.txt edit view renders only the `llms_txt` field plus side `details`/`generation` fields.
- `DocumentModel::save()` always sets `$data['llms_full_txt'] = ''` before saving.
- `DocumentModel::saveApi()` accepts only `llms_txt` or `content`; it does not accept `llms_full_txt`.
- `DocumentModel::getApiData()` returns `llms_full_txt` as stub content from `getLlmsFullTxtStubContent()`, not as DB-backed editable content.

Conclusion: `llms_full_txt` is no longer a meaningful manually editable data field. It is retained physically and in `document.xml`, but current views/models either do not render it or overwrite it to empty.

### llms.json

Current source:

- `Llmsjson\HtmlView::$mainFieldsets = []`; old document fields for JSON are not rendered.
- `JsonBuilderService` builds JSON from Profile, Intents, Pages, `extensions_json`, raw Import override, and plugin events.
- No current source references `json_header`, `json_sections`, or `json_footer`.

Conclusion: old `json_*` columns are dead for current code.

### llms-full.txt

Current source:

- `Llmsfull\HtmlView` sets `isStubView = true`, disables Apply and Versions, and uses a dedicated placeholder template.
- `llmsfull/edit.php` renders only informational/warning blocks, no form.
- `TxtBuilderService::buildLlmsFullTxt()` returns the technical stub.

Conclusion: the `llms_full_txt` column is a partially retired storage tail. It is not dangerous like `json_*`, but it is confusing and should either be removed from the schema/form/content-history contract or deliberately revived with a real workflow.

### Profile / Import

Current source:

- `profile.xml` includes `extensions_json` and structured profile fields.
- `import.xml` includes `raw_json_override` and `raw_json`.
- `ProfileModel::API_FIELDS` excludes `raw_json_override` and `raw_json`.
- `ImportModel` owns `raw_json_override` and `raw_json` validation and saving.

Conclusion: `raw_json*` columns are not garbage; they are active Import workflow state.

## Installed Instance Findings: joomla.local

Installed metadata:

- `COM_WTLLMS`: `0.1.30`
- `PKG_WTLLMS`: `0.1.30`
- `PLG_SYSTEM_WTMDSITEALTERNATEVERSION`: `0.1.30`, disabled
- `PLG_WEBSERVICES_WTLLMS`: `0.1.30`, enabled
- `#__schemas` for `com_wtllms`: `0.1.10`

This installed instance is older than the current source/package line `1.0.0`.

### Installed DB Columns

The installed table `hds5i_wtllms_documents` still contains these obsolete columns:

- `json_header`
- `json_sections`
- `json_footer`
- `last_generation_result`

These columns are not in current source install SQL and are not used by current source models/forms/services.

### Installed DB Data In Obsolete Columns

For `hds5i_wtllms_documents.id = 1`:

- `json_header_len = 29`
- `json_sections_len = 2`
- `json_footer_len = 2`
- `last_generation_result_len = 199`

The stored values are old legacy data:

- `json_header`: `{"schema_version":"1.0"}` shape
- `json_sections`: `[]`
- `json_footer`: `{}`
- `last_generation_result`: old filesystem paths such as `E:\OSPanel\home\joomla.local\public/llms.txt`

Conclusion: the installed database definitely has old data tails.

### Installed SQL Update Files

The installed component directory still contains old update files:

- `sql/updates/mysql/0.1.0.sql` creates `json_header`, `json_sections`, `json_footer`, and `last_generation_result`.
- `sql/updates/mysql/0.1.4.sql` adds `llms_full_txt`.
- `sql/updates/mysql/0.1.9.sql` creates Profile/Intents/Pages and active `extensions_json`, `raw_json_override`, `raw_json`.
- `sql/updates/mysql/0.1.10.sql` adds active `use_menu_item` and `menu_item_id`.

The current source package does not carry these update SQL files, but Joomla updates do not automatically remove already installed obsolete files unless installer cleanup does it.

### Installed Forms/Models

Installed active forms/models match the same processing pattern:

- Installed `document.xml` still includes `llms_full_txt` and `last_generated_at`.
- Installed `DocumentModel::save()` sets `llms_full_txt` to an empty string.
- Installed `DocumentModel::getApiData()` returns stub `llms_full_txt`, not DB-backed manual content.
- Installed `DocumentModel` still contains old `generateApiDocument()` and installed `DocumentController::generate()` is still present because the stand is only `0.1.30`; this is older than current source where those paths were removed.
- Installed form/model code does not reference `json_header`, `json_sections`, `json_footer`, or `last_generation_result`.

Conclusion: installed files are also partially stale compared with current source. The obsolete DB columns survive physically, but current installed forms/models already ignore them.

## Content History

The Joomla 6 stand uses `hds5i_history`.

There are `12` history rows for `com_wtllms.document.1`. Recent `version_data` snapshots still include old keys:

- `json_header`
- `json_sections`
- `json_footer`
- `last_generation_result`

Current source content-history mapping no longer includes `last_generation_result`, but installed historical snapshots preserve old serialized data. Dropping live table columns will not rewrite existing history rows.

## Findings

### Finding 1: Obsolete live DB columns remain on updated dev stand

Severity: medium for cleanup; low for current runtime behavior.

`hds5i_wtllms_documents` contains `json_header`, `json_sections`, `json_footer`, and `last_generation_result`. Current source/package does not use them, and installed forms/models do not fill them. They still contain legacy values.

Recommended cleanup: add an update/postflight cleanup for existing installations that drops these columns after optional backup/audit, for example gated by `getTableColumns()` checks.

### Finding 2: Installed component filesystem keeps obsolete update SQL files

Severity: medium for maintainability.

The installed `administrator/components/com_wtllms/sql/updates/mysql/0.1.0.sql` still defines old columns. Current package excludes update SQL files, but old installed files remain.

Recommended cleanup: installer postflight should remove obsolete installed `sql/updates/mysql` files or directory for the pre-public private migration line if the project policy is to consolidate pre-public SQL into install SQL.

### Finding 3: `llms_full_txt` is a half-retired schema/form contract

Severity: medium for product clarity; low for data safety.

`llms_full_txt` remains in install SQL, `document.xml`, and content-history mapping, but the current `llmsfull` view is a placeholder and `DocumentModel::save()` overwrites the field to empty. Manual REST writes are also not accepted.

Recommended decision: either remove `llms_full_txt` from install SQL/form/content-history mapping and add cleanup for existing DB columns, or explicitly keep it as reserved future storage with comments/artifact documentation and remove it from any UI/form contract where it can confuse maintainers.

### Finding 4: `raw_json*` and `extensions_json` are not garbage

Severity: none.

They are active current contracts: `extensions_json` belongs to Profile, `raw_json_override`/`raw_json` belong to Import. Installed DB has non-empty `raw_json` while override is off, which matches the disabled Import state and is not a schema tail.

## No Source Changes Made

This was a read-only audit. No code, SQL, or database changes were made.