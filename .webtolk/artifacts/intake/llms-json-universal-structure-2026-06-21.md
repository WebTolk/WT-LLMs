# Brief: Universal llms.json Structure And API

## Timestamp
2026-06-21T17:32:00+04:00

## Request
Implement a structured `llms.json` management model for `com_wtllms`.

## Owner Requirements
- Do not keep `llms.json` as only a raw JSON textarea.
- Add component menu subitems under `llms.json`:
  - profile / geo / contacts;
  - intents list and intent edit;
  - canonical pages list and page edit;
  - AI guidelines / restrictions;
  - JSON preview / generation.
- Profile, geo, and contacts belong in one edit view.
- Repeating profile/geo text values should be simple comma-separated text fields where appropriate.
- `profile.type`, intent `category`, and page `type` should be text inputs with datalist/options as suggestions, not strict enums.
- Contact field values must support content plugins such as ReReplacer/Revars-like variables, then strip HTML tags before JSON output.
- Empty sections must be omitted from the generated JSON.
- Intents are managed separately and selected from canonical pages through a multiselect.
- `recommended_url` is not part of the intent entity because URL mapping is handled by canonical pages.
- Entities and trust signals are out of MVP scope.
- Add REST API so an AI agent can fill the model.
- Add a schema/descriptor file for the AI agent that explains fields and intended use.
- Add component-wide logging immediately, not as optional behavior.
- Add a plugin trigger so plugins can manipulate the generated JSON before the file is saved.
- Follow Joomla platform standards strictly.
- Add language constants and detailed form field descriptions with examples.

## Target Release
`pkg_wtllms 0.1.9`

## Acceptance
- Admin UI exposes structured profile/intents/pages/rules surfaces.
- REST API exposes the same structured data for AI-agent filling.
- JSON generation can build the universal schema and still omit empty sections.
- Component log file records meaningful component actions.
- Package payload mirrors source changes.
