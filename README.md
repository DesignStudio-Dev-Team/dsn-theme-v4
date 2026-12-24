# DesignStudio v4

A premium WordPress + WooCommerce theme for hot tub, swim spa and sauna dealers. It's built to turn visits into leads and sales. The front end is Tailwind CSS plus one vanilla-JS file, and none of the theme code uses jQuery.

## Using your existing data

The theme reads the site's existing `dsn_options`: logo, phone, address, hero video and image, hero tiles, promotion bars and their dates, showrooms, social links and Gravity Forms shortcodes. Nothing needs to be entered again. Anything you save in **Theme Settings** replaces the old value.

Existing pages keep their `_dsn_*` fields: E-Store (`shop.php`), Blog Template and Wishlist keep their templates; Interest and Two Columns pages are now the default page with the same content (see **Page templates** below).

## Page templates

Only a few templates, so it's clear which one to pick:

- **Default template** — every normal page. The **Page layout & extras** box under the editor:
  - **Layout** (pick one; only its fields show, and only it is used on the page):
    - **Standard page** — the title band and your text.
    - **Lead page** — your text, a photo or video (with an optional brand logo) and three trust points on the left, a sticky form on the right (the page's own form shortcode, or the default page form from Theme Settings → Forms & Pop-ups). This was the *Interest / Lead Page* template.
    - **Two columns** — your text, then a heading, text and image per column side by side, and a call-to-action band. This was the *Two Columns* template.
  - **Title:** hide the title band, or align it.
  - **Extras:** *Add the Hot Tub Finder quiz under the page*, and **Campaign mode** for ads and emails (logo and phone only in the header, no menu, a short footer, no exit pop-up or floating button). These were the *Hot Tub Finder* and *Campaign Landing* templates.
- **Only what applies shows.** Each template has its own box under the editor, and changing the **Template** dropdown swaps the box straight away, no save needed. Inside the box, fields appear only when they apply: the Lead page fields only with Layout *Lead page* (the video field only when the media type is Video), the column fields only with *Two columns*, the title alignment only while the title is shown. Content in a layout you're not using is kept, so switching back brings it back.
- **Custom HTML (code)** — a page built from code (e.g. a page made with an AI coding tool). Paste the HTML, with its own `<style>` and `<script>`, into the **Custom HTML (code)** box; it runs exactly as written, full width. **Around the code:** the site header and footer, or *Nothing* — a blank page with only your code (paste a whole HTML document, or just the body). Only administrators (users allowed to post scripts) can save code that runs scripts; for anyone else scripts are removed on save. A blank page has no theme, so add your own analytics tag if you need it. With no code, the page text shows full width (what *Full Width* did — same template file, so those pages keep working).
- **About Us** — a ready-made company page (see *About Us page* below).
- **FAQs**, **Blog Landing**, **Store Landing (E-Store)**, **Share Your Story** and **Saved Items (Wishlist)** — the special pages, unchanged. FAQs, Share Your Story, Blog Landing, Saved Items and About Us are needed once per site: when a page (in that language) already uses one, it disappears from the Template dropdown on other pages; it comes back if that page is deleted.
- **Removed:** *Two Columns*, *Interest / Lead Page*, *Campaign Landing*, *Contact & Showrooms* and *Hot Tub Finder*. Pages that used them were moved to the default template once, with their content and the matching options turned on (Interest, Campaign Landing and Contact pages get the lead form layout; Campaign Landing pages Campaign mode, with their image, form, subtitle and bullets moved into the lead form fields; Hot Tub Finder pages the quiz). The homepage keeps its own design whatever template it had. For a contact page, use the default template with the lead form layout; your showrooms are on the Locations pages.

Code: `page.php`, `inc/page-layouts.php`, `template-parts/content/page-form.php`, `template-parts/content/page-columns.php`, `page-templates/full-width.php`, the field groups in `inc/meta-boxes.php`.

## Settings (Theme Settings)

Settings are grouped by what they change. Each group is its own page under **Theme Settings** in the admin menu, so you open only what you need:

| Page | What's on it |
|---|---|
| **General** | Phone, a private email (never shown on the website), main address, directions link, showroom hours and social links |
| **Design** | Color mode (light, dark or automatic) and the optional sun/moon switch, color palette (Brand, Midnight Luxe, Coastal, Evergreen or Custom, each with a matching dark version), fonts and corner style |
| **Header & Footer** | The logo (and a logo for dark backgrounds), a **logo size slider for computers and a separate one for phones**, each with a live preview at the real size, header layout (Classic, Boutique, Cinematic), main navigation (smart or WordPress menu), sticky header, the top bar (with social icons and the rotating promotion messages) and the footer layout and tagline |
| **Shop** | Product card style, shop and category layout, product page layout, cart drawer, free-shipping bar, products per page and "sold by quote" |
| **Financing Calculator** | The payment calculator, its text, product tabs, terms and scheduled rates |
| **Content Types** | The on/off switch for FAQs, Portfolio, Video Library, Locations and Promotions. A type that is on shows its **name, web address and intro text** right under its switch; how its page looks (cards per row, sale products and so on) is on a **Settings** page under that type's admin menu; the blog settings are under **Posts → Blog settings** (the same settings also appear on the Blog landing page's edit screen) |
| **Forms & Pop-ups** | Which form each place uses (see *Forms* below), the quote button label, the sticky mobile bar, the floating quote button and the exit-intent offer |
| **Notification Bars** | The bars along the top of every page (switch them on or off here) |

- **Only what applies shows.** A setting that depends on another stays hidden until you turn that other one on: the custom colors only with the Custom palette, the promotion bar settings only with the top bar on, the exit offer text only with the exit offer on, each content type's name, address and intro only when the type is on, the financing text only with financing on, and so on. Hidden settings keep their values.
- **Each page saves by itself.** Saving the Header & Footer page never changes the settings on another page, and you get a "Settings saved" message each time.
- **Old links keep working.** Bookmarks to the old tabs (for example `…page=dns-v4-options&tab=content`) open the matching page.
- **One switch for notification bars.** "Show notification bars" used to be here as well as on the Notification Bars page; there is now one switch, on the Notification Bars page. Sites that had it off keep their bars off.
- **Homepage settings are on the homepage.** The hero layout, the **hero form** (a form shortcode with its own title and intro. On the Cinematic hero it opens inside the frosted panel when a visitor clicks the hero button, in place of the quiz; on the Split hero it slides in beside the hero. Blank = the page form from Forms & Pop-ups, and the Cinematic hero keeps the quiz), the Hot Tub Finder text, hero text, trust bar, why-us, offer, testimonials and final call to action are all edited on the homepage itself (Pages → your homepage), together with the section order.

Choices you can make:

| Area | Choices |
|---|---|
| Header | Classic · Boutique (centered logo) · Cinematic (transparent over hero) |
| Homepage hero | Split + form · Cinematic video · Showcase slider · Editorial mosaic |
| Homepage sections | 12 sections. Drag them to reorder and toggle each one on or off |
| Product cards | Elevated · Minimal · Outline |
| Shop / category | Sidebar filters · Top filter bar |
| Product page | Sticky details · Stacked gallery |
| Footer | Mega · Conversion (form band) · Minimal |
| Blog | Magazine · Grid · List |
| FAQ landing page | Concierge · Explorer |
| Palette | Brand (your colors) · Midnight Luxe · Coastal · Evergreen · Custom |
| Typography | Luxe · Modern · Classic · Brand |
| Corners | Soft · Round/pill · Sharp |
| Navigation | Smart (built from product categories) · WordPress menu (with logos, sliders, videos and buttons — see *Menus*) |

Code: `inc/admin/options-page.php` (the groups are `dns_v4_options_schema()`; a field with `'show_if' => array( setting => value )` shows only then).

**Links are always in your link (action) colour.** Every text link (in your posts and pages, breadcrumbs, phone links, "See all" links, the top bar and the footer) uses the action colour from your palette. On dark sections and the footer it automatically switches to a lighter shade of that colour so it stays easy to read. Buttons, menus, logos and card titles keep their own styles. Code: the link rules in `assets/src/app.css`, the `action-*` colours in `dns_v4_mode_tokens()` (`inc/options.php`).

**Accessible by design (ADA / WCAG 2.2 AA).** Every page type passes an automated accessibility check on phones, tablets and desktops, in light and dark mode, and the theme keeps it that way as you change settings:

- **Readable text and buttons with any palette:** grey and white text never get fainter than your colours allow, and button colours adjust slightly so their text stays readable.
- **Buttons and links come alive:** buttons lift and squish, a soft glare sweeps across them, arrows nudge forward, menu items draw an underline and links fade theirs in. It is all CSS and switches off for visitors who ask their device for less motion.
- **Keyboard and screen reader friendly:** menus, the mega menu, the quote form, search and the mobile menu all work with the keyboard (Tab, arrow keys, Escape), and focus always goes back where it came from. The Hot Tub Finder announces each step.
- **Motion you can stop:** background videos have a pause button and stay still for visitors who turned on "reduce motion"; sliders stop once a visitor uses their arrows.
- **Images in your posts:** a linked image without a description gets one automatically from its Media Library details.
- **Menus that fit:** when your menu is long, the header first tightens its spacing and only then switches to the ☰ menu.

Code: `inc/accessibility.php`, the colour tokens in `inc/options.php` and `tailwind.config.js`.

**Links stay ADA-compliant (WCAG 2.1 AA), whatever colours you pick:**

- **Always readable:** link colours are worked out from your palette to reach at least 4.5:1 contrast on every background they appear on, in light and dark mode. If a palette makes that impossible, links fall back to black or white rather than become hard to read.
- **Not by colour alone:** links inside sentences are always underlined, so people who can't tell colours apart still see them.
- **Warning in the admin:** if your colours would still leave some links below the AA contrast, Theme Settings shows a red notice saying which ones and how to fix it.
- **Visible keyboard focus:** the focus outline turns white on dark sections.
- **For developers:** `tools/link-audit.js` checks every link on a page (paste it into the browser console); run it before each release. Code: `inc/accessibility.php`.

**No orphan words, anywhere.** No heading, paragraph, list item, label or button ends with one word alone on its last line, on any page or screen size and in every browser. This includes your own blog posts, pages and FAQs, with nothing to set. Headings balance their lines; the last two words of each text block stay together, unless the box is too narrow for them, in which case they wrap normally rather than spill out. Code: `inc/typography.php`, the base styles in `assets/src/app.css` and the "No orphan words" module in `assets/js/app.js`.

## Header on every page

The header (Classic, Boutique or the see-through **Cinematic**) is no longer only a site-wide choice.

- **Per page:** every page, post and content type has a **Header** box beside the editor (*Site setting*, Classic, Boutique or Cinematic). Pick Cinematic on any page to make its header transparent.
- **Per kind of page:** Theme Settings → Header & Footer → **Transparent header on** lists Pages, the blog page, blog posts, the shop and product pages, and each content type's list page and single pages. Tick the ones that start with a banner and they all get the transparent header. A page's own Header box still wins.
- **It looks after itself:** the header is see-through over a dark picture, video or coloured banner at the top of the page, and the page's content starts below it. If the top of the page is light, the header is solid from the start, so the logo and menu never vanish. It turns solid when the visitor scrolls, as on the homepage.
- On the homepage nothing changes: Cinematic still needs the Cinematic or Split hero.
- **Dark fade behind the transparent header:** a black shade that is darkest at the top of the header and fades out at the bottom, so the white logo and menu stay readable over any picture or video. Choose None, Soft, Medium or Strong for the whole site in Theme Settings → Header & Footer → **Dark fade behind the transparent header** (None by default), or for one page in its **Header** box (*Site setting* follows the site). It shows only while the header is see-through and disappears when the header turns solid.

Code: `dns_v4_header_layout()` / `dns_v4_header_is_overlay()` in `inc/helpers.php`, the Header box in `inc/meta-boxes.php`, the *Transparent header on* tick list in `inc/admin/options-page.php`, the "see-through header" check in `assets/js/app.js`, `template-parts/header/header-overlay.php`.

## Top banners (the title band on inner pages)

Every inner page starts with a title band. You can give them all the same look, or one page its own.

- **Site-wide:** Theme Settings → Design → **Top banners** → *Look of the title banner*: **Classic** (each page's own look), **Deep dark**, **Light**, **Brand gradient**, **Warm gradient** (dark with a glow of your accent colour), **Aurora** (soft colours drifting slowly), **Water** (a blue water surface: moving the mouse, or tapping, sends ripples across it, and a faint drop falls now and then; it stands still for visitors who ask for reduced motion), **Custom gradient** (pick two colours and a direction) or **Custom picture** (your own photo, darkened Light, Medium or Strong so the title stays readable; without a picture it shows the deep dark look).
- **Ripples on every look:** soft rings spread from the mouse (or a tap) over whichever look is on, including Classic, gradients and pictures, and fade away. Turn them off with the *Ripples follow the mouse on top banners* tick (Water always has them). They stay still for visitors who ask for reduced motion.
- **Height:** *Compact* (as tall as the text), *Medium*, *Tall* or *Extra tall*, with the text centred.
- **One page or item:** every page, post and content-type item (promotions, FAQs, locations, careers, videos …) has a **Top banner** box beside the editor with its own look, height, ripples on or off, gradient colours and picture. *Site setting* follows the site-wide choice. A content type's list page follows the page made for it, when there is one.
- It covers pages, the shop and E-Store, FAQs, Promotions, Portfolio, Videos, Locations, Careers and About Us. Text colours turn around by themselves so they stay readable on every look (a bright custom gradient gets dark text). Moving looks stand still for visitors who ask for reduced motion.
- The E-Store page header is a tighter two-column band (title on the left, intro on the right), and the shop's category header is shorter too.

Code: `inc/banner.php` (looks, settings, the Top banner box), the "Top banners" block in `assets/src/app.css`, `assets/js/banner.js` (the ripples, loaded only where a banner has them).

## Homepage content

The homepage's text, images, section order, trust bar, why-us items, offer banner, testimonials and final call to action are edited on the homepage itself: open the page set under **Settings → Reading → Homepage** (e.g. *Pages → Home*) and use the **Homepage content** box below the editor. Values are stored as `_dns_v4_home` meta on that page (`inc/admin/home-meta.php`). Fields not saved there yet fall back to the defaults. Layout and design choices (hero layout, header, colors, fonts) stay in **Theme Settings → Settings**.

**Hero buttons** (Homepage content): the hero has one button, **Find My Perfect Hot Tub, Fast**, which jumps to the hot tub finder. You can change its text and link. An extra quote button is optional: leave **Extra quote button** empty (the default), because **Explore My Options** is already in the header and the floating corner button.

**Default wording:** new sites start with copy that talks about shopping local (a locally owned business, not a big-box store), help with financing, and a hot tub as an investment in your health and your family’s happiness. Change any of it to suit your store.

**Limited-time offer banner** (Homepage content → Limited-time offer):

- **Text:** headline, text, countdown end date and image.
- **Main button:** its text and link. Leave the link blank (or `#quote`) to open the quote form. The same works anywhere: give any button or link (menu item, page, Elementor, editor) the address `#quote` or `#explore-my-options` and it opens the Explore My Options form; a link such as `/contact/#quote` opens it when that page loads.
- **Second button:** its text and link. Leave the link blank to use your Floor Models category; leave the text blank to hide the button.

**Split + form hero:**

- **Video and image as produced:** there is no darkening layer over the video or image. Only a slim fade at the top keeps the transparent header's white menu readable.
- **Text panel:** the text (headline, subtitle, buttons, trust points) sits in its own dark glass panel, so the rest of the footage stays uncovered.
- **Form slide-in:** the price form is hidden at first, so the hero doesn't show a quote button and a form at the same time. On desktop it slides in from the right after 10 seconds while the hero is on screen.
  - It comes back on every page load: nothing is stored in the browser.
  - The close button hides it until the next page load. It also stays away on a page where the visitor already opened the quote form.
  - On phones it doesn't appear; the **Explore My Options** button opens the quote form.
  - Without JavaScript the form is shown from the start.

Code: `template-parts/hero/hero-split.php`, the "Hero form" module in `assets/js/app.js`.

**Cinematic video hero** (the same design as the Lakeland Pools site):

- **Full-screen video or image**, at most 800px tall and sized so the whole text panel fits on the first screen (promotion bars included). Only a soft shade at the top and bottom keeps the menu and text readable; the footage isn't darkened.
- **Frosted text panel** near the bottom: headline and subtitle on the left, **one button** on the right, "Find My Perfect Hot Tub, Fast" (the Second button's text, if you've set one). The quote button stays in the header and the floating corner button. On desktop the panel hangs just below the video, over empty space, so it never covers the next section. On phones it sits inside the video, clear of the bottom action bar.
- **Finder in the panel:** the button opens the Hot Tub Finder right inside the panel, one question at a time, ending with a compact name/email/phone row and the matching models as small tiles. The × closes it again. Without JavaScript (or when the Second button links somewhere else) the button simply goes to that link or the finder section.
- Leads from it are marked *hero-finder*.

Code: `template-parts/hero/hero-cinematic.php`, `template-parts/home/quiz.php` (`inline` mode), the "Cinematic hero finder" module in `assets/js/app.js`, `.hero-cine*` / `.quiz--glass` in `assets/src/app.css`.

**Cinematic video hero** (the same design as the Lakeland Pools site):

- **Full-screen video or image**, at most 800px tall and sized so the whole text panel fits on the first screen (promotion bars included). Only a soft shade at the top and bottom keeps the menu and text readable; the footage isn't darkened.
- **Frosted text panel** near the bottom: headline and subtitle on the left, **one button** on the right, "Find My Perfect Hot Tub, Fast" (the Second button's text, if you've set one). The quote button stays in the header and the floating corner button. On desktop the panel hangs just below the video, over empty space, so it never covers the next section. On phones it sits inside the video, clear of the bottom action bar.
- **Finder in the panel:** the button opens the Hot Tub Finder right inside the panel, one question at a time, ending with a compact name/email/phone row and the matching models as small tiles. The × closes it again. Without JavaScript (or when the Second button links somewhere else) the button simply goes to that link or the finder section.

Code: `template-parts/hero/hero-cinematic.php`, `template-parts/home/quiz.php` (`inline` mode), the "Cinematic hero finder" module in `assets/js/app.js`, `.hero-cine*` / `.quiz--glass` in `assets/src/app.css`.

## Menus

Set **Theme Settings → Header & Footer → Main navigation** to *WordPress menu*, then build the menu under **Appearance → Menus** and assign it to **Primary**. The layout of each top item is picked automatically:

- **No children:** a plain link.
- **One level of children:** a small dropdown.
- **Two or more levels:** a mega menu. Each child becomes a column, and its children are the links in that column. Links can go one level deeper; those show indented under their parent link.
  - **Width:** the panel is only as wide as its columns need and is centered in the window, so every menu (Hot Tubs, Cold Plunge…) sits in the same place. A 2-column menu is narrow; 5 or 6 columns spread out. Any number of columns works: when they don't fit the window, they wrap onto a second row.
  - **Colours:** column titles are in the main text colour (black in light mode), and the links under them in the action colour. A small arrow slides in right after a link's text on hover.

**Options on each menu item.** Open any item in Appearance → Menus to set these. All are optional and work together:

- **Icon:** shown before the link in the footer and top bar menus (Phone, Warranty, Water Care, Financing / Deals, Reviews…).
- **Price signs:** up to five $ signs after the title, e.g. to show how expensive a collection is. *Grey at the end* fades the last few: 5 signs with 2 grey shows $$$$$ with the last two grey. The other signs use the link's own colour. They show in every menu (header, dropdowns, mega menu, mobile menu, footer). On a WooCommerce shop the sign is the shop's currency (e.g. €). Screen readers hear "Price level 3 of 5".
- **Media:** shown in mega menu columns.
  - *Brand logo:* one image. A logo also shows next to the item in dropdowns, the top bar and the mobile menu.
  - *Slider:* 2 or more images that fade from one to the next.
  - *Video:* plays muted on a loop, only while the menu is open.
- **Full width image:** the media fills the column instead of the compact size.
- **Add a light background behind the image:** a soft frame, good for logos on white.
- **Hide navigation title:** only works when the item has an image, a video or price signs. Only the image or the signs show (e.g. just $$$$$), and screen readers still announce the title.
- **Badge:** a small label after the title (or on the image corner when the item has an image), e.g. *Early 2027* or *New*. Use it to announce a coming product (a link with no page behind it yet) without writing content first.
- **Subtle link:** a smaller, lighter link for a secondary choice, e.g. *Used hot tubs* under Buyer resources.
- **Display as a button:** the link becomes a button, in any menu.
- **Style as a column title:** for links inside a mega menu column. The link shows like the column's heading. Drag it below other links to start a second group in the same column.
- **Divider line above this item:** a light grey line above the link, to separate groups of links in a mega menu column or a dropdown.
- **Divider line above this item:** a light grey line above the link, to separate groups of links in a mega menu column or a dropdown.

**Other menu features:**

- **Mobile menu:** a drill-down. Tapping an item with children shows just its children, with a "Back" link to return one level. It follows however deep the menu goes. Without JavaScript every level is listed in turn.
- **Small laptops (1024–1279px):** the header tightens slightly (smaller menu text, gaps, logo and icons), so the logo, the full menu, the icons and the quote button fit on one line. If a long menu still doesn't fit at any desktop width, the header shows the ☰ menu button and the slide-in menu instead of running off the screen.
- **Keyboard:** ↓ opens a menu and moves into it. ↑ / ↓ move between links, ← / → jump between mega menu columns, and Esc closes the menu.
- **Top bar menus:** assign menus to **Top bar — left** (after the phone and address) and **Top bar — right** (replaces the default Financing / Service / Blog links). An item with children opens a small dropdown on hover, keyboard focus or tap.
- **Footer menus:** **Footer — Quick links**, **Footer — Shop**, and **Footer — Legal links**, which replaces the Privacy / Shop links in the bottom bar.
- Links left as `#` are not shown in the top bar and footer. In the main menu they work as headings.
- These options use the same settings as the DSN Showcase theme, so menus built there keep their logos, sliders, videos and buttons.

Code: `inc/menu-items.php` (the options), `inc/navigation.php` (all menus), the "navigation" modules in `assets/js/app.js`.

## FAQs

**FAQs** in the admin menu is a custom post type (`dsn_faq`) with **FAQ Categories**. Each FAQ has the *question* (title), a **Quick answer** (box above the editor) and the **answer** (the main editor).

**Categories have two levels.** The top level is your product lines (Hot Tubs, Swim Spas, Saunas, Cold Plunge…), with topics under each one (Buyer, Installation & Delivery, Care…). One more top-level category, **Company Questions** (slug `company`), holds the questions about your own business: hours, returns, privacy, delivery area and so on. To add a product line, add a top-level category and put topic categories under it.

- **FAQ landing page (`/faqs/`)** comes in two layouts. Pick one in the **FAQ settings** box on the FAQs page itself, or under **FAQs → Settings** (it is one setting, shown in both places) (sites that used the old Cards layout now get Concierge, which has the same product cards):
  - **Concierge:** a chat-style answer finder. The visitor taps a product, then a topic, then a question, and the concierge replies with the quick answer, plus **Read the full answer** and **Ask our team** buttons and "Anything else?" follow-ups. Visitors can also type a question and get the best match, with related questions. Below the chat, **What can we help you with?** shows a card for each product line with its number of questions and topics, linking to that line's FAQ page. Last, the company questions are shown as cards with their quick answers.
  - **Explorer:** a dark hero with **instant answers**. As a visitor types, matching questions appear under the search box with their quick answer; arrow keys and Enter pick one. Below the search are popular questions and the number of answers, products and topics. Next comes a **product explorer** with a tab for each product line, showing its topics and its 5 most-asked questions. Last are the company questions in two columns, with Call, Visit and Ask buttons.
  - In both layouts the search box searches every FAQ and shows the results grouped by product line. Without JavaScript, the search still works, in Explorer every product panel is shown in turn, and in Concierge the chat's first choices are links to each product line's FAQ page.
  - **Comparing:** add `?faq_layout=concierge` or `?faq_layout=explorer` to the address to preview a layout. Previews are kept out of search engines.
- **FAQs page template (edit the texts yourself):** create a page (e.g. *FAQs*), choose the **FAQs** template and save it once. The **FAQ page texts** box then appears under the editor:
  - The **main editor** is the intro text under the heading.
  - Fields for the heading, the products section, the company questions section and the contact band at the bottom (the contact band texts also show on the product line and single FAQ pages).
  - **Layout** lets this page use Concierge or Explorer, or follow the site setting.
  - **The top: search, popular questions, numbers** — choose the **popular questions** under the search box: *Automatic* (the first question of each product and of your company), *The questions I choose* (pick up to 8 by typing part of the question), or none; change the word in front of them, and show or hide the numbers (answers, products, topics).
  - **Browse by product** — tick which products get a button in the row that sorts the FAQs (none ticked = all of them) and change the prompt above it ("Sort FAQs by product"). The buttons are grey with a pointer under the chosen one.
  - The toolbar shows **Edit Page** on the FAQs page (and on the list pages of Promotions, Portfolio, Video Library and Locations when you made a page with the same address), so you can open it to change the texts.
  - Leave a field blank to keep the layout's own text. The questions themselves still come from **FAQs** in the admin menu.
  - Once the page is published, every "All FAQs" link points to it and `/faqs/` redirects to it. If the page's slug is `faqs`, it simply shows at `/faqs/`.
- **Product line page (`/faqs/hot-tubs/`):** every FAQ for that line, grouped by topic, with live search, a topic sidebar (chips on mobile), Expand all and `#faq-123` deep links. Each topic also has its own page under its product line (`/faqs/hot-tubs/buyer/`). The search box suggests matching questions as you type, the same as on the FAQs page, with a link to search every answer. Old `/faqs/category/…` links redirect to the new addresses.
- **Expanders:** each question opens to show only its quick answer, with two actions under it: **Read the full answer** (goes to the FAQ's own page) and an **Ask our team** button. The expanders are plain HTML (`<details>`), so the answers are in the page for search engines and AI assistants, and they open without JavaScript. Search works without JavaScript too.
- **FAQ page (`/faqs/hot-tubs/buyer/<slug>/`, following its categories — see *Addresses* below):** built like a blog post. The left column has the author, **Copy link** and **Share** buttons, an **About this article** box (published and updated dates, product, topic, reading time) and a sticky **Sections** list made from the page's headings: Quick answer, The full answer and every H2 in the answer. Headings such as *Sources*, *References* and *Related questions* stay on the page as smaller headings and are not listed. The right column is slim, so tables in the answer get more room; it holds the **Can't find your answer?** card and an **Anonymous feedback** button. On phones, Sections becomes a bar pinned under the header.
- **Author:** each FAQ shows its author (photo, name linked to their author page, job title, site name, bio and social links in the left column — see *Author details* below), and the author is also added to the structured data. Tick **Hide the author on this FAQ** in the Quick answer box for generic answers your team didn't write. Turning off **Posts → Blog settings → Show the author on blog posts and FAQs** hides the author on every FAQ as well. Change the author in the editor's Author box.
- **New FAQs review (the hidden "new-faqs" category):** when DesignStudio writes new answers for you, they wait here first, so nothing goes live that you haven't had a chance to look at.
  - They are **not shown anywhere on your site** (not on the FAQs page, product pages, search, related questions or sitemaps). They live on a private page nothing links to, `/faqs/new-faqs/` (also **FAQs → Review page ↗** in the admin), and tell search engines not to list them.
  - Open that page while signed in: every answer has an **Approve and publish now** button that moves it into its real category straight away (you can also approve from the FAQ itself, or from **FAQs → All FAQs**, which has a *Review* column and an *In review* link).
  - Anything you don't approve goes live **by itself after 10 days** (change it under **FAQs → Settings → New FAQs review**; 0 means they only go live when you approve them).
  - **Private page with a password:** the review page asks for a password before it opens (**FAQ** unless you change it under FAQs → Settings → *Password for the review page*; leave it blank for no password). Signed-in editors and people with the private link below go straight in. Wrong guesses are limited to 10 an hour, and changing the password signs everyone out of the page.
  - **A clear, compact page:** titled **FAQs to review and approve** with a note that the FAQs are *not public yet* and a slim header (no search box). With nothing waiting, it simply says so.
  - **Approve or disapprove each answer:** every answer shows a live countdown (*It will be approved automatically in 9 days 23:59:38*), an **Approve now** button (skips the wait) and a **Disapprove** button. Disapprove opens a short form: what should change, plus optional name and email. It is saved under FAQs → Feedback (marked *Not approved*), emailed like other feedback, and **pauses the countdown** for that answer. Editing the answer restarts the full review time. Anyone who can open the page (signed-in editors, the private link, or the password) can approve or disapprove.
  - **Approve without logging in (optional):** under **FAQs → Settings → New FAQs review**, switch on *private link*. You get one secret link to the review page with a **Copy link** button. Anyone you send it to can look at the new answers and press Approve, with no login. Anyone who has the link can approve, so press **Make a new link** (the old one stops at once) if it reaches the wrong person. It only ever approves FAQs in review. Approving while logged in always works, with or without the link.
  - To put a FAQ in review, tick **New FAQs (for review)** together with the category it is meant for (for example Hot Tubs › Buyer). The theme remembers that category, keeps the FAQ hidden, and files it there when approved. You can change where it goes in the **New FAQ in review** box on its edit screen. A FAQ with no category chosen never goes live by itself.
  - Approving changes the FAQ's web address to its real category; the old one redirects.
- **Anonymous feedback:** the button opens a small form (a message; name and email optional). Entries are kept privately under **FAQs → Feedback** (which FAQ, who if given, date) and can also be emailed: **FAQs → Settings** (turn the button off, set an email address). Spam is blocked without a CAPTCHA: a hidden trap field, a minimum time, and a limit of five per hour per visitor. Visitors' IP addresses are not stored. Each piece of feedback is also copied (BCC) to DesignStudio (faq-feedback@designstudio.com), and the form tells visitors it is shared with the company that builds the website.
- **Lead generation:** every FAQ has an "Ask our team" button that opens the slide-out form, and every FAQ page ends with the page form and phone number.
- **SEO:** each FAQ page outputs `FAQPage` structured data, covering only the answers that are on that page.
- **Shortcode:** `[dns_v4_faqs category="buyer" limit="6" title="Buyer questions"]` embeds FAQs on any page.
- **Starter content:** created once. A new site gets the 4 product lines with their topics and sample FAQs, plus 6 company questions. A site that already had the earlier starter set gets its 7 hot tub topics moved under **Hot Tubs**, and the other lines and the company questions are added. Starter FAQs are credited to the site's first administrator. The company answers are starter text, so rewrite them to match your business. Edit or delete any of it freely.

Code: `inc/faq.php`, `inc/faq-sample-data.php`, `page-templates/faqs.php`, `template-parts/faq/*` (`landing-concierge.php`, `landing-explorer.php`, `search-results.php`, `hub.php`, `item.php`), `archive-dsn_faq.php`, `taxonomy-dsn_faq_category.php`, `single-dsn_faq.php`, `inc/faq-feedback.php`, `inc/faq-review.php`, `template-parts/faq/feedback.php`, `assets/js/faq.js`, `assets/js/post-toc.js`.

## Content types (Theme Settings → Content Types)

Every content type starts **switched off on a new install**; turn on the ones you use. Sites that were already running keep what they had (FAQs, Locations and Promotions stay on). Each content type can be turned on or off here, and named: when a type is on, its name, web address and intro text appear under its switch. Turning one off hides its pages and its admin menu; nothing you wrote is deleted. How its page looks is on its own **Settings** page under its admin menu (FAQs → Settings, Portfolio → Settings, and so on).

- **FAQs:** off on a new install. Turn it on to show the questions and answers pages.
- **Portfolio:** off by default. Turn it on to show your customers' stories and photos of the work you did for them.
- **Video Library:** off by default. Turn it on to give each of your own videos a watch page Google can index.
- **Locations:** off on a new install. When off, the footer, homepage "Visit us" section and contact page use the main address under Theme Settings → General.
- **Promotions:** off on a new install. Sales and events with start and end times; each can announce itself in the notification bar.
- **Careers:** off on a new install. Job openings, each with its own page that Google can show as a job (see *Careers* below).
- **Popups:** off on a new install. Pop-up messages with their own start and end times (see *Popups* below).

## Portfolio

One page per happy customer: their story in their own words, photos of the job, the product and their town. Every dealer's portfolio is their own content (it is never shared between sites), and each story is a page search engines and AI assistants can quote when someone asks "who is the best hot tub store near me?" or "who is the best pool builder in [region]?".

- **Turn it on and name it:** Theme Settings → Content Types → Portfolio.
  - **Name:** e.g. *Portfolio*, *Owner Stories*, *Our Work*, *Happy Customers*. It shows in the admin menu, the page titles and the breadcrumbs.
  - **Name for one item:** e.g. *Story*.
  - **Web address:** e.g. `portfolio`, `owner-stories`, `our-work`, `happy-customers`. It must not match the address of an existing page.
  - **Intro text:** shown on the Portfolio page.
- **Adding a story:** in the new admin menu (named as above), add the customer's **name as shown** ("Megan R.", "The Andersons"), **Product**, **Town**, **State**, an optional **Video link** (YouTube or Vimeo), a **Customer photo** (a small round picture beside their name on the cards; without one, the first letter of their name is shown on a coloured circle, like Google reviews), the **Main photo** and **More photos**. The full story goes in the editor. The **Excerpt** box holds the short quote for the cards.
- **Web addresses of stories** are made from Product and Town, e.g. `/portfolio/limelight-pulse-owner-in-vernon/`, so customers' names stay out of the address. Tick **Start each story's web address with the customer's first name** for `/portfolio/megan-limelight-pulse-owner-in-vernon/` instead. If you type your own address in the editor, it is kept.
- **Pages:**
  - `/portfolio/`: a compact top band (title, a two-line intro and a **One of our customers?** box with the Share your story button) so the stories start right away; all stories as photo cards, filtered by town.
  - `/portfolio/town/vernon/`: the stories from one town.
  - Each story: the dark banner at the top holds the title, details, the review (two lines, with **Read more** to unfold all of it) and the photos one at a time (previous / next buttons; tap a photo for the viewer with arrows, swipe, Esc). Below are the video, buttons to share a story or get a price, and more stories underneath.
- **Homepage block** (the *Testimonials* section): 3 random stories. Each card has a small photo the quote wraps around (up to about 8 lines), the customer, product and town, and links to the full story. Below the cards are **See all…** and **Share your own story** links. With fewer than 3 stories (or the Portfolio off), your Testimonials list fills the rest. The headline and intro are under Homepage content → Testimonials.
- **Share Your Story page:** created automatically the first time the Portfolio is on (you can edit its title and text like any page).
  - **The form:** customers send their name as shown, email (kept private), town, state, what you did for them, their story, up to 6 photos, an optional photo of themselves (their round picture on the cards, up to 5 MB), a video link and their permission to publish.
  - **What happens next:** each one arrives as a **Pending** story with the photos attached, and you get an email. Nothing is public until you publish it.
  - **Spam protection:** a hidden spam trap and a limit of 3 stories per visitor every 30 minutes.
  - **Without JavaScript:** the form still works.
- **For search engines and AI assistants:** each story is marked up as a review of your business by a named customer from a named town, with the product, the photos and the video. The Portfolio and town pages list their stories the same way.

Code: `inc/portfolio.php`, `template-parts/portfolio/*` (`card.php`, `archive.php`, `share-form.php`), `archive-owner_story.php`, `taxonomy-os_town.php`, `single-owner_story.php`, `page-templates/portfolio-share.php`, `template-parts/home/testimonials.php`, `assets/js/portfolio.js`. The internal names (`owner_story`, `os_town`, `_os_*`) match the Lakeland theme's Owner Stories, so a site moving to this theme keeps its stories.

## Video Library

Your own videos, each on its own **watch page** built so Google indexes it as a video (Search Console → Videos). Videos play from your **Media Library**, never from YouTube or Vimeo embeds: Google only indexes a video on your site when it plays from your own file.

- **Turn it on and name it:** Theme Settings → Content Types → Video Library.
  - **Name:** e.g. *Video Library*, *Videos*, *How-To Videos*.
  - **Name for one item:** e.g. *Video*.
  - **Web address:** e.g. `videos`, `video-library`, `watch`.
  - **Intro text:** shown on the library page.
- **Adding a video:** in the new admin menu, add the title, a **Thumbnail** (Google needs one), the **description** (main editor), a short **Excerpt** (used on cards and in search results) and **Video topics**. In the box under the editor:
  - **Video file:** choose the MP4 from the Media Library. Its length and size are read from the file.
  - **Captions file (.vtt):** optional. It shows as subtitles in the player. YouTube Studio → Subtitles lets you download a video's captions as `.vtt`.
  - **Transcript:** everything said in the video. Leave it empty and save to have it built from the captions file automatically, then edit it as you like.
- **Watch page** (`/videos/your-video/`): the video plays at the top of the page, in full view, as Google wants. Below it are the title, length, date and topics, the description and the transcript. The transcript is open when short and folds when long; either way its text is in the page for search engines. The sidebar has "Up next" (same topic first) and an Explore My Options card.
- **Library** (`/videos/`) and **topic pages** (`/videos/topic/water-care/`): video cards with thumbnail, play button and length, with a topic filter.
- **For Google:**
  - **Structured data:** every watch page has VideoObject data (name, description, thumbnail, upload date, duration, file address and transcript).
  - **Video sitemap:** `/video-sitemap.xml` lists every video. Submit it in Search Console → Sitemaps; it's also listed in robots.txt.
  - **Videos without a file** are kept out of Google (noindex) until you add one.
- **Moving videos off YouTube / Vimeo:** Video Library → **Find embedded videos** lists every YouTube and Vimeo video used anywhere on the site, with links to where each one is. For each video you own, download the original (YouTube Studio → Content → ⋮ → Download, or Vimeo's Download button), upload it to the Media Library and add it to the Video Library.
  - The theme doesn't download from YouTube itself: YouTube's terms only allow downloading through their own tools.
- **Transcripts from audio:** the theme builds transcripts from captions files. Making a transcript straight from the video's sound needs a speech-to-text service (an outside account and API key), so it isn't built in.

Code: `inc/video-library.php`, `template-parts/video/*` (`card.php`, `archive.php`), `single-dns_v4_video.php`, `archive-dns_v4_video.php`, `taxonomy-dns_v4_video_topic.php`.

## Locations

Your showrooms and the towns each one serves, as three kinds of landing page built for local search ("hot tub store near me", "hot tubs in {town}"). Edit them under the **Locations** admin menu. The name, web address and intro text are under Locations → Settings (on by default; turning it off hides the Locations pages and admin menu, and the footer, homepage and contact page fall back to the main address under Theme Settings → General).

- **Showrooms:** add a location and leave **Page Attributes → Showroom** empty. Fill in the box under the editor:
  - street, city, state, ZIP, phone and a private email (never shown on the website; blank phone = the main one);
  - **Hours**, one line per day or range (blank = the main showroom hours);
  - **Directions link** (your Google Business link; blank = a Google Maps search for the address);
  - **Latitude / longitude** (optional) to pin the map exactly and tell search engines where you are;
  - **Showroom photos**, plus the **Main photo** box on the right.
  - Use **Page Attributes → Order** to sort them; the first one shows first everywhere.
- **Towns:** add a location and pick its showroom under **Page Attributes → Showroom**. The box under the editor switches to the town fields: state (blank = the showroom's), **drive time** (e.g. "About 20 minutes down Highway 169"), ZIP codes and an optional page heading. **Write the main text yourself**: what customers in that town ask, local landmarks, delivery and service there. Unique local text is what gets a town page found and quoted by search engines and AI assistants.
- **The three pages:**
  - **Locations page** (`/locations/`): every showroom as a card (photo, address, hours, phone, directions, towns served) and every town, grouped by the showroom that serves it.
  - **Showroom page** (`/locations/riverton/`): address, hours, phone and directions in the header, your text and photos, a map, the towns it serves, your other showrooms and a form.
  - **Town page** (`/locations/riverton/eden-prairie/`): "Your local hot tub showroom near Eden Prairie, MN", the nearest showroom with drive time and **directions from that town**, your local text (or four reasons to buy local if you haven't written any yet), a map, customer stories from that town (when the Portfolio is on and has stories there), other towns nearby and a form.
- **Footer and homepage:** showrooms appear in the footer's address cards (each name links to its page), in the homepage "Visit us" section and on the contact page. The footer's contact column also links to the Locations page. With no showrooms, the main address from Theme Settings → General is used.
- **For search engines:** each showroom page has LocalBusiness data (address, phone, map, photo, coordinates and the towns it serves); each town page describes the showroom's service for that town; the Locations page lists every showroom. Every page has breadcrumbs and its own title and description.
- **Moving from the old Showrooms list:** the showrooms entered under the old Contact → Showrooms list (or by the previous theme) are copied into Locations automatically the first time you open wp-admin. That list is no longer in the options screen.

Code: `inc/locations.php`, `template-parts/location/*` (`card.php`, `showroom.php`, `town.php`, `lead.php`), `archive-dns_v4_location.php`, `single-dns_v4_location.php`.

## About Us page

A ready-made company page: add a page, pick the **About Us** template and fill in the **About Us page** box under the editor. Every block hides itself when it is empty, so use only what fits. The page text (the big editor box) is your **story**. A sticky **On this page** bar jumps between the blocks that are showing and shows how far down the page the visitor is.

It is made to feel alive: photos tilt gently with the mouse, floating cards drift as you scroll, showroom photos open in a full-screen viewer (arrow keys and Esc work), team bios slide up over the photo, the timeline line fills as you scroll, and cards lift when hovered. Visitors who ask their device to reduce motion get a calm version. Photos matter most here: use real pictures of your showroom, team and projects (portrait 4:5 for people).

- **Top of the page:** a headline (the page title unless you write another), a short text, a photo, the towns you serve as small tags, and up to four **numbers that count up** as visitors scroll to them (e.g. 25+ Years in business).
- **Locations and storefronts:** your showrooms come from **Locations** (or the main address under Theme Settings → General when Locations is off): photo, address, hours, phone and directions. Add photos of your storefronts and showroom floors in a gallery with captions.
- **Team:** people with photo, name, role, a short bio and an optional link. Give people a **Group** (a department, or a showroom for bigger companies) and visitors get buttons to filter the team by it.
- **Timeline:** milestones (founded, a new product line, a new showroom, new owners or managers) shown oldest first along a line down the page, with an optional photo each.
- **Social media:** your best posts and reels as tall cover tiles. A video file from your Media Library plays right in the tile; a YouTube link plays in the tile when clicked (nothing from YouTube loads before that); any other link (Instagram, TikTok, Facebook) opens the post. "Follow along" buttons use your social links from Theme Settings → General.
- **Careers:** with the Careers content type on, your newest open jobs show here by themselves, with a link to all of them. Without it, write a short text and add a link or an email address for the button.
- **Partners:** local businesses you work with (electricians, deck builders…), with logo, what they do and a link.
- **Sponsorships and community:** the causes, teams and events you support.
- **Awards:** plaques with year, name, who gave it and a badge.
- **Customer support:** your service promises (three or four with an icon each) and, if you like, your phone number and the **Explore My Options** button.
- Lists are add-a-row lists (**+ Add**, **×** to remove). Search engines get *AboutPage* data with your awards and team.
- The page is needed once per site; it disappears from the Template dropdown on other pages once one page uses it.

Code: `inc/about.php`, `page-templates/about.php`, `template-parts/about/*` (`hero.php`, `nav.php`, `story.php`, `locations.php`, `team.php`, `timeline.php`, `social.php`, `careers.php`, `partners.php`, `sponsors.php`, `awards.php`, `support.php`), `assets/js/about.js`, the add-a-row list field in `inc/meta-boxes.php` (`dns_v4_sanitize_repeater()`).

## Careers

Job openings for businesses that hire often. Turn it on under Theme Settings → Content Types (off on a new install; your openings are kept if you turn it off). It adds a **Careers** admin menu; the name, web address and intro text are under Content Types, and the email that applications go to is under Careers → Settings.

- **Each opening:** the page text is the job description. The **Opening details** box has the team or department, where, job type (full-time, part-time, seasonal, contract, internship), pay, work-from-home, where to apply (a link, or an email — blank uses the email in Careers → Settings) and a **last day to apply**.
- **The list** (`/careers/`): every open job on one page. After its last day an opening leaves the list by itself, and its own page says it is closed and asks search engines to drop it.
- **Applying:** the **Apply** button opens a link or the visitor's email. There is no application form, so applicants' details stay in your own inbox or hiring system.
- **For search engines:** each opening carries Google *job posting* data (title, place, type, closing date, work-from-home).
- **About Us:** the newest open jobs also show in the About Us page's Careers block.

Code: `inc/careers.php`, `template-parts/career/*` (`card.php`, `archive.php`), `single-dns_v4_career.php`, `archive-dns_v4_career.php`.

## Promotions

Sales, financing offers, rebates, free extras, clearance and in-store events, each with a **start and end date and time**. Edit them under the **Promotions** admin menu. The name, web address and intro text are under Promotions → Settings (on by default).

- **It runs itself:** a promotion appears on the site at its start time and disappears at its end time, to the minute (in the site's time zone, Settings → General). At the end time it is also **moved to Draft automatically**, with a note in the editor saying when it ended. To run it again, set a new end date and publish.
  - Old links to an ended promotion (emails, ads, social posts) open the Promotions page instead of "page not found".
  - Publishing with an end time already past saves it as a draft and says why.
- **Pictures are never cropped.** Offer graphics are shown whole, at their own shape: the featured offer and the offer's own page show the full picture, and the offer cards sit in a **masonry grid** (tall flyers stay tall, wide banners stay wide, cards fill the free space row by row so every column is used, even with only a few offers). The kind, the tag and the time left sit over the picture's corners, small, so they stand out. Use a different **kind** on each promotion (Sale, Financing, Trade-in, Event …) so the tags vary.
- **Four across, and the visitor chooses.** The offers start in four columns on a wide screen (Promotions → Settings → *Offers on the page: cards per row* changes the start). Above the offers, the same **2 / 3 / 4 column buttons** as on the shop pages let a visitor pick how many they see; the choice is remembered on their device. Phones always show one, tablets two.
- **A compact top.** The Promotions page header is one short band in three columns, all centred on the same line: the path and title, the intro text, and the offer counts, divided by faded lines. It follows the **top banner look** chosen for the site (see Top banners).
- **The lead form is always there.** The band at the bottom of the Promotions page and of each promotion shows the form you set; with none set, it shows the quote form (the same form as the slide-out) right in the band.
- **Notification bar:** tick **Announce it in the notification bar** (on by default) and the promotion adds its own bar under Theme Settings → Notification Bars.
  - The bar shows only while the promotion runs, links to it, and is removed when it ends.
  - Its message is the title and headline offer, or your own **Bar message** and **Bar link text**. Tick **Show the link as a button** for a button.
  - Change the bar's colours, animation and size on the Notification Bars screen ("From the promotion …" marks these bars). Its text, link and dates follow the promotion each time you save it.
- **The details box** (under the editor), in plain sections:
  - **When it runs:** Starts and Ends (blank start = as soon as it's published; blank end = until you unpublish it). **Quick end** buttons set the end to this weekend, 1 week, 2 weeks, 30 days or the end of the month. A line under the dates says how long it runs and when it starts and ends, and warns about mistakes.
  - **The offer:** kind (from your list under **Promotions → Kinds**; "Add or edit kinds" is next to the dropdown), **Headline offer** (the big line, e.g. "Save up to $2,000"), a short line under it, a **Corner ribbon** (e.g. "Best deal"), a **Promo code** visitors can copy, and the **Fine print** (one point per line; blank = the default fine print under Theme Settings → Content → Promotions, which starts as "While supplies last. / Cannot be combined with other offers. / Certain restrictions may apply; contact the store for details.").
  - **In-store event** (shown for kinds marked as events): where it happens. Visitors get an **Add to calendar** button.
  - **Buttons:** the main button scrolls to the promotion's form when it has its own form, otherwise opens the quote form with the promotion filled in (or goes to your own link); an optional second button.
  - **Form:** each promotion can show its own form.
    - **Form shortcode:** paste any form plugin's shortcode, e.g. `[gravityform id="3" title="false"]`, or use **Pick a Gravity Form** to fill it in. Write `{promotion}` where the promotion's name should go (e.g. `field_values="offer={promotion}"` fills a Gravity Forms field whose parameter name is *offer*).
    - Blank = the **default promotion form** (Promotions → Settings → "Default form on promotion pages"); if that's blank too, the theme's quote form with the promotion filled in.
    - **Form heading** and **Text beside the form** (blank = "Questions about this offer?" and a short note).
    - **Where the form goes:** full width near the bottom of the page (default), beside the offer details under "At a glance", or no form.
  - **Where it applies:** product categories (their models show on the promotion page) and showrooms (none ticked = every showroom).
  - **Look:** colour (Dark, Brand colour, Light), **Spotlight** (big at the top of the Promotions page), live countdown on/off, and **Tease it before it starts** (a "Coming soon" card; the code stays hidden until it starts), and **Hide the date range on the site** (the dates, the "Ends in …" badge and the progress bar disappear from its page, cards and spotlight; it still starts and ends on time, and the big countdown keeps its own switch).
  - Use the **Excerpt** for the one- or two-sentence summary on cards and the **Main photo** for cards and the page header.
- **Kinds** (**Promotions → Kinds**): your own list of promotion kinds, like categories. It starts with Sale, Financing, Rebate, Free extras, Clearance & floor models, In-store event and Special offer; rename, delete or add your own (e.g. *Trade-in*, *Holiday sale*).
  - Each kind has an **icon** (pick from the theme's icons), an **order** (lower numbers come first in the filter buttons) and an **In-store event** tick (adds the "Where" field, Add to calendar and a "Save my spot" button).
  - Each kind has its own page, e.g. `/promotions/kind/financing/`, with only that kind's offers. Its **description** is the intro at the top. The kind badge on a promotion page links to it.
  - A promotion whose kind is deleted shows as "Special offer" until you pick another.
- **Promotions page** (`/promotions/`): the spotlight offer (or the one ending soonest) with a live countdown, code and buttons; every other offer as a ticket-style card with time left, a progress bar and the code to copy; filter buttons by kind; an **On sale now** shop block; "Coming soon" teasers; and a form. The countdown is a row of solid time tiles, and the intro, the short line on each offer and the card text are kept to two lines.
- **Big offer layout (Promotions page and each promotion's own page):** choose how the big offer at the top is split: **50/50, 55/45, 60/40 or 75/25** (text and countdown on the left, picture on the right), **fixed width** (a card inside the page margins) or **full width** (edge to edge), and a **faded line** between the two columns. Both columns share the same inner spacing. Set the site default under Promotions → Settings → *Big offer at the top*; one offer can choose its own in its **Look** box (*Site setting* follows the default).
- **On sale now** (WooCommerce): a shop block on the Promotions page with up to 8 products (photo, sale badge, was/now price, Add to cart). Set it under Promotions → Settings → **Sale products**: Product cards everywhere show a two-line title (a long name is cut at two lines) and a label row of the same height, so prices and buttons line up across each row.
  - **Every product with a sale price, plus the "On Sale Now" category** (default): any product whose WooCommerce sale price is running shows up by itself, and leaves when the sale ends.
  - **Only products in the "On Sale Now" category**: create a product category with the web address `on-sale-now` and put the products you want in it.
  - **Don't show sale products**.
  - The heading and intro are editable there too. With more than 8 products and an "On Sale Now" category, a "Shop all sale items" link goes to that category.
- **Promotion page heading:** "About this offer" shows above your text only when your text doesn't start with its own heading, so it's never shown twice.
- **Promotion page** (`/promotions/spring-sale/`): the offer, countdown, code and buttons; your text and the fine print; an "At a glance" panel (dates, showrooms, code, add to calendar, copy link); the models in the offer; more offers; the promotion's form (at the bottom, or beside the details).
- **Admin list:** status (Running, Scheduled, Ended), dates, kind and whether it has a bar. The Kinds list shows each kind's icon and order.
- **For search engines:** each promotion is marked up as a sale event (or an event) with its offer, dates and showrooms; the Promotions page lists the running ones.

Code: `inc/promotions.php`, `template-parts/promotion/*` (`card.php`, `spotlight.php`, `countdown.php`, `code.php`, `cta.php`), `archive-dns_v4_promotion.php` (also used for kind pages via `taxonomy-dns_v4_promo_kind.php`), `single-dns_v4_promotion.php`, the "Promotions" block in `assets/js/app.js` and in `assets/js/admin.js`.

## Popups

Make as many popups as you like and let each one show and hide by itself, the same way Promotions and the notification bars do. Turn them on under Theme Settings → Content Types → **Popups**; a **Popups** menu appears in the admin.

- **One popup = one entry.** The *title* is the headline, the editor is the text, the *Popup picture* is the picture. Under it, **Popup details** holds the rest:
  - **When it shows:** a start and end date and time (site time zone; blank = right away / until you unpublish it). A popup that has ended stops showing by itself, and one that has not started yet waits for its time, even on a page your caching plugin saved earlier.
  - **How it opens:** a few seconds after the page opens, after the visitor scrolls part of the way down, or when the visitor is about to leave (phones, which have no cursor to move away, wait 15 seconds instead).
  - **How often one visitor sees it:** once then again after a number of days, once per visit, on every page, or only once. A visitor who sends the popup's form never sees it again.
  - **Where and to whom:** every page, the homepage, the blog, shop pages, product pages, or only the pages you tick; computers and tablets, phones, or all. Popups never show on the cart, checkout or account pages, or on bare campaign pages.
  - **What it says:** a small label above the headline, light, dark or brand colours, one or two buttons (a button with no link opens your quote form) and an optional form shortcode.
- **Several popups = a slider.** Popups that are live on the same page share one box with arrows and dots. The box opens when the first of them is due and shows everything due at that moment. Put them in order with the *Order* box on each popup.
- **Popups → Settings:** where they appear (middle of the screen with the page dimmed, or a small card in the bottom right or left corner that leaves the page usable), the most popups in one slider, and whether the slider moves by itself (off, 6, 8 or 12 seconds). The slider pauses when pointed at or focused, has a pause button, and stops for good once the visitor uses the arrows or dots.
- **Preview:** open a popup and press **Preview on the site** (people who can edit it only). It opens at once, whatever its dates, pages and how often.
- **Accessible:** a middle-of-the-screen popup is a proper dialog (keyboard focus moves in and stays inside, Escape closes it, focus goes back); a corner popup does not grab focus or lock the page. Slides are announced as "Slide 2 of 3" when the visitor moves them. The old exit-intent offer waits while a popup is open.
- Tracking events (`dataLayer`): `dns_v4_popup_shown`, `dns_v4_popup_click`, `dns_v4_popup_lead`, `dns_v4_popup_closed`.

Code: `inc/popups.php` (post type, details box, schedule, pages), `template-parts/popup/popups.php` (printed in the footer), `assets/js/popups.js` (triggers, how often, slider, keyboard), `.popups*` / `.popup*` in `assets/src/app.css`, the Popups switch in `inc/admin/options-page.php`.

## Editing contact details and footer addresses

Everything is under **Theme Settings → General** (the footer tagline is under **Header & Footer**): phone, email, the **main address** (top bar, footer columns and search results), showroom hours, the footer tagline, and social links. Showrooms are edited under the **Locations** admin menu (see Locations above). With two or more showrooms the footer shows a card for each; with none it uses the main address.

## Admin: repeaters and the Financing tab

Lists in the options screen and in page boxes (promotion messages, About Us team and timeline, financing product tabs and scheduled rate events) are real repeaters: **+ Add** a row, **×** to remove it, with a labelled field per column and a maximum per list. The Financing tab is split into sections: Show financing, What visitors read, What can be financed, and Terms and rates. Code: `dns_v4_admin_repeater_row()` and the schema in `inc/admin/options-page.php`, behaviour in `assets/js/admin.js`.

**No clutter on the options screens.** Warnings, errors and update prompts from plugins and WordPress are hidden on Theme Settings, Notification Bars and Edit Notification Bar, so only the theme's own messages show (such as "Notification bar saved." or a missing-message error). Every other admin screen still shows them as usual. Code: `dns_v4_is_options_screen()` in `inc/admin/options-page.php`.

## Single post

Built on the knowledge-base article pattern (`single.php`):

- **Left column:** the author (photo, name, job title, site name, bio and social links — see *Author details*), two round buttons (**save** for later, with the same heart as the blog page, and **share**), the **About this article** details (published and updated dates, category, reading time) and a sticky **Sections** list made from the post's H2s that highlights the section you are reading. Removing a saved article asks first.
- **Author:** shown on every post by default. Turn it off for all posts under **Posts → Blog settings → Show the author on blog posts and FAQs** (this also hides it on every FAQ). Each post's **Author** box (in the editor sidebar) can override this: *Site setting*, *Show the author* or *Hide the author*. When the author is hidden, it is also left out of the structured data.
- **Main column:** large title, rule, bold lead (the post's **excerpt**, if one is written), rule, featured image, the article (19px text, widow-free paragraphs), tags and comments.
- **Right column** (wide screens): the "Talk to an expert" card, hot tub finder and the blog widgets; under the article on narrower screens.
- **Phones:** the Sections list becomes a bar pinned under the header with previous/next buttons and a reading-progress line.
- The H2s get anchor IDs on the server, so the links work without JavaScript and can be shared. Posts with fewer than two H2s show no Sections.

Code: `single.php`, `inc/post-toc.php`, `assets/js/post-toc.js`.

## Author details (from the WordPress profile)

Blog posts and FAQs show their author with details from **Users → Profile**, so each team member fills them in once:

- **Display name**, **Biographical Info** and **Website**: WordPress's own profile fields.
- **Profile photo:** under **Author details**, click **Choose photo** to upload or pick a square image from the Media Library (at least 300 × 300 px). It replaces the Gravatar everywhere WordPress shows that person's picture (the author block, comments, the admin bar). **Remove** it to go back to Gravatar. Only users who can upload files see this field.
- **Job title:** in the **Author details** section the theme adds to the profile (e.g. *Hot Tub Specialist*).
- **Social links:** Facebook, Instagram, LinkedIn, X and YouTube profile URLs, under **Contact Info**. If an SEO plugin (e.g. Yoast) already has these links, they are used when the theme's fields are empty.
- **Where it shows:** the author block at the top of the left column: photo, name (linked to the author page), job title, site name, the bio (a bio longer than 40 words shows its first 30 words and a **Read more** link that opens the whole bio, without JavaScript), and round buttons for each social link and the Website. On FAQs it starts with "Answered by". Empty fields are simply left out.
- **SEO:** the same details (job title, bio, photo, website and social links, and your business) go into the author's structured data.
- Hidden whenever the author is hidden: by the **Show the author on blog posts and FAQs** setting, a post's **Author** box or a FAQ's **Hide the author on this FAQ**.

Code: `inc/authors.php`, `template-parts/content/author-box.php`.

## Classic editor (no plugin)

The theme switches WordPress to the **classic editor** for every post type and for the Widgets screen, with no plugin (`inc/classic-editor.php`). The visual editor uses the theme's fonts and colors (`assets/css/editor-style.css` plus the active palette), and opens on the Visual tab. Pages that were built with blocks keep rendering and keep their block styles; pages without blocks no longer load the block stylesheets.

The long-text fields in **Page layout & extras** (lead form intro and form text, the two columns) are visual (WYSIWYG) editors with a media button; the saved HTML is cleaned with WordPress's post filter. Existing plain-text values keep working.

## Addresses (URLs) of blog posts and FAQs

A blog post's or FAQ's address follows its category and the category's parents, so the address tells visitors and search engines where it belongs:

- **Blog:** `/blog/<category>/<sub-category>/<post>/` — for example `/blog/hot-tub-101/water-care/how-to-balance-ph/`. Category pages are `/blog/<category>/` and `/blog/<category>/<sub-category>/`. A page at `/blog/` (e.g. the Blog Landing page) keeps its address.
- **FAQs:** `/faqs/<product line>/<topic>/<faq>/` — for example `/faqs/hot-tubs/buyer/how-much-does-a-typical-hot-tub-cost/`.
- **In several categories?** The deepest one is used (a sub-category before its parent). For blog posts, a *primary category* set in an SEO plugin (e.g. Yoast) wins.
- **Old links keep working:** `/<post>/`, `/category/<slug>/`, `/faq/<faq>/`, `/faqs/<topic>/` and addresses with an outdated category are sent to the current address (a permanent 301 redirect), so bookmarks and search results don't break. Changing a post's category changes its address the same way.
- Blog addresses need pretty permalinks (**Settings → Permalinks** anything but *Plain*); the setting itself isn't changed. There is no need to re-save Permalinks after updating the theme.

Code: `inc/permalinks.php` (shared helpers and the blog addresses), the permalink parts of `inc/faq.php`.

## Blog landing page

The **Blog Landing** page template is an editorial hub: a hero with instant search suggestions, a playlist of the 5 newest articles that rotates by itself (pauses on hover, has previous/next/pause buttons and swipe), a category bar with a "More" menu, sorting, grid/list view, **saved articles** and numbered pagination. Removing a saved article asks for confirmation first.

- **Works without JavaScript:** categories and pagination are real links and the list is server-rendered, with `CollectionPage` structured data, `rel=prev/next` and the first image preloaded. `assets/js/blog-hub.js` adds the interactivity.
- **Fields on the page:** *Intro text* and *Posts per page* (default 12, max 24) in the "Blog Landing" box below the editor.
- **Category pages** (`category.php`) use the same design, scoped to the category: its name and description in the hero, that category's newest articles in the playlist (skipped when there are 5 or fewer), the category highlighted in the filter row, and "All" going back to the blog page. Switching category, searching and sorting work in place; Reset returns to the category.
- **Code:** `page-templates/blog-landing.php`, `category.php`, `template-parts/blog/hub.php` (shared markup), `template-parts/blog/hub-card.php`, `inc/blog-hub.php` (data, SEO, REST: `dns-v4/v1/blog` and `dns-v4/v1/blog/suggest`), `assets/js/blog-hub.js`. The layout is Tailwind utilities from the theme's design tokens; there is no separate stylesheet.

## Lead generation

- **Promotion bar.** The top bar can rotate through promotion messages (each with an optional link), followed by your address and hours, one at a time, pausing on hover. Set it up under **Theme Settings → Header & Footer → Top bar → Promotion bar** (on/off, seconds per message, up to 6 messages). It reads the previous theme's saved promotion messages until you save your own. Desktop only, like the top bar.
- **Slide-out form.** Any "Explore My Options" button opens it (the label is under Theme Settings → Forms & Pop-ups). The theme does not have its own lead form: the slide-out holds the form you choose (see *Forms*), and the product, page or finder answers the visitor came from are filled in when the form has fields for them. The three tiles at the top say *No pressure, no obligation*, *Current promotions* and *Financing help*. The theme never promises a reply time, because leads also come in at night.
- **Forms.** The theme has no lead forms of its own. You choose a form for each place under **Theme Settings → Forms & Pop-ups**: the **slide-out** (quote button), the **pop-up** (exit-intent offer) a **default page form** (used on call-to-action bands, FAQ, location, promotion and lead pages). Paste a shortcode from Gravity Forms or any other form plugin, e.g. `[gravityform id="3" title="false" description="false"]`. A page or promotion can have its own form; blank means the default. The same shortcode can only appear once on a page, so use a different form for the slide-out, the pop-up and the page form. A place with no form shows a short **"Talk to our team"** block with your phone number and the quote button, and the exit pop-up stays off until it has a form. You can put a form in that block too: paste its shortcode in **Forms & Pop-ups → “Talk to our team” block** (use a different form from the others, because a form can appear only once on a page). To record where a lead came from, give a field one of these CSS classes (Gravity Forms: field → Appearance → Custom CSS Class): `dns-v4-product`, `dns-v4-source`, `dns-v4-interest`, `dns-v4-notes`, `dns-v4-utm`, `dns-v4-referrer`. Code: `inc/forms.php`, `template-parts/lead/quote-drawer.php`, `template-parts/lead/exit-popup.php`.
- **Old sample text updates itself.** If your saved settings still hold the theme's original sample wording, the site shows the new wording instead. This covers saved settings and text carried over from the previous theme. It includes "Get My Price", "Find My Hot Tub", the "within one business hour" thank-you and form text, and the wet-test hero eyebrow, hero subtitle and why-us intro. In lists it swaps only the sample rows: the "Wet-test before you buy" trust item, the "Wet-test in private suites" why-us item and the wet-test sample testimonial (that one keeps its name). Anything you wrote or edited yourself is left alone. Save the options screen once to store the new text. Code: `dns_v4_retired_defaults()` and `dns_v4_retired_rows()` in `inc/options.php`.
- **Hot Tub Finder quiz.** It is on the homepage at `#finder`, and any page can show it (Page layout & extras → Extras → *Add the Hot Tub Finder quiz under the page*). It matches answers to collections and price levels and shows the matches right after the last question; "Explore My Options" then opens the slide-out form with the answers in a field that has the class `dns-v4-notes`. Its title and text are edited on the homepage. **Collect a lead first:** on the homepage (Hot Tub Finder → *ask for contact details first*) choose a form shortcode and, after the last question, visitors fill in that form before they see their matches (a short form works best: name, email, phone optional; give a field the class `dns-v4-notes` to receive the answers). It must be a different form from the others on the page, and the matches show right after the form is sent. Blank = the matches show straight away. This applies to the finder section, not the finder inside the Cinematic hero.
- **Exit-intent offer.** On desktop it opens when the cursor leaves the window. On mobile it opens after about 40 seconds when the visitor scrolls back up. Each visitor sees it at most once per 7 days, and not again once the visitor has used a form.
- **Sticky mobile bar.** Gives Call, Explore My Options and Visit buttons. Desktop gets a floating quote button instead.
- **Products without a price** (hot tubs) become quote pages. They offer price requests, an **Ask about financing** button, a financing estimate and a comparison of similar models.
- **Leads are kept by your form plugin.** Gravity Forms (or whichever plugin you use) stores entries and sends notifications; the theme no longer has a Leads inbox or Lead Dashboard connection. Leads saved by older versions stay in the database but are no longer shown in the admin.
- **Analytics.** Pushes `dataLayer` events: `generate_lead`, `dns_v4_quote_open`, `dns_v4_quiz_*`, `add_to_cart`, `dns_v4_call_click` and `add_to_wishlist`.
- **Financing.** Includes a calculator and "as low as $X/mo" on priced items over $1,000.
- **Countdown.** Runs to the end date of your active promotion bar.
- **Gravity Forms.** Works with the shortcode in any place above.

## Store

- **Product shortcodes in page builders.** A WooCommerce `[products ids="…" columns="4"]` shortcode (for example in an Elementor page) shows the theme's product cards in an even grid: two across on phones, three on tablets, and the number of columns you set on wide screens.
- **Buy buttons: Add to cart or Reserve for pickup.** Theme Settings → Shop → **Main button on products** sets what every priced product's button does: **Add to cart** (customers buy and pay online) or **Reserve for pickup** (no online payments or shipping: the visitor reserves it, with the product filled in, and pays in store). Any product can use the other one: open the product and pick **Main button for this product** under “specs & selling” (it can also be *Request pricing* for big-ticket items). In the shop blocks (the homepage water-care block, the E-Store page) a product is never a pricing request: it is Add to cart, or Reserve for pickup when it has no price to buy online with.
- **Trust boxes and “Why shop with us” on or off.** Theme Settings → General has two ticks that work on lead pages and product pages together: the three trust boxes (next to the form, and under the product buttons) and the “Why shop with us” block (under lead pages and quote-style products). Both are on to begin with; untick one to hide it everywhere.
- Add-to-cart, the slide-out cart and live search all use the WooCommerce Store API with `fetch()`.
- The cart shows a free-shipping progress bar.
- Saved items (hearts) appear on the Wishlist page.
- WooCommerce's jQuery scripts are removed from every page except the classic cart, checkout and account pages, which WooCommerce itself needs them for.

## Financing calculator

Settings are in **Theme Settings → Financing Calculator**.

- **Product tabs:** "What would you like to finance?" Each tab (Hot Tub, Swim Spa, Sauna, Cold Plunge, or anything else) sets its own *Amount financed* range, starting value and step.
- **Term slider:** runs across the terms you list. The default is 12–72 months.
- **Default APR, plus scheduled rate events:** for example, 0% APR from Mar 1 to Mar 30. An event can be limited to terms up to N months. Rates switch automatically on the visitor's date, so cached pages stay correct.
- **Wellness-led copy and benefit bullets:** the dealer can edit all of it.
- **"See my payment options" button:** opens the quote form with the estimate attached, e.g. *Swim Spa financing: $40,000 over 72 months (est. $701/mo)*.
- **Shortcode:** use `[dns_v4_financing]` on any page, post or page builder. `title` and `text` attributes override the copy.

The module lives in `inc/financing.php` + `template-parts/home/financing.php`, plus the "Financing calculator" section of `assets/js/app.js`. It reads its whole config from a `data-finance-config` attribute, so it can be ported to other themes as a self-contained block.

## Gravity Forms without jQuery

Gravity Forms' own front end runs on jQuery: page navigation, conditional logic, AJAX submission and its inline `onclick` handlers. When **Forms & Pop-ups → Render Gravity Forms without jQuery** is on (the default), DesignStudio v4 takes over:

- **Shorter, clearer forms.** A *Name* field that has only a first and a last name shows as one **Full name** box (it is split into first and last name again when the form is sent, so your entries and notifications look the same). An optional phone field shows **Phone (optional)** right next to the word Phone.
- **Choice buttons.** Radio and tick-box questions show as flat button tiles of the same size in even columns, with bold left-aligned text on a soft tint; the picked tile fills with your brand colour with white text. It reads the same on white forms and on the dark hero panel, and works with the keyboard (arrow keys, Space).
- **Every everyday field type is supported.** Text, paragraph, drop-down, multi-select, number, tick boxes, radio, picture choices, name (with title), date (picker, boxes or drop-downs), time, phone, address (with state and country lists), website, email, **file upload (single and multiple, with type and size checks)**, list (add and remove rows), consent, password, hidden, HTML, section and page breaks, plus the post fields. They all take the theme's look in light and dark mode and never fall back to the old Gravity Forms design.
- **Spam protection (CAPTCHA).** Google reCAPTCHA (v2 tick box, v2 invisible, v3, and reCAPTCHA Enterprise, score or tick box) and Cloudflare Turnstile work in these forms. Set them up in Gravity Forms as usual: the reCAPTCHA add-on for v3 / Enterprise (it protects every form on its own), a CAPTCHA field for v2, and the Turnstile add-on plus a Turnstile field. The theme shows the check and Gravity Forms decides whether to let the entry in. If the check can't load (for example a blocker stops Google), the visitor is asked to reload the page or call. Code: `inc/gravity-forms-captcha.php`.
- **Forms Gravity Forms still draws itself.** Only a form with a card payment, product / price calculations, repeaters, Save & Continue, a radio “Other” choice, or an add-on field is left to Gravity Forms. Those still get the theme's colours, rounded corners and buttons, so they look like the rest of the site.
- **Dark mode:** text boxes and choice boxes are filled white, so they are obviously form fields. Logos in menus (mega menu and dropdowns) sit on white in dark mode so they stay readable.
- **Hero form:** the hero panel floats up to the middle of the hero while the finder or hero form is open, so the visitor is fully engaged, and drops back when it closes. Its default headline is *Let’s build your dream backyard* (the old *Get today’s best price* is replaced automatically unless you changed it).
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
- **Page URL on every form.** Every form gets a hidden "Page URL" field, so each entry and notification email shows the page the visitor filled the form in on. It's added the first time a form is shown or saved, at the top of the form. Forms that already have one, such as the field the previous theme added, keep theirs. If you delete the field in the form editor, it isn't added back. The address is checked when the form is saved: only pages of this website count, and anything else is replaced with the real page. Ad-tracking parts (`utm_…`, `gclid`, `fbclid`…) are removed, and useful ones like `?model=…` are kept. This works for forms drawn by the theme and by Gravity Forms itself. Code: the "Page URL" section of `inc/gravity-forms.php`.
- **Automatic fallback:** forms that use features the renderer doesn't support get Gravity Forms' own output, and jQuery loads on those pages only. Those features are file upload, CAPTCHA, pricing and calculations, "Other" choices on radio buttons, save & continue, login-required, scheduled and entry-limited forms.

## WordPress toolbar on the site (logged-in users)

When you're logged in, the black WordPress toolbar sits at the top of every page. You can hide it to see the page the way visitors do:

- **Hide it:** click **Hide toolbar** (eye icon) on the right of the toolbar.
- **Bring it back:** click the small dark tab with a down arrow (⌄) in the top-right corner of the page. It slides open to "Toolbar" when you point at it or reach it with the Tab key.
- Your choice is remembered in that browser until you change it, and the page never flashes the toolbar on load. Each person and each browser has their own setting; visitors never see the toolbar or the tab.
- To switch the toolbar off for good, untick **Show Toolbar when viewing site** in your WordPress profile.

Code: `inc/admin-bar.php`, the "Admin toolbar" block in `assets/js/app.js`, `.adminbar-tab` in `assets/src/app.css`.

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
- **Theme Settings text:** enter it in the site's default language. Translate it in **WPML → String Translation** (domain `admin_texts_dns_v4_options`). Sample text you haven't changed is translated by the theme files automatically. Strings register with WPML the first time Theme Settings is saved. The fields are listed in `wpml-config.xml`, along with page/product custom fields (translate or copy) and the Leads post type (never translated).
- **Categories and pages:** the theme refers to them by their default-language slug (e.g. `hot-spring-spas`, `contact`). On other languages it uses their translations, via `dns_v4_term()`, `dns_v4_page()` and `dns_v4_tr_id()` in `inc/i18n.php`.
- **Language switcher:** in the top bar and the mobile menu (`template-parts/header/language-switcher.php`). It's hidden when only one language is active.

After changing theme strings, regenerate `languages/dns-theme-v4.pot` (e.g. `wp i18n make-pot . languages/dns-theme-v4.pot --domain=dns-theme-v4`). Then update the `.po` files (Poedit or `msgmerge`) and recompile the `.mo` files.

## Login security

- **A login only works from the connection that logged in.** Staff accounts (anyone who can write posts or manage the shop) are tied to the internet connection (IP address) they logged in from. If someone copies that login to another computer or network, the copied login stops working right away and the person has to log in again. The message on the login screen explains why. The staff member's other devices stay logged in. Shop customers aren't affected, so their carts and accounts keep working when their phone changes networks.
- **Moving to another network means logging in again.** For example, when you take a laptop from the office to home. On IPv6 connections, small address changes within the same home or office network don't log you out. A device that uses both IPv4 and IPv6 (so its address alternates between requests) stays logged in too: the session remembers one address of each kind.
- **Staff stay logged in for 5 years.** You don't need to tick "Remember Me". The login still ends straight away if it's used from another connection, and you can log out any time. The browser cookie renews itself monthly, because browsers delete cookies older than about 400 days. Customers keep WordPress's normal login length.
- **Security plugins can't be switched off.** Wordfence and WP Activity Log have no Deactivate or Delete link; they show "Protected" instead. Any attempt from wp-admin, a bulk action or the API is blocked and reported to DesignStudio. Updating these plugins works as usual. To deactivate one on purpose, use WP-CLI, or add `define( 'DNS_V4_ALLOW_SECURITY_PLUGIN_CHANGES', true );` to `wp-config.php` and remove it afterwards.
- **Only administrators can add scripts to content.** When an editor or author saves a post, widget or comment, `<script>` tags, `<iframe>`s and `onclick`-style code are removed. Normal formatting, images and links are kept. Tracking codes and embeds that need scripts have to be added by an administrator.
- **A password reset logs that account out everywhere.**
- **Login errors don't give hints.** A failed login always says "the username, email address or password is incorrect", so nobody can find out which usernames exist.
- **Usernames stay private.** Visitors can't list the site's users through `?author=1` addresses or the public users API. Author pages still work.
- **XML-RPC is off.** It's an old remote-publishing interface that attackers use to guess passwords. A site that needs it (for example for Jetpack) can turn it back on with `add_filter( 'dns_v4_disable_xmlrpc', '__return_false' );`.
- **Works behind Cloudflare.** The visitor's real IP is only read from Cloudflare's header when the request really comes from Cloudflare, so nobody can fake it. The same real IP is used for the spam limits on the Gravity Forms and Portfolio share forms. For another proxy or load balancer, list its addresses with the `dns_v4_trusted_proxies` filter.
- **Emergency switch:** if a server's IP detection is wrong and staff keep getting logged out, add `define( 'DNS_V4_IP_LOCK', false );` to `wp-config.php`. Each forced logout is also recorded (login IP, new IP, server IP, page) in the `dns_v4_ip_lock_log` option, last 20, to show what the server sees.

Code: `inc/security.php` (session IP lock, long staff logins, protected security plugins, raw HTML for administrators only; `dns_v4_client_ip()` is used for rate limits in `inc/rest.php`, `inc/gravity-forms.php` and `inc/portfolio.php`).

## Theme updates

Sites see **Update available** for the theme (Appearance → Themes and Dashboard → Updates) when a newer release is published on GitHub, and update with one click. Dealer changes live in the child theme and the database, so an update never touches them. WordPress asks GitHub about twice a day; **Dashboard → Updates → Check again** asks right away.

- **Setting the version number:** run `npm run release 4.1.0` (your new number). It checks the number is higher than the last release and any git tag, writes it into `style.css`, `functions.php` (`DNS_V4_VERSION`) and `package.json`, rebuilds the CSS and prints the git steps. It commits and pushes nothing itself. Code: `tools/release.js`.
- **Publishing an update (for us):** in the GitHub repository choose Releases → Draft a new release, make a tag like `v4.1.0` (the same number `npm run release` wrote), write what changed, and publish. Tick "Set as the latest release". Drafts and pre-releases are ignored. A zip named `dsn-theme-v4….zip` attached to the release is used if there is one; otherwise GitHub's own zip of the tag.
- The installer renames GitHub's folder to `dsn-theme-v4` and also writes the release number into `style.css`, as a safety net if the number was forgotten.
- **Switching it off on one site:** add `define( 'DNS_V4_UPDATES', false );` to `wp-config.php`. **Another repository:** define `DNS_V4_UPDATE_REPO` as `owner/name`.
- Nothing about the site is sent to GitHub: only the public release list is read. Code: `inc/updater.php`.

## Update emails

WordPress, plugin and theme auto-update emails are switched off, so dealers don't get an email every time something updates. So are the "new WordPress version available" email and WP Activity Log's weekly summary. Only WordPress's "critical" email still goes out: it means a core update failed and the site may be down. Code: the "Update emails" section of `inc/setup.php`.

## Development

- **Files refresh themselves.** Every stylesheet and script of the theme carries the time its file was last saved, e.g. `app.css?v=1795527367`. Edit a file and its address changes, so visitors' browsers and caching plugins fetch the new one at once; a file you didn't touch keeps its address and stays cached. (It covers the front end, wp-admin and the login page; files from plugins and WordPress are left alone.)
  - **Reading the number:** it is a Unix timestamp (seconds since 1 January 1970, UTC). In the browser console, `new Date( 1795527367 * 1000 )` shows the date and time; in PowerShell, `[DateTimeOffset]::FromUnixTimeSeconds(1795527367).LocalDateTime`; or paste it into any Unix timestamp converter. It should match the file's modified time on disk.

```bash
npm install
npm run build   # or: npm run watch
```

Source: `assets/src/app.css` → `assets/css/app.css`. Behaviour: `assets/js/app.js` (no build step).

### Layout pickers and where settings live

- **Cards per row.** Portfolio, Video Library, Locations and Promotions each have a picture picker on their **Settings** page: *Standard* (three across), *Large* (two across, bigger cards) or *Compact* (four across). The FAQ landing page and the blog already had pickers of their own.
- **Blog settings on the blog page.** Edit the Blog landing page (or the page set as the posts page) and the **Blog settings** box shows the blog layout and *Show the author*. They are the same settings as Posts → Blog settings.
- **Settings screens** have a refreshed look: banner header, softer panels, rounded fields, bigger picture cards with a tick on the chosen one, and a save bar that stays in view.

### Your email address is never shown

The email address you enter under **General** is kept private: it is not printed on any page, in the footer, the showroom pages, the "Talk to our team" block or the search-engine data, so spam collectors can't pick it up. Visitors reach you with the phone number and the forms. The address is still used behind the scenes, for example as the address that gets the "new story" alerts from the Share Your Story page.

### The Hot Tub Finder as a Gravity Form (recommends models)

A Gravity Form can recommend products from its own answers, like the *Find your perfect hot tub in 60 seconds* quiz:

- Make a **Radio Buttons** (or **Drop Down**) field for each question and give the field the CSS class **`dns-v4-pick-collection`** (which collection: Highlife, Limelight, Freeflow…) and/or **`dns-v4-pick-tier`** (what matters: value, advanced, premium, luxury). Turn on **Enable Choice Value** and make each choice's value the **product category slug** (for example `limelight-collection`, `luxury`). Several choices can share a value.
- **Step by step:** put each question on its own page (Gravity Forms **Page** field) for a one-question-at-a-time finder with a progress bar. Add the CSS class **`gfn-auto`** to a single-choice question (and make it required) and it moves to the next step by itself when answered; the last step is the name, email and phone.
- **Suggestions after the submission:** when the visitor sends the form, **Your best matches** (up to three models with photo, collection and a link) appears under the thank-you message. If nothing matches exactly, the closest collection is shown.
- Add a hidden field with the CSS class **`dns-v4-recs`** and the models shown are saved with the entry, so your team sees what the visitor was shown. Fields with the classes `dns-v4-source`, `dns-v4-utm` and `dns-v4-referrer` work as described under *Forms*.
- A ready-made example, **Hot Tub Finder** (five steps: use, people, what matters, timeline, contact), is in this site's Gravity Forms. Use it as the **hero form** on the homepage to open it from the *Find My Perfect Hot Tub, Fast* button, or as any other form.
- This works with the theme's own Gravity Forms renderer (**Forms & Pop-ups → Render Gravity Forms without jQuery**, on by default).

### Theme Settings

The settings screens are under **Theme Settings** in the admin menu (it used to be called *DesignStudio v4 Options*).

- **Explanations sit under the field.** Each setting has a short title; the explanation, example or tip is in small text under the field.
- **Logo size with a live preview.** Under **Header & Footer** there is a slider for the logo size (20–140 px). The preview shows your logo at its real size in the header, on a dark background and on a phone, and changes as you drag the slider or pick another logo.
- **Only what is in use is shown.** Settings for things this site doesn't have are left out automatically: the Shop page when WooCommerce is off, a content type's own **Settings** page (and its box on the landing page) while that type is switched off, the Gravity Forms option when Gravity Forms isn't installed, and so on. Turn a feature on and its settings appear. Nothing you saved is lost when something is hidden.

### Store landing page: the product catalog

Edit the page and find the **Store landing** box. Everything in it is a simple choice: tick boxes, drop-downs and a product search (no product numbers to type).

- **Category pictures:** show or hide the picture tiles at the top (a round picture on a soft glow, the name, the product count and an arrow), and tick which categories they link to (none ticked = your first four main categories).
- **Staff picks:** show or hide a row of featured products. Start typing a product's name, click it to add it (up to 8), click the × on a chip to remove it.
- **Product catalog:** tick which categories shoppers can browse, then switch on or off each tool: **search**, **category tick boxes**, **price slider** and the **2 / 3 / 4 columns buttons**. Pick how many products sit side by side to start with and how many show on each page.

What shoppers get in the catalog:

- **Instant search:** type in the search box and the products update as you type, without reloading the page.
- **Category tick boxes:** tick one or more categories to see products from any of them.
- **Price slider:** one bar with two round handles: drag them to set the lowest and highest price. It goes up to your dearest product (rounded up) and is left out when no product has a price.
- **Columns:** buttons for 2, 3 or 4 products per row (phones always show 2). A shopper's choice is remembered on their device.
- **Page numbers** also change the products in place, and the address always shows the current filters, so a filtered view can be shared or reloaded. Without JavaScript everything still works as a normal form.
- Every product in the chosen categories is listed, including products sold by quote (they have no price).

### Shop and category pages: the same catalog

The main shop page and every category page now look and work exactly like the Store landing page's catalog:

- **Left:** the filter panel with **category tick boxes** (the main categories on the shop page, the sub-categories on a category page) and the **two-handle price slider** (it follows the dearest product in that category and is left out where nothing has a price, such as hot tub categories). A "Need a hand?" card sits under it. On a phone the filters fold into a **Filters** button.
- **Right:** the **search box**, the number of products, **sorting**, the **2 / 3 / 4 columns buttons** and the product grid (hot tub categories keep the "Not sure yet?" quiz card inside the grid).
- Everything updates in place as shoppers type, tick or drag, page numbers included, and the address can be shared. Without JavaScript it works as a normal form with an **Apply filters** button.
- Theme Settings → Shop → *Shop & category pages*: **Top filter bar** puts the same filter panel above the products instead of beside them.

### Page numbers look the same everywhere

Archives, search results, the blog, the shop and the Store Landing page all use one pagination design: round page numbers with the current page filled in and arrow buttons for previous and next.
