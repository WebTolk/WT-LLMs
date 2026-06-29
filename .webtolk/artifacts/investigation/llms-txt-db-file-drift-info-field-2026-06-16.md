# llms.txt DB/File Drift Info Field Investigation

## Question

Can `com_wtllms` show an information field when the real `JPATH_ROOT/llms.txt` file differs from the `llms_txt` value stored in `#__wtllms_documents`, and can Joomla core's template override scanner be reused for this comparison?

## Context

The requested change is investigation-only. No source code changes were made.

Current `com_wtllms` behavior:

- the edit form loads `llms_txt` from the component database row;
- the `Generate Files` action writes `JPATH_ROOT/llms.txt` from the database value;
- the model does not currently read or compare an existing root `llms.txt` file during form load.

## Evidence

- `administrator/components/com_wtllms/src/Model/DocumentModel.php` loads form data through `getItem()` and writes files in `generateFiles()`.
- `administrator/components/com_wtllms/forms/document.xml` contains the editable `llms_txt` textarea and generated-file metadata fields, but no current status/info field.
- `administrator/components/com_wtllms/tmpl/document/edit.php` renders all fields using Joomla `renderField()` inside fieldsets.
- Joomla core template override checking lives in:
  - `administrator/components/com_templates/src/Model/TemplateModel.php`;
  - `administrator/components/com_templates/src/Model/TemplatesModel.php`;
  - `plugins/installer/override/src/Extension/Override.php`;
  - `#__template_overrides`.

## Joomla Core Override Scanner Findings

Joomla's template override scanner is not a generic DB-versus-file diff service.

It is specialized around template override files:

- `TemplateModel::getCoreList()` scans `templates/{template}/html/`.
- `TemplateModel::storeFileInfo()` creates a record containing template name, template extension id, file id, client id, and `md5_file()` of the matching core file.
- `TemplateModel::getCoreFile()` maps override paths back to component/module/plugin/layout core PHP files.
- `plugins/installer/override` stores before/after snapshots of core override file hashes during Joomla/extension install/update events.
- changed records are persisted into `#__template_overrides`.
- `com_templates` displays the records as "up to date" / "not up to date" status and lets admins mark entries checked.

The table `#__template_overrides` is shaped for template override history:

- `template`;
- `hash_id`;
- `extension_id`;
- `state`;
- `action`;
- `client_id`;
- `created_date`;
- `modified_date`.

This does not map cleanly to `JPATH_ROOT/llms.txt` versus `#__wtllms_documents.llms_txt`.

## Reuse Assessment

Direct reuse is not recommended.

Reasons:

- the scanner expects files under template `html/` overrides, not root files;
- it compares core file hashes before/after install/update events, not arbitrary runtime file content against component database content;
- it writes global template override state into `#__template_overrides`, which would be semantically wrong for `llms.txt`;
- it depends on template extension ids and `hash_id` paths;
- the UI belongs to `com_templates`, not a reusable field type or service API.

Useful reusable pattern:

- show a compact Joomla admin alert/info row;
- compute a deterministic content status on page load;
- avoid modifying files automatically;
- provide clear wording before a generate action overwrites the root file.

## Recommended Implementation Direction

Add a `llms.txt` drift status computed by `com_wtllms`, not by `com_templates`.

Suggested model-level status:

- path: `JPATH_ROOT . '/llms.txt'`;
- if file is missing: status `missing`;
- if file is unreadable: status `unreadable`;
- if file exists and normalized content equals `(string) $item->llms_txt`: status `in_sync`;
- if file exists and content differs: status `different`;
- optionally include file mtime, byte length, and hashes for audit readability.

Suggested comparison:

- compare raw content exactly first;
- optionally normalize line endings only if the product decision says CRLF/LF differences should not count as drift.

Suggested UI:

- add a readonly/info field or a small alert in the `llms_txt` fieldset;
- show success/info/warning states:
  - file missing;
  - file matches database;
  - file differs from database;
  - file cannot be read.

Suggested code surface for a future implementation:

- add a method like `DocumentModel::getLlmsTxtFileStatus()` or enrich `getItem()` with a non-persistent status property;
- update the edit view to pass/render that status;
- add language strings;
- keep `generateFiles()` behavior unchanged unless the owner requests a confirmation gate.

## Risks And Open Decisions

- Decide whether line-ending-only changes should count as drift.
- Decide whether to show hashes/mtime to administrators or keep the message simple.
- Decide whether a future "Import from existing file" action is needed.
- Decide whether `Generate Files` should warn/block when drift exists, or only display passive status.

## Conclusion

Joomla core's template override scanner should not be reused directly for `llms.txt` DB/file comparison. The correct approach is a small component-owned status check modeled after the core UI pattern, not the core storage/event mechanism.
