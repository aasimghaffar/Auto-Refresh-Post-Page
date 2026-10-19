=== Auto Refresh Post & Page ===
Contributors: cubixsol
Tags: auto refresh, page refresh, post refresh, countdown timer, ajax refresh
Requires at least: 5.8
Tested up to: 7.0
Requires PHP: 7.4
Stable tag: 2.0.1
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Auto refresh posts and pages on a schedule — full reloads or seamless AJAX updates, countdown timers, role exclusions and smart pausing.

== Description ==

**Auto Refresh Post & Page** reloads your posts and pages automatically, on a timer you set. Use it for live blogs, match scores, dashboards, auction listings, price tickers, order queues — anywhere the content changes while someone is still looking at the page.

You can reload the whole page, or swap out just one part of it.

https://www.youtube.com/watch?v=OACE25uWQIs

Version 2.0 puts everything in one settings screen and adds AJAX refreshing, countdown timers, role exclusions and smart pausing.

### Two ways to refresh

* **Full page reload** — the simple option. Works with every theme and every host.
* **Smart Content Refresh (AJAX)** — fetches the page in the background and replaces only the element you name, such as `#main-content`. No flicker, no scroll jump, much less bandwidth. If that element isn't on the page, it falls back to a full reload on its own.

### Countdown timers

* Show a progress bar at the top or bottom of the screen, or a floating circular timer.
* Set your own colours with a hex picker, and your own wording.

### It knows when to wait

* **While they're typing** — pauses if someone is filling in a form, so nothing gets lost.
* **While they're reading** — pauses on hover.
* **In background tabs** — pauses when the tab isn't in front, and resumes when it is. Saves your server and their battery.
* **On demand** — add `?no_refresh=true` to any front-end URL to switch it off for that visit.

### Control who gets it

Exclude roles such as Administrator or Editor, so your team can work on a page without it reloading underneath them.

### Rules per post type, overrides per post

* Set an interval for each post type in seconds, minutes or hours.
* Override it on a single post — different interval, different mode, or off entirely — from the block editor or the classic editor.

### Shortcode

Control refreshing inside one post or page:

`[auto_refresh interval="30" mode="ajax" target="#main-content" show_timer="true" style="circle" color="#45c4bc"]`

* `interval` — how often to refresh. Minimum 2 seconds.
* `unit` — `seconds`, `minutes` or `hours`. Defaults to seconds.
* `mode` — `reload` or `ajax`.
* `target` — the CSS selector to replace in AJAX mode.
* `show_timer` — `true` or `false`.
* `style` — `bar` or `circle`.
* `color` — hex colour for the timer.
* `label` — optional text next to the countdown.

### Built to be safe

* **Security** — nonce checks and capability checks on every save.
* **Clean data** — all input sanitised, all output escaped.
* **Upgrades from 1.x** — your old settings are read and moved across automatically the first time 2.0 runs.
* **Clean uninstall** — deactivating keeps your settings. Uninstalling removes every option and post meta the plugin created.

== Installation ==

1. Go to **Plugins > Add New** in your dashboard.
2. Search for **Auto Refresh Post & Page**, or upload the `.zip` through **Upload
