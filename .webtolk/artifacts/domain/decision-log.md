# Decision Log

## D27: No backward-compatibility preservation for malformed REST JSON
Decision: tighten the WT LLMs REST write contract immediately because there has been no public release line yet.
Reason: silent no-op success, blank/default inserts, and body-only pseudo-errors are more harmful than a strict request contract; there is no release-line client base to preserve.

## D28: Write endpoints require a non-empty JSON object body
Decision: all WT LLMs REST write actions must accept only a valid top-level JSON object, not malformed JSON, empty raw body, scalar JSON, or list JSON; empty object `{}` is also invalid for current write actions.
Reason: every current write endpoint expects named fields; allowing empty or non-object payloads only preserves ambiguous no-op paths and hides client bugs.

## D29: Malformed-body and field-validation failures use real HTTP 400
Decision: request-format and request-validation errors must terminate through Joomla-style exceptions with status `400`, not through `success: false` bodies paired with `200 OK`.
Reason: Joomla core API flows surface client-request problems as actual HTTP client errors; transport semantics must be authoritative for automation and tests.

## D30: Keep `BaseController` in audit point 6, do not migrate to `ApiController` yet
Decision: fix request parsing and response semantics inside the existing WT LLMs custom controller layer instead of migrating the whole REST surface to Joomla `ApiController` in this slice.
Reason: the current controllers still bypass Joomla Model/Table and use custom payload shapes; forcing an `ApiController` migration together with audit point 6 would mix transport correctness with the larger architectural rewrite tracked in audit point 7.

## D31: Replace body-only JSON error responses with exception-driven error handling
Decision: remove the pattern `sendJson([...], 400)` for invalid request input and replace it with thrown request exceptions from shared helpers and controller validation points.
Reason: the current custom responder does not emit real HTTP error semantics on the stand; exception-driven request failure is closer to Joomla core behavior and keeps controller branches simpler.

## D25: Public `force_update`
Decision: remove public `force_update=1` cache-bypass behavior entirely and keep the current cache-key strategy unchanged for this slice.
Reason: the owner explicitly chose to close the public regeneration trigger now, while deferring broader query-parameter/cache-key normalization work.

## D26: Joomla Pagination Reference Usage
Decision: use Joomla Pagination allowed-parameter logic only as design reference, not as a direct implementation requirement in this slice.
Reason: Pagination confirms that Joomla core favors explicit allowed request parameters, but the owner asked not to change the plugin cache-key/query handling beyond removing `force_update`.

## D1: Extension Type
Decision: implement as `system` plugin `mdsitealternateversion`.
Reason: request negotiation, route normalization, head alternate link injection, final response body replacement, and cache headers are application lifecycle concerns.

## D2: Admin Configuration
Decision: use plugin manifest params.
Reason: MVP parity needs only global toggle/extraction settings; a component would add unnecessary install/runtime surface.

## D3: HTML To Markdown Engine
Decision: implement original DOM-based converter in the plugin.
Reason: avoids Composer dependency and keeps installer ZIP simple; conversion needs a controlled subset tuned for Joomla content.

## D4: Cache API
Decision: use Joomla `CacheControllerFactoryInterface` output cache group.
Reason: matches Joomla core cache patterns and avoids deprecated cache factory calls.

## D5: JSON-LD
Decision: extract existing rendered `script[type="application/ld+json"]` blocks and append them as fenced `json` blocks.
Reason: this plugin should not generate schema; it preserves whatever Joomla/site/extensions already render.

## D6: CSS Selector Support
Decision: support practical selector subset: comma groups, descendant selectors, `#id`, `.class`, `tag`, `tag.class`, `tag#id`.
Reason: documented examples are simple selectors; full selector engine would require a dependency or a large parser.

## D7: Package Identity
Decision: redesign the extension as package `pkg_wtllms`, with component `com_wtllms` and system plugin `plg_system_wtmdsitealternateversion`.
Reason: `llms.txt`, `llms-full.txt`, and `llms.json` generation needs administrator state, versioning, generation actions, and future statistics that do not belong inside the Markdown alternate-output plugin.

## D8: `llms.json` Contract
Decision: generate `llms.json` with the same high-level contract as the observed `https://sinay-s.ru/llms.json` sample: `schema_version`, `language`, `site`, `brand`, `region`, `canonical_pages`, `intents`, `entities`, `ai_usage_guidelines`, and `generated_at`.
Reason: this shape is explicit enough for AI agents and separates site identity, page routing, user intents, entities, and usage constraints.

## D9: Content Versioning
Decision: store editable llms configuration/content as a Joomla versionable component entity and integrate with `com_contenthistory`.
Reason: the user requested versioning by Joomla means; Joomla content history is the native mechanism used by core editable entities.

## D10: Statistics Boundary
Decision: treat request statistics for `/llms.txt`, `/llms-full.txt`, and `/llms.json` as optional follow-up runtime instrumentation.
Reason: physical root files may be served directly by the web server before Joomla runs, so accurate request statistics require either routing/rewrite through Joomla, a system plugin only when requests reach Joomla, or server access-log import.

## D11: Admin Form Sectioning And Nesting
Decision: design `com_wtllms` editing as large top-level sections with subforms inside each section and a shared link object for menu-item/custom-URL references. Keep generated JSON depth to three levels or less.
Reason: the observed `llms.json` shape is sectioned and shallow; deep nesting would make Joomla subform UX brittle and make generated JSON harder to review.

## D12: Guidelines, Header, And Footer
Decision: keep `ai_usage_guidelines` as its own subform block with textarea rows, and keep optional header/footer as separate generated-text blocks outside the required `llms.json` sample contract.
Reason: guidelines are AI behavior rules, while header/footer are text-file presentation concerns for `llms.txt` and `llms-full.txt`.

## D13: `llms.txt` Manual Content
Decision: `llms.txt` is edited as one standalone Markdown content field and written directly to `/llms.txt`.
Reason: the owner wants to paste a complete AI-generated `llms.txt` from chat without rebuilding it from Joomla sections.

## D14: `llms.json` MVP Form
Decision: `llms.json` is edited separately on one page with no tabs: raw JSON header, repeatable sections, nested section links, and raw JSON footer.
Reason: `llms.json` is a controlled manual map where selected menu-item/custom URLs must be exact and correct; it should not be coupled to the freeform `llms.txt` document.

## D15: Exclude `llms-full.txt` From MVP
Decision: do not implement `llms-full.txt` generation in the current slice.
Reason: the current owner priority is root `llms.txt` and controlled `llms.json`; `llms-full.txt` can be added later when its source/content contract is clear.

## D16: Package Child Layout For 0.1.2
Decision: use flat child extension directories in the package ZIP for `0.1.2`: `com_wtllms/` and `plg_system_wtmdsitealternateversion/`.
Reason: Joomla 6.1 `PackageAdapter::copyBaseFiles()` installs child directories directly when the child path is a directory, and only calls `InstallerHelper::unpack()` for non-directory archive entries. Browser installer verified this layout on Joomla 6.1.0.

## D17: Singleton Form Internal Fields
Decision: hide `alias`, `state`, and `language` from the `com_wtllms` singleton document edit form.
Reason: the document is a single root-file generation profile, not a routed multilingual content item. The values remain internal compatibility fields; `DocumentModel::save()` supplies alias, published state, and all-language defaults when the form POST does not include them.

## D18: Separate Admin Views For Generated Files
Decision: split the singleton editor into three administrator views: `llmstxt`, `llmsfull`, and `llmsjson`, with separate component menu links.
Reason: the owner needs each generated artifact to be edited as its own working surface. A shared model/table is still correct because all three views edit one versioned generation profile.

## D19: Article-Like Edit Layout
Decision: render each edit view as a wide main content column with note/version/generation metadata in the right column.
Reason: this follows the familiar Joomla article editing pattern and keeps primary content editing separate from metadata.

## D20: Toolbar Simplification
Decision: remove `Save & Close` from the singleton editor toolbar.
Reason: these views are persistent configuration/content surfaces. Closing after save does not lead to a useful list view and adds noise.

## D21: Preview Toolbar Links
Decision: add a `Просмотреть` toolbar link to each singleton edit view, mapped to the corresponding generated root file and opened in a new tab.
Reason: the owner needs a direct way to inspect the currently generated artifact from the edit surface without navigating through the site root manually. The link is view-specific while the model remains shared.

## D22: Shared Profile Source For Generated Artifacts
Decision: keep Profile as the single editable source for site identity, geography, contacts, social links, and AI usage constraints; generated `llms.txt`, `llms-full.txt`, and `llms.json` must read from that same profile instead of duplicating profile fields in document-specific forms or schemas.
Reason: the owner confirmed all entities must use one profile, and a separate Profile view/REST resource already matches the component architecture.

## D23: Localized Txt Profile Prose
Decision: render profile values in txt files as human-readable Markdown sections using component language constants.
Reason: txt files are read by humans and LLM agents, so labels such as contacts, service area, preferred sources, and cross-links must be words in the selected generation language rather than raw field IDs.

## D24: Generation Language Component Parameter
Decision: add a component option for generation language and use it only for generated txt labels/headings/prose; keep `llms.json` field names and values machine-readable.
Reason: the owner wants localized txt section headings without changing the JSON data contract.

## D32: Rebuild WT LLMs REST API without backward compatibility
Decision: redesign the WT LLMs REST surface from scratch around the current administrator entities and workflows instead of preserving the historical endpoint set.
Reason: the owner explicitly removed backward-compatibility constraints and asked for an API that follows Joomla core canons rather than the earlier ad-hoc design.

## D33: Keep administrator models/controllers as domain owners, move transport mapping into the API layer
Decision: administrator controllers and administrator models remain the source of truth for save/generate behavior; the API layer becomes a thin transport adapter with API-specific models for request/response shaping.
Reason: in Joomla the API layer should not invent business logic or duplicate SQL; it should reuse the component's existing administrator model/service logic and keep request normalization in the API boundary.

## D34: Use canonical CRUD route generation for collection resources
Decision: register `intents` and `pages` through Joomla `createCRUDRoutes()` and align their API controllers to `displayList`, `displayItem`, `add`, `edit`, and `delete`.
Reason: these are real CRUD resources and Joomla core already defines the route/task pattern for them in the webservices layer.

## D35: Collapse file generation into one document action
Decision: remove the split REST actions that generated `llms.txt` and `llms.json` separately; expose one `document.generate` action that runs the same full generation flow as the administrator Generate button.
Reason: the administrator workflow writes all generated files together through `DocumentModel::generateFiles()`. Separate REST generate endpoints were an API-only invention and no longer belong in the redesigned surface.

## D36: Keep only the public `llms.json` agent schema from the old API contract
Decision: preserve public unauthenticated access only for `GET /api/index.php/v1/wtllms/llms.json/schema`; remove the generic descriptor endpoint and the old preview/generate endpoint set.
Reason: the owner asked to keep only the public `llms.json` schema behavior from the old API. All other routes may be redesigned to match the current administrator logic.

## D37: Preserve selectors must override Markdown cleanup stripping
Decision: add a dedicated `preserve_selectors` contract for the Markdown cleanup pipeline, and make it higher priority than both explicit strip selectors and generic noise removal.
Reason: real Joomla business content can live inside wrappers that look noisy in isolation, including commerce forms. The administrator needs a deterministic way to protect business content while still removing local widgets and utility blocks.

## D38: Stop unconditional form stripping in Markdown cleanup
Decision: remove blanket `<form>` deletion from the Markdown cleanup defaults and treat forms as removable only through exact selectors or narrow heuristics.
Reason: JoomShopping product pages render the primary product body inside a form. Blanket form stripping removes title, price, variant selectors, cart CTA, and attributes before Markdown conversion.

## D39: Expand selector support to exact simple selectors with tag, id, and multiple classes
Decision: the selector subset for cleanup rules must support exact simple selectors composed of optional tag, optional `#id`, and zero or more `.class` tokens, plus descendant chains and comma groups.
Reason: precise rules such as `form#callback` and `form.form-select#callback` are necessary to remove real noise safely without deleting product or article content.
