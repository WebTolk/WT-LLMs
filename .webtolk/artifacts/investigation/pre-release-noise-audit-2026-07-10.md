# Pre-Release Noise Audit - 2026-07-10

## Scope

Read-only audit of the current source tree, package archive, installed `joomla.local` payload, SQL/schema tails, REST routes, MVC names, language constants, and `.webtolk` flow artifacts before public release.

User baseline: the currently visible/fillable administrator forms are the source of truth. Active form contract is:

- `document.xml`: singleton `llms_txt`, readonly `last_generated_at`, technical details fields.
- `profile.xml`: profile, geo, contacts, AI rules, `extensions_json`.
- `import.xml`: `raw_json_override`, `raw_json`.
- `intent.xml`: intent key/title/category/questions/priority/notes/state.
- `page.xml`: page key/title/menu-or-manual URL/summary/type/intents/priority/primary/state.

## High Priority Findings

### 1. `Document*` MVC is old naming around the `llms.txt` form

Current source still has the old document layer:

- `com_wtllms/admin/src/Model/DocumentModel.php`
- `com_wtllms/admin/src/Table/DocumentTable.php`
- `com_wtllms/admin/src/Controller/DocumentController.php`
- `com_wtllms/admin/src/View/Document/HtmlView.php`
- `com_wtllms/admin/src/View/DocumentEditView.php`
- toolbar task `document.apply`
- content-history alias `com_wtllms.document`
- REST routes `GET/PATCH /api/index.php/v1/wtllms/document`
- webservices handlers `displayDocument` / `editDocument`

Audit conclusion: `View/Document` and `DocumentController` are pure old compatibility/noise and should be removed. `DocumentModel`/`DocumentTable` are not dead yet, but must be renamed/refactored because they back the `llms.txt` form and generation state, not a real `Document` entity.

Recommended cleanup slice:

1. Rename `DocumentModel` to `LlmstxtModel`.
2. Rename `DocumentTable` and content-history alias to `com_wtllms.llmstxt` if content-history migration is accepted.
3. Rename form alias from `com_wtllms.document` to `com_wtllms.llmstxt` while the XML file may remain `document.xml` only temporarily, or rename it to `llmstxt.xml` for full clarity.
4. Change toolbar task from `document.apply` to `llmstxt.apply`.
5. Delete `DocumentController` and `View/Document`.
6. Replace REST `/document` with `/llms.txt` or `/llmstxt`; if public release has not happened yet, drop `/document` instead of keeping compatibility.

### 2. Generation is still inside the old model

`DocumentModel::generateFiles()` owns file generation, logging, root-file writes, `last_generated_at`, and `onWtllmsAfterGenerateJson` dispatch.

Audit conclusion: this should be a dedicated service before public release. The model should save/load form data; generation should be in a service such as `GenerationService` or `AiFilesGenerationService`.

Recommended cleanup slice:

- Create a generation service that accepts the singleton `llms.txt` state or ID.
- Move root writes for `llms.txt` and `llms.json` out of the model.
- Let `MainController` or a single `DisplayController` action call the generation service.
- Keep `TxtBuilderService` and `JsonBuilderService` focused on content building only.

### 3. `llms-full` cleanup is incomplete across release surfaces

Current source after previous cleanup has live `llms-full` references only in installer cleanup, which is acceptable. However:

- `.packages/pkg_wtllms_1.0.0.zip` still contains `View/Llmsfull`, `tmpl/llmsfull`, `DocumentModel`, and old `DocumentController` entries.
- Installed `joomla.local` payload is version `0.1.30` and still contains old `llmsfull` code, forms, language strings, SQL update files, and API `DocumentController`.
- `.webtolk/context/project-context.yaml` and several architecture/release artifacts still describe `llms-full.txt` as active.

Audit conclusion: source cleanup is not enough. Public release is blocked until package rebuild and install/update smoke prove the package and installed payload match source.

### 4. `.webtolk` artifacts contain stale active requirements

Stale or contradictory items were found in:

- `.webtolk/context/project-context.yaml`
- `.webtolk/artifacts/architecture/architecture.md`
- `.webtolk/artifacts/architecture/technical-specification.md`
- `.webtolk/artifacts/architecture/implementation-plan.md`
- `.webtolk/artifacts/release/migration-notes.md`
- `.webtolk/artifacts/release/release-notes.md`
- `.webtolk/artifacts/release/patch.md`

Examples include active-scope mentions of `/llms-full.txt`, `llms_full_txt`, `view=llmsfull`, `DocumentModel`, `com_wtllms.document`, `/document`, old `source_type/custom_url`, and historical SQL columns.

Audit conclusion: before public release, keep historical changelog entries only where clearly historical; update current-context and release-current artifacts so they do not instruct future agents or release work to restore removed surfaces.

## Medium Priority Findings

### 5. REST route names do not match form/source-of-truth language

Current active REST still exposes:

- `GET/PATCH /api/index.php/v1/wtllms/document`
- schema descriptor path key `document`

But the accepted form is `llms.txt`, not `document`.

Recommended before public release: rename REST to `GET/PATCH /api/index.php/v1/wtllms/llms.txt` or `/llmstxt`, and update `SchemaDescriptorService`. Because the public release has not shipped, do not preserve stale `/document` unless there is an external dependency not recorded in this audit.

### 6. Some controllers are not old noise, despite the one-DisplayController direction

Active form/list tasks still depend on item/list controllers:

- `ProfileController`: toolbar `profile.apply`.
- `ImportController`: toolbar `import.apply` / `import.save`.
- `IntentController` and `IntentsController`: CRUD/list toolbar tasks.
- `PageController` and `PagesController`: CRUD/list toolbar tasks.
- `MainController`: only `main.generate`.

Audit conclusion: only `DocumentController` is confirmed obsolete. Removing all controllers requires a deliberate routing/task rewrite. If the desired architecture is truly one `DisplayController`, every toolbar task must be remapped and tested; otherwise keep controllers for real CRUD forms.

### 7. Table name still says `#__wtllms_documents`

The physical table name persists in source and installed DB. It currently stores singleton `llms_txt` and `last_generated_at`, plus Joomla system fields.

Recommended options:

- Conservative: keep table name for pre-public release, but rename PHP model/table/content type to `Llmstxt`.
- Clean break before public release: migrate/rename table to `#__wtllms_llmstxt` or a clearer singleton table name, update install/uninstall SQL and postflight migration. This is heavier but removes the last major `document` concept.

## Low Priority / Keep

- `raw_json_override`, `raw_json`, and `extensions_json` match visible Import/Profile forms and current model/service handling. Not garbage.
- `use_schema_org` is visible in Profile form and modeled; it is reserved/inactive but intentionally user-visible. Keep unless the form should hide it before public release.
- `source_type` found in old artifacts only, not active source forms/models. Treat artifact cleanup, not source cleanup.

## Installed Stand State

`joomla.local` database metadata:

- Installed component/package/plugins are still `0.1.30`.
- `hds5i_wtllms_documents` live columns are already cleaned: no `llms_full_txt`, `json_header`, `json_sections`, `json_footer`, `last_generation_result`.
- `hds5i_content_types` still has `com_wtllms.document`; `com_wtllms.llmstxt` does not exist.

Installed filesystem payload is stale and still contains old `llmsfull` and old API/controller files. It must be refreshed through Joomla update/install after rebuilding the package.

## Release Blockers

1. Dirty source tree contains unfinished cleanup changes from the prior slice; do not publish the existing ZIP.
2. `.packages/pkg_wtllms_1.0.0.zip` is stale and still includes removed `llmsfull` files.
3. Installed `joomla.local` payload is stale `0.1.30` and does not prove the current source.
4. Current source still has old `Document*` naming and `/document` REST contract that contradict the accepted form-first product model.
5. `.webtolk` current-context and release artifacts still contain stale active requirements.

## Recommended Order

1. Finish source refactor: `DocumentModel -> LlmstxtModel`, generation service, remove `DocumentController`, remove `View/Document`, remove `/document` REST route or rename it.
2. Decide table/content-history alias strategy: rename now before public release or keep table only as internal compatibility.
3. Clean current `.webtolk` context/current release artifacts so future flow does not restore stale `llms-full` or `document` surfaces.
4. Rebuild package.
5. Install/update on `joomla.local` through normal Joomla path.
6. Verify forms, dashboard generation, `/llms.txt`, `/llms.json`, public schema, protected REST, installed file absence, package archive guards.

## Evidence Commands

- `rg -n "Document(Model|Table|Controller)|view=document|task=document|com_wtllms\.document|v1/wtllms/document|llms-full|llms_full|json_header|last_generation_result" ...`
- `tar -tf .packages/pkg_wtllms_1.0.0.zip | Select-String -Pattern "Llmsfull|llmsfull|llms-full|DocumentModel|DocumentController|View/Document"`
- MariaDB checks against `joomla.local` for extension versions, table columns, and content type aliases.

## Status

Audit only. No application code was changed in this audit pass.
