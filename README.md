<p align="center">
  <img src=".wordpress-org/banner-1544x500.png" alt="LibreBite" width="100%">
</p>

<h1 align="center">LibreBite</h1>

<p align="center">
  <strong>The WooCommerce extension for restaurants, take-aways, cafés and bars.</strong>
</p>

<p align="center">
  <a href="https://github.com/simurech/libre-bite/releases"><img src="https://img.shields.io/badge/stable-4.3.3-blue.svg" alt="Stable Tag"></a>
  <a href="https://wordpress.org/plugins/libre-bite/"><img src="https://img.shields.io/wordpress/plugin/v/libre-bite?label=WordPress.org&color=21759b" alt="WordPress.org"></a>
  <a href="https://wordpress.org/"><img src="https://img.shields.io/badge/WordPress-6.2%2B-21759b.svg" alt="WordPress 6.2+"></a>
  <a href="https://woocommerce.com/"><img src="https://img.shields.io/badge/WooCommerce-8.0%2B-96588a.svg" alt="WooCommerce 8.0+"></a>
  <a href="https://php.net/"><img src="https://img.shields.io/badge/PHP-7.4%2B-8892be.svg" alt="PHP 7.4+"></a>
  <a href="https://www.gnu.org/licenses/gpl-2.0.html"><img src="https://img.shields.io/badge/License-GPL--2.0--or--later-green.svg" alt="License GPL-2.0-or-later"></a>
</p>

<p align="center">
  <a href="https://wordpress.org/plugins/libre-bite/">WordPress.org</a> ·
  <a href="#features">Features</a> ·
  <a href="#installation">Installation</a> ·
  <a href="https://pulacha-labs.ch/en/plugins/librebite/">Plugin page</a>
</p>

---

Stress-free service, full plates, happy guests: LibreBite is the WooCommerce plugin for restaurants, take-aways and cafés that want to handle their orders directly and commission-free. Your data stays in your own WordPress installation. No platform fees, no vendor lock-in.

Full description, FAQ and installation: **[LibreBite on WordPress.org](https://wordpress.org/plugins/libre-bite/)** · Plugin page: **[pulacha-labs.ch](https://pulacha-labs.ch/en/plugins/librebite/)** (also [in German](https://pulacha-labs.ch/plugins/librebite/)).

## Screenshots

<table>
  <tr>
    <td width="50%"><img src=".wordpress-org/screenshot-1.png" alt="Kanban order board"></td>
    <td width="50%"><img src=".wordpress-org/screenshot-2.png" alt="Point of sale (POS)"></td>
  </tr>
  <tr>
    <td><sub><strong>Kanban order board</strong> – real-time orders, status changes with one click</sub></td>
    <td><sub><strong>Point of sale (POS)</strong> – for walk-in customers and counter orders</sub></td>
  </tr>
  <tr>
    <td><img src=".wordpress-org/screenshot-3.png" alt="Menu view"></td>
    <td><img src=".wordpress-org/screenshot-6.png" alt="Delivery"></td>
  </tr>
  <tr>
    <td><sub><strong>Menu view</strong> (Pro) – categories, product cards and a popup for variations and add-ons, independent of the theme</sub></td>
    <td><sub><strong>Delivery</strong> (Pro) – delivery area, fee, free delivery above an amount and minimum order value per location</sub></td>
  </tr>
</table>

## Features

**Free:**
- Live Kanban order board (kitchen display) with one-click status changes
- Integrated point of sale (POS) for walk-in customers
- Location management with address, opening hours and order routing
- Time slot ordering for pickup
- Classic checkout and the WooCommerce Checkout block (location, time, order type)
- Statistics with CSV export
- Configurable product options (sizes, sauces, extras)
- Swiss 5-cent rounding
- Sound notification for new orders

**Pro:**
- Reservations — 3-step form, automatic confirmation, table assignment, dedicated dashboard
- Table ordering via QR code — guests pay online right away; paying at the end runs through the staff's open tabs
- Multiple locations managed centrally from one WordPress installation
- Stamp card with an automatically generated discount coupon
- Promotions (quantity discount, BOGO, cart threshold) & announcement bar
- Theme-independent menu view (`[lbite_menu]`) with settings for layout, columns and image format
- Dietary labels, filters, plus nutrition and allergen information
- Split payment and open tabs at the POS, incl. a warning for duplicate tabs and closing a tab as "left without paying"
- Table plan with table status at a glance (free, reserved, ordered with waiting time, served and unpaid), table window (add items, settle the table bill, move tables, reservations, resolve waiter calls), edit mode for the layout
- Pickup display for a TV screen (order numbers "in preparation" / "ready for pickup")
- Delivery with delivery area, fee and minimum order value
- Cash register closing (X/Z report) and waiter call at the QR table
- Modifier groups (min/max, included options)
- WordPress Abilities API (WP 6.9+) for AI assistants and automation
- SMS notification when an order is ready for pickup
- Customizable Kanban board (own columns, drag & drop)
- Tip selection and an optimized checkout flow

→ Full feature list with descriptions: [WordPress.org](https://wordpress.org/plugins/libre-bite/)

## Architecture

LibreBite uses a modular, class-based architecture. Each functional area is its own module, loaded conditionally based on the admin settings.

<details>
<summary><strong>Directory structure</strong></summary>

```
libre-bite/
├── libre-bite.php          # Plugin bootstrap, Freemius init
├── includes/
│   ├── core/               # Installer, loader, feature toggles, constants
│   ├── admin/              # Admin menus, settings pages, roles
│   └── modules/            # Feature modules (Kanban, POS, locations, checkout …)
├── templates/
│   ├── admin/              # Admin views (Kanban, POS, wizard, settings, support)
│   ├── frontend/           # Menu view, reservation form
│   ├── emails/             # Email templates
│   └── *.php               # Checkout and location templates
├── assets/
│   ├── css/                # Admin and front-end stylesheets
│   └── js/                 # Kanban, POS interface, checkout scripts
└── vendor/
    └── freemius/           # Freemius SDK (license and subscription management)
```

</details>

## Requirements

| Component | Minimum | Recommended |
|---|---|---|
| WordPress | 6.2 | Latest version |
| WooCommerce | 8.0 | Latest version |
| PHP | 7.4 | 8.3+ |
| MySQL | 5.6 | 8.0+ / MariaDB 10.4+ |

## Installation

**From WordPress.org (recommended):**
1. In the WordPress dashboard, go to **Plugins → Add New**.
2. Search for "Libre Bite" and install it.

**Manual installation from GitHub:**
1. Download the latest release `.zip` from the [releases page](https://github.com/simurech/libre-bite/releases).
2. In WordPress, go to **Plugins → Add New → Upload Plugin**.

> [!NOTE]
> This GitHub release contains the complete code of the Pro version. Pro features
> (reservations, table ordering, promotions, stamp card and more) can be tested in a 7-day
> trial; after that, a paid Pro license is required to keep using them. Without a trial or
> license, this installation behaves like the free version. If you only need the free version,
> install it from WordPress.org instead (see above).

**After activation:**
1. Make sure WooCommerce is active.
2. Follow the setup wizard: it checks your environment, lets you choose the modules you need and then walks through each enabled module to ask for its most important settings. Every step can be skipped, and it can create a sample menu for you.
3. Alternatively, go straight to **Libre Bite** in the admin menu and configure your location(s).

> [!TIP]
> The wizard can be reopened at any time, even on a shop that is already set up: all fields are prefilled with the current values, so simply clicking through changes nothing. Administrators, managers and shop managers have access — POS staff deliberately do not.

**Color scheme:** The LibreBite screens either follow the system setting or stay fixed on light or dark. You can set this under **Libre Bite → Settings → Branding** or in your WordPress profile. The choice is per user, so the kitchen tablet and the office computer can differ.

## License

**LibreBite** is licensed under the [GNU General Public License v2.0 or later](https://www.gnu.org/licenses/gpl-2.0.html).

Developed by [Pulacha Labs](https://pulacha-labs.ch/en/) · [@simurech](https://github.com/simurech)
