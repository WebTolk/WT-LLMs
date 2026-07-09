# TODO

## 2026-07-07 - Active backlog

| Priority | Task | Files | Done when |
|---|---|---|---|
| P1 | DONE 2026-07-07: reduce builder-service duplication without changing generated output contracts. | `com_wtllms/admin/src/Service/JsonBuilderService.php`; `com_wtllms/admin/src/Service/TxtBuilderService.php`; `com_wtllms/admin/src/Service/BuilderSupportService.php` | Shared helper behavior is defined once, and local static/helper-smoke verification confirms preserved parsing/normalization rules for both builders. |
| P1 | DONE 2026-07-06: refine Markdown cleanup selectors so business content survives mixed-content layouts. | `plg_system_wtmdsitealternateversion/src/Extension/WtMdSiteAlternateVersion.php`; `plg_system_wtmdsitealternateversion/wtmdsitealternateversion.xml`; plugin language files | `preserve_selectors` is available, cleanup no longer strips the tested JoomShopping product content, and live `demo-j5` proof confirms `test-product-1.md` keeps the product body while breadcrumbs and JSON-LD remain. |
| P1 | DONE 2026-07-01: enforce a single generation entrypoint. | `com_wtllms/admin/src/Controller/DocumentController.php`; `com_wtllms/api/src/Controller/DocumentController.php`; `plg_webservices_wtllms/src/Extension/Wtllms.php`; `com_wtllms/admin/src/Controller/MainController.php`; `com_wtllms/admin/tmpl/main/default.php` | Admin `DocumentController::generate()`, API `DocumentController::generate()`, and REST route `POST v1/wtllms/document/generate` are removed; active generation remains only `main.generate`. |
| P1 | DONE 2026-07-01: consolidate REST API controllers to the minimum endpoint surface. | `com_wtllms/api/src/Controller/WtllmsController.php`; deleted `com_wtllms/api/src/Controller/{Document,Import,Intents,Pages,Profile,Schema}Controller.php`; `plg_webservices_wtllms/src/Extension/Wtllms.php`; `com_wtllms/admin/access.xml` | ACL audit confirms no per-entity permission scopes; all active REST routes resolve through one `WtllmsController`; public schema remains public; protected operations still pass. |
| P1 | DONE 2026-06-29: fix unauthenticated protected REST responses returning HTTP 500 with empty message. | `plg_webservices_wtllms/src/Extension/Wtllms.php`; Joomla webservices route defaults | Unauthenticated protected `GET /api/index.php/v1/wtllms/profile` returns controlled Joomla API auth denial (`401`) instead of `500 {"error":true,"code":0,"message":""}`; public `/llms.json/schema` remains HTTP 200; removed `/schema` route returns HTTP 404. |
| P2 | DONE 2026-06-29: remove API transport model wrappers and keep REST controllers as a thin bridge to administrator models. | `com_wtllms/api/src/Controller/*.php`; `com_wtllms/admin/src/Model/*.php`; `com_wtllms/script.php`; deleted `com_wtllms/api/src/Model/*.php` | Package/browser/runtime verification passed; public `llms.json/schema` remains HTTP 200, protected REST endpoints still work, and installer update removes obsolete installed API model files. |
| P3 | DONE 2026-06-29: delete orphaned `COM_WTLLMS_TOOLBAR_GENERATE` language keys left after toolbar cleanup. | `com_wtllms/admin/language/en-GB/com_wtllms.ini`; `com_wtllms/admin/language/ru-RU/com_wtllms.ini` | Source, package archive, and installed stand language files contain no `COM_WTLLMS_TOOLBAR_GENERATE`; `COM_WTLLMS_TOOLBAR_PREVIEW` remains present. |

## Reconciliation Notes

- There is no active implementation backlog at the moment.
- There is no unresolved product-scope question from the demo-j5 investigation: the owner clarified that whole-page vs component-only Markdown extraction is already controlled by the existing plugin parameter.
- The next action is fresh `intake-scope`; if demo-j5 parity is revisited later, check the saved plugin extraction parameter first.
