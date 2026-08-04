<div align="center">

# 🔄 Auto Refresh Post & Page

### Keep your WordPress content alive — automatically.

**Full page reload or flicker-free AJAX refresh · Visual countdown timer · Smart pausing · Zero dependencies**

[![WordPress](https://img.shields.io/badge/WordPress-5.8%2B-21759b?logo=wordpress&logoColor=white)](https://wordpress.org/plugins/auto-refresh-post-page/)
[![Tested up to](https://img.shields.io/badge/Tested%20up%20to-WP%207.0-21759b?logo=wordpress&logoColor=white)](https://wordpress.org/plugins/auto-refresh-post-page/)
[![PHP](https://img.shields.io/badge/PHP-7.4%2B-777bb4?logo=php&logoColor=white)](#-requirements)
[![Version](https://img.shields.io/badge/Version-2.0.1-45c4bc)](#-changelog)
[![License](https://img.shields.io/badge/License-GPL--2.0%2B-blue)](LICENSE.txt)

</div>

---

## 🎬 See It in Action

<div align="center">

[![Auto Refresh Post & Page — Demo Video](https://img.youtube.com/vi/OACE25uWQIs/maxresdefault.jpg)](https://www.youtube.com/watch?v=OACE25uWQIs)

**▶ [Watch the full demo on YouTube](https://www.youtube.com/watch?v=OACE25uWQIs)**

</div>

---

## 💡 Why Auto Refresh Post & Page?

Your visitors shouldn't have to hammer F5 to see the latest score, the newest bid, or the freshest headline. **Auto Refresh Post & Page** keeps any post or page up to date on a schedule you control — and it does it intelligently, without interrupting anyone or reloading what doesn't need reloading.

Perfect for:

| 🏟️ Live scoreboards | 📰 Live blogs & breaking news | 🔨 Auction listings |
|---|---|---|
| **📈 Stock & crypto tickers** | **📊 Dashboards & monitors** | **🎫 Queue & status displays** |

---

## ✨ Features

### ⚡ Dual Refresh Engine
- **Full Page Reload** — the classic. Works with every theme and every cache.
- **Smart Content Refresh (AJAX)** — fetches the page in the background and swaps *only the container you choose*. No white flash, no scroll jump, no interruption. Automatically falls back to a full reload if the target can't be found, so refreshing never silently breaks.

### ⏱️ Visual Countdown Timer
- Slim **progress bar** (top or bottom of the page) or a floating **circular widget**
- Your accent color, your label, with a **live preview** right in the admin
- Respects `prefers-reduced-motion` for accessibility

### 🧠 Smart Pausing
- Pauses while a visitor is **typing in a form** — nobody loses a half-written comment
- Pauses while **hovering the content area**
- Pauses in **hidden browser tabs**, resumes on return
- Instant **URL bypass**: append `?no_refresh=true` to any link

### 👥 User Role Exemptions
Exclude Administrators, Editors — any role — from being refreshed. Your team works uninterrupted while visitors stay current.

### 🎛️ Granular Control
- **Master switch** — pause everything in one click, rules preserved
- **Per-post-type rules** with second/minute/hour intervals (custom post types supported automatically)
- **Per-post overrides** right in the editor — inherit, customize, or disable per post
- **Bulk apply** to configure many post types at once

### 🧩 Flexible Shortcode

```text
[auto_refresh interval="30" mode="ajax" target="#main-content" show_timer="true" style="circle" color="#45c4bc"]
```

| Attribute | Values | Description |
|---|---|---|
| `interval` | number | How often to refresh (minimum 2 seconds) |
| `unit` | `seconds` \| `minutes` \| `hours` | Unit for the interval |
| `mode` | `reload` \| `ajax` | Full reload or background content swap |
| `target` | CSS selector | Required for AJAX mode, e.g. `#main-content` |
| `show_timer` | `true` \| `false` | Render an inline countdown where placed |
| `style` | `bar` \| `circle` | Inline timer style |
| `color` | hex color | Accent color for the inline timer |
| `label` | text | Optional label next to the countdown |

### 🛡️ Built for Production
- Nonce + capability checks on every write operation
- Deep sanitization of all input, escaped output everywhere
- **Zero front-end database writes** — rules resolve at runtime
- **No dependencies** — no jQuery, no CDNs, no bundled frameworks (pure ES6 + custom CSS)
- Automatic, lossless **migration from version 1.x**
- Clean, multisite-aware uninstall

---

## 🚀 Quick Start

1. **Install** from the [WordPress plugin directory](https://wordpress.org/plugins/auto-refresh-post-page/) or upload to `/wp-content/plugins/`
2. **Activate** through the Plugins menu
3. Open **Auto Refresh** in your admin sidebar
4. Toggle on a post type, set an interval, hit **Save Changes**
5. Done — your content now refreshes itself ✅

> 💡 **Pro tip:** switch to *Smart Content Refresh (AJAX)* in the **Refresh Behavior** tab and point it at your theme's content container (e.g. `#main-content`) for completely seamless, flicker-free updates.

---

## 🔧 Developer Friendly

Built on a clean OOP architecture (WordPress Plugin Boilerplate pattern) with hooks where you need them:

```php
// Alter or veto the refresh configuration per request
add_filter( 'arpp_refresh_config', function ( $config ) {
    // return null to disable, or modify $config
    return $config;
} );
```

```js
// Re-initialize your scripts after every AJAX content swap
document.addEventListener( 'arpp:refreshed', () => {
    // galleries, embeds, analytics…
} );
```

---

## 📋 Requirements

| | Minimum |
|---|---|
| WordPress | 5.8 (tested up to **7.0**) |
| PHP | 7.4 |
| Browsers | All evergreen browsers |
| Dependencies | **None** |

---

## ❓ FAQ

<details>
<summary><strong>What exactly does AJAX mode do?</strong></summary>
<br>
It fetches the current URL in the background, extracts the element matching your CSS selector from the fresh copy, and swaps it into the live page. Scroll position is preserved and there's no white flash.
</details>

<details>
<summary><strong>What if my selector doesn't match anything?</strong></summary>
<br>
The plugin falls back to a normal full page reload — refreshing never silently breaks.
</details>

<details>
<summary><strong>Does it work with caching plugins?</strong></summary>
<br>
Yes. Full reload mode is cache-agnostic, and AJAX mode adds a cache-busting parameter to background requests so visitors always receive fresh content.
</details>

<details>
<summary><strong>Will my 1.x settings survive the upgrade?</strong></summary>
<br>
Yes — all version 1.x settings are migrated automatically the first time 2.x runs. No reconfiguration needed.
</details>

<details>
<summary><strong>Can I stop the page refreshing while I edit?</strong></summary>
<br>
Two ways: add your role to the exemption list, or append <code>?no_refresh=true</code> to the URL.
</details>

---

## 📦 Changelog

### 2.0.1
- ✅ Confirmed compatibility with WordPress 7.0
- 🧹 Housekeeping: updated plugin header metadata

### 2.0.0
- 🎉 Complete rebuild with a modern, tabbed settings dashboard
- ⚡ New: Smart Content Refresh (AJAX) mode with automatic fallback
- ⏱️ New: countdown timer — progress bar or circular widget, custom color & position
- 👥 New: user role exemptions
- 🧠 New: smart pausing (typing, hovering, hidden tabs) + `?no_refresh=true` bypass
- 🧩 New: `[auto_refresh]` shortcode with 8 attributes
- 📝 New: per-post overrides with dynamic conditional fields
- 🔄 New: automatic migration of all 1.x settings
- 🚀 Fixed: removed heavy database writes on every front-end page view
- 🛡️ Security: nonces, capability checks, deep sanitization, escaped output

<details>
<summary>Older versions</summary>

### 1.0.2
- Added a user role select field per post type
- Added a Last Refreshed column

### 1.0.1
- Added time unit select field (Hours, Minutes, Seconds)

</details>

---

## 🤝 Support & Links

- 🌐 **More plugins & products:** [cubixsol.com/products](https://cubixsol.com/products/)
- 📦 **WordPress.org:** [Auto Refresh Post & Page](https://wordpress.org/plugins/auto-refresh-post-page/)
- 🎬 **Video demo:** [YouTube](https://www.youtube.com/watch?v=OACE25uWQIs)
- 🐛 **Found a bug?** [Open an issue](../../issues)

---

<div align="center">

**Made with ❤️ by [CubixSol](https://cubixsol.com/products/)**

*If this plugin keeps your content fresh, a ⭐ on this repo and a review on WordPress.org mean the world.*

</div>
