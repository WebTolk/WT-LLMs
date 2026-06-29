# Investigation Report

## 2026-06-23 - Audit Point 6

### Finding
- Confirmed. `com_wtllms/api/src/Controller/JsonControllerTrait.php` treats malformed JSON as an empty array instead of a request error.
- The issue is broader than the audit note: in this custom controller stack, malformed JSON does not only degrade to an empty request, it also combines with custom response handling that still emits `HTTP 200 OK` and `Content-Type: text/html` for error bodies.

### Current Code Path
- `com_wtllms/api/src/Controller/JsonControllerTrait.php`
  - `getJsonInput()` reads `$this->input->json->getRaw()`;
  - returns `[]` for empty raw input;
  - calls `json_decode($raw, true)` without `JSON_THROW_ON_ERROR`;
  - returns `[]` again when decode fails or the result is not an array.
- The trait is used by:
  - `DocumentController`;
  - `ProfileController`;
  - `IntentsController`;
  - `PagesController`;
  - `JsonController`;
  - `SchemaController`.

### Endpoint Impact
- `ProfileController::edit()`:
  - malformed JSON becomes `[]`;
  - no columns are updated;
  - controller still logs a profile update and returns `{"success": true}`.
- `IntentsController::edit()`:
  - malformed JSON becomes `[]`;
  - no fields are updated;
  - controller still logs success and returns `{"success": true, "id": ...}`.
- `IntentsController::add()`:
  - malformed JSON becomes `[]`;
  - insert path still runs with default/empty values;
  - static analysis shows this can create an effectively blank intent row.
- `PagesController::edit()`:
  - malformed JSON becomes `[]`;
  - link validation exits early for edit when no relevant keys are present;
  - controller still logs success and returns `{"success": true, "id": ...}`.
- `PagesController::add()`:
  - malformed JSON becomes `[]`;
  - validation fails, but with a secondary field-level message (`menu_item_id is required...`) instead of “invalid JSON”.
- `DocumentController::edit()`:
  - malformed JSON becomes `[]`;
  - controller returns the secondary field-level message `llms_txt or content is required.` instead of an invalid-body error.

### Runtime Evidence
- Safe malformed-JSON `PATCH` to `/api/index.php/v1/wtllms/profile` returned `HTTP 200 OK` with body:
  - `{"success": true}`.
- Safe malformed-JSON `PATCH` to `/api/index.php/v1/wtllms/llms.txt` returned `HTTP 200 OK` with body:
  - `{"success": false, "error": "llms_txt or content is required."}`.
- Conclusion: the current system does not surface malformed JSON as a transport/request-format error at all.

### Joomla Core Canon Review
- Local Joomla input class `libraries/vendor/joomla/input/src/Json.php` also decodes raw JSON silently into an array and normalizes non-array results to `[]`.
- Local Joomla `libraries/src/MVC/Controller/ApiController.php` also starts from `json_decode($this->input->json->getRaw(), true)` in `save()`.
- However, Joomla core then pushes the request through:
  - model-backed form validation;
  - `InvalidParameterException` for invalid request data;
  - framework-managed response rendering.
- This project does not follow that controller path:
  - WT LLMs API controllers extend `BaseController`, not Joomla `ApiController`;
  - request parsing, validation, response body, and response headers are all custom in `JsonControllerTrait`.

### Additional Response-Handling Finding
- `JsonControllerTrait::sendJson()` sets headers and then calls `$this->app->close()`.
- Local Joomla application `AbstractApplication::close()` immediately calls `exit()`; it does not flush response headers itself.
- Runtime evidence shows that the current custom JSON path returns default `HTTP 200 OK` and `Content-Type: text/html; charset=UTF-8`, even when the body represents an error.
- Therefore, meeting the audit requirement for “return HTTP 400 with a clear message” requires more than changing `json_decode()` alone; the response path must also align with Joomla’s actual response lifecycle.

### Joomla-Canonical Direction
- Narrow direction consistent with Joomla core patterns:
  - keep using raw request input as the source;
  - fail fast on malformed JSON before field-level validation;
  - surface a real request error through exception/response handling rather than silently converting to `[]`;
  - use a real `400` response path instead of body-only pseudo-errors.
- Pragmatic consequence for this repo:
  - audit point 6 likely needs two coupled fixes:
    1. strict malformed-JSON detection in `getJsonInput()`;
    2. correction or replacement of `sendJson()` so status and content type actually reach the client.

## 2026-06-23 - Audit Point 5

### Finding
- The audit concern was valid: `plg_system_wtmdsitealternateversion` read `force_update` from public input in `handleAfterRender()` and used it to skip cached guest Markdown.
- The special handling existed only in one runtime branch; URL canonicalization and alternate-link helpers already stripped `force_update` from generated URLs.

### Code Path
- `plg_system_wtmdsitealternateversion/src/Extension/WtMdSiteAlternateVersion.php`
  - `handleAfterRender()`: read `force_update` and bypassed `readCache()`;
  - `getCanonicalUrl()`: removed `markdown` and `force_update` from canonical URL query;
  - `getMarkdownUrl()`: removed `markdown` and `force_update` before generating alternate Markdown URL.

### Joomla Pagination Reference
- Local Joomla 6.1 core `libraries/src/Pagination/Pagination.php` uses a whitelist model, not raw query propagation.
- `Pagination::$paramsFromRequest` contains only selected request keys such as `format`, `option`, `controller`, `view`, `layout`, `task`, `template`, `templateStyle`, `tmpl`, `tpl`, `id`, and `Itemid`.
- `setUrlParamsFromRequest()` copies only those allowed router vars into `additionalUrlParams`, after input filtering.
- Pagination link generation then appends only `additionalUrlParams` plus the pagination start variable.
- Conclusion: Joomla core itself prefers explicit allowed-parameter routing for pagination URLs. For this slice, that is reference knowledge only; the plugin cache-key strategy remains unchanged by owner decision.

## Sources
- Public Tassos documentation page opened 2026-05-22: `https://www.tassos.gr/docs/google-structured-data/functionality/html-to-markdown`.
- Joomla platform/toolchain contracts from `E:/.agents`.
- Joomla manual via Context7 `/joomla/manual`.
- Local Joomla 5.4.5/6.x core cache/system plugin examples.

## Target Behavior Extracted From Public Documentation
- Markdown conversion can be enabled globally and applies to any Joomla page.
- Extraction modes: component buffer, CSS selector, full page.
- Request paths: `.md` suffix, `?markdown=1`, `Accept: text/markdown`.
- Markdown response includes YAML frontmatter, cleaned page content, full JSON-LD schema block, token count, noindex robots header, canonical link, and `Vary: Accept`.
- HTML response advertises Markdown using `<link rel="alternate" type="text/markdown">`.
- Cache key includes URL/language; logged-in users are not cached.
- If `.md` redirects, system plugin ordering should be before Joomla SEF.

## Repository State
- New repository with `.idea`, `.serena`, and copied `.webtolk`; no source files existed before this task.
- PhpStorm project is open; no VCS root detected by PhpStorm MCP.

## Implementation Consequences
- System plugin is the correct extension type because request negotiation, route normalization, response replacement, and head injection happen at application level.
- No custom database table is needed.
- Original implementation can use DOMDocument/DOMXPath and Joomla cache APIs without external libraries.

## Risks
- `.md` route normalization depends on plugin ordering before SEF; document and set plugin ordering during verification if needed.
- CSS selector support will cover practical simple selectors (`#id`, `.class`, `tag`, `tag.class`, descendant selectors, comma groups), not the full CSS4 selector grammar.
- Component buffer availability depends on Joomla/template lifecycle; fallback to full rendered body is needed.

## 0.1.5 Investigation Addendum
- Current WT LLMs admin views share `DocumentEditView`, so a shared toolbar action is the narrowest implementation surface.
- Joomla 6.1 local core exposes `Toolbar::linkButton()` with `url()`, `target()`, and inherited `attributes()` accessors.
- The existing three concrete views can supply only a file-target property while preserving one model and one edit template.
- No schema or controller change is needed for a read-only preview link.

## 2026-06-23 - API cleanup investigation after route audit

### Platform context loaded
- Shared Joomla platform contract: `E:\.agents\platforms\joomla\platform.json`.
- Local Joomla knowledge: `README.md`, `joomla-architecture-rules.md`, `joomla6-rest-api-core-full.md` from `E:\.agents\docs\joomla-toolkit\`.
- Official live reference checked through Context7: `/joomla/manual`.

### Current repository finding
- `plg_webservices_wtllms/src/Extension/Wtllms.php` still registers active WT LLMs API routes and custom tasks for the current controller set.
- Current `/api` controllers are not free-standing business-logic classes anymore: source inspection shows the main controllers already delegate to administrator models through `getAdministratorModel(...)`.
- This matches Joomla core direction better than the earlier controller-local SQL variant: API controllers should stay thin, while domain logic lives in reusable administrator model/service layers.

### Canonical Joomla conclusion
- In Joomla, API is not a proxy to the administrator controller.
- The canonical reuse seam is `webservices` route registration plus thin API controllers plus shared administrator model/table/service logic.
- Therefore the right next step is not a blind `/api` purge and not an admin-controller bridge; it is a route-bound surface audit followed by selective deletion of dead API helpers/methods only.

### Safe next investigation target
- Build a matrix: route -> `controller.task` -> API method -> administrator model method.
- Mark each API surface as:
  - required entry point;
  - thin adapter still needed by route/task contract;
  - dead helper/import/branch safe to remove.
- Only after that matrix is complete should `/api` class or method deletion continue.
