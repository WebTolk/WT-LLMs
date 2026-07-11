# JED Checker Report - joomla.local - 2026-07-11

Timestamp: 2026-07-11T15:49:20+04:00
Stand: `http://joomla.local/administrator/`
Tool: `com_jedchecker` / JED Checker, browser administrator workflow
Package: `.packages/pkg_wtllms_1.0.0.zip`
SHA256: `B29760DA146531A7DB4F372FCD199C181B63B326E69688A185FB5A6539AD75E1`
Size: `121971` bytes

## Execution

- Logged in to Joomla administrator as `codex`.
- Opened `Components -> JED Checker` (`option=com_jedchecker`).
- Uploaded `.packages/pkg_wtllms_1.0.0.zip` through the `extension` file field.
- JED Checker reported: `Разархивирование прошло успешно, нажмите на кнопку "Проверить"`.
- Triggered the JED Checker `Проверить` action from the administrator UI.

## Summary From JED Checker

- Extension XML file information: 5 informational entries.
- Missing/incorrect license tag in XML: passed.
- Manifest XML: 5 findings.
- XML file links: passed.
- Update server requirements: 1 informational entry.
- PHP headers missing GPL license: 27 missing, 35 found.
- PHP files missing `_JEXEC` security: passed.
- Deprecated/unsafe Joomla Framework usage: passed.
- `error_reporting(0)` usage: passed.
- Base64 or other encoded code: passed.
- JAMSS malware scan: 1 warning.
- Language files: 11 findings.

## Findings

### Manifest XML

JED Checker reports missing `<authorEmail>` and `<authorUrl>` in all five active manifests:

- `/pkg_wtllms.xml`
- `/com_wtllms/wtllms.xml`
- `/plg_system_wtllmsadminmenu/wtllmsadminmenu.xml`
- `/plg_system_wtmdsitealternateversion/wtmdsitealternateversion.xml`
- `/plg_webservices_wtllms/wtllms.xml`

It also reports unknown `method` attributes on package child `<folder>` entries in `/pkg_wtllms.xml`.

### GPL Header Detection

JED Checker reports 27 PHP files where a GPL-compatible license header was not detected. The affected active package areas are:

- Intent/Page/Llmstxt/Main controllers.
- Intent/Page/Llmstxt models and tables.
- Several admin view classes and templates.
- API controllers.
- Component script and selected plugin providers/classes.

JED Checker also reports 35 PHP files where GPL license headers were detected.

### JAMSS Warning

One warning was reported:

- `/com_wtllms/api/src/Controller/WtllmsController.php`, line 44: pattern `#17 - PHP: multiple encoded, most probably obfuscated code found` on `$this->assertAccess('core.manage');`.

This looks like a scanner false positive from the captured line, not actual encoded/obfuscated code.

### Language Files

JED Checker reports six EOL findings:

- `/plg_system_wtllmsadminmenu/language/en-GB/plg_system_wtllmsadminmenu.ini`
- `/plg_system_wtllmsadminmenu/language/en-GB/plg_system_wtllmsadminmenu.sys.ini`
- `/plg_system_wtllmsadminmenu/language/ru-RU/plg_system_wtllmsadminmenu.ini`
- `/plg_system_wtllmsadminmenu/language/ru-RU/plg_system_wtllmsadminmenu.sys.ini`
- `/plg_system_wtmdsitealternateversion/language/en-GB/plg_system_wtmdsitealternateversion.ini`
- `/plg_system_wtmdsitealternateversion/language/ru-RU/plg_system_wtmdsitealternateversion.ini`

JED Checker reports five unknown language-key findings:

- `COM_WTLLMS_FILE_STATUS_MISSING` in `com_wtllms/admin/src/Model/LlmstxtModel.php` lines 250 and 320.
- `COM_WTLLMS_FILE_STATUS_UNREADABLE` in `com_wtllms/admin/src/Model/LlmstxtModel.php` line 267.
- `COM_WTLLMS_ERROR_WRITE_FILE_FAILED` in `com_wtllms/admin/src/Service/GenerationService.php` line 94.
- `MOD_BREADCRUMBS_HOME` in `plg_system_wtmdsitealternateversion/src/Extension/WtMdSiteAlternateVersion.php` line 610.
- `JHOME` in `plg_system_wtmdsitealternateversion/src/Extension/WtMdSiteAlternateVersion.php` line 613.

`MOD_BREADCRUMBS_HOME` and `JHOME` are Joomla/core language keys or fallbacks rather than WT LLMs package keys; the three `COM_WTLLMS_*` keys should be checked against active component language files.

## Passed Checks

- Package upload and unzip through the browser admin UI passed.
- Extension XML information was read for all five manifests.
- XML license tag rule passed.
- XML links rule passed.
- `_JEXEC` security guard rule passed.
- Deprecated/unsafe Joomla Framework rule passed.
- `error_reporting(0)` rule passed.
- Base64/encoded-code rule passed except the single JAMSS warning noted above.

## Recommended Follow-Up

1. Add or intentionally document the absence of `<authorEmail>` and `<authorUrl>` in all active manifests.
2. Normalize or remove package child `<folder method="upgrade">` attributes if not required by Joomla package install behavior.
3. Add GPL-compatible file headers to the 27 PHP files JED Checker did not recognize.
4. Normalize plugin language file EOL to Unix LF if targeting JED compliance.
5. Add/verify WT LLMs language constants for `COM_WTLLMS_FILE_STATUS_MISSING`, `COM_WTLLMS_FILE_STATUS_UNREADABLE`, and `COM_WTLLMS_ERROR_WRITE_FILE_FAILED`.
6. Treat the `WtllmsController::assertAccess('core.manage')` JAMSS finding as likely false positive unless manual review finds encoded/obfuscated code.

## Fix And Final Re-Run - 2026-07-11T16:14:40+04:00

Package: .packages/pkg_wtllms_1.0.0.zip
SHA256: $hash
Size: $size bytes
Stand: http://joomla.local/administrator/index.php?option=com_jedchecker&view=uploads
Tool path: browser administrator workflow, com_jedchecker

### Joomla Manual Check

Checked local official Joomla Manual copy at E:\dev\Manual-Joomla-org\versioned_docs\version-6.1\building-extensions\install-update\installation\package.md.
The package example keeps method="upgrade" only on the root package <extension> element. Child constituent entries use 	ype, id, and for plugins group; no child method attribute is shown or required there. The package child plugin <folder> entries were therefore changed to remove method="upgrade" while preserving root manifest method="upgrade".

### Fixed

- Added WebTolk standard manifest metadata: <authorEmail>info@web-tolk.ru</authorEmail> and <authorUrl>https://web-tolk.ru</authorUrl> in all five active manifests.
- Removed unsupported child method="upgrade" attributes from plugin <folder> entries in pkg_wtllms.xml.
- Added GPL-compatible headers to the PHP files JED Checker previously reported without detected GPL headers.
- Added missing component language keys for file status and generation write errors.
- Normalized JED-reported language files to Unix LF EOL.
- Replaced direct MOD_BREADCRUMBS_HOME / JHOME fallback use with plugin-owned PLG_SYSTEM_WTMDSITEALTERNATEVERSION_HOME_LABEL language keys.
- Replaced PHPDoc integer alias with int in the changed system-plugin file.

### Final JED Checker Result

- Extension XML information: 5, passed/informational.
- XML license tag: passed.
- Manifest XML: passed.
- XML file links: passed.
- Update server requirements: 1, passed/informational.
- PHP GPL headers: 62, passed; all scanned PHP files have detected GPL-compatible headers.
- _JEXEC security guard: passed.
- Deprecated/unsafe Joomla Framework usage: passed.
- rror_reporting(0): passed.
- Base64/encoded-code check: passed.
- Language files: passed.
- JAMSS: 1, still reported on /com_wtllms/api/src/Controller/WtllmsController.php line 59, pattern #17, captured source $this->assertAccess(self::ACTION_MANAGE);. This remains a false-positive notice on the component ACL check, not encoded or obfuscated code.

### Screenshot Note

Two Playwright screenshot attempts timed out while waiting on page screenshot capture after fonts loaded. Textual DOM evidence for all JED Checker result tabs was captured through Playwright evaluation.
