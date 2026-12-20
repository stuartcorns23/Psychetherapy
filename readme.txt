=== Psychetherapy ===
Requires at least: 6.4
Tested up to: 7.2
Requires PHP: 7.4
License: GPLv2 or later

A calm, accessible theme for Psychetherapy counselling and Reiki.

== Setting up ==

1. Appearance › Customize › Psychetherapy details: add your town, booking link, prices,
   NCPS number and photos. Booking buttons go to the Contact page until a booking link is set.
2. Appearance › Menus: assign a menu to "Main menu" (optional; a sensible menu shows until you do).
3. Settings › Reading: homepage = a static page, posts page = "Our Blog".
4. Pages built with Elementor keep their Elementor layout. The homepage is drawn by the theme.

== Images ==

Until you choose others in the Customizer, the theme uses the images already in your media library
from the current site: logo, white footer logo, therapy room photo, watercolour wash, Suki's portrait,
signature and the benefit icons (wp-content/uploads/2023-2025). Any that are missing are skipped.

== Changelog ==

= 1.7.0 =
* Reads business details from the Business Details plugin first: address, phone (or mobile), email, WhatsApp (from the mobile), opening hours, Facebook/Instagram and the Google rating line. Hours and all social profiles are added to the homepage schema, and the plugin's own schema is skipped on the homepage to avoid duplicates.

= 1.6.0 =
* Business details (phone, email, address, Facebook and Instagram) are read from Yoast SEO's Site representation settings and Yoast Local SEO when filled in there, with the Customizer as the fallback. Toggle under Customizer › Psychetherapy details › Location & contact.

= 1.5.0 =
* FAQs: editable questions under Dashboard › FAQs, grouped by topic, on a new FAQs page layout (topic links, accordions, FAQPage structured data) and under matching service pages. Starting questions are added once.
* Theme updates now run their set-up automatically (fixes /services/ showing "page not found" after updating without re-activating).
* Old Our Services, Counselling and Reiki Healing pages redirect (301) to the new Services pages; switch off under Customizer › Psychetherapy details › Booking & prices.

= 1.4.0 =
* Services content type with archive (/services/) and single pages (/services/counselling/ etc.), session-detail fields, and Counselling and Reiki Healing added on activation from the current site's content.
* Slim hero band on inner pages (contact, blog, services, standard pages).
* Fix: tablet menu width rule no longer squeezes the desktop menu.

= 1.3.0 =
* New Contact page layout (page slug "contact"): call / WhatsApp / email tiles, built-in contact form with spam protection that emails the practice, opening hours, booking card and crisis support.
* Desktop header no longer wraps onto several lines.

= 1.2.0 =
* Logo capped at 240px wide on desktop (180px on phones).
* Slide-in menu from the right: full screen on phones, 50% wide on tablets in portrait, 33% in landscape.

= 1.1.0 =
* Brought back the original site's palette, logo, photos, icons, headline and copy.
* "Benefits of counselling" and "Benefits of Reiki" bands, Meet Suki with signature.
* Phone layout tidied: photo first, full-width buttons, two-column benefit icons, tighter spacing.


= 1.0.0 =
* First release.
