# Psychetherapy website

Refreshed WordPress theme for [psychetherapy.co.uk](https://psychetherapy.co.uk).

- `psychetherapy-theme/`: the theme (classic PHP theme, no build step).
- Design mockup: see the project thread.

## What the theme adds

- Booking-first homepage: free consultation call to action in the top bar, header, hero, service cards and closing band.
- Prices on the homepage (counselling, Reiki, packages), set in the Customizer.
- Location shown in the hero, footer and Google structured data (`ProfessionalService` JSON-LD) once a town is set.
- Crisis notice (Samaritans, NHS 111, 999) in the footer of every page.
- One `<h1>` per page, alt text on theme images, skip link, keyboard-friendly mobile menu, 4.5:1 text contrast.
- Lightweight: no jQuery or page builder needed for the theme itself; Google Fonts are the only external request.
- Elementor pages keep working: pages built with Elementor render full width without a duplicate title.

## Installing on the live site

1. **Back up first** (SiteGround › Site Tools › Backups) and ideally try it on a SiteGround **staging** copy.
2. Zip the `psychetherapy-theme` folder (or use the ready-made zip) and upload it in
   *Appearance › Themes › Add New › Upload Theme*, then **Live Preview** before activating.
3. If Elementor Pro **Theme Builder** header/footer templates exist (*Templates › Theme Builder*),
   turn off their display conditions, or they will replace the new header and footer.
4. Fill in *Appearance › Customize › Psychetherapy details* (town, booking link, prices, NCPS number, photos).
5. Assign the main menu, check *Appearance › Widgets* (the optional "Footer extra" area may pick up old widgets) and clear the cache in SiteGround Optimizer.

Rollback: re-activate the previous theme (Hello Elementor) in *Appearance › Themes*. Nothing in the database is changed by this theme except its own Customizer settings.

## Local testing

Tested on WordPress 6.7 (SQLite) with PHP 8.3: homepage, pages, blog, single post, search, category and 404 templates render with no PHP warnings, at desktop and phone widths.
