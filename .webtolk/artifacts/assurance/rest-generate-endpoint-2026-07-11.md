# REST generate endpoint assurance - 2026-07-11

## Scope

Add an authenticated REST API method to generate root WT LLMs files.

## Implementation

- Route: POST /api/index.php/v1/wtllms/generate.
- Route owner: plg_webservices_wtllms/src/Extension/Wtllms.php.
- Controller task: WtllmsController::generateFiles().
- ACL: Joomla API authentication plus component action wtllms.generate.
- Generation path: existing GenerationService::generate(1).
- Response shape: success=true, data.urls, and data.llmstxt including file metadata.

## Verification

- php -l com_wtllms/api/src/Controller/WtllmsController.php: passed.
- php -l plg_webservices_wtllms/src/Extension/Wtllms.php: passed.
- php -l com_wtllms/admin/src/Service/SchemaDescriptorService.php: passed.
- git diff --check: passed without whitespace errors; only existing CRLF warnings were reported.
- Package build: .packages/pkg_wtllms_1.0.0.zip, SHA256 9727AE0B24CE5E0203CD5FE1F7C6DEC4A8798D4747239CE671A13E2F090E1BD8, size 125322 bytes.
- ZIP guard: packaged webservices route, API controller task, and schema generate endpoint are present.
- Local install: php cli/joomla.php extension:install --path=...pkg_wtllms_1.0.0.zip on joomla.local passed.
- Authenticated runtime: POST http://joomla.local/api/index.php/v1/wtllms/generate with Basic Auth returned success=true, public URLs, last_generated_at=2026-07-11 13:53:12, and file metadata for llms.txt and llms.json.
- Unauthenticated runtime: POST http://joomla.local/api/index.php/v1/wtllms/generate returned HTTP 401 with Joomla API JSON error payload.
- Public schema: /api/index.php/v1/wtllms/llmsjson/schema includes workflow step generate and source endpoint /api/index.php/v1/wtllms/generate.
- Public files after generation: /llms.txt HTTP 200, /llms.json HTTP 200 and valid JSON with generated_at=2026-07-11T13:53:12+00:00.

## Residual Risk

- Browser installer path was not used for this local install because the available MCP browser toolset in this turn does not expose local ZIP upload. Joomla CLI install was used as a scoped fallback.
