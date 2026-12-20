# Psychetherapy website

Refreshed WordPress theme for [psychetherapy.co.uk](https://psychetherapy.co.uk).

- The repository root is the theme itself (classic PHP theme, no build step). Clone or download it into `wp-content/themes/psychetherapy/`.
- Design mockup: see the project thread.

## Look and content

Keeps the current site's palette (charcoal `#4a3f41`, dusty pink `#cd9c9b`, footer `#343233`), logo, photos,
benefit icons, headline ("Nurturing Minds & Healing Hearts"), Suki's introduction and signature, and the
benefits of counselling / Reiki sections. Images are read from the site's existing media library, so nothing
needs re-uploading. Copy, prices and the benefit lists are editable in the Customizer.

Three Reiki benefit lines were softened to avoid medical claims (UK CAP Code): "Boosts the body's natural healing
abilities", "Alleviates pain and discomfort" and "Strengthens the immune system and aids detoxification". The
originals can be put back under *Customize › Psychetherapy details › Homepage*.

## What the theme adds

- Booking-first homepage: free consultation call to action in the top bar, header, hero, service cards and closing band.
- Prices on the homepage (counselling, Reiki, packages), set in the Customizer.
- Location shown in the hero, footer and Google structured data (`ProfessionalService` JSON-LD) once a town is set.
- Crisis notice (Samaritans, NHS 111, 999) in the footer of every page.
- One `<h1>` per page, alt text on theme images, skip link, keyboard-friendly mobile menu, 4.5:1 text contrast.
- Lightweight: no jQuery or page builder needed for the theme itself; Google Fonts are the only external request.
- Elementor pages keep working: pages built with Elementor render full width without a duplicate title.

## Services

Services live under *Services* in the WordPress admin (title, text, excerpt, featured image and a Session details box for price, length, where, payment and notes). Archive: `/services/`, single: `/services/{name}/`. On first activation the theme adds Counselling and Reiki Healing using the current site's wording. The theme 301-redirects the old `/my-services/`, `/counselling/` and `/reiki-healing/` pages to the new URLs (turn off in Customizer › Psychetherapy details › Booking & prices). Set-up also re-runs automatically whenever the theme version changes, so a `git pull` is enough.

## Business details from plugins

The theme reads the **Business Details** plugin (stuartcorns23/WordpressPluginBusinessDetails) first: address, phone (or mobile if no phone), email, WhatsApp (from a UK mobile), opening hours (summarised, e.g. "Mon–Fri 9am–5pm · Sat 10am–2pm"), Facebook, Instagram and, when Google reviews are set up, the rating line. Its hours and all social profiles also go into the homepage schema, and the plugin's own schema is left off the homepage so Google doesn't see the business twice.

Then, if Yoast SEO (*Settings › Site representation*: organisation phone and email, Facebook and other profiles) or Yoast Local SEO (address, phone, email) has a detail filled in, the theme uses it everywhere (header, footer, contact page, schema). Anything missing falls back to *Customizer › Psychetherapy details*. Untick *Use business details from my SEO plugin* there to ignore the plugins.

## FAQs

Questions live under *FAQs* in the admin: the title is the question, the content is the answer, *Order* sets the position and *Topics* group them. The page with slug `faqs` (or any page using the *FAQs* template) lists every topic as accordions with FAQPage structured data. A topic whose slug matches a service (`counselling`, `reiki-healing`) also shows its questions on that service page.

## Installing on the live site

1. **Back up first** (SiteGround › Site Tools › Backups) and ideally try it on a SiteGround **staging** copy.
2. Download the repo as a zip (GitHub › Code › Download ZIP) or use the ready-made zip and upload it in
   *Appearance › Themes › Add New › Upload Theme*, then **Live Preview** before activating.
3. If Elementor Pro **Theme Builder** header/footer templates exist (*Templates › Theme Builder*),
   turn off their display conditions, or they will replace the new header and footer.
4. Fill in *Appearance › Customize › Psychetherapy details* (town, booking link, prices, NCPS number, photos).
5. Assign the main menu, check *Appearance › Widgets* (the optional "Footer extra" area may pick up old widgets) and clear the cache in SiteGround Optimizer.

Rollback: re-activate the previous theme (Hello Elementor) in *Appearance › Themes*. Nothing in the database is changed by this theme except its own Customizer settings.

## Local testing

Tested on WordPress 6.7 (SQLite) with PHP 8.3: homepage, pages, blog, single post, search, category and 404 templates render with no PHP warnings, at desktop and phone widths.
