# REST Schema Field Parity And Toolbar Options - 2026-07-11

## Scope

- Add missing public REST schema descriptors for fields that REST already accepts:
  - profile.language;
  - profile.site;
  - intent.ordering;
  - page.ordering.
- Restore the Joomla component options toolbar button across WT LLMs administrator views.

## Implementation Evidence

- com_wtllms/admin/src/Service/SchemaDescriptorService.php now documents language, site, and ordering for intent/page semantic ordering.
- ToolbarHelper::preferences('com_wtllms') is present in 9 administrator views and is gated by core.admin on com_wtllms.
- The change does not add database columns or new REST write logic; it documents existing REST-accepted fields and restores a standard Joomla toolbar action.

## Verification

- PHP lint passed for SchemaDescriptorService.php and all 9 touched administrator view files.
- Direct service check returned:
  - profile.language=yes
  - profile.site=yes
  - intent.ordering=yes
  - page.ordering=yes
- git diff --check passed with only LF/CRLF normalization warnings.
- Package rebuilt: .packages/pkg_wtllms_1.0.0.zip.
- Package SHA256: 598EC58E92CD22598829E7F91D55F567F076239886E06E53445E3C95D5ED3761.
- Package size: 126250 bytes.
- ZIP guard confirmed schema descriptors and 9 packaged ToolbarHelper::preferences('com_wtllms') calls.

## Runtime Notes

- No browser install/update was executed in this slice.
- Serena was activated, but symbol extraction is unavailable in this checkout (Active languages: []), so source edits used a scoped shell fallback after apply_patch failed on the Windows sandbox wrapper.

## Follow-up Verification - 2026-07-11T18:11:06+04:00

- Added authentication schema block for Joomla user API token usage with X-Joomla-Token, separately supplied credentials, and required permissions core.manage, core.create, core.edit, wtllms.generate.
- Refined llmstxt_fields.llms_txt.guidance to avoid mechanical dumps of all structured Intents and Canonical Pages data and to require a concise human-readable summary plus curated canonical links.
- Rebuilt .packages/pkg_wtllms_1.0.0.zip, SHA256 598EC58E92CD22598829E7F91D55F567F076239886E06E53445E3C95D5ED3761, size 126250 bytes.
- Installed the rebuilt package on joomla.local through Joomla CLI fallback.
- Public HTTP schema check passed for authentication, profile.language, profile.site, intent.ordering, page.ordering, and the refined llms.txt guidance.
- Installed payload guard confirms 9 ToolbarHelper::preferences('com_wtllms') calls.
