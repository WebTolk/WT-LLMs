# Dashboard AI Agent Prompt Release Cycle

## Objective

Verify the localized dashboard AI-agent prompt through source checks, package build, and local Joomla runtime checks.

## Planned Checks

- PHP syntax check for changed PHP files.
- XML parse for component manifest.
- Language key presence in English and Russian.
- Prompt shortcode replacement guard.
- Package build and ZIP content guard.
- Joomla local install/update.
- Administrator dashboard browser verification.
- Generated package hash and size recording.

## Results

- PASS: `php -l com_wtllms/admin/src/View/Main/HtmlView.php`.
- PASS: `php -l com_wtllms/admin/tmpl/main/default.php`.
- PASS: component manifest XML parse.
- PASS: `com_wtllms/media/joomla.asset.json` JSON parse.
- PASS: PhpStorm build action for changed dashboard files returned success with limited diagnostics.
- PASS: package build created `.packages/pkg_wtllms_1.0.0.zip`.
- PASS: ZIP contains `media/com_wtllms/joomla.asset.json`, `media/com_wtllms/js/admin-dashboard-prompt.js`, and both localized prompt files as `.txt` payload files.
- PASS: browser installer on `joomla.local` returned `Установка компонента успешно завершена` for the final package.
- PASS: installed files exist under `E:/OSPanel/home/joomla.local/public/media/com_wtllms/`.
- PASS: dashboard renders `<details>` with Russian summary and hint for `{{OWNER_INSTRUCTIONS}}`.
- PASS: dashboard prompt replaces `{{SITE_URL}}`, `{{SCHEMA_URL}}`, `{{LLMS_TXT_URL}}`, and `{{LLMS_JSON_URL}}` with `http://joomla.local/` URLs.
- PASS: dashboard prompt keeps `{{OWNER_INSTRUCTIONS}}` visible for owner-specific replacement.
- PASS: dashboard renders two copy buttons and the first button changes label from `Скопировать` to `Скопировано` after click.
- PASS: dashboard HTML includes script `http://joomla.local/media/com_wtllms/js/admin-dashboard-prompt.js?a667ad`.
- PASS: dashboard generation still works and shows `Сгенерированы файлы: http://joomla.local/llms.txt и http://joomla.local/llms.json`.
- PASS: public `/llms.txt` and `/llms.json` return HTTP 200 after generation.
- PASS: public `/llms.json` is valid JSON, `generated_at=2026-07-11T14:56:40+00:00`.

## Package

- File: `.packages/pkg_wtllms_1.0.0.zip`
- SHA256: `0FDF3A757C20A05800701A07EAFB4B0A7CDACC3FC5B90761A26673D477E305AB`
- Size: `141119` bytes

## Notes

- Prompt files are stored as `.txt` payload files because the shared release packager excludes `*.md`; their content remains Markdown-syntax text.
- Direct WebAssetManager registration uses `media/com_wtllms/js/admin-dashboard-prompt.js`; component-relative `com_wtllms/js/...` did not render a script tag in the administrator document.
- Screenshot capture was attempted but Playwright timed out while waiting for page screenshot completion; DOM/runtime evidence was retained instead.
