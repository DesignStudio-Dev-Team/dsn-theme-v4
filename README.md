# DesignStudio v4

A premium WordPress + WooCommerce theme for hot tub, swim spa and sauna dealers. It's built to turn visits into leads and sales. The front end is Tailwind CSS plus one vanilla-JS file, and none of the theme code uses jQuery.

## Using your existing data

The theme reads the site's existing `dsn_options`: logo, phone, address, hero video and image, hero tiles, promotion bars and their dates, showrooms, social links and Gravity Forms shortcodes. Nothing needs to be entered again. Anything you save in **Appearance → DesignStudio v4 Options** replaces the old value.

Existing page templates keep their file names and `_dsn_*` fields:

- Interest pages: `split-media-form.php`
- Two Columns
- E-Store: `shop.php`
- Blog Template
- Wishlist

Pages that use these templates render without being reassigned, and editors still get their meta boxes.

## Layout & design options (Appearance → DesignStudio v4 Options)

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

## Lead generation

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
