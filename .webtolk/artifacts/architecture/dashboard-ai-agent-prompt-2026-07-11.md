# Dashboard AI Agent Prompt

## Objective

Add a localized get-started prompt for AI agents to the WT LLMs administrator dashboard.

## Platform Readiness

- Joomla platform knowledge was loaded from `.webtolk/context/project-context.yaml` and `E:/.agents/docs/joomla-toolkit/`.
- The change stays inside the administrator component dashboard.
- Dashboard JavaScript must be loaded through Joomla WebAssetManager.
- Large localized prompt bodies are stored as component prompt assets, not as multiline `.ini` strings.
- Small UI labels and hints stay in Joomla language files.

## Architecture Decision

- Add localized Markdown-syntax prompt templates under the component media payload: `media/com_wtllms/prompts`. Use `.txt` filenames because the shared release packager excludes `*.md` payload files.
- Select the prompt by the active administrator language, with fallback to English.
- Replace only site-derived shortcodes server-side:
  - `{{SITE_URL}}`
  - `{{SCHEMA_URL}}`
  - `{{LLMS_TXT_URL}}`
  - `{{LLMS_JSON_URL}}`
- Keep `{{OWNER_INSTRUCTIONS}}` visible in the prompt and show a localized dashboard hint explaining that it must be replaced with owner-specific text.
- Render the prompt inside `<details><pre>` with copy buttons above and below the `<pre>`.

## Impact Surface

- `com_wtllms` administrator main dashboard view/template.
- Component language files.
- Component manifest file declarations.
- New component media asset for copy-to-clipboard behavior.

## Verification Plan

- PHP lint changed PHP files.
- Validate component XML manifest.
- Validate package build.
- Verify ZIP contains prompt and media assets.
- Install/update package on `joomla.local`.
- Browser-check administrator dashboard rendering and copy controls.
