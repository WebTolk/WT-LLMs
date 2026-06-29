# Impact Analysis

## 2026-06-23 - Audit point 6 impact

### Runtime Surface
- WT LLMs custom REST write endpoints only:
  - `PATCH /v1/wtllms/profile`;
  - `POST/PATCH /v1/wtllms/intents`;
  - `POST/PATCH /v1/wtllms/pages`;
  - `PATCH /v1/wtllms/llms.txt`.

### Behavioral Impact
- Malformed JSON is not treated as a transport-level client error.
- Several endpoints currently return success/no-op for malformed JSON.
- `IntentsController::add()` can reach the insert path with empty/default values.
- Some validation branches try to report client errors, but the current custom JSON response path still emits `HTTP 200 OK`.

### Joomla-Canon Impact
- The current behavior diverges from the intended Joomla API shape because these controllers bypass Joomla `ApiController` form-validation and exception-response flow.
- The fix should move behavior closer to Joomla’s canonical request/error lifecycle without changing Joomla core itself.

### Operational Impact
- API clients cannot reliably distinguish:
  - malformed request bodies;
  - valid empty/no-op updates;
  - field-level validation failures.
- Client retries and automation can falsely interpret failed writes as successful operations.

### Assurance Impact
- Audit point 6 cannot be considered fixed by `JSON_THROW_ON_ERROR` alone.
- Response semantics must also be verified:
  - actual HTTP status code;
  - actual `Content-Type`;
  - body shape for malformed JSON.

## 2026-06-23 - Audit point 5 impact

### Runtime Surface
- Frontend Markdown responses only.
- No component schema, REST contract, or database changes.

### Behavioral Impact
- `force_update=1` becomes an ignored public parameter instead of a cache bypass trigger.
- Canonical URL and alternate Markdown URL remain normalized without `force_update`.
- Existing cache-key behavior for the remaining query string is intentionally unchanged in this slice.

### Security And Load Impact
- Removes a trivial public path for forcing expensive Markdown regeneration on guest traffic.
- Does not address broader cache-key/query explosion concerns; that remains consciously deferred by owner instruction.

## Runtime Surface
- Frontend site requests only.
- Administrator/API/CLI requests are ignored except administrator extension configuration.
- HTML responses receive one alternate `<link>` tag when plugin is enabled.
- Markdown requests replace final response body and headers.

## Compatibility
- Joomla 5/6 modern plugin structure with service provider and typed events.
- PHP 8.3 code style.
- No Composer dependency required.

## Caching Impact
- Guest Markdown responses may be cached under group `plg_system_mdsitealternateversion_markdown`.
- Authenticated users bypass cache to avoid leaking permission-scoped content.
- Content save/delete/state-change clears the plugin cache group.

## SEO Impact
- Markdown representations are explicitly `noindex, nofollow` and canonicalized to HTML URL.
- HTML canonical content remains unchanged.

## Security Impact
- Markdown generation reads rendered output only.
- Request inputs are read via Joomla input/server bag and Uri.
- Forms/scripts/styles/interactive elements are stripped from Markdown.
- Public `force_update` no longer changes cache behavior.

## Operational Impact
- Extension package must be installed and plugin enabled.
- For `.md` URLs, plugin should be ordered before System - SEF if redirects occur.

## 0.1.5 Impact Addendum
- Runtime generation is unchanged.
- Database schema is unchanged.
- Administrator UI gains one outbound toolbar link per WT LLMs edit view.
- Browser behavior is limited to opening existing physical root files; failed/missing files remain visible through normal HTTP response behavior.
- Package version changes from `0.1.4` to `0.1.5`.

## 2026-06-23 - API cleanup impact after route audit

### Architectural impact
- No new API architecture should be introduced.
- The cleanup must preserve Joomla's canonical split:
  - `webservices` plugin owns route registration;
  - API controllers remain thin request adapters;
  - administrator models/services own persistence and domain behavior.

### Refactoring impact
- Wholesale deletion of `/api` controllers is currently unsafe because live routes still resolve into those controller/task names.
- The realistic cleanup surface is internal duplication:
  - dead helper parameters;
  - redundant response branches;
  - duplicate mapping code that can be collapsed into administrator model methods;
  - unused imports/methods left after the earlier rewrite.

### Assurance impact
- Any further `/api` cleanup must re-verify:
  - route/task reachability from `plg_webservices_wtllms`;
  - malformed JSON behavior with real `400` JSON response;
  - authenticated CRUD and generate endpoints on `joomla.local`.
