# DesignStudio v4 theme — coding standards

WordPress + WooCommerce theme for hot tub / swim spa / sauna dealers. Tailwind CSS + vanilla JS, **no jQuery anywhere in theme code**. `README.md` is the feature/user documentation; this file is how the code is written. Follow these conventions for every change.

## Naming (the folder name is misleading)

| Thing | Convention | Example |
|---|---|---|
| Theme folder | `dsn-theme-v4` | — |
| PHP functions | `dns_v4_` prefix (note **dns**, not dsn) | `dns_v4_opt()`, `dns_v4_faq_register()` |
| Constants | `DNS_V4_` | `DNS_V4_DIR`, `DNS_V4_URI`, `DNS_V4_VERSION`, `DNS_V4_FAQ_CPT` |
| Text domain | `dns-theme-v4` (every string) | `__( 'Shop now', 'dns-theme-v4' )` |
| `@package` | `DNS_V4` | — |
| Script/style handles | `dns-v4`, `dns-v4-<feature>` | `dns-v4-faq`, `dns-v4-blog-hub`, `dns-v4-admin` |
| REST namespace | `dns-v4/v1` | `dns-v4/v1/recommend`, `dns-v4/v1/blog/suggest` |
| Options | single array `dns_v4_options`; flags/state as `dns_v4_<thing>` options | `dns_v4_faq_seeded` |
| New post meta | `_dns_v4_<field>` | `_dns_v4_home`, `_dns_v4_landing_eyebrow` |
| Shortcodes | `dns_v4_<name>` | `[dns_v4_faqs]`, `[dns_v4_financing]` |
| Image sizes | `dns-v4-<name>` | `dns-v4-card`, `dns-v4-wide` |
| JS globals | `window.DnsV4` (config), localStorage keys `dns_v4_*` | `dns_v4_mode` |
| CSS keyframes / theme classes | `dns-v4-*` | `dns-v4-drop`, `dns-v4-logo` |
| dataLayer events | `dns_v4_*` (plus GA standard names) | `dns_v4_quote_open`, `generate_lead` |

**Legacy names stay as they are — never rename them**: `dsn_options` (previous theme's option array, read via `dns_v4_legacy()`), `_dsn_*` page/product meta (Interest, Two Columns, E-Store, Blog Landing templates), the `dsn_faq` CPT and `dsn_faq_category` taxonomy, the `dsn_*` functions in `inc/notifications/` (ported module that writes only `dsn_options['notifications_*' / 'notification_bars']`), the Portfolio's `owner_story` CPT, `os_town` taxonomy and `_os_*` meta (shared with the Lakeland theme's Owner Stories), and the menu item meta `_dsn_menu_*` / `_dsn_icon` (shared with the DSN Showcase theme). Existing sites depend on these keys.

## File layout

- `functions.php` only defines constants and `require`s `inc/*` modules (WooCommerce module only if `class_exists( 'WooCommerce' )`; `inc/admin/*` only when `is_admin()`). Add new modules there in dependency order.
- `inc/<feature>.php` — one feature per file (data, hooks, REST, shortcode, conditional enqueue for that feature). Big files are divided with `// ── Assets ──────…` style section comments.
- `inc/admin/` — options page (`options-page.php`, schema-driven) and homepage meta box (`home-meta.php`).
- `template-parts/<area>/<name>.php` — markup only; areas: `header`, `footer`, `hero`, `home`, `lead`, `product`, `content`, `blog`, `faq`, `portfolio`, `video`, `location`, `promotion`. Variants are loaded with `get_template_part( 'template-parts/header/header', $layout )`, always whitelisting `$layout` with `in_array( …, true )` and a fallback.
- `page-templates/*.php` — `Template Name:` header; keep existing file names (sites have them assigned).
- `woocommerce/` — thin overrides that delegate to `template-parts/product/*`.
- Assets: `assets/src/app.css` (Tailwind source) → `assets/css/app.css` (compiled, committed); `assets/js/app.js` (all shared front-end behaviour, no build); per-feature JS (`faq.js`, `blog-hub.js`, `post-toc.js`) loaded only where needed; `assets/js/admin.js` + `assets/css/admin-options.css` for wp-admin.
- The files of each feature are listed in a "Code:" line in `README.md` — update README when you add or change a user-visible feature (plain, non-technical dealer-facing language, short bullets).

## PHP style (WordPress Coding Standards)

- Every PHP file starts with a file docblock (`/** Description. @package DNS_V4 */`) followed by `defined( 'ABSPATH' ) || exit;`.
- Tabs for indentation; spaces inside parentheses `foo( $a, $b )`; long `array()` syntax (no `[]`); aligned `=>` and `=` in groups; Yoda conditions (`'light' === $variant`); strict `in_array( $x, $list, true )`.
- PHP 7.4 compatible: no `match`, `fn`, `str_contains`, named args, union types.
- Every function has a docblock with `@param` / `@return` (types aligned); comments explain *why*/behaviour in plain sentences.
- Hooks use inline closures: `add_action( 'hook', function () { … } );` with the closure on its own indented lines. Named functions are used when they're reused or are REST/shortcode callbacks.
- Static per-request caching inside getters (`static $cache = array();`), keyed by language via `dns_v4_lang_key()` when values differ per language.
- Templates: globals/locals in template files are prefixed `$dns_v4_` (e.g. `$dns_v4_items`, `$dns_v4_layout`); template-part inputs come through `$args` with `isset()` defaults. Use `:` / `endif;` / `endforeach;` alternative syntax in markup.
- Read settings only through `dns_v4_opt( 'key' )` (handles homepage meta → saved options → legacy defaults → translated defaults). New settings: add the default in `dns_v4_defaults()`, the field in the right group of `dns_v4_options_schema()` (choices in `dns_v4_choices()`; groups are General, Design, Header & Footer (incl. logo), Shop, Financing Calculator, Content Types (on/off switches only), Forms & Pop-ups — one admin page each, saved separately; a content type's own settings are a group with a `parent` (a Settings page under its admin menu; blog settings under Posts); homepage settings go in `dns_v4_home_fields()` and are edited on the homepage; put a setting with the thing it changes, and give a field `'show_if' => array( setting => value )` when it only matters with another setting on, so pages stay short), the sanitizer path, and the key in `wpml-config.xml` if it holds text.
- Settings screens: a field's long label is split automatically into a short title and a hint under the field (`dns_v4_field_label_parts()`; give a field an explicit `'desc'` when the split isn't right). A field or whole group can carry `'requires' => 'woocommerce' | 'multilingual' | 'gravityforms' | '<enabled setting key>'` (or an array): when not true it is left out of the screen, the menu and the sanitizer (`dns_v4_setting_available()`), so unused settings never show and never get overwritten. Use `show_if` for settings that depend on another setting on the same screen. The settings page is called **Theme Settings** in every string.
- Homepage content keys belong in `dns_v4_home_keys()` / `inc/admin/home-meta.php` (`_dns_v4_home` meta). New homepage section = entry in `dns_v4_home_sections()` + `template-parts/home/<key>.php`.
- Page templates are few on purpose: the default page grows optional parts (`''` group in `dns_v4_meta_groups()`, read via `dns_v4_page_options()` in `inc/page-layouts.php`) instead of new templates; Custom HTML (code) is `page-templates/full-width.php`. A removed template is listed in `dns_v4_retired_templates()` so its pages move to the default page with their content. Page fields: add to `dns_v4_meta_groups()` in `inc/meta-boxes.php` (types: heading (starts a collapsible section), text, textarea, editor, code, media, select, radio, checkbox, number, cats (tick list of product categories), products (name search picker, max 8), ids; give a field a `'default'` when "never touched" must show as a value, and a `'desc'` for the hint under it — dealers are not technical: prefer tick boxes, drop-downs and pickers over IDs and multi-selects; add `'show_if' => array( key => value(s) )` so a field shows only when another option is on). Every template group gets its own box, switched live by the Template dropdown; the default page's Layout is a radio (one layout at a time; a heading can carry `show_if` to hide its whole section); one-per-site templates are listed in `dns_v4_single_use_templates()` and to `wpml-config.xml` (`translate` for text, `copy` for IDs/media/settings).

## Security

- Escape late, always: `esc_html()`, `esc_attr()`, `esc_url()`, `esc_html_e()` / `esc_attr_e()`, `wp_kses_post()` for rich text (`wp_kses_post( wpautop( $v ) )`), `(int)` casts for numbers in markup, `wp_json_encode()` for data attributes / inline JS.
- Helpers that return pre-escaped HTML (`dns_v4_img()`, `dns_v4_quote_button()`, `dns_v4_icon()`) are echoed with `// phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped` on the same line.
- Meta box / admin saves: nonce (`wp_nonce_field( 'dns_v4_meta', 'dns_v4_meta_nonce' )` + `wp_verify_nonce`), `current_user_can()`, skip revisions, sanitize per field type (`sanitize_text_field`, `sanitize_textarea_field`, `sanitize_key`, `esc_url_raw`, `absint`, `wp_kses_post`).
- Site-wide options saved from a page edit screen (e.g. the Blog settings box, `inc/admin/landing-settings.php`): nonce + `edit_theme_options` + `edit_post`, skip autosave and revisions, only the schema group's own keys via `dns_v4_sanitize_fields()`. The theme's own meta boxes are never kept hidden by WordPress's saved hidden-box list (`hidden_meta_boxes` filter). A filter on `theme_page_templates` must keep the edited page's own template (the dropdown asks without a post), or saving the page resets its template.
- Every PHP file, template parts included, starts with the `ABSPATH` guard (a direct visit would otherwise show the server path). Front-end responses carry `X-Content-Type-Options`, `Referrer-Policy` and `X-Frame-Options: SAMEORIGIN` (`inc/security.php`). A URL a visitor sends as "this page" is trusted only when its host equals the site's host (compare hosts, never `strpos` on the start of the text).
- Public REST endpoints are cache-safe (no nonce): `permission_callback => '__return_true'`, honeypot field (`website` / `.hp`), transient rate-limiting per IP, `mb_substr` length caps on every input, `WP_Error` with `status` on failure.

## Internationalisation (WPML)

- Every visible string is translatable with domain `dns-theme-v4`; add `/* translators: … */` comments for placeholders; use typographic characters (’ – … •) in source strings.
- Use `inc/i18n.php` helpers, never raw IDs/slugs: `dns_v4_term( 'slug' )`, `dns_v4_page( 'contact' )`, `dns_v4_tr_id()`, `dns_v4_in_lang()`; code refers to categories/pages by their **default-language slug**.
- wpml_* filters must work when WPML is absent (they return the first argument). Gate multilingual-only logic with `dns_v4_is_multilingual()`.
- New text options → `wpml-config.xml` `admin-texts`; new CPTs/taxonomies/meta → `custom-types` / `taxonomies` / `custom-fields`.
- After string changes regenerate `languages/dns-theme-v4.pot` (`wp i18n make-pot . languages/dns-theme-v4.pot --domain=dns-theme-v4`) and update `nl_NL` / `fr_FR` `.po` / `.mo`.

## CSS / design system (Tailwind 3)

- Templates use Tailwind utilities directly; reusable components live in `@layer components` in `assets/src/app.css` (`.container-x`, `.section`, `.eyebrow`, `.btn` + `.btn-accent|primary|outline|ghost-light|sm|lg`, `.icon-btn`, `.chip`/`.chip--active`, `.tab`, `.badge`, `.input`, `.field`, `.choice`, `.drawer`, `.modal`, `.toast`, `.reveal`…). Styles for WooCommerce / Gravity Forms markup go **outside** `@layer` (Tailwind can't see that markup). No new standalone stylesheets for features.
- **Every text link uses the action color**: `text-action hover:underline` (the accent, auto-adjusted to 4.5:1 contrast per mode via `dns_v4_readable()`; never `text-accent`, `text-primary`, `text-ink`, `text-white/…` or grey for a text link). This includes breadcrumbs, phone/email links, "View all / See all", category links, footer and top-bar links. Links without a class (post content, widgets, WordPress blocks) and `.prose-dns-v4 a` / `.footer-link` get it from base CSS. On dark sections (`.bg-ink`, the footer, the hero glass panel, the see-through top bar) and `.bg-primary` bands, `--c-action-text` swaps to the `action-deep` / `action-brand` tokens (lighter, still 4.5:1), and a `.bg-white` / `.bg-surface` card inside them swaps back (`action-card`), so `text-action` is always readable. Exceptions: buttons, chips/pills, icon-only links, the logo, nav menu items, mega-menu column headings and card titles (the card is the link).
- **Link accessibility (ADA / WCAG 2.1 AA) is guarded in four places — keep all four working:**
  1. *Contrast by construction:* every action colour is computed by `dns_v4_readable()` to reach 4.5:1 on **all** backgrounds listed for it in `dns_v4_link_backgrounds()` (inc/options.php), with a black/white floor when the palette can't. A new background that carries text links (a new tinted band, a coloured section) must be added to that list.
  2. *Not colour alone (1.4.1):* links inside running text (`p`, `td`, `dd`, `figcaption`, `blockquote`, `.prose-dns-v4 li`) are always underlined by base CSS; don't override that with `no-underline`.
  3. *Save-time check:* `inc/accessibility.php` re-checks every pair and shows a warning on Theme Settings when any is below 4.5:1.
  4. *Release check:* run `tools/link-audit.js` in the browser console on the main page types, light and dark mode, before each release. Never put text links straight on a photo or video without a solid/shaded background; mark unavoidable cases `data-over-media` and check them by eye.
  Keyboard focus rings turn white inside dark sections so they stay visible (2.4.7).
- **Whole-theme accessibility (WCAG 2.2 AA) — the theme passes axe-core with zero violations on every page type at 375 / 768 / 1280px, light and dark; keep it that way:**
  - *Muted text:* `text-ink/…` and `text-white/…` never render below `--c-text-min` / `--c-white-min` (the faintest opacity that still reaches 4.5:1 for the active palette, computed in `dns_v4_mode_tokens()`; enforced by the `floor()` colours in tailwind.config.js). Use any opacity in templates; don't use `opacity-*` classes on text to fade it.
  - *Accent:* `bg-accent` is `accent_ui` (the palette accent nudged until its button text, `on-accent` = white or ink by contrast, reaches 4.5:1). `text-accent` is the readable link colour, never the raw accent. No `hover:brightness-*` on accent buttons.
  - *Landmarks:* no `<aside>` inside `<main>`/`<article>` (use `<div>`, or `<section aria-label>`); breadcrumbs carry `data-breadcrumb` (their links are always underlined); every visible block sits in a landmark (the promotion bars are `role="region"`).
  - *Pagination:* `the_posts_pagination( array( 'class' => 'pager' ) )` takes ONE class (WordPress strips spaces); spacing comes from app.css.
  - *Dialogs / drawers / search:* focus moves in on open, Tab is trapped, Escape closes, focus returns to the opener. Open state is the `hidden` attribute (`is-open` only animates); never put focus or state logic inside `requestAnimationFrame` alone.
  - *Moving content (2.2.2):* background videos get the pause button from `dns_v4_hero_media()` and start paused under `prefers-reduced-motion`; auto-rotating sliders pause on hover and focus and stop for good once the visitor uses their controls; carousels with tab buttons use the tabs pattern (`role="presentation"` list items, `role="tabpanel"` slides).
  - *Step-by-step widgets* (finder quiz): when a step changes, move focus to the new step and announce it (`aria-live="polite"` counter).
  - *Content:* images that are a link's only content get an alt text automatically (`dns_v4_name_linked_images()` in inc/accessibility.php).
  - *Header:* when the desktop menu doesn't fit, `.nav-tight` spacing is tried before the ☰ fallback (`.nav-overflow`).
- **Header layout is per request, not only a site setting:** read it with `dns_v4_header_layout()` (the page's own `_dns_v4_header` meta → Theme Settings *Transparent header on* contexts (`dns_v4_header_contexts()`) → the site setting); the transparent (overlay) header on an inner page is `dns_v4_header_is_overlay()`; `app.js` makes it solid when the page's first painted block is light and marks the dark block that clears the header with `data-overlay-pad`.
- Pagination: always `dns_v4_pagination()` (helpers.php), never `the_posts_pagination()` or a hand-made `paginate_links()` nav, so every list has the same round-number design (`.pager` in app.css; `assets/js/blog-hub.js` and `assets/js/shop.js` draw the same markup).
- Only use the token colors: `primary`, `accent`, `ink`, `surface`, `white`, `on-accent`, `action` (text only) with opacity modifiers (`text-ink/60`, `border-ink/15`, `bg-ink/5`). Colors are `--c-*` RGB-channel variables generated per palette in `dns_v4_css_variables()` / `dns_v4_mode_tokens()`.
- **Never write `dark:` variants.** `text-ink`, `border-ink`, `bg-white`, `bg-surface` are mode-aware; `bg-ink` is the deep "dark section" in both modes (use `text-white` on it). Buttons on accent use `text-on-accent`.
- Radii: `rounded-card` / `rounded-btn` (driven by the Corner style option), not raw `rounded-xl`. Shadows: `shadow-soft`, `shadow-lift`. Fonts: `font-display` for headings, `font-body` for text. Width: `max-w-container` via `.container-x`.
- Section pattern: `<section class="section bg-…"><div class="container-x …">`, headings via `dns_v4_section_heading( $eyebrow, $title, $text, $align, $dark )`.
- No orphan words and no wasted height: handled globally — base CSS balances headings and interface text (`text-wrap: balance`; article text in `.prose-dns-v4` uses `pretty`), `inc/typography.php` joins every block's last two words with `&nbsp;` in the page HTML (all browsers), and `app.js` releases a joined pair that would overflow a narrow box. Don't add per-template orphan hacks; just give short headings room (e.g. scale card titles with `clamp()`) so no title or paragraph ends with one word alone on its last line; keep sections and panels compact (no tall empty gaps, put side by side what fits side by side). Check phone, tablet and desktop screenshots for both before calling a layout done.
- No orphan words and no wasted height: headings get `text-balance`, paragraphs `text-pretty`, so no title or paragraph ends with one word alone on its last line; keep sections and panels compact (no tall empty gaps, put side by side what fits side by side). Check phone, tablet and desktop screenshots for both before calling a layout done.
- Motion: `.reveal` with a staggered `style="--d:<?php echo (int) $i * 80; ?>ms"`; everything honours `prefers-reduced-motion`.
- State classes are `is-open`, `is-active`, `is-scrolled`, `is-saved`, `is-invalid`; BEM-ish names for components (`drawer__panel`, `drawer--right`, `lang-menu__item`). Classes built dynamically in PHP/JS must be added to `safelist` in `tailwind.config.js`.
- Icons: inline SVG via `dns_v4_the_icon( 'name', 'h-5 w-5' )` / `dns_v4_icon()`; add new icons to `dns_v4_icon_paths()` in `inc/icons.php` (no icon fonts/images).
- Images: `dns_v4_img( $id, $size, $attr )` (lazy + async by default), `alt => ''` when decorative; hero/LCP images eager with `fetchpriority="high"`.
- Mobile-first, accessible: `.skip-link`, `aria-expanded` / `aria-controls` / `aria-label` on toggles, `hidden` attribute for closed panels, `:focus-visible` rings, tap targets ≥ 40px.
- Rebuild after any class change: `npm run build` (or `npm run watch`); commit the compiled `assets/css/app.css`.

## JavaScript

- Vanilla ES (no jQuery, no frameworks, no bundler). Each file is an IIFE with `'use strict'` and a header comment listing what it does.
- `app.js` style: `const`, arrow functions, helpers `$`, `$$`, `on`, `store` / `session` (try/catch-wrapped storage), `track()` (dataLayer), `esc()`, `money()`, `withLang()`; modules separated by `/* ----- … ----- */` banner comments. Smaller feature files (e.g. `faq.js`) use ES5 `var`/`function` — match the style of the file you edit.
- WordPress JS spacing: `fn( a, b )`, `if ( x ) {`.
- Hook behaviour onto `data-*` attributes, not classes (`data-quote`, `data-drawer="quote"`, `data-drawer-open`, `data-drawer-close`, `data-faq-root`, `data-hub`, `data-finance-config`). Components read their config from a data attribute so they're portable.
- Server config/strings come from `window.DnsV4` (`dns_v4_js_config()` in `inc/assets.php`); add new user-facing JS strings to its `i18n` array — never hard-code English in JS.
- Network: `fetch()` to `DnsV4.rest` (theme REST) or `DnsV4.storeApi` (WooCommerce Store API with `storeNonce`).
- Progressive enhancement: pages render and links/pagination work without JS; JS adds interactivity.
- Minimise JavaScript for content (AEO): expanders are native `<details>/<summary>` with all answer text in the HTML; search forms are real GET forms (`?q=`) filtered on the server, and JS only enhances them.
- Heading navigation: H2 anchors are added server-side with `dns_v4_toc_build()`; reuse the `single.php` Sections markup + `assets/js/post-toc.js` (`data-post-side`, `data-toc-link`, `data-post-toc`) rather than writing a new TOC.

## Enqueuing & performance

- Version with `filemtime()` (fallback `DNS_V4_VERSION`); every theme stylesheet and script address (front end, wp-admin, login) is stamped by `dns_v4_stamp_asset_src()` (`inc/assets.php`) as `file.css?v=<file's last-saved time>` (it replaces WordPress's `?ver=`), so any new asset under the theme folder gets it automatically; front-end scripts use `array( 'in_footer' => true, 'strategy' => 'defer' )`; feature scripts depend on `dns-v4` when they use its helpers, and are enqueued only on pages that need them (guard like `dns_v4_is_faq_page()` / `dns_v4_blog_hub_is_active()`).
- Keep WooCommerce jQuery scripts/styles dequeued except classic cart/checkout/account (`dns_v4_needs_wc_scripts()`); Gravity Forms assets are dequeued when rendered natively (`inc/gravity-forms.php`).
- SEO: structured data (JSON-LD) and `rel=prev/next` are server-rendered where relevant; heading anchors are added server-side.

## Content & data

- Reuse existing data first (legacy `dsn_options`, `_dsn_*` meta) as defaults so dealers never re-enter content.
- Sample/starter content is seeded once, guarded by a versioned option flag (`dns_v4_faq_seeded`: each structural change adds a step that upgrades existing sites without touching dealer-written content); rewrite flushes are flag-guarded too (`dns_v4_faq_rewrite`).
- FAQ categories are two levels: product lines (top level) → topics; the top-level `company` slug holds dealer-specific FAQs. Use `dns_v4_faq_lines()`, `dns_v4_faq_topics()`, `dns_v4_faq_line_of()`, `dns_v4_faq_group()`.
- Every optional content type is **off by default on a new install** (`dns_v4_ct_off_by_default` migration in `inc/options.php` saves the old on-values once for sites that already existed).
- **Every content type (custom post type) has an on/off switch** under Theme Settings → Content Types (the page holds the switches and, shown only while the type is on, its name / singular / slug / intro fields via `show_if`; layout and other page settings live on a `Settings` submenu page under the type's admin menu, a group with a `parent` in `dns_v4_options_schema()`): a `<type>_enabled` default in `dns_v4_defaults()`, a "Turn on … (when off, … are hidden; your … are kept)" checkbox on the Content Types page, and a `dns_v4_<type>_enabled()` helper. When off: don't register the post type or its taxonomies, flush rewrites through a flag that includes `off`, make its getters return nothing, and give anything else that uses it a fallback (e.g. Locations → the main address). Nothing is ever deleted. Only internal types are exempt.
- **Popups** (`inc/popups.php`, `dns_v4_popup` CPT, `_dns_v4_popup_*` meta, switch `popups_enabled`): not public; each has start/end (site-time input, compared to a UTC timestamp at render time and again in the browser against the server clock via `data-now`, so page caching can't show an ended popup), pages / device / trigger / how-often rules, and live popups for a page are printed in ONE `[data-popups]` box that plays as a slider (`template-parts/popup/popups.php`, `assets/js/popups.js`). Centered = dialog (focus trap, Escape, focus return); corner = non-modal. A slider auto-advances only when the setting is on and always pauses on hover/focus and stops after use. Classes built from settings (`popups--{position}`, `popup--{style}`) are in the Tailwind `safelist`.
- **FAQ feedback** (`inc/faq-feedback.php`, private `dns_v4_faq_fb` CPT, `_dns_v4_fb_*` meta, switch `faq_feedback`): the single FAQ's "Anonymous feedback" button opens `template-parts/faq/feedback.php` (modal handled in `faq.js`, which is therefore also enqueued on single FAQs while the feature is on); REST `dns-v4/v1/faq-feedback` is bot-protected without a CAPTCHA (honeypot `website`, 3 s minimum via `t`, 5/hour per hashed IP in a transient, length caps); the IP is never stored. Headings such as Sources / Related questions are demoted to H3 by `dns_v4_toc_build( $html, true )` so they stay out of the Sections list. Landing pages of content types that a dealer made a page for get an "Edit Page" toolbar link via `dns_v4_landing_page_id()`.
- **FAQ review (staging) category** (`inc/faq-review.php`, term slug `new-faqs` in `dsn_faq_category`, created once; option `faq_review_days`, default 10, 0 = approval only): FAQs in it are hidden from every public query by a `pre_get_posts` NOT IN tax_query (skipped in admin, on singular views, on the review term page, and for queries that carry `'dns_v4_staged' => true` or ask for the term), the term is excluded in `dns_v4_faq_categories()` and the core/Yoast sitemaps, and the term page and its FAQs are `noindex, nofollow` (wp_robots, Yoast, Rank Math and an `X-Robots-Tag` header; no FAQPage JSON-LD). Ticking the term with intended categories stores those in `_dns_v4_faq_review_target` and keeps only the review term (`set_object_terms`); the clock is `_dns_v4_faq_review_start` (UTC). Approval (`dns_v4_faq_review_approve()`, via the nonce'd `admin_post_dns_v4_faq_approve` button for users who can `edit_post`) or the sweep (hourly event + once-a-minute page-load check, decided from stored dates) moves the FAQ into its target categories and records `_dns_v4_faq_review_done`. Never delete the term or the FAQs; a FAQ without a target never auto-publishes. Optional guest approval (setting `faq_review_link`, default off): one batch secret in option `dns_v4_faq_review_key` (32 chars, `hash_equals`, replaced by the nonce'd `admin_post_dns_v4_faq_review_newkey`); `dns_v4_faq_review_guest()` is true only on a review request with `?k=` matching, which shows Approve forms posting `k` to `admin_post[_nopriv]_dns_v4_faq_guest_approve` (POST only, 10 wrong keys/hour per hashed IP, no login or nonce, works only on staged FAQs, records `how` = `link`); pages opened with the key send `nocache_headers`, `DONOTCACHEPAGE` and `Referrer-Policy: no-referrer`, and links to staged FAQs carry the key (`post_type_link`). The settings screen shows it with the display-only `reviewlink` field type (`dns_v4_faq_review_link_box()`, `[data-copy]` in admin.js). Logged-in approval is unchanged.
- Admin lists are repeaters (`dns_v4_admin_repeater_row()` + `[data-repeater]` in `admin.js`) with a max row count and labelled fields.
- Time-limited content (Promotions, `inc/promotions.php`): store the site-time input (`_dns_v4_promo_start` / `_end`, `Y-m-d\TH:i`) **and** a UTC timestamp (`*_ts`) for queries; decide visibility from the timestamp at render time (never only from cron), then draft ended items with a scheduled single event + hourly sweep + a once-a-minute page-load check. Front-end timers repeat the server's state and hide what ends while the page is open.
- Notification bars made by other features go through `dsn_options['notification_bars']` with the module's own sanitizer (`dsn_sanitize_single_notification_row()`), are mapped back to their owner (`dns_v4_promotion_bars` option), and are filtered at display time with the `dns_v4_active_notification_bars` filter. Only the text/link/dates follow the owner; leave the dealer's styling alone.
- Editor is classic (`inc/classic-editor.php`); long text fields are `wp_editor` WYSIWYG, saved via `wp_kses_post`.

## Copy & messaging (all dealer sites)

Visitor-facing copy (defaults, sample content, button labels, alt text) follows these rules on every dealer site:

- **Never** write "wet test", "test soak", "private soak/suite", "try before you buy" or "soak before you buy". Dealers dislike these words, and don't want to drive more test soaks (each one means moving, draining, refilling and heating a tub overnight).
- **Never** claim "every model is on display / on the showroom floor". Few showrooms hold every model.
- **Never** use price-pressure wording: "Get today's best price", "Get today's price", "Get the best price", "price changes every day, buy today". Prices do change, but saying so is the opposite of no pressure. Use the quote button label (**Explore My Options**) and "Explore My Options"-style invitations.
- **Never** promise a reply time ("1-hr reply", "within one business hour"). Leads arrive at 3 a.m. too, and a broken promise upsets the dealer's customer.
- Only offer products the dealer actually sells (interest dropdowns, financing tabs, finder). Never assume swim spas, saunas or cold plunges.
- Forms (native Gravity Forms renderer): a Name field with only first and last name shows as ONE **Full name** box (split again on submit); an optional phone field is labelled **Phone (optional)** next to the word Phone; choices (radio / tick boxes) are equal-size flat button tiles in even columns (soft tint, bold left-aligned text), the real input kept invisible but focusable, picked = opaque brand fill + white text (opaque so it works on the dark hero panel); in dark mode text fields are filled white; the hero form is about planning a dream backyard (not only a hot tub) and the hero panel floats up to the middle of the hero while it is open (`.hero-cine.is-engaged`).
- Forms: the theme has no lead forms of its own; the dealer picks a shortcode (Gravity Forms or any plugin) per place via `dns_v4_form()` (`inc/forms.php`; places slideout / popup / page; Theme Settings → Forms & Pop-ups). Sample forms and advice: full name and email required and marked (*); phone optional. Never pre-select a choice (e.g. timeline) for the visitor.
- An urgency block (limited-time offer) shows only while it has a running countdown.
- Main quote / lead button label: **"Explore My Options"** (not "Get My Price"). Show it in the header and the floating corner button. Don't repeat it in the hero: the hero's one action is the finder, **"Find My Perfect Hot Tub, Fast"**.
- Lead with these messages instead:
  - **Buy local:** support a local, family-owned business instead of big-box stores (Costco, Wayfair, Home Depot).
  - **Financing:** "we'll help with financing", flexible payment plans.
  - **Wellness as an investment:** in your health, backyard, home life and family's happiness ("the most important investment you can make").
- Keep the tone friendly and inviting ("come visit us"). Only call a dealer "family-owned" when the dealer confirms it; "locally owned" is the safe default.

## Workflow

- Work on a personal branch (e.g. `ds_puneet`), PR into `main`.
- Build zip (`dsn-theme-v4.zip`) and `node_modules/` are git-ignored.
- Check new user-visible text is translatable, escaped, works in light **and** dark mode, works with WPML off, and works without JS.
