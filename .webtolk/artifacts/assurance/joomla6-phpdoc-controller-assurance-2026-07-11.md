# Joomla 6 PHPDoc And Controller Assurance

## Scope

- Add Joomla-style PHPDoc to active payload classes, properties, constants, and methods.
- Verify whether administrator Intent/Page item and collection controllers can be removed.
- Preserve and verify the independent REST API contract.

## Standards Basis

- Loaded project Joomla platform knowledge and local Joomla 6.1.0 core source.
- Consulted the Joomla Coding Standards DocBlocks reference through Context7.
- Applied Joomla core format: summary, blank line, aligned `@var` / `@param` / `@return` / `@since` tags.
- Constructors document parameters and `@since` without an artificial return tag.
- Constants use the same `@var` and `@since` convention present in Joomla 6 core interfaces.

## Documentation Result

- Added 372 previously missing DocBlocks across named classes, traits, properties, constants, methods, installer classes, and service-provider methods.
- AST repeat run: 0 missing insertions.
- PHP_CodeSniffer missing-comment check: 0 missing class, property, or method comments.
- Package ZIP guard confirms documented source is present in the final archive.
- PhpStorm inspections covered 49 payload class/provider files.
- PHP lint passed for all 57 active PHP files.
- The only IDE mismatch found was `DebugErrorAwareTrait::setError()`: Joomla 5.4/6.1 parent behavior is void, so the local override and PHPDoc were corrected to `void`.
- Full local PSR-12/Joomla ruleset is not globally clean: remaining findings concern EOL/multiline formatting, PSR1 side-effect warnings around `defined('_JEXEC')`, and the legacy Joomla installer class name. They are outside missing-DocBlock coverage.
- Shared PHPCBF could not apply its unrelated formatting fixes because its Reporter failed on an empty output path; no manual broad formatting rewrite was substituted.

## Controller Decision

- Keep `IntentController` and `PageController`: Joomla task dispatch resolves `intent.*` and `page.*` to these named FormController subclasses.
- Keep `IntentsController` and `PagesController`: batch actions need their `getModel()` overrides to select singular `IntentModel` / `PageModel`.
- Joomla FormController can infer the item/list view names, but it does not eliminate the need for a concrete task-target controller.
- REST routes use the separate API `WtllmsController` and load administrator models directly; they do not call administrator controllers.
- Removing the four administrator controllers would therefore break admin CRUD while providing no REST simplification.

## Runtime Verification

- Package update on demo-j5 completed successfully.
- Admin `intent.add` resolved to the Intent edit form with Save/Save & Close/Cancel.
- Admin `page.add` resolved to the Page edit form with Save/Save & Close/Cancel.
- Intent/Page lists loaded with Create/Edit/Publish/Unpublish/Delete toolbars.
- Temporary REST Intent CRUD: POST 201, GET 200, PATCH 200, DELETE 200, post-delete GET 404.
- Temporary REST Page CRUD: POST 201, GET 200, PATCH 200, DELETE 200, post-delete GET 404.
- Temporary rows were removed; final REST collections remain 9 intents and 32 pages.

## Package

- Path: `.packages/pkg_wtllms_1.0.0.zip`.
- SHA256: `B597EC096F2CA2D66529680E0E533FCAE2E411C5790229D8FD7570C00BEE644E`.
- Size: `119701` bytes.
