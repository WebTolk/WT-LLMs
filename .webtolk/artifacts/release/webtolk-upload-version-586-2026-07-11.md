# WebTolk SW JProjects Version File Replacement - 2026-07-11

## Scope

Replace the package file in the existing SW JProjects WT LLMs version record without publishing it.

## Target

- Site: https://web-tolk.ru/administrator/
- Component: SW JProjects
- Project id: 118
- Version id: 586
- Requested publication state: not published

## Uploaded Package

- Local file: .packages/pkg_wtllms_1.0.0.zip
- Size: 119686 bytes
- SHA256: ED6147775029730EA2350B5A5B4714182687A94ECEDB120B0D38BDE423982760

## Result

- The version form POST returned HTTP 200.
- The version edit form reports file status: File found.
- The version state after save is: Not published.
- Authenticated admin download returned a ZIP with size 119686 bytes.
- Authenticated admin download SHA256 matches the uploaded package SHA256.

## Verification

- Browser verification on the edit form:
  - state value: 0
  - state label: Не опубликовано
  - file status text: Файл найден
- Script verification:
  - state_unpublished: true
  - file_found: true
  - downloaded_zip: true
  - downloaded_size: 119686
  - downloaded_sha256: ED6147775029730EA2350B5A5B4714182687A94ECEDB120B0D38BDE423982760

## Notes

The public project page was not published as part of this operation. The existing version record was updated in place and left unpublished.

## 2026-07-11T15:37:05+04:00 - file replacement after system-plugin installer rebuild

Target:
- Site: `web-tolk.ru`.
- SW JProjects project: `118` / WT LLMs.
- SW JProjects version: `586` / `1.0.0`.

Action:
- Uploaded `.packages/pkg_wtllms_1.0.0.zip` through the administrator version edit form.
- Saved with `jform[state]=0` / `Не опубликовано`.

Verification:
- Joomla administrator showed `Версия сохранена`.
- Version form still shows `Файл найден`.
- Version form still shows state `Не опубликовано`.
- Authenticated download endpoint returned `HTTP 200`, `application/zip`, `Content-Disposition: attachment; filename=wtllms_1.0.0.zip;`.
- Downloaded size: `121971` bytes.
- Downloaded SHA256: `B29760DA146531A7DB4F372FCD199C181B63B326E69688A185FB5A6539AD75E1`.
- First bytes: `50 4B 03 04 14 00 02 00`.
