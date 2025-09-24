<?php
/**
 * Loop
 *
 * @package   WP Grid Builder - Beaver Builder
 * @author    Loïc Blascos
 * @copyright 2019-2025 Loïc Blascos
 */

namespace WP_Grid_Builder_Beaver_Builder\Includes\Providers;

// Exit if accessed directly.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Post Grid module
 *
 * @class WP_Grid_Builder_Beaver_Builder\Includes\Providers\Loop
 * @since 1.1.1
 */
final class Loop extends Provider {

	/**
	 * Module options
	 *
	 * @since 1.1.1
	 * @access public
	 *
	 * @return array
	 */
	public function options() {

		return array_merge(
			parent::options(),
			[
				'itemSelector' => '.fl-module-loop > *',
				'module'       => 'loop',
				'pagination'   => $this->module->pagination,
			]
		);
	}
}
