# Dashboard AI Agent Prompt Implementation

## Scope

Add a localized collapsible AI-agent setup prompt to the component dashboard and verify it through a full local release cycle.

## Planned Files

- `com_wtllms/admin/src/View/Main/HtmlView.php`
- `com_wtllms/admin/tmpl/main/default.php`
- `com_wtllms/admin/language/en-GB/com_wtllms.ini`
- `com_wtllms/admin/language/ru-RU/com_wtllms.ini`
- `com_wtllms/wtllms.xml`
- `com_wtllms/media/prompts/get-started-prompt-for-ai.ru-RU.txt`
- `com_wtllms/media/prompts/get-started-prompt-for-ai.en-GB.txt`
- `com_wtllms/media/joomla.asset.json`
- `com_wtllms/media/js/admin-dashboard-prompt.js`

## Constraints

- Do not put the large prompt body into language `.ini` files.
- Do not inline JavaScript in the template.
- Preserve dashboard reliance on Joomla/Bootstrap utility classes.
- Leave `{{OWNER_INSTRUCTIONS}}` visible and document it with a simple localized hint.

## Status

In progress.
