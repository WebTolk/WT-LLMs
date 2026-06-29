# Architecture: Universal llms.json Structure And API

## Platform Readiness
Loaded Joomla platform knowledge:

- `E:/.agents/platforms/joomla/platform.json`
- `E:/.agents/docs/joomla-toolkit/joomla-architecture-rules.md`
- `E:/.agents/docs/joomla-toolkit/joomla-extension-structures.md`
- `E:/.agents/docs/joomla-toolkit/joomla6-rest-api-core-full.md`
- Context7 `/joomla/manual` REST/webservices and form XML references.

## Data Model
Use dedicated component tables rather than encoding everything in one raw JSON field.

Tables:

- `#__wtllms_profiles`: singleton profile, geo, contacts, AI rules, schema usage flags.
- `#__wtllms_intents`: CRUD dictionary of intents.
- `#__wtllms_pages`: canonical pages with JSON-encoded `intent_ids`.

Existing `#__wtllms_documents` remains the generation document for `llms.txt`, `llms-full.txt`, and compatibility fields.

## Admin Views
Add under component submenu:

- `llmsjsonprofile`: profile, geo, contacts, AI rules.
- `intents`: intent list.
- `intent`: intent edit.
- `pages`: canonical pages list.
- `page`: canonical page edit.
- existing `llmsjson`: generated JSON preview/generate surface.

## JSON Output
Base shape:

```json
{
  "schema_version": "1.0",
  "language": "ru",
  "site": "https://example.com/",
  "profile": {},
  "geo": {},
  "contacts": {},
  "canonical_pages": [],
  "intents": [],
  "ai_usage_guidelines": [],
  "do_not_claim": [],
  "fallback_behavior": "",
  "generated_at": "YYYY-MM-DD"
}
```

Empty optional sections are not emitted.

## Field Semantics
- Comma-separated fields are normalized into trimmed arrays.
- Datalist/options are hints only; custom text remains valid.
- Contact values are rendered through content plugins and then stripped from HTML tags before writing JSON.
- Intent IDs are stable machine keys used by canonical pages.
- Canonical page `intent_ids` is a multiselect from existing intents.

## REST API
Add `plg_webservices_wtllms` to register API routes.

Initial route group:

- profile get/update;
- intents CRUD;
- pages CRUD;
- generated JSON preview/get;
- schema descriptor get.

API controllers live in `api/components/com_wtllms` and reuse administrator models/tables where possible, following Joomla API MVC conventions.

## Schema Descriptor
Provide a machine-readable descriptor for AI agents:

- field names;
- types;
- descriptions;
- examples;
- required/optional status;
- notes about empty-section omission and contact rendering.

Use JSON Schema-like structure rather than XML DTD because the target artifact is JSON. Keep user-facing wording as "schema descriptor" in UI/help.

## Logging
Add component-wide log service writing to Joomla logs path, category `com_wtllms`.

Log at least:

- profile save;
- intent create/update/delete;
- page create/update/delete;
- JSON generation;
- REST write actions;
- schema descriptor access errors if any;
- plugin trigger exceptions or mutations summary.

## Plugin Trigger
Add before-save trigger:

- `onWtllmsBeforeGenerateJson`

Payload:

- context `com_wtllms.llmsjson`;
- document/profile data;
- generated JSON array by reference or mutable event argument;
- component params.

Add after-save trigger if feasible:

- `onWtllmsAfterGenerateJson`

## Versioning
This changes schema and delivery surface, so bump package/component/plugin/build configs to `0.1.9` and add SQL update `0.1.9.sql`.
