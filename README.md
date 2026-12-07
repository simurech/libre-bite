<p align="center">
  <img src="assets/wp-org/banner-1544x500.png" alt="Libre Bite" width="100%">
</p>

<h1 align="center">Libre Bite</h1>

<p align="center">
  <strong>Die WooCommerce-Erweiterung für Restaurants, Take-Aways, Cafés und Bars.</strong>
</p>

<p align="center">
  <a href="https://github.com/simurech/libre-bite/releases"><img src="https://img.shields.io/badge/stable-4.3.1-blue.svg" alt="Stable Tag"></a>
  <a href="https://wordpress.org/plugins/libre-bite/"><img src="https://img.shields.io/wordpress/plugin/v/libre-bite?label=WordPress.org&color=21759b" alt="WordPress.org"></a>
  <a href="https://wordpress.org/"><img src="https://img.shields.io/badge/WordPress-6.2%2B-21759b.svg" alt="WordPress 6.2+"></a>
  <a href="https://woocommerce.com/"><img src="https://img.shields.io/badge/WooCommerce-8.0%2B-96588a.svg" alt="WooCommerce 8.0+"></a>
  <a href="https://php.net/"><img src="https://img.shields.io/badge/PHP-7.4%2B-8892be.svg" alt="PHP 7.4+"></a>
  <a href="https://www.gnu.org/licenses/gpl-2.0.html"><img src="https://img.shields.io/badge/Lizenz-GPL--2.0--or--later-green.svg" alt="Lizenz GPL-2.0-or-later"></a>
</p>

<p align="center">
  <a href="https://wordpress.org/plugins/libre-bite/">WordPress.org</a> ·
  <a href="#funktionen">Funktionen</a> ·
  <a href="#installation">Installation</a> ·
  <a href="https://pulacha-labs.ch/">Pulacha Labs</a>
</p>

---

Stressfreier Service, volle Teller, glückliche Gäste: Libre Bite ist das WooCommerce-Plugin für Restaurants, Take-Aways und Cafés, die ihre Bestellungen direkt und provisionsfrei abwickeln wollen. Deine Daten bleiben in deiner eigenen WordPress-Installation. Keine Plattformgebühren, kein Vendor-Lock-in.

Vollständige Beschreibung, FAQ und Installation: **[Libre Bite auf WordPress.org](https://wordpress.org/plugins/libre-bite/)**.

## Screenshots

<table>
  <tr>
    <td width="50%"><img src="assets/wp-org/screenshot-1.png" alt="Kanban-Bestellboard"></td>
    <td width="50%"><img src="assets/wp-org/screenshot-2.png" alt="Kasse (POS)"></td>
  </tr>
  <tr>
    <td><sub><strong>Kanban-Bestellboard</strong> – Bestellungen in Echtzeit, Statuswechsel per Klick</sub></td>
    <td><sub><strong>Kasse (POS)</strong> – für Laufkundschaft und Bestellungen an der Theke</sub></td>
  </tr>
  <tr>
    <td><img src="assets/wp-org/screenshot-3.png" alt="Menü-Ansicht"></td>
    <td><img src="assets/wp-org/screenshot-6.png" alt="Lieferung"></td>
  </tr>
  <tr>
    <td><sub><strong>Menü-Ansicht</strong> (Pro) – Kategorien, Produktkarten und Popup für Varianten und Extras, unabhängig vom Theme</sub></td>
    <td><sub><strong>Lieferung</strong> (Pro) – Liefergebiet, Gebühr, Gratis-Lieferung ab Betrag und Mindestbestellwert je Standort</sub></td>
  </tr>
</table>

## Funktionen

**Kostenlos:**
- Live-Kanban-Bestellboard (Küchenanzeige) mit Statuswechsel per Klick
- Integrierte Kasse (POS) für Laufkundschaft
- Standortverwaltung mit Adresse, Öffnungszeiten und Bestellrouting
- Zeitslot-Bestellungen für die Abholung
- Klassischer Checkout und WooCommerce-Checkout-Block (Standort, Zeit, Bestellart)
- Statistik mit CSV-Export
- Konfigurierbare Produktoptionen (Grössen, Saucen, Extras)
- Schweizer 5-Rappen-Rundung
- Sound-Benachrichtigung bei neuer Bestellung

**Pro:**
- Reservierungen — 3-Schritte-Formular, automatische Freigabe, Tischzuweisung, eigenes Dashboard
- Tischbestellung per QR-Code — Gäste bezahlen sofort online, Bezahlen am Schluss läuft über offene Tabs des Personals
- Mehrere Standorte zentral aus einer WordPress-Installation
- Stempelkarte mit automatisch generiertem Rabattgutschein
- Aktionen (Mengenrabatt, BOGO, Warenkorbschwelle) & Ankündigungsleiste
- Theme-unabhängige Menü-Ansicht (`[lbite_menu]`) mit Einstellungen für Darstellung, Spalten und Bildformat
- Ernährungsform-Kennzeichnung, Filter sowie Nährwert- und Allergenangaben
- Split-Payment und offene Tabs an der Kasse, inkl. Warnung bei doppeltem Tab und Abschluss «ohne Bezahlung gegangen»
- Tischplan mit Tischzustand auf einen Blick (frei, reserviert, bestellt mit Wartezeit, serviert und unbezahlt), Tischfenster (Positionen hinzufügen, Tisch-Rechnung abschliessen, Tisch wechseln, Reservierungen, Kellnerruf erledigen), Bearbeitungsmodus für die Anordnung
- Abholanzeige für einen Fernseher (Bestellnummern «in Zubereitung» / «abholbereit»)
- Lieferung mit Liefergebiet, Gebühr und Mindestbestellwert
- Kassenabschluss (X-/Z-Bericht) und Kellnerruf am QR-Tisch
- Modifikator-Gruppen (Min/Max, inklusive Optionen)
- WordPress-Abilities-API (ab WP 6.9) für KI-Assistenten und Automatisierung
- SMS-Benachrichtigung bei Abholbereitschaft
- Anpassbares Kanban-Board (eigene Spalten, Drag & Drop)
- Trinkgeld-Auswahl und optimierter Checkout-Flow

→ Vollständige Feature-Liste mit Beschreibungen: [WordPress.org](https://wordpress.org/plugins/libre-bite/)

## Architektur

Libre Bite verwendet eine modulare, klassenbasierte Architektur. Jeder Funktionsbereich ist ein eigenes Modul, das basierend auf den Admin-Einstellungen bedingt geladen wird.

<details>
<summary><strong>Verzeichnisstruktur</strong></summary>

```
libre-bite/
├── libre-bite.php          # Plugin-Bootstrap, Freemius-Init
├── includes/
│   ├── core/               # Installer, Loader, Feature-Toggles, Konstanten
│   ├── admin/              # Admin-Menüs, Einstellungsseiten, Rollen
│   └── modules/            # Funktionsmodule (Kanban, POS, Standorte, Checkout …)
├── templates/
│   ├── admin/              # Admin-Views (Kanban, POS, Wizard, Settings, Support)
│   ├── frontend/           # Menü-Ansicht, Reservierungsformular
│   ├── emails/             # E-Mail-Vorlagen
│   └── *.php               # Checkout- und Standort-Templates
├── assets/
│   ├── css/                # Admin- und Frontend-Stylesheets
│   └── js/                 # Kanban, POS-Oberfläche, Checkout-Skripte
└── vendor/
    └── freemius/           # Freemius SDK (Lizenz- und Abonnementverwaltung)
```

</details>

## Systemanforderungen

| Komponente | Minimum | Empfohlen |
|---|---|---|
| WordPress | 6.2 | Aktuellste Version |
| WooCommerce | 8.0 | Aktuellste Version |
| PHP | 7.4 | 8.3+ |
| MySQL | 5.6 | 8.0+ / MariaDB 10.4+ |

## Installation

**Über WordPress.org (empfohlen):**
1. Im WordPress-Dashboard zu **Plugins → Installieren** navigieren.
2. Nach „Libre Bite" suchen und installieren.

**Manuelle Installation via GitHub:**
1. Die neueste Release-`.zip` von der [Releases-Seite](https://github.com/simurech/libre-bite/releases) herunterladen.
2. In WordPress zu **Plugins → Installieren → Plugin hochladen** navigieren.

> [!NOTE]
> Dieses GitHub-Release enthält den vollständigen Code der Pro-Version. Pro-Funktionen
> (Reservierungen, Tischbestellung, Aktionen, Stempelkarte u. a.) lassen sich damit 7 Tage im
> Trial testen; danach ist für ihre weitere Nutzung eine kostenpflichtige Pro-Lizenz nötig. Ohne
> Trial/Lizenz verhält sich diese Installation wie die kostenlose Version. Wer nur die kostenlose
> Version braucht, installiert stattdessen über WordPress.org (siehe oben).

**Nach der Aktivierung:**
1. Sicherstellen, dass WooCommerce aktiv ist.
2. Dem Einrichtungsassistenten folgen: Er prüft die Umgebung, lässt die benötigten Module wählen und geht anschliessend jedes eingeschaltete Modul einzeln durch, um dessen wichtigste Einstellungen abzufragen. Jeder Schritt lässt sich überspringen, und auf Wunsch legt er eine Beispielkarte an.
3. Alternativ direkt im Admin-Menü zu **Libre Bite** navigieren und Standort(e) konfigurieren.

> [!TIP]
> Der Assistent lässt sich jederzeit erneut öffnen, auch auf einem bereits eingerichteten Shop: Alle Felder sind mit den aktuellen Werten vorbelegt, blosses Durchklicken verändert nichts. Zugriff haben Administratoren, Manager und Shop-Manager — Kassenpersonal bewusst nicht.

**Farbschema:** Die Libre-Bite-Seiten folgen wahlweise der Systemeinstellung oder stehen fest auf hell beziehungsweise dunkel. Einstellbar unter **Libre Bite → Einstellungen → Branding** oder im WordPress-Profil. Die Wahl gilt pro Benutzer, damit Küchen-Tablet und Bürorechner sich unterscheiden dürfen.

## Lizenz

**Libre Bite** steht unter der [GNU General Public License v2.0 oder später](https://www.gnu.org/licenses/gpl-2.0.html).

Entwickelt von [Pulacha Labs](https://pulacha-labs.ch/) · [@simurech](https://github.com/simurech)
