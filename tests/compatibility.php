<?php
/**
 * Bootstrap regression test. Run with php tests/compatibility.php.
 *
 * @package Block_Editor_Product_Descriptions
 */

namespace Automattic\WooCommerce\Utilities {
	final class FeaturesUtil {
		public static $calls = array();

		public static function declare_compatibility( $feature, $file, $enabled ) {
			self::$calls[] = array( $GLOBALS['phase'], $feature, $file, $enabled );
		}
	}
}

namespace {
	if ( 'cli' !== PHP_SAPI || defined( 'ABSPATH' ) ) {
		exit( 1 );
	}
	define( 'ABSPATH', __DIR__ . '/' );
	$phase = 'bootstrap';
	$hooks = array();
	function add_action( $hook, $callback ) {
		$GLOBALS['hooks'][ $hook ][] = $callback;
	}
	function add_filter( $hook, $callback ) {
		add_action( $hook, $callback );
	}

	$file = dirname( __DIR__ ) . '/block-editor-product-descriptions-for-woocommerce.php';
	require $file;
	foreach ( array( 'plugins_loaded', 'before_woocommerce_init' ) as $phase ) {
		foreach ( $hooks[ $phase ] ?? array() as $callback ) {
			$callback();
		}
	}

	$calls = Automattic\WooCommerce\Utilities\FeaturesUtil::$calls;
	if ( 2 !== count( $calls ) ) {
		throw new RuntimeException( 'Expected exactly two compatibility declarations.' );
	}
	foreach ( array( 'custom_order_tables', 'cart_checkout_blocks' ) as $feature ) {
		if ( ! in_array( array( 'before_woocommerce_init', $feature, $file, true ), $calls, true ) ) {
			throw new RuntimeException( 'Missing or mistimed declaration for ' . $feature );
		}
	}
	echo "PASS: one declaration per feature during before_woocommerce_init.\n";
}
