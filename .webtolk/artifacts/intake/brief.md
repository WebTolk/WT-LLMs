# Brief

## 2026-06-23T12:50:00+04:00 - audit point 6 malformed JSON handling

Owner request:
- investigate audit point 6 around malformed JSON handling in WT LLMs REST controllers;
- report the real behavior;
- follow Joomla core canons during analysis and proposed direction.

Constraints:
- investigation only in this step; no code changes yet;
- Joomla core conventions and local Joomla source are authoritative;
- preserve the current unreleased `0.1.25` audit-fix line while analyzing;
- keep project artifacts and logs in sync with the investigation.

## 2026-06-23T12:17:17+04:00 - audit point 5 force_update removal

Owner request:
- remove public `force_update=1` behavior from the Markdown alternate system plugin completely;
- keep the current cache-key strategy unchanged for this slice;
- inspect Joomla core pagination handling of allowed query parameters as a reference point only.

Constraints:
- no Joomla core changes;
- keep package version at `0.1.25` inside the unreleased audit-fix line;
- browser installer verification on `joomla.local` remains required;
- restore the system plugin to its default disabled state after any temporary runtime smoke on the stand.

## 2026-06-22T19:20:00+04:00 - 0.1.23 profile-driven generators

Owner request:
- add mutual cross-links to `llms.txt`, `llms-full.txt`, and `llms.json`;
- keep one shared site/AI profile for all generated artifacts and edit it in the dedicated Profile view;
- expose Profile through REST API and keep other models/schemas free from duplicated profile data;
- render profile data in txt files as human-readable localized text through language constants;
- add a component-level generation language option so txt headings/prose are localized while `llms.json` stays machine-readable.

Constraints:
- Joomla core is not changed.
- No release-era fallback branches are added for old schemas.
- Joomla APIs and local Joomla knowledge are authoritative.
- Browser administrator install/update and REST Basic Auth checks are required before release closure.

## Task
Create a Joomla system plugin equivalent in behavior to the public Tassos "Convert HTML to Markdown" feature.

## Requested Outcome
Installable Joomla plugin ZIP plus source repository that serves clean Markdown alternate versions of frontend pages for AI agents and HTTP clients.

## Problem Statement
Joomla pages are HTML-first and include templates, modules, scripts, forms, and visual chrome. AI agents benefit from a predictable text/markdown representation with page metadata, canonical attribution, structured data, and HTTP discovery.

## Stakeholders
- Site owner installing the plugin.
- AI crawlers/agents requesting Markdown.
- Human administrators configuring extraction behavior.

## Constraints
- Use project-local `.webtolk` development flow.
- Use Joomla platform knowledge and PHP toolchain contracts from `E:/.agents`.
- Do not copy proprietary Tassos code; match documented behavior with original implementation.
- Browser verification required.

## Inputs Provided
- Target behavior URL: https://www.tassos.gr/docs/google-structured-data/functionality/html-to-markdown.md
- User requested autonomous implementation, subagents, PHPStorm MCP, build/QA tools, artifacts, browser tests.

## Assumptions
- Plugin name: `plg_system_mdsitealternateversion`.
- Joomla target: Joomla 5/6, PHP 8.3.
- Admin configuration can be plugin manifest params; no custom component is required for MVP parity.

## Success Criteria
- `.md`, `?markdown=1`, and `Accept: text/markdown` requests produce Markdown.
- HTML pages expose `<link rel="alternate" type="text/markdown">`.
- Markdown includes YAML frontmatter, cleaned content, and JSON-LD fenced blocks.
- Markdown response includes `Content-Type`, `X-Markdown-Tokens`, `Vary`, `X-Robots-Tag`, and canonical `Link` headers.
- Joomla cache layer stores guest Markdown responses by URL/language.
- Public `force_update=1` no longer bypasses cache regeneration and does not alter the markdown result.
- Package builds and install path is browser verified on local stand when available.

## 0.1.5 Brief Addendum
- Add a `Просмотреть` toolbar action to WT LLMs admin views.
- Each action must open the generated root file for the current view:
  - `llms.txt`;
  - `llms-full.txt`;
  - `llms.json`.
- The release must be packaged, installed, and recorded through `.webtolk` artifacts.
