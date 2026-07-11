# Migration Notes

## 2026-07-11 - Joomla 6 PHPDoc rebuild

- No database or REST route migration is required.
- Administrator Intent/Page controller names and tasks are unchanged.
- `DebugErrorAwareTrait::setError()` now declares the void behavior already provided by supported Joomla core versions.
- Existing component data is preserved.

## 2026-07-11 - llms.txt administrator menu

- No database migration is required.
- Updating the package removes the llms.txt-only `hidemainmenu` behavior; stored component data is unchanged.

## 2026-07-11 - llms.txt schema guidance

- No database migration is required.
- The public schema contract is stricter for AI agents filling `llms_txt`: omit H1 and the introductory quote, avoid generated-data duplication, and begin manual content with `##`.
- Existing stored content is not rewritten automatically.

## 2026-07-11 - pkg_wtllms 1.0.0 correction rebuild

- No database schema migration is required.
- Install through the normal Joomla package update path using `.packages/pkg_wtllms_1.0.0.zip`.
- Corrected archive SHA256 is `29C374AA7FAF5B99EB82EBA88E5C70999101ED90E4EB0F9E0FFC3867D67196D2`.
- Existing Profile, llms.txt, Import, Intent, and Canonical Page data are preserved by update.
- The public schema route is `/api/index.php/v1/wtllms/llmsjson/schema`; the old dotted route remains removed.
- Generation remains an administrator dashboard action; REST is used for data population, not file generation.

## 2026-07-09 - pkg_wtllms 1.0.0 stable release

- No database schema migration is required.
- Package version is now `1.0.0`; package hash is `6355AA9962134B780FB6E2E6F3ADA3767609E39F52EE3AEE9A6B9F8992057AD9`.
- Install/update through the normal Joomla package path using `.packages/pkg_wtllms_1.0.0.zip`.
- This stable release formalizes the beta4 payload without changing the underlying selector-refinement or builder-service contracts.
- Markdown cleanup still supports `preserve_selectors`, and the shared builder-helper cleanup remains internal.
- REST contract, ACL model, generation entrypoint, and generated-file behavior remain unchanged from the active beta3/beta4 line.
- This slice was package-verified locally only; Joomla install/runtime smoke was not rerun for the exact `1.0.0` archive.


## 2026-07-07 - pkg_wtllms 1.0.0-beta4 selector refinement and builder cleanup

- No database schema migration is required.
- Package version is now `1.0.0-beta4`; package hash is `B4BF089BF9B2FBA40034FE8F931CA0FA61984BB390F7C43684D512AE2E01A48D`.
- Install/update through the normal Joomla package path using `.packages/pkg_wtllms_1.0.0-beta4.zip`.
- Markdown cleanup now supports `preserve_selectors` and no longer depends on blanket form stripping, so business content wrapped in mixed layout/form containers can be preserved intentionally.
- The builder-service cleanup is internal: generated `llms.txt` / `llms.json` contracts are intended to stay unchanged.
- REST contract, ACL model, and generated-file entrypoints remain unchanged from the active beta3 line.
- This slice was package-verified locally only; Joomla install/runtime smoke was not rerun.


## 2026-07-04 - pkg_wtllms 1.0.0-beta3 head-only LLM discovery

- No database schema migration is required.
- Package version is now `1.0.0-beta3`; package hash is `39D14352714A109933B0BB203140989650C35CEE965A8153A736B4974DBAEE97`.
- Install/update through the normal Joomla package update path using `.packages/pkg_wtllms_1.0.0-beta3.zip`.
- The system plugin no longer renders the visible `.wt-llms-page-links` block in normal page body output.
- Existing saved plugin parameters `add_llms_page_links` and `llms_page_links_position`, if present in an installed site's extension params, are ignored because the fields and runtime body-output code were removed.
- LLM discovery remains available through HTML head links: Markdown alternate, `/llms.txt`, `/llms-full.txt`, and `/llms.json`.
- REST contract, generated-file workflow, and database schema remain unchanged.

## 2026-07-02 - Optional LLM page links service block

- No database schema migration is required.
- Package version remains `1.0.0-beta2`; latest package hash is `D414E173CFB9449441D590C4BC9ACD11689D5BFB95AC843F1F4819C7848AABAF`.
- Install/update through the normal Joomla package update path using `.packages/pkg_wtllms_1.0.0-beta2.zip`.
- The visible service block is disabled by default. Existing sites do not start showing page-body links unless an administrator enables `add_llms_page_links`.
- When enabled, `llms_page_links_position` controls whether the block is inserted after the opening `<body>` tag or before the closing `</body>` tag.
- REST contract, generated-file workflow, and database schema remain unchanged.

## 2026-07-02 - llms-txt head discovery link

- No database schema migration is required.
- Package version is now `1.0.0-beta2`; package hash is `EA8CA108105835BEED513CF4B61D084A5741D449E09B5182F06B7D3C2DE36BD7`.
- Install/update through the normal Joomla package update path using `.packages/pkg_wtllms_1.0.0-beta2.zip`.
- The system plugin `PLG_SYSTEM_WTMDSITEALTERNATEVERSION` remains administrator-controlled. Package update preserves its enabled/disabled state.
- When the system plugin is enabled and alternate links are enabled, site pages expose `/llms.txt` through `<link rel="llms-txt" type="text/plain" href="/llms.txt">`.
- REST contract and generated-file workflow remain unchanged.

## 2026-07-01 - Version bump to 1.0.0-beta1

- No database schema migration is required.
- Package version is now `1.0.0-beta1`; package hash is `870ADEDE51A0699F8A1A5FA10058AC851D326F85E3FB3F6EB215EC1B092A1DA3`.
- Install/update through the normal Joomla package update path using `.packages/pkg_wtllms_1.0.0-beta1.zip`.
- REST contract remains unchanged from the active 2026-07-01 contract: public `GET /api/index.php/v1/wtllms/llms.json/schema`; authenticated profile/document/import singleton endpoints; authenticated CRUD for intents and pages; no REST generation endpoint.
- File generation remains the administrator dashboard `main.generate` action.

## 2026-07-01 - Audit-fix cleanup rebuild

- No database schema migration is required.
- Package version remains `0.1.30`; use latest package hash `F39482C348690340C9CD29BC92A63E660AD0EE582AE9547BA63FC62F82B29E3D`.
- `plugin/webservices/wtllms` is auto-enabled only during initial install. Package updates no longer override an administrator-disabled plugin.
- REST file generation remains removed. Use administrator dashboard `main.generate` for generated-file writes.
- The installable ZIP no longer contains `.idea/`, `.serena/`, `.git/`, `.packages/`, `.webtolk/`, `.codex/`, helper scripts, or `phing.xml`.

## 2026-07-01 - API controller consolidation and single generation entrypoint

- No database schema migration is required.
- Package version remains `0.1.30`; use latest package hash `2B8AEBEBF61775F07708C40A65680C0D4D63F7CBBB2FED050935976EF36AE038`.
- REST consumers should continue using:
  - public `GET /api/index.php/v1/wtllms/llms.json/schema`;
  - authenticated `GET/PATCH /api/index.php/v1/wtllms/profile`;
  - authenticated `GET/PATCH /api/index.php/v1/wtllms/document`;
  - authenticated `GET/PATCH /api/index.php/v1/wtllms/import`;
  - authenticated CRUD `/api/index.php/v1/wtllms/intents`;
  - authenticated CRUD `/api/index.php/v1/wtllms/pages`.
- Removed generation REST route: `POST /api/index.php/v1/wtllms/document/generate`.
- File generation is now intentionally only the administrator dashboard action `main.generate`.
- Package postflight enables the WT LLMs webservices plugin on initial install only; updates preserve the administrator's enabled/disabled choice.

## 2026-06-29 - REST-auth route-defaults cleanup

- No database migration is required.
- Package version remains `0.1.30`; use latest package hash `8DECDC38214353E2BE9247D2F3EAA06DEFC6FC5456ECD371FE16697DB74AFBD7`.
- API consumers should continue using the active contract: public `/llms.json/schema`; authenticated `/profile`, `/document`, `/import`, `/intents`, and `/pages`. REST file generation was removed on 2026-07-01.
- Removed legacy routes remain unsupported: `/schema`, `/json`, `/llms.txt`, `/llms.txt/generate`, and `/llms.json/generate`.
- The change affects only Joomla webservices route metadata and error behavior for unauthenticated protected requests.

## 2026-06-29 - P3 toolbar-generate language key cleanup

- No database migration is required.
- Package version remains `0.1.30`; use latest package hash `C9665FA89BD0E22E3BCA3DD52773EE16D70344631A71C5670A56BE630472FBB6`.
- The removed language constant `COM_WTLLMS_TOOLBAR_GENERATE` was unused after toolbar cleanup.
- `COM_WTLLMS_TOOLBAR_PREVIEW` remains available and used.

## 2026-06-29 - P2 API administrator model bridge cleanup

- No database migration is required.
- Package version remains `0.1.30`; use the latest package hash `A0838EA774A69C846A5A5B64E6F112F7F1EC9D4577FAE1E7E480327EA870B9F4`.
- On update, `script.php` removes the obsolete installed directory `api/components/com_wtllms/src/Model`.
- Integrations should continue using the active REST contract: public `/llms.json/schema`; authenticated `/profile`, `/document`, `/import`, `/intents`, and `/pages`. REST file generation was removed on 2026-07-01.
- The schema retrieval request was explicitly preserved and verified unauthenticated.

## 0.1.30 llms.json multiline rule arrays before plugin trigger - 2026-06-28

- No database schema migration is required.
- Existing private development installs should update to `0.1.30` if they consume generated `llms.json` rule fields.
- `fallback_behavior`, `ai_usage_guidelines`, `do_not_claim`, and `preferred_sources` in generated structured `llms.json` are now built before plugin trigger as arrays of lines.
- Raw JSON override behavior is unchanged in this slice; imported custom JSON remains passthrough when override is enabled.

## 0.1.29 nested office list and ISO generated_at - 2026-06-28

- No database schema migration is required.
- Existing private development installs should update to `0.1.29` if they consume generated `llms.txt` formatting or parse `llms.json.generated_at`.
- `generated_at` is no longer a date-only string; consumers must accept an ISO 8601 datetime with timezone offset.
- The offices data shape in storage and in `llms.json.contacts.offices` is unchanged; only generated `llms.txt` presentation changed.

## 0.1.28 llms.txt fallback multiline formatting fix - 2026-06-28

- No database schema migration is required.
- Existing private development installs should update to `0.1.28` if they rely on generated `llms.txt`.
- This release changes only generated Markdown formatting for multiline `fallback_behavior`; it does not change stored data shape or REST/API route contracts.

## 0.1.27 canonical page save validation fix - 2026-06-28

- No database schema migration is required.
- Existing private development installs should receive the corrected `page.xml` through the standard Joomla package update path.
- The fixed contract removes only the XML-level unconditional requirement from `url`; business validation still remains in `PageTable::check()`.

## 0.1.27 llms.json Import submenu order - 2026-06-28

- No database schema migration is required.
- The package manifest declares `Import` after `Intents` and `Canonical Pages` under `llms.json`.
- No postflight menu-order rewrite is used for this change.
- Existing private development installs should receive the menu order through the standard Joomla package update path; the verified `joomla.local` stand has `Intents`, `Pages`, `Import` in nested-set order.

## 0.1.26 Joomla-canonical API rewrite - 2026-06-23

- No database schema migration is required.
- Before the first public release, the old WT LLMs REST contract is intentionally replaced rather than kept for backward compatibility.
- External/private development consumers must switch to the new endpoint set:
  - public `GET /api/index.php/v1/wtllms/llms.json/schema`;
  - authenticated `GET/PATCH /api/index.php/v1/wtllms/profile`;
  - authenticated `GET/PATCH /api/index.php/v1/wtllms/document`;
  - authenticated `GET/PATCH /api/index.php/v1/wtllms/import`;
  - authenticated CRUD `/api/index.php/v1/wtllms/intents`;
  - authenticated CRUD `/api/index.php/v1/wtllms/pages`;
  - administrator dashboard generation through `main.generate`.
- Removed old unreleased routes:
  - `/api/index.php/v1/wtllms/schema`;
  - `/api/index.php/v1/wtllms/json`;
  - `/api/index.php/v1/wtllms/llms.txt`;
  - `/api/index.php/v1/wtllms/llms.txt/generate`;
  - `/api/index.php/v1/wtllms/llms.json/generate`.

## 0.1.25 audit point 5 force_update removal - 2026-06-23

- No database schema migration is required.
- Public `force_update=1` no longer bypasses markdown cache reads.
- Existing inbound links or bots that still send `force_update=1` continue to receive normal Markdown output; the parameter is ignored.
- Cache-key/query normalization for other public parameters is unchanged in this slice.

## 0.1.25 ACL audit cleanup - 2026-06-23

- No database schema migration is required.
- A new component ACL action `wtllms.generate` is introduced for file generation.
- Existing Super Users retain access through Joomla ACL.
- Non-super administrator/API roles may need the `wtllms.generate` permission explicitly enabled if they should generate `llms.txt`, `llms-full.txt`, or `llms.json`.

## 0.1.25 audit cleanup - 2026-06-23

- Before the first public release, no release-line SQL update migration is added for removing `json_header`, `json_sections`, and `json_footer`.
- Fresh installs use the consolidated `install.mysql.utf8.sql` schema without those obsolete columns.
- Existing private development installs may retain unused old columns until reinstall or explicit cleanup; the active code no longer reads or writes them.
- The supported customization path is `extensions_json`, `onWtllmsBeforeGenerateJson`, and the separate Import view for intentional full raw JSON replacement.

## 0.1.25 - 2026-06-22

- No database schema migration is required.
- Existing `raw_json_override` and `raw_json` values remain in the Profile table and are now edited through the new `Import` view.
- REST profile writes no longer accept raw JSON override fields; use the administrator Import view for full raw llms.json replacement.
- Package update through Joomla administrator installer is the verified delivery path.

## Install
Install the package ZIP through Joomla administrator Extension Installer:

- verified package: `.packages/package-final-0d90ba52/pkg_wtllms_0.1.0.zip`
- latest rebuilt package: `.packages/package-final-c9c5c279/pkg_wtllms_0.1.0.zip`
- latest rebuilt package SHA256: `A23EA74996C6B7517B99FC97150E7F022D51C6C3ABFF63379420530719DB7221`
- verified `0.1.1` package: `.packages/package-final-a4a64fa2/pkg_wtllms_0.1.1.zip`
- verified `0.1.1` package SHA256: `69BC12BB73670012B63B4233B2FE37F2E10375A918BEA4C907BF42EED3FA47DF`
- verified `0.1.2` package: `.packages/package-final-75945df0/pkg_wtllms_0.1.2.zip`
- verified `0.1.2` package SHA256: `D7112867336A6904547E5222D6C4ADB3216AFE019A974666D06DF7A8BAF91B2E`
- verified `0.1.3` package: `.packages/package-final-f8d2cbb6/pkg_wtllms_0.1.3.zip`
- verified `0.1.3` package SHA256: `29811ADD8F4B268A5DFCAF379BE052EB0E318F848C0EF1A24B0E9D5541370A19`
- verified `0.1.4` package: `.packages/package-final-bb97450c/pkg_wtllms_0.1.4.zip`
- verified `0.1.4` package SHA256: `8EB14A85C606CBF5CA8C3AE188284BD1F3CC8F98071C8DCDF06945447576A4B6`
- verified `0.1.5` package: `.packages/package-final-e8a0f7f3/pkg_wtllms_0.1.5.zip`
- verified `0.1.5` package SHA256: `5441209AEA1B80A985CF361DC9CB928EA409BC392AA33DDAD93CF9A24D1AD9CD`
- verified `0.1.6` package: `.packages/package-final-33c3ecb9/pkg_wtllms_0.1.6.zip`
- verified `0.1.6` package SHA256: `BFC11A1DF023DCFD009D1E3A067BB9F8F617C2EBEE1519ED26533C50CE6FAABF`
- verified `0.1.7` package: `.packages/package-final-fb3c392b/pkg_wtllms_0.1.7.zip`
- verified `0.1.7` package SHA256: `BAEF4CF448492C1E5BD672F2FF1E72986CDCAB1F44229A1A7BAF0C81BD86037B`
- verified `0.1.8` package: `.packages/package-final-cdbbb7d8/pkg_wtllms_0.1.8.zip`
- verified `0.1.8` package SHA256: `973871838100A8629A5DF42196817803A0A62D0A39BEA8C8D25264D7D4C97037`
- package manifest: `pkg_wtllms/pkg_wtllms.xml`

The package installs:

- `com_wtllms`
- `plg_system_wtmdsitealternateversion`

Since `0.1.2`, the package ZIP contains flat child extension directories instead of child ZIP archives. Joomla 6.1 `PackageAdapter` supports this layout by installing directory child entries directly.

## Plugin Rename
The previous plugin element `mdsitealternateversion` is superseded by `wtmdsitealternateversion`.

If an old `plg_system_mdsitealternateversion` installation exists on a site, verify whether it should be disabled/removed before enabling the new `plg_system_wtmdsitealternateversion`.

## Component Data
The component creates table `#__wtllms_documents` and inserts singleton document row `id = 1`.

The component registers Joomla content type `com_wtllms.document` for content history.

## Generated Files
The component writes:

- `JPATH_ROOT/llms.txt`
- `JPATH_ROOT/llms-full.txt`
- `JPATH_ROOT/llms.json`

Existing files with those names are overwritten when `Generate Files` is run.

Since `0.1.1`, the edit form warns when the existing root `llms.txt` differs from the saved component database value before generation.

`0.1.2` has no schema change and does not add a new SQL update file; it is a package-layout/version update.

`0.1.3` has no schema change and does not add a new SQL update file. It removes internal singleton fields from the administrator form only; saved data compatibility is preserved by model defaults for `alias`, `state`, and `language`.

`0.1.4` adds schema field `#__wtllms_documents.llms_full_txt` through `sql/updates/mysql/0.1.4.sql`. The installer script also checks for the column in postflight and adds it if missing.

`0.1.5` has no schema change and does not add a new SQL update file. It adds administrator toolbar preview links only.

`0.1.6` has no schema change and does not add a new SQL update file. It changes administrator form XML layout only by adding `parentclass="stack"` to the main edit-zone fields.

`0.1.7` has no schema change and does not add a new SQL update file. It changes administrator UI only: toolbar cleanup, restored admin menu visibility, and removal of `Last Generation Result` from the form UI.

`0.1.8` has no schema change and does not add a new SQL update file. It changes `llms.json` administrator form layout only: `json_sections` and nested `links` use Joomla core `groupByFieldset` fieldsets while preserving existing field names and saved data shape.

Since `0.1.4`, administrator component menu links are normalized in postflight:

- `llms.txt`: `index.php?option=com_wtllms&view=llmstxt`
- `llms-full.txt`: `index.php?option=com_wtllms&view=llmsfull`
- `llms.json`: `index.php?option=com_wtllms&view=llmsjson`

Since `0.1.5`, administrator preview toolbar links map views to root files:

- `llmstxt`: `/llms.txt`
- `llmsfull`: `/llms-full.txt`
- `llmsjson`: `/llms.json`

## CLI Note
On the fallback Windows Joomla 6.1 stand, `cli/joomla.php extension:install` can fail during `InstallerHelper::cleanupInstall()` even with valid archives. Browser installer was used for verified install/update.

`0.1.27` does not require a public backward-compatibility path because this API surface has not been publicly released.

`0.1.27` removes `last_generation_result` from the active contract and from the install schema for new installs. Existing development databases may still physically retain the old column; active code no longer reads or writes it.

`0.1.27` changes document generation responses to public URLs. Any internal tooling built against earlier unreleased server-path responses must be updated to consume public site URLs instead.

`0.1.27` now uses `view=main` as the default administrator entry point for `com_wtllms`, and the component root plus first submenu item now resolve to the new dashboard instead of `llms.txt`.

`0.1.27` adds no schema migration for the dashboard slice. File date/size labels are derived from existing root files on disk and `last_generated_at` fallback data already present in the singleton document.

`0.1.27` dashboard refinement keeps the same controller/model contract. It only changes the administrator layout and turns the `llms-full.txt` card into an informational placeholder with no preview link.

`0.1.27` dashboard custom-CSS removal is a metadata-only rebuild. It removes view-local inline styling and custom classes from `view=main` without changing schema, routes, ACL, or generation behavior.

`0.1.27` placeholder-opacity follow-up is also a metadata-only rebuild. It removes the forced light placeholder background in favor of the standard card surface plus reduced opacity for dark-theme compatibility.

`0.1.27` btn-success text follow-up is also a metadata-only rebuild. It removes the inner text styling from the top generate button so the label uses the standard Joomla button text colors and sizing.

`0.1.27` toolbar-generate cleanup is also a metadata-only rebuild. It removes `Generate Files` from component edit toolbars and leaves generation available only on the main dashboard.

## 2026-07-09 - 1.0.0 public release packaging notes

The public 1.0.0 package includes a package-level Joomla installer script and the matching package installer language keys.

This release does not change the WT LLMs database schema, REST endpoints, ACL model, generated file format, or the child-extension runtime code beyond synchronized version metadata, package installer wiring, and post-install onboarding copy.

The root installer script performs package-level compatibility checks and shows package-branded post-install/update messaging. It does **not** auto-enable plg_system_wtmdsitealternateversion; that plugin remains intentionally disabled by default. Existing install-only auto-enable of plg_webservices_wtllms remains in com_wtllms/script.php only.

## 2026-07-09 - SW JProjects publication wiring

- No database schema migration is required.
- Public release metadata now lives in SW JProjects project `118` and version `586` on `web-tolk.ru`.
- The package manifest now carries the published update server URL `https://web-tolk.ru/component/swjprojects/jupdate?element=wtllms&debug=1`.
- The package manifest now carries the published changelog URL `https://web-tolk.ru/jchangelog?element=wtllms&debug=1`.
- On `2026-07-09`, the equivalent non-debug public URLs still returned `404`, so the exact working `debug=1` URLs were intentionally preserved in the manifest instead of guessed alternates.
- This slice changes release distribution metadata only; it does not change WT LLMs schema, runtime routes, or generated file formats.

## 2026-07-11 REST generate endpoint add-back

- API consumers may now call authenticated POST /api/index.php/v1/wtllms/generate after writing profile, llmstxt, import state, intents, and canonical pages.
- The route requires normal Joomla API authentication and the component permission wtllms.generate.
- No database schema migration is required.

## 2026-07-11 REST Schema Field Parity And Toolbar Options

No database migration is required. The public schema now describes fields already accepted by REST and already present in storage/generation ordering. The toolbar change restores a standard Joomla component Options action for administrators with core.admin permission.

### Follow-up 2026-07-11T18:11:06+04:00

No database migration is required for the authentication and guidance schema additions. Existing REST credentials and ACL rules are unchanged; the public schema now documents them for agents.

## 2026-07-11T18:58:00+04:00 - Dashboard AI-agent prompt

No database migration. New installed media files are added under media/com_wtllms/js and media/com_wtllms/prompts. Existing component data and generated root files are not structurally migrated.

## 2026-07-11T23:06:34+04:00 - Migration Notes
No database migration was added for this rebuild. Existing version remains 1.0.0; install/update should use the normal Joomla extension installer path.
