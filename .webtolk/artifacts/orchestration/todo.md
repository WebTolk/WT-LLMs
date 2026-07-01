# TODO

## 2026-06-28 - Audit follow-up

| Priority | Task | Files | Done when |
|---|---|---|---|
| P1 | DONE 2026-06-29: fix unauthenticated protected REST responses returning HTTP 500 with empty message. | `plg_webservices_wtllms/src/Extension/Wtllms.php`; Joomla webservices route defaults | Unauthenticated protected `GET /api/index.php/v1/wtllms/profile` returns controlled Joomla API auth denial (`401`) instead of `500 {"error":true,"code":0,"message":""}`; public `/llms.json/schema` remains HTTP 200; removed `/schema` route returns HTTP 404. |
| P1 | DONE 2026-07-01: enforce a single generation entrypoint. | `com_wtllms/admin/src/Controller/DocumentController.php`; `com_wtllms/api/src/Controller/DocumentController.php`; `plg_webservices_wtllms/src/Extension/Wtllms.php`; `com_wtllms/admin/src/Controller/MainController.php`; `com_wtllms/admin/tmpl/main/default.php` | Admin `DocumentController::generate()`, API `DocumentController::generate()`, and REST route `POST v1/wtllms/document/generate` are removed; active generation remains only `main.generate`. |
| P1 | DONE 2026-07-01: consolidate REST API controllers to the minimum endpoint surface. | `com_wtllms/api/src/Controller/WtllmsController.php`; deleted `com_wtllms/api/src/Controller/{Document,Import,Intents,Pages,Profile,Schema}Controller.php`; `plg_webservices_wtllms/src/Extension/Wtllms.php`; `com_wtllms/admin/access.xml` | ACL audit confirms no per-entity permission scopes; all active REST routes resolve through one `WtllmsController`; public schema remains public; protected operations still use `core.manage/create/edit/delete` against `com_wtllms`. |
| P1 | Reduce builder-service duplication without changing generated output contracts. | `com_wtllms/admin/src/Service/JsonBuilderService.php`; `com_wtllms/admin/src/Service/TxtBuilderService.php` | Shared helper behavior is defined once, and `llms.txt` / `llms.json` output parity is verified. |
| P2 | DONE 2026-06-29: remove API transport model wrappers and keep REST controllers as a thin bridge to administrator models. | `com_wtllms/api/src/Controller/*.php`; `com_wtllms/admin/src/Model/*.php`; `com_wtllms/script.php`; deleted `com_wtllms/api/src/Model/*.php` | Package/browser/runtime verification passed; public `llms.json/schema` remains HTTP 200, protected REST endpoints still work, and installer update removes obsolete installed API model files. |
| P3 | DONE 2026-06-29: delete orphaned `COM_WTLLMS_TOOLBAR_GENERATE` language keys left after toolbar cleanup. | `com_wtllms/admin/language/en-GB/com_wtllms.ini`; `com_wtllms/admin/language/ru-RU/com_wtllms.ini` | Source, package archive, and installed stand language files contain no `COM_WTLLMS_TOOLBAR_GENERATE`; `COM_WTLLMS_TOOLBAR_PREVIEW` remains present. |

## 2026-06-29 - Reconciliation notes

- Admin generation entrypoint P1 is closed on 2026-07-01: administrator `DocumentController::generate()`, API `DocumentController::generate()`, and REST route `POST v1/wtllms/document/generate` were removed. Active generation remains only `main.generate`.
- API controller consolidation P1 is closed on 2026-07-01: entity-specific API controllers had no separate ACL/business logic and were replaced by one route-bound `WtllmsController`.
- Builder-service duplication P1 is open.
- REST auth P1 is closed: the route-defaults fix makes unauthenticated protected `GET /api/index.php/v1/wtllms/profile` return HTTP 401, public schema remains HTTP 200, and removed `/schema` returns HTTP 404.
- P2 and P3 are closed against source, package, installed payload, and `.webtolk` artifacts.
