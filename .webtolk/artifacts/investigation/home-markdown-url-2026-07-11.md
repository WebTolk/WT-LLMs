# Home Markdown URL Investigation

## Question

How is the Markdown version of the site home page created, and what URL does it receive?

## Sources Loaded

- Project flow: `.webtolk/config/config.yaml`, `.webtolk/rules/axioms.md`, `.webtolk/rules/base.md`, `.webtolk/context/project-context.yaml`.
- Joomla platform layer: `E:/.agents/platforms/joomla/platform.json`.
- Joomla knowledge layer: `E:/.agents/docs/joomla-toolkit/README.md`, `joomla-architecture-rules.md`, `joomla-extension-structures.md`.
- Source: `plg_system_wtmdsitealternateversion/src/Extension/WtMdSiteAlternateVersion.php`.
- Manifest: `plg_system_wtmdsitealternateversion/wtmdsitealternateversion.xml`.

## Findings

The Markdown alternate is produced by the system plugin `plg_system_wtmdsitealternateversion`.

The plugin subscribes to application render/head events. On normal HTML output, `handleBeforeCompileHead()` adds a `rel="alternate"` link with `type="text/markdown"` by calling `getMarkdownUrl()`. On Markdown requests, `handleAfterRender()` takes rendered HTML, chooses the configured source HTML, converts it to Markdown, sets Markdown headers, and replaces the Joomla response body.

Markdown request detection has three accepted triggers:

- URL path ending in `.md`.
- Query parameter `markdown=1`.
- HTTP `Accept: text/markdown`.

For `.md` requests, `stripMarkdownSuffixFromRequest()` removes the suffix before Joomla continues route resolution. It also normalizes `/index.md` and `/index.php.md` back to `/`.

`getMarkdownUrl()` deliberately uses different URL shapes:

- If SEF is enabled and the current path is not empty and not `/`, it appends `.md` to the path.
- If the current path is empty or `/`, it uses `?markdown=1`.

Therefore the source-level Markdown alternate URL for the home page is:

```text
https://demo-j5.web-tolk.ru/?markdown=1
```

It is not:

```text
https://demo-j5.web-tolk.ru/.md
```

## Runtime Check

At `2026-07-11T10:52+04:00`, direct external checks against `https://demo-j5.web-tolk.ru/` showed:

- The home page responds as `text/html`.
- The rendered home `<head>` did not include the Markdown alternate link.
- `https://demo-j5.web-tolk.ru/?markdown=1` also responded as `text/html`, not `text/markdown`.

That matches the latest local lifecycle note that the Markdown system plugin was restored to disabled after testing. So the code-level URL is `/?markdown=1`, but the current live stand does not actively serve the Markdown alternate until the system plugin is enabled and configured.

## Residual Risk

No source or stand mutation was performed. If the owner wants the live home Markdown URL to work now, the next task is an administrator/runtime check of `plg_system_wtmdsitealternateversion` enabled state and parameters on `demo-j5`.
