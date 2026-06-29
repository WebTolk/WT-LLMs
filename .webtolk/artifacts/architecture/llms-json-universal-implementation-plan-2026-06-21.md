# Implementation Plan: Universal llms.json Structure And API

## Steps
1. Inspect current component MVC, SQL, installer script, package source copies, and language files.
2. Add SQL install/update/uninstall changes for profile, intents, and pages.
3. Add admin tables/models/controllers/views/forms/templates for profile, intents, and pages using Joomla patterns.
4. Add JSON builder/service and component logger.
5. Add content-plugin rendering and strip-tags normalization for contact fields.
6. Add plugin triggers around generated JSON.
7. Add schema descriptor JSON file or service endpoint.
8. Add API component files and webservices plugin.
9. Add component menu/submenu entries and language constants/descriptions with examples.
10. Sync package payload and bump all version-bearing files to `0.1.9`.
11. Run PHP lint, XML parse, SQL/package guard checks, and build package.
12. Install/update the package on the Joomla test stand through the browser installer.
13. Browser-test the component admin UI:
    - open profile/geo/contacts/AI rules;
    - save populated profile/contact values;
    - create/edit an intent;
    - create/edit a canonical page and attach the intent;
    - generate `/llms.json`;
    - verify generated JSON contains profile, contacts, intents, canonical page mapping, and omits empty sections.
14. REST-test the component:
    - update profile through REST API;
    - create/update intent through REST API;
    - create/update page through REST API;
    - fetch generated JSON/schema through REST API;
    - verify generated `/llms.json` after REST-written data.

## Constraints
- Keep Joomla admin UI conventions and direct model calls.
- Do not use repository pattern.
- Do not use raw superglobals.
- Do not add entities/trust signals in MVP.
- Preserve existing `llms.txt`, `llms-full.txt`, and current `llms.json` behavior where possible while adding structured generation.
- Keep source and package payload copies synchronized.

## Open Risk
REST API install verification may require Joomla API authentication setup on the local stand. If full REST runtime verification is blocked, record the exact authentication/API blocker and keep browser package/admin/generation verification as separate acceptance evidence.
