=== MenuIsland – Menu Digitale ===
Contributors: menuisland
Tags: restaurant menu, qr code menu, digital menu, allergens, wine list
Requires at least: 6.3
Tested up to: 7.2
Requires PHP: 7.4
Stable tag: 1.0.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Embed your QR digital restaurant menu with EU 1169/2011 allergens, 99+ languages, and wine list via Gutenberg block, shortcode, or sticky button.

== Description ==

**MenuIsland – Menu Digitale** is the official WordPress plugin to connect your interactive **MenuIsland** digital restaurant menu to your WordPress site in under 60 seconds — replacing slow, unreadable PDF menus with a fast, mobile-first dining experience.

Update dishes, prices, daily specials, and availability directly from your phone on MenuIsland, and your WordPress menu page updates **automatically in real time**, staying perfectly synchronized with your table QR codes.

= WordPress Plugin Features =

* **Native Gutenberg Block ("MenuIsland Digital Menu"):** Insert and customize your restaurant menu directly inside the WordPress block editor with zero code.
* **Flexible `[menuisland_menu]` Shortcode:** Works seamlessly with every WordPress theme and page builder including Elementor, Divi, Bricks, WPBakery, Oxygen, Beaver Builder, Astra, Kadence, and GeneratePress.
* **Two Display Modes:**
  * **Responsive Embed:** Embed your interactive menu directly inside any WordPress page with native `loading="lazy"` and a full-screen link.
  * **Branded CTA Card:** Display a clean call-to-action card with custom title, subtitle, and brand accent color button.
* **Optional Sticky Floating Button:** Enable a discreet floating "View Menu" button (bottom-right or bottom-left, all devices or mobile-only) so visitors can open your menu from any page on your site.
* **Built for Core Web Vitals & Speed:** Zero frontend JavaScript libraries and less than 3 KB of CSS loaded on demand only where the menu or floating button is active.

= Built for Every Food & Hospitality Business =

* **Restaurants, Trattorias & Bistros:** Keep daily menus and seasonal dishes current without re-uploading PDF files.
* **Pizzerias & Pubs:** Showcase dough types, toppings, craft beers, and clear allergen filters.
* **Wine Bars & Wineries:** Present a structured digital wine list with vintage, winery, grape variety, and ABV.
* **Cafes, Bakeries & Gelaterias:** Mobile-ready breakfast, pastry, gelato, and cocktail menus.
* **Hotels, Resorts & Agritourisms:** Automatic multilingual menus for international guests and travelers.

= What Your MenuIsland Digital Menu Includes =

* **Interactive EU 1169/2011 Allergen Filter:** Guests can filter safe dishes across all 14 mandatory European allergens in one tap.
* **Automatic Translation in 99+ Languages:** Reach tourists and international diners effortlessly.
* **AI Menu Importer from PDF or Photo:** Turn an existing printed or PDF menu into a structured digital menu in minutes.
* **Digital Wine List & Google Review Booster:** Grow 5-star Google reviews directly from your menu experience.
* **No Mandatory Monthly Subscription:** Start with a 14-day free trial (no credit card required), followed by a one-time lifetime base license (€300 VAT included) on MenuIsland. An optional Exclusive add-on subscription is available for extra features such as the Digital Wine List and Google Review Booster.

= External Service Disclosure =

This plugin connects your WordPress site to your restaurant's hosted menu page on **MenuIsland** (`https://<your-slug>.menuisland.it`) via an embedded `<iframe>` or direct link configured by the site administrator. No visitor personal data is transmitted by this plugin to MenuIsland unless a visitor views the embedded menu or clicks the menu link.

* Service website: [https://menuisland.it](https://menuisland.it)
* Free trial & account registration: [https://menuisland.it/register](https://menuisland.it/register)
* Terms of Service: [https://menuisland.it/terms](https://menuisland.it/terms)
* Privacy Policy: [https://menuisland.it/privacy](https://menuisland.it/privacy)

== Installation ==

1. Install the plugin from the WordPress Plugin Directory or upload `menuisland-menu-digitale.zip` via **Plugins → Add New → Upload Plugin**.
2. Activate the plugin from the **Plugins** screen in WordPress.
3. Go to **Settings → MenuIsland** and enter your restaurant subdomain slug (for example, `trattoria-bella-vista`) or full menu URL (`https://trattoria-bella-vista.menuisland.it`).
4. Add the **MenuIsland** Gutenberg block or place the `[menuisland_menu]` shortcode on your menu page.
5. (Optional) Enable the **Sticky Floating Button** in settings to give guests one-tap access to your menu across the entire site.

== Frequently Asked Questions ==

= Do I need a MenuIsland account to use this plugin? =

Yes. This plugin displays your hosted `*.menuisland.it` digital menu inside WordPress. You can create a menu in minutes (including AI import from your existing PDF) with a **14-day free trial and no credit card required** at [menuisland.it](https://menuisland.it/register).

= Does this plugin work with Elementor, Divi, Bricks, and other page builders? =

Yes. Simply add a **Shortcode** or Text widget inside your preferred page builder and paste `[menuisland_menu]`. You can also turn on the global sticky floating button from **Settings → MenuIsland** regardless of your theme or page builder.

= Can I customize the shortcode per page or display multiple locations? =

Yes. The shortcode automatically inherits your global settings from **Settings → MenuIsland**, and you can override any parameter per page (ideal for multi-location restaurants or a separate wine list):
* `[menuisland_menu]`
* `[menuisland_menu slug="bella-vista" mode="embed" height="900"]`
* `[menuisland_menu mode="card" title="Explore Our Menu" subtitle="Allergens & 99+ languages" button_text="View Menu" color="#9d4300"]`

= Does it support EU 1169/2011 allergen compliance? =

Yes. Menus hosted on MenuIsland include all 14 mandatory EU 1169/2011 allergens with clear icons on every dish and an interactive guest filter.

= Will this plugin slow down my WordPress website? =

No. The plugin loads zero JavaScript files on the frontend and enqueues a lightweight stylesheet (under 3 KB) only on pages where the block, shortcode, or floating button is rendered. Embedded iframes use native `loading="lazy"`.

= Is this plugin free? =

Yes. The WordPress plugin is 100% free and open source under GPLv2 or later. Connecting it requires a MenuIsland account, which includes a 14-day free trial with no credit card required and a one-time lifetime base license (€300 VAT included, no recurring monthly fees). An optional Exclusive add-on subscription is available if you want extra features like the Digital Wine List or Google Review Booster, and cancelling it never disables your lifetime base license.

== Screenshots ==

1. Settings → MenuIsland admin screen to connect your subdomain, choose Embed or Card mode, and configure the floating button.
2. Native Gutenberg block with sidebar display controls inside the WordPress block editor.
3. Responsive embedded digital menu on mobile with EU 1169/2011 allergen filter and 99+ language selector.
4. Customizable sticky floating "View Menu" button styled with your brand accent color.

== Changelog ==

= 1.0.0 =
* Initial release: Settings → MenuIsland configuration screen, `[menuisland_menu]` shortcode, native Gutenberg block (`apiVersion` 3), and optional sticky floating menu button.
