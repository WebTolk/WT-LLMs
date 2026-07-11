# Demo J5 External Site Inventory

## Scope

- Stand: `https://demo-j5.web-tolk.ru/`.
- Method: external Playwright traversal plus HTTP response checks.
- Purpose: build a factual WT LLMs profile, intents, and canonical-page set without inventing site content.
- Sitemap status: `/sitemap.xml` and `/sitemap_index.xml` return HTTP 404; discovery was performed from rendered navigation and linked sections.
- `/robots.txt` returns HTTP 200 and references the public AI files.

## Discovered Sections

- Home: `/`.
- Articles: `/articles-com-content`, article categories/subcategories, and four individual article pages.
- JoomShopping: `/joomshopping`, categories `/joomshopping/zhenskaya-odezhda` and `/joomshopping/zhenskaya-odezhda/aksessuary`, and nine product pages.
- Shopping workflows: cart, checkout, and favorites.
- Contacts: `/contacts-com-contact`, two contact categories, and two individual contacts.
- Maps: `/wt-yandex-map-items`, a few-markers example, and a more-than-2700-markers example.
- Search: `/search`.

## Factual Content Used

- Contact 1: Saratov, Russia, phone `+79999999999`.
- Contact 2: Saratov, phone `+79000000000`, external link `https://web-tolk.ru/`.
- Product prices observed: 50, 50, 50 with old 100, 50 with old 1000, 480 with old 700, 500, 1560, 400, and 750 RUB.
- The map examples demonstrate both a small marker set and a page labelled as containing more than 2700 markers.

## REST Population Design

- Profile identifies the stand as a Joomla demonstration site for articles, JoomShopping, contacts, and map examples.
- Nine intents cover overview, articles, catalog, products, shopping actions, favorites, contacts, maps, and search.
- Thirty-two canonical pages cover every discovered main section, content item, category, product, contact, map example, and workflow route.
- Manual relative URLs were used so generation resolves them against the current Joomla site root.
- AI guidance explicitly limits answers to generated facts and prevents unsupported business, delivery, stock, warranty, and contact claims.

## Result

- REST profile PATCH: HTTP 200.
- REST llmstxt PATCH: HTTP 200.
- REST import PATCH: HTTP 200 with import disabled.
- Intent POST: 9 of 9 HTTP 201.
- Canonical page POST: 32 of 32 HTTP 201.
- All 32 stored canonical URLs subsequently returned HTTP 200.
