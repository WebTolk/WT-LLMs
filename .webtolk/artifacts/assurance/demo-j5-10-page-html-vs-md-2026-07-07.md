# demo-j5 External HTML vs Markdown Check - 2026-07-07

## Scope

- Stand: `https://demo-j5.web-tolk.ru/`
- Package under test: owner-installed `pkg_wtllms 1.0.0-beta4` on `demo-j5`
- Method: external browser-first verification through Playwright snapshots, followed by local snapshot-file comparison
- Goal: compare `10` public HTML pages with their Markdown alternates and record content parity

## Evidence Files

- `.webtolk/tmp/demo-j5-home-html.md`
- `.webtolk/tmp/demo-j5-home-md.md`
- `.webtolk/tmp/demo-j5-articles-html.md`
- `.webtolk/tmp/demo-j5-articles-md.md`
- `.webtolk/tmp/demo-j5-article1-html.md`
- `.webtolk/tmp/demo-j5-article1-md.md`
- `.webtolk/tmp/demo-j5-article2-html.md`
- `.webtolk/tmp/demo-j5-article2-md.md`
- `.webtolk/tmp/demo-j5-catalog-html.md`
- `.webtolk/tmp/demo-j5-catalog-md.md`
- `.webtolk/tmp/demo-j5-product1-html.md`
- `.webtolk/tmp/demo-j5-product1-md.md`
- `.webtolk/tmp/demo-j5-product5-html.md`
- `.webtolk/tmp/demo-j5-product5-md.md`
- `.webtolk/tmp/demo-j5-contacts-html.md`
- `.webtolk/tmp/demo-j5-contacts-md.md`
- `.webtolk/tmp/demo-j5-few-markers-html.md`
- `.webtolk/tmp/demo-j5-few-markers-md.md`
- `.webtolk/tmp/demo-j5-many-markers-html.md`
- `.webtolk/tmp/demo-j5-many-markers-md.md`

## Results

| Pair | HTML URL | Markdown URL | Result | Notes |
|---|---|---|---|---|
| Home | `https://demo-j5.web-tolk.ru/` | `https://demo-j5.web-tolk.ru/?markdown=1` | Failed | Markdown output is skeletal only and misses the visible homepage module content, including CTA blocks, slider text, and featured product widgets. |
| Articles list | `https://demo-j5.web-tolk.ru/articles-com-content` | `https://demo-j5.web-tolk.ru/articles-com-content.md` | Passed | Markdown preserves the main article-list content and teaser text. |
| Article 1 | `https://demo-j5.web-tolk.ru/articles-com-content/demo-wt-jshopping-products-anywhere-vstavka-tovarov-joomshopping-v-materialy` | `https://demo-j5.web-tolk.ru/articles-com-content/demo-wt-jshopping-products-anywhere-vstavka-tovarov-joomshopping-v-materialy.md` | Passed | Main article body and embedded product-oriented content are preserved. |
| Article 2 | `https://demo-j5.web-tolk.ru/articles-com-content/subcategory/very-interesting-article-in-subcategory` | `https://demo-j5.web-tolk.ru/articles-com-content/subcategory/very-interesting-article-in-subcategory.md` | Passed with minor loss | Main article content is present; snapshot overlap is lower than Article 1 but the visible body remains intact. |
| JoomShopping category root | `https://demo-j5.web-tolk.ru/joomshopping` | `https://demo-j5.web-tolk.ru/joomshopping.md` | Failed | Markdown keeps category heading/breadcrumb shell but drops the visible product-card listing and prices from the category page body. |
| Product 1 | `https://demo-j5.web-tolk.ru/joomshopping/zhenskaya-odezhda/test-product-1` | `https://demo-j5.web-tolk.ru/joomshopping/zhenskaya-odezhda/test-product-1.md` | Passed | Markdown contains the product name, price, size options, characteristics, composition, description, breadcrumbs, and JSON-LD. |
| Product 5 | `https://demo-j5.web-tolk.ru/joomshopping/zhenskaya-odezhda/aksessuary/testovyj-tovar-5` | `https://demo-j5.web-tolk.ru/joomshopping/zhenskaya-odezhda/aksessuary/testovyj-tovar-5.md` | Passed | Markdown contains the product name, price, size options, description, breadcrumbs, and JSON-LD. |
| Contacts | `https://demo-j5.web-tolk.ru/contacts-com-contact` | `https://demo-j5.web-tolk.ru/contacts-com-contact.md` | Passed | Markdown keeps the visible business/contact content; lower automatic overlap comes mainly from HTML site chrome. |
| Few markers | `https://demo-j5.web-tolk.ru/wt-yandex-map-items/few-markers` | `https://demo-j5.web-tolk.ru/wt-yandex-map-items/few-markers.md` | Passed | Markdown preserves the article body and map-demo explanatory content. |
| Many markers | `https://demo-j5.web-tolk.ru/wt-yandex-map-items/many-markers` | `https://demo-j5.web-tolk.ru/wt-yandex-map-items/many-markers.md` | Passed | Markdown preserves the main article body and machine-readable structured content. |

## Key Findings

- The beta4-tested product pages that previously drove the selector-refinement work now look correct from the outside.
- The Markdown alternate is still incomplete for the homepage route and for the JoomShopping category-root route.
- Article pages and WT Yandex map item pages largely preserve their visible business content.

## Operational Notes

- Browser verification worked against the public stand.
- Non-browser HTTPS fetch attempts from this environment reported TLS/certificate problems on `demo-j5`, so browser snapshots were the reliable external evidence path in this run.
## Follow-up Check - 2026-07-07 - `zhenskaya-odezhda` category page

Additional targeted runtime check:

- HTML: `https://demo-j5.web-tolk.ru/joomshopping/zhenskaya-odezhda`
- Markdown: `https://demo-j5.web-tolk.ru/joomshopping/zhenskaya-odezhda.md`
- Local evidence:
  - `.webtolk/tmp/demo-j5-category-zhenskaya-odezhda.html`
  - `.webtolk/tmp/demo-j5-category-zhenskaya-odezhda.md.txt`

Result:

- the nested subcategory `Аксессуары` is present in Markdown;
- the category product listing is present in Markdown;
- product names, prices, and `Купить` links are present in Markdown.

Implication:

- the root `/joomshopping` mismatch should not be generalized to all JoomShopping category pages;
- the verified problem remains specific to the root route where visible extra module output is missing from Markdown.
