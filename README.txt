=== Auto Refresh Post & Page ===
Contributors: cubixsol
Tags: auto refresh, page refresh, post refresh, countdown timer, ajax refresh
Requires at least: 5.8
Tested up to: 6.8
Requires PHP: 7.4
Stable tag: 2.0.0
License: GPLv2 or later
License URI: http://www.gnu.org/licenses/gpl-2.0.txt

Automatically refresh posts and pages on a schedule — full reload or smart AJAX refresh, with a countdown timer, role exemptions and smart pausing.

== Description ==

Auto Refresh Post & Page keeps your content fresh without visitors lifting a finger. Perfect for live blogs, score boards, dashboards, auction listings, stock tickers, queue displays and any page that changes frequently.

Version 2.0 is a complete rebuild with a modern settings dashboard and a set of features designed for real-world sites:

**Dual refresh modes**

* **Full Page Reload** — the classic, works everywhere.
* **Smart Content Refresh (AJAX)** — fetches the page in the background and swaps only the container you choose (e.g. `#main-content`). No flicker, no scroll jump. Falls back to a full reload automatically if the target can't be found.

**Visual countdown timer**

* Optional progress bar (top or bottom of the page) or a floating circular widget.
* Pick your own accent color and label.

**Smart pausing**

* Pauses while a visitor is typing in a form or hovering the content area, so you never refresh someone mid-comment.
* Pauses in hidden browser tabs and resumes on return.
* Append `?no_refresh=true` to any URL to disable refreshing for that visit.

**User role exemptions**

* Exclude Administrators, Editors or any role from being refreshed so nobody's work gets interrupted.

**Granular rules**

* Global rules per post type with second/minute/hour intervals.
* Per-post overrides (custom interval, custom mode, or disable entirely) right in the post editor.
* A flexible shortcode for local control:

`[auto_refresh interval="30" mode="ajax" target="#main-content" show_timer="true" style="circle" color="#45c4bc"]`

**Built for production**

* Nonce and capability checks on every write operation.
* All input sanitized, all output escaped.
* Settings from version 1.x are migrated automatically.
* Clean uninstall — removes its own options and post meta.

== Installation ==

1. Install through the WordPress plugin directory, or upload the files to `/wp-content/plugins/`.
2. Activate the plugin through the 'Plugins' menu.
3. Open **Auto Refresh** in the admin menu.
4. Enable the post types you want, set an interval, and save.
5. (Optional) Fine-tune individual posts from the "Auto Refresh Post & Page" box in the post editor.

== Frequently Asked Questions ==

= What does AJAX mode do exactly? =

Instead of reloading the whole page, the plugin fetches the current URL in the background, extracts the element matching your CSS selector from the fresh copy, and swaps it into the live page. Scroll position is preserved and there is no white flash.

= What happens if my selector doesn't match anything? =

The plugin falls back to a normal full page reload, so refreshing never silently breaks.

= Can I stop the page refreshing while I edit content? =

Yes, two ways: add your role to the exemption list in **Refresh Behavior**, or append `?no_refresh=true` to the URL.

= Will my old (1.x) settings survive the update? =

Yes. Post-type rules and per-post intervals from 1.x are migrated automatically the first time 2.0 runs.

= Is there a minimum interval? =

Yes — 2 seconds. Sub-2-second refresh loops can lock up a browser, so shorter values are raised to 2 seconds automatically.

= Does the plugin work with caching plugins? =

Full reload mode works with any cache. AJAX mode adds a cache-busting parameter to the background request so visitors receive fresh content even behind a page cache.

== Screenshots ==

1. Modern settings dashboard with post type rules.
2. Refresh Behavior tab — dual modes, role exemptions and smart pausing.
3. Design tab — countdown timer with live preview.
4. Front-end circular countdown widget.

== Changelog ==

= 2.0.0 =
* Complete rebuild with a modern, tabbed settings dashboard.
* New: Smart Content Refresh (AJAX) mode — swap a single container instead of reloading the page.
* New: front-end countdown timer (progress bar or circular widget) with custom color and position.
* New: user role exemptions.
* New: smart pausing — while typing, while hovering content, and in hidden tabs.
* New: `?no_refresh=true` URL bypass.
* New: `[auto_refresh]` shortcode with interval, mode, target, timer style, color and label attributes.
* New: per-post overrides — custom interval, custom mode, or disable per post.
* New: automatic migration of all 1.x settings.
* Fixed: removed heavy database writes that ran on every front-end page view.
* Fixed: mass post-meta updates on every page load replaced with runtime rule resolution.
* Security: nonce + capability checks on every save; deep sanitization of all settings; escaped output everywhere.
* Clean uninstall including legacy 1.x data.

= 1.0.2 =
* Added a user role select field per post type.
* Added a Last Refreshed column.

= 1.0.1 =
* Added time unit select field (Hours, Minutes, Seconds).

== Upgrade Notice ==

= 2.0.0 =
Major upgrade: new dashboard, AJAX refresh mode, countdown timer, role exemptions and smart pausing. Your 1.x settings are migrated automatically.
