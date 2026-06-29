# Technical Specification

## Project
WT LLMs package for Joomla.

## Date
2026-06-15

## Goal
Convert the existing single Joomla system plugin deliverable into a Joomla package that contains:

- administrator component `com_wtllms`;
- renamed system plugin `plg_system_wtmdsitealternateversion`.

The package must preserve the existing Markdown alternate-page behavior and add administrator-managed generation of root AI files.

## Package Identity
- Package element: `pkg_wtllms`
- Component element: `com_wtllms`
- Component title: `WT LLMs`
- Component language prefix: `COM_WTLLMS_`
- System plugin element: `wtmdsitealternateversion`
- System plugin full name: `plg_system_wtmdsitealternateversion`
- System plugin title: `System - WT MD Site Alternate Version`
- System plugin language prefix: `PLG_SYSTEM_WTMDSITEALTERNATEVERSION_`

## Functional Scope

### Existing Plugin Behavior To Preserve
The renamed system plugin must keep the existing behavior:

- detect `.md`, `?markdown=1`, and `Accept: text/markdown` requests;
- normalize `.md` route before Joomla routing;
- add HTML `<link rel="alternate" type="text/markdown">`;
- generate Markdown response from rendered page output;
- include YAML frontmatter and extracted JSON-LD blocks;
- set Markdown response headers: `Content-Type`, `X-Markdown-Tokens`, `Vary`, `X-Robots-Tag`, canonical `Link`;
- cache guest Markdown responses through Joomla cache where configured;
- clear plugin cache on content changes.

### New Component Behavior
`com_wtllms` must provide administrator editing and generation for:

- `/llms.txt`
- `/llms-full.txt`
- `/llms.json`

`llms-full.txt` is part of the active scope since `0.1.4`.

## `llms.txt`

### Editing Model
`llms.txt` is independent from `llms.json`.

The administrator gets one large textarea/editor field for complete Markdown content. The expected workflow is:

1. User generates or writes `llms.txt` content elsewhere, for example in an AI chat.
2. User pastes the complete Markdown into the component.
3. Component saves the content in the versionable component entity.
4. Component writes the exact content to physical file `/llms.txt` in the Joomla site root.

### MVP Validation
MVP should not force section-by-section construction.

Optional lightweight validation may warn about:

- empty content;
- missing H1;
- non-Markdown-looking content.

Warnings must not block saving unless the file cannot be written.

## `llms.json`

### Editing Model
`llms.json` is independent from `llms.txt`.

The administrator fills it manually in one page with no tabs. The purpose is controlled URL selection: menu item links should resolve to correct absolute Joomla URLs, and custom URLs should be accepted when needed.

### Form Structure
Single-page form:

1. Raw JSON header
   - textarea;
   - parsed as JSON object or array fragment;
   - merged before generated section data.

2. Sections
   - repeatable subform;
   - each section row contains:
     - title;
     - intent;
     - links.

3. Links
   - nested repeatable subform inside section;
   - each link row contains:
     - source type: menu item or custom URL;
     - menu item id;
     - custom URL;
     - title override.

4. Raw JSON footer
   - textarea;
   - parsed as JSON object or array fragment;
   - merged after generated section data.

### Nesting Limit
Generated JSON should stay shallow:

- level 1: header/footer/sections;
- level 2: section rows;
- level 3: link rows.

No deeper form nesting in the MVP.

### Link Resolution
For each link row:

- if `source_type = menu_item`, resolve Joomla menu item URL and convert it to absolute URL;
- if `source_type = custom_url`, use custom URL after validation/normalization;
- if `title_override` is set, use it as display/title metadata;
- generated JSON must not expose internal-only form fields unless intentionally required.

### JSON Generation
The generator must:

- parse raw JSON header;
- build section objects from subform data;
- resolve links to absolute URLs;
- parse raw JSON footer;
- merge these parts into one valid JSON document;
- write pretty-printed UTF-8 JSON to `/llms.json`;
- report validation errors clearly if header/footer JSON is invalid.

## Versioning
Use Joomla content history patterns.

The component must store editable data in a versionable entity with stable type alias, for example:

- `com_wtllms.document`

Versioned fields must include:

- manual `llms.txt` Markdown content;
- raw JSON header;
- sections and nested links;
- raw JSON footer;
- generation-related metadata that belongs to the document state.

Do not implement versioning by copying old files in the site root.

## Data Storage
MVP may store structured form payloads as JSON fields in one document/profile table if this keeps the admin form simpler.

Required entity/system fields should follow Joomla conventions:

- `id`
- `title`
- `alias`
- `state`
- `created`
- `created_by`
- `modified`
- `modified_by`
- `checked_out`
- `checked_out_time`
- `language`
- `note`

The singleton edit form must not expose internal routing/publication/language fields that do not represent a meaningful owner workflow:

- `alias`
- `state`
- `language`

These values stay in storage for Joomla compatibility and are supplied by the model during save.

Suggested content fields:

- `llms_txt`
- `llms_full_txt`
- `json_header`
- `json_sections`
- `json_footer`
- `last_generated_at`
- `last_generation_result`

## Administrator UX

### Main Edit Screen
The component has separate edit screens:

- `view=llmstxt` for `llms.txt`;
- `view=llmsfull` for `llms-full.txt`;
- `view=llmsjson` for `llms.json`.

Each view uses an article-like layout:

- main content field in the wide left column;
- note, version note, and generation metadata in the right column.

The edit UI must not expose the internal `title` field.

### Toolbar Actions
Required:

- Save
- Close
- Versions
- Generate files

`Generate files` should save current form data first or clearly require saved data before generation.

### Feedback
After generation, show:

- whether `/llms.txt` was written;
- whether `/llms-full.txt` was written;
- whether `/llms.json` was written;
- target paths;
- validation errors, if any;
- filesystem write errors, if any.

## File Generation

### Target Paths
Use Joomla root path:

- `JPATH_ROOT . '/llms.txt'`
- `JPATH_ROOT . '/llms-full.txt'`
- `JPATH_ROOT . '/llms.json'`

### Filesystem Rules
- Use Joomla filesystem APIs where practical.
- Write UTF-8 text.
- Avoid partial writes when possible.
- Report permission errors explicitly.

## Package Build
The package ZIP must install:

- `com_wtllms`;
- `plg_system_wtmdsitealternateversion`.

For `0.1.2`, the verified package layout uses flat child extension directories in the package archive:

- `com_wtllms/`;
- `plg_system_wtmdsitealternateversion/`.

This is valid for Joomla 6.1 because `PackageAdapter::copyBaseFiles()` installs child directories directly and only unpacks child entries that are not directories.

The package build must not include:

- `.webtolk`;
- `.agents`;
- `.packages`;
- local diagnostics;
- Playwright screenshots;
- temporary files.

Versions in package/component/plugin manifests must be kept aligned for release builds.

## Migration From Current Plugin
Rename current plugin identity:

- folder from `plugins/system/mdsitealternateversion` to `plugins/system/wtmdsitealternateversion`;
- manifest element/name/language constants;
- PHP namespace/class references as needed;
- package config entries.

Behavior must remain backward-compatible at runtime except extension identity/name.

## Out Of Scope For MVP
- Request statistics for `/llms.txt`, `/llms-full.txt`, and `/llms.json`.
- Separate statistics plugin.
- Server access-log import.
- Full UI for the richer `sinay-s.ru`-style brand/region/entities/guidelines schema.
- Composer dependency for HTML-to-Markdown conversion.

## Future Enhancements
- Add richer `llms.json` schema sections if needed.
- Add runtime/statistics plugin or access-log import.
- Add stricter `llms.txt` official-format validation.
- Add JSON schema validation for `llms.json`.

## Acceptance Criteria

### Package
- Package ZIP installs successfully on Joomla 5.x/6.x target stand.
- Component appears as `WT LLMs`.
- Plugin appears as `System - WT MD Site Alternate Version`.
- Renamed plugin can be enabled and still serves Markdown alternate responses.

### Component
- Administrator can edit and save the versionable document/profile.
- Joomla Versions button works for the document/profile.
- Administrator can paste complete `llms.txt` Markdown content.
- Administrator can paste complete `llms-full.txt` Markdown content.
- Administrator can fill raw JSON header/footer.
- Administrator can add sections.
- Administrator can add nested links to each section.
- Menu-item links generate correct absolute URLs.
- Custom URLs are preserved/normalized correctly.
- Each administrator edit view renders a `Просмотреть` toolbar link for its generated root file.

### Generated Files
- `/llms.txt` is created in Joomla site root with the exact saved Markdown content.
- `/llms-full.txt` is created in Joomla site root with the exact saved Markdown content.
- `/llms.json` is created in Joomla site root.
- `/llms.json` is valid JSON.
- Invalid raw JSON header/footer blocks produce a clear admin error.

### Verification
- PHP syntax checks pass.
- XML manifests parse successfully.
- Package ZIP content is inspected.
- Package install/update is verified on a Joomla stand.
- Generated root files are verified by filesystem check and HTTP request.
- Existing Markdown alternate plugin behavior is browser/runtime verified after rename.
- Preview toolbar links are verified in the rendered administrator DOM and each linked root file returns HTTP `200`.
