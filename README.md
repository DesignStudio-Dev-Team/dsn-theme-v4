# DesignStudio v4

A premium WordPress + WooCommerce theme for hot tub, swim spa and sauna dealers. It's built to turn visits into leads and sales. The front end is Tailwind CSS plus one vanilla-JS file, and none of the theme code uses jQuery.

## Using your existing data

The theme reads the site's existing `dsn_options`: logo, phone, address, hero video and image, hero tiles, promotion bars and their dates, showrooms, social links and Gravity Forms shortcodes. Nothing needs to be entered again. Anything you save in **DesignStudio v4 Options** replaces the old value.

Existing page templates keep their file names and `_dsn_*` fields:

- Interest pages: `split-media-form.php`
- Two Columns
- E-Store: `shop.php`
- Blog Template
- Wishlist

Pages that use these templates render without being reassigned, and editors still get their meta boxes.

## Layout & design options (DesignStudio v4 Options)

| Area | Choices |
|---|---|
| Header | Classic · Boutique (centered logo) · Cinematic (transparent over hero) |
| Homepage hero | Split + lead form · Cinematic video · Showcase slider · Editorial mosaic |
| Homepage sections | 12 sections. Drag them to reorder and toggle each one on or off |
| Product cards | Elevated · Minimal · Outline |
| Shop / category | Sidebar filters · Top filter bar |
| Product page | Sticky details · Stacked gallery |
| Footer | Mega · Conversion (form band) · Minimal |
| Blog | Magazine · Grid · List |
| Color mode | Light · Dark · Auto (follows each visitor's device), plus an optional sun/moon switch for visitors |
| Palette | Brand (your colors) · Midnight Luxe · Coastal · Evergreen · Custom. Each palette gets a matching dark version automatically |
| Typography | Luxe · Modern · Classic · Brand |
| Corners | Soft · Round/pill · Sharp |
| Navigation | Smart (built from product categories) · WordPress menu |

## Homepage content

The homepage's text, images, section order, trust bar, why-us items, offer banner, testimonials and final call to action are edited on the homepage itself: open the page set under **Settings → Reading → Homepage** (e.g. *Pages → Home*) and use the **Homepage content** box below the editor. Values are stored as `_dns_v4_home` meta on that page (`inc/admin/home-meta.php`). Fields not saved there yet fall back to the defaults. Layout and design choices (hero layout, header, colors, fonts) stay in **DesignStudio v4 Options → Settings**.

## FAQs

**FAQs** in the admin menu is a custom post type (`dsn_faq`) with **FAQ Categories**. Each FAQ has the *question* (title), a **Short answer** (box above the editor) and a **long answer** (the main editor).

- **Front end:** `/faqs/` lists every FAQ grouped by category, with live search, a topic sidebar (chips on mobile), expand/collapse, copy-link and `#faq-123` deep links. Each category has its own page (`/faqs/category/<slug>/`) and each FAQ its own page (`/faq/<slug>/`) with related questions.
- **Lead generation:** every FAQ has an "Ask our team" button that opens the quote drawer (source `faq`), and every FAQ page ends with the lead form and phone number.
- **SEO:** each FAQ page outputs `FAQPage` structured data.
- **Shortcode:** `[dns_v4_faqs category="buyer" limit="6" title="Buyer questions"]` embeds FAQs on any page.
- **Starter content:** the 7 categories from the planning sheet and 25 sample FAQs are created once, only when no FAQ exists. Edit or delete them freely.

Code: `inc/faq.php`, `inc/faq-sample-data.php`, `template-parts/faq/*`, `archive-dsn_faq.php`, `taxonomy-dsn_faq_category.php`, `single-dsn_faq.php`, `assets/js/faq.js`.

## Editing contact details and footer addresses

Everything is under **DesignStudio v4 Options → Contact**: phone, email, the **main address** (top bar, footer columns and search results), showroom hours, the footer tagline, social links, and **Showrooms**, a list of up to 8 locations (name, street, city, state, ZIP, phone, optional directions link; add and remove rows with **+ Add showroom** and the × button) shown in the footer's address cards and the home page "Visit" section. With two or more showrooms the footer shows a card for each; with none it uses the main address. Showrooms saved by the previous theme appear here already filled in.

## Admin: repeaters and the Financing tab

Lists in the options screen (promotion messages, showrooms, financing product tabs and scheduled rate events) are real repeaters: **+ Add** a row, **×** to remove it, with a labelled field per column and a maximum per list. The Financing tab is split into sections: Show financing, What visitors read, What can be financed, and Terms and rates. Code: `dns_v4_admin_repeater_row()` and the schema in `inc/admin/options-page.php`, behaviour in `assets/js/admin.js`.

## Single post

Built on the knowledge-base article pattern (`single.php`):

- **Left column:** the author (photo, name, site name, city), three round buttons (**save** for later, **about this article**, **share**) and a sticky **Sections** list made from the post's H2s that highlights the section you are reading. Removing a saved article asks first.
- **Main column:** large title, rule, bold lead (the post's **excerpt**, if one is written), rule, featured image, the article (19px text, widow-free paragraphs), tags and comments.
- **Right column** (wide screens): the "Talk to an expert" card, hot tub finder and the blog widgets; under the article on narrower screens.
- **Phones:** the Sections list becomes a bar pinned under the header with previous/next buttons and a reading-progress line.
- The H2s get anchor IDs on the server, so the links work without JavaScript and can be shared. Posts with fewer than two H2s show no Sections.

Code: `single.php`, `inc/post-toc.php`, `assets/js/post-toc.js`.

## Classic editor (no plugin)

The theme switches WordPress to the **classic editor** for every post type and for the Widgets screen, with no plugin (`inc/classic-editor.php`). The visual editor uses the theme's fonts and colors (`assets/css/editor-style.css` plus the active palette), and opens on the Visual tab. Pages that were built with blocks keep rendering and keep their block styles; pages without blocks no longer load the block stylesheets.

The long-text fields on the **Two Columns** and **Interest in Forms** templates (left/right text, intro and form intro) are visual (WYSIWYG) editors with a media button; the saved HTML is cleaned with WordPress's post filter. Existing plain-text values keep working.

## Blog landing page

The **Blog Landing** page template is an editorial hub: a hero with instant search suggestions, a playlist of the 5 newest articles that rotates by itself (pauses on hover, has previous/next/pause buttons and swipe), a category bar with a "More" menu, sorting, grid/list view, **saved articles** and numbered pagination. Removing a saved article asks for confirmation first.

- **Works without JavaScript:** categories and pagination are real links and the list is server-rendered, with `CollectionPage` structured data, `rel=prev/next` and the first image preloaded. `assets/js/blog-hub.js` adds the interactivity.
- **Fields on the page:** *Intro text* and *Posts per page* (default 12, max 24) in the "Blog Landing" box below the editor.
- **Category pages** (`category.php`) use the same design, scoped to the category: its name and description in the hero, that category's newest articles in the playlist (skipped when there are 5 or fewer), the category highlighted in the filter row, and "All" going back to the blog page. Switching category, searching and sorting work in place; Reset returns to the category.
- **Code:** `page-templates/blog-landing.php`, `category.php`, `template-parts/blog/hub.php` (shared markup), `template-parts/blog/hub-card.php`, `inc/blog-hub.php` (data, SEO, REST: `dns-v4/v1/blog` and `dns-v4/v1/blog/suggest`), `assets/js/blog-hub.js`. The layout is Tailwind utilities from the theme's design tokens; there is no separate stylesheet.

## Lead generation

- **Promotion bar.** The top bar can rotate through promotion messages (each with an optional link), followed by your address and hours, one at a time, pausing on hover. Set it up under **DesignStudio v4 Options → Layouts → Promotion bar** (on/off, seconds per message, up to 6 messages). It reads the previous theme's saved promotion messages until you save your own. Desktop only, like the top bar.
- **Quote drawer.** Any "Get My Price" button opens it. It fills in the product and interest automatically.
- **Hot Tub Finder quiz.** It's on the homepage at `#finder`, and there's also a *Hot Tub Finder* page template. It matches answers to collections and price levels and collects the lead before showing results.
- **Exit-intent offer.** On desktop it opens when the cursor leaves the window. On mobile it opens after about 40 seconds when the visitor scrolls back up. Each visitor sees it at most once per 7 days, and not at all after they become a lead.
- **Sticky mobile bar.** Gives Call, Get My Price and Visit buttons. Desktop gets a floating quote button instead.
- **Products without a price** (hot tubs) become quote pages. They offer price requests, wet-test booking, a financing estimate and a comparison of similar models.
- **Lead scoring data.** Every lead records its timeline, ZIP code, source form, page, UTM/gclid/fbclid values and referrer.
- **Leads inbox** (admin menu → Leads). Includes statuses (New → Won/Lost), CSV export, a dashboard widget, email alerts and an optional CRM webhook.
- **Analytics.** Pushes `dataLayer` events: `generate_lead`, `dns_v4_quote_open`, `dns_v4_quiz_*`, `add_to_cart`, `dns_v4_call_click` and `add_to_wishlist`.
- **Financing.** Includes a calculator and "as low as $X/mo" on priced items over $1,000.
- **Countdown.** Runs to the end date of your active promotion bar.
- **Gravity Forms.** Set any form to Gravity Forms in DesignStudio v4 Options. A form shortcode set on an Interest page always takes priority.

## Store

- Add-to-cart, the slide-out cart and live search all use the WooCommerce Store API with `fetch()`.
- The cart shows a free-shipping progress bar.
- Saved items (hearts) appear on the Wishlist page.
- WooCommerce's jQuery scripts are removed from every page except the classic cart, checkout and account pages, which WooCommerce itself needs them for.

## Financing calculator

Settings are in **DesignStudio v4 Options → Financing**.

- **Product tabs:** "What would you like to finance?" Each tab (Hot Tub, Swim Spa, Sauna, Cold Plunge, or anything else) sets its own *Amount financed* range, starting value and step.
- **Term slider:** runs across the terms you list. The default is 12–72 months.
- **Default APR, plus scheduled rate events:** for example, 0% APR from Mar 1 to Mar 30. An event can be limited to terms up to N months. Rates switch automatically on the visitor's date, so cached pages stay correct.
- **Wellness-led copy and benefit bullets:** the dealer can edit all of it.
- **"See my payment options" button:** opens the quote form with the estimate attached, e.g. *Swim Spa financing: $40,000 over 72 months (est. $701/mo)*.
- **Shortcode:** use `[dns_v4_financing]` on any page, post or page builder. `title`, `text` and `eyebrow` attributes override the copy.

The module lives in `inc/financing.php` + `template-parts/home/financing.php`, plus the "Financing calculator" section of `assets/js/app.js`. It reads its whole config from a `data-finance-config` attribute, so it can be ported to other themes as a self-contained block.

## Gravity Forms without jQuery

Gravity Forms' own front end runs on jQuery: page navigation, conditional logic, AJAX submission and its inline `onclick` handlers. When **Lead Generation → Render Gravity Forms without jQuery** is on (the default), DesignStudio v4 takes over:

- **Rendering:** DesignStudio v4 draws `[gravityform]` shortcodes and Gravity Forms blocks itself. The markup and JS are vanilla, see `inc/gravity-forms.php` and the "Gravity Forms, rendered natively" section of `assets/js/app.js`.
- **Submission:** forms go through `GFAPI::submit_form()`. Gravity Forms still does the validation, entries, notifications, add-on feeds and confirmations, exactly as configured.
- **Behaviour that matches Gravity Forms:**
  - Multi-page forms, including the progress bar.
  - Conditional logic, with GF's rules: matching ignores case, a hidden field counts as empty, and hidden sections and pages hide their fields.
  - Choice-to-input mapping by key.
  - Dynamic population and merge-tag defaults such as `{date_mdy}`.
  - Admin-only fields stay off the page.
  - Column layouts.
- **Assets:** Gravity Forms' scripts and theme CSS are kept off the page.
- **Leads inbox:** each submission is also copied into the Leads inbox, without a second email.
- **Automatic fallback:** forms that use features the renderer doesn't support get Gravity Forms' own output, and jQuery loads on those pages only. Those features are file upload, CAPTCHA, pricing and calculations, "Other" choices on radio buttons, save & continue, login-required, scheduled and entry-limited forms.

## Light / dark mode

Colors are CSS variables, generated per palette in `dns_v4_mode_tokens()` (`inc/options.php`). In Tailwind, `text-ink`, `border-ink`, `bg-white` and `bg-surface` read mode-aware variables, so templates never need `dark:` variants. `bg-ink` stays a deep "dark section" color in both modes.

An inline script in `<head>` applies the right mode before first paint, so pages never flash the wrong mode. The mode comes from, in order:

1. the visitor's saved choice, if the switch is enabled;
2. otherwise the site default;
3. and if the default is Auto, the device setting.

Product photos keep a soft light background in dark mode, since they're shot on white. The logo switches to the "Logo for dark backgrounds" if one is set, or is shown in white otherwise.

## Languages (WPML)

WPML decides which languages the site has. The theme follows it:

- **Front end:** each page uses the language of the page (WPML), and the theme loads its translations for that language's locale.
- **wp-admin:** each user sees the theme in the language set in their own profile. Languages the theme hasn't been translated into yet fall back to English.
- **Included translations:** `languages/nl_NL` and `languages/fr_FR`. Other regional variants (`nl_BE`, `fr_BE`, `fr_CA`…) use these automatically. To override a variant, add a dedicated `nl_BE.po`/`.mo`.
- **DesignStudio v4 Options text:** enter it in the site's default language. Translate it in **WPML → String Translation** (domain `admin_texts_dns_v4_options`). Sample text you haven't changed is translated by the theme files automatically. Strings register with WPML the first time DesignStudio v4 Options is saved. The fields are listed in `wpml-config.xml`, along with page/product custom fields (translate or copy) and the Leads post type (never translated).
- **Categories and pages:** the theme refers to them by their default-language slug (e.g. `hot-spring-spas`, `contact`). On other languages it uses their translations, via `dns_v4_term()`, `dns_v4_page()` and `dns_v4_tr_id()` in `inc/i18n.php`.
- **Leads:** interest and timeline are stored in the default language, and the visitor's language is recorded. Each recipient gets alert emails in their profile language.
- **Language switcher:** in the top bar and the mobile menu (`template-parts/header/language-switcher.php`). It's hidden when only one language is active.

After changing theme strings, regenerate `languages/dns-theme-v4.pot` (e.g. `wp i18n make-pot . languages/dns-theme-v4.pot --domain=dns-theme-v4`). Then update the `.po` files (Poedit or `msgmerge`) and recompile the `.mo` files.

## Development

```bash
npm install
npm run build   # or: npm run watch
```

Source: `assets/src/app.css` → `assets/css/app.css`. Behaviour: `assets/js/app.js` (no build step).
