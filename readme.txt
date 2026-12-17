=== LucideSEO ===
Contributors: lucideseo
Tags: seo, ai seo, structured data, schema, publishing
Requires at least: 6.0
Tested up to: 7.2
Requires PHP: 7.4
Stable tag: 1.0.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Publish pages from LucideSEO to WordPress with their SEO title, description and structured data in place.

== Description ==

[LucideSEO](https://lucideseo.com) finds the Google searches and AI questions your buyers ask, writes pages that answer them, and tracks how often ChatGPT, Claude and Gemini mention you. When you approve a page, LucideSEO can publish it to your WordPress site.

This plugin makes sure each page LucideSEO publishes keeps its SEO settings:

* **Works with your SEO plugin.** If you use Yoast SEO, Rank Math or SEOPress, LucideSEO fills in that plugin's SEO title and description for each page. You see them in the plugin's own box and can change them any time.
* **Works without one.** If you don't use an SEO plugin, LucideSEO adds the SEO title, meta description and structured data (JSON-LD) to each page it publishes.
* **Shows your connection.** Settings → LucideSEO shows whether LucideSEO is connected and what it does on your site.

The plugin only touches pages LucideSEO publishes. Your other pages and settings stay as they are.

= What you need =

A LucideSEO account. Plans are paid, with a 5-day trial. You connect your site in LucideSEO under Settings → Publishing, then approve LucideSEO on WordPress's own approval screen. There's no password to copy.

= External services =

This plugin works with the LucideSEO service, but the plugin itself never sends data anywhere and makes no outside requests.

LucideSEO's servers connect to your site through the WordPress REST API, using the Application Password you approve when you connect. LucideSEO uses it to:

* publish and update the pages you approve, with their SEO title, description and structured data;
* read the status at `/wp-json/lucideseo/v1/status` (plugin version and which SEO plugin is active), so publishing is set up for your site.

You can stop this at any time by revoking the "LucideSEO" Application Password under Users → Profile.

LucideSEO is run by LucideSEO. [Terms of service](https://lucideseo.com/terms/) and [privacy policy](https://lucideseo.com/privacy/).

= Source code =

The full source is public on GitHub: [github.com/lucideseo/wordpress-plugin](https://github.com/lucideseo/wordpress-plugin).

== Installation ==

1. Install and activate LucideSEO from Plugins → Add New.
2. Go to Settings → LucideSEO and click Connect in LucideSEO.
3. In LucideSEO, check your site's address and click Connect with WordPress.
4. Approve LucideSEO on the WordPress screen that opens. You're sent back to LucideSEO, connected.

== Frequently Asked Questions ==

= Do I need an SEO plugin? =

No. Without one, LucideSEO adds the SEO title, description and structured data itself. With Yoast SEO, Rank Math or SEOPress, it fills in that plugin's fields instead, so you never get two sets of tags.

= Which SEO plugins work? =

Yoast SEO, Rank Math and SEOPress. If you use another SEO plugin, LucideSEO still publishes your pages, but they use that plugin's default title and description.

= Does the plugin slow down my site? =

No. It adds a few lines to the head of pages LucideSEO published, and nothing anywhere else. It loads no scripts or styles on your pages.

= Will LucideSEO change pages I wrote myself? =

No. LucideSEO only updates pages it published. If a page with the same address already exists, LucideSEO stops and tells you instead of replacing it.

= What happens if I delete the plugin? =

Pages LucideSEO published stay published. Titles and descriptions already saved in your SEO plugin stay there. The plugin removes its own saved fields.

== Screenshots ==

1. Settings → LucideSEO when the site is connected.
2. WordPress's approval screen when you connect LucideSEO.
3. A page published by LucideSEO, with its SEO title and description in Yoast SEO.

== Changelog ==

= 1.0.0 =
* First release: SEO title and description for Yoast SEO, Rank Math and SEOPress; title, description and structured data on sites without an SEO plugin; status endpoint; Settings → LucideSEO.
