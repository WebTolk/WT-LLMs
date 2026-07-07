# Markdown selector cleanup design - 2026-07-06

## Scope

Design-only investigation for the `demo-j5` mismatch between:

- `https://demo-j5.web-tolk.ru/joomshopping/zhenskaya-odezhda/test-product-1`
- `https://demo-j5.web-tolk.ru/joomshopping/zhenskaya-odezhda/test-product-1.md`

No code or stand state was changed in this pass.

## Runtime evidence

- HTML page contains the product body inside `form.mb-4.row.g-0.jshop`.
- Product form text contains the expected business content: title, price, size options, cart CTA, characteristics, composition, description.
- Markdown page contains frontmatter, breadcrumbs, and JSON-LD, but misses the main product body.
- Plugin admin settings on `demo-j5`:
  - `enabled_markdown=1`
  - `extraction_method=component`
  - `css_selector=main article, .article-content, #content`
  - `strip_selectors=nav, .nav, .navigation, .breadcrumb, .breadcrumbs, .pagination, .pager, .moduletable, .module, .sidebar, aside, form, script, style, noscript, iframe`

## Root cause

The product body survives extraction but is removed during cleanup:

1. JoomShopping product content is rendered inside a `<form>`.
2. The plugin cleanup path removes all `<form>` nodes unconditionally.
3. The configured strip list also contains raw `form`.
4. The Markdown converter therefore receives only the surrounding leftovers instead of the real product body.

This is not primarily a Markdown conversion problem. It is a cleanup-policy problem.

## Design goal

Allow aggressive removal of real noise such as callback forms, polls, sidebars, pagination, and utility blocks, while preserving business content even when that content lives inside structural elements like `<form>`.

## Recommended design

### 1. Split cleanup into explicit layers

Use this pipeline:

1. Remove only structural non-content tags by default:
   - `script`
   - `style`
   - `noscript`
   - `iframe`
   - `template`
2. Mark protected nodes:
   - extraction root;
   - nodes matched by new `preserve_selectors`.
3. Apply explicit `strip_selectors`.
4. Apply optional heuristic cleanup for obvious utility blocks only.

### 2. Add `preserve_selectors`

New plugin parameter:

- `preserve_selectors`

Behavior:

- selectors listed here must win over both explicit strip rules and generic noise heuristics;
- protected nodes and their descendants must not be removed;
- the extraction root is implicitly protected even if the admin forgets to list it.

Examples:

- `form.jshop`
- `.jshop`
- `.productfull`
- `#comjshop`

### 3. Stop blanket form deletion

Forms must no longer be hardcoded as always-noise nodes.

New policy:

- raw `form` must not be part of the default strip behavior;
- form removal should happen only through exact configured selectors or a narrowly scoped heuristic mode;
- broad selectors like `form` remain possible for admins, but they become an explicit risky choice rather than a hidden default.

### 4. Upgrade selector matching to exact simple-selector chains

Current practical selector subset is too weak for safe exclusion rules on noisy forms.

Required selector support for v2:

- comma groups;
- descendant chains;
- exact simple selector items with:
  - optional tag;
  - optional `#id`;
  - zero or more `.class` tokens.

Examples that must work:

- `form#callback`
- `form.form-select#callback`
- `.sidebar form#callback`
- `aside .poll-form`

This keeps the parser bounded but allows the admin to target real noisy widgets precisely.

### 5. Define precedence rules

Precedence must be deterministic:

1. protected extraction root;
2. `preserve_selectors`;
3. explicit `strip_selectors`;
4. heuristic cleanup.

If a strip candidate is itself protected or contains a protected descendant, the parent candidate must not be removed wholesale.

### 6. Narrow heuristic cleanup

Heuristics should be opt-in or very conservative.

Safe candidates:

- obvious navigational wrappers;
- pagination blocks;
- known module wrappers;
- callback/poll widgets only when matched by strong class/id naming signals.

Unsafe heuristic:

- delete every `<form>`.

## Admin UX contract

The plugin settings need three distinct concepts instead of one mixed strip bucket:

- `strip_selectors`: exact selectors to remove.
- `preserve_selectors`: exact selectors that must survive cleanup.
- optional cleanup mode:
  - `minimal`
  - `selectors_only`
  - `heuristic`

Recommended default mode: `minimal`.

## Migration guidance

- Remove raw `form` from the default manifest value for `strip_selectors`.
- Existing installs that already saved `form` in params should keep working until the owner edits settings, but the UI/help text must mark raw `form` as dangerous for commerce/catalog layouts.
- Demo-j5 JoomShopping product pages should be migrated to exact strip selectors for real junk blocks, for example callback forms or poll widgets by id/class.

## Acceptance criteria

### Must pass

- `test-product-1.md` contains title, price, size, characteristics, and description from the HTML product page.
- JSON-LD retention still works.
- Breadcrumb rendering still works.
- Explicit noisy widgets such as `form#callback` can be removed without removing `form.jshop`.

### Must not regress

- article pages with ordinary content still clean navigation/module noise;
- head discovery links remain unchanged;
- no new dependency is introduced for a full CSS engine.

## Recommended next implementation slice

1. remove hardcoded global form deletion from cleanup;
2. add `preserve_selectors` parameter and language strings;
3. remove raw `form` from the default strip-selectors manifest value;
4. extend selector parser to support tag + id + multiple classes in one simple selector;
5. add protected-node precedence in cleanup;
6. verify on `demo-j5`:
   - JoomShopping product page;
   - one page with an actual callback/noise form.
