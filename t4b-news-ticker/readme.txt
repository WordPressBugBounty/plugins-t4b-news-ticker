=== T4B News Ticker - Responsive News Scroller, Slider, and Animations ===
Contributors: realwebcare
Tags: news ticker, scroll, ticker, breaking news, elementor
Requires at least: 6.0
Tested up to: 7.2
Stable Tag: 1.5.0
Requires PHP: 7.4
Donate link: https://item.realwebcare.com/checkout/buy/d18dfcb8-ea0d-40f6-ac66-c495d7c45f86
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html


Add breaking news, posts, or custom text with a fast WordPress news ticker. 4 animations, Gutenberg block, Elementor widget, and shortcode.

== Description ==

### Add a Clean Scrolling News Ticker to WordPress
**T4B News Ticker** lets you put a breaking news bar, site announcement, or scrolling post list anywhere on your WordPress site without slowing down your pages. Pick from four animations: fade, slide, ticker, and scroll.

Scripts and styles only load on pages that actually display the ticker, so the rest of your site stays light.

[FREE VERSION DEMO](https://www.realwebcare.com/demo/t4b-news-ticker-responsive-news-scroller-slider-and-animations/) | [PRO VERSION DEMO](https://www.realwebcare.com/demo/?product_id=t4b-news-ticker-pro) | [EXPLORE PRO](https://www.realwebcare.com/item/wp-news-ticker-t4b-news-ticker-pro-dynamic-scrolling-plugin/) | [TEST DRIVE PRO](https://sandbox.realwebcare.com/sandbox-demo-creator-t4b-news-ticker/)

= Watch Free Version Video Walkthrough =
https://youtu.be/CX72IvU51SY

### Works with Gutenberg, Elementor, and Shortcodes
You no longer have to copy and paste a shortcode every time. Add your news ticker the way you already build pages:

* **Gutenberg Block:** Insert the T4B News Ticker block right inside the WordPress editor.
* **Elementor Widget:** Drag and drop the T4B News Ticker widget onto any Elementor page. It only loads when Elementor is active, so there is no extra weight on sites without Elementor.
* **Shortcode:** Still prefer shortcodes or theme templates? Use `[t4b-ticker]` anywhere.

Change the ticker title right from the block or widget sidebar. When your content comes from categories or tags, you can also adjust the post order, sorting, and post limit directly in the sidebar.

### Choose What Shows in the Ticker
Show your latest posts from a specific category or tag, or write your own custom text lines with links right in the dashboard. It works well for breaking news, sales alerts, event notices, or featured blog posts.

### Key Features
* **Fast Setup:** Get a horizontal news scroller running in minutes.
* **4 Animation Effects:** Fade, slide, ticker, and scroll styles.
* **3 Content Options:** Latest posts by category, posts by tag, or custom text with links.
* **Gutenberg, Elementor, and Shortcode:** Use the block, widget, or `[t4b-ticker]` shortcode.
* **Multiple Placements Per Page:** Show the ticker more than once on the same page without ID conflicts.
* **Speed and Order Controls:** Set scrolling speed, pause delay, post count, and post order (including random).
* **Keyboard-Friendly Controls:** Visitors can pause, play, or jump between items in scroll mode, with SVG icons and reduced-motion support.
* **Smart Asset Loading:** CSS and JS load only on pages that show the ticker.

### Want More Options? Check Out T4B News Ticker Pro
> If you need custom styling, more than one saved ticker, or external feeds, **T4B News Ticker Pro** covers that.
>
> * 12 ready-to-use design templates and custom color and font options.
> * 7 animation effects, including continuous looping scroll without gaps.
> * Pull headlines from RSS feeds or JSON sources.
> * Build and show multiple different saved tickers across your site.
> * One-click ticker duplication, plus export and import between sites.
> * Full Right-to-Left (RTL) language support.
>
> [Explore T4B News Ticker Pro](https://www.realwebcare.com/item/wp-news-ticker-t4b-news-ticker-pro-dynamic-scrolling-plugin/)

[Watch the Pro Walkthrough](https://www.youtube.com/watch?v=IR-K0KuQ8Fc)


== Installation ==
T4B News Ticker can be installed in two convenient ways: manually or directly from the WordPress plugin directory.

**Manual Installation:**
1. Log in to your WordPress admin dashboard.
2. Navigate to "Plugins" in the left menu and click "Add New."
3. Click "Upload Plugin" and choose the t4b-news-ticker.zip file. Click "Install Now."
4. Once installed, activate the plugin.
5. Configure the ticker settings under "T4B Ticker" in the WordPress admin menu.

**Installation from WordPress Plugin Directory:**
1. Log in to your WordPress admin dashboard.
2. In the left menu, click "Plugins," then select "Add New."
3. In the search field, type "T4B News Ticker" and press Enter.
4. Locate the plugin in the search results and click the "Install Now" button.
5. After installation, activate the plugin.
6. Configure the ticker settings under "T4B Ticker" in the WordPress admin menu.


== Upgrade Notice ==

= 1.5.0 =
* Security fixes, WordPress 7.2 and PHP 8.3 to 8.6 compatibility updates, a new Gutenberg block, a basic Elementor widget, and accessibility improvements.

= 1.4.5 =
* Important maintenance update: removed outdated legacy migration routine to prevent unintended settings reset after updates and preserve custom ticker text.

== Changelog ==

= 1.5.0 (20 December, 2026) =
* `Added:` Basic Gutenberg block and Elementor widget (Elementor support loads only when Elementor is active).
* `Improved:` Scripts and styles now load only on pages that actually show the ticker.
* `Improved:` Multiple tickers can now sit on the same page without ID conflicts.
* `Improved:` Better accessibility with keyboard-friendly SVG scroll buttons, ARIA labels, and reduced-motion support.
* `Improved:` Updated admin menu icon, clipboard copy for the shortcode, and cleaner jQuery code for WordPress 7.2.
* `Fixed:` Several security, sanitization, output escaping, and PHP 8.3+ compatibility issues.
* `Fixed:` Review notice timing bug, broken target="_blank" link attribute, and output buffering when the ticker is hidden.

= 1.4.5 (9 May, 2026) =
* `Fixed:` Removed outdated one-time migration execution from plugin load process to prevent custom text and content settings from being overwritten during updates.
* `Improved:` Preserved existing saved ticker options reliably across version updates without changing ticker runtime behavior.
* Ensure scripts and styles only load on the plugin's own admin pages.

= 1.4.4 (7 March, 2026) =
* `Fixed:` Resolved an issue where settings admin links did not work due to JavaScript localStorage key conflict with other plugins like Elementor or Astra.
* `Fixed:` A minor JS issue.

= 1.4.3 (16 November, 2025) =
* `Improved:` Backend CSS for a cleaner and more professional look.
* `Added:` Guidance on how to add the ticker shortcode to all pages.
* `Tested:` Full compatibility with WordPress 6.8.3.
* `Routine:` General maintenance and minor enhancements.

= 1.4.2 (30 May, 2025) =
* `Improved:` Inline script handling to ensure reliable initialization across all themes.
* `Fixed:` An issue where the ticker might not initialize if shortcode rendering occurred after script registration.
* `Enhanced:` Compatibility with WordPress default themes by adjusting script registration and fallback handlers.

= 1.4.1 (25 May, 2025) =
* Fixed news ticker not initializing in block themes like Twenty Twenty-Four and Twenty Twenty-Five, ensuring reliable animation.
* Optimized script/style enqueuing to load only when shortcode is used.
* Fixed settings validation and sidebar return type.

= 1.4.0 (10 February, 2025) =
* Major update with complete Object-Oriented Programming (OOP) implementation.
* Added `rand` option in post order settings to display content randomly.
* Added option to remove plugin settings from the database on uninstallation.
* Introduced maximum length setting for ticker content.
* Ensured full compliance with WordPress coding standards.
* Moved the News Ticker settings from `Settings >> Ticker Settings` to the `T4B Ticker` menu in the main WordPress admin.
* Improved the admin interface for a more modern and user-friendly experience.
* Added a Help page with plugin features and usage instructions.

= 1.3.4 (31 January, 2025) =
* Added option to disable the ticker on tag/category archive pages via plugin settings.
* Refined the conditional logic for showing the ticker on the homepage and category/tag pages for better control over where the ticker appears.

= 1.3.3 (13 December, 2024) =
* Fixed issue with ticker display logic when "Show in Homepage only" option is enabled.
* Resolved issue where ticker was not displaying on tag and category archive pages (reported by client David).

= 1.3.2 (1 December, 2024) =  
* Updated code to meet WordPress coding standards.
* Fixed a minor CSS issue.

= 1.3.1 (31 July, 2024) =
* Fixed a small bug
* Make compatible with WP version 6.6.1

= 1.3 (8 May, 2024) =
* Fixed few URL related bugs 
* Make compatible with WP version 6.5.2

= 1.2.9 (23 November, 2023) =
* 12th release.
* Fixed full width issue for slide, fade and ticker typography effect.
* Fixed the issue of Internationalization.
* Modified the Text domain with the plugin's slug.
* Improved the translation escaping process.

= 1.2.8 (15 August, 2023) =
* 11th release.
* Introducing new feature: Control ticker scrolling using pause, play, next, and prev buttons.
* Addressed ticker scrolling JavaScript bug.
* Ensured compatibility with the latest WordPress version (6.3).

= 1.2.7 (11 February, 2023) =
* 10th release.
* Full width issue for fade, slide or ticker animation effect are solved.
* Make compatible with the latest version of WordPress.

= 1.2.6 (15 August, 2022) =
* 9th release.
* Fixed the loading time of the scrolling information.

= 1.2.5 (17 December, 2021) =
* 8th release.
* Fixed a jQuery bug

= 1.2.4 (20 July, 2021) =
* 7th release.
* Fixed 10 seconds Gap between Loops
* Fixed wrap text issue in slide and fade animation

= 1.2.3 (12 August, 2020) =
* 6th release.
* Fixed some jQuery issues to make compatible with WP 5.5

= 1.2.2 (12 February, 2020) = 
* 5th release.
* Open in new tab option added.
* Fixed some bugs.

= 1.2.1 (17 June, 2019) = 
* 4th release.
* Increased ticker height.
* Released the pro version.

= 1.2 (22 May, 2019) = 
* 3rd release.
* Change the option page structure to make it more user friendly.
* Post order and order by added.

= 1.1 (9 October, 2018) = 
* 2nd release.
* Make the plugin compatible with the latest WordPress version.
* Fixed some bugs.

= 1.0 (29 December, 2014) = 
* 1st release.


== Frequently Asked Questions ==

= Does T4B News Ticker work with Gutenberg and Elementor? =
Yes. Version 1.5.0 includes a Gutenberg block and a basic Elementor widget. Both pull your design, animation, and content source from the T4B Ticker settings page, and you can override the title (plus post order and limit for category or tag tickers) in the sidebar. The Elementor widget only loads when Elementor is active.

= What types of content can I display in the ticker? =
You can show posts from a specific category or tag, or enter custom text with links using the WordPress editor inside plugin settings.

= How do I change the ticker's look or animation speed? =
From the T4B Ticker settings page, you can pick one of four animations (fade, slide, ticker, or scroll) and adjust scrolling speed and fade delay. Color, font, and template options are available in the Pro version.

= How do I use the shortcode? =
Paste `[t4b-ticker]` into any post, page, widget area, or theme file using `do_shortcode('[t4b-ticker]')`. You can also use the Gutenberg block or Elementor widget instead.

= Does it support Right-to-Left (RTL) languages? =
RTL support is available in T4B News Ticker Pro.

= Can I load news from RSS feeds or JSON? =
Yes, RSS feed and JSON sources are available in the Pro version.

= What should I do if the ticker does not show up? =
Make sure the plugin is active and the ticker is turned on under T4B Ticker settings. If it is set to show on the homepage only, it will not appear on inner pages. If it still looks off, test for a theme or plugin conflict, or post in the [WordPress.org support forum](https://wordpress.org/support/plugin/t4b-news-ticker/).


= Credits =

* jQuery liScroll
* jQuery News Ticker
* Developed By: [Realwebcare](https://www.realwebcare.com/)
* [Facebook Page](https://www.facebook.com/realwebcare/)


== License ==

    This program is free software; you can redistribute it and/or modify
    it under the terms of the GNU General Public License as published by
    the Free Software Foundation; either version 2 of the License, or
    (at your option) any later version.

    This program is distributed in the hope that it will be useful,
    but WITHOUT ANY WARRANTY; without even the implied warranty of
    MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
    GNU General Public License for more details.

    You should have received a copy of the GNU General Public License
    along with this program; if not, write to the Free Software
    Foundation, Inc., 51 Franklin St, Fifth Floor, Boston, MA  02110-1301  USA


== Screenshots ==
1. T4B News Ticker Demo.
2. T4B News Ticker General Settings Tab.
3. T4B News Ticker Content Settings Tab.
4. T4B News Ticker Content Settings Using Custom Texts.
5. T4B News Ticker Advance Settings Tab.