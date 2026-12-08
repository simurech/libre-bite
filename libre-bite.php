<?php
/**
 * Plugin Name:       Libre Bite
 * Plugin URI:        https://pulacha-labs.ch/en/plugins/librebite/
 * Description:       Complete order and location management system for WooCommerce restaurants and food businesses.
 * Version:           4.3.3
 * Requires at least: 6.2
 * Requires PHP:      7.4
 * Requires Plugins:  woocommerce
 * Author:            Pulacha Labs
 * Author URI:        https://pulacha-labs.ch/en/
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       libre-bite
 * Domain Path:       /languages
 * WC requires at least: 8.0
 * WC tested up to: 11.3.1
 * @fs_premium_only /includes/modules/nutritional-info/, /includes/modules/reservations/, /includes/modules/tables/, /templates/checkout-optimized.php, /templates/thankyou-optimized.php, /templates/admin/reservation-board.php, /templates/admin/table-plan.php, /templates/frontend/reservation-form.php, /assets/js/reservation-form.js, /assets/js/checkout-tip.js, /assets/js/checkout-optimized-receipt.js, /assets/js/admin-tables.js, /assets/js/admin-table-plan.js, /assets/js/reservation-board.js, /assets/css/reservation-form.css, /assets/css/checkout-optimized.css, /assets/css/thankyou-optimized.css, /assets/css/admin-tables.css, /assets/css/admin-table-plan.css, /assets/css/admin-reservation-board.css
 */

// Direkten Dateizugriff verhindern.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( function_exists( 'lbite_freemius' ) ) {
	lbite_freemius()->set_basename( true, __FILE__ );
} else {
	// Create a helper function for easy SDK access.
	function lbite_freemius() {
		global $lbite_freemius;

		if ( ! isset( $lbite_freemius ) ) {
			// Include Freemius SDK.
			require_once dirname( __FILE__ ) . '/vendor/freemius/start.php';

			$lbite_freemius = fs_dynamic_init( array(
				'id'                  => '23812',
				'slug'                => 'librebite',
				'premium_slug'        => 'librebite-pro',
				'type'                => 'plugin',
				'public_key'          => 'pk_ce29dda57055eecde2de784d17506',
				'is_premium'          => true,
				'premium_suffix'      => 'Pro',
				// If your plugin is a serviceware, set this option to false.
				'has_premium_version' => true,
				'has_addons'          => false,
				'has_paid_plans'      => true,
				'is_org_compliant'    => true,
				'developer_name'      => 'Pulacha Labs',
				'developer_url'       => 'https://pulacha-labs.ch/',
				// Automatically removed in the free version. If you're not using the
				// auto-generated free version, delete this line before uploading to wp.org.
				'wp_org_gatekeeper'   => 'OA7#BoRiBNqdf52FvzEf!!074aRLPs8fspif$7K1#4u4Csys1fQlCecVcUTOs2mcpeVHi#C2j9d09fOTvbC0HloPT7fFee5WdS3G',
				'trial'               => array(
					'days'               => 7,
					'is_require_payment' => false,
				),
				'menu'                => array(
					'slug'    => 'libre-bite',
					'contact' => false,
					'support' => false,
				),
			) );
		}

		return $lbite_freemius;
	}

	// Init Freemius.
	lbite_freemius();

	// Add uninstall hook for Freemius tracking compliance.
	lbite_freemius()->add_action( 'after_uninstall', array( 'LBite_Installer', 'uninstall' ) );

	// Signal that SDK was initiated.
	do_action( 'lbite_freemius_loaded' );
}

// Plugin-Konstanten definieren
define( 'LBITE_VERSION', '4.3.3' );
define( 'LBITE_PLUGIN_FILE', __FILE__ );
define( 'LBITE_PLUGIN_DIR', plugin_dir_path( __FILE__ ) );
define( 'LBITE_PLUGIN_URL', plugin_dir_url( __FILE__ ) );
define( 'LBITE_PLUGIN_BASENAME', plugin_basename( __FILE__ ) );

/**
 * Autoloader für Plugin-Klassen
 */
spl_autoload_register( function ( $class ) {
	// Nur Klassen des Plugins laden
	if ( strpos( $class, 'LBite_' ) !== 0 ) {
		return;
	}

	// Klassenname in Dateiname konvertieren
	$class_file = strtolower( str_replace( '_', '-', $class ) );
	$class_file = str_replace( 'lbite-', '', $class_file );

	// Mögliche Pfade durchsuchen
	$paths = array(
		LBITE_PLUGIN_DIR . 'includes/core/class-' . $class_file . '.php',
		LBITE_PLUGIN_DIR . 'includes/admin/class-' . $class_file . '.php',
	);

	// Module-Pfade hinzufügen
	$modules = array(
		'locations',
		'checkout',
		'product-options',
		'order-dashboard',
		'pos',
		'notifications',
		'nutritional-info',
		'customizations',
		'tables',
	);

	foreach ( $modules as $module ) {
		$paths[] = LBITE_PLUGIN_DIR . 'includes/modules/' . $module . '/class-' . $class_file . '.php';
	}

	// Datei laden wenn gefunden
	foreach ( $paths as $path ) {
		if ( file_exists( $path ) ) {
			require_once $path;
			return;
		}
	}
} );

/**
 * Übersetzungen laden
 */
function lbite_load_textdomain( $locale = '' ) {
	if ( ! is_string( $locale ) || '' === $locale ) {
		$locale = determine_locale();
	}
	// phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedHooknameFound -- 'plugin_locale' ist ein WordPress-Core-Hook (Standard-i18n-Pattern), kein eigener Hook.
	$locale = apply_filters( 'plugin_locale', $locale, 'libre-bite' );

	// WP.org language pack first: WordPress' translation loader (seit 6.5,
	// WP_Translation_Controller) sucht eine Zeichenkette in der Reihenfolge,
	// in der Dateien geladen wurden, und nimmt den ERSTEN Treffer - nicht
	// den letzten. Der ursprüngliche Kommentar hier ("community strings win
	// for conflicts") beschrieb das Gegenteil der tatsächlichen Priorität,
	// weil die Bundled-Datei zuerst geladen wurde (Audit 26.09.2026, AP-21,
	// per Quellcode-Prüfung von class-wp-translation-controller.php
	// bestätigt). Community-Übersetzungen sollen bei Überschneidungen
	// gewinnen, also zuerst laden.
	$wporg = WP_LANG_DIR . '/plugins/libre-bite-' . $locale . '.mo';
	if ( is_readable( $wporg ) ) {
		load_textdomain( 'libre-bite', $wporg );
	}

	// Bundled translations second: liefert nur die Strings, die im WP.org-
	// Sprachpaket (noch) fehlen - typischerweise ganz neue Strings, die die
	// Community noch nicht übersetzt hat.
	$bundled = plugin_dir_path( LBITE_PLUGIN_FILE ) . 'languages/libre-bite-' . $locale . '.mo';
	if ( is_readable( $bundled ) ) {
		load_textdomain( 'libre-bite', $bundled );
	}
}
add_action( 'plugins_loaded', 'lbite_load_textdomain', 10 );

/**
 * Übersetzungen nach einem Sprachwechsel neu laden.
 *
 * switch_to_locale() verwirft alle geladenen Textdomains und lädt danach nur
 * Dateien aus wp-content/languages nach. Die mitgelieferten Übersetzungen in
 * languages/ fielen dabei weg – Mails an Gäste (z. B. Reservierungsbestätigung
 * in der Sprache der Website) blieben dann englisch.
 *
 * @param string $locale Neue Sprache.
 */
function lbite_reload_textdomain_on_switch( $locale ) {
	unload_textdomain( 'libre-bite', true );
	lbite_load_textdomain( (string) $locale );
}
add_action( 'change_locale', 'lbite_reload_textdomain_on_switch' );

/**
 * Hauptklasse des Plugins laden und initialisieren
 */
function lbite_init_plugin() {
	// WooCommerce Abhängigkeit prüfen
	if ( ! class_exists( 'WooCommerce' ) ) {
		add_action( 'admin_notices', 'lbite_woocommerce_missing_notice' );
		return;
	}

	// Minimale WooCommerce-Version prüfen
	if ( version_compare( WC_VERSION, '8.0', '<' ) ) {
		add_action( 'admin_notices', 'lbite_woocommerce_version_notice' );
		return;
	}

	// Feature-Manager laden
	require_once LBITE_PLUGIN_DIR . 'includes/core/class-features.php';
	LBite_Features::instance();

	// Hauptklasse laden
	require_once LBITE_PLUGIN_DIR . 'includes/core/class-plugin.php';

	// Plugin initialisieren
	LBite_Plugin::instance();
}
add_action( 'plugins_loaded', 'lbite_init_plugin', 11 );

/**
 * Admin-Hinweis: WooCommerce fehlt
 */
function lbite_woocommerce_missing_notice() {
	?>
	<div class="notice notice-error">
		<p>
			<strong><?php echo esc_html__( 'Libre Bite', 'libre-bite' ); ?></strong>
			<?php echo esc_html__( 'requires WooCommerce. Please install and activate WooCommerce.', 'libre-bite' ); ?>
		</p>
	</div>
	<?php
}

/**
 * Admin-Hinweis: WooCommerce-Version zu alt
 */
function lbite_woocommerce_version_notice() {
	?>
	<div class="notice notice-error">
		<p>
			<strong><?php echo esc_html__( 'Libre Bite', 'libre-bite' ); ?></strong>
			<?php echo esc_html__( 'requires at least WooCommerce version 8.0. Please update WooCommerce.', 'libre-bite' ); ?>
		</p>
	</div>
	<?php
}

/**
 * Plugin-Aktivierung
 */
function lbite_activate_plugin() {
	// WooCommerce-Check bei Aktivierung
	if ( ! class_exists( 'WooCommerce' ) ) {
		deactivate_plugins( plugin_basename( __FILE__ ) );
		wp_die(
			esc_html__( 'Libre Bite requires WooCommerce. Please install and activate WooCommerce first.', 'libre-bite' ),
			esc_html__( 'Plugin Dependency', 'libre-bite' ),
			array( 'back_link' => true )
		);
	}

	require_once LBITE_PLUGIN_DIR . 'includes/core/class-installer.php';
	LBite_Installer::activate();
}
register_activation_hook( __FILE__, 'lbite_activate_plugin' );

/**
 * Plugin-Deaktivierung
 */
function lbite_deactivate_plugin() {
	require_once LBITE_PLUGIN_DIR . 'includes/core/class-installer.php';
	LBite_Installer::deactivate();
}
register_deactivation_hook( __FILE__, 'lbite_deactivate_plugin' );

/**
 * Lokalen Zeit-String timezone-korrekt in Unix-Timestamp umwandeln.
 * Verhindert Doppelkonvertierung bei strtotime() + wp_date()/date_i18n():
 * wp_date() speichert Zeiten als lokale Strings; strtotime() würde diese als UTC
 * interpretieren, wodurch wp_date() bei der Anzeige den Offset nochmals addiert.
 *
 * @param string $time_str Lokaler Zeit-String (z.B. «2024-01-15 14:30»).
 * @return int Unix-Timestamp (UTC), 0 bei ungültigem Input.
 */
function lbite_local_time_to_timestamp( $time_str ) {
	if ( empty( $time_str ) ) {
		return 0;
	}
	try {
		$dt = new DateTimeImmutable( $time_str, wp_timezone() );
		return $dt->getTimestamp();
	} catch ( Exception $e ) {
		return 0;
	}
}

/**
 * HPOS- und Checkout-Block-Kompatibilität deklarieren
 *
 * Seit 4.2.0 kompatibel mit dem Checkout-Block: LBite_Checkout_Blocks
 * überträgt Standort, Zeitslot, Trinkgeld, Bestelltyp, Lieferung und
 * Impulsangebote auf die Store API. Einzig der optimierte Checkout (Pro)
 * braucht weiterhin den Shortcode, dafür warnt
 * LBite_Admin::render_checkout_block_notice().
 */
add_action( 'before_woocommerce_init', function() {
	if ( class_exists( '\Automattic\WooCommerce\Utilities\FeaturesUtil' ) ) {
		\Automattic\WooCommerce\Utilities\FeaturesUtil::declare_compatibility(
			'custom_order_tables',
			__FILE__,
			true
		);
		\Automattic\WooCommerce\Utilities\FeaturesUtil::declare_compatibility(
			'cart_checkout_blocks',
			__FILE__,
			true
		);
	}
} );

/**
 * Prüft, ob die Kasse-Seite den WooCommerce-Checkout-Block statt des
 * klassischen [woocommerce_checkout]-Shortcodes verwendet.
 *
 * @return bool
 */
function lbite_checkout_uses_blocks() {
	if ( ! function_exists( 'wc_get_page_id' ) || ! function_exists( 'has_block' ) ) {
		return false;
	}

	$checkout_page_id = wc_get_page_id( 'checkout' );

	if ( $checkout_page_id <= 0 ) {
		return false;
	}

	return has_block( 'woocommerce/checkout', $checkout_page_id );
}

/**
 * Passt die Kasse nicht zur gewählten Checkout-Variante?
 *
 * Seit 4.2.0 unterstützt Libre Bite den Checkout-Block. Nur der optimierte
 * Checkout (Pro) ersetzt die klassische Vorlage und braucht deshalb weiterhin
 * den Shortcode [woocommerce_checkout].
 *
 * @return bool
 */
function lbite_checkout_block_conflict() {
	return lbite_checkout_uses_blocks()
		&& lbite_feature_enabled( 'enable_optimized_checkout' )
		&& 'optimized' === get_option( 'lbite_checkout_mode', 'standard' );
}

/**
 * Custom Cron-Intervalle registrieren
 */
add_filter( 'cron_schedules', function( $schedules ) {
	// Eigener Präfix statt generischem "every_minute" - kollidiert sonst mit
	// dem gleichnamigen Intervall eines anderen Plugins, das dann je nach
	// Ladereihenfolge die Definition des anderen überschreibt (Audit
	// 26.09.2026, AP-21). cron_schedules feuert erst bei wp_get_schedules(),
	// also nach plugins_loaded - __() funktioniert hier zuverlässig.
	$schedules['lbite_every_minute'] = array(
		'interval' => 60,
		'display'  => __( 'Every Minute', 'libre-bite' ),
	);
	return $schedules;
} );
