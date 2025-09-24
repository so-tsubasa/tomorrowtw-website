<?php
/**
 * Plugin
 *
 * @package   WP Grid Builder - Beaver Builder
 * @author    Loïc Blascos
 * @copyright 2019-2025 Loïc Blascos
 */

namespace WP_Grid_Builder_Beaver_Builder\Includes;

// Exit if accessed directly.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Main Instance of the plugin
 *
 * @class WP_Grid_Builder_Beaver_Builder\Includes\Plugin
 * @since 1.0.0
 */
final class Plugin {

	/**
	 * Constructor
	 *
	 * @since 1.0.0
	 * @access public
	 */
	public function __construct() {

		add_action( 'wp_grid_builder/init', [ $this, 'init' ] );
		add_filter( 'wp_grid_builder/register', [ $this, 'register' ] );
		add_filter( 'wp_grid_builder/plugin_info', [ $this, 'plugin_info' ], 10, 2 );

	}

	/**
	 * Init instances
	 *
	 * @since 1.0.0
	 * @access public
	 */
	public function init() {

		new Providers();
		new Editor();
		new Render();
		new Filter();
		new Extend();

	}

	/**
	 * Register add-on
	 *
	 * @since 1.0.0
	 * @access public
	 *
	 * @param array $addons Holds registered add-ons.
	 * @return array
	 */
	public function register( $addons ) {

		$addons[] = [
			'name'    => 'Beaver Builder',
			'slug'    => WPGB_BEAVER_BUILDER_BASE,
			'option'  => 'wpgb_beaver_builder',
			'version' => WPGB_BEAVER_BUILDER_VERSION,
		];

		return $addons;

	}

	/**
	 * Set plugin info
	 *
	 * @since 1.0.0
	 * @access public
	 *
	 * @param array  $info Holds plugin info.
	 * @param string $name Current plugin name.
	 * @return array
	 */
	public function plugin_info( $info, $name ) {

		if ( 'Beaver Builder' !== $name ) {
			return $info;
		}

		$info['icons'] = [
			'1x' => WPGB_BEAVER_BUILDER_URL . 'assets/imgs/icon.png',
			'2x' => WPGB_BEAVER_BUILDER_URL . 'assets/imgs/icon.png',
		];

		if ( ! empty( $info['info'] ) ) {

			$info['info']->banners = [
				'low'  => WPGB_BEAVER_BUILDER_URL . 'assets/imgs/banner.png',
				'high' => WPGB_BEAVER_BUILDER_URL . 'assets/imgs/banner.png',
			];
		}

		return $info;

	}
}
