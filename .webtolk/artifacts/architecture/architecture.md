# Architecture

## 2026-07-01 - Current API Controller Surface

- WT LLMs REST now uses one route-bound API controller: `com_wtllms/api/src/Controller/WtllmsController.php`.
- `AbstractApiController` remains an internal base for shared ACL, JSON input, model lookup, id guards, and JSON response helpers.
- External REST URLs remain:
  - public `GET /api/index.php/v1/wtllms/llms.json/schema`;
  - authenticated `GET/PATCH /api/index.php/v1/wtllms/profile`;
  - authenticated `GET/PATCH /api/index.php/v1/wtllms/document`;
  - authenticated `GET/PATCH /api/index.php/v1/wtllms/import`;
  - authenticated CRUD `/api/index.php/v1/wtllms/intents`;
  - authenticated CRUD `/api/index.php/v1/wtllms/pages`.
- Authenticated `POST /api/index.php/v1/wtllms/generate` is available by owner request and calls the same `GenerationService` as the administrator dashboard task `main.generate`.
- ACL remains component-level: REST tasks authorise `core.manage`, `core.create`, `core.edit`, and `core.delete` against `com_wtllms`.
- Business logic remains in administrator models and services; the API controller is transport only.

## 2026-06-23 - Audit Point 6 Target Design
- WT LLMs REST write endpoints keep the existing custom controller layer for this slice, but their request contract becomes strict and explicit.
- Shared request contract:
  - request body is required for write actions;
  - body must be valid JSON;
  - top-level payload must be a JSON object;
  - empty object `{}` is invalid for current write actions.
- Shared error contract:
  - malformed JSON, empty body, empty object, and invalid top-level JSON type terminate as `HTTP 400`;
  - field-level request validation errors also terminate as `HTTP 400`;
  - request errors are raised through Joomla-style exceptions, not returned as `success: false` under `200 OK`.
- Shared success contract:
  - successful responses keep explicit JSON bodies from the custom controllers;
  - the shared responder must emit real HTTP status and JSON content type on the wire.
- Architectural boundary:
  - audit point 6 corrects request parsing and response semantics only;
  - migration to Joomla `ApiController`, `AdminModel`, `Table`, and form validation is a separate larger refactor under audit point 7.

## 2026-06-23 - Audit Point 6 Shared Helper Shape
- `JsonControllerTrait` should become the single source of truth for:
  - strict JSON body decoding;
  - request-format exception raising;
  - JSON success response emission with real headers/status.
- Expected helper responsibilities:
  - decode raw body with `JSON_THROW_ON_ERROR`;
  - reject empty raw body;
  - reject non-array decoded values;
  - reject top-level list payloads;
  - reject empty associative payloads for current write endpoints;
  - centralize JSON response emission so all controllers stop duplicating transport behavior.

## 2026-06-23 - Audit Point 5 Adjustment
- Public `force_update=1` is no longer part of the runtime contract.
- Markdown cache reads/writes continue to depend on canonical URL, language tag, extraction mode, and selector.
- If `force_update` appears in the public request, it is ignored and stripped from canonical and alternate Markdown URLs so it cannot create a distinct functional variant.

## Package
`plg_system_mdsitealternateversion` installable Joomla plugin.

## Package Redesign Target
The next architecture iteration should replace the single-plugin deliverable with package `pkg_wtllms`.

Package members:
- `com_wtllms`: administrator component for llms file configuration, versioned content, generation actions, and future statistics views.
- `plg_system_wtmdsitealternateversion`: renamed existing system plugin that keeps Markdown alternate response behavior.

## Package Child Layout
`0.1.2` uses flat child extension directories inside the package ZIP:

- `com_wtllms/`;
- `plg_system_wtmdsitealternateversion/`.

This follows Joomla 6.1 `PackageAdapter`: directory child entries are installed directly; archive child entries are unpacked first.

## `com_wtllms` File Generation
- Generate physical `llms.txt` in the Joomla site root.
- Generate physical `llms-full.txt` in the Joomla site root.
- Generate physical `llms.json` in the Joomla site root.
- Generated root files should be written through Joomla filesystem APIs with explicit success/error reporting.

## 0.1.4 Administrator Views
- `llms.txt`, `llms-full.txt`, and `llms.json` are separate administrator views:
  - `view=llmstxt`;
  - `view=llmsfull`;
  - `view=llmsjson`.
- The component manifest declares separate administrator submenu links for the three views.
- Postflight normalizes existing administrator menu links so package updates route to the new views.
- The views share the singleton `DocumentModel` and `com_wtllms.document` content-history type because all fields belong to one generated-files profile.
- Edit layout follows Joomla article-edit ergonomics: main content in the wide left column and details/generation metadata in the right column.

## `llms.txt` Editing Model
`llms.txt` is independent from the structured `llms.json` form.

- Administrator pastes or edits the complete ready Markdown content in one large editor/textarea.
- The component writes that content as physical `/llms.txt`.
- The component may validate basic `llms.txt` shape later, but must not force section-by-section construction in the MVP.
- This supports copying a finished `llms.txt` generated in an AI chat without rebuilding it manually in Joomla fields.

## `llms.json` MVP Shape
`llms.json` is independent from `llms.txt` and is manually filled in Joomla so important URLs are selected and generated correctly.

Single-page admin form, no tabs:

1. Header
   - Raw JSON textarea.
   - Stored as object/array fragment and merged before generated sections.

2. Sections
   - Repeatable subform.
   - Each row contains:
     - `title`
     - `intent`
     - repeatable `links`

3. Section Links
   - Nested repeatable subform inside a section.
   - Each link supports menu item or custom URL.
   - Generated URLs must be absolute.

4. Footer
   - Raw JSON textarea.
   - Stored as object/array fragment and merged after generated sections.

Generated JSON depth should not exceed three levels:
- top-level header/footer/sections;
- section rows;
- link rows.

Shared link row contract:
- `source_type`: `menu_item` or `custom_url`
- `menu_item_id`: integer, nullable
- `custom_url`: string, nullable
- `title_override`: optional
- Generated output uses only the final absolute URL unless a target JSON section needs more metadata.

## Versioning
Editable llms profile/document data should be a Joomla versionable entity with a stable type alias, for example `com_wtllms.document`, so toolbar versions/content history can track changes. Versioning covers the manual `llms.txt` Markdown, manual `llms-full.txt` Markdown, and the structured `llms.json` form data.

## Statistics Boundary
Physical root files can bypass Joomla when served by Apache/Nginx. Runtime hit statistics therefore belong in a separate optional layer:
- system plugin if requests are routed through Joomla;
- rewrite/controller route if exact Joomla-side tracking is required;
- server access-log import for physical-file traffic.

## Files
- `plugins/system/mdsitealternateversion/mdsitealternateversion.xml`: manifest, params, namespace, language/files.
- `plugins/system/mdsitealternateversion/services/provider.php`: registers plugin through Joomla DI.
- `plugins/system/mdsitealternateversion/src/Extension/MdSiteAlternateVersion.php`: request detection, rendering hooks, cache, conversion.
- `plugins/system/mdsitealternateversion/language/en-GB/*.ini`: administrator labels/descriptions.
- `.webtolk/build/package.config.json` and `phing.xml`: shared packager bridge.

## Event Flow
1. `onAfterInitialise`: detect `.md`; strip suffix from current Uri/input before routing.
2. `onBeforeRender`: for Markdown requests, capture component buffer when available.
3. `onBeforeCompileHead`: for normal HTML requests, inject Markdown alternate link.
4. `onAfterRender`: for Markdown requests, load/store cache, extract configured HTML surface, convert to Markdown, set headers/body.
5. Content save/delete/state events: clear plugin cache group.

## Markdown Document Shape
- YAML frontmatter with `title`, `description`, `url`, `date`, `language`.
- Clean Markdown page body.
- Optional `## JSON-LD Schema` section with one fenced `json` block per extracted schema script.

## Cache Key
`md:` + SHA-256 of canonical URL, language tag, extraction mode, selector.

Public `force_update` is not a cache-key dimension and no longer bypasses cache reads.

## Header Contract
- `Content-Type: text/markdown; charset=utf-8`
- `X-Markdown-Tokens: <estimated count>`
- `Vary: Accept`
- `X-Robots-Tag: noindex, nofollow`
- `Link: <canonical-url>; rel="canonical"`

## Fallbacks
- Disabled plugin param: no behavior.
- Component buffer empty: use full rendered body.
- CSS selector misses: use full rendered body.

## 0.1.5 Preview Toolbar Architecture
- Preview is a toolbar link, not a state-changing task.
- The shared edit view owns rendering of the link.
- Concrete document views own only their root-file mapping.
- URL generation uses `Uri::root()` plus a fixed filename.
- Link rendering uses Joomla core toolbar API rather than custom toolbar markup.
- Guest cache unavailable: generate fresh response.

## 2026-06-23 - WT LLMs API rewrite architecture

### Goal
- Rebuild the WT LLMs REST API around the real administrator entities and workflows.
- Remove old API-only surfaces that do not exist in the administrator UX.
- Keep only one legacy behavior: public access to the `llms.json` agent schema endpoint.

### Layer split
- `plg_webservices_wtllms`
  - owns route registration only;
  - uses Joomla CRUD routing for collection resources where possible.
- `com_wtllms/api`
  - owns request decoding, ACL checks, transport shaping, and REST-only normalization;
  - must stay thin and must not own SQL or generation rules.
- `com_wtllms/admin`

## 2026-07-06 - Markdown cleanup selector strategy for mixed-content layouts

### Problem statement

- On `demo-j5`, the JoomShopping product page renders the real product body inside `form.mb-4.row.g-0.jshop`.
- Markdown extraction itself succeeds, but the cleanup layer removes the product body before conversion.
- The current cleanup is too aggressive because it treats `<form>` as unconditional noise and the current selector subset is too weak for precise noisy-form targeting.

### Target cleanup pipeline

1. Extract source HTML using the current extraction strategy.
2. Resolve the extraction root and mark it as protected.
3. Remove only structural non-content tags by default:
   - `script`
   - `style`
   - `noscript`
   - `iframe`
   - `template`
4. Match and mark `preserve_selectors`.
5. Apply explicit `strip_selectors`.
6. Apply optional heuristic noise cleanup for obvious utility blocks.
7. Convert the remaining DOM to Markdown.

### Protection model

- The extraction root is always protected.
- Nodes matched by `preserve_selectors` are also protected.
- Protected nodes win over explicit strip selectors and heuristics.
- If a removable candidate contains a protected descendant, the candidate is skipped instead of removing the whole subtree.

### Selector model v2

Keep a bounded selector grammar instead of importing a full CSS engine, but expand it enough for precise cleanup:

- comma groups;
- descendant chains;
- exact simple selectors with:
  - optional tag;
  - optional `#id`;
  - zero or more `.class` tokens.

Examples:

- `form#callback`
- `form.form-select#callback`
- `.sidebar form#callback`
- `aside .poll-form`

### Form handling rule

- `<form>` is not globally removable by default.
- Form removal is allowed only by explicit selector rules or narrow heuristics.
- The manifest default strip list must not include raw `form`.

### Administrator contract

Three independent controls should exist:

- `strip_selectors`: remove these exact nodes when safe.
- `preserve_selectors`: never remove these nodes during cleanup.
- `cleanup_mode`: `minimal`, `selectors_only`, or `heuristic`.

Recommended default: `minimal`.

### Compatibility note

This keeps the existing no-dependency architecture. The change is in cleanup policy and selector parsing, not in the extraction trigger model, cache contract, or head discovery behavior.
  - remains the source of truth for persistence, validation, generation, and schema-building services.

### API transport rule
- API-specific wrapper models are intentionally absent.
- `com_wtllms/api/src/Controller/WtllmsController.php` is the thin transport surface and delegates directly to administrator models/services through the component MVC factory.
- Administrator models remain the domain owners for persistence, validation, normalization, and generated-file behavior.

### New route map
- `GET/PATCH /api/index.php/v1/wtllms/profile`
  - singleton profile surface aligned with the administrator Profile view.
- `GET/PATCH /api/index.php/v1/wtllms/document`
  - singleton document surface aligned with the administrator `llms.txt` / `llms-full.txt` editor data.
- `GET/PATCH /api/index.php/v1/wtllms/import`
  - singleton raw `llms.json` override surface aligned with the administrator Import view.
- `GET/GET:id/POST/PATCH/DELETE /api/index.php/v1/wtllms/intents`
  - canonical CRUD resource.
- `GET/GET:id/POST/PATCH/DELETE /api/index.php/v1/wtllms/pages`
  - canonical CRUD resource.
- `GET /api/index.php/v1/wtllms/llms.json/schema`
  - public schema endpoint retained from the old API.

### Removed API surfaces
- `/api/index.php/v1/wtllms/document/generate`
- `/api/index.php/v1/wtllms/llms.txt`
- `/api/index.php/v1/wtllms/llms.txt/generate`
- `/api/index.php/v1/wtllms/llms.json/generate`
- `/api/index.php/v1/wtllms/json`
- `/api/index.php/v1/wtllms/schema`

### Controller rule
- API controllers do not perform SQL queries and do not construct domain payloads directly.
- Each API controller delegates to one API model method or one administrator service call.
- The only controller-owned logic is:
  - route/task entry;
  - ACL gate;
  - request JSON decoding;
  - response emission.

### Generation rule
- REST generation is intentionally absent.
- File generation must go through the administrator dashboard task `main.generate`, which calls `DocumentModel::generateFiles(1)`.
- REST may edit stored data but must not expose a second generated-file write endpoint.

### Schema rule
- `SchemaDescriptorService::getLlmsJsonAgentSchema()` remains the public machine-facing contract.
- The schema content must describe the rewritten route set rather than the historical endpoints.
