<?php
/**
 * Reno Product Slider - SP_WPS_WQV class file.
 *
 * @link https://shapedplugin.com
 * @since 2.0.0
 *
 * @package Reno_Product_Slider.
 * @subpackage Reno_Product_Slider/Admin/views.
 */

namespace ShapedPlugin\WooProductSlider\Admin\Helper;

if ( ! defined( 'ABSPATH' ) ) {
	die; // Cannot access directly.
}

/**
 * Reno Product Slider - SP_WPS_WQV class
 *
 * @since 2.0
 */
class SP_WPS_WQV {

	/**
	 * Single instance of the class.
	 *
	 * @var $_instance
	 */
	private static $_instance;

	/**
	 * GetInstance function of the class.
	 *
	 * @return SP_WPS_WQV
	 */
	public static function getInstance() {
		if ( ! self::$_instance ) {
			self::$_instance = new SP_WPS_WQV();
		}
		return self::$_instance;
	}

	/**
	 * SP_WPS_WQV constructor.
	 */
	public function __construct() {
		require_once ABSPATH . 'wp-admin/includes/class-wp-upgrader.php';
		require_once ABSPATH . 'wp-admin/includes/plugin-install.php';
	}
}
